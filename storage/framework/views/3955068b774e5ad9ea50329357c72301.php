<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Student Evaluation</h1>
                    <p class="text-gray-600 mt-1">Update the evaluation details below</p>
                </div>
                <a href="<?php echo e(route('supervisor.evaluations.show', $student->ojt_id)); ?>" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Evaluations
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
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
            <!-- Main Form - Left Side -->
            <div class="lg:col-span-2">
                <!-- Performance Evaluation Form Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
                    <div class="bg-purple-600 px-6 py-4">
                        <div class="flex items-center text-white">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            <div>
                                <h2 class="text-xl font-bold">Performance Evaluation Form</h2>
                                <p class="text-purple-100 text-sm">Complete all rating categories below to submit the evaluation</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('supervisor.evaluations.update', [$student->ojt_id, $evaluation->id])); ?>" class="p-6">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Evaluation Period -->
                        <div class="mb-6">
                            <label for="evaluation_period" class="block text-sm font-medium text-gray-700 mb-2">
                                Evaluation Period <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="evaluation_period" 
                                   name="evaluation_period" 
                                   value="<?php echo e(old('evaluation_period', $evaluation->evaluation_period)); ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                   placeholder="e.g., November 2025, Week 1-2, etc."
                                   required>
                            <?php $__errorArgs = ['evaluation_period'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Evaluation Date -->
                        <div class="mb-6">
                            <label for="evaluation_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Evaluation Date
                            </label>
                            <input type="date" 
                                   id="evaluation_date" 
                                   name="evaluation_date" 
                                   value="<?php echo e(old('evaluation_date', $evaluation->evaluation_date ? $evaluation->evaluation_date->format('Y-m-d') : '')); ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                            <?php $__errorArgs = ['evaluation_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Rating Criteria -->
                        <div class="space-y-6">
                            <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-purple-800">Rating Scale</h4>
                                        <p class="text-sm text-purple-700 mt-1">1 = Poor | 2 = Fair | 3 = Good | 4 = Very Good | 5 = Excellent</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Performance Criteria Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Technical Skills -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Technical Skills <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex space-x-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <label class="flex flex-col items-center cursor-pointer">
                                                <input type="radio" name="technical_skills" value="<?php echo e($i); ?>" 
                                                       class="mb-1 text-purple-600 focus:ring-purple-500 w-5 h-5" 
                                                       <?php echo e(old('technical_skills', $evaluation->technical_skills_rating) == $i ? 'checked' : ''); ?> required>
                                                <span class="text-sm font-medium text-gray-700"><?php echo e($i); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <?php $__errorArgs = ['technical_skills'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Work Quality -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Work Quality <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex space-x-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <label class="flex flex-col items-center cursor-pointer">
                                                <input type="radio" name="work_quality" value="<?php echo e($i); ?>" 
                                                       class="mb-1 text-purple-600 focus:ring-purple-500 w-5 h-5" 
                                                       <?php echo e(old('work_quality', $evaluation->work_quality_rating) == $i ? 'checked' : ''); ?> required>
                                                <span class="text-sm font-medium text-gray-700"><?php echo e($i); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <?php $__errorArgs = ['work_quality'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Punctuality -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Punctuality <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex space-x-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <label class="flex flex-col items-center cursor-pointer">
                                                <input type="radio" name="punctuality" value="<?php echo e($i); ?>" 
                                                       class="mb-1 text-purple-600 focus:ring-purple-500 w-5 h-5" 
                                                       <?php echo e(old('punctuality', $evaluation->punctuality_rating) == $i ? 'checked' : ''); ?> required>
                                                <span class="text-sm font-medium text-gray-700"><?php echo e($i); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <?php $__errorArgs = ['punctuality'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Communication -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Communication <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex space-x-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <label class="flex flex-col items-center cursor-pointer">
                                                <input type="radio" name="communication" value="<?php echo e($i); ?>" 
                                                       class="mb-1 text-purple-600 focus:ring-purple-500 w-5 h-5" 
                                                       <?php echo e(old('communication', $evaluation->communication_rating) == $i ? 'checked' : ''); ?> required>
                                                <span class="text-sm font-medium text-gray-700"><?php echo e($i); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <?php $__errorArgs = ['communication'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Teamwork -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Teamwork <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex space-x-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <label class="flex flex-col items-center cursor-pointer">
                                                <input type="radio" name="teamwork" value="<?php echo e($i); ?>" 
                                                       class="mb-1 text-purple-600 focus:ring-purple-500 w-5 h-5" 
                                                       <?php echo e(old('teamwork', $evaluation->teamwork_rating) == $i ? 'checked' : ''); ?> required>
                                                <span class="text-sm font-medium text-gray-700"><?php echo e($i); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <?php $__errorArgs = ['teamwork'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Initiative -->
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        Initiative <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex space-x-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <label class="flex flex-col items-center cursor-pointer">
                                                <input type="radio" name="initiative" value="<?php echo e($i); ?>" 
                                                       class="mb-1 text-purple-600 focus:ring-purple-500 w-5 h-5" 
                                                       <?php echo e(old('initiative', $evaluation->initiative_rating) == $i ? 'checked' : ''); ?> required>
                                                <span class="text-sm font-medium text-gray-700"><?php echo e($i); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <?php $__errorArgs = ['initiative'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>

                            <!-- Overall Rating -->
                            <div class="border-t border-gray-200 pt-6 mt-6">
                                <div class="bg-purple-50 p-6 rounded-lg">
                                    <label class="block text-lg font-semibold text-gray-900 mb-4">
                                        Overall Performance Rating <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex justify-center space-x-6">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <label class="flex flex-col items-center cursor-pointer group">
                                                <input type="radio" name="overall_rating" value="<?php echo e($i); ?>" 
                                                       class="mb-2 text-purple-600 focus:ring-purple-500 w-6 h-6" 
                                                       <?php echo e(old('overall_rating', $evaluation->overall_rating) == $i ? 'checked' : ''); ?> required>
                                                <span class="text-2xl font-bold text-gray-700 group-hover:text-purple-600"><?php echo e($i); ?></span>
                                                <span class="text-xs text-gray-500 mt-1">
                                                    <?php if($i == 1): ?> Poor
                                                    <?php elseif($i == 2): ?> Fair
                                                    <?php elseif($i == 3): ?> Good
                                                    <?php elseif($i == 4): ?> Very Good
                                                    <?php else: ?> Excellent
                                                    <?php endif; ?>
                                                </span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                    <?php $__errorArgs = ['overall_rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-3 text-sm text-red-600 text-center"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>

                            <!-- Feedback Sections -->
                            <div class="space-y-6 border-t border-gray-200 pt-6 mt-6">
                                <h4 class="text-md font-semibold text-gray-900 mb-4">Detailed Feedback</h4>
                                
                                <!-- Strengths -->
                                <div>
                                    <label for="strengths" class="block text-sm font-medium text-gray-700 mb-2">
                                        <svg class="w-4 h-4 inline mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Strengths
                                    </label>
                                    <textarea id="strengths" 
                                              name="strengths" 
                                              rows="4" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                              placeholder="Describe the student's key strengths, positive qualities, and notable achievements during the evaluation period..."><?php echo e(old('strengths', $evaluation->strengths)); ?></textarea>
                                    <?php $__errorArgs = ['strengths'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Areas for Improvement -->
                                <div>
                                    <label for="areas_for_improvement" class="block text-sm font-medium text-gray-700 mb-2">
                                        <svg class="w-4 h-4 inline mr-1 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        Areas for Improvement
                                    </label>
                                    <textarea id="areas_for_improvement" 
                                              name="areas_for_improvement" 
                                              rows="4" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                              placeholder="Identify specific areas where the student can improve and develop their skills further..."><?php echo e(old('areas_for_improvement', $evaluation->areas_for_improvement)); ?></textarea>
                                    <?php $__errorArgs = ['areas_for_improvement'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Recommendations -->
                                <div>
                                    <label for="recommendations" class="block text-sm font-medium text-gray-700 mb-2">
                                        <svg class="w-4 h-4 inline mr-1 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.002z"></path>
                                        </svg>
                                        Recommendations
                                    </label>
                                    <textarea id="recommendations" 
                                              name="recommendations" 
                                              rows="4" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                              placeholder="Provide actionable recommendations for the student's future development and career growth..."><?php echo e(old('recommendations', $evaluation->recommendations)); ?></textarea>
                                    <?php $__errorArgs = ['recommendations'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <!-- Additional Comments -->
                                <div>
                                    <label for="supervisor_comments" class="block text-sm font-medium text-gray-700 mb-2">
                                        <svg class="w-4 h-4 inline mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                        </svg>
                                        Additional Comments
                                    </label>
                                    <textarea id="supervisor_comments" 
                                              name="supervisor_comments" 
                                              rows="4" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                              placeholder="Any additional comments, observations, or notes about the student's performance..."><?php echo e(old('supervisor_comments', $evaluation->comments)); ?></textarea>
                                    <?php $__errorArgs = ['supervisor_comments'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                            <a href="<?php echo e(route('supervisor.evaluations.show', $student->ojt_id)); ?>" 
                               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-8 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Update Evaluation
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="lg:col-span-1">
                <!-- Student Information Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
                    <div class="bg-purple-600 px-6 py-4">
                        <div class="flex items-center text-white">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <h3 class="text-lg font-bold">Student Information</h3>
                        </div>
                    </div>

                    <div class="p-6">
                        <!-- Student Avatar and Name -->
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-purple-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-3">
                                <?php if($student->schoolInformation && $student->schoolInformation->personalInformation): ?>
                                    <?php echo e(substr($student->schoolInformation->personalInformation->fname, 0, 1)); ?><?php echo e(substr($student->schoolInformation->personalInformation->lname, 0, 1)); ?>

                                <?php else: ?>
                                    ?
                                <?php endif; ?>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900">
                                <?php if($student->schoolInformation && $student->schoolInformation->personalInformation): ?>
                                    <?php echo e($student->schoolInformation->personalInformation->fname); ?> 
                                    <?php echo e($student->schoolInformation->personalInformation->lname); ?>

                                <?php else: ?>
                                    Student Information Not Available
                                <?php endif; ?>
                            </h4>
                            <p class="text-gray-600 text-sm"><?php echo e($student->schoolInformation->personalInformation->student_id ?? 'N/A'); ?></p>
                        </div>

                        <!-- Student Details -->
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-purple-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                <div class="flex-1">
                                    <div class="text-xs font-medium text-gray-500 uppercase">Course</div>
                                    <div class="text-sm font-semibold text-gray-900"><?php echo e($student->schoolInformation->course ?? 'N/A'); ?></div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-purple-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <div class="flex-1">
                                    <div class="text-xs font-medium text-gray-500 uppercase">Office</div>
                                    <div class="text-sm font-semibold text-gray-900"><?php echo e($student->assigned_office ?? 'N/A'); ?></div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-purple-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1">
                                    <div class="text-xs font-medium text-gray-500 uppercase">OJT Status</div>
                                    <div class="text-sm font-semibold">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            <?php if($student->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                            <?php elseif($student->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                                            <?php elseif($student->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
                                            <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                            <?php echo e($student->ojt_status ?? 'Unknown'); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-purple-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="flex-1">
                                    <div class="text-xs font-medium text-gray-500 uppercase">Hours Progress</div>
                                    <div class="text-sm font-semibold text-gray-900">
                                        <?php echo e($student->hours_rendered ?? 0); ?> / <?php echo e($student->required_ojt_hours ?? 0); ?> hours
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                        <?php
                                            $progressPct = 0;
                                            if ($student->required_ojt_hours > 0) {
                                                $progressPct = ($student->hours_rendered / $student->required_ojt_hours) * 100;
                                            }
                                        ?>
                                        <div class="bg-purple-600 h-2 rounded-full" style="width: <?php echo e(min(100, $progressPct)); ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Evaluation Guidelines</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Be honest and objective in your assessment</li>
                                    <li>Provide specific examples when possible</li>
                                    <li>Focus on both strengths and areas for improvement</li>
                                    <li>Ensure all required fields are completed before submission</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/evaluation_edit.blade.php ENDPATH**/ ?>