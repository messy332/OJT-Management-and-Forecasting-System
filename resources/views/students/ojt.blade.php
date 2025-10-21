@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Students – OJT Information</h2>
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
                <th class="text-left p-2">Required / Rendered</th>
                <th class="text-left p-2">Dates</th>
                <th class="text-left p-2">Report</th>
              </tr>
            </thead>
            <tbody>
              @forelse($ojts as $o)
                @php
                  $pi = $o->schoolInformation->personalInformation ?? null;
                @endphp
                <tr class="border-b align-top">
                  <td class="p-2">{{ $pi?->fname }} {{ $pi?->lname }}</td>
                  <td class="p-2">{{ $o->assigned_office }}</td>
                  <td class="p-2">{{ $o->ojt_status }}</td>
                  <td class="p-2">{{ $o->required_ojt_hours }}h / {{ $o->hours_rendered }}h</td>
                  <td class="p-2">{{ $o->ojt_start_date }} – {{ $o->ojt_end_date }}</td>
                  <td class="p-2">
                    @if($pi)
                    <a href="{{ route('reports.ojt', $pi->per_id) }}" class="inline-flex items-center justify-center p-2 text-blue-600 hover:text-blue-700" title="Generate OJT Report" target="_blank">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 00-2 2v8a2 2 0 002 2h1v-2H4V5h12v8h-1v2h1a2 2 0 002-2V5a2 2 0 00-2-2H4z"/><path d="M7 17a1 1 0 001 1h4a1 1 0 001-1v-3H7v3z"/></svg>
                      <span class="sr-only">Report</span>
                    </a>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="p-4 text-center text-gray-500">No records found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-4">{{ $ojts->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection

