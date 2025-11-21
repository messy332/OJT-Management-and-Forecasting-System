

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <!-- Tabs -->
    <div class="mb-6">
        <nav class="flex gap-2">
            <a href="<?php echo e(route('evaluations.index')); ?>" 
               class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors text-gray-600 bg-gray-100 hover:bg-gray-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Supervisor
            </a>
            <a href="<?php echo e(route('admin.ojt.feedback')); ?>" 
               class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors text-blue-700 bg-blue-100">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
                Student
            </a>
        </nav>
    </div>

    <!-- Header -->
    <div class="mb-4 flex items-center gap-4">
        <h1 class="text-3xl font-bold text-gray-900">Student Evaluations</h1>
        <button onclick="openAddFeedbackModal()" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition flex items-center gap-2 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Feedback
        </button>
    </div>

    <!-- Search Bar and Filters -->
    <div class="mb-6">
        <form method="GET" action="<?php echo e(route('admin.ojt.feedback')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <input type="text" 
                       name="search" 
                       value="<?php echo e(request('search')); ?>" 
                       placeholder="Search by student, office, or feedback..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                       onchange="this.form.submit()">
            </div>
            <div>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="reviewed" <?php echo e(request('status') == 'reviewed' ? 'selected' : ''); ?>>Reviewed</option>
                    <option value="resolved" <?php echo e(request('status') == 'resolved' ? 'selected' : ''); ?>>Resolved</option>
                </select>
            </div>
            <div>
                <select name="office" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="this.form.submit()">
                    <option value="">All Offices</option>
                    <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($office->id); ?>" <?php echo e(request('office') == $office->id ? 'selected' : ''); ?>><?php echo e($office->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <select name="rating" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="this.form.submit()">
                    <option value="">All Ratings</option>
                    <option value="5" <?php echo e(request('rating') == '5' ? 'selected' : ''); ?>>⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4" <?php echo e(request('rating') == '4' ? 'selected' : ''); ?>>⭐⭐⭐⭐ (4)</option>
                    <option value="3" <?php echo e(request('rating') == '3' ? 'selected' : ''); ?>>⭐⭐⭐ (3)</option>
                    <option value="2" <?php echo e(request('rating') == '2' ? 'selected' : ''); ?>>⭐⭐ (2)</option>
                    <option value="1" <?php echo e(request('rating') == '1' ? 'selected' : ''); ?>>⭐ (1)</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Feedback</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total']); ?></p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-yellow-600"><?php echo e($stats['pending']); ?></p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-yellow-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Reviewed</p>
                    <p class="text-2xl font-bold text-blue-600"><?php echo e($stats['reviewed']); ?></p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Resolved</p>
                    <p class="text-2xl font-bold text-green-600"><?php echo e($stats['resolved']); ?></p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-green-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Avg Rating</p>
                    <p class="text-2xl font-bold text-purple-600"><?php echo e($stats['avg_rating'] ?? 'N/A'); ?></p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-purple-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feedback</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $feedbacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feedback): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo e($feedback->fname); ?> <?php echo e($feedback->lname); ?></div>
                                <div class="text-sm text-gray-500"><?php echo e($feedback->student_number); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?php echo e($feedback->office_name ?? 'N/A'); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-md truncate"><?php echo e(Str::limit($feedback->feedback, 100)); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($feedback->rating): ?>
                                    <div class="flex items-center">
                                        <span class="text-yellow-400"><?php echo e(str_repeat('⭐', $feedback->rating)); ?></span>
                                        <span class="ml-2 text-sm text-gray-600">(<?php echo e($feedback->rating); ?>)</span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">No rating</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                    <?php echo e(ucfirst($feedback->feedback_type)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($feedback->status == 'pending'): ?>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                <?php elseif($feedback->status == 'reviewed'): ?>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Reviewed</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Resolved</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo e(\Carbon\Carbon::parse($feedback->created_at)->format('M d, Y')); ?>

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-2">
                                    <!-- View Icon -->
                                    <a href="<?php echo e(route('admin.ojt.feedback.view', $feedback->id)); ?>" 
                                       class="text-blue-600 hover:text-blue-900 transition" 
                                       title="View Details">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </a>
                                    
                                    <!-- Edit Icon -->
                                    <button onclick="openEditModal(<?php echo e($feedback->id); ?>, '<?php echo e(addslashes($feedback->feedback)); ?>', '<?php echo e($feedback->status); ?>', '<?php echo e($feedback->rating); ?>', '<?php echo e($feedback->feedback_type); ?>')" 
                                            class="text-green-600 hover:text-green-900 transition" 
                                            title="Edit Feedback">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>
                                    
                                    <!-- Delete Icon -->
                                    <button onclick="deleteFeedback(<?php echo e($feedback->id); ?>)" 
                                            class="text-red-600 hover:text-red-900 transition" 
                                            title="Delete Feedback">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 mx-auto mb-4 text-gray-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                </svg>
                                <p class="text-lg font-medium">No feedback found</p>
                                <p class="text-sm">Try adjusting your filters or check back later</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($feedbacks->hasPages()): ?>
            <div class="px-6 py-4 border-t border-gray-200">
                <?php echo e($feedbacks->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Edit Feedback Modal -->
<div id="editFeedbackModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-900">Edit Feedback</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editFeedbackForm" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <!-- Feedback Type -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Feedback Type <span class="text-red-500">*</span></label>
                <select id="edit_feedback_type" name="feedback_type" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500">
                    <option value="company">Company</option>
                    <option value="supervisor">Supervisor</option>
                    <option value="experience">Experience</option>
                    <option value="general">General</option>
                </select>
            </div>

            <!-- Rating -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                <div class="flex gap-2">
                    <label class="flex items-center">
                        <input type="radio" id="edit_rating_1" name="rating" value="1" class="mr-1">
                        <span>⭐ (1)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" id="edit_rating_2" name="rating" value="2" class="mr-1">
                        <span>⭐⭐ (2)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" id="edit_rating_3" name="rating" value="3" class="mr-1">
                        <span>⭐⭐⭐ (3)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" id="edit_rating_4" name="rating" value="4" class="mr-1">
                        <span>⭐⭐⭐⭐ (4)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" id="edit_rating_5" name="rating" value="5" class="mr-1">
                        <span>⭐⭐⭐⭐⭐ (5)</span>
                    </label>
                </div>
            </div>

            <!-- Feedback Message -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Feedback Message <span class="text-red-500">*</span></label>
                <textarea id="edit_feedback" name="feedback" required rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" placeholder="Enter feedback about the OJT experience..."></textarea>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="edit_status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500">
                    <option value="pending">Pending</option>
                    <option value="reviewed">Reviewed</option>
                    <option value="resolved">Resolved</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition">
                    Update Feedback
                </button>
                <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Feedback Modal - Student-Trainee's Feedback Form -->
<div id="addFeedbackModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-6 border w-full max-w-5xl shadow-lg rounded-md bg-white my-10">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-900 text-center w-full">STUDENT-TRAINEE'S FEEDBACK FORM</h3>
            </div>
            <button onclick="closeAddFeedbackModal()" class="text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('evaluations.store')); ?>" class="space-y-4 max-h-[70vh] overflow-y-auto px-2">
            <?php echo csrf_field(); ?>
            
            <!-- Student Information -->
            <div class="border border-gray-300">
                <div class="grid grid-cols-2">
                    <div class="border-r border-b border-gray-300 p-3">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Name of the Student-Trainee:</label>
                        <select name="student_id" id="modal_student_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Student</option>
                            <?php
                                $allStudents = DB::table('personal_information')
                                    ->select('student_id', 'fname', 'lname')
                                    ->orderBy('lname')
                                    ->orderBy('fname')
                                    ->get();
                            ?>
                            <?php $__currentLoopData = $allStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($student->student_id); ?>"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="border-b border-gray-300 p-3">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Course:</label>
                        <input type="text" name="course" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Enter course">
                    </div>
                </div>
                <div class="grid grid-cols-2">
                    <div class="border-r border-b border-gray-300 p-3">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Name of Company:</label>
                        <input type="text" name="company_name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Enter company name">
                    </div>
                    <div class="border-b border-gray-300 p-3">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Department:</label>
                        <input type="text" name="department" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Enter department">
                    </div>
                </div>
                <div class="border-b border-gray-300 p-3">
                    <label class="block text-sm font-semibold text-gray-900 mb-2">Date of Monitoring:</label>
                    <input type="date" name="evaluation_date" value="<?php echo e(date('Y-m-d')); ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Feedback Criteria Table -->
            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300 text-sm bg-white">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border border-gray-300 p-2 text-left"></th>
                            <th class="border border-gray-300 p-2 text-center w-16 font-semibold">SA</th>
                            <th class="border border-gray-300 p-2 text-center w-16 font-semibold">A</th>
                            <th class="border border-gray-300 p-2 text-center w-16 font-semibold">N</th>
                            <th class="border border-gray-300 p-2 text-center w-16 font-semibold">D</th>
                            <th class="border border-gray-300 p-2 text-center w-16 font-semibold">SD</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $feedbackCriteria = [
                                ['name' => 'q1_training_aligned', 'label' => '1. My training is aligned with my field of specialization'],
                                ['name' => 'q2_training_challenging', 'label' => '2. My training is challenging'],
                                ['name' => 'q3_learning_opportunities', 'label' => '3. I have opportunities of learning'],
                                ['name' => 'q4_company_policies', 'label' => '4. I am aware with the policies of the company.'],
                                ['name' => 'q5_working_relationship', 'label' => '5. I have positive working relationship with my supervisor and other employees of the company.'],
                                ['name' => 'q6_risk_awareness', 'label' => '6. I am aware of the risk and hazards of my working environment.'],
                                ['name' => 'q7_health_safety', 'label' => '7. My department is committed to ensuring the health and safety of its student-trainees.'],
                            ];
                        ?>

                        <?php $__currentLoopData = $feedbackCriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="border border-gray-300 p-3"><?php echo e($criterion['label']); ?></td>
                            <?php $__currentLoopData = ['SA', 'A', 'N', 'D', 'SD']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td class="border border-gray-300 p-2 text-center">
                                <input type="radio" name="<?php echo e($criterion['name']); ?>" value="<?php echo e($rating); ?>" class="w-4 h-4 text-blue-600 cursor-pointer">
                            </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <!-- Problems Met Section -->
                        <tr>
                            <td colspan="6" class="border border-gray-300 p-3">
                                <p class="font-semibold text-gray-900 mb-2">Problems Met:</p>
                                <textarea name="problems_met" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Describe any problems encountered..."></textarea>
                            </td>
                        </tr>
                        
                        <!-- Other Concerns Section -->
                        <tr>
                            <td colspan="6" class="border border-gray-300 p-3">
                                <p class="font-semibold text-gray-900 mb-2">Other Concerns:</p>
                                <textarea name="other_concerns" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Any other concerns or observations..."></textarea>
                            </td>
                        </tr>
                        
                        <!-- Signature Section -->
                        <tr>
                            <td colspan="6" class="border border-gray-300 p-8 bg-white">
                                <div class="text-center pt-12">
                                    <div class="border-t-2 border-gray-900 w-96 mx-auto mb-2"></div>
                                    <p class="text-base font-semibold text-gray-900">Student – Trainee's Signature</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Legend -->
            <div class="border border-gray-300 p-3 bg-gray-50">
                <p class="text-sm text-gray-900 mb-1"><span class="font-semibold italic">Legend:</span></p>
                <p class="text-sm text-gray-900 italic">
                    <span class="font-semibold">SA</span>-Strongly Agree &nbsp;&nbsp;
                    <span class="font-semibold">A</span>-Agree &nbsp;&nbsp;
                    <span class="font-semibold">N</span>-Neither agree or disagree &nbsp;&nbsp;
                    <span class="font-semibold">D</span>-Disagree &nbsp;&nbsp;
                    <span class="font-semibold">SD</span>-Strongly Disagree
                </p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4 border-t">
                <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition">
                    Submit Feedback
                </button>
                <button type="button" onclick="closeAddFeedbackModal()" class="flex-1 bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddFeedbackModal() {
    document.getElementById('addFeedbackModal').classList.remove('hidden');
}

function closeAddFeedbackModal() {
    document.getElementById('addFeedbackModal').classList.add('hidden');
}

function openEditModal(id, feedback, status, rating, feedbackType) {
    const modal = document.getElementById('editFeedbackModal');
    const form = document.getElementById('editFeedbackForm');
    
    // Set form action
    form.action = `/admin/ojt/feedback/${id}`;
    
    // Set form values
    document.getElementById('edit_feedback').value = feedback;
    document.getElementById('edit_status').value = status;
    document.getElementById('edit_feedback_type').value = feedbackType;
    
    // Set rating
    if (rating) {
        document.getElementById(`edit_rating_${rating}`).checked = true;
    }
    
    modal.classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editFeedbackModal').classList.add('hidden');
}

function deleteFeedback(id) {
    if (confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
        fetch(`/admin/ojt/feedback/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error deleting feedback');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting feedback');
        });
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/admin/ojt_feedback.blade.php ENDPATH**/ ?>