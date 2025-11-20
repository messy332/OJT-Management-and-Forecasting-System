

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Student Evaluations (View Only)
            </h1>
            <p class="text-gray-600 mt-1">Monitor evaluations for your students</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1">Total Students</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($students->total()); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-yellow-600 uppercase tracking-wide mb-1">Pending</div>
                    <div class="text-2xl font-bold text-gray-900">
                        <?php
                            $pendingCount = 0;
                            foreach($students as $student) {
                                if($student->schoolInformation && $student->schoolInformation->ojtInfomation) {
                                    foreach($student->schoolInformation->ojtInfomation as $ojt) {
                                        if($ojt->ojt_status == 'Pending') $pendingCount++;
                                    }
                                }
                            }
                        ?>
                        <?php echo e($pendingCount); ?>

                    </div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-indigo-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wide mb-1">Ongoing</div>
                    <div class="text-2xl font-bold text-gray-900">
                        <?php
                            $ongoingCount = 0;
                            foreach($students as $student) {
                                if($student->schoolInformation && $student->schoolInformation->ojtInfomation) {
                                    foreach($student->schoolInformation->ojtInfomation as $ojt) {
                                        if($ojt->ojt_status == 'Ongoing') $ongoingCount++;
                                    }
                                }
                            }
                        ?>
                        <?php echo e($ongoingCount); ?>

                    </div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-green-600 uppercase tracking-wide mb-1">Completed</div>
                    <div class="text-2xl font-bold text-gray-900">
                        <?php
                            $completedCount = 0;
                            foreach($students as $student) {
                                if($student->schoolInformation && $student->schoolInformation->ojtInfomation) {
                                    foreach($student->schoolInformation->ojtInfomation as $ojt) {
                                        if($ojt->ojt_status == 'Completed') $completedCount++;
                                    }
                                }
                            }
                        ?>
                        <?php echo e($completedCount); ?>

                    </div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-green-600 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                Filter Students
            </h3>
        </div>
        <div class="p-6">
            <form method="GET" action="<?php echo e(route('coordinator.evaluations')); ?>" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-black hover:border-black"
                           id="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Student name, supervisor, or office...">
                </div>
                <div>
                    <label for="supervisor" class="block text-sm font-medium text-gray-700 mb-2">Supervisor</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" id="supervisor" name="supervisor">
                        <option value="">All Supervisors</option>
                        <?php $__currentLoopData = $supervisors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supervisor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($supervisor); ?>" <?php echo e(request('supervisor') == $supervisor ? 'selected' : ''); ?>>
                                <?php echo e($supervisor); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="office" class="block text-sm font-medium text-gray-700 mb-2">Office</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" id="office" name="office">
                        <option value="">All Offices</option>
                        <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>>
                                <?php echo e($office); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">OJT Status</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" id="status" name="status">
                        <option value="">All Statuses</option>
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php echo e(request('status') == $status ? 'selected' : ''); ?>>
                                <?php echo e($status); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="evaluator_type" class="block text-sm font-medium text-gray-700 mb-2">Evaluator Type</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" id="evaluator_type" name="evaluator_type">
                        <option value="">All Evaluators</option>
                        <option value="supervisor" <?php echo e(request('evaluator_type') == 'supervisor' ? 'selected' : ''); ?>>Supervisor Evaluations</option>
                        <option value="coordinator" <?php echo e(request('evaluator_type') == 'coordinator' ? 'selected' : ''); ?>>Coordinator Evaluations</option>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Filter
                    </button>
                    <a href="<?php echo e(route('coordinator.evaluations')); ?>" class="flex-1 inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Students Evaluation Table -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">Students for Evaluation (<?php echo e($students->total()); ?> total)</h3>
        </div>
        <div class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supervisor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OJT Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                // Get the latest OJT information for this student
                                $latestOjt = null;
                                if($student->schoolInformation && $student->schoolInformation->ojtInfomation) {
                                    $latestOjt = $student->schoolInformation->ojtInfomation->sortByDesc('ojt_start_date')->first();
                                }
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo e($student->fname); ?> <?php echo e($student->lname); ?>

                                        </div>
                                        <div class="text-sm text-gray-500"><?php echo e($student->student_id); ?></div>
                                        <?php if($student->schoolInformation && $student->schoolInformation->course): ?>
                                            <div class="text-sm text-blue-600"><?php echo e($student->schoolInformation->course); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo e($latestOjt->supervisor_fname ?? 'Not Assigned'); ?></div>
                                    <?php if($latestOjt && $latestOjt->coordinator_fname): ?>
                                        <div class="text-sm text-gray-500">Coord: <?php echo e($latestOjt->coordinator_fname); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($latestOjt->assigned_office ?? 'Not Assigned'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($latestOjt): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            <?php echo e($latestOjt->ojt_status == 'Completed' ? 'bg-green-100 text-green-800' :
                                               ($latestOjt->ojt_status == 'Ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); ?>">
                                            <?php echo e($latestOjt->ojt_status); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            No OJT
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($latestOjt): ?>
                                        <?php
                                            $hoursRendered = $latestOjt->hours_rendered ?? 0;
                                            $requiredHours = $latestOjt->required_ojt_hours ?? 480;
                                            $progress = $requiredHours > 0 ? ($hoursRendered / $requiredHours) * 100 : 0;
                                        ?>
                                        <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                            <div class="h-2 rounded-full <?php echo e($progress >= 100 ? 'bg-green-600' : ($progress >= 75 ? 'bg-blue-600' : ($progress >= 50 ? 'bg-yellow-600' : 'bg-red-600'))); ?>"
                                                 style="width: <?php echo e(min($progress, 100)); ?>%"></div>
                                        </div>
                                        <div class="text-xs text-gray-600">
                                            <?php echo e(number_format($progress, 1)); ?>% - <?php echo e($hoursRendered); ?> / <?php echo e($requiredHours); ?> hours
                                        </div>
                                    <?php else: ?>
                                        <span class="text-sm text-gray-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                        $performance = 'Not Evaluated';
                                        $badgeClass = 'bg-gray-100 text-gray-800';

                                        if($latestOjt && $latestOjt->ojt_status == 'Completed') {
                                            $performance = 'Excellent';
                                            $badgeClass = 'bg-green-100 text-green-800';
                                        } elseif($latestOjt && $latestOjt->ojt_status == 'Ongoing') {
                                            $performance = 'In Progress';
                                            $badgeClass = 'bg-blue-100 text-blue-800';
                                        }
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($badgeClass); ?>"><?php echo e($performance); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <?php if($student->student_id): ?>
                                            <?php
                                                // Get all evaluations for this student (from supervisors)
                                                $evaluations = \App\Models\Evaluation::where('student_id', $student->student_id)
                                                    ->with(['evaluator', 'evaluator.role'])
                                                    ->orderBy('evaluation_date', 'desc')
                                                    ->get();
                                                
                                                // Separate supervisor and coordinator evaluations
                                                $supervisorEvaluations = $evaluations->filter(function($eval) {
                                                    return $eval->evaluator && $eval->evaluator->role && 
                                                           $eval->evaluator->role->slug === 'supervisor';
                                                });
                                                
                                                $coordinatorEvaluations = $evaluations->filter(function($eval) {
                                                    return $eval->evaluator && $eval->evaluator->role && 
                                                           $eval->evaluator->role->slug === 'coordinator';
                                                });
                                            ?>
                                            
                                            <?php if($evaluations->count() > 0): ?>
                                                
                                                <a href="<?php echo e(route('coordinator.evaluations.show', $evaluations->first()->id)); ?>"
                                                   class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" 
                                                   title="View Latest Evaluation">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    View
                                                </a>
                                                
                                                
                                                <button type="button" 
                                                        onclick="showEvaluationsList('<?php echo e($student->student_id); ?>')"
                                                        class="inline-flex items-center px-2 py-1 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                                        title="Supervisor: <?php echo e($supervisorEvaluations->count()); ?> | Coordinator: <?php echo e($coordinatorEvaluations->count()); ?>">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                                    </svg>
                                                    <?php echo e($evaluations->count()); ?>

                                                </button>
                                            <?php else: ?>
                                                
                                                <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-md bg-gray-100 text-gray-600">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    No Evaluation
                                                </span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-xs text-red-600">No Student ID</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        <p class="text-sm">No students found matching your criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($students->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <?php echo e($students->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal for showing all evaluations -->
<div id="evaluationsModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">All Evaluations</h3>
            <button onclick="closeEvaluationsModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="evaluationsListContent" class="space-y-3">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<script>
function showEvaluationsList(studentId) {
    const modal = document.getElementById('evaluationsModal');
    const content = document.getElementById('evaluationsListContent');
    
    // Show loading state
    content.innerHTML = '<div class="text-center py-4"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div></div>';
    modal.classList.remove('hidden');
    
    // Fetch evaluations for this student
    fetch(`/coordinator/evaluations/student/${studentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.evaluations && data.evaluations.length > 0) {
                // Group evaluations by evaluator role
                const supervisorEvals = data.evaluations.filter(e => e.evaluator_role === 'Supervisor');
                const coordinatorEvals = data.evaluations.filter(e => e.evaluator_role === 'Coordinator');
                const otherEvals = data.evaluations.filter(e => e.evaluator_role !== 'Supervisor' && e.evaluator_role !== 'Coordinator');
                
                let html = '';
                
                // Supervisor Evaluations Section
                if (supervisorEvals.length > 0) {
                    html += `
                        <div class="mb-4">
                            <h4 class="text-md font-semibold text-blue-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Supervisor Evaluations (${supervisorEvals.length})
                            </h4>
                            ${supervisorEvals.map(eval => generateEvaluationCard(eval)).join('')}
                        </div>
                    `;
                }
                
                // Coordinator Evaluations Section
                if (coordinatorEvals.length > 0) {
                    html += `
                        <div class="mb-4">
                            <h4 class="text-md font-semibold text-green-700 mb-3 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                Coordinator Evaluations (${coordinatorEvals.length})
                            </h4>
                            ${coordinatorEvals.map(eval => generateEvaluationCard(eval)).join('')}
                        </div>
                    `;
                }
                
                // Other Evaluations Section
                if (otherEvals.length > 0) {
                    html += `
                        <div class="mb-4">
                            <h4 class="text-md font-semibold text-gray-700 mb-3">Other Evaluations (${otherEvals.length})</h4>
                            ${otherEvals.map(eval => generateEvaluationCard(eval)).join('')}
                        </div>
                    `;
                }
                
                content.innerHTML = html;
            } else {
                content.innerHTML = '<div class="text-center py-4 text-gray-500">No evaluations found</div>';
            }
        })
        .catch(error => {
            console.error('Error fetching evaluations:', error);
            content.innerHTML = '<div class="text-center py-4 text-red-500">Error loading evaluations</div>';
        });
}

function generateEvaluationCard(eval) {
    return `
        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 mb-3">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="text-sm font-semibold text-gray-900">
                            ${eval.evaluator_name || 'Unknown Evaluator'}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${
                            eval.evaluator_role === 'Supervisor' ? 'bg-blue-100 text-blue-800' : 
                            eval.evaluator_role === 'Coordinator' ? 'bg-green-100 text-green-800' : 
                            'bg-gray-100 text-gray-800'
                        }">
                            ${eval.evaluator_role || 'N/A'}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${
                            eval.status === 'approved' ? 'bg-green-100 text-green-800' : 
                            eval.status === 'submitted' ? 'bg-blue-100 text-blue-800' : 
                            'bg-gray-100 text-gray-800'
                        }">
                            ${eval.status || 'draft'}
                        </span>
                    </div>
                    <div class="text-xs text-gray-600 mb-2">
                        <span>Date: ${eval.evaluation_date || 'N/A'}</span>
                        ${eval.evaluation_period ? ` | Period: ${eval.evaluation_period}` : ''}
                        ${eval.evaluation_type ? ` | Type: ${eval.evaluation_type}` : ''}
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-700">Overall Rating:</span>
                        <div class="flex items-center">
                            ${generateStars(eval.overall_rating || 0)}
                            <span class="ml-2 text-sm font-semibold text-gray-900">${eval.overall_rating || 0}/5</span>
                        </div>
                    </div>
                </div>
                <a href="/coordinator/evaluations/${eval.id}/view" 
                   class="ml-4 inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    View
                </a>
            </div>
        </div>
    `;
}
}

function closeEvaluationsModal() {
    document.getElementById('evaluationsModal').classList.add('hidden');
}

function generateStars(rating) {
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        stars += `<svg class="w-4 h-4 ${i <= rating ? 'text-yellow-400' : 'text-gray-300'}" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
        </svg>`;
    }
    return stars;
}

// Close modal when clicking outside
document.getElementById('evaluationsModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeEvaluationsModal();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/coordinator/evaluations.blade.php ENDPATH**/ ?>