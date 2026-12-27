<?php $__env->startSection('title', 'Dashboard Overview'); ?>
<?php $__env->startSection('heading', 'Student OJT Management System — Dashboard Overview'); ?>

<?php $__env->startSection('content'); ?>
  <div class="section">
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Student</th>
          <td style="width:30%"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?> (<?php echo e($student->student_id); ?>)</td>
          <th style="width:20%">Generated</th>
          <td style="width:30%"><?php echo e(now()->format('F d, Y | g:i A')); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Quick Stats</h3>
    <div style="display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap:8px;">
      <div class="panel">
        <div style="font-weight:bold">OJT PROGRESS</div>
        <div style="font-size:22px; margin:6px 0"><?php echo e(number_format($pct, 2)); ?>%</div>
        <div><?php echo e($completed); ?> / <?php echo e($required); ?> hrs</div>
      </div>
      <div class="panel">
        <div style="font-weight:bold">ATTENDANCE RATE</div>
        <div style="font-size:22px; margin:6px 0"><?php echo e(number_format($attendanceRate, 0)); ?>%</div>
        <div><?php echo e($present); ?> of <?php echo e(($present + $late + $excused + $absent)); ?> days</div>
      </div>
      <div class="panel">
        <div style="font-weight:bold">DAYS REMAINING</div>
        <div style="font-size:22px; margin:6px 0"><?php echo e($daysRemaining ?? '—'); ?></div>
        <div>Until <?php echo e($ojt?->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->toFormattedDateString() : '—'); ?></div>
      </div>
      <div class="panel">
        <div style="font-weight:bold">CURRENT STATUS</div>
        <div style="font-size:22px; margin:6px 0"><?php echo e($ojt->ojt_status_overall ?? '—'); ?></div>
        <div><?php echo e(($ojt?->ojt_status_overall==='Ongoing') ? '🟢 Active' : ''); ?></div>
      </div>
    </div>
  </div>

  <div class="section">
    <h3>OJT Hours Completion</h3>
    <div class="panel">
      <div class="progress"><div style="width: <?php echo e(min(100, $pct)); ?>%"></div></div>
      <div style="margin-top:6px; font-weight:bold"><?php echo e($completed); ?> / <?php echo e($required); ?> hours (<?php echo e(number_format($pct, 2)); ?>%)</div>
      <div style="margin-top:4px; font-size:12px; color:#555;">Completed: <?php echo e($completed); ?> | Remaining: <?php echo e($remaining); ?> | On Track: <?php echo e(($remaining>0 && ($needPerDay > $requiredAvg)) ? '⚠️ Behind Schedule' : '✅ On Track'); ?></div>
    </div>
    <div class="panel" style="margin-top:8px;">
      <div>OJT Period: <?php echo e($ojt?->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->toFormattedDateString() : '—'); ?> - <?php echo e($ojt?->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->toFormattedDateString() : '—'); ?> (<?php echo e($daysTotal ?? '—'); ?> days total)</div>
      <div>Days Elapsed: <?php echo e($daysElapsed ?? '—'); ?> | Days Remaining: <?php echo e($daysRemaining ?? '—'); ?></div>
      <div>Average Hours/Day: <?php echo e(number_format($requiredAvg, 1)); ?> | Required Average: <?php echo e(($daysRemaining && $daysRemaining>0) ? number_format($needPerDay,1) : 0); ?> hours/day to complete on time</div>
    </div>
  </div>

  <div class="section">
    <h3>Attendance Summary</h3>
    <div class="panel">
      <div>Total Attendance Days: <?php echo e($present + $late + $excused + $absent); ?></div>
      <div>Present: <?php echo e($present); ?> (<?php echo e($present + $late + $excused + $absent > 0 ? number_format($present/($present+$late+$excused+$absent)*100,0) : 0); ?>%) 🟢</div>
      <div>Excused: <?php echo e($excused); ?> (<?php echo e($present + $late + $excused + $absent > 0 ? number_format($excused/($present+$late+$excused+$absent)*100,0) : 0); ?>%) 🟡</div>
      <div>Absent: <?php echo e($absent); ?> (<?php echo e($present + $late + $excused + $absent > 0 ? number_format($absent/($present+$late+$excused+$absent)*100,0) : 0); ?>%) 🔴</div>
      <div style="margin-top:6px;">Attendance Rate: <?php echo e(number_format($attendanceRate,0)); ?>% (Present only) | Compliance Rate: <?php echo e(number_format($complianceRate,0)); ?>% (Present + Excused)</div>
    </div>
  </div>

  <div class="section">
    <h3>Recent Attendance (Last 7 Days)</h3>
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Time In</th>
          <th>Time Out</th>
          <th>Status</th>
          <th>Office</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="nowrap"><?php echo e(\Carbon\Carbon::parse($r->attendance_date)->format('M d, Y')); ?></td>
            <td class="nowrap"><?php echo e($r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i:s A') : '—'); ?></td>
            <td class="nowrap"><?php echo e($r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i:s A') : '—'); ?></td>
            <td><?php echo e($r->attendance_status); ?></td>
            <td><?php echo e($r->attendance_office); ?></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="5" style="text-align:center">No recent attendance.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>OJT Assignment Details</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Primary Office</th>
          <td style="width:30%"><?php echo e($ojt->assigned_office ?? '—'); ?></td>
          <th style="width:20%">Supervisor</th>
          <td style="width:30%"><?php echo e($ojt->supervisor_fname ?? '—'); ?></td>
        </tr>
        <tr>
          <th>Coordinator</th>
          <td><?php echo e($ojt->coordinator_fname ?? '—'); ?> <?php if(!empty($ojt?->coordinator_contact_number)): ?> (<?php echo e($ojt->coordinator_contact_number); ?>) <?php endif; ?></td>
          <th>Specialization</th>
          <td><?php echo e($ojt->skills_specialization ?? '—'); ?></td>
        </tr>
        <tr>
          <th>OJT Status</th>
          <td colspan="3"><?php echo e($ojt->ojt_status_overall ?? '—'); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Weekly Performance (Hours)</h3>
    <table>
      <thead>
        <tr>
          <th>Week</th>
          <th>Hours</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=0; ?>
        <?php $__empty_1 = true; $__currentLoopData = $weeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wk=>$h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php $i++; ?>
          <tr>
            <td><?php echo e($wk); ?></td>
            <td><?php echo e($h); ?></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="2" style="text-align:center">No weekly data.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Office Rotation Summary</h3>
    <div class="panel">
      <?php if(empty($offices)): ?>
        <div>No office data.</div>
      <?php else: ?>
        <ul style="margin:0; padding-left:18px; columns:2; -webkit-columns:2; -moz-columns:2;">
          <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name=>$count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($name); ?> (<?php echo e($count); ?>)</li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>

  <div class="section">
    <h3>Alerts & Notifications</h3>
    <div class="panel">
      <?php if(empty($alerts)): ?>
        <div>No alerts at this time.</div>
      <?php else: ?>
        <ul style="margin:0; padding-left:18px;">
          <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($a); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>

  <div class="section">
    <h3>Action Buttons</h3>
    <div class="panel" style="display:flex; gap:8px; flex-wrap:wrap;">
      <a class="btn" href="<?php echo e(route('reports.ojt', $student->per_id)); ?>" target="_blank">📊 Full Report</a>
      <a class="btn" href="<?php echo e(route('students.attendance.student', $student->per_id)); ?>" target="_blank">📅 View DTR</a>
      <button class="btn" onclick="window.print()">🖨️ Print</button>
      <a class="btn" href="mailto:?subject=Dashboard Overview&body=<?php echo e(urlencode(request()->fullUrl())); ?>">📧 Email Report</a>
    </div>
  </div>

  <div class="section">
    <h3>Monthly Calendar (<?php echo e($monthStart->format('F Y')); ?>)</h3>
    <div class="panel">
      <?php
        $start = $monthStart->copy()->startOfWeek();
        $end = $monthStart->copy()->endOfMonth()->endOfWeek();
      ?>
      <table>
        <thead>
          <tr>
            <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
          </tr>
        </thead>
        <tbody>
          <?php for($d=$start->copy(); $d<=$end; $d->addDay()): ?>
            <?php if($d->dayOfWeek === 0): ?>
              <tr>
            <?php endif; ?>
            <?php $key = $d->toDateString(); $st = $monthMap[$key] ?? ''; ?>
            <td class="nowrap" style="height:28px; vertical-align:top; <?php echo e($d->month !== $monthStart->month ? 'color:#aaa' : ''); ?>">
              <?php echo e($d->day); ?>

              <?php if($st==='Present'): ?> 🟢 <?php elseif($st==='Excused' || $st==='Late'): ?> 🟡 <?php elseif($st==='Absent'): ?> 🔴 <?php endif; ?>
            </td>
            <?php if($d->dayOfWeek === 6): ?>
              </tr>
            <?php endif; ?>
          <?php endfor; ?>
        </tbody>
      </table>
      <div style="margin-top:6px; font-size:12px; color:#555;">🟢 Present | 🟡 Excused/Late | 🔴 Absent</div>
    </div>
  </div>

  <div class="section">
    <h3>Summary Footer</h3>
    <div class="panel">
      <div>Last Updated: <?php echo e(now()->format('F d, Y \a\t g:i A')); ?></div>
      <div>Next Review Date: <?php echo e(now()->copy()->startOfMonth()->addMonth()->subDay()->format('F d, Y')); ?></div>
      <div style="margin-top:6px;">Student Signature: ________________  Date: __________</div>
    </div>
  </div>

  <div class="section">
    <h3>Generate Detailed Reports</h3>
    <div class="panel" style="display:flex; gap:8px; flex-wrap:wrap;">
      <a class="btn" href="<?php echo e(route('reports.ojt', $student->per_id)); ?>" target="_blank">OJT Details</a>
      <a class="btn" href="<?php echo e(route('students.attendance.student', $student->per_id)); ?>" target="_blank">Full DTR</a>
      <a class="btn" href="#" target="_blank">Monthly Report</a>
      <a class="btn" href="#" target="_blank">Certificate</a>
      <a class="btn" href="#" target="_blank">Performance Analysis</a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\reports\overview.blade.php ENDPATH**/ ?>