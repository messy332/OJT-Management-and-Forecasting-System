<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🧑‍💼 {{ __('Coordinator Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-gradient-to-r from-green-600 to-blue-600 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-white">
                    <h3 class="text-2xl font-bold mb-2">Welcome, {{ Auth::user()->name }}!</h3>
                    <p class="text-green-100">Manage internship coordination between schools and companies.</p>
                </div>
            </div>

            <!-- Metrics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm">👥</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Placements</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $metrics['total_placements'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm">🧑‍🏫</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Active Supervisors</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $metrics['active_supervisors'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm">🏢</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Partner Companies</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $metrics['partner_companies'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm">⏳</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pending Evaluations</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $metrics['pending_evaluations'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <a href="{{ route('coordinator.assignments') }}" class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                                <span class="text-blue-600 mr-3">👥</span>
                                <span class="text-blue-800 font-medium">Manage OJT Assignments</span>
                            </a>
                            <a href="{{ route('coordinator.attendance') }}" class="flex items-center p-3 bg-green-50 rounded-lg hover:bg-green-100 transition">
                                <span class="text-green-600 mr-3">📅</span>
                                <span class="text-green-800 font-medium">View Attendance Records</span>
                            </a>
                            <a href="{{ route('coordinator.companies') }}" class="flex items-center p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                                <span class="text-purple-600 mr-3">🏢</span>
                                <span class="text-purple-800 font-medium">Manage Companies</span>
                            </a>
                            <a href="{{ route('coordinator.announcements') }}" class="flex items-center p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
                                <span class="text-yellow-600 mr-3">📢</span>
                                <span class="text-yellow-800 font-medium">Post Announcements</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Coordinator Functions</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-gray-600 mr-3">📋</span>
                                    <span class="text-gray-800 font-medium">OJT Placements</span>
                                </div>
                                <span class="text-sm text-gray-500">{{ $metrics['total_placements'] }} active</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-gray-600 mr-3">🎯</span>
                                    <span class="text-gray-800 font-medium">Performance Tracking</span>
                                </div>
                                <span class="text-sm text-gray-500">Real-time</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-gray-600 mr-3">📊</span>
                                    <span class="text-gray-800 font-medium">Department Reports</span>
                                </div>
                                <a href="{{ route('coordinator.reports') }}" class="text-sm text-blue-600 hover:text-blue-800">View →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activities</h3>
                    <div class="text-center py-8 text-gray-500">
                        <p>No recent activities to display.</p>
                        <p class="text-sm mt-2">Activities will appear here as you manage OJT assignments and evaluations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>