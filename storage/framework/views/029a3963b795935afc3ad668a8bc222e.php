<?php $__env->startSection('content'); ?>
<script src="<?php echo e(asset('js/student-edit-validation.js')); ?>" defer></script>
<script src="<?php echo e(asset('js/ojt-date-calculator.js')); ?>" defer></script>
<?php
  $currentOffice = old('assigned_office', $student->assigned_office ?? '');
  $predefinedOffices = ['MIS Office', 'HR Office', 'Finance Office', 'Academic Office', 'Registrar Office', 'Library', 'IT Department'];
  $isOtherOffice = $currentOffice && !in_array($currentOffice, $predefinedOffices);
  $assignedOfficeValue = $isOtherOffice ? 'Other' : $currentOffice;
?>
<div class="py-8" x-data="{ assignedOffice: '<?php echo e($assignedOfficeValue); ?>' }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold">Edit Student — <?php echo e($student->schoolInformation->personalInformation->fname); ?> <?php echo e($student->schoolInformation->personalInformation->lname); ?></h2>
          <a href="<?php echo e(route('coordinator.students.show', $student->ojt_id)); ?>" class="px-3 py-2 bg-gray-200 text-gray-800 rounded">Back</a>
        </div>

        <?php if($errors->any()): ?>
          <div class="mb-4 p-4 bg-red-50 text-red-700 rounded">
            <ul class="list-disc list-inside">
              <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        <?php endif; ?>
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
        <form id="edit-student-form" method="POST" action="<?php echo e(route('coordinator.students.update', $student->ojt_id)); ?>" class="space-y-8">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PUT'); ?>

          <div id="section-personal">
            <h3 class="text-lg font-semibold mb-3">Personal Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID</label>
                <input value="<?php echo e($student->schoolInformation->personalInformation->student_id); ?>" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>
              <div>
                <label class="block text-sm text-gray-700">First Name <span class="text-red-500">*</span></label>
                <input name="fname" value="<?php echo e(old('fname', $student->schoolInformation->personalInformation->fname)); ?>" class="w-full border rounded px-3 py-2" required 
                       pattern="[A-Za-z\s]{2,50}" 
                       title="First name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter first name" />
                <?php $__errorArgs = ['fname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Last Name <span class="text-red-500">*</span></label>
                <input name="lname" value="<?php echo e(old('lname', $student->schoolInformation->personalInformation->lname)); ?>" class="w-full border rounded px-3 py-2" required 
                       pattern="[A-Za-z\s]{2,50}" 
                       title="Last name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter last name" />
                <?php $__errorArgs = ['lname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Date of Birth <span class="text-red-500">*</span></label>
                <input type="date" name="date_of_birth" value="<?php echo e(old('date_of_birth', $student->schoolInformation->personalInformation->date_of_birth ?? '')); ?>" class="w-full border rounded px-3 py-2" 
                       max="<?php echo e(date('Y-m-d', strtotime('-18 years'))); ?>" 
                       min="<?php echo e(date('Y-m-d', strtotime('-65 years'))); ?>" 
                       title="Must be between 18-65 years old" 
                       onchange="updateAgeFromDOB(this)" required />
                <?php $__errorArgs = ['date_of_birth'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Age <span class="text-red-500">*</span></label>
                <input type="number" name="age" value="<?php echo e(old('age', $student->schoolInformation->personalInformation->age)); ?>" class="w-full border rounded px-3 py-2 bg-gray-100" min="16" max="65" readonly
                       title="Age is calculated from Date of Birth" 
                       placeholder="Calculated from DOB" />
                <?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Sex <span class="text-red-500">*</span></label>
                <select name="gender" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Sex</option>
                  <option value="Male" <?php echo e(old('gender', $student->schoolInformation->personalInformation->gender ?? '') === 'Male' ? 'selected' : ''); ?>>Male</option>
                  <option value="Female" <?php echo e(old('gender', $student->schoolInformation->personalInformation->gender ?? '') === 'Female' ? 'selected' : ''); ?>>Female</option>
                </select>
                <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                <input name="contact_number" value="<?php echo e(old('contact_number', $student->schoolInformation->personalInformation->contact_number)); ?>" class="w-full border rounded px-3 py-2" required 
                       pattern="[0-9]{11}" 
                       title="Contact number must be 11 digits" 
                       maxlength="11" 
                       placeholder="09XXXXXXXXX" />
                <?php $__errorArgs = ['contact_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email', $student->schoolInformation->personalInformation->email)); ?>" class="w-full border rounded px-3 py-2" 
                       maxlength="100" 
                       placeholder="example@email.com" />
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>


              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address <span class="text-red-500">*</span></label>
                <input name="address" value="<?php echo e(old('address', $student->schoolInformation->personalInformation->address)); ?>" class="w-full border rounded px-3 py-2" required 
                       maxlength="200" 
                       placeholder="Enter complete address" />
                <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person to Contact <span class="text-red-500">*</span></label>
                <input name="person_contact" value="<?php echo e(old('person_contact', $student->schoolInformation->personalInformation->person_contact)); ?>" class="w-full border rounded px-3 py-2" required
                       pattern="[A-Za-z\s]{2,50}" 
                       title="Name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter contact person name" />
                <?php $__errorArgs = ['person_contact'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Person Contact Number <span class="text-red-500">*</span></label>
                <input name="person_contact_number" value="<?php echo e(old('person_contact_number', $student->schoolInformation->personalInformation->person_contact_number)); ?>" class="w-full border rounded px-3 py-2" required
                       pattern="[0-9]{11}" 
                       title="Contact number must be 11 digits" 
                       maxlength="11" 
                       placeholder="09XXXXXXXXX" />
                <?php $__errorArgs = ['person_contact_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>

          <div id="section-school">
            <h3 class="text-lg font-semibold mb-3">School Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name <span class="text-red-500">*</span></label>
                <input name="school_name" value="<?php echo e(old('school_name', $student->schoolInformation->school_name ?? '')); ?>" class="w-full border rounded px-3 py-2" required 
                       maxlength="100" 
                       placeholder="Enter school name" />
                <?php $__errorArgs = ['school_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Department <span class="text-red-500">*</span></label>
                <input name="department" value="<?php echo e(old('department', $student->schoolInformation->department ?? '')); ?>" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       placeholder="Enter department" />
                <?php $__errorArgs = ['department'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Course <span class="text-red-500">*</span></label>
                <input name="course" value="<?php echo e(old('course', $student->schoolInformation->course ?? '')); ?>" class="w-full border rounded px-3 py-2" required 
                       maxlength="50" 
                       placeholder="Enter course" />
                <?php $__errorArgs = ['course'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Year Level <span class="text-red-500">*</span></label>
                <select name="year_level" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Year Level</option>
                  <option value="1st Year" <?php echo e(old('year_level', optional($student->schoolInformation)->year_level) === '1st Year' ? 'selected' : ''); ?>>1st Year</option>
                  <option value="2nd Year" <?php echo e(old('year_level', optional($student->schoolInformation)->year_level) === '2nd Year' ? 'selected' : ''); ?>>2nd Year</option>
                  <option value="3rd Year" <?php echo e(old('year_level', optional($student->schoolInformation)->year_level) === '3rd Year' ? 'selected' : ''); ?>>3rd Year</option>
                  <option value="4th Year" <?php echo e(old('year_level', optional($student->schoolInformation)->year_level) === '4th Year' ? 'selected' : ''); ?>>4th Year</option>
                </select>
                <?php $__errorArgs = ['year_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Semester <span class="text-red-500">*</span></label>
                <?php
                  $semesterValue = old('semester', optional($student->schoolInformation)->semester);
                  // Handle both "1st" and "1st Sem" formats
                  if ($semesterValue === '1st') $semesterValue = '1st Sem';
                  if ($semesterValue === '2nd') $semesterValue = '2nd Sem';
                ?>
                <select name="semester" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Semester</option>
                  <option value="1st Sem" <?php echo e($semesterValue === '1st Sem' ? 'selected' : ''); ?>>1st Sem</option>
                  <option value="2nd Sem" <?php echo e($semesterValue === '2nd Sem' ? 'selected' : ''); ?>>2nd Sem</option>
                </select>
                <?php $__errorArgs = ['semester'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Section <span class="text-red-500">*</span></label>
                <input name="section" value="<?php echo e(old('section', $student->schoolInformation->section ?? '')); ?>" class="w-full border rounded px-3 py-2" required 
                       maxlength="20" 
                       placeholder="e.g., A, B, C" />
                <?php $__errorArgs = ['section'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Student Type <span class="text-red-500">*</span></label>
                <select name="student_type" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select Type</option>
                  <option value="Regular" <?php echo e(old('student_type', $student->schoolInformation->student_type ?? '') === 'Regular' ? 'selected' : ''); ?>>Regular</option>
                  <option value="Irregular" <?php echo e(old('student_type', $student->schoolInformation->student_type ?? '') === 'Irregular' ? 'selected' : ''); ?>>Irregular</option>
                </select>
                <?php $__errorArgs = ['student_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Academic Year <span class="text-red-500">*</span></label>
                <input name="academic_year" value="<?php echo e(old('academic_year', $student->schoolInformation->academic_year ?? '')); ?>" class="w-full border rounded px-3 py-2" required 
                       pattern="[0-9]{4}-[0-9]{4}" 
                       title="Format: YYYY-YYYY (e.g., 2024-2025)" 
                       placeholder="2024-2025" />
                <?php $__errorArgs = ['academic_year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>

          <div id="section-ojt">
            <h3 class="text-lg font-semibold mb-3">OJT Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assigned Office <span class="text-red-500">*</span></label>
                <select name="assigned_office" x-model="assignedOffice" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select office</option>
                  <option value="MIS Office" <?php echo e($assignedOfficeValue === 'MIS Office' ? 'selected' : ''); ?>>MIS Office</option>
                  <option value="HR Office" <?php echo e($assignedOfficeValue === 'HR Office' ? 'selected' : ''); ?>>HR Office</option>
                  <option value="Finance Office" <?php echo e($assignedOfficeValue === 'Finance Office' ? 'selected' : ''); ?>>Finance Office</option>
                  <option value="Academic Office" <?php echo e($assignedOfficeValue === 'Academic Office' ? 'selected' : ''); ?>>Academic Office</option>
                  <option value="Registrar Office" <?php echo e($assignedOfficeValue === 'Registrar Office' ? 'selected' : ''); ?>>Registrar Office</option>
                  <option value="Library" <?php echo e($assignedOfficeValue === 'Library' ? 'selected' : ''); ?>>Library</option>
                  <option value="IT Department" <?php echo e($assignedOfficeValue === 'IT Department' ? 'selected' : ''); ?>>IT Department</option>
                  <option value="Other" <?php echo e($assignedOfficeValue === 'Other' ? 'selected' : ''); ?>>Other</option>
                </select>
                <?php $__errorArgs = ['assigned_office'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <input x-show="assignedOffice === 'Other'" x-transition name="assigned_office_other" x-bind:disabled="assignedOffice !== 'Other'" placeholder="Enter custom office" class="mt-2 w-full border rounded px-3 py-2" value="<?php echo e(old('assigned_office_other', $isOtherOffice ? $currentOffice : '')); ?>" maxlength="50" />
                <?php $__errorArgs = ['assigned_office_other'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Required OJT Hours <span class="text-red-500">*</span></label>
                <input type="number" min="1" max="2000" name="required_ojt_hours" value="<?php echo e(old('required_ojt_hours', $student->required_ojt_hours ?? 486)); ?>" class="w-full border rounded px-3 py-2 bg-gray-100" 
                       title="Required hours cannot be modified" 
                       placeholder="486 hours (standard)" readonly />
                <?php $__errorArgs = ['required_ojt_hours'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Hours Rendered</label>
                <input value="<?php echo e($student->hours_rendered ?? ''); ?>" class="w-full border rounded px-3 py-2 bg-gray-100" disabled />
              </div>

              <div>
                <label class="block text-sm text-gray-700">OJT Start Date <span class="text-red-500">*</span></label>
                <?php
                  $ojtStartDate = old('ojt_start_date', optional($student)->ojt_start_date);
                  // Extract just the date part if it has timestamp
                  if ($ojtStartDate && strlen($ojtStartDate) > 10) {
                    $ojtStartDate = substr($ojtStartDate, 0, 10);
                  }
                ?>
                <input type="date" name="ojt_start_date" value="<?php echo e($ojtStartDate); ?>" class="w-full border rounded px-3 py-2" required min="<?php echo e(date('Y-m-d')); ?>" />
                <p class="text-xs text-gray-500 mt-1">Cannot select past dates</p>
                <?php $__errorArgs = ['ojt_start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">OJT End Date <span class="text-xs text-gray-500">(Auto-calculated)</span></label>
                <?php
                  $ojtEndDate = old('ojt_end_date', optional($student)->ojt_end_date);
                  // Extract just the date part if it has timestamp
                  if ($ojtEndDate && strlen($ojtEndDate) > 10) {
                    $ojtEndDate = substr($ojtEndDate, 0, 10);
                  }
                ?>
                <input type="date" name="ojt_end_date" value="<?php echo e($ojtEndDate); ?>" class="w-full border rounded px-3 py-2 bg-gray-100" readonly />
                <?php $__errorArgs = ['ojt_end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <!-- HTE Organization field hidden - not used in this system -->
              <input type="hidden" name="hte_name" value="<?php echo e(old('hte_name', optional($student)->hte_name)); ?>" />
              
              <div>
                <label class="block text-sm text-gray-700">
                  Assign to HTE Admin <span class="text-red-500">*</span>
                </label>
                <select name="hte_admin_fname" class="w-full border rounded px-3 py-2" required>
                  <option value="">Select HTE Admin</option>
                  <?php $__currentLoopData = $hteAdmins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hteAdmin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($hteAdmin->name); ?>" <?php echo e(old('hte_admin_fname', $student->hte_admin_fname ?? '') === $hteAdmin->name ? 'selected' : ''); ?>>
                      <?php echo e($hteAdmin->name); ?>

                    </option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['hte_admin_fname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Supervisor Name</label>
                <input name="supervisor_fname" value="<?php echo e(old('supervisor_fname', $student->supervisor_fname ?? '')); ?>" class="w-full border rounded px-3 py-2 bg-gray-100" 
                       readonly
                       title="Only HTE Admin can assign supervisors" 
                       placeholder="Supervisor" />
                <?php $__errorArgs = ['supervisor_fname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Name</label>
                <input name="coordinator_fname" value="<?php echo e(old('coordinator_fname', $student->coordinator_fname ?? '')); ?>" class="w-full border rounded px-3 py-2" 
                       pattern="[A-Za-z\s]{2,50}" 
                       title="Name must be 2-50 letters only" 
                       maxlength="50" 
                       placeholder="Enter coordinator name" />
                <?php $__errorArgs = ['coordinator_fname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Coordinator Contact</label>
                <input name="coordinator_contact_number" value="<?php echo e(old('coordinator_contact_number', $student->coordinator_contact_number ?? '')); ?>" class="w-full border rounded px-3 py-2" 
                       pattern="[0-9]{11}" 
                       title="Contact number must be 11 digits" 
                       maxlength="11" 
                       placeholder="09XXXXXXXXX" />
                <?php $__errorArgs = ['coordinator_contact_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
              <div>
                <label class="block text-sm text-gray-700">Skills Specialization</label>
                <input name="skills_specialization" value="<?php echo e(old('skills_specialization', $student->skills_specialization ?? '')); ?>" class="w-full border rounded px-3 py-2" 
                       maxlength="100" 
                       placeholder="Enter skills specialization" />
                <?php $__errorArgs = ['skills_specialization'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">OJT Status <span class="text-red-500">*</span></label>
                <?php
                  $autoStatus = $student->auto_ojt_status ?? 'Pending';
                  $currentStatus = old('ojt_status', $student->ojt_status ?? $autoStatus);
                ?>
                <select name="ojt_status" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                  <option value="Pending" <?php echo e($currentStatus == 'Pending' ? 'selected' : ''); ?>>Pending</option>
                  <option value="Ongoing" <?php echo e($currentStatus == 'Ongoing' ? 'selected' : ''); ?>>Ongoing</option>
                  <option value="Completed" <?php echo e($currentStatus == 'Completed' ? 'selected' : ''); ?>>Completed</option>
                </select>
                <?php if($autoStatus !== $student->ojt_status): ?>
                  <p class="mt-1 text-xs text-blue-600">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Auto-detected status: <strong><?php echo e($autoStatus); ?></strong> (based on dates)
                  </p>
                <?php endif; ?>
                <?php $__errorArgs = ['ojt_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                  <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 mt-2">
            <a href="<?php echo e(route('coordinator.students.show', $student->ojt_id)); ?>" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded" onclick="return validateEditForm()">Save Changes</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/coordinator/students/edit.blade.php ENDPATH**/ ?>