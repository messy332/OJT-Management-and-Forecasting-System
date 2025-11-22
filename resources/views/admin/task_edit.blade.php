@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Edit Task</h2>
                            <p class="text-gray-600 mt-1">Modify task details and assignment</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.tasks') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Tasks
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.tasks.update', $task->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Current Assignment Info -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Current Assignment</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Currently Assigned To</label>
                                <div class="mt-1 text-sm text-gray-900">
                                    {{ $task->personalInformation->fname ?? 'Unknown' }} 
                                    {{ $task->personalInformation->lname ?? '' }}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student ID</label>
                                <div class="mt-1 text-sm text-gray-900">{{ $task->student_id }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Task Assignment -->
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-gray-700">Assign to Student</label>
                        <select name="student_id" 
                                id="student_id" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                required>
                            <option value="">Select a student...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->student_id }}" 
                                        {{ old('student_id', $task->student_id) == $student->student_id ? 'selected' : '' }}>
                                    {{ $student->fname ?? 'Unknown' }} 
                                    {{ $student->lname ?? '' }} 
                                    ({{ $student->student_id ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Task Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700">Task Title</label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title', $task->title) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                   placeholder="Enter task title..."
                                   required>
                            <div id="title_error" class="hidden"></div>
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                            <select name="priority" 
                                    id="priority" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    required>
                                <option value="Low" {{ old('priority', $task->priority) == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('priority', $task->priority) == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('priority', $task->priority) == 'High' ? 'selected' : '' }}>High</option>
                            </select>
                            @error('priority')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2 grid grid-cols-2 gap-4">
                            <div>
                                <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline Date</label>
                                <input type="date" 
                                       name="deadline" 
                                       id="deadline" 
                                       value="{{ old('deadline', $task->deadline instanceof \Carbon\Carbon ? $task->deadline->format('Y-m-d') : $task->deadline) }}"
                                       min="{{ date('Y-m-d') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                       required>
                                @error('deadline')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="deadline_time" class="block text-sm font-medium text-gray-700">Deadline Time</label>
                                <input type="time" 
                                       name="deadline_time" 
                                       id="deadline_time" 
                                       value="{{ old('deadline_time', $task->deadline instanceof \Carbon\Carbon ? $task->deadline->format('H:i') : '17:00') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                       required>
                                @error('deadline_time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" 
                                    id="status" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    required>
                                <option value="Assigned" {{ old('status', $task->status) == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                                <option value="In Progress" {{ old('status', $task->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ old('status', $task->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Overdue" {{ old('status', $task->status) == 'Overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Task Description</label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4" 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                  placeholder="Describe the task requirements, objectives, and any specific instructions..."
                                  required>{{ old('description', $task->description) }}</textarea>
                        <div id="description_error" class="hidden"></div>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Student Notes (Read-only) -->
                    @if($task->student_notes)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Student Notes</label>
                        <div class="mt-1 block w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700">
                            {{ $task->student_notes }}
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.tasks') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Task
                        </button>
                    </div>
                </form>
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Edit Task</h2>
                            <p class="text-gray-600 mt-1">Modify task details and assignment</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.tasks') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Tasks
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.tasks.update', $task->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Current Assignment Info -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Current Assignment</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Currently Assigned To</label>
                                <div class="mt-1 text-sm text-gray-900">
                                    {{ $task->personalInformation->fname ?? 'Unknown' }} 
                                    {{ $task->personalInformation->lname ?? '' }}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student ID</label>
                                <div class="mt-1 text-sm text-gray-900">{{ $task->student_id }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Task Assignment -->
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-gray-700">Assign to Student</label>
                        <select name="student_id" 
                                id="student_id" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                required>
                            <option value="">Select a student...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->student_id }}" 
                                        {{ old('student_id', $task->student_id) == $student->student_id ? 'selected' : '' }}>
                                    {{ $student->fname ?? 'Unknown' }} 
                                    {{ $student->lname ?? '' }} 
                                    ({{ $student->student_id ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Task Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700">Task Title</label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ old('title', $task->title) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                   placeholder="Enter task title..."
                                   required>
                            <div id="title_error" class="hidden"></div>
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                            <select name="priority" 
                                    id="priority" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    required>
                                <option value="Low" {{ old('priority', $task->priority) == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('priority', $task->priority) == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('priority', $task->priority) == 'High' ? 'selected' : '' }}>High</option>
                            </select>
                            @error('priority')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2 grid grid-cols-2 gap-4">
                            <div>
                                <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline Date</label>
                                <input type="date" 
                                       name="deadline" 
                                       id="deadline" 
                                       value="{{ old('deadline', $task->deadline instanceof \Carbon\Carbon ? $task->deadline->format('Y-m-d') : $task->deadline) }}"
                                       min="{{ date('Y-m-d') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                       required>
                                <div id="deadline_error" class="hidden text-sm text-red-600 mt-1"></div>
                                @error('deadline')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="deadline_time" class="block text-sm font-medium text-gray-700">Deadline Time</label>
                                <input type="time" 
                                       name="deadline_time" 
                                       id="deadline_time" 
                                       value="{{ old('deadline_time', $task->deadline instanceof \Carbon\Carbon ? $task->deadline->format('H:i') : '17:00') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                       required>
                                @error('deadline_time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" 
                                    id="status" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    required>
                                <option value="Assigned" {{ old('status', $task->status) == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                                <option value="In Progress" {{ old('status', $task->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ old('status', $task->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Overdue" {{ old('status', $task->status) == 'Overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Task Description</label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4" 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                  placeholder="Describe the task requirements, objectives, and any specific instructions..."
                                  required>{{ old('description', $task->description) }}</textarea>
                        <div id="description_error" class="hidden"></div>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Student Notes (Read-only) -->
                    @if($task->student_notes)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Student Notes</label>
                        <div class="mt-1 block w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700">
                            {{ $task->student_notes }}
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.tasks') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/task-validation.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="{{ route('admin.tasks.update', $task->id) }}"]');
    const deadlineInput = document.getElementById('deadline');
    const deadlineError = document.getElementById('deadline_error');
    
    // Validate deadline on change
    if (deadlineInput) {
        deadlineInput.addEventListener('change', function() {
            validateDeadline();
        });
    }
    
    function validateDeadline() {
        const selectedDate = new Date(deadlineInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0); // Reset time to start of day
        
        if (selectedDate < today) {
            deadlineInput.classList.add('border-red-500');
            if (deadlineError) {
                deadlineError.textContent = 'Deadline cannot be a previous date. Please select today or a future date.';
                deadlineError.classList.remove('hidden');
            }
            return false;
        } else {
            deadlineInput.classList.remove('border-red-500');
            if (deadlineError) {
                deadlineError.textContent = '';
                deadlineError.classList.add('hidden');
            }
            return true;
        }
    }
    
    if (form) {
        form.addEventListener('submit', function(e) {
            const deadlineValid = validateDeadline();
            
            if (!deadlineValid) {
                e.preventDefault();
                deadlineInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                deadlineInput.focus();
            }
        });
    }
});
</script>
@endsection
