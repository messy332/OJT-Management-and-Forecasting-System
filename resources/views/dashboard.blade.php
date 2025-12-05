@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Farm Monitoring Dashboard</h1>
    </div>

    <!-- Search Bar -->
    <div class="mb-8">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" id="dashboardSearch" 
                   class="block w-full pl-10 pr-3 py-3 border border-gray-900 hover:border-gray-700 rounded-lg leading-5 bg-white placeholder-gray-900 focus:outline-none focus:placeholder-gray-900 focus:ring-2 focus:ring-gray-900 focus:border-gray-900 sm:text-sm" 
                   placeholder="Search farmers, crops, varieties, or activities...">
        </div>
        <div id="searchResults" class="hidden mt-2 bg-white rounded-lg shadow-lg border border-gray-200 max-h-96 overflow-y-auto"></div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Farmers</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_farmers']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Crops</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['active_crops']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Farm Area</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_farm_area'], 1) }} ha</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Yield</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_yield']) }} kg</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Recent Activities -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Activities</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentLogs->take(5) as $log)
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $log->crop->farmer->name }} - {{ $log->crop->crop_name }}
                                </p>
                                <p class="text-sm text-gray-500 truncate">{{ Str::limit($log->description, 40) }}</p>
                                <p class="text-xs text-gray-400">{{ $log->log_date->format('M j, Y') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No recent activities</p>
                    @endforelse
                </div>
                <div class="mt-4">
                    <a href="{{ route('progress-logs.index') }}" class="text-green-600 hover:text-green-900 text-sm font-medium">
                        View all activities →
                    </a>
                </div>
            </div>
        </div>

        <!-- Crops Needing Attention -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Crops Needing Attention</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($cropsNeedingAttention as $crop)
                        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $crop->crop_name }}</p>
                                <p class="text-sm text-gray-500">{{ $crop->farmer->name }}</p>
                                <p class="text-xs text-yellow-600">No activity in 7+ days</p>
                            </div>
                            <a href="{{ route('crops.show', $crop) }}" class="text-yellow-600 hover:text-yellow-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">All crops are up to date!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Upcoming Harvests -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Upcoming Harvests</h2>
                <p class="text-xs text-gray-500">Next 30 Days</p>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($upcomingHarvests as $crop)
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $crop->farmer->name }}</p>
                                <p class="text-xs text-gray-500">{{ $crop->crop_name }} ({{ $crop->variety }})</p>
                                <p class="text-xs text-green-600 mt-1">{{ $crop->expected_harvest_date->format('M j, Y') }}</p>
                                <p class="text-xs text-gray-400">{{ abs($crop->days_to_harvest) }} days left</p>
                            </div>
                            <a href="{{ route('crops.show', $crop) }}" class="text-green-600 hover:text-green-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No harvests in next 30 days</p>
                    @endforelse
                </div>
                @if($upcomingHarvests->count() > 0)
                    <div class="mt-4">
                        <a href="{{ route('crops.index') }}" class="text-green-600 hover:text-green-900 text-sm font-medium">
                            View all crops →
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Charts -->
    <!-- Activity Chart - Full Width -->

    <!-- Bar Chart - Top 10 Most Planted Rice Varieties (Below Report Cards) -->
    <div class="bg-white rounded-lg shadow p-6 mt-8 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Top 10 Most Planted Rice Varieties</h2>
            <span class="text-xs text-gray-500">By number of plantings</span>
        </div>
        <canvas id="topRiceVarietiesBarChart" height="100"></canvas>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Activity (last 6 months)</h2>
        </div>
        <canvas id="areaChart" height="100"></canvas>
    </div>

    <!-- Other Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Bar Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Key Metrics</h2>
            </div>
            <canvas id="barChart" height="160"></canvas>
        </div>

        <!-- Pie Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Composition</h2>
            </div>
            <canvas id="pieChart" height="160"></canvas>
        </div>
    </div>

    <!-- New Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Pie Chart - Gender Distribution -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Farmer Gender Distribution</h2>
            </div>
            <div class="flex justify-center">
                <canvas id="genderPieChart" height="200"></canvas>
            </div>
        </div>

        <!-- Pie Chart - Activity Type Distribution -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Activity Type Distribution</h2>
            </div>
            <div class="flex justify-center">
                <canvas id="activityPieChart" height="200"></canvas>
            </div>
        </div>
    </div>

    
</div>
@push('scripts')
<script type="application/json" id="dashboard-stats-json">
{!! json_encode([
  'stats' => $stats,
  'genderStats' => $genderStats,
  'activityStats' => $activityStats,
  'cropHectares' => $cropHectares,
  'topRiceVarieties' => $topRiceVarieties,
  'recentMonths' => $recentMonths,
]) !!}
</script>
@vite('resources/js/dashboard.js')
@endpush
@endsection