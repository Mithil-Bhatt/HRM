@extends('layouts.app')

@section('content')
<div style="max-width:700px; margin:40px auto; background:#ffffff; padding:30px; border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,0.08);">

    <h2 style="margin-bottom:10px;">📋 Assign Task</h2>
    <p style="color:#666; margin-bottom:25px;">
        Assign a new task to an employee with a deadline.
    </p>

    @if(session('success'))
        <div style="background:#e6fffa; color:#065f46; padding:12px; border-radius:8px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('manager.tasks.store') }}" method="POST">
        @csrf

        <!-- Employee -->
        <div style="margin-bottom:18px;">
            <label style="font-weight:600;">Employee</label>
            <select name="user_id" required
                style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:6px;">
                <option value="">-- Select Employee --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Title -->
        <div style="margin-bottom:18px;">
            <label style="font-weight:600;">Task Title</label>
            <input type="text" name="title" required
                placeholder="Enter task title"
                style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:6px;">
        </div>

        <!-- Description -->
        <div style="margin-bottom:18px;">
            <label style="font-weight:600;">Description</label>
            <textarea name="description" rows="4"
                placeholder="Task details (optional)"
                style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:6px;"></textarea>
        </div>

        <!-- Due Date -->
        <div style="margin-bottom:25px;">
            <label style="font-weight:600;">Due Date</label>
            <input type="date" name="due_date"
                style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:6px;">
        </div>

       <div style="margin-bottom:18px;">
    <label style="font-weight:600;">Priority</label>
    <select name="priority"  style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:6px;"
        class="mt-1 block w-full rounded border-gray-300">
        <option value="low">Low</option>
        <option value="medium" selected>Medium</option>
        <option value="high">High</option>
    </select>
</div>


        <!-- Submit -->
        <button type="submit"
            style="width:100%; padding:12px; background:#2563eb; color:white; border:none; border-radius:10px; font-size:16px; cursor:pointer;">
            ➕ Assign Task
        </button>
    </form>
</div>
@endsection
