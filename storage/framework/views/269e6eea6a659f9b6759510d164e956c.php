<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center">
            <a href="<?php echo e(route('ojt.attendance')); ?>" class="text-gray-500 hover:text-gray-700 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Check In/Out</h1>
                <p class="mt-2 text-gray-600">Record your daily attendance</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Check In/Out Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Today's Attendance</h3>
            
            <!-- Current Status -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Current Time</p>
                        <p class="text-2xl font-bold text-gray-900" id="currentTime"><?php echo e(now()->format('h:i:s A')); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e(now()->format('l, F j, Y')); ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-600">Status</p>
                        <?php if($todayRecord): ?>
                            <?php if($todayRecord->time_in && !$todayRecord->time_out): ?>
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    Checked In
                                </span>
                            <?php elseif($todayRecord->time_in && $todayRecord->time_out): ?>
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Completed
                                </span>
                            <?php else: ?>
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Not Started
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">
                                Not Started
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Today's Record -->
            <?php if($todayRecord): ?>
                <div class="mb-6 p-4 border border-gray-200 rounded-lg">
                    <h4 class="font-medium text-gray-900 mb-3">Today's Record</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Time In</p>
                            <p class="text-lg text-gray-900">
                                <?php echo e($todayRecord->time_in ? \Carbon\Carbon::parse($todayRecord->time_in)->format('h:i A') : 'Not recorded'); ?>

                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Time Out</p>
                            <p class="text-lg text-gray-900">
                                <?php echo e($todayRecord->time_out ? \Carbon\Carbon::parse($todayRecord->time_out)->format('h:i A') : 'Not recorded'); ?>

                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Hours Rendered</p>
                            <p class="text-lg text-gray-900"><?php echo e($todayRecord->hours_rendered ?? '0'); ?> hours</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status</p>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                <?php if($todayRecord->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                <?php elseif($todayRecord->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($todayRecord->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                <?php echo e($todayRecord->daily_status); ?>

                            </span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="space-y-4">
                <?php if(!$todayRecord || !$todayRecord->time_in): ?>
                    <!-- Check In Button -->
                    <form method="POST" action="<?php echo e(route('ojt.attendance.checkin.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium text-lg">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Check In
                        </button>
                    </form>
                <?php elseif($todayRecord->time_in && !$todayRecord->time_out): ?>
                    <!-- Check Out Button -->
                    <form method="POST" action="<?php echo e(route('ojt.attendance.checkout.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium text-lg">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Check Out
                        </button>
                    </form>
                <?php else: ?>
                    <!-- Already Completed -->
                    <div class="w-full bg-gray-100 text-gray-500 px-6 py-3 rounded-lg font-medium text-lg text-center">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Attendance Completed for Today
                    </div>
                <?php endif; ?>

                <!-- Manual Request Button -->
                <button onclick="openManualRequestModal()" 
                        class="w-full bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Request Manual Entry
                </button>
            </div>
        </div>

        <!-- Information Panel -->
        <div class="space-y-6">
            <!-- OJT Information -->
            <?php if($ojtInfo): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">OJT Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Office</p>
                        <p class="text-sm text-gray-900"><?php echo e($ojtInfo->assigned_office); ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Supervisor</p>
                        <p class="text-sm text-gray-900"><?php echo e($ojtInfo->supervisor_fname); ?></p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Required Hours</p>
                        <p class="text-sm text-gray-900"><?php echo e($ojtInfo->required_ojt_hours); ?> hours</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Hours Rendered</p>
                        <p class="text-sm text-gray-900"><?php echo e($ojtInfo->hours_rendered); ?> hours</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Progress</p>
                        <div class="mt-1">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span><?php echo e($ojtInfo->hours_rendered); ?>/<?php echo e($ojtInfo->required_ojt_hours); ?> hours</span>
                                <span><?php echo e($ojtInfo->required_ojt_hours > 0 ? round(($ojtInfo->hours_rendered / $ojtInfo->required_ojt_hours) * 100, 1) : 0); ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                <div class="bg-green-600 h-2 rounded-full" 
                                     style="width: <?php echo e($ojtInfo->required_ojt_hours > 0 ? min(($ojtInfo->hours_rendered / $ojtInfo->required_ojt_hours) * 100, 100) : 0); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Guidelines -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Attendance Guidelines</h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Check in when you arrive at your OJT location</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Check out when you finish your OJT for the day</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-4 h-4 text-yellow-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Late check-ins (after 8:00 AM) will be marked as "Late"</span>
                    </div>
                    <div class="flex items-start">
                        <svg class="w-4 h-4 text-blue-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Use "Request Manual Entry" for corrections or missed check-ins</span>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Links</h3>
                <div class="space-y-2">
                    <a href="<?php echo e(route('ojt.attendance')); ?>" 
                       class="block text-sm text-green-600 hover:text-green-800">
                        View Attendance History
                    </a>
                    <a href="<?php echo e(route('ojt.tasks')); ?>" 
                       class="block text-sm text-green-600 hover:text-green-800">
                        View My Tasks
                    </a>
                    <a href="<?php echo e(route('ojt.requests')); ?>" 
                       class="block text-sm text-green-600 hover:text-green-800">
                        View My Requests
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Manual Request Modal -->
<div id="manualRequestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Request Manual Attendance Entry</h3>
            <form method="POST" action="<?php echo e(route('ojt.attendance.request')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="request_type" value="attendance_correction">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" name="date" value="<?php echo e(today()->format('Y-m-d')); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason for Manual Entry</label>
                    <textarea name="reason" required rows="3" placeholder="Explain why you need manual attendance entry..." class="w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeManualRequestModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg">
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
// Update current time every second
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour12: true, 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit' 
    });
    document.getElementById('currentTime').textContent = timeString;
}

// Update time immediately and then every second
updateTime();
setInterval(updateTime, 1000);

function openManualRequestModal() {
    document.getElementById('manualRequestModal').classList.remove('hidden');
}

function closeManualRequestModal() {
    document.getElementById('manualRequestModal').classList.add('hidden');
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/ojt/attendance/checkin.blade.php ENDPATH**/ ?>