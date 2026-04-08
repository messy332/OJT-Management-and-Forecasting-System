<?php
    $flashMessage = session('status') ?? session('success') ?? session('error');
    $flashType = $errors->any() ? 'error' : (session('error') ? 'error' : 'success');
    $flashTitle = $errors->any()
        ? 'Please Check Your Input'
        : ($flashType === 'error' ? 'Action Not Completed' : 'Action Completed');
?>

<?php if($flashMessage || $errors->any()): ?>
    <script>
        window.__skipGlobalFlashPopup = true;
    </script>

    <div id="recordFeedbackModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex min-h-screen items-center justify-center px-4 py-8">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" data-close-feedback-modal></div>

            <div class="relative w-full max-w-lg rounded-xl bg-white shadow-xl">
                <div class="px-6 py-5">
                    <div class="flex items-start gap-4">
                        <div class="mt-0.5 flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full <?php echo e($flashType === 'error' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'); ?>">
                            <?php if($flashType === 'error'): ?>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 3h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                                </svg>
                            <?php else: ?>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            <?php endif; ?>
                        </div>

                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900"><?php echo e($flashTitle); ?></h3>

                            <?php if($errors->any()): ?>
                                <p class="mt-2 text-sm text-gray-600">The system found the following issue<?php echo e($errors->count() > 1 ? 's' : ''); ?>:</p>
                                <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-gray-700">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            <?php else: ?>
                                <p class="mt-2 text-sm text-gray-700"><?php echo e($flashMessage); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end border-t border-gray-100 px-6 py-4">
                    <button type="button" data-close-feedback-modal class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div id="recordDeleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex min-h-screen items-center justify-center px-4 py-8">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" data-close-delete-modal></div>

        <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl">
            <div class="px-6 py-5">
                <div class="flex items-start gap-4">
                    <div class="mt-0.5 flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 3h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">Confirm Delete</h3>
                        <p id="recordDeleteMessage" class="mt-2 text-sm text-gray-700"></p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 px-6 py-4">
                <button type="button" data-close-delete-modal class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Cancel
                </button>
                <button type="button" id="confirmRecordDeleteButton" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        let targetDeleteFormId = null;
        const feedbackModal = document.getElementById('recordFeedbackModal');
        const deleteModal = document.getElementById('recordDeleteModal');
        const deleteMessage = document.getElementById('recordDeleteMessage');
        const confirmDeleteButton = document.getElementById('confirmRecordDeleteButton');

        window.openRecordDeleteModal = function (formId, message) {
            targetDeleteFormId = formId;
            if (deleteMessage) {
                deleteMessage.textContent = message;
            }
            deleteModal?.classList.remove('hidden');
        };

        window.closeRecordDeleteModal = function () {
            targetDeleteFormId = null;
            deleteModal?.classList.add('hidden');
        };

        window.closeRecordFeedbackModal = function () {
            feedbackModal?.classList.add('hidden');
        };

        document.querySelectorAll('[data-close-delete-modal]').forEach((element) => {
            element.addEventListener('click', window.closeRecordDeleteModal);
        });

        document.querySelectorAll('[data-close-feedback-modal]').forEach((element) => {
            element.addEventListener('click', window.closeRecordFeedbackModal);
        });

        confirmDeleteButton?.addEventListener('click', () => {
            if (!targetDeleteFormId) {
                return;
            }

            const form = document.getElementById(targetDeleteFormId);
            if (form) {
                form.submit();
            }
        });

        if (feedbackModal) {
            feedbackModal.classList.remove('hidden');
        }
    })();
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/students/partials/record-feedback-modals.blade.php ENDPATH**/ ?>