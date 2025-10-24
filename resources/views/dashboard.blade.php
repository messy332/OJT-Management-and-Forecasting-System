<x-app-layout>
    <div class="py-6">
        <!-- Classic Header Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-700 mt-[-45px] shadow-lg mb-6">
            <div class="px-10 py-12">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-3">NextGen Internship Progress & Assessment</h1>
                        <p class="text-blue-100 text-lg">Comprehensive OJT Management System</p>
                    </div>
                    <div class="hidden md:block">
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-5 mr-2">
                            <div class="text-white text-sm">System Status</div>
                            <div class="text-white text-2xl font-bold">Active</div>
                            <div class="text-blue-200 text-xs">All systems operational</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Navigation Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <a href="{{ route('students.personal.index') }}" class="group">
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-all duration-300 border-l-4 border-blue-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600">Personal Information</h3>
                                <p class="text-sm text-gray-600">Manage student profiles</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>

            <a href="{{ route('students.school.index') }}" class="group">
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-all duration-300 border-l-4 border-green-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 group-hover:text-green-600">School Information</h3>
                                <p class="text-sm text-gray-600">Academic details</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>

            <a href="{{ route('students.ojt.index') }}" class="group">
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-all duration-300 border-l-4 border-purple-500">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 group-hover:text-purple-600">OJT Information</h3>
                                <p class="text-sm text-gray-600">Internship tracking</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>

            <a href="{{ route('students.attendance.today') }}" class="group">
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-all duration-300 border-l-4 border-orange-500">
                <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900 group-hover:text-orange-600">Attendance</h3>
                                <p class="text-sm text-gray-600">Time tracking</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- System Statistics -->
        <div class="bg-white rounded-lg shadow-md mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">System Overview</h3>
                    </div>
                    <span class="text-sm text-gray-500">Real-time statistics</span>
                </div>
            </div>
            <div class="p-6">

                <!-- Statistics Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Students -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-600 uppercase tracking-wide">Total Students</p>
                                <p class="text-3xl font-bold text-blue-900 mt-2">{{ number_format($metrics['total_students'] ?? 0) }}</p>
                                <p class="text-sm text-blue-700 mt-1">Registered students</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- OJT Completed -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 border border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600 uppercase tracking-wide">Completed OJT</p>
                                <p class="text-3xl font-bold text-green-900 mt-2">{{ number_format($metrics['ojt_completed'] ?? 0) }}</p>
                                <p class="text-sm text-green-700 mt-1">Successfully finished</p>
                            </div>
                            <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- OJT Ongoing -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-purple-600 uppercase tracking-wide">Ongoing OJT</p>
                                <p class="text-3xl font-bold text-purple-900 mt-2">{{ number_format($metrics['ojt_ongoing'] ?? 0) }}</p>
                                <p class="text-sm text-purple-700 mt-1">Currently active</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- OJT Pending -->
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-6 border border-orange-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-orange-600 uppercase tracking-wide">Pending OJT</p>
                                <p class="text-3xl font-bold text-orange-900 mt-2">{{ number_format($metrics['ojt_pending'] ?? 0) }}</p>
                                <p class="text-sm text-orange-700 mt-1">Awaiting start</p>
                            </div>
                            <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                            </div>
                        </div>
                        </div>
                    </div>

                <!-- Additional Statistics -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Supervisors</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($metrics['total_supervisors'] ?? 0) }}</p>
                            </div>
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Coordinators</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($metrics['total_coordinators'] ?? 0) }}</p>
                            </div>
                            <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Partner Offices</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($metrics['total_partner_offices'] ?? 0) }}</p>
                            </div>
                            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Completion Rate</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($metrics['avg_completion_pct'] ?? 0, 1) }}%</p>
                            </div>
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                        </div>
                        </div>
                    </div>

                <!-- Progress Overview -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Hours Progress</h4>
                            @php
                                $req = max(1, (int) ($metrics['total_required_hours'] ?? 0));
                                $ren = (int) ($metrics['total_hours_rendered'] ?? 0);
                                $pct = min(100, round(($ren / $req) * 100, 1));
                            @endphp
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-2">
                                    <span>Hours Rendered</span>
                                    <span>{{ number_format($ren) }} / {{ number_format($req) }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
                                </div>
                                <div class="text-center mt-2">
                                    <span class="text-2xl font-bold text-blue-600">{{ $pct }}%</span>
                                    <span class="text-sm text-gray-600 ml-2">Complete</span>
                            </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Status Summary</h4>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-medium text-gray-700">Completed</span>
                                </div>
                                <span class="text-lg font-bold text-green-600">{{ number_format($metrics['ojt_completed'] ?? 0) }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-medium text-gray-700">Incomplete</span>
                                </div>
                                <span class="text-lg font-bold text-yellow-600">{{ number_format($metrics['incomplete_ojts'] ?? 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                <!-- Analytics Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Status Distribution</h4>
                        <div class="h-64">
                            <canvas id="statusChart" aria-label="OJT Status Distribution" role="img"></canvas>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Students by Department</h4>
                        <div class="h-64">
                            <canvas id="deptChart" aria-label="Students per Department" role="img"></canvas>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Monthly Completions</h4>
                        <div class="h-64">
                            <canvas id="monthlyChart" aria-label="Monthly Completions" role="img"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      const statusData = @json($charts['status'] ?? []);
      const deptLabels = @json(($charts['departments']['labels'] ?? []));
      const deptValues = @json(($charts['departments']['values'] ?? []));
      const monthlyLabels = @json(($charts['monthly']['labels'] ?? []));
      const monthlyValues = @json(($charts['monthly']['values'] ?? []));

      if (document.getElementById('statusChart')) {
        new Chart(document.getElementById('statusChart'), {
          type: 'pie',
          data: {
            labels: Object.keys(statusData),
            datasets: [{
              data: Object.values(statusData),
              backgroundColor: ['#22c55e','#3b82f6','#a3e635'],
              borderWidth: 0
            }]
          },
          options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });
      }

      if (document.getElementById('deptChart')) {
        new Chart(document.getElementById('deptChart'), {
          type: 'bar',
          data: {
            labels: deptLabels,
            datasets: [{
              label: 'Students',
              data: deptValues,
              backgroundColor: '#3b82f6'
            }]
          },
          options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { precision:0 } } },
            plugins: { legend: { display: false } }
          }
        });
      }

      if (document.getElementById('monthlyChart')) {
        new Chart(document.getElementById('monthlyChart'), {
          type: 'line',
          data: {
            labels: monthlyLabels,
            datasets: [{
              label: 'Completions',
              data: monthlyValues,
              borderColor: '#22c55e',
              backgroundColor: 'rgba(34,197,94,0.2)',
              tension: 0.25,
              fill: true
            }]
          },
          options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
          }
        });
      }
    </script>
</x-app-layout>
