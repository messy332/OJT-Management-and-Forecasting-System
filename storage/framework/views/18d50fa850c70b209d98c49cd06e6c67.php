<?php $__env->startSection('content'); ?>
<div class="py-6">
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
      <form method="GET" action="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.students.ojt.index') : route('students.ojt.index')); ?>" class="flex flex-wrap items-center gap-3">
        <div class="relative">
          <select name="office" onchange="this.form.submit()" class="appearance-none min-w-[150px] px-3 py-2.5 pr-8 border border-gray-300 rounded-lg bg-white text-sm">
            <option value="">All Offices</option>
            <?php $__currentLoopData = ($filterOptions['offices'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($office); ?>" <?php echo e(request('office') === $office ? 'selected' : ''); ?>><?php echo e($office); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <div class="relative">
          <select name="status" onchange="this.form.submit()" class="appearance-none min-w-[140px] px-3 py-2.5 pr-8 border border-gray-300 rounded-lg bg-white text-sm">
            <option value="">All Status</option>
            <?php $__currentLoopData = ($filterOptions['statuses'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($status); ?>" <?php echo e(request('status') === $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <div class="relative">
          <select name="supervisor" onchange="this.form.submit()" class="appearance-none min-w-[160px] px-3 py-2.5 pr-8 border border-gray-300 rounded-lg bg-white text-sm">
            <option value="">All Supervisor</option>
            <?php $__currentLoopData = ($filterOptions['supervisors'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supervisor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($supervisor); ?>" <?php echo e(request('supervisor') === $supervisor ? 'selected' : ''); ?>><?php echo e($supervisor); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <div class="relative">
          <select name="hte_admin" onchange="this.form.submit()" class="appearance-none min-w-[160px] px-3 py-2.5 pr-8 border border-gray-300 rounded-lg bg-white text-sm">
            <option value="">All HTE Admin</option>
            <?php $__currentLoopData = ($filterOptions['hte_admins'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hteAdmin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($hteAdmin); ?>" <?php echo e(request('hte_admin') === $hteAdmin ? 'selected' : ''); ?>><?php echo e($hteAdmin); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </div>
        </div>
        <?php if(request()->hasAny(['office', 'status', 'supervisor', 'hte_admin'])): ?>
          <a href="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.students.ojt.index') : route('students.ojt.index')); ?>" class="px-3 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Clear</a>
        <?php endif; ?>
      </form>
    </div>

    <!-- Student Management Title -->
    <div class="mb-6">
      <div class="flex items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-900">Student Management</h2>
        <?php if(request()->routeIs('coordinator.*')): ?>
          <a href="<?php echo e(route('coordinator.students.personal.index')); ?>#add-student" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
          </a>
        <?php elseif(auth()->user()->role->name !== 'HTE Admin'): ?>
          <a href="<?php echo e(route('students.personal.index')); ?>#add-student" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
          </a>
        <?php endif; ?>
      </div>
    </div>


        <!-- OJT Table -->
        <div class="overflow-x-auto border-t border-gray-300 pt-2">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Office</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Progress</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php $__empty_1 = true; $__currentLoopData = $ojts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                  $pi = $o->schoolInformation->personalInformation ?? null;
                  $progress = $o->required_ojt_hours > 0 ? round(($o->hours_rendered / $o->required_ojt_hours) * 100, 1) : 0;
                  // Auto-detect status based on dates
                  $autoStatus = $o->auto_ojt_status;
                  $displayStatus = $autoStatus; // Use auto-detected status
                ?>
                <tr class="hover:bg-gray-50 transition-colors">
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-purple-600 font-semibold text-sm"><?php echo e(substr($pi?->fname ?? 'N', 0, 1)); ?></span>
                      </div>
                      <div>
                        <div class="text-sm font-medium text-gray-900"><?php echo e($pi?->fname); ?> <?php echo e($pi?->lname); ?></div>
                        <div class="text-sm text-gray-500"><?php echo e($pi?->student_id ?? 'No ID'); ?></div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900"><?php echo e($o->assigned_office); ?></div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-xs font-medium rounded-full px-2.5 py-0.5
                      <?php if($displayStatus == 'Ongoing'): ?> bg-blue-100 text-blue-800
                      <?php elseif($displayStatus == 'Pending'): ?> bg-yellow-100 text-yellow-800
                      <?php elseif($displayStatus == 'Completed'): ?> bg-green-100 text-green-800
                      <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                      <?php echo e($displayStatus); ?>

                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900"><?php echo e($o->hours_rendered); ?>h / <?php echo e($o->required_ojt_hours); ?>h</div>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                      <div class="bg-purple-600 h-2 rounded-full" style="width: <?php echo e(min($progress, 100)); ?>%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1"><?php echo e($progress); ?>% complete</div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900"><?php echo e($o->ojt_start_date); ?></div>
                    <div class="text-sm text-gray-500">to <?php echo e($o->ojt_end_date ?: 'TBD'); ?></div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <?php if($pi): ?>
                      <div class="flex items-center gap-2">
                        <?php
                          $hasTasks = \App\Models\Task::where('student_id', $pi->student_id)->exists();
                          if (request()->routeIs('coordinator.*')) {
                              $taskRoute = route('coordinator.tasks.student', $pi->student_id);
                              $taskTitle = 'View Tasks';
                          } elseif (auth()->user()->isHteAdmin()) {
                              $taskRoute = route('hte.tasks.view', $pi->student_id);
                              $taskTitle = 'View Tasks';
                          } else {
                              $taskRoute = $hasTasks
                                ? route('admin.tasks.view', $pi->student_id)
                                : route('admin.tasks.add', $pi->student_id);
                              $taskTitle = $hasTasks ? 'View Tasks' : 'Add Task';
                          }
                        ?>
                        
                        <!-- Manage Tasks Button -->
                        <a href="<?php echo e($taskRoute); ?>" 
                           class="text-indigo-600 hover:text-indigo-800 transition-colors" 
                           title="<?php echo e($taskTitle); ?>">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                          </svg>
                          <span class="sr-only"><?php echo e($taskTitle); ?></span>
                        </a>
                        
                        <!-- OJT Report Button -->
                        <a href="<?php echo e(route('reports.ojt', $pi->per_id)); ?>" 
                           class="text-blue-600 hover:text-blue-800 transition-colors" 
                           title="OJT Report" 
                           target="_blank">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M4 3a2 2 0 00-2 2v8a2 2 0 002 2h1v-2H4V5h12v8h-1v2h1a2 2 0 002-2V5a2 2 0 00-2-2H4z"/>
                            <path d="M7 17a1 1 0 001 1h4a1 1 0 001-1v-3H7v3z"/>
                          </svg>
                          <span class="sr-only">Report</span>
                        </a>
                        
                        <!-- Edit Button -->
                        <?php if(request()->routeIs('coordinator.*')): ?>
                          <a href="<?php echo e(route('coordinator.students.edit', $o->ojt_id)); ?>?focus=ojt" 
                             class="text-yellow-600 hover:text-yellow-800 transition-colors" 
                             title="Edit (OJT Section)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                              <path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/>
                              <path d="M15 7l-2-2"/>
                            </svg>
                            <span class="sr-only">Edit</span>
                          </a>
                          
                          <!-- Delete Button -->
                          <form id="delete-ojt-student-<?php echo e($pi->per_id); ?>" action="<?php echo e(route('coordinator.students.destroy', $o->ojt_id)); ?>" 
                                method="POST" 
                                class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" 
                                    class="text-red-600 hover:text-red-800 transition-colors" 
                                    title="Delete"
                                    onclick="openRecordDeleteModal('delete-ojt-student-<?php echo e($pi->per_id); ?>', 'Delete this student? This will also remove related school and OJT records.')">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/>
                              </svg>
                              <span class="sr-only">Delete</span>
                            </button>
                          </form>
                        <?php else: ?>
                          <a href="<?php echo e(route('students.edit', $pi->per_id)); ?>?focus=ojt" 
                             class="text-yellow-600 hover:text-yellow-800 transition-colors" 
                             title="Edit (OJT Section)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                              <path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/>
                              <path d="M15 7l-2-2"/>
                            </svg>
                            <span class="sr-only">Edit</span>
                          </a>
                          <?php if(auth()->user()->isAdmin()): ?>
                            <form id="delete-ojt-record-<?php echo e($o->ojt_id); ?>" action="<?php echo e(route('students.ojt.destroy', $o->ojt_id)); ?>" 
                                  method="POST" 
                                  class="inline">
                              <?php echo csrf_field(); ?>
                              <?php echo method_field('DELETE'); ?>
                              <button type="button" 
                                      class="text-red-600 hover:text-red-800 transition-colors" 
                                      title="Delete"
                                      onclick="openRecordDeleteModal('delete-ojt-record-<?php echo e($o->ojt_id); ?>', 'Delete this OJT record? This action cannot be undone.')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                  <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/>
                                </svg>
                                <span class="sr-only">Delete</span>
                              </button>
                            </form>
                          <?php endif; ?>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="6" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                      <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                      </svg>
                      <h3 class="text-lg font-medium text-gray-900 mb-2">No OJT records found</h3>
                      <p class="text-gray-500">No internship records available.</p>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
          <?php echo e($ojts->links()); ?>

        </div>
      </div>
    </div>
  </div>
</div>
<?php echo $__env->make('students.partials.record-feedback-modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Function to update OJT status
function updateOJTStatus(ojtId, newStatus) {
    if (!newStatus) return;
    
    // Show loading state
    const selectElement = event.target;
    const originalValue = selectElement.value;
    selectElement.disabled = true;
    
    console.log('Updating OJT Status:', { ojtId, newStatus, originalValue });
    
    fetch(`/students/ojt/${ojtId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            status: newStatus
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data.success) {
            // Update the select styling based on new status
            selectElement.className = selectElement.className.replace(
                /bg-(blue|yellow|green|gray)-100 text-(blue|yellow|green|gray)-800/g, 
                ''
            );
            
            let newClasses = '';
            switch(newStatus) {
                case 'Ongoing':
                    newClasses = 'bg-blue-100 text-blue-800';
                    break;
                case 'Pending':
                    newClasses = 'bg-yellow-100 text-yellow-800';
                    break;
                case 'Completed':
                    newClasses = 'bg-green-100 text-green-800';
                    break;
                default:
                    newClasses = 'bg-gray-100 text-gray-800';
            }
            
            selectElement.className += ' ' + newClasses;
            
            // Show success message
            showNotification('OJT status updated successfully!', 'success');
        } else {
            // Revert to original value on error
            selectElement.value = originalValue;
            showNotification('Error updating OJT status: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error details:', error);
        selectElement.value = originalValue;
        showNotification('Error updating OJT status: ' + error.message, 'error');
    })
    .finally(() => {
        selectElement.disabled = false;
    });
}

// Function to show notifications
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-md text-white ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} shadow-lg transition-opacity duration-300`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/students/ojt.blade.php ENDPATH**/ ?>