<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header with Back Button -->
        <div class="mb-6">
            <a href="<?php echo e(route('admin.attendance')); ?>" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Attendance
            </a>
        </div>

        <!-- Student Info Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-4">
                            <span class="text-white font-bold text-xl">
                                <?php echo e(substr($student->fname, 0, 1)); ?><?php echo e(substr($student->lname, 0, 1)); ?>

                            </span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></h2>
                            <p class="text-gray-600"><?php echo e($student->student_number); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($student->assigned_office ?? 'No Office Assigned'); ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <a href="<?php echo e(route('students.dtr.print', $student->student_id)); ?>" 
                           target="_blank"
                           class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H8v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Print DTR
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-600">Total Days</p>
                        <p class="text-2xl font-bold text-blue-900"><?php echo e($summary['total_days']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-green-600">Present</p>
                        <p class="text-2xl font-bold text-green-900"><?php echo e($summary['present_days']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-600">Late</p>
                        <p class="text-2xl font-bold text-yellow-900"><?php echo e($summary['late_days']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-red-600">Absent</p>
                        <p class="text-2xl font-bold text-red-900"><?php echo e($summary['absent_days']); ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-purple-600">Total Hours</p>
                        <p class="text-2xl font-bold text-purple-900"><?php echo e(number_format($summary['total_hours'], 1)); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weekly Attendance History -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Weekly Attendance Summary</h3>
                
                <?php if($weeklyData->count() > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Week</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Present</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Late</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Absent</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Undertime</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Missed Time In</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Missed Time Out</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total Hours</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = $weeklyData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">Week <?php echo e($week['week_number']); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo e($week['week_start']); ?> - <?php echo e($week['week_end']); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        <?php echo e($week['present']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        <?php echo e($week['late']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        <?php echo e($week['absent']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                        <?php echo e($week['undertime']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        <?php echo e($week['missed_time_in']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                        <?php echo e($week['missed_time_out']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e(number_format($week['total_hours'], 1)); ?> hrs</div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-8">
                    <p class="text-gray-500">No weekly attendance data available.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Daily Time Records (DTR) -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Daily Time Records</h3>
                
                <?php if($records->count() > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Morning Session</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Afternoon Session</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Hours</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issues</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo e(\Carbon\Carbon::parse($record->date)->format('l')); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 min-w-[180px]">
                                        <div class="flex items-center mb-2">
                                            <svg class="w-4 h-4 text-yellow-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-xs font-semibold text-yellow-800 uppercase">Morning</span>
                                        </div>
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">Time In:</span>
                                                <?php if($record->am_time_in): ?>
                                                    <span class="text-sm font-semibold text-gray-900"><?php echo e(\Carbon\Carbon::parse($record->am_time_in)->format('h:i A')); ?></span>
                                                <?php else: ?>
                                                    <span class="text-sm font-semibold text-red-600">--:-- --</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">Time Out:</span>
                                                <?php if($record->am_time_out): ?>
                                                    <span class="text-sm font-semibold text-gray-900"><?php echo e(\Carbon\Carbon::parse($record->am_time_out)->format('h:i A')); ?></span>
                                                <?php else: ?>
                                                    <span class="text-sm font-semibold text-red-600">--:-- --</span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if($record->am_status == 'Late'): ?>
                                                <div class="mt-1 pt-1 border-t border-yellow-300">
                                                    <span class="text-xs text-yellow-700 font-medium">⚠ Late</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 min-w-[180px]">
                                        <div class="flex items-center mb-2">
                                            <svg class="w-4 h-4 text-orange-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-xs font-semibold text-orange-800 uppercase">Afternoon</span>
                                        </div>
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">Time In:</span>
                                                <?php if($record->pm_time_in): ?>
                                                    <span class="text-sm font-semibold text-gray-900"><?php echo e(\Carbon\Carbon::parse($record->pm_time_in)->format('h:i A')); ?></span>
                                                <?php else: ?>
                                                    <span class="text-sm font-semibold text-red-600">--:-- --</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-600">Time Out:</span>
                                                <?php if($record->pm_time_out): ?>
                                                    <span class="text-sm font-semibold text-gray-900"><?php echo e(\Carbon\Carbon::parse($record->pm_time_out)->format('h:i A')); ?></span>
                                                <?php else: ?>
                                                    <span class="text-sm font-semibold text-red-600">--:-- --</span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if($record->pm_status == 'Late'): ?>
                                                <div class="mt-1 pt-1 border-t border-orange-300">
                                                    <span class="text-xs text-orange-700 font-medium">⚠ Late</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e(number_format($record->total_hours ?? 0, 1)); ?> hrs</div>
                                    <?php if($record->supervisor_approved): ?>
                                        <div class="text-xs text-green-600">✓ Approved</div>
                                    <?php else: ?>
                                        <div class="text-xs text-yellow-600">⏳ Pending</div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        <?php if($record->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->daily_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs space-y-1">
                                        <?php
                                            $issues = [];
                                            if(!$record->am_time_in) $issues[] = 'No AM Time In';
                                            if(!$record->am_time_out) $issues[] = 'No AM Time Out';
                                            if(!$record->pm_time_in) $issues[] = 'No PM Time In';
                                            if(!$record->pm_time_out) $issues[] = 'No PM Time Out';
                                            if($record->total_hours < 8 && $record->daily_status != 'Absent') $issues[] = 'Undertime';
                                        ?>
                                        <?php if(count($issues) > 0): ?>
                                            <?php $__currentLoopData = $issues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $issue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="text-red-600">• <?php echo e($issue); ?></div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <span class="text-green-600">No issues</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-600"><?php echo e($record->remarks ?? '—'); ?></div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    <?php echo e($records->links()); ?>

                </div>
                <?php else: ?>
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No Attendance Records Found</h3>
                    <p class="text-gray-600">This student has no attendance records yet.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/admin/student_attendance_view.blade.php ENDPATH**/ ?>