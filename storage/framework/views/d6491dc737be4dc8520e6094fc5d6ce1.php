<?php $__env->startSection('title','Student Profile Report'); ?>
<?php $__env->startSection('heading','Student Profile Summary'); ?>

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
  .ojt-card {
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
    justify-content: between;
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
      Print Profile
    </button>
  </div>

  <!-- Cards Container -->
  <div class="cards-container">
    <!-- Personal Information Card -->
    <div class="card">
      <div class="card-header">
        <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
        </svg>
        <h3 class="card-title">Personal Information</h3>
      </div>
      
      <div class="info-item">
        <div class="info-label">Date of Birth</div>
        <div class="info-value"><?php echo e($student->date_of_birth); ?></div>
      </div>
      
      <div class="info-item">
        <div class="info-label">Age / Gender</div>
        <div class="info-value"><?php echo e($student->age); ?> years • <?php echo e($student->gender); ?></div>
      </div>
      
      <div class="info-item">
        <div class="info-label">Email</div>
        <div class="info-value"><?php echo e($student->email); ?></div>
      </div>
      
      <div class="info-item">
        <div class="info-label">Contact Number</div>
        <div class="info-value"><?php echo e($student->student_contact); ?></div>
      </div>
      
      <div class="info-item">
        <div class="info-label">Address</div>
        <div class="info-value"><?php echo e($student->address); ?></div>
      </div>
    </div>

    <!-- Academic Information Card -->
    <div class="card">
      <div class="card-header">
        <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
        </svg>
        <h3 class="card-title">Academic Information</h3>
      </div>
      
      <div class="info-item">
        <div class="info-label">School</div>
        <div class="info-value"><?php echo e($student->school_name); ?></div>
      </div>
      
      <div class="info-item">
        <div class="info-label">Department</div>
        <div class="info-value"><?php echo e($student->department); ?></div>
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
      
      <div class="info-grid">
        <div class="info-item">
          <div class="info-label">Semester</div>
          <div class="info-value"><?php echo e($student->semester); ?></div>
        </div>
        <div class="info-item">
          <div class="info-label">Section</div>
          <div class="info-value"><?php echo e($student->section); ?></div>
        </div>
      </div>
      
      <div class="info-grid">
        <div class="info-item">
          <div class="info-label">Student Type</div>
          <div class="info-value"><?php echo e($student->student_type); ?></div>
        </div>
        <div class="info-item">
          <div class="info-label">Academic Year</div>
          <div class="info-value"><?php echo e($student->academic_year); ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- OJT Information Card -->
  <div class="card ojt-card">
    <div class="card-header">
      <svg class="card-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
      </svg>
      <h3 class="card-title">OJT Information</h3>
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
    <?php if($ojt->required_ojt_hours ?? false): ?>
      <?php
        $required = $ojt->required_ojt_hours ?? 360;
        $completed = $ojt->hours_rendered ?? 0;
        $percentage = $required > 0 ? ($completed / $required) * 100 : 0;
      ?>
      <div class="progress-container">
        <div class="progress-header">
          <div class="progress-label">Training Hours</div>
          <div class="progress-value"><?php echo e($completed); ?> / <?php echo e($required); ?> hours</div>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" style="width: <?php echo e(min($percentage, 100)); ?>%"></div>
        </div>
        <div class="progress-text"><?php echo e(number_format($percentage, 1)); ?>% completed</div>
      </div>
    <?php endif; ?>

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

    <!-- Supervisor, Coordinator, and HTE Admin -->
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

    <!-- HTE Information -->
    <?php if(!empty($ojt->hte_admin_fname) || !empty($ojt->hte_name)): ?>
      <div class="supervisors-grid">
        <?php if(!empty($ojt->hte_admin_fname)): ?>
          <div class="info-item">
            <div class="info-label">HTE Admin</div>
            <div class="info-value"><?php echo e($ojt->hte_admin_fname); ?></div>
          </div>
        <?php endif; ?>
        <?php if(!empty($ojt->hte_name)): ?>
          <div class="info-item">
            <div class="info-label">HTE Organization</div>
            <div class="info-value"><?php echo e($ojt->hte_name); ?></div>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- Skills -->
    <?php if($ojt->skills_specialization ?? false): ?>
      <div class="info-item">
        <div class="info-label">Skills</div>
        <div class="info-value"><?php echo e($ojt->skills_specialization); ?></div>
      </div>
    <?php endif; ?>


  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/reports/profile.blade.php ENDPATH**/ ?>