<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Access denied</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center px-4">
    <main class="max-w-md rounded-xl border border-slate-200 bg-white p-8 text-center shadow-lg">
        <h1 class="text-2xl font-semibold text-slate-900">Access denied</h1>
        <p class="mt-3 text-slate-600">You are not authorized to perform this action.</p>
        <a href="{{ route('dashboard') }}" class="mt-6 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white">
            Return to dashboard
        </a>
    </main>
    <x-notifications />
</body>
</html>
