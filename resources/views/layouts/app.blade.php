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
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen bg-transparent pl-56 pb-20 pt-4">
            <nav class="bg-green-600 fixed top-0 left-0 h-screen w-56 z-50 overflow-y-auto text-white">
              <div class="h-full flex flex-col">
                <div class="px-4 py-3 flex items-center space-x-3">
                  <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
</svg>
                    <!-- <img src="{{ asset('images/logo.png') }}" class="h-12 object-contain drop-shadow-md saturate-150 contrast-125" alt="Logo" /> -->
                    <span class="text-xl font-semibold whitespace-nowrap text-white">NGIPA</span>
                  </a>
                </div>
                <div class="px-2 mt-2">
                  <ul class="space-y-1">
                    <li>
                      <a href="{{ route('dashboard') }}" class="flex items-center gap-3 py-2 px-3 rounded text-white hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.153-.439 1.591 0L21.75 12M4.5 9.75V19.5A1.5 1.5 0 006 21h3.75v-4.5A1.5 1.5 0 0111.25 15h1.5A1.5 1.5 0 0114.25 16.5V21H18a1.5 1.5 0 001.5-1.5V9.75" />
                        </svg>
                        <span>Home</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{ route('students.personal.index') }}" class="flex items-center gap-3 py-2 px-3 rounded text-white hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                        </svg>
                        <span>Personal Information</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{ route('students.school.index') }}" class="flex items-center gap-3 py-2 px-3 rounded text-white hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l9 4.5-9 4.5L3 7.5 12 3zM3 10.5l9 4.5 9-4.5M4.5 12v6.75A1.5 1.5 0 006 20.25h12a1.5 1.5 0 001.5-1.5V12" />
                        </svg>
                        <span>School Information</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{ route('students.ojt.index') }}" class="flex items-center gap-3 py-2 px-3 rounded text-white hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-8.954-4.477a1.5 1.5 0 00-1.342 0L1 7.5m19.25 0V17.25A1.5 1.5 0 0118.75 18.75H5.25A1.5 1.5 0 013.75 17.25V7.5m16.5 0L12 12.375 3.75 7.5" />
                        </svg>
                        <span>OJT Information</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{ route('students.attendance.today') }}" class="flex items-center gap-3 py-2 px-3 rounded text-white hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 8.25h18M4.5 9.75v8.25A2.25 2.25 0 006.75 20.25h10.5A2.25 2.25 0 0019.5 18V9.75M8.25 13.5h3.75" />
                        </svg>
                        <span>Today Attendance</span>
                      </a>
                    </li>
                    <li class="pt-2">
                      <div class="px-3 text-xs uppercase tracking-wide text-green-100/80">Account</div>
                    </li>
                    <li>
                      <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 py-2 px-3 rounded text-white hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232a3 3 0 114.243 4.243L8.5 20.45 3 21l.55-5.5 11.682-10.268z" />
                        </svg>
                        <span>Profile & Settings</span>
                      </a>
                    </li>
                    <li class="pt-2">
                      <div class="px-3 text-xs uppercase tracking-wide text-green-100/80">Support</div>
                    </li>
                    <li>
                      <a href="{{ url('/help') }}" class="flex items-center gap-3 py-2 px-3 rounded text-white hover:bg-green-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519a3 3 0 114.242 4.242l-.88.879A1.5 1.5 0 0012.75 14.25v.75m-.75 3h.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Help & Support</span>
                      </a>
                    </li>
                  </ul>
                </div>
                <div class="mt-auto px-2 pb-4">
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded hover:bg-green-700">
                      <!-- <img class="w-8 h-8 rounded-full" src="{{ asset('images/logo.png') }}" alt="user photo"> -->
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
</svg>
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

            <footer class="fixed bottom-0 inset-x-0 z-40 bg-white border-t md:pl-56 text-slate-600">
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-sm">
                © 2025 NGIPA. All rights reserved.
              </div>
            </footer>
        </div>
    </body>
</html>
