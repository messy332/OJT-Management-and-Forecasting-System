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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 <?php echo e(__('Student Report')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Progress Report for <?php echo e($ojt->schoolInformation->personalInformation->fname ?? 'Student'); ?> 
                                <?php echo e($ojt->schoolInformation->personalInformation->lname ?? ''); ?>

                            </h3>
                            <p class="text-sm text-gray-600">Student ID: <?php echo e($ojt->student_id); ?></p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="<?php echo e(route('supervisor.reports')); ?>" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                                ← Back to Reports
                            </a>
                            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                🖨️ Print Report
                            </button>
                        </div>
                    </div>

                    <!-- Report Content -->
                    <div class="space-y-8">
                        <!-- Student Summary -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Student Summary</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <h5 class="font-medium text-gray-700 mb-2">Personal Information</h5>
                                    <div class="space-y-1 text-sm">
                                        <p><span class="font-medium">Name:</span> <?php echo e($ojt->schoolInformation->personalInformation->fname ?? 'N/A'); ?> <?php echo e($ojt->schoolInformation->personalInformation->lname ?? ''); ?></p>
                                        <p><span class="font-medium">Email:</span> <?php echo e($ojt->schoolInformation->personalInformation->email ?? 'N/A'); ?></p>
                                        <p><span class="font-medium">Contact:</span> <?php echo e($ojt->schoolInformation->personalInformation->contact_number ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-medium text-gray-700 mb-2">Academic Information</h5>
                                    <div class="space-y-1 text-sm">
                                        <p><span class="font-medium">School:</span> <?php echo e($ojt->schoolInformation->school_name ?? 'N/A'); ?></p>
                                        <p><span class="font-medium">Course:</span> <?php echo e($ojt->schoolInformation->course ?? 'N/A'); ?></p>
                                        <p><span class="font-medium">Year Level:</span> <?php echo e($ojt->schoolInformation->year_level ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-medium text-gray-700 mb-2">OJT Information</h5>
                                    <div class="space-y-1 text-sm">
                                        <p><span class="font-medium">Office:</span> <?php echo e($ojt->assigned_office); ?></p>
                                        <p><span class="font-medium">Status:</span> 
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                                <?php if($ojt->ojt_status == 'Completed'): ?> bg-green-100 text-green-800
                                                <?php elseif($ojt->ojt_status == 'Ongoing'): ?> bg-blue-100 text-blue-800
                                                <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                                <?php echo e($ojt->ojt_status); ?>

                                            </span>
                                        </p>
                                        <p><span class="font-medium">Duration:</span> 
                                            <?php echo e($ojt->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('M d, Y') : 'N/A'); ?> - 
                                            <?php echo e($ojt->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('M d, Y') : 'N/A'); ?>

                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Overview -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Progress Overview</h4>
                            <?php
                                $progress = $ojt->required_ojt_hours > 0 ? ($ojt->hours_rendered / $ojt->required_ojt_hours) * 100 : 0;
                                $remainingHours = max(0, $ojt->required_ojt_hours - $ojt->hours_rendered);
                            ?>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600"><?php echo e($ojt->required_ojt_hours); ?></div>
                                    <div class="text-sm text-gray-500">Required Hours</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-green-600"><?php echo e($ojt->hours_rendered); ?></div>
                                    <div class="text-sm text-gray-500">Hours Completed</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-orange-600"><?php echo e($remainingHours); ?></div>
                                    <div class="text-sm text-gray-500">Hours Remaining</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-purple-600"><?php echo e(number_format($progress, 1)); ?>%</div>
                                    <div class="text-sm text-gray-500">Completion Rate</div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="flex justify-between text-sm text-gray-700 mb-1">
                                    <span>Overall Progress</span>
                                    <span><?php echo e(number_format($progress, 1)); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: <?php echo e(min($progress, 100)); ?>%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Attendance Summary -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Attendance Summary</h4>
                            <?php if($ojt->attendance && $ojt->attendance->count() > 0): ?>
                                <?php
                                    $totalDays = $ojt->attendance->count();
                                    $presentDays = $ojt->attendance->where('ojt_status', 'Present')->count();
                                    $lateDays = $ojt->attendance->where('ojt_status', 'Late')->count();
                                    $absentDays = $ojt->attendance->where('ojt_status', 'Absent')->count();
                                    $attendanceRate = $totalDays > 0 ? (($presentDays + $lateDays) / $totalDays) * 100 : 0;
                                ?>
                                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-600"><?php echo e($totalDays); ?></div>
                                        <div class="text-sm text-gray-500">Total Days</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-green-600"><?php echo e($presentDays); ?></div>
                                        <div class="text-sm text-gray-500">Present</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-yellow-600"><?php echo e($lateDays); ?></div>
                                        <div class="text-sm text-gray-500">Late</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-red-600"><?php echo e($absentDays); ?></div>
                                        <div class="text-sm text-gray-500">Absent</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-blue-600"><?php echo e(number_format($attendanceRate, 1)); ?>%</div>
                                        <div class="text-sm text-gray-500">Attendance Rate</div>
                                    </div>
                                </div>

                                <!-- Recent Attendance -->
                                <h5 class="font-medium text-gray-700 mb-3">Recent Attendance (Last 10 days)</h5>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Time In</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Time Out</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hours</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <?php $__currentLoopData = $ojt->attendance->sortByDesc('date')->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td class="px-4 py-2 text-sm text-gray-900"><?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?></td>
                                                <td class="px-4 py-2 text-sm text-gray-900"><?php echo e($record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('H:i') : 'N/A'); ?></td>
                                                <td class="px-4 py-2 text-sm text-gray-900"><?php echo e($record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('H:i') : 'N/A'); ?></td>
                                                <td class="px-4 py-2">
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                        <?php if($record->ojt_status == 'Present'): ?> bg-green-100 text-green-800
                                                        <?php elseif($record->ojt_status == 'Late'): ?> bg-yellow-100 text-yellow-800
                                                        <?php elseif($record->ojt_status == 'Absent'): ?> bg-red-100 text-red-800
                                                        <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                                        <?php echo e($record->ojt_status ?? 'Unknown'); ?>

                                                    </span>
                                                </td>
                                                <td class="px-4 py-2 text-sm text-gray-900">
                                                    <?php if($record->time_in && $record->time_out): ?>
                                                        <?php
                                                            $timeIn = \Carbon\Carbon::parse($record->time_in);
                                                            $timeOut = \Carbon\Carbon::parse($record->time_out);
                                                            $hours = $timeOut->diffInHours($timeIn);
                                                        ?>
                                                        <?php echo e($hours); ?>h
                                                    <?php else: ?>
                                                        N/A
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-500">
                                    <p>No attendance records found for this student.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Supervisor Notes -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Supervisor Notes</h4>
                            <?php if($ojt->remarks): ?>
                                <div class="bg-white rounded-lg p-4 border">
                                    <p class="text-gray-700"><?php echo e($ojt->remarks); ?></p>
                                </div>
                            <?php else: ?>
                                <div class="bg-white rounded-lg p-4 border border-dashed border-gray-300">
                                    <p class="text-gray-500 italic">No supervisor notes available. You can add notes by editing the student's OJT information.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Report Footer -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <div class="flex justify-between items-center text-sm text-gray-500">
                            <div>
                                <p>Report generated on <?php echo e(now()->format('F d, Y \a\t H:i:s')); ?></p>
                                <p>Supervisor: <?php echo e(Auth::user()->name); ?></p>
                            </div>
                            <div class="text-right">
                                <p>NGIPA - NextGen Internship Progress and Assessment System</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12px; }
            .bg-gray-50 { background-color: #f9f9f9 !important; }
        }
    </style>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\supervisor\report_detail.blade.php ENDPATH**/ ?>