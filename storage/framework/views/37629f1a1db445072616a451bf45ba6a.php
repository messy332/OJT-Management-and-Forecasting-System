<?php $__env->startSection('content'); ?>
<div class="py-6" x-data="{ showAddModal: false }">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 rounded-lg shadow-lg mb-6">
      <div class="px-6 py-6">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold text-white mb-2">Student Management</h1>
            <p class="text-blue-100">Comprehensive student information and OJT tracking system</p>
          </div>
          <div class="hidden md:block">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
              <div class="text-white text-sm">Total Students</div>
              <div class="text-white text-2xl font-bold"><?php echo e($people->total()); ?></div>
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

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
      <!-- Total Students -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Total Students</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($statistics['total']); ?></p>
          </div>
        </div>
      </div>

      <!-- Complete Profile -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Complete Profiles</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($statistics['completeProfiles']); ?></p>
          </div>
        </div>
      </div>

      <!-- Pending OJT -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Pending OJT</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($statistics['pendingOJT']); ?></p>
          </div>
        </div>
      </div>

      <!-- Ongoing OJT -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Ongoing OJT</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($statistics['ongoingOJT']); ?></p>
          </div>
        </div>
      </div>

      <!-- Completed OJT -->
      <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
              </svg>
            </div>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Completed OJT</p>
            <p class="text-2xl font-bold text-gray-900"><?php echo e($statistics['completedOJT']); ?></p>
          </div>
        </div>
      </div>
    </div>
    <!-
- Main Content -->
    <div class="bg-white rounded-lg shadow-md">
      <!-- Toolbar Section -->
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
          <!-- Title -->
          <div class="flex items-center">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-semibold text-gray-900">Student Information</h2>
              <p class="text-sm text-gray-500">Manage personal details and contact information</p>
            </div>
          </div>
          
          <!-- Actions -->
          <div class="flex flex-col md:flex-row items-center gap-3">
            <form method="GET" class="w-full md:w-auto flex items-center gap-2">
              <div class="relative flex-grow">
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search ID, name, email..." 
                       class="w-full md:w-64 pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </div>
              <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                Search
              </button>
              <?php if(request('q')): ?>
                <a href="<?php echo e(url()->current()); ?>" class="px-4 py-2.5 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300 transition-colors">
                  Clear
                </a>
              <?php endif; ?>
            </form>
            <?php if(request()->routeIs('coordinator.*')): ?>
              
              <button @click="showAddModal = true" class="w-full md:w-auto px-5 py-2.5 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Student
              </button>
            <?php else: ?>
              
              <button @click="showAddModal = true" class="w-full md:w-auto px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Student
              </button>
            <?php endif; ?>
          </div>
        </div>
      </div>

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

        <!-- Student Records Table -->
        <div class="overflow-x-auto">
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
                        
                        <a href="<?php echo e(route('coordinator.students.edit', $p->per_id)); ?>" class="text-yellow-600 hover:text-yellow-800" title="Edit">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                          <span class="sr-only">Edit</span>
                        </a>
                        <form action="<?php echo e(route('coordinator.students.destroy', $p->per_id)); ?>" method="POST" class="inline">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="submit" class="text-red-600 hover:text-red-800" title="Delete" onclick="return confirm('Delete this student? This will remove related records due to cascading FKs.')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                            <span class="sr-only">Delete</span>
                          </button>
                        </form>
                      <?php else: ?>
                        
                        <a href="<?php echo e(route('students.edit', $p->per_id)); ?>" class="text-yellow-600 hover:text-yellow-800" title="Edit">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/><path d="M15 7l-2-2"/></svg>
                          <span class="sr-only">Edit</span>
                        </a>
                        <form action="<?php echo e(route('students.destroy', $p->per_id)); ?>" method="POST" class="inline">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>
                          <button type="submit" class="text-red-600 hover:text-red-800" title="Delete" onclick="return confirm('Delete this student? This will remove related records due to cascading FKs.')">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                            <span class="sr-only">Delete</span>
                          </button>
                        </form>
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
        <form method="POST" action="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.students.store') : route('students.personal.store')); ?>">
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
          <div class="bg-white px-6 py-4 max-h-96 overflow-y-auto" x-data="{ assignedOffice: '', dobAge: { dob: '', age: '' } }">
            <!-- Personal Information Section -->
            <div class="mb-6">
              <h4 class="text-md font-medium text-gray-900 mb-4">Personal Information</h4>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Student ID <span class="text-red-500">*</span></label>
                  <input name="student_id" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="2024-0001" pattern="^\d{4}-\d{4}$">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">First Name <span class="text-red-500">*</span></label>
                  <input name="fname" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Enter first name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Last Name <span class="text-red-500">*</span></label>
                  <input name="lname" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Enter last name">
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
                  <input name="age" type="number" required min="16" max="65" readonly
                         x-model="dobAge.age"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed"
                         placeholder="Calculated from DOB">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label>
                  <select name="gender" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                  </select>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Address <span class="text-red-500">*</span></label>
                  <input name="address" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Enter complete address">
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
                  <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                  <input name="email" type="email" 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="example@email.com">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>


                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Person to Contact</label>
                  <input name="person_contact" type="text" 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Emergency contact name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Person Contact Number</label>
                  <input name="person_contact_number" type="text" 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Emergency contact number">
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
                         placeholder="Enter school name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Department <span class="text-red-500">*</span></label>
                  <input name="department" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Enter department">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Course <span class="text-red-500">*</span></label>
                  <input name="course" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Enter course">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Year Level <span class="text-red-500">*</span></label>
                  <select name="year_level" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select Year Level</option>
                    <option value="4th Year">4th Year</option>
                  </select>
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
                         placeholder="e.g., A, B, C">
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
                         placeholder="e.g., 2024-2025">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
              </div>
            </div>

            <!-- OJT Information Section -->
            <div class="mb-6">
              <h4 class="text-md font-medium text-gray-900 mb-4">OJT Information</h4>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Assigned Office <span class="text-red-500">*</span></label>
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
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Please specify the office">
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Skills Specialization <span class="text-red-500">*</span></label>
                  <input name="skills_specialization" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Enter skills/specialization">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Required OJT Hours <span class="text-red-500">*</span></label>
                  <input name="required_ojt_hours" type="number" required min="0" value="486"
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="486 hours (standard)">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Hours Rendered <span class="text-red-500">*</span></label>
                  <input name="hours_rendered" type="number" min="0" value="0" required
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="0">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">OJT Start Date <span class="text-red-500">*</span></label>
                  <input name="ojt_start_date" type="date" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">OJT End Date <span class="text-red-500">*</span></label>
                  <input name="ojt_end_date" type="date" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Supervisor Name <span class="text-red-500">*</span></label>
                  <input name="supervisor_fname" type="text" required 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Enter supervisor name">
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Coordinator Name <span class="text-red-500">*</span></label>
                  <?php if(request()->routeIs('coordinator.*')): ?>
                    
                    <input name="coordinator_fname" type="text" required readonly
                           value="<?php echo e(Auth::user()->name); ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                           placeholder="Coordinator name (auto-filled)">
                  <?php else: ?>
                    
                    <input name="coordinator_fname" type="text" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Enter coordinator name">
                  <?php endif; ?>
                  <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Coordinator Contact</label>
                  <input name="coordinator_contact_number" type="text" 
                         class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Coordinator contact number">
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
// Auto-open modal if URL has #add-student hash
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.hash === '#add-student') {
        // Trigger Alpine.js to show modal
        const element = document.querySelector('[x-data]');
        if (element && element._x_dataStack) {
            element._x_dataStack[0].showAddModal = true;
        }
        // Remove hash from URL
        history.replaceState(null, null, window.location.pathname + window.location.search);
    }
});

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

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action*="students.personal.store"]');
    if (!form) return;
    
    // Add validation on form submit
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
            const value = field.value.trim();
            const errorDiv = field.parentNode.querySelector('.error-message');
            
            if (!value) {
                showFieldError(field, errorDiv, getFieldLabel(field.name) + ' is required');
                isValid = false;
            } else {
                // Additional validation
                if (field.name === 'student_id' && !/^\d{4}-\d{4}$/.test(value)) {
                    showFieldError(field, errorDiv, 'Student ID must be in format YYYY-XXXX');
                    isValid = false;
                } else if (field.name === 'contact_number' && !/^09\d{9}$/.test(value)) {
                    showFieldError(field, errorDiv, 'Contact number must start with 09 and have 11 digits');
                    isValid = false;
                } else if (field.name === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                    showFieldError(field, errorDiv, 'Please enter a valid email address');
                    isValid = false;
                } else if (field.name === 'age' && (value < 16 || value > 65)) {
                    showFieldError(field, errorDiv, 'Age must be between 16 and 65');
                    isValid = false;
                }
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
    
    function showFieldError(field, errorDiv, message) {
        field.classList.add('border-red-500');
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
        }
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
            'supervisor_fname': 'Supervisor Name',
            'coordinator_fname': 'Coordinator Name',
            'ojt_status': 'OJT Status'
        };
        return labels[fieldName] || fieldName;
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/students/personal.blade.php ENDPATH**/ ?>