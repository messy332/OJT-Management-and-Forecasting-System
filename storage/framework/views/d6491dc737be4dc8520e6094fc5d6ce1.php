<?php $__env->startSection('title','Student Profile Report'); ?>
<?php $__env->startSection('heading','Student Profile Summary'); ?>

<?php $__env->startSection('content'); ?>
  <div class="section">
    <h3>Personal Information</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Student ID</th>
          <td style="width:30%"><?php echo e($student->student_id); ?></td>
          <th style="width:20%">Name</th>
          <td style="width:30%"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></td>
        </tr>
        <tr>
          <th>Age</th>
          <td><?php echo e($student->age); ?></td>
          <th>DOB</th>
          <td><?php echo e($student->date_of_birth); ?></td>
        </tr>
        <tr>
          <th>Gender</th>
          <td><?php echo e($student->gender); ?></td>
          <th>Contact</th>
          <td><?php echo e($student->student_contact); ?></td>
        </tr>
        <tr>
          <th>Address</th>
          <td colspan="3"><?php echo e($student->address); ?></td>
        </tr>
        <tr>
          <th>Email</th>
          <td><?php echo e($student->email); ?></td>
          <th></th>
          <td></td>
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
          <td style="width:30%"><?php echo e($student->school_name); ?></td>
          <th style="width:20%">Department</th>
          <td style="width:30%"><?php echo e($student->department); ?></td>
        </tr>
        <tr>
          <th>Course</th>
          <td><?php echo e($student->course); ?></td>
          <th>Year Level</th>
          <td><?php echo e($student->year_level); ?></td>
        </tr>
        <tr>
          <th>Semester</th>
          <td><?php echo e($student->semester); ?></td>
          <th>Section</th>
          <td><?php echo e($student->section); ?></td>
        </tr>
        <tr>
          <th>Student Type</th>
          <td><?php echo e($student->student_type); ?></td>
          <th>Academic Year</th>
          <td><?php echo e($student->academic_year); ?></td>
        </tr>
      </tbody>
    </table>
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
          <td><?php echo e($ojt->ojt_start_date ?? '—'); ?> — <?php echo e($ojt->ojt_end_date ?? '—'); ?></td>
          <th>Hours (Req/Completed)</th>
          <td><?php echo e($ojt->required_ojt_hours ?? '—'); ?> / <?php echo e($ojt->hours_rendered ?? '—'); ?></td>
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
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reports.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/reports/profile.blade.php ENDPATH**/ ?>