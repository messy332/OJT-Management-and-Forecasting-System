<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900"><?php echo e($farmer->name); ?></h1>
            <p class="text-gray-600 mt-1">Farmer Profile & Crop Monitoring</p>
        </div>
        <div class="flex space-x-3">
            <a href="<?php echo e(route('farmers.edit', $farmer)); ?>" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                Edit Profile
            </a>
            <a href="<?php echo e(route('crops.create')); ?>?farmer_id=<?php echo e($farmer->id); ?>" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                Add Crop
            </a>
            <form action="<?php echo e(route('farmers.destroy', $farmer)); ?>" method="POST" onsubmit="return confirm('Delete this farmer? This cannot be undone.');">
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
    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Farmer Information -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Personal Information</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Full Name</label>
                        <p class="text-gray-900"><?php echo e($farmer->name); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Age & Gender</label>
                        <p class="text-gray-900"><?php echo e($farmer->age); ?> years old, <?php echo e(ucfirst($farmer->gender)); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Birth Date</label>
                        <p class="text-gray-900"><?php echo e($farmer->birthdate->format('F j, Y')); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p class="text-gray-900"><?php echo e($farmer->email); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Phone</label>
                        <p class="text-gray-900"><?php echo e($farmer->phone ?: 'Not provided'); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Address</label>
                        <p class="text-gray-900"><?php echo e($farmer->address ?: 'Not provided'); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Farm Size</label>
                        <p class="text-gray-900"><?php echo e($farmer->farm_size); ?> hectares</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Farm Type</label>
                        <p class="text-gray-900 capitalize"><?php echo e($farmer->farm_type ?: 'Not specified'); ?></p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            <?php echo e($farmer->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                            <?php echo e(ucfirst($farmer->status)); ?>

                        </span>
                    </div>
                </div>
            </div>

            <!-- Farm Statistics -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Farm Statistics</h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Crops</span>
                        <span class="font-semibold"><?php echo e($farmer->crops->count()); ?></span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Active Crops</span>
                        <span class="font-semibold text-green-600"><?php echo e($farmer->activeCrops->count()); ?></span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Yield</span>
                        <span class="font-semibold"><?php echo e(number_format($farmer->total_yield, 2)); ?> kg</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Avg Growth Stage</span>
                        <span class="font-semibold"><?php echo e($farmer->average_growth_stage); ?>/10</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Crops Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Crops Overview</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Crop</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Area</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Progress</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Yield</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php $__empty_1 = true; $__currentLoopData = $farmer->crops; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crop): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo e($crop->crop_name); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo e($crop->variety); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e($crop->area_planted); ?> ha
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            <?php switch($crop->status):
                                                case ('planted'): ?> bg-blue-100 text-blue-800 <?php break; ?>
                                                <?php case ('growing'): ?> bg-green-100 text-green-800 <?php break; ?>
                                                <?php case ('harvested'): ?> bg-gray-100 text-gray-800 <?php break; ?>
                                                <?php case ('failed'): ?> bg-red-100 text-red-800 <?php break; ?>
                                            <?php endswitch; ?>">
                                            <?php echo e(ucfirst($crop->status)); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo e($crop->progress_percentage); ?>%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo e($crop->progress_percentage); ?>%"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo e($crop->actual_yield ? number_format($crop->actual_yield, 2) . ' kg' : 'Pending'); ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="<?php echo e(route('crops.show', $crop)); ?>" class="text-blue-600 hover:text-blue-900">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No crops registered yet. 
                                        <a href="<?php echo e(route('crops.create')); ?>?farmer_id=<?php echo e($farmer->id); ?>" class="text-green-600 hover:text-green-900">Add the first crop</a>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/farmers/show.blade.php ENDPATH**/ ?>