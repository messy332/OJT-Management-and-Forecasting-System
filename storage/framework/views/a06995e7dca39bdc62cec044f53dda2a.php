<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen px-6 lg:px-8">
        <!-- Search and Filter Bar -->
        <div class="mb-6">
            <form method="GET" action="<?php echo e(route('supervisor.tasks')); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" 
                           id="search"
                           name="search" 
                           value="<?php echo e(request('search')); ?>"
                           placeholder="Student name, ID, or email..." 
                           class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="office" class="block text-sm font-medium text-gray-700 mb-2">Office</label>
                    <select id="office" 
                            name="office"
                            class="block w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            onchange="this.form.submit()">
                        <option value="">All Offices</option>
                        <?php
                            $offices = $tasks->pluck('ojtInformation.assigned_office')->unique()->filter()->sort();
                        ?>
                        <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>>
                                <?php echo e($office); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>
        </div>

        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Task Management</h2>
                <a href="<?php echo e(route('supervisor.tasks.create')); ?>" 
                   class="inline-flex items-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-all duration-200 ml-4">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Assign New Task
                </a>
            </div>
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
                                        <div class="text-sm text-gray-900"><?php echo e($task->deadline->format('M d, Y')); ?></div>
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
                                            <?php elseif($task->status == 'Submitted'): ?> bg-purple-100 text-purple-800
                                            <?php elseif($task->status == 'In Progress'): ?> bg-yellow-100 text-yellow-800
                                            <?php elseif($task->status == 'Overdue'): ?> bg-red-100 text-red-800
                                            <?php else: ?> bg-blue-100 text-blue-800 <?php endif; ?>">
                                            <?php echo e($task->status); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <!-- View Action -->
                                            <a href="<?php echo e(route('supervisor.tasks.show', $task->id)); ?>" 
                                               class="inline-flex items-center justify-center w-8 h-8 text-blue-600 hover:text-blue-800 transition-colors duration-200" 
                                               title="View Task Details">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>

                                            <!-- Edit Action -->
                                            <button onclick="editTask(<?php echo e($task->id); ?>)" 
                                                    class="inline-flex items-center justify-center w-8 h-8 text-yellow-600 hover:text-yellow-800 transition-colors duration-200" 
                                                    title="Edit Task">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>

                                            <!-- Complete Action (only for Submitted tasks) -->
                                            <?php if($task->status === 'Submitted'): ?>
                                                <button onclick="markAsCompleted(<?php echo e($task->id); ?>)" 
                                                        class="inline-flex items-center justify-center w-8 h-8 text-green-600 hover:text-green-800 transition-colors duration-200" 
                                                        title="Mark as Completed">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </button>
                                            <?php endif; ?>

                                            <!-- Delete Action -->
                                            <button onclick="deleteTask(<?php echo e($task->id); ?>)" 
                                                    class="inline-flex items-center justify-center w-8 h-8 text-red-600 hover:text-red-800 transition-colors duration-200" 
                                                    title="Delete Task">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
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
    if (confirm('Mark this task as completed?')) {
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
                alert('Error updating task status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating task status');
        });
    }
}

function editTask(taskId) {
    // Redirect to edit page or show modal
    window.location.href = `/supervisor/tasks/${taskId}/edit`;
}

function updateTaskStatus(taskId) {
    const newStatus = prompt('Enter new status (Assigned, In Progress, Submitted, Completed, Overdue):');
    if (newStatus && ['Assigned', 'In Progress', 'Submitted', 'Completed', 'Overdue'].includes(newStatus)) {
        const feedback = prompt('Add supervisor feedback (optional):');
        
        fetch(`/supervisor/tasks/${taskId}/status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                status: newStatus,
                supervisor_feedback: feedback || ''
            })
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Error updating task status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating task status');
        });
    } else if (newStatus) {
        alert('Invalid status. Please use: Assigned, In Progress, Submitted, Completed, or Overdue');
    }
}

function deleteTask(taskId) {
    if (confirm('Are you sure you want to delete this task? This action cannot be undone.')) {
        fetch(`/supervisor/tasks/${taskId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Error deleting task');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting task');
        });
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/tasks.blade.php ENDPATH**/ ?>