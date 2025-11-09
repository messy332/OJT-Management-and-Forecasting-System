@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-green-600 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl font-bold">Student Performance Evaluation</h1>
            <p class="text-green-100 mt-1">On-the-Job Training Assessment Form</p>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Back Button -->
        <div class="mb-6">
            @if(request()->routeIs('coordinator.*'))
                <a href="{{ route('coordinator.evaluations') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Evaluations
                </a>
            @else
                <a href="{{ route('admin.evaluations') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Evaluations
                </a>
            @endif
        </div>
        
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-3">No Evaluation Yet</h3>
            <p class="text-gray-600 mb-8">This student hasn't been evaluated yet.</p>
            @if(request()->routeIs('coordinator.*'))
                {{-- Coordinator VIEW ONLY --}}
                <div class="inline-flex items-center px-6 py-3 bg-purple-100 text-purple-700 rounded-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    View Only Mode - Evaluations managed by supervisors
                </div>
            @else
                {{-- Admin can CREATE evaluations --}}
                <a href="{{ route('admin.student.evaluation.create', $student->student_id) }}" 
                   class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Create First Evaluation
            @endif
            </a>
        </div>
    </div>
</div>
@endsection
