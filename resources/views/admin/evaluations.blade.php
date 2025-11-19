@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1">Total Students</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $students->total() }}</div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-yellow-600 uppercase tracking-wide mb-1">Pending Evaluation</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $students->where('ojt_status', 'Pending')->count() }}</div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-indigo-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wide mb-1">Ongoing</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $students->where('ojt_status', 'Ongoing')->count() }}</div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-green-600 uppercase tracking-wide mb-1">Completed</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $students->where('ojt_status', 'Completed')->count() }}</div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.evaluations') }}" id="filterForm" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div>
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
            <input type="text" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black hover:border-black"
                   id="search" name="search" value="{{ request('search') }}" placeholder="Student name, supervisor, or office..."
                   onkeypress="if(event.key === 'Enter') { document.getElementById('filterForm').submit(); }">
        </div>
        <div>
            <label for="supervisor" class="block text-sm font-medium text-gray-700 mb-2">Supervisor</label>
            <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                    id="supervisor" name="supervisor"
                    onchange="document.getElementById('filterForm').submit()">
                <option value="">All Supervisors</option>
                @foreach($supervisors as $supervisor)
                    <option value="{{ $supervisor }}" {{ request('supervisor') == $supervisor ? 'selected' : '' }}>
                        {{ $supervisor }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="office" class="block text-sm font-medium text-gray-700 mb-2">Office</label>
            <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                    id="office" name="office"
                    onchange="document.getElementById('filterForm').submit()">
                <option value="">All Offices</option>
                @foreach($offices as $office)
                    <option value="{{ $office }}" {{ request('office') == $office ? 'selected' : '' }}>
                        {{ $office }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                    id="status" name="status"
                    onchange="document.getElementById('filterForm').submit()">
                <option value="">All Statuses</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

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
                      {{ request()->routeIs('students.ojt.*') || request()->routeIs('coordinator.students.ojt.*') ? 'bg-purple-100 text-purple-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
              </svg>
              OJT Information
            </a>
        </nav>
      </div>
      
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Student Evaluations</h1>
                    {{-- <p class="text-gray-600 text-sm">Comprehensive evaluation management for all students</p> --}}
                </div>
            </div>
            <a href="{{ route('evaluations.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add Evaluation
            </a>
        </div>
    </div>

    <!-- Students Evaluation Table -->
    <div class="border-t border-gray-300 mb-2"></div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supervisor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OJT Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Progress</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($students as $student)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $student->fname }} {{ $student->lname }}
                                        </div>
                                        <div class="text-sm text-gray-500">{{ $student->student_id }}</div>
                                        @if($student->course)
                                            <div class="text-sm text-blue-600">{{ $student->course }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $student->supervisor_fname ?? 'Not Assigned' }}</div>
                                    @if($student->coordinator_fname)
                                        <div class="text-sm text-gray-500">Coord: {{ $student->coordinator_fname }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->assigned_office ?? 'Not Assigned' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $student->ojt_status == 'Completed' ? 'bg-green-100 text-green-800' :
                                           ($student->ojt_status == 'Ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ $student->ojt_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $hoursRendered = $student->hours_rendered ?? 0;
                                        $requiredHours = $student->required_ojt_hours ?? 480;
                                        $progress = $requiredHours > 0 ? ($hoursRendered / $requiredHours) * 100 : 0;
                                    @endphp
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                        <div class="h-2 rounded-full {{ $progress >= 100 ? 'bg-green-600' : ($progress >= 75 ? 'bg-blue-600' : ($progress >= 50 ? 'bg-yellow-600' : 'bg-red-600')) }}"
                                             style="width: {{ min($progress, 100) }}%"></div>
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        {{ number_format($progress, 1) }}% - {{ $hoursRendered }} / {{ $requiredHours }} hours
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        // Calculate performance based on tasks completion, attendance, etc.
                                        $performance = 'Not Evaluated';
                                        $badgeClass = 'bg-gray-100 text-gray-800';

                                        // This would be calculated based on actual evaluation data
                                        if($student->ojt_status == 'Completed') {
                                            $performance = 'Excellent';
                                            $badgeClass = 'bg-green-100 text-green-800';
                                        } elseif($student->ojt_status == 'Ongoing') {
                                            $performance = 'In Progress';
                                            $badgeClass = 'bg-blue-100 text-blue-800';
                                        }
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">{{ $performance }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        @if($student->student_id)
                                            @php
                                                // Get the latest evaluation for this student
                                                $evaluation = \App\Models\Evaluation::where('student_id', $student->student_id)
                                                    ->latest()
                                                    ->first();
                                            @endphp
                                            
                                            @if($evaluation)
                                                {{-- View Evaluation --}}
                                                <a href="{{ route('evaluations.show', ['evaluation' => $evaluation->id]) }}"
                                                   class="text-blue-600 hover:text-blue-900 transition-colors" title="View Evaluation">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                </a>
                                            @else
                                                {{-- No evaluation yet, show disabled view --}}
                                                <span class="text-gray-400 cursor-not-allowed" title="No Evaluation Yet">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                </span>
                                            @endif
                                            
                                            {{-- Add Evaluation --}}
                                            <a href="{{ route('evaluations.create', ['student_id' => $student->student_id]) }}"
                                               class="text-green-600 hover:text-green-900 transition-colors"
                                               title="Add Evaluation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                            </a>
                                            
                                            @if($evaluation)
                                                {{-- Edit Evaluation --}}
                                                <a href="{{ route('evaluations.edit', ['evaluation' => $evaluation->id]) }}"
                                                   class="text-yellow-600 hover:text-yellow-900 transition-colors" title="Edit Evaluation">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </a>
                                                
                                                {{-- Delete Evaluation --}}
                                                <form action="{{ route('evaluations.destroy', ['evaluation' => $evaluation->id]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this evaluation?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 transition-colors" title="Delete Evaluation">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- No evaluation, show disabled edit and delete --}}
                                                <span class="text-gray-400 cursor-not-allowed" title="No Evaluation to Edit">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </span>
                                                <span class="text-gray-400 cursor-not-allowed" title="No Evaluation to Delete">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-xs text-red-600">No Student ID</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        <p class="text-sm">No students found matching your criteria.</p>
                                    </div>
                                </td>
                            </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($students->hasPages())
        <div class="mt-4">
            {{ $students->links() }}
        </div>
    @endif
    </div>
</div>

<!-- Export Modal -->
<div id="exportModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Export Evaluations</h3>
                <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeExportModal()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-4">Choose export format and options:</p>
                <form id="exportForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Format</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" name="format" required>
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Include</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="include_tasks" checked class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Task Performance</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="include_attendance" checked class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Attendance Records</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="include_evaluations" checked class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Evaluation Scores</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500" onclick="closeExportModal()">
                    Cancel
                </button>
                <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500" onclick="processExport()">
                    Export
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function toggleExportMenu() {
    const menu = document.getElementById('exportMenu');
    menu.classList.toggle('hidden');
}

function exportEvaluations(format) {
    document.querySelector('#exportForm select[name="format"]').value = format;
    document.getElementById('exportModal').classList.remove('hidden');
    document.getElementById('exportMenu').classList.add('hidden');
}

function closeExportModal() {
    document.getElementById('exportModal').classList.add('hidden');
}

function processExport() {
    // Implementation for export functionality
    alert('Export functionality will be implemented soon.');
    closeExportModal();
}

// Close modal when clicking outside
document.getElementById('exportModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeExportModal();
    }
});

// Close export menu when clicking outside
document.addEventListener('click', function(e) {
    const menu = document.getElementById('exportMenu');
    const button = e.target.closest('button');
    if (!button || !button.onclick || button.onclick.toString().indexOf('toggleExportMenu') === -1) {
        menu.classList.add('hidden');
    }
});
</script>
@endsection
