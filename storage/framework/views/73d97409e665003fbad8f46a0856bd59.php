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
                <button onclick="openAddAttendanceModal()" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Attendance
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="mb-6">
            <form method="GET" action="<?php echo e(route('supervisor.attendance')); ?>" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               value="<?php echo e(request('search')); ?>"
                               placeholder="Student name, ID, or office..."
                               onchange="document.getElementById('filterForm').submit()"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Office Filter -->
                    <div>
                        <select id="office" 
                                name="office" 
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Offices</option>
                            <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>>
                                    <?php echo e($office); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <select id="status" 
                                name="status" 
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Status</option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>>
                                    <?php echo e($status); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Date From -->
                    <div>
                        <input type="date" 
                               id="date_from" 
                               name="date_from" 
                               value="<?php echo e(request('date_from')); ?>"
                               placeholder="dd/mm/yyyy"
                               onchange="document.getElementById('filterForm').submit()"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Date To -->
                    <div>
                        <input type="date" 
                               id="date_to" 
                               name="date_to" 
                               value="<?php echo e(request('date_to')); ?>"
                               placeholder="dd/mm/yyyy"
                               onchange="document.getElementById('filterForm').submit()"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </form>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <a href="<?php echo e(route('supervisor.attendance')); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-600 font-medium">Total Records</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['total_records'])); ?></p>
                    </div>
                </div>
            </a>
            <a href="<?php echo e(route('supervisor.attendance', ['status' => 'Present'])); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-green-600 font-medium">Present</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['present'])); ?></p>
                    </div>
                </div>
            </a>
            <a href="<?php echo e(route('supervisor.attendance', ['status' => 'Late'])); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-yellow-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-600 font-medium">Late</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['late'])); ?></p>
                    </div>
                </div>
            </a>
            <a href="<?php echo e(route('supervisor.attendance', ['status' => 'Absent'])); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-red-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-red-600 font-medium">Absent</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['absent'])); ?></p>
                    </div>
                </div>
            </a>
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-purple-500">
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
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $attendanceRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-blue-600 font-semibold text-sm"><?php echo e(substr($record->fname, 0, 1)); ?></span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900"><?php echo e($record->fname); ?> <?php echo e($record->lname); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo e($record->student_number); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo e($record->assigned_office ?? 'N/A'); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="text-xs">
                                        <?php if($record->am_time_in): ?>
                                            <div><span class="font-medium">AM:</span> <?php echo e(\Carbon\Carbon::parse($record->am_time_in)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if($record->pm_time_in): ?>
                                            <div><span class="font-medium">PM:</span> <?php echo e(\Carbon\Carbon::parse($record->pm_time_in)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if(!$record->am_time_in && !$record->pm_time_in): ?>
                                            <div class="text-gray-400">-</div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="text-xs">
                                        <?php if($record->am_time_out): ?>
                                            <div><span class="font-medium">AM:</span> <?php echo e(\Carbon\Carbon::parse($record->am_time_out)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if($record->pm_time_out): ?>
                                            <div><span class="font-medium">PM:</span> <?php echo e(\Carbon\Carbon::parse($record->pm_time_out)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if(!$record->am_time_out && !$record->pm_time_out): ?>
                                            <div class="text-gray-400">-</div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo e($record->total_hours ?? '0'); ?>h
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        <?php if($record->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->daily_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center gap-2">
                                        <a href="<?php echo e(route('supervisor.dtr.show', $record->dtr_id)); ?>" 
                                           class="text-gray-600 hover:text-gray-800" 
                                           title="View">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </a>
                                        <?php if(!$record->supervisor_approved): ?>
                                        <form action="<?php echo e(route('supervisor.attendance.approve', $record->dtr_id)); ?>" 
                                              method="POST" 
                                              class="inline"
                                              onsubmit="return confirm('Approve this attendance record?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" 
                                                    class="text-green-600 hover:text-green-800" 
                                                    title="Approve">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <span class="text-green-600" title="Approved">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('supervisor.dtr.edit', $record->dtr_id)); ?>" 
                                           class="text-blue-600 hover:text-blue-800" 
                                           title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-9 9A2 2 0 016.172 16H4a1 1 0 01-1-1v-2.172a2 2 0 01.586-1.414l9-9z"/>
                                                <path d="M15 7l-2-2"/>
                                            </svg>
                                        </a>
                                        <form action="<?php echo e(route('supervisor.dtr.delete', $record->dtr_id)); ?>" 
                                              method="POST" 
                                              class="inline"
                                              onsubmit="return confirm('Delete this attendance record?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-800" 
                                                    title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-lg font-medium">No attendance records found</p>
                                        <p class="text-sm">Try adjusting your filters or add new attendance records.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($attendanceRecords->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <?php echo e($attendanceRecords->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Attendance Modal (placeholder - implement as needed) -->
<script>
function openAddAttendanceModal() {
    alert('Add Attendance Modal - To be implemented');
    // Implement modal functionality here
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/attendance/index.blade.php ENDPATH**/ ?>