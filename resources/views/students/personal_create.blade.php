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

        <form method="POST" action="{{ route('students.personal.store') }}" class="space-y-8">
          @csrf

          <div>
            <h3 class="text-lg font-semibold mb-3">Personal Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID</label>
                <input name="student_id" value="{{ old('student_id') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name</label>
                <input name="fname" value="{{ old('fname') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Last Name</label>
                <input name="lname" value="{{ old('lname') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Age</label>
                <input type="number" name="age" value="{{ old('age') }}" class="w-full border rounded px-3 py-2" min="0" required />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Gender</label>
                <select name="gender" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select</option>
                  <option value="Male" @selected(old('gender')==='Male')>Male</option>
                  <option value="Female" @selected(old('gender')==='Female')>Female</option>
                  <option value="Other" @selected(old('gender')==='Other')>Other</option>
                </select>
              </div>
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address</label>
                <input name="address" value="{{ old('address') }}" class="w-full border rounded px-3 py-2" required />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Contact Number</label>
                <input name="contact_number" value="{{ old('contact_number') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Username</label>
                <input name="username" value="{{ old('username') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Password</label>
                <input type="text" name="password" value="{{ old('password') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Person to Contact</label>
                <input name="person_contact" value="{{ old('person_contact') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person Contact Number</label>
                <input name="person_contact_number" value="{{ old('person_contact_number') }}" class="w-full border rounded px-3 py-2" />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-3">School Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name</label>
                <input name="school_name" value="{{ old('school_name') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department</label>
                <input name="department" value="{{ old('department') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course</label>
                <input name="course" value="{{ old('course') }}" class="w-full border rounded px-3 py-2" required />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Year Level</label>
                <input name="year_level" value="{{ old('year_level') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Semester</label>
                <input name="semester" value="{{ old('semester') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Section</label>
                <input name="section" value="{{ old('section') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Student Type</label>
                <input name="student_type" value="{{ old('student_type') }}" class="w-full border rounded px-3 py-2" required />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year</label>
                <input name="academic_year" value="{{ old('academic_year') }}" class="w-full border rounded px-3 py-2" required />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-3">OJT Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assigned Office</label>
                <input name="assigned_office" value="{{ old('assigned_office') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours</label>
                <input type="number" min="0" name="required_ojt_hours" value="{{ old('required_ojt_hours') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered</label>
                <input type="number" min="0" name="hours_rendered" value="{{ old('hours_rendered') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date</label>
                <input type="date" name="ojt_start_date" value="{{ old('ojt_start_date') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date</label>
                <input type="date" name="ojt_end_date" value="{{ old('ojt_end_date') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Supervisor Name</label>
                <input name="supervisor_fname" value="{{ old('supervisor_fname') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name</label>
                <input name="coordinator_fname" value="{{ old('coordinator_fname') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact</label>
                <input name="coordinator_contact_number" value="{{ old('coordinator_contact_number') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Skills Specialization</label>
                <input name="skills_specialization" value="{{ old('skills_specialization') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Status</label>
                <input name="ojt_status" value="{{ old('ojt_status') }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div class="col-span-3">
                <label class="block text-sm text-gray-700">Remarks</label>
                <textarea name="remarks" class="w-full border rounded px-3 py-2" rows="3">{{ old('remarks') }}</textarea>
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
