<?php $__env->startSection('content'); ?>
<div class="py-6">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-purple-900 to-purple-700 rounded-lg shadow-lg mb-6">
      <div class="px-6 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold text-white mb-2">Student Management</h1>
            <p class="text-purple-100">Comprehensive student information and OJT tracking system</p>
          </div>
          <div class="hidden md:block">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
              <div class="text-white text-sm">Total Students</div>
              <div class="text-white text-2xl font-bold"><?php echo e($totalStudents); ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="bg-white rounded-lg shadow-md mb-6">
      <div class="px-6 py-4">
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
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-lg shadow-md">
      <!-- Toolbar Section -->
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
          <!-- Title -->
          <div class="flex items-center">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-semibold text-gray-900">OJT Information</h2>
              <p class="text-sm text-gray-500">Track internship programs and student progress</p>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex flex-col md:flex-row items-center gap-3">
            <form method="GET" class="w-full md:w-auto flex items-center gap-2">
              <div class="relative flex-grow">
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search OJT records..."
                       class="w-full md:w-64 pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent" />
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </div>
              <button type="submit" class="px-5 py-2.5 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors">
                Search
              </button>
              <?php if(request('q')): ?>
                <a href="<?php echo e(url()->current()); ?>" class="px-4 py-2.5 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition-colors">
                  Clear
                </a>
              <?php endif; ?>
            </form>
            <?php if(request()->routeIs('coordinator.*')): ?>
              <a href="<?php echo e(route('coordinator.students.personal.index')); ?>#add-student" class="w-full md:w-auto px-5 py-2.5 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Student
              </a>
            <?php else: ?>
              <a href="<?php echo e(route('students.personal.index')); ?>#add-student" class="w-full md:w-auto px-5 py-2.5 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Student
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="p-6">

      <div class="p-6">
        <?php if(session('status')): ?>
          <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span class="text-green-700 font-medium"><?php echo e(session('status')); ?></span>
            </div>
          </div>
        <?php endif; ?>

        <!-- OJT Table -->
        <div class="overflow-x-auto">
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
                      <?php if($o->ojt_status == 'Ongoing'): ?> bg-blue-100 text-blue-800
                      <?php elseif($o->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
                      <?php elseif($o->ojt_status == 'Completed'): ?> bg-green-100 text-green-800
                      <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                      <?php echo e($o->ojt_status); ?>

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
                          // Check if student has tasks
                          $hasTasks = \App\Models\Task::where('student_id', $pi->student_id)->exists();
                          $taskRoute = $hasTasks 
                            ? route('admin.tasks.view', $pi->student_id) 
                            : route('admin.tasks.add', $pi->student_id);
                          
                          // Check if student has evaluation
                          $evaluation = \App\Models\Evaluation::where('student_id', $pi->student_id)->first();
                          $hasEvaluation = $evaluation !== null;
                          $evaluationRoute = $hasEvaluation 
                            ? route('evaluations.edit', $evaluation->id) 
                            : route('admin.student.evaluation.create', $pi->student_id);
                          $evaluationTitle = $hasEvaluation ? 'Edit Evaluation' : 'Create Evaluation';
                          $evaluationIcon = $hasEvaluation ? 'edit' : 'add';
                        ?>
                        
                        <!-- Manage Tasks Button -->
                        <a href="<?php echo e($taskRoute); ?>" 
                           class="text-indigo-600 hover:text-indigo-800 transition-colors" 
                           title="<?php echo e($hasTasks ? 'View Tasks' : 'Add Task'); ?>">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                          </svg>
                          <span class="sr-only"><?php echo e($hasTasks ? 'View Tasks' : 'Add Task'); ?></span>
                        </a>
                        
                        <!-- Manage Evaluation Button -->
                        <a href="<?php echo e($evaluationRoute); ?>" 
                           class="<?php echo e($hasEvaluation ? 'text-blue-600 hover:text-blue-800' : 'text-green-600 hover:text-green-800'); ?> transition-colors" 
                           title="<?php echo e($evaluationTitle); ?>">
                          <?php if($hasEvaluation): ?>
                            <!-- Edit Icon (Pencil) -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                              <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                          <?php else: ?>
                            <!-- Add Icon (Clipboard with Plus) -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                              <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                              <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                          <?php endif; ?>
                          <span class="sr-only"><?php echo e($evaluationTitle); ?></span>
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
                          <a href="<?php echo e(route('coordinator.students.edit', $pi->per_id)); ?>?focus=ojt" 
                             class="text-yellow-600 hover:text-yellow-800 transition-colors" 
                             title="Edit (OJT Section)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                              <path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/>
                              <path d="M15 7l-2-2"/>
                            </svg>
                            <span class="sr-only">Edit</span>
                          </a>
                          
                          <!-- Delete Button -->
                          <form action="<?php echo e(route('coordinator.students.destroy', $pi->per_id)); ?>" 
                                method="POST" 
                                class="inline" 
                                onsubmit="return confirm('Delete this student? This will remove related records.')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-800 transition-colors" 
                                    title="Delete">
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
                          
                          <!-- Delete Button -->
                          <form action="<?php echo e(route('students.destroy', $pi->per_id)); ?>" 
                                method="POST" 
                                class="inline" 
                                onsubmit="return confirm('Delete this student? This will remove related records.')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-800 transition-colors" 
                                    title="Delete">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/>
                              </svg>
                              <span class="sr-only">Delete</span>
                            </button>
                          </form>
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


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/students/ojt.blade.php ENDPATH**/ ?>