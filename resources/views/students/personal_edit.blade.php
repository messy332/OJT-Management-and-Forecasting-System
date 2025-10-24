@extends('layouts.app')

@section('content')
<div class="py-8" x-data="{ assignedOffice: '{{ old('assigned_office', $ojt->assigned_office ?? '') }}' }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold">Edit Student — {{ $personal->fname }} {{ $personal->lname }}</h2>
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
<style>
  input, select, textarea {
    color: #000 !important;
    caret-color: #000 !important;
  }
  input::placeholder,
  textarea::placeholder {
    color: #111 !important;
    opacity: 1 !important;
  }
  /* Fix Chrome/Safari autofill making text hard to see */
  input:-webkit-autofill,
  select:-webkit-autofill,
  textarea:-webkit-autofill {
    -webkit-text-fill-color: #000 !important;
    caret-color: #000 !important;
    transition: background-color 5000s ease-in-out 0s;
  }
</style>
        <form method="POST" action="{{ route('students.update', $personal->per_id) }}" class="space-y-8">
          @csrf
          @method('PUT')

          <div>
            <h3 class="text-lg font-semibold mb-3">Personal Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID</label>
                <input value="{{ $personal->student_id }}" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name</label>
                <input name="fname" value="{{ old('fname', $personal->fname) }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Last Name</label>
                <input name="lname" value="{{ old('lname', $personal->lname) }}" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Age</label>
                <input type="number" name="age" value="{{ old('age', $personal->age) }}" class="w-full border rounded px-3 py-2" min="0" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $personal->date_of_birth) }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Gender</label>
                <select name="gender" class="w-full border rounded px-3 py-2">
                  <option value="">Select</option>
                  <option value="Male" @selected(old('gender', $personal->gender)==='Male')>Male</option>
                  <option value="Female" @selected(old('gender', $personal->gender)==='Female')>Female</option>
                  <option value="Other" @selected(old('gender', $personal->gender)==='Other')>Other</option>
                </select>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Contact Number</label>
                <input name="contact_number" value="{{ old('contact_number', $personal->contact_number) }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $personal->email) }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Username</label>
                <input name="username" value="{{ old('username', $personal->username) }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address</label>
                <input name="address" value="{{ old('address', $personal->address) }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person to Contact</label>
                <input name="person_contact" value="{{ old('person_contact', $personal->person_contact) }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person Contact Number</label>
                <input name="person_contact_number" value="{{ old('person_contact_number', $personal->person_contact_number) }}" class="w-full border rounded px-3 py-2" />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-3">School Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name</label>
                <input name="school_name" value="{{ old('school_name', $school->school_name ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department</label>
                <input name="department" value="{{ old('department', $school->department ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course</label>
                <input name="course" value="{{ old('course', $school->course ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Year Level</label>
                <input name="year_level" value="{{ old('year_level', $school->year_level ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Semester</label>
                <input name="semester" value="{{ old('semester', $school->semester ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Section</label>
                <input name="section" value="{{ old('section', $school->section ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Student Type</label>
                <input name="student_type" value="{{ old('student_type', $school->student_type ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year</label>
                <input name="academic_year" value="{{ old('academic_year', $school->academic_year ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
            </div>
          </div>

          <div>
            <h3 class="text-lg font-semibold mb-3">OJT Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assigned Office</label>
                <select name="assigned_office" x-model="assignedOffice" class="w-full border rounded px-3 py-2">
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
                <input x-show="assignedOffice === 'Other'" x-transition name="assigned_office_other" x-bind:disabled="assignedOffice !== 'Other'" placeholder="Enter custom office" class="mt-2 w-full border rounded px-3 py-2" value="{{ old('assigned_office_other') }}" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours</label>
                <input type="number" min="0" name="required_ojt_hours" value="{{ old('required_ojt_hours', $ojt->required_ojt_hours ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered</label>
                <input value="{{ $ojt->hours_rendered ?? '' }}" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date</label>
                <input type="date" name="ojt_start_date" value="{{ old('ojt_start_date', $ojt->ojt_start_date ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date</label>
                <input type="date" name="ojt_end_date" value="{{ old('ojt_end_date', $ojt->ojt_end_date ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Supervisor Name</label>
                <input name="supervisor_fname" value="{{ old('supervisor_fname', $ojt->supervisor_fname ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name</label>
                <input name="coordinator_fname" value="{{ old('coordinator_fname', $ojt->coordinator_fname ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact</label>
                <input name="coordinator_contact_number" value="{{ old('coordinator_contact_number', $ojt->coordinator_contact_number ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Skills Specialization</label>
                <input name="skills_specialization" value="{{ old('skills_specialization', $ojt->skills_specialization ?? '') }}" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Status</label>
                <input value="{{ $ojt->ojt_status ?? '' }}" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>
              <div class="col-span-3">
                <label class="block text-sm text-gray-700">Remarks</label>
                @php $allowRemarks = ($ojt && $ojt->ojt_status === 'Completed'); @endphp
                <textarea name="remarks" class="w-full border rounded px-3 py-2 @if(!$allowRemarks) bg-gray-100 @endif" rows="3" @if(!$allowRemarks) disabled @endif>{{ old('remarks', $ojt->remarks ?? '') }}</textarea>
                @if(!$allowRemarks)
                  <p class="text-xs text-gray-500 mt-1">Remarks can only be edited when OJT is Completed.</p>
                @endif
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 mt-2">
            <a href="{{ route('students.personal.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save Changes</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
