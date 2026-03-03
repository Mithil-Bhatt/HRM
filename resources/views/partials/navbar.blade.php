@php
$user = auth()->user();
@endphp

<nav class="bg-white shadow-md h-16 flex items-center justify-between px-6 fixed top-0 left-0 right-0 z-50">

    {{-- Logo --}}
    <h1 class="text-lg font-bold text-gray-800">
        Employee System
    </h1>

    {{-- Right Section --}}
    <div class="flex items-center gap-6 relative">

        {{-- 🔔 Notifications --}}
        @php
            $notifications = $user->customNotifications()->latest()->take(5)->get();
            $unreadCount = $user->customNotifications()->where('read', false)->count();
        @endphp

        <div class="relative" x-data="{ open: false, unreadCount: {{ $unreadCount }} }">
            <button @click="open = !open" class="relative">
                🔔
                <span x-show="unreadCount > 0"
                      class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1 rounded-full">
                    {{ $unreadCount }}
                </span>
            </button>

            <div x-show="open" @click.outside="open = false"
                 class="absolute right-0 mt-3 w-64 bg-white shadow-lg rounded border z-50">

                <div class="p-3 border-b font-semibold">Notifications</div>

                <ul class="divide-y">
                    @forelse($notifications as $notification)
                        <li class="p-3 text-sm hover:bg-gray-100 cursor-pointer">
                            {{ $notification->message }}
                            <br>
                            <span class="text-xs text-gray-400">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </li>
                    @empty
                        <li class="p-3 text-sm text-gray-500">No notifications</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- 👤 Profile --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2">
                {{ $user->name }} ⌄
            </button>

            <div x-show="open" @click.outside="open = false"
                 class="absolute right-0 mt-3 w-48 bg-white shadow-lg rounded border z-50">

                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-2 hover:bg-gray-100">
                    ✏️ Edit Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                        🔒 Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</nav>
