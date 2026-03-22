<?php $__env->startSection('content'); ?>
<div class="py-6 bg-gray-50 min-h-screen">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <!-- Dashboard Header -->
        <div class="mb-6 animate-fade-in-down">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Super Admin Dashboard</h1>
            
            <!-- Search Bar -->
            <form id="dashboardSearchForm" class="relative w-full">
                <!-- Search Icon - Left -->
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                
                <input 
                    type="text" 
                    id="dashboardSearch"
                    name="search"
                    placeholder="Search dashboard (try: users, students, tasks, attendance)..." 
                    class="w-full pl-12 pr-12 py-3 bg-transparent border border-black rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-0 focus:border-black hover:border-black transition-all"
                >
                
                <!-- Microphone Icon - Right -->
                
            </form>
        </div>
        
        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <!-- Total Users Card -->
                    <a href="<?php echo e(route('admin.users')); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-100 hover-lift card-hover cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Users</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['total_users']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">System users</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Total Students Card -->
                    <a href="<?php echo e(route('students.personal.index')); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-200 hover-lift card-hover cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Students</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['total_students']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Registered students</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Active OJTs Card -->
                    <a href="<?php echo e(route('students.personal.index', ['status' => 'Ongoing'])); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-300 hover-lift card-hover cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Active OJTs</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['active_ojts']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Currently ongoing</p>
                            </div>
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Pending Requests Card -->
                    <a href="<?php echo e(route('students.personal.index', ['status' => 'Pending'])); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-400 hover-lift card-hover cursor-pointer hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Pending Requests</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['pending_requests']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Awaiting approval</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
        </div>

                </div>

        <!-- Content with side margins starts here -->
        <div class="mx-4 sm:mx-6 lg:mx-8">
                <!-- Task & Evaluation Management Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                    <!-- Task Management Panel -->
                    <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200 animate-fade-in-left delay-500 hover-lift">
                        <div class="px-5 py-4 border-b border-gray-200 bg-white rounded-t-xl">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                                Task Management
                            </h3>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <?php if(isset($taskStats)): ?>
                                <div class="grid grid-cols-4 gap-4 text-center mb-5">
                                    <div class="border-r border-gray-300 last:border-r-0">
                                        <div class="text-2xl font-bold text-blue-600"><?php echo e($taskStats['pending']); ?></div>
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

                                <a href="<?php echo e(route('admin.tasks')); ?>" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition-colors">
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
                    <div class="bg-gray-50 rounded-xl flex flex-col border border-gray-200 animate-fade-in-right delay-500 hover-lift">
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

                <!-- Recent Activities & System Overview -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                    <!-- Recent Activities -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-left delay-600 hover-lift">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Recent Activities
                                </h3>
                                <a href="<?php echo e(route('admin.users')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                                    View All
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        
                        <div class="p-5">
                            <?php if($recentUsers->count() > 0): ?>
                                <div class="space-y-3">
                                    <?php $__currentLoopData = $recentUsers->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-3 shadow-sm">
                                                <span class="text-white text-sm font-semibold">
                                                    <?php echo e(substr($user->name, 0, 1)); ?>

                                                </span>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-semibold text-gray-900 text-sm"><?php echo e($user->name); ?></p>
                                                <p class="text-xs text-gray-600 flex items-center mt-0.5">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                    <?php echo e($user->role->name ?? 'No Role'); ?>

                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-xs text-gray-500"><?php echo e($user->created_at->diffForHumans()); ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="font-medium">No recent activities</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- System Overview -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-right delay-600 hover-lift">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                System Overview
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="grid grid-cols-1 gap-3">
                        <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-blue-900">Supervisors</p>
                                    <p class="text-sm text-blue-600">Active supervisors</p>
                                </div>
                            </div>
                            <div class="text-3xl font-bold text-blue-600"><?php echo e($metrics['total_supervisors']); ?></div>
                        </div>
                        
                        <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-green-900">Coordinators</p>
                                    <p class="text-sm text-green-600">Active coordinators</p>
                                </div>
                            </div>
                            <div class="text-3xl font-bold text-green-600"><?php echo e($metrics['total_coordinators']); ?></div>
                        </div>
                        
                        <div class="flex items-center justify-between p-4 bg-amber-50 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-amber-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-amber-900">HTE Admins</p>
                                    <p class="text-sm text-amber-600">Active HTE admins</p>
                                </div>
                            </div>
                            <div class="text-3xl font-bold text-amber-600"><?php echo e($metrics['total_hte_admins']); ?></div>
                        </div>
                        
                        <div class="flex items-center justify-between p-4 bg-purple-50 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-purple-900">OJT Students</p>
                                    <p class="text-sm text-purple-600">Total enrolled</p>
                                </div>
                            </div>
                            <div class="text-3xl font-bold text-purple-600"><?php echo e($metrics['total_students']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <!-- Analytics Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <!-- Monthly Registrations Bar Chart -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-700 hover-lift">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Monthly Student Registrations
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="h-64">
                                <canvas id="monthlyRegistrationsChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- OJT Status Distribution Donut Chart -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-700 hover-lift">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                                OJT Status Distribution
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="h-64">
                                <canvas id="ojtStatusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Attendance Heatmap - Full Width -->
                <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 mt-4 animate-fade-in-up delay-750 hover-lift">
                    <div class="px-5 py-4 bg-white border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <div>
                                    <h3 class="text-base font-semibold text-gray-900">Monthly Attendance Heatmap</h3>
                                    <p class="text-sm text-gray-500">Weekday attendance patterns (Mon-Fri)</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button id="prevMonth" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                <span id="currentMonth" class="text-sm font-semibold text-gray-700 min-w-32 text-center"></span>
                                <button id="nextMonth" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div id="attendanceHeatmap" class="overflow-x-auto">
                            <!-- Heatmap will be rendered here -->
                        </div>
                    </div>
                </div>

                <!-- Continue with remaining charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
                    <!-- Department Distribution Pie Chart -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-800 hover-lift">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Students by Department
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="h-64">
                                <canvas id="departmentChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Trends Line Chart -->
                    <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-800 hover-lift">
                        <div class="px-5 py-4 bg-white border-b border-gray-200">
                            <h3 class="text-base font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                Attendance Trends (Last 30 Days)
                            </h3>
                        </div>
                        <div class="p-5">
                            <div class="h-64">
                                <canvas id="attendanceTrendsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        <!-- End Dashboard Content with Margins -->
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Chart configuration with improved styling
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true,
                }
            }
        }
    };

    // Monthly Registrations Bar Chart
    const monthlyCtx = document.getElementById('monthlyRegistrationsChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Student Registrations',
                data: [12, 19, 15, 25, 22, 30, 28, 35, 32, 40, 38, 45],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',   // Jan - Blue
                    'rgba(16, 185, 129, 0.8)',   // Feb - Green
                    'rgba(249, 115, 22, 0.8)',   // Mar - Orange
                    'rgba(139, 92, 246, 0.8)',   // Apr - Purple
                    'rgba(236, 72, 153, 0.8)',   // May - Pink
                    'rgba(14, 165, 233, 0.8)',   // Jun - Sky Blue
                    'rgba(34, 197, 94, 0.8)',    // Jul - Emerald
                    'rgba(251, 146, 60, 0.8)',   // Aug - Amber
                    'rgba(168, 85, 247, 0.8)',   // Sep - Violet
                    'rgba(244, 63, 94, 0.8)',    // Oct - Rose
                    'rgba(6, 182, 212, 0.8)',    // Nov - Cyan
                    'rgba(132, 204, 22, 0.8)'    // Dec - Lime
                ],
                borderColor: [
                    'rgba(59, 130, 246, 1)',
                    'rgba(16, 185, 129, 1)',
                    'rgba(249, 115, 22, 1)',
                    'rgba(139, 92, 246, 1)',
                    'rgba(236, 72, 153, 1)',
                    'rgba(14, 165, 233, 1)',
                    'rgba(34, 197, 94, 1)',
                    'rgba(251, 146, 60, 1)',
                    'rgba(168, 85, 247, 1)',
                    'rgba(244, 63, 94, 1)',
                    'rgba(6, 182, 212, 1)',
                    'rgba(132, 204, 22, 1)'
                ],
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                    }
                },
                x: {
                    grid: {
                        display: false,
                    }
                }
            }
        }
    });

    // OJT Status Donut Chart
    const statusCtx = document.getElementById('ojtStatusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Ongoing', 'Completed', 'Pending', 'Cancelled'],
            datasets: [{
                data: [45, 30, 20, 5],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderWidth: 3,
                borderColor: '#ffffff',
            }]
        },
        options: {
            ...chartOptions,
            cutout: '60%',
        }
    });

    // Department Distribution Pie Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(deptCtx, {
        type: 'pie',
        data: {
            labels: ['Computer Science', 'Information Technology', 'Engineering', 'Business', 'Others'],
            datasets: [{
                data: [35, 25, 20, 15, 5],
                backgroundColor: [
                    'rgba(147, 51, 234, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(156, 163, 175, 0.8)'
                ],
                borderWidth: 3,
                borderColor: '#ffffff',
            }]
        },
        options: chartOptions
    });

    // Attendance Trends Line Chart
    const attendanceCtx = document.getElementById('attendanceTrendsChart').getContext('2d');
    new Chart(attendanceCtx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Present',
                data: [85, 88, 92, 89],
                borderColor: 'rgba(34, 197, 94, 1)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: 'rgba(34, 197, 94, 1)',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
            }, {
                label: 'Late',
                data: [10, 8, 5, 7],
                borderColor: 'rgba(251, 191, 36, 1)',
                backgroundColor: 'rgba(251, 191, 36, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: 'rgba(251, 191, 36, 1)',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
            }, {
                label: 'Absent',
                data: [5, 4, 3, 4],
                borderColor: 'rgba(239, 68, 68, 1)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: 'rgba(239, 68, 68, 1)',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)',
                    }
                },
                x: {
                    grid: {
                        display: false,
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
        }
    });

    // Monthly Attendance Heatmap with Navigation
    let currentMonthIndex = 0;
    let currentYear = new Date().getFullYear();
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    async function createAttendanceHeatmap(monthIndex) {
        const heatmapContainer = document.getElementById('attendanceHeatmap');
        const monthLabel = document.getElementById('currentMonth');
        
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        
        // Update month label
        monthLabel.textContent = `${monthNames[monthIndex]} ${currentYear}`;
        
        // Show loading state
        heatmapContainer.innerHTML = '<div class="text-center py-8"><div class="spinner mx-auto"></div><p class="text-gray-500 mt-4">Loading attendance data...</p></div>';
        
        try {
            // Fetch real data from backend
            const response = await fetch(`/admin/attendance-heatmap?month=${monthIndex + 1}&year=${currentYear}`);
            const data = await response.json();
            
            const attendanceData = data.weeks;
            const totalStudents = data.totalStudents;

            // Generate week labels
            const weeks = [];
            for (let i = 1; i <= attendanceData.length; i++) {
                weeks.push(`Week ${i}`);
            }

            // Function to get color based on attendance percentage (lighter colors)
            function getColor(percentage) {
                if (percentage >= 90) return 'bg-green-200';
                if (percentage >= 80) return 'bg-green-100';
                if (percentage >= 70) return 'bg-yellow-100';
                if (percentage >= 60) return 'bg-orange-100';
                return 'bg-red-100';
            }

            // Build heatmap HTML
            let heatmapHTML = '<div class="inline-block min-w-full">';
            
            // Header row with days
            heatmapHTML += '<div class="flex mb-2">';
            heatmapHTML += '<div class="w-24 flex-shrink-0"></div>';
            days.forEach(day => {
                heatmapHTML += `<div class="flex-1 text-center text-sm font-semibold text-gray-700 px-1">${day.substring(0, 3)}</div>`;
            });
            heatmapHTML += '</div>';

            // Data rows
            weeks.forEach((week, weekIndex) => {
                heatmapHTML += '<div class="flex mb-2 items-center">';
                heatmapHTML += `<div class="w-24 flex-shrink-0 text-sm font-medium text-gray-600 pr-3 text-right">${week}</div>`;
                
                attendanceData[weekIndex].forEach((attendance, dayIndex) => {
                    const colorClass = getColor(attendance);
                    heatmapHTML += `
                        <div class="flex-1 px-1">
                            <div class="${colorClass} rounded hover:scale-110 transition-transform cursor-pointer h-12 flex items-center justify-center text-gray-700 text-sm font-semibold shadow-sm hover:shadow-md animate-fade-in border border-gray-200"
                                 title="${days[dayIndex]}, ${week}: ${attendance}% attendance (${Math.round(attendance * totalStudents / 100)} of ${totalStudents} students)"
                                 data-attendance="${attendance}">
                                ${attendance}%
                            </div>
                        </div>
                    `;
                });
                
                heatmapHTML += '</div>';
            });

            // Legend with total students info
            heatmapHTML += '<div class="mt-6 flex items-center justify-center gap-4 text-sm flex-wrap">';
            heatmapHTML += '<span class="font-semibold text-gray-700">Attendance Rate:</span>';
            heatmapHTML += '<div class="flex items-center gap-2"><div class="w-4 h-4 bg-red-100 rounded border border-gray-300"></div><span class="text-gray-600">&lt;60%</span></div>';
            heatmapHTML += '<div class="flex items-center gap-2"><div class="w-4 h-4 bg-orange-100 rounded border border-gray-300"></div><span class="text-gray-600">60-70%</span></div>';
            heatmapHTML += '<div class="flex items-center gap-2"><div class="w-4 h-4 bg-yellow-100 rounded border border-gray-300"></div><span class="text-gray-600">70-80%</span></div>';
            heatmapHTML += '<div class="flex items-center gap-2"><div class="w-4 h-4 bg-green-100 rounded border border-gray-300"></div><span class="text-gray-600">80-90%</span></div>';
            heatmapHTML += '<div class="flex items-center gap-2"><div class="w-4 h-4 bg-green-200 rounded border border-gray-300"></div><span class="text-gray-600">&gt;90%</span></div>';
            heatmapHTML += `<span class="text-gray-600 ml-4">| Total Students: <strong>${totalStudents}</strong></span>`;
            heatmapHTML += '</div>';

            heatmapHTML += '</div>';
            
            heatmapContainer.innerHTML = heatmapHTML;
        } catch (error) {
            console.error('Error loading attendance heatmap:', error);
            heatmapContainer.innerHTML = '<div class="text-center py-8"><p class="text-red-500">Error loading attendance data. Please try again.</p></div>';
        }
    }

    // Navigation buttons
    document.getElementById('prevMonth').addEventListener('click', function() {
        currentMonthIndex--;
        if (currentMonthIndex < 0) {
            currentMonthIndex = 11;
            currentYear--;
        }
        createAttendanceHeatmap(currentMonthIndex);
    });

    document.getElementById('nextMonth').addEventListener('click', function() {
        currentMonthIndex++;
        if (currentMonthIndex > 11) {
            currentMonthIndex = 0;
            currentYear++;
        }
        createAttendanceHeatmap(currentMonthIndex);
    });

    // Initialize with current month
    const today = new Date();
    currentMonthIndex = today.getMonth();
    currentYear = today.getFullYear();
    createAttendanceHeatmap(currentMonthIndex);

    // Dashboard Search Functionality
    const searchInput = document.getElementById('dashboardSearch');
    const searchForm = document.getElementById('dashboardSearchForm');
    const voiceSearchBtn = document.getElementById('voiceSearchBtn');

    // Store original display values
    const originalDisplays = new Map();

    // Function to perform search/filter
    function performSearch(searchTerm) {
        const term = searchTerm.toLowerCase().trim();
        
        // Get all searchable containers
        const metricCards = document.querySelectorAll('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 > div');
        const taskPanel = document.querySelector('.bg-gray-50.rounded-xl.flex.flex-col.border.border-gray-200.animate-fade-in-left');
        const evaluationPanel = document.querySelector('.bg-gray-50.rounded-xl.flex.flex-col.border.border-gray-200.animate-fade-in-right');
        const recentActivities = document.querySelectorAll('.space-y-3 > div');
        const systemOverviewItems = document.querySelectorAll('.grid.grid-cols-1.gap-3 > div');
        const chartContainers = document.querySelectorAll('.grid.grid-cols-1.lg\\:grid-cols-2.gap-4 > div');

        if (!term) {
            // Show all elements if search is empty
            metricCards.forEach(card => card.style.display = '');
            if (taskPanel) taskPanel.style.display = '';
            if (evaluationPanel) evaluationPanel.style.display = '';
            recentActivities.forEach(item => item.style.display = '');
            systemOverviewItems.forEach(item => item.style.display = '');
            chartContainers.forEach(chart => chart.style.display = '');
            return;
        }

        // Search metric cards (Total Users, Total Students, etc.)
        metricCards.forEach(card => {
            const text = card.textContent.toLowerCase();
            if (text.includes(term)) {
                card.style.display = '';
                card.classList.add('animate-scale-in');
            } else {
                card.style.display = 'none';
            }
        });

        // Search Task Management panel
        if (taskPanel) {
            const taskText = taskPanel.textContent.toLowerCase();
            taskPanel.style.display = taskText.includes(term) ? '' : 'none';
        }

        // Search Evaluation panel
        if (evaluationPanel) {
            const evalText = evaluationPanel.textContent.toLowerCase();
            evaluationPanel.style.display = evalText.includes(term) ? '' : 'none';
        }

        // Search Recent Activities
        recentActivities.forEach(activity => {
            const text = activity.textContent.toLowerCase();
            if (text.includes(term)) {
                activity.style.display = '';
                activity.classList.add('animate-fade-in');
            } else {
                activity.style.display = 'none';
            }
        });

        // Search System Overview items
        systemOverviewItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(term)) {
                item.style.display = '';
                item.classList.add('animate-fade-in');
            } else {
                item.style.display = 'none';
            }
        });

        // Search Chart containers
        chartContainers.forEach(chart => {
            const text = chart.textContent.toLowerCase();
            if (text.includes(term)) {
                chart.style.display = '';
                chart.classList.add('animate-scale-in');
            } else {
                chart.style.display = 'none';
            }
        });

        // Show "No results" message if nothing found
        const allHidden = [...metricCards, ...recentActivities, ...systemOverviewItems, ...chartContainers]
            .every(el => el.style.display === 'none');
        
        if (allHidden && taskPanel?.style.display === 'none' && evaluationPanel?.style.display === 'none') {
            showNoResults(term);
        } else {
            hideNoResults();
        }
    }

    // Show no results message
    function showNoResults(term) {
        let noResultsDiv = document.getElementById('noSearchResults');
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noSearchResults';
            noResultsDiv.className = 'text-center py-12 animate-fade-in';
            noResultsDiv.innerHTML = `
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <p class="text-xl font-semibold text-gray-700 mb-2">No results found</p>
                <p class="text-gray-500">Try searching for: users, students, tasks, evaluations, attendance, or charts</p>
            `;
            document.querySelector('.mx-4.sm\\:mx-6.lg\\:mx-8').appendChild(noResultsDiv);
        }
        noResultsDiv.querySelector('p.text-xl').textContent = `No results found for "${term}"`;
        noResultsDiv.style.display = 'block';
    }

    // Hide no results message
    function hideNoResults() {
        const noResultsDiv = document.getElementById('noSearchResults');
        if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }

    // Handle search form submission
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performSearch(searchInput.value);
    });

    // Real-time search as user types
    let searchTimeout;
    searchInput.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(e.target.value);
        }, 300); // Debounce for better performance
    });

    // Voice search functionality
    voiceSearchBtn.addEventListener('click', function() {
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const recognition = new SpeechRecognition();
            
            recognition.lang = 'en-US';
            recognition.continuous = false;
            recognition.interimResults = false;

            recognition.onstart = function() {
                voiceSearchBtn.classList.add('animate-pulse');
                searchInput.placeholder = 'Listening...';
            };

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                searchInput.value = transcript;
                voiceSearchBtn.classList.remove('animate-pulse');
                searchInput.placeholder = 'Search dashboard (try: users, students, tasks, attendance)...';
                performSearch(transcript); // Automatically perform search
                console.log('Voice input:', transcript);
            };

            recognition.onerror = function(event) {
                console.error('Speech recognition error:', event.error);
                voiceSearchBtn.classList.remove('animate-pulse');
                searchInput.placeholder = 'Search dashboard...';
                alert('Voice search error. Please try again.');
            };

            recognition.onend = function() {
                voiceSearchBtn.classList.remove('animate-pulse');
                searchInput.placeholder = 'Search dashboard...';
            };

            recognition.start();
        } else {
            alert('Voice search is not supported in your browser. Please use Chrome, Edge, or Safari.');
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>