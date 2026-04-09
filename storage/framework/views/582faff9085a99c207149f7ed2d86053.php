

<?php $__env->startSection('content'); ?>
<div id="adminDashboardPage" class="py-6 bg-gray-50 min-h-screen">
    <div class="w-full px-4 sm:px-6 lg:px-8">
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
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center">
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
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center">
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
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center">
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
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>
        </div>

                <!-- Evaluation-Based Forecasting -->
                <div class="bg-white rounded-2xl shadow-sm p-8 mb-6 border border-gray-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 14l3-3 3 2 5-6"></path>
                            </svg>
                            Evaluation-based Forecasting
                        </h3>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="flex items-center gap-2">
                                <label for="adminForecastDateFilter" class="text-xs text-gray-500 whitespace-nowrap">Filter by date:</label>
                                <input type="date" id="adminForecastDateFilter"
                                    class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    value="<?php echo e(date('Y-m-d')); ?>">
                            </div>
                            <div class="flex items-center gap-2 bg-blue-50 border border-blue-200 rounded-lg px-3 py-1.5">
                                <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs text-gray-500">Predicted completed:</span>
                                <span id="adminPredictedCompletedCount" class="text-sm font-bold text-blue-700">&mdash;</span>
                            </div>
                            <span class="text-sm text-gray-500">Evaluated: <?php echo e($evaluationForecast['evaluated_students'] ?? 0); ?></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="border border-gray-200 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-800 mb-3">Company Deployment Forecast</h4>
                            <?php if(!empty($evaluationForecast['company_deployment_forecast'])): ?>
                                <div class="h-72">
                                    <canvas id="adminForecastCompanyLineChart"></canvas>
                                </div>
                                <p class="text-xs text-gray-500 mt-3">Forecast blends evaluation quality, consistency, and data confidence per company.</p>
                            <?php else: ?>
                                <p class="text-sm text-gray-500">No company forecast data yet.</p>
                            <?php endif; ?>
                        </div>

                        <div class="border border-gray-200 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-800 mb-3">Company Skill Signals</h4>
                            <?php if(!empty($evaluationForecast['company_skill_signals'])): ?>
                                <div class="h-72">
                                    <canvas id="adminForecastSkillLineChart"></canvas>
                                </div>
                                <p class="text-xs text-gray-500 mt-3">Signals are based on completed internship evaluations per company.</p>
                            <?php else: ?>
                                <p class="text-sm text-gray-500">No skill signal data yet.</p>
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
                                <a href="<?php echo e(route('students.personal.index')); ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                                    View All
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="p-5">
                            <?php if(count($recentOjts) > 0): ?>
                                <div class="space-y-3">
                                    <?php $__currentLoopData = $recentOjts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ojt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e(route('reports.profile', $ojt->per_id)); ?>" class="flex items-center p-3 bg-white rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center mr-3 shadow-sm flex-shrink-0">
                                                <span class="text-white text-sm font-semibold">
                                                    <?php echo e(strtoupper(substr($ojt->fname, 0, 1))); ?>

                                                </span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-semibold text-gray-900 text-sm truncate"><?php echo e($ojt->fname); ?> <?php echo e($ojt->lname); ?></p>
                                                <p class="text-xs text-gray-600 flex items-center mt-0.5">
                                                    <svg class="w-3 h-3 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                    </svg>
                                                    <?php echo e($ojt->assigned_office ?? 'No Office Assigned'); ?>

                                                </p>
                                            </div>
                                            <div class="text-right flex-shrink-0 ml-2">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                    <?php if($ojt->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                                    <?php elseif($ojt->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                                                    <?php elseif($ojt->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
                                                    <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                                    <?php echo e($ojt->ojt_status ?? 'N/A'); ?>

                                                </span>
                                            </div>
                                        </a>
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
    (function () {
        const raw = <?php echo json_encode($analytics['monthly_registrations']); ?>;
        const monthMap = Array(12).fill(0);
        raw.forEach(r => { const m = parseInt(r.month); if (m >= 1 && m <= 12) monthMap[m - 1] = parseInt(r.count); });
        new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Student Registrations',
                data: monthMap,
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
                    grid: { color: 'rgba(0, 0, 0, 0.1)' }
                },
                x: { grid: { display: false } }
            }
        }
    });
    })();

    // OJT Status Donut Chart
    const statusCtx = document.getElementById('ojtStatusChart').getContext('2d');
    (function () {
        const raw = <?php echo json_encode($analytics['ojt_status_distribution']); ?>;
        const statusLabels = raw.map(r => r.ojt_status);
        const statusData   = raw.map(r => parseInt(r.count));
        const palette = ['rgba(34,197,94,0.8)','rgba(59,130,246,0.8)','rgba(251,191,36,0.8)','rgba(239,68,68,0.8)','rgba(156,163,175,0.8)'];
        new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: statusLabels.map((_, i) => palette[i % palette.length]),
                borderWidth: 3,
                borderColor: '#ffffff',
            }]
        },
        options: { ...chartOptions, cutout: '60%' }
    });
    })();

    // Department Distribution Pie Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    (function () {
        const raw = <?php echo json_encode($analytics['department_distribution']); ?>;
        const deptLabels = raw.map(r => r.department || 'Unknown');
        const deptData   = raw.map(r => parseInt(r.count));
        const palette = ['rgba(147,51,234,0.8)','rgba(59,130,246,0.8)','rgba(34,197,94,0.8)','rgba(251,191,36,0.8)','rgba(156,163,175,0.8)','rgba(249,115,22,0.8)','rgba(236,72,153,0.8)'];
        new Chart(deptCtx, {
        type: 'pie',
        data: {
            labels: deptLabels,
            datasets: [{
                data: deptData,
                backgroundColor: deptLabels.map((_, i) => palette[i % palette.length]),
                borderWidth: 3,
                borderColor: '#ffffff',
            }]
        },
        options: chartOptions
    });
    })();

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

    // ── Predicted Completion Counter ─────────────────────────────────────────
    (function () {
        const STORAGE_KEY = 'admin_forecast_predictions';
        const completedBase  = <?php echo e($metrics['active_ojts'] ?? 0); ?>;
        const totalStudents  = <?php echo e($metrics['total_students'] ?? 0); ?>;

        const dateInput = document.getElementById('adminForecastDateFilter');
        const countEl   = document.getElementById('adminPredictedCompletedCount');
        if (!dateInput || !countEl) return;

        function getStore() { try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}'); } catch { return {}; } }
        function setStore(d) { localStorage.setItem(STORAGE_KEY, JSON.stringify(d)); }

        function computePrediction(dateStr) {
            const d = new Date(dateStr);
            const year = d.getFullYear();
            const startOfYear = new Date(year, 0, 1);
            const endOfYear   = new Date(year, 11, 31);
            const totalDays   = (endOfYear - startOfYear) / 86400000;
            const elapsed     = Math.max(0, (d - startOfYear) / 86400000);
            const ratio       = Math.min(1, elapsed / totalDays);
            const ongoing     = totalStudents - completedBase;
            return Math.min(Math.round(completedBase + ongoing * ratio * 0.85), totalStudents);
        }

        function render(dateStr) {
            const store = getStore();
            const year  = dateStr.slice(0, 4);
            if (store[dateStr] !== undefined) { countEl.textContent = store[dateStr]; return; }
            const sameYearKey = Object.keys(store).find(k => k.startsWith(year));
            if (sameYearKey) { store[dateStr] = store[sameYearKey]; setStore(store); countEl.textContent = store[dateStr]; return; }
            const predicted = computePrediction(dateStr);
            store[dateStr] = predicted;
            setStore(store);
            countEl.textContent = predicted;
        }

        dateInput.addEventListener('change', function () {
            const newDate = dateInput.value;
            if (!newDate) return;
            const store = getStore();
            const newYear = newDate.slice(0, 4);
            if (Object.keys(store).some(k => !k.startsWith(newYear))) setStore({});
            render(newDate);
        });

        render(dateInput.value);
    })();

    // ── Evaluation-Based Forecasting Charts ──────────────────────────────────

    <?php if(!empty($evaluationForecast['company_deployment_forecast']) && count($evaluationForecast['company_deployment_forecast']) > 0): ?>
    (function () {
        const forecastCtx = document.getElementById('adminForecastCompanyLineChart');
        if (!forecastCtx) return;
        const rows = <?php echo json_encode($evaluationForecast['company_deployment_forecast']); ?>;
        new Chart(forecastCtx, {
            type: 'line',
            data: {
                labels: rows.map(r => r.company),
                datasets: [
                    {
                        label: 'Predicted Deployment Fit',
                        data: rows.map(r => Number(r.deployment_score || 0)),
                        borderColor: 'rgba(37,99,235,1)',
                        backgroundColor: 'rgba(37,99,235,0.12)',
                        tension: 0.35, fill: true, pointRadius: 4, pointHoverRadius: 6,
                    },
                    {
                        label: 'Historical Average %',
                        data: rows.map(r => Number(r.historical_avg || 0)),
                        borderColor: 'rgba(5,150,105,1)',
                        backgroundColor: 'rgba(5,150,105,0.08)',
                        tension: 0.35, fill: false, pointRadius: 3, pointHoverRadius: 5,
                    },
                    {
                        label: 'Forecast Confidence %',
                        data: rows.map(r => Number(r.confidence || 0)),
                        borderColor: 'rgba(217,119,6,1)',
                        backgroundColor: 'rgba(217,119,6,0.06)',
                        tension: 0.3, fill: false, pointRadius: 3, pointHoverRadius: 5,
                        borderDash: [6, 4],
                    }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' },
                    tooltip: { callbacks: { label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y}%` } }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, title: { display: true, text: 'Score' } },
                    x: { ticks: { maxRotation: 35, minRotation: 20 } }
                }
            }
        });
    })();
    <?php endif; ?>

    <?php if(!empty($evaluationForecast['company_skill_signals']) && count($evaluationForecast['company_skill_signals']) > 0): ?>
    (function () {
        const skillCtx = document.getElementById('adminForecastSkillLineChart');
        if (!skillCtx) return;
        const rows = <?php echo json_encode($evaluationForecast['company_skill_signals']); ?>;
        new Chart(skillCtx, {
            type: 'line',
            data: {
                labels: rows.map(r => r.company),
                datasets: [
                    {
                        label: 'Evaluation Count',
                        data: rows.map(r => Number(r.evaluations || 0)),
                        borderColor: 'rgba(124,58,237,1)',
                        backgroundColor: 'rgba(124,58,237,0.12)',
                        tension: 0.35, fill: true, pointRadius: 4, pointHoverRadius: 6,
                    },
                    {
                        label: 'Skill Diversity (Top Skills)',
                        data: rows.map(r => Array.isArray(r.top_skills) ? r.top_skills.length : 0),
                        borderColor: 'rgba(245,158,11,1)',
                        backgroundColor: 'rgba(245,158,11,0.08)',
                        tension: 0.35, fill: false, pointRadius: 3, pointHoverRadius: 5,
                    }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top' } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, title: { display: true, text: 'Signal Value' } },
                    x: { ticks: { maxRotation: 35, minRotation: 20 } }
                }
            }
        });
    })();
    <?php endif; ?>

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>