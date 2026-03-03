@extends('layouts.app')

@section('content')
@include('partials.alerts')

<style>
    /* .complete{
        width: 2000px;
        padding-left:100px;
    } */
</style>
<div class="max-w-4xl w-full mx-auto p-6 pt-20 bg-white rounded shadow
">
<h2>Task Details</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Employee</th>
        <th>Task</th>
        <th>Status</th>
    </tr>

    @forelse($tasks as $task)
       
    
    <td>{{ $task->user->name }}</td>
    <td>{{ $task->title }}</td>
    <td class="p-3 space-y-1">

    {{-- Status Badge --}}
    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold
        @if($task->status === 'completed') bg-green-100 text-green-700
        @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-700
        @else bg-gray-200 text-gray-700
        @endif
    ">
        @if($task->status === 'completed') ✅
        @elseif($task->status === 'in_progress') 🚧
        @else ⏳
        @endif

        {{ ucfirst(str_replace('_',' ',$task->status)) }}
    </span>

    {{-- Overdue Indicator --}}
    @if($task->due_date && $task->due_date->isPast() && $task->status !== 'completed')
        <div class="flex items-center gap-1 text-red-600 text-xs font-medium">
            ⚠ Overdue
        </div>
    @endif

    {{-- Action --}}
    <a href="{{ route('employee.tasks.single', $task->id) }}"
       class="inline-block text-blue-600 hover:text-blue-800 text-xs font-medium underline">
        View details →
    </a>

</td>

</tr>

        </tr>
    @empty
        <tr>
            <td colspan="3">No completed tasks</td>
        </tr>
    @endforelse
</table>
</div>
@endsection
