@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Farm Monitoring Dashboard</h1>
        <p class="text-gray-600 mt-2">Overview of all farming activities and progress</p>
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

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Area Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Activity (last 6 months)</h2>
            </div>
            <canvas id="areaChart" height="140"></canvas>
        </div>

        <!-- Bar Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Key Metrics</h2>
            </div>
            <canvas id="barChart" height="140"></canvas>
        </div>

        <!-- Pie Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Composition</h2>
            </div>
            <canvas id="pieChart" height="140"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activities -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Recent Activities</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentLogs as $log)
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
                                <p class="text-sm text-gray-500">{{ $log->description }}</p>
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
    </div>

    <!-- Upcoming Harvests -->
    @if($upcomingHarvests->count() > 0)
        <div class="mt-6 bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Upcoming Harvests (Next 30 Days)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Farmer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Crop</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expected Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days Left</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($upcomingHarvests as $crop)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $crop->farmer->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $crop->crop_name }} ({{ $crop->variety }})
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $crop->expected_harvest_date->format('M j, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ abs($crop->days_to_harvest) }} days
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('crops.show', $crop) }}" class="text-green-600 hover:text-green-900">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function() {
        const stats = @json($stats);
        const recentMonths = @json($recentLogs->map(fn($l)=>$l->log_date->format('Y-m'))->values());

        function lastNMonthLabels(n) {
            const labels = [];
            const d = new Date();
            d.setDate(1);
            for (let i = n - 1; i >= 0; i--) {
                const temp = new Date(d.getFullYear(), d.getMonth() - i, 1);
                labels.push(`${temp.getFullYear()}-${String(temp.getMonth()+1).padStart(2,'0')}`);
            }
            return labels;
        }

        // Area: count recent logs per month (last 6 months)
        const areaLabels = lastNMonthLabels(6);
        let areaData = areaLabels.map(m => recentMonths.filter(x => x === m).length);
        // Fallback demo data if empty
        if (!areaData.some(v => v > 0)) {
            areaData = [2, 3, 1, 4, 5, 2];
        }

        // Bar: key metrics
        const barLabels = ['Farmers', 'Active Crops', 'Total Logs', 'Farm Area (ha)'];
        let barData = [
            Number(stats.total_farmers || 0),
            Number(stats.active_crops || 0),
            Number(stats.total_logs || 0),
            Number(stats.total_farm_area || 0)
        ];
        if (!barData.some(v => v > 0)) {
            barData = [24, 56, 142, 38.5];
        }

        // Pie: composition from available counts
        const pieLabels = ['Farmers', 'Crops', 'Logs'];
        let pieData = [
            Number(stats.total_farmers || 0),
            Number(stats.active_crops || 0),
            Number(stats.total_logs || 0)
        ];
        if (!pieData.some(v => v > 0)) {
            pieData = [24, 56, 142];
        }

        // Create charts
        const areaCtx = document.getElementById('areaChart');
        if (areaCtx) {
            new Chart(areaCtx, {
                type: 'line',
                data: {
                    labels: areaLabels,
                    datasets: [{
                        label: 'Logs',
                        data: areaData,
                        fill: true,
                        borderColor: 'rgb(34,197,94)',
                        backgroundColor: 'rgba(34,197,94,0.15)',
                        tension: 0.3,
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
                }
            });
        }

        const barCtx = document.getElementById('barChart');
        if (barCtx) {
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: barLabels,
                    datasets: [{
                        label: 'Count',
                        data: barData,
                        backgroundColor: ['#22c55e','#06b6d4','#a855f7','#f59e0b']
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
                }
            });
        }

        const pieCtx = document.getElementById('pieChart');
        if (pieCtx) {
            new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: pieLabels,
                    datasets: [{
                        data: pieData,
                        backgroundColor: ['#22c55e','#06b6d4','#a855f7']
                    }]
                },
                options: {
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
    })();
</script>
@endpush
@endsection