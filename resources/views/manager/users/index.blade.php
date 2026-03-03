@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 p-6 font-sans">

    <div class="max-w-[1100px] mx-auto" style="
    margin-left: auto;
    margin-right: auto;
    margin-top: 30px;">
        {{-- ================= HEADER ================= --}}
        <div class="bg-gray-900 text-white rounded-lg p-6 mb-6 shadow-md">
            <h1 class="text-2xl font-bold mb-1">👥 Employee Management</h1>
            <p class="text-gray-300 text-sm">Manage employees, roles, and access</p>
        </div>

        {{-- ================= TABLE CARD ================= --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-800 text-black">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium">ID</th>
                        <th class="px-6 py-3 text-left text-sm font-medium">Name</th>
                        <th class="px-6 py-3 text-left text-sm font-medium">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-medium">Role</th>
                        <th class="px-6 py-3 text-left text-sm font-medium">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm">{{ $user->id }}</td>
                        <td class="px-6 py-4 text-sm font-semibold">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-sm text-black-600">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if($user->role === 'manager')
                                <span class="inline-block px-3 py-1 text-green-800 bg-green-100 rounded-full text-xs font-medium">Manager</span>
                            @else
                                <span class="inline-block px-3 py-1 text-blue-800 bg-blue-100 rounded-full text-xs font-medium">Employee</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm space-x-1">

                            {{-- Edit --}}
                            <a href="{{ route('manager.users.edit', $user->id) }}" 
                               class="inline-block px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-xs">
                                ✏️ Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('manager.users.destroy', $user->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete user?')" 
                                    class="inline-block px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition text-xs">
                                    🗑️ Delete
                                </button>
                            </form>

                            {{-- Role Change --}}
                            @if($user->role === 'employee')
                                <form action="{{ route('manager.users.promote', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="inline-block px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition text-xs">
                                        ⬆ Make Manager
                                    </button>
                                </form>
                            @elseif($user->role === 'manager')
                                <form action="{{ route('manager.users.demote', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="inline-block px-3 py-1 bg-orange-500 text-white rounded hover:bg-orange-600 transition text-xs">
                                        ⬇ Remove Manager
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
