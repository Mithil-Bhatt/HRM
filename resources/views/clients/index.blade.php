@extends('layouts.app')

@section('content')

<div class="bg-gray-100 min-h-[calc(100vh-4rem)] ml-64 pt-16 font-sans">

<div class="max-w-6xl mx-auto p-6" style="    position: relative;
    right: 50px;">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 text-green-600 font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Total Clients --}}
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-700">
            Total Clients
        </h2>
        <p class="text-3xl font-bold text-blue-600 mt-2">
            {{ $totalClients }}
        </p>
    </div>

    {{-- Add Client Form --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4">
            ➕ Add New Client
        </h3>

        <form method="POST" action="{{ route('clients.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium">Name *</label>
                    <input type="text" name="name" required
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Phone</label>
                    <input type="text" name="phone"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Company Name</label>
                    <input type="text" name="company_name"
                           class="w-full border rounded p-2">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium">Address</label>
                    <textarea name="address"
                              class="w-full border rounded p-2"></textarea>
                </div>
            </div>

            <button type="submit"
                class="mt-4 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Save Client
            </button>
        </form>
    </div>


    {{-- Client List Table --}}
<div class="bg-white shadow rounded-lg p-6 mt-8">
    <h3 class="text-lg font-semibold mb-4">
        📋 All Clients
    </h3>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Company</th>
                    <th class="px-4 py-2 border">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($clients as $index => $client)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border text-center">
                            {{ $index + 1 }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $client->name }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $client->email ?? '-' }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $client->phone ?? '-' }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $client->company_name ?? '-' }}
                        </td>
                        <td class="px-4 py-2 border text-center">
                            <a href="{{ route('clients.edit', $client->id) }}"
                               class="text-blue-600 hover:underline">
                                ✏️ Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="px-4 py-4 text-center text-gray-500">
                            No clients found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


</div>
@endsection
