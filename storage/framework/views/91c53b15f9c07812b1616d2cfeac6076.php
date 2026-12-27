<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Feedback Details</h1>
            <p class="text-gray-600 mt-2">Review and respond to student feedback</p>
        </div>
        <a href="<?php echo e(route('admin.ojt.feedback')); ?>" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 transition">
            ← Back to List
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Feedback Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Feedback Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Student Feedback</h2>
                        <p class="text-sm text-gray-500 mt-1">Submitted on <?php echo e(\Carbon\Carbon::parse($feedback->created_at)->format('F d, Y \a\t h:i A')); ?></p>
                    </div>
                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                        <?php if($feedback->status == 'pending'): ?> bg-yellow-100 text-yellow-800
                        <?php elseif($feedback->status == 'reviewed'): ?> bg-blue-100 text-blue-800
                        <?php else: ?> bg-green-100 text-green-800
                        <?php endif; ?>">
                        <?php echo e(ucfirst($feedback->status)); ?>

                    </span>
                </div>

                <!-- Rating -->
                <?php if($feedback->rating): ?>
                <div class="mb-4 pb-4 border-b border-gray-200">
                    <p class="text-sm font-medium text-gray-700 mb-2">Rating</p>
                    <div class="flex items-center">
                        <span class="text-2xl text-yellow-400"><?php echo e(str_repeat('⭐', $feedback->rating)); ?></span>
                        <span class="ml-3 text-lg font-semibold text-gray-700"><?php echo e($feedback->rating); ?> out of 5</span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Feedback Type -->
                <div class="mb-4 pb-4 border-b border-gray-200">
                    <p class="text-sm font-medium text-gray-700 mb-2">Feedback Type</p>
                    <span class="px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-800">
                        <?php echo e(ucfirst($feedback->feedback_type)); ?>

                    </span>
                </div>

                <!-- Feedback Content -->
                <div class="mb-6">
                    <p class="text-sm font-medium text-gray-700 mb-3">Feedback Message</p>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-800 leading-relaxed whitespace-pre-line"><?php echo e($feedback->feedback); ?></p>
                    </div>
                </div>
            </div>

            <!-- Admin Response -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Admin Response</h3>
                
                <?php if($feedback->admin_response): ?>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                        <p class="text-sm font-medium text-green-800 mb-2">Previous Response</p>
                        <p class="text-gray-700 whitespace-pre-line"><?php echo e($feedback->admin_response); ?></p>
                        <?php if($feedback->reviewed_at): ?>
                            <p class="text-xs text-gray-500 mt-2">
                                Reviewed by <?php echo e($feedback->reviewer_name ?? 'Admin'); ?> on <?php echo e(\Carbon\Carbon::parse($feedback->reviewed_at)->format('M d, Y \a\t h:i A')); ?>

                            </p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('admin.ojt.feedback.update', $feedback->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500">
                            <option value="pending" <?php echo e($feedback->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="reviewed" <?php echo e($feedback->status == 'reviewed' ? 'selected' : ''); ?>>Reviewed</option>
                            <option value="resolved" <?php echo e($feedback->status == 'resolved' ? 'selected' : ''); ?>>Resolved</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Response Message</label>
                        <textarea name="admin_response" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" placeholder="Enter your response to the student..."><?php echo e($feedback->admin_response); ?></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition">
                            Update Response
                        </button>
                        <button type="button" onclick="deleteFeedback()" class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700 transition">
                            Delete Feedback
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar - Student & Office Info -->
        <div class="space-y-6">
            <!-- Student Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Student Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-medium text-gray-900"><?php echo e($feedback->fname); ?> <?php echo e($feedback->lname); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Student ID</p>
                        <p class="font-medium text-gray-900"><?php echo e($feedback->student_number); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium text-gray-900"><?php echo e($feedback->email ?? 'N/A'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">OJT Status</p>
                        <span class="inline-block px-2 py-1 text-xs font-medium rounded-full 
                            <?php if($feedback->ojt_status == 'Ongoing'): ?> bg-green-100 text-green-800
                            <?php elseif($feedback->ojt_status == 'Completed'): ?> bg-blue-100 text-blue-800
                            <?php else: ?> bg-gray-100 text-gray-800
                            <?php endif; ?>">
                            <?php echo e($feedback->ojt_status ?? 'N/A'); ?>

                        </span>
                    </div>
                </div>
            </div>

            <!-- Office Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Office Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Office Name</p>
                        <p class="font-medium text-gray-900"><?php echo e($feedback->office_name ?? 'Not Assigned'); ?></p>
                    </div>
                    <?php if($feedback->office_address): ?>
                    <div>
                        <p class="text-sm text-gray-600">Address</p>
                        <p class="font-medium text-gray-900"><?php echo e($feedback->office_address); ?></p>
                    </div>
                    <?php endif; ?>
                    <div>
                        <p class="text-sm text-gray-600">Supervisor</p>
                        <p class="font-medium text-gray-900"><?php echo e($feedback->supervisor_fname ?? 'Not Assigned'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="<?php echo e(route('students.personal.index')); ?>" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                        View Student Profile
                    </a>
                    <?php if($feedback->office_name): ?>
                    <a href="<?php echo e(route('admin.offices')); ?>" class="block w-full text-center bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition">
                        View Office Details
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deleteFeedback() {
    if (confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
        fetch('<?php echo e(route('admin.ojt.feedback.delete', $feedback->id)); ?>', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '<?php echo e(route('admin.ojt.feedback')); ?>';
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\admin\feedback_view.blade.php ENDPATH**/ ?>