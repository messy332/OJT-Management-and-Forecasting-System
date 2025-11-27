<?php $__env->startSection('title','OJT Details Report'); ?>
<?php $__env->startSection('heading','OJT Details Report'); ?>

<?php $__env->startPush('styles'); ?>
<style>
  .profile-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding: 16px 0;
  }
  .profile-info {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .profile-avatar {
    width: 48px;
    height: 48px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    font-weight: 600;
  }
  .profile-details h1 {
    font-size: 24px;
    font-weight: 600;
    margin: 0;
    color: #1f2937;
  }
  .profile-details .student-id {
    color: #6b7280;
    font-size: 14px;
    margin: 2px 0;
  }
  .profile-details .generated {
    color: #9ca3af;
    font-size: 12px;
  }
  .print-btn {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .cards-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
  }
  .card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 20px;
  }
  .card-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
  }
  .card-icon {
    width: 20px;
    height: 20px;
    color: #6b7280;
  }
  .card-title {
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
  }
  .info-item {
    margin-bottom: 12px;
  }
  .info-label {
    font-size: 12px;
    color: #6b7280;
    margin-bottom: 2px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .info-value {
    font-size: 14px;
    color: #1f2937;
    font-weight: 500;
  }
  .info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }
  .full-width-card {
    grid-column: 1 / -1;
  }
  .status-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    background: #10b981;
    color: white;
  }
  .progress-container {
    margin: 16px 0;
  }
  .progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }
  .progress-label {
    font-size: 14px;
    color: #1f2937;
    font-weight: 500;
  }
  .progress-value {
    font-size: 14px;
    color: #6b7280;
  }
  .progress-bar {
    width: 100%;
    height: 8px;
    background: #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
  }
  .progress-fill {
    height: 100%;
    background: #3b82f6;
    border-radius: 4px;
  }
  .progress-text {
    font-size: 12px;
    color: #6b7280;
    margin-top: 4px;
  }
  .dates-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin: 16px 0;
  }
  .supervisors-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin: 16px 0;
  }
  .weekly-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
  }
  .weekly-table thead th {
    background: #f9fafb;
    padding: 8px 12px;
    text-align: left;
    font-size: 12px;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e5e7eb;
  }
  .weekly-table tbody td {
    padding: 10px 12px;
    font-size: 14px;
    color: #1f2937;
    border-bottom: 1px solid #e5e7eb;
  }
  .weekly-table tbody tr:last-child td {
    border-bottom: none;
  }
  .weekly-table tbody tr:hover {
    background: #f9fafb;
  }
  @media print {
    .print-btn { display: none; }
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <!-- Profile Header -->
  <div class="profile-header">
    <div class="profile-info">
      <div class="profile-avatar">
        <?php echo e(strtoupper(substr($student->fname, 0, 1))); ?>

      </div>
      <div class="profile-details">
        <h1><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></h1>
        <div class="student-id"><?php echo e($student->student_id); ?></div>
        <div class="generated">Generated: <?php echo e(now()->format('Y-m-d H:i')); ?></div>
      </div>
    </div>
    <button class="print-btn" onclick="window.print()">
      <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
      </svg>
      Print Report
    </button>
  </div>

  <!-- Cards Container -->
  <div class="cards-container">
    <!-- Student Information Card -->
    <div class="card">
      <div class="card-header">
        <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
        </svg>
        <h3 class="card-title">Student Information</h3>
      </div>
      
      <div class="info-item">
        <div class="info-label">School</div>
        <div class="info-value"><?php echo e($student->school_name); ?></div>
      </div>
      
      <div class="info-grid">
        <div class="info-item">
          <div class="info-label">Course</div>
          <div class="info-value"><?php echo e($student->course); ?></div>
        </div>
        <div class="info-item">
          <div class="info-label">Year Level</div>
          <div class="info-value"><?php echo e($student->year_level); ?></div>
        </div>
      </div>
    </div>

    <!-- OJT Summary Card -->
    <div class="card">
      <div class="card-header">
        <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <h3 class="card-title">OJT Summary</h3>
      </div>
      
      <div class="info-grid">
        <div class="info-item">
          <div class="info-label">Assigned Office</div>
          <div class="info-value"><?php echo e($ojt->assigned_office ?? '—'); ?></div>
        </div>
        <div class="info-item">
          <div class="info-label">Status</div>
          <div class="info-value">
            <?php if($ojt->ojt_status_overall ?? false): ?>
              <span class="status-badge"><?php echo e($ojt->ojt_status_overall); ?></span>
            <?php else: ?>
              —
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Training Hours Progress -->
      <div class="progress-container">
        <div class="progress-header">
          <div class="progress-label">Training Hours</div>
          <div class="progress-value"><?php echo e($totalHours); ?> / <?php echo e($required); ?> hours</div>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" style="width: <?php echo e(min($pct, 100)); ?>%"></div>
        </div>
        <div class="progress-text"><?php echo e(number_format($pct, 1)); ?>% completed • <?php echo e($remaining); ?> hours remaining</div>
      </div>
    </div>
  </div>

  <!-- OJT Details Card -->
  <div class="card full-width-card">
    <div class="card-header">
      <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
      </svg>
      <h3 class="card-title">OJT Details</h3>
    </div>

    <!-- Start and End Dates -->
    <div class="dates-grid">
      <div class="info-item">
        <div class="info-label">Start Date</div>
        <div class="info-value"><?php echo e($ojt->ojt_start_date ?? '—'); ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">End Date</div>
        <div class="info-value"><?php echo e($ojt->ojt_end_date ?? '—'); ?></div>
      </div>
    </div>

    <!-- Supervisor and Coordinator -->
    <div class="supervisors-grid">
      <div class="info-item">
        <div class="info-label">Supervisor</div>
        <div class="info-value"><?php echo e($ojt->supervisor_fname ?? '—'); ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Coordinator</div>
        <div class="info-value">
          <?php echo e($ojt->coordinator_fname ?? '—'); ?>

          <?php if(!empty($ojt?->coordinator_contact_number)): ?>
            <br><small style="color: #6b7280;">(<?php echo e($ojt->coordinator_contact_number); ?>)</small>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Skills -->
    <?php if($ojt->skills_specialization ?? false): ?>
      <div class="info-item">
        <div class="info-label">Skills & Specialization</div>
        <div class="info-value"><?php echo e($ojt->skills_specialization); ?></div>
      </div>
    <?php endif; ?>

    <!-- Remarks -->
    <?php if($ojt->remarks ?? false): ?>
      <div class="info-item">
        <div class="info-label">Remarks</div>
        <div class="info-value"><?php echo e($ojt->remarks); ?></div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Weekly Hours Breakdown Card -->
  <div class="card full-width-card">
    <div class="card-header">
      <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
      </svg>
      <h3 class="card-title">Weekly Hours Breakdown</h3>
    </div>

    <table class="weekly-table">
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
          <tr><td colspan="3" style="text-align:center; color: #6b7280;">No attendance within OJT window.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/reports/ojt.blade.php ENDPATH**/ ?>