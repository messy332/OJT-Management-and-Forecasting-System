<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Progress Log Details</h1>
            <p class="text-gray-600 mt-1"><?php echo e($progressLog->log_date->format('F j, Y')); ?> - <?php echo e($progressLog->crop->crop_name); ?></p>
        </div>
        <div class="flex space-x-3">
            <a href="<?php echo e(route('progress-logs.edit', $progressLog)); ?>" 
               class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium">
                Edit Log
            </a>
            <a href="<?php echo e(route('crops.show', $progressLog->crop)); ?>" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                View Crop
            </a>
            <form action="<?php echo e(route('progress-logs.destroy', $progressLog)); ?>" method="POST" onsubmit="return confirm('Delete the <?php echo e(ucfirst(str_replace('_', ' ', $progressLog->activity_type))); ?> log dated <?php echo e($progressLog->log_date->format('M j, Y')); ?>? This action cannot be undone.');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Log Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Activity Details</h2>
            
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Date</label>
                    <p class="text-gray-900"><?php echo e($progressLog->log_date->format('F j, Y')); ?> (<?php echo e($progressLog->log_date->format('l')); ?>)</p>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Activity Type</label>
                    <span class="block mt-1 px-2 py-1 text-sm font-semibold rounded-full w-fit
                        <?php switch($progressLog->activity_type):
                            case ('planting'): ?> bg-green-100 text-green-800 <?php break; ?>
                            <?php case ('watering'): ?> bg-blue-100 text-blue-800 <?php break; ?>
                            <?php case ('fertilizing'): ?> bg-yellow-100 text-yellow-800 <?php break; ?>
                            <?php case ('weeding'): ?> bg-orange-100 text-orange-800 <?php break; ?>
                            <?php case ('pest_control'): ?> bg-red-100 text-red-800 <?php break; ?>
                            <?php case ('harvesting'): ?> bg-purple-100 text-purple-800 <?php break; ?>
                            <?php default: ?> bg-gray-100 text-gray-800
                        <?php endswitch; ?>">
                        <?php echo e(ucfirst(str_replace('_', ' ', $progressLog->activity_type))); ?>

                    </span>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Description</label>
                    <p class="text-gray-900"><?php echo e($progressLog->description); ?></p>
                </div>
                
                <?php if($progressLog->cost): ?>
                <div>
                    <label class="text-sm font-medium text-gray-500">Cost</label>
                    <p class="text-gray-900">₱<?php echo e(number_format($progressLog->cost, 2)); ?></p>
                </div>
                <?php endif; ?>
                
                <?php if($progressLog->weather_condition): ?>
                <div>
                    <label class="text-sm font-medium text-gray-500">Weather Condition</label>
                    <span class="block mt-1 px-2 py-1 text-sm rounded-full w-fit
                        <?php switch($progressLog->weather_condition):
                            case ('sunny'): ?> bg-yellow-100 text-yellow-800 <?php break; ?>
                            <?php case ('cloudy'): ?> bg-gray-100 text-gray-800 <?php break; ?>
                            <?php case ('rainy'): ?> bg-blue-100 text-blue-800 <?php break; ?>
                            <?php case ('stormy'): ?> bg-red-100 text-red-800 <?php break; ?>
                            <?php default: ?> bg-gray-100 text-gray-800
                        <?php endswitch; ?>">
                        <?php echo e(ucfirst($progressLog->weather_condition)); ?>

                    </span>
                </div>
                <?php endif; ?>
                
                <?php if($progressLog->growth_stage): ?>
                <div>
                    <label class="text-sm font-medium text-gray-500">Growth Stage</label>
                    <div class="flex items-center mt-1">
                        <span class="text-gray-900 mr-3"><?php echo e($progressLog->growth_stage); ?>/10</span>
                        <div class="w-32 bg-gray-200 rounded-full h-3">
                            <div class="bg-green-600 h-3 rounded-full" style="width: <?php echo e(($progressLog->growth_stage / 10) * 100); ?>%"></div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if($progressLog->observations): ?>
                <div>
                    <label class="text-sm font-medium text-gray-500">Observations</label>
                    <p class="text-gray-900"><?php echo e($progressLog->observations); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Crop Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Crop Information</h2>
            
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Crop Name</label>
                    <p class="text-gray-900"><?php echo e($progressLog->crop->crop_name); ?></p>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Variety</label>
                    <p class="text-gray-900"><?php echo e($progressLog->crop->variety ?: 'Not specified'); ?></p>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Farmer</label>
                    <p class="text-gray-900"><?php echo e($progressLog->crop->farmer->name); ?></p>
                    <p class="text-sm text-gray-500"><?php echo e($progressLog->crop->farmer->email); ?></p>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Area Planted</label>
                    <p class="text-gray-900"><?php echo e($progressLog->crop->area_planted); ?> hectares</p>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Planting Date</label>
                    <p class="text-gray-900"><?php echo e($progressLog->crop->planting_date->format('F j, Y')); ?></p>
                </div>
                
                <div>
                    <label class="text-sm font-medium text-gray-500">Status</label>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        <?php switch($progressLog->crop->status):
                            case ('planted'): ?> bg-blue-100 text-blue-800 <?php break; ?>
                            <?php case ('growing'): ?> bg-green-100 text-green-800 <?php break; ?>
                            <?php case ('harvested'): ?> bg-gray-100 text-gray-800 <?php break; ?>
                            <?php case ('failed'): ?> bg-red-100 text-red-800 <?php break; ?>
                        <?php endswitch; ?>">
                        <?php echo e(ucfirst($progressLog->crop->status)); ?>

                    </span>
                </div>
                
                <?php if($progressLog->crop->expected_harvest_date): ?>
                <div>
                    <label class="text-sm font-medium text-gray-500">Expected Harvest</label>
                    <p class="text-gray-900"><?php echo e($progressLog->crop->expected_harvest_date->format('F j, Y')); ?></p>
                </div>
                <?php endif; ?>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200">
                <a href="<?php echo e(route('crops.show', $progressLog->crop)); ?>" 
                   class="text-blue-600 hover:text-blue-900 font-medium">
                    View Full Crop Details →
                </a>
            </div>
        </div>
    </div>

    <!-- Timeline Context -->
    <div class="mt-6 bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Activity Timeline</h2>
        
        <div class="space-y-4">
            <?php
                $recentLogs = $progressLog->crop->progressLogs()
                    ->orderBy('log_date', 'desc')
                    ->limit(5)
                    ->get();
            ?>
            
            <?php $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-start space-x-3 <?php echo e($log->id === $progressLog->id ? 'bg-purple-50 p-3 rounded-lg' : ''); ?>">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 <?php echo e($log->id === $progressLog->id ? 'bg-purple-600' : 'bg-gray-400'); ?> rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">
                            <?php echo e(ucfirst(str_replace('_', ' ', $log->activity_type))); ?>

                            <?php if($log->id === $progressLog->id): ?>
                                <span class="text-purple-600 font-semibold">(Current)</span>
                            <?php endif; ?>
                        </p>
                        <p class="text-sm text-gray-500"><?php echo e($log->description); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e($log->log_date->format('M j, Y')); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/progress-logs/show.blade.php ENDPATH**/ ?>