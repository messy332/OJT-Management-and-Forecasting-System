<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QR Attendance System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-8">
                    <h1 class="text-xl font-bold">NGIPA</h1>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('attendance.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">
                            📊 Attendance
                        </a>
                        <a href="{{ route('students.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">
                            👥 Students
                        </a>
                    </div>
                </div>
                {{-- <div class="text-sm">
                    {{ now()->format('F d, Y - h:i A') }}
                </div> --}}
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8 pb-24">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4 mt-12 fixed bottom-0 left-0 right-0">
        <p>&copy; {{ date('Y') }} QR Attendance System - OJT Management</p>
    </footer>

    @stack('scripts')
</body>
</html>