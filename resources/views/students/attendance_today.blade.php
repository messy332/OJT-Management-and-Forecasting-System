@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Today's Attendance — {{ $today }}</h2>
          <form method="GET" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search student, office, status" class="border rounded px-3 py-2 text-sm" />
            <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Search</button>
            @if(request('q'))
              <a href="{{ url()->current() }}" class="px-3 py-2 bg-gray-200 rounded text-sm">Clear</a>
            @endif
          </form>
        </div>

        @if (session('status'))
          <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="border-b">
                <th class="text-left p-2">Student</th>
                <th class="text-left p-2">Assigned Office</th>
                <th class="text-left p-2">Status</th>
                <th class="text-left p-2">Date</th>
                <th class="text-left p-2">Time In</th>
                <th class="text-left p-2">Time Out</th>
              </tr>
            </thead>
            <tbody>
              @forelse($records as $r)
                @php
                  $pi = optional(optional($r->ojtInfomation)->schoolInformation)->personalInformation;
                @endphp
                <tr class="border-b">
                  <td class="p-2">{{ $pi?->fname }} {{ $pi?->lname }}</td>
                  <td class="p-2">{{ $r->assigned_office }}</td>
                  <td class="p-2">{{ $r->ojt_status }}</td>
                  <td class="p-2">{{ $r->date }}</td>
                  <td class="p-2">{{ $r->time_in }}</td>
                  <td class="p-2">{{ $r->time_out }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="p-4 text-center text-gray-500">No attendance records for today.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-4">{{ $records->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
