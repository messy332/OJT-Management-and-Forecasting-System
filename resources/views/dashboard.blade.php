<x-app-layout>
    <div class="py-6">
        <!-- Classic Header Section -->
        <div class="bg-gradient-to-r from-blue-900 to-blue-700 mt-[-45px] shadow-lg mb-6">
            <div class="px-10 py-12">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-3">NextGen Internship Progress & Assessment</h1>
                        <p class="text-blue-100 text-lg">
                            @if(auth()->user()->isSuperAdmin())
                                Comprehensive OJT Management System
                            @elseif(auth()->user()->isSupervisor())
                                Supervisor Dashboard - {{ auth()->user()->name }}
                            @elseif(auth()->user()->isCoordinator())
                                Coordinator Dashboard - {{ auth()->user()->name }}
                            @else
                                OJT Student Portal - {{ auth()->user()->name }}
                            @endif
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-5 mr-2">
                            <div class="text-white text-sm">
                                @if(auth()->user()->isSuperAdmin())
                                    System Status
                                @elseif(auth()->user()->isSupervisor())
                                    Supervisor Status
                                @elseif(auth()->user()->isCoordinator())
                                    Coordinator Status
                                @else
                                    Student Status
                                @endif
                            </div>
                            <div class="text-white text-2xl font-bold">Active</div>
                            <div class="text-blue-200 text-xs">
                                @if(auth()->user()->isSuperAdmin())
                                    All systems operational
                                @elseif(auth()->user()->isSupervisor())
                                    Managing assigned students
                                @elseif(auth()->user()->isCoordinator())
                                    Coordinating OJT programs
                                @else
                                    Tracking internship progress
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                        <h3 class="text-lg font-semibold text-gray-900">
                            @if(auth()->user()->isSuperAdmin())
                                System Overview
                            @elseif(auth()->user()->isSupervisor())
                                Supervisor Overview
                            @elseif(auth()->user()->isCoordinator())
                                Coordinator Overview
                            @else
                                Student Overview
                            @endif
                        </h3>
                    </div>
                    <span class="text-sm text-gray-500">
                        @if(auth()->user()->isSuperAdmin())
                            Real-time statistics
                        @elseif(auth()->user()->isSupervisor())
                            Assigned students data
                        @elseif(auth()->user()->isCoordinator())
                            Program coordination data
                        @else
                            Personal progress data
                        @endif
                    </span>
                </div>
            </div>
            <div class="p-6">

                <!-- Statistics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @if(auth()->user()->isSuperAdmin())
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
                    @elseif(auth()->user()->isSupervisor())
                    <!-- Assigned Students -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-600 uppercase tracking-wide">Assigned Students</p>
                                <p class="text-3xl font-bold text-blue-900 mt-2">{{ number_format($metrics['total_assigned'] ?? 0) }}</p>
                                <p class="text-sm text-blue-700 mt-1">Under supervision</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- My Progress -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-blue-600 uppercase tracking-wide">My Progress</p>
                                <p class="text-3xl font-bold text-blue-900 mt-2">{{ number_format($metrics['my_progress'] ?? 0) }}%</p>
                                <p class="text-sm text-blue-700 mt-1">OJT completion</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- OJT Completed -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 border border-green-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-green-600 uppercase tracking-wide">OJT Completed</p>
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

                    @if(auth()->user()->isSuperAdmin())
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
                    @elseif(auth()->user()->isSupervisor())
                    <!-- Completed Students -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-purple-600 uppercase tracking-wide">Completed</p>
                                <p class="text-3xl font-bold text-purple-900 mt-2">{{ number_format($metrics['completed_students'] ?? 0) }}</p>
                                <p class="text-sm text-purple-700 mt-1">Successfully finished</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- My Attendance -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-purple-600 uppercase tracking-wide">Attendance Rate</p>
                                <p class="text-3xl font-bold text-purple-900 mt-2">{{ number_format($metrics['my_attendance'] ?? 0) }}%</p>
                                <p class="text-sm text-purple-700 mt-1">This month</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(auth()->user()->isSuperAdmin())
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
                    @elseif(auth()->user()->isSupervisor())
                    <!-- Pending Approvals -->
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-6 border border-orange-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-orange-600 uppercase tracking-wide">Pending Approvals</p>
                                <p class="text-3xl font-bold text-orange-900 mt-2">{{ number_format($metrics['pending_approvals'] ?? 0) }}</p>
                                <p class="text-sm text-orange-700 mt-1">Attendance reviews</p>
                            </div>
                            <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- My Tasks -->
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-6 border border-orange-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-orange-600 uppercase tracking-wide">My Tasks</p>
                                <p class="text-3xl font-bold text-orange-900 mt-2">{{ number_format($metrics['my_tasks'] ?? 0) }}</p>
                                <p class="text-sm text-orange-700 mt-1">Assigned tasks</p>
                            </div>
                            <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @endif

                <!-- Additional Statistics -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                    @if(auth()->user()->isSuperAdmin())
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
                    @elseif(auth()->user()->isSupervisor())
                    <!-- Quick Actions for Supervisor -->
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Quick Actions</p>
                                <div class="mt-2 space-y-1">
                                    <a href="{{ route('supervisor.attendance') }}" class="text-xs text-blue-600 hover:text-blue-800 block">Review Attendance</a>
                                    <a href="{{ route('supervisor.evaluations') }}" class="text-xs text-green-600 hover:text-green-800 block">Evaluate Students</a>
                                </div>
                            </div>
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Student Quick Actions -->
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Quick Actions</p>
                                <div class="mt-2 space-y-1">
                                    <a href="{{ route('students.attendance.today') }}" class="text-xs text-blue-600 hover:text-blue-800 block">Log Attendance</a>
                                    <a href="{{ route('profile.edit') }}" class="text-xs text-green-600 hover:text-green-800 block">Update Profile</a>
                                </div>
                            </div>
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @endif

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
                    @if(auth()->user()->isSuperAdmin())
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Hours Progress</h4>
                    @elseif(auth()->user()->isSupervisor())
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Assigned Students Progress</h4>
                    @else
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">My OJT Progress</h4>
                    @endif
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
                @if(auth()->user()->isSuperAdmin())
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Status Distribution</h4>
                @elseif(auth()->user()->isSupervisor())
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Assigned Students Overview</h4>
                @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">My Performance</h4>
                @endif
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
              backgroundColor: ['#22c55e', '#f97316', '#8b5cf6'],
              borderColor: '#ffffff',
              borderWidth: 2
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
              backgroundColor: deptLabels.map((_, i) => ([
                '#22c55e', // green
                '#f97316', // orange
                '#8b5cf6', // purple
                '#06b6d4', // cyan
                '#14b8a6', // teal
                '#f43f5e'  // rose
              ])[i % 6]),
              borderColor: '#ffffff',
              borderWidth: 1
            }]
          },
          options: {
            responsive: true,
            scales: {
              y: {
                beginAtZero: true,
                ticks: { precision:0 },
                grid: { color: 'rgba(148, 163, 184, 0.2)' }
              },
              x: {
                grid: { display: false }
              }
            },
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
