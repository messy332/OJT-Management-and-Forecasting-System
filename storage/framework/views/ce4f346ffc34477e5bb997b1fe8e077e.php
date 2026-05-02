<?php $__env->startPush('styles'); ?>
<style>
/* Hide the yyyy-mm-dd placeholder text on empty date inputs */
input[type="date"]:not(:valid)::-webkit-datetime-edit-fields-wrapper { color: transparent; }
input[type="date"]:not(:valid)::-webkit-datetime-edit { color: transparent; }
input[type="date"]:focus::-webkit-datetime-edit-fields-wrapper { color: #374151; }
input[type="date"]:focus::-webkit-datetime-edit { color: #374151; }
input[type="date"]:valid::-webkit-datetime-edit-fields-wrapper { color: #374151; }
input[type="date"]:valid::-webkit-datetime-edit { color: #374151; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-4">
                <svg class="w-8 h-8 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-gray-900">OJT Student Attendance</h2>
                <button class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Attendance
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="mb-6">
            <form method="GET" action="<?php echo e(route('coordinator.attendance')); ?>">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    <!-- Office Filter -->
                    <div class="relative">
                        <select id="office" name="office" onchange="this.form.submit()"
                                style="-webkit-appearance:none;-moz-appearance:none;appearance:none;"
                                class="w-full px-3 py-2 pr-8 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 cursor-pointer">
                            <option value="">All Offices</option>
                            <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>><?php echo e($office); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="relative">
                        <select id="status" name="status" onchange="this.form.submit()"
                                style="-webkit-appearance:none;-moz-appearance:none;appearance:none;"
                                class="w-full px-3 py-2 pr-8 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 cursor-pointer">
                            <option value="">All Status</option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <!-- Date From -->
                    <div>
                        <input type="date" id="date_from" name="date_from"
                               value="<?php echo e(request('date_from')); ?>"
                               onchange="this.form.submit()"
                               placeholder=""
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>

                    <!-- Date To -->
                    <div>
                        <input type="date" id="date_to" name="date_to"
                               value="<?php echo e(request('date_to')); ?>"
                               onchange="this.form.submit()"
                               placeholder=""
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>

                    <!-- Search + Clear -->
                    <div class="flex gap-2">
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                               placeholder="Search student..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <?php if(request()->hasAny(['office', 'status', 'date_from', 'date_to', 'search'])): ?>
                            <a href="<?php echo e(route('coordinator.attendance')); ?>"
                               class="flex-shrink-0 inline-flex items-center px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg text-sm transition-colors" title="Clear filters">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </a>
                        <?php else: ?>
                            <button type="submit" class="flex-shrink-0 inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-600 font-medium">Total Students</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['total_records'])); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-green-600 font-medium">Present</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['present'])); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-600 font-medium">Late</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['late'])); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-red-600 font-medium">Absent</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['absent'])); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-purple-600 font-medium">Attendance Rate</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($attendanceStats['attendance_rate']); ?>%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Records Table -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Latest Student Attendance
                        <span class="text-sm font-normal text-gray-500">(<?php echo e($attendanceRecords->total()); ?> students)</span>
                    </h3>
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <span>Sort by:</span>
                        <select onchange="updateSort(this.value)" class="border border-gray-300 rounded-lg px-3 pr-8 py-1.5 text-sm text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-green-500 cursor-pointer appearance-auto min-w-[100px]">
                            <option value="date" <?php echo e(request('sort', 'date') == 'date' ? 'selected' : ''); ?>>Date</option>
                            <option value="name" <?php echo e(request('sort') == 'name' ? 'selected' : ''); ?>>Name</option>
                            <option value="office" <?php echo e(request('sort') == 'office' ? 'selected' : ''); ?>>Office</option>
                            <option value="status" <?php echo e(request('sort') == 'status' ? 'selected' : ''); ?>>Status</option>
                            <option value="hours" <?php echo e(request('sort') == 'hours' ? 'selected' : ''); ?>>Hours</option>
                        </select>
                    </div>
                </div>

                <?php if($attendanceRecords->count() > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Morning</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status AM</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Afternoon</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status PM</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total Hours</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Daily Status</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = $attendanceRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white font-semibold text-sm">
                                                <?php echo e(substr($record->fname, 0, 1)); ?><?php echo e(substr($record->lname, 0, 1)); ?>

                                            </span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900"><?php echo e($record->fname); ?> <?php echo e($record->lname); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo e($record->student_number); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo e(\Carbon\Carbon::parse($record->date)->format('l')); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="bg-gray-50 rounded-lg p-3 min-w-[140px]">
                                        <div class="flex items-center mb-2">
                                            <svg class="w-4 h-4 text-gray-700 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-xs font-bold text-gray-700 uppercase">Morning</span>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">In:</span>
                                                <span class="text-sm font-bold <?php echo e($record->am_time_in ? 'text-gray-900' : 'text-red-600'); ?>">
                                                    <?php echo e($record->am_time_in ? \Carbon\Carbon::parse($record->am_time_in)->format('h:i A') : '--:-- --'); ?>

                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">Out:</span>
                                                <span class="text-sm font-bold <?php echo e($record->am_time_out ? 'text-gray-900' : 'text-red-600'); ?>">
                                                    <?php echo e($record->am_time_out ? \Carbon\Carbon::parse($record->am_time_out)->format('h:i A') : '--:-- --'); ?>

                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        <?php if($record->am_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->am_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->am_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php elseif($record->am_status == 'Excused'): ?> bg-blue-100 text-blue-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->am_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="bg-gray-50 rounded-lg p-3 min-w-[140px]">
                                        <div class="flex items-center mb-2">
                                            <svg class="w-4 h-4 text-gray-700 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-xs font-bold text-gray-700 uppercase">Afternoon</span>
                                        </div>
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">In:</span>
                                                <span class="text-sm font-bold <?php echo e($record->pm_time_in ? 'text-gray-900' : 'text-red-600'); ?>">
                                                    <?php echo e($record->pm_time_in ? \Carbon\Carbon::parse($record->pm_time_in)->format('h:i A') : '--:-- --'); ?>

                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">Out:</span>
                                                <span class="text-sm font-bold <?php echo e($record->pm_time_out ? 'text-gray-900' : 'text-red-600'); ?>">
                                                    <?php echo e($record->pm_time_out ? \Carbon\Carbon::parse($record->pm_time_out)->format('h:i A') : '--:-- --'); ?>

                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        <?php if($record->pm_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->pm_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->pm_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php elseif($record->pm_status == 'Excused'): ?> bg-blue-100 text-blue-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->pm_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="text-sm font-bold text-gray-900"><?php echo e(number_format($record->total_hours ?? 0, 1)); ?> hrs</div>
                                    <?php if($record->supervisor_approved): ?>
                                        <div class="text-xs text-green-600">✓ Approved</div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        <?php if($record->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php elseif($record->daily_status == 'Excused'): ?> bg-blue-100 text-blue-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->daily_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <a href="<?php echo e(route('coordinator.attendance.student', $record->student_id)); ?>" 
                                       class="text-blue-600 hover:text-blue-800" 
                                       title="View Student Attendance">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($attendanceRecords->links()); ?>

                </div>
                <?php else: ?>
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">No Attendance Records Found</h3>
                            <p class="text-gray-600">No attendance records match your current filters. Try adjusting your search criteria.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function updateSort(sortBy) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortBy);
    window.location.href = url.toString();
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/coordinator/attendance/index.blade.php ENDPATH**/ ?>