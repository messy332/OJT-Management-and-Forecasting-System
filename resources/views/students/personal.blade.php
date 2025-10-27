@extends('layouts.app')

@section('content')
<div class="py-6" x-data="{ openAdd: {{ ($errors->any() || request('add')) ? 'true' : 'false' }}, assignedOffice: '{{ old('assigned_office', request('office')) }}' }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-lg shadow-lg mb-6">
      <div class="px-6 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-white mb-2">Personal Information Management</h1>
            <p class="text-blue-100">Manage student profiles and personal details</p>
          </div>
          <div class="hidden md:block">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
              <div class="text-white text-sm">Total Student Records</div>
              <div class="text-white text-2xl font-bold">{{ $people->total() }}</div>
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
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-900">Student Records</h2>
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
            <button @click="openAdd=true" class="w-full md:w-auto px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center justify-center gap-2 mt-[-20px]">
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
                        <button type="submit" class="text-red-600 hover:text-red-800 mt-[20px]" title="Delete" onclick="return confirm('Delete this student? This will remove related records due to cascading FKs.')">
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

  <!-- Add Student Modal -->
  <div x-show="openAdd" x-transition class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/50" @click="openAdd=false"></div>
    <div class="relative bg-white w-full max-w-6xl mx-auto rounded shadow-lg overflow-y-auto max-h-[90vh]">
      <div class="p-6 border-b flex items-center justify-between">
        <h3 class="text-lg font-semibold">Add New Student</h3>
        <button class="text-gray-500 hover:text-gray-700" @click="openAdd=false">✕</button>
      </div>
      <div class="p-6">
        <form id="add-student-modal-form" method="POST" action="{{ route('students.personal.store') }}" class="space-y-8">
          <style>
            /* Hide server-side per-field errors and static helper hints under inputs */
            .mt-1.text-sm.text-red-600:not(.client-error) { display: none; }
            .text-xs.text-gray-500.mt-1 { display: none; }
            /* Dynamic client error styling */
            .client-error { margin-top: 4px; font-size: 13px; color: #e63946; }
          </style>
          @csrf

          <div>
            <h4 class="text-base font-semibold mb-3">Personal Information</h4>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID <span class="text-red-500">*</span></label>
                <input name="student_id" class="w-full border rounded px-3 py-2" required 
                       pattern="^[0-9]{4}-[0-9]{4}$"
                       title="Format must be 4 digits, a hyphen, then 4 digits (e.g., 1234-5678)"
                       maxlength="9"
                       placeholder="1234-5678"
                       autocomplete="off" />
                @error('student_id')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name <span class="text-red-500">*</span></label>
                <input name="fname" class="w-full border rounded px-3 py-2" required 
                       pattern="^[A-Za-z\s]{2,50}$" 
                       title="First name must be 2-50 letters only, no numbers or special characters" 
                       maxlength="50" 
                       minlength="2"
                       placeholder="Enter first name" 
                       autocomplete="given-name"
                       oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')" />
                @error('fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Only letters and spaces allowed</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Last Name <span class="text-red-500">*</span></label>
                <input name="lname" class="w-full border rounded px-3 py-2" required 
                       pattern="^[A-Za-z\s]{2,50}$" 
                       title="Last name must be 2-50 letters only, no numbers or special characters" 
                       maxlength="50" 
                       minlength="2"
                       placeholder="Enter last name" 
                       autocomplete="family-name"
                       oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')" />
                @error('lname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Only letters and spaces allowed</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Age <span class="text-red-500">*</span></label>
                <input type="number" min="16" max="65" name="age" class="w-full border rounded px-3 py-2" required 
                       title="Age must be between 16 and 65 years old" 
                       placeholder="Enter age" 
                       autocomplete="off"
                       oninput="if(this.value < 16) this.value = 16; if(this.value > 65) this.value = 65;" />
                @error('age')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Must be between 16-65 years old</p>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Date of Birth <span class="text-red-500">*</span></label>
                <input type="date" name="date_of_birth" class="w-full border rounded px-3 py-2" required 
                       max="{{ date('Y-m-d', strtotime('-16 years')) }}" 
                       min="{{ date('Y-m-d', strtotime('-65 years')) }}" 
                       title="Must be between 16-65 years old" 
                       autocomplete="bday" />
                @error('date_of_birth')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Must be between 16-65 years old</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Gender <span class="text-red-500">*</span></label>
                <select name="gender" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
                @error('gender')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address <span class="text-red-500">*</span></label>
                <input name="address" class="w-full border rounded px-3 py-2" required 
                       maxlength="200" 
                       placeholder="Enter complete address" />
                @error('address')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                <input name="contact_number" class="w-full border rounded px-3 py-2" required 
                       pattern="^09[0-9]{9}$" 
                       title="Contact number must start with 09 and be exactly 11 digits" 
                       maxlength="11" 
                       minlength="11"
                       placeholder="09XXXXXXXXX" 
                       autocomplete="tel"
                       oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value.length > 11) this.value = this.value.slice(0,11);" />
                @error('contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Must start with 09 and be exactly 11 digits</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" 
                       maxlength="100" 
                       minlength="5"
                       placeholder="example@email.com" 
                       autocomplete="email"
                       pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                       title="Please enter a valid email address" />
                @error('email')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Enter a valid email address</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Username</label>
                <input name="username" class="w-full border rounded px-3 py-2" 
                       pattern="^[A-Za-z0-9_]{3,20}$" 
                       title="Username must be 3-20 characters (letters, numbers, underscore only)" 
                       maxlength="20" 
                       minlength="3"
                       placeholder="Enter username" 
                       autocomplete="username"
                       oninput="this.value = this.value.replace(/[^A-Za-z0-9_]/g, '')" />
                @error('username')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">3-20 characters, letters, numbers, underscore only</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Password</label>
                <div class="relative">
                  <input type="password" name="password" id="password" class="w-full border rounded px-3 py-2 pr-10" 
                         minlength="8" 
                         maxlength="50" 
                         pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$" 
                         title="Password must be at least 8 characters with uppercase, lowercase, number, and special character" 
                         placeholder="Enter password" 
                         autocomplete="new-password" />
                  <button type="button" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700" onclick="togglePassword('password')">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                  </button>
                </div>
                @error('password')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Min 8 chars: uppercase, lowercase, number, special character</p>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Person to Contact</label>
                <input name="person_contact" class="w-full border rounded px-3 py-2" 
                       pattern="[A-Za-z\s]{2,50}" 
                       title="Name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter contact person name" />
                @error('person_contact')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person Contact Number</label>
                <input name="person_contact_number" class="w-full border rounded px-3 py-2" 
                       pattern="[0-9]{11}" 
                       title="Contact number must be 11 digits" 
                       maxlength="11" 
                       placeholder="09XXXXXXXXX" />
                @error('person_contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <div>
            <h4 class="text-base font-semibold mb-3">School Information</h4>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name <span class="text-red-500">*</span></label>
                <input name="school_name" class="w-full border rounded px-3 py-2" required 
                       maxlength="100" 
                       minlength="3"
                       placeholder="Enter school name" 
                       autocomplete="organization"
                       pattern="^[A-Za-z0-9\s.,&-]{3,100}$"
                       title="School name must be 3-100 characters, letters, numbers, spaces, and basic punctuation only" />
                @error('school_name')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">3-100 characters, letters, numbers, spaces, basic punctuation</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department <span class="text-red-500">*</span></label>
                <input name="department" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       minlength="2"
                       placeholder="Enter department" 
                       autocomplete="organization-title"
                       pattern="^[A-Za-z0-9\s.,&-]{2,50}$"
                       title="Department must be 2-50 characters, letters, numbers, spaces, and basic punctuation only" />
                @error('department')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">2-50 characters, letters, numbers, spaces, basic punctuation</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course <span class="text-red-500">*</span></label>
                <input name="course" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       minlength="2"
                       placeholder="Enter course" 
                       autocomplete="organization-title"
                       pattern="^[A-Za-z0-9\s.,&-]{2,50}$"
                       title="Course must be 2-50 characters, letters, numbers, spaces, and basic punctuation only" />
                @error('course')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">2-50 characters, letters, numbers, spaces, basic punctuation</p>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Year Level <span class="text-red-500">*</span></label>
                <select name="year_level" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Year Level</option>
                  <option value="1st Year">1st Year</option>
                  <option value="2nd Year">2nd Year</option>
                  <option value="3rd Year">3rd Year</option>
                  <option value="4th Year" @selected(old('year_level')==='4th Year')>4th Year</option>
                </select>
                @error('year_level')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Semester <span class="text-red-500">*</span></label>
                <select name="semester" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Semester</option>
                  <option value="1st Semester">1st Semester</option>
                  <option value="2nd Semester">2nd Semester</option>
                  <option value="Summer">Summer</option>
                </select>
                @error('semester')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Section <span class="text-red-500">*</span></label>
                <input name="section" class="w-full border rounded px-3 py-2" required 
                       maxlength="20" 
                       minlength="1"
                       placeholder="e.g., A, B, C" 
                       autocomplete="off"
                       pattern="^[A-Za-z0-9\s]{1,20}$"
                       title="Section must be 1-20 characters, letters, numbers, and spaces only" />
                @error('section')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">1-20 characters, letters, numbers, spaces only</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Student Type <span class="text-red-500">*</span></label>
                <select name="student_type" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Type</option>
                  <option value="Regular">Regular</option>
                  <option value="Irregular">Irregular</option>
                  <option value="Transferee">Transferee</option>
                </select>
                @error('student_type')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year <span class="text-red-500">*</span></label>
                <input name="academic_year" class="w-full border rounded px-3 py-2" required 
                       pattern="^20[0-9]{2}-20[0-9]{2}$" 
                       title="Format: YYYY-YYYY (e.g., 2024-2025), must be 20XX-20XX format" 
                       placeholder="2024-2025" 
                       autocomplete="off"
                       maxlength="9"
                       minlength="9"
                       oninput="formatAcademicYear(this)" />
                @error('academic_year')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Format: YYYY-YYYY (e.g., 2024-2025)</p>
              </div>
            </div>
          </div>

          <div>
            <h4 class="text-base font-semibold mb-3">OJT Information</h4>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assigned Office <span class="text-red-500">*</span></label>
                <select name="assigned_office" x-model="assignedOffice" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select office</option>
                  <option value="MIS Office">MIS Office</option>
                  <option value="HR Office">HR Office</option>
                  <option value="Finance Office">Finance Office</option>
                  <option value="Academic Office">Academic Office</option>
                  <option value="Registrar Office">Registrar Office</option>
                  <option value="Library">Library</option>
                  <option value="IT Department">IT Department</option>
                  <option value="Other">Other</option>
                </select>
                @error('assigned_office')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <input x-show="assignedOffice === 'Other'" x-transition name="assigned_office_other" x-bind:disabled="assignedOffice !== 'Other'" placeholder="Enter custom office" class="mt-2 w-full border rounded px-3 py-2" value="{{ old('assigned_office_other') }}" maxlength="50" />
                @error('assigned_office_other')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours <span class="text-red-500">*</span></label>
                <input type="number" min="1" max="2000" name="required_ojt_hours" class="w-full border rounded px-3 py-2" required 
                       title="Required hours must be between 1-2000" 
                       placeholder="Enter required hours" 
                       autocomplete="off"
                       oninput="if(this.value < 1) this.value = 1; if(this.value > 2000) this.value = 2000;" />
                @error('required_ojt_hours')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Must be between 1-2000 hours</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered <span class="text-red-500">*</span></label>
                <input type="number" min="0" max="2000" name="hours_rendered" class="w-full border rounded px-3 py-2" required 
                       title="Hours rendered must be between 0-2000" 
                       placeholder="Enter hours rendered" 
                       autocomplete="off"
                       oninput="if(this.value < 0) this.value = 0; if(this.value > 2000) this.value = 2000;" />
                @error('hours_rendered')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Must be between 0-2000 hours</p>
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date <span class="text-red-500">*</span></label>
                <input type="date" name="ojt_start_date" class="w-full border rounded px-3 py-2" required 
                       min="{{ date('Y-m-d') }}" 
                       max="{{ date('Y-m-d', strtotime('+2 years')) }}"
                       title="Start date cannot be in the past and cannot be more than 2 years in the future" 
                       autocomplete="off" />
                @error('ojt_start_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Cannot be in the past or more than 2 years ahead</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date</label>
                <input type="date" name="ojt_end_date" class="w-full border rounded px-3 py-2" 
                       min="{{ date('Y-m-d') }}" 
                       max="{{ date('Y-m-d', strtotime('+3 years')) }}"
                       title="End date cannot be in the past and cannot be more than 3 years in the future" 
                       autocomplete="off" />
                @error('ojt_end_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Cannot be in the past or more than 3 years ahead</p>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Supervisor Name</label>
                <input name="supervisor_fname" class="w-full border rounded px-3 py-2" 
                       pattern="^[A-Za-z\s.,]{2,50}$" 
                       title="Name must be 2-50 letters, spaces, commas, and periods only" 
                       maxlength="50" 
                       minlength="2"
                       placeholder="Enter supervisor name" 
                       autocomplete="name"
                       oninput="this.value = this.value.replace(/[^A-Za-z\s.,]/g, '')" />
                @error('supervisor_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">2-50 characters, letters, spaces, commas, periods only</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name</label>
                <input name="coordinator_fname" class="w-full border rounded px-3 py-2" 
                       pattern="^[A-Za-z\s.,]{2,50}$" 
                       title="Name must be 2-50 letters, spaces, commas, and periods only" 
                       maxlength="50" 
                       minlength="2"
                       placeholder="Enter coordinator name" 
                       autocomplete="name"
                       oninput="this.value = this.value.replace(/[^A-Za-z\s.,]/g, '')" />
                @error('coordinator_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">2-50 characters, letters, spaces, commas, periods only</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact</label>
                <input name="coordinator_contact_number" class="w-full border rounded px-3 py-2" 
                       pattern="^09[0-9]{9}$" 
                       title="Contact number must start with 09 and be exactly 11 digits" 
                       maxlength="11" 
                       minlength="11"
                       placeholder="09XXXXXXXXX" 
                       autocomplete="tel"
                       oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value.length > 11) this.value = this.value.slice(0,11);" />
                @error('coordinator_contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Must start with 09 and be exactly 11 digits</p>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Skills Specialization</label>
                <input name="skills_specialization" class="w-full border rounded px-3 py-2" 
                       maxlength="100" 
                       minlength="2"
                       placeholder="Enter skills specialization" 
                       autocomplete="off"
                       pattern="^[A-Za-z0-9\s.,&-]{2,100}$"
                       title="Skills specialization must be 2-100 characters, letters, numbers, spaces, and basic punctuation only" />
                @error('skills_specialization')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">2-100 characters, letters, numbers, spaces, basic punctuation</p>
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Status <span class="text-red-500">*</span></label>
                <select name="ojt_status" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select status</option>
                  <option value="Ongoing" @selected(old('ojt_status')==='Ongoing')>Ongoing</option>
                  <option value="Completed" @selected(old('ojt_status')==='Completed')>Completed</option>
                  <option value="Pending" @selected(old('ojt_status')==='Pending')>Pending</option>
                </select>
                @error('ojt_status')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div class="col-span-3">
                <label class="block text-sm text-gray-700">Remarks</label>
                <textarea name="remarks" class="w-full border rounded px-3 py-2" rows="3" 
                          maxlength="500" 
                          minlength="2"
                          placeholder="Enter remarks (optional)"
                          pattern="^[A-Za-z0-9\s.,!?&-]{2,500}$"
                          title="Remarks must be 2-500 characters, letters, numbers, spaces, and basic punctuation only"></textarea>
                @error('remarks')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">2-500 characters, letters, numbers, spaces, basic punctuation</p>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2">
            <button type="button" class="px-4 py-2 bg-gray-200 rounded" @click="openAdd=false">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded" onclick="return validateForm()">Save Student</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

<script>
function validateForm() {
    const form = document.querySelector('form[action*="students.personal.store"]');
    const requiredFields = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    // Clear previous error messages
    document.querySelectorAll('.field-error').forEach(error => error.remove());
    
    requiredFields.forEach(field => {
        const value = field.value.trim();
        const fieldName = field.name;
        
        // Remove existing error styling
        field.classList.remove('border-red-500');
        
        if (!value) {
            showFieldError(field, `${getFieldLabel(fieldName)} is required`);
            isValid = false;
        } else {
            // Additional validation based on field type
            if (fieldName === 'student_id' && !/^\d{4}-\d{4}$/.test(value)) {
                showFieldError(field, 'Student ID must be in the format 1234-5678');
                isValid = false;
            } else if ((fieldName === 'fname' || fieldName === 'lname') && !/^[A-Za-z\s]{2,50}$/.test(value)) {
                showFieldError(field, 'Name must be 2-50 letters only');
                isValid = false;
            } else if (fieldName === 'age' && (value < 16 || value > 65)) {
                showFieldError(field, 'Age must be between 16 and 65');
                isValid = false;
            } else if (fieldName === 'contact_number' && !/^09\d{9}$/.test(value)) {
                showFieldError(field, 'Contact number must start with 09 and be exactly 11 digits');
                isValid = false;
            } else if (fieldName === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                showFieldError(field, 'Please enter a valid email address');
                isValid = false;
            } else if (fieldName === 'academic_year' && !/^[0-9]{4}-[0-9]{4}$/.test(value)) {
                showFieldError(field, 'Academic year must be in format YYYY-YYYY');
                isValid = false;
            }
        }
    });
    
    // Validate date ranges
    const startDate = form.querySelector('input[name="ojt_start_date"]');
    const endDate = form.querySelector('input[name="ojt_end_date"]');
    
    if (startDate && endDate && startDate.value && endDate.value) {
        if (new Date(endDate.value) <= new Date(startDate.value)) {
            showFieldError(endDate, 'End date must be after start date');
            isValid = false;
        }
    }
    
    if (!isValid) {
        alert('Please correct the errors before submitting the form.');
    }
    
    return isValid;
}

function showFieldError(field, message) {
    field.classList.add('border-red-500');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error mt-1 text-sm text-red-600';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

function getFieldLabel(fieldName) {
    const labels = {
        'student_id': 'Student ID',
        'fname': 'First Name',
        'lname': 'Last Name',
        'age': 'Age',
        'date_of_birth': 'Date of Birth',
        'gender': 'Gender',
        'address': 'Address',
        'contact_number': 'Contact Number',
        'email': 'Email',
        'school_name': 'School Name',
        'department': 'Department',
        'course': 'Course',
        'year_level': 'Year Level',
        'semester': 'Semester',
        'section': 'Section',
        'student_type': 'Student Type',
        'academic_year': 'Academic Year',
        'assigned_office': 'Assigned Office',
        'required_ojt_hours': 'Required OJT Hours',
        'hours_rendered': 'Hours Rendered',
        'ojt_start_date': 'OJT Start Date',
        'ojt_status': 'OJT Status'
    };
    return labels[fieldName] || fieldName;
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('add-student-modal-form');
  if (!form) return;
  const idInput = form.querySelector('input[name="student_id"]');
  const dobInput = form.querySelector('input[name="date_of_birth"]');
  const ageInput = form.querySelector('input[name="age"]');
  const fields = form.querySelectorAll('input, select, textarea');
  const startInput = form.querySelector('input[name="ojt_start_date"]');
  const endInput = form.querySelector('input[name="ojt_end_date"]');

  if (idInput) {
    idInput.addEventListener('input', () => {
      let d = idInput.value.replace(/[^0-9]/g, '').slice(0, 8);
      idInput.value = d.length > 4 ? d.slice(0,4) + '-' + d.slice(4) : d;
      validateField(idInput);
    });
  }

  function calcAge(s) {
    if (!s) return '';
    const t = new Date();
    const d = new Date(s);
    if (isNaN(d.getTime())) return '';
    let a = t.getFullYear() - d.getFullYear();
    const m = t.getMonth() - d.getMonth();
    if (m < 0 || (m === 0 && t.getDate() < d.getDate())) a--;
    return a;
  }

  function syncAge() {
    if (!dobInput || !ageInput) return;
    const a = calcAge(dobInput.value);
    if (a !== '') {
      ageInput.value = a;
      ageInput.min = '16';
      ageInput.max = '65';
    }
  }

  if (dobInput) {
    dobInput.addEventListener('change', syncAge);
    dobInput.addEventListener('input', syncAge);
    syncAge();
  }

  function getErrorMessage(field) {
    const v = field.validity;
    const name = field.name || '';
    if (v.valueMissing) {
      const req = {
        student_id: 'This field is required.',
        fname: 'This field is required.',
        lname: 'This field is required.',
        age: 'This field is required.',
        date_of_birth: 'This field is required.',
        gender: 'This field is required.',
        address: 'This field is required.',
        contact_number: 'This field is required.',
        email: 'This field is required.',
        username: 'This field is required.',
        password: 'This field is required.',
        school_name: 'This field is required.',
        department: 'This field is required.',
        course: 'This field is required.',
        year_level: 'This field is required.',
        semester: 'This field is required.',
        section: 'This field is required.',
        student_type: 'This field is required.',
        academic_year: 'This field is required.',
        assigned_office: 'This field is required.',
        required_ojt_hours: 'This field is required.',
        hours_rendered: 'This field is required.',
        ojt_start_date: 'This field is required.',
        ojt_end_date: 'This field is required.',
        supervisor_fname: 'This field is required.',
        coordinator_fname: 'This field is required.',
        coordinator_contact_number: 'This field is required.',
        skills_specialization: 'This field is required.',
        ojt_status: 'This field is required.',
        remarks: 'This field is required.'
      };
      return req[name] || 'This field is required.';
    }
    if (v.typeMismatch) return name === 'email' ? 'Enter a valid email address.' : 'Invalid value.';
    if (v.patternMismatch) {
      const map = {
        student_id: 'Invalid Student ID format. Use e.g., 1234-5678.',
        fname: 'Name must contain only letters and spaces.',
        lname: 'Name must contain only letters and spaces.',
        contact_number: 'Contact number must start with 09 and have exactly 11 digits.',
        username: 'Username must be 3-20 characters: letters, numbers, underscore.',
        password: 'Password must contain at least 8 characters with uppercase, lowercase, number, and special character.',
        academic_year: 'Academic year must be YYYY-YYYY.'
      };
      return map[name] || field.title || 'Invalid format.';
    }
    if (v.rangeUnderflow || v.rangeOverflow) {
      if (name === 'age') return 'Age must be between 16 and 65.';
      if (name === 'required_ojt_hours') return 'Must be between 1 and 2000.';
      if (name === 'hours_rendered') return 'Must be between 0 and 2000.';
      return 'Out of range.';
    }
    if (v.tooShort) return 'Too short.';
    if (v.tooLong) return 'Too long.';
    if (v.stepMismatch) return 'Invalid step value.';
    // Custom cross-field rules
    if (name === 'age') {
      const a = parseInt(field.value, 10);
      if (!isNaN(a) && (a < 16 || a > 65)) return 'Age must be between 16 and 65.';
    }
    return '';
  }

  function ensureErrorEl(field) {
    let err = field.nextElementSibling;
    if (!err || !err.classList.contains('client-error')) {
      err = document.createElement('p');
      err.className = 'client-error';
      err.style.display = 'none';
      field.parentNode.insertBefore(err, field.nextSibling);
    }
    return err;
  }

  function validateField(field) {
    const err = ensureErrorEl(field);
    const msg = getErrorMessage(field);
    if (msg) {
      err.textContent = msg;
      err.style.display = '';
      field.classList.add('border-red-500');
      return false;
    } else {
      err.textContent = '';
      err.style.display = 'none';
      field.classList.remove('border-red-500');
      return true;
    }
  }

  function validateAll() {
    let ok = true;
    fields.forEach(f => {
      if (f.disabled) return;
      if (!validateField(f)) ok = false;
    });
    return ok;
  }

  fields.forEach(f => {
    if (f.disabled) return;
    f.addEventListener('input', () => validateField(f));
    f.addEventListener('change', () => validateField(f));
    f.addEventListener('blur', () => validateField(f));
  });

  form.addEventListener('submit', function (e) {
    // Re-check cross-field date rule before submit
    validateEndAfterStart(true);
    if (!validateAll()) {
      e.preventDefault();
    }
  });

  function isoDate(d) {
    const dt = new Date(d);
    if (isNaN(dt.getTime())) return '';
    const m = String(dt.getMonth() + 1).padStart(2, '0');
    const day = String(dt.getDate()).padStart(2, '0');
    return `${dt.getFullYear()}-${m}-${day}`;
  }

  function setEndMinFromStart() {
    if (!startInput || !endInput) return;
    if (startInput.value) {
      endInput.min = isoDate(startInput.value);
    } else {
      endInput.removeAttribute('min');
    }
  }

  function validateEndAfterStart(silent = false) {
    if (!startInput || !endInput) return;
    let msg = '';
    if (startInput.value && endInput.value) {
      const s = new Date(startInput.value);
      const e = new Date(endInput.value);
      if (!isNaN(s.getTime()) && !isNaN(e.getTime())) {
        if (e <= s) {
          msg = 'OJT End Date must be after OJT Start Date.';
        }
      }
    }
    endInput.setCustomValidity(msg);
    validateField(endInput, silent);
  }

  if (startInput && endInput) {
    startInput.addEventListener('change', () => { setEndMinFromStart(); validateEndAfterStart(true); });
    startInput.addEventListener('input', () => { setEndMinFromStart(); validateEndAfterStart(true); });
    endInput.addEventListener('change', () => validateEndAfterStart(false));
    endInput.addEventListener('blur', () => validateEndAfterStart(false));
    setEndMinFromStart();
    validateEndAfterStart(true);
  }
});
</script>

