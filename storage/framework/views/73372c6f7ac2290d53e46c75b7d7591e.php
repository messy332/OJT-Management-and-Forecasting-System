<?php $__env->startSection('content'); ?>
<div class="py-6">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow border border-slate-200">
      <div class="px-8 py-6 border-b border-slate-200 flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-900">Help & Support</h1>
        <div class="relative w-full max-w-md ml-4">
          <input id="help-search" type="text" placeholder="Search FAQs..." class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-black focus:border-black hover:border-black"/>
          <svg class="w-5 h-5 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
      </div>

      <div class="p-8 md:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Sidebar -->
        <aside class="lg:col-span-3">
          <nav class="sticky top-24 space-y-1" id="toc">
            <a href="#getting-started" class="block px-3 py-2 rounded hover:bg-slate-50 text-slate-700">Getting Started</a>
            <a href="#faqs" class="block px-3 py-2 rounded hover:bg-slate-50 text-slate-700">FAQs</a>
            <a href="#tutorials" class="block px-3 py-2 rounded hover:bg-slate-50 text-slate-700">Tutorials</a>
            <a href="#contact" class="block px-3 py-2 rounded hover:bg-slate-50 text-slate-700">Contact Support</a>
          </nav>
        </aside>

        <!-- Content -->
        <div class="lg:col-span-9 space-y-10">
          <!-- Getting Started -->
          <section id="getting-started" class="scroll-mt-24">
            <h2 class="text-xl font-semibold text-slate-900 mb-3">Getting Started</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center justify-between p-4 rounded-lg border border-slate-200 hover:border-blue-300 hover:bg-blue-50 transition">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.232 5.232a3 3 0 114.243 4.243L8.5 20.45 3 21l.55-5.5 11.682-10.268z"/></svg>
                  <div>
                    <div class="font-medium text-slate-900">Profile & Settings</div>
                    <div class="text-sm text-slate-500">Update your account and password</div>
                  </div>
                </div>
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
              </a>
              <a href="mailto:support@example.com" class="flex items-center justify-between p-4 rounded-lg border border-slate-200 hover:border-blue-300 hover:bg-blue-50 transition">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5A2.25 2.25 0 0119.5 19.5h-15A2.25 2.25 0 012.25 17.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75m19.5 0v.243a2.25 2.25 0 01-.879 1.8l-7.5 5.25a2.25 2.25 0 01-2.642 0l-7.5-5.25a2.25 2.25 0 01-.879-1.8V6.75"/></svg>
                  <div>
                    <div class="font-medium text-slate-900">Email Support</div>
                    <div class="text-sm text-slate-500">support@example.com</div>
                  </div>
                </div>
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
              </a>
            </div>
          </section>

          <!-- FAQs -->
          <section id="faqs" class="scroll-mt-24">
            <h2 class="text-xl font-semibold text-slate-900 mb-3">FAQs</h2>
            <div id="faq-list" class="space-y-3">
              <details class="group border border-slate-200 rounded-lg p-4" data-keywords="password reset change account">
                <summary class="flex items-center justify-between cursor-pointer">
                  <span class="font-medium text-slate-900">How do I reset my password?</span>
                  <svg class="w-4 h-4 text-slate-500 group-open:rotate-90 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
                </summary>
                <div class="mt-2 text-sm text-slate-600">Go to Profile & Settings, then choose Change Password. Enter your current password and a new strong password.</div>
              </details>
              <details class="group border border-slate-200 rounded-lg p-4" data-keywords="contact support email help">
                <summary class="flex items-center justify-between cursor-pointer">
                  <span class="font-medium text-slate-900">How do I contact support?</span>
                  <svg class="w-4 h-4 text-slate-500 group-open:rotate-90 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
                </summary>
                <div class="mt-2 text-sm text-slate-600">Email us at support@example.com with your account email and a description of the issue.</div>
              </details>
              <details class="group border border-slate-200 rounded-lg p-4" data-keywords="student add create profile data">
                <summary class="flex items-center justify-between cursor-pointer">
                  <span class="font-medium text-slate-900">How do I add a new student?</span>
                  <svg class="w-4 h-4 text-slate-500 group-open:rotate-90 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
                </summary>
                <div class="mt-2 text-sm text-slate-600">Navigate to Personal Information, click Add Student, complete the required fields, and save.</div>
              </details>
            </div>
          </section>

          <!-- Tutorials -->
          <section id="tutorials" class="scroll-mt-24">
            <h2 class="text-xl font-semibold text-slate-900 mb-3">Tutorials</h2>
            <ul class="list-disc list-inside text-sm text-slate-600 space-y-1">
              <li>Adding a new student record</li>
              <li>Updating school and OJT information</li>
              <li>Tracking attendance and generating reports</li>
            </ul>
          </section>

          <!-- Contact -->
          <section id="contact" class="scroll-mt-24">
            <h2 class="text-xl font-semibold text-slate-900 mb-3">Contact Support</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="p-4 rounded-lg border border-slate-200">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5A2.25 2.25 0 0119.5 19.5h-15A2.25 2.25 0 012.25 17.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75m19.5 0v.243a2.25 2.25 0 01-.879 1.8l-7.5 5.25a2.25 2.25 0 01-2.642 0l-7.5-5.25a2.25 2.25 0 01-.879-1.8V6.75"/></svg>
                  <div>
                    <div class="font-medium text-slate-900">Email</div>
                    <div class="text-sm text-slate-600">support@example.com</div>
                  </div>
                </div>
              </div>
              <div class="p-4 rounded-lg border border-slate-200">
                <div class="flex items-center gap-3">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8.25l7.5 4.5L18 8.25m-15 7.5l7.5 4.5L18 15.75M3 8.25l7.5-4.5L18 8.25"/></svg>
                  <div>
                    <div class="font-medium text-slate-900">Documentation</div>
                    <div class="text-sm text-slate-600">Coming soon</div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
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