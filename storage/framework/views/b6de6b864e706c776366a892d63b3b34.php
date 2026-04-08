<?php $__env->startSection('content'); ?>
<div id="adminDashboardPage" class="bg-gray-50 min-h-screen">
    <!-- Main Dashboard Container -->
    <div class="bg-white overflow-hidden">
        <!-- Dashboard Header with Search -->
        <div class="px-6 pt-6 pb-4 max-w-7xl mx-auto">
            <h1 class="text-2xl font-bold text-black mb-4">Coordinator Dashboard</h1>
        </div>
        <!-- Dashboard Content -->
        <div class="px-6 py-6 max-w-7xl mx-auto">

                <!-- Key Metrics Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <!-- Total Students -->
                    <a href="<?php echo e(route('coordinator.students')); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md" data-dashboard-search-item data-dashboard-search-label="Total Students">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Students</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['total_students']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Registered students</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Ongoing OJT Students -->
                    <a href="<?php echo e(route('coordinator.students', ['status' => 'Ongoing'])); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md" data-dashboard-search-item data-dashboard-search-label="Ongoing OJT Students">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Ongoing OJT Students</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['ongoing_students']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Currently active</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Partner Companies -->
                    <a href="<?php echo e(route('coordinator.offices')); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md" data-dashboard-search-item data-dashboard-search-label="Partner Companies">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Partner Companies</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['partner_companies']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Active partners</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                        </div>
                    </a>

                    <!-- Pending Students -->
                    <a href="<?php echo e(route('coordinator.students', ['status' => 'Pending'])); ?>" class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 cursor-pointer hover:shadow-md" data-dashboard-search-item data-dashboard-search-label="Pending Students">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Pending Students</p>
                                <p class="text-3xl font-bold text-gray-900"><?php echo e($metrics['pending_students']); ?></p>
                                <p class="text-xs text-gray-500 mt-1">Awaiting assignment</p>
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
                <div class="bg-white rounded-2xl shadow-sm p-8 mb-6" data-dashboard-search-item data-dashboard-search-label="Evaluation-based">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 14l3-3 3 2 5-6"></path>
                            </svg>
                            Evaluation-based
                        </h3>
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Date filter -->
                            <div class="flex items-center gap-2">
                                <label for="forecastDateFilter" class="text-xs text-gray-500 whitespace-nowrap">Filter by date:</label>
                                <input type="date" id="forecastDateFilter"
                                    class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    value="<?php echo e(date('Y-m-d')); ?>">
                            </div>
                            <!-- Predicted completed count -->
                            <div class="flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-3 py-1.5">
                                <svg class="w-4 h-4 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs text-gray-500">Predicted completed:</span>
                                <span id="predictedCompletedCount" class="text-sm font-bold text-green-700">—</span>
                            </div>
                            <span class="text-sm text-gray-500">Evaluated: <?php echo e($evaluationForecast['evaluated_students'] ?? 0); ?></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="border border-gray-200 rounded-xl p-4">
                            <h4 class="text-sm font-semibold text-gray-800 mb-3">Company Deployment Forecast</h4>
                            <?php if(!empty($evaluationForecast['company_deployment_forecast'])): ?>
                                <div class="h-72">
                                    <canvas id="forecastCompanyLineChart"></canvas>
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
                                    <canvas id="forecastSkillLineChart"></canvas>
                                </div>
                                <p class="text-xs text-gray-500 mt-3">Signals are based on completed internship evaluations per company.</p>
                            <?php else: ?>
                                <p class="text-sm text-gray-500">No skill-signal data yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Student Distributions + Skills Distribution -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

                <!-- Recent Student Distributions -->
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden" data-dashboard-search-item data-dashboard-search-label="Recent Student Distributions">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Recent Student Distributions
                        </h3>
                        <a href="<?php echo e(route('coordinator.students.personal.index')); ?>" class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center">
                            View All
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    
                    <?php if(isset($recentStudents) && $recentStudents->count() > 0): ?>
                        <div class="p-4 space-y-3 max-h-96 overflow-y-auto">
                            <?php $__currentLoopData = $recentStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $perId = $student->schoolInformation?->personalInformation?->per_id; ?>
                                <a href="<?php echo e($perId ? route('reports.profile', $perId) : '#'); ?>" class="flex items-start p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200 border border-gray-200">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <span class="text-green-700 text-sm font-semibold">
                                                <?php echo e(strtoupper(substr($student->schoolInformation?->personalInformation?->fname ?? 'S', 0, 1))); ?>

                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-gray-900 truncate">
                                                <?php if($student->schoolInformation && $student->schoolInformation->personalInformation): ?>
                                                    <?php echo e($student->schoolInformation->personalInformation->fname); ?> 
                                                    <?php echo e($student->schoolInformation->personalInformation->lname); ?>

                                                <?php else: ?>
                                                    Unknown Student
                                                <?php endif; ?>
                                            </p>
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                <?php echo e($student->ojt_status == 'Completed' ? 'bg-green-100 text-green-800' : 
                                                   ($student->ojt_status == 'Ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); ?>">
                                                <?php echo e($student->ojt_status); ?>

                                            </span>
                                        </div>
                                        <div class="mt-1 flex items-center text-xs text-gray-600">
                                            <?php if($student->assigned_office): ?>
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                                <span class="font-medium"><?php echo e($student->assigned_office); ?></span>
                                            <?php else: ?>
                                                <span class="text-gray-400 italic">No office assigned</span>
                                            <?php endif; ?>
                                            <?php if($student->supervisor_fname && $student->supervisor_fname != 'Not Assigned'): ?>
                                                <span class="mx-2">•</span>
                                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                <span><?php echo e($student->supervisor_fname); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="mt-1 text-xs text-gray-400">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Updated <?php echo e($student->updated_at->diffForHumans()); ?>

                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12 text-gray-500 px-6">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <p class="font-medium">No student distributions yet</p>
                            <p class="text-sm mt-2">Start assigning students to offices and supervisors to see activities here.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Skills Distribution Chart -->
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden lg:col-span-2" data-dashboard-search-item data-dashboard-search-label="Skills Distribution Among OJT Students">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                            </svg>
                            Skills Distribution Among OJT Students
                        </h3>
                        <span class="text-sm text-gray-500">Based on student profiles</span>
                    </div>
                    
                    <?php if(!empty($skillsData) && isset($skillsData['skills']) && count($skillsData['skills']) > 0): ?>
                        <div class="p-6">
                            <!-- Bar Chart -->
                            <div class="mb-6">
                                <canvas id="skillsBarChart" style="max-height: 400px;"></canvas>
                            </div>
                            
                            <!-- Stats Summary -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-6 border-t border-gray-200">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-green-600"><?php echo e($skillsData['total_students']); ?></p>
                                    <p class="text-xs text-gray-600 mt-1">Total Students</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-blue-600"><?php echo e(count($skillsData['skills'])); ?></p>
                                    <p class="text-xs text-gray-600 mt-1">Unique Skills</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-purple-600"><?php echo e(max($skillsData['skills'])); ?></p>
                                    <p class="text-xs text-gray-600 mt-1">Most Common</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-orange-600"><?php echo e(number_format(array_sum($skillsData['skills']) / count($skillsData['skills']), 1)); ?></p>
                                    <p class="text-xs text-gray-600 mt-1">Avg per Skill</p>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12 text-gray-500 px-6">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path>
                                </svg>
                            </div>
                            <p class="font-medium">No skills data available</p>
                            <p class="text-sm mt-2">Skills data will appear once students add their skills in their profiles.</p>
                        </div>
                    <?php endif; ?>
                </div>

                </div><!-- end grid: Recent Student Distributions + Skills Distribution -->

                <!-- Office Distribution and Status Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Office Distribution Pie Chart -->
                    <div class="bg-white rounded-2xl shadow-sm p-8" data-dashboard-search-item data-dashboard-search-label="Students by Office">
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Students by Office
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Distribution across offices</p>
                        </div>
                        
                        <?php if(!empty($officeData) && isset($officeData['offices']) && count($officeData['offices']) > 0): ?>
                            <div class="flex items-center justify-center mb-4">
                                <div style="max-width: 350px; max-height: 350px;">
                                    <canvas id="officePieChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="space-y-2 max-h-48 overflow-y-auto">
                                    <?php $__currentLoopData = $officeData['offices']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $count = $officeData['counts'][$index];
                                            $percentage = ($count / $officeData['total']) * 100;
                                        ?>
                                        <div class="flex items-center justify-between text-sm">
                                            <div class="flex items-center">
                                                <div class="w-3 h-3 rounded mr-2" id="office-legend-<?php echo e($index); ?>"></div>
                                                <span class="text-gray-700"><?php echo e($office); ?></span>
                                            </div>
                                            <span class="font-semibold text-gray-900"><?php echo e($count); ?> (<?php echo e(number_format($percentage, 1)); ?>%)</span>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-12 text-gray-500">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <p class="font-medium">No office data</p>
                                <p class="text-sm mt-2">Assign students to offices</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- OJT Status Doughnut Chart -->
                    <div class="bg-white rounded-2xl shadow-sm p-8" data-dashboard-search-item data-dashboard-search-label="OJT Status Distribution">
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                OJT Status Distribution
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Pending, Ongoing, and Completed</p>
                        </div>
                        
                        <?php if(!empty($statusData) && isset($statusData['statuses']) && count($statusData['statuses']) > 0): ?>
                            <div class="flex items-center justify-center mb-4">
                                <div style="max-width: 350px; max-height: 350px;">
                                    <canvas id="statusDoughnutChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="grid grid-cols-3 gap-4 text-center">
                                    <?php $__currentLoopData = $statusData['statuses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $count = $statusData['counts'][$index];
                                            $percentage = ($count / $statusData['total']) * 100;
                                            $colorClass = $status == 'Completed' ? 'text-green-600' : 
                                                         ($status == 'Ongoing' ? 'text-blue-600' : 'text-yellow-600');
                                        ?>
                                        <div>
                                            <p class="text-2xl font-bold <?php echo e($colorClass); ?>"><?php echo e($count); ?></p>
                                            <p class="text-xs text-gray-600 mt-1"><?php echo e($status); ?></p>
                                            <p class="text-xs text-gray-500">(<?php echo e(number_format($percentage, 1)); ?>%)</p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-12 text-gray-500">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <p class="font-medium">No status data</p>
                                <p class="text-sm mt-2">Student status will appear here</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

        </div>
    </div>
</div>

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
        document.getElementById('currentTime').textContent = timeString;
    }
    setInterval(updateTime, 1000);

    // Evaluation Forecast Line Chart (deployment-focused by company)
    <?php if(!empty($evaluationForecast['company_deployment_forecast']) && count($evaluationForecast['company_deployment_forecast']) > 0): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const forecastCtx = document.getElementById('forecastCompanyLineChart');
        if (!forecastCtx) return;

        const rows = <?php echo json_encode($evaluationForecast['company_deployment_forecast']); ?>;
        const labels = rows.map(r => r.company);
        const deploymentScores = rows.map(r => Number(r.deployment_score || 0));
        const historicalAverages = rows.map(r => Number(r.historical_avg || 0));
        const confidenceScores = rows.map(r => Number(r.confidence || 0));

        new Chart(forecastCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Predicted Deployment Fit',
                        data: deploymentScores,
                        borderColor: 'rgba(37, 99, 235, 1)',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Historical Average %',
                        data: historicalAverages,
                        borderColor: 'rgba(5, 150, 105, 1)',
                        backgroundColor: 'rgba(5, 150, 105, 0.08)',
                        tension: 0.35,
                        fill: false,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                    },
                    {
                        label: 'Forecast Confidence %',
                        data: confidenceScores,
                        borderColor: 'rgba(217, 119, 6, 1)',
                        backgroundColor: 'rgba(217, 119, 6, 0.06)',
                        tension: 0.3,
                        fill: false,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        borderDash: [6, 4],
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y}%`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Score',
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 35,
                            minRotation: 20,
                        }
                    }
                }
            }
        });
    });
    <?php endif; ?>

    // Company Skill Signals Line Chart
    <?php if(!empty($evaluationForecast['company_skill_signals']) && count($evaluationForecast['company_skill_signals']) > 0): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const skillCtx = document.getElementById('forecastSkillLineChart');
        if (!skillCtx) return;

        const rows = <?php echo json_encode($evaluationForecast['company_skill_signals']); ?>;
        const labels = rows.map(r => r.company);
        const evaluationCounts = rows.map(r => Number(r.evaluations || 0));
        const skillDiversity = rows.map(r => Array.isArray(r.top_skills) ? r.top_skills.length : 0);

        new Chart(skillCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Evaluation Count',
                        data: evaluationCounts,
                        borderColor: 'rgba(124, 58, 237, 1)',
                        backgroundColor: 'rgba(124, 58, 237, 0.12)',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Skill Diversity (Top Skills)',
                        data: skillDiversity,
                        borderColor: 'rgba(245, 158, 11, 1)',
                        backgroundColor: 'rgba(245, 158, 11, 0.08)',
                        tension: 0.35,
                        fill: false,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        title: {
                            display: true,
                            text: 'Signal Value',
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 35,
                            minRotation: 20,
                        }
                    }
                }
            }
        });
    });
    <?php endif; ?>

    // Skills Bar Chart
    <?php if(!empty($skillsData) && isset($skillsData['skills']) && count($skillsData['skills']) > 0): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('skillsBarChart');
        
        // Prepare data
        const labels = <?php echo json_encode(array_keys($skillsData['skills'])); ?>;
        const data = <?php echo json_encode(array_values($skillsData['skills'])); ?>;
        const totalStudents = <?php echo e($skillsData['total_students']); ?>;
        
        // Generate different colors for each bar
        const colorPalette = [
            'rgba(16, 185, 129, 0.8)',   // Green
            'rgba(59, 130, 246, 0.8)',   // Blue
            'rgba(168, 85, 247, 0.8)',   // Purple
            'rgba(249, 115, 22, 0.8)',   // Orange
            'rgba(236, 72, 153, 0.8)',   // Pink
            'rgba(234, 179, 8, 0.8)',    // Yellow
            'rgba(239, 68, 68, 0.8)',    // Red
            'rgba(20, 184, 166, 0.8)',   // Teal
            'rgba(139, 92, 246, 0.8)',   // Violet
            'rgba(34, 197, 94, 0.8)',    // Emerald
            'rgba(251, 146, 60, 0.8)',   // Amber
            'rgba(244, 63, 94, 0.8)',    // Rose
        ];
        
        const hoverColorPalette = [
            'rgba(16, 185, 129, 1)',     // Green
            'rgba(59, 130, 246, 1)',     // Blue
            'rgba(168, 85, 247, 1)',     // Purple
            'rgba(249, 115, 22, 1)',     // Orange
            'rgba(236, 72, 153, 1)',     // Pink
            'rgba(234, 179, 8, 1)',      // Yellow
            'rgba(239, 68, 68, 1)',      // Red
            'rgba(20, 184, 166, 1)',     // Teal
            'rgba(139, 92, 246, 1)',     // Violet
            'rgba(34, 197, 94, 1)',      // Emerald
            'rgba(251, 146, 60, 1)',     // Amber
            'rgba(244, 63, 94, 1)',      // Rose
        ];
        
        // Assign colors to each bar
        const backgroundColors = data.map((_, index) => colorPalette[index % colorPalette.length]);
        const hoverColors = data.map((_, index) => hoverColorPalette[index % hoverColorPalette.length]);
        
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Students',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(color => color.replace('0.8', '1')),
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: hoverColors,
                    hoverBorderColor: hoverColors
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 13,
                                weight: '500'
                            },
                            padding: 15,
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
                                const label = context.dataset.label || '';
                                const value = context.parsed.y || 0;
                                const percentage = ((value / totalStudents) * 100).toFixed(1);
                                return label + ': ' + value + ' students (' + percentage + '%)';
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
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        title: {
                            display: true,
                            text: 'Number of Students',
                            font: {
                                size: 13,
                                weight: '600'
                            },
                            padding: 10
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11
                            },
                            maxRotation: 45,
                            minRotation: 45
                        },
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        title: {
                            display: true,
                            text: 'Skills',
                            font: {
                                size: 13,
                                weight: '600'
                            },
                            padding: 10
                        }
                    }
                }
            }
        });
    });
    <?php endif; ?>

    // Office Distribution Pie Chart
    <?php if(!empty($officeData) && isset($officeData['offices']) && count($officeData['offices']) > 0): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('officePieChart');
        
        const labels = <?php echo json_encode($officeData['offices']); ?>;
        const data = <?php echo json_encode($officeData['counts']); ?>;
        
        const colors = [
            '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
            '#EC4899', '#14B8A6', '#F97316', '#6366F1', '#84CC16'
        ];
        
        const chart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' students (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
        
        // Update legend colors
        labels.forEach((label, index) => {
            const legendElement = document.getElementById('office-legend-' + index);
            if (legendElement) {
                legendElement.style.backgroundColor = colors[index];
            }
        });
    });
    <?php endif; ?>

    // OJT Status Doughnut Chart
    <?php if(!empty($statusData) && isset($statusData['statuses']) && count($statusData['statuses']) > 0): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('statusDoughnutChart');
        
        const labels = <?php echo json_encode($statusData['statuses']); ?>;
        const data = <?php echo json_encode($statusData['counts']); ?>;
        const total = <?php echo e($statusData['total']); ?>;
        
        // Status-specific colors
        const statusColors = {
            'Pending': '#F59E0B',
            'Ongoing': '#3B82F6',
            'Completed': '#10B981'
        };
        
        const colors = labels.map(status => statusColors[status] || '#6B7280');
        
        // Plugin to display text in center
        const centerTextPlugin = {
            id: 'centerText',
            beforeDraw: function(chart) {
                const width = chart.width;
                const height = chart.height;
                const ctx = chart.ctx;
                ctx.restore();
                
                const fontSize = (height / 114).toFixed(2);
                ctx.font = 'bold ' + fontSize + "em sans-serif";
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#1F2937";
                
                const text = total;
                const textX = Math.round((width - ctx.measureText(text).width) / 2);
                const textY = height / 2 - 10;
                
                ctx.fillText(text, textX, textY);
                
                // Add label below number
                ctx.font = (fontSize * 0.5) + "em sans-serif";
                ctx.fillStyle = "#6B7280";
                const labelText = "Total";
                const labelX = Math.round((width - ctx.measureText(labelText).width) / 2);
                const labelY = height / 2 + 15;
                ctx.fillText(labelText, labelX, labelY);
                
                ctx.save();
            }
        };
        
        const chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '65%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return label + ': ' + value + ' students (' + percentage + '%)';
                            }
                        }
                    }
                }
            },
            plugins: [centerTextPlugin]
        });
    });
    <?php endif; ?>

    // Predicted Completed Students — date filter with localStorage persistence
    (function () {
        const STORAGE_KEY = 'coord_forecast_predictions';
        const evaluatedCount = <?php echo e($evaluationForecast['evaluated_students'] ?? 0); ?>;
        const completedBase = <?php echo e(collect($statusData['counts'] ?? [])->sum() > 0 ? (collect($statusData['statuses'] ?? [])->search('Completed') !== false ? ($statusData['counts'][collect($statusData['statuses'] ?? [])->search('Completed')] ?? 0) : 0) : 0); ?>;
        const totalStudents = <?php echo e($metrics['total_students'] ?? 0); ?>;

        const dateInput = document.getElementById('forecastDateFilter');
        const countEl   = document.getElementById('predictedCompletedCount');

        function getStore() {
            try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}'); } catch { return {}; }
        }
        function setStore(data) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        }

        function computePrediction(dateStr) {
            // Simple linear projection: estimate completions by selected date
            // based on ratio of days elapsed in the year vs total days in year
            const d = new Date(dateStr);
            const year = d.getFullYear();
            const startOfYear = new Date(year, 0, 1);
            const endOfYear   = new Date(year, 11, 31);
            const totalDays   = (endOfYear - startOfYear) / 86400000;
            const elapsed     = Math.max(0, (d - startOfYear) / 86400000);
            const ratio       = Math.min(1, elapsed / totalDays);

            // Blend: current completed + projected remaining from ongoing
            const ongoing = totalStudents - completedBase;
            const projected = Math.round(completedBase + ongoing * ratio * 0.85);
            return Math.min(projected, totalStudents);
        }

        function render(dateStr) {
            const store = getStore();
            const year  = dateStr.slice(0, 4);

            // If we have a stored value for this exact date, show it
            if (store[dateStr] !== undefined) {
                countEl.textContent = store[dateStr];
                return;
            }

            // Check if any stored entry exists for the same year
            const sameYearKey = Object.keys(store).find(k => k.startsWith(year));
            if (sameYearKey) {
                // Persist last stored value from same year
                countEl.textContent = store[sameYearKey];
                // Also store under current date so it persists on revisit
                store[dateStr] = store[sameYearKey];
                setStore(store);
                return;
            }

            // No stored value for this year — compute fresh and store
            const predicted = computePrediction(dateStr);
            store[dateStr] = predicted;
            setStore(store);
            countEl.textContent = predicted;
        }

        function onDateChange() {
            const newDate = dateInput.value;
            if (!newDate) return;

            const store   = getStore();
            const newYear = newDate.slice(0, 4);

            // Find if there's a stored entry from a DIFFERENT year
            const otherYearKey = Object.keys(store).find(k => !k.startsWith(newYear));
            if (otherYearKey) {
                // Switching to a different year — clear all stored predictions and recalculate
                setStore({});
            }

            render(newDate);
        }

        dateInput.addEventListener('change', onDateChange);

        // Init on page load
        document.addEventListener('DOMContentLoaded', function () {
            render(dateInput.value);
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/coordinator/dashboard.blade.php ENDPATH**/ ?>