<?php $__env->startSection('content'); ?>
<div class="py-8">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-xl font-semibold">Attendance History — <?php echo e($personal->fname); ?> <?php echo e($personal->lname); ?></h2>
          <a href="<?php echo e(route('students.dtr.index', $personal->per_id)); ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Switch to DTR System
          </a>
        </div>

        <?php if($errors->any()): ?>
          <div class="mb-4 p-3 rounded border border-red-200 bg-red-50 text-red-700 text-sm">
            <ul class="list-disc ml-5">
              <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if(session('status')): ?>
          <div class="mb-4 p-3 rounded border border-green-200 bg-green-50 text-green-700 text-sm">
            <?php echo e(session('status')); ?>

          </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('students.attendance.store', $personal->per_id)); ?>" class="mb-6">
          <?php echo csrf_field(); ?>
          <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
              <label class="block text-sm text-slate-700 mb-1">Date</label>
              <input type="date" name="date" value="<?php echo e(old('date', now()->toDateString())); ?>" class="w-full border rounded px-3 py-2 text-sm" required />
            </div>
            <div>
              <label class="block text-sm text-slate-700 mb-1">Time In</label>
              <input type="time" name="time_in" value="<?php echo e(old('time_in')); ?>" class="w-full border rounded px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-sm text-slate-700 mb-1">Time Out</label>
              <input type="time" name="time_out" value="<?php echo e(old('time_out')); ?>" class="w-full border rounded px-3 py-2 text-sm" />
            </div>
            <div class="flex items-end">
              <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
                Add Attendance
              </button>
            </div>
          </div>
        </form>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="border-b">
                <th class="text-left p-2">Date</th>
                <th class="text-left p-2">Time In</th>
                <th class="text-left p-2">Time Out</th>
                <th class="text-left p-2">Status</th>
                <th class="text-left p-2">Assigned Office</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b">
                  <td class="p-2"><?php echo e($r->date); ?></td>
            <td class="p-2"><?php echo e($r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i:s A') : '—'); ?></td>
            <td class="p-2"><?php echo e($r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i:s A') : '—'); ?></td>
                  <td class="p-2"><?php echo e($r->ojt_status); ?></td>
                  <td class="p-2"><?php echo e($r->assigned_office); ?></td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="p-4 text-center text-gray-500">No attendance records found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="mt-4"><?php echo e($records->links()); ?></div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\students\attendance_student.blade.php ENDPATH**/ ?>