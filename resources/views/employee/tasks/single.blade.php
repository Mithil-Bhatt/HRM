@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 pt-20 bg-white shadow rounded">

    <h2 class="text-xl font-bold mb-4">Task Details</h2>

    <div class="mb-2">
        <strong>Title:</strong> {{ $task->title }}
    </div>

    <div class="mb-2">
        <strong>Description:</strong> {{ $task->description ?? 'N/A' }}
    </div>

    <div class="mb-2">
        <strong>Status:</strong>
        @if($task->status === 'completed')
            <span class="text-green-600 font-semibold">Completed</span>
        @else
            <span class="text-gray-700 font-semibold">{{ ucfirst(str_replace('_',' ',$task->status)) }}</span>
        @endif
    </div>

    <div class="mb-2">
        <strong>Priority:</strong>
        <span class="@if($task->priority === 'high') text-red-600
                     @elseif($task->priority === 'medium') text-yellow-600
                     @else text-green-600 @endif font-semibold">
            {{ ucfirst($task->priority) }}
        </span>
    </div>

    <div class="mb-2">
        <strong>Assigned By:</strong> {{ $task->assignedBy->name ?? 'N/A' }}
    </div>

    <div class="mb-2">
        <strong>Assigned To:</strong> {{ $task->employee->name ?? 'N/A' }}
    </div>

    <div class="mb-2">
        <strong>Due Date:</strong> {{ $task->due_date?->format('d M Y') ?? 'N/A' }}
    </div>

    <div class="mb-2">
        <strong>Completed At:</strong> {{ $task->completed_at?->format('d M Y H:i') ?? 'N/A' }}
    </div>

    <a href="{{ url()->previous() }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded">Back</a>

</div>
@endsection
