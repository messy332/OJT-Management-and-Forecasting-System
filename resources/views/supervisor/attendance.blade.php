@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">📅 Attendance Monitoring</h2>
                        <p class="text-gray-600 mt-1">Monitor and approve attendance records for your assigned students</p>
                    </div>
                </div>

                @if($attendance->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($attendance as $record)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-blue-600 text-sm font-semibold">
                                                    {{ substr($record->ojtInfomation->schoolInformation->personalInformation->fname ?? 'S', 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $record->ojtInfomation->schoolInformation->personalInformation->fname ?? 'Unknown' }} 
                                                    {{ $record->ojtInfomation->schoolInformation->personalInformation->lname ?? '' }}
                                                </div>
                                                <div class="text-sm text-gray-500">{{ $record->student_id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}
                                        <div class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($record->date)->format('l') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('H:i:s') : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('H:i:s') : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if($record->ojt_status == 'Present') bg-green-100 text-green-800
                                            @elseif($record->ojt_status == 'Late') bg-yellow-100 text-yellow-800
                                            @elseif($record->ojt_status == 'Absent') bg-red-100 text-red-800
                                            @elseif($record->ojt_status == 'Excused') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $record->ojt_status ?? 'Unknown' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($record->time_in && $record->time_out)
                                            @php
                                                $timeIn = \Carbon\Carbon::parse($record->time_in);
                                                $timeOut = \Carbon\Carbon::parse($record->time_out);
                                                $hours = $timeOut->diffInHours($timeIn);
                                                $minutes = $timeOut->diffInMinutes($timeIn) % 60;
                                            @endphp
                                            {{ $hours }}h {{ $minutes }}m
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $record->assigned_office ?? $record->ojtInfomation->assigned_office }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        @if(!isset($record->approved_by_supervisor) || $record->approved_by_supervisor === null)
                                            <button onclick="approveAttendance({{ $record->attend_id }})" 
                                                    class="text-green-600 hover:text-green-900">
                                                ✅ Approve
                                            </button>
                                            <button onclick="rejectAttendance({{ $record->attend_id }})" 
                                                    class="text-red-600 hover:text-red-900">
                                                ❌ Reject
                                            </button>
                                        @elseif($record->approved_by_supervisor)
                                            <span class="text-green-600 text-xs">✅ Approved</span>
                                        @else
                                            <span class="text-red-600 text-xs">❌ Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $attendance->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-gray-400 text-4xl">📅</span>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No Attendance Records</h3>
                        <p class="text-gray-600 mb-6">No attendance records found for your assigned students.</p>
                        <p class="text-sm text-gray-500">Attendance records will appear here once students start logging their daily attendance.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- CSRF Token for AJAX requests -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
function approveAttendance(attendId) {
    if (confirm('Are you sure you want to approve this attendance record?')) {
        fetch(`/supervisor/attendance/${attendId}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Error approving attendance');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error approving attendance');
        });
    }
}

function rejectAttendance(attendId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason && reason.trim()) {
        fetch(`/supervisor/attendance/${attendId}/reject`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ reason: reason.trim() })
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Error rejecting attendance');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error rejecting attendance');
        });
    }
}
</script>
@endsection