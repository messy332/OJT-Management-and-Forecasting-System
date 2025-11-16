<?php $__env->startSection('content'); ?>
<div class="py-6 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Student Performance Evaluation</h1>
                    <p class="text-gray-600 mt-1">Update the evaluation details below</p>
                </div>
                <a href="<?php echo e(route('supervisor.evaluations.show', $student->ojt_id)); ?>" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Evaluation Details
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
                                <p class="text-purple-100 text-sm">Update all rating categories below to save changes</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('supervisor.evaluations.update', [$student->ojt_id, $evaluation->id])); ?>" class="p-6">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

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

                        <!-- Rating Sections -->
                        <?php
                            $criteria = [
                                ['name' => 'technical_skills', 'number' => 1, 'title' => 'Technical Skills', 'description' => 'Rate the student\'s technical competency and ability to apply learned skills', 'value' => $evaluation->technical_skills_rating],
                                ['name' => 'communication', 'number' => 2, 'title' => 'Communication Skills', 'description' => 'Evaluate verbal and written communication abilities', 'value' => $evaluation->communication_rating],
                                ['name' => 'teamwork', 'number' => 3, 'title' => 'Teamwork & Collaboration', 'description' => 'Assess ability to work effectively with others', 'value' => $evaluation->teamwork_rating],
                                ['name' => 'punctuality', 'number' => 4, 'title' => 'Punctuality & Attendance', 'description' => 'Rate timeliness and attendance consistency', 'value' => $evaluation->punctuality_rating],
                                ['name' => 'initiative', 'number' => 5, 'title' => 'Initiative & Proactiveness', 'description' => 'Evaluate self-motivation and willingness to take on challenges', 'value' => $evaluation->initiative_rating]
                            ];
                        ?>

                        <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-8 pb-6 <?php echo e(!$loop->last ? 'border-b border-gray-200' : ''); ?>">
                            <div class="flex items-start mb-4">
                                <div class="flex-shrink-0 w-10 h-10 bg-purple-600 text-white rounded-full flex items-center justify-center font-bold text-lg mr-4">
                                    <?php echo e($criterion['number']); ?>

                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold text-gray-900"><?php echo e($criterion['title']); ?></h3>
                                    <p class="text-sm text-gray-600 mt-1"><?php echo e($criterion['description']); ?></p>
                                </div>
                            </div>

                            <div class="ml-14">
                                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                                    <div class="grid grid-cols-5 gap-3">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                        <label class="rating-option cursor-pointer">
                                            <input type="radio" 
                                                   name="<?php echo e($criterion['name']); ?>" 
                                                   value="<?php echo e($i); ?>" 
                                                   class="rating-input hidden" 
                                                   <?php echo e(old($criterion['name'], $criterion['value']) == $i ? 'checked' : ''); ?>

                                                   required>
                                            <div class="rating-card bg-white border-2 border-gray-300 rounded-lg p-4 text-center transition-all hover:border-purple-500 hover:shadow-md">
                                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                                </svg>
                                                <div class="text-2xl font-bold text-gray-900 mb-1"><?php echo e($i); ?></div>
                                                <div class="text-xs font-medium text-gray-600">
                                                    <?php if($i == 1): ?> Poor
                                                    <?php elseif($i == 5): ?> Excellent
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </label>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <!-- Recommendations -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Recommendations</h3>
                            <p class="text-sm text-gray-600 mb-4">Any recommendations for future development or career guidance</p>
                            <textarea name="recommendations" 
                                      rows="4" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 resize-none"
                                      placeholder="Enter your recommendations here..."><?php echo e(old('recommendations', $evaluation->recommendations)); ?></textarea>
                        </div>

                        <!-- Supervisor Comments -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Supervisor Comments</h3>
                            <p class="text-sm text-gray-600 mb-4">Additional comments and overall feedback</p>
                            <textarea name="supervisor_comments" 
                                      rows="5" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 resize-none"
                                      placeholder="Enter your detailed comments here..."><?php echo e(old('supervisor_comments', $evaluation->comments)); ?></textarea>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                            <a href="<?php echo e(route('supervisor.evaluations.show', $student->ojt_id)); ?>" 
                               class="px-6 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-3 border border-transparent rounded-lg text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 transition-colors shadow-sm">
                                <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Evaluation
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Evaluation Guidelines Card -->
                <div class="bg-purple-50 rounded-lg shadow-sm border border-purple-200 overflow-hidden">
                    <div class="bg-purple-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white">Evaluation Guidelines</h3>
                    </div>

                    <div class="p-6">
                        <div class="mb-4">
                            <h4 class="text-sm font-bold text-gray-900 mb-3">Rating Scale:</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-purple-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">5 - Excellent:</span>
                                        <span class="text-gray-600"> Exceeds expectations</span>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-purple-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">4 - Good:</span>
                                        <span class="text-gray-600"> Meets expectations well</span>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-purple-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">3 - Satisfactory:</span>
                                        <span class="text-gray-600"> Meets basic expectations</span>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-purple-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">2 - Needs Improvement:</span>
                                        <span class="text-gray-600"> Below expectations</span>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-purple-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">1 - Poor:</span>
                                        <span class="text-gray-600"> Well below expectations</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-purple-200">
                            <h4 class="text-sm font-bold text-gray-900 mb-3">Tips:</h4>
                            <ul class="space-y-2 text-sm text-gray-600">
                                <li class="flex items-start">
                                    <span class="text-purple-600 mr-2">•</span>
                                    <span>Be objective and fair in your assessment</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="text-purple-600 mr-2">•</span>
                                    <span>Provide specific examples in comments</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="text-purple-600 mr-2">•</span>
                                    <span>Focus on constructive feedback</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="text-purple-600 mr-2">•</span>
                                    <span>Consider the student's learning curve</span>
                                </li>
                            </ul>
                        </div>
                    </div>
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
                                    <div class="text-sm font-semibold text-gray-900 mt-1">
                                        <?php echo e($student->schoolInformation->course ?? 'N/A'); ?>

                                    </div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-purple-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <div class="flex-1">
                                    <div class="text-xs font-medium text-gray-500 uppercase">Year Level</div>
                                    <div class="text-sm font-semibold text-gray-900 mt-1">
                                        <?php echo e($student->schoolInformation->year_level ?? 'N/A'); ?>

                                    </div>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-purple-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <div class="flex-1">
                                    <div class="text-xs font-medium text-gray-500 uppercase">OJT Status</div>
                                    <div class="text-sm font-semibold text-gray-900 mt-1">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            <?php if($student->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                            <?php elseif($student->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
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
                                    <div class="text-xs font-medium text-gray-500 uppercase">Hours Rendered</div>
                                    <div class="text-sm font-semibold text-gray-900 mt-1">
                                        <?php echo e($student->hours_rendered ?? 0); ?> / <?php echo e($student->required_ojt_hours ?? 0); ?> hours
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                        <?php
                                            $progress = $student->required_ojt_hours > 0 ? ($student->hours_rendered / $student->required_ojt_hours) * 100 : 0;
                                        ?>
                                        <div class="bg-purple-600 h-2 rounded-full" style="width: <?php echo e(min(100, $progress)); ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Evaluation Info Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-sm font-bold">Evaluation Information</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Created On</p>
                                <p class="text-sm font-semibold text-gray-900"><?php echo e($evaluation->created_at->format('F d, Y')); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Last Updated</p>
                                <p class="text-sm font-semibold text-gray-900"><?php echo e($evaluation->updated_at->format('F d, Y')); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Evaluation ID</p>
                                <p class="text-sm font-semibold text-gray-900">#<?php echo e($evaluation->id); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Star Rating Styles */
.rating-input:checked + .rating-card {
    border-color: #9333ea;
    background-color: #faf5ff;
    box-shadow: 0 4px 6px -1px rgba(147, 51, 234, 0.1), 0 2px 4px -1px rgba(147, 51, 234, 0.06);
}

.rating-input:checked + .rating-card svg {
    fill: #9333ea;
    color: #9333ea;
}

.rating-input:checked + .rating-card .text-gray-400 {
    color: #9333ea !important;
}

.rating-input:checked + .rating-card .text-gray-900 {
    color: #7e22ce !important;
}

.rating-input:checked + .rating-card .text-gray-600 {
    color: #9333ea !important;
}

.rating-card:hover {
    transform: translateY(-2px);
}

/* Smooth transitions */
.rating-card {
    transition: all 0.2s ease-in-out;
}

/* Focus styles for accessibility */
.rating-input:focus + .rating-card {
    outline: 2px solid #9333ea;
    outline-offset: 2px;
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .rating-card {
        padding: 0.75rem;
    }
    
    .rating-card svg {
        width: 1.5rem;
        height: 1.5rem;
    }
    
    .rating-card .text-2xl {
        font-size: 1.25rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add interactive feedback for rating selections
    const ratingInputs = document.querySelectorAll('.rating-input');
    
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Optional: Add animation or feedback when rating is selected
            const card = this.nextElementSibling;
            card.style.transform = 'scale(1.05)';
            setTimeout(() => {
                card.style.transform = 'scale(1)';
            }, 200);
        });
    });

    // Form validation feedback
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const requiredRatings = document.querySelectorAll('input[type="radio"][required]');
        const ratingGroups = {};
        
        requiredRatings.forEach(input => {
            if (!ratingGroups[input.name]) {
                ratingGroups[input.name] = false;
            }
            if (input.checked) {
                ratingGroups[input.name] = true;
            }
        });
        
        const allRated = Object.values(ratingGroups).every(rated => rated);
        
        if (!allRated) {
            e.preventDefault();
            alert('Please complete all rating categories before submitting.');
            
            // Scroll to first incomplete rating
            for (let name in ratingGroups) {
                if (!ratingGroups[name]) {
                    const firstInput = document.querySelector(`input[name="${name}"]`);
                    if (firstInput) {
                        firstInput.closest('.mb-8').scrollIntoView({ behavior: 'smooth', block: 'center' });
                        break;
                    }
                }
            }
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/evaluation_edit.blade.php ENDPATH**/ ?>