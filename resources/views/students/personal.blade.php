@extends('layouts.app')

@section('content')
<div class="py-6" x-data="{ openAdd: {{ ($errors->any() || request('add')) ? 'true' : 'false' }}, assignedOffice: '{{ old('assigned_office', request('office')) }}' }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-lg shadow-lg mb-6">
      <div class="px-6 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold text-white mb-2">Student Management</h1>
            <p class="text-blue-100">Comprehensive student information and OJT tracking system</p>
          </div>
          <div class="hidden md:block">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
              <div class="text-white text-sm">Total Students</div>
              <div class="text-white text-2xl font-bold">{{ $people->total() }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="bg-white rounded-lg shadow-md mb-6">
      <div class="px-6 py-4">
        <nav class="flex space-x-8" aria-label="Student Management Sections">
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
             class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                    {{ request()->routeIs('students.ojt.*') ? 'bg-purple-100 text-purple-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
            </svg>
            OJT Information
          </a>
        </nav>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
      <!-- Total Students -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Total Students</p>
            <p class="text-2xl font-bold text-gray-900">{{ $people->total() }}</p>
          </div>
        </div>
      </div>

      <!-- Complete Profile -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Complete Profiles</p>
            <p class="text-2xl font-bold text-gray-900">
              @php
                $completeProfiles = 0;
                foreach($people as $person) {
                  $hasBasicInfo = !empty($person->fname) && !empty($person->lname) && !empty($person->email) && !empty($person->contact_number);
                  $hasSchoolInfo = $person->schoolInformation->isNotEmpty();
                  $hasOjtInfo = false;
                  
                  if ($hasSchoolInfo) {
                    foreach($person->schoolInformation as $school) {
                      if ($school->ojtInfomations->isNotEmpty()) {
                        $hasOjtInfo = true;
                        break;
                      }
                    }
                  }
                  
                  if ($hasBasicInfo && $hasSchoolInfo && $hasOjtInfo) {
                    $completeProfiles++;
                  }
                }
              @endphp
              {{ $completeProfiles }}
            </p>
          </div>
        </div>
      </div>

      <!-- Ongoing OJT -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Ongoing OJT</p>
            <p class="text-2xl font-bold text-gray-900">
              @php
                $ongoingOJT = 0;
                foreach($people as $person) {
                  if ($person->schoolInformation->isNotEmpty()) {
                    foreach($person->schoolInformation as $school) {
                      if ($school->ojtInfomations->isNotEmpty()) {
                        foreach($school->ojtInfomations as $ojt) {
                          if ($ojt->ojt_status === 'Ongoing') {
                            $ongoingOJT++;
                            break 2; // Break out of both loops for this person
                          }
                        }
                      }
                    }
                  }
                }
              @endphp
              {{ $ongoingOJT }}
            </p>
          </div>
        </div>
      </div>

      <!-- Completed OJT -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Completed OJT</p>
            <p class="text-2xl font-bold text-gray-900">
              @php
                $completedOJT = 0;
                foreach($people as $person) {
                  if ($person->schoolInformation->isNotEmpty()) {
                    foreach($person->schoolInformation as $school) {
                      if ($school->ojtInfomations->isNotEmpty()) {
                        foreach($school->ojtInfomations as $ojt) {
                          if ($ojt->ojt_status === 'Completed') {
                            $completedOJT++;
                            break 2; // Break out of both loops for this person
                          }
                        }
                      }
                    }
                  }
                }
              @endphp
              {{ $completedOJT }}
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-
- Main Content -->
    <div class="bg-white rounded-lg shadow-md">
      <!-- Toolbar Section -->
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
          <!-- Title -->
          <div class="flex items-center">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-semibold text-gray-900">Student Information</h2>
              <p class="text-sm text-gray-500">Manage personal details and contact information</p>
            </div>
          </div>
          
          <!-- Actions -->
          <div class="flex flex-col md:flex-row items-center gap-3">
            <form method="GET" class="w-full md:w-auto flex items-center gap-2">
              <div class="relative flex-grow">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search ID, name, email..." 
                       class="w-full md:w-64 pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </div>
              <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                Search
              </button>
              @if(request('q'))
                <a href="{{ url()->current() }}" class="px-4 py-2.5 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition-colors">
                  Clear
                </a>
              @endif
            </form>
            <button @click="openAdd=true" class="w-full md:w-auto px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Add Student
            </button>
          </div>
        </div>
      </div>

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

        <!-- Student Records Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @forelse($people as $p)
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">{{ $p->student_id }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-blue-600 font-semibold text-sm">{{ substr($p->fname ?? 'N', 0, 1) }}</span>
                      </div>
                      <div class="text-sm font-medium text-gray-900">{{ $p->fname }} {{ $p->lname }}</div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">{{ $p->email }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">{{ $p->contact_number }}</td>
                  <td class="px-6 py-4">{{ $p->address }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center space-x-2">
                      <a href="{{ route('reports.profile', $p->per_id) }}" class="text-blue-600 hover:text-blue-800" title="Generate Profile Report" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 00-2 2v8a2 2 0 002 2h1v-2H4V5h12v8h-1v2h1a2 2 0 002-2V5a2 2 0 00-2-2H4z"/><path d="M7 17a1 1 0 001 1h4a1 1 0 001-1v-3H7v3z"/></svg>
                        <span class="sr-only">Report</span>
                      </a>
                      <a href="{{ route('admin.attendance.print_student', $p->per_id) }}" class="text-gray-600 hover:text-gray-800" title="Print Attendance" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v3h-2V4H6v3H4V4z"/><path d="M4 9a2 2 0 00-2 2v3h4v4h8v-4h4v-3a2 2 0 00-2-2H4zm6 8H8v-3h2v3z"/></svg>
                        <span class="sr-only">Print</span>
                      </a>
                      <a href="{{ route('students.edit', $p->per_id) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                        <span class="sr-only">Edit</span>
                      </a>
                      <form action="{{ route('students.destroy', $p->per_id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" title="Delete" onclick="return confirm('Delete this student? This will remove related records due to cascading FKs.')">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                          <span class="sr-only">Delete</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-6 py-4 text-center text-gray-500">No records found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
          {{ $people->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection