@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Edit Attendance Record</h2>
                            <p class="text-gray-600 mt-1">
                                {{ $studentInfo ? $studentInfo->fname . ' ' . $studentInfo->lname : 'Unknown Student' }}
                                - {{ \Carbon\Carbon::parse($dtr->date)->format('F d, Y') }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('supervisor.attendance') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Attendance
                    </a>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form method="POST" action="{{ route('supervisor.dtr.update', $dtr->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- Student Info (Read-only) -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Student Information</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student Name</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $studentInfo ? $studentInfo->fname . ' ' . $studentInfo->lname : 'Unknown' }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student ID</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $dtr->student_id }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="mb-6">
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="date" 
                               name="date" 
                               value="{{ \Carbon\Carbon::parse($dtr->date)->format('Y-m-d') }}"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Morning Session -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Morning Session
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="am_time_in" class="block text-sm font-medium text-gray-700 mb-2">Time In</label>
                                <input type="time" 
                                       id="am_time_in" 
                                       name="am_time_in" 
                                       value="{{ $dtr->am_time_in ? \Carbon\Carbon::parse($dtr->am_time_in)->format('H:i') : '' }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="am_time_out" class="block text-sm font-medium text-gray-700 mb-2">Time Out</label>
                                <input type="time" 
                                       id="am_time_out" 
                                       name="am_time_out" 
                                       value="{{ $dtr->am_time_out ? \Carbon\Carbon::parse($dtr->am_time_out)->format('H:i') : '' }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Afternoon Session -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-5 h-5 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Afternoon Session
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="pm_time_in" class="block text-sm font-medium text-gray-700 mb-2">Time In</label>
                                <input type="time" 
                                       id="pm_time_in" 
                                       name="pm_time_in" 
                                       value="{{ $dtr->pm_time_in ? \Carbon\Carbon::parse($dtr->pm_time_in)->format('H:i') : '' }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="pm_time_out" class="block text-sm font-medium text-gray-700 mb-2">Time Out</label>
                                <input type="time" 
                                       id="pm_time_out" 
                                       name="pm_time_out" 
                                       value="{{ $dtr->pm_time_out ? \Carbon\Carbon::parse($dtr->pm_time_out)->format('H:i') : '' }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Daily Status -->
                    <div class="mb-6">
                        <label for="daily_status" class="block text-sm font-medium text-gray-700 mb-2">
                            Daily Status <span class="text-red-500">*</span>
                        </label>
                        <select id="daily_status" 
                                name="daily_status" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="Present" {{ $dtr->daily_status == 'Present' ? 'selected' : '' }}>Present</option>
                            <option value="Late" {{ $dtr->daily_status == 'Late' ? 'selected' : '' }}>Late</option>
                            <option value="Absent" {{ $dtr->daily_status == 'Absent' ? 'selected' : '' }}>Absent</option>
                            <option value="Excused" {{ $dtr->daily_status == 'Excused' ? 'selected' : '' }}>Excused</option>
                        </select>
                        @error('daily_status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remarks -->
                    <div class="mb-6">
                        <label for="remarks" class="block text-sm font-medium text-gray-700 mb-2">Remarks</label>
                        <textarea id="remarks" 
                                  name="remarks" 
                                  rows="4"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Add any notes or remarks about this attendance record...">{{ old('remarks', $dtr->remarks) }}</textarea>
                        @error('remarks')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Status Info -->
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                        <h3 class="text-sm font-semibold text-blue-900 mb-2">Current Status</h3>
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-blue-700">Total Hours:</span>
                                <span class="font-semibold text-blue-900">{{ number_format($dtr->total_hours ?? 0, 2) }} hrs</span>
                            </div>
                            <div>
                                <span class="text-blue-700">Daily Status:</span>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($dtr->daily_status == 'Present') bg-green-100 text-green-800
                                    @elseif($dtr->daily_status == 'Late') bg-yellow-100 text-yellow-800
                                    @elseif($dtr->daily_status == 'Absent') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $dtr->daily_status }}
                                </span>
                            </div>
                            <div>
                                <span class="text-blue-700">Approved:</span>
                                <span class="font-semibold text-blue-900">{{ $dtr->supervisor_approved ? 'Yes' : 'No' }}</span>
                            </div>
                        </div>
                        <p class="text-xs text-blue-600 mt-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Status and hours will be automatically recalculated when you save.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-3">
                        <a href="{{ route('supervisor.attendance') }}" 
                           class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
