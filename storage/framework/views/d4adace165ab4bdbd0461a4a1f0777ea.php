<div class="bg-white shadow-sm rounded-lg overflow-hidden">
    <div class="bg-blue-600 text-white p-4 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold">Part I - In-Plant Performance Appraisal</h2>
            <p class="text-blue-100 text-sm">To be accomplished by the Training Supervisor (60%)</p>
        </div>
        <?php if(!$canEdit): ?>
        <span class="bg-blue-800 px-3 py-1 rounded-full text-sm">View Only</span>
        <?php endif; ?>
    </div>

    <div class="p-6">
        <p class="text-sm text-gray-600 mb-4">Please rate by checking the appropriate column that best describes the performance of the above student trainee. Please use the ratings as follows: Five (5) being the highest and One (1) the lowest.</p>

        <!-- Rating Table -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 p-2 text-left">CRITERIA</th>
                        <th class="border border-gray-300 p-2 text-center w-16">1</th>
                        <th class="border border-gray-300 p-2 text-center w-16">2</th>
                        <th class="border border-gray-300 p-2 text-center w-16">3</th>
                        <th class="border border-gray-300 p-2 text-center w-16">4</th>
                        <th class="border border-gray-300 p-2 text-center w-16">5</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- ATTENDANCE & PUNCTUALITY -->
                    <tr class="bg-gray-50">
                        <td colspan="6" class="border border-gray-300 p-2 font-semibold">ATTENDANCE & PUNCTUALITY</td>
                    </tr>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_reports_on_time', 'label' => '1. Reports on time', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_reports_regularly', 'label' => '2. Reports regularly', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_request_permission', 'label' => '3. Request permission before being absent', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    
                    <!-- PERFORMANCE -->
                    <tr class="bg-gray-50">
                        <td colspan="6" class="border border-gray-300 p-2 font-semibold">PERFORMANCE</td>
                    </tr>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_knows_work_well', 'label' => '1. Knows his/her work well', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_completes_assignment', 'label' => '2. Completes assignment on time', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_works_with_speed', 'label' => '3. Works with speed and accuracy', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_ensures_quality', 'label' => '4. Ensures quality of work', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_produces_output', 'label' => '5. Produces much output with less time', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_displays_resourcefulness', 'label' => '6. Displays resourcefulness', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_requires_less_supervision', 'label' => '7. Requires less supervision', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_has_initiative', 'label' => '8. Has initiative', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    
                    <!-- GENERAL ATTITUDE -->
                    <tr class="bg-gray-50">
                        <td colspan="6" class="border border-gray-300 p-2 font-semibold">GENERAL ATTITUDE</td>
                    </tr>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_shows_interest', 'label' => '1. Shows interest in his/her work', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_accepts_suggestions', 'label' => '2. Accepts suggestions', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_cooperates_well', 'label' => '3. Cooperates well with everybody', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_exhibits_honesty', 'label' => '4. Exhibits honesty and dependability', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_follows_instruction', 'label' => '5. Follows instruction', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_observes_safety', 'label' => '6. Observes safety rules and regulations', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_accepts_responsibility', 'label' => '7. Accepts responsibility', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_respects_superiors', 'label' => '8. Respects superiors', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('evaluations.partials.rating-row', ['name' => 'part1_shows_friendliness', 'label' => '9. Shows friendliness and pleasant attitude', 'disabled' => !$canEdit], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    
                    <!-- Total Points -->
                    <tr class="bg-gray-100 font-semibold">
                        <td colspan="5" class="border border-gray-300 p-2 text-right">TOTAL POINTS:</td>
                        <td class="border border-gray-300 p-2 text-center">
                            <span id="part1_total_display">0</span>
                            <input type="hidden" name="part1_total_points" id="part1_total_points" value="0">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Strengths, Weaknesses, Comments -->
        <div class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">STRENGTHS:</label>
                <textarea name="part1_strengths" rows="3" 
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? 'Enter strengths...' : 'View only'); ?>"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">WEAKNESSES:</label>
                <textarea name="part1_weaknesses" rows="3" 
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? 'Enter weaknesses...' : 'View only'); ?>"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">COMMENT/SUGGESTIONS:</label>
                <textarea name="part1_comments" rows="3" 
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? 'Enter comments...' : 'View only'); ?>"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rated by (Training Supervisor):</label>
                <p class="text-gray-900"><?php echo e($user->name); ?></p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/partials/part1-form.blade.php ENDPATH**/ ?>