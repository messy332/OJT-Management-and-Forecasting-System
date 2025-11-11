<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="mb-8">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h3l2-2h2l2 2h3a2 2 0 012 2v12a2 2 0 01-2 2z"/></svg>
      </div>
      <h1 class="text-3xl font-bold text-gray-900">Help / Quick Guide</h1>
    </div>
    <p class="text-gray-600 mt-3">This guide helps you perform common tasks in the system.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <section class="bg-white shadow rounded-xl p-6 border border-gray-100">
      <h2 class="text-lg font-semibold mb-2">Dashboard</h2>
      <p class="text-gray-700">View statistics, recent activities, crops needing attention, and upcoming harvests.</p>
    </section>

    <section class="bg-white shadow rounded-xl p-6 border border-gray-100">
      <h2 class="text-lg font-semibold mb-2">Farmers</h2>
      <ul class="list-disc ml-5 text-gray-700 space-y-1">
        <li>Use Add New Farmer to register a farmer.</li>
        <li>View, Edit, or Delete a farmer from the list.</li>
      </ul>
    </section>

    <section class="bg-white shadow rounded-xl p-6 border border-gray-100">
      <h2 class="text-lg font-semibold mb-2">Crops</h2>
      <ul class="list-disc ml-5 text-gray-700 space-y-1">
        <li>Add crops to a farmer, track planting and expected harvest dates.</li>
        <li>Use the suggestion chip to set a reasonable harvest date.</li>
      </ul>
    </section>

    <section class="bg-white shadow rounded-xl p-6 border border-gray-100">
      <h2 class="text-lg font-semibold mb-2">Progress Logs</h2>
      <ul class="list-disc ml-5 text-gray-700 space-y-1">
        <li>Record field activities with dates, weather, and growth stage.</li>
        <li>Use Edit to correct entries; Delete removes an entry.</li>
      </ul>
    </section>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/static/help.blade.php ENDPATH**/ ?>