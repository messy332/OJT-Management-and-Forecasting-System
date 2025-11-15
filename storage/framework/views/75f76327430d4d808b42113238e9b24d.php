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
                <a href="<?php echo e(route('evaluations.show', $evaluation)); ?>" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Evaluation
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Edit Performance Evaluation</h1>
                <p class="text-gray-600 mt-1">Update the evaluation details below</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Form -->
                <div class="lg:col-span-2">
                    <form action="<?php echo e(route('evaluations.update', $evaluation)); ?>" method="POST" id="evaluationForm">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="evaluation_date" value="<?php echo e($evaluation->evaluation_date->format('Y-m-d')); ?>">

                        <!-- Performance Evaluation Form -->
                        <div class="bg-green-500 text-white p-6 rounded-t-lg">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                <div>
                                    <h2 class="text-xl font-semibold">Performance Evaluation Form</h2>
                                    <p class="text-green-100 text-sm">Update the rating categories below</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white shadow-sm rounded-b-lg p-6 space-y-8">
                            <!-- 1. Technical Skills -->
                            <div class="border-b pb-6">
                                <div class="flex items-start mb-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">
                                        1
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">Technical Skills</h3>
                                        <p class="text-gray-600 text-sm">Rate the student's technical competency and ability to apply learned skills</p>
                                    </div>
                                </div>
                                <div class="ml-14">
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'technical_skills_rating', 'value' => $evaluation->technical_skills_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>

                            <!-- 2. Communication Skills -->
                            <div class="border-b pb-6">
                                <div class="flex items-start mb-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">
                                        2
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">Communication Skills</h3>
                                        <p class="text-gray-600 text-sm">Evaluate verbal and written communication abilities</p>
                                    </div>
                                </div>
                                <div class="ml-14">
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'communication_rating', 'value' => $evaluation->communication_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>

                            <!-- 3. Teamwork & Collaboration -->
                            <div class="border-b pb-6">
                                <div class="flex items-start mb-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">
                                        3
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">Teamwork & Collaboration</h3>
                                        <p class="text-gray-600 text-sm">Assess ability to work effectively with others</p>
                                    </div>
                                </div>
                                <div class="ml-14">
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'teamwork_rating', 'value' => $evaluation->teamwork_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>

                            <!-- 4. Punctuality & Attendance -->
                            <div class="border-b pb-6">
                                <div class="flex items-start mb-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">
                                        4
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">Punctuality & Attendance</h3>
                                        <p class="text-gray-600 text-sm">Rate timeliness and attendance consistency</p>
                                    </div>
                                </div>
                                <div class="ml-14">
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'punctuality_rating', 'value' => $evaluation->punctuality_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>

                            <!-- 5. Initiative & Proactiveness -->
                            <div class="border-b pb-6">
                                <div class="flex items-start mb-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">
                                        5
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">Initiative & Proactiveness</h3>
                                        <p class="text-gray-600 text-sm">Evaluate self-motivation and willingness to take on challenges</p>
                                    </div>
                                </div>
                                <div class="ml-14">
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'initiative_rating', 'value' => $evaluation->initiative_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>

                            <!-- 6. Overall Performance -->
                            <div class="pb-6">
                                <div class="flex items-start mb-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">
                                        6
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">Overall Performance</h3>
                                        <p class="text-gray-600 text-sm">General assessment of the student's overall performance</p>
                                    </div>
                                </div>
                                <div class="ml-14">
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'overall_rating', 'value' => $evaluation->professionalism_rating], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Comments & Feedback -->
                        <div class="bg-white shadow-sm rounded-lg p-6 mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Comments & Feedback</h3>
                            <p class="text-gray-600 text-sm mb-4">Provide detailed feedback about the student's performance, strengths, and areas for improvement</p>
                            <textarea 
                                name="comments" 
                                rows="5" 
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                placeholder="Enter your detailed comments here..."><?php echo e(old('comments', $evaluation->comments)); ?></textarea>
                        </div>

                        <!-- Recommendations -->
                        <div class="bg-white shadow-sm rounded-lg p-6 mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Recommendations</h3>
                            <p class="text-gray-600 text-sm mb-4">Any recommendations for future development or career guidance</p>
                            <textarea 
                                name="recommendations" 
                                rows="5" 
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                placeholder="Enter your recommendations here..."><?php echo e(old('recommendations', $evaluation->recommendations)); ?></textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-4 mt-6">
                            <a href="<?php echo e(route('evaluations.show', $evaluation)); ?>" 
                               class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Update Evaluation
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Student Information -->
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                        <div class="bg-green-500 text-white p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <h3 class="font-semibold">Student Information</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-center mb-4">
                                <div class="w-20 h-20 bg-green-500 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                                    <?php echo e(strtoupper(substr($student->fname ?? 'N', 0, 1) . substr($student->lname ?? 'A', 0, 1))); ?>

                                </div>
                            </div>
                            <div class="text-center mb-6">
                                <h4 class="text-xl font-semibold text-gray-900"><?php echo e($student->fname ?? ''); ?> <?php echo e($student->lname ?? ''); ?></h4>
                                <p class="text-gray-600"><?php echo e($evaluation->student_id); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Evaluation Guidelines -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-4">Rating Scale</h3>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex items-start">
                                <span class="text-yellow-500 mr-2">★</span>
                                <div>
                                    <span class="font-medium text-green-900">5 - Excellent:</span>
                                    <span class="text-green-700"> Exceeds expectations</span>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <span class="text-yellow-500 mr-2">★</span>
                                <div>
                                    <span class="font-medium text-green-900">4 - Good:</span>
                                    <span class="text-green-700"> Meets expectations well</span>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <span class="text-yellow-500 mr-2">★</span>
                                <div>
                                    <span class="font-medium text-green-900">3 - Satisfactory:</span>
                                    <span class="text-green-700"> Meets basic expectations</span>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <span class="text-yellow-500 mr-2">★</span>
                                <div>
                                    <span class="font-medium text-green-900">2 - Needs Improvement:</span>
                                    <span class="text-green-700"> Below expectations</span>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <span class="text-yellow-500 mr-2">★</span>
                                <div>
                                    <span class="font-medium text-green-900">1 - Poor:</span>
                                    <span class="text-green-700"> Well below expectations</span>
                                </div>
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/edit.blade.php ENDPATH**/ ?>