<?php $__env->startSection('content'); ?>
<?php
    // Calculate metrics for search functionality with proper null checks
    $startDate = $ojt && $ojt->ojt_start_date ? $ojt->ojt_start_date : now();
    $endDate = $ojt && $ojt->ojt_end_date ? $ojt->ojt_end_date : now()->addDays(90);
    $daysRemaining = max(0, round(now()->diffInDays($endDate, false)));
    
    // Calculate progress with proper null checks
    $hoursRendered = $ojt ? ($ojt->hours_rendered ?? 0) : 0;
    $requiredHours = $ojt ? ($ojt->required_ojt_hours ?? 500) : 500;
    $progress = $requiredHours > 0 ? ($hoursRendered / $requiredHours) * 100 : 0;
    $progress = min(100, $progress); // Cap at 100%
?>

<div class="py-6 bg-gray-50 min-h-screen">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <!-- Dashboard Header -->
        <div class="mb-6 animate-fade-in-down">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">OJT Student Dashboard</h1>
            <p class="text-gray-600 mb-4">Welcome back, <span class="font-semibold text-gray-800"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></span></p>
            
            <!-- Search Bar -->
            <div class="w-full">
                <div class="relative">
                    <input type="text" 
                           id="dashboardSearch" 
                           placeholder="Search tasks, hours, or activities..." 
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <svg class="absolute left-3 top-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <div id="searchResults" class="hidden mt-2 bg-white border border-gray-200 rounded-lg shadow-lg max-h-96 overflow-y-auto"></div>
            </div>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Hours Completed Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-100 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Hours Completed</p>
                        <?php
                            $hours = floor($hoursRendered);
                            $minutes = round(($hoursRendered - $hours) * 60);
                        ?>
                        <p class="text-3xl font-bold text-gray-900">
                            <?php echo e($hours); ?><span class="text-xl">h</span> 
                            <?php if($minutes > 0): ?>
                                <?php echo e($minutes); ?><span class="text-xl">m</span>
                            <?php endif; ?>
                        </p>
                        <p class="text-xs text-gray-500 mt-1">of <?php echo e($requiredHours); ?> hours required</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tasks Completed Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-200 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Tasks Completed</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo e($taskStats['completed']); ?></p>
                        <p class="text-xs text-gray-500 mt-1">of <?php echo e($taskStats['total']); ?> total tasks</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Days Remaining Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-300 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Days Remaining</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo e($daysRemaining); ?></p>
                        <p class="text-xs text-gray-500 mt-1">until completion</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Overall Progress Card -->
            <div class="bg-gray-50 rounded-xl p-5 hover:bg-gray-100 transition-all duration-200 border border-gray-200 animate-fade-in-up delay-400 hover-lift card-hover">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Overall Progress</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo e(number_format($progress, 0)); ?>%</p>
                        <p class="text-xs text-gray-500 mt-1">program completion</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        </div>

        <!-- Content with side margins starts here -->
        <div class="mx-4 sm:mx-6 lg:mx-8">

            <!-- Analytics Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <!-- Task Status Donut Chart -->
                <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-700 hover-lift">
                    <div class="px-5 py-4 bg-white border-b border-gray-200">
                        <h3 class="text-base font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            Task Status Distribution
                        </h3>
                    </div>
                    <div class="p-5">
                        <div class="h-64">
                            <canvas id="tasksChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Weekly Hours Bar Chart -->
                <div class="bg-gray-50 overflow-hidden rounded-xl border border-gray-200 animate-fade-in-up delay-700 hover-lift">
                    <div class="px-5 py-4 bg-white border-b border-gray-200">
                        <h3 class="text-base font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Weekly Hours Log
                        </h3>
                    </div>
                    <div class="p-5">
                        <div class="h-64">
                            <canvas id="hoursChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Dashboard Search Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('dashboardSearch');
        const searchResults = document.getElementById('searchResults');
        
        // Searchable content
        const searchableData = {
            metrics: [
                { title: 'Hours Completed', value: '<?php echo e($hoursRendered); ?>', type: 'metric' },
                { title: 'Tasks Completed', value: '<?php echo e($taskStats["completed"]); ?>', type: 'metric' },
                { title: 'Days Remaining', value: '<?php echo e($daysRemaining); ?>', type: 'metric' },
                { title: 'Overall Progress', value: '<?php echo e(number_format($progress, 0)); ?>%', type: 'metric' }
            ],
            links: [
                { title: 'View All Tasks', url: '<?php echo e(route("ojt.tasks")); ?>', type: 'link' },
                { title: 'Attendance Records', url: '<?php echo e(route("ojt.attendance.list")); ?>', type: 'link' },
                { title: 'My Profile', url: '<?php echo e(route("ojt.profile.show")); ?>', type: 'link' }
            ]
        };
        
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            
            if (query.length === 0) {
                searchResults.classList.add('hidden');
                return;
            }
            
            // Search through all data
            const results = [];
            
            // Search metrics
            searchableData.metrics.forEach(item => {
                if (item.title.toLowerCase().includes(query) || item.value.toString().includes(query)) {
                    results.push(item);
                }
            });
            
            // Search links
            searchableData.links.forEach(item => {
                if (item.title.toLowerCase().includes(query)) {
                    results.push(item);
                }
            });
            
            // Display results
            if (results.length > 0) {
                let html = '<div class="p-2">';
                html += '<p class="text-xs font-semibold text-gray-500 uppercase px-3 py-2">Search Results</p>';
                
                results.forEach(result => {
                    if (result.type === 'metric') {
                        html += `
                            <div class="px-3 py-2 hover:bg-gray-50 rounded cursor-default">
                                <p class="text-sm font-medium text-gray-900">${result.title}</p>
                                <p class="text-xs text-gray-600">${result.value}</p>
                            </div>
                        `;
                    } else if (result.type === 'link') {
                        html += `
                            <a href="${result.url}" class="block px-3 py-2 hover:bg-blue-50 rounded transition-colors">
                                <p class="text-sm font-medium text-blue-600">${result.title}</p>
                                <p class="text-xs text-gray-500">Click to navigate</p>
                            </a>
                        `;
                    }
                });
                
                html += '</div>';
                searchResults.innerHTML = html;
                searchResults.classList.remove('hidden');
            } else {
                searchResults.innerHTML = `
                    <div class="p-4 text-center">
                        <p class="text-sm text-gray-500">No results found for "${query}"</p>
                    </div>
                `;
                searchResults.classList.remove('hidden');
            }
        });
        
        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });
    });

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
                backgroundColor: ['#16a34a', '#ea580c'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#374151',
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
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
                    cornerRadius: 8,
                    displayColors: false
                }
            }
        }
    });

    // Weekly Hours Bar Chart
    const hoursCtx = document.getElementById('hoursChart').getContext('2d');
    
    new Chart(hoursCtx, {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Hours Rendered',
                data: <?php echo json_encode($weeklyHours, 15, 512) ?>,
                backgroundColor: '#3b82f6',
                borderColor: '#3b82f6',
                borderWidth: 0,
                borderRadius: 6,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#6b7280'
                    },
                    grid: {
                        display: true,
                        color: '#e5e7eb',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#6b7280'
                    },
                    grid: {
                        display: false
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
                        size: 13,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 12
                    },
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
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

<style>
    @keyframes fade-in-down {
        0% {
            opacity: 0;
            transform: translateY(-10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fade-in-up {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fade-in-left {
        0% {
            opacity: 0;
            transform: translateX(-10px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fade-in-right {
        0% {
            opacity: 0;
            transform: translateX(10px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .animate-fade-in-down {
        animation: fade-in-down 0.5s ease-out forwards;
        opacity: 0;
    }

    .animate-fade-in-up {
        animation: fade-in-up 0.5s ease-out forwards;
        opacity: 0;
    }

    .animate-fade-in-left {
        animation: fade-in-left 0.5s ease-out forwards;
        opacity: 0;
    }

    .animate-fade-in-right {
        animation: fade-in-right 0.5s ease-out forwards;
        opacity: 0;
    }

    .delay-100 {
        animation-delay: 0.1s;
    }

    .delay-200 {
        animation-delay: 0.2s;
    }

    .delay-300 {
        animation-delay: 0.3s;
    }

    .delay-400 {
        animation-delay: 0.4s;
    }

    .delay-500 {
        animation-delay: 0.5s;
    }

    .delay-600 {
        animation-delay: 0.6s;
    }

    .delay-700 {
        animation-delay: 0.7s;
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .card-hover {
        transition: all 0.2s ease;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/ojt/dashboard.blade.php ENDPATH**/ ?>