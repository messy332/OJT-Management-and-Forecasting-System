<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Supervisor Feedback</h2>
                <p class="text-sm text-gray-600 mt-1">Student -> Supervisor Evaluation Forms</p>
            </div>
            <?php if($canCreate): ?>
                <a href="<?php echo e(route('evaluations.student-supervisor.create')); ?>"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                    New Evaluation
                </a>
            <?php endif; ?>
        </div>

        <?php if(session('warning')): ?>
            <div class="mb-4 flex items-center gap-3 bg-yellow-50 border border-yellow-300 text-yellow-800 text-sm rounded-lg px-4 py-3">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
                <?php echo e(session('warning')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('success')): ?>
            <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-300 text-green-800 text-sm rounded-lg px-4 py-3">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Student ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Student Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Company</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <?php $__empty_1 = true; $__currentLoopData = $forms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900"><?php echo e($item->student_id); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-900"><?php echo e($item->student_name); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($item->company_name ?: 'N/A'); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-700"><?php echo e($item->monitoring_date?->format('Y-m-d') ?: 'N/A'); ?></td>
                                <td class="px-4 py-3 text-sm text-gray-700"><?php echo e(ucfirst($item->status)); ?></td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?php echo e(route('evaluations.student-supervisor.show', $item->id)); ?>"
                                           class="inline-flex h-9 w-9 items-center justify-center text-slate-600 rounded hover:text-slate-800"
                                           title="View">
                                            <span class="sr-only">View</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15.75A3.75 3.75 0 1 0 12 8.25a3.75 3.75 0 0 0 0 7.5Z" />
                                            </svg>
                                        </a>
                                        <a href="<?php echo e(route('evaluations.student-supervisor.show', ['evaluation' => $item->id, 'print' => 1])); ?>"
                                           target="_blank"
                                           rel="noopener"
                                           class="inline-flex h-9 w-9 items-center justify-center text-indigo-600 rounded hover:text-indigo-800"
                                           title="Print">
                                            <span class="sr-only">Print</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5V4.875c0-1.036.84-1.875 1.875-1.875h6.75c1.035 0 1.875.84 1.875 1.875V7.5m-10.5 0h10.5m-10.5 0A2.25 2.25 0 0 0 4.5 9.75v4.5A2.25 2.25 0 0 0 6.75 16.5h10.5a2.25 2.25 0 0 0 2.25-2.25v-4.5A2.25 2.25 0 0 0 17.25 7.5m-10.5 9v2.625c0 1.036.84 1.875 1.875 1.875h6.75c1.035 0 1.875-.84 1.875-1.875V16.5" />
                                            </svg>
                                        </a>
                                        <?php if(auth()->user()->isSuperAdmin() || $item->submitted_by_user_id === auth()->id()): ?>
                                            <a href="<?php echo e(route('evaluations.student-supervisor.edit', $item->id)); ?>"
                                               class="inline-flex h-9 w-9 items-center justify-center text-amber-700 rounded hover:text-amber-800"
                                               title="Edit">
                                                <span class="sr-only">Edit</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13l-2.685.805.805-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125 16.875 4.5" />
                                                </svg>
                                            </a>
                                            <form method="POST" action="<?php echo e(route('evaluations.student-supervisor.destroy', $item->id)); ?>" class="delete-evaluation-form" data-message="Delete this evaluation form?">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="inline-flex h-9 w-9 items-center justify-center text-red-700 rounded hover:text-red-800" title="Delete">
                                                    <span class="sr-only">Delete</span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673A2.25 2.25 0 0 1 15.916 21.75H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0V4.875c0-1.036-.84-1.875-1.875-1.875h-3.75c-1.036 0-1.875.84-1.875 1.875v.518m7.5 0A48.667 48.667 0 0 0 12 5.25c-1.18 0-2.347.042-3.5.123" />
                                                    </svg>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-500">No evaluation forms found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-200">
                <?php echo e($forms->links()); ?>

            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-evaluation-form').forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const confirmed = (window._popup && typeof window._popup.confirm === 'function')
                ? await window._popup.confirm(form.dataset.message || 'Delete this item?', 'Delete Evaluation')
                : window.confirm(form.dataset.message || 'Delete this item?');
            if (confirmed) form.submit();
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/evaluations/student_supervisor/index.blade.php ENDPATH**/ ?>