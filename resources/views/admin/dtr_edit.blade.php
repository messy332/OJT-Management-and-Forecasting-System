@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Edit DTR Record</h2>
                            <p class="text-gray-600 mt-1">Modify attendance record for {{ $dtr->personalInformation->fname ?? 'Student' }} {{ $dtr->personalInformation->lname ?? '' }}</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.attendance') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Attendance
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.dtr.update', $dtr->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Student Information (Read-only) -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Student Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student Name</label>
                                <div class="mt-1 text-sm text-gray-900">
                                    {{ $dtr->personalInformation->fname ?? 'Unknown' }} 
                                    {{ $dtr->personalInformation->lname ?? '' }}
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student ID</label>
                                <div class="mt-1 text-sm text-gray-900">{{ $dtr->student_id }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Office</label>
                                <div class="mt-1 text-sm text-gray-900">{{ $dtr->ojtInformation->assigned_office ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Date -->
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
                        <input type="date" 
                               name="date" 
                               id="date" 
                               value="{{ old('date', $dtr->date->format('Y-m-d')) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               required>
                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Time Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Morning Session -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-blue-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                Morning Session
                            </h4>
                            <div class="space-y-4">
                                <div>
                                    <label for="am_time_in" class="block text-sm font-medium text-gray-700">AM Time In</label>
                                    <input type="time" 
                                           name="am_time_in" 
                                           id="am_time_in" 
                                           value="{{ old('am_time_in', $dtr->am_time_in ? \Carbon\Carbon::parse($dtr->am_time_in)->format('H:i') : '') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    @error('am_time_in')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="am_time_out" class="block text-sm font-medium text-gray-700">AM Time Out</label>
                                    <input type="time" 
                                           name="am_time_out" 
                                           id="am_time_out" 
                                           value="{{ old('am_time_out', $dtr->am_time_out ? \Carbon\Carbon::parse($dtr->am_time_out)->format('H:i') : '') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    @error('am_time_out')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Afternoon Session -->
                        <div class="bg-orange-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-orange-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                                Afternoon Session
                            </h4>
                            <div class="space-y-4">
                                <div>
                                    <label for="pm_time_in" class="block text-sm font-medium text-gray-700">PM Time In</label>
                                    <input type="time" 
                                           name="pm_time_in" 
                                           id="pm_time_in" 
                                           value="{{ old('pm_time_in', $dtr->pm_time_in ? \Carbon\Carbon::parse($dtr->pm_time_in)->format('H:i') : '') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    @error('pm_time_in')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="pm_time_out" class="block text-sm font-medium text-gray-700">PM Time Out</label>
                                    <input type="time" 
                                           name="pm_time_out" 
                                           id="pm_time_out" 
                                           value="{{ old('pm_time_out', $dtr->pm_time_out ? \Carbon\Carbon::parse($dtr->pm_time_out)->format('H:i') : '') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    @error('pm_time_out')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Status Display -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Current Status</h4>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">AM Status</label>
                                <div class="mt-1">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($dtr->am_status == 'Present') bg-green-100 text-green-800
                                        @elseif($dtr->am_status == 'Late') bg-yellow-100 text-yellow-800
                                        @elseif($dtr->am_status == 'Absent') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $dtr->am_status }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">PM Status</label>
                                <div class="mt-1">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($dtr->pm_status == 'Present') bg-green-100 text-green-800
                                        @elseif($dtr->pm_status == 'Late') bg-yellow-100 text-yellow-800
                                        @elseif($dtr->pm_status == 'Absent') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $dtr->pm_status }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Daily Status</label>
                                <div class="mt-1">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($dtr->daily_status == 'Present') bg-green-100 text-green-800
                                        @elseif($dtr->daily_status == 'Late') bg-yellow-100 text-yellow-800
                                        @elseif($dtr->daily_status == 'Absent') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $dtr->daily_status }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Total Hours</label>
                                <div class="mt-1 text-sm font-medium text-gray-900">{{ number_format($dtr->total_hours, 2) }} hrs</div>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div>
                        <label for="remarks" class="block text-sm font-medium text-gray-700">Remarks</label>
                        <textarea name="remarks" 
                                  id="remarks" 
                                  rows="3" 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                  placeholder="Add any additional notes or remarks...">{{ old('remarks', $dtr->remarks) }}</textarea>
                        @error('remarks')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.attendance') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-all duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update DTR Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calculate and display estimated hours when times are entered
document.addEventListener('DOMContentLoaded', function() {
    const timeInputs = ['am_time_in', 'am_time_out', 'pm_time_in', 'pm_time_out'];
    
    timeInputs.forEach(inputId => {
        document.getElementById(inputId).addEventListener('change', calculateEstimatedHours);
    });
    
    function calculateEstimatedHours() {
        const amIn = document.getElementById('am_time_in').value;
        const amOut = document.getElementById('am_time_out').value;
        const pmIn = document.getElementById('pm_time_in').value;
        const pmOut = document.getElementById('pm_time_out').value;
        
        let totalMinutes = 0;
        
        // Calculate AM hours
        if (amIn && amOut) {
            const amInTime = new Date('1970-01-01T' + amIn + ':00');
            const amOutTime = new Date('1970-01-01T' + amOut + ':00');
            if (amOutTime > amInTime) {
                totalMinutes += (amOutTime - amInTime) / (1000 * 60);
            }
        }
        
        // Calculate PM hours
        if (pmIn && pmOut) {
            const pmInTime = new Date('1970-01-01T' + pmIn + ':00');
            const pmOutTime = new Date('1970-01-01T' + pmOut + ':00');
            if (pmOutTime > pmInTime) {
                totalMinutes += (pmOutTime - pmInTime) / (1000 * 60);
            }
        }
        
        const estimatedHours = (totalMinutes / 60).toFixed(2);
        
        // Show estimated hours (you can add a display element for this)
        console.log('Estimated total hours:', estimatedHours);
    }
});
</script>
@endsection