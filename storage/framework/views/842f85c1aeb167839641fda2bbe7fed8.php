<div class="bg-white shadow-sm rounded-lg overflow-hidden">
    <div class="bg-green-600 text-white p-4 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold">Part II - OJT Coordinator Performance Appraisal</h2>
            <p class="text-green-100 text-sm">To be accomplished by the OJT Coordinator/Director (40%)</p>
        </div>
        <?php if(!$canEdit): ?>
        <span class="bg-green-800 px-3 py-1 rounded-full text-sm">View Only</span>
        <?php endif; ?>
    </div>

    <div class="p-6">
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Part III - In-Plant Performance Appraisal (60%):</label>
                    <input type="number" name="part2_in_plant_performance" step="0.01" min="0" max="100"
                        <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                        placeholder="<?php echo e($canEdit ? '0.00' : 'View only'); ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">OJT Coordinator Performance Appraisal and other requirements (40%):</label>
                    <input type="number" name="part2_coordinator_appraisal" step="0.01" min="0" max="100"
                        <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                        placeholder="<?php echo e($canEdit ? '0.00' : 'View only'); ?>">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Total (100%):</label>
                <input type="number" name="part2_final_grade" step="0.01" min="0" max="100"
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? '0.00' : 'View only'); ?>">
                <p class="text-xs text-gray-500 mt-1">Final Grade</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Comments:</label>
                <textarea name="part2_comments" rows="4" 
                    <?php echo e(!$canEdit ? 'readonly' : ''); ?>

                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 <?php echo e(!$canEdit ? 'bg-gray-100' : ''); ?>"
                    placeholder="<?php echo e($canEdit ? 'Enter comments...' : 'View only'); ?>"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">OJT Coordinator/Head:</label>
                <p class="text-gray-900"><?php echo e($user->name); ?></p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/partials/part2-form.blade.php ENDPATH**/ ?>