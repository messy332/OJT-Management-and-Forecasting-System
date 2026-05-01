@extends('layouts.app')

@section('content')
<script src="{{ asset('js/student-edit-validation.js') }}" defer></script>
<script src="{{ asset('js/ojt-date-calculator.js') }}" defer></script>
@php
  $currentOffice = old('assigned_office', $student->assigned_office ?? '');
  $predefinedOffices = ['MIS Office', 'HR Office', 'Finance Office', 'Academic Office', 'Registrar Office', 'Library', 'IT Department'];
  $isOtherOffice = $currentOffice && !in_array($currentOffice, $predefinedOffices);
  $assignedOfficeValue = $isOtherOffice ? 'Other' : $currentOffice;
@endphp
<div class="py-8" x-data="{ assignedOffice: '{{ $assignedOfficeValue }}' }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold">Edit Student — {{ $student->schoolInformation->personalInformation->fname }} {{ $student->schoolInformation->personalInformation->lname }}</h2>
          <a href="{{ route('coordinator.students.ojt.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back
          </a>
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
        <form id="edit-student-form" method="POST" action="{{ route('coordinator.students.update', $student->ojt_id) }}" class="space-y-8" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div id="section-personal">
            <h3 class="text-lg font-semibold mb-3">Personal Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID <span class="text-red-500">*</span></label>
                <input name="student_id" value="{{ old('student_id', $student->schoolInformation->personalInformation->student_id) }}" class="w-full border rounded px-3 py-2" required 
                       pattern="[0-9A-Za-z\-]{5,20}" 
                       title="Student ID must be 5-20 characters (letters, numbers, hyphens)" 
                       maxlength="20" 
                       placeholder="Enter student ID" />
                @error('student_id')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name <span class="text-red-500">*</span></label>
                <input name="fname" value="{{ old('fname', $student->schoolInformation->personalInformation->fname) }}" class="w-full border rounded px-3 py-2" required 
                       pattern="[A-Za-z\s]{2,50}" 
                       title="First name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter first name" />
                @error('fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Last Name <span class="text-red-500">*</span></label>
                <input name="lname" value="{{ old('lname', $student->schoolInformation->personalInformation->lname) }}" class="w-full border rounded px-3 py-2" required 
                       pattern="[A-Za-z\s]{2,50}" 
                       title="Last name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter last name" />
                @error('lname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Date of Birth <span class="text-red-500">*</span></label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->schoolInformation->personalInformation->date_of_birth ?? '') }}" class="w-full border rounded px-3 py-2" 
                       max="{{ date('Y-m-d', strtotime('-18 years')) }}" 
                       min="{{ date('Y-m-d', strtotime('-65 years')) }}" 
                       title="Must be between 18-65 years old" 
                       onchange="updateAgeFromDOB(this)" required />
                @error('date_of_birth')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Age <span class="text-red-500">*</span></label>
                <input type="number" name="age" value="{{ old('age', $student->schoolInformation->personalInformation->age) }}" class="w-full border rounded px-3 py-2 bg-gray-100" min="16" max="65" readonly
                       title="Age is calculated from Date of Birth" 
                       placeholder="Calculated from DOB" />
                @error('age')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Sex <span class="text-red-500">*</span></label>
                <select name="gender" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Sex</option>
                  <option value="Male" {{ old('gender', $student->schoolInformation->personalInformation->gender ?? '') === 'Male' ? 'selected' : '' }}>Male</option>
                  <option value="Female" {{ old('gender', $student->schoolInformation->personalInformation->gender ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                <input name="contact_number" value="{{ old('contact_number', $student->schoolInformation->personalInformation->contact_number) }}" class="w-full border rounded px-3 py-2" required 
                       pattern="[0-9]{11}" 
                       title="Contact number must be 11 digits" 
                       maxlength="11" 
                       placeholder="09XXXXXXXXX" />
                @error('contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $student->schoolInformation->personalInformation->email) }}" class="w-full border rounded px-3 py-2" 
                       maxlength="100" 
                       placeholder="example@email.com" />
                @error('email')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>


              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address <span class="text-red-500">*</span></label>
                <input name="address" value="{{ old('address', $student->schoolInformation->personalInformation->address) }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="200" 
                       placeholder="Enter complete address" />
                @error('address')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person to Contact <span class="text-red-500">*</span></label>
                <input name="person_contact" value="{{ old('person_contact', $student->schoolInformation->personalInformation->person_contact) }}" class="w-full border rounded px-3 py-2" required
                       pattern="[A-Za-z\s]{2,50}" 
                       title="Name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter contact person name" />
                @error('person_contact')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person Contact Number <span class="text-red-500">*</span></label>
                <input name="person_contact_number" value="{{ old('person_contact_number', $student->schoolInformation->personalInformation->person_contact_number) }}" class="w-full border rounded px-3 py-2" required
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

          <div id="section-school">
            <h3 class="text-lg font-semibold mb-3">School Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name <span class="text-red-500">*</span></label>
                <input name="school_name" value="{{ old('school_name', $student->schoolInformation->school_name ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="100" 
                       placeholder="Enter school name" />
                @error('school_name')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department <span class="text-red-500">*</span></label>
                <input name="department" value="{{ old('department', $student->schoolInformation->department ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       placeholder="Enter department" />
                @error('department')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course <span class="text-red-500">*</span></label>
                <input name="course" value="{{ old('course', $student->schoolInformation->course ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       placeholder="Enter course" />
                @error('course')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Year Level <span class="text-red-500">*</span></label>
                <select name="year_level" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Year Level</option>
                  <option value="1st Year" {{ old('year_level', optional($student->schoolInformation)->year_level) === '1st Year' ? 'selected' : '' }}>1st Year</option>
                  <option value="2nd Year" {{ old('year_level', optional($student->schoolInformation)->year_level) === '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                  <option value="3rd Year" {{ old('year_level', optional($student->schoolInformation)->year_level) === '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                  <option value="4th Year" {{ old('year_level', optional($student->schoolInformation)->year_level) === '4th Year' ? 'selected' : '' }}>4th Year</option>
                </select>
                @error('year_level')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Semester <span class="text-red-500">*</span></label>
                @php
                  $semesterValue = old('semester', optional($student->schoolInformation)->semester);
                  // Handle both "1st" and "1st Sem" formats
                  if ($semesterValue === '1st') $semesterValue = '1st Sem';
                  if ($semesterValue === '2nd') $semesterValue = '2nd Sem';
                @endphp
                <select name="semester" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Semester</option>
                  <option value="1st Sem" {{ $semesterValue === '1st Sem' ? 'selected' : '' }}>1st Sem</option>
                  <option value="2nd Sem" {{ $semesterValue === '2nd Sem' ? 'selected' : '' }}>2nd Sem</option>
                </select>
                @error('semester')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Section <span class="text-red-500">*</span></label>
                <input name="section" value="{{ old('section', $student->schoolInformation->section ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="20" 
                       placeholder="e.g., A, B, C" />
                @error('section')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Student Type <span class="text-red-500">*</span></label>
                <select name="student_type" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Type</option>
                  <option value="Regular" {{ old('student_type', $student->schoolInformation->student_type ?? '') === 'Regular' ? 'selected' : '' }}>Regular</option>
                  <option value="Irregular" {{ old('student_type', $student->schoolInformation->student_type ?? '') === 'Irregular' ? 'selected' : '' }}>Irregular</option>
                </select>
                @error('student_type')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year <span class="text-red-500">*</span></label>
                <input name="academic_year" value="{{ old('academic_year', $student->schoolInformation->academic_year ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       pattern="[0-9]{4}-[0-9]{4}" 
                       title="Format: YYYY-YYYY (e.g., 2024-2025)" 
                       placeholder="2024-2025" />
                @error('academic_year')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <div id="section-ojt">
            <h3 class="text-lg font-semibold mb-3">OJT Information</h3>
            <div class="grid grid-cols-4 gap-4">

              {{-- 1. Assigned Office --}}
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assigned Office</label>
                <input type="text" name="assigned_office_display" value="{{ $currentOffice }}" class="w-full border rounded px-3 py-2 bg-gray-100" readonly
                       title="Only Admin can assign offices to students" />
                <input type="hidden" name="assigned_office" value="{{ $currentOffice }}" />
                <p class="mt-1 text-xs text-gray-500">
                  <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  Only Admin can assign/change student offices
                </p>
              </div>

              {{-- 2. HTE Admin --}}
              <input type="hidden" name="hte_name" value="{{ old('hte_name', optional($student)->hte_name) }}" />
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assign to HTE Admin <span class="text-red-500">*</span></label>
                <select name="hte_admin_fname" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select HTE Admin</option>
                  @foreach($hteAdmins as $hteAdmin)
                    <option value="{{ $hteAdmin->name }}" {{ old('hte_admin_fname', $student->hte_admin_fname ?? '') === $hteAdmin->name ? 'selected' : '' }}>
                      {{ $hteAdmin->name }}
                    </option>
                  @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">HTE Admin will assign supervisor to this student</p>
                @error('hte_admin_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- 3. OJT Status --}}
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">OJT Status <span class="text-red-500">*</span></label>
                @php
                  $autoStatus = $student->auto_ojt_status ?? 'Pending';
                  $currentStatus = old('ojt_status', $student->ojt_status ?? $autoStatus);
                @endphp
                <select name="ojt_status" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                  <option value="Pending" {{ $currentStatus == 'Pending' ? 'selected' : '' }}>Pending</option>
                  <option value="Ongoing" {{ $currentStatus == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                  <option value="Completed" {{ $currentStatus == 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @if($autoStatus !== $student->ojt_status)
                  <p class="mt-1 text-xs text-blue-600">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Auto-detected: <strong>{{ $autoStatus }}</strong>
                  </p>
                @endif
                @error('ojt_status')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- 4. Required OJT Hours --}}
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours <span class="text-red-500">*</span></label>
                <input type="number" min="1" max="2000" name="required_ojt_hours" value="{{ old('required_ojt_hours', $student->required_ojt_hours ?? 486) }}" class="w-full border rounded px-3 py-2 bg-gray-100" 
                       title="Required hours cannot be modified" 
                       placeholder="486 hours (standard)" readonly />
                @error('required_ojt_hours')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered <span class="text-xs text-gray-400">(auto)</span></label>
                <input value="{{ $student->hours_rendered ?? '' }}" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date <span class="text-red-500">*</span></label>
                @php
                  $ojtStartDate = old('ojt_start_date', optional($student)->ojt_start_date);
                  // Extract just the date part if it has timestamp
                  if ($ojtStartDate && strlen($ojtStartDate) > 10) {
                    $ojtStartDate = substr($ojtStartDate, 0, 10);
                  }
                @endphp
                <input type="date" name="ojt_start_date" value="{{ $ojtStartDate }}" class="w-full border rounded px-3 py-2" required />
                <p class="text-xs text-gray-500 mt-1">OJT start date</p>
                @error('ojt_start_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date <span class="text-xs text-gray-500">(Auto-calculated)</span></label>
                @php
                  $ojtEndDate = old('ojt_end_date', optional($student)->ojt_end_date);
                  // Extract just the date part if it has timestamp
                  if ($ojtEndDate && strlen($ojtEndDate) > 10) {
                    $ojtEndDate = substr($ojtEndDate, 0, 10);
                  }
                @endphp
                <input type="date" name="ojt_end_date" value="{{ $ojtEndDate }}" class="w-full border rounded px-3 py-2 bg-gray-100" readonly />
                @error('ojt_end_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- 7. Supervisor (read-only) --}}
              <div>
                <label class="block text-sm text-gray-700">Supervisor Name</label>
                <input name="supervisor_fname" value="{{ old('supervisor_fname', $student->supervisor_fname ?? '') }}"
                       class="w-full border rounded px-3 py-2 bg-gray-100" readonly
                       title="Only HTE Admin can assign supervisors" placeholder="Supervisor" />
                @error('supervisor_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- 8. Coordinator Name --}}
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name <span class="text-red-500">*</span></label>
                <input name="coordinator_fname" value="{{ old('coordinator_fname', $student->coordinator_fname ?? '') }}"
                       class="w-full border rounded px-3 py-2"
                       pattern="[A-Za-z\s]{2,50}" maxlength="50" placeholder="Enter coordinator name" />
                @error('coordinator_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- 9. Coordinator Contact --}}
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact <span class="text-red-500">*</span></label>
                <input name="coordinator_contact_number" value="{{ old('coordinator_contact_number', $student->coordinator_contact_number ?? '') }}"
                       class="w-full border rounded px-3 py-2"
                       pattern="[0-9]{11}" maxlength="11" placeholder="09XXXXXXXXX" />
                @error('coordinator_contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- 10 & 11. Skills + Memo in one row --}}
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Skills/Specialization <span class="text-red-500">*</span></label>
                <textarea name="skills_specialization" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                          placeholder="e.g., Web Development, Database Management">{{ old('skills_specialization', $student->skills_specialization ?? '') }}</textarea>
                @error('skills_specialization')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Memo Attachment <span class="text-red-500">*</span></label>
                <input type="file" name="memo_attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                       class="w-full border rounded px-3 py-2" />
                <p class="text-xs text-gray-500 mt-1">Upload a new file to replace the current memo. Accepted: PDF, JPG, PNG, DOC, DOCX. Max 5MB.</p>
                @if($student->memo_attachment_path)
                  <p class="mt-2 text-sm text-blue-600">
                    Current file:
                    <a href="{{ asset('storage/' . $student->memo_attachment_path) }}" target="_blank"
                       class="underline hover:text-blue-800">
                      {{ $student->memo_attachment_name ?: basename($student->memo_attachment_path) }}
                    </a>
                  </p>
                @endif
                @error('memo_attachment')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

            </div>
          </div>

          <div class="flex items-center justify-end gap-2 mt-2">
            <a href="{{ route('coordinator.students.ojt.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded" onclick="return validateEditForm()">Save Changes</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection

<script>
function validateEditForm() {
    const form = document.querySelector('form[action*="students.update"]');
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
            if ((fieldName === 'fname' || fieldName === 'lname' || fieldName === 'person_contact') && !/^[A-Za-z\s]{2,50}$/.test(value)) {
                showFieldError(field, 'Name must be 2-50 letters only');
                isValid = false;
            } else if (fieldName === 'age' && (value < 16 || value > 65)) {
                showFieldError(field, 'Age must be between 16 and 65');
                isValid = false;
            } else if ((fieldName === 'contact_number' || fieldName === 'person_contact_number') && !/^[0-9]{11}$/.test(value)) {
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
        'person_contact': 'Person to Contact',
        'person_contact_number': 'Person Contact Number',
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
        'ojt_start_date': 'OJT Start Date'
    };
    return labels[fieldName] || fieldName;
}
</script>

<script>
// Age calculation function
function updateAgeFromDOB(dobInput) {
    const ageInput = document.querySelector('input[name="age"]');
    if (!ageInput || !dobInput.value) return;
    
    const today = new Date();
    const birthDate = new Date(dobInput.value);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    ageInput.value = age;
}

// Initialize age calculation on page load
document.addEventListener('DOMContentLoaded', function() {
    const dobInput = document.querySelector('input[name="date_of_birth"]');
    if (dobInput && dobInput.value) {
        updateAgeFromDOB(dobInput);
    }
});
</script>
