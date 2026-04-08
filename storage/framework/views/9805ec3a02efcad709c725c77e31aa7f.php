<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 evaluation-print-wrap">
        <div class="flex items-center justify-between mb-5 no-print">
            <h2 class="text-2xl font-bold text-gray-900">Student Performance</h2>
            <a href="<?php echo e(route('evaluations.supervisor-student.index')); ?>" class="text-sm text-blue-600 hover:text-blue-800">Back to list</a>
        </div>

        <div class="bg-white border border-black overflow-hidden evaluation-print-card">
            <table class="w-full border-collapse text-sm evaluation-print-table">
                <tbody>
                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">A. Trainee Information</td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium w-1/4">Student ID</td>
                        <td class="border border-black px-4 py-2 w-1/4"><?php echo e($form->student_id); ?></td>
                        <td class="border border-black px-4 py-2 font-medium w-1/4">Name</td>
                        <td class="border border-black px-4 py-2 w-1/4"><?php echo e($form->student_name); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Course/Year</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->course_year ?: 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Semester</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->semester ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Company</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->company_name ?: 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Address</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->company_address ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Hours</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->training_hours ?: 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Date</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->evaluation_date?->format('Y-m-d') ?: 'N/A'); ?></td>
                    </tr>

                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">B. Performance Rating</td>
                    </tr>
                    <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td colspan="3" class="border border-black px-4 py-2"><?php echo e($label); ?></td>
                            <td class="border border-black px-4 py-2 font-semibold"><?php echo e($form->ratings[$key] ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td colspan="3" class="border border-black px-4 py-2 font-semibold text-right">Total Points</td>
                        <td class="border border-black px-4 py-2 font-bold"><?php echo e($form->total_points ?? 0); ?></td>
                    </tr>

                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">C. Assessment</td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Strengths</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->strengths ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Weaknesses</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->weaknesses ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Comments/Suggestions</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->comments_suggestions ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Rated By</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->rated_by_name ?: 'N/A'); ?></td>
                    </tr>

                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">Part II - OJT Coordinator/Director</td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Name of Student-Trainee</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->student_name ?: 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Course/Year</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->course_year ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Name of Company</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->company_name ?: 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Semester / S.Y.</td>
                        <td class="border border-black px-4 py-2">
                            <?php echo e($form->semester ?: 'N/A'); ?>

                            <?php if(!empty($form->coord_school_year)): ?>
                                / <?php echo e($form->coord_school_year); ?>

                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">Part III - In-Plant Performance Appraisal</td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">In-Plant Performance Appraisal (%)</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->coord_in_plant_percentage !== null ? rtrim(rtrim(number_format((float) $form->coord_in_plant_percentage, 2, '.', ''), '0'), '.') : 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Coordinator Appraisal / Requirements (%)</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->coord_requirements_percentage !== null ? rtrim(rtrim(number_format((float) $form->coord_requirements_percentage, 2, '.', ''), '0'), '.') : 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Total (%)</td>
                        <td class="border border-black px-4 py-2"><?php echo e($form->coord_total_percentage !== null ? rtrim(rtrim(number_format((float) $form->coord_total_percentage, 2, '.', ''), '0'), '.') : 'N/A'); ?></td>
                        <td class="border border-black px-4 py-2 font-medium">Final Grade</td>
                        <td class="border border-black px-4 py-2 font-semibold"><?php echo e($form->coord_final_grade ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="border border-black px-4 py-2 font-medium">Rater (OJT Coordinator/Head)</td>
                        <td colspan="3" class="border border-black px-4 py-2"><?php echo e($form->coord_rater_name ?: 'N/A'); ?></td>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/evaluations/supervisor_student/show.blade.php ENDPATH**/ ?>