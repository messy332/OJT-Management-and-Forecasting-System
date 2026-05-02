<?php $__env->startSection('content'); ?>
<div class="py-6" x-data="{ showAddModal: false }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Navigation Tabs -->
    <div class="mb-2">
      <nav class="flex space-x-8" aria-label="Student Management Sections">
          <?php if(request()->routeIs('coordinator.*')): ?>
            
            <a href="<?php echo e(route('coordinator.students.personal.index')); ?>" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      <?php echo e(request()->routeIs('coordinator.students.personal.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'); ?>">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              Student Information
            </a>
            <a href="<?php echo e(route('coordinator.students.school.index')); ?>" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      <?php echo e(request()->routeIs('coordinator.students.school.*') ? 'bg-green-100 text-green-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'); ?>">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
              </svg>
              School Information
            </a>
            <a href="<?php echo e(route('coordinator.students.ojt.index')); ?>"
          <?php else: ?>
            
            <a href="<?php echo e(route('students.personal.index')); ?>" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      <?php echo e(request()->routeIs('students.personal.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'); ?>">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              Student Information
            </a>
            <a href="<?php echo e(route('students.school.index')); ?>" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                      <?php echo e(request()->routeIs('students.school.*') ? 'bg-green-100 text-green-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'); ?>">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
              </svg>
              School Information
            </a>
            <a href="<?php echo e(route('students.ojt.index')); ?>"
          <?php endif; ?> 
             class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors
                    <?php echo e(request()->routeIs('students.ojt.*') ? 'bg-purple-100 text-purple-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'); ?>">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
            </svg>
            OJT Information
          </a>
      </nav>
    </div>

    <!-- Search and Filters -->
    <div class="mb-4">
      <form method="GET" action="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.students.personal.index') : route('students.personal.index')); ?>" class="flex flex-wrap items-center gap-3">
        <div class="relative">
          <select name="gender" onchange="this.form.submit()"
                  style="-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none;"
                  class="min-w-[140px] pl-3 pr-8 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
            <option value="">All Gender</option>
            <?php $__currentLoopData = ($filterOptions['genders'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gender): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($gender); ?>" <?php echo e(request('gender') === $gender ? 'selected' : ''); ?>><?php echo e($gender); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <div class="relative">
          <select name="student_type" onchange="this.form.submit()"
                  style="-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none;"
                  class="min-w-[140px] pl-3 pr-8 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
            <option value="">All Types</option>
            <?php $__currentLoopData = ($filterOptions['student_types'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $studentType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($studentType); ?>" <?php echo e(request('student_type') === $studentType ? 'selected' : ''); ?>><?php echo e($studentType); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <div class="relative">
          <select name="ojt_status" onchange="this.form.submit()"
                  style="-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none;"
                  class="min-w-[140px] pl-3 pr-8 py-2.5 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
            <option value="">All OJT Status</option>
            <?php $__currentLoopData = ($filterOptions['ojt_statuses'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ojtStatus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($ojtStatus); ?>" <?php echo e(request('ojt_status') === $ojtStatus ? 'selected' : ''); ?>><?php echo e($ojtStatus); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <?php if(request()->hasAny(['q', 'gender', 'year_level', 'student_type', 'ojt_status'])): ?>
          <a href="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.students.personal.index') : route('students.personal.index')); ?>"
             class="inline-flex items-center gap-1 px-3 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            Clear
          </a>
        <?php endif; ?>
      </form>
    </div>

    <!-- Student Management Title -->
    <div class="mb-6">
      <div class="flex items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-900">Student Management</h2>
        <?php if(request()->routeIs('coordinator.*')): ?>
          <button @click="showAddModal = true" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
          </button>
        <?php elseif(!auth()->user()->isHteAdmin() && !auth()->user()->isSupervisor()): ?>
          <button @click="showAddModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
          </button>
        <?php endif; ?>
      </div>
    </div>


        <!-- Student Records Table -->
        <div class="overflow-x-auto border-t border-gray-300 pt-2">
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
              <?php $__empty_1 = true; $__currentLoopData = $people; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap"><?php echo e($p->student_id); ?></td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-blue-600 font-semibold text-sm"><?php echo e(substr($p->fname ?? 'N', 0, 1)); ?></span>
                      </div>
                      <div class="text-sm font-medium text-gray-900"><?php echo e($p->fname); ?> <?php echo e($p->lname); ?></div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap"><?php echo e($p->email); ?></td>
                  <td class="px-6 py-4 whitespace-nowrap"><?php echo e($p->contact_number); ?></td>
                  <td class="px-6 py-4"><?php echo e($p->address); ?></td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center space-x-2">
                      <a href="<?php echo e(route('students.dtr.print', $p->per_id)); ?>" class="text-green-600 hover:text-green-800" title="Print DTR" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                          <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zM6 9a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                        <span class="sr-only">Print DTR</span>
                      </a>

                      <a href="<?php echo e(route('reports.profile', $p->per_id)); ?>" class="text-blue-600 hover:text-blue-800" title="Generate Profile Report" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 00-2 2v8a2 2 0 002 2h1v-2H4V5h12v8h-1v2h1a2 2 0 002-2V5a2 2 0 00-2-2H4z"/><path d="M7 17a1 1 0 001 1h4a1 1 0 001-1v-3H7v3z"/></svg>
                        <span class="sr-only">Report</span>
                      </a>

                      <?php if(request()->routeIs('coordinator.*')): ?>
                        
                        <a href="<?php echo e(route('coordinator.students.personal.edit', $p->per_id)); ?>" class="text-yellow-600 hover:text-yellow-800" title="Edit">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                          <span class="sr-only">Edit</span>
                        </a>
                        <form id="delete-student-<?php echo e($p->per_id); ?>" action="<?php echo e(route('coordinator.students.personal.destroy', $p->per_id)); ?>" method="POST" class="inline">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="button" class="text-red-600 hover:text-red-800" title="Delete" onclick="openRecordDeleteModal('delete-student-<?php echo e($p->per_id); ?>', 'Delete this student? This will also remove related records linked to this profile.')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                            <span class="sr-only">Delete</span>
                          </button>
                        </form>
                      <?php else: ?>
                        
                        
                        <a href="<?php echo e(route('students.edit', $p->per_id)); ?>" class="text-yellow-600 hover:text-yellow-800" title="Edit">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                          <span class="sr-only">Edit</span>
                        </a>
                        <?php if(auth()->user()->isAdmin()): ?>
                          <form id="delete-student-<?php echo e($p->per_id); ?>" action="<?php echo e(route('students.destroy', $p->per_id)); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" class="text-red-600 hover:text-red-800" title="Delete" onclick="openRecordDeleteModal('delete-student-<?php echo e($p->per_id); ?>', 'Delete this student? This will also remove related records linked to this profile.')">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                              <span class="sr-only">Delete</span>
                            </button>
                          </form>
                        <?php endif; ?>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="6" class="px-6 py-4 text-center text-gray-500">No records found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
          <?php echo e($people->links()); ?>

        </div>
  </div>

  <!-- Add Student Modal -->
  <div x-show="showAddModal" 
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 z-50 overflow-y-auto" 
       style="display: none;">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <!-- Background overlay -->
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showAddModal = false"></div>

      <!-- Modal panel -->
      <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
        <form method="POST" action="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.students.store') : route('students.personal.store')); ?>" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <!-- Modal Header -->
          <div class="bg-white px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
              <h3 class="text-lg font-semibold text-gray-900">Add New Student</h3>
              <button type="button" @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- Modal Body -->
          <div class="bg-white px-6 py-4 max-h-[70vh] overflow-y-auto" x-data="{ 
            assignedOffice: '', 
            dobAge: { dob: '', age: '' },
            ojtDates: { startDate: '', endDate: '', requiredHours: 486 }
          }">
            <!-- Personal Information Section -->
            <div class="mb-6">
              <h4 class="text-md font-medium text-gray-900 mb-4">Personal Information</h4>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">ID No. <span class="text-red-500">*</span></label>
                  <input name="student_id" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         pattern="^\d{4}-\d{4}$" placeholder="XXXX-XXXX">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label>
                  <input name="fname" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="First Name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label>
                  <input name="lname" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Last Name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth <span class="text-red-500">*</span></label>
                  <input name="date_of_birth" type="date" required 
                         x-model="dobAge.dob"
                         @change="dobAge.age = calculateAge(dobAge.dob)"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Age <span class="text-red-500">*</span></label>
                  <input name="age" type="number" required min="18" max="65" readonly
                         x-model="dobAge.age"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Sex <span class="text-red-500">*</span></label>
                  <select name="gender" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Sex</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Address <span class="text-red-500">*</span></label>
                  <input name="address" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Street, Barangay, City, Province">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number <span class="text-red-500">*</span></label>
                  <input name="contact_number" type="text" required pattern="^09\d{9}$"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="09XXXXXXXXX">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                  <input name="email" type="email" required value="<?php echo e(old('email')); ?>"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php echo e($errors->has('email') ? 'border-red-500' : ''); ?>"
                         placeholder="xxxxx@gmail.com">
                  <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>


                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Person to Contact <span class="text-red-500">*</span></label>
                  <input name="person_contact" type="text" required
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Full Name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Person Contact Number <span class="text-red-500">*</span></label>
                  <input name="person_contact_number" type="text" required
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="09XXXXXXXXX">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
              </div>
            </div>

            <!-- School Information Section -->
            <div class="mb-6">
              <h4 class="text-md font-medium text-gray-900 mb-4">School Information</h4>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">School Name <span class="text-red-500">*</span></label>
                  <input name="school_name" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="School Name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Department <span class="text-red-500">*</span></label>
                  <input name="department" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Department Name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Course <span class="text-red-500">*</span></label>
                  <input name="course" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Course Name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Year Level <span class="text-red-500">*</span></label>
                  <input type="hidden" name="year_level" value="4th Year">
                  <select disabled 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed focus:outline-none">
                    <option value="4th Year" selected>4th Year</option>
                  </select>
                  <p class="mt-1 text-xs text-gray-500">Year level is fixed to 4th Year.</p>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-red-500">*</span></label>
                  <select name="semester" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Semester</option>
                    <option value="1st Sem">1st Sem</option>
                    <option value="2nd Sem">2nd Sem</option>
                  </select>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Section <span class="text-red-500">*</span></label>
                  <input name="section" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="A">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Student Type <span class="text-red-500">*</span></label>
                  <select name="student_type" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Type</option>
                    <option value="Regular">Regular</option>
                    <option value="Irregular">Irregular</option>
                  </select>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Academic Year <span class="text-red-500">*</span></label>
                  <input name="academic_year" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="XXXX-XXXX">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
              </div>
            </div>

            <!-- OJT Information Section -->
            <div class="mb-6">
              <h4 class="text-md font-medium text-gray-900 mb-4">OJT Information</h4>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Office <span class="text-red-500">*</span></label>
                  <?php if(request()->routeIs('coordinator.*')): ?>
                    
                    <input type="text" value="To be assigned by Admin" readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed focus:outline-none">
                    <input type="hidden" name="assigned_office" value="To be assigned by Admin">
                    <p class="mt-1 text-xs text-gray-500">
                      <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                      </svg>
                      Only Admin can assign offices to students
                    </p>
                  <?php else: ?>
                    
                    <select name="assigned_office" x-model="assignedOffice" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                      <option value="">Select Office</option>
                      <option value="IT Department">IT Department</option>
                      <option value="HR Department">HR Department</option>
                      <option value="Finance Department">Finance Department</option>
                      <option value="Marketing Department">Marketing Department</option>
                      <option value="Operations Department">Operations Department</option>
                      <option value="Other">Other</option>
                    </select>
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    <div x-show="assignedOffice === 'Other'" x-transition class="mt-2">
                      <input name="assigned_office_other" type="text" 
                             class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                      <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                    </div>
                  <?php endif; ?>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Memo Attachment <span class="text-red-500">*</span></label>
                  <input name="memo_attachment" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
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
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Skills Specialization <span class="text-red-500">*</span></label>
                  <input name="skills_specialization" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Skills/Specialization">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Required OJT Hours <span class="text-red-500">*</span></label>
                  <input name="required_ojt_hours" type="number" required min="0" value="486" readonly
                         x-model="ojtDates.requiredHours"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Hours Rendered <span class="text-red-500">*</span></label>
                  <input name="hours_rendered" type="number" min="0" value="0" required readonly
                         class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">OJT Start Date <span class="text-red-500">*</span></label>
                  <input name="ojt_start_date" type="date" required 
                         x-model="ojtDates.startDate"
                         @change="ojtDates.endDate = calculateOjtEndDate(ojtDates.startDate, ojtDates.requiredHours)"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">OJT End Date <span class="text-red-500">*</span></label>
                  <input name="ojt_end_date" type="date" required readonly
                         x-model="ojtDates.endDate"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">HTE <span class="text-red-500">*</span></label>
                  <input name="hte_name" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="HTE Name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Assign to HTE Admin <span class="text-gray-400 text-xs">(Optional)</span></label>
                  <?php
                    $hteAdmins = \App\Models\User::whereHas('role', function($q) {
                        $q->where('slug', 'hte_admin');
                    })->where('is_active', true)->orderBy('name')->get();
                    $officeHteAdminMap = \App\Models\Office::with('createdByHteAdmin')
                        ->get()
                        ->filter(fn ($office) => !empty($office->name) && !empty(optional($office->createdByHteAdmin)->name))
                        ->mapWithKeys(fn ($office) => [$office->name => $office->createdByHteAdmin->name]);
                    $selectedHteAdmin = old('hte_admin_fname');
                  ?>
                  <select name="hte_admin_fname" data-auto-hte-select
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="">Select HTE Admin</option>
                    <?php $__currentLoopData = $hteAdmins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hteAdmin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($hteAdmin->name); ?>" <?php echo e($selectedHteAdmin === $hteAdmin->name ? 'selected' : ''); ?>><?php echo e($hteAdmin->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <p class="mt-1 text-xs text-gray-500">Selecting an office above will automatically fill this field if that office is managed by an HTE Admin.</p>
                  <script type="application/json" data-office-hte-map><?php echo json_encode($officeHteAdminMap, 15, 512) ?></script>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Supervisor Name <span class="text-red-500">*</span></label>
                  <?php if(request()->routeIs('coordinator.*')): ?>
                    
                    <input name="supervisor_fname" type="text" required readonly
                           value="To be assigned by HTE"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                  <?php else: ?>
                    
                    <input name="supervisor_fname" type="text" required 
                           pattern="^[A-Za-z0-9\s\.\-\,]+$"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Full Name">
                  <?php endif; ?>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Coordinator Name <span class="text-red-500">*</span></label>
                  <?php if(request()->routeIs('coordinator.*')): ?>
                    
                    <input name="coordinator_fname" type="text" required readonly
                           value="<?php echo e(Auth::user()->name); ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                  <?php else: ?>
                    
                    <input name="coordinator_fname" type="text" required 
                           pattern="^[A-Za-z0-9\s\.\-\,]+$"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Full Name">
                  <?php endif; ?>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Coordinator Contact <span class="text-red-500">*</span></label>
                  <input name="coordinator_contact_number" type="text" required
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="09XXXXXXXXX">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">OJT Status <span class="text-red-500">*</span></label>
                  <select name="ojt_status" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="Pending" selected>Pending (Default)</option>
                    <option value="Ongoing">Ongoing</option>
                    <option value="Completed">Completed</option>
                  </select>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <button type="button" @click="showAddModal = false" 
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
              Cancel
            </button>
            <button type="submit" 
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
              Add Student
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// Auto-open modal if URL has #add-student hash OR if there are validation errors
document.addEventListener('DOMContentLoaded', function() {
    const hasErrors = <?php echo e($errors->any() ? 'true' : 'false'); ?>;
    const shouldOpenModal = window.location.hash === '#add-student' || hasErrors;
    
    if (shouldOpenModal) {
        // Trigger Alpine.js to show modal
        const element = document.querySelector('[x-data]');
        if (element && element._x_dataStack) {
            element._x_dataStack[0].showAddModal = true;
        }
        // Remove hash from URL
        if (window.location.hash === '#add-student') {
            history.replaceState(null, null, window.location.pathname + window.location.search);
        }
    }
});

function loadOfficeHteAdminMap(form) {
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

function syncAutoHteAdmin(form) {
    const officeSelect = form.querySelector('select[name="assigned_office"]');
    const customOfficeInput = form.querySelector('input[name="assigned_office_other"]');
    const hteSelect = form.querySelector('select[name="hte_admin_fname"][data-auto-hte-select]');

    if (!officeSelect || !hteSelect) {
        return;
    }

    const officeMap = loadOfficeHteAdminMap(form);
    const selectedOffice = officeSelect.value === 'Other'
        ? (customOfficeInput ? customOfficeInput.value.trim() : '')
        : officeSelect.value;
    const mappedHteAdmin = officeMap[selectedOffice];

    if (mappedHteAdmin) {
        hteSelect.value = mappedHteAdmin;
    }
}

// Age calculation function for Alpine.js
window.calculateAge = function(dateOfBirth) {
    if (!dateOfBirth) return '';
    
    const today = new Date();
    const birthDate = new Date(dateOfBirth);
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    return age;
}

// OJT End Date calculation function for Alpine.js
// Calculates end date based on required hours
// Attendance system: Morning (4 hours) + Afternoon (4 hours) = 8 hours per day
// Working days: Monday to Friday only (excludes Saturday and Sunday)
window.calculateOjtEndDate = function(startDate, requiredHours) {
    if (!startDate || !requiredHours) return '';
    
    const start = new Date(startDate);
    const hoursPerDay = 8; // 4 hours AM + 4 hours PM
    const daysNeeded = Math.ceil(requiredHours / hoursPerDay);
    
    // Calculate working days (Monday-Friday only, excluding weekends)
    let workingDays = 0;
    let currentDate = new Date(start);
    
    // Start counting from the start date
    while (workingDays < daysNeeded) {
        const dayOfWeek = currentDate.getDay();
        // Count only weekdays (1 = Monday to 5 = Friday)
        // Skip weekends (0 = Sunday, 6 = Saturday)
        if (dayOfWeek !== 0 && dayOfWeek !== 6) {
            workingDays++;
        }
        
        // Move to next day if we haven't reached the required days
        if (workingDays < daysNeeded) {
            currentDate.setDate(currentDate.getDate() + 1);
        }
    }
    
    // Format date as YYYY-MM-DD
    const year = currentDate.getFullYear();
    const month = String(currentDate.getMonth() + 1).padStart(2, '0');
    const day = String(currentDate.getDate()).padStart(2, '0');
    
    return `${year}-${month}-${day}`;
}

// Form validation with real-time feedback
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form[action*="students"]');
    
    forms.forEach(form => {
        const assignedOffice = form.querySelector('select[name="assigned_office"]');
        const customOffice = form.querySelector('input[name="assigned_office_other"]');

        if (assignedOffice) {
            assignedOffice.addEventListener('change', function() {
                syncAutoHteAdmin(form);
            });
        }

        if (customOffice) {
            customOffice.addEventListener('input', function() {
                syncAutoHteAdmin(form);
            });
        }

        syncAutoHteAdmin(form);

        // Real-time validation on input
        const inputs = form.querySelectorAll('input[type="text"], input[type="email"], input[type="number"]');
        
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                validateField(this);
            });
            
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
        
        // Form submit validation
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('input[required], select[required]');
            
            // Clear previous error messages
            form.querySelectorAll('.error-message').forEach(error => {
                error.classList.add('hidden');
                error.textContent = '';
            });
            
            // Clear error styling
            form.querySelectorAll('.border-red-500').forEach(field => {
                field.classList.remove('border-red-500');
            });
            
            requiredFields.forEach(field => {
                if (!validateField(field)) {
                    isValid = false;
                }
            });
            
            // Check if "Other" office is selected but no custom office provided
            const assignedOffice = form.querySelector('select[name="assigned_office"]');
            const customOffice = form.querySelector('input[name="assigned_office_other"]');
            if (assignedOffice && assignedOffice.value === 'Other' && (!customOffice || !customOffice.value.trim())) {
                const errorDiv = customOffice.parentNode.querySelector('.error-message');
                showFieldError(customOffice, errorDiv, 'Please specify the office name');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = form.querySelector('.border-red-500');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
            }
        });
    });
    
    // Helper function to check if each word is capitalized
    function isProperlyCapitalized(text) {
        if (!text) return true;
        const words = text.split(' ').filter(word => word.length > 0);
        return words.every(word => {
            // Check if first character is uppercase
            return word.charAt(0) === word.charAt(0).toUpperCase();
        });
    }
    
    // Helper function to capitalize each word
    function capitalizeWords(text) {
        return text.split(' ').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
        ).join(' ');
    }
    
    function validateField(field) {
        const value = field.value.trim();
        const errorDiv = field.parentNode.querySelector('.error-message');
        let isValid = true;
        let errorMessage = '';
        
        // Clear previous error
        field.classList.remove('border-red-500');
        if (errorDiv) {
            errorDiv.classList.add('hidden');
            errorDiv.textContent = '';
        }
        
        // Skip validation for readonly fields
        if (field.readOnly) return true;
        
        // Required field check
        if (field.required && !value) {
            errorMessage = getFieldLabel(field.name) + ' is required';
            isValid = false;
        }
        // ID No. validation - only numbers and hyphen
        else if (field.name === 'student_id') {
            if (!/^\d{4}-\d{4}$/.test(value)) {
                if (/[a-zA-Z]/.test(value)) {
                    errorMessage = 'Letters not allowed';
                } else {
                    errorMessage = 'Format must be XXXX-XXXX';
                }
                isValid = false;
            }
        }
        // First Name validation - no numbers, no special characters, must be capitalized
        else if (field.name === 'fname') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Last Name validation - no numbers, no special characters, must be capitalized
        else if (field.name === 'lname') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Contact Number validation - only numbers, no special characters
        else if (field.name === 'contact_number' || field.name === 'person_contact_number' || field.name === 'coordinator_contact_number') {
            if (/[a-zA-Z]/.test(value)) {
                errorMessage = 'Letters not allowed';
                isValid = false;
            } else if (value && !/^\d+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !/^09\d{9}$/.test(value)) {
                errorMessage = 'Must be 09XXXXXXXXX format';
                isValid = false;
            }
        }
        // Email validation
        else if (field.name === 'email') {
            if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                errorMessage = 'Invalid email format';
                isValid = false;
            }
        }
        // Person to Contact - capitalize each word, no numbers, no special characters
        else if (field.name === 'person_contact') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // School Name - capitalize each word, no numbers, no special characters
        else if (field.name === 'school_name') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Department - capitalize each word, no numbers, no special characters
        else if (field.name === 'department') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Course - capitalize each word, no numbers, no special characters
        else if (field.name === 'course') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Academic Year - only numbers and hyphen, no other special characters
        else if (field.name === 'academic_year') {
            if (/[a-zA-Z]/.test(value)) {
                errorMessage = 'Letters not allowed';
                isValid = false;
            } else if (value && !/^[\d-]+$/.test(value)) {
                errorMessage = 'Special characters not allowed (except hyphen)';
                isValid = false;
            } else if (value && !/^\d{4}-\d{4}$/.test(value)) {
                errorMessage = 'Format must be XXXX-XXXX';
                isValid = false;
            }
        }
        // Skills Specialization - capitalize each word, no numbers, no special characters
        else if (field.name === 'skills_specialization') {
            if (/\d/.test(value)) {
                errorMessage = 'Numbers not allowed';
                isValid = false;
            } else if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            } else if (value && !isProperlyCapitalized(value)) {
                errorMessage = 'Each word must be capitalized';
                field.value = capitalizeWords(value);
                isValid = false;
            }
        }
        // Company/Institution - allow letters, numbers, spaces, dots, dashes, commas
        else if (field.name === 'supervisor_fname') {
            if (value && !/^[a-zA-Z0-9\s\.\-\,]+$/.test(value)) {
                errorMessage = 'Special characters not allowed (except dot, dash, comma)';
                isValid = false;
            }
        }
        // Coordinator Name - allow letters, numbers, spaces, dots, dashes, commas (for admin only)
        else if (field.name === 'coordinator_fname' && !field.readOnly) {
            if (value && !/^[a-zA-Z0-9\s\.\-\,]+$/.test(value)) {
                errorMessage = 'Special characters not allowed (except dot, dash, comma)';
                isValid = false;
            }
        }
        // Address - allow letters, numbers, spaces, commas (for addresses like "123 Main St, City")
        else if (field.name === 'address') {
            if (value && !/^[a-zA-Z0-9\s,]+$/.test(value)) {
                errorMessage = 'Special characters not allowed (except comma)';
                isValid = false;
            }
        }
        // Section - allow letters and numbers only
        else if (field.name === 'section') {
            if (value && !/^[a-zA-Z0-9\s]+$/.test(value)) {
                errorMessage = 'Special characters not allowed';
                isValid = false;
            }
        }
        // Date of Birth validation - must be at least 18 years old
        else if (field.name === 'date_of_birth' && value) {
            const birthDate = new Date(value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            if (age < 18) {
                errorMessage = 'Must be at least 18 years old';
                isValid = false;
            } else if (age > 65) {
                errorMessage = 'Age cannot exceed 65 years';
                isValid = false;
            }
        }
        // Age validation
        else if (field.name === 'age' && value) {
            if (value < 18 || value > 65) {
                errorMessage = 'Age must be between 18 and 65';
                isValid = false;
            }
        }
        
        if (!isValid) {
            showFieldError(field, errorDiv, errorMessage);
        }
        
        return isValid;
    }
    
    function showFieldError(field, errorDiv, message) {
        field.classList.add('border-red-500');
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
        }
    }
    
    function getFieldLabel(fieldName) {
        const labels = {
            'student_id': 'ID No.',
            'fname': 'First Name',
            'lname': 'Last Name',
            'age': 'Age',
            'date_of_birth': 'Date of Birth',
            'gender': 'Sex',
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
            'skills_specialization': 'Skills Specialization',
            'required_ojt_hours': 'Required OJT Hours',
            'hours_rendered': 'Hours Rendered',
            'ojt_start_date': 'OJT Start Date',
            'ojt_end_date': 'OJT End Date',
            'hte_name': 'HTE',
            'supervisor_fname': 'Supervisor Name',
            'coordinator_fname': 'Coordinator Name',
            'coordinator_contact_number': 'Coordinator Contact',
            'ojt_status': 'OJT Status'
        };
        return labels[fieldName] || fieldName;
    }
});
</script>

<?php echo $__env->make('students.partials.record-feedback-modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/students/personal.blade.php ENDPATH**/ ?>