<?php $__env->startSection('title', 'Student Attendance & OJT Report'); ?>
<?php $__env->startSection('heading', 'Student Attendance & OJT Report'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .chip {
        display: inline-block;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        padding: 4px 8px;
        margin: 2px;
        font-size: 12px;
    }
    
    .progress {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .progress > div {
        height: 100%;
        background: #10b981;
        transition: width 0.3s ease;
    }
    
    .status {
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 500;
    }
    
    .status-present {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    
    .status-late {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    
    .status-excused {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }
    
    .status-absent {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('actions'); ?>
<button type="button" onclick="window.print()" class="btn">
    Print Report
</button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('filters'); ?>
<div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; color: #666; font-size: 0.9rem; margin-bottom: 15px;">
    <div>
        <strong>Date Range:</strong> <?php echo e($filters['from'] ?? 'All'); ?> to <?php echo e($filters['to'] ?? 'Present'); ?>

    </div>
    <div>
        <strong>Status:</strong> <?php echo e($filters['status'] ?? 'All'); ?>

    </div>
    <div>
        <strong>Office:</strong> <?php echo e($filters['office'] ?? 'All'); ?>

    </div>
    <div>
        <strong>Sort:</strong> <?php echo e($filters['sort'] ?? 'Date ⬇'); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="section">
    <h3>Personal Information</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Student ID</th>
          <td style="width:30%"><?php echo e($student->student_id ?? '—'); ?></td>
          <th style="width:20%">Name</th>
          <td style="width:30%"><?php echo e(($student->fname ?? '')); ?> <?php echo e(($student->lname ?? '')); ?></td>
        </tr>
        <tr>
          <th>Age</th>
          <td><?php echo e($student->age ?? '—'); ?></td>
          <th>DOB</th>
          <td><?php echo e($student->date_of_birth ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Gender</th>
          <td><?php echo e($student->gender ?? '—'); ?></td>
          <th>Contact</th>
          <td><?php echo e($student->student_contact ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Address</th>
          <td colspan="3"><?php echo e($student->address ?? '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Academic Information</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">School</th>
          <td style="width:30%"><?php echo e($student->school_name ?? '—'); ?></td>
          <th style="width:20%">Department</th>
          <td style="width:30%"><?php echo e($student->department ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Course</th>
          <td><?php echo e($student->course ?? '—'); ?></td>
          <th>Year Level</th>
          <td><?php echo e($student->year_level ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Semester</th>
          <td><?php echo e($student->semester ?? '—'); ?></td>
          <th>Section</th>
          <td><?php echo e($student->section ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Student Type</th>
          <td><?php echo e($student->student_type ?? '—'); ?></td>
          <th>Academic Year</th>
          <td><?php echo e($student->academic_year ?? '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Attendance Summary</h3>
    <div class="panel">
      <div style="margin-bottom:6px;">
        <span class="chip">Total Days Attended: <strong><?php echo e(($stats['present'] ?? 0) + ($stats['late'] ?? 0)); ?></strong></span>
        <span class="chip">Total Days Late: <strong><?php echo e($stats['late'] ?? 0); ?></strong></span>
        <span class="chip">Total Days Excused: <strong><?php echo e($stats['excused'] ?? 0); ?></strong></span>
        <span class="chip">Total Days Absent: <strong><?php echo e($stats['absent'] ?? 0); ?></strong></span>
        <span class="chip">Attendance Rate: <strong><?php echo e(number_format($stats['attendanceRate'] ?? 0, 1)); ?>%</strong></span>
      </div>
      <div style="margin:8px 0;">
        <div style="display:flex; justify-content:space-between; font-weight:bold;">
          <div>OJT Progress</div>
          <div><?php echo e($stats['required'] ?? 0); ?> / <?php echo e($stats['completed'] ?? 0); ?> hours (<?php echo e($stats['progressPct'] ?? 0); ?>%)</div>
        </div>
        <div class="progress"><div style="width: <?php echo e(min(100, $stats['progressPct'] ?? 0)); ?>%"></div></div>
        <div style="margin-top:4px; font-size:11px; color:var(--muted);">Remaining hours: <?php echo e($stats['remaining'] ?? 0); ?></div>
      </div>
      <?php
        $alerts = [];
        if (($stats['attendanceRate'] ?? 0) < 75) { $alerts[] = '🔴 Attendance rate below threshold'; }
        if ($ojt && !empty($ojt->ojt_end_date) && \Carbon\Carbon::parse($ojt->ojt_end_date)->diffInDays(now(), false) >= -7) { $alerts[] = '📅 OJT end date is approaching'; }
      ?>
      <?php if(!empty($alerts)): ?>
        <ul style="margin-top:6px; padding-left:18px;">
          <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($a); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>

  <div class="section">
    <h3>OJT Information</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Assigned Office</th>
          <td style="width:30%"><?php echo e($ojt->assigned_office ?? '—'); ?></td>
          <th style="width:20%">OJT Status</th>
          <td style="width:30%"><?php echo e($ojt->ojt_status_overall ?? '—'); ?></td>
        </tr>
        <tr>
          <th>OJT Dates</th>
          <td class="nowrap"><?php echo e(($ojt && $ojt->ojt_start_date) ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('Y-m-d') : '—'); ?> — <?php echo e(($ojt && $ojt->ojt_end_date) ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('Y-m-d') : '—'); ?></td>
          <th>Hours (Required / Completed)</th>
          <td class="nowrap"><?php echo e(($ojt->required_ojt_hours ?? '—')); ?> / <?php echo e(($ojt->hours_rendered ?? '—')); ?></td>
        </tr>
        <tr>
          <th>Supervisor</th>
          <td><?php echo e($ojt->supervisor_fname ?? '—'); ?></td>
          <th>Coordinator</th>
          <td><?php echo e($ojt->coordinator_fname ?? '—'); ?> <?php if($ojt && !empty($ojt->coordinator_contact_number)): ?> (<?php echo e($ojt->coordinator_contact_number); ?>) <?php endif; ?></td>
        </tr>
        <tr>
          <th>Skills</th>
          <td colspan="3"><?php echo e($ojt->skills_specialization ?? '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Attendance at <?php echo e($ojt->assigned_office ?? 'Assigned Office'); ?></h3>
    <div class="panel" style="margin-bottom: 10px; background-color: #f8f9fa; padding: 8px; border-radius: 4px; font-size: 0.9rem;">
      <strong>Note:</strong> All attendance records are for the student's assigned office at <strong><?php echo e($ojt->assigned_office ?? 'Caraga State University'); ?></strong>.
    </div>
    <table>
      <thead>
        <tr>
          <th class="nowrap">Attendance Date</th>
          <th class="nowrap">Time In</th>
          <th class="nowrap">Time Out</th>
          <th>Hours</th>
          <th>Total Hours</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="nowrap"><?php echo e(\Carbon\Carbon::parse($r->attendance_date)->format('Y-m-d')); ?></td>
            <td class="nowrap"><?php echo e($r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i:s A') : '—'); ?></td>
            <td class="nowrap"><?php echo e($r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i:s A') : '—'); ?></td>
            <td class="nowrap"><?php echo e($r->hours); ?></td>
            <td class="nowrap"><?php echo e($r->total_hours); ?></td>
            <td>
              <?php
                $st = $r->attendance_status;
                $cls = match($st){
                  'Present' => 'status status-present',
                  'Late' => 'status status-late',
                  'Excused' => 'status status-excused',
                  'Absent' => 'status status-absent',
                  default => 'status'
                };
              ?>
              <span class="<?php echo e($cls); ?>"><?php echo e($st); ?></span>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="6" style="text-align:center">No attendance data.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Remarks / Notes</h3>
    <div class="panel">
      <div><strong>Supervisor Comments:</strong> <?php echo e($ojt->remarks ?? '—'); ?></div>
      <div style="margin-top:6px;"><strong>Student Notes:</strong> ______________________________</div>
      <div style="margin-top:6px;"><strong>Special Accommodations / Explanations:</strong> ______________________________</div>
    </div>
  </div>

  <div class="section">
    <table style="width:100%; border:0;">
    </table>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\attendance\print_student.blade.php ENDPATH**/ ?>