<?php $__env->startSection('title','OJT Details Report'); ?>
<?php $__env->startSection('heading','OJT Details Report'); ?>

<?php $__env->startPush('styles'); ?>
<style>
  .report-header {
    display: flex;
    align-items: flex-start;
    justify-content: flex-end;
    margin-bottom: 20px;
  }
  .print-btn {
    background: transparent;
    color: #374151;
    border: 1px solid #d1d5db;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
  }
  .report-section {
    margin-bottom: 20px;
  }
  .section-title {
    margin: 0 0 10px;
    font-size: 16px;
    font-weight: 700;
    color: #111827;
  }
  .report-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border: 1px solid #000;
  }
  .report-table th,
  .report-table td {
    border: 1px solid #000;
    padding: 10px 12px;
    text-align: left;
    vertical-align: top;
    font-size: 14px;
  }
  .report-table th {
    width: 220px;
    background: transparent;
    color: #374151;
    font-weight: 600;
  }
  .report-table-wide thead th {
    background: transparent;
    color: #374151;
    font-weight: 600;
  }
  .status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 600;
  }
  .muted {
    color: #6b7280;
  }
  @media print {
    .print-btn {
      display: none;
    }
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <?php
    $status = $ojt->ojt_status_overall ?? null;
  ?>

  <div class="report-header">
    <button class="print-btn" onclick="window.print()">Print Report</button>
  </div>

  <div class="report-section">
    <h2 class="section-title">Student Information</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Full Name</th>
          <td><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></td>
        </tr>
        <tr>
          <th>Student ID</th>
          <td><?php echo e($student->student_id); ?></td>
        </tr>
        <tr>
          <th>Generated</th>
          <td><?php echo e(now()->format('Y-m-d H:i')); ?></td>
        </tr>
        <tr>
          <th>School</th>
          <td><?php echo e($student->school_name ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Course</th>
          <td><?php echo e($student->course ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Year Level</th>
          <td><?php echo e($student->year_level ?: '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">OJT Summary</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Assigned Office</th>
          <td><?php echo e($ojt->assigned_office ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Status</th>
          <td>
            <?php if($status): ?>
              <span class="status-badge"><?php echo e($status); ?></span>
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <th>Training Hours</th>
          <td><?php echo e($totalHours); ?> / <?php echo e($required); ?> hours</td>
        </tr>
        <tr>
          <th>Completion</th>
          <td>
            <?php echo e(number_format($pct, 1)); ?>% completed
            <span class="muted">(<?php echo e($remaining); ?> hours remaining)</span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">OJT Details</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Start Date</th>
          <td><?php echo e($ojt->ojt_start_date ?? '—'); ?></td>
        </tr>
        <tr>
          <th>End Date</th>
          <td><?php echo e($ojt->ojt_end_date ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Supervisor</th>
          <td><?php echo e($ojt->supervisor_fname ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Coordinator</th>
          <td>
            <?php echo e($ojt->coordinator_fname ?? '—'); ?>

            <?php if(!empty($ojt?->coordinator_contact_number)): ?>
              <span class="muted">(<?php echo e($ojt->coordinator_contact_number); ?>)</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <th>Skills & Specialization</th>
          <td><?php echo e($ojt->skills_specialization ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Remarks</th>
          <td><?php echo e($ojt->remarks ?? '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">Weekly Hours Breakdown</h2>
    <table class="report-table report-table-wide">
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
          <tr>
            <td colspan="3" class="muted">No attendance within OJT window.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/reports/ojt.blade.php ENDPATH**/ ?>