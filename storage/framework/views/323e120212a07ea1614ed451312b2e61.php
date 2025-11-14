<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900"><?php echo e($crop->crop_name); ?></h1>
            <p class="text-gray-600 mt-1"><?php echo e($crop->variety); ?> - <?php echo e($crop->farmer->name); ?></p>
        </div>
        <div class="flex space-x-3">
            <a href="<?php echo e(route('crops.edit', $crop)); ?>" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                Edit Crop
            </a>
            <a href="<?php echo e(route('progress-logs.create')); ?>?crop_id=<?php echo e($crop->id); ?>" 
               class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium">
                Add Progress Log
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Crop Information -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Crop Details</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Crop Name</label>
                        <p class="text-gray-900"><?php echo e($crop->crop_name); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Variety</label>
                        <p class="text-gray-900"><?php echo e($crop->variety ?: 'Not specified'); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Area Planted</label>
                        <p class="text-gray-900"><?php echo e($crop->area_planted); ?> hectares</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Season</label>
                        <p class="text-gray-900 capitalize"><?php echo e($crop->season); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            <?php switch($crop->status):
                                case ('planted'): ?> bg-blue-100 text-blue-800 <?php break; ?>
                                <?php case ('growing'): ?> bg-green-100 text-green-800 <?php break; ?>
                                <?php case ('harvested'): ?> bg-gray-100 text-gray-800 <?php break; ?>
                                <?php case ('failed'): ?> bg-red-100 text-red-800 <?php break; ?>
                            <?php endswitch; ?>">
                            <?php echo e(ucfirst($crop->status)); ?>

                        </span>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Planting Date</label>
                        <p class="text-gray-900"><?php echo e($crop->planting_date->format('F j, Y')); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Expected Harvest</label>
                        <p class="text-gray-900"><?php echo e($crop->expected_harvest_date ? $crop->expected_harvest_date->format('F j, Y') : 'Not set'); ?></p>
                    </div>
                    
                    <?php if($crop->actual_harvest_date): ?>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Actual Harvest</label>
                        <p class="text-gray-900"><?php echo e($crop->actual_harvest_date->format('F j, Y')); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Expected Yield</label>
                        <p class="text-gray-900"><?php echo e($crop->expected_yield ? number_format($crop->expected_yield, 2) . ' kg' : 'Not set'); ?></p>
                    </div>
                    
                    <?php if($crop->actual_yield): ?>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Actual Yield</label>
                        <p class="text-gray-900"><?php echo e(number_format($crop->actual_yield, 2)); ?> kg</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Progress Stats -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Progress Overview</h2>
                
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                            <span>Days Since Planting</span>
                            <span><?php echo e($crop->days_planted); ?> days</span>
                        </div>
                    </div>
                    
                    <?php if($crop->expected_harvest_date): ?>
                    <div>
                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                            <span>Days to Harvest</span>
                            <span><?php echo e($crop->days_to_harvest); ?> days</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-blue-600 h-3 rounded-full" style="width: <?php echo e($crop->progress_percentage); ?>%"></div>
                        </div>
                        <div class="text-center mt-2">
                            <span class="text-lg font-bold text-blue-600"><?php echo e($crop->progress_percentage); ?>%</span>
                            <span class="text-sm text-gray-600 ml-2">Complete</span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Logs</span>
                        <span class="font-semibold"><?php echo e($crop->progressLogs->count()); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Logs -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Progress Logs</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Growth</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cost</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Weather</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $crop->progressLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e($log->log_date->format('M j, Y')); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            <?php switch($log->activity_type):
                                                case ('planting'): ?> bg-green-100 text-green-800 <?php break; ?>
                                                <?php case ('watering'): ?> bg-blue-100 text-blue-800 <?php break; ?>
                                                <?php case ('fertilizing'): ?> bg-yellow-100 text-yellow-800 <?php break; ?>
                                                <?php case ('weeding'): ?> bg-orange-100 text-orange-800 <?php break; ?>
                                                <?php case ('pest_control'): ?> bg-red-100 text-red-800 <?php break; ?>
                                                <?php case ('harvesting'): ?> bg-purple-100 text-purple-800 <?php break; ?>
                                                <?php default: ?> bg-gray-100 text-gray-800
                                            <?php endswitch; ?>">
                                            <?php echo e(ucfirst(str_replace('_', ' ', $log->activity_type))); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e($log->growth_stage ? $log->growth_stage . '/10' : '-'); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e($log->cost ? '₱' . number_format($log->cost, 2) : '-'); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize">
                                        <?php echo e($log->weather_condition ?: '-'); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="<?php echo e(route('progress-logs.show', $log)); ?>" class="text-blue-600 hover:text-blue-900">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No progress logs yet. 
                                        <a href="<?php echo e(route('progress-logs.create')); ?>?crop_id=<?php echo e($crop->id); ?>" class="text-purple-600 hover:text-purple-900">Add the first log</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/crops/show.blade.php ENDPATH**/ ?>