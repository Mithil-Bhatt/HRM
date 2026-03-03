<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900 dark:text-gray-100">

    <!-- Background -->
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100
                dark:from-gray-900 dark:via-gray-800 dark:to-black px-4">

        <div  class="w-full max-w-sm">

            <!-- Logo + Title -->
            <div class="text-center mb-6">
                <a href="/" class="inline-flex justify-center">
                    <x-application-logo class="w-16 h-16 text-indigo-600 dark:text-indigo-400" />
                </a>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">
                    {{ config('app.name', 'Laravel') }}
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Secure Employee Management System
                </p>
            </div>

            <!-- Card -->
            <div
        class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-md
               shadow-lg rounded-xl px-6 py-5
               border border-gray-200 dark:border-gray-700">

        {{ $slot }}

    </div>

            <!-- Footer -->
            <p class="mt-6 text-center text-xs text-gray-500 dark:text-gray-400">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>

</body>
</html>
