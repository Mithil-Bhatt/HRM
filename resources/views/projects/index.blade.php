@extends('layouts.app')

@section('content')

<div class="bg-gray-100 min-h-[calc(100vh-4rem)] ml-64 pt-16 font-sans overflow-x-hidden">

<div class="max-w-6xl mx-auto p-6" style="    position: relative;
    right: 50px;">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 text-green-600 font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Total Projects --}}
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-700">
            Total Projects
        </h2>
        <p class="text-3xl font-bold text-blue-600 mt-2">
            {{ $totalProjects }}
        </p>
    </div>

    {{-- Add Project Form --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4">
            ➕ Add New Project
        </h3>

        <form method="POST" action="{{ route('projects.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Project Name --}}
                <div>
                    <label class="block text-sm font-medium">Project Name *</label>
                    <input type="text" name="name" required
                           class="w-full border rounded p-2">
                </div>

                {{-- Client --}}
                <div>
                    <label class="block text-sm font-medium">Client *</label>
                    <select name="client_id" required
                            class="w-full border rounded p-2">
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium">Status *</label>
                    <select name="status"
                            class="w-full border rounded p-2">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                {{-- Start Date --}}
                <div>
                    <label class="block text-sm font-medium">Start Date</label>
                    <input type="date" name="start_date"
                           class="w-full border rounded p-2">
                </div>

                {{-- End Date --}}
                <div>
                    <label class="block text-sm font-medium">End Date</label>
                    <input type="date" name="end_date"
                           class="w-full border rounded p-2">
                </div>

                {{-- Assign Users --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium">Assign Employees</label>
                    <select name="users[]" multiple
                            class="w-full border rounded p-2 h-32">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        Hold Ctrl (Windows) or Command (Mac) to select multiple
                    </p>
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium">Description</label>
                    <textarea name="description"
                              class="w-full border rounded p-2"></textarea>
                </div>

            </div>

            <button type="submit"
                class="mt-4 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                Save Project
            </button>
        </form>
    </div>


    {{-- Project List Table --}}
    <div class="bg-white shadow rounded-lg p-6 mt-8">
        <h3 class="text-lg font-semibold mb-4">
            📋 All Projects
        </h3>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">#</th>
                        <th class="px-4 py-2 border">Project</th>
                        <th class="px-4 py-2 border">Client</th>
                        <th class="px-4 py-2 border">Assigned Users</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Start</th>
                        <th class="px-4 py-2 border">End</th>
                        <th class="px-4 py-2 border">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $index => $project)
                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-2 border text-center">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-2 border">
                                {{ $project->name }}
                            </td>

                            <td class="px-4 py-2 border">
                                {{ $project->client->name ?? '-' }}
                            </td>

                            {{-- Assigned Users --}}
                            <td class="px-4 py-2 border">
                                @forelse($project->users as $user)
                                    <span class="text-xs bg-gray-200 px-2 py-1 rounded mr-1">
                                        {{ $user->name }}
                                    </span>
                                @empty
                                    -
                                @endforelse
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-2 border text-center">
                                @if($project->status == 'pending')
                                    <span class="text-yellow-600 font-medium">Pending</span>
                                @elseif($project->status == 'in_progress')
                                    <span class="text-blue-600 font-medium">In Progress</span>
                                @else
                                    <span class="text-green-600 font-medium">Completed</span>
                                @endif
                            </td>

                            <td class="px-4 py-2 border text-center">
                                {{ $project->start_date ?? '-' }}
                            </td>

                            <td class="px-4 py-2 border text-center">
                                {{ $project->end_date ?? '-' }}
                            </td>

                            <td class="px-4 py-2 border text-center">
                                <a href="{{ route('projects.edit', $project->id) }}"
                                   class="text-blue-600 hover:underline">
                                    ✏️ Edit
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8"
                                class="px-4 py-4 text-center text-gray-500">
                                No projects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
</div>

@endsection