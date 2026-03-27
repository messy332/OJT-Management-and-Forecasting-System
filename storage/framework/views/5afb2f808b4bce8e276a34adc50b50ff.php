

<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-semibold text-slate-900 mb-6">QR Attendance Scanner</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col gap-4">
                <h2 class="text-base font-semibold text-slate-700">Camera</h2>
                <div id="qr-reader" class="w-full rounded-xl overflow-hidden bg-slate-100"></div>
                <div id="status-message"
                     class="mt-2 rounded-lg px-4 py-3 text-sm font-medium bg-slate-100 text-slate-600 min-h-[44px] flex items-center">
                    Initializing camera…
                </div>
            </div>

            
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col gap-4">
                <h2 class="text-base font-semibold text-slate-700">Today's Attendance</h2>

                
                <div id="student-card" class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p id="student-name" class="text-lg font-semibold text-slate-800">—</p>
                    <p id="student-course" class="text-sm text-slate-500 mt-0.5">—</p>
                </div>

                
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Morning (AM)</p>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <span class="text-slate-500">In:</span>
                            <span id="am-time-in" class="ml-1 font-medium text-slate-800">—</span>
                        </div>
                        <div>
                            <span class="text-slate-500">Out:</span>
                            <span id="am-time-out" class="ml-1 font-medium text-slate-800">—</span>
                        </div>
                    </div>
                </div>

                
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">Afternoon (PM)</p>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <span class="text-slate-500">In:</span>
                            <span id="pm-time-in" class="ml-1 font-medium text-slate-800">—</span>
                        </div>
                        <div>
                            <span class="text-slate-500">Out:</span>
                            <span id="pm-time-out" class="ml-1 font-medium text-slate-800">—</span>
                        </div>
                    </div>
                </div>

                
                <div class="flex gap-3 mt-auto">
                    <button id="btn-time-in"
                            disabled
                            class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold bg-emerald-600 text-white
                                   hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed transition">
                        Time In
                    </button>
                    <button id="btn-time-out"
                            disabled
                            class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold bg-sky-600 text-white
                                   hover:bg-sky-700 disabled:opacity-40 disabled:cursor-not-allowed transition">
                        Time Out
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>window.SCANNER_API_BASE = "<?php echo e($apiBase); ?>";</script>
<script src="<?php echo e(asset('js/scanner.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/scanner.blade.php ENDPATH**/ ?>