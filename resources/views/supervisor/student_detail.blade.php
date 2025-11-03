@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-6 shadow-lg">
                            <span class="text-white text-xl font-bold">
                                {{ substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1) }}{{ substr($student->schoolInformation->personalInformation->lname ?? '', 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">
                                {{ $student->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                                {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                            </h1>
                            <p class="text-gray-600 mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Student ID: {{ $student->student_id }}
                            </p>
                            <div class="mt-2">
                                <span class="px-3 py-1 text-sm font-semibold rounded-full
                                    @if($student->ojt_status == 'Completed') bg-green-100 text-green-800
                                    @elseif($student->ojt_status == 'Ongoing') bg-blue-100 text-blue-800
                                    @elseif($student->ojt_status == 'Pending') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $student->ojt_status }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('supervisor.students.attendance', $student->ojt_id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            View Attendance
                        </a>
                        <a href="{{ route('supervisor.evaluations.create', $student->ojt_id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            Create Evaluation
                        </a>

                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Student Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Personal Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Personal Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Full Name</label>
                                <p class="mt-1 text-sm text-gray-900">{{ ($student->schoolInformation->personalInformation->fname ?? '') }} {{ ($student->schoolInformation->personalInformation->lname ?? '') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Age</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->personalInformation->age ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Date of Birth</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->personalInformation->date_of_birth ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Gender</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->personalInformation->gender ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Email</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->personalInformation->email ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Contact Number</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->personalInformation->contact_number ?? '—' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-500">Address</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->personalInformation->address ?? '—' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                            Academic Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">School</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->school_name ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Department</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->department ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Course</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->course ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Year Level</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->year_level ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Semester</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->semester ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Section</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->section ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Student Type</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->student_type ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Academic Year</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->schoolInformation->academic_year ?? '—' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- OJT Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            OJT Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Assigned Office</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->assigned_office ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">OJT Status</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->ojt_status ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Start Date</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->ojt_start_date ? \Carbon\Carbon::parse($student->ojt_start_date)->format('M d, Y') : '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">End Date</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->ojt_end_date ? \Carbon\Carbon::parse($student->ojt_end_date)->format('M d, Y') : '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Required Hours</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->required_ojt_hours ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Hours Rendered</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->hours_rendered ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Supervisor</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->supervisor_fname ?? '—' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Coordinator</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->coordinator_fname ?? '—' }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-500">Skills Specialization</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $student->skills_specialization ?? '—' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Statistics and Recent Activity -->
            <div class="space-y-6">
                <!-- Attendance Summary -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Attendance Summary
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Attendance Rate</span>
                                <span class="text-lg font-semibold text-gray-900">{{ $attendanceStats['attendanceRate'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $attendanceStats['attendanceRate'] }}%"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="text-center p-3 bg-green-50 rounded-lg">
                                    <div class="text-green-600 font-semibold">{{ $attendanceStats['present'] }}</div>
                                    <div class="text-gray-600">Present</div>
                                </div>
                                <div class="text-center p-3 bg-yellow-50 rounded-lg">
                                    <div class="text-yellow-600 font-semibold">{{ $attendanceStats['late'] }}</div>
                                    <div class="text-gray-600">Late</div>
                                </div>
                                <div class="text-center p-3 bg-red-50 rounded-lg">
                                    <div class="text-red-600 font-semibold">{{ $attendanceStats['absent'] }}</div>
                                    <div class="text-gray-600">Absent</div>
                                </div>
                                <div class="text-center p-3 bg-blue-50 rounded-lg">
                                    <div class="text-blue-600 font-semibold">{{ $attendanceStats['excused'] }}</div>
                                    <div class="text-gray-600">Excused</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- OJT Progress -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            OJT Progress
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Completion</span>
                                <span class="text-lg font-semibold text-gray-900">{{ $attendanceStats['progressPct'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, $attendanceStats['progressPct']) }}%"></div>
                            </div>
                            <div class="text-sm text-gray-600">
                                <div class="flex justify-between">
                                    <span>Completed: {{ $attendanceStats['completed'] }} hrs</span>
                                    <span>Required: {{ $attendanceStats['required'] }} hrs</span>
                                </div>
                                <div class="mt-1">
                                    <span>Remaining: {{ $attendanceStats['remaining'] }} hrs</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Attendance -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Recent Attendance
                        </h3>
                        <div class="space-y-3">
                            @forelse($recentAttendance as $record)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            @if($record->time_in)
                                                {{ \Carbon\Carbon::parse($record->time_in)->format('g:i A') }}
                                            @endif
                                            @if($record->time_in && $record->time_out)
                                                - {{ \Carbon\Carbon::parse($record->time_out)->format('g:i A') }}
                                            @endif
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($record->ojt_status == 'Present') bg-green-100 text-green-800
                                        @elseif($record->ojt_status == 'Late') bg-yellow-100 text-yellow-800
                                        @elseif($record->ojt_status == 'Absent') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $record->ojt_status }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-sm">No attendance records yet</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection