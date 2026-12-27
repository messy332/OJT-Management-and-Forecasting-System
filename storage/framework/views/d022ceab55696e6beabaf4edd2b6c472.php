<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center">
            <a href="<?php echo e(route('ojt.requests')); ?>" class="text-gray-500 hover:text-gray-700 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Request Details</h1>
                <p class="mt-2 text-gray-600">View your request status and details</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <?php
            $requestType = '';
            $iconColor = 'text-gray-500';
            $bgColor = 'bg-gray-100';
            
            if (str_contains($request->remarks, 'ATTENDANCE_CORRECTION')) {
                $requestType = 'Attendance Correction';
                $iconColor = 'text-blue-500';
                $bgColor = 'bg-blue-100';
            } elseif (str_contains($request->remarks, 'LEAVE_REQUEST')) {
                $requestType = 'Leave Request';
                $iconColor = 'text-yellow-500';
                $bgColor = 'bg-yellow-100';
            } elseif (str_contains($request->remarks, 'TASK_CLARIFICATION')) {
                $requestType = 'Task Clarification';
                $iconColor = 'text-purple-500';
                $bgColor = 'bg-purple-100';
            } elseif (str_contains($request->remarks, 'GENERAL_INQUIRY')) {
                $requestType = 'General Inquiry';
                $iconColor = 'text-green-500';
                $bgColor = 'bg-green-100';
            } else {
                $requestType = 'Request';
            }
        ?>

        <!-- Request Header -->
        <div class="flex items-center space-x-4 mb-6">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 <?php echo e($bgColor); ?> rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 <?php echo e($iconColor); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-gray-900"><?php echo e($requestType); ?></h2>
                <div class="flex items-center space-x-4 mt-1">
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                        <?php if($request->supervisor_approved === null): ?> bg-yellow-100 text-yellow-800
                        <?php elseif($request->supervisor_approved): ?> bg-green-100 text-green-800
                        <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                        <?php if($request->supervisor_approved === null): ?> Pending Review
                        <?php elseif($request->supervisor_approved): ?> Approved
                        <?php else: ?> Rejected <?php endif; ?>
                    </span>
                    <span class="text-sm text-gray-500"><?php echo e($request->created_at->format('M d, Y h:i A')); ?></span>
                </div>
            </div>
        </div>

        <!-- Request Content -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-500 mb-2">Request Details</label>
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-sm text-gray-900 whitespace-pre-wrap"><?php echo e($request->remarks); ?></div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-between items-center">
            <a href="<?php echo e(route('ojt.requests')); ?>" 
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium">
                Back to Requests
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\ojt\requests\show.blade.php ENDPATH**/ ?>