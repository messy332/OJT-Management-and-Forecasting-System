<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen px-6 lg:px-8">
        <div class="mb-6">
            <form method="GET" action="<?php echo e(route('supervisor.tasks')); ?>" id="filterForm" class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Task Management</h1>
                    </div>
                    <a href="<?php echo e(route('supervisor.tasks.create')); ?>"
                       class="ml-4 inline-flex items-center px-4 py-2.5 text-base font-medium bg-teal-600 text-white rounded-xl hover:bg-teal-700 transition-colors duration-200 whitespace-nowrap">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Assign New Task
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3 xl:min-w-[640px]">

                    <div>
                        <label for="office" class="sr-only">Office</label>
                        <select id="office"
                                name="office"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Offices</option>
                            <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>><?php echo e($office); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="sr-only">Task Status</label>
                        <select id="status"
                                name="status"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Statuses</option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="sr-only">Priority</label>
                        <select id="priority"
                                name="priority"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Priorities</option>
                            <?php $__currentLoopData = $priorities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priority): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($priority); ?>" <?php echo e(request('priority') == $priority ? 'selected' : ''); ?>><?php echo e($priority); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <?php if($taskStats['overdue'] > 0): ?>
        <!-- Overdue Alert -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <span class="text-red-800 font-medium"><?php echo e($taskStats['overdue']); ?> task(s) are overdue and need attention!</span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tasks List -->
        <div class="border-t border-gray-300 mb-0"></div>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">All Tasks</h3>
                    <div class="text-sm text-gray-600">
                        Total: <?php echo e($tasks->total()); ?> tasks
                    </div>
                </div>

                <?php if($tasks->count() > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900"><?php echo e($task->title); ?></div>
                                            <div class="text-sm text-gray-500 mt-1"><?php echo e(Str::limit($task->description, 60)); ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-white text-sm font-semibold">
                                                    <?php echo e(substr($task->ojtInformation->schoolInformation->personalInformation->fname ?? 'S', 0, 1)); ?><?php echo e(substr($task->ojtInformation->schoolInformation->personalInformation->lname ?? '', 0, 1)); ?>

                                                </span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo e($task->ojtInformation->schoolInformation->personalInformation->fname ?? 'Unknown'); ?> 
                                                    <?php echo e($task->ojtInformation->schoolInformation->personalInformation->lname ?? ''); ?>

                                                </div>
                                                <div class="text-sm text-gray-500"><?php echo e($task->student_id); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            <?php if($task->priority == 'High'): ?> bg-red-100 text-red-800
                                            <?php elseif($task->priority == 'Medium'): ?> bg-yellow-100 text-yellow-800
                                            <?php else: ?> bg-green-100 text-green-800 <?php endif; ?>">
                                            <?php echo e($task->priority); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo e($task->deadline->timezone('Asia/Manila')->format('F j, Y g:i A')); ?></div>
                                        <div class="text-xs text-gray-500">
                                            <?php if($task->is_overdue): ?>
                                                <span class="text-red-600 font-medium"><?php echo e(abs($task->days_until_deadline)); ?> days overdue</span>
                                            <?php else: ?>
                                                <?php echo e($task->days_until_deadline); ?> days left
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                                            <?php if($task->status == 'Completed'): ?> bg-green-100 text-green-800
                                            <?php elseif($task->status == 'In Progress'): ?> bg-blue-100 text-blue-800
                                            <?php elseif($task->status == 'Overdue'): ?> bg-red-100 text-red-800
                                            <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                            <?php echo e($task->status); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <!-- View All Student Tasks Action -->
                                            <a href="<?php echo e(route('supervisor.tasks.student.view', $task->student_id)); ?>" 
                                               class="inline-flex items-center justify-center w-8 h-8 text-blue-600 hover:text-blue-800 transition-colors duration-200" 
                                               title="View All Tasks for This Student">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>

                                            <!-- Complete Action (only for In Progress tasks) -->
                                            <?php if($task->status === 'In Progress'): ?>
                                                <button onclick="markAsCompleted(<?php echo e($task->id); ?>)" 
                                                        class="inline-flex items-center justify-center w-8 h-8 text-green-600 hover:text-green-800 transition-colors duration-200" 
                                                        title="Mark as Completed">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        <?php echo e($tasks->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Tasks Assigned</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">You haven't assigned any tasks yet. Start by creating tasks for your students to track their progress.</p>
                        <a href="<?php echo e(route('supervisor.tasks.create')); ?>" 
                           class="inline-flex items-center px-6 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Assign First Task
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
</div>

<!-- CSRF Token for AJAX requests -->
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

<script>
function markAsCompleted(taskId) {
    _popup.confirm('Mark this task as completed?', 'Update Task Status').then(confirmed => {
        if (!confirmed) return;

        fetch(`/supervisor/tasks/${taskId}/status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                status: 'Completed',
                supervisor_feedback: 'Task completed successfully.'
            })
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                _popup.alert('Error updating task status', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            _popup.alert('Error updating task status', 'error');
        });
    });
}


</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/supervisor/tasks.blade.php ENDPATH**/ ?>