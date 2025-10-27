@extends('layouts.app')

@section('content')
<div class="py-6">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-orange-900 to-orange-700 rounded-lg shadow-lg mb-6">
      <div class="px-6 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-white mb-2">Today's Attendance</h1>
            <p class="text-orange-100">Track daily attendance and time records</p>
            <p class="text-orange-200 text-sm">{{ $today }} - <span id="current-time"></span></p>
          </div>
          
          <script>
            function updateCurrentTime() {
              const now = new Date();
              const timeString = now.toLocaleTimeString();
              document.getElementById('current-time').textContent = timeString;
            }
            
            // Update time immediately and then every second
            updateCurrentTime();
            setInterval(updateCurrentTime, 1000);
          </script>
          <div class="hidden md:block">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
              <div class="text-white text-sm">Total Records</div>
              <div class="text-white text-2xl font-bold">{{ $records->total() }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-lg shadow-md">
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">Attendance Records</h2>
          </div>
          <form method="GET" class="flex items-center gap-2">
            <div class="relative">
              <input type="text" name="q" value="{{ request('q') }}" placeholder="Search attendance records..." 
                     class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-orange-500 focus:border-transparent" />
              <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg text-sm hover:bg-orange-700 transition-colors">
              Search
            </button>
            @if(request('q'))
              <a href="{{ url()->current() }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition-colors">
                Clear
              </a>
            @endif
          </form>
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

        <!-- Attendance Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Office</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @forelse($records as $r)
                @php
                  $pi = optional(optional($r->ojtInfomation)->schoolInformation)->personalInformation;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-orange-600 font-semibold text-sm">{{ substr($pi?->fname ?? 'N', 0, 1) }}</span>
                      </div>
                      <div>
                        <div class="text-sm font-medium text-gray-900">{{ $pi?->fname }} {{ $pi?->lname }}</div>
                        <div class="text-sm text-gray-500">{{ $pi?->student_id ?? 'No ID' }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $r->assigned_office }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    @php
                      $statusColors = [
                        'Present' => 'bg-green-100 text-green-800',
                        'Late' => 'bg-yellow-100 text-yellow-800',
                        'Absent' => 'bg-red-100 text-red-800',
                        'Excused' => 'bg-blue-100 text-blue-800'
                      ];
                      $statusColor = $statusColors[$r->ojt_status] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">
                      {{ $r->ojt_status }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $r->date }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ $r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i:s A') : '—' }}</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ $r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i:s A') : '—' }}</div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                      <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                      </svg>
                      <h3 class="text-lg font-medium text-gray-900 mb-2">No attendance records for today</h3>
                      <p class="text-gray-500">No attendance data available for {{ $today }}.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
          {{ $records->links() }}
        </div>
      </div>
    </div>
  </div>
      </div>
    </div>
  </div>
</div>
@endsection
