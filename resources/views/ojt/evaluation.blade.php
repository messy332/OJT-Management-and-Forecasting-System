@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Navigation Tabs -->
    <div class="mb-6">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <a href="{{ route('ojt.tasks') }}" 
                   class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    My Tasks
                </a>
                <a href="{{ route('ojt.evaluation') }}" 
                   class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    My Evaluation
                </a>
            </nav>
        </div>
    </div>

    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Evaluation</h1>
                <p class="mt-2 text-gray-600">View your performance evaluation</p>
            </div>
        </div>
    </div>

    @if($evaluation)
        <!-- Evaluation Details -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Evaluation Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Evaluated By</label>
                    <p class="text-sm text-gray-900">{{ $evaluation->evaluator_name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Evaluation Date</label>
                    <p class="text-sm text-gray-900">
                        {{ $evaluation->evaluation_date ? \Carbon\Carbon::parse($evaluation->evaluation_date)->format('M d, Y') : 'N/A' }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Overall Rating</label>
                    <p class="text-lg font-bold text-blue-600">
                        {{ $evaluation->overall_rating ?? 'N/A' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Evaluation Criteria -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Ratings</h3>
            
            <div class="space-y-4">
                @if(isset($evaluation->attendance_rating))
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">Attendance & Punctuality</p>
                        <p class="text-sm text-gray-500">Regular attendance and timeliness</p>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $evaluation->attendance_rating }}</span>
                </div>
                @endif

                @if(isset($evaluation->quality_rating))
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">Quality of Work</p>
                        <p class="text-sm text-gray-500">Accuracy and thoroughness</p>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $evaluation->quality_rating }}</span>
                </div>
                @endif

                @if(isset($evaluation->initiative_rating))
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">Initiative & Creativity</p>
                        <p class="text-sm text-gray-500">Proactive approach and innovation</p>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $evaluation->initiative_rating }}</span>
                </div>
                @endif

                @if(isset($evaluation->teamwork_rating))
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">Teamwork & Cooperation</p>
                        <p class="text-sm text-gray-500">Collaboration with others</p>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $evaluation->teamwork_rating }}</span>
                </div>
                @endif

                @if(isset($evaluation->communication_rating))
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">Communication Skills</p>
                        <p class="text-sm text-gray-500">Verbal and written communication</p>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $evaluation->communication_rating }}</span>
                </div>
                @endif
            </div>

            @if(isset($evaluation->comments) && $evaluation->comments)
            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <h4 class="font-semibold text-gray-900 mb-2">Supervisor's Comments</h4>
                <p class="text-sm text-gray-700">{{ $evaluation->comments }}</p>
            </div>
            @endif

            @if(isset($evaluation->recommendations) && $evaluation->recommendations)
            <div class="mt-4 p-4 bg-green-50 rounded-lg">
                <h4 class="font-semibold text-gray-900 mb-2">Recommendations</h4>
                <p class="text-sm text-gray-700">{{ $evaluation->recommendations }}</p>
            </div>
            @endif
        </div>
    @else
        <!-- No Evaluation Yet -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12">
            <div class="text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Evaluation Available</h3>
                <p class="text-gray-600">Your supervisor has not yet submitted an evaluation for your OJT performance.</p>
                <p class="text-sm text-gray-500 mt-2">Evaluations are typically completed at the end of your OJT period.</p>
            </div>
        </div>
    @endif
</div>
@endsection
