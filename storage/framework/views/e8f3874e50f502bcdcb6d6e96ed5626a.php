<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8 px-6">
        
        <!-- Page Header with Filters -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-black mb-4">Task Management (View Only)</h1>
            
            <!-- Filters -->
            <form method="GET" action="<?php echo e(route('coordinator.tasks')); ?>" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Office Filter -->
                <div class="relative">
                    <select id="office" name="office" onchange="this.form.submit()"
                            style="-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none;"
                            class="w-full pl-4 pr-8 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-white cursor-pointer">
                        <option value="">All Offices</option>
                        <?php if(isset($offices)): ?>
                            <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>><?php echo e($office); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="relative">
                    <select id="status" name="status" onchange="this.form.submit()"
                            style="-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none;"
                            class="w-full pl-4 pr-8 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-white cursor-pointer">
                        <option value="">All Status</option>
                        <?php if(isset($statuses)): ?>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Search -->
                <div class="flex gap-2">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                           placeholder="Search student name or ID..."
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors whitespace-nowrap">
                        Search
                    </button>
                </div>

                <?php if(request()->hasAny(['office', 'status', 'search'])): ?>
                <div class="md:col-span-3 flex justify-end">
                    <a href="<?php echo e(route('coordinator.tasks')); ?>" class="inline-flex items-center gap-1 px-3 py-1.5 text-sm text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Clear filters
                    </a>
                </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Students (<?php echo e($students->total()); ?> total)</h3>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supervisor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OJT Status</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- Student -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-white text-sm font-semibold">
                                            <?php echo e(substr($student->fname, 0, 1)); ?><?php echo e(substr($student->lname, 0, 1)); ?>

                                        </span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo e($student->student_id); ?></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Supervisor -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($student->supervisor_fname && $student->supervisor_fname != 'Not Assigned'): ?>
                                    <div class="text-sm text-gray-900"><?php echo e($student->supervisor_fname); ?></div>
                                <?php else: ?>
                                    <span class="text-sm text-gray-400">Not Assigned</span>
                                <?php endif; ?>
                            </td>

                            <!-- Office -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($student->assigned_office && $student->assigned_office != 'Not Assigned'): ?>
                                    <div class="text-sm font-medium text-gray-900"><?php echo e($student->assigned_office); ?></div>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        Not Assigned
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- OJT Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($student->ojt_status): ?>
                                    <?php
                                        $statusColors = [
                                            'Ongoing' => 'bg-blue-100 text-blue-700',
                                            'Completed' => 'bg-green-100 text-green-700',
                                            'Pending' => 'bg-yellow-100 text-yellow-700',
                                        ];
                                        $colorClass = $statusColors[$student->ojt_status] ?? 'bg-gray-100 text-gray-700';
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($colorClass); ?>">
                                        <?php echo e($student->ojt_status); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        No OJT
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Actions - VIEW ONLY -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="<?php echo e(route('coordinator.tasks.student', $student->student_id)); ?>" 
                                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" 
                                       title="View Tasks">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                                <p class="text-gray-500 font-medium">No students found matching your criteria.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($students->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <?php echo e($students->links()); ?>

                </div>
            <?php endif; ?>
        </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/coordinator/tasks.blade.php ENDPATH**/ ?>