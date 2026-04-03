<?php $__env->startSection('title','Student Profile Report'); ?>
<?php $__env->startSection('heading','Student Profile Summary'); ?>

<?php $__env->startPush('styles'); ?>
<style>
  .report-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
  }
  .report-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    color: #111827;
  }
  .report-meta {
    margin-top: 6px;
    color: #6b7280;
    font-size: 13px;
    line-height: 1.6;
  }
  .print-btn {
    background: #2563eb;
    color: #fff;
    border: none;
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
    border: 1px solid #d1d5db;
  }
  .report-table th,
  .report-table td {
    border: 1px solid #d1d5db;
    padding: 10px 12px;
    text-align: left;
    vertical-align: top;
    font-size: 14px;
  }
  .report-table th {
    width: 220px;
    background: #f3f4f6;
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
    $required = $ojt->required_ojt_hours ?? null;
    $completed = $ojt->hours_rendered ?? 0;
    $percentage = $required ? ($completed / $required) * 100 : null;
    $status = $ojt->ojt_status_overall ?? null;
  ?>

  <div class="report-header">
    <div>
      <h1 class="report-title"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></h1>
      <div class="report-meta">
        <div>Student ID: <?php echo e($student->student_id); ?></div>
        <div>Generated: <?php echo e(now()->format('Y-m-d H:i')); ?></div>
      </div>
    </div>

    <button class="print-btn" onclick="window.print()">Print Profile</button>
  </div>

  <div class="report-section">
    <h2 class="section-title">Personal Information</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Full Name</th>
          <td><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></td>
        </tr>
        <tr>
          <th>Date of Birth</th>
          <td><?php echo e($student->date_of_birth); ?></td>
        </tr>
        <tr>
          <th>Age / Gender</th>
          <td><?php echo e($student->age); ?> years / <?php echo e($student->gender); ?></td>
        </tr>
        <tr>
          <th>Email</th>
          <td><?php echo e($student->email ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Contact Number</th>
          <td><?php echo e($student->student_contact ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Address</th>
          <td><?php echo e($student->address ?: '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">Academic Information</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>School</th>
          <td><?php echo e($student->school_name ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Department</th>
          <td><?php echo e($student->department ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Course</th>
          <td><?php echo e($student->course ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Year Level</th>
          <td><?php echo e($student->year_level ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Semester</th>
          <td><?php echo e($student->semester ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Section</th>
          <td><?php echo e($student->section ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Student Type</th>
          <td><?php echo e($student->student_type ?: '—'); ?></td>
        </tr>
        <tr>
          <th>Academic Year</th>
          <td><?php echo e($student->academic_year ?: '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">OJT Information</h2>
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
          <td>
            <?php if($required): ?>
              <?php echo e($completed); ?> / <?php echo e($required); ?> hours
              <span class="muted">(<?php echo e(number_format($percentage, 1)); ?>% completed)</span>
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
        </tr>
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
          <th>HTE Admin</th>
          <td><?php echo e($ojt->hte_admin_fname ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Skills Specialization</th>
          <td><?php echo e($ojt->skills_specialization ?? '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/reports/profile.blade.php ENDPATH**/ ?>