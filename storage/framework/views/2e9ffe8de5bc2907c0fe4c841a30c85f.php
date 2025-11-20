<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1">Total Evaluations</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($totalEvaluations); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-yellow-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-yellow-600 uppercase tracking-wide mb-1">Draft Evaluations</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($draftEvaluations); ?></div>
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
                    <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wide mb-1">Student Feedback</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($totalFeedback); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <div class="text-xs font-semibold text-green-600 uppercase tracking-wide mb-1">Approved</div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo e($approvedEvaluations); ?></div>
                </div>
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="<?php echo e(route('hte.evaluations')); ?>" id="filterForm" class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <input type="text" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black hover:border-black"
                   id="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Student name, evaluator, or feedback..."
                   onkeypress="if(event.key === 'Enter') { document.getElementById('filterForm').submit(); }">
        </div>
        <div>
            <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                    id="office" name="office"
                    onchange="document.getElementById('filterForm').submit()">
                <option value="">All Offices</option>
                <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($office); ?>" <?php echo e(request('office') == $office ? 'selected' : ''); ?>>
                        <?php echo e($office); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </form>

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
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Evaluations & Feedback</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Supervisor Evaluations Table -->
    <div id="supervisor-content" class="tab-content">
        <div class="border-t border-gray-300 mb-2"></div>
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Evaluator</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $evaluations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evaluation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo e($evaluation->fname); ?> <?php echo e($evaluation->lname); ?>

                                    </div>
                                    <div class="text-sm text-gray-500"><?php echo e($evaluation->student_id); ?></div>
                                    <?php if($evaluation->course): ?>
                                        <div class="text-sm text-blue-600"><?php echo e($evaluation->course); ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo e($evaluation->evaluator_name ?? 'N/A'); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($evaluation->assigned_office ?? 'N/A'); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo e(\Carbon\Carbon::parse($evaluation->evaluation_date)->format('M d, Y')); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <?php echo e(ucfirst($evaluation->evaluation_type)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($evaluation->overall_rating): ?>
                                    <div class="flex items-center">
                                        <span class="text-sm font-medium text-gray-900"><?php echo e(number_format($evaluation->overall_rating, 2)); ?></span>
                                        <span class="text-xs text-gray-500 ml-1">/ 5.0</span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-sm text-gray-400">Not rated</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php echo e($evaluation->evaluation_status == 'approved' ? 'bg-green-100 text-green-800' :
                                       ($evaluation->evaluation_status == 'submitted' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); ?>">
                                    <?php echo e(ucfirst($evaluation->evaluation_status)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="<?php echo e(route('evaluations.show', ['evaluation' => $evaluation->evaluation_id])); ?>"
                                       class="text-blue-600 hover:text-blue-900 transition-colors" title="View Evaluation">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="<?php echo e(route('evaluations.edit', ['evaluation' => $evaluation->evaluation_id])); ?>"
                                       class="text-yellow-600 hover:text-yellow-900 transition-colors" title="Edit Evaluation">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-sm">No evaluations found.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($evaluations->hasPages()): ?>
            <div class="mt-4">
                <?php echo e($evaluations->links()); ?>

            </div>
        <?php endif; ?>
    </div>

    <!-- Student OJT Feedback Table -->
    <div id="student-content" class="tab-content hidden">
        <div class="border-t border-gray-300 mb-2"></div>
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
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
                    <?php $__empty_1 = true; $__currentLoopData = $feedback; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo e($item->fname); ?> <?php echo e($item->lname); ?>

                                    </div>
                                    <div class="text-sm text-gray-500"><?php echo e($item->student_id); ?></div>
                                    <?php if($item->course): ?>
                                        <div class="text-sm text-blue-600"><?php echo e($item->course); ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($item->office_name ?? 'N/A'); ?></td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate" title="<?php echo e($item->feedback); ?>">
                                    <?php echo e(Str::limit($item->feedback, 50)); ?>

                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    <?php echo e(ucfirst($item->feedback_type)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($item->rating): ?>
                                    <div class="flex items-center">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <svg class="w-4 h-4 <?php echo e($i <= $item->rating ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        <?php endfor; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-sm text-gray-400">Not rated</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo e(\Carbon\Carbon::parse($item->created_at)->format('M d, Y')); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php echo e($item->feedback_status == 'resolved' ? 'bg-green-100 text-green-800' :
                                       ($item->feedback_status == 'reviewed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); ?>">
                                    <?php echo e(ucfirst($item->feedback_status)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="viewFeedback(<?php echo e($item->feedback_id); ?>)" class="text-blue-600 hover:text-blue-900 transition-colors" title="View Feedback">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                                <?php if($item->feedback_status !== 'resolved'): ?>
                                <button onclick="respondToFeedback(<?php echo e($item->feedback_id); ?>)" class="text-green-600 hover:text-green-900 transition-colors ml-2" title="Respond to Feedback">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                    </svg>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                    </svg>
                                    <p class="text-sm">No feedback found.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($feedback->hasPages()): ?>
            <div class="mt-4">
                <?php echo e($feedback->links()); ?>

            </div>
        <?php endif; ?>
    </div>
    </div>
</div>

<!-- Feedback View Modal -->
<div id="feedbackModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Student OJT Feedback</h3>
                <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeFeedbackModal()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="feedbackContent" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Feedback Response Modal -->
<div id="responseModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Respond to Feedback</h3>
                <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeResponseModal()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="responseForm" onsubmit="submitResponse(event)">
                <input type="hidden" id="response_feedback_id" name="feedback_id">
                <div id="responseContent" class="space-y-4 mb-4">
                    <!-- Content will be loaded here -->
                </div>
                <div class="mb-4">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                        <option value="pending">Pending</option>
                        <option value="reviewed">Reviewed</option>
                        <option value="resolved">Resolved</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="admin_response" class="block text-sm font-medium text-gray-700 mb-2">Your Response</label>
                    <textarea id="admin_response" name="admin_response" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Enter your response to the student's feedback..."></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200" onclick="closeResponseModal()">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        Submit Response
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    const supervisorTab = document.getElementById('supervisor-tab');
    const studentTab = document.getElementById('student-tab');
    const supervisorContent = document.getElementById('supervisor-content');
    const studentContent = document.getElementById('student-content');
    
    if (tab === 'supervisor') {
        supervisorTab.classList.remove('border-transparent', 'text-gray-500');
        supervisorTab.classList.add('border-blue-500', 'text-blue-600');
        studentTab.classList.remove('border-blue-500', 'text-blue-600');
        studentTab.classList.add('border-transparent', 'text-gray-500');
        
        supervisorContent.classList.remove('hidden');
        studentContent.classList.add('hidden');
    } else {
        studentTab.classList.remove('border-transparent', 'text-gray-500');
        studentTab.classList.add('border-blue-500', 'text-blue-600');
        supervisorTab.classList.remove('border-blue-500', 'text-blue-600');
        supervisorTab.classList.add('border-transparent', 'text-gray-500');
        
        studentContent.classList.remove('hidden');
        supervisorContent.classList.add('hidden');
    }
}

function viewFeedback(feedbackId) {
    fetch(`/hte/feedback/${feedbackId}`)
        .then(response => response.json())
        .then(data => {
            const content = `
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Student</p>
                            <p class="font-medium">${data.fname} ${data.lname}</p>
                            <p class="text-sm text-gray-500">${data.student_id}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Course</p>
                            <p class="font-medium">${data.course || 'N/A'}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Office</p>
                            <p class="font-medium">${data.office_name || 'N/A'}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Feedback Type</p>
                            <p class="font-medium capitalize">${data.feedback_type}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Rating</p>
                            <p class="font-medium">${data.rating ? data.rating + ' / 5' : 'Not rated'}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                data.status === 'resolved' ? 'bg-green-100 text-green-800' :
                                data.status === 'reviewed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800'
                            }">
                                ${data.status.charAt(0).toUpperCase() + data.status.slice(1)}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-700 mb-2">Feedback:</p>
                    <div class="bg-white border border-gray-200 rounded-lg p-4">
                        <p class="text-gray-900">${data.feedback}</p>
                    </div>
                </div>
                ${data.admin_response ? `
                    <div class="mt-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Admin Response:</p>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-gray-900">${data.admin_response}</p>
                            ${data.reviewer_name ? `<p class="text-sm text-gray-600 mt-2">By: ${data.reviewer_name}</p>` : ''}
                            ${data.reviewed_at ? `<p class="text-sm text-gray-600">On: ${new Date(data.reviewed_at).toLocaleString()}</p>` : ''}
                        </div>
                    </div>
                ` : ''}
            `;
            document.getElementById('feedbackContent').innerHTML = content;
            document.getElementById('feedbackModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load feedback details');
        });
}

function closeFeedbackModal() {
    document.getElementById('feedbackModal').classList.add('hidden');
}

function respondToFeedback(feedbackId) {
    fetch(`/hte/feedback/${feedbackId}`)
        .then(response => response.json())
        .then(data => {
            const content = `
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Student</p>
                            <p class="font-medium">${data.fname} ${data.lname}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Feedback Type</p>
                            <p class="font-medium capitalize">${data.feedback_type}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="text-sm text-gray-600 mb-1">Feedback:</p>
                        <p class="text-gray-900">${data.feedback}</p>
                    </div>
                </div>
            `;
            document.getElementById('responseContent').innerHTML = content;
            document.getElementById('response_feedback_id').value = feedbackId;
            document.getElementById('status').value = data.status;
            document.getElementById('admin_response').value = data.admin_response || '';
            document.getElementById('responseModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load feedback details');
        });
}

function closeResponseModal() {
    document.getElementById('responseModal').classList.add('hidden');
}

function submitResponse(event) {
    event.preventDefault();
    
    const feedbackId = document.getElementById('response_feedback_id').value;
    const formData = new FormData(event.target);
    
    fetch(`/hte/feedback/${feedbackId}/update`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Response submitted successfully!');
            closeResponseModal();
            location.reload();
        } else {
            alert('Failed to submit response: ' + (data.error || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to submit response');
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/hte/evaluations.blade.php ENDPATH**/ ?>