@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">📝 Student Evaluations</h2>
                        <p class="text-gray-600 mt-1">Create and manage performance evaluations for your assigned students</p>
                    </div>
                </div>

                @if($students->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($students as $student)
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200">
                            <div class="p-6">
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-blue-600 font-semibold text-lg">
                                            {{ substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ $student->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                                            {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                                        </h3>
                                        <p class="text-sm text-gray-600">{{ $student->student_id }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2 mb-4">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Course:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->course ?? 'N/A' }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Office:</span>
                                        <span class="text-gray-900">{{ $student->assigned_office }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Status:</span>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if($student->ojt_status == 'Completed') bg-green-100 text-green-800
                                            @elseif($student->ojt_status == 'Ongoing') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $student->ojt_status }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                @php
                                    $progress = $student->required_ojt_hours > 0 ? ($student->hours_rendered / $student->required_ojt_hours) * 100 : 0;
                                @endphp
                                <div class="mb-4">
                                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                                        <span>Progress</span>
                                        <span>{{ number_format($progress, 1) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min($progress, 100) }}%"></div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $student->hours_rendered }}/{{ $student->required_ojt_hours }} hours completed
                                    </div>
                                </div>

                                <div class="flex space-x-2">
                                    <a href="{{ route('supervisor.evaluations.create', $student->ojt_id) }}" 
                                       class="flex-1 px-4 py-2 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 transition duration-200 text-sm">
                                        📝 Create Evaluation
                                    </a>
                                    <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" 
                                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200 text-sm">
                                        👁️ View
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-gray-400 text-4xl">📝</span>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Students to Evaluate</h3>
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