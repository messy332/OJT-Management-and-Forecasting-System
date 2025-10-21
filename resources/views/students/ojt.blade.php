@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Students – OJT Information</h2>
          <div class="space-x-2">
            <button onclick="window.print()" class="inline-block px-3 py-2 bg-gray-600 text-white rounded">Print</button>
          </div>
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
                <th class="text-left p-2">Actions</th>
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
                  <td class="p-2 space-x-2">
                    <!-- Edit route can be added later if needed -->
                    <form action="{{ route('students.ojt.destroy', $o->ojt_id) }}" method="POST" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded" onclick="return confirm('Delete this OJT record?')">Delete</button>
                    </form>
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

