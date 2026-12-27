<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header with Back Button -->
        <div class="mb-6">
            <a href="<?php echo e(route('admin.attendance')); ?>" class="inline-flex items-center text-gray-900  mb-4">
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
                                    <span class="text-sm font-semibold text-green-800">
                                        <?php echo e($week['present']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-sm font-semibold text-yellow-800">
                                        <?php echo e($week['late']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-sm font-semibold text-red-800">
                                        <?php echo e($week['absent']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-sm font-semibold text-orange-800">
                                        <?php echo e($week['undertime']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-sm font-semibold text-blue-800">
                                        <?php echo e($week['missed_time_in']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-sm font-semibold text-indigo-800">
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status AM</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Afternoon Session</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status PM</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Hours</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Daily Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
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
                                    <div class="p-3 min-w-[180px]">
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
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        <?php if($record->am_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->am_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->am_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php elseif($record->am_status == 'Excused'): ?> bg-blue-100 text-blue-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->am_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="p-3 min-w-[180px]">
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
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                        <?php if($record->pm_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->pm_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->pm_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php elseif($record->pm_status == 'Excused'): ?> bg-blue-100 text-blue-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->pm_status); ?>

                                    </span>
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
                                    <div class="text-sm text-gray-600"><?php echo e($record->remarks ?? '—'); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-3">
                                        <?php if(!$record->supervisor_approved): ?>
                                        <form method="POST" action="<?php echo e(route('admin.attendance.verify', $record->id)); ?>" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <input type="hidden" name="return_url" value="<?php echo e(request()->fullUrl()); ?>">
                                            <button type="submit"
                                                    class="inline-flex h-9 w-9 items-center justify-center text-green-600 transition hover:text-green-700"
                                                    title="Approve attendance record"
                                                    aria-label="Approve attendance record for <?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?>">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <span class="inline-flex h-9 w-9 items-center justify-center text-green-600"
                                              title="Attendance record approved"
                                              aria-label="Attendance record approved for <?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?>">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </span>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('admin.dtr.edit', $record->id)); ?>?redirect_student=<?php echo e($student->student_id); ?>"
                                           class="inline-flex h-9 w-9 items-center justify-center text-blue-600 transition hover:text-blue-700"
                                           title="Edit attendance record"
                                           aria-label="Edit attendance record for <?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?>">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        <button type="button"
                                                onclick="openDeleteModal(<?php echo e($record->id); ?>, <?php echo \Illuminate\Support\Js::from($student->fname . ' ' . $student->lname)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from(\Carbon\Carbon::parse($record->date)->format('M d, Y'))->toHtml() ?>)"
                                                class="inline-flex h-9 w-9 items-center justify-center text-red-600 transition hover:text-red-700"
                                                title="Delete attendance record">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                        </button>
                                    </div>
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

<div id="deleteAttendanceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-2">Delete Attendance Record</h3>
            <p class="text-sm text-gray-600 text-center mb-2">
                You are about to delete the attendance record for <strong id="deleteAttendanceStudent"></strong>.
            </p>
            <p class="text-sm text-gray-500 text-center mb-6">
                Record date: <span id="deleteAttendanceDate" class="font-medium text-gray-700"></span>
            </p>

            <form id="deleteAttendanceForm" method="POST" action="">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <input type="hidden" name="redirect_student" value="<?php echo e($student->student_id); ?>">
                <div class="flex gap-3">
                    <button type="button"
                            onclick="closeDeleteModal()"
                            class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openDeleteModal(recordId, studentName, recordDate) {
    document.getElementById('deleteAttendanceStudent').textContent = studentName;
    document.getElementById('deleteAttendanceDate').textContent = recordDate;
    document.getElementById('deleteAttendanceForm').action = `/admin/dtr/${encodeURIComponent(recordId)}`;
    document.getElementById('deleteAttendanceModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteAttendanceModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDeleteModal();
    }
});

document.getElementById('deleteAttendanceModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeDeleteModal();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\admin\student_attendance_view.blade.php ENDPATH**/ ?>