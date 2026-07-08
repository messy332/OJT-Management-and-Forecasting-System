<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header and Filters -->
        <div class="mb-6">
            <form method="GET" action="<?php echo e(route('admin.tasks')); ?>" id="filterForm" class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Task Management</h1>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4 xl:min-w-[860px]">
                    <div class="relative">
                        <label for="office" class="sr-only">Office</label>
                        <select id="office" 
                                name="office"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-9 py-2.5 border border-gray-300 rounded-lg appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Offices</option>
                            <?php if(isset($offices)): ?>
                                <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>><?php echo e($office); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <div class="relative">
                        <label for="supervisor" class="sr-only">Supervisor</label>
                        <select id="supervisor"
                                name="supervisor"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-9 py-2.5 border border-gray-300 rounded-lg appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Supervisors</option>
                            <?php if(isset($supervisors)): ?>
                                <?php $__currentLoopData = $supervisors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supervisor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($supervisor); ?>" <?php echo e(request('supervisor') == $supervisor ? 'selected' : ''); ?>><?php echo e($supervisor); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <div class="relative">
                        <label for="status" class="sr-only">OJT Status</label>
                        <select id="status"
                                name="status"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-9 py-2.5 border border-gray-300 rounded-lg appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Statuses</option>
                            <?php if(isset($statuses)): ?>
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <div class="relative">
                        <label for="progress" class="sr-only">Hours Progress</label>
                        <select id="progress"
                                name="progress"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-9 py-2.5 border border-gray-300 rounded-lg appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Progress</option>
                            <?php if(isset($progressOptions)): ?>
                                <?php $__currentLoopData = $progressOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value); ?>" <?php echo e(request('progress') == $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Students Table -->
        <div class="border-t border-gray-300 mb-0"></div>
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
                                        <div class="text-xs text-blue-600">BSIT</div>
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

                            <!-- Hours Progress -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($student->ojt_id): ?>
                                    <?php
                                        $hoursRendered = $student->hours_rendered ?? 0;
                                        $requiredHours = $student->required_ojt_hours ?? 480;
                                        $percentage = $requiredHours > 0 ? round(($hoursRendered / $requiredHours) * 100, 1) : 0;
                                        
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
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        In Progress
                                    </span>
                                <?php else: ?>
                                    <span class="text-sm text-gray-400">-</span>
                                <?php endif; ?>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <button type="button"
                                            data-student-id="<?php echo e($student->student_id); ?>"
                                            data-student-name="<?php echo e(trim($student->fname . ' ' . $student->lname)); ?>"
                                            onclick="viewStudentTasks(this.dataset.studentId, this.dataset.studentName)" 
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" 
                                            title="View Tasks">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                    <button type="button"
                                            data-student-id="<?php echo e($student->student_id); ?>"
                                            data-student-name="<?php echo e(trim($student->fname . ' ' . $student->lname)); ?>"
                                            onclick="openAddTaskModal(this.dataset.studentId, this.dataset.studentName)" 
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" 
                                            title="Add Task">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                    <button type="button"
                                            data-student-id="<?php echo e($student->student_id); ?>"
                                            data-student-name="<?php echo e(trim($student->fname . ' ' . $student->lname)); ?>"
                                            onclick="confirmDeleteAllTasks(this.dataset.studentId, this.dataset.studentName)" 
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                            title="Delete All Tasks">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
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
                <div class="mt-4">
                    <?php echo e($students->links()); ?>

                </div>
            <?php endif; ?>
    </div>
</div>

<!-- Add Task Modal -->
<div id="addTaskModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-gray-900">Add New Task for <span id="addTaskStudentName" class="text-blue-600"></span></h3>
            <button type="button" onclick="closeModal('addTaskModal')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form id="addTaskForm" method="POST" action="" class="p-6 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label for="task_title" class="block text-sm font-semibold text-gray-900 mb-2">
                    Task Title <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="task_title" 
                       name="title" 
                       required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Enter task title">
                <div id="task_title_error" class="hidden"></div>
            </div>
            
            <div>
                <label for="task_description" class="block text-sm font-semibold text-gray-900 mb-2">
                    Description <span class="text-red-500">*</span>
                </label>
                <textarea id="task_description" 
                          name="description" 
                          rows="4" 
                          required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                          placeholder="Enter task description"></textarea>
                <div id="task_description_error" class="hidden"></div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="task_deadline" class="block text-sm font-semibold text-gray-900 mb-2">
                        Deadline <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           id="task_deadline" 
                           name="deadline" 
                           required 
                           min="<?php echo e(date('Y-m-d')); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for="task_deadline_time" class="block text-sm font-semibold text-gray-900 mb-2">
                        Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" 
                           id="task_deadline_time" 
                           name="deadline_time" 
                           required 
                           value="17:00"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            
            <div>
                <label for="task_priority" class="block text-sm font-semibold text-gray-900 mb-2">
                    Priority <span class="text-red-500">*</span>
                </label>
                <select id="task_priority" 
                        name="priority" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Priority</option>
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" 
                        onclick="closeModal('addTaskModal')" 
                        class="px-6 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    Add Task
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Tasks Modal -->
<div id="viewTasksModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-5xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-gray-900">Tasks for <span id="viewTasksStudentName" class="text-blue-600"></span></h3>
            <button type="button" onclick="closeModal('viewTasksModal')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div id="viewTasksContent" class="p-6">
            <div class="text-center py-12">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                <p class="mt-4 text-gray-600">Loading tasks...</p>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">Confirm Delete</h3>
            <p class="text-sm text-gray-600 text-center mb-4">
                Are you sure you want to delete all tasks for <strong id="deleteStudentName"></strong>?
            </p>
            <p class="text-sm text-red-600 text-center mb-6">This action cannot be undone.</p>
            
            <form id="deleteForm" method="POST" action="">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <div class="flex gap-3">
                    <button type="button" 
                            onclick="closeModal('deleteModal')" 
                            class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2.5 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                        Delete All
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Modal Functions
function openModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Add Task Modal
function openAddTaskModal(studentId, studentName) {
    document.getElementById('addTaskStudentName').textContent = studentName;
    document.getElementById('addTaskForm').action = '/admin/tasks/' + encodeURIComponent(studentId) + '/store';
    document.getElementById('task_title').value = '';
    document.getElementById('task_description').value = '';
    document.getElementById('task_deadline').value = '';
    document.getElementById('task_deadline_time').value = '17:00';
    document.getElementById('task_priority').value = '';
    openModal('addTaskModal');
}

// View Tasks Modal
function viewStudentTasks(studentId, studentName) {
    document.getElementById('viewTasksStudentName').textContent = studentName;
    openModal('viewTasksModal');
    
    // Show loading state
    document.getElementById('viewTasksContent').innerHTML = `
        <div class="text-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
            <p class="mt-4 text-gray-600">Loading tasks...</p>
        </div>
    `;
    
    // Fetch tasks via AJAX
    fetch('/admin/tasks/' + encodeURIComponent(studentId) + '/view', {
        headers: {
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to load tasks');
            }

            return response.json();
        })
        .then(data => {
            let html = '';
            if (data.tasks && data.tasks.length > 0) {
                html = '<div class="space-y-4">';
                data.tasks.forEach(task => {
                    const priorityColors = {
                        'High': 'bg-red-100 text-red-700 border-red-200',
                        'Medium': 'bg-yellow-100 text-yellow-700 border-yellow-200',
                        'Low': 'bg-green-100 text-green-700 border-green-200'
                    };
                    const statusColors = {
                        'Completed': 'bg-green-100 text-green-700',
                        'In Progress': 'bg-blue-100 text-blue-700',
                        'Assigned': 'bg-gray-100 text-gray-700'
                    };
                    
                    html += `
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-1">${task.title}</h4>
                                    <p class="text-sm text-gray-600">${task.description}</p>
                                </div>
                                <span class="ml-4 px-3 py-1 rounded-full text-xs font-semibold border ${priorityColors[task.priority] || 'bg-gray-100 text-gray-700 border-gray-200'}">
                                    ${task.priority}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center space-x-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold ${statusColors[task.status] || 'bg-gray-100 text-gray-700'}">
                                        ${task.status}
                                    </span>
                                    <span class="text-gray-600">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        Due: ${task.deadline}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <a href="/admin/tasks/${task.id}/edit" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <button type="button" onclick="deleteTask(${task.id})" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
            } else {
                html = `
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p class="text-gray-500 font-medium">No tasks found for this student.</p>
                    </div>
                `;
            }
            document.getElementById('viewTasksContent').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('viewTasksContent').innerHTML = `
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto mb-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-red-600 font-medium">Error loading tasks. Please try again.</p>
                </div>
            `;
        });
}

// Delete All Tasks
function confirmDeleteAllTasks(studentId, studentName) {
    document.getElementById('deleteStudentName').textContent = studentName;
    document.getElementById('deleteForm').action = '/admin/tasks/student/' + encodeURIComponent(studentId) + '/delete-all';
    openModal('deleteModal');
}

// Delete Single Task
function deleteTask(taskId) {
    if (confirm('Are you sure you want to delete this task?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/tasks/' + encodeURIComponent(taskId);
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Close modals on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal('addTaskModal');
        closeModal('viewTasksModal');
        closeModal('deleteModal');
    }
});

// Close modals when clicking outside
document.querySelectorAll('[id$="Modal"]').forEach(modal => {
    modal.addEventListener('click', function(event) {
        if (event.target === this) {
            closeModal(this.id);
        }
    });
});
</script>

<script src="<?php echo e(asset('js/task-validation.js')); ?>"></script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/admin/tasks.blade.php ENDPATH**/ ?>