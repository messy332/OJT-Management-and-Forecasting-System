@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <h2 class="text-xl font-semibold mb-4">Attendance History — {{ $personal->fname }} {{ $personal->lname }}</h2>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="border-b">
                <th class="text-left p-2">Date</th>
                <th class="text-left p-2">Time In</th>
                <th class="text-left p-2">Time Out</th>
                <th class="text-left p-2">Status</th>
                <th class="text-left p-2">Assigned Office</th>
              </tr>
            </thead>
            <tbody>
              @forelse($records as $r)
                <tr class="border-b">
                  <td class="p-2">{{ $r->date }}</td>
                  <td class="p-2">{{ $r->time_in }}</td>
                  <td class="p-2">{{ $r->time_out }}</td>
                  <td class="p-2">{{ $r->ojt_status }}</td>
                  <td class="p-2">{{ $r->assigned_office }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="p-4 text-center text-gray-500">No attendance records found.</td>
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
