@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">My Tasks</h2>
                            <p class="text-gray-600 mt-1">View and manage your assigned tasks</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('student.dashboard') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks List -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">All Tasks</h3>
                    <div class="text-sm text-gray-600">
                        Total: {{ $tasks->total() }} tasks
                    </div>
                </div>

                @if($tasks->count() > 0)
                    <div class="space-y-6">
                        @foreach($tasks as $task)
                        <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow duration-200">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $task->title }}</h4>
                                    <p class="text-gray-700 mb-4 whitespace-pre-wrap">{{ $task->description }}</p>
                                    
                                    <div class="flex items-center space-x-6 text-sm text-gray-600 mb-4">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            Assigned by: {{ $task->assigned_by }}
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            Created: {{ $task->created_at->format('M d, Y') }}
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Deadline: {{ $task->deadline->format('M d, Y') }}
                                            @if($task->is_overdue)
                                                <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Overdue</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-3 ml-6">
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                                        @if($task->priority == 'High') bg-red-100 text-red-800
                                        @elseif($task->priority == 'Medium') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ $task->priority }} Priority
                                    </span>
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                                        @if($task->status == 'Completed') bg-green-100 text-green-800
                                        @elseif($task->status == 'Submitted') bg-purple-100 text-purple-800
                                        @elseif($task->status == 'In Progress') bg-yellow-100 text-yellow-800
                                        @elseif($task->status == 'Overdue') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800 @endif">
                                        {{ $task->status }}
                                    </span>
                                </div>
                            </div>

                            <!-- Student Notes Display -->
                            @if($task->student_notes)
                            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <h5 class="text-sm font-medium text-blue-900 mb-2">Your Notes:</h5>
                                <p class="text-blue-800 text-sm whitespace-pre-wrap">{{ $task->student_notes }}</p>
                                @if($task->submitted_at)
                                    <div class="mt-2 text-xs text-blue-600">
                                        Submitted on: {{ $task->submitted_at->format('M d, Y g:i A') }}
                                    </div>
                                @endif
                            </div>
                            @endif

                            <!-- Supervisor Feedback Display -->
                            @if($task->supervisor_feedback)
                            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <h5 class="text-sm font-medium text-green-900 mb-2">Supervisor Feedback:</h5>
                                <p class="text-green-800 text-sm whitespace-pre-wrap">{{ $task->supervisor_feedback }}</p>
                            </div>
                            @endif

                            <!-- Task Update Form -->
                            @if($task->status !== 'Completed')
                            <form method="POST" action="{{ route('student.tasks.update', $task->id) }}" class="border-t border-gray-200 pt-4">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="status_{{ $task->id }}" class="block text-sm font-medium text-gray-700 mb-2">Update Status:</label>
                                        <select name="status" 
                                                id="status_{{ $task->id }}"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                                            <option value="Assigned" {{ $task->status == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                                            <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="Submitted" {{ $task->status == 'Submitted' ? 'selected' : '' }}>Submitted</option>
                                        </select>
                                    </div>
                                    <div class="flex items-end">
                                        <button type="submit" 
                                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-all duration-200">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Update Status
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <label for="notes_{{ $task->id }}" class="block text-sm font-medium text-gray-700 mb-2">Add Notes (Optional):</label>
                                    <textarea name="student_notes" 
                                              id="notes_{{ $task->id }}"
                                              rows="3" 
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500"
                                              placeholder="Add any notes, questions, or updates about this task...">{{ $task->student_notes }}</textarea>
                                </div>
                            </form>
                            @else
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center text-green-600">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="font-medium">Task Completed</span>
                                    @if($task->completed_at)
                                        <span class="ml-2 text-sm text-gray-600">on {{ $task->completed_at->format('M d, Y g:i A') }}</span>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $tasks->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Tasks Assigned</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">You don't have any tasks assigned yet. Tasks from your supervisor will appear here when they are assigned to you.</p>
                        <a href="{{ route('student.dashboard') }}" 
                           class="inline-flex items-center px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Dashboard
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection