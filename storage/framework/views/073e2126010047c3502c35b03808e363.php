<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Progress Logs</h1>
        <div class="flex items-center gap-3 w-full md:w-auto">
            <form method="GET" action="<?php echo e(route('progress-logs.index')); ?>" class="flex-1 md:flex-none">
                <div class="relative">
                    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search logs..." class="w-full md:w-72 pl-9 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <span class="absolute left-3 top-2.5 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    </span>
                </div>
            </form>
            <a href="<?php echo e(route('progress-logs.create')); ?>" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium whitespace-nowrap">
                Add New Log
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Farmer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Crop</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Growth Stage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Weather</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo e($log->log_date->format('M j, Y')); ?></div>
                                <div class="text-sm text-gray-500"><?php echo e($log->log_date->format('l')); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?php echo e($log->crop->farmer->name); ?></div>
                                <div class="text-sm text-gray-500"><?php echo e($log->crop->farmer->email); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo e($log->crop->crop_name); ?></div>
                                <div class="text-sm text-gray-500"><?php echo e($log->crop->variety); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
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
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($log->growth_stage): ?>
                                    <div class="flex items-center">
                                        <div class="text-sm text-gray-900 mr-2"><?php echo e($log->growth_stage); ?>/10</div>
                                        <div class="w-16 bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo e(($log->growth_stage / 10) * 100); ?>%"></div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo e($log->cost ? '₱' . number_format($log->cost, 2) : '-'); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($log->weather_condition): ?>
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?php switch($log->weather_condition):
                                            case ('sunny'): ?> bg-yellow-100 text-yellow-800 <?php break; ?>
                                            <?php case ('cloudy'): ?> bg-gray-100 text-gray-800 <?php break; ?>
                                            <?php case ('rainy'): ?> bg-blue-100 text-blue-800 <?php break; ?>
                                            <?php case ('stormy'): ?> bg-red-100 text-red-800 <?php break; ?>
                                            <?php default: ?> bg-gray-100 text-gray-800
                                        <?php endswitch; ?>">
                                        <?php echo e(ucfirst($log->weather_condition)); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="<?php echo e(route('progress-logs.show', $log)); ?>" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                <a href="<?php echo e(route('progress-logs.edit', $log)); ?>" class="text-green-600 hover:text-green-900 mr-3">Edit</a>
                                <form action="<?php echo e(route('progress-logs.destroy', $log)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:text-red-900" 
                                            onclick="return confirm('Delete the <?php echo e(ucfirst(str_replace('_', ' ', $log->activity_type))); ?> log dated <?php echo e($log->log_date->format('M j, Y')); ?>? This action cannot be undone.')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                No progress logs found. <a href="<?php echo e(route('progress-logs.create')); ?>" class="text-purple-600 hover:text-purple-900">Add the first log</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($logs->hasPages()): ?>
            <div class="px-6 py-3 border-t border-gray-200">
                <?php echo e($logs->appends(['q' => request('q')])->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/progress-logs/index.blade.php ENDPATH**/ ?>