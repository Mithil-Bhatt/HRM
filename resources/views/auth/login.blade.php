<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ✅ Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optional: Tailwind Config (INLINE) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5'
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen flex items-center justify-center
             bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-700 px-4">

    <div class="w-full max-w-sm">

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-2xl px-6 py-7">

            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900">
                    Welcome Back
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Login to your employee dashboard
                </p>
            </div>

            <!-- Form -->
            <form method="POST" action="/login" class="space-y-4">
                <!-- CSRF (Laravel) -->
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <!-- Email -->
                <div>
                    <label class="text-xs font-medium text-gray-700">
                        Email
                    </label>
                    <div class="relative mt-1">
                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm">
                            📧
                        </span>
                        <input
                            type="email"
                            name="email"
                            required
                            class="w-full pl-9 py-2 text-sm rounded-lg border
                                   border-gray-300 focus:outline-none
                                   focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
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
                </div>

                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-gray-600">
                        <input type="checkbox" class="rounded border-gray-300 text-indigo-600">
                        Remember me
                    </label>

                    <a href="#" class="text-indigo-600 hover:underline font-medium">
                        Forgot?
                    </a>
                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="w-full py-2.5 rounded-lg text-sm font-semibold
                           bg-indigo-600 text-white
                           hover:bg-indigo-700 transition duration-200">
                    Log In
                </button>
            </form>

            <!-- Footer -->
            <p class="mt-6 text-center text-[11px] text-gray-400">
                © 2026 Employee Management System
            </p>

        </div>
    </div>

</body>
</html>
