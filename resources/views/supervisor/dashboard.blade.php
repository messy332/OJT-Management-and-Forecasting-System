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
                            🧑‍🏫 Supervisor Dashboard
                        </h2>
                        <p class="text-gray-600 mt-1">
                            Welcome back, {{ Auth::user()->name }}! Manage your assigned students and monitor their progress.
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
                            <p class="text-sm font-medium text-gray-500">Total Assigned</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $metrics['total_assigned'] }}</p>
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
                            <p class="text-sm font-medium text-gray-500">Active Students</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $metrics['active_students'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <span class="text-purple-600 text-lg">🎓</span>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Completed</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $metrics['completed_students'] }}</p>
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
                            <p class="text-sm font-medium text-gray-500">Pending Approvals</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $metrics['pending_approvals'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('supervisor.students') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-200">
                        <span class="text-blue-600 text-2xl mr-3">👨‍🎓</span>
                        <div>
                            <p class="font-medium text-blue-900">My Students</p>
                            <p class="text-sm text-blue-600">View assigned students</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('supervisor.attendance') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-200">
                        <span class="text-green-600 text-2xl mr-3">📅</span>
                        <div>
                            <p class="font-medium text-green-900">Attendance</p>
                            <p class="text-sm text-green-600">Monitor attendance</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('supervisor.evaluations') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition duration-200">
                        <span class="text-purple-600 text-2xl mr-3">📝</span>
                        <div>
                            <p class="font-medium text-purple-900">Evaluations</p>
                            <p class="text-sm text-purple-600">Create evaluations</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('students.personal.create') }}" class="flex items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition duration-200">
                        <span class="text-orange-600 text-2xl mr-3">➕</span>
                        <div>
                            <p class="font-medium text-orange-900">Add Student</p>
                            <p class="text-sm text-orange-600">Register new student</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Assigned Students -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Assigned Students</h3>
                        <a href="{{ route('supervisor.students') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
                    </div>
                    
                    @if($assignedStudents->count() > 0)
                        <div class="space-y-3">
                            @foreach($assignedStudents->take(5) as $student)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-blue-600 text-sm font-semibold">
                                                {{ substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">
                                                {{ $student->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                                                {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                                            </p>
                                            <p class="text-sm text-gray-600">{{ $student->student_id }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if($student->ojt_status == 'Completed') bg-green-100 text-green-800
                                            @elseif($student->ojt_status == 'Ongoing') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $student->ojt_status }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-gray-400 text-2xl">👨‍🎓</span>
                            </div>
                            <p>No students assigned yet.</p>
                            <p class="text-sm mt-2">Students will appear here once they are assigned to you.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Attendance -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Attendance</h3>
                        <a href="{{ route('supervisor.attendance') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
                    </div>
                    
                    @if($recentAttendance->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentAttendance->take(5) as $attendance)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-green-600 text-xs">📅</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">
                                                {{ $attendance->ojtInfomation->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                                                {{ $attendance->ojtInfomation->schoolInformation->personalInformation->lname ?? '' }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                {{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}
                                                @if($attendance->time_in)
                                                    - {{ \Carbon\Carbon::parse($attendance->time_in)->format('H:i') }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if($attendance->ojt_status == 'Present') bg-green-100 text-green-800
                                            @elseif($attendance->ojt_status == 'Late') bg-yellow-100 text-yellow-800
                                            @elseif($attendance->ojt_status == 'Absent') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $attendance->ojt_status ?? 'Unknown' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-gray-400 text-2xl">📅</span>
                            </div>
                            <p>No recent attendance records.</p>
                            <p class="text-sm mt-2">Attendance records will appear here once students start logging their attendance.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection