

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">
    <div class="bg-green-600 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl font-bold">Student Performance Evaluation</h1>
            <p class="text-green-100 mt-1">On-the-Job Training Assessment Form</p>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-3">No Evaluation Yet</h3>
            <p class="text-gray-600 mb-8">This student hasn't been evaluated yet.</p>
            <a href="<?php echo e(route('admin.student.evaluation.create', $student->student_id)); ?>" 
               class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Create First Evaluation
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/admin/student_evaluation_view.blade.php ENDPATH**/ ?>