@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">👨‍🎓 My Students</h2>
                        <p class="text-gray-600 mt-1">Manage and monitor your assigned OJT students</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('students.personal.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                            ➕ Add New Student
                        </a>
                    </div>
                </div>

                @if($students->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($students as $student)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                                <span class="text-blue-600 font-semibold">
                                                    {{ substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $student->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                                                    {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                                                </div>
                                                <div class="text-sm text-gray-500">{{ $student->student_id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $student->schoolInformation->course ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $student->schoolInformation->year_level ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $student->assigned_office }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($student->ojt_status == 'Completed') bg-green-100 text-green-800
                                            @elseif($student->ojt_status == 'Ongoing') bg-blue-100 text-blue-800
                                            @elseif($student->ojt_status == 'Pending') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $student->ojt_status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $progress = $student->required_ojt_hours > 0 ? ($student->hours_rendered / $student->required_ojt_hours) * 100 : 0;
                                        @endphp
                                        <div class="flex items-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min($progress, 100) }}%"></div>
                                            </div>
                                            <span class="text-sm text-gray-600">{{ number_format($progress, 1) }}%</span>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $student->hours_rendered }}/{{ $student->required_ojt_hours }} hrs
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" 
                                           class="text-blue-600 hover:text-blue-900">View</a>
                                        <a href="{{ route('supervisor.attendance.student', $student->ojt_id) }}" 
                                           class="text-green-600 hover:text-green-900">Attendance</a>
                                        <a href="{{ route('supervisor.evaluations.create', $student->ojt_id) }}" 
                                           class="text-purple-600 hover:text-purple-900">Evaluate</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $students->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-gray-400 text-4xl">👨‍🎓</span>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Students Assigned</h3>
                        <p class="text-gray-600 mb-6">You don't have any students assigned to you yet.</p>
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('students.personal.create') }}" 
                               class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                                ➕ Add New Student
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection