

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Student OJT Overview</h1>
        <p class="text-gray-600">Monitor student progress, tasks, and performance</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm mb-6 p-6">
        <form method="GET" action="<?php echo e(route('admin.tasks')); ?>" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="<?php echo e(request('search')); ?>" 
                       placeholder="Student name or ID..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="office" class="block text-sm font-medium text-gray-700 mb-2">Office</label>
                <select id="office" 
                        name="office"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Offices</option>
                    <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>><?php echo e($office); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Filter
                </button>
                <a href="<?php echo e(route('admin.tasks')); ?>" 
                   class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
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
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50">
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
                                    <div class="text-sm text-gray-500"><?php echo e($student->student_id); ?></div>
                                    <div class="text-xs text-blue-600">BSIT</div>
                                </div>
                            </div>
                        </td>

                        <!-- Supervisor -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if($student->supervisor_fname && $student->supervisor_fname != 'Not Assigned'): ?>
                                <div class="text-sm text-gray-900"><?php echo e($student->supervisor_fname); ?></div>
                                <div class="text-xs text-gray-500">Coord: <?php echo e($student->supervisor_fname); ?></div>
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

                        <!-- Hours Progress -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if($student->ojt_id): ?>
                                <?php
                                    $hoursRendered = $student->hours_rendered ?? 0;
                                    $requiredHours = $student->required_ojt_hours ?? 480;
                                    $percentage = $requiredHours > 0 ? round(($hoursRendered / $requiredHours) * 100, 1) : 0;
                                    
                                    // Determine color based on percentage
                                    if ($percentage >= 75) {
                                        $progressColor = 'bg-green-500';
                                    } elseif ($percentage >= 50) {
                                        $progressColor = 'bg-blue-500';
                                    } elseif ($percentage >= 25) {
                                        $progressColor = 'bg-yellow-500';
                                    } else {
                                        $progressColor = 'bg-red-500';
                                    }
                                ?>
                                <div class="w-full">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-medium text-gray-700"><?php echo e($percentage); ?>%</span>
                                        <span class="text-xs text-gray-500"><?php echo e($hoursRendered); ?> / <?php echo e($requiredHours); ?> hours</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="<?php echo e($progressColor); ?> h-2 rounded-full" style="width: <?php echo e(min($percentage, 100)); ?>%"></div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="text-sm text-gray-400">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Performance -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if($student->ojt_id): ?>
                                <?php
                                    // Calculate performance based on hours progress
                                    if ($percentage >= 75) {
                                        $performanceLabel = 'In Progress';
                                        $performanceColor = 'bg-blue-100 text-blue-700';
                                    } elseif ($percentage >= 50) {
                                        $performanceLabel = 'In Progress';
                                        $performanceColor = 'bg-blue-100 text-blue-700';
                                    } elseif ($percentage >= 25) {
                                        $performanceLabel = 'In Progress';
                                        $performanceColor = 'bg-blue-100 text-blue-700';
                                    } else {
                                        $performanceLabel = 'In Progress';
                                        $performanceColor = 'bg-blue-100 text-blue-700';
                                    }
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($performanceColor); ?>">
                                    <?php echo e($performanceLabel); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-sm text-gray-400">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/admin/tasks_frontend.blade.php ENDPATH**/ ?>