<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGIPA System Demo - Role Overview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-slate-700">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                    <h1 class="text-xl font-semibold text-slate-900">NGIPA System Demo</h1>
                </div>
                <a href="<?php echo e(url('/')); ?>" class="text-slate-600 hover:text-slate-900 px-4 py-2 text-sm font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Home
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-white border-b border-gray-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4">Explore NGIPA by Role</h1>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Discover how each role interacts with the system. Click on any role below to see a detailed walkthrough of their features and capabilities.
            </p>
        </div>
    </div>

    <!-- Roles Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="relative">
            <!-- Previous Button -->
            <button id="prevBtn" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 w-12 h-12 bg-white border-2 border-slate-300 rounded-full flex items-center justify-center text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-chevron-left"></i>
            </button>

            <!-- Cards Container -->
            <div class="overflow-hidden">
                <div id="rolesContainer" class="flex gap-6 transition-transform duration-500 ease-in-out">
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:border-slate-300 hover:shadow-md transition duration-300 flex flex-col w-80 flex-shrink-0">
                    <!-- Role Header -->
                    <div class="border-b border-gray-200 p-6 bg-slate-50">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-slate-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-<?php echo e($role['icon']); ?> text-2xl text-slate-700"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h2 class="text-xl font-semibold text-slate-900"><?php echo e($role['name']); ?></h2>
                                <p class="text-slate-600 text-sm mt-1"><?php echo e($role['description']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Features List -->
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-sm font-semibold text-slate-900 uppercase tracking-wide mb-4">Key Features</h3>
                        <ul class="space-y-2.5 mb-6 flex-1">
                            <?php $__currentLoopData = $role['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-slate-400 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-slate-700 text-sm leading-relaxed"><?php echo e($feature); ?></span>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                        <!-- Demo Steps Preview -->
                        <div class="bg-slate-50 rounded-lg p-4 mb-6 border border-slate-100">
                            <h4 class="text-xs font-semibold text-slate-900 uppercase tracking-wide mb-3">Demo Walkthrough</h4>
                            <div class="space-y-2.5">
                                <?php $__currentLoopData = $role['demo_steps']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-start text-sm">
                                    <span class="w-6 h-6 bg-white border border-slate-200 text-slate-600 rounded-full flex items-center justify-center text-xs font-semibold mr-3 flex-shrink-0 mt-0.5">
                                        <?php echo e($index + 1); ?>

                                    </span>
                                    <span class="text-slate-700 leading-relaxed"><?php echo e($step['title']); ?></span>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        <!-- View Demo Button -->
                        <a href="<?php echo e(route('demo.role', strtolower(str_replace(' ', '-', explode(' ', $role['name'])[count(explode(' ', $role['name'])) - 1])))); ?>" 
                           class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-3 rounded-lg font-medium transition duration-200 text-sm">
                            <i class="fas fa-play-circle mr-2"></i>View Interactive Demo
                        </a>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Next Button -->
            <button id="nextBtn" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 w-12 h-12 bg-white border-2 border-slate-300 rounded-full flex items-center justify-center text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Dots Indicator -->
        <div class="flex justify-center gap-2 mt-8">
            <button class="dot w-2.5 h-2.5 rounded-full bg-green-600 transition" data-index="0"></button>
            <button class="dot w-2.5 h-2.5 rounded-full bg-slate-300 transition" data-index="1"></button>
            <button class="dot w-2.5 h-2.5 rounded-full bg-slate-300 transition" data-index="2"></button>
            <button class="dot w-2.5 h-2.5 rounded-full bg-slate-300 transition" data-index="3"></button>
        </div>
    </div>

    <script>
        const container = document.getElementById('rolesContainer');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const dots = document.querySelectorAll('.dot');
        let currentIndex = 0;
        const totalCards = <?php echo e(count($roles)); ?>;
        const cardWidth = 320 + 24; // 320px (w-80) + 24px (gap-6)

        function updateCarousel() {
            const offset = -currentIndex * cardWidth;
            container.style.transform = `translateX(${offset}px)`;
            
            // Update buttons
            prevBtn.disabled = currentIndex === 0;
            nextBtn.disabled = currentIndex === totalCards - 1;
            
            // Update dots
            dots.forEach((dot, index) => {
                if (index === currentIndex) {
                    dot.classList.remove('bg-slate-300');
                    dot.classList.add('bg-green-600');
                } else {
                    dot.classList.remove('bg-green-600');
                    dot.classList.add('bg-slate-300');
                }
            });
        }

        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateCarousel();
            }
        });

        nextBtn.addEventListener('click', () => {
            if (currentIndex < totalCards - 1) {
                currentIndex++;
                updateCarousel();
            }
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                updateCarousel();
            });
        });

        // Initialize
        updateCarousel();
    </script>

    <!-- System Flow Section -->
    <div class="bg-white border-t border-gray-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-semibold text-center text-slate-900 mb-12">How Roles Work Together</h2>
            
            <!-- Main Flow -->
            <div class="flex flex-col items-center gap-8">
                <!-- Top Row: Student -> Supervisor -> Coordinator -->
                <div class="flex items-center justify-center gap-4 flex-wrap">
                    <!-- Student -->
                    <div class="text-center w-56">
                        <div class="w-20 h-20 bg-slate-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user-graduate text-3xl text-slate-700"></i>
                        </div>
                        <h3 class="font-semibold text-slate-900 mb-2">OJT Student</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Tracks attendance, completes tasks, receives evaluations</p>
                    </div>

                    <!-- Arrow -->
                    <div class="flex items-center justify-center px-4">
                        <i class="fas fa-arrow-right text-3xl text-slate-300"></i>
                    </div>

                    <!-- Supervisor -->
                    <div class="text-center w-56">
                        <div class="w-20 h-20 bg-slate-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user-check text-3xl text-slate-700"></i>
                        </div>
                        <h3 class="font-semibold text-slate-900 mb-2">Supervisor</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Approves attendance, assigns tasks, evaluates performance</p>
                    </div>

                    <!-- Arrow -->
                    <div class="flex items-center justify-center px-4">
                        <i class="fas fa-arrow-right text-3xl text-slate-300"></i>
                    </div>

                    <!-- Coordinator -->
                    <div class="text-center w-56">
                        <div class="w-20 h-20 bg-slate-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user-tie text-3xl text-slate-700"></i>
                        </div>
                        <h3 class="font-semibold text-slate-900 mb-2">Coordinator</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Manages students, monitors progress, generates reports</p>
                    </div>
                </div>

                <!-- Connecting Line -->
                <div class="w-px h-12 bg-slate-300"></div>

                <!-- Bottom: Super Admin -->
                <div class="text-center">
                    <div class="inline-block bg-slate-50 rounded-lg p-8 border border-slate-200 max-w-md">
                        <div class="w-20 h-20 bg-slate-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user-shield text-3xl text-slate-700"></i>
                        </div>
                        <h3 class="font-semibold text-slate-900 mb-2 text-lg">Super Admin</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Oversees entire system with full access to all features and administrative controls</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-green-700 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-semibold text-white mb-4">Ready to Get Started?</h2>
            <p class="text-lg text-green-100 mb-8">
                Join hundreds of institutions already using NGIPA to manage their internship programs.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo e(url('/')); ?>" class="px-8 py-3 bg-white text-green-700 rounded-lg font-medium hover:bg-green-50 transition duration-200">
                    <i class="fas fa-home mr-2"></i>Back to Home
                </a>
                <?php if(auth()->guard()->guest()): ?>
                <button onclick="window.location.href='<?php echo e(url('/')); ?>#register'" class="px-8 py-3 bg-green-800 hover:bg-green-900 text-white rounded-lg font-medium transition duration-200">
                    <i class="fas fa-user-plus mr-2"></i>Sign Up Free
                </button>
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
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/demo/index.blade.php ENDPATH**/ ?>