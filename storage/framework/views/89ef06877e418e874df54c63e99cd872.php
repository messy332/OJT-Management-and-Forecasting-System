<?php $__env->startSection('content'); ?>
<div class="py-6 bg-gray-50 min-h-screen">
    <!-- Dashboard Header -->
    <div class="px-6 py-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center">
                        <div class="w-14 h-14  flex items-center justify-center mr-4">
                            <svg class="w-7 h-7 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-black mb-1">Supervisor Dashboard</h1>
                        </div>
                    </div>
                </div>
            </div>

    <!-- Dashboard Content -->
    <div class="px-6">

                <!-- Key Metrics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <!-- Total Assigned Students -->
                    <a href="<?php echo e(route('supervisor.students')); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Assigned</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['total_assigned']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Assigned students</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Active Students -->
                    <a href="<?php echo e(route('supervisor.students', ['status' => 'Ongoing'])); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Active Students</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['active_students']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Currently active</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Completed Students -->
                    <a href="<?php echo e(route('supervisor.students', ['status' => 'Completed'])); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Completed</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['completed_students']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Finished OJT</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Pending Approvals -->
                    <a href="<?php echo e(route('supervisor.attendance')); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Pending Approvals</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['pending_approvals']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Awaiting review</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Task & Evaluation Management Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                    <!-- Task Management Panel -->
                    <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200">
                        <div class="px-5 py-4 border-b border-gray-200 bg-white rounded-t-xl">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                                Task Management
                            </h3>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <?php if(isset($taskStats)): ?>
                                <div class="grid grid-cols-4 gap-4 text-center mb-5">
                                    <div class="border-r border-gray-300 last:border-r-0">
                                        <div class="text-2xl font-bold text-green-600"><?php echo e($taskStats['pending']); ?></div>
                                        <div class="text-xs uppercase text-gray-500 font-medium">Pending</div>
                                    </div>
                                    <div class="border-r border-gray-300 last:border-r-0">
                                        <div class="text-2xl font-bold text-indigo-600"><?php echo e($taskStats['in_progress']); ?></div>
                                        <div class="text-xs uppercase text-gray-500 font-medium">In Progress</div>
                                    </div>
                                    <div class="border-r border-gray-300 last:border-r-0">
                                        <div class="text-2xl font-bold text-green-600"><?php echo e($taskStats['completed']); ?></div>
                                        <div class="text-xs uppercase text-gray-500 font-medium">Completed</div>
                                    </div>
                                    <div>
                                        <div class="text-2xl font-bold text-red-600"><?php echo e($taskStats['overdue']); ?></div>
                                        <div class="text-xs uppercase text-gray-500 font-medium">Overdue</div>
                                    </div>
                                </div>

                                <div class="flex-1 mb-4">
                                    <?php if($taskStats['overdue'] > 0): ?>
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                                <span class="text-sm text-red-800"><strong><?php echo e($taskStats['overdue']); ?></strong> tasks require immediate attention</span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <a href="<?php echo e(route('supervisor.tasks')); ?>" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                    Manage All Tasks
                                </a>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500">
                                    <p class="font-medium">Task statistics not available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Evaluation Management Panel -->
                    <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200">
                        <div class="px-5 py-4 border-b border-gray-200 bg-white rounded-t-xl">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Student Evaluations
                            </h3>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <?php if(isset($evaluationStats)): ?>
                                <div class="grid grid-cols-3 gap-4 text-center mb-5">
                                    <div class="border-r border-gray-300 last:border-r-0">
                                        <div class="text-2xl font-bold text-yellow-600"><?php echo e($evaluationStats['pending']); ?></div>
                                        <div class="text-xs uppercase text-gray-500 font-medium">Pending</div>
                                    </div>
                                    <div class="border-r border-gray-300 last:border-r-0">
                                        <div class="text-2xl font-bold text-indigo-600"><?php echo e($evaluationStats['ongoing']); ?></div>
                                        <div class="text-xs uppercase text-gray-500 font-medium">Ongoing</div>
                                    </div>
                                    <div>
                                        <div class="text-2xl font-bold text-green-600"><?php echo e($evaluationStats['completed']); ?></div>
                                        <div class="text-xs uppercase text-gray-500 font-medium">Completed</div>
                                    </div>
                                </div>

                                <?php
                                    $completionRate = $evaluationStats['total_students'] > 0 ? 
                                        ($evaluationStats['completed'] / $evaluationStats['total_students']) * 100 : 0;
                                ?>

                                <div class="flex-1 mb-4">
                                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                                        <span class="font-medium">Overall Progress</span>
                                        <span class="font-semibold"><?php echo e(number_format($completionRate, 1)); ?>%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-green-600 h-2.5 rounded-full transition-all" style="width: <?php echo e($completionRate); ?>%"></div>
                                    </div>
                                </div>

                                <button onclick="alert('Coming Soon')" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Manage Evaluations
                                </button>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500">
                                    <p class="font-medium">Evaluation statistics not available</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                    <!-- Bar Chart - Students by Status -->
                    <div class="bg-gray-50 rounded-xl border border-gray-200">
                        <div class="px-5 py-4 bg-white border-b border-gray-200 rounded-t-xl">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                OJT Students by Status
                            </h3>
                        </div>
                        <div class="p-5">
                            <canvas id="studentsBarChart" height="250"></canvas>
                        </div>
                    </div>

                    <!-- Pie Chart - Most Acquired Skills -->
                    <div class="bg-gray-50 rounded-xl border border-gray-200">
                        <div class="px-5 py-4 bg-white border-b border-gray-200 rounded-t-xl">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                                Most Acquired Skills of OJT Students
                            </h3>
                        </div>
                        <div class="p-5">
                            <canvas id="skillsPieChart" height="250"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Line Chart - Weekly Attendance -->
                <div class="bg-gray-50 rounded-xl border border-gray-200 mb-6">
                    <div class="px-5 py-4 bg-white border-b border-gray-200 rounded-t-xl">
                        <h3 class="text-base font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            Weekly Attendance Trend (Last 7 Days)
                        </h3>
                    </div>
                    <div class="p-5">
                        <canvas id="attendanceLineChart" height="100"></canvas>
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 gap-4">
                    <!-- Combined Students and Attendance Card -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200">
                        <!-- Assigned Students Section -->
                        <div class="border-b border-gray-200">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Assigned Students
                                </h3>
                                <a href="<?php echo e(route('supervisor.students')); ?>" class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center">
                                    View All
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        
                        <div class="p-5">
                            <?php if($assignedStudents->count() > 0): ?>
                                <div class="space-y-3">
                                <?php $__currentLoopData = $assignedStudents->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center justify-between p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mr-3 shadow-sm">
                                                <span class="text-white text-sm font-semibold">
                                                    <?php echo e(substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1)); ?><?php echo e(substr($student->schoolInformation->personalInformation->lname ?? '', 0, 1)); ?>

                                                </span>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900 text-sm">
                                                    <?php echo e($student->schoolInformation->personalInformation->fname ?? 'Unknown'); ?> 
                                                    <?php echo e($student->schoolInformation->personalInformation->lname ?? ''); ?>

                                                </p>
                                                <p class="text-xs text-gray-600"><?php echo e($student->student_id); ?></p>
                                                <?php if($student->hte_admin_fname || $student->coordinator_fname): ?>
                                                    <p class="text-xs text-gray-500 mt-0.5">
                                                        Assigned by: 
                                                        <?php if($student->hte_admin_fname): ?>
                                                            <span class="text-purple-600 font-medium"><?php echo e($student->hte_admin_fname); ?></span>
                                                        <?php elseif($student->coordinator_fname): ?>
                                                            <span class="text-green-600 font-medium"><?php echo e($student->coordinator_fname); ?></span>
                                                        <?php endif; ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                                <?php if($student->ojt_status == 'Completed'): ?> bg-green-100 text-green-800
                                                <?php elseif($student->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                                <?php echo e($student->ojt_status); ?>

                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="font-medium">No students assigned yet</p>
                                    <p class="text-sm mt-2">Students will appear here once they are assigned to you.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        </div>

                        <!-- Recent Attendance Section -->
                        <div>
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Recent Attendance
                                </h3>
                                <a href="<?php echo e(route('supervisor.attendance')); ?>" class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center">
                                    View All
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        
                        <div class="p-5">
                            <?php if($recentAttendance->count() > 0): ?>
                                <div class="space-y-3">
                                <?php $__currentLoopData = $recentAttendance->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center justify-between p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mr-3 shadow-sm">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900 text-sm">
                                                    <?php echo e($attendance->ojtInfomation->schoolInformation->personalInformation->fname ?? 'Unknown'); ?> 
                                                    <?php echo e($attendance->ojtInfomation->schoolInformation->personalInformation->lname ?? ''); ?>

                                                </p>
                                                <p class="text-xs text-gray-600">
                                                    <?php echo e(\Carbon\Carbon::parse($attendance->date)->format('M d, Y')); ?>

                                                    <?php if($attendance->time_in): ?>
                                                        - <?php echo e(\Carbon\Carbon::parse($attendance->time_in)->format('H:i')); ?>

                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                                <?php if($attendance->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                                <?php elseif($attendance->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                                <?php elseif($attendance->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                                <?php echo e($attendance->daily_status ?? 'Unknown'); ?>

                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <p class="font-medium">No recent attendance records</p>
                                    <p class="text-sm mt-2">Attendance records will appear here once students start logging their attendance.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Update current time every second
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
        const timeElement = document.getElementById('currentTime');
        if (timeElement) {
            timeElement.textContent = timeString;
        }
    }
    setInterval(updateTime, 1000);

    // Chart 1: Bar Chart - Students by Status
    const studentsBarCtx = document.getElementById('studentsBarChart');
    if (studentsBarCtx) {
        const studentsByStatus = <?php echo json_encode($studentsByStatus ?? [], 15, 512) ?>;
        const statusLabels = Object.keys(studentsByStatus);
        const statusData = Object.values(studentsByStatus);
        
        new Chart(studentsBarCtx, {
            type: 'bar',
            data: {
                labels: statusLabels,
                datasets: [{
                    label: 'Number of Students',
                    data: statusData,
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',   // Green for Ongoing
                        'rgba(59, 130, 246, 0.8)',  // Blue for Completed
                        'rgba(251, 191, 36, 0.8)',  // Yellow for Pending
                        'rgba(239, 68, 68, 0.8)',   // Red for others
                    ],
                    borderColor: [
                        'rgb(34, 197, 94)',
                        'rgb(59, 130, 246)',
                        'rgb(251, 191, 36)',
                        'rgb(239, 68, 68)',
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Chart 2: Pie Chart - Most Acquired Skills
    const skillsPieCtx = document.getElementById('skillsPieChart');
    if (skillsPieCtx) {
        const topSkills = <?php echo json_encode($topSkills ?? [], 15, 512) ?>;
        const skillNames = topSkills.map(item => item.skills_specialization || 'Unknown');
        const skillCounts = topSkills.map(item => item.skill_count);
        
        new Chart(skillsPieCtx, {
            type: 'pie',
            data: {
                labels: skillNames,
                datasets: [{
                    data: skillCounts,
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(251, 191, 36, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                    ],
                    borderColor: [
                        'rgb(34, 197, 94)',
                        'rgb(59, 130, 246)',
                        'rgb(251, 191, 36)',
                        'rgb(168, 85, 247)',
                        'rgb(239, 68, 68)',
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} students (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // Chart 3: Line Chart - Weekly Attendance
    const attendanceLineCtx = document.getElementById('attendanceLineChart');
    if (attendanceLineCtx) {
        const weeklyAttendance = <?php echo json_encode($weeklyAttendance ?? [], 15, 512) ?>;
        const dates = Object.keys(weeklyAttendance);
        const attendanceCounts = Object.values(weeklyAttendance);
        
        // Format dates to be more readable
        const formattedDates = dates.map(date => {
            const d = new Date(date);
            return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        });
        
        new Chart(attendanceLineCtx, {
            type: 'line',
            data: {
                labels: formattedDates,
                datasets: [{
                    label: 'Students Present',
                    data: attendanceCounts,
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: 'rgb(34, 197, 94)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverBackgroundColor: 'rgb(34, 197, 94)',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 13,
                                weight: 'bold'
                            },
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 15
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return `Students Present: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                }
            }
        });
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/dashboard.blade.php ENDPATH**/ ?>