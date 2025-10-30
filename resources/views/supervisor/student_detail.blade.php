<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            👨‍🎓 {{ __('Student Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Student Information</h3>
                        <a href="{{ route('supervisor.students') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                            ← Back to Students
                        </a>
                    </div>

                    @if($student->schoolInformation && $student->schoolInformation->personalInformation)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Personal Information -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h4>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Name:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->personalInformation->fname }} {{ $student->schoolInformation->personalInformation->lname }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Student ID:</span>
                                        <span class="text-gray-900">{{ $student->student_id }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Email:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->personalInformation->email ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Contact:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->personalInformation->contact_number ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- School Information -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">School Information</h4>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">School:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->school_name ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Course:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->course ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Year Level:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->year_level ?? 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Department:</span>
                                        <span class="text-gray-900">{{ $student->schoolInformation->department ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- OJT Information -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Information</h4>
                                <div class="space-y-3">
                                    <div>
                                        <span class="font-medium text-gray-700">Assigned Office:</span>
                                        <span class="text-gray-900">{{ $student->assigned_office }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Required Hours:</span>
                                        <span class="text-gray-900">{{ $student->required_ojt_hours }} hours</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Hours Rendered:</span>
                                        <span class="text-gray-900">{{ $student->hours_rendered }} hours</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Status:</span>
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            @if($student->ojt_status == 'Completed') bg-green-100 text-green-800
                                            @elseif($student->ojt_status == 'Ongoing') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $student->ojt_status }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Progress</h4>
                                @php
                                    $progress = $student->required_ojt_hours > 0 ? ($student->hours_rendered / $student->required_ojt_hours) * 100 : 0;
                                @endphp
                                <div class="space-y-3">
                                    <div>
                                        <div class="flex justify-between text-sm text-gray-700 mb-1">
                                            <span>Completion</span>
                                            <span>{{ number_format($progress, 1) }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min($progress, 100) }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Start Date:</span>
                                        <span class="text-gray-900">{{ $student->ojt_start_date ? \Carbon\Carbon::parse($student->ojt_start_date)->format('M d, Y') : 'N/A' }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">End Date:</span>
                                        <span class="text-gray-900">{{ $student->ojt_end_date ? \Carbon\Carbon::parse($student->ojt_end_date)->format('M d, Y') : 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex space-x-4">
                            <a href="{{ route('supervisor.attendance.student', $student->ojt_id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                📅 View Attendance
                            </a>
                            <a href="{{ route('supervisor.evaluations.create', $student->ojt_id) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                📝 Create Evaluation
                            </a>
                            <a href="{{ route('supervisor.reports.detail', $student->ojt_id) }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                                📊 Generate Report
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>Student information not found or incomplete.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>