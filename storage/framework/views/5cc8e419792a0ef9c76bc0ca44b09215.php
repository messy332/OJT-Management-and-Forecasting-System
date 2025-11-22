<?php $__env->startSection('title','OJT Details Report'); ?>
<?php $__env->startSection('heading','OJT Details Report'); ?>

<?php $__env->startSection('content'); ?>
  <div class="section">
    <h3>Student</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Student ID</th>
          <td style="width:30%"><?php echo e($student->student_id); ?></td>
          <th style="width:20%">Name</th>
          <td style="width:30%"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></td>
        </tr>
        <tr>
          <th>School</th>
          <td><?php echo e($student->school_name); ?></td>
          <th>Course / Year</th>
          <td><?php echo e($student->course); ?> / <?php echo e($student->year_level); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>OJT Summary</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Assigned Office</th>
          <td style="width:30%"><?php echo e($ojt->assigned_office ?? '—'); ?></td>
          <th style="width:20%">Status</th>
          <td style="width:30%"><?php echo e($ojt->ojt_status_overall ?? '—'); ?></td>
        </tr>
        <tr>
          <th>OJT Dates</th>
          <td class="nowrap"><?php echo e($ojt->ojt_start_date ?? '—'); ?> — <?php echo e($ojt->ojt_end_date ?? '—'); ?></td>
          <th>Hours (Required / Completed)</th>
          <td class="nowrap"><?php echo e($required); ?> / <?php echo e($totalHours); ?></td>
        </tr>
        <tr>
          <th>Supervisor</th>
          <td><?php echo e($ojt->supervisor_fname ?? '—'); ?></td>
          <th>Coordinator</th>
          <td><?php echo e($ojt->coordinator_fname ?? '—'); ?> <?php if(!empty($ojt?->coordinator_contact_number)): ?> (<?php echo e($ojt->coordinator_contact_number); ?>) <?php endif; ?></td>
        </tr>
        <tr>
          <th>Skills</th>
          <td colspan="3"><?php echo e($ojt->skills_specialization ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Remarks</th>
          <td colspan="3"><?php echo e($ojt->remarks ?? '—'); ?></td>
        </tr>
      </tbody>
    </table>
    <div class="panel" style="margin-top:8px;">
      <div style="display:flex; justify-content:space-between; font-weight:bold;">
        <div>OJT Progress</div>
        <div><?php echo e($required); ?> / <?php echo e($totalHours); ?> hours (<?php echo e($pct); ?>%)</div>
      </div>
      <div style="width:100%; background:#eee; height:10px; border-radius:6px; overflow:hidden;">
        <div style="height:100%; width: <?php echo e($pct); ?>%; background:#2563eb"></div>
      </div>
      <div style="margin-top:4px; font-size:11px; color:#555;">Remaining hours: <?php echo e($remaining); ?></div>
    </div>
  </div>

  <div class="section">
    <h3>Weekly Hours Breakdown</h3>
    <table>
      <thead>
        <tr>
          <th>Week</th>
          <th>Hours</th>
          <th>Days Count</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $weeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($w['week']); ?></td>
            <td><?php echo e($w['hours']); ?></td>
            <td><?php echo e($w['days']); ?></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="3" style="text-align:center">No attendance within OJT window.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/reports/ojt.blade.php ENDPATH**/ ?>