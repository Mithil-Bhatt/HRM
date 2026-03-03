@php
$user = auth()->user();
@endphp

<aside class="w-64 bg-white shadow-lg fixed left-0 top-16 bottom-0">

    <div class="p-6 border-b">
        <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
    </div>

    <nav class="mt-4 px-4">
        <ul class="space-y-2">

            <li>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center px-3 py-2 rounded hover:bg-gray-200">
                    🏠 <span class="ml-2">Home</span>
                </a>
            </li>

            @if($user->role === 'manager')
                <li>
                    <a href="{{ route('manager.users.index') }}"
                       class="flex items-center px-3 py-2 rounded hover:bg-gray-200">
                        👥 Manage Employees
                    </a>
                </li>
  <li>
                        <a href="{{ route('manager.tasks.create') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-200">
                            ➕ Assign Task
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('manager.tasks.completed') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-200">
                            ✅ Completed Tasks
                        </a>
</li>
                <li>
                    <a href="{{ route('clients.index') }}"
                       class="flex items-center px-3 py-2 rounded hover:bg-gray-200">
                        🧑‍💼 Clients
                    </a>
                </li>

                <li>
                    <a href="{{ route('projects.index') }}"
                       class="flex items-center px-3 py-2 rounded hover:bg-gray-200">
                        📁 Projects
                    </a>
                </li>
            @endif

        </ul>
    </nav>
</aside>
