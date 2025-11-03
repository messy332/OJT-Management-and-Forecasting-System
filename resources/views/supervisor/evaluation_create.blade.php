@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Student Evaluation</h1>
                            <p class="text-gray-600 mt-1">
                                Evaluate {{ $student->schoolInformation->personalInformation->fname ?? 'Student' }} 
                                {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Student
                    </a>
                </div>
            </div>
        </div>

        <!-- Student Info Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-6">
                        <span class="text-white text-xl font-bold">
                            {{ substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1) }}{{ substr($student->schoolInformation->personalInformation->lname ?? '', 0, 1) }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $student->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                            {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                        </h3>
                        <div class="mt-1 text-sm text-gray-600 space-y-1">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Student ID: {{ $student->student_id }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Office: {{ $student->assigned_office }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                </svg>
                                Course: {{ $student->schoolInformation->course ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="px-3 py-1 text-sm font-semibold rounded-full
                            @if($student->ojt_status == 'Completed') bg-green-100 text-green-800
                            @elseif($student->ojt_status == 'Ongoing') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $student->ojt_status }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Evaluation Form -->
        <form method="POST" action="{{ route('supervisor.evaluations.store', $student->ojt_id) }}">
            @csrf
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Performance Evaluation</h3>
                    
                    <!-- Evaluation Period -->
                    <div class="mb-6">
                        <label for="evaluation_period" class="block text-sm font-medium text-gray-700 mb-2">Evaluation Period</label>
                        <input type="text" 
                               id="evaluation_period" 
                               name="evaluation_period" 
                               value="{{ old('evaluation_period', now()->format('F Y')) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., November 2025, Week 1-2, etc."
                               required>
                        @error('evaluation_period')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rating Criteria -->
                    <div class="space-y-6">
                        <div class="border-b border-gray-200 pb-4">
                            <h4 class="text-md font-medium text-gray-900 mb-4">Performance Ratings (1 = Poor, 5 = Excellent)</h4>
                        </div>

                        <!-- Technical Skills -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Technical Skills</label>
                                <div class="flex space-x-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="technical_skills" value="{{ $i }}" 
                                                   class="mr-1 text-blue-600 focus:ring-blue-500" 
                                                   {{ old('technical_skills') == $i ? 'checked' : '' }} required>
                                            <span class="text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('technical_skills')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Work Quality -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Work Quality</label>
                                <div class="flex space-x-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="work_quality" value="{{ $i }}" 
                                                   class="mr-1 text-blue-600 focus:ring-blue-500" 
                                                   {{ old('work_quality') == $i ? 'checked' : '' }} required>
                                            <span class="text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('work_quality')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Punctuality -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Punctuality</label>
                                <div class="flex space-x-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="punctuality" value="{{ $i }}" 
                                                   class="mr-1 text-blue-600 focus:ring-blue-500" 
                                                   {{ old('punctuality') == $i ? 'checked' : '' }} required>
                                            <span class="text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('punctuality')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Communication -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Communication</label>
                                <div class="flex space-x-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="communication" value="{{ $i }}" 
                                                   class="mr-1 text-blue-600 focus:ring-blue-500" 
                                                   {{ old('communication') == $i ? 'checked' : '' }} required>
                                            <span class="text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('communication')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Teamwork -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Teamwork</label>
                                <div class="flex space-x-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="teamwork" value="{{ $i }}" 
                                                   class="mr-1 text-blue-600 focus:ring-blue-500" 
                                                   {{ old('teamwork') == $i ? 'checked' : '' }} required>
                                            <span class="text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('teamwork')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Initiative -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Initiative</label>
                                <div class="flex space-x-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="initiative" value="{{ $i }}" 
                                                   class="mr-1 text-blue-600 focus:ring-blue-500" 
                                                   {{ old('initiative') == $i ? 'checked' : '' }} required>
                                            <span class="text-sm">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('initiative')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Overall Rating -->
                        <div class="border-t border-gray-200 pt-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Overall Rating</label>
                                <div class="flex space-x-4">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="flex items-center">
                                            <input type="radio" name="overall_rating" value="{{ $i }}" 
                                                   class="mr-2 text-blue-600 focus:ring-blue-500" 
                                                   {{ old('overall_rating') == $i ? 'checked' : '' }} required>
                                            <span class="text-sm font-medium">{{ $i }}</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('overall_rating')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Feedback Sections -->
                        <div class="space-y-6 border-t border-gray-200 pt-6">
                            <!-- Strengths -->
                            <div>
                                <label for="strengths" class="block text-sm font-medium text-gray-700 mb-2">Strengths</label>
                                <textarea id="strengths" 
                                          name="strengths" 
                                          rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Describe the student's key strengths and positive qualities...">{{ old('strengths') }}</textarea>
                                @error('strengths')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Areas for Improvement -->
                            <div>
                                <label for="areas_for_improvement" class="block text-sm font-medium text-gray-700 mb-2">Areas for Improvement</label>
                                <textarea id="areas_for_improvement" 
                                          name="areas_for_improvement" 
                                          rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Identify areas where the student can improve...">{{ old('areas_for_improvement') }}</textarea>
                                @error('areas_for_improvement')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Recommendations -->
                            <div>
                                <label for="recommendations" class="block text-sm font-medium text-gray-700 mb-2">Recommendations</label>
                                <textarea id="recommendations" 
                                          name="recommendations" 
                                          rows="3" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Provide recommendations for future development...">{{ old('recommendations') }}</textarea>
                                @error('recommendations')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Supervisor Comments -->
                            <div>
                                <label for="supervisor_comments" class="block text-sm font-medium text-gray-700 mb-2">Additional Comments</label>
                                <textarea id="supervisor_comments" 
                                          name="supervisor_comments" 
                                          rows="4" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Any additional comments or observations...">{{ old('supervisor_comments') }}</textarea>
                                @error('supervisor_comments')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" 
                           class="inline-flex items-center px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Submit Evaluation
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection