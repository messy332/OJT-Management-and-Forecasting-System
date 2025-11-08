<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="<?php echo e(route('admin.attendance')); ?>" 
               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Attendance
            </a>
        </div>

        <!-- Header Card -->
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl mb-6 border border-gray-200">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-white bg-opacity-20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-4 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-white">Edit Daily Time Record</h2>
                        <p class="text-blue-100 mt-1 text-lg"><?php echo e($dtr->personalInformation->fname ?? 'Student'); ?> <?php echo e($dtr->personalInformation->lname ?? ''); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-200">
            <div class="p-8">

                <form method="POST" action="<?php echo e(route('admin.dtr.update', $dtr->id)); ?>" class="space-y-8">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <!-- Student Information (Read-only) -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-xl border border-blue-200">
                        <div class="flex items-center mb-4">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <h3 class="text-lg font-bold text-gray-900">Student Information</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Student Name</label>
                                <div class="text-base font-semibold text-gray-900">
                                    <?php echo e($dtr->personalInformation->fname ?? 'Unknown'); ?> 
                                    <?php echo e($dtr->personalInformation->lname ?? ''); ?>

                                </div>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Student ID</label>
                                <div class="text-base font-semibold text-gray-900"><?php echo e($dtr->student_id); ?></div>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Office</label>
                                <div class="text-base font-semibold text-gray-900"><?php echo e($dtr->ojtInformation->assigned_office ?? 'N/A'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                        <label for="date" class="block text-sm font-bold text-gray-900 mb-2 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Attendance Date
                        </label>
                        <input type="date" 
                               name="date" 
                               id="date" 
                               value="<?php echo e(old('date', $dtr->date->format('Y-m-d'))); ?>"
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-base py-3 px-4 transition-all duration-200"
                               required>
                        <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <?php echo e($message); ?>

                            </p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Time Fields -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Morning Session -->
                        <div class="bg-gradient-to-br from-amber-50 to-yellow-50 p-6 rounded-xl border-2 border-amber-200 shadow-md hover:shadow-lg transition-shadow duration-200">
                            <h4 class="text-xl font-bold text-amber-900 mb-5 flex items-center">
                                <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center mr-3 shadow-md">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                Morning Session
                            </h4>
                            <div class="space-y-5">
                                <div>
                                    <label for="am_time_in" class="block text-sm font-bold text-gray-700 mb-2">Time In</label>
                                    <div class="relative">
                                        <input type="time" 
                                               name="am_time_in" 
                                               id="am_time_in" 
                                               value="<?php echo e(old('am_time_in', $dtr->am_time_in ? \Carbon\Carbon::parse($dtr->am_time_in)->format('H:i') : '')); ?>"
                                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500 text-base py-3 px-4 transition-all duration-200">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <?php $__errorArgs = ['am_time_in'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            <?php echo e($message); ?>

                                        </p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div>
                                    <label for="am_time_out" class="block text-sm font-bold text-gray-700 mb-2">Time Out</label>
                                    <div class="relative">
                                        <input type="time" 
                                               name="am_time_out" 
                                               id="am_time_out" 
                                               value="<?php echo e(old('am_time_out', $dtr->am_time_out ? \Carbon\Carbon::parse($dtr->am_time_out)->format('H:i') : '')); ?>"
                                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500 text-base py-3 px-4 transition-all duration-200">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <?php $__errorArgs = ['am_time_out'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            <?php echo e($message); ?>

                                        </p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Afternoon Session -->
                        <div class="bg-gradient-to-br from-orange-50 to-red-50 p-6 rounded-xl border-2 border-orange-200 shadow-md hover:shadow-lg transition-shadow duration-200">
                            <h4 class="text-xl font-bold text-orange-900 mb-5 flex items-center">
                                <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center mr-3 shadow-md">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                    </svg>
                                </div>
                                Afternoon Session
                            </h4>
                            <div class="space-y-5">
                                <div>
                                    <label for="pm_time_in" class="block text-sm font-bold text-gray-700 mb-2">Time In</label>
                                    <div class="relative">
                                        <input type="time" 
                                               name="pm_time_in" 
                                               id="pm_time_in" 
                                               value="<?php echo e(old('pm_time_in', $dtr->pm_time_in ? \Carbon\Carbon::parse($dtr->pm_time_in)->format('H:i') : '')); ?>"
                                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500 text-base py-3 px-4 transition-all duration-200">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <?php $__errorArgs = ['pm_time_in'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            <?php echo e($message); ?>

                                        </p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div>
                                    <label for="pm_time_out" class="block text-sm font-bold text-gray-700 mb-2">Time Out</label>
                                    <div class="relative">
                                        <input type="time" 
                                               name="pm_time_out" 
                                               id="pm_time_out" 
                                               value="<?php echo e(old('pm_time_out', $dtr->pm_time_out ? \Carbon\Carbon::parse($dtr->pm_time_out)->format('H:i') : '')); ?>"
                                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500 text-base py-3 px-4 transition-all duration-200">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <?php $__errorArgs = ['pm_time_out'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            <?php echo e($message); ?>

                                        </p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Status Display -->
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-6 rounded-xl border border-purple-200">
                        <div class="flex items-center mb-5">
                            <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h4 class="text-lg font-bold text-gray-900">Current Status & Hours</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">AM Status</label>
                                <div>
                                    <span class="px-3 py-1.5 text-sm font-bold rounded-lg inline-flex items-center
                                        <?php if($dtr->am_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($dtr->am_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($dtr->am_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php if($dtr->am_status == 'Present'): ?>
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                        <?php endif; ?>
                                        <?php echo e($dtr->am_status); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">PM Status</label>
                                <div>
                                    <span class="px-3 py-1.5 text-sm font-bold rounded-lg inline-flex items-center
                                        <?php if($dtr->pm_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($dtr->pm_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($dtr->pm_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php if($dtr->pm_status == 'Present'): ?>
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                        <?php endif; ?>
                                        <?php echo e($dtr->pm_status); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Daily Status</label>
                                <div>
                                    <span class="px-3 py-1.5 text-sm font-bold rounded-lg inline-flex items-center
                                        <?php if($dtr->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($dtr->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($dtr->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($dtr->daily_status); ?>

                                    </span>
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded-lg shadow-sm">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Hours</label>
                                <div class="text-2xl font-bold text-purple-600"><?php echo e(number_format($dtr->total_hours, 2)); ?></div>
                                <div class="text-xs text-gray-500 mt-1">hours</div>
                            </div>
                        </div>
                        
                        <!-- Estimated Hours Display -->
                        <div id="estimatedHoursDisplay" class="mt-4 p-4 bg-blue-100 border border-blue-300 rounded-lg hidden">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm font-medium text-blue-900">Estimated Total Hours: <span id="estimatedHoursValue" class="font-bold">0.00</span> hrs</span>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                        <label for="remarks" class="block text-sm font-bold text-gray-900 mb-2 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                            </svg>
                            Remarks / Notes
                        </label>
                        <textarea name="remarks" 
                                  id="remarks" 
                                  rows="4" 
                                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 text-base py-3 px-4 transition-all duration-200"
                                  placeholder="Add any additional notes, reasons for late arrival, or other relevant information..."><?php echo e(old('remarks', $dtr->remarks)); ?></textarea>
                        <?php $__errorArgs = ['remarks'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <?php echo e($message); ?>

                            </p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t-2 border-gray-200">
                        <a href="<?php echo e(route('admin.attendance')); ?>" 
                           class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-all duration-200 shadow-sm hover:shadow-md">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Update DTR Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calculate and display estimated hours when times are entered
document.addEventListener('DOMContentLoaded', function() {
    const timeInputs = ['am_time_in', 'am_time_out', 'pm_time_in', 'pm_time_out'];
    
    timeInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('change', calculateEstimatedHours);
            input.addEventListener('input', calculateEstimatedHours);
        }
    });
    
    // Calculate on page load if values exist
    calculateEstimatedHours();
    
    function calculateEstimatedHours() {
        const amIn = document.getElementById('am_time_in').value;
        const amOut = document.getElementById('am_time_out').value;
        const pmIn = document.getElementById('pm_time_in').value;
        const pmOut = document.getElementById('pm_time_out').value;
        
        let totalMinutes = 0;
        let hasAnyTime = false;
        
        // Calculate AM hours
        if (amIn && amOut) {
            const amInTime = new Date('1970-01-01T' + amIn + ':00');
            const amOutTime = new Date('1970-01-01T' + amOut + ':00');
            if (amOutTime > amInTime) {
                totalMinutes += (amOutTime - amInTime) / (1000 * 60);
                hasAnyTime = true;
            }
        }
        
        // Calculate PM hours
        if (pmIn && pmOut) {
            const pmInTime = new Date('1970-01-01T' + pmIn + ':00');
            const pmOutTime = new Date('1970-01-01T' + pmOut + ':00');
            if (pmOutTime > pmInTime) {
                totalMinutes += (pmOutTime - pmInTime) / (1000 * 60);
                hasAnyTime = true;
            }
        }
        
        const estimatedHours = (totalMinutes / 60).toFixed(2);
        
        // Show/hide estimated hours display
        const display = document.getElementById('estimatedHoursDisplay');
        const valueSpan = document.getElementById('estimatedHoursValue');
        
        if (hasAnyTime && display && valueSpan) {
            display.classList.remove('hidden');
            valueSpan.textContent = estimatedHours;
            
            // Add color coding based on hours
            display.classList.remove('bg-blue-100', 'border-blue-300', 'bg-green-100', 'border-green-300', 'bg-yellow-100', 'border-yellow-300');
            valueSpan.classList.remove('text-blue-900', 'text-green-900', 'text-yellow-900');
            
            if (estimatedHours >= 8) {
                display.classList.add('bg-green-100', 'border-green-300');
                valueSpan.classList.add('text-green-900');
            } else if (estimatedHours >= 4) {
                display.classList.add('bg-yellow-100', 'border-yellow-300');
                valueSpan.classList.add('text-yellow-900');
            } else {
                display.classList.add('bg-blue-100', 'border-blue-300');
                valueSpan.classList.add('text-blue-900');
            }
        } else if (display) {
            display.classList.add('hidden');
        }
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/admin/dtr_edit.blade.php ENDPATH**/ ?>