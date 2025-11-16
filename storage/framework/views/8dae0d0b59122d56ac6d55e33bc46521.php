

<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="<?php echo e(route('supervisor.evaluations')); ?>" class="inline-flex items-center text-gray-600 hover:text-gray-900">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Evaluations
            </a>
        </div>

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Evaluation Details</h1>
                <?php if($evaluations->count() > 0): ?>
                <p class="text-gray-600 mt-1">Submitted on <?php echo e($evaluations->first()->evaluation_date->format('F d, Y')); ?></p>
                <?php endif; ?>
            </div>
            <?php if($evaluations->count() > 0): ?>
            <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">
                <?php echo e($evaluations->first()->status ?? 'Submitted'); ?>

            </span>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Performance Ratings -->
            <div class="lg:col-span-2 space-y-6">
                <?php if($evaluations->count() > 0): ?>
                <?php
                    $evaluation = $evaluations->first();
                ?>
                
                <!-- Performance Ratings Card -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Performance Ratings</h2>
                    
                    <div class="space-y-4">
                        <!-- Technical Skills -->
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">Technical Skills</span>
                            <div class="flex items-center space-x-2">
                                <div class="flex">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= ($evaluation->technical_skills_rating ?? 0) ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-gray-900 font-semibold"><?php echo e($evaluation->technical_skills_rating ?? 0); ?>/5</span>
                            </div>
                        </div>

                        <!-- Communication Skills -->
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">Communication Skills</span>
                            <div class="flex items-center space-x-2">
                                <div class="flex">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= ($evaluation->communication_rating ?? 0) ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-gray-900 font-semibold"><?php echo e($evaluation->communication_rating ?? 0); ?>/5</span>
                            </div>
                        </div>

                        <!-- Teamwork & Collaboration -->
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">Teamwork & Collaboration</span>
                            <div class="flex items-center space-x-2">
                                <div class="flex">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= ($evaluation->teamwork_rating ?? 0) ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-gray-900 font-semibold"><?php echo e($evaluation->teamwork_rating ?? 0); ?>/5</span>
                            </div>
                        </div>

                        <!-- Punctuality & Attendance -->
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">Punctuality & Attendance</span>
                            <div class="flex items-center space-x-2">
                                <div class="flex">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= ($evaluation->punctuality_rating ?? 0) ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-gray-900 font-semibold"><?php echo e($evaluation->punctuality_rating ?? 0); ?>/5</span>
                            </div>
                        </div>

                        <!-- Initiative & Proactiveness -->
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">Initiative & Proactiveness</span>
                            <div class="flex items-center space-x-2">
                                <div class="flex">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= ($evaluation->initiative_rating ?? 0) ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-gray-900 font-semibold"><?php echo e($evaluation->initiative_rating ?? 0); ?>/5</span>
                            </div>
                        </div>

                        <!-- Overall Performance -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <span class="text-gray-900 font-semibold">Overall Performance</span>
                            <div class="flex items-center space-x-2">
                                <div class="flex">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <svg class="w-5 h-5 <?php echo e($i <= ($evaluation->overall_rating ?? 0) ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-gray-900 font-bold text-lg"><?php echo e($evaluation->overall_rating ?? 0); ?>/5</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Comments & Feedback -->
                <?php if($evaluation->comments): ?>
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Comments & Feedback</h2>
                    <p class="text-gray-700"><?php echo e($evaluation->comments); ?></p>
                </div>
                <?php endif; ?>

                <!-- Recommendations -->
                <?php if($evaluation->recommendations): ?>
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Recommendations</h2>
                    <p class="text-gray-700"><?php echo e($evaluation->recommendations); ?></p>
                </div>
                <?php endif; ?>
                <?php else: ?>
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Evaluations Yet</h3>
                    <p class="text-gray-600 mb-8">This student hasn't been evaluated yet.</p>
                    <a href="<?php echo e(route('supervisor.evaluations.create', $student->ojt_id)); ?>" 
                       class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Create Evaluation
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right Column - Student Info & Overall Rating -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Student Information Card -->
                <div class="bg-green-50 rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Student Information</h3>
                    
                    <div class="flex flex-col items-center mb-6">
                        <div class="w-20 h-20 bg-green-600 rounded-full flex items-center justify-center mb-3">
                            <span class="text-white text-2xl font-bold">
                                <?php echo e(substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1)); ?><?php echo e(substr($student->schoolInformation->personalInformation->lname ?? '', 0, 1)); ?>

                            </span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900">
                            <?php echo e($student->schoolInformation->personalInformation->fname ?? 'Unknown'); ?> 
                            <?php echo e($student->schoolInformation->personalInformation->lname ?? ''); ?>

                        </h4>
                        <p class="text-gray-600"><?php echo e($student->student_id); ?></p>
                    </div>
                </div>

                <!-- Overall Rating Card -->
                <?php if($evaluations->count() > 0): ?>
                <?php
                    $evaluation = $evaluations->first();
                    $overallRating = $evaluation->overall_rating ?? 0;
                    $ratingLabel = 'Not Rated';
                    if ($overallRating >= 4.5) {
                        $ratingLabel = 'Outstanding';
                    } elseif ($overallRating >= 3.5) {
                        $ratingLabel = 'Very Good';
                    } elseif ($overallRating >= 2.5) {
                        $ratingLabel = 'Good';
                    } elseif ($overallRating >= 1.5) {
                        $ratingLabel = 'Fair';
                    } else {
                        $ratingLabel = 'Needs Improvement';
                    }
                ?>
                <div class="bg-green-50 rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-bold text-green-900 mb-4">Overall Rating</h3>
                    
                    <div class="text-center">
                        <div class="text-6xl font-bold text-green-600 mb-2">
                            <?php echo e(number_format($overallRating, 1)); ?>

                        </div>
                        <div class="flex justify-center mb-3">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <svg class="w-6 h-6 <?php echo e($i <= $overallRating ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            <?php endfor; ?>
                        </div>
                        <div class="text-lg font-semibold text-green-900"><?php echo e($ratingLabel); ?></div>
                    </div>
                </div>

                <!-- Evaluator Card -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Evaluator</h3>
                    
                    <div class="space-y-2">
                        <p class="text-gray-900 font-semibold"><?php echo e($evaluation->evaluator->name ?? 'Super Admin'); ?></p>
                        <p class="text-gray-600 text-sm"><?php echo e($evaluation->evaluation_date->format('F d, Y')); ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Footer -->
<footer class="bg-white border-t border-gray-200 py-4 mt-8">
    <div class="max-w-7xl mx-auto px-6 text-center text-gray-600 text-sm">
        © 2025 NSIPA. All rights reserved.
    </div>
</footer>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/evaluation_show.blade.php ENDPATH**/ ?>