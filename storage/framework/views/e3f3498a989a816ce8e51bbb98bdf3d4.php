<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                <?php if(request()->routeIs('coordinator.*')): ?>
                    <svg class="w-8 h-8 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Student Evaluations (View Only)
                <?php else: ?>
                    <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Student Evaluations
                <?php endif; ?>
            </h1>
            <?php if(request()->routeIs('coordinator.*')): ?>
                <p class="text-gray-600 mt-1">Monitor student evaluations created by supervisors (View Only)</p>
            <?php else: ?>
                <p class="text-gray-600 mt-1">Comprehensive evaluation management for all students</p>
            <?php endif; ?>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="<?php echo e(route('admin.overview')); ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Overview
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1">Total Students</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($students->total()); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-yellow-600 uppercase tracking-wide mb-1">Pending Evaluation</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($students->where('ojt_status', 'Pending')->count()); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-indigo-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wide mb-1">Ongoing</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($students->where('ojt_status', 'Ongoing')->count()); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-green-600 uppercase tracking-wide mb-1">Completed</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($students->where('ojt_status', 'Completed')->count()); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-green-600 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                Filter Students for Evaluation
            </h3>
        </div>
        <div class="p-6">
            <form method="GET" action="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.evaluations') : route('admin.evaluations')); ?>" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                           id="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Student name, supervisor, or office...">
                </div>
                <div>
                    <label for="supervisor" class="block text-sm font-medium text-gray-700 mb-2">Supervisor</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" id="supervisor" name="supervisor">
                        <option value="">All Supervisors</option>
                        <?php $__currentLoopData = $supervisors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supervisor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($supervisor); ?>" <?php echo e(request('supervisor') == $supervisor ? 'selected' : ''); ?>>
                                <?php echo e($supervisor); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="office" class="block text-sm font-medium text-gray-700 mb-2">Office</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" id="office" name="office">
                        <option value="">All Offices</option>
                        <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>>
                                <?php echo e($office); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" id="status" name="status">
                        <option value="">All Statuses</option>
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>>
                                <?php echo e($status); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Filter
                    </button>
                    <a href="<?php echo e(request()->routeIs('coordinator.*') ? route('coordinator.evaluations') : route('admin.evaluations')); ?>" class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Students Evaluation Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Students for Evaluation (<?php echo e($students->total()); ?> total)</h3>
            <div class="relative">
                <button type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500" onclick="toggleExportMenu()">
                    Export Options
                    <svg class="ml-2 -mr-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="exportMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10">
                    <div class="py-1">
                        <a href="#" onclick="exportEvaluations('excel')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export to Excel</a>
                        <a href="#" onclick="exportEvaluations('pdf')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export to PDF</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supervisor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OJT Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($student->schoolInformation && $student->schoolInformation->personalInformation): ?>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo e($student->schoolInformation->personalInformation->fname); ?> 
                                                <?php echo e($student->schoolInformation->personalInformation->lname); ?>

                                            </div>
                                            <div class="text-sm text-gray-500"><?php echo e($student->student_id); ?></div>
                                            <?php if($student->schoolInformation->course): ?>
                                                <div class="text-sm text-blue-600"><?php echo e($student->schoolInformation->course); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-sm text-gray-500">Student information not found</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e($student->supervisor_fname ?? 'Not Assigned'); ?></div>
                                    <?php if($student->coordinator_fname): ?>
                                        <div class="text-sm text-gray-500">Coord: <?php echo e($student->coordinator_fname); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($student->assigned_office ?? 'Not Assigned'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        <?php echo e($student->ojt_status == 'Completed' ? 'bg-green-100 text-green-800' : 
                                           ($student->ojt_status == 'Ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); ?>">
                                        <?php echo e($student->ojt_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                        $progress = $student->required_ojt_hours > 0 ? 
                                            ($student->hours_rendered / $student->required_ojt_hours) * 100 : 0;
                                    ?>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                        <div class="h-2 rounded-full <?php echo e($progress >= 100 ? 'bg-green-600' : ($progress >= 75 ? 'bg-blue-600' : ($progress >= 50 ? 'bg-yellow-600' : 'bg-red-600'))); ?>" 
                                             style="width: <?php echo e(min($progress, 100)); ?>%"></div>
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        <?php echo e(number_format($progress, 1)); ?>% - <?php echo e($student->hours_rendered ?? 0); ?> / <?php echo e($student->required_ojt_hours ?? 480); ?> hours
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                        // Calculate performance based on tasks completion, attendance, etc.
                                        $performance = 'Not Evaluated';
                                        $badgeClass = 'bg-gray-100 text-gray-800';
                                        
                                        // This would be calculated based on actual evaluation data
                                        if($student->ojt_status == 'Completed') {
                                            $performance = 'Excellent';
                                            $badgeClass = 'bg-green-100 text-green-800';
                                        } elseif($student->ojt_status == 'Ongoing') {
                                            $performance = 'In Progress';
                                            $badgeClass = 'bg-blue-100 text-blue-800';
                                        }
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($badgeClass); ?>"><?php echo e($performance); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <?php if(request()->routeIs('coordinator.*')): ?>
                                        
                                        <div class="flex space-x-2">
                                            <a href="<?php echo e(route('coordinator.evaluations.view', $student->student_id)); ?>" 
                                               class="text-purple-600 hover:text-purple-900" title="View Evaluation (Read Only)">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            <span class="text-purple-600 text-xs font-medium">View Only</span>
                                        </div>
                                    <?php else: ?>
                                        
                                        <div class="flex space-x-2">
                                            <a href="<?php echo e(route('admin.student.evaluation.view', $student->student_id)); ?>" 
                                               class="text-blue-600 hover:text-blue-900" title="View Evaluation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                            <a href="<?php echo e(route('admin.student.evaluation.create', $student->student_id)); ?>" 
                                               class="text-green-600 hover:text-green-900" title="Create Evaluation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                            </a>
                                            <a href="<?php echo e(route('admin.student.evaluation.edit', $student->student_id)); ?>" 
                                               class="text-yellow-600 hover:text-yellow-900" title="Edit Evaluation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                            <button type="button" 
                                                    onclick="openDeleteModal('<?php echo e($student->student_id); ?>', '<?php echo e($student->schoolInformation->personalInformation->fname ?? ''); ?> <?php echo e($student->schoolInformation->personalInformation->lname ?? ''); ?>')"
                                                    class="text-red-600 hover:text-red-900" 
                                                    title="Delete Evaluation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        <p class="text-sm">No students found matching your criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($students->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <?php echo e($students->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-8 border w-full max-w-md shadow-lg rounded-lg bg-white">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-900">Confirm Delete</h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeDeleteModal()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="mb-6">
            <p class="text-gray-700 mb-4">Are you sure you want to delete the evaluation for <span id="deleteStudentName" class="font-semibold"></span>?</p>
            <p class="text-red-600 font-medium">This action cannot be undone.</p>
        </div>
        <div class="flex justify-end space-x-3">
            <button type="button" 
                    class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500" 
                    onclick="closeDeleteModal()">
                Cancel
            </button>
            <button type="button" 
                    id="confirmDeleteBtn"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                    onclick="confirmDelete()">
                Delete Evaluation
            </button>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div id="exportModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Export Evaluations</h3>
                <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeExportModal()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-4">Choose export format and options:</p>
                <form id="exportForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Format</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" name="format" required>
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Include</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="include_tasks" checked class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Task Performance</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="include_attendance" checked class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Attendance Records</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="include_evaluations" checked class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Evaluation Scores</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500" onclick="closeExportModal()">
                    Cancel
                </button>
                <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500" onclick="processExport()">
                    Export
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Delete Modal Functions
let currentStudentId = null;
let currentStudentName = null;

function openDeleteModal(studentId, studentName) {
    currentStudentId = studentId;
    currentStudentName = studentName;
    document.getElementById('deleteStudentName').textContent = studentName;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    currentStudentId = null;
    currentStudentName = null;
}

function confirmDelete() {
    if (!currentStudentId) return;
    
    const btn = document.getElementById('confirmDeleteBtn');
    btn.disabled = true;
    btn.textContent = 'Deleting...';
    
    fetch(`/admin/student/evaluation/${currentStudentId}/delete`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        closeDeleteModal();
        
        if (data.success) {
            // Show success message
            showMessage('success', data.message || `Successfully deleted evaluation for ${currentStudentName}!`);
            
            // Optional: Remove the row from table or reload after a short delay
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showMessage('error', data.message || 'Failed to delete evaluation');
            btn.disabled = false;
            btn.textContent = 'Delete Evaluation';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        closeDeleteModal();
        showMessage('error', 'An error occurred while deleting the evaluation');
        btn.disabled = false;
        btn.textContent = 'Delete Evaluation';
    });
}

function showMessage(type, message) {
    // Remove any existing messages
    const existingMessages = document.querySelectorAll('.alert-message');
    existingMessages.forEach(msg => msg.remove());
    
    // Create new message
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert-message ${type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'} px-4 py-3 rounded mb-4`;
    alertDiv.textContent = message;
    
    // Insert at the top of the content
    const container = document.querySelector('.max-w-7xl');
    const firstChild = container.firstElementChild;
    container.insertBefore(alertDiv, firstChild.nextSibling);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Export Functions
function toggleExportMenu() {
    const menu = document.getElementById('exportMenu');
    menu.classList.toggle('hidden');
}

function exportEvaluations(format) {
    document.querySelector('#exportForm select[name="format"]').value = format;
    document.getElementById('exportModal').classList.remove('hidden');
    document.getElementById('exportMenu').classList.add('hidden');
}

function closeExportModal() {
    document.getElementById('exportModal').classList.add('hidden');
}

function processExport() {
    // Implementation for export functionality
    alert('Export functionality will be implemented soon.');
    closeExportModal();
}

// Close modals when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    document.getElementById('exportModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeExportModal();
        }
    });
});

// Close export menu when clicking outside
document.addEventListener('click', function(e) {
    const menu = document.getElementById('exportMenu');
    const button = e.target.closest('button');
    if (!button || !button.onclick || button.onclick.toString().indexOf('toggleExportMenu') === -1) {
        menu.classList.add('hidden');
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/admin/evaluations.blade.php ENDPATH**/ ?>