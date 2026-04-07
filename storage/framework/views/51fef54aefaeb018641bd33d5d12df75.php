<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-100 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500 mt-1">Generated: <?php echo e(now()->format('Y-m-d H:i:s')); ?></p>
            </div>
            <a href="<?php echo e(route('ojt.profile.edit')); ?>"
               class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                </svg>
                Edit Profile
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if(!$student->fname || !$student->lname || !$student->email): ?>
            <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded" role="alert">
                <strong>Incomplete Profile!</strong> Some information is missing. Click "Edit Profile" to complete it.
            </div>
        <?php endif; ?>

        <!-- Unified Profile Table -->
        <div class="bg-white border border-black overflow-hidden">
            <table class="w-full text-sm border-collapse bg-white">
                <tbody>
                    <tr>
                        <td colspan="2" class="px-5 py-3 font-semibold text-gray-800 border border-black bg-white">Personal Information</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 w-1/3 text-gray-500 font-medium border border-black bg-white">Student Name</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e(trim(($student->fname ?? '') . ' ' . ($student->lname ?? '')) ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Student ID Number</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->student_id ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 w-1/3 text-gray-500 font-medium border border-black bg-white">Date of Birth</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Age</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->age ?? 'N/A'); ?> years</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Gender</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->gender ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Email</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->email ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Contact Number</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->contact_number ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Address</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->address ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Emergency Contact</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->person_contact ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Emergency Number</td>
                        <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($student->person_contact_number ?? 'N/A'); ?></td>
                    </tr>

                    <tr>
                        <td colspan="2" class="px-5 py-3 font-semibold text-gray-800 border border-black bg-white">Academic Information</td>
                    </tr>
                    <?php if($school): ?>
                        <tr>
                            <td class="px-5 py-3 w-1/3 text-gray-500 font-medium border border-black bg-white">School</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->school_name ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Department</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->department ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Course</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->course ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Year Level</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->year_level ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Semester</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->semester ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Section</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->section ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Student Type</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->student_type ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Academic Year</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($school->academic_year ?? 'N/A'); ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="px-5 py-3 text-gray-500 border border-black bg-white">No academic information available.</td>
                        </tr>
                    <?php endif; ?>

                    <tr>
                        <td colspan="2" class="px-5 py-3 font-semibold text-gray-800 border border-black bg-white">OJT Information</td>
                    </tr>
                    <?php if($ojt): ?>
                        <tr>
                            <td class="px-5 py-3 w-1/3 text-gray-500 font-medium border border-black bg-white">Assigned Office</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($ojt->assigned_office ?? 'Not Assigned'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Status</td>
                            <td class="px-5 py-3 border border-black bg-white">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php if($ojt->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                    <?php elseif($ojt->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                                    <?php else: ?> bg-yellow-100 text-yellow-800
                                    <?php endif; ?>">
                                    <?php echo e($ojt->ojt_status ?? 'Pending'); ?>

                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Training Hours</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white">
                                <?php echo e($ojt->hours_rendered ?? 0); ?> / <?php echo e($ojt->required_ojt_hours ?? 0); ?> hours
                                <?php if($ojt->required_ojt_hours > 0): ?>
                                <div class="w-48 bg-gray-200 rounded-full h-1.5 mt-1.5">
                                    <div class="bg-green-600 h-1.5 rounded-full" style="width: <?php echo e(min(100, ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100)); ?>%"></div>
                                </div>
                                <p class="text-xs text-gray-400 mt-1"><?php echo e(number_format(min(100, ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100), 1)); ?>% completed</p>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Start Date</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($ojt->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('Y-m-d') : 'Not Set'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">End Date</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($ojt->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('Y-m-d') : 'Not Set'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Supervisor</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($ojt->supervisor_fname ?? 'Not Assigned'); ?></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Coordinator</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white">
                                <?php echo e($ojt->coordinator_fname ?? 'Not Assigned'); ?>

                                <?php if($ojt->coordinator_contact_number): ?>
                                    <span class="text-gray-400 text-xs ml-1">(<?php echo e($ojt->coordinator_contact_number); ?>)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">HTE Admin</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($ojt->hte_admin_fname ?? 'Not Assigned'); ?></td>
                        </tr>
                        <?php if($ojt->skills_specialization): ?>
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium border border-black bg-white">Skills</td>
                            <td class="px-5 py-3 text-gray-900 border border-black bg-white"><?php echo e($ojt->skills_specialization); ?></td>
                        </tr>
                        <?php endif; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="px-5 py-3 text-gray-500 border border-black bg-white">
                                OJT setup is pending. Contact your coordinator to assign your office, supervisor, and schedule.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/ojt/profile/show.blade.php ENDPATH**/ ?>