@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex justify-end">
            <a href="{{ request('redirect_student') ? route('admin.student.attendance', request('redirect_student')) : route('admin.attendance') }}"
               class="inline-flex items-center text-gray-700 hover:text-gray-900 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Attendance
            </a>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <form method="POST" action="{{ route('admin.dtr.update', $dtr->id) }}">
                @csrf
                @method('PUT')
                @if(request('redirect_student'))
                    <input type="hidden" name="redirect_student" value="{{ request('redirect_student') }}">
                @endif

                <div class="p-6 border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Student Name</p>
                            <p class="mt-1 font-semibold text-gray-900">
                                {{ $dtr->personalInformation ? $dtr->personalInformation->fname . ' ' . $dtr->personalInformation->lname : 'Unknown' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500">Student ID</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $dtr->student_id }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Approval</p>
                            <p class="mt-1 font-semibold {{ $dtr->supervisor_approved ? 'text-green-700' : 'text-yellow-700' }}">
                                {{ $dtr->supervisor_approved ? 'Approved' : 'Pending' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AM Time In</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AM Time Out</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PM Time In</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PM Time Out</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="align-top">
                                <td class="px-4 py-4 min-w-[170px]">
                                    <input type="date"
                                           id="date"
                                           name="date"
                                           value="{{ old('date', $dtr->date->format('Y-m-d')) }}"
                                           required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('date')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="px-4 py-4 min-w-[160px]">
                                    <input type="time"
                                           id="am_time_in"
                                           name="am_time_in"
                                           value="{{ old('am_time_in', $dtr->am_time_in ? \Carbon\Carbon::parse($dtr->am_time_in)->format('H:i') : '') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('am_time_in')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="px-4 py-4 min-w-[160px]">
                                    <input type="time"
                                           id="am_time_out"
                                           name="am_time_out"
                                           value="{{ old('am_time_out', $dtr->am_time_out ? \Carbon\Carbon::parse($dtr->am_time_out)->format('H:i') : '') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('am_time_out')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="px-4 py-4 min-w-[160px]">
                                    <input type="time"
                                           id="pm_time_in"
                                           name="pm_time_in"
                                           value="{{ old('pm_time_in', $dtr->pm_time_in ? \Carbon\Carbon::parse($dtr->pm_time_in)->format('H:i') : '') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('pm_time_in')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="px-4 py-4 min-w-[160px]">
                                    <input type="time"
                                           id="pm_time_out"
                                           name="pm_time_out"
                                           value="{{ old('pm_time_out', $dtr->pm_time_out ? \Carbon\Carbon::parse($dtr->pm_time_out)->format('H:i') : '') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('pm_time_out')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="px-4 py-4 min-w-[260px]">
                                    <textarea id="remarks"
                                              name="remarks"
                                              rows="4"
                                              class="w-full bg-transparent px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                              placeholder="Add any notes or remarks about this attendance record...">{{ old('remarks', $dtr->remarks) }}</textarea>
                                    @error('remarks')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-gray-200">
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                        <h3 class="text-sm font-semibold text-blue-900 mb-2">Current Status</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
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
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Status and hours will be automatically recalculated when you save.
                        </p>
                    </div>

                    <div class="flex items-center justify-end space-x-3">
                        <a href="{{ request('redirect_student') ? route('admin.student.attendance', request('redirect_student')) : route('admin.attendance') }}"
                           class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            Update Record
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
