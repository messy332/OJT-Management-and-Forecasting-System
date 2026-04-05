<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                👩‍🎓 Student Details
            </h2>
            <a href="{{ route('students.personal.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Back to Students
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Student Profile Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mr-6">
                            <span class="text-2xl text-gray-600">{{ substr($student->fname, 0, 1) }}{{ substr($student->lname, 0, 1) }}</span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $student->fname }} {{ $student->lname }}</h3>
                            <p class="text-gray-600">{{ $student->student_id }}</p>
                            <div class="flex items-center mt-2">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    @if($student->ojt_status == 'Ongoing') bg-green-100 text-green-800
                                    @elseif($student->ojt_status == 'Pending') bg-yellow-100 text-yellow-800
                                    @elseif($student->ojt_status == 'Completed') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $student->ojt_status ?? 'No OJT' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="flex space-x-3 mb-6">
                        <a href="{{ route('hte.students.attendance', $student->per_id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            View Attendance
                        </a>
                        <a href="{{ route('hte.students.reports', $student->per_id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            View Reports
                        </a>
                        <a href="{{ route('students.edit', $student->per_id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Student
                        </a>
                    </div>
                </div>
            </div>

            <!-- Student Information Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Personal Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Full Name</label>
                                <p class="text-gray-900">{{ $student->fname }} {{ $student->mname ?? '' }} {{ $student->lname }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Student ID</label>
                                <p class="text-gray-900">{{ $student->student_id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Email</label>
                                <p class="text-gray-900">{{ $student->email ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Phone</label>
                                <p class="text-gray-900">{{ $student->phone ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Address</label>
                                <p class="text-gray-900">{{ $student->address ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- School Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">School Information</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">School</label>
                                <p class="text-gray-900">{{ $student->school_name ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Department</label>
                                <p class="text-gray-900">{{ $student->department ?? 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Course</label>
                                <p class="text-gray-900">{{ $student->course ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- OJT Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Information</h4>
                        @if($student->ojt_status)
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Status</label>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($student->ojt_status == 'Ongoing') bg-green-100 text-green-800
                                        @elseif($student->ojt_status == 'Pending') bg-yellow-100 text-yellow-800
                                        @elseif($student->ojt_status == 'Completed') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $student->ojt_status }}
                                    </span>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Supervisor</label>
                                    <p class="text-gray-900">{{ $student->supervisor_name ?? 'Not assigned' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Assigned Office</label>
                                    <p class="text-gray-900">{{ $student->assigned_office ?? 'Not assigned' }}</p>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-lg font-medium">No OJT Information</p>
                                <p class="text-sm text-gray-400 mt-1">This student has not been assigned to an OJT program yet</p>
                                @if($student->ojt_id)
                                    <a href="{{ route('students.ojt.create', $student->per_id) }}" class="mt-3 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-600 bg-indigo-100 hover:bg-indigo-200">
                                        Add OJT Information
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Account Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Student ID</label>
                                <p class="text-gray-900">#{{ $student->per_id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Created</label>
                                <p class="text-gray-900">{{ $student->created_at ? \Carbon\Carbon::parse($student->created_at)->format('M d, Y H:i A') : 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Last Updated</label>
                                <p class="text-gray-900">{{ $student->updated_at ? \Carbon\Carbon::parse($student->updated_at)->format('M d, Y H:i A') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>