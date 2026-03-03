<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ✅ Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-700 px-4">

    <div class="w-full max-w-sm">

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-2xl px-6 py-7">

            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900">
                    Create Account
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Register to access the employee system
                </p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label class="text-xs font-medium text-gray-700">
                        Full Name
                    </label>
                    <div class="relative mt-1">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm">
                            👤
                        </span>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            class="w-full pl-9 py-2 text-sm rounded-lg border
                                   border-gray-300 focus:outline-none
                                   focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
                </div>

                <!-- Email -->
                <div>
                    <label class="text-xs font-medium text-gray-700">
                        Email Address
                    </label>
                    <div class="relative mt-1">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm">
                            📧
                        </span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full pl-9 py-2 text-sm rounded-lg border
                                   border-gray-300 focus:outline-none
                                   focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                </div>

                <!-- Password -->
                <div>
                    <label class="text-xs font-medium text-gray-700">
                        Password
                    </label>
                    <div class="relative mt-1">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm">
                            🔒
                        </span>
                        <input
                            type="password"
                            name="password"
                            required
                            class="w-full pl-9 py-2 text-sm rounded-lg border
                                   border-gray-300 focus:outline-none
                                   focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="text-xs font-medium text-gray-700">
                        Confirm Password
                    </label>
                    <div class="relative mt-1">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm">
                            🔒
                        </span>
                        <input
                            type="password"
                            name="password_confirmation"
                            required
                            class="w-full pl-9 py-2 text-sm rounded-lg border
                                   border-gray-300 focus:outline-none
                                   focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs" />
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('login') }}"
                       class="text-xs text-indigo-600 hover:underline font-medium">
                        Already registered?
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2 rounded-lg text-sm font-semibold
                               bg-indigo-600 text-white
                               hover:bg-indigo-700 transition duration-200">
                        Register
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <p class="mt-6 text-center text-[11px] text-gray-400">
                © 2026 Employee Management System
            </p>

        </div>
    </div>

</body>
</html>
