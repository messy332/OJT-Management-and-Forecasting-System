@extends('layouts.app')

@section('content')
<div class="py-6">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-purple-900 to-purple-700 rounded-lg shadow-lg mb-6">
      <div class="px-6 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-white mb-2">OJT Information Management</h1>
            <p class="text-purple-100">Track and manage internship programs</p>
          </div>
          <div class="hidden md:block">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
              <div class="text-white text-sm">Total OJT Records</div>
              <div class="text-white text-2xl font-bold">{{ $ojts->total() }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-lg shadow-md">
      <!-- Toolbar Section -->
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
          <!-- Title -->
          <div class="flex items-center">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
              </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-900">OJT Records</h2>
          </div>

          <!-- Actions -->
          <div class="flex flex-col md:flex-row items-center gap-3">
            <form method="GET" class="w-full md:w-auto flex items-center gap-2">
              <div class="relative flex-grow">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search OJT records..."
                       class="w-full md:w-64 pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent" />
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </div>
              <button type="submit" class="px-5 py-2.5 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors">
                Search
              </button>
              @if(request('q'))
                <a href="{{ url()->current() }}" class="px-4 py-2.5 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition-colors">
                  Clear
                </a>
              @endif
            </form>
            <a href="{{ route('students.personal.index', ['add' => 1]) }}" class="w-full md:w-auto px-5 py-2.5 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Add Student
            </a>
          </div>
        </div>
      </div>

      <div class="p-6">

      <div class="p-6">
        @if (session('status'))
          <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span class="text-green-700 font-medium">{{ session('status') }}</span>
            </div>
          </div>
        @endif

        <!-- OJT Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Office</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Progress</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @forelse($ojts as $o)
                @php
                  $pi = $o->schoolInformation->personalInformation ?? null;
                  $progress = $o->required_ojt_hours > 0 ? round(($o->hours_rendered / $o->required_ojt_hours) * 100, 1) : 0;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-purple-600 font-semibold text-sm">{{ substr($pi?->fname ?? 'N', 0, 1) }}</span>
                      </div>
                      <div>
                        <div class="text-sm font-medium text-gray-900">{{ $pi?->fname }} {{ $pi?->lname }}</div>
                        <div class="text-sm text-gray-500">{{ $pi?->student_id ?? 'No ID' }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $o->assigned_office }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    @php
                      $statusColors = [
                        'Completed' => 'bg-green-100 text-green-800',
                        'Ongoing' => 'bg-blue-100 text-blue-800',
                        'Pending' => 'bg-yellow-100 text-yellow-800'
                      ];
                      $statusColor = $statusColors[$o->ojt_status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">
                      {{ $o->ojt_status }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $o->hours_rendered }}h / {{ $o->required_ojt_hours }}h</div>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                      <div class="bg-purple-600 h-2 rounded-full" style="width: {{ min($progress, 100) }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ $progress }}% complete</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $o->ojt_start_date }}</div>
                    <div class="text-sm text-gray-500">to {{ $o->ojt_end_date ?: 'TBD' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @if($pi)
                      <div class="flex items-center gap-2">
                        <a href="{{ route('students.edit', $pi->per_id) }}" class="text-gray-600 hover:text-gray-800" title="View Personal Information">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2.166 10C3.058 6.943 6.058 4.5 10 4.5s6.942 2.443 7.834 5.5C16.942 13.057 13.942 15.5 10 15.5S3.058 13.057 2.166 10zM10 13a3 3 0 100-6 3 3 0 000 6z"/></svg>
                          <span class="sr-only">View</span>
                        </a>
                        <a href="{{ route('students.edit', $pi->per_id) }}?focus=ojt" class="text-yellow-600 hover:text-yellow-800" title="Edit (OJT Section)">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                          <span class="sr-only">Edit</span>
                        </a>
                        <form action="{{ route('students.destroy', $pi->per_id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this student? This will remove related records.')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                            <span class="sr-only">Delete</span>
                          </button>
                        </form>
                        <a href="{{ route('reports.ojt', $pi->per_id) }}" class="text-blue-600 hover:text-blue-800" title="OJT Report" target="_blank">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 00-2 2v8a2 2 0 002 2h1v-2H4V5h12v8h-1v2h1a2 2 0 002-2V5a2 2 0 00-2-2H4z"/><path d="M7 17a1 1 0 001 1h4a1 1 0 001-1v-3H7v3z"/></svg>
                          <span class="sr-only">Report</span>
                        </a>
                      </div>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                      <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                      </svg>
                      <h3 class="text-lg font-medium text-gray-900 mb-2">No OJT records found</h3>
                      <p class="text-gray-500">No internship records available.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
          {{ $ojts->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

