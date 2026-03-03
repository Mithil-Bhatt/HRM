<?php

use Livewire\Component;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TaskCompletedMail;

new class extends Component
{
      public $tasks = [];

    public $title = '';
    public $status = '';
    public $priority = '';

    public function mount()
    {
        $this->loadTasks();
    }

    // Load tasks based on current filters
    public function loadTasks()
    {
        $this->tasks = Task::where('user_id', Auth::id())
            ->when($this->title, fn($q) => $q->where('title', 'like', "%{$this->title}%"))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->priority, fn($q) => $q->where('priority', $this->priority))
            ->orderByRaw("
                CASE priority
                    WHEN 'high' THEN 1
                    WHEN 'medium' THEN 2
                    WHEN 'low' THEN 3
                END
            ")
            ->latest()
            ->get();
    }

    // Reset filters
    public function resetFilters()
    {
        $this->reset(['title', 'status', 'priority']);
        $this->loadTasks();
    }

    // Apply filters button
    public function applyFilters()
    {
        $this->loadTasks();
    }

    // Complete task
    public function completeTask($taskId)
    {
        $task = Task::where('id', $taskId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($task->status === 'completed') return;

        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Notify manager
        $manager = User::find($task->assigned_by);
        if ($manager) {
            Mail::to($manager->email)->send(new TaskCompletedMail($task));
        }

        session()->flash('success', 'Task completed & manager notified');
        $this->loadTasks(); // refresh table
    }

    // Update status from dropdown
    public function updateStatus($taskId, $status)
    {
        if ($status === 'completed') return;

        $task = Task::where('id', $taskId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $task->update([
            'status' => $status,
            'completed_at' => null,
        ]);

        $this->loadTasks();
    }
 #   public function render()
  #  {
   #     return view('livewire.employee.tasks-table', [
    #       'tasks' => Task::where('user_id', Auth::id())->latest()->get()
    #  ]);
    #}

};
?>

<div class="mt-6 bg-white rounded-lg shadow p-5">

    <h3 class="text-lg font-semibold mb-4">📝 My Assigned Tasks</h3>

    @if (session()->has('success'))
        <p class="text-green-600 text-sm mb-3">{{ session('success') }}</p>
    @endif

    {{-- Filters --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-4">
        <input wire:model="title" class="border rounded px-3 py-2 text-sm" placeholder="Search by title">

        <select wire:model="status" class="border rounded px-3 py-2 text-sm">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>

        <select wire:model="priority" class="border rounded px-3 py-2 text-sm">
            <option value="">All Priority</option>
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
        </select>

        <button wire:click="applyFilters" class="px-4 py-2 bg-blue-500 text-white rounded text-sm">
            Apply
        </button>

        <button wire:click="resetFilters" class="px-4 py-2 bg-gray-200 rounded text-sm">
            Reset
        </button>
    </div>

    {{-- Tasks Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">View Task</th>
                    <th class="p-2 text-left">Title</th>
                    <th class="p-2 text-left">Description</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Priority</th>
                    <th class="p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr class="border-b @if($task->due_date < now()->toDateString() && $task->status !== 'completed') bg-red-50 @endif">
                        <td class="p-2"><a href="{{ route('employee.tasks.single', $task->id) }}">View Task</a></td>
                        <td class="p-2">{{ $task->title }}</td>
                        <td class="p-2">{{ $task->description }}</td>
                        <td class="p-2">
                            @if($task->status === 'completed')
                                <span class="px-2 py-1 rounded text-xs bg-green-50 text-green-700">Completed</span>
                            @else
                                <select wire:change="updateStatus({{ $task->id }}, $event.target.value)"
                                        class="border rounded px-2 py-1 text-xs w-full font-medium
                                        @if($task->status === 'pending') bg-gray-50
                                        @elseif($task->status === 'in_progress') bg-yellow-50 @endif">
                                    <option value="pending" @if($task->status==='pending') selected @endif>⏳ Pending</option>
                                    <option value="in_progress" @if($task->status==='in_progress') selected @endif>🚧 Work In Progress</option>
                                </select>
                            @endif
                        </td>
                        <td class="p-2">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($task->priority==='high') bg-red-100 text-red-700
                                @elseif($task->priority==='medium') bg-yellow-100 text-yellow-700
                                @else bg-green-100 text-green-700 @endif">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td class="p-2">
                            @if($task->status === 'completed')
                                ✅ Done
                            @else
                                <button wire:click="completeTask({{ $task->id }})"
                                        class="px-3 py-1 bg-green-600 text-white rounded text-xs">
                                    Finish
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">No tasks assigned</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
