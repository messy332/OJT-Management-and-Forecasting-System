<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center">
            <a href="<?php echo e(route('coordinator.tasks')); ?>" class="text-gray-500 hover:text-gray-700 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900"><?php echo e($task->title); ?></h1>
                <p class="mt-2 text-gray-600">Task Details</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Task Details -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="space-y-6">
                    <!-- Task Information -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Task Information</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Title</label>
                                <p class="text-sm text-gray-900"><?php echo e($task->title); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Description</label>
                                <div class="text-sm text-gray-900 whitespace-pre-wrap"><?php echo e($task->description); ?></div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Instructions</label>
                                <div class="text-sm text-gray-900 whitespace-pre-wrap"><?php echo e($task->instructions ?? 'No specific instructions provided.'); ?></div>
                            </div>
                            <?php if($task->submission_text): ?>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Student Submission</label>
                                <div class="bg-gray-50 rounded-lg p-4 mt-2">
                                    <div class="text-sm text-gray-900 whitespace-pre-wrap"><?php echo e($task->submission_text); ?></div>
                                    <?php if($task->submitted_at): ?>
                                        <p class="text-xs text-gray-500 mt-2">Submitted on: <?php echo e(\Carbon\Carbon::parse($task->submitted_at)->timezone('Asia/Manila')->format('F j, Y g:i A')); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Student Information -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Student Information</h3>
                        <?php if($task->ojtInformation && $task->ojtInformation->schoolInformation && $task->ojtInformation->schoolInformation->personalInformation): ?>
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center">
                                        <span class="text-green-600 font-medium">
                                            <?php echo e(substr($task->ojtInformation->schoolInformation->personalInformation->fname, 0, 1)); ?><?php echo e(substr($task->ojtInformation->schoolInformation->personalInformation->lname, 0, 1)); ?>

                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo e($task->ojtInformation->schoolInformation->personalInformation->fname); ?> <?php echo e($task->ojtInformation->schoolInformation->personalInformation->lname); ?>

                                    </div>
                                    <div class="text-sm text-gray-500">
                                        <?php echo e($task->student_id); ?> • <?php echo e($task->ojtInformation->schoolInformation->course); ?>

                                    </div>
                                    <div class="text-sm text-gray-500">
                                        Office: <?php echo e($task->ojtInformation->assigned_office); ?>

                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-500">Student ID: <?php echo e($task->student_id); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Metadata -->
        <div class="space-y-6">
            <!-- Status & Priority -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Task Status</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Status</label>
                        <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full
                            <?php if($task->status == 'Completed'): ?> bg-green-100 text-green-800
                            <?php elseif($task->status == 'In Progress'): ?> bg-blue-100 text-blue-800
                            <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                            <?php echo e($task->status); ?>

                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Priority</label>
                        <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full
                            <?php if($task->priority == 'High'): ?> bg-red-100 text-red-800
                            <?php elseif($task->priority == 'Medium'): ?> bg-yellow-100 text-yellow-800
                            <?php else: ?> bg-green-100 text-green-800 <?php endif; ?>">
                            <?php echo e($task->priority); ?>

                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Assigned By</label>
                        <p class="text-sm text-gray-900"><?php echo e($task->assigned_by); ?></p>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Important Dates</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Created</label>
                        <p class="text-sm text-gray-900"><?php echo e($task->created_at->timezone('Asia/Manila')->format('F j, Y g:i A')); ?></p>
                    </div>
                    <?php if($task->deadline): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Deadline</label>
                        <p class="text-sm <?php echo e($task->deadline < now() && $task->status != 'Completed' ? 'text-red-600 font-medium' : 'text-gray-900'); ?>">
                            <?php echo e(\Carbon\Carbon::parse($task->deadline)->timezone('Asia/Manila')->format('F j, Y g:i A')); ?>

                            <?php if($task->deadline < now() && $task->status != 'Completed'): ?>
                                <span class="text-xs text-red-500 block">Overdue</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <?php endif; ?>
                    <?php if($task->submitted_at): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Submitted</label>
                        <p class="text-sm text-gray-900"><?php echo e(\Carbon\Carbon::parse($task->submitted_at)->timezone('Asia/Manila')->format('F j, Y g:i A')); ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if($task->completed_at): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Completed</label>
                        <p class="text-sm text-gray-900"><?php echo e(\Carbon\Carbon::parse($task->completed_at)->timezone('Asia/Manila')->format('F j, Y g:i A')); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
                <div class="space-y-3">
                    <?php if($task->ojtInformation): ?>
                        <a href="<?php echo e(route('coordinator.students.edit', $task->ojtInformation->ojt_id)); ?>" 
                           class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium text-center block">
                            View Student Profile
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('coordinator.tasks')); ?>" 
                       class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium text-center block">
                        Back to Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\coordinator\tasks\show.blade.php ENDPATH**/ ?>