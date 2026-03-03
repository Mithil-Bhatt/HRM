<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Client;
use App\Models\User;

class ProjectController extends Controller
{
  public function index()
{
    $projects = Project::with(['client', 'users'])->get();
    $clients = Client::all();
    $users = User::where('role', 'employee')->get(); // optional filter
    $totalProjects = Project::count();

    return view('projects.index', compact(
        'projects',
        'clients',
        'users',
        'totalProjects'
    ));
}
public function edit(Project $project)
{
    $project->load('users'); // VERY IMPORTANT

    $clients = Client::all();
    $users = User::where('role', 'employee')->get();

    return view('projects.edit', compact('project', 'clients', 'users'));
}
    public function update(Request $request, Project $project)
{
    $request->validate([
        'name' => 'required',
        'client_id' => 'required',
        'status' => 'required',
    ]);

    $project->update($request->only([
        'name',
        'client_id',
        'status',
        'start_date',
        'end_date',
        'description'
    ]));

    // 🔥 THIS UPDATES PIVOT TABLE
    $project->users()->sync($request->users ?? []);

    return redirect()->route('projects.index')
        ->with('success', 'Project updated successfully.');
}
 public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'client_id' => 'required|exists:clients,id',
        'status' => 'required|in:pending,in_progress,completed',
        'users' => 'nullable|array',
        'users.*' => 'exists:users,id',
    ]);

    $project = Project::create([
        'name' => $request->name,
        'client_id' => $request->client_id,
        'status' => $request->status,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'description' => $request->description,
    ]);

    if ($request->users) {
        $project->users()->attach($request->users);
    }

    return redirect()->route('projects.index')
        ->with('success', 'Project created successfully!');
}
}
