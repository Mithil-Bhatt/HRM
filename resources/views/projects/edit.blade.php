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

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
            <ul class="list-disc ml-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Edit Project Card --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-6">
            ✏️ Edit Project
        </h3>

        <form method="POST" action="{{ route('projects.update', $project->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Client --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Client *</label>
                    <select name="client_id"
                            required
                            class="w-full border rounded p-2">
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}"
                                {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Project Name --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Project Name *</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $project->name) }}"
                           required
                           class="w-full border rounded p-2">
                </div>

                {{-- Start Date --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Start Date</label>
                    <input type="date"
                           name="start_date"
                           value="{{ old('start_date', $project->start_date) }}"
                           class="w-full border rounded p-2">
                </div>

                {{-- End Date --}}
                <div>
                    <label class="block text-sm font-medium mb-1">End Date</label>
                    <input type="date"
                           name="end_date"
                           value="{{ old('end_date', $project->end_date) }}"
                           class="w-full border rounded p-2">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Status *</label>
                    <select name="status"
                            required
                            class="w-full border rounded p-2">
                        <option value="pending"
                            {{ old('status', $project->status) == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="in_progress"
                            {{ old('status', $project->status) == 'in_progress' ? 'selected' : '' }}>
                            In Progress
                        </option>
                        <option value="completed"
                            {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>
                    </select>
                </div>

                {{-- Assign Users --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Assign Users</label>
                    <select name="users[]" multiple
                            class="w-full border rounded p-2 h-32">

                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ in_array($user->id, old('users', $project->users->pluck('id')->toArray())) ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach

                    </select>

                    <p class="text-xs text-gray-500 mt-1">
                        Hold Ctrl (Windows) or Command (Mac) to select multiple users
                    </p>
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description"
                              rows="4"
                              class="w-full border rounded p-2">{{ old('description', $project->description) }}</textarea>
                </div>

            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 mt-6">

                <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                    Update Project
                </button>

                <a href="{{ route('projects.index') }}"
                   class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition">
                    Cancel
                </a>

            </div>

        </form>
    </div>

</div>
</div>

@endsection