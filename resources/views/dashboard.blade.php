@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            Welcome back, {{ Auth::user()->name }}! 👋
                        </h2>
                        <p class="text-gray-600 mt-1">
                            @if(Auth::user()->role)
                                Role: {{ Auth::user()->role->name }}
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</p>
                        <p class="text-sm text-gray-500">{{ now()->format('g:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 text-lg">👨‍🎓</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Total Students</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['total_students']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 text-lg">✅</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Completed OJT</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['ojt_completed']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                <span class="text-yellow-600 text-lg">⏳</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Ongoing OJT</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['ojt_ongoing']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <span class="text-purple-600 text-lg">📊</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Completion Rate</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['avg_completion_pct'], 1) }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Status Distribution Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">OJT Status Distribution</h3>
                    <div class="h-64">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Department Distribution Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Students by Department</h3>
                    <div class="h-64">
                        <canvas id="departmentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @if(Auth::user()->isSuperAdmin())
                        <a href="{{ route('admin.users') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200">
                            <span class="text-blue-600 text-2xl mr-3">👥</span>
                            <div>
                                <p class="font-medium text-blue-900">Manage Users</p>
                                <p class="text-sm text-blue-600">Add, edit, or remove users</p>
                            </div>
                        </a>
                        <a href="{{ route('students.personal.index') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-200">
                            <span class="text-green-600 text-2xl mr-3">👩‍🎓</span>
                            <div>
                                <p class="font-medium text-green-900">Students Management</p>
                                <p class="text-sm text-green-600">Manage all OJT students</p>
                            </div>
                        </a>
                    @elseif(Auth::user()->isSupervisor())
                        <a href="{{ route('supervisor.students') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200">
                            <span class="text-blue-600 text-2xl mr-3">👨‍🎓</span>
                            <div>
                                <p class="font-medium text-blue-900">My Students</p>
                                <p class="text-sm text-blue-600">View assigned students</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.attendance') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-200">
                            <span class="text-green-600 text-2xl mr-3">📅</span>
                            <div>
                                <p class="font-medium text-green-900">Attendance</p>
                                <p class="text-sm text-green-600">Monitor attendance</p>
                            </div>
                        </a>
                    @elseif(Auth::user()->isCoordinator())
                        <a href="{{ route('coordinator.assignments.index') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200">
                            <span class="text-blue-600 text-2xl mr-3">👥</span>
                            <div>
                                <p class="font-medium text-blue-900">Assignments</p>
                                <p class="text-sm text-blue-600">Manage student assignments</p>
                            </div>
                        </a>
                        <a href="{{ route('coordinator.companies') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-200">
                            <span class="text-green-600 text-2xl mr-3">🏢</span>
                            <div>
                                <p class="font-medium text-green-900">Companies</p>
                                <p class="text-sm text-green-600">Manage partner companies</p>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('students.personal.index') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200">
                            <span class="text-blue-600 text-2xl mr-3">👤</span>
                            <div>
                                <p class="font-medium text-blue-900">Personal Info</p>
                                <p class="text-sm text-blue-600">View your information</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.attendance') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-200">
                            <span class="text-green-600 text-2xl mr-3">📅</span>
                            <div>
                                <p class="font-medium text-green-900">All Attendance</p>
                                <p class="text-sm text-green-600">Comprehensive attendance tracking</p>
                            </div>
                        </a>
                    @endif
                    
                    <a href="{{ route('help') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition duration-200">
                        <span class="text-purple-600 text-2xl mr-3">❓</span>
                        <div>
                            <p class="font-medium text-purple-900">Help & Support</p>
                            <p class="text-sm text-purple-600">Get assistance</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Ongoing', 'Pending'],
            datasets: [{
                data: [
                    {{ $charts['status']['Completed'] }},
                    {{ $charts['status']['Ongoing'] }},
                    {{ $charts['status']['Pending'] }}
                ],
                backgroundColor: [
                    '#10B981',
                    '#F59E0B',
                    '#EF4444'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Department Distribution Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(deptCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($charts['departments']['labels']) !!},
            datasets: [{
                label: 'Students',
                data: {!! json_encode($charts['departments']['values']) !!},
                backgroundColor: '#3B82F6',
                borderColor: '#1D4ED8',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endsection