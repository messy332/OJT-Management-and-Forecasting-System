<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900">Reports Overview</h3>
                        <span class="text-sm text-slate-500">Live summary of students and OJT statuses</span>
                    </div>

                    

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <p class="text-sm text-slate-600">Total Students</p>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['total_students'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                            <p class="text-sm text-slate-600">OJT Completed</p>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['ojt_completed'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <p class="text-sm text-slate-600">OJT Ongoing</p>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['ojt_ongoing'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                            <p class="text-sm text-slate-600">OJT Pending</p>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['ojt_pending'] ?? 0) }}</p>
                        </div>
                    </div>

                    <div class="mt-6 text-sm text-slate-600">
                        <p>Filters are applied to all counts. Reports and exports can be accessed from the Reports page (admin only) once enabled.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
