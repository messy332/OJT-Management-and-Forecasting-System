@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">📋 Task Management</h2>
                        <p class="text-gray-600 mt-1">Assign and manage tasks for your OJT students</p>
                    </div>
                </div>

                <!-- Feature Under Development Notice -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Task Management System Under Development</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>The task management system is currently being developed. This feature will allow you to:</p>
                                <ul class="list-disc list-inside mt-2 space-y-1">
                                    <li>Create and assign tasks to individual students</li>
                                    <li>Set deadlines and priorities for tasks</li>
                                    <li>Track task completion and progress</li>
                                    <li>Provide feedback on completed tasks</li>
                                    <li>Generate task performance reports</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                @if($students->count() > 0)
                    <!-- Student List for Task Assignment -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Students</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($students as $student)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center mb-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-blue-600 font-semibold">
                                            {{ substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">
                                            {{ $student->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                                            {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                                        </h4>
                                        <p class="text-sm text-gray-600">{{ $student->student_id }}</p>
                                    </div>
                                </div>
                                
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Office:</span>
                                        <span class="text-gray-900">{{ $student->assigned_office }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Status:</span>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if($student->ojt_status == 'Completed') bg-green-100 text-green-800
                                            @elseif($student->ojt_status == 'Ongoing') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $student->ojt_status }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-4 flex space-x-2">
                                    <button class="flex-1 px-3 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition duration-200" disabled>
                                        📋 Assign Task (Coming Soon)
                                    </button>
                                    <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" 
                                       class="px-3 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300 transition duration-200">
                                        👁️ View
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Placeholder Task Management Interface -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Task Management Interface (Preview)</h3>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Create Task Form -->
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                <h4 class="font-medium text-gray-900 mb-3">Create New Task</h4>
                                <form class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Task Title</label>
                                        <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Enter task title" disabled>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Assign to Student</label>
                                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2" disabled>
                                            <option>Select a student</option>
                                            @foreach($students as $student)
                                            <option>{{ $student->schoolInformation->personalInformation->fname ?? 'Unknown' }} {{ $student->schoolInformation->personalInformation->lname ?? '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                                        <input type="date" class="w-full border border-gray-300 rounded-lg px-3 py-2" disabled>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2" disabled>
                                            <option>Low</option>
                                            <option>Medium</option>
                                            <option>High</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <textarea rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Task description..." disabled></textarea>
                                    </div>
                                    <button type="button" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200" disabled>
                                        Create Task (Coming Soon)
                                    </button>
                                </form>
                            </div>

                            <!-- Task List -->
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                <h4 class="font-medium text-gray-900 mb-3">Recent Tasks</h4>
                                <div class="space-y-3">
                                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="flex items-center justify-between mb-2">
                                            <h5 class="font-medium text-gray-900">Sample Task 1</h5>
                                            <span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">Pending</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-2">Assigned to: Sample Student</p>
                                        <p class="text-xs text-gray-500">Due: Tomorrow</p>
                                    </div>
                                    
                                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                                        <div class="flex items-center justify-between mb-2">
                                            <h5 class="font-medium text-gray-900">Sample Task 2</h5>
                                            <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Completed</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-2">Assigned to: Sample Student</p>
                                        <p class="text-xs text-gray-500">Completed: Yesterday</p>
                                    </div>
                                    
                                    <div class="text-center py-4 text-gray-500">
                                        <p class="text-sm">Task management features coming soon!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-gray-400 text-4xl">📋</span>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Students to Assign Tasks</h3>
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