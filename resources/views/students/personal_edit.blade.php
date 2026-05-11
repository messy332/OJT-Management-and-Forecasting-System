@extends('layouts.app')

@section('content')
<script src="{{ asset('js/student-edit-validation.js') }}" defer></script>
<script src="{{ asset('js/ojt-date-calculator.js') }}" defer></script>
<div class="py-8" x-data="{ assignedOffice: '{{ old('assigned_office', optional($ojt)->assigned_office ?? '') }}' }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold">Edit Student Profile</h2>
          <a href="{{ request()->routeIs('coordinator.*') ? route('coordinator.students.personal.index') : route('students.personal.index') }}" class="px-3 py-2 bg-gray-200 text-gray-800 rounded">Back</a>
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
        <form id="edit-student-form" method="POST" action="{{ request()->routeIs('coordinator.*') ? route('coordinator.students.personal.update', $personal->per_id) : route('students.update', $personal->per_id) }}" class="space-y-8" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          @if(request()->routeIs('coordinator.*') && optional($ojt)->ojt_id)
            <input type="hidden" name="ojt_id" value="{{ $ojt->ojt_id }}">
          @endif

          <div id="section-personal">
            <h3 class="text-lg font-semibold mb-3">Personal Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID</label>
                <input value="{{ $personal->student_id }}" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name <span class="text-red-500">*</span></label>
                <input name="fname" value="{{ old('fname', $personal->fname) }}" class="w-full border rounded px-3 py-2" required 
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
                <input name="lname" value="{{ old('lname', $personal->lname) }}" class="w-full border rounded px-3 py-2" required 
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
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $personal->date_of_birth ?? '') }}" class="w-full border rounded px-3 py-2" 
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
                <input type="number" name="age" value="{{ old('age', $personal->age) }}" class="w-full border rounded px-3 py-2 bg-gray-100" min="16" max="65" readonly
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
                  <option value="Male" {{ old('gender', $personal->gender ?? '') === 'Male' ? 'selected' : '' }}>Male</option>
                  <option value="Female" {{ old('gender', $personal->gender ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                <input name="contact_number" value="{{ old('contact_number', $personal->contact_number) }}" class="w-full border rounded px-3 py-2" required 
                       pattern="[0-9]{11}" 
                       title="Contact number must be 11 digits" 
                       maxlength="11" 
                       placeholder="09XXXXXXXXX" />
                @error('contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $personal->email) }}" class="w-full border rounded px-3 py-2" 
                       maxlength="100" 
                       placeholder="example@email.com" />
                @error('email')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>


              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address <span class="text-red-500">*</span></label>
                <input name="address" value="{{ old('address', $personal->address) }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="200" 
                       placeholder="Enter complete address" />
                @error('address')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person to Contact <span class="text-red-500">*</span></label>
                <input name="person_contact" value="{{ old('person_contact', $personal->person_contact) }}" class="w-full border rounded px-3 py-2" required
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
                <input name="person_contact_number" value="{{ old('person_contact_number', $personal->person_contact_number) }}" class="w-full border rounded px-3 py-2" required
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
                <input name="school_name" value="{{ old('school_name', $school->school_name ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="100" 
                       placeholder="Enter school name" />
                @error('school_name')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department <span class="text-red-500">*</span></label>
                <input name="department" value="{{ old('department', $school->department ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       placeholder="Enter department" />
                @error('department')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course <span class="text-red-500">*</span></label>
                <input name="course" value="{{ old('course', $school->course ?? '') }}" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       placeholder="Enter course" />
                @error('course')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Year Level <span class="text-red-500">*</span></label>
                @php
                  $yearLevelValue = old('year_level', optional($school)->year_level ?: '4th Year');
                @endphp
                <input type="hidden" name="year_level" value="4th Year">
                <select class="w-full border rounded px-3 py-2 bg-gray-100 cursor-not-allowed" disabled>
                  <option value="4th Year" {{ $yearLevelValue === '4th Year' ? 'selected' : '' }}>4th Year</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Year level is fixed to 4th Year.</p>
                @error('year_level')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Semester <span class="text-red-500">*</span></label>
                @php
                  $semesterValue = old('semester', optional($school)->semester);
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
                <input name="section" value="{{ old('section', $school->section ?? '') }}" class="w-full border rounded px-3 py-2" required 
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
                  <option value="Regular" {{ old('student_type', $school->student_type ?? '') === 'Regular' ? 'selected' : '' }}>Regular</option>
                  <option value="Irregular" {{ old('student_type', $school->student_type ?? '') === 'Irregular' ? 'selected' : '' }}>Irregular</option>
                </select>
                @error('student_type')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year <span class="text-red-500">*</span></label>
                <input name="academic_year" value="{{ old('academic_year', $school->academic_year ?? '') }}" class="w-full border rounded px-3 py-2" required 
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
              <div>
                <label class="block text-sm text-gray-700">Assigned Office <span class="text-red-500">*</span></label>
                @php
                  $standardOffices = ['MIS Office', 'HR Office', 'Finance Office', 'Academic Office', 'Registrar Office', 'Library', 'IT Department'];
                  $currentOffice = old('assigned_office', optional($ojt)->assigned_office ?? '');
                  // Check if current office is one of the standard options
                  $isStandard = in_array($currentOffice, $standardOffices);
                  // If it has a value but not standard, it's 'Other'
                  $selectValue = ($currentOffice && !$isStandard) ? 'Other' : $currentOffice;
                  $customValue = ($currentOffice && !$isStandard) ? $currentOffice : old('assigned_office_other');
                  // Check if user is supervisor or coordinator - they cannot edit assigned office
                  $canEditOffice = auth()->user() && (auth()->user()->isAdmin() || auth()->user()->isHteAdmin());
                @endphp
                @if($canEditOffice)
                <div x-data="{ assignedOffice: '{{ $selectValue }}' }">
                    <select name="assigned_office" x-model="assignedOffice" class="w-full border rounded px-3 py-2" required>
                      <option value="">Select office</option>
                      @foreach($standardOffices as $office)
                        <option value="{{ $office }}" {{ $selectValue === $office ? 'selected' : '' }}>{{ $office }}</option>
                      @endforeach
                      <option value="Other" {{ $selectValue === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('assigned_office')
                      <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    
                    <input x-show="assignedOffice === 'Other'" 
                           x-transition 
                           name="assigned_office_other" 
                           x-bind:disabled="assignedOffice !== 'Other'" 
                           placeholder="Enter custom office" 
                           class="mt-2 w-full border rounded px-3 py-2" 
                           value="{{ $customValue }}" 
                           maxlength="50" />
                    @error('assigned_office_other')
                      <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                @else
                <input type="text" name="assigned_office_display" value="{{ $currentOffice }}" class="w-full border rounded px-3 py-2 bg-gray-100" readonly 
                       title="Only Admin can assign offices to students" />
                <input type="hidden" name="assigned_office" value="{{ $currentOffice }}" />
                <p class="mt-1 text-xs text-gray-500">
                  <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                  Only Admin can assign/change student offices
                </p>
                @endif
              </div>
              <div>
                <label class="block text-sm text-gray-700">Memo Attachment <span class="text-red-500">*</span></label>
                <input type="file" name="memo_attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full border rounded px-3 py-2" />
                <p class="text-xs text-gray-500 mt-1">Upload a new file to replace the current memo. Accepted files: PDF, JPG, PNG, DOC, DOCX. Max 5MB.</p>
                @if(optional($ojt)->memo_attachment_path)
                  <p class="mt-2 text-sm text-blue-600">
                    Current file:
                    <a href="{{ asset('storage/' . $ojt->memo_attachment_path) }}" target="_blank" class="underline hover:text-blue-800">
                      {{ $ojt->memo_attachment_name ?: basename($ojt->memo_attachment_path) }}
                    </a>
                  </p>
                @endif
                @error('memo_attachment')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours <span class="text-red-500">*</span></label>
                <input type="number" min="1" max="2000" name="required_ojt_hours" id="required_ojt_hours" value="{{ old('required_ojt_hours', optional($ojt)->required_ojt_hours ?? 486) }}" class="w-full border rounded px-3 py-2 bg-gray-100" 
                       title="Required hours must be between 1-2000" 
                       placeholder="486 hours (standard)" readonly />
                @error('required_ojt_hours')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered</label>
                <input value="{{ optional($ojt)->hours_rendered ?? '' }}" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date <span class="text-red-500">*</span></label>
                @php
                  $ojtStartDate = old('ojt_start_date', optional($ojt)->ojt_start_date);
                  // Extract just the date part if it has timestamp
                  if ($ojtStartDate && strlen($ojtStartDate) > 10) {
                    $ojtStartDate = substr($ojtStartDate, 0, 10);
                  }
                @endphp
                <input type="date" name="ojt_start_date" id="ojt_start_date" value="{{ $ojtStartDate }}" class="w-full border rounded px-3 py-2" required onchange="calculateEndDate()" />
                <p class="text-xs text-gray-500 mt-1">You can update the recorded OJT start date when correcting student information.</p>
                @error('ojt_start_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date <span class="text-xs text-gray-500">(Auto-calculated)</span></label>
                @php
                  $ojtEndDate = old('ojt_end_date', optional($ojt)->ojt_end_date);
                  // Extract just the date part if it has timestamp
                  if ($ojtEndDate && strlen($ojtEndDate) > 10) {
                    $ojtEndDate = substr($ojtEndDate, 0, 10);
                  }
                @endphp
                <input type="date" name="ojt_end_date" id="ojt_end_date" value="{{ $ojtEndDate }}" class="w-full border rounded px-3 py-2 bg-gray-100" readonly />
                <p class="text-xs text-gray-500 mt-1">Calculated based on required hours (8hrs/day, Mon-Fri)</p>
                @error('ojt_end_date')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <!-- HTE Organization field hidden - not used in this system -->
              <input type="hidden" name="hte_name" value="{{ old('hte_name', optional($ojt)->hte_name) }}" />
              
              <div>
                <label class="block text-sm text-gray-700">
                  Assign to HTE Admin <span class="text-red-500">*</span>
                </label>
                @php
                  $officeHteAdminMap = \App\Models\Office::with('createdByHteAdmin')
                    ->get()
                    ->filter(fn ($office) => !empty($office->name) && !empty(optional($office->createdByHteAdmin)->name))
                    ->mapWithKeys(fn ($office) => [$office->name => $office->createdByHteAdmin->name]);
                  $selectedHteAdmin = trim((string) old('hte_admin_fname', optional($ojt)->hte_admin_fname));
                @endphp
                <select name="hte_admin_fname" data-auto-hte-select class="w-full border rounded px-3 py-2 bg-gray-50" required 
                        @if(auth()->user()->role->slug === 'supervisor' || auth()->user()->role->slug === 'hte_admin') disabled @endif>
                  <option value="">Select HTE Admin</option>
                  @if(isset($hteAdmins))
                    @foreach($hteAdmins as $hteAdmin)
                      <option value="{{ $hteAdmin->name }}" {{ $selectedHteAdmin === trim((string) $hteAdmin->name) ? 'selected' : '' }}>
                        {{ $hteAdmin->name }}
                      </option>
                    @endforeach
                  @endif
                </select>
                @if(auth()->user()->role->slug !== 'supervisor' && auth()->user()->role->slug !== 'hte_admin')
                    <p class="text-xs text-gray-500 mt-1">This auto-selects from the assigned office when the office already belongs to an HTE Admin.</p>
                @endif
                @if(auth()->user()->role->slug === 'supervisor' || auth()->user()->role->slug === 'hte_admin')
                    {{-- Add hidden input to retain value --}}
                    <input type="hidden" name="hte_admin_fname" value="{{ $selectedHteAdmin }}">
                @endif
                <script type="application/json" data-office-hte-map>@json($officeHteAdminMap)</script>
                @error('hte_admin_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label class="block text-sm text-gray-700">
                    Supervisor Name
                    @if(auth()->user()->role->slug === 'coordinator' || auth()->user()->role->slug === 'supervisor')
                        <span class="text-xs text-gray-500">(Assigned by HTE Admin)</span>
                    @endif
                </label>
                @if(in_array(auth()->user()->role->slug, ['hte_admin', 'super_admin']))
                  <select name="supervisor_fname" class="w-full border rounded px-3 py-2">
                    <option value="">-- Select Supervisor --</option>
                    @foreach($supervisors ?? [] as $sup)
                      <option value="{{ $sup->name }}"
                        {{ old('supervisor_fname', optional($ojt)->supervisor_fname) === $sup->name ? 'selected' : '' }}>
                        {{ $sup->name }}
                      </option>
                    @endforeach
                  </select>
                  <p class="text-xs text-gray-500 mt-1">Only supervisors under this HTE are shown.</p>
                @else
                  <input name="supervisor_fname"
                         value="{{ old('supervisor_fname', optional($ojt)->supervisor_fname) }}"
                         class="w-full border rounded px-3 py-2 bg-gray-100"
                         maxlength="50" readonly
                         placeholder="To be assigned by HTE Admin" />
                  @if(auth()->user()->role->slug === 'coordinator')
                    <p class="text-xs text-gray-500 mt-1">Only HTE Admin and Admin can assign supervisors</p>
                  @endif
                @endif
                @error('supervisor_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name <span class="text-red-500">*</span></label>
                @php
                  $coordinatorReadonly = in_array(auth()->user()->role->slug, ['supervisor', 'hte_admin']);
                @endphp
                <input name="coordinator_fname" value="{{ old('coordinator_fname', optional($ojt)->coordinator_fname ?? '') }}" 
                       class="w-full border rounded px-3 py-2 {{ $coordinatorReadonly ? 'bg-gray-100' : '' }}" 
                       pattern="[A-Za-z\s]{2,50}" 
                       title="{{ $coordinatorReadonly ? 'Only Coordinator and Admin can edit the coordinator name' : 'Name must be 2-50 letters only' }}" 
                       maxlength="50" 
                       placeholder="{{ $coordinatorReadonly ? 'Assigned by Coordinator' : 'Enter coordinator name' }}"
                       @if($coordinatorReadonly) readonly @endif />
                @if($coordinatorReadonly)
                  <p class="mt-1 text-xs text-gray-500">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Only Coordinator and Admin can edit this field
                  </p>
                @endif
                @error('coordinator_fname')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact <span class="text-red-500">*</span></label>
                <input name="coordinator_contact_number" value="{{ old('coordinator_contact_number', optional($ojt)->coordinator_contact_number ?? '') }}" 
                       class="w-full border rounded px-3 py-2 {{ $coordinatorReadonly ? 'bg-gray-100' : '' }}" 
                       pattern="09[0-9]{9}" 
                       title="{{ $coordinatorReadonly ? 'Only Coordinator and Admin can edit this field' : 'Must start with 09 and be 11 digits (e.g. 09XXXXXXXXX)' }}" 
                       maxlength="11" 
                       placeholder="{{ $coordinatorReadonly ? 'Assigned by Coordinator' : '09XXXXXXXXX' }}"
                       @if($coordinatorReadonly) readonly @endif />
                @error('coordinator_contact_number')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label class="block text-sm text-gray-700">Skills Specialization <span class="text-red-500">*</span></label>
                <input name="skills_specialization" value="{{ old('skills_specialization', optional($ojt)->skills_specialization ?? '') }}" class="w-full border rounded px-3 py-2" 
                       maxlength="100" 
                       placeholder="Enter skills specialization" />
                @error('skills_specialization')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">OJT Status <span class="text-red-500">*</span></label>
                @php
                  $ojtStatus = optional($ojt)->ojt_status;
                  $autoStatus = optional($ojt)->auto_ojt_status ?? 'Pending';
                  $currentStatus = old('ojt_status', $ojtStatus ?? $autoStatus);
                @endphp
                <select name="ojt_status" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                  <option value="Pending" {{ $currentStatus == 'Pending' ? 'selected' : '' }}>Pending</option>
                  <option value="Ongoing" {{ $currentStatus == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                  <option value="Completed" {{ $currentStatus == 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @if($ojtStatus && $autoStatus !== $ojtStatus)
                  <p class="mt-1 text-xs text-blue-600">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Auto-detected status: <strong>{{ $autoStatus }}</strong> (based on dates)
                  </p>
                @endif
                @error('ojt_status')
                  <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 mt-2">
            <a href="{{ request()->routeIs('coordinator.*') ? route('coordinator.students.personal.index') : route('students.personal.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded" onclick="return validateEditForm()">Save Changes</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection

<script>
function loadEditOfficeHteAdminMap(form) {
    const mapScript = form.querySelector('script[data-office-hte-map]');

    if (!mapScript) {
        return {};
    }

    try {
        return JSON.parse(mapScript.textContent || '{}');
    } catch (error) {
        return {};
    }
}

function syncEditHteAdmin(form) {
    const officeSelect = form.querySelector('select[name="assigned_office"]');
    const customOfficeInput = form.querySelector('input[name="assigned_office_other"]');
    const hteSelect = form.querySelector('select[name="hte_admin_fname"][data-auto-hte-select]');

    if (!officeSelect || !hteSelect) {
        return;
    }

    const officeMap = loadEditOfficeHteAdminMap(form);
    const selectedOffice = officeSelect.value === 'Other'
        ? (customOfficeInput ? customOfficeInput.value.trim() : '')
        : officeSelect.value;
    const mappedHteAdmin = officeMap[selectedOffice];

    if (mappedHteAdmin) {
        hteSelect.value = mappedHteAdmin;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('edit-student-form');

    if (!form) {
        return;
    }

    const assignedOffice = form.querySelector('select[name="assigned_office"]');
    const customOffice = form.querySelector('input[name="assigned_office_other"]');

    if (assignedOffice) {
        assignedOffice.addEventListener('change', function () {
            syncEditHteAdmin(form);
        });
    }

    if (customOffice) {
        customOffice.addEventListener('input', function () {
            syncEditHteAdmin(form);
        });
    }

    syncEditHteAdmin(form);
});

function validateEditForm() {
    const form = document.getElementById('edit-student-form');
    if (!form) return true;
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
    
    // Initial calculation if start date exists
    if (document.getElementById('ojt_start_date').value) {
        calculateEndDate();
    }
});

function calculateEndDate() {
    const startDateInput = document.getElementById('ojt_start_date');
    const endDateInput = document.getElementById('ojt_end_date');
    const hoursInput = document.getElementById('required_ojt_hours');
    
    if (!startDateInput.value || !hoursInput.value) return;
    
    const startDate = new Date(startDateInput.value);
    const hours = parseInt(hoursInput.value);
    const hoursPerDay = 8;
    
    // Calculate working days needed
    let workingDaysNeeded = Math.ceil(hours / hoursPerDay);
    
    let currentDate = new Date(startDate);
    let addedDays = 0;
    
    // Add days, skipping weekends (Sat=6, Sun=0)
    while (addedDays < workingDaysNeeded) {
        currentDate.setDate(currentDate.getDate() + 1);
        const dayOfWeek = currentDate.getDay();
        
        // If it's a weekday (1-5), count it
        if (dayOfWeek !== 0 && dayOfWeek !== 6) {
            addedDays++;
        }
    }
    
    // Format date as YYYY-MM-DD
    const year = currentDate.getFullYear();
    const month = String(currentDate.getMonth() + 1).padStart(2, '0');
    const day = String(currentDate.getDate()).padStart(2, '0');
    
    endDateInput.value = `${year}-${month}-${day}`;
}

document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('edit-student-form');
  if (!form) return;
  const fields = form.querySelectorAll('input, select, textarea');

  function getErrorMessage(field) {
    const v = field.validity;
    // Custom messages per field name (overrides)
    const name = field.name || '';
    if (v.valueMissing) {
      const reqMap = {
        fname: 'First Name is required',
        lname: 'Last Name is required',
        date_of_birth: 'Date of Birth is required',
        gender: 'Gender is required',
        contact_number: 'Contact number is required',
        school_name: 'School Name is required',
        department: 'Department is required',
        course: 'Course is required',
        year_level: 'Year Level is required',
        semester: 'Semester is required',
        section: 'Section is required',
        student_type: 'Student Type is required',
        academic_year: 'Academic Year is required'
      };
      return reqMap[name] || 'This field is required';
    }
    if (v.typeMismatch) return name === 'email' ? 'Invalid email format' : 'Invalid value';
    if (v.patternMismatch) return field.title || 'Invalid format';
    if (v.tooShort) return 'Too short';
    if (v.tooLong) return 'Too long';
    if (v.rangeUnderflow) return 'Value is too small';
    if (v.rangeOverflow) return 'Value is too large';
    if (v.stepMismatch) return 'Invalid step value';
    return '';
  }

  function ensureErrorEl(field) {
    let err = field.nextElementSibling;
    if (!err || !err.classList.contains('client-error')) {
      err = document.createElement('p');
      err.className = 'client-error mt-1 text-sm text-red-600 hidden';
      field.parentNode.insertBefore(err, field.nextSibling);
    }
    return err;
  }

  function validateField(field) {
    const err = ensureErrorEl(field);
    const msg = getErrorMessage(field);
    if (msg) {
      err.textContent = msg;
      err.classList.remove('hidden');
      field.classList.add('border-red-500');
      return false;
    } else {
      err.textContent = '';
      err.classList.add('hidden');
      field.classList.remove('border-red-500');
      return true;
    }
  }

  fields.forEach(f => {
    // Skip disabled fields (e.g., non-editable Student ID)
    if (f.disabled) return;
    f.addEventListener('input', () => validateField(f));
    f.addEventListener('change', () => validateField(f));
    f.addEventListener('blur', () => validateField(f));
  });

  form.addEventListener('submit', function (e) {
    let firstInvalid = null;
    let allValid = true;
    fields.forEach(f => {
      if (f.disabled) return;
      if (!validateField(f)) {
        allValid = false;
        if (!firstInvalid) firstInvalid = f;
      }
    });
    if (!allValid) {
      e.preventDefault();
      if (firstInvalid) firstInvalid.focus();
    }
  });
});
</script>
