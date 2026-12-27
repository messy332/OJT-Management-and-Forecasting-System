<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">View Attendance Record</h2>
                            <p class="text-gray-600 mt-1">
                                <?php echo e($studentInfo ? $studentInfo->fname . ' ' . $studentInfo->lname : 'Unknown Student'); ?>

                                - <?php echo e(\Carbon\Carbon::parse($dtr->date)->format('F d, Y')); ?>

                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <a href="<?php echo e(route('supervisor.dtr.edit', $dtr->id)); ?>" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <a href="<?php echo e(route('supervisor.attendance')); ?>" 
                           class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Details -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <!-- Student Info -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Student Information</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Student Name</label>
                            <p class="mt-1 text-sm text-gray-900">
                                <?php echo e($studentInfo ? $studentInfo->fname . ' ' . $studentInfo->lname : 'Unknown'); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Student ID</label>
                            <p class="mt-1 text-sm text-gray-900"><?php echo e($dtr->student_id); ?></p>
                        </div>
                        <?php if($studentInfo && $studentInfo->course): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Course</label>
                            <p class="mt-1 text-sm text-gray-900"><?php echo e($studentInfo->course); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Date -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <p class="text-base text-gray-900"><?php echo e(\Carbon\Carbon::parse($dtr->date)->format('l, F d, Y')); ?></p>
                </div>

                <!-- Morning Session -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        Morning Session
                    </h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Time In</label>
                            <p class="text-base text-gray-900">
                                <?php echo e($dtr->am_time_in ? \Carbon\Carbon::parse($dtr->am_time_in)->format('g:i A') : '—'); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Time Out</label>
                            <p class="text-base text-gray-900">
                                <?php echo e($dtr->am_time_out ? \Carbon\Carbon::parse($dtr->am_time_out)->format('g:i A') : '—'); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                <?php if($dtr->am_status == 'Present'): ?> bg-green-100 text-green-800
                                <?php elseif($dtr->am_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($dtr->am_status == 'Absent'): ?> bg-red-100 text-red-800
                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                <?php echo e($dtr->am_status); ?>

                            </span>
                        </div>
                    </div>
                </div>

                <!-- Afternoon Session -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <svg class="w-5 h-5 text-orange-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        Afternoon Session
                    </h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Time In</label>
                            <p class="text-base text-gray-900">
                                <?php echo e($dtr->pm_time_in ? \Carbon\Carbon::parse($dtr->pm_time_in)->format('g:i A') : '—'); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Time Out</label>
                            <p class="text-base text-gray-900">
                                <?php echo e($dtr->pm_time_out ? \Carbon\Carbon::parse($dtr->pm_time_out)->format('g:i A') : '—'); ?>

                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                <?php if($dtr->pm_status == 'Present'): ?> bg-green-100 text-green-800
                                <?php elseif($dtr->pm_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($dtr->pm_status == 'Absent'): ?> bg-red-100 text-red-800
                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                <?php echo e($dtr->pm_status); ?>

                            </span>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">Daily Summary</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-blue-700 mb-1">Total Hours</label>
                            <p class="text-2xl font-bold text-blue-900"><?php echo e(number_format($dtr->total_hours ?? 0, 2)); ?> hrs</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-blue-700 mb-1">Daily Status</label>
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                                <?php if($dtr->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                <?php elseif($dtr->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($dtr->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                <?php echo e($dtr->daily_status); ?>

                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-blue-700 mb-1">Supervisor Approved</label>
                            <p class="text-lg font-semibold text-blue-900">
                                <?php if($dtr->supervisor_approved): ?>
                                    <span class="text-green-600">✓ Yes</span>
                                <?php else: ?>
                                    <span class="text-gray-600">✗ No</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Remarks -->
                <?php if($dtr->remarks): ?>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Remarks</label>
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-900"><?php echo e($dtr->remarks); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Approval Info -->
                <?php if($dtr->supervisor_approved && $dtr->approved_by): ?>
                <div class="mb-6 p-4 bg-green-50 rounded-lg">
                    <h3 class="text-sm font-semibold text-green-900 mb-2">Approval Information</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-green-700">Approved By:</span>
                            <span class="font-semibold text-green-900"><?php echo e($dtr->approved_by); ?></span>
                        </div>
                        <div>
                            <span class="text-green-700">Approved At:</span>
                            <span class="font-semibold text-green-900">
                                <?php echo e($dtr->approved_at ? \Carbon\Carbon::parse($dtr->approved_at)->format('M d, Y g:i A') : '—'); ?>

                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Metadata -->
                <div class="pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4 text-xs text-gray-500">
                        <div>
                            <span>Created:</span>
                            <span class="font-medium"><?php echo e(\Carbon\Carbon::parse($dtr->created_at)->format('M d, Y g:i A')); ?></span>
                        </div>
                        <div>
                            <span>Last Updated:</span>
                            <span class="font-medium"><?php echo e(\Carbon\Carbon::parse($dtr->updated_at)->format('M d, Y g:i A')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\supervisor\dtr_show.blade.php ENDPATH**/ ?>