<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($demoData['name']); ?> Demo - NGIPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-slate-700">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                    <h1 class="text-xl font-semibold text-slate-900"><?php echo e($demoData['name']); ?> Demo</h1>
                </div>
                <a href="<?php echo e(route('demo.index')); ?>" class="text-slate-600 hover:text-slate-900 px-4 py-2 text-sm font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Roles
                </a>
            </div>
        </div>
    </nav>

    <!-- Demo Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Interactive Tour -->
        <div class="bg-white rounded-lg border border-gray-200 p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold text-slate-900">Interactive Walkthrough</h2>
                <span class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm font-medium">
                    <?php echo e(count($demoData['screenshots'])); ?> Steps
                </span>
            </div>

            <!-- Steps -->
            <div class="space-y-8">
                <?php $__currentLoopData = $demoData['screenshots']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $screenshot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border-l-2 <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'border-green-300' : 'border-slate-300'); ?> pl-6 py-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <?php
                                $stepColorClass = match($role) {
                                    'student' => 'bg-blue-600',
                                    'coordinator' => 'bg-green-600',
                                    'supervisor' => 'bg-purple-600',
                                    'admin' => 'bg-red-600',
                                    default => 'bg-slate-600'
                                };
                            ?>
                            <div class="w-10 h-10 <?php echo e($stepColorClass); ?> text-white rounded-lg flex items-center justify-center font-semibold text-sm">
                                <?php echo e($index + 1); ?>

                            </div>
                        </div>
                        <div class="ml-6 flex-1">
                            <h3 class="text-xl font-semibold text-slate-900 mb-2"><?php echo e($screenshot['title']); ?></h3>
                            <p class="text-slate-600 mb-4"><?php echo e($screenshot['description']); ?></p>
                            
                            <!-- Screenshot Placeholder -->
                            <div class="<?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50' : 'bg-slate-50'); ?> rounded-lg p-8 border <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'border-green-200' : 'border-slate-200'); ?>">
                                <div class="text-center">
                                    <i class="fas fa-image text-4xl <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-300' : 'text-slate-300'); ?> mb-3"></i>
                                    <p class="<?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-700' : 'text-slate-700'); ?> font-medium"><?php echo e($screenshot['title']); ?> Interface</p>
                                    <p class="text-sm <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-500' : 'text-slate-500'); ?> mt-2">Route: <?php echo e($screenshot['route']); ?></p>
                                    <?php if(auth()->guard()->check()): ?>
                                        <?php if(auth()->user()->hasRole($role) || auth()->user()->hasRole('admin')): ?>
                                        <?php
                                            $btnColorClass = match($role) {
                                                'student' => 'bg-blue-600 hover:bg-blue-700',
                                                'coordinator' => 'bg-green-600 hover:bg-green-700',
                                                'supervisor' => 'bg-purple-600 hover:bg-purple-700',
                                                'admin' => 'bg-red-600 hover:bg-red-700',
                                                default => 'bg-slate-900 hover:bg-slate-800'
                                            };
                                        ?>
                                        <a href="<?php echo e(route($screenshot['route'])); ?>" 
                                           class="inline-block mt-4 px-6 py-2 <?php echo e($btnColorClass); ?> text-white rounded-lg font-medium transition text-sm">
                                            <i class="fas fa-external-link-alt mr-2"></i>View Live
                                        </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Feature Highlights -->
                            <?php if($index === 0): ?>
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="<?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50 border-green-100' : 'bg-slate-50 border-slate-100'); ?> rounded-lg p-4 border">
                                    <i class="fas fa-bolt <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600'); ?> mb-2"></i>
                                    <h4 class="font-semibold <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-900' : 'text-slate-900'); ?> mb-1 text-sm">Quick Access</h4>
                                    <p class="text-sm <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600'); ?>">Navigate easily with intuitive interface</p>
                                </div>
                                <div class="<?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50 border-green-100' : 'bg-slate-50 border-slate-100'); ?> rounded-lg p-4 border">
                                    <i class="fas fa-chart-line <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600'); ?> mb-2"></i>
                                    <h4 class="font-semibold <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-900' : 'text-slate-900'); ?> mb-1 text-sm">Real-time Updates</h4>
                                    <p class="text-sm <?php echo e(in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600'); ?>">See changes instantly as they happen</p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>


    </div>

    <!-- CTA Section -->
    

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center">
            <p class="text-sm text-slate-600">&copy; <?php echo e(date('Y')); ?> NGIPA. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/demo/role.blade.php ENDPATH**/ ?>