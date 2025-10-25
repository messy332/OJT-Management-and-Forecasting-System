<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Farm Track System - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-green-50 to-blue-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-6">
                <div class="flex items-center space-x-3">
                    <div class="w-16 h-16 bg-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2M12 8C10.9 8 10 8.9 10 10S10.9 12 12 12 14 11.1 14 10 13.1 8 12 8M12 14C10.34 14 9 15.34 9 17S10.34 20 12 20 15 18.66 15 17 13.66 14 12 14M7 18C6.45 18 6 18.45 6 19S6.45 20 7 20 8 19.55 8 19 7.55 18 7 18M17 18C16.45 18 16 18.45 16 19S16.45 20 17 20 18 19.55 18 19 17.55 18 17 18Z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Farm Track</h1>
                        <p class="text-sm text-gray-600">Monitoring System</p>
                    </div>
                </div>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-white border border-gray-200 shadow-lg overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
            
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">Default Login: admin@gmail.com / admin_1010</p>
            </div>
        </div>
    </body>
</html>
