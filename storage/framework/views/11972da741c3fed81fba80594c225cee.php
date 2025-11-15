<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Dashboard Header -->
        <div class="bg-white shadow-md border-b-4 border-green-700 mb-6">
            <div class="px-8 py-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">OJT Student Dashboard</h1>
                        <p class="text-gray-600">Welcome back, <span class="font-semibold text-gray-800"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></span></p>
                    </div>
                    <div class="text-right border-l-2 border-gray-300 pl-6">
                        <p class="text-sm text-gray-600 uppercase tracking-wide"><?php echo e(now()->format('l')); ?></p>
                        <p class="text-lg font-bold text-gray-900"><?php echo e(now()->format('F j, Y')); ?></p>
                        <p class="text-xl font-semibold text-green-700" id="currentTime"><?php echo e(now()->format('g:i A')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Hours Completed -->
            <div class="bg-white shadow-md border-l-4 border-green-700">
                <div class="px-6 py-5">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold text-gray-600 uppercase tracking-wider">Hours Completed</p>
                        <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-gray-900 mb-1"><?php echo e($ojt ? $ojt->hours_rendered ?? 0 : 0); ?></p>
                    <p class="text-sm text-gray-600">of <?php echo e($ojt ? $ojt->required_ojt_hours ?? 500 : 500); ?> required hours</p>
                </div>
            </div>

            <!-- Tasks Completed -->
            <div class="bg-white shadow-md border-l-4 border-green-700">
                <div class="px-6 py-5">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold text-gray-600 uppercase tracking-wider">Tasks Completed</p>
                        <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-4xl font-bold text-gray-900 mb-1"><?php echo e($taskStats['completed']); ?></p>
                    <p class="text-sm text-gray-600">of <?php echo e($taskStats['total']); ?> total tasks</p>
                </div>
            </div>

            <!-- Days Remaining -->
            <div class="bg-white shadow-md border-l-4 border-orange-600">
                <div class="px-6 py-5">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold text-gray-600 uppercase tracking-wider">Days Remaining</p>
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <?php
                        $startDate = $ojt && $ojt->start_date ? $ojt->start_date : now();
                        $endDate = $ojt && $ojt->end_date ? $ojt->end_date : now()->addDays(90);
                        $daysRemaining = max(0, round(now()->diffInDays($endDate, false)));
                    ?>
                    <p class="text-4xl font-bold text-gray-900 mb-1"><?php echo e($daysRemaining); ?></p>
                    <p class="text-sm text-gray-600">until program completion</p>
                </div>
            </div>

            <!-- Progress -->
            <div class="bg-white shadow-md border-l-4 border-purple-700">
                <div class="px-6 py-5">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-xs font-bold text-gray-600 uppercase tracking-wider">Overall Progress</p>
                        <svg class="w-8 h-8 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <?php
                        $progress = $ojt && $ojt->required_ojt_hours > 0 ? ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100 : 0;
                    ?>
                    <p class="text-4xl font-bold text-gray-900 mb-1"><?php echo e(number_format($progress, 0)); ?>%</p>
                    <p class="text-sm text-gray-600">program completion</p>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- My Tasks Status -->
            <div class="bg-white shadow-md border-t-4 border-green-700">
                <div class="px-6 py-4 border-b-2 border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 uppercase tracking-wide">Task Status Overview</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center py-6">
                        <div class="relative" style="width: 260px; height: 260px;">
                            <canvas id="tasksChart"></canvas>
                        </div>
                    </div>
                    <div class="flex items-center justify-center mt-6 gap-8 border-t-2 border-gray-200 pt-4">
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 bg-green-700"></div>
                            <span class="text-sm font-semibold text-gray-700">Completed</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 bg-orange-600"></div>
                            <span class="text-sm font-semibold text-gray-700">In Progress</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weekly Hours Log -->
            <div class="bg-white shadow-md border-t-4 border-green-700">
                <div class="px-6 py-4 border-b-2 border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 uppercase tracking-wide">Weekly Hours Log</h3>
                </div>
                <div class="p-6">
                    <div class="relative" style="height: 300px;">
                        <canvas id="hoursChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Attendance Management -->
            <div class="bg-white shadow-md border-t-4 border-green-700">
                <div class="px-6 py-4 border-b-2 border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 uppercase tracking-wide">Attendance</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="<?php echo e(route('ojt.attendance')); ?>" class="block w-full px-4 py-3 bg-gray-50 hover:bg-gray-100 border-l-4 border-green-700 transition-colors duration-150">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-green-700 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="font-bold text-gray-900">Check In/Out</p>
                                    <p class="text-xs text-gray-600">Record your attendance</p>
                                </div>
                            </div>
                        </a>
                        <a href="<?php echo e(route('ojt.attendance.print')); ?>" class="block w-full px-4 py-3 bg-gray-50 hover:bg-gray-100 border-l-4 border-green-700 transition-colors duration-150">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-green-700 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                </svg>
                                <div>
                                    <p class="font-bold text-gray-900">Print DTR</p>
                                    <p class="text-xs text-gray-600">Download time records</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Task Management -->
            <div class="bg-white shadow-md border-t-4 border-purple-700">
                <div class="px-6 py-4 border-b-2 border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 uppercase tracking-wide">Tasks</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="<?php echo e(route('ojt.tasks')); ?>" class="block w-full px-4 py-3 bg-gray-50 hover:bg-gray-100 border-l-4 border-purple-700 transition-colors duration-150">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-purple-700 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                <div>
                                    <p class="font-bold text-gray-900">View My Tasks</p>
                                    <p class="text-xs text-gray-600">Manage your assignments</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- My Evaluation -->
            <div class="bg-white shadow-md border-t-4 border-orange-600">
                <div class="px-6 py-4 border-b-2 border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 uppercase tracking-wide">Evaluation</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="<?php echo e(route('ojt.evaluation')); ?>" class="block w-full px-4 py-3 bg-gray-50 hover:bg-gray-100 border-l-4 border-orange-600 transition-colors duration-150">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-orange-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                                <div>
                                    <p class="font-bold text-gray-900">View My Evaluation</p>
                                    <p class="text-xs text-gray-600">Check your performance</p>
                                </div>
                            </div>
                        </a>
                    </div>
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

    // Tasks Donut Chart
    const tasksCtx = document.getElementById('tasksChart').getContext('2d');
    const completedTasks = <?php echo e($taskStats['completed']); ?>;
    const inProgressTasks = <?php echo e($taskStats['in_progress'] + $taskStats['assigned'] + $taskStats['submitted']); ?>;
    
    new Chart(tasksCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress'],
            datasets: [{
                data: [completedTasks, inProgressTasks],
                backgroundColor: ['#15803d', '#ea580c'],
                borderWidth: 3,
                borderColor: '#ffffff',
                cutout: '65%'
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
                    enabled: true,
                    backgroundColor: '#1f2937',
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    padding: 12,
                    cornerRadius: 4
                }
            }
        }
    });

    // Weekly Hours Bar Chart
    const hoursCtx = document.getElementById('hoursChart').getContext('2d');
    
    // Get weekly hours data (last 4 weeks)
    <?php
        $weeklyHours = [];
        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = now()->subWeeks($i)->startOfWeek();
            $endOfWeek = now()->subWeeks($i)->endOfWeek();
            
            $hours = \App\Models\DailyTimeRecord::where('student_id', $student->student_id)
                ->whereBetween('date', [$startOfWeek, $endOfWeek])
                ->sum('total_hours') ?? 0;
            
            $weeklyHours[] = round($hours, 1);
        }
    ?>
    
    new Chart(hoursCtx, {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Hours',
                data: <?php echo json_encode($weeklyHours, 15, 512) ?>,
                backgroundColor: '#15803d',
                borderColor: '#15803d',
                borderWidth: 2,
                borderRadius: 4,
                barThickness: 50
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 60,
                    ticks: {
                        stepSize: 15,
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#374151'
                    },
                    grid: {
                        display: true,
                        color: '#e5e7eb',
                        lineWidth: 1
                    },
                    border: {
                        display: true,
                        color: '#9ca3af'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#374151'
                    },
                    grid: {
                        display: false
                    },
                    border: {
                        display: true,
                        color: '#9ca3af'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: '#1f2937',
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    padding: 12,
                    cornerRadius: 4,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' hours';
                        }
                    }
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/ojt/dashboard.blade.php ENDPATH**/ ?>