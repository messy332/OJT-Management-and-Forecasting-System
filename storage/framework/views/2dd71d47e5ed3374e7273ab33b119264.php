<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Requests & Messages</h1>
                <p class="mt-2 text-gray-600">Submit and track your requests to supervisors and coordinators</p>
            </div>
            <button onclick="openNewRequestModal()" 
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                New Request
            </button>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <button onclick="openNewRequestModal('attendance_correction')" 
                class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-200 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4 text-left">
                <h4 class="text-sm font-medium text-gray-900">Attendance Correction</h4>
                <p class="text-sm text-gray-500">Request attendance changes</p>
            </div>
        </button>

        <button onclick="openNewRequestModal('leave_request')" 
                class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-yellow-200 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4 text-left">
                <h4 class="text-sm font-medium text-gray-900">Leave Request</h4>
                <p class="text-sm text-gray-500">Request time off</p>
            </div>
        </button>

        <button onclick="openNewRequestModal('task_clarification')" 
                class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-purple-200 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4 text-left">
                <h4 class="text-sm font-medium text-gray-900">Task Clarification</h4>
                <p class="text-sm text-gray-500">Ask about tasks</p>
            </div>
        </button>

        <button onclick="openNewRequestModal('general_inquiry')" 
                class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-green-200 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4 text-left">
                <h4 class="text-sm font-medium text-gray-900">General Inquiry</h4>
                <p class="text-sm text-gray-500">Other questions</p>
            </div>
        </button>
    </div>

    <!-- Requests List -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">My Requests</h3>
        </div>
        <div class="divide-y divide-gray-200">
            <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-6 hover:bg-gray-50">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <?php
                                        $requestType = '';
                                        $iconColor = 'text-gray-500';
                                        if (str_contains($request->remarks, 'ATTENDANCE_CORRECTION')) {
                                            $requestType = 'Attendance Correction';
                                            $iconColor = 'text-blue-500';
                                        } elseif (str_contains($request->remarks, 'LEAVE_REQUEST')) {
                                            $requestType = 'Leave Request';
                                            $iconColor = 'text-yellow-500';
                                        } elseif (str_contains($request->remarks, 'TASK_CLARIFICATION')) {
                                            $requestType = 'Task Clarification';
                                            $iconColor = 'text-purple-500';
                                        } elseif (str_contains($request->remarks, 'GENERAL_INQUIRY')) {
                                            $requestType = 'General Inquiry';
                                            $iconColor = 'text-green-500';
                                        } else {
                                            $requestType = 'Request';
                                        }
                                    ?>
                                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 <?php echo e($iconColor); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-2">
                                        <h4 class="text-sm font-medium text-gray-900"><?php echo e($requestType); ?></h4>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            <?php if($request->supervisor_approved === null): ?> bg-yellow-100 text-yellow-800
                                            <?php elseif($request->supervisor_approved): ?> bg-green-100 text-green-800
                                            <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                                            <?php if($request->supervisor_approved === null): ?> Pending
                                            <?php elseif($request->supervisor_approved): ?> Approved
                                            <?php else: ?> Rejected <?php endif; ?>
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">
                                        <?php echo e(Str::limit(str_replace('REQUEST: ' . strtoupper(str_replace(' ', '_', $requestType)) . ' - ', '', $request->remarks), 100)); ?>

                                    </p>
                                    <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                        <span><?php echo e(\Carbon\Carbon::parse($request->date)->format('M d, Y')); ?></span>
                                        <span><?php echo e($request->created_at->diffForHumans()); ?></span>
                                        <?php if($request->approved_by): ?>
                                            <span>Reviewed by: <?php echo e($request->approved_by); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex-shrink-0 ml-4">
                            <a href="<?php echo e(route('ojt.requests.show', $request->id)); ?>" 
                               class="text-green-600 hover:text-green-800 text-sm font-medium">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-12 text-center text-gray-500">
                    <svg class="h-12 w-12 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <p class="text-lg font-medium">No requests found</p>
                    <p class="text-sm">Submit your first request using the buttons above.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if($requests->hasPages()): ?>
            <div class="px-6 py-4 border-t border-gray-200">
                <?php echo e($requests->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<!-- New Request Modal -->
<div id="newRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Submit New Request</h3>
            <form method="POST" action="<?php echo e(route('ojt.requests.submit')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Request Type</label>
                    <select name="request_type" id="requestType" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Select Type</option>
                        <option value="attendance_correction">Attendance Correction</option>
                        <option value="leave_request">Leave Request</option>
                        <option value="task_clarification">Task Clarification</option>
                        <option value="general_inquiry">General Inquiry</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                    <input type="text" name="subject" required maxlength="200" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Brief description of your request">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                    <textarea name="message" required rows="4" maxlength="1000" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Detailed explanation of your request"></textarea>
                </div>
                <div class="mb-4" id="dateField" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Related Date (Optional)</label>
                    <input type="date" name="related_date" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeNewRequestModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openNewRequestModal(type = '') {
    const modal = document.getElementById('newRequestModal');
    const requestTypeSelect = document.getElementById('requestType');
    const dateField = document.getElementById('dateField');
    
    modal.classList.remove('hidden');
    
    if (type) {
        requestTypeSelect.value = type;
        toggleDateField(type);
    }
}

function closeNewRequestModal() {
    document.getElementById('newRequestModal').classList.add('hidden');
    // Reset form
    document.querySelector('#newRequestModal form').reset();
    document.getElementById('dateField').style.display = 'none';
}

// Show/hide date field based on request type
document.getElementById('requestType').addEventListener('change', function() {
    toggleDateField(this.value);
});

function toggleDateField(type) {
    const dateField = document.getElementById('dateField');
    if (type === 'attendance_correction' || type === 'leave_request') {
        dateField.style.display = 'block';
    } else {
        dateField.style.display = 'none';
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\ojt\requests\index.blade.php ENDPATH**/ ?>