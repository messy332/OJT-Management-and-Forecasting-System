@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Create Student Evaluation
                </h1>
                <p class="text-gray-600 mt-1">Evaluate student performance and progress</p>
            </div>
            <a href="{{ route('admin.evaluations') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Evaluations
            </a>
        </div>
    </div>

    <!-- Student Information Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Student Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-500">Student Name</label>
                <p class="text-base text-gray-900">{{ $student->fname }} {{ $student->lname }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Student ID</label>
                <p class="text-base text-gray-900">{{ $student->student_id }}</p>
            </div>
            @if($ojtInfo)
            <div>
                <label class="text-sm font-medium text-gray-500">Supervisor</label>
                <p class="text-base text-gray-900">{{ $ojtInfo->supervisor_fname ?? 'Not Assigned' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Office</label>
                <p class="text-base text-gray-900">{{ $ojtInfo->assigned_office ?? 'Not Assigned' }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">OJT Status</label>
                <p class="text-base">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                        {{ $ojtInfo->ojt_status == 'Completed' ? 'bg-green-100 text-green-800' : 
                           ($ojtInfo->ojt_status == 'Ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ $ojtInfo->ojt_status }}
                    </span>
                </p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-500">Hours Rendered</label>
                <p class="text-base text-gray-900">{{ $ojtInfo->hours_rendered ?? 0 }} / {{ $ojtInfo->required_ojt_hours ?? 480 }} hours</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Evaluation Form -->
    <form action="{{ route('admin.student.evaluation.store', $student->student_id) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        @csrf
        
        <input type="hidden" name="student_id" value="{{ $student->student_id }}">
        @if($ojtInfo)
        <input type="hidden" name="ojt_id" value="{{ $ojtInfo->ojt_id }}">
        @endif

        <!-- Evaluation Date -->
        <div class="mb-6">
            <label for="evaluation_date" class="block text-sm font-medium text-gray-700 mb-2">
                Evaluation Date <span class="text-red-500">*</span>
            </label>
            <input type="date" 
                   id="evaluation_date" 
                   name="evaluation_date" 
                   value="{{ old('evaluation_date', date('Y-m-d')) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('evaluation_date') border-red-500 @enderror"
                   required>
            @error('evaluation_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Rating Criteria -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Ratings</h3>
            <p class="text-sm text-gray-600 mb-4">Rate the student on a scale of 1-5 (1 = Poor, 5 = Excellent)</p>
            
            <div class="space-y-4">
                <!-- Technical Skills -->
                <div class="border-b border-gray-200 pb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Technical Skills <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="inline-flex items-center">
                            <input type="radio" name="technical_skills_rating" value="{{ $i }}" 
                                   class="form-radio text-green-600 focus:ring-green-500" 
                                   {{ old('technical_skills_rating') == $i ? 'checked' : '' }} required>
                            <span class="ml-2">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @error('technical_skills_rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Communication -->
                <div class="border-b border-gray-200 pb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Communication Skills <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="inline-flex items-center">
                            <input type="radio" name="communication_rating" value="{{ $i }}" 
                                   class="form-radio text-green-600 focus:ring-green-500" 
                                   {{ old('communication_rating') == $i ? 'checked' : '' }} required>
                            <span class="ml-2">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @error('communication_rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teamwork -->
                <div class="border-b border-gray-200 pb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Teamwork & Collaboration <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="inline-flex items-center">
                            <input type="radio" name="teamwork_rating" value="{{ $i }}" 
                                   class="form-radio text-green-600 focus:ring-green-500" 
                                   {{ old('teamwork_rating') == $i ? 'checked' : '' }} required>
                            <span class="ml-2">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @error('teamwork_rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Punctuality -->
                <div class="border-b border-gray-200 pb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Punctuality & Attendance <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="inline-flex items-center">
                            <input type="radio" name="punctuality_rating" value="{{ $i }}" 
                                   class="form-radio text-green-600 focus:ring-green-500" 
                                   {{ old('punctuality_rating') == $i ? 'checked' : '' }} required>
                            <span class="ml-2">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @error('punctuality_rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Initiative -->
                <div class="border-b border-gray-200 pb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Initiative & Proactiveness <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="inline-flex items-center">
                            <input type="radio" name="initiative_rating" value="{{ $i }}" 
                                   class="form-radio text-green-600 focus:ring-green-500" 
                                   {{ old('initiative_rating') == $i ? 'checked' : '' }} required>
                            <span class="ml-2">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @error('initiative_rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Overall Rating -->
                <div class="pb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Overall Performance <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-4">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="inline-flex items-center">
                            <input type="radio" name="overall_rating" value="{{ $i }}" 
                                   class="form-radio text-green-600 focus:ring-green-500" 
                                   {{ old('overall_rating') == $i ? 'checked' : '' }} required>
                            <span class="ml-2">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @error('overall_rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Comments -->
        <div class="mb-6">
            <label for="comments" class="block text-sm font-medium text-gray-700 mb-2">
                Comments & Feedback
            </label>
            <textarea id="comments" 
                      name="comments" 
                      rows="4" 
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('comments') border-red-500 @enderror"
                      placeholder="Provide detailed feedback about the student's performance...">{{ old('comments') }}</textarea>
            @error('comments')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Recommendations -->
        <div class="mb-6">
            <label for="recommendations" class="block text-sm font-medium text-gray-700 mb-2">
                Recommendations for Improvement
            </label>
            <textarea id="recommendations" 
                      name="recommendations" 
                      rows="4" 
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('recommendations') border-red-500 @enderror"
                      placeholder="Suggest areas where the student can improve...">{{ old('recommendations') }}</textarea>
            @error('recommendations')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.evaluations') }}" 
               class="px-6 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                Submit Evaluation
            </button>
        </div>
    </form>
</div>
@endsection
