@extends('layouts.app')

@section('content')
<div class="py-6 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Dashboard Container -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Dashboard Header -->
            <div class="bg-blue-600 overflow-hidden shadow-lg sm:rounded-2xl p-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center">
                        <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white mb-1">OJT Student Dashboard</h1>
                            <p class="text-blue-100 text-sm">Welcome back, {{ $student->fname }} {{ $student->lname }}!</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-blue-100 text-sm">{{ now()->format('l, F j, Y') }}</p>
                        <p class="text-white text-lg font-semibold" id="currentTime">{{ now()->format('g:i A') }}</p>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="p-6">

                <!-- Key Metrics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <!-- Hours Completed -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Hours Completed</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $ojt ? $ojt->hours_rendered ?? 0 : 0 }}<span class="text-lg text-gray-400">/{{ $ojt ? $ojt->required_ojt_hours ?? 500 : 500 }}</span></p>
                                <p class="text-xs text-gray-500 mt-1">Total hours logged</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
            </div>

                    <!-- Tasks Completed -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Tasks Completed</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $taskStats['completed'] }}<span class="text-lg text-gray-400">/{{ $taskStats['total'] }}</span></p>
                                <p class="text-xs text-gray-500 mt-1">Completed tasks</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Days Remaining -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Days Remaining</p>
                                @php
                                    $startDate = $ojt && $ojt->start_date ? $ojt->start_date : now();
                                    $endDate = $ojt && $ojt->end_date ? $ojt->end_date : now()->addDays(90);
                                    $daysRemaining = max(0, now()->diffInDays($endDate, false));
                                @endphp
                                <p class="text-3xl font-bold text-gray-900">{{ $daysRemaining }}</p>
                                <p class="text-xs text-gray-500 mt-1">Until completion</p>
                            </div>
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Progress -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Progress</p>
                                @php
                                    $progress = $ojt && $ojt->required_ojt_hours > 0 ? ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100 : 0;
                                @endphp
                                <p class="text-3xl font-bold text-gray-900">{{ number_format($progress, 0) }}%</p>
                                <p class="text-xs text-gray-500 mt-1">Overall completion</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                    <!-- My Tasks Status -->
                    <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200">
                        <div class="px-5 py-4 border-b border-gray-200 bg-white rounded-t-xl">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                My Tasks Status
                            </h3>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-center py-4">
                                <div class="relative" style="width: 240px; height: 240px;">
                                    <canvas id="tasksChart"></canvas>
                                </div>
                            </div>
                            <div class="flex items-center justify-center mt-4 gap-6">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                    <span class="text-sm font-medium text-gray-600">Completed</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                                    <span class="text-sm font-medium text-gray-600">In Progress</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weekly Hours Log -->
                    <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200">
                        <div class="px-5 py-4 border-b border-gray-200 bg-white rounded-t-xl">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Weekly Hours Log
                            </h3>
                        </div>
                        <div class="p-5 flex-1">
                            <div class="relative" style="height: 280px;">
                                <canvas id="hoursChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Attendance Management -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Attendance
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="space-y-3">
                                <a href="{{ route('ojt.attendance') }}" class="w-full flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">Check In/Out</p>
                                        <p class="text-sm text-gray-600">Record attendance</p>
                                    </div>
                                </a>
                                <a href="{{ route('ojt.attendance.print') }}" class="w-full flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">Print DTR</p>
                                        <p class="text-sm text-gray-600">Download records</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Task Management -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Tasks
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="space-y-3">
                                <a href="{{ route('ojt.tasks') }}" class="w-full flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <svg class="w-5 h-5 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">View My Tasks</p>
                                        <p class="text-sm text-gray-600">Manage assignments</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- System Announcements -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                </svg>
                                Announcements
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="space-y-3">
                                <a href="{{ route('announcements.index') }}" class="w-full flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">View Announcements</p>
                                        <p class="text-sm text-gray-600">Latest updates & news</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Update current time every second
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
        document.getElementById('currentTime').textContent = timeString;
    }
    setInterval(updateTime, 1000);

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
                backgroundColor: ['#E5E7EB', '#F97316'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true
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
                label: 'Hours',
                data: @json($weeklyHours),
                backgroundColor: '#3B82F6',
                borderRadius: 8,
                barThickness: 60
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 60,
                    ticks: {
                        stepSize: 15
                    },
                    grid: {
                        display: true,
                        color: '#F3F4F6'
                    }
                },
                x: {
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
@endsection
