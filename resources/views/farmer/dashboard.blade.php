@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Dashboard Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Farm Dashboard</h1>
        <p class="text-gray-600 mt-1">Welcome back, {{ $farmer->name }}</p>
        
        <!-- Search Bar -->
        <div class="mt-4">
            <div class="relative">
                <input type="text" 
                       placeholder="Search crops, activities..." 
                       class="w-full px-4 py-2 pl-10 pr-4 border border-gray-900 rounded-lg focus:outline-none focus:ring-2 ">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Crops</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_crops'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Crops</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['active_crops'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Area</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_area'], 1) }} ha</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Avg Growth</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['avg_growth_stage'], 1) }}/10</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Activity</h2>
        <div class="space-y-4">
            @forelse($recentActivities->take(5) as $activity)
                <div class="flex items-start space-x-3 pb-4 border-b border-gray-100 last:border-0">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-900">{{ $activity->crop->crop_name }} - {{ $activity->crop->variety }}</p>
                            <span class="text-xs text-gray-500">{{ $activity->log_date->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ \App\Models\ProgressLog::getActivityTypes()[$activity->activity_type] ?? $activity->activity_type }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1">{{ Str::limit($activity->description, 80) }}</p>
                        <div class="flex items-center mt-2 space-x-4">
                            <span class="text-xs text-gray-500">Growth Stage: {{ $activity->growth_stage }}/10</span>
                            @if($activity->weather_condition)
                                <span class="text-xs text-gray-500">Weather: {{ ucfirst($activity->weather_condition) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-8">No recent activities recorded</p>
            @endforelse
        </div>
        @if($recentActivities->count() > 0)
            <div class="mt-4 text-center">
                <a href="{{ route('farmer.progress-logs.index') }}" class="text-green-600 hover:text-green-900 text-sm font-medium">
                    View all activities →
                </a>
            </div>
        @endif
    </div>

    <!-- Farm Status Graph -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Farm Status (Last 6 Months)</h2>
        <div class="h-64">
            <canvas id="farmStatusChart"></canvas>
        </div>
    </div>

    <!-- Activity Types by Growth Rate -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Activity Types by Average Growth Rate (1-10)</h2>
        <div class="h-80">
            <canvas id="activityGrowthChart"></canvas>
        </div>
    </div>

    <!-- Farm Area Utilization -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Farm Area Utilization</h2>
        <div class="h-80 flex items-center justify-center">
            <canvas id="areaUtilizationChart"></canvas>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-4 text-center">
            <div class="p-3 bg-green-50 rounded-lg">
                <p class="text-sm text-gray-600">Planted Area</p>
                <p class="text-2xl font-bold text-green-600">{{ number_format($areaUtilization['planted'], 2) }} ha</p>
            </div>
            <div class="p-3 bg-blue-50 rounded-lg">
                <p class="text-sm text-gray-600">Available Area</p>
                <p class="text-2xl font-bold text-blue-600">{{ number_format($areaUtilization['available'], 2) }} ha</p>
            </div>
        </div>
    </div>

    <!-- My Crops Summary -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">My Crops</h2>
            <a href="{{ route('farmer.crops.index') }}" 
               class="text-green-600 hover:text-green-800 text-sm font-medium">
                View All →
            </a>
        </div>

        @if($crops->isEmpty())
            <p class="text-gray-500 text-center py-8">No crops registered yet.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($crops->take(6) as $crop)
                    <div class="border rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-semibold text-gray-900">{{ $crop->crop_name }}</h3>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $crop->status === 'planted' ? 'bg-blue-100 text-blue-800' : 
                                   ($crop->status === 'growing' ? 'bg-green-100 text-green-800' : 
                                   ($crop->status === 'harvested' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst($crop->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3">{{ $crop->variety }}</p>
                        <div class="space-y-1 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Area:</span>
                                <span class="font-medium">{{ $crop->area_planted }} ha</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Season:</span>
                                <span class="font-medium">{{ ucfirst($crop->season) }}</span>
                            </div>
                            @if($crop->latestProgressLog)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Growth:</span>
                                    <span class="font-medium">{{ $crop->latestProgressLog->growth_stage }}/10</span>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-gray-600">Progress:</span>
                                <span class="font-medium">{{ $crop->progress_percentage }}%</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Farm Status Chart (Line Chart)
    const farmStatusCtx = document.getElementById('farmStatusChart').getContext('2d');
    const farmStatusData = @json($farmStatusData);
    
    new Chart(farmStatusCtx, {
        type: 'line',
        data: {
            labels: Object.keys(farmStatusData),
            datasets: [{
                label: 'Average Growth Stage',
                data: Object.values(farmStatusData),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    title: {
                        display: true,
                        text: 'Growth Stage (1-10)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Activity Growth Chart (Vertical Bar Chart)
    const activityGrowthCtx = document.getElementById('activityGrowthChart').getContext('2d');
    const activityGrowthData = @json($activityByGrowth);
    
    new Chart(activityGrowthCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(activityGrowthData),
            datasets: [{
                label: 'Average Growth Rate',
                data: Object.values(activityGrowthData),
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(234, 179, 8, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(20, 184, 166, 0.8)',
                    'rgba(251, 146, 60, 0.8)',
                    'rgba(99, 102, 241, 0.8)',
                    'rgba(132, 204, 22, 0.8)'
                ],
                borderColor: [
                    'rgb(59, 130, 246)',
                    'rgb(34, 197, 94)',
                    'rgb(234, 179, 8)',
                    'rgb(239, 68, 68)',
                    'rgb(168, 85, 247)',
                    'rgb(236, 72, 153)',
                    'rgb(20, 184, 166)',
                    'rgb(251, 146, 60)',
                    'rgb(99, 102, 241)',
                    'rgb(132, 204, 22)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    title: {
                        display: true,
                        text: 'Growth Rate (1-10)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Activity Type'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Farm Area Utilization Chart (Line Chart)
    const areaUtilizationCtx = document.getElementById('areaUtilizationChart').getContext('2d');
    const areaUtilizationData = @json($areaUtilization);
    
    new Chart(areaUtilizationCtx, {
        type: 'line',
        data: {
            labels: ['Planted Area', 'Available Area'],
            datasets: [{
                label: 'Area (hectares)',
                data: [areaUtilizationData.planted, areaUtilizationData.available],
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: ['rgb(34, 197, 94)', 'rgb(59, 130, 246)'],
                pointBorderColor: ['rgb(34, 197, 94)', 'rgb(59, 130, 246)'],
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Area (hectares)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Area Type'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed.y + ' ha';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
