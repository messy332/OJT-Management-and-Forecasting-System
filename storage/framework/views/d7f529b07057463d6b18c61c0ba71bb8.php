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

    <!-- Hero Section -->
    <div class="bg-white border-b border-gray-200 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-semibold text-slate-900 mb-3"><?php echo e($demoData['name']); ?> Interface</h1>
            <p class="text-lg text-slate-600">Explore the features and capabilities available to this role</p>
        </div>
    </div>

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

        <!-- Key Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <?php
                $features = [];
                switch($role) {
                    case 'student':
                        $features = [
                            ['icon' => 'clock', 'title' => 'Attendance Tracking', 'desc' => 'Check-in/out with GPS verification'],
                            ['icon' => 'tasks', 'title' => 'Task Management', 'desc' => 'View and complete assigned tasks'],
                            ['icon' => 'star', 'title' => 'Evaluations', 'desc' => 'Access performance reviews']
                        ];
                        break;
                    case 'coordinator':
                        $features = [
                            ['icon' => 'users', 'title' => 'Student Management', 'desc' => 'Full CRUD operations'],
                            ['icon' => 'building', 'title' => 'Office Management', 'desc' => 'Manage partner organizations'],
                            ['icon' => 'chart-bar', 'title' => 'Analytics', 'desc' => 'Comprehensive reports']
                        ];
                        break;
                    case 'supervisor':
                        $features = [
                            ['icon' => 'user-check', 'title' => 'Approve Attendance', 'desc' => 'Review and approve records'],
                            ['icon' => 'clipboard-list', 'title' => 'Assign Tasks', 'desc' => 'Create and manage tasks'],
                            ['icon' => 'award', 'title' => 'Evaluate', 'desc' => 'Conduct performance reviews']
                        ];
                        break;
                    case 'admin':
                        $features = [
                            ['icon' => 'user-shield', 'title' => 'User Management', 'desc' => 'Control all user accounts'],
                            ['icon' => 'cog', 'title' => 'System Control', 'desc' => 'Full administrative access'],
                            ['icon' => 'database', 'title' => 'Data Management', 'desc' => 'Export and analyze all data']
                        ];
                        break;
                }
            ?>

            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $featureBgClass = match($role) {
                    'coordinator' => 'bg-green-100',
                    'supervisor' => 'bg-purple-100',
                    'student' => 'bg-blue-100',
                    'admin' => 'bg-red-100',
                    default => 'bg-slate-100'
                };
                $featureTextClass = match($role) {
                    'coordinator' => 'text-green-700',
                    'supervisor' => 'text-purple-700',
                    'student' => 'text-blue-700',
                    'admin' => 'text-red-700',
                    default => 'text-slate-700'
                };
                $featureTitleClass = match($role) {
                    'coordinator' => 'text-green-900',
                    'supervisor' => 'text-purple-900',
                    'student' => 'text-blue-900',
                    'admin' => 'text-red-900',
                    default => 'text-slate-900'
                };
                $featureDescClass = match($role) {
                    'coordinator' => 'text-green-600',
                    'supervisor' => 'text-purple-600',
                    'student' => 'text-blue-600',
                    'admin' => 'text-red-600',
                    default => 'text-slate-600'
                };
            ?>
            <div class="bg-white rounded-lg border border-gray-200 p-6 hover:border-gray-300 transition">
                <div class="w-12 h-12 <?php echo e($featureBgClass); ?> rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-<?php echo e($feature['icon']); ?> text-xl <?php echo e($featureTextClass); ?>"></i>
                </div>
                <h3 class="text-lg font-semibold <?php echo e($featureTitleClass); ?> mb-2"><?php echo e($feature['title']); ?></h3>
                <p class="<?php echo e($featureDescClass); ?> text-sm"><?php echo e($feature['desc']); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Workflow Diagram -->
        <div class="bg-white rounded-lg border border-gray-200 p-8">
            <h2 class="text-2xl font-semibold text-slate-900 mb-6">Typical Workflow</h2>
            
            <?php
                $workflows = [];
                switch($role) {
                    case 'student':
                        $workflows = [
                            'Login to dashboard',
                            'Check-in for the day',
                            'View assigned tasks',
                            'Complete tasks and update progress',
                            'Check-out at end of day',
                            'View evaluations and feedback'
                        ];
                        break;
                    case 'coordinator':
                        $workflows = [
                            'Review dashboard statistics',
                            'Add new students to system',
                            'Assign students to offices',
                            'Monitor attendance and progress',
                            'Approve leave requests',
                            'Generate monthly reports'
                        ];
                        break;
                    case 'supervisor':
                        $workflows = [
                            'Check dashboard for updates',
                            'Review pending attendance',
                            'Approve or edit records',
                            'Create tasks for students',
                            'Monitor task completion',
                            'Conduct evaluations'
                        ];
                        break;
                    case 'admin':
                        $workflows = [
                            'Monitor system-wide activity',
                            'Create user accounts',
                            'Manage offices and companies',
                            'Review all attendance records',
                            'Override actions if needed',
                            'Export system reports'
                        ];
                        break;
                }
            ?>

            <div class="space-y-3">
                <?php $__currentLoopData = $workflows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $workflowBgClass = match($role) {
                        'coordinator' => 'bg-green-600',
                        'supervisor' => 'bg-purple-600',
                        'student' => 'bg-blue-600',
                        'admin' => 'bg-red-600',
                        default => 'bg-slate-600'
                    };
                    $workflowBoxBgClass = match($role) {
                        'coordinator' => 'bg-green-50 border-green-200',
                        'supervisor' => 'bg-purple-50 border-purple-200',
                        'student' => 'bg-blue-50 border-blue-200',
                        'admin' => 'bg-red-50 border-red-200',
                        default => 'bg-slate-50 border-slate-200'
                    };
                    $workflowTextClass = match($role) {
                        'coordinator' => 'text-green-800',
                        'supervisor' => 'text-purple-800',
                        'student' => 'text-blue-800',
                        'admin' => 'text-red-800',
                        default => 'text-slate-800'
                    };
                    $workflowArrowClass = match($role) {
                        'coordinator' => 'text-green-300',
                        'supervisor' => 'text-purple-300',
                        'student' => 'text-blue-300',
                        'admin' => 'text-red-300',
                        default => 'text-slate-300'
                    };
                ?>
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-8 h-8 <?php echo e($workflowBgClass); ?> text-white rounded-lg flex items-center justify-center text-sm font-semibold">
                        <?php echo e($index + 1); ?>

                    </div>
                    <div class="ml-4 flex-1">
                        <div class="<?php echo e($workflowBoxBgClass); ?> rounded-lg px-4 py-3 border">
                            <p class="<?php echo e($workflowTextClass); ?> font-medium text-sm"><?php echo e($step); ?></p>
                        </div>
                    </div>
                    <?php if($index < count($workflows) - 1): ?>
                    <div class="ml-4">
                        <i class="fas fa-arrow-down <?php echo e($workflowArrowClass); ?>"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-green-700 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-semibold text-white mb-4">Ready to Experience It Live?</h2>
            <p class="text-lg text-green-100 mb-8">
                <?php if(auth()->guard()->check()): ?>
                    Access your dashboard to explore all features
                <?php else: ?>
                    Sign up now to start using NGIPA
                <?php endif; ?>
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo e(route('demo.index')); ?>" class="px-8 py-3 bg-white text-green-700 rounded-lg font-medium hover:bg-green-50 transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>View Other Roles
                </a>
                <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="px-8 py-3 bg-green-800 hover:bg-green-900 text-white rounded-lg font-medium transition duration-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>Go to Dashboard
                </a>
                <?php else: ?>
                <a href="<?php echo e(url('/')); ?>" class="px-8 py-3 bg-green-800 hover:bg-green-900 text-white rounded-lg font-medium transition duration-200">
                    <i class="fas fa-user-plus mr-2"></i>Sign Up Free
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-green-900 text-green-100 py-8 border-t border-green-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm">&copy; <?php echo e(date('Y')); ?> NGIPA - NextGen Internship Progress and Assessment System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/demo/role.blade.php ENDPATH**/ ?>