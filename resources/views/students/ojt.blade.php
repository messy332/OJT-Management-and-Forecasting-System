@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Students – OJT Information</h2>
          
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
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="p-4 text-center text-gray-500">No records found.</td>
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

