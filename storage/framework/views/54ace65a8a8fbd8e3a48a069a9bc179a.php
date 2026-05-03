

<?php $__env->startSection('content'); ?>
<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2l1-12M10 12v4m4-4v4"/>
                    </svg>
                    Archive
                </h1>
                <p class="text-sm text-gray-500 mt-1">Deleted records — restore or permanently remove them.</p>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <div class="flex gap-2 mb-6 flex-wrap">
            <?php $__currentLoopData = [
                'students'   => ['label' => 'Students',   'icon' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z'],
                'users'      => ['label' => 'Users',      'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0Zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0Z'],
                'attendance' => ['label' => 'Attendance', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
                'tasks'      => ['label' => 'Tasks',      'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                'offices'    => ['label' => 'Offices',    'icon' => 'M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('admin.archive', ['type' => $key])); ?>"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium transition-colors
                          <?php echo e($type === $key ? 'bg-gray-900 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'); ?>">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($tab['icon']); ?>"/>
                    </svg>
                    <?php echo e($tab['label']); ?>

                    <?php if($counts[$key] > 0): ?>
                        <span class="ml-1 px-1.5 py-0.5 text-xs rounded-full <?php echo e($type === $key ? 'bg-white text-gray-900' : 'bg-red-100 text-red-700'); ?>">
                            <?php echo e($counts[$key]); ?>

                        </span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <?php if($data->count() === 0): ?>
                <div class="py-16 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2l1-12"/>
                    </svg>
                    <p class="text-gray-500 text-sm">No archived <?php echo e($type); ?> found.</p>
                </div>
            <?php else: ?>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <?php if($type === 'students'): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <?php elseif($type === 'users'): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                            <?php elseif($type === 'attendance'): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <?php elseif($type === 'tasks'): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <?php elseif($type === 'offices'): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Office Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <?php endif; ?>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deleted</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <?php if($type === 'students'): ?>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($record->fname); ?> <?php echo e($record->lname); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($record->student_id); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($record->email ?? '—'); ?></td>
                            <?php elseif($type === 'users'): ?>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($record->name); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($record->email); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($record->role?->name ?? '—'); ?></td>
                            <?php elseif($type === 'attendance'): ?>
                                <td class="px-6 py-4 text-sm text-gray-900"><?php echo e($record->student_id); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($record->date); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                        <?php echo e($record->daily_status === 'Present' ? 'bg-green-100 text-green-700' :
                                           ($record->daily_status === 'Late' ? 'bg-yellow-100 text-yellow-700' :
                                           ($record->daily_status === 'Absent' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700'))); ?>">
                                        <?php echo e($record->daily_status); ?>

                                    </span>
                                </td>
                            <?php elseif($type === 'tasks'): ?>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($record->title); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($record->student_id); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700"><?php echo e($record->status); ?></span>
                                </td>
                            <?php elseif($type === 'offices'): ?>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($record->name); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($record->address ?? '—'); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700"><?php echo e($record->status ?? '—'); ?></span>
                                </td>
                            <?php endif; ?>

                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php echo e($record->deleted_at->diffForHumans()); ?>

                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    
                                    <form method="POST" action="<?php echo e(route('admin.archive.restore', [$type, $record->getKey()])); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit"
                                                title="Restore"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-xs font-medium transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                            Restore
                                        </button>
                                    </form>

                                    
                                    <form method="POST"
                                          action="<?php echo e(route('admin.archive.force-delete', [$type, $record->getKey()])); ?>"
                                          onsubmit="return confirm('Permanently delete this record? This cannot be undone.')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                title="Permanently Delete"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg text-xs font-medium transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>

                <?php if($data->hasPages()): ?>
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <?php echo e($data->links()); ?>

                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/admin/archive.blade.php ENDPATH**/ ?>