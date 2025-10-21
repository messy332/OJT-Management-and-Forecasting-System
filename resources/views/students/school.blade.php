@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Students – School Information</h2>
          <form method="GET" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search student, school, course" class="border rounded px-3 py-2 text-sm" />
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
                <th class="text-left p-2">School</th>
                <th class="text-left p-2">Department</th>
                <th class="text-left p-2">Course / Year</th>
                <th class="text-left p-2">Semester / Section</th>
              </tr>
            </thead>
            <tbody>
              @forelse($schools as $s)
                @php
                  $pi = $s->personalInformation ?? null;
                @endphp
                <tr class="border-b align-top">
                  <td class="p-2">{{ $pi?->fname }} {{ $pi?->lname }}</td>
                  <td class="p-2">{{ $s->school_name }}</td>
                  <td class="p-2">{{ $s->department }}</td>
                  <td class="p-2">{{ $s->course }} / {{ $s->year_level }}</td>
                  <td class="p-2">{{ $s->semester }} / {{ $s->section }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="p-4 text-center text-gray-500">No records found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-4">{{ $schools->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection

