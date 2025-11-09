<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-6 shadow-lg">
                            <span class="text-white text-xl font-bold">
                                <?php echo e(substr($student->fname ?? 'S', 0, 1)); ?><?php echo e(substr($student->lname ?? '', 0, 1)); ?>

                            </span>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">
                                Welcome, <?php echo e($student->fname); ?> <?php echo e($student->lname); ?>!
                            </h1>
                            <p class="text-gray-600 mt-1">Student ID: <?php echo e($student->student_id); ?></p>
                            <?php if($ojt): ?>
                                <p class="text-gray-600"><?php echo e($ojt->assigned_office); ?> • <?php echo e($ojt->ojt_status); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500"><?php echo e(now()->format('l, F j, Y')); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e(now()->format('g:i A')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-600">Total Tasks</p>
                        <p class="text-2xl font-bold text-blue-900"><?php echo e($taskStats['total']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-gray-600">Assigned</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo e($taskStats['assigned']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-600">In Progress</p>
                        <p class="text-2xl font-bold text-yellow-900"><?php echo e($taskStats['in_progress']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-purple-600">Submitted</p>
                        <p class="text-2xl font-bold text-purple-900"><?php echo e($taskStats['submitted']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-green-600">Completed</p>
                        <p class="text-2xl font-bold text-green-900"><?php echo e($taskStats['completed']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <?php if($taskStats['overdue'] > 0): ?>
        <!-- Overdue Alert -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <span class="text-red-800 font-medium">You have <?php echo e($taskStats['overdue']); ?> overdue task(s) that need immediate attention!</span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Tasks -->
            <div class="lg:col-span-2">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                Recent Tasks
                            </h3>
                            <a href="<?php echo e(route('ojt.tasks')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                                View All Tasks
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>

                        <?php if($tasks->count() > 0): ?>
                            <div class="space-y-4">
                                <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-200">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <h4 class="text-sm font-medium text-gray-900 mb-1"><?php echo e($task->title); ?></h4>
                                                <p class="text-sm text-gray-600 mb-2"><?php echo e(Str::limit($task->description, 100)); ?></p>
                                                <div class="flex items-center space-x-4 text-xs text-gray-500">
                                                    <div class="flex items-center">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        Due: <?php echo e($task->deadline->format('M d, Y')); ?>

                                                    </div>
                                                    <div class="flex items-center">
                                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                        </svg>
                                                        Assigned by: <?php echo e($task->assigned_by); ?>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-2 ml-4">
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                    <?php if($task->priority == 'High'): ?> bg-red-100 text-red-800
                                                    <?php elseif($task->priority == 'Medium'): ?> bg-yellow-100 text-yellow-800
                                                    <?php else: ?> bg-green-100 text-green-800 <?php endif; ?>">
                                                    <?php echo e($task->priority); ?>

                                                </span>
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                    <?php if($task->status == 'Completed'): ?> bg-green-100 text-green-800
                                                    <?php elseif($task->status == 'Submitted'): ?> bg-purple-100 text-purple-800
                                                    <?php elseif($task->status == 'In Progress'): ?> bg-yellow-100 text-yellow-800
                                                    <?php elseif($task->status == 'Overdue'): ?> bg-red-100 text-red-800
                                                    <?php else: ?> bg-blue-100 text-blue-800 <?php endif; ?>">
                                                    <?php echo e($task->status); ?>

                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-12 text-gray-500">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </div>
                                <p class="font-medium">No tasks assigned yet</p>
                                <p class="text-sm mt-2">Tasks assigned by your supervisor will appear here.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Student Info & Quick Actions -->
            <div class="space-y-6">
                <!-- OJT Progress -->
                <?php if($ojt): ?>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            OJT Progress
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Completion</span>
                                <?php
                                    $progress = $ojt->required_ojt_hours > 0 ? ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100 : 0;
                                ?>
                                <span class="text-lg font-semibold text-gray-900"><?php echo e(number_format($progress, 1)); ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo e(min(100, $progress)); ?>%"></div>
                            </div>
                            <div class="text-sm text-gray-600">
                                <div class="flex justify-between">
                                    <span>Completed: <?php echo e($ojt->hours_rendered ?? 0); ?> hrs</span>
                                    <span>Required: <?php echo e($ojt->required_ojt_hours ?? 0); ?> hrs</span>
                                </div>
                                <div class="mt-1">
                                    <span>Remaining: <?php echo e(max(0, ($ojt->required_ojt_hours ?? 0) - ($ojt->hours_rendered ?? 0))); ?> hrs</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Attendance Management -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.75 3v2.25M17.25 3v2.25M3 8.25h18M4.5 9.75v8.25A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18V9.75M8.25 13.5h3.75" />
                            </svg>
                            Attendance Management
                        </h3>
                        <div class="space-y-3">
                            <a href="<?php echo e(route('ojt.attendance.checkin')); ?>" class="w-full flex items-center p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <div>
                                    <p class="font-medium text-green-900">Check In/Out</p>
                                    <p class="text-sm text-green-600">Record daily attendance</p>
                                </div>
                            </a>
                            <a href="<?php echo e(route('ojt.attendance')); ?>" class="w-full flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2zm0 0V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v10m-6 0a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2m0 0V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2z" />
                                </svg>
                                <div>
                                    <p class="font-medium text-blue-900">View Attendance History</p>
                                    <p class="text-sm text-blue-600">Check your attendance records</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Task Management -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h3.75M9 15h3.75M9 18h3.75m3-6h.75a2.25 2.25 0 0 1 2.25 2.25v4.5a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25v-4.5A2.25 2.25 0 0 1 6 12h.75m7.5-9v2.25m0 0h3.75m-3.75 0h-3.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            Task Management
                        </h3>
                        <div class="space-y-3">
                            <a href="<?php echo e(route('ojt.tasks')); ?>" class="w-full flex items-center p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                <div>
                                    <p class="font-medium text-purple-900">View My Tasks</p>
                                    <p class="text-sm text-purple-600">Manage assignments & mark as done</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Attendance Summary -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Attendance Summary
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Total Days</span>
                                <span class="font-semibold text-gray-900"><?php echo e($attendanceStats['total_records'] ?? 0); ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Present</span>
                                <span class="font-semibold text-green-600"><?php echo e($attendanceStats['present'] ?? 0); ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Late</span>
                                <span class="font-semibold text-yellow-600"><?php echo e($attendanceStats['late'] ?? 0); ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Absent</span>
                                <span class="font-semibold text-red-600"><?php echo e($attendanceStats['absent'] ?? 0); ?></span>
                            </div>
                            <div class="border-t pt-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-600">Attendance Rate</span>
                                    <span class="font-semibold text-gray-900"><?php echo e($attendanceStats['attendance_rate'] ?? 0); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                    <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo e($attendanceStats['attendance_rate'] ?? 0); ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Communication & Requests -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            Communication & Requests
                        </h3>
                        <div class="space-y-3">
                            <a href="<?php echo e(route('ojt.requests')); ?>" class="w-full flex items-center p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <div>
                                    <p class="font-medium text-yellow-900">Requests & Messages</p>
                                    <p class="text-sm text-yellow-600">Submit requests to supervisor</p>
                                </div>
                            </a>
                            <button onclick="openQuickRequestModal()" class="w-full flex items-center p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors duration-200">
                                <svg class="w-5 h-5 text-orange-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="font-medium text-orange-900">Quick Request</p>
                                    <p class="text-sm text-orange-600">Submit attendance correction</p>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Today's Attendance Status -->
        <div class="mt-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Today's Status
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-600">Current Time</p>
                                    <p class="text-lg font-semibold text-gray-900" id="currentTime"><?php echo e(now()->format('h:i:s A')); ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Date</p>
                                    <p class="text-sm text-gray-900"><?php echo e(now()->format('M d, Y')); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <?php if($todayAttendance): ?>
                                    <?php if($todayAttendance->time_in && !$todayAttendance->time_out): ?>
                                        <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm text-blue-600">Attendance Status</p>
                                            <p class="text-lg font-semibold text-blue-900">Checked In</p>
                                            <p class="text-xs text-blue-600">Since <?php echo e(\Carbon\Carbon::parse($todayAttendance->time_in)->format('h:i A')); ?></p>
                                        </div>
                                    <?php elseif($todayAttendance->time_in && $todayAttendance->time_out): ?>
                                        <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm text-green-600">Attendance Status</p>
                                            <p class="text-lg font-semibold text-green-900">Completed</p>
                                            <p class="text-xs text-green-600"><?php echo e($todayAttendance->hours_rendered ?? 0); ?> hours rendered</p>
                                        </div>
                                    <?php else: ?>
                                        <svg class="w-8 h-8 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm text-yellow-600">Attendance Status</p>
                                            <p class="text-lg font-semibold text-yellow-900">Pending</p>
                                            <p class="text-xs text-yellow-600">Ready to check in</p>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <svg class="w-8 h-8 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-gray-600">Attendance Status</p>
                                        <p class="text-lg font-semibold text-gray-900">Ready to Check In</p>
                                        <p class="text-xs text-gray-600">No record for today</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="bg-blue-50 rounded-lg p-4">
                            <a href="<?php echo e(route('ojt.attendance.checkin')); ?>" class="flex items-center h-full">
                                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-blue-600">Quick Action</p>
                                    <p class="text-lg font-semibold text-blue-900">Check In Now</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Request Modal -->
<div id="quickRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Request</h3>
            <form method="POST" action="<?php echo e(route('ojt.attendance.request')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Request Type</label>
                    <select name="request_type" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="attendance_correction">Attendance Correction</option>
                        <option value="leave_request">Leave Request</option>
                        <option value="absence_justification">Absence Justification</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" name="date" value="<?php echo e(today()->format('Y-m-d')); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                    <textarea name="reason" required rows="3" placeholder="Explain your request..." class="w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeQuickRequestModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Update current time every second
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour12: true, 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit' 
    });
    const timeElement = document.getElementById('currentTime');
    if (timeElement) {
        timeElement.textContent = timeString;
    }
}

// Update time immediately and then every second
updateTime();
setInterval(updateTime, 1000);

function openQuickRequestModal() {
    document.getElementById('quickRequestModal').classList.remove('hidden');
}

function closeQuickRequestModal() {
    document.getElementById('quickRequestModal').classList.add('hidden');
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/ojt/dashboard.blade.php ENDPATH**/ ?>