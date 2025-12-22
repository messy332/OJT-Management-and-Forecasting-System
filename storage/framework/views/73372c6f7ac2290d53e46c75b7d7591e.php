<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow border border-slate-200">
            <!-- Header -->
            <div class="px-6 py-5 border-b border-slate-200">
                <h1 class="text-2xl font-semibold text-slate-900">Help & Support</h1>
                <p class="mt-1 text-sm text-slate-500">Find answers and get assistance</p>
            </div>

            <div class="p-6 space-y-8">
                <!-- Search -->
                <div class="relative">
                    <input id="help-search" type="text" placeholder="Search FAQs..." class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-slate-900 focus:border-slate-900"/>
                    <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <!-- Quick Links -->
                <section>
                    <h2 class="text-lg font-medium text-slate-900 mb-4">Quick Links</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-3 p-4 rounded-lg border border-slate-200 hover:bg-slate-50">
                            <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Profile & Settings</div>
                                <div class="text-sm text-slate-500">Update your account</div>
                            </div>
                        </a>
                        <a href="mailto:support@example.com" class="flex items-center gap-3 p-4 rounded-lg border border-slate-200 hover:bg-slate-50">
                            <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Email Support</div>
                                <div class="text-sm text-slate-500">support@example.com</div>
                            </div>
                        </a>
                    </div>
                </section>

                <!-- FAQs -->
                <section>
                    <h2 class="text-lg font-medium text-slate-900 mb-4">Frequently Asked Questions</h2>
                    <div id="faq-list" class="divide-y divide-slate-200 border border-slate-200 rounded-lg">
                        <details class="group" data-keywords="password reset change account">
                            <summary class="flex items-center justify-between p-4 cursor-pointer select-none">
                                <span class="font-medium text-slate-900">How do I reset my password?</span>
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-slate-600">
                                Go to Profile & Settings, then choose Change Password. Enter your current password and a new strong password.
                            </div>
                        </details>
                        <details class="group" data-keywords="contact support email help">
                            <summary class="flex items-center justify-between p-4 cursor-pointer select-none">
                                <span class="font-medium text-slate-900">How do I contact support?</span>
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-slate-600">
                                Email us at support@example.com with your account email and a description of the issue.
                            </div>
                        </details>
                        <details class="group" data-keywords="student add create profile data">
                            <summary class="flex items-center justify-between p-4 cursor-pointer select-none">
                                <span class="font-medium text-slate-900">How do I add a new student?</span>
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-slate-600">
                                Navigate to Personal Information, click Add Student, complete the required fields, and save.
                            </div>
                        </details>
                    </div>
                </section>

                <!-- Tutorials -->
                <section>
                    <h2 class="text-lg font-medium text-slate-900 mb-4">Tutorials</h2>
                    <div class="space-y-2">
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50">
                            <span class="w-6 h-6 bg-slate-200 rounded text-xs font-medium text-slate-600 flex items-center justify-center">1</span>
                            <span class="text-sm text-slate-700">Adding a new student record</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50">
                            <span class="w-6 h-6 bg-slate-200 rounded text-xs font-medium text-slate-600 flex items-center justify-center">2</span>
                            <span class="text-sm text-slate-700">Updating school and OJT information</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50">
                            <span class="w-6 h-6 bg-slate-200 rounded text-xs font-medium text-slate-600 flex items-center justify-center">3</span>
                            <span class="text-sm text-slate-700">Tracking attendance and generating reports</span>
                        </div>
                    </div>
                </section>

                <!-- Contact -->
                <section class="bg-slate-50 -mx-6 -mb-6 px-6 py-6 rounded-b-lg border-t border-slate-200">
                    <h2 class="text-lg font-medium text-slate-900 mb-4">Need more help?</h2>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm text-slate-600">support@example.com</span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('help-search');
    const items = Array.from(document.querySelectorAll('#faq-list details'));
    if (!input) return;
    input.addEventListener('input', function () {
        const q = input.value.trim().toLowerCase();
        items.forEach(d => {
            const text = (d.textContent || '').toLowerCase();
            const keys = (d.getAttribute('data-keywords') || '').toLowerCase();
            const match = !q || text.includes(q) || keys.includes(q);
            d.style.display = match ? '' : 'none';
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/help.blade.php ENDPATH**/ ?>