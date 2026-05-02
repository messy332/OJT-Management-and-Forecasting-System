@extends('layouts.app')

@section('content')
<div class="py-6">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Navigation Tabs -->
    <div class="mb-2">
      <nav class="flex space-x-8" aria-label="Student Management Sections">
          @if(request()->routeIs('coordinator.*'))
            {{-- Coordinator Navigation --}}
            <a href="{{ route('coordinator.students.personal.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      {{ request()->routeIs('coordinator.students.personal.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              Student Information
            </a>
            <a href="{{ route('coordinator.students.school.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      {{ request()->routeIs('coordinator.students.school.*') ? 'bg-green-100 text-green-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
              </svg>
              School Information
            </a>
            <a href="{{ route('coordinator.students.ojt.index') }}"
          @else
            {{-- Admin Navigation --}}
            <a href="{{ route('students.personal.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      {{ request()->routeIs('students.personal.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              Student Information
            </a>
            <a href="{{ route('students.school.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      {{ request()->routeIs('students.school.*') ? 'bg-green-100 text-green-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
              </svg>
              School Information
            </a>
            <a href="{{ route('students.ojt.index') }}"
          @endif 
             class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                    {{ request()->routeIs('students.ojt.*') ? 'bg-purple-100 text-purple-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
            </svg>
            OJT Information
          </a>
      </nav>
    </div>

    <!-- Search and Filters -->
    <div class="mb-4">
      <form method="GET" action="{{ request()->routeIs('coordinator.*') ? route('coordinator.students.school.index') : route('students.school.index') }}" class="flex flex-wrap items-center gap-3">
        <div class="relative">
          <select name="school_name" onchange="this.form.submit()" class="appearance-none min-w-[150px] px-3 py-2.5 pr-8 border border-gray-300 rounded-lg bg-white text-sm">
            <option value="">All Schools</option>
            @foreach(($filterOptions['schools'] ?? []) as $schoolName)
              <option value="{{ $schoolName }}" {{ request('school_name') === $schoolName ? 'selected' : '' }}>{{ $schoolName }}</option>
            @endforeach
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <div class="relative">
          <select name="department" onchange="this.form.submit()" class="appearance-none min-w-[150px] px-3 py-2.5 pr-8 border border-gray-300 rounded-lg bg-white text-sm">
            <option value="">All Department</option>
            @foreach(($filterOptions['departments'] ?? []) as $department)
              <option value="{{ $department }}" {{ request('department') === $department ? 'selected' : '' }}>{{ $department }}</option>
            @endforeach
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <div class="relative">
          <select name="semester" onchange="this.form.submit()" class="appearance-none min-w-[140px] px-3 py-2.5 pr-8 border border-gray-300 rounded-lg bg-white text-sm">
            <option value="">All Semester</option>
            @foreach(($filterOptions['semesters'] ?? []) as $semester)
              <option value="{{ $semester }}" {{ request('semester') === $semester ? 'selected' : '' }}>{{ $semester }}</option>
            @endforeach
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        @if(request()->hasAny(['school_name', 'department', 'year_level', 'semester']))
          <a href="{{ request()->routeIs('coordinator.*') ? route('coordinator.students.school.index') : route('students.school.index') }}" class="px-3 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Clear</a>
        @endif
      </form>
    </div>

    <!-- Student Management Title -->
    <div class="mb-6">
      <div class="flex items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-900">Student Management</h2>
        @if(request()->routeIs('coordinator.*'))
          <a href="{{ route('coordinator.students.personal.index') }}#add-student" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
          </a>
        @elseif(auth()->user()->role->name !== 'HTE Admin')
          <a href="{{ route('students.personal.index') }}#add-student" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
          </a>
        @endif
      </div>
    </div>

{{-- Main Content --}}
        <!-- School Records Table -->
        <div class="overflow-x-auto border-t border-gray-300 pt-2">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">School</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course / Year</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester / Section</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Academic Year</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @forelse($schools as $s)
                @php
                  $pi = $s->personalInformation ?? null;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-green-600 font-semibold text-sm">{{ substr($pi?->fname ?? 'N', 0, 1) }}</span>
                      </div>
                      <div>
                        <div class="text-sm font-medium text-gray-900">{{ $pi?->fname }} {{ $pi?->lname }}</div>
                        <div class="text-sm text-gray-500">{{ $pi?->student_id ?? 'No ID' }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $s->school_name }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $s->department }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $s->course }}</div>
                    <div class="text-sm text-gray-500">{{ $s->year_level }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $s->semester }}</div>
                    <div class="text-sm text-gray-500">Section {{ $s->section }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $s->academic_year }}</div>
                    <div class="text-sm text-gray-500">{{ $s->student_type }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @if($pi)
                      <div class="flex items-center gap-2">
                        <a href="{{ route('reports.profile', $pi->per_id) }}" class="text-blue-600 hover:text-blue-800" title="School Report" target="_blank">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 00-2 2v8a2 2 0 002 2h1v-2H4V5h12v8h-1v2h1a2 2 0 002-2V5a2 2 0 00-2-2H4z"/><path d="M7 17a1 1 0 001 1h4a1 1 0 001-1v-3H7v3z"/></svg>
                          <span class="sr-only">Report</span>
                        </a>
                        @if(request()->routeIs('coordinator.*'))
                          <a href="{{ route('coordinator.students.personal.edit', $pi->per_id) }}?focus=school" class="text-yellow-600 hover:text-yellow-800" title="Edit (School Section)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                            <span class="sr-only">Edit</span>
                          </a>
                          <form id="delete-school-student-{{ $pi->per_id }}" action="{{ route('coordinator.students.personal.destroy', $pi->per_id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="text-red-600 hover:text-red-700" title="Delete" onclick="openRecordDeleteModal('delete-school-student-{{ $pi->per_id }}', 'Delete this student? This will also remove the related school and OJT records.')">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                              <span class="sr-only">Delete</span>
                            </button>
                          </form>
                        @else
                          <a href="{{ route('students.edit', $pi->per_id) }}?focus=school" class="text-yellow-600 hover:text-yellow-800" title="Edit (School Section)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                            <span class="sr-only">Edit</span>
                          </a>
                          @if(auth()->user()->isAdmin())
                            <form id="delete-school-record-{{ $s->school_id }}" action="{{ route('students.school.destroy', $s->school_id) }}" method="POST" class="inline">
                              @csrf
                              @method('DELETE')
                              <button type="button" class="text-red-600 hover:text-red-700" title="Delete" onclick="openRecordDeleteModal('delete-school-record-{{ $s->school_id }}', 'Delete this school record? This action cannot be undone.')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                                <span class="sr-only">Delete</span>
                              </button>
                            </form>
                          @endif
                        @endif
                      </div>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                      <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                      </svg>
                      <h3 class="text-lg font-medium text-gray-900 mb-2">No school records found</h3>
                      <p class="text-gray-500">No academic records available.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
          {{ $schools->links() }}
        </div>
  </div>
</div>
@include('students.partials.record-feedback-modals')
@endsection
