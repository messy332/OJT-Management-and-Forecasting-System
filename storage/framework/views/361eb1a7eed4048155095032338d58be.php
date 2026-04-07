<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-4">
                <svg class="w-8 h-8 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">My Tasks</h2>
                    <p class="text-gray-600 mt-1">Tasks assigned by your supervisor</p>
                </div>
            </div>
        </div>

        <!-- Tasks List -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e($task->title); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo e(Str::limit($task->description, 60)); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        <?php if($task->priority == 'High'): ?> bg-red-100 text-red-800
                                        <?php elseif($task->priority == 'Medium'): ?> bg-yellow-100 text-yellow-800
                                        <?php else: ?> bg-green-100 text-green-800 <?php endif; ?>">
                                        <?php echo e($task->priority); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        <?php if($task->status == 'Completed'): ?> bg-green-100 text-green-800
                                        <?php elseif($task->status == 'In Progress'): ?> bg-blue-100 text-blue-800
                                        <?php elseif($task->status == 'Submitted'): ?> bg-indigo-100 text-indigo-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($task->status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php if($task->deadline): ?>
                                        <?php echo e(\Carbon\Carbon::parse($task->deadline)->timezone('Asia/Manila')->format('F j, Y g:i A')); ?>

                                    <?php else: ?>
                                        <span class="text-gray-400">No deadline</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <?php if($task->status == 'Completed'): ?>
                                        <span class="text-green-600 font-semibold">Completed</span>
                                    <?php elseif($task->status == 'Submitted'): ?>
                                        <span class="text-blue-600 font-semibold">Submitted for Review</span>
                                    <?php else: ?>
                                        <span class="text-gray-500">In Progress</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <?php
                                        $deadlineOpen = !$task->deadline || now()->lessThanOrEqualTo(\Carbon\Carbon::parse($task->deadline));
                                    ?>

                                    <?php if($task->status === 'Completed'): ?>
                                        <span class="text-gray-400">-</span>
                                    <?php elseif($task->status === 'Submitted' && $deadlineOpen): ?>
                                        <form method="POST" action="<?php echo e(route('ojt.tasks.update', $task->getKey())); ?>" class="task-toggle-form" data-confirm-message="Mark this task as Un Done?" data-confirm-title="Reopen Task">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="In Progress">
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-gray-600 text-white text-xs font-semibold rounded hover:bg-gray-700 transition-colors">
                                                Un Done
                                            </button>
                                        </form>
                                    <?php elseif($task->status === 'Submitted'): ?>
                                        <span class="text-gray-400">Locked</span>
                                    <?php elseif($deadlineOpen): ?>
                                        <form method="POST" action="<?php echo e(route('ojt.tasks.update', $task->getKey())); ?>" class="task-toggle-form" data-confirm-message="Mark this task as Done and submit for review?" data-confirm-title="Submit Task">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="Submitted">
                                            <input type="hidden" name="student_notes" value="Task completed by student.">
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700 transition-colors">
                                                Done
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-gray-400">Locked</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-lg font-medium">No tasks assigned</p>
                                        <p class="text-sm">Tasks assigned by your supervisor will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.task-toggle-form').forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const message = form.dataset.confirmMessage || 'Confirm action?';
            const title = form.dataset.confirmTitle || 'Confirm';
            const confirmed = await _popup.confirm(message, title);
            if (confirmed) {
                form.submit();
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/ojt/tasks.blade.php ENDPATH**/ ?>