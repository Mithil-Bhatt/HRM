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

    {{-- Edit Client Card --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4">
            ✏️ Edit Client
        </h3>

        <form method="POST" action="{{ route('clients.update', $client->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium">Name *</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $client->name) }}"
                           required
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $client->email) }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Phone</label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone', $client->phone) }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Company Name</label>
                    <input type="text"
                           name="company_name"
                           value="{{ old('company_name', $client->company_name) }}"
                           class="w-full border rounded p-2">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium">Address</label>
                    <textarea name="address"
                              class="w-full border rounded p-2">{{ old('address', $client->address) }}</textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6">

                <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                    Update Client
                </button>

                <a href="{{ route('clients.index') }}"
                   class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 transition">
                    Cancel
                </a>

            </div>
        </form>
    </div>

</div>
</div>

@endsection