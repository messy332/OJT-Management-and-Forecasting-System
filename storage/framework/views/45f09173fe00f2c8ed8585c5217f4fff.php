<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                👩‍🎓 Student Details
            </h2>
            <a href="<?php echo e(route('students.personal.index')); ?>" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Back to Students
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Student Profile Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mr-6">
                            <span class="text-2xl text-gray-600"><?php echo e(substr($student->fname, 0, 1)); ?><?php echo e(substr($student->lname, 0, 1)); ?></span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></h3>
                            <p class="text-gray-600"><?php echo e($student->student_id); ?></p>
                            <div class="flex items-center mt-2">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    <?php if($student->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                    <?php elseif($student->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
                                    <?php elseif($student->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                                    <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                    <?php echo e($student->ojt_status ?? 'No OJT'); ?>

                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="flex space-x-3 mb-6">
                        <a href="<?php echo e(route('hte.students.attendance', $student->per_id)); ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            View Attendance
                        </a>
                        <a href="<?php echo e(route('hte.students.reports', $student->per_id)); ?>" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            View Reports
                        </a>
                        <a href="<?php echo e(route('students.edit', $student->per_id)); ?>" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Student
                        </a>
                    </div>
                </div>
            </div>

            <!-- Student Information Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Personal Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Full Name</label>
                                <p class="text-gray-900"><?php echo e($student->fname); ?> <?php echo e($student->mname ?? ''); ?> <?php echo e($student->lname); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Student ID</label>
                                <p class="text-gray-900"><?php echo e($student->student_id); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Email</label>
                                <p class="text-gray-900"><?php echo e($student->email ?? 'Not provided'); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Phone</label>
                                <p class="text-gray-900"><?php echo e($student->phone ?? 'Not provided'); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Address</label>
                                <p class="text-gray-900"><?php echo e($student->address ?? 'Not provided'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- School Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">School Information</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">School</label>
                                <p class="text-gray-900"><?php echo e($student->school_name ?? 'Not provided'); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Department</label>
                                <p class="text-gray-900"><?php echo e($student->department ?? 'Not provided'); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Course</label>
                                <p class="text-gray-900"><?php echo e($student->course ?? 'Not provided'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- OJT Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">OJT Information</h4>
                        <?php if($student->ojt_status): ?>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Status</label>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        <?php if($student->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                        <?php elseif($student->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($student->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($student->ojt_status); ?>

                                    </span>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Supervisor</label>
                                    <p class="text-gray-900"><?php echo e($student->supervisor_name ?? 'Not assigned'); ?></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600">Assigned Office</label>
                                    <p class="text-gray-900"><?php echo e($student->assigned_office ?? 'Not assigned'); ?></p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-lg font-medium">No OJT Information</p>
                                <p class="text-sm text-gray-400 mt-1">This student has not been assigned to an OJT program yet</p>
                                <?php if($student->ojt_id): ?>
                                    <a href="<?php echo e(route('students.ojt.create', $student->per_id)); ?>" class="mt-3 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-600 bg-indigo-100 hover:bg-indigo-200">
                                        Add OJT Information
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Student ID</label>
                                <p class="text-gray-900">#<?php echo e($student->per_id); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Created</label>
                                <p class="text-gray-900"><?php echo e($student->created_at ? \Carbon\Carbon::parse($student->created_at)->format('M d, Y H:i A') : 'N/A'); ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Last Updated</label>
                                <p class="text-gray-900"><?php echo e($student->updated_at ? \Carbon\Carbon::parse($student->updated_at)->format('M d, Y H:i A') : 'N/A'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/hte/student_view.blade.php ENDPATH**/ ?>