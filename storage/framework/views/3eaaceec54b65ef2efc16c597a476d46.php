<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-2xl font-bold text-gray-900">
                <?php echo e($mode === 'edit' ? 'Edit Supervisor Feedback' : 'Student Trainees Feedback Form'); ?>

            </h2>
            <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>" class="text-sm text-blue-600 hover:text-blue-800">Back to list</a>
        </div>

        <form method="POST" action="<?php echo e($mode === 'edit' ? route('evaluations.student-supervisor.update', $form->id) : route('evaluations.student-supervisor.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php if($mode === 'edit'): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="bg-white border border-black overflow-hidden">
                <table class="w-full border-collapse text-sm">
                    <tbody>
                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">A. Student Information</td>
                        </tr>

                        <?php if(auth()->user()->isSuperAdmin() && $mode === 'create'): ?>
                            <tr>
                                <td class="border border-black px-4 py-2 font-medium w-1/4">Student</td>
                                <td colspan="3" class="border border-black px-4 py-2">
                                    <select name="student_id" id="student_id" class="w-full border border-gray-300 rounded px-3 py-2">
                                        <option value="">Select student</option>
                                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($student->student_id); ?>" data-name="<?php echo e(trim(($student->fname ?? '') . ' ' . ($student->lname ?? ''))); ?>" <?php echo e(old('student_id') == $student->student_id ? 'selected' : ''); ?>>
                                                <?php echo e($student->student_id); ?> - <?php echo e(trim(($student->fname ?? '') . ' ' . ($student->lname ?? ''))); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['student_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <tr>
                            <td class="border border-black px-4 py-2 font-medium w-1/4">Name</td>
                            <td class="border border-black px-4 py-2 w-1/4">
                                <input type="text" name="student_name" id="student_name" value="<?php echo e(old('student_name', $form->student_name ?? ($profile ? trim(($profile->fname ?? '') . ' ' . ($profile->lname ?? '')) : ''))); ?>" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium w-1/4">Course/Year</td>
                            <td class="border border-black px-4 py-2 w-1/4">
                                <input type="text" name="course" value="<?php echo e(old('course', $form->course ?? (optional($profile)->course ?? ''))); ?>" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" placeholder="Course">
                                <input type="text" name="year_level" value="<?php echo e(old('year_level', $form->year_level ?? '')); ?>" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Year Level">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Company</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="company_name" value="<?php echo e(old('company_name', $form->company_name ?? (optional($ojt)->company_institution ?? ''))); ?>" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Department</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="department" value="<?php echo e(old('department', $form->department)); ?>" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Date</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <input type="date" name="monitoring_date" value="<?php echo e(old('monitoring_date', optional($form->monitoring_date)->format('Y-m-d') ?? now()->format('Y-m-d'))); ?>" class="border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">B. Evaluation Proper</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="border border-black px-4 py-2 text-xs text-gray-700">
                                Rate each item from 1 to 5 (1 = Poor, 5 = Excellent).
                            </td>
                        </tr>
                        <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="border border-black px-4 py-2" colspan="3"><?php echo e($num); ?>. <?php echo e($label); ?></td>
                                <td class="border border-black px-4 py-2">
                                    <select name="ratings[<?php echo e($num); ?>]" class="w-full border border-gray-300 rounded px-3 py-2">
                                        <option value="">Select</option>
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?php echo e($i); ?>" <?php echo e((string) old("ratings.$num", $form->ratings[$num] ?? '') === (string) $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">C. Comments</td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Problems Met</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="problems_met" rows="3" class="w-full border border-gray-300 rounded px-3 py-2"><?php echo e(old('problems_met', $form->problems_met)); ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Other Concerns</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="other_concerns" rows="3" class="w-full border border-gray-300 rounded px-3 py-2"><?php echo e(old('other_concerns', $form->other_concerns)); ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Signature Over Printed Name</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <input type="text" name="signature_name" value="<?php echo e(old('signature_name', $form->signature_name ?? auth()->user()->name)); ?>" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex items-center gap-3">
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                    <?php echo e($mode === 'edit' ? 'Update Evaluation' : 'Submit Evaluation'); ?>

                </button>
                <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>" class="inline-flex items-center px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php if(auth()->user()->isSuperAdmin()): ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const studentSelect = document.getElementById('student_id');
    const studentName = document.getElementById('student_name');
    if (!studentSelect || !studentName) return;
    studentSelect.addEventListener('change', function () {
        const opt = studentSelect.options[studentSelect.selectedIndex];
        if (opt && opt.dataset.name) {
            studentName.value = opt.dataset.name;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/evaluations/student_supervisor/form.blade.php ENDPATH**/ ?>