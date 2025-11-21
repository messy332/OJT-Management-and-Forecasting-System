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
                <h1 class="text-3xl font-bold text-gray-900">Edit Student-Trainee's Performance Appraisal Report</h1>
                <p class="text-gray-600 mt-1">Office of the Student Internship Program</p>
            </div>

            <form action="<?php echo e(route('evaluations.update', $evaluation)); ?>" method="POST" id="evaluationForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="student_id" value="<?php echo e($evaluation->student_id); ?>">
                <input type="hidden" name="ojt_id" value="<?php echo e($evaluation->ojt_id); ?>">
                <input type="hidden" name="evaluation_date" value="<?php echo e($evaluation->evaluation_date->format('Y-m-d')); ?>">

                <?php
                    $user = Auth::user();
                    $userRole = $user->role ? $user->role->slug : null;
                    // Super Admin and HTE Admin can edit both parts
                    // Supervisor can edit Part I only
                    // Coordinator can edit Part II only
                    // OJT Student can only view (no edit access)
                    $canEditPart1 = in_array($userRole, ['super_admin', 'hte_admin', 'supervisor']);
                    $canEditPart2 = in_array($userRole, ['super_admin', 'hte_admin', 'coordinator']);
                ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Form -->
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
                        <?php echo $__env->make('evaluations.partials.part1-form', [
                            'canEdit' => $canEditPart1, 
                            'user' => $user,
                            'evaluation' => $evaluation
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Part II - OJT Coordinator Performance Appraisal (Coordinator) -->
                        <?php echo $__env->make('evaluations.partials.part2-form', [
                            'canEdit' => $canEditPart2, 
                            'user' => $user,
                            'evaluation' => $evaluation
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Grading System -->
                        <?php echo $__env->make('evaluations.partials.grading-system', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Training Supervisor's Feedback Form -->
                        <?php echo $__env->make('evaluations.partials.feedback-form', [
                            'canEdit' => $canEditPart1, 
                            'user' => $user,
                            'evaluation' => $evaluation
                        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-4">
                            <a href="<?php echo e(route('evaluations.show', $evaluation)); ?>" 
                               class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Cancel
                            </a>
                            <?php if($canEditPart1 || $canEditPart2): ?>
                            <button type="submit" 
                                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Update Evaluation
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <?php echo $__env->make('evaluations.partials.sidebar', ['student' => $student, 'ojtInfo' => $ojtInfo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </form>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        // Calculate Part I total points
        document.querySelectorAll('input[name^="part1_"]').forEach(input => {
            if (input.type === 'radio') {
                input.addEventListener('change', calculatePart1Total);
            }
        });

        function calculatePart1Total() {
            const criteria = [
                'part1_reports_on_time', 'part1_reports_regularly', 'part1_request_permission',
                'part1_knows_work_well', 'part1_completes_assignment', 'part1_works_with_speed',
                'part1_ensures_quality', 'part1_produces_output', 'part1_displays_resourcefulness',
                'part1_requires_less_supervision', 'part1_has_initiative', 'part1_shows_interest',
                'part1_accepts_suggestions', 'part1_cooperates_well', 'part1_exhibits_honesty',
                'part1_follows_instruction', 'part1_observes_safety', 'part1_accepts_responsibility',
                'part1_respects_superiors', 'part1_shows_friendliness'
            ];

            let total = 0;
            criteria.forEach(criterion => {
                const selected = document.querySelector(`input[name="${criterion}"]:checked`);
                if (selected) {
                    total += parseInt(selected.value);
                }
            });

            const totalInput = document.getElementById('part1_total_points');
            if (totalInput) {
                totalInput.value = total;
            }

            const totalDisplay = document.getElementById('part1_total_display');
            if (totalDisplay) {
                totalDisplay.textContent = total;
            }
        }

        // Calculate Part II final grade
        const inPlantInput = document.getElementById('part2_in_plant_performance');
        const coordinatorInput = document.getElementById('part2_coordinator_appraisal');
        const finalGradeInput = document.getElementById('part2_final_grade');

        if (inPlantInput && coordinatorInput && finalGradeInput) {
            [inPlantInput, coordinatorInput].forEach(input => {
                input.addEventListener('input', () => {
                    const inPlant = parseFloat(inPlantInput.value) || 0;
                    const coordinator = parseFloat(coordinatorInput.value) || 0;
                    finalGradeInput.value = (inPlant + coordinator).toFixed(2);
                });
            });
        }

        // Initialize calculations on page load
        document.addEventListener('DOMContentLoaded', () => {
            calculatePart1Total();
        });
    </script>
    <?php $__env->stopPush(); ?>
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