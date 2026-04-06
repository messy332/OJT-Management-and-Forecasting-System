<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Success/Error Messages -->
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

        <div class="mb-6">
            <form method="GET" action="<?php echo e(route('supervisor.attendance')); ?>" id="filterForm" class="flex flex-col gap-4 2xl:flex-row 2xl:items-center 2xl:justify-between">
                <div class="flex items-center gap-3 xl:gap-4">
                    <div class="flex h-11 w-11 items-center justify-center">
                        <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold leading-tight text-gray-900 xl:text-2xl">OJT Student Attendance</h2>
                    </div>
                    <button type="button" onclick="openAddAttendanceModal()"
                            class="inline-flex items-center px-4 py-2.5 text-base font-medium bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 whitespace-nowrap">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add Attendance
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4 2xl:min-w-[820px]">
                    <div>
                        <label for="office" class="sr-only">Office</label>
                        <select id="office"
                                name="office"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full min-w-0 px-4 py-2.5 text-sm xl:text-base border border-gray-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Offices</option>
                            <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>>
                                    <?php echo e($office); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="sr-only">Attendance Status</label>
                        <select id="status"
                                name="status"
                                onchange="document.getElementById('filterForm').submit()"
                                class="w-full min-w-0 px-4 py-2.5 text-sm xl:text-base border border-gray-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Attendance Status</option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>>
                                    <?php echo e($status); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="approval" class="sr-only">Approval Status</label>
                        <select id="approval"
                               name="approval"
                               onchange="document.getElementById('filterForm').submit()"
                               class="w-full min-w-0 px-4 py-2.5 text-sm xl:text-base border border-gray-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Approval Status</option>
                            <?php $__currentLoopData = $approvalOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php echo e(request('approval') == $value ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="period" class="sr-only">Period</label>
                        <select id="period"
                               name="period"
                               onchange="document.getElementById('filterForm').submit()"
                               class="w-full min-w-0 px-4 py-2.5 text-sm xl:text-base border border-gray-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Periods</option>
                            <?php $__currentLoopData = $periodOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php echo e(request('period') == $value ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <a href="<?php echo e(route('supervisor.attendance')); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-600 font-medium">Total Students</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['total_records'])); ?></p>
                    </div>
                </div>
            </a>
            <a href="<?php echo e(route('supervisor.attendance', ['status' => 'Present'])); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-green-600 font-medium">Present</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['present'])); ?></p>
                    </div>
                </div>
            </a>
            <a href="<?php echo e(route('supervisor.attendance', ['status' => 'Late'])); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-yellow-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-600 font-medium">Late</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['late'])); ?></p>
                    </div>
                </div>
            </a>
            <a href="<?php echo e(route('supervisor.attendance', ['status' => 'Absent'])); ?>" class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-red-500 hover:shadow-md transition-shadow cursor-pointer">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-red-600 font-medium">Absent</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e(number_format($attendanceStats['absent'])); ?></p>
                    </div>
                </div>
            </a>
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-purple-500">
                <div class="flex items-start">
                    <svg class="w-10 h-10 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-purple-600 font-medium">Attendance Rate</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($attendanceStats['attendance_rate']); ?>%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Records Table -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time In</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time Out</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $attendanceRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-blue-600 font-semibold text-sm"><?php echo e(substr($record->fname, 0, 1)); ?></span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900"><?php echo e($record->fname); ?> <?php echo e($record->lname); ?></div>
                                            <div class="text-sm text-gray-500"><?php echo e($record->student_number); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo e($record->assigned_office ?? 'N/A'); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?>

                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="text-xs">
                                        <?php if($record->am_time_in): ?>
                                            <div><span class="font-medium">AM:</span> <?php echo e(\Carbon\Carbon::parse($record->am_time_in)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if($record->pm_time_in): ?>
                                            <div><span class="font-medium">PM:</span> <?php echo e(\Carbon\Carbon::parse($record->pm_time_in)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if(!$record->am_time_in && !$record->pm_time_in): ?>
                                            <div class="text-gray-400">-</div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="text-xs">
                                        <?php if($record->am_time_out): ?>
                                            <div><span class="font-medium">AM:</span> <?php echo e(\Carbon\Carbon::parse($record->am_time_out)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if($record->pm_time_out): ?>
                                            <div><span class="font-medium">PM:</span> <?php echo e(\Carbon\Carbon::parse($record->pm_time_out)->format('h:i A')); ?></div>
                                        <?php endif; ?>
                                        <?php if(!$record->am_time_out && !$record->pm_time_out): ?>
                                            <div class="text-gray-400">-</div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo e($record->total_hours ?? '0'); ?>h
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        <?php if($record->daily_status == 'Present'): ?> bg-green-100 text-green-800
                                        <?php elseif($record->daily_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                        <?php elseif($record->daily_status == 'Absent'): ?> bg-red-100 text-red-800
                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                        <?php echo e($record->daily_status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center gap-2">
                                        <a href="<?php echo e(route('supervisor.attendance.student', $record->ojt_id)); ?>" 
                                           class="text-gray-600 hover:text-gray-800" 
                                           title="View Student Attendance">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </a>
                                        <?php if(!$record->supervisor_approved): ?>
                                        <form action="<?php echo e(route('supervisor.attendance.approve', $record->dtr_id)); ?>" 
                                              method="POST" 
                                              class="inline"
                                              onsubmit="return confirm('Approve this attendance record?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" 
                                                    class="text-green-600 hover:text-green-800" 
                                                    title="Approve">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <span class="text-green-600" title="Approved">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                        <?php endif; ?>
                                        <form action="<?php echo e(route('supervisor.attendance.student.delete.all', $record->student_id)); ?>" 
                                              method="POST" 
                                              class="inline"
                                              onsubmit="return confirm('Delete all attendance records for this student?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-800" 
                                                    title="Delete All Attendance Records">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 100 2h12a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zm-3 6a1 1 0 011 1v7a1 1 0 102 0V9a1 1 0 112 0v7a1 1 0 102 0V9a1 1 0 112 0v7a3 3 0 01-3 3H9a3 3 0 01-3-3V9a1 1 0 011-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-lg font-medium">No student attendance found</p>
                                        <p class="text-sm">Try adjusting your filters or add new attendance records.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($attendanceRecords->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <?php echo e($attendanceRecords->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Attendance Modal -->
<div id="addAttendanceModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-lg bg-white">
        <div class="mt-3">
            <!-- Modal Header -->
            <h3 class="text-xl font-semibold text-gray-900 mb-6">Add Attendance Record</h3>
            
            <!-- Form -->
            <form action="<?php echo e(route('supervisor.attendance.manual.store')); ?>" method="POST" id="addAttendanceForm">
                <?php echo csrf_field(); ?>
                
                <!-- Select Student -->
                <div class="mb-4">
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Select Student</label>
                    <select id="student_id" 
                            name="student_id" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Select Student --</option>
                        <?php $__currentLoopData = $allStudents ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($student->student_id); ?>"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?> (<?php echo e($student->student_number); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Date -->
                <div class="mb-4">
                    <label for="attendance_date" class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" 
                           id="attendance_date" 
                           name="attendance_date" 
                           required
                           value="<?php echo e(date('Y-m-d')); ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- AM Time In & Out -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="am_time_in" class="block text-sm font-medium text-gray-700 mb-2">AM Time In</label>
                        <input type="time" 
                               id="am_time_in" 
                               name="am_time_in"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="am_time_out" class="block text-sm font-medium text-gray-700 mb-2">AM Time Out</label>
                        <input type="time" 
                               id="am_time_out" 
                               name="am_time_out"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- PM Time In & Out -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="pm_time_in" class="block text-sm font-medium text-gray-700 mb-2">PM Time In</label>
                        <input type="time" 
                               id="pm_time_in" 
                               name="pm_time_in"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="pm_time_out" class="block text-sm font-medium text-gray-700 mb-2">PM Time Out</label>
                        <input type="time" 
                               id="pm_time_out" 
                               name="pm_time_out"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="daily_status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="daily_status" 
                            name="daily_status" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="Present">Present</option>
                        <option value="Late">Late</option>
                        <option value="Absent">Absent</option>
                        <option value="Excused">Excused</option>
                    </select>
                </div>

                <!-- Remarks -->
                <div class="mb-6">
                    <label for="remarks" class="block text-sm font-medium text-gray-700 mb-2">Remarks (Optional)</label>
                    <textarea id="remarks" 
                              name="remarks" 
                              rows="4"
                              placeholder="Add any notes or remarks..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3">
                    <button type="button" 
                            onclick="closeAddAttendanceModal()"
                            class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Add Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddAttendanceModal() {
    document.getElementById('addAttendanceModal').classList.remove('hidden');
}

function closeAddAttendanceModal() {
    document.getElementById('addAttendanceModal').classList.add('hidden');
    document.getElementById('addAttendanceForm').reset();
}

// Close modal when clicking outside
document.getElementById('addAttendanceModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddAttendanceModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddAttendanceModal();
    }
});

// Handle form submission
document.getElementById('addAttendanceForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;
    
    // Disable submit button
    submitButton.disabled = true;
    submitButton.textContent = 'Adding...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            alert(data.message || 'Attendance added successfully!');
            // Reload page to show new record
            window.location.reload();
        } else {
            // Show error message
            alert(data.message || 'Failed to add attendance.');
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while adding attendance.');
        submitButton.disabled = false;
        submitButton.textContent = originalText;
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/supervisor/attendance/index.blade.php ENDPATH**/ ?>