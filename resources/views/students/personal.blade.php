@extends('layouts.app')

@section('content')
<div class="py-8" x-data="{ openAdd: {{ $errors->any() ? 'true' : 'false' }}, assignedOffice: '{{ old('assigned_office', request('office')) }}' }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Students – Personal Information</h2>
          <div class="flex items-center gap-2">
            <form method="GET" class="flex items-center gap-2">
              <input type="text" name="q" value="{{ request('q') }}" placeholder="Search ID, name, email" class="border rounded px-3 py-2 text-sm" />
              <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded text-sm">Search</button>
              @if(request('q'))
                <a href="{{ url()->current() }}" class="px-3 py-2 bg-gray-200 rounded text-sm">Clear</a>
              @endif
            </form>
            <button @click="openAdd=true" class="inline-block px-3 py-2 bg-blue-600 text-white rounded mt-[-12px]">Add Student</button>
          </div>
        </div>

        @if (session('status'))
          <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="border-b">
                <th class="text-left p-2">Student ID</th>
                <th class="text-left p-2">Name</th>
                <th class="text-left p-2">Email</th>
                <th class="text-left p-2">Contact</th>
                <th class="text-left p-2">Address</th>
                <th class="text-left p-2">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($people as $p)
                <tr class="border-b align-top">
                  <td class="p-2">{{ $p->student_id }}</td>
                  <td class="p-2">{{ $p->fname }} {{ $p->lname }}</td>
                  <td class="p-2">{{ $p->email }}</td>
                  <td class="p-2">{{ $p->contact_number }}</td>
                  <td class="p-2">{{ $p->address }}</td>
                  <td class="p-2 space-x-1">
                    <a href="{{ route('reports.profile', $p->per_id) }}" class="inline-flex items-center justify-center p-1 text-blue-600 hover:text-blue-700" title="Generate Profile Report" target="_blank">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 00-2 2v8a2 2 0 002 2h1v-2H4V5h12v8h-1v2h1a2 2 0 002-2V5a2 2 0 00-2-2H4z"/><path d="M7 17a1 1 0 001 1h4a1 1 0 001-1v-3H7v3z"/></svg>
                      <span class="sr-only">Report</span>
                    </a>
                    <a href="{{ route('admin.attendance.print_student', $p->per_id) }}" class="inline-flex items-center justify-center p-1 text-gray-700 hover:text-gray-900" title="Print Attendance" target="_blank">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v3h-2V4H6v3H4V4z"/><path d="M4 9a2 2 0 00-2 2v3h4v4h8v-4h4v-3a2 2 0 00-2-2H4zm6 8H8v-3h2v3z"/></svg>
                      <span class="sr-only">Print</span>
                    </a>
                    <a href="{{ route('students.edit', $p->per_id) }}" class="inline-flex items-center justify-center p-1 text-yellow-600 hover:text-yellow-700" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                      <span class="sr-only">Edit</span>
                    </a>
                    <form action="{{ route('students.destroy', $p->per_id) }}" method="POST" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="inline-flex items-center justify-center p-1 text-red-600 hover:text-red-700" title="Delete" onclick="return confirm('Delete this student? This will remove related records due to cascading FKs.')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                        <span class="sr-only">Delete</span>
                      </button>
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

        <div class="mt-4">{{ $people->links() }}</div>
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
        <form method="POST" action="{{ route('students.personal.store') }}" class="space-y-8">
          @csrf

          <div>
            <h4 class="text-base font-semibold mb-3">Personal Information</h4>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID <span class="text-red-500">*</span></label>
                <input name="student_id" class="w-full border rounded px-3 py-2" required 
                       pattern="^[A-Za-z0-9]{6,12}$" 
                       title="Student ID must be 6-12 alphanumeric characters, no spaces or special characters" 
                       maxlength="12" 
                       minlength="6"
                       placeholder="e.g., 2024-001" 
                       autocomplete="off"
                       oninput="this.value = this.value.replace(/[^A-Za-z0-9]/g, '')" />
                @error('student_id')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Only letters and numbers allowed</p>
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
            if (fieldName === 'student_id' && !/^[A-Za-z0-9]{6,12}$/.test(value)) {
                showFieldError(field, 'Student ID must be 6-12 alphanumeric characters');
                isValid = false;
            } else if ((fieldName === 'fname' || fieldName === 'lname') && !/^[A-Za-z\s]{2,50}$/.test(value)) {
                showFieldError(field, 'Name must be 2-50 letters only');
                isValid = false;
            } else if (fieldName === 'age' && (value < 16 || value > 65)) {
                showFieldError(field, 'Age must be between 16 and 65');
                isValid = false;
            } else if (fieldName === 'contact_number' && !/^[0-9]{11}$/.test(value)) {
                showFieldError(field, 'Contact number must be exactly 11 digits');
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

