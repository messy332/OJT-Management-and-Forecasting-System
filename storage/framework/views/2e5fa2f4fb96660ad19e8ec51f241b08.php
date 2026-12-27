<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                👤 User Details
            </h2>
            <a href="<?php echo e(route('admin.users')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Back to Users
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- User Avatar and Basic Info -->
                    <div class="flex items-center mb-6">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mr-6">
                            <span class="text-2xl text-gray-600"><?php echo e(substr($user->name, 0, 1)); ?></span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900"><?php echo e($user->name); ?></h3>
                            <p class="text-gray-600"><?php echo e($user->email); ?></p>
                            <div class="flex items-center mt-2">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo e(($user->is_active ?? true) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo e(($user->is_active ?? true) ? 'Active' : 'Inactive'); ?>

                                </span>
                                <?php if($user->role): ?>
                                    <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $user->role->name))); ?>

                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- User Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Basic Information</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Full Name</label>
                                    <p class="text-gray-900"><?php echo e($user->name); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Email Address</label>
                                    <p class="text-gray-900"><?php echo e($user->email); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">User ID</label>
                                    <p class="text-gray-900">#<?php echo e($user->id); ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Role & Status Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Role & Status</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Role</label>
                                    <p class="text-gray-900"><?php echo e($user->role ? ucfirst(str_replace('_', ' ', $user->role->name)) : 'No Role Assigned'); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Status</label>
                                    <p class="text-gray-900"><?php echo e(($user->is_active ?? true) ? 'Active' : 'Inactive'); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Email Verified</label>
                                    <p class="text-gray-900"><?php echo e($user->email_verified_at ? 'Yes' : 'No'); ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Account Dates -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Account Information</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Created At</label>
                                    <p class="text-gray-900"><?php echo e($user->created_at ? $user->created_at->format('M d, Y H:i A') : 'N/A'); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Last Updated</label>
                                    <p class="text-gray-900"><?php echo e($user->updated_at ? $user->updated_at->format('M d, Y H:i A') : 'N/A'); ?></p>
                                </div>
                                <?php if($user->email_verified_at): ?>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Email Verified At</label>
                                    <p class="text-gray-900"><?php echo e($user->email_verified_at->format('M d, Y H:i A')); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Quick Actions</h4>
                            <div class="space-y-2">
                                <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                    Edit User
                                </a>
                                
                                <form method="POST" action="<?php echo e(route('admin.users.toggle', $user)); ?>" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white <?php echo e(($user->is_active ?? true) ? 'bg-red-600 hover:bg-red-700 focus:ring-red-500' : 'bg-green-600 hover:bg-green-700 focus:ring-green-500'); ?> focus:outline-none focus:ring-2 focus:ring-offset-2">
                                        <?php if($user->is_active ?? true): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                                            </svg>
                                            Deactivate User
                                        <?php else: ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mr-2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            Activate User
                                        <?php endif; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\admin\user_view.blade.php ENDPATH**/ ?>