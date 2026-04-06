<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Student Profile Summary</h1>
                    <p class="mt-2 text-gray-600">Generated: <?php echo e(now()->format('Y-m-d H:i:s')); ?></p>
                </div>
                <div class="flex gap-3">
                    <a href="<?php echo e(route('ojt.profile.edit')); ?>" 
                       class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(!$student->fname || !$student->lname || !$student->email): ?>
            <div class="mb-6 bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Incomplete Profile!</strong>
                <span class="block sm:inline">Some of your information is missing. Please click "Edit Profile" to complete your profile.</span>
            </div>
        <?php endif; ?>

        <!-- Student Header Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-green-700 px-8 py-6">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center text-green-600 text-4xl font-bold shadow-lg">
                        <?php echo e(strtoupper(substr($student->fname ?? 'S', 0, 1))); ?>

                    </div>
                    <div class="text-white">
                        <h2 class="text-3xl font-bold"><?php echo e($student->fname ?? ''); ?> <?php echo e($student->lname ?? ''); ?></h2>
                        <p class="text-green-100 text-lg mt-1"><?php echo e($student->student_id ?? 'N/A'); ?></p>
                        <p class="text-green-100 text-sm mt-1">Generated: <?php echo e(now()->format('Y-m-d H:i:s')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-green-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                        </svg>
                        Personal Information
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Date of Birth</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : 'N/A'); ?></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Age / Gender</p>
                            <p class="text-base text-gray-900 mt-1"><?php echo e($student->age ?? 'N/A'); ?> years • <?php echo e($student->gender ?? 'N/A'); ?></p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Email</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($student->email ?? 'N/A'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Contact Number</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($student->contact_number ?? 'N/A'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Address</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($student->address ?? 'N/A'); ?></p>
                    </div>
                    <div class="border-t pt-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Emergency Contact</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500">Contact Person</p>
                                <p class="text-base text-gray-900"><?php echo e($student->person_contact ?? 'N/A'); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Contact Number</p>
                                <p class="text-base text-gray-900"><?php echo e($student->person_contact_number ?? 'N/A'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-green-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                        Academic Information
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <?php if($school): ?>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">School</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($school->school_name ?? 'N/A'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Department</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($school->department ?? 'N/A'); ?></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Course</p>
                            <p class="text-base text-gray-900 mt-1"><?php echo e($school->course ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Year Level</p>
                            <p class="text-base text-gray-900 mt-1"><?php echo e($school->year_level ?? 'N/A'); ?></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Semester</p>
                            <p class="text-base text-gray-900 mt-1"><?php echo e($school->semester ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Section</p>
                            <p class="text-base text-gray-900 mt-1"><?php echo e($school->section ?? 'N/A'); ?></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Student Type</p>
                            <p class="text-base text-gray-900 mt-1"><?php echo e($school->student_type ?? 'N/A'); ?></p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Academic Year</p>
                            <p class="text-base text-gray-900 mt-1"><?php echo e($school->academic_year ?? 'N/A'); ?></p>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-8">
                        <p class="text-gray-500">No academic information available</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- OJT Information (Full Width) -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mt-6 overflow-hidden">
            <div class="bg-green-600 px-6 py-4">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                    </svg>
                    OJT Information
                </h3>
            </div>
            <div class="p-6">
                <?php if($ojt): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Assigned Office</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->assigned_office ?? 'Not Assigned'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium mt-1
                            <?php if($ojt->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                            <?php elseif($ojt->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                            <?php else: ?> bg-yellow-100 text-yellow-800
                            <?php endif; ?>">
                            <?php echo e($ojt->ojt_status ?? 'Pending'); ?>

                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Training Hours</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->hours_rendered ?? 0); ?> / <?php echo e($ojt->required_ojt_hours ?? 0); ?> hours</p>
                        <?php if($ojt->required_ojt_hours > 0): ?>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo e(min(100, ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100)); ?>%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1"><?php echo e(number_format(min(100, ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100), 1)); ?>% completed</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Start Date</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('Y-m-d') : 'Not Set'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">End Date</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('Y-m-d') : 'Not Set'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Supervisor</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->supervisor_fname ?? 'Not Assigned'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Coordinator</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->coordinator_fname ?? 'Not Assigned'); ?></p>
                        <?php if($ojt->coordinator_contact_number): ?>
                        <p class="text-sm text-gray-600 mt-1">(<?php echo e($ojt->coordinator_contact_number); ?>)</p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">HTE Admin</p>
                        <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->hte_admin_fname ?? 'Not Assigned'); ?></p>
                    </div>
                </div>

                <?php if($ojt->skills_specialization): ?>
                <div class="mt-6 pt-6 border-t">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Skills</p>
                    <p class="text-base text-gray-900 mt-1"><?php echo e($ojt->skills_specialization); ?></p>
                </div>
                <?php endif; ?>
                <?php else: ?>
                <div class="text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-20 h-20 mx-auto text-yellow-400 mb-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <p class="text-gray-700 text-xl font-semibold mb-2">OJT Setup Pending</p>
                    <p class="text-gray-500 text-base mb-4">Your OJT information has not been set up yet</p>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 max-w-2xl mx-auto text-left">
                        <p class="text-blue-900 font-semibold mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            What you need to know:
                        </p>
                        <ul class="text-blue-800 text-sm space-y-2 ml-7">
                            <li class="flex items-start">
                                <span class="mr-2">1.</span>
                                <span>Your coordinator needs to assign you to an HTE (Host Training Establishment)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2">2.</span>
                                <span>Once assigned, your OJT information will appear here including your office, supervisor, and training schedule</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2">3.</span>
                                <span>You can then start logging attendance and completing tasks</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mt-6">
                        <p class="text-gray-600 text-sm">
                            <span class="font-semibold">Need help?</span> Contact your coordinator to complete your OJT setup
                        </p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    body {
        background: white !important;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/ojt/profile/show.blade.php ENDPATH**/ ?>