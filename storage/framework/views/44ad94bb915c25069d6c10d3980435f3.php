<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="flex items-start justify-between mb-8">
    <div>
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-1.79 3-4s-1.343-4-3-4-3 1.79-3 4 1.343 4 3 4zm0 0v13m0 0l-4-4m4 4l4-4"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">About / System Info</h1>
      </div>
      <p class="text-gray-600 mt-3 max-w-3xl">Farm Track System is an internal tool to manage farmers, crops, and field activities. It provides dashboards, data entry, and reporting to help monitor farm operations.</p>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <section class="bg-white shadow rounded-xl p-6 border border-gray-100">
      <div class="flex items-center gap-2 mb-2">
        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-100 text-blue-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3v5h6v-5c0-1.657-1.343-3-3-3z"/></svg>
        </span>
        <h2 class="text-lg font-semibold text-gray-900">Purpose</h2>
      </div>
      <p class="text-gray-700">Streamline data capture and monitoring for crop cycles, yields, and daily field activities.</p>
    </section>

    <section class="bg-white shadow rounded-xl p-6 border border-gray-100">
      <div class="flex items-center gap-2 mb-2">
        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-purple-100 text-purple-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
        </span>
        <h2 class="text-lg font-semibold text-gray-900">Technologies</h2>
      </div>
      <ul class="space-y-1 text-gray-700 list-disc ml-5">
        <li>Laravel, Blade, TailwindCSS</li>
        <li>Chart.js for dashboards</li>
      </ul>
    </section>

    <section class="bg-white shadow rounded-xl p-6 border border-gray-100">
      <div class="flex items-center gap-2 mb-2">
        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-amber-100 text-amber-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </span>
        <h2 class="text-lg font-semibold text-gray-900">Credits</h2>
      </div>
      <p class="text-gray-700">Developed as part of an internship portfolio. Include your name and contact details here.</p>
    </section>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/static/about.blade.php ENDPATH**/ ?>