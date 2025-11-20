@extends('layouts.app')

@section('content')
<div class="py-6 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Dashboard Container -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Dashboard Header -->
            <div class="bg-green-600 overflow-hidden shadow-lg sm:rounded-2xl p-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center">
                        <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white mb-1">Coordinator Dashboard</h1>
                            <p class="text-green-100 text-sm">Welcome back, {{ Auth::user()->name }}!</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-green-100 text-sm">{{ now()->format('l, F j, Y') }}</p>
                        <p class="text-white text-lg font-semibold" id="currentTime">{{ now()->format('g:i A') }}</p>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="p-6">

                <!-- Key Metrics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <!-- Total Students -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Students</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $metrics['total_students'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">Registered students</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Ongoing OJT Students -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Ongoing OJT Students</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $metrics['ongoing_students'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">Currently active</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Partner Companies -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Partner Companies</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $metrics['partner_companies'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">Active partners</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Students -->
                    <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Pending Students</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $metrics['pending_students'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">Awaiting assignment</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Quick Actions
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="space-y-3">
                                <!-- Manage Assignments -->
                                <a href="{{ route('coordinator.assignments.index') }}" class="w-full flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">OJT Assignments</p>
                                        <p class="text-sm text-gray-600">Manage placements</p>
                                    </div>
                                </a>
                                
                                <!-- View Attendance -->
                                <a href="{{ route('coordinator.attendance') }}" class="w-full flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">Attendance</p>
                                        <p class="text-sm text-gray-600">View records</p>
                                    </div>
                                </a>
                                
                                <!-- Manage Companies -->
                                <a href="{{ route('coordinator.companies.index') }}" class="w-full flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <svg class="w-5 h-5 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-900">Companies</p>
                                        <p class="text-sm text-gray-600">Manage partners</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- Skills Distribution Chart -->
                <div class="bg-white rounded-2xl shadow-sm p-8 mb-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            Skills Distribution Among OJT Students
                        </h3>
                        <span class="text-sm text-gray-500">Based on student profiles</span>
                    </div>
                    
                    @if(!empty($skillsData) && isset($skillsData['skills']) && count($skillsData['skills']) > 0)
                        <div>
                            <!-- Bar Chart -->
                            <div class="mb-6">
                                <canvas id="skillsBarChart" style="max-height: 400px;"></canvas>
                            </div>
                            
                            <!-- Stats Summary -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-6 border-t border-gray-200">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-green-600">{{ $skillsData['total_students'] }}</p>
                                    <p class="text-xs text-gray-600 mt-1">Total Students</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-blue-600">{{ count($skillsData['skills']) }}</p>
                                    <p class="text-xs text-gray-600 mt-1">Unique Skills</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-purple-600">{{ max($skillsData['skills']) }}</p>
                                    <p class="text-xs text-gray-600 mt-1">Most Common</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-orange-600">{{ number_format(array_sum($skillsData['skills']) / count($skillsData['skills']), 1) }}</p>
                                    <p class="text-xs text-gray-600 mt-1">Avg per Skill</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                </svg>
                            </div>
                            <p class="font-medium">No skills data available</p>
                            <p class="text-sm mt-2">Skills data will appear once students add their skills in their profiles.</p>
                        </div>
                    @endif
                </div>

                <!-- Office Distribution and Status Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Office Distribution Pie Chart -->
                    <div class="bg-white rounded-2xl shadow-sm p-8">
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Students by Office
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Distribution across offices</p>
                        </div>
                        
                        @if(!empty($officeData) && isset($officeData['offices']) && count($officeData['offices']) > 0)
                            <div class="flex items-center justify-center mb-4">
                                <div style="max-width: 350px; max-height: 350px;">
                                    <canvas id="officePieChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="space-y-2 max-h-48 overflow-y-auto">
                                    @foreach($officeData['offices'] as $index => $office)
                                        @php
                                            $count = $officeData['counts'][$index];
                                            $percentage = ($count / $officeData['total']) * 100;
                                        @endphp
                                        <div class="flex items-center justify-between text-sm">
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 rounded mr-2" id="office-legend-{{ $index }}"></div>
                                                <span class="text-gray-700">{{ $office }}</span>
                                            </div>
                                            <span class="font-semibold text-gray-900">{{ $count }} ({{ number_format($percentage, 1) }}%)</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-12 text-gray-500">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <p class="font-medium">No office data</p>
                                <p class="text-sm mt-2">Assign students to offices</p>
                            </div>
                        @endif
                    </div>

                    <!-- OJT Status Doughnut Chart -->
                    <div class="bg-white rounded-2xl shadow-sm p-8">
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                OJT Status Distribution
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Pending, Ongoing, and Completed</p>
                        </div>
                        
                        @if(!empty($statusData) && isset($statusData['statuses']) && count($statusData['statuses']) > 0)
                            <div class="flex items-center justify-center mb-4">
                                <div style="max-width: 350px; max-height: 350px;">
                                    <canvas id="statusDoughnutChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="grid grid-cols-3 gap-4 text-center">
                                    @foreach($statusData['statuses'] as $index => $status)
                                        @php
                                            $count = $statusData['counts'][$index];
                                            $percentage = ($count / $statusData['total']) * 100;
                                            $colorClass = $status == 'Completed' ? 'text-green-600' : 
                                                         ($status == 'Ongoing' ? 'text-blue-600' : 'text-yellow-600');
                                        @endphp
                                        <div>
                                            <p class="text-2xl font-bold {{ $colorClass }}">{{ $count }}</p>
                                            <p class="text-xs text-gray-600 mt-1">{{ $status }}</p>
                                            <p class="text-xs text-gray-500">({{ number_format($percentage, 1) }}%)</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-12 text-gray-500">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <p class="font-medium">No status data</p>
                                <p class="text-sm mt-2">Student status will appear here</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="bg-white rounded-2xl shadow-sm p-8">
                <div>
                    <div class="flex items-center justify-between mb-6 ">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Recent Student Distributions
                        </h3>
                        <span class="text-xs text-gray-500">Last updated assignments</span>
                    </div>
                    
                    @if(isset($recentStudents) && $recentStudents->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentStudents as $student)
                                <div class="flex items-start p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-gray-900 truncate">
                                                @if($student->schoolInformation && $student->schoolInformation->personalInformation)
                                                    {{ $student->schoolInformation->personalInformation->fname }} 
                                                    {{ $student->schoolInformation->personalInformation->lname }}
                                                @else
                                                    Unknown Student
                                                @endif
                                            </p>
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                {{ $student->ojt_status == 'Completed' ? 'bg-green-100 text-green-800' : 
                                                   ($student->ojt_status == 'Ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ $student->ojt_status }}
                                            </span>
                                        </div>
                                        <div class="mt-1 flex items-center text-xs text-gray-600">
                                            @if($student->assigned_office)
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                                <span class="font-medium">{{ $student->assigned_office }}</span>
                                            @else
                                                <span class="text-gray-400 italic">No office assigned</span>
                                            @endif
                                            
                                            @if($student->supervisor_fname && $student->supervisor_fname != 'Not Assigned')
                                                <span class="mx-2">•</span>
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                <span>{{ $student->supervisor_fname }}</span>
                                            @endif
                                        </div>
                                        <div class="mt-1 text-xs text-gray-400">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Updated {{ $student->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            
                            <div class="text-center pt-4 border-t border-gray-200">
                                <a href="{{ route('coordinator.students') }}" class="text-sm text-green-600 hover:text-green-800 font-medium inline-flex items-center">
                                    View All Students
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <p class="font-medium">No student distributions yet</p>
                            <p class="text-sm mt-2">Start assigning students to offices and supervisors to see activities here.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Student Search Section -->
            <div class="bg-white rounded-2xl shadow-sm p-8 mt-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search Students
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">Find students by name, office, or status</p>
                </div>

                <form action="{{ route('coordinator.students') }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Search Input -->
                        <div class="md:col-span-2">
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Student Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="search" 
                                       id="search" 
                                       class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors" 
                                       placeholder="Search by student name...">
                            </div>
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">OJT Status</label>
                            <select name="status" 
                                    id="status" 
                                    class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors">
                                <option value="">All Statuses</option>
                                <option value="Pending">Pending</option>
                                <option value="Ongoing">Ongoing</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Office Filter -->
                        <div class="md:col-span-2">
                            <label for="office" class="block text-sm font-medium text-gray-700 mb-2">Assigned Office</label>
                            <input type="text" 
                                   name="office" 
                                   id="office" 
                                   class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors" 
                                   placeholder="Filter by office name...">
                        </div>

                        <!-- Search Button -->
                        <div class="flex items-end">
                            <button type="submit" 
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Search
                            </button>
                        </div>
                    </div>

                    <!-- Quick Filter Buttons -->
                    <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-200">
                        <span class="text-sm font-medium text-gray-700 mr-2">Quick Filters:</span>
                        <a href="{{ route('coordinator.students', ['status' => 'Pending']) }}" 
                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 hover:bg-yellow-200 transition-colors">
                            Pending Students
                        </a>
                        <a href="{{ route('coordinator.students', ['status' => 'Ongoing']) }}" 
                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors">
                            Ongoing OJT
                        </a>
                        <a href="{{ route('coordinator.students', ['status' => 'Completed']) }}" 
                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200 transition-colors">
                            Completed
                        </a>
                        <a href="{{ route('coordinator.students') }}" 
                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 hover:bg-gray-200 transition-colors">
                            View All
                        </a>
                    </div>
                </form>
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

    // Skills Bar Chart
    @if(!empty($skillsData) && isset($skillsData['skills']) && count($skillsData['skills']) > 0)
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('skillsBarChart');
        
        // Prepare data
        const labels = {!! json_encode(array_keys($skillsData['skills'])) !!};
        const data = {!! json_encode(array_values($skillsData['skills'])) !!};
        const totalStudents = {{ $skillsData['total_students'] }};
        
        // Generate different colors for each bar
        const colorPalette = [
            'rgba(16, 185, 129, 0.8)',   // Green
            'rgba(59, 130, 246, 0.8)',   // Blue
            'rgba(168, 85, 247, 0.8)',   // Purple
            'rgba(249, 115, 22, 0.8)',   // Orange
            'rgba(236, 72, 153, 0.8)',   // Pink
            'rgba(234, 179, 8, 0.8)',    // Yellow
            'rgba(239, 68, 68, 0.8)',    // Red
            'rgba(20, 184, 166, 0.8)',   // Teal
            'rgba(139, 92, 246, 0.8)',   // Violet
            'rgba(34, 197, 94, 0.8)',    // Emerald
            'rgba(251, 146, 60, 0.8)',   // Amber
            'rgba(244, 63, 94, 0.8)',    // Rose
        ];
        
        const hoverColorPalette = [
            'rgba(16, 185, 129, 1)',     // Green
            'rgba(59, 130, 246, 1)',     // Blue
            'rgba(168, 85, 247, 1)',     // Purple
            'rgba(249, 115, 22, 1)',     // Orange
            'rgba(236, 72, 153, 1)',     // Pink
            'rgba(234, 179, 8, 1)',      // Yellow
            'rgba(239, 68, 68, 1)',      // Red
            'rgba(20, 184, 166, 1)',     // Teal
            'rgba(139, 92, 246, 1)',     // Violet
            'rgba(34, 197, 94, 1)',      // Emerald
            'rgba(251, 146, 60, 1)',     // Amber
            'rgba(244, 63, 94, 1)',      // Rose
        ];
        
        // Assign colors to each bar
        const backgroundColors = data.map((_, index) => colorPalette[index % colorPalette.length]);
        const hoverColors = data.map((_, index) => hoverColorPalette[index % hoverColorPalette.length]);
        
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Students',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(color => color.replace('0.8', '1')),
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: hoverColors,
                    hoverBorderColor: hoverColors
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 13,
                                weight: '500'
                            },
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                const label = context.dataset.label || '';
                                const value = context.parsed.y || 0;
                                const percentage = ((value / totalStudents) * 100).toFixed(1);
                                return label + ': ' + value + ' students (' + percentage + '%)';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        title: {
                            display: true,
                            text: 'Number of Students',
                            font: {
                                size: 13,
                                weight: '600'
                            },
                            padding: 10
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11
                            },
                            maxRotation: 45,
                            minRotation: 45
                        },
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        title: {
                            display: true,
                            text: 'Skills',
                            font: {
                                size: 13,
                                weight: '600'
                            },
                            padding: 10
                        }
                    }
                }
            }
        });
    });
    @endif

    // Office Distribution Pie Chart
    @if(!empty($officeData) && isset($officeData['offices']) && count($officeData['offices']) > 0)
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('officePieChart');
        
        const labels = {!! json_encode($officeData['offices']) !!};
        const data = {!! json_encode($officeData['counts']) !!};
        
        const colors = [
            '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
            '#EC4899', '#14B8A6', '#F97316', '#6366F1', '#84CC16'
        ];
        
        const chart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderColor: '#ffffff',
                    borderWidth: 2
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
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' students (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
        
        // Update legend colors
        labels.forEach((label, index) => {
            const legendElement = document.getElementById('office-legend-' + index);
            if (legendElement) {
                legendElement.style.backgroundColor = colors[index];
            }
        });
    });
    @endif

    // OJT Status Doughnut Chart
    @if(!empty($statusData) && isset($statusData['statuses']) && count($statusData['statuses']) > 0)
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('statusDoughnutChart');
        
        const labels = {!! json_encode($statusData['statuses']) !!};
        const data = {!! json_encode($statusData['counts']) !!};
        const total = {{ $statusData['total'] }};
        
        // Status-specific colors
        const statusColors = {
            'Pending': '#F59E0B',
            'Ongoing': '#3B82F6',
            'Completed': '#10B981'
        };
        
        const colors = labels.map(status => statusColors[status] || '#6B7280');
        
        // Plugin to display text in center
        const centerTextPlugin = {
            id: 'centerText',
            beforeDraw: function(chart) {
                const width = chart.width;
                const height = chart.height;
                const ctx = chart.ctx;
                ctx.restore();
                
                const fontSize = (height / 114).toFixed(2);
                ctx.font = 'bold ' + fontSize + "em sans-serif";
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#1F2937";
                
                const text = total;
                const textX = Math.round((width - ctx.measureText(text).width) / 2);
                const textY = height / 2 - 10;
                
                ctx.fillText(text, textX, textY);
                
                // Add label below number
                ctx.font = (fontSize * 0.5) + "em sans-serif";
                ctx.fillStyle = "#6B7280";
                const labelText = "Total";
                const labelX = Math.round((width - ctx.measureText(labelText).width) / 2);
                const labelY = height / 2 + 15;
                ctx.fillText(labelText, labelX, labelY);
                
                ctx.save();
            }
        };
        
        const chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '65%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' students (' + percentage + '%)';
                            }
                        }
                    }
                }
            },
            plugins: [centerTextPlugin]
        });
    });
    @endif
</script>
@endsection