<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center">
            <a href="<?php echo e(route('coordinator.students')); ?>" class="text-gray-500 hover:text-gray-700 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    <?php echo e($student->schoolInformation->personalInformation->fname); ?> <?php echo e($student->schoolInformation->personalInformation->lname); ?>

                </h1>
                <p class="mt-2 text-gray-600">Student ID: <?php echo e($student->student_id); ?></p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Student Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Full Name</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->personalInformation->fname); ?> <?php echo e($student->schoolInformation->personalInformation->lname); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Email</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->personalInformation->email); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Phone</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->personalInformation->phone ?? 'N/A'); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Gender</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->personalInformation->gender ?? 'N/A'); ?></p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-500">Address</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->personalInformation->address ?? 'N/A'); ?></p>
                    </div>
                </div>
            </div>

            <!-- School Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">School Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">School</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->school_name); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Course</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->course); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Department</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->department); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Year Level</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->schoolInformation->year_level); ?></p>
                    </div>
                </div>
            </div>

            <!-- Recent Tasks -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Tasks</h3>
                <?php if($tasks->count() > 0): ?>
                    <div class="space-y-3">
                        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-medium text-gray-900"><?php echo e($task->title); ?></h4>
                                        <p class="text-sm text-gray-600 mt-1"><?php echo e(Str::limit($task->description, 100)); ?></p>
                                        <p class="text-xs text-gray-500 mt-2">Assigned by: <?php echo e($task->assigned_by); ?></p>
                                    </div>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        <?php if($task->status == 'Completed'): ?> bg-green-100 text-green-800
                                        <?php elseif($task->status == 'In Progress'): ?> bg-blue-100 text-blue-800
                                        <?php elseif($task->status == 'Submitted'): ?> bg-purple-100 text-purple-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($task->status); ?>

                                    </span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No tasks assigned yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- OJT Status -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">OJT Status</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Status</label>
                        <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full
                            <?php if($student->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                            <?php elseif($student->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                            <?php elseif($student->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
                            <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                            <?php echo e($student->ojt_status); ?>

                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Office</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->assigned_office); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Supervisor</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->supervisor_fname); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Hours Progress</label>
                        <div class="mt-2">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span><?php echo e($student->hours_rendered); ?> / <?php echo e($student->required_ojt_hours); ?> hours</span>
                                <span><?php echo e($student->required_ojt_hours > 0 ? round(($student->hours_rendered / $student->required_ojt_hours) * 100, 1) : 0); ?>%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                <div class="bg-green-600 h-2 rounded-full" 
                                     style="width: <?php echo e($student->required_ojt_hours > 0 ? min(($student->hours_rendered / $student->required_ojt_hours) * 100, 100) : 0); ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Start Date</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->ojt_start_date ? \Carbon\Carbon::parse($student->ojt_start_date)->format('M d, Y') : 'N/A'); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">End Date</label>
                        <p class="text-sm text-gray-900"><?php echo e($student->ojt_end_date ? \Carbon\Carbon::parse($student->ojt_end_date)->format('M d, Y') : 'N/A'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Attendance Summary -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Attendance Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Records</span>
                        <span class="text-sm font-medium text-gray-900"><?php echo e($attendanceStats['total_records'] ?? 0); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Present</span>
                        <span class="text-sm font-medium text-green-600"><?php echo e($attendanceStats['present'] ?? 0); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Late</span>
                        <span class="text-sm font-medium text-yellow-600"><?php echo e($attendanceStats['late'] ?? 0); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Absent</span>
                        <span class="text-sm font-medium text-red-600"><?php echo e($attendanceStats['absent'] ?? 0); ?></span>
                    </div>
                    <div class="flex justify-between border-t pt-2">
                        <span class="text-sm font-medium text-gray-600">Attendance Rate</span>
                        <span class="text-sm font-medium text-gray-900"><?php echo e($attendanceStats['attendance_rate'] ?? 0); ?>%</span>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="<?php echo e(route('coordinator.attendance.student', $student->student_id)); ?>" 
                       class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium text-center block">
                        View Full Attendance
                    </a>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
                <div class="space-y-3">
                    <a href="<?php echo e(route('coordinator.students.edit', $student->ojt_id)); ?>" 
                       class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium text-center block">
                        Edit Student
                    </a>
                    <a href="<?php echo e(route('coordinator.attendance.student', $student->student_id)); ?>" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium text-center block">
                        View Attendance
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/coordinator/students/show.blade.php ENDPATH**/ ?>