<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Evaluation Type Tabs -->
    <div class="mb-6">
        <nav class="flex space-x-4 border-b border-gray-200" aria-label="Evaluation Tabs">
            <button onclick="switchTab('supervisor')" id="supervisor-tab"
                    class="tab-button flex items-center px-4 py-3 text-sm font-medium border-b-2 transition-colors
                           border-blue-500 text-blue-600">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Supervisor Evaluations
            </button>
            <button onclick="switchTab('student')" id="student-tab"
                    class="tab-button flex items-center px-4 py-3 text-sm font-medium border-b-2 transition-colors
                           border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
                Student OJT Feedback
            </button>
        </nav>
    </div>

    <!-- Supervisor Evaluations Content -->
    <div id="supervisor-content" class="tab-content">
        <!-- Page Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">Supervisor Evaluations</h1>
                        <p class="text-sm text-gray-600">Evaluate your assigned students' performance</p>
                    </div>
                </div>
            </div>
        </div>

        <?php if($students->count() > 0): ?>
        <!-- Students Evaluation Table -->
        <div class="border-t border-gray-300 mb-2"></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OJT Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Your Evaluation</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">

                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        // Get evaluations from the evaluations table
                        $evaluations = \App\Models\Evaluation::where('ojt_id', $student->ojt_id)->get();
                        $lastEvaluation = $evaluations->sortByDesc('evaluation_date')->first();
                        $hoursRendered = $student->hours_rendered ?? 0;
                        $requiredHours = $student->required_ojt_hours ?? 480;
                        $progress = $requiredHours > 0 ? ($hoursRendered / $requiredHours) * 100 : 0;
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo e($student->schoolInformation->personalInformation->fname ?? 'Unknown'); ?> 
                                    <?php echo e($student->schoolInformation->personalInformation->lname ?? ''); ?>

                                </div>
                                <div class="text-sm text-gray-500"><?php echo e($student->schoolInformation->personalInformation->student_id ?? 'N/A'); ?></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900"><?php echo e($student->schoolInformation->course ?? 'N/A'); ?></div>
                            <div class="text-sm text-gray-500"><?php echo e($student->schoolInformation->year_level ?? ''); ?> Year</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                <?php echo e($student->ojt_status == 'Completed' ? 'bg-green-100 text-green-800' :
                                   ($student->ojt_status == 'Ongoing' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); ?>">
                                <?php echo e($student->ojt_status ?? 'Unknown'); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                <div class="h-2 rounded-full <?php echo e($progress >= 100 ? 'bg-green-600' : ($progress >= 75 ? 'bg-blue-600' : ($progress >= 50 ? 'bg-yellow-600' : 'bg-red-600'))); ?>"
                                     style="width: <?php echo e(min($progress, 100)); ?>%"></div>
                            </div>
                            <div class="text-xs text-gray-600">
                                <?php echo e(number_format($progress, 1)); ?>% - <?php echo e($hoursRendered); ?> / <?php echo e($requiredHours); ?> hours
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if($lastEvaluation): ?>
                                <div class="text-sm text-gray-900"><?php echo e($lastEvaluation->evaluation_date->format('Y-m-d')); ?></div>
                                <div class="text-sm text-gray-500">Rating: <?php echo e($lastEvaluation->overall_rating); ?>/5</div>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Not evaluated yet
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <?php if($evaluations->count() > 0): ?>
                                    
                                    <a href="<?php echo e(route('supervisor.evaluations.show', $student->ojt_id)); ?>"
                                       class="text-blue-600 hover:text-blue-900 transition-colors" title="View Your Evaluation">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                <?php else: ?>
                                    
                                    <span class="text-gray-400 cursor-not-allowed" title="No Evaluation Yet">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </span>
                                <?php endif; ?>
                                
                                
                                <a href="<?php echo e(route('supervisor.evaluations.create', $student->ojt_id)); ?>"
                                   class="text-green-600 hover:text-green-900 transition-colors"
                                   title="Evaluate Student">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </a>
                                
                                <?php if($evaluations->count() > 0): ?>
                                    
                                    <a href="<?php echo e(route('supervisor.evaluations.edit', ['ojtId' => $student->ojt_id, 'evaluationId' => $lastEvaluation->id])); ?>"
                                       class="text-yellow-600 hover:text-yellow-900 transition-colors" title="Edit Your Evaluation">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    
                                    
                                    <form action="<?php echo e(route('supervisor.evaluations.delete', ['ojtId' => $student->ojt_id, 'evaluationId' => $lastEvaluation->id])); ?>" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete your evaluation?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition-colors" title="Delete Your Evaluation">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    
                                    <span class="text-gray-400 cursor-not-allowed" title="No Evaluation to Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </span>
                                    <span class="text-gray-400 cursor-not-allowed" title="No Evaluation to Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OJT Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Your Evaluation</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                                <p class="text-sm">No students assigned to you yet.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- Student OJT Feedback Content -->
    <div id="student-content" class="tab-content hidden">
        <!-- Page Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">Student OJT Feedback</h1>
                        <p class="text-sm text-gray-600">View feedback from students about their OJT experience</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Feedback Table -->
        <div class="border-t border-gray-300 mb-2"></div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feedback</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                                <p class="text-sm font-medium">No student feedback available yet</p>
                                <p class="text-xs text-gray-400 mt-1">Student feedback will appear here once students submit their OJT experience feedback</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    </div>
</div>

<script>
function switchTab(tab) {
    // Get all tabs and content
    const supervisorTab = document.getElementById('supervisor-tab');
    const studentTab = document.getElementById('student-tab');
    const supervisorContent = document.getElementById('supervisor-content');
    const studentContent = document.getElementById('student-content');
    
    if (tab === 'supervisor') {
        // Activate supervisor tab
        supervisorTab.classList.remove('border-transparent', 'text-gray-500');
        supervisorTab.classList.add('border-blue-500', 'text-blue-600');
        studentTab.classList.remove('border-blue-500', 'text-blue-600');
        studentTab.classList.add('border-transparent', 'text-gray-500');
        
        // Show supervisor content
        supervisorContent.classList.remove('hidden');
        studentContent.classList.add('hidden');
    } else {
        // Activate student tab
        studentTab.classList.remove('border-transparent', 'text-gray-500');
        studentTab.classList.add('border-blue-500', 'text-blue-600');
        supervisorTab.classList.remove('border-blue-500', 'text-blue-600');
        supervisorTab.classList.add('border-transparent', 'text-gray-500');
        
        // Show student content
        studentContent.classList.remove('hidden');
        supervisorContent.classList.add('hidden');
    }
}
</script>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/evaluations.blade.php ENDPATH**/ ?>