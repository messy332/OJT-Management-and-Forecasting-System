<?php $__env->startSection('content'); ?>
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-xl font-semibold">Add New Student</h2>
          <a href="<?php echo e(route('students.personal.index')); ?>" class="px-3 py-2 bg-gray-200 text-gray-800 rounded">Back</a>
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

        <?php $__errorArgs = ['student_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
          <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <?php echo e($message); ?>

          </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <form id="add-student-form" method="POST" action="<?php echo e(route('students.personal.store')); ?>" class="space-y-8" x-data="{ assignedOffice: '<?php echo e(old('assigned_office', '')); ?>' }" enctype="multipart/form-data">
          <style>
            /* Hide server-side per-field errors; client errors use .client-error */
            .mt-1.text-sm.text-red-600:not(.client-error) { display: none; }
            /* Hide static helper hints under inputs */
            .text-xs.text-gray-500.mt-1 { display: none; }
            /* Dynamic client error styling */
            .client-error { margin-top: 4px; font-size: 13px; color: #e63946; }
          </style>
          <?php echo csrf_field(); ?>

          <div>
            <h3 class="text-lg font-semibold mb-3">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm text-gray-700">Student ID <span class="text-red-500">*</span></label>
                <input name="student_id" value="<?php echo e(old('student_id')); ?>" class="w-full border rounded px-3 py-2" maxlength="9" placeholder="2024-0001" data-required="true" data-pattern="^\d{4}-\d{4}$" />
                <?php $__errorArgs = ['student_id'];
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
                <label class="block text-sm text-gray-700">First Name <span class="text-red-500">*</span></label>
                <input name="fname" value="<?php echo e(old('fname')); ?>" class="w-full border rounded px-3 py-2" maxlength="64" placeholder="Enter first name" data-required="true" data-pattern="^[A-Za-z\s]{2,50}$" />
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
                <input name="lname" value="<?php echo e(old('lname')); ?>" class="w-full border rounded px-3 py-2" maxlength="64" placeholder="Enter last name" data-required="true" data-pattern="^[A-Za-z\s]{2,50}$" />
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
                <label class="block text-sm text-gray-700">Age <span class="text-red-500">*</span></label>
                <input type="number" name="age" value="<?php echo e(old('age')); ?>" class="w-full border rounded px-3 py-2" min="16" max="65" placeholder="Enter age" data-required="true" />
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
                <label class="block text-sm text-gray-700">Date of Birth <span class="text-red-500">*</span></label>
                <input type="date" name="date_of_birth" value="<?php echo e(old('date_of_birth')); ?>" class="w-full border rounded px-3 py-2" max="<?php echo e(date('Y-m-d', strtotime('-16 years'))); ?>" min="<?php echo e(date('Y-m-d', strtotime('-65 years'))); ?>" data-required="true" />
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
                <label class="block text-sm text-gray-700">Gender <span class="text-red-500">*</span></label>
                <select name="gender" class="w-full border rounded px-3 py-2" data-required="true">
                  <option value="">Select</option>
                  <option value="Male" <?php if(old('gender')==='Male'): echo 'selected'; endif; ?>>Male</option>
                  <option value="Female" <?php if(old('gender')==='Female'): echo 'selected'; endif; ?>>Female</option>
                  <option value="Other" <?php if(old('gender')==='Other'): echo 'selected'; endif; ?>>Other</option>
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
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Address <span class="text-red-500">*</span></label>
                <input name="address" value="<?php echo e(old('address')); ?>" class="w-full border rounded px-3 py-2" minlength="5" maxlength="64" placeholder="Enter complete address" data-required="true" />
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
                <label class="block text-sm text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                <input name="contact_number" value="<?php echo e(old('contact_number')); ?>" class="w-full border rounded px-3 py-2" maxlength="11" placeholder="09XXXXXXXXX" data-required="true" data-pattern="^09\d{9}$" />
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
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full border rounded px-3 py-2" maxlength="64" placeholder="example@email.com" title="Enter a valid email address." />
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
              
              <!-- Login Credentials Info -->
              <div class="col-span-2 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                  <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
              </div>

              <div>
                <label class="block text-sm text-gray-700">Person to Contact</label>
                <input name="person_contact" value="<?php echo e(old('person_contact')); ?>" class="w-full border rounded px-3 py-2" maxlength="64" data-pattern="^[A-Za-z\s]{2,50}$" />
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
                <label class="block text-sm text-gray-700">Person Contact Number</label>
                <input name="person_contact_number" value="<?php echo e(old('person_contact_number')); ?>" class="w-full border rounded px-3 py-2" maxlength="11" placeholder="09XXXXXXXXX" data-pattern="^09\d{9}$" />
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

          <div>
            <h3 class="text-lg font-semibold mb-3">School Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">School Name <span class="text-red-500">*</span></label>
                <input name="school_name" value="<?php echo e(old('school_name')); ?>" class="w-full border rounded px-3 py-2" minlength="3" maxlength="100" data-required="true" />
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
                <input name="department" value="<?php echo e(old('department')); ?>" class="w-full border rounded px-3 py-2" minlength="2" maxlength="50" data-required="true" />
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
                <input name="course" value="<?php echo e(old('course')); ?>" class="w-full border rounded px-3 py-2" minlength="2" maxlength="50" data-required="true" />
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
                <input type="hidden" name="year_level" value="4th Year">
                <select class="w-full border rounded px-3 py-2 bg-gray-100 cursor-not-allowed" disabled>
                  <option value="4th Year" selected>4th Year</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Year level is fixed to 4th Year.</p>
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
                <select name="semester" class="w-full border rounded px-3 py-2" data-required="true">
                  <option value="">Select Semester</option>
                  <option value="1st Sem" <?php if(old('semester')==='1st Sem'): echo 'selected'; endif; ?>>1st Sem</option>
                  <option value="2nd Sem" <?php if(old('semester')==='2nd Sem'): echo 'selected'; endif; ?>>2nd Sem</option>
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
                <input name="section" value="<?php echo e(old('section')); ?>" class="w-full border rounded px-3 py-2" maxlength="3" placeholder="e.g., A, B, C" data-pattern="^[A-Za-z]{1,3}$" />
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
                <select name="student_type" class="w-full border rounded px-3 py-2" data-required="true">
                  <option value="">Select Type</option>
                  <option value="Regular" <?php if(old('student_type')==='Regular'): echo 'selected'; endif; ?>>Regular</option>
                  <option value="Irregular" <?php if(old('student_type')==='Irregular'): echo 'selected'; endif; ?>>Irregular</option>
                  <option value="Transferee" <?php if(old('student_type')==='Transferee'): echo 'selected'; endif; ?>>Transferee</option>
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
                <input name="academic_year" value="<?php echo e(old('academic_year')); ?>" class="w-full border rounded px-3 py-2" placeholder="2024-2025" maxlength="9" data-required="true" data-pattern="^\d{4}-\d{4}$" />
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

          <div>
            <h3 class="text-lg font-semibold mb-3">OJT Information</h3>
            <div class="grid grid-cols-4 gap-4">
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Assigned Office <span class="text-red-500">*</span></label>
                <select name="assigned_office" x-model="assignedOffice" class="w-full border rounded px-3 py-2" data-required="true">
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
                <input x-show="assignedOffice==='Other'" x-transition name="assigned_office_other" x-bind:disabled="assignedOffice!=='Other'" placeholder="Enter custom office" class="mt-2 w-full border rounded px-3 py-2" value="<?php echo e(old('assigned_office_other')); ?>" maxlength="40" />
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
                <input type="number" min="1" max="2000" name="required_ojt_hours" value="<?php echo e(old('required_ojt_hours', 486)); ?>" class="w-full border rounded px-3 py-2" placeholder="486 hours (standard)" data-required="true" />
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
                <label class="block text-sm text-gray-700">Hours Rendered <span class="text-red-500">*</span></label>
                <input type="number" min="0" max="2000" name="hours_rendered" value="<?php echo e(old('hours_rendered')); ?>" class="w-full border rounded px-3 py-2" data-required="true" />
                <?php $__errorArgs = ['hours_rendered'];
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
                <label class="block text-sm text-gray-700">OJT Start Date <span class="text-red-500">*</span></label>
                <input type="date" name="ojt_start_date" value="<?php echo e(old('ojt_start_date')); ?>" class="w-full border rounded px-3 py-2" data-required="true" />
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
                <label class="block text-sm text-gray-700">OJT End Date <span class="text-red-500">*</span></label>
                <input type="date" name="ojt_end_date" value="<?php echo e(old('ojt_end_date')); ?>" class="w-full border rounded px-3 py-2" data-required="true" />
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

              <div>
                <label class="block text-sm text-gray-700">Supervisor Name <span class="text-red-500">*</span></label>
                <?php if(Auth::user()->isSupervisor()): ?>
                    <input name="supervisor_fname" value="<?php echo e(old('supervisor_fname', 'Supervisor')); ?>" class="w-full border rounded px-3 py-2" maxlength="64" placeholder="Enter supervisor name" data-required="true" data-pattern="^[A-Za-z\s]{2,50}$" />
                    <p class="text-xs text-gray-500 mt-1">As a supervisor, you can set your preferred supervisor name for students</p>
                <?php else: ?>
                    <input name="supervisor_fname" value="<?php echo e(old('supervisor_fname')); ?>" class="w-full border rounded px-3 py-2" maxlength="64" data-required="true" data-pattern="^[A-Za-z\s]{2,50}$" />
                <?php endif; ?>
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
                <label class="block text-sm text-gray-700">Coordinator Name <span class="text-red-500">*</span></label>
                <input name="coordinator_fname" value="<?php echo e(old('coordinator_fname')); ?>" class="w-full border rounded px-3 py-2" maxlength="64" data-required="true" data-pattern="^[A-Za-z\s]{2,50}$" />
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
                <input name="coordinator_contact_number" value="<?php echo e(old('coordinator_contact_number')); ?>" class="w-full border rounded px-3 py-2" maxlength="25" placeholder="Optional" data-pattern="[0-9]{0,25}" />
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
                <label class="block text-sm text-gray-700">Skills Specialization <span class="text-red-500">*</span></label>
                <input name="skills_specialization" value="<?php echo e(old('skills_specialization')); ?>" class="w-full border rounded px-3 py-2" maxlength="100" data-required="true" data-pattern="^[A-Za-z0-9\s]{0,100}$" />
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
                <label class="block text-sm text-gray-700">OJT Status <span class="text-red-500">*</span></label>
                <select name="ojt_status" class="w-full border rounded px-3 py-2" data-required="true">
                  <option value="">Select status</option>
                  <option value="Pending" <?php if(old('ojt_status', 'Pending')==='Pending'): echo 'selected'; endif; ?>>Pending (Default)</option>
                  <option value="Ongoing" <?php if(old('ojt_status')==='Ongoing'): echo 'selected'; endif; ?>>Ongoing</option>
                  <option value="Completed" <?php if(old('ojt_status')==='Completed'): echo 'selected'; endif; ?>>Completed</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Status will be automatically updated based on start date. Admin can override if needed.</p>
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
              <div class="col-span-2">
                <label class="block text-sm text-gray-700">Memo Attachment <span class="text-red-500">*</span></label>
                <input type="file" name="memo_attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full border rounded px-3 py-2" required />
                <p class="mt-1 text-xs text-gray-500">Accepted files: PDF, JPG, PNG, DOC, DOCX. Max 5MB.</p>
                <?php $__errorArgs = ['memo_attachment'];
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

          <!-- Final Notice -->
          <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-green-600 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <div>
                <h4 class="text-sm font-semibold text-green-800 mb-1">Ready to Create Student Account</h4>
                <p class="text-sm text-green-700">
                  When you save this student, the system will automatically:
                </p>
                <ul class="text-sm text-green-700 mt-2 space-y-1 list-disc list-inside">
                  <li>Generate a unique username based on the first name</li>
                  <li>Set the default password to "12345678"</li>
                  <li>Create a secure user account for student login</li>
                  <li>Require password change on first login for security</li>
                </ul>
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
<?php $__env->stopSection(); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('add-student-form');
  if (!form) return;
  const fields = form.querySelectorAll('input, select, textarea');
  const studentIdInput = form.querySelector('input[name="student_id"]');
  const dobInput = form.querySelector('input[name="date_of_birth"]');
  const ageInput = form.querySelector('input[name="age"]');
  const startInput = form.querySelector('input[name="ojt_start_date"]');
  const endInput = form.querySelector('input[name="ojt_end_date"]');
  const titleCaseSelectors = [
    'input[name="fname"]',
    'input[name="lname"]',
    'input[name="person_contact"]',
    'input[name="supervisor_fname"]',
    'input[name="coordinator_fname"]',
    'input[name="skills_specialization"]',
    'input[name="department"]',
    'input[name="course"]',
    'input[name="school_name"]',
    'input[name="section"]'
  ];

  function getErrorMessage(field) {
    const name = field.name || '';
    const value = field.value.trim();
    const isRequired = field.getAttribute('data-required') === 'true';
    const pattern = field.getAttribute('data-pattern');
    
    // Check if required field is empty
    if (isRequired && !value) {
      const reqMap = {
        student_id: 'Student ID is required',
        fname: 'First Name is required',
        lname: 'Last Name is required',
        age: 'Age is required',
        date_of_birth: 'Date of Birth is required',
        gender: 'Gender is required',
        contact_number: 'Contact number is required',
        address: 'Address is required',
        school_name: 'School Name is required',
        department: 'Department is required',
        course: 'Course is required',
        year_level: 'Year Level is required',
        semester: 'Semester is required',
        student_type: 'Student Type is required',
        academic_year: 'Academic Year is required',
        assigned_office: 'Assigned Office is required',
        required_ojt_hours: 'Required OJT Hours is required',
        hours_rendered: 'Hours Rendered is required',
        ojt_start_date: 'OJT Start Date is required',
        ojt_end_date: 'OJT End Date is required',
        supervisor_fname: 'Supervisor Name is required',
        coordinator_fname: 'Coordinator Name is required',
        skills_specialization: 'Skills Specialization is required',
        ojt_status: 'OJT Status is required'
      };
      return reqMap[name] || 'This field is required';
    }
    
    // Check pattern validation
    if (value && pattern) {
      const regex = new RegExp(pattern);
      if (!regex.test(value)) {
        const patternMap = {
          student_id: 'Invalid Student ID format. Use e.g., 2024-0001',
          fname: 'Name must contain only letters and spaces (2-50 characters)',
          lname: 'Name must contain only letters and spaces (2-50 characters)',
          contact_number: 'Contact number must start with 09 and have exactly 11 digits',
          section: 'Section must be letters only (e.g., A, B, C)',
          academic_year: 'Academic year must be YYYY-YYYY format',
          supervisor_fname: 'Name must contain only letters and spaces (2-50 characters)',
          coordinator_fname: 'Name must contain only letters and spaces (2-50 characters)',
          skills_specialization: 'Use letters, numbers, and spaces only',
          person_contact: 'Name must contain only letters and spaces (2-50 characters)',
          person_contact_number: 'Contact number must start with 09 and have exactly 11 digits'
        };
        return patternMap[name] || 'Invalid format';
      }
    }
    
    // Check email format
    if (field.type === 'email' && value) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) return 'Invalid email format';
    }
    
    // Check number ranges
    if (field.type === 'number' && value) {
      const num = parseFloat(value);
      const min = field.getAttribute('min');
      const max = field.getAttribute('max');
      if (min && num < parseFloat(min)) {
        return name === 'age' ? 'Age must be between 16–65' : `Value must be at least ${min}`;
      }
      if (max && num > parseFloat(max)) {
        return name === 'age' ? 'Age must be between 16–65' : `Value must be at most ${max}`;
      }
    }
    
    // Check minlength
    if (value && field.getAttribute('minlength')) {
      const minLen = parseInt(field.getAttribute('minlength'));
      if (value.length < minLen) return `Must be at least ${minLen} characters`;
    }
    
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

  function validateField(field, silent = false) {
    const err = ensureErrorEl(field);
    const msg = getErrorMessage(field);
    if (msg) {
      err.textContent = msg;
      if (!silent) err.classList.remove('hidden');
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
    // Only show messages on blur or change (not during input typing)
    f.addEventListener('change', () => validateField(f));
    f.addEventListener('blur', () => validateField(f));
  });

  if (studentIdInput) {
    studentIdInput.addEventListener('input', () => {
      // Enforce YYYY-XXX mask (4 digits, hyphen, 3 digits)
      let digits = studentIdInput.value.replace(/[^0-9]/g, '').slice(0, 7);
      if (digits.length > 4) {
        studentIdInput.value = digits.slice(0, 4) + '-' + digits.slice(4);
      } else {
        studentIdInput.value = digits;
      }
      // Validate silently on input so messages do not pop up while typing
      validateField(studentIdInput, true);
    });
  }

  function calcAgeFromDob(dateStr) {
    if (!dateStr) return '';
    const today = new Date();
    const dob = new Date(dateStr);
    if (isNaN(dob.getTime())) return '';
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
      age--;
    }
    return age;
  }

  function syncAgeWithDob() {
    if (!dobInput || !ageInput) return;
    const age = calcAgeFromDob(dobInput.value);
    if (age !== '') {
      ageInput.value = age;
      // Enforce bounds 16-65 visually and validation-wise
      if (ageInput.min) ageInput.min = '16';
      if (ageInput.max) ageInput.max = '65';
      // Silent validation so message appears only on blur/change/submit
      validateField(ageInput, true);
    }
  }

  if (dobInput) {
    dobInput.addEventListener('change', syncAgeWithDob);
    dobInput.addEventListener('input', syncAgeWithDob);
    // Initialize on load if DOB has value
    syncAgeWithDob();
  }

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
      // Allow HTML to block dates before start; custom check ensures strictly greater-than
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
    // Initialize on load
    setEndMinFromStart();
    validateEndAfterStart(true);
  }

  function toTitleCase(s) {
    return s.replace(/\S+/g, (w) => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase());
  }

  titleCaseSelectors.forEach(sel => {
    const el = form.querySelector(sel);
    if (!el) return;
    const handler = () => {
      const caret = el.selectionStart;
      const before = el.value;
      el.value = toTitleCase(el.value);
      // keep caret position best-effort
      try { el.setSelectionRange(caret, caret); } catch {}
      validateField(el);
    };
    el.addEventListener('input', handler);
    el.addEventListener('blur', handler);
    el.addEventListener('change', handler);
  });

  form.addEventListener('submit', function (e) {
    let firstInvalid = null;
    let allValid = true;
    fields.forEach(f => {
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\students\personal_create.blade.php ENDPATH**/ ?>