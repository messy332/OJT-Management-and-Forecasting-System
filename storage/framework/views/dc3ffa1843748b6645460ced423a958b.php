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
                <h1 class="text-3xl font-bold text-gray-900">Student-Trainee's Performance Appraisal Report</h1>
                <p class="text-gray-600 mt-1">Office of the Student Internship Program</p>
            </div>

            <?php
                $user = Auth::user();
                $student = $evaluation->personalInformation;
                $ojtInfo = $evaluation->ojtInformation;
            ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Student Information Card -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Information</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Name of student-trainee:</p>
                                <p class="font-semibold"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600">Student ID:</p>
                                <p class="font-semibold"><?php echo e($student->student_id); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600">Name of Company:</p>
                                <p class="font-semibold"><?php echo e($ojtInfo->assigned_office ?? 'N/A'); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600">Evaluation Date:</p>
                                <p class="font-semibold"><?php echo e($evaluation->evaluation_date->format('F d, Y')); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Part I - In-Plant Performance Appraisal (Supervisor) -->
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                        <div class="bg-blue-600 text-white p-4 flex justify-between items-center">
                            <div>
                                <h2 class="text-xl font-semibold">Part I - In-Plant Performance Appraisal</h2>
                                <p class="text-blue-100 text-sm">Completed by Training Supervisor</p>
                            </div>
                            <?php if($evaluation->part1_submitted_at): ?>
                            <span class="bg-blue-800 px-3 py-1 rounded-full text-sm">
                                Submitted <?php echo e($evaluation->part1_submitted_at->format('M d, Y')); ?>

                            </span>
                            <?php endif; ?>
                        </div>

                        <div class="p-6">
                            <?php if($evaluation->part1_submitted_at): ?>
                            <div class="overflow-x-auto mb-6">
                                <table class="w-full border-collapse border border-gray-300 text-sm">
                                    <thead>
                                        <tr class="bg-gray-100">
                                            <th class="border border-gray-300 p-2 text-left" style="width: 60%">Criteria</th>
                                            <th class="border border-gray-300 p-2 text-center w-12">1</th>
                                            <th class="border border-gray-300 p-2 text-center w-12">2</th>
                                            <th class="border border-gray-300 p-2 text-center w-12">3</th>
                                            <th class="border border-gray-300 p-2 text-center w-12">4</th>
                                            <th class="border border-gray-300 p-2 text-center w-12">5</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $part1Criteria = [
                                                ['field' => 'part1_reports_on_time', 'label' => '1. Reports on time'],
                                                ['field' => 'part1_reports_regularly', 'label' => '2. Reports regularly'],
                                                ['field' => 'part1_request_permission', 'label' => '3. Requests permission when absent'],
                                                ['field' => 'part1_knows_work_well', 'label' => '4. Knows work well'],
                                                ['field' => 'part1_completes_assignment', 'label' => '5. Completes assignment'],
                                                ['field' => 'part1_works_with_speed', 'label' => '6. Works with speed and accuracy'],
                                                ['field' => 'part1_ensures_quality', 'label' => '7. Ensures quality of work'],
                                                ['field' => 'part1_produces_output', 'label' => '8. Produces required output'],
                                                ['field' => 'part1_displays_resourcefulness', 'label' => '9. Displays resourcefulness'],
                                                ['field' => 'part1_requires_less_supervision', 'label' => '10. Requires less supervision'],
                                                ['field' => 'part1_has_initiative', 'label' => '11. Has initiative'],
                                                ['field' => 'part1_shows_interest', 'label' => '12. Shows interest in work'],
                                                ['field' => 'part1_accepts_suggestions', 'label' => '13. Accepts suggestions'],
                                                ['field' => 'part1_cooperates_well', 'label' => '14. Cooperates well with others'],
                                                ['field' => 'part1_exhibits_honesty', 'label' => '15. Exhibits honesty and integrity'],
                                                ['field' => 'part1_follows_instruction', 'label' => '16. Follows instructions'],
                                                ['field' => 'part1_observes_safety', 'label' => '17. Observes safety rules'],
                                                ['field' => 'part1_accepts_responsibility', 'label' => '18. Accepts responsibility'],
                                                ['field' => 'part1_respects_superiors', 'label' => '19. Respects superiors'],
                                                ['field' => 'part1_shows_friendliness', 'label' => '20. Shows friendliness'],
                                            ];
                                        ?>

                                        <?php $__currentLoopData = $part1Criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="border border-gray-300 p-2"><?php echo e($criterion['label']); ?></td>
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                            <td class="border border-gray-300 p-2 text-center">
                                                <?php if($evaluation->{$criterion['field']} == $i): ?>
                                                <span class="inline-block w-4 h-4 bg-blue-600 rounded-full"></span>
                                                <?php endif; ?>
                                            </td>
                                            <?php endfor; ?>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="bg-blue-50 p-4 rounded-lg mb-4">
                                <p class="text-sm font-semibold text-blue-900">Total Points: <?php echo e($evaluation->part1_total_points ?? 0); ?> / 100</p>
                            </div>

                            <?php if($evaluation->part1_strengths): ?>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Strengths:</label>
                                <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo e($evaluation->part1_strengths); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->part1_weaknesses): ?>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Areas for Improvement:</label>
                                <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo e($evaluation->part1_weaknesses); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->part1_comments): ?>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Comments:</label>
                                <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo e($evaluation->part1_comments); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->part1Evaluator): ?>
                            <div class="mt-4 pt-4 border-t">
                                <p class="text-sm text-gray-600">Evaluated by: <span class="font-semibold"><?php echo e($evaluation->part1Evaluator->name); ?></span></p>
                            </div>
                            <?php endif; ?>
                            <?php else: ?>
                            <p class="text-gray-500 text-center py-8">Part I has not been completed yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Part II - OJT Coordinator Performance Appraisal -->
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                        <div class="bg-green-600 text-white p-4 flex justify-between items-center">
                            <div>
                                <h2 class="text-xl font-semibold">Part II - OJT Coordinator Performance Appraisal</h2>
                                <p class="text-green-100 text-sm">Completed by OJT Coordinator</p>
                            </div>
                            <?php if($evaluation->part2_submitted_at): ?>
                            <span class="bg-green-800 px-3 py-1 rounded-full text-sm">
                                Submitted <?php echo e($evaluation->part2_submitted_at->format('M d, Y')); ?>

                            </span>
                            <?php endif; ?>
                        </div>

                        <div class="p-6">
                            <?php if($evaluation->part2_submitted_at): ?>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                                    <span class="text-gray-700 font-medium">In-Plant Performance (60%)</span>
                                    <span class="text-2xl font-bold text-green-600"><?php echo e($evaluation->part2_in_plant_performance); ?>%</span>
                                </div>

                                <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                                    <span class="text-gray-700 font-medium">Coordinator Appraisal (40%)</span>
                                    <span class="text-2xl font-bold text-green-600"><?php echo e($evaluation->part2_coordinator_appraisal); ?>%</span>
                                </div>

                                <div class="flex justify-between items-center p-4 bg-green-600 text-white rounded-lg">
                                    <span class="font-bold text-lg">Final Grade (100%)</span>
                                    <span class="text-3xl font-bold"><?php echo e($evaluation->part2_final_grade); ?>%</span>
                                </div>

                                <?php if($evaluation->part2_comments): ?>
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Coordinator Comments:</label>
                                    <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo e($evaluation->part2_comments); ?></p>
                                </div>
                                <?php endif; ?>

                                <?php if($evaluation->part2Evaluator): ?>
                                <div class="mt-4 pt-4 border-t">
                                    <p class="text-sm text-gray-600">Evaluated by: <span class="font-semibold"><?php echo e($evaluation->part2Evaluator->name); ?></span></p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php else: ?>
                            <p class="text-gray-500 text-center py-8">Part II has not been completed yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Grading System -->
                    <?php echo $__env->make('evaluations.partials.grading-system', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <!-- Training Supervisor's Feedback Form -->
                    <?php if($evaluation->feedback_supervisor_name): ?>
                    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                        <div class="bg-purple-600 text-white p-4">
                            <h2 class="text-xl font-semibold">Training Supervisor's Feedback Form</h2>
                            <p class="text-purple-100 text-sm">Additional feedback and monitoring</p>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                                <div>
                                    <label class="block text-gray-600 mb-1">Name of the Training Supervisor:</label>
                                    <p class="font-semibold"><?php echo e($evaluation->feedback_supervisor_name); ?></p>
                                </div>
                                <div>
                                    <label class="block text-gray-600 mb-1">Department:</label>
                                    <p class="font-semibold"><?php echo e($evaluation->feedback_department ?? 'N/A'); ?></p>
                                </div>
                                <div>
                                    <label class="block text-gray-600 mb-1">Name of Company:</label>
                                    <p class="font-semibold"><?php echo e($evaluation->feedback_company ?? $ojtInfo->assigned_office ?? 'N/A'); ?></p>
                                </div>
                                <div>
                                    <label class="block text-gray-600 mb-1">Date of Monitoring:</label>
                                    <p class="font-semibold"><?php echo e($evaluation->feedback_monitoring_date ? \Carbon\Carbon::parse($evaluation->feedback_monitoring_date)->format('F d, Y') : 'N/A'); ?></p>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full border-collapse border border-gray-300 text-sm">
                                    <thead>
                                        <tr class="bg-gray-100">
                                            <th class="border border-gray-300 p-2 text-left" style="width: 60%">Criteria</th>
                                            <th class="border border-gray-300 p-2 text-center w-16">SA</th>
                                            <th class="border border-gray-300 p-2 text-center w-16">A</th>
                                            <th class="border border-gray-300 p-2 text-center w-16">N</th>
                                            <th class="border border-gray-300 p-2 text-center w-16">D</th>
                                            <th class="border border-gray-300 p-2 text-center w-16">SD</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $feedbackCriteria = [
                                                ['field' => 'feedback_punctual', 'label' => '1. Is punctual in attending work and assignments.'],
                                                ['field' => 'feedback_knowledge', 'label' => '2. Has sufficient knowledge to contribute in the organization.'],
                                                ['field' => 'feedback_teamwork', 'label' => '3. Knows how to work with the group.'],
                                                ['field' => 'feedback_tasks', 'label' => '4. Performs tasks as prescribed in the Internship Training Plan.'],
                                                ['field' => 'feedback_policies', 'label' => '5. Follows and abides with the policies of the company.'],
                                                ['field' => 'feedback_conduct', 'label' => '6. Maintains an upright conduct while in the company.'],
                                                ['field' => 'feedback_traits', 'label' => '7. Shows desirable traits, virtues and work habits.'],
                                            ];
                                        ?>

                                        <?php $__currentLoopData = $feedbackCriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="border border-gray-300 p-2"><?php echo e($criterion['label']); ?></td>
                                            <?php $__currentLoopData = ['SA', 'A', 'N', 'D', 'SD']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <td class="border border-gray-300 p-2 text-center">
                                                <?php if($evaluation->{$criterion['field']} == $rating): ?>
                                                <span class="inline-block w-4 h-4 bg-purple-600 rounded-full"></span>
                                                <?php endif; ?>
                                            </td>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php if($evaluation->feedback_problems): ?>
                            <div class="mt-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Problems Met:</label>
                                <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo e($evaluation->feedback_problems); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if($evaluation->feedback_concerns): ?>
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Other Concerns:</label>
                                <p class="text-gray-700 bg-gray-50 p-3 rounded"><?php echo e($evaluation->feedback_concerns); ?></p>
                            </div>
                            <?php endif; ?>

                            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                <p class="text-xs text-gray-600 font-semibold mb-2">Legend:</p>
                                <p class="text-xs text-gray-600">
                                    <span class="font-semibold">SA</span>-Strongly Agree &nbsp;&nbsp;
                                    <span class="font-semibold">A</span>-Agree &nbsp;&nbsp;
                                    <span class="font-semibold">N</span>-Neither agree or disagree &nbsp;&nbsp;
                                    <span class="font-semibold">D</span>-Disagree &nbsp;&nbsp;
                                    <span class="font-semibold">SD</span>-Strongly Disagree
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <?php echo $__env->make('evaluations.partials.sidebar', ['student' => $student, 'ojtInfo' => $ojtInfo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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