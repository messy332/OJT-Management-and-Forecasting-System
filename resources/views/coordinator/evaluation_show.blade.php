@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Evaluation Details (View Only)
            </h1>
            <p class="text-gray-600 mt-1">
                Submitted on {{ $evaluation->evaluation_date ? $evaluation->evaluation_date->format('F d, Y') : 'N/A' }}
                @if($evaluation->evaluator)
                    <span class="mx-2">•</span>
                    <span class="font-medium">
                        Evaluated by: {{ $evaluation->evaluator->name }}
                        @if($evaluation->evaluator->role)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ml-2 {{ 
                                $evaluation->evaluator->role->slug === 'supervisor' ? 'bg-blue-100 text-blue-800' : 
                                ($evaluation->evaluator->role->slug === 'coordinator' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800') 
                            }}">
                                {{ $evaluation->evaluator->role->name }}
                            </span>
                        @endif
                    </span>
                @endif
            </p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('coordinator.evaluations') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Evaluations
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Performance Ratings -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Student Info Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Student Information</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-semibold text-gray-900">{{ $student->fname }} {{ $student->lname }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Student ID</p>
                        <p class="font-semibold text-gray-900">{{ $student->student_id }}</p>
                    </div>
                    @if($ojtInfo)
                    <div>
                        <p class="text-sm text-gray-600">Office</p>
                        <p class="font-semibold text-gray-900">{{ $ojtInfo->assigned_office ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Supervisor</p>
                        <p class="font-semibold text-gray-900">{{ $ojtInfo->supervisor_fname ?? 'N/A' }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Performance Ratings Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Performance Ratings
                </h2>
                
                <div class="space-y-4">
                    @php
                        $ratings = [
                            ['label' => 'Technical Skills', 'value' => $evaluation->technical_skills_rating],
                            ['label' => 'Communication Skills', 'value' => $evaluation->communication_rating],
                            ['label' => 'Teamwork & Collaboration', 'value' => $evaluation->teamwork_rating],
                            ['label' => 'Punctuality & Attendance', 'value' => $evaluation->punctuality_rating],
                            ['label' => 'Work Quality', 'value' => $evaluation->work_quality_rating],
                            ['label' => 'Productivity', 'value' => $evaluation->productivity_rating],
                            ['label' => 'Initiative', 'value' => $evaluation->initiative_rating],
                            ['label' => 'Professionalism', 'value' => $evaluation->professionalism_rating],
                            ['label' => 'Problem Solving', 'value' => $evaluation->problem_solving_rating],
                        ];
                    @endphp

                    @foreach($ratings as $rating)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100">
                        <span class="text-sm font-medium text-gray-700">{{ $rating['label'] }}</span>
                        <div class="flex items-center space-x-2">
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= ($rating['value'] ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-gray-900 font-semibold">{{ $rating['value'] ?? 0 }}/5</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Comments & Feedback -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Comments & Feedback</h2>
                
                @if($evaluation->strengths)
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-green-700 mb-2">Strengths</h3>
                    <p class="text-gray-700 text-sm">{{ $evaluation->strengths }}</p>
                </div>
                @endif

                @if($evaluation->areas_for_improvement)
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-yellow-700 mb-2">Areas for Improvement</h3>
                    <p class="text-gray-700 text-sm">{{ $evaluation->areas_for_improvement }}</p>
                </div>
                @endif

                @if($evaluation->comments)
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">Additional Comments</h3>
                    <p class="text-gray-700 text-sm">{{ $evaluation->comments }}</p>
                </div>
                @endif

                @if($evaluation->recommendations)
                <div>
                    <h3 class="text-sm font-semibold text-blue-700 mb-2">Recommendations</h3>
                    <p class="text-gray-700 text-sm">{{ $evaluation->recommendations }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Summary -->
        <div class="space-y-6">
            <!-- Overall Rating Card -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-lg font-semibold mb-2">Overall Rating</h3>
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2">{{ number_format($evaluation->overall_rating ?? 0, 1) }}</div>
                    <div class="text-sm opacity-90">out of 5.0</div>
                    <div class="mt-4 px-4 py-2 bg-white bg-opacity-20 rounded-lg">
                        <span class="text-sm font-semibold">{{ $evaluation->getRatingLabel() }}</span>
                    </div>
                </div>
            </div>

            <!-- Evaluation Info -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Evaluation Information</h3>
                <div class="space-y-3">
                    @if($evaluation->evaluator)
                    <div class="pb-3 border-b border-gray-200">
                        <p class="text-xs text-gray-600 mb-1">Evaluated By</p>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 {{ $evaluation->evaluator->role && $evaluation->evaluator->role->slug === 'supervisor' ? 'text-blue-600' : 'text-green-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $evaluation->evaluator->name }}</p>
                                @if($evaluation->evaluator->role)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium mt-1 {{ 
                                    $evaluation->evaluator->role->slug === 'supervisor' ? 'bg-blue-100 text-blue-800' : 
                                    ($evaluation->evaluator->role->slug === 'coordinator' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800') 
                                }}">
                                    {{ $evaluation->evaluator->role->name }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                    <div>
                        <p class="text-xs text-gray-600">Evaluation Type</p>
                        <p class="text-sm font-semibold text-gray-900">{{ ucfirst($evaluation->evaluation_type ?? 'N/A') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">Evaluation Period</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $evaluation->evaluation_period ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">Status</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $evaluation->status == 'approved' ? 'bg-green-100 text-green-800' : 
                               ($evaluation->status == 'submitted' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($evaluation->status ?? 'draft') }}
                        </span>
                    </div>
                    @if($evaluation->submitted_at)
                    <div>
                        <p class="text-xs text-gray-600">Submitted At</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $evaluation->submitted_at->format('M d, Y h:i A') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
