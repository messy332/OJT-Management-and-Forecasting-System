@extends('layouts.app')

@section('title', 'All Attendance - Print')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">All Attendance Records</h2>
        <a href="#" onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Print</a>
    </div>

    <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm text-gray-600 mb-1">From</label>
            <input type="date" name="from" value="{{ $from }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">To</label>
            <input type="date" name="to" value="{{ $to }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Office</label>
            <select name="office" class="w-full border rounded px-3 py-2">
                <option value="">All Offices</option>
                @foreach($offices as $o)
                    <option value="{{ $o }}" @selected($office === $o)>{{ $o }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <button class="bg-gray-800 text-white px-4 py-2 rounded" type="submit">Filter</button>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Attendance ({{ $attendances->count() }})</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm text-left text-gray-900">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">Student ID</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Course</th>
                        <th class="px-6 py-3">Office</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Time In</th>
                        <th class="px-6 py-3">Time Out</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($attendances as $a)
                        <tr>
                            <td class="px-6 py-3">{{ $a->student_id }}</td>
                            <td class="px-6 py-3">{{ $a->student->name ?? 'N/A' }}</td>
                            <td class="px-6 py-3">{{ $a->student->course ?? 'N/A' }}</td>
                            <td class="px-6 py-3">{{ $a->office }}</td>
                            <td class="px-6 py-3">{{ $a->date ? \Carbon\Carbon::parse($a->date)->format('M d, Y') : '' }}</td>
                            <td class="px-6 py-3">{{ $a->time_in ? \Carbon\Carbon::parse($a->time_in)->format('h:i A') : '' }}</td>
                            <td class="px-6 py-3">{{ $a->time_out ? \Carbon\Carbon::parse($a->time_out)->format('h:i A') : '' }}</td>
                            <td class="px-6 py-3">{{ $a->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-6 text-center text-gray-500">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


