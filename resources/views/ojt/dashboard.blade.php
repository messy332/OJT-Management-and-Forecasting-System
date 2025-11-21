@extends('layouts.app')

@section('content')
<div class="py-6 bg-gray-50 min-h-screen">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <!-- Dashboard Header -->
        <div class="mb-6 animate-fade-in-down">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">OJT Student Dashboard</h1>
            <p class="text-gray-600 mb-4">Welcome back, <span class="font-semibold text-gray-800">{{ $student->fname }} {{ $student->lname }}</span></p>
            
            <!-- Search Bar -->
            <form id="dashboardSearchForm" class="relative w-full">
                <!-- Search Icon - Left -->
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                
                <input 
                    type="text" 
                    id="dashboardSearch"
                    name="search"
                    placeholder="Search dashboard (try: tasks, attendance, evaluation)..." 
                    class="w-full pl-12 pr-12 py-3 bg-transparent border border-black rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-black hover:border-black transition-all"
                >
            </form>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Hours Completed Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-100 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Hours Completed</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $ojt ? $ojt->hours_rendered ?? 0 : 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">of {{ $ojt ? $ojt->required_ojt_hours ?? 500 : 500 }} required</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tasks Completed Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-200 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Tasks Completed</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $taskStats['completed'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">of {{ $taskStats['total'] }} total tasks</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Days Remaining Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-300 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Days Remaining</p>
                        @php
                            $startDate = $ojt && $ojt->ojt_start_date ? $ojt->ojt_start_date : now();
                            $endDate = $ojt && $ojt->ojt_end_date ? $ojt->ojt_end_date : now()->addDays(90);
                            $daysRemaining = max(0, round(now()->diffInDays($endDate, false)));
                        @endphp
                        <p class="text-3xl font-bold text-gray-900">{{ $daysRemaining }}</p>
                        <p class="text-xs text-gray-500 mt-1">until completion</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Overall Progress Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-400 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Overall Progress</p>
                        @php
                            $progress = $ojt && $ojt->required_ojt_hours > 0 ? ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100 : 0;
                        @endphp
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($progress, 0) }}%</p>
                        <p class="text-xs text-gray-500 mt-1">program completion</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        </div>

        <!-- Content with side margins starts here -->
        <div class="mx-4 sm:mx-6 lg:mx-8">

            <!-- Task & Evaluation Management Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                <!-- Task Management Panel -->
                <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200 animate-fade-in-left delay-500 hover-lift">
                    <div class="px-5 py-4 border-b border-gray-200 bg-white rounded-t-xl">
                        <h3 class="text-base font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            My Tasks
                        </h3>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="grid grid-cols-4 gap-4 text-center mb-5">
                            <div class="border-r border-gray-300 last:border-r-0">
                                <div class="text-2xl font-bold text-blue-600">{{ $taskStats['assigned'] }}</div>
                                <div class="text-xs uppercase text-gray-500 font-medium">Assigned</div>
                            </div>
                            <div class="border-r border-gray-300 last:border-r-0">
                                <div class="text-2xl font-bold text-indigo-600">{{ $taskStats['in_progress'] }}</div>
                                <div class="text-xs uppercase text-gray-500 font-medium">In Progress</div>
                            </div>
                            <div class="border-r border-gray-300 last:border-r-0">
                                <div class="text-2xl font-bold text-green-600">{{ $taskStats['completed'] }}</div>
                                <div class="text-xs uppercase text-gray-500 font-medium">Completed</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-red-600">{{ $taskStats['overdue'] }}</div>
                                <div class="text-xs uppercase text-gray-500 font-medium">Overdue</div>
                            </div>
                        </div>

                        <div class="flex-1 mb-4">
                            @if($taskStats['overdue'] > 0)
                                <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                        </svg>
                                        <span class="text-sm text-red-800"><strong>{{ $taskStats['overdue'] }}</strong> tasks require immediate attention</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('ojt.tasks') }}" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            View All Tasks
                        </a>
                    </div>
                </div>

                <!-- Attendance & Evaluation Panel -->
                <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200 animate-fade-in-right delay-500 hover-lift">
                    <div class="px-5 py-4 border-b border-gray-200 bg-white rounded-t-xl">
                        <h3 class="text-base font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Attendance & Evaluation
                        </h3>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        @if(isset($attendanceStats))
                            <div class="grid grid-cols-3 gap-4 text-center mb-5">
                                <div class="border-r border-gray-300 last:border-r-0">
                                    <div class="text-2xl font-bold text-green-600">{{ $attendanceStats['present'] ?? 0 }}</div>
                                    <div class="text-xs uppercase text-gray-500 font-medium">Present</div>
                                </div>
                                <div class="border-r border-gray-300 last:border-r-0">
                                    <div class="text-2xl font-bold text-yellow-600">{{ $attendanceStats['late'] ?? 0 }}</div>
                                    <div class="text-xs uppercase text-gray-500 font-medium">Late</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-red-600">{{ $attendanceStats['absent'] ?? 0 }}</div>
                                    <div class="text-xs uppercase text-gray-500 font-medium">Absent</div>
                                </div>
                            </div>

                            @php
                                $totalDays = ($attendanceStats['present'] ?? 0) + ($attendanceStats['late'] ?? 0) + ($attendanceStats['absent'] ?? 0);
                                $attendanceRate = $totalDays > 0 ? 
                                    ((($attendanceStats['present'] ?? 0) + ($attendanceStats['late'] ?? 0)) / $totalDays) * 100 : 0;
                            @endphp

                            <div class="flex-1 mb-4">
                                <div class="flex justify-between text-sm text-gray-600 mb-2">
                                    <span class="font-medium">Attendance Rate</span>
                                    <span class="font-semibold">{{ number_format($attendanceRate, 1) }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-green-600 h-2.5 rounded-full transition-all" style="width: {{ $attendanceRate }}%"></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('ojt.attendance') }}" class="inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Attendance
                                </a>
                                <a href="{{ route('ojt.evaluation') }}" class="inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-orange-600 hover:bg-orange-700 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Evaluation
                                </a>
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <p class="font-medium">Attendance statistics not available</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Analytics Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <!-- Task Status Donut Chart -->
                <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-700 hover-lift">
                    <div class="px-5 py-4 bg-white border-b border-gray-200">
                        <h3 class="text-base font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            Task Status Distribution
                        </h3>
                    </div>
                    <div class="p-5">
                        <div class="h-64">
                            <canvas id="tasksChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Weekly Hours Bar Chart -->
                <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-700 hover-lift">
                    <div class="px-5 py-4 bg-white border-b border-gray-200">
                        <h3 class="text-base font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Weekly Hours Log
                        </h3>
                    </div>
                    <div class="p-5">
                        <div class="h-64">
                            <canvas id="hoursChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Dashboard Search Functionality
    document.getElementById('dashboardSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        // Simple search highlighting - can be expanded
        console.log('Searching for:', searchTerm);
    });

    // Tasks Donut Chart
    const tasksCtx = document.getElementById('tasksChart').getContext('2d');
    const completedTasks = {{ $taskStats['completed'] }};
    const inProgressTasks = {{ $taskStats['in_progress'] + $taskStats['assigned'] + $taskStats['submitted'] }};
    
    new Chart(tasksCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress'],
            datasets: [{
                data: [completedTasks, inProgressTasks],
                backgroundColor: ['#16a34a', '#ea580c'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#374151',
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: '#1f2937',
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false
                }
            }
        }
    });

    // Weekly Hours Bar Chart
    const hoursCtx = document.getElementById('hoursChart').getContext('2d');
    
    // Get weekly hours data (last 4 weeks)
    @php
        $weeklyHours = [];
        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = now()->subWeeks($i)->startOfWeek();
            $endOfWeek = now()->subWeeks($i)->endOfWeek();
            
            $hours = \App\Models\DailyTimeRecord::where('student_id', $student->student_id)
                ->whereBetween('date', [$startOfWeek, $endOfWeek])
                ->sum('total_hours') ?? 0;
            
            $weeklyHours[] = round($hours, 1);
        }
    @endphp
    
    new Chart(hoursCtx, {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Hours Rendered',
                data: @json($weeklyHours),
                backgroundColor: '#3b82f6',
                borderColor: '#3b82f6',
                borderWidth: 0,
                borderRadius: 6,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#6b7280'
                    },
                    grid: {
                        display: true,
                        color: '#e5e7eb',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#6b7280'
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: '#1f2937',
                    titleFont: {
                        size: 13,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 12
                    },
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' hours';
                        }
                    }
                }
            }
        }
    });
</script>

<style>
    @keyframes fade-in-down {
        0% {
            opacity: 0;
            transform: translateY(-10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fade-in-up {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fade-in-left {
        0% {
            opacity: 0;
            transform: translateX(-10px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fade-in-right {
        0% {
            opacity: 0;
            transform: translateX(10px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .animate-fade-in-down {
        animation: fade-in-down 0.5s ease-out;
    }

    .animate-fade-in-up {
        animation: fade-in-up 0.5s ease-out;
    }

    .animate-fade-in-left {
        animation: fade-in-left 0.5s ease-out;
    }

    .animate-fade-in-right {
        animation: fade-in-right 0.5s ease-out;
    }

    .delay-100 {
        animation-delay: 0.1s;
    }

    .delay-200 {
        animation-delay: 0.2s;
    }

    .delay-300 {
        animation-delay: 0.3s;
    }

    .delay-400 {
        animation-delay: 0.4s;
    }

    .delay-500 {
        animation-delay: 0.5s;
    }

    .delay-600 {
        animation-delay: 0.6s;
    }

    .delay-700 {
        animation-delay: 0.7s;
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .card-hover {
        transition: all 0.2s ease;
    }
</style>
@endsection
