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
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <a href="<?php echo e(route('evaluations.index')); ?>" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Evaluations
                </a>
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Evaluation Details</h1>
                        <p class="text-gray-600 mt-1">Submitted on <?php echo e($evaluation->submitted_at?->format('F d, Y') ?? 'Draft'); ?></p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                        <?php if($evaluation->status === 'approved'): ?> bg-green-100 text-green-800
                        <?php elseif($evaluation->status === 'submitted'): ?> bg-blue-100 text-blue-800
                        <?php else: ?> bg-gray-100 text-gray-800
                        <?php endif; ?>">
                        <?php echo e(ucfirst($evaluation->status)); ?>

                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Performance Ratings -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6">Performance Ratings</h2>
                        
                        <div class="space-y-4">
                            <?php if($evaluation->technical_skills_rating): ?>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-700">Technical Skills</span>
                                <div class="flex items-center">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= $evaluation->technical_skills_rating ? 'text-yellow-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                    <span class="ml-2 text-gray-900 font-medium"><?php echo e($evaluation->technical_skills_rating); ?>/5</span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->communication_rating): ?>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-700">Communication Skills</span>
                                <div class="flex items-center">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= $evaluation->communication_rating ? 'text-yellow-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                    <span class="ml-2 text-gray-900 font-medium"><?php echo e($evaluation->communication_rating); ?>/5</span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->teamwork_rating): ?>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-700">Teamwork & Collaboration</span>
                                <div class="flex items-center">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= $evaluation->teamwork_rating ? 'text-yellow-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                    <span class="ml-2 text-gray-900 font-medium"><?php echo e($evaluation->teamwork_rating); ?>/5</span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->punctuality_rating): ?>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-700">Punctuality & Attendance</span>
                                <div class="flex items-center">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= $evaluation->punctuality_rating ? 'text-yellow-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                    <span class="ml-2 text-gray-900 font-medium"><?php echo e($evaluation->punctuality_rating); ?>/5</span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->initiative_rating): ?>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-700">Initiative & Proactiveness</span>
                                <div class="flex items-center">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= $evaluation->initiative_rating ? 'text-yellow-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                    <span class="ml-2 text-gray-900 font-medium"><?php echo e($evaluation->initiative_rating); ?>/5</span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->professionalism_rating): ?>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 font-medium">Overall Performance</span>
                                <div class="flex items-center">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= $evaluation->professionalism_rating ? 'text-yellow-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    <?php endfor; ?>
                                    <span class="ml-2 text-gray-900 font-medium"><?php echo e($evaluation->professionalism_rating); ?>/5</span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Comments & Feedback -->
                    <?php if($evaluation->comments): ?>
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Comments & Feedback</h3>
                        <p class="text-gray-700 whitespace-pre-line"><?php echo e($evaluation->comments); ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Recommendations -->
                    <?php if($evaluation->recommendations): ?>
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Recommendations</h3>
                        <p class="text-gray-700 whitespace-pre-line"><?php echo e($evaluation->recommendations); ?></p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Student Information -->
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                        <div class="bg-green-500 text-white p-4">
                            <h3 class="font-semibold">Student Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-center mb-4">
                                <div class="w-20 h-20 bg-green-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                                    <?php echo e(strtoupper(substr($evaluation->personalInformation->fname ?? 'N', 0, 1) . substr($evaluation->personalInformation->lname ?? 'A', 0, 1))); ?>

                                </div>
                            </div>
                            <div class="text-center mb-6">
                                <h4 class="text-xl font-semibold text-gray-900">
                                    <?php echo e($evaluation->personalInformation->fname ?? ''); ?> <?php echo e($evaluation->personalInformation->lname ?? ''); ?>

                                </h4>
                                <p class="text-gray-600"><?php echo e($evaluation->student_id); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Overall Rating -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-3">Overall Rating</h3>
                        <div class="text-center">
                            <div class="text-5xl font-bold text-green-600 mb-2">
                                <?php echo e(number_format($evaluation->overall_rating ?? 0, 1)); ?>

                            </div>
                            <div class="flex justify-center mb-2">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <svg class="w-6 h-6 <?php echo e($i <= round($evaluation->overall_rating ?? 0) ? 'text-yellow-500' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                <?php endfor; ?>
                            </div>
                            <p class="text-green-700 font-medium"><?php echo e($evaluation->getRatingLabel()); ?></p>
                        </div>
                    </div>

                    <!-- Evaluator Info -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Evaluator</h3>
                        <p class="text-gray-700"><?php echo e($evaluation->evaluator->name ?? 'N/A'); ?></p>
                        <p class="text-sm text-gray-500 mt-1"><?php echo e($evaluation->evaluation_date->format('F d, Y')); ?></p>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/show.blade.php ENDPATH**/ ?>