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
                <a href="<?php echo e(url()->previous()); ?>" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Student Details
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Student Performance Evaluation</h1>
                <p class="text-gray-600 mt-1">On-the-Job Training Assessment Form</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Form -->
                <div class="lg:col-span-2">
                    <form action="<?php echo e(route('evaluations.store')); ?>" method="POST" id="evaluationForm">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="student_id" value="<?php echo e($student->student_id); ?>">
                        <?php if($ojtInfo): ?>
                        <input type="hidden" name="ojt_id" value="<?php echo e($ojtInfo->ojt_id); ?>">
                        <?php endif; ?>
                        <input type="hidden" name="evaluation_date" value="<?php echo e(date('Y-m-d')); ?>">

                        <!-- Performance Evaluation Form -->
                        <div class="bg-green-500 text-white p-6 rounded-t-lg">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                <div>
                                    <h2 class="text-xl font-semibold">Performance Evaluation Form</h2>
                                    <p class="text-green-100 text-sm">Complete all rating categories below to submit the evaluation</p>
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
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'technical_skills_rating'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'communication_rating'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'teamwork_rating'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'punctuality_rating'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'initiative_rating'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                                    <?php echo $__env->make('evaluations.partials.rating-input', ['name' => 'overall_rating'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                                placeholder="Enter your detailed comments here..."></textarea>
                        </div>

                        <!-- Recommendations -->
                        <div class="bg-white shadow-sm rounded-lg p-6 mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Recommendations</h3>
                            <p class="text-gray-600 text-sm mb-4">Any recommendations for future development or career guidance</p>
                            <textarea 
                                name="recommendations" 
                                rows="5" 
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500"
                                placeholder="Enter your recommendations here..."></textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-4 mt-6">
                            <a href="<?php echo e(url()->previous()); ?>" 
                               class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Save Evaluation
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
                                    <?php echo e(strtoupper(substr($student->fname, 0, 1) . substr($student->lname, 0, 1))); ?>

                                </div>
                            </div>
                            <div class="text-center mb-6">
                                <h4 class="text-xl font-semibold text-gray-900"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></h4>
                                <p class="text-gray-600"><?php echo e($student->student_id); ?></p>
                            </div>
                            
                            <?php if($ojtInfo): ?>
                            <div class="space-y-3 text-sm">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-700">Skills/Specialization</p>
                                        <p class="text-gray-600"><?php echo e($ojtInfo->skills_specialization ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-700">Assigned Office</p>
                                        <p class="text-gray-600"><?php echo e($ojtInfo->assigned_office ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-700">Supervisor</p>
                                        <p class="text-gray-600"><?php echo e($ojtInfo->supervisor_fname ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-700">OJT Period</p>
                                        <p class="text-gray-600">
                                            <?php echo e($ojtInfo->ojt_start_date ? $ojtInfo->ojt_start_date->format('M d, Y') : 'N/A'); ?>

                                            <?php if($ojtInfo->ojt_end_date): ?>
                                                - <?php echo e($ojtInfo->ojt_end_date->format('M d, Y')); ?>

                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-700">Hours Progress</p>
                                        <p class="text-gray-600"><?php echo e($ojtInfo->hours_rendered ?? 0); ?> / <?php echo e($ojtInfo->required_ojt_hours ?? 0); ?> hours</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-gray-700">Status</p>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            <?php if($ojtInfo->ojt_status === 'Completed'): ?> bg-green-100 text-green-800
                                            <?php elseif($ojtInfo->ojt_status === 'Ongoing'): ?> bg-blue-100 text-blue-800
                                            <?php else: ?> bg-gray-100 text-gray-800
                                            <?php endif; ?>">
                                            <?php echo e($ojtInfo->ojt_status ?? 'N/A'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="text-center text-gray-500 text-sm py-4">
                                <p>No OJT information available</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Evaluation Guidelines -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-4">Evaluation Guidelines</h3>
                        
                        <div class="mb-4">
                            <p class="font-medium text-green-900 mb-2">Rating Scale:</p>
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

                        <div>
                            <p class="font-medium text-green-900 mb-2">Tips:</p>
                            <ul class="space-y-1 text-sm text-green-700">
                                <li>• Be objective and fair in your assessment</li>
                                <li>• Provide specific examples in comments</li>
                                <li>• Focus on constructive feedback</li>
                                <li>• Consider the student's learning curve</li>
                            </ul>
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
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/create.blade.php ENDPATH**/ ?>