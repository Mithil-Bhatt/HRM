<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\Notification;
use App\Mail\TaskAssignedMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\TaskCompletedMail;

class TaskController extends Controller
{

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $users = User::where('role', 'employee')->get();

        return view('manager.tasks.create', compact('users'));
    }




    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
        ]);


        $task = Task::create([
            'user_id' => $request->user_id,
            'assigned_by' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);


        $employee = User::findOrFail($request->user_id);

        Notification::create([
            'user_id' => $employee->id,
            'title' => 'New Task Assigned',
            'message' => "A new task '{$task->title}' has been assigned to you by {$task->assignedBy->name}.",
        ]);



        Mail::to($employee->email)->send(
            new TaskAssignedMail($task)
        );

        return redirect()
            ->route('manager.tasks.completed')
            ->with('success', 'Task assigned and email sent successfully');
    }



    public function employeeTasks()
    {
        if (auth()->user()->role !== 'employee') {
            abort(403);
        }

        $tasks = Task::where('user_id', auth()->id())->get();

        return view('employee.tasks.index', compact('tasks'));
    }



    public function completeTask($id)
    {
        if (auth()->user()->role !== 'employee') {
            abort(403);
        }


        $task = Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();


        if ($task->status === 'completed') {
            return redirect()
                ->route('employee.tasks')
                ->with('error', 'Task already completed');
        }


        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);


        $manager = User::find($task->assigned_by);
        $task->load('employee');
        Notification::create([
            'user_id' => $manager->id,
            'title' => 'Task Completed',
            'message' => "{$task->employee->name} has completed the task '{$task->title}'.",
        ]);


        Mail::to($manager->email)->send(
            new TaskCompletedMail($task)
        );

        return redirect()
            ->route('employee.tasks')
            ->with('success', 'Task completed successfully');
    }



    public function completedTasks()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $tasks = Task::with('user')
            ->orderByRaw("status = 'pending' DESC")
            ->get();




        return view('manager.tasks.completed', compact('tasks'));
    }

    public function viewsingletask($id)
    {
        $task = Task::with('employee', 'assignedBy')->findOrFail($id);

        if (auth()->user()->role === 'employee' && $task->user_id !== auth()->id()) {
            abort(403); // employees can only see their own tasks
        }

        return view('employee.tasks.single', compact('task'));

    }



}
