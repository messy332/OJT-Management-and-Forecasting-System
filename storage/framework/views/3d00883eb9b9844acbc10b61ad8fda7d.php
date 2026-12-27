<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Daily Time Record (DTR)</h2>
                            <p class="text-gray-600 mt-1"><?php echo e($personal->fname); ?> <?php echo e($personal->lname); ?> - Civil Service Form No. 48</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500"><?php echo e(now()->format('l, F j, Y')); ?></p>
                        <p class="text-sm text-gray-500"><?php echo e(now()->format('g:i A')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <?php if($errors->any()): ?>
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="text-sm font-medium text-red-800">Please correct the following errors:</h3>
                </div>
                <ul class="list-disc list-inside text-sm text-red-700">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if(session('status')): ?>
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-green-700"><?php echo e(session('status')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Quick Time In/Out -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Quick Time Record
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- AM Time In -->
                    <form method="POST" action="<?php echo e(route('students.dtr.record', $personal->per_id)); ?>" class="bg-blue-50 p-4 rounded-lg">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="session" value="AM">
                        <input type="hidden" name="action" value="time_in">
                        <input type="hidden" name="date" value="<?php echo e(now()->toDateString()); ?>">
                        <input type="hidden" name="time" value="<?php echo e(now()->format('H:i:s')); ?>">
                        
                        <div class="text-center">
                            <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            <p class="text-sm font-medium text-blue-900">AM Time In</p>
                            <p class="text-xs text-blue-600 mb-3"><?php echo e(now()->format('g:i A')); ?></p>
                            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200">
                                Time In (AM)
                            </button>
                        </div>
                    </form>

                    <!-- AM Time Out -->
                    <form method="POST" action="<?php echo e(route('students.dtr.record', $personal->per_id)); ?>" class="bg-orange-50 p-4 rounded-lg">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="session" value="AM">
                        <input type="hidden" name="action" value="time_out">
                        <input type="hidden" name="date" value="<?php echo e(now()->toDateString()); ?>">
                        <input type="hidden" name="time" value="<?php echo e(now()->format('H:i:s')); ?>">
                        
                        <div class="text-center">
                            <svg class="w-8 h-8 text-orange-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <p class="text-sm font-medium text-orange-900">AM Time Out</p>
                            <p class="text-xs text-orange-600 mb-3"><?php echo e(now()->format('g:i A')); ?></p>
                            <button type="submit" class="w-full px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 transition-colors duration-200">
                                Time Out (AM)
                            </button>
                        </div>
                    </form>

                    <!-- PM Time In -->
                    <form method="POST" action="<?php echo e(route('students.dtr.record', $personal->per_id)); ?>" class="bg-green-50 p-4 rounded-lg">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="session" value="PM">
                        <input type="hidden" name="action" value="time_in">
                        <input type="hidden" name="date" value="<?php echo e(now()->toDateString()); ?>">
                        <input type="hidden" name="time" value="<?php echo e(now()->format('H:i:s')); ?>">
                        
                        <div class="text-center">
                            <svg class="w-8 h-8 text-green-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            <p class="text-sm font-medium text-green-900">PM Time In</p>
                            <p class="text-xs text-green-600 mb-3"><?php echo e(now()->format('g:i A')); ?></p>
                            <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors duration-200">
                                Time In (PM)
                            </button>
                        </div>
                    </form>

                    <!-- PM Time Out -->
                    <form method="POST" action="<?php echo e(route('students.dtr.record', $personal->per_id)); ?>" class="bg-red-50 p-4 rounded-lg">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="session" value="PM">
                        <input type="hidden" name="action" value="time_out">
                        <input type="hidden" name="date" value="<?php echo e(now()->toDateString()); ?>">
                        <input type="hidden" name="time" value="<?php echo e(now()->format('H:i:s')); ?>">
                        
                        <div class="text-center">
                            <svg class="w-8 h-8 text-red-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <p class="text-sm font-medium text-red-900">PM Time Out</p>
                            <p class="text-xs text-red-600 mb-3"><?php echo e(now()->format('g:i A')); ?></p>
                            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors duration-200">
                                Time Out (PM)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Manual Entry Form -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Manual Time Entry
                </h3>

                <form method="POST" action="<?php echo e(route('students.dtr.manual', $personal->per_id)); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                            <input type="date" name="date" value="<?php echo e(old('date', now()->toDateString())); ?>" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">AM Time In</label>
                            <input type="time" name="am_time_in" value="<?php echo e(old('am_time_in')); ?>" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">AM Time Out</label>
                            <input type="time" name="am_time_out" value="<?php echo e(old('am_time_out')); ?>" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">PM Time In</label>
                            <input type="time" name="pm_time_in" value="<?php echo e(old('pm_time_in')); ?>" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">PM Time Out</label>
                            <input type="time" name="pm_time_out" value="<?php echo e(old('pm_time_out')); ?>" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Record
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- DTR Records -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Daily Time Record History
                    </h3>
                    <div class="flex space-x-2">
                        <button onclick="printDTR()" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors duration-200 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Print DTR
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" colspan="2">A.M.</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" colspan="2">P.M.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Hours</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-2"></th>
                                <th class="px-3 py-2 text-xs font-medium text-gray-500 uppercase">Arrival</th>
                                <th class="px-3 py-2 text-xs font-medium text-gray-500 uppercase">Departure</th>
                                <th class="px-3 py-2 text-xs font-medium text-gray-500 uppercase">Arrival</th>
                                <th class="px-3 py-2 text-xs font-medium text-gray-500 uppercase">Departure</th>
                                <th class="px-6 py-2"></th>
                                <th class="px-6 py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?>

                                        <div class="text-xs text-gray-500"><?php echo e(\Carbon\Carbon::parse($record->date)->format('l')); ?></div>
                                    </td>
                                    <td class="px-3 py-4 whitespace-nowrap text-sm text-center">
                                        <?php if($record->am_time_in): ?>
                                            <span class="text-green-600 font-medium"><?php echo e(\Carbon\Carbon::parse($record->am_time_in)->format('g:i A')); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-4 whitespace-nowrap text-sm text-center">
                                        <?php if($record->am_time_out): ?>
                                            <span class="text-orange-600 font-medium"><?php echo e(\Carbon\Carbon::parse($record->am_time_out)->format('g:i A')); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-4 whitespace-nowrap text-sm text-center">
                                        <?php if($record->pm_time_in): ?>
                                            <span class="text-green-600 font-medium"><?php echo e(\Carbon\Carbon::parse($record->pm_time_in)->format('g:i A')); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-4 whitespace-nowrap text-sm text-center">
                                        <?php if($record->pm_time_out): ?>
                                            <span class="text-red-600 font-medium"><?php echo e(\Carbon\Carbon::parse($record->pm_time_out)->format('g:i A')); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php
                                            $totalHours = 0;
                                            if($record->am_time_in && $record->am_time_out) {
                                                $amHours = \Carbon\Carbon::parse($record->am_time_out)->diffInMinutes(\Carbon\Carbon::parse($record->am_time_in)) / 60;
                                                $totalHours += $amHours;
                                            }
                                            if($record->pm_time_in && $record->pm_time_out) {
                                                $pmHours = \Carbon\Carbon::parse($record->pm_time_out)->diffInMinutes(\Carbon\Carbon::parse($record->pm_time_in)) / 60;
                                                $totalHours += $pmHours;
                                            }
                                        ?>
                                        <?php if($totalHours > 0): ?>
                                            <span class="font-medium"><?php echo e(number_format($totalHours, 1)); ?> hrs</span>
                                        <?php else: ?>
                                            <span class="text-gray-400">0 hrs</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                            $status = 'Absent';
                                            if($record->am_time_in || $record->pm_time_in) {
                                                $status = 'Present';
                                                // Check if late (after 8:30 AM for morning)
                                                if($record->am_time_in && \Carbon\Carbon::parse($record->am_time_in)->format('H:i') > '08:30') {
                                                    $status = 'Late';
                                                }
                                            }
                                        ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            <?php if($status == 'Present'): ?> bg-green-100 text-green-800
                                            <?php elseif($status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                            <?php else: ?> bg-red-100 text-red-800 <?php endif; ?>">
                                            <?php echo e($status); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <p class="text-lg font-medium">No DTR records found</p>
                                            <p class="text-sm">Start recording your daily attendance using the quick buttons above.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($records->hasPages()): ?>
                    <div class="mt-6">
                        <?php echo e($records->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function printDTR() {
    window.open('<?php echo e(route("students.dtr.print", $personal->per_id)); ?>', '_blank');
}

// Auto-refresh current time every minute
setInterval(function() {
    const timeElements = document.querySelectorAll('.current-time');
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour: 'numeric', 
        minute: '2-digit',
        hour12: true 
    });
    
    timeElements.forEach(element => {
        element.textContent = timeString;
    });
}, 60000);
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\students\dtr.blade.php ENDPATH**/ ?>