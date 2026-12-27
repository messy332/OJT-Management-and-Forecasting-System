<div id="ngipa-flash-notifications" hidden>
    <?php $__currentLoopData = [['success', 'Success'], ['error', 'Something Went Wrong'], ['warning', 'Warning'], ['info', 'Information'], ['status', 'Information']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $title]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($key)): ?>
            <div
                data-ngipa-notification
                data-ngipa-type="<?php echo e($key === 'status' ? 'info' : $key); ?>"
                data-ngipa-title="<?php echo e($title); ?>"
                data-ngipa-message="<?php echo e(session($key)); ?>"
            ></div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($errors->any()): ?>
        <div
            data-ngipa-notification
            data-ngipa-type="validation"
            data-ngipa-title="Invalid Input"
            data-ngipa-message="<?php echo e($errors->first()); ?>"
        ></div>
    <?php endif; ?>
</div>

<style>
    #ngipa-notification-container {
        position: fixed;
        top: 1rem;
        right: 1rem;
        z-index: 10050;
        width: min(22rem, calc(100vw - 2rem));
        display: flex;
        flex-direction: column;
        gap: .75rem;
        pointer-events: none;
    }

    .ngipa-notification {
        display: flex;
        align-items: flex-start;
        gap: .75rem;
        width: 100%;
        padding: .875rem;
        border-radius: .75rem;
        border: 1px solid #e2e8f0;
        background: #fff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .16);
        color: #0f172a;
        opacity: 0;
        transform: translateX(1.5rem);
        transition: opacity .22s ease, transform .22s ease;
        pointer-events: auto;
    }

    .ngipa-notification-visible { opacity: 1; transform: translateX(0); }
    .ngipa-notification-leaving { opacity: 0; transform: translateX(1.5rem); }
    .ngipa-notification-icon { width: 2.25rem; height: 2.25rem; flex: 0 0 2.25rem; border-radius: 9999px; display: grid; place-items: center; }
    .ngipa-notification-icon svg { width: 1.25rem; height: 1.25rem; }
    .ngipa-notification-content { min-width: 0; flex: 1; display: flex; flex-direction: column; }
    .ngipa-notification-content strong { font-size: .875rem; line-height: 1.25rem; }
    .ngipa-notification-content span { margin-top: .125rem; font-size: .8125rem; line-height: 1.125rem; color: #475569; }
    .ngipa-notification-close { border: 0; background: transparent; color: #64748b; cursor: pointer; font-size: 1.25rem; line-height: 1rem; padding: 0; }
    .ngipa-notification-success .ngipa-notification-icon { background: #dcfce7; color: #15803d; }
    .ngipa-notification-error .ngipa-notification-icon { background: #fee2e2; color: #dc2626; }
    .ngipa-notification-warning .ngipa-notification-icon { background: #fef3c7; color: #d97706; }
    .ngipa-notification-validation .ngipa-notification-icon { background: #ffedd5; color: #ea580c; }
    .ngipa-notification-info .ngipa-notification-icon { background: #dbeafe; color: #2563eb; }

    @media (max-width: 640px) {
        #ngipa-notification-container { top: .75rem; right: .75rem; width: calc(100vw - 1.5rem); }
    }
</style>
<?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\components\notifications.blade.php ENDPATH**/ ?>