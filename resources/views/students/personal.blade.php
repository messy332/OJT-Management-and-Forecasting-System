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
            <button @click="openAdd=true" class="inline-block px-3 py-2 bg-blue-600 text-white rounded">Add Student</button>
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
                <label class="block text-sm text-gray-700">Student ID</label>
                <input name="student_id" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name</label>
                <input name="fname" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Last Name</label>
                <input name="lname" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Age</label>
                <input type="number" min="0" name="age" class="w-full border rounded px-3 py-2" required />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Date of Birth</label>
                <input type="date" name="date_of_birth" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Gender</label>
                <select name="gender" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address</label>
                <input name="address" class="w-full border rounded px-3 py-2" required />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Contact Number</label>
                <input name="contact_number" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Username</label>
                <input name="username" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Password</label>
                <input type="text" name="password" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Person to Contact</label>
                <input name="person_contact" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person Contact Number</label>
                <input name="person_contact_number" class="w-full border rounded px-3 py-2" />
              </div>
            </div>
          </div>

          <div>
            <h4 class="text-base font-semibold mb-3">School Information</h4>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name</label>
                <input name="school_name" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department</label>
                <input name="department" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course</label>
                <input name="course" class="w-full border rounded px-3 py-2" required />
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
                <input name="semester" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Section</label>
                <input name="section" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Student Type</label>
                <input name="student_type" class="w-full border rounded px-3 py-2" required />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year</label>
                <input name="academic_year" class="w-full border rounded px-3 py-2" required />
              </div>
            </div>
          </div>

          <div>
            <h4 class="text-base font-semibold mb-3">OJT Information</h4>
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
                <input x-show="assignedOffice === 'Other'" x-transition name="assigned_office_other" x-bind:disabled="assignedOffice !== 'Other'" placeholder="Enter custom office" class="mt-2 w-full border rounded px-3 py-2" value="{{ old('assigned_office_other') }}" />
                @error('assigned_office_other')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours</label>
                <input type="number" min="0" name="required_ojt_hours" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered</label>
                <input type="number" min="0" name="hours_rendered" class="w-full border rounded px-3 py-2" required />
                @error('hours_rendered')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date</label>
                <input type="date" name="ojt_start_date" class="w-full border rounded px-3 py-2" required />
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date</label>
                <input type="date" name="ojt_end_date" class="w-full border rounded px-3 py-2" />
              </div>

              <div>
                <label class="block text-sm text-gray-700">Supervisor Name</label>
                <input name="supervisor_fname" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name</label>
                <input name="coordinator_fname" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact</label>
                <input name="coordinator_contact_number" class="w-full border rounded px-3 py-2" />
              </div>
              <div>
                <label class="block text-sm text-gray-700">Skills Specialization</label>
                <input name="skills_specialization" class="w-full border rounded px-3 py-2" />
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
                <textarea name="remarks" class="w-full border rounded px-3 py-2" rows="3"></textarea>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2">
            <button type="button" class="px-4 py-2 bg-gray-200 rounded" @click="openAdd=false">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save Student</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

