<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 evaluation-print-wrap">
        <div class="flex items-center justify-between mb-5 no-print">
            <h2 class="text-2xl font-bold text-gray-900">Supervisor Feedback</h2>
            <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>" class="text-sm text-blue-600 hover:text-blue-800">Back to list</a>
        </div>

        <div class="bg-white border border-black overflow-hidden evaluation-print-card">
            <table class="w-full border-collapse text-sm evaluation-print-table">
                <tbody>
                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">A. Student Information</td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium w-1/4">Student ID</td>
                        <td class="border border-black px-4 py-2 w-1/4"><?php echo e($form->student_id); ?></td>
                        <td class="border border-black px-4 py-2 font-medium w-1/4">Name</td>
                        <td class="border border-black px-4 py-2 w-1/4"><?php echo e($form->student_name); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Course</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->course ?: 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Year Level</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->year_level ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Company</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->company_name ?: 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Department</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->department ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Date</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->monitoring_date?->format('Y-m-d') ?: 'N/A'); ?></td>
                    </tr>

                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">B. Evaluation Proper</td>
                    </tr>
                    <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td colspan="3" class="border border-black px-4 py-2"><?php echo e($num); ?>. <?php echo e($label); ?></td>
                            <td class="border border-black px-4 py-2 font-semibold"><?php echo e($form->ratings[$num] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">C. Comments</td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Problems Met</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->problems_met ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Other Concerns</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->other_concerns ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Signature</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->signature_name ?: 'N/A'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
@media print {
    nav,
    footer,
    .no-print,
    #popupOverlay {
        display: none !important;
    }

    body * {
        visibility: hidden !important;
    }

    .evaluation-print-table,
    .evaluation-print-table * {
        visibility: visible !important;
    }

    .evaluation-print-wrap {
        position: static !important;
        max-width: 100% !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .evaluation-print-card {
        border: 0 !important;
        box-shadow: none !important;
        overflow: visible !important;
        background: transparent !important;
    }

    .evaluation-print-table {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        background: #fff !important;
    }

    @page {
        margin: 10mm;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
window.addEventListener('load', function () {
    const params = new URLSearchParams(window.location.search);
    if (params.get('print') === '1') {
        setTimeout(function () {
            window.focus();
            window.print();
        }, 700);
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/evaluations/student_supervisor/show.blade.php ENDPATH**/ ?>