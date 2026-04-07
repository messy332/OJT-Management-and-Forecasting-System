<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-100 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Student Profile</h1>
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

        <!-- Student Identity Banner -->
        <div class="bg-white border border-black px-6 py-5 mb-6 flex items-center gap-5">
            <div class="w-14 h-14 bg-gray-100 border border-gray-200 rounded-full flex items-center justify-center text-gray-600 text-xl font-bold shrink-0">
                <?php echo e(strtoupper(substr($student->fname ?? 'S', 0, 1))); ?>

            </div>
            <div>
                <p class="text-lg font-bold text-gray-900"><?php echo e($student->fname ?? ''); ?> <?php echo e($student->lname ?? ''); ?></p>
                <p class="text-gray-500 text-sm"><?php echo e($student->student_id ?? 'N/A'); ?></p>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="bg-white border border-black mb-6 overflow-hidden">
            <div class="px-5 py-3 border-b border-black flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                </svg>
                <h3 class="text-gray-700 font-semibold text-sm">Personal Information</h3>
            </div>
            <table class="w-full text-sm border-collapse bg-white">
                <tbody>
                    <tr>
                        <td class="px-5 py-3 w-1/3 text-gray-500 font-medium border border-black">Date of Birth</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Age</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->age ?? 'N/A'); ?> years</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Gender</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->gender ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Email</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->email ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Contact Number</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->contact_number ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Address</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->address ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Emergency Contact</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->person_contact ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Emergency Number</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($student->person_contact_number ?? 'N/A'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Academic Information -->
        <div class="bg-white border border-black mb-6 overflow-hidden">
            <div class="px-5 py-3 border-b border-black flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                </svg>
                <h3 class="text-gray-700 font-semibold text-sm">Academic Information</h3>
            </div>
            <?php if($school): ?>
            <table class="w-full text-sm border-collapse bg-white">
                <tbody>
                    <tr>
                        <td class="px-5 py-3 w-1/3 text-gray-500 font-medium border border-black">School</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->school_name ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Department</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->department ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Course</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->course ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Year Level</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->year_level ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Semester</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->semester ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Section</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->section ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Student Type</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->student_type ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Academic Year</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($school->academic_year ?? 'N/A'); ?></td>
                    </tr>
                </tbody>
            </table>
            <?php else: ?>
            <div class="px-5 py-8 text-center text-gray-500 text-sm">No academic information available.</div>
            <?php endif; ?>
        </div>

        <!-- OJT Information -->
        <div class="bg-white border border-black overflow-hidden">
            <div class="px-5 py-3 border-b border-black flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                </svg>
                <h3 class="text-gray-700 font-semibold text-sm">OJT Information</h3>
            </div>
            <?php if($ojt): ?>
            <table class="w-full text-sm border-collapse bg-white">
                <tbody>
                    <tr>
                        <td class="px-5 py-3 w-1/3 text-gray-500 font-medium border border-black">Assigned Office</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($ojt->assigned_office ?? 'Not Assigned'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Status</td>
                        <td class="px-5 py-3 border border-black">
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
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Training Hours</td>
                        <td class="px-5 py-3 text-gray-900 border border-black">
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
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Start Date</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($ojt->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('Y-m-d') : 'Not Set'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">End Date</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($ojt->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('Y-m-d') : 'Not Set'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Supervisor</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($ojt->supervisor_fname ?? 'Not Assigned'); ?></td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Coordinator</td>
                        <td class="px-5 py-3 text-gray-900 border border-black">
                            <?php echo e($ojt->coordinator_fname ?? 'Not Assigned'); ?>

                            <?php if($ojt->coordinator_contact_number): ?>
                                <span class="text-gray-400 text-xs ml-1">(<?php echo e($ojt->coordinator_contact_number); ?>)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">HTE Admin</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($ojt->hte_admin_fname ?? 'Not Assigned'); ?></td>
                    </tr>
                    <?php if($ojt->skills_specialization): ?>
                    <tr>
                        <td class="px-5 py-3 text-gray-500 font-medium border border-black">Skills</td>
                        <td class="px-5 py-3 text-gray-900 border border-black"><?php echo e($ojt->skills_specialization); ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="px-5 py-10 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-14 h-14 mx-auto text-yellow-400 mb-3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <p class="text-gray-700 font-semibold mb-1">OJT Setup Pending</p>
                <p class="text-gray-500 text-sm mb-4">Your OJT information has not been set up yet. Contact your coordinator to get started.</p>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 max-w-lg mx-auto text-left text-sm text-blue-800 space-y-1">
                    <p>1. Your coordinator needs to assign you to an HTE.</p>
                    <p>2. Once assigned, your office, supervisor, and schedule will appear here.</p>
                    <p>3. You can then log attendance and complete tasks.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/ojt/profile/show.blade.php ENDPATH**/ ?>