<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Farm Track System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen bg-transparent pl-56 pb-20 pt-4">
            <nav class="bg-green-600 fixed top-0 left-0 h-screen w-56 z-50 overflow-y-auto text-white">
              <div class="h-full flex flex-col">
                <div class="px-4 py-3 flex items-center space-x-3">
                  <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2M12 8C10.9 8 10 8.9 10 10S10.9 12 12 12 14 11.1 14 10 13.1 8 12 8M12 14C10.34 14 9 15.34 9 17S10.34 20 12 20 15 18.66 15 17 13.66 14 12 14M7 18C6.45 18 6 18.45 6 19S6.45 20 7 20 8 19.55 8 19 7.55 18 7 18M17 18C16.45 18 16 18.45 16 19S16.45 20 17 20 18 19.55 18 19 17.55 18 17 18Z"/>
                        </svg>
                    </div>
                    <!-- <img src="{{ asset('images/logo.png') }}" class="h-12 object-contain drop-shadow-md saturate-150 contrast-125" alt="Logo" /> -->
                    <span class="text-xl font-semibold whitespace-nowrap text-white">Farm Track</span>
                  </a>
                </div>
                <div class="px-2 mt-2">
                  <ul class="space-y-1">
                    <li><a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded text-white hover:bg-green-700">Dashboard</a></li>
                    <li><a href="{{ route('farmers.index') }}" class="block py-2 px-3 rounded text-white hover:bg-green-700">Farmers</a></li>
                    <li><a href="{{ route('crops.index') }}" class="block py-2 px-3 rounded text-white hover:bg-green-700">Crops</a></li>
                    <li><a href="{{ route('progress-logs.index') }}" class="block py-2 px-3 rounded text-white hover:bg-green-700">Progress Logs</a></li>
                  </ul>
                </div>
                <div class="mt-auto px-2 pb-4">
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded hover:bg-green-700">
                      <!-- <img class="w-8 h-8 rounded-full" src="{{ asset('images/logo.png') }}" alt="user photo"> -->
                      <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center">
                          <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                              <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2M12 8C10.9 8 10 8.9 10 10S10.9 12 12 12 14 11.1 14 10 13.1 8 12 8M12 14C10.34 14 9 15.34 9 17S10.34 20 12 20 15 18.66 15 17 13.66 14 12 14M7 18C6.45 18 6 18.45 6 19S6.45 20 7 20 8 19.55 8 19 7.55 18 7 18M17 18C16.45 18 16 18.45 16 19S16.45 20 17 20 18 19.55 18 19 17.55 18 17 18Z"/>
                          </svg>
                      </div>
                      <div class="text-left">
                        <div class="text-sm text-white">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="text-xs text-green-100 truncate">Logout</div>
                      </div>
                    </button>
                  </form>
                </div>
              </div>
            </nav>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-transparent text-slate-900">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @yield('content')
                {{ $slot ?? '' }}
            </main>

            <footer class="fixed bottom-0 inset-x-0 z-40 bg-blue-600 md:pl-56 text-white">
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-sm">
                © 2025. All rights reserved in Farm Track System.
              </div>
            </footer>
        </div>
    </body>
</html>
