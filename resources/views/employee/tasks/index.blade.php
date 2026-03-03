@extends('layouts.app')

@section('content')
@include('partials.alerts')



{{-- ================= TOP NAVBAR ================= --}}
   <nav class="bg-white shadow-md h-16 flex items-center justify-between px-6 fixed top-0 left-0 right-0 z-50">

    {{-- Logo --}}
    <h1 class="text-lg font-bold text-gray-800">
        Employee System
    </h1>

    {{-- Right Section --}}
    <div class="flex items-center gap-6 relative">

        {{-- 🔔 Notifications --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="relative focus:outline-none">
                🔔
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1 rounded-full">
                    3
                </span>
            </button>

            <div x-show="open" @click.outside="open = false"
                 class="absolute right-0 mt-3 w-64 bg-white shadow-lg rounded border z-50">

                <div class="p-3 border-b font-semibold text-gray-700">
                    Notifications
                </div>

                <ul class="divide-y">
                    <li class="p-3 text-sm hover:bg-gray-100">
                        📝 New task assigned
                    </li>
                    <li class="p-3 text-sm hover:bg-gray-100">
                        ⏰ Late clock-in warning
                    </li>
                    <li class="p-3 text-sm hover:bg-gray-100">
                        ✅ Task completed
                    </li>
                </ul>
            </div>
        </div>

        {{-- 👤 Profile --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                class="flex items-center gap-2 focus:outline-none">
                <span class="font-medium text-gray-700">
                    {{ auth()->user()->name }}
                </span>
                ⌄
            </button>

            <div x-show="open" @click.outside="open = false"
                 class="absolute right-0 mt-3 w-48 bg-white shadow-lg rounded border z-50">

                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-2 hover:bg-gray-100">
                    ✏️ Edit Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                        🔒 Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</nav>
<h2>My Assigned Tasks</h2>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @forelse($tasks as $task)
       <tr @if($task->due_date < now()->toDateString() && $task->status !== 'completed') style="background-color:#ffe6e6" @endif>
    <td>{{ $task->title }}</td>
    <td>{{ $task->description }}</td>
    <td>
        {{ $task->status }}

        @if($task->due_date < now()->toDateString() && $task->status !== 'completed')
            <br>
            <span style="color:red; font-weight:bold;">
                ⚠ Overdue
            </span>
        @endif
    </td>
    <td>
        @if($task->status !== 'completed')
            <form action="{{ route('employee.tasks.complete', $task->id) }}" method="POST">
                @csrf
                <button type="submit">Finish Task</button>
            </form>
        @else
            ✅ Task Done
        @endif
    </td>
</tr>

    @empty
        <tr>
            <td colspan="4">No tasks assigned</td>
        </tr>
    @endforelse
</table>
@endsection
