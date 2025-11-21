<div class="lg:col-span-1 space-y-6">
    <!-- Student Information -->
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="bg-blue-600 text-white p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <h3 class="font-semibold">Student Information</h3>
            </div>
        </div>
        <div class="p-6">
            <div class="flex items-center justify-center mb-4">
                <div class="w-20 h-20 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold">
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
                    <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-700">Assigned Office</p>
                        <p class="text-gray-600"><?php echo e($ojtInfo->assigned_office ?? 'N/A'); ?></p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-700">Supervisor</p>
                        <p class="text-gray-600"><?php echo e($ojtInfo->supervisor_fname ?? 'N/A'); ?></p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-700">OJT Period</p>
                        <p class="text-gray-600">
                            <?php echo e($ojtInfo->ojt_start_date ? \Carbon\Carbon::parse($ojtInfo->ojt_start_date)->format('M d, Y') : 'N/A'); ?>

                            <?php if($ojtInfo->ojt_end_date): ?>
                                - <?php echo e(\Carbon\Carbon::parse($ojtInfo->ojt_end_date)->format('M d, Y')); ?>

                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-700">Hours Progress</p>
                        <p class="text-gray-600"><?php echo e($ojtInfo->hours_rendered ?? 0); ?> / <?php echo e($ojtInfo->required_ojt_hours ?? 0); ?> hours</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-blue-900 mb-4">Evaluation Guidelines</h3>
        
        <div class="mb-4">
            <p class="font-medium text-blue-900 mb-2">Rating Scale (1-5):</p>
            <div class="space-y-2 text-sm">
                <div class="flex items-start">
                    <span class="text-yellow-500 mr-2">★</span>
                    <div>
                        <span class="font-medium text-blue-900">5 - Excellent:</span>
                        <span class="text-blue-700"> Exceeds expectations</span>
                    </div>
                </div>
                <div class="flex items-start">
                    <span class="text-yellow-500 mr-2">★</span>
                    <div>
                        <span class="font-medium text-blue-900">4 - Very Good:</span>
                        <span class="text-blue-700"> Above expectations</span>
                    </div>
                </div>
                <div class="flex items-start">
                    <span class="text-yellow-500 mr-2">★</span>
                    <div>
                        <span class="font-medium text-blue-900">3 - Good:</span>
                        <span class="text-blue-700"> Meets expectations</span>
                    </div>
                </div>
                <div class="flex items-start">
                    <span class="text-yellow-500 mr-2">★</span>
                    <div>
                        <span class="font-medium text-blue-900">2 - Fair:</span>
                        <span class="text-blue-700"> Below expectations</span>
                    </div>
                </div>
                <div class="flex items-start">
                    <span class="text-yellow-500 mr-2">★</span>
                    <div>
                        <span class="font-medium text-blue-900">1 - Poor:</span>
                        <span class="text-blue-700"> Well below expectations</span>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <p class="font-medium text-blue-900 mb-2">Tips:</p>
            <ul class="space-y-1 text-sm text-blue-700">
                <li>• Be objective and fair in your assessment</li>
                <li>• Provide specific examples in comments</li>
                <li>• Focus on constructive feedback</li>
                <li>• Consider the student's learning curve</li>
            </ul>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/partials/sidebar.blade.php ENDPATH**/ ?>