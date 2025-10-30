<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📅 {{ __('Student Attendance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Attendance Records for {{ $student->schoolInformation->personalInformation->fname ?? 'Student' }} 
                                {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                            </h3>
                            <p class="text-sm text-gray-600">Student ID: {{ $student->student_id }}</p>
                        </div>
                        <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                            ← Back to Student
                        </a>
                    </div>

                    @if($attendance->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($attendance as $record)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}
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
                                                @endphp
                                                {{ $hours }} hrs
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <button class="text-green-600 hover:text-green-900" onclick="approveAttendance({{ $record->attend_id }})">
                                                Approve
                                            </button>
                                            <button class="text-red-600 hover:text-red-900" onclick="rejectAttendance({{ $record->attend_id }})">
                                                Reject
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $attendance->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-gray-400 text-2xl">📅</span>
                            </div>
                            <p>No attendance records found for this student.</p>
                            <p class="text-sm mt-2">Attendance records will appear here once the student starts logging their daily attendance.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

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
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error approving attendance');
                    }
                });
            }
        }

        function rejectAttendance(attendId) {
            const reason = prompt('Please provide a reason for rejection:');
            if (reason) {
                fetch(`/supervisor/attendance/${attendId}/reject`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ reason: reason })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error rejecting attendance');
                    }
                });
            }
        }
    </script>
</x-app-layout>