@extends('layouts.app')

@section('content')
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold">Add New Student</h2>
          <a href="{{ route('students.personal.index') }}" class="px-3 py-2 bg-gray-200 text-gray-800 rounded">Back</a>
        </div>

        @if ($errors->any())
          <div class="mb-4 p-4 bg-red-50 text-red-700 rounded">
            <ul class="list-disc list-inside">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('students.personal.store') }}" class="space-y-8" x-data="{ assignedOffice: '{{ old('assigned_office', '') }}' }">
          @csrf

          <div>
            <h3 class="text-lg font-semibold mb-3">Personal Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID</label>
                <input name="student_id" value="{{ old('student_id') }}" class="w-full border rounded px-3 py-2" required />
                @error('student_id')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name</label>
                <input name="fname" value="{{ old('fname') }}" class="w-full border rounded px-3 py-2" required />
                @error('fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Last Name</label>
                <input name="lname" value="{{ old('lname') }}" class="w-full border rounded px-3 py-2" required />
                @error('lname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Age</label>
                <input type="number" name="age" value="{{ old('age') }}" class="w-full border rounded px-3 py-2" min="0" required />
                @error('age')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="w-full border rounded px-3 py-2" required />
                @error('date_of_birth')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Gender</label>
                <select name="gender" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select</option>
                  <option value="Male" @selected(old('gender')==='Male')>Male</option>
                  <option value="Female" @selected(old('gender')==='Female')>Female</option>
                  <option value="Other" @selected(old('gender')==='Other')>Other</option>
                </select>
                @error('gender')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address</label>
                <input name="address" value="{{ old('address') }}" class="w-full border rounded px-3 py-2" required />
                @error('address')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Contact Number</label>
                <input name="contact_number" value="{{ old('contact_number') }}" class="w-full border rounded px-3 py-2" required />
                @error('contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" />
                @error('email')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Username</label>
                <input name="username" value="{{ old('username') }}" class="w-full border rounded px-3 py-2" />
                @error('username')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Password</label>
                <input type="text" name="password" value="{{ old('password') }}" class="w-full border rounded px-3 py-2" />
                @error('password')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Person to Contact</label>
                <input name="person_contact" value="{{ old('person_contact') }}" class="w-full border rounded px-3 py-2" />
                @error('person_contact')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person Contact Number</label>
                <input name="person_contact_number" value="{{ old('person_contact_number') }}" class="w-full border rounded px-3 py-2" />
                @error('person_contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-3">School Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name</label>
                <input name="school_name" value="{{ old('school_name') }}" class="w-full border rounded px-3 py-2" required />
                @error('school_name')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department</label>
                <input name="department" value="{{ old('department') }}" class="w-full border rounded px-3 py-2" required />
                @error('department')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course</label>
                <input name="course" value="{{ old('course') }}" class="w-full border rounded px-3 py-2" required />
                @error('course')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Year Level</label>
                <select name="year_level" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select</option>
                  <option value="4th Year" @selected(old('year_level')==='4th Year')>4th Year</option>
                </select>
                @error('year_level')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Semester</label>
                <input name="semester" value="{{ old('semester') }}" class="w-full border rounded px-3 py-2" required />
                @error('semester')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Section</label>
                <input name="section" value="{{ old('section') }}" class="w-full border rounded px-3 py-2" required />
                @error('section')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Student Type</label>
                <input name="student_type" value="{{ old('student_type') }}" class="w-full border rounded px-3 py-2" required />
                 @error('student_type')
                   <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                 @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year</label>
                <input name="academic_year" value="{{ old('academic_year') }}" class="w-full border rounded px-3 py-2" required />
                @error('academic_year')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-3">OJT Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assigned Office</label>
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
                <input x-show="assignedOffice==='Other'" x-transition name="assigned_office_other" x-bind:disabled="assignedOffice!=='Other'" placeholder="Enter custom office" class="mt-2 w-full border rounded px-3 py-2" value="{{ old('assigned_office_other') }}" />
                @error('assigned_office_other')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours</label>
                <input type="number" min="0" name="required_ojt_hours" value="{{ old('required_ojt_hours') }}" class="w-full border rounded px-3 py-2" required />
                @error('required_ojt_hours')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered</label>
                <input type="number" min="0" name="hours_rendered" value="{{ old('hours_rendered') }}" class="w-full border rounded px-3 py-2" required />
                @error('hours_rendered')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date</label>
                <input type="date" name="ojt_start_date" value="{{ old('ojt_start_date') }}" class="w-full border rounded px-3 py-2" required />
                @error('ojt_start_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date</label>
                <input type="date" name="ojt_end_date" value="{{ old('ojt_end_date') }}" class="w-full border rounded px-3 py-2" />
                @error('ojt_end_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Supervisor Name</label>
                <input name="supervisor_fname" value="{{ old('supervisor_fname') }}" class="w-full border rounded px-3 py-2" />
                @error('supervisor_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name</label>
                <input name="coordinator_fname" value="{{ old('coordinator_fname') }}" class="w-full border rounded px-3 py-2" />
                @error('coordinator_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact</label>
                <input name="coordinator_contact_number" value="{{ old('coordinator_contact_number') }}" class="w-full border rounded px-3 py-2" />
                @error('coordinator_contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Skills Specialization</label>
                <input name="skills_specialization" value="{{ old('skills_specialization') }}" class="w-full border rounded px-3 py-2" />
                @error('skills_specialization')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Status</label>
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
                <textarea name="remarks" class="w-full border rounded px-3 py-2" rows="3">{{ old('remarks') }}</textarea>
                @error('remarks')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save Student</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
