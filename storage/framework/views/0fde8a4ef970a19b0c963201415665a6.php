<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Demo Videos - NGIPA Admin</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">

<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <h1 class="text-xl font-semibold text-slate-900">
                <i class="fas fa-video mr-2 text-slate-600"></i>Manage Demo Videos
            </h1>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-slate-600 hover:text-slate-900 text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <?php if(session('success')): ?>
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i><?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <i class="fas fa-exclamation-circle mr-2"></i><?php echo e($errors->first()); ?>

    </div>
    <?php endif; ?>

    <p class="text-slate-500 mb-8 text-sm">
        Upload one <code class="bg-slate-100 px-1 rounded">.mp4</code> video per role. It will appear at the top of that role's demo walkthrough page. Max file size: 200MB.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $labels = [
                'student' => ['OJT Student', 'blue', 'user-graduate'],
                'coordinator' => ['Coordinator', 'green', 'user-tie'],
                'supervisor' => ['Supervisor', 'purple', 'user-check'],
                'hte' => ['HTE Admin', 'indigo', 'building'],
                'admin' => ['System Admin', 'red', 'shield-alt'],
            ];
            [$label, $color, $icon] = $labels[$role];
        ?>
        <div class="bg-white rounded-lg border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-<?php echo e($color); ?>-100 text-<?php echo e($color); ?>-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-<?php echo e($icon); ?>"></i>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-900"><?php echo e($label); ?></h2>
                    <p class="text-xs text-slate-500">Role: <code><?php echo e($role); ?></code></p>
                </div>
            </div>

            <?php if($videos[$role]): ?>
            <div class="mb-4">
                <video controls class="w-full rounded-lg border border-gray-200" style="max-height:180px" preload="metadata">
                    <source src="<?php echo e($videos[$role]); ?>" type="video/mp4">
                </video>
                <form method="POST" action="<?php echo e(route('admin.demo.videos.delete', $role)); ?>" class="mt-2"
                      onsubmit="return confirm('Delete the <?php echo e($label); ?> demo video?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                        <i class="fas fa-trash mr-1"></i>Remove video
                    </button>
                </form>
            </div>
            <?php else: ?>
            <div class="mb-4 bg-slate-50 border border-dashed border-slate-300 rounded-lg p-4 text-center text-slate-400 text-sm">
                <i class="fas fa-film text-2xl mb-1 block"></i>No video uploaded yet
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.demo.videos.upload')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="role" value="<?php echo e($role); ?>">
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    <?php echo e($videos[$role] ? 'Replace video' : 'Upload video'); ?>

                </label>
                <input type="file" name="video" accept="video/mp4,video/webm,video/ogg"
                       class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-<?php echo e($color); ?>-50 file:text-<?php echo e($color); ?>-700 hover:file:bg-<?php echo e($color); ?>-100 mb-3">
                <button type="submit"
                        class="w-full py-2 px-4 bg-<?php echo e($color); ?>-600 hover:bg-<?php echo e($color); ?>-700 text-white text-sm font-medium rounded-lg transition">
                    <i class="fas fa-upload mr-2"></i>Upload
                </button>
            </form>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700">
        <i class="fas fa-info-circle mr-2"></i>
        Videos are stored in <code class="bg-blue-100 px-1 rounded">public/videos/demo/{role}.mp4</code>.
        The video shows on the first step of each role's demo page at <a href="<?php echo e(route('demo.index')); ?>" class="underline" target="_blank">/demo</a>.
    </div>
</div>

</body>
</html>
<?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\demo\manage-videos.blade.php ENDPATH**/ ?>