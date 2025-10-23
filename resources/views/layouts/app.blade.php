<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>NGIPA</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-950 text-white">
        <div class="min-h-screen bg-transparent pl-56 pb-20 pt-4">
            <nav class="bg-gray-900 fixed top-0 left-0 h-screen w-56 z-50 overflow-y-auto">
              <div class="h-full flex flex-col">
                <div class="px-4 py-3 flex items-center space-x-3">
                  <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center font-bold text-xl text-white color-white">
    N
</div>
                    <!-- <img src="{{ asset('images/logo.png') }}" class="h-12 object-contain drop-shadow-md saturate-150 contrast-125" alt="Logo" /> -->
                    <span class="text-xl font-semibold whitespace-nowrap text-white">NGIPA</span>
                  </a>
                </div>
                <div class="px-2 mt-2">
                  <ul class="space-y-1">
                    <li><a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded text-white hover:bg-gray-800">Home</a></li>
                    <li><a href="{{ route('students.personal.index') }}" class="block py-2 px-3 rounded text-white hover:bg-gray-800">Personal Information</a></li>
                    <li><a href="{{ route('students.school.index') }}" class="block py-2 px-3 rounded text-white hover:bg-gray-800">School Information</a></li>
                    <li><a href="{{ route('students.ojt.index') }}" class="block py-2 px-3 rounded text-white hover:bg-gray-800">OJT Information</a></li>
                    <li><a href="{{ route('students.attendance.today') }}" class="block py-2 px-3 rounded text-white hover:bg-gray-800">Today Attendance</a></li>
                  </ul>
                </div>
                <div class="mt-auto px-2 pb-4">
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-800">
                      <!-- <img class="w-8 h-8 rounded-full" src="{{ asset('images/logo.png') }}" alt="user photo"> -->
                                           <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center font-bold text-xl text-white color-white">
    N
</div>
                      <div class="text-left">
                        <div class="text-sm text-white">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="text-xs text-gray-300 truncate">Logout</div>
                      </div>
                    </button>
                  </form>
                </div>
              </div>
            </nav>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-gray-900 border-b border-gray-800">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @yield('content')
                {{ $slot ?? '' }}
            </main>

            <footer class="fixed bottom-0 inset-x-0 z-40 bg-gray-900 border-t border-gray-800 md:pl-56">
              <div class="max-w-screen-xl mx-auto px-4 py-3 text-center text-sm text-gray-100">
                © 2025. All rights reserved in NGIPA.
              </div>
            </footer>
        </div>
    </body>
</html>
