<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Student Evaluations</h2>
                            <p class="text-gray-600 mt-1">Evaluate and track student performance during their OJT</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <button onclick="exportEvaluations()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export
                        </button>
                    </div>
                </div>

                <?php if($students->count() > 0): ?>
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-blue-600">Total Students</p>
                                    <p class="text-2xl font-bold text-blue-900"><?php echo e($students->count()); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-green-600">Evaluated</p>
                                    <p class="text-2xl font-bold text-green-900"><?php echo e($students->filter(function($student) { return !empty($student->remarks) && str_contains($student->remarks, 'evaluations'); })->count()); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-yellow-600">Pending</p>
                                    <p class="text-2xl font-bold text-yellow-900"><?php echo e($students->filter(function($student) { return empty($student->remarks) || !str_contains($student->remarks, 'evaluations'); })->count()); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-purple-600">Active OJT</p>
                                    <p class="text-2xl font-bold text-purple-900"><?php echo e($students->where('ojt_status', 'Ongoing')->count()); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OJT Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Evaluation</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $evaluations = [];
                                    if (!empty($student->remarks)) {
                                        $remarks = json_decode($student->remarks, true);
                                        if (is_array($remarks) && isset($remarks['evaluations'])) {
                                            $evaluations = $remarks['evaluations'];
                                        }
                                    }
                                    $lastEvaluation = !empty($evaluations) ? end($evaluations) : null;
                                    $progressPct = 0;
                                    if ($student->required_ojt_hours > 0) {
                                        $progressPct = ($student->hours_rendered / $student->required_ojt_hours) * 100;
                                    }
                                ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center mr-3 shadow-sm">
                                                <span class="text-white text-sm font-semibold">
                                                    <?php echo e(substr($student->schoolInformation->personalInformation->fname ?? 'S', 0, 1)); ?><?php echo e(substr($student->schoolInformation->personalInformation->lname ?? '', 0, 1)); ?>

                                                </span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">
                                                    <?php echo e($student->schoolInformation->personalInformation->fname ?? 'Unknown'); ?> 
                                                    <?php echo e($student->schoolInformation->personalInformation->lname ?? ''); ?>

                                                </div>
                                                <div class="text-sm text-gray-500 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                    </svg>
                                                    <?php echo e($student->schoolInformation->personalInformation->student_id ?? 'N/A'); ?>

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo e($student->schoolInformation->course ?? 'N/A'); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo e($student->schoolInformation->year_level ?? ''); ?> Year</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                            <?php if($student->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                                            <?php elseif($student->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                                            <?php elseif($student->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
                                            <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
                                            <?php echo e($student->ojt_status ?? 'Unknown'); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-purple-600 h-2 rounded-full" style="width: <?php echo e(min(100, $progressPct)); ?>%"></div>
                                            </div>
                                            <span class="text-sm text-gray-600"><?php echo e(round($progressPct, 1)); ?>%</span>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            <?php echo e($student->hours_rendered ?? 0); ?>/<?php echo e($student->required_ojt_hours ?? 0); ?> hours
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($lastEvaluation): ?>
                                            <div class="text-sm text-gray-900"><?php echo e($lastEvaluation['evaluation_date'] ?? 'N/A'); ?></div>
                                            <div class="text-sm text-gray-500">Overall: <?php echo e($lastEvaluation['ratings']['overall'] ?? 'N/A'); ?>/5</div>
                                        <?php else: ?>
                                            <span class="text-sm text-gray-400">No evaluations yet</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <!-- View Action -->
                                            <a href="<?php echo e(route('supervisor.students.show', $student->ojt_id)); ?>" 
                                               class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition-colors duration-200" 
                                               title="View Student Details">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                View
                                            </a>

                                            <!-- Create/Edit Evaluation Action -->
                                            <a href="<?php echo e(route('supervisor.evaluations.create', $student->ojt_id)); ?>" 
                                               class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-700 rounded-md hover:bg-purple-200 transition-colors duration-200" 
                                               title="Create New Evaluation">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                                Evaluate
                                            </a>

                                            <!-- View Evaluations History -->
                                            <?php if(!empty($evaluations)): ?>
                                            <button onclick="viewEvaluationHistory(<?php echo e($student->ojt_id); ?>)" 
                                                    class="inline-flex items-center px-3 py-1 bg-green-100 text-green-700 rounded-md hover:bg-green-200 transition-colors duration-200" 
                                                    title="View Evaluation History">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                History
                                            </button>
                                            <?php endif; ?>

                                            <!-- Export Individual Report -->
                                            <button onclick="exportStudentEvaluation(<?php echo e($student->ojt_id); ?>)" 
                                                    class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-700 rounded-md hover:bg-yellow-200 transition-colors duration-200" 
                                                    title="Export Evaluation Report">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                Export
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Students Assigned</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">You don't have any students assigned for evaluation yet. Students will appear here once they are assigned to you for supervision.</p>
                        <div class="flex justify-center">
                            <a href="<?php echo e(route('supervisor.dashboard')); ?>" 
                               class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- CSRF Token for AJAX requests -->
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

<script>
function viewEvaluationHistory(ojtId) {
    // Implement modal or redirect to evaluation history
    alert('View evaluation history for student ID: ' + ojtId);
}

function exportStudentEvaluation(ojtId) {
    // Implement individual student evaluation export
    alert('Export evaluation report for student ID: ' + ojtId);
}

function exportEvaluations() {
    // Implement bulk evaluation export
    alert('Export all evaluations functionality will be implemented soon!');
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/evaluations.blade.php ENDPATH**/ ?>