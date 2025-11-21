<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Task Details</h1>
                            <p class="text-gray-600 mt-1">View and manage task information</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="<?php echo e(route('supervisor.tasks')); ?>" 
                           class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back to Tasks
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Information -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-start justify-between mb-6">
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2"><?php echo e($task->title); ?></h2>
                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Created: <?php echo e($task->created_at->format('M d, Y g:i A')); ?>

                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Deadline: <?php echo e($task->deadline->format('M d, Y')); ?>

                                <?php if($task->is_overdue): ?>
                                    <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Overdue</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 text-sm font-semibold rounded-full
                            <?php if($task->priority == 'High'): ?> bg-red-100 text-red-800
                            <?php elseif($task->priority == 'Medium'): ?> bg-yellow-100 text-yellow-800
                            <?php else: ?> bg-green-100 text-green-800 <?php endif; ?>">
                            <?php echo e($task->priority); ?> Priority
                        </span>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full
                            <?php if($task->status == 'Completed'): ?> bg-green-100 text-green-800
                            <?php elseif($task->status == 'Submitted'): ?> bg-purple-100 text-purple-800
                            <?php elseif($task->status == 'In Progress'): ?> bg-yellow-100 text-yellow-800
                            <?php elseif($task->status == 'Overdue'): ?> bg-red-100 text-red-800
                            <?php else: ?> bg-blue-100 text-blue-800 <?php endif; ?>">
                            <?php echo e($task->status); ?>

                        </span>
                    </div>
                </div>

                <!-- Student Information -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Assigned to:</h3>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-4">
                            <span class="text-white text-lg font-bold">
                                <?php echo e(substr($task->ojtInformation->schoolInformation->personalInformation->fname ?? 'S', 0, 1)); ?><?php echo e(substr($task->ojtInformation->schoolInformation->personalInformation->lname ?? '', 0, 1)); ?>

                            </span>
                        </div>
                        <div>
                            <div class="text-lg font-semibold text-gray-900">
                                <?php echo e($task->ojtInformation->schoolInformation->personalInformation->fname ?? 'Unknown'); ?> 
                                <?php echo e($task->ojtInformation->schoolInformation->personalInformation->lname ?? ''); ?>

                            </div>
                            <div class="text-sm text-gray-600">
                                <?php echo e($task->student_id); ?> • <?php echo e($task->ojtInformation->assigned_office); ?>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Task Description -->
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Task Description:</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-900 whitespace-pre-wrap"><?php echo e($task->description); ?></p>
                    </div>
                </div>

                <!-- Student Notes (if any) -->
                <?php if($task->student_notes): ?>
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Student Notes:</h3>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-blue-900 whitespace-pre-wrap"><?php echo e($task->student_notes); ?></p>
                        <?php if($task->submitted_at): ?>
                            <div class="mt-2 text-xs text-blue-600">
                                Submitted on: <?php echo e($task->submitted_at->format('M d, Y g:i A')); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Supervisor Feedback & Status Update -->
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Supervisor Feedback & Status Update</h3>
                    <form method="POST" action="<?php echo e(route('supervisor.tasks.status', $task->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="bg-gray-50 rounded-lg p-4 space-y-4">
                            <!-- Feedback Textarea -->
                            <div>
                                <label for="supervisor_feedback" class="block text-sm font-medium text-gray-700 mb-2">Feedback:</label>
                                <textarea name="supervisor_feedback" 
                                          id="supervisor_feedback"
                                          rows="4" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500"
                                          placeholder="Provide feedback, comments, or additional instructions..."><?php echo e($task->supervisor_feedback); ?></textarea>
                            </div>
                            
                            <!-- Status Update Section -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Update Status:</label>
                                    <select name="status" 
                                            id="status"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                                        <option value="Assigned" <?php echo e($task->status == 'Assigned' ? 'selected' : ''); ?>>Assigned</option>
                                        <option value="In Progress" <?php echo e($task->status == 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
                                        <option value="Submitted" <?php echo e($task->status == 'Submitted' ? 'selected' : ''); ?>>Submitted</option>
                                        <option value="Completed" <?php echo e($task->status == 'Completed' ? 'selected' : ''); ?>>Completed</option>
                                        <option value="Overdue" <?php echo e($task->status == 'Overdue' ? 'selected' : ''); ?>>Overdue</option>
                                    </select>
                                </div>
                                <div>
                                    <button type="submit" 
                                            class="w-full inline-flex items-center justify-center px-6 py-2.5 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-all duration-200 shadow-sm">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Update Task
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Task Timeline -->
                <div>
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Task Timeline:</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                            <div class="text-sm">
                                <span class="font-medium">Task Created</span>
                                <span class="text-gray-500 ml-2"><?php echo e($task->created_at->format('M d, Y g:i A')); ?></span>
                            </div>
                        </div>
                        
                        <?php if($task->submitted_at): ?>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                            <div class="text-sm">
                                <span class="font-medium">Task Submitted</span>
                                <span class="text-gray-500 ml-2"><?php echo e($task->submitted_at->format('M d, Y g:i A')); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($task->completed_at): ?>
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <div class="text-sm">
                                <span class="font-medium">Task Completed</span>
                                <span class="text-gray-500 ml-2"><?php echo e($task->completed_at->format('M d, Y g:i A')); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="flex items-center">
                            <div class="w-3 h-3 <?php echo e($task->is_overdue ? 'bg-red-500' : 'bg-gray-300'); ?> rounded-full mr-3"></div>
                            <div class="text-sm">
                                <span class="font-medium">Deadline</span>
                                <span class="text-gray-500 ml-2"><?php echo e($task->deadline->format('M d, Y')); ?></span>
                                <?php if($task->is_overdue): ?>
                                    <span class="text-red-600 ml-2 font-medium">(Overdue)</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/task_detail.blade.php ENDPATH**/ ?>