@extends('layouts.app')

@section('content')
<div class="py-6">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-lg shadow-lg mb-6">
      <div class="px-6 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold text-white mb-2">Student Information</h1>
            <p class="text-blue-100">View student personal details</p>
          </div>
          <div class="hidden md:block">
            <a href="{{ url()->previous() }}" class="px-6 py-2 bg-white/20 backdrop-blur-sm text-white rounded-lg hover:bg-white/30 transition-colors flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
              </svg>
              Back
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Student Information Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Personal Information</h2>
      </div>
      
      <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Student ID -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Student ID</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->student_id }}</p>
          </div>

          <!-- First Name -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->fname }}</p>
          </div>

          <!-- Last Name -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->lname }}</p>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->email ?? 'N/A' }}</p>
          </div>

          <!-- Contact Number -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->contact_number ?? 'N/A' }}</p>
          </div>

          <!-- Date of Birth -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->date_of_birth ? \Carbon\Carbon::parse($person->date_of_birth)->format('F d, Y') : 'N/A' }}</p>
          </div>

          <!-- Age -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Age</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->age ?? 'N/A' }}</p>
          </div>

          <!-- Gender -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->gender ?? 'N/A' }}</p>
          </div>

          <!-- Address -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->address ?? 'N/A' }}</p>
          </div>

          <!-- Emergency Contact -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact Person</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->person_contact ?? 'N/A' }}</p>
          </div>

          <!-- Emergency Contact Number -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact Number</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->person_contact_number ?? 'N/A' }}</p>
          </div>
        </div>
      </div>
    </div>

    {{-- Login Credentials Card (visible to admins/managers only) --}}
    @if($linkedUser)
    <div class="bg-white rounded-lg shadow-md overflow-hidden mt-6 border-l-4 border-blue-500">
      <div class="px-6 py-4 bg-blue-50 border-b border-blue-200">
        <h2 class="text-xl font-semibold text-blue-800">Login Credentials</h2>
        <p class="text-sm text-blue-600 mt-1">Student uses these credentials to log in to the system.</p>
      </div>
      <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Login Email</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg font-mono">{{ $linkedUser->email }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Default Password</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg font-mono">12345678</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Status</label>
            <p class="bg-gray-50 px-4 py-2 rounded-lg">
              @if($linkedUser->is_default_password || $linkedUser->must_change_password)
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                  Using default password — must change on first login
                </span>
              @else
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                  Password has been changed
                </span>
              @endif
            </p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Account Status</label>
            <p class="bg-gray-50 px-4 py-2 rounded-lg">
              @if($linkedUser->is_active)
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
              @else
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
              @endif
            </p>
          </div>
        </div>
      </div>
    </div>
    @else
    <div class="bg-white rounded-lg shadow-md overflow-hidden mt-6 border-l-4 border-red-400">
      <div class="px-6 py-4 bg-red-50">
        <p class="text-red-700 font-medium">No login account found for this student.</p>
        <p class="text-sm text-red-500 mt-1">The student email ({{ $person->email ?? 'not set' }}) does not match any user account. Please check the email or recreate the account.</p>
      </div>
    </div>
    @endif

    @if($person->schoolInformation)
    <!-- School Information Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mt-6">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">School Information</h2>
      </div>
      
      <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- School Name -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">School Name</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->school_name ?? 'N/A' }}</p>
          </div>

          <!-- Department -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->department ?? 'N/A' }}</p>
          </div>

          <!-- Course -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Course</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->course ?? 'N/A' }}</p>
          </div>

          <!-- Year Level -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Year Level</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->year_level ?? 'N/A' }}</p>
          </div>

          <!-- Semester -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->semester ?? 'N/A' }}</p>
          </div>

          <!-- Section -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Section</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->section ?? 'N/A' }}</p>
          </div>

          <!-- Student Type -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Student Type</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->student_type ?? 'N/A' }}</p>
          </div>

          <!-- Academic Year -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $person->schoolInformation->academic_year ?? 'N/A' }}</p>
          </div>
        </div>
      </div>
    </div>

    @php
      $latestOjt = $person->schoolInformation->ojtInfomation->sortByDesc('ojt_start_date')->first();
    @endphp

    @if($latestOjt)
    <!-- OJT Information Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mt-6">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">OJT Information</h2>
      </div>
      
      <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Assigned Office -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Office</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->assigned_office ?? 'N/A' }}</p>
          </div>

          <!-- OJT Status -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">OJT Status</label>
            <p class="bg-gray-50 px-4 py-2 rounded-lg">
              <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                @if($latestOjt->ojt_status == 'Ongoing') bg-green-100 text-green-800
                @elseif($latestOjt->ojt_status == 'Completed') bg-blue-100 text-blue-800
                @elseif($latestOjt->ojt_status == 'Pending') bg-yellow-100 text-yellow-800
                @else bg-gray-100 text-gray-800 @endif">
                {{ $latestOjt->ojt_status }}
              </span>
            </p>
          </div>

          <!-- Supervisor -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Supervisor</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->supervisor_fname ?? 'N/A' }}</p>
          </div>

          <!-- Coordinator -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Coordinator</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->coordinator_fname ?? 'N/A' }}</p>
          </div>

          <!-- Required Hours -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Required OJT Hours</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->required_ojt_hours ?? 'N/A' }} hours</p>
          </div>

          <!-- Hours Rendered -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Hours Rendered</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->hours_rendered ?? 0 }} hours</p>
          </div>

          <!-- Start Date -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">OJT Start Date</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->ojt_start_date ? \Carbon\Carbon::parse($latestOjt->ojt_start_date)->format('F d, Y') : 'N/A' }}</p>
          </div>

          <!-- End Date -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">OJT End Date</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->ojt_end_date ? \Carbon\Carbon::parse($latestOjt->ojt_end_date)->format('F d, Y') : 'N/A' }}</p>
          </div>

          <!-- Skills Specialization -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Skills/Specialization</label>
            <p class="text-gray-900 bg-gray-50 px-4 py-2 rounded-lg">{{ $latestOjt->skills_specialization ?? 'N/A' }}</p>
          </div>
        </div>
      </div>
    </div>
    @endif
    @endif

    <!-- Action Buttons -->
    <div class="mt-6 flex justify-between">
      <a href="{{ url()->previous() }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
        Back to List
      </a>
      
      @if(auth()->user()->role->slug === 'super_admin')
      <a href="{{ route('students.edit', $person->per_id) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
        Edit Student
      </a>
      @endif
    </div>
  </div>
</div>
@endsection
