<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"></script>
        <script>
            NProgress.configure({ showSpinner: false, speed: 300, minimum: 0.1 });
            document.addEventListener('DOMContentLoaded', function () {
                document.addEventListener('click', function (e) {
                    const a = e.target.closest('a[href]');
                    if (a && !a.target && !a.href.startsWith('#') && !a.href.startsWith('javascript') && !e.ctrlKey && !e.metaKey) NProgress.start();
                });
                document.addEventListener('submit', function () { NProgress.start(); });
                window.addEventListener('pageshow', function () { NProgress.done(); });
            });
            window.addEventListener('load', function () { NProgress.done(); });
        </script>
        <style>
            /* Hide browser-native password reveal controls so custom toggle buttons do not duplicate icons. */
            input[type="password"]::-ms-reveal,
            input[type="password"]::-ms-clear {
                display: none;
            }

            input[type="password"]::-webkit-credentials-auto-fill-button {
                visibility: hidden;
                display: none !important;
                pointer-events: none;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center">
        <?php echo e($slot); ?>

        <script>
            // Global: show "This field is required" on all required inputs when left blank
            document.addEventListener('invalid', function (e) {
                var el = e.target;
                if (el.validity.valueMissing) {
                    el.setCustomValidity('This field is required');
                } else {
                    el.setCustomValidity('');
                }
            }, true);
            document.addEventListener('input', function (e) {
                e.target.setCustomValidity('');
            }, true);
            document.addEventListener('change', function (e) {
                e.target.setCustomValidity('');
            }, true);
        </script>
    </body>
</html>
<?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views/layouts/guest.blade.php ENDPATH**/ ?>