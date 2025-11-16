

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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Edit Attendance Record</h2>
                            <p class="text-gray-600 mt-1">
                                <?php echo e($studentInfo ? $studentInfo->fname . ' ' . $studentInfo->lname : 'Unknown Student'); ?>

                                - <?php echo e(\Carbon\Carbon::parse($dtr->date)->format('F d, Y')); ?>

                            </p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('supervisor.attendance')); ?>" 
                       class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Attendance
                    </a>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form method="POST" action="<?php echo e(route('supervisor.dtr.update', $dtr->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <!-- Student Info (Read-only) -->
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
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="mb-6">
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="date" 
                               name="date" 
                               value="<?php echo e(\Carbon\Carbon::parse($dtr->date)->format('Y-m-d')); ?>"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Morning Session -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Morning Session
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="am_time_in" class="block text-sm font-medium text-gray-700 mb-2">Time In</label>
                                <input type="time" 
                                       id="am_time_in" 
                                       name="am_time_in" 
                                       value="<?php echo e($dtr->am_time_in ? \Carbon\Carbon::parse($dtr->am_time_in)->format('H:i') : ''); ?>"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="am_time_out" class="block text-sm font-medium text-gray-700 mb-2">Time Out</label>
                                <input type="time" 
                                       id="am_time_out" 
                                       name="am_time_out" 
                                       value="<?php echo e($dtr->am_time_out ? \Carbon\Carbon::parse($dtr->am_time_out)->format('H:i') : ''); ?>"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="pm_time_in" class="block text-sm font-medium text-gray-700 mb-2">Time In</label>
                                <input type="time" 
                                       id="pm_time_in" 
                                       name="pm_time_in" 
                                       value="<?php echo e($dtr->pm_time_in ? \Carbon\Carbon::parse($dtr->pm_time_in)->format('H:i') : ''); ?>"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="pm_time_out" class="block text-sm font-medium text-gray-700 mb-2">Time Out</label>
                                <input type="time" 
                                       id="pm_time_out" 
                                       name="pm_time_out" 
                                       value="<?php echo e($dtr->pm_time_out ? \Carbon\Carbon::parse($dtr->pm_time_out)->format('H:i') : ''); ?>"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Daily Status -->
                    <div class="mb-6">
                        <label for="daily_status" class="block text-sm font-medium text-gray-700 mb-2">
                            Daily Status <span class="text-red-500">*</span>
                        </label>
                        <select id="daily_status" 
                                name="daily_status" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="Present" <?php echo e($dtr->daily_status == 'Present' ? 'selected' : ''); ?>>Present</option>
                            <option value="Late" <?php echo e($dtr->daily_status == 'Late' ? 'selected' : ''); ?>>Late</option>
                            <option value="Absent" <?php echo e($dtr->daily_status == 'Absent' ? 'selected' : ''); ?>>Absent</option>
                            <option value="Excused" <?php echo e($dtr->daily_status == 'Excused' ? 'selected' : ''); ?>>Excused</option>
                        </select>
                        <?php $__errorArgs = ['daily_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Remarks -->
                    <div class="mb-6">
                        <label for="remarks" class="block text-sm font-medium text-gray-700 mb-2">Remarks</label>
                        <textarea id="remarks" 
                                  name="remarks" 
                                  rows="4"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Add any notes or remarks about this attendance record..."><?php echo e(old('remarks', $dtr->remarks)); ?></textarea>
                        <?php $__errorArgs = ['remarks'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Current Status Info -->
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                        <h3 class="text-sm font-semibold text-blue-900 mb-2">Current Status</h3>
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            <div>
                                <span class="text-blue-700">Total Hours:</span>
                                <span class="font-semibold text-blue-900"><?php echo e(number_format($dtr->total_hours ?? 0, 2)); ?> hrs</span>
                            </div>
                            <div>
                                <span class="text-blue-700">Daily Status:</span>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    <?php if($dtr->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                    <?php elseif($dtr->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                    <?php elseif($dtr->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                    <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                    <?php echo e($dtr->daily_status); ?>

                                </span>
                            </div>
                            <div>
                                <span class="text-blue-700">Approved:</span>
                                <span class="font-semibold text-blue-900"><?php echo e($dtr->supervisor_approved ? 'Yes' : 'No'); ?></span>
                            </div>
                        </div>
                        <p class="text-xs text-blue-600 mt-2">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Status and hours will be automatically recalculated when you save.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-3">
                        <a href="<?php echo e(route('supervisor.attendance')); ?>" 
                           class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/dtr_edit.blade.php ENDPATH**/ ?>