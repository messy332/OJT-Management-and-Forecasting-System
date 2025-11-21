<div class="bg-white shadow-sm rounded-lg overflow-hidden">
    <div class="bg-purple-600 text-white p-4 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold">Training Supervisor's Feedback Form</h2>
            <p class="text-purple-100 text-sm">Additional feedback and monitoring</p>
        </div>
        <?php if(!$canEdit): ?>
        <span class="bg-purple-800 px-3 py-1 rounded-full text-sm">View Only</span>
        <?php endif; ?>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <label class="block text-gray-600 mb-1">Name of the Training Supervisor:</label>
                <input type="text" name="feedback_supervisor_name" value="<?php echo e($user->name); ?>" readonly
                    class="w-full border-gray-300 rounded-lg shadow-sm bg-gray-100">
            </div>
            <div>
                <label class="block text-gray-600 mb-1">Department:</label>
                <input type="text" name="feedback_department"
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? 'Enter department' : 'View only'); ?>">
            </div>
            <div>
                <label class="block text-gray-600 mb-1">Name of Company:</label>
                <input type="text" name="feedback_company" value="<?php echo e($ojtInfo->assigned_office ?? ''); ?>" readonly
                    class="w-full border-gray-300 rounded-lg shadow-sm bg-gray-100">
            </div>
            <div>
                <label class="block text-gray-600 mb-1">Date of Monitoring:</label>
                <input type="date" name="feedback_monitoring_date" value="<?php echo e(date('Y-m-d')); ?>"
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>">
            </div>
            <div class="col-span-2">
                <label class="block text-gray-600 mb-1">Name of Student-Trainee:</label>
                <input type="text" value="<?php echo e($student->fname); ?> <?php echo e($student->lname); ?>" readonly
                    class="w-full border-gray-300 rounded-lg shadow-sm bg-gray-100">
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
                            ['name' => 'feedback_punctual', 'label' => '1. Is punctual in attending work and assignments.'],
                            ['name' => 'feedback_knowledge', 'label' => '2. Has sufficient knowledge to contribute in the organization.'],
                            ['name' => 'feedback_teamwork', 'label' => '3. Knows how to work with the group.'],
                            ['name' => 'feedback_tasks', 'label' => '4. Performs tasks as prescribed in the Internship Training Plan.'],
                            ['name' => 'feedback_policies', 'label' => '5. Follows and abides with the policies of the company.'],
                            ['name' => 'feedback_conduct', 'label' => '6. Maintains an upright conduct while in the company.'],
                            ['name' => 'feedback_traits', 'label' => '7. Shows desirable traits, virtues and work habits.'],
                        ];
                    ?>

                    <?php $__currentLoopData = $feedbackCriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="border border-gray-300 p-2"><?php echo e($criterion['label']); ?></td>
                        <?php $__currentLoopData = ['SA', 'A', 'N', 'D', 'SD']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="border border-gray-300 p-2 text-center">
                            <input type="radio" 
                                   name="<?php echo e($criterion['name']); ?>" 
                                   value="<?php echo e($rating); ?>"
                                   <?php echo e(!$canEdit ? 'disabled' : ''); ?>

                                   class="w-4 h-4 text-purple-600 <?php echo e(!$canEdit ? 'cursor-not-allowed' : 'cursor-pointer'); ?>">
                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Problems Met:</label>
                <textarea name="feedback_problems" rows="3" 
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? 'Describe any problems encountered...' : 'View only'); ?>"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Other Concerns:</label>
                <textarea name="feedback_concerns" rows="3" 
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? 'Any other concerns or observations...' : 'View only'); ?>"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Training Supervisor's Signature:</label>
                <p class="text-gray-900"><?php echo e($user->name); ?></p>
                <p class="text-xs text-gray-500 mt-1">Digital signature: <?php echo e(date('Y-m-d H:i:s')); ?></p>
            </div>
        </div>

        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <p class="text-xs text-gray-600 font-semibold mb-2">Legend:</p>
            <p class="text-xs text-gray-600">
                <span class="font-semibold">SA</span>-Strongly Agree &nbsp;&nbsp;
                <span class="font-semibold">A</span>-Agree &nbsp;&nbsp;
                <span class="font-semibold">N</span>-Neither agree or disagree &nbsp;&nbsp;
                <span class="font-semibold">D</span>-Disagree &nbsp;&nbsp;
                <span class="font-semibold">SD</span>-Strongly Disagree
            </p>
            <p class="text-xs text-gray-500 mt-2">F-OSIP-TSFF-007, Rev. 1, 01-16-2024</p>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/partials/feedback-form.blade.php ENDPATH**/ ?>