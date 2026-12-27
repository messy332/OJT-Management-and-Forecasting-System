<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-4 mb-4">
            <a href="<?php echo e(route('ojt.feedback')); ?>" class="text-gray-600 hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Feedback Details</h1>
                <p class="text-gray-600 mt-1">View your feedback and admin response</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Feedback Card -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Your Feedback</h2>
                        <p class="text-sm text-gray-500 mt-1">Submitted on <?php echo e(\Carbon\Carbon::parse($feedback->created_at)->format('F d, Y \a\t g:i A')); ?></p>
                    </div>
                    <span class="px-3 py-1 text-sm rounded-full 
                        <?php if($feedback->status == 'pending'): ?> bg-yellow-100 text-yellow-800
                        <?php elseif($feedback->status == 'reviewed'): ?> bg-blue-100 text-blue-800
                        <?php else: ?> bg-green-100 text-green-800
                        <?php endif; ?>">
                        <?php echo e(ucfirst($feedback->status)); ?>

                    </span>
                </div>

                <!-- Feedback Type & Rating -->
                <div class="flex items-center gap-4 mb-4 pb-4 border-b">
                    <div>
                        <span class="text-sm text-gray-600">Type:</span>
                        <span class="ml-2 px-2 py-1 text-xs rounded-full 
                            <?php if($feedback->feedback_type == 'company'): ?> bg-blue-100 text-blue-800
                            <?php elseif($feedback->feedback_type == 'supervisor'): ?> bg-purple-100 text-purple-800
                            <?php elseif($feedback->feedback_type == 'experience'): ?> bg-green-100 text-green-800
                            <?php else: ?> bg-gray-100 text-gray-800
                            <?php endif; ?>">
                            <?php echo e(ucfirst($feedback->feedback_type)); ?>

                        </span>
                    </div>
                    <?php if($feedback->rating): ?>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600">Rating:</span>
                        <div class="flex">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= $feedback->rating): ?>
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                <?php else: ?>
                                    <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Feedback Content -->
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Feedback:</h3>
                    <p class="text-gray-900 whitespace-pre-wrap"><?php echo e($feedback->feedback); ?></p>
                </div>

                <!-- Admin Response -->
                <?php if($feedback->admin_response): ?>
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3 flex-1">
                            <h3 class="text-sm font-medium text-blue-800">Admin Response</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p class="whitespace-pre-wrap"><?php echo e($feedback->admin_response); ?></p>
                            </div>
                            <?php if($feedback->reviewed_at): ?>
                            <p class="mt-2 text-xs text-blue-600">
                                Reviewed on <?php echo e(\Carbon\Carbon::parse($feedback->reviewed_at)->format('F d, Y \a\t g:i A')); ?>

                                <?php if($feedback->reviewer_name): ?>
                                by <?php echo e($feedback->reviewer_name); ?>

                                <?php endif; ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="bg-gray-50 border border-gray-200 p-4 rounded text-center">
                    <p class="text-gray-600">No admin response yet. Your feedback is being reviewed.</p>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <?php if($feedback->status == 'pending'): ?>
                <div class="mt-6 flex gap-3">
                    <button onclick="openEditModal()" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                        Edit Feedback
                    </button>
                    <form action="<?php echo e(route('ojt.feedback.delete', $feedback->id)); ?>" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this feedback?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                            Delete Feedback
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Office Information -->
            <?php if($feedback->office_name): ?>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Office Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Office Name</p>
                        <p class="font-medium text-gray-900"><?php echo e($feedback->office_name); ?></p>
                    </div>
                    <?php if($feedback->office_address): ?>
                    <div>
                        <p class="text-sm text-gray-600">Address</p>
                        <p class="text-gray-900"><?php echo e($feedback->office_address); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="<?php echo e(route('ojt.feedback')); ?>" class="block w-full text-center bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition">
                        Back to Feedback List
                    </a>
                    <button onclick="openAddModal()" class="block w-full text-center bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                        Submit New Feedback
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">Edit Feedback</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form action="<?php echo e(route('ojt.feedback.update', $feedback->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Office (Optional)</label>
                    <select name="office_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500">
                        <option value="">Select Office</option>
                        <?php $__currentLoopData = $offices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $office): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($office->id); ?>" <?php echo e($feedback->office_id == $office->id ? 'selected' : ''); ?>><?php echo e($office->office_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Feedback Type <span class="text-red-500">*</span></label>
                    <select name="feedback_type" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500">
                        <option value="company" <?php echo e($feedback->feedback_type == 'company' ? 'selected' : ''); ?>>Company</option>
                        <option value="supervisor" <?php echo e($feedback->feedback_type == 'supervisor' ? 'selected' : ''); ?>>Supervisor</option>
                        <option value="experience" <?php echo e($feedback->feedback_type == 'experience' ? 'selected' : ''); ?>>Experience</option>
                        <option value="general" <?php echo e($feedback->feedback_type == 'general' ? 'selected' : ''); ?>>General</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rating (Optional)</label>
                    <select name="rating" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500">
                        <option value="">No Rating</option>
                        <option value="5" <?php echo e($feedback->rating == 5 ? 'selected' : ''); ?>>⭐⭐⭐⭐⭐ (5 - Excellent)</option>
                        <option value="4" <?php echo e($feedback->rating == 4 ? 'selected' : ''); ?>>⭐⭐⭐⭐ (4 - Good)</option>
                        <option value="3" <?php echo e($feedback->rating == 3 ? 'selected' : ''); ?>>⭐⭐⭐ (3 - Average)</option>
                        <option value="2" <?php echo e($feedback->rating == 2 ? 'selected' : ''); ?>>⭐⭐ (2 - Poor)</option>
                        <option value="1" <?php echo e($feedback->rating == 1 ? 'selected' : ''); ?>>⭐ (1 - Very Poor)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Feedback <span class="text-red-500">*</span></label>
                    <textarea name="feedback" rows="5" required maxlength="1000" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"><?php echo e($feedback->feedback); ?></textarea>
                    <p class="text-xs text-gray-500 mt-1">Maximum 1000 characters</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                    Update Feedback
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal() {
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function openAddModal() {
    window.location.href = '<?php echo e(route('ojt.feedback')); ?>';
}

window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target == modal) {
        closeEditModal();
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\ojt\feedback_view.blade.php ENDPATH**/ ?>