<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Student Tasks</h1>
                <a href="<?php echo e(route('admin.tasks')); ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Tasks
                </a>
            </div>

            <?php if($student): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Tasks for <?php echo e($student->fname); ?> <?php echo e($student->lname); ?> (<?php echo e($student->student_id); ?>)
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php if($tasks->count() > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Task</th>
                                            <th>Assigned By</th>
                                            <th>Priority</th>
                                            <th>Status</th>
                                            <th>Deadline</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo e($task->title); ?></strong>
                                                    <?php if($task->description): ?>
                                                        <br><small class="text-muted"><?php echo e(Str::limit($task->description, 100)); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo e($task->assigned_by); ?></td>
                                                <td>
                                                    <span class="badge badge-<?php echo e($task->priority == 'High' ? 'danger' : ($task->priority == 'Medium' ? 'warning' : 'info')); ?>">
                                                        <?php echo e($task->priority); ?>

                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-<?php echo e($task->status == 'Completed' ? 'success' : 
                                                        ($task->status == 'In Progress' ? 'info' : 'secondary')); ?>">
                                                        <?php echo e($task->status); ?>

                                                    </span>
                                                </td>
                                                <td>
                                                    <?php echo e(\Carbon\Carbon::parse($task->deadline)->timezone('Asia/Manila')->format('F j, Y g:i A')); ?>

                                                    <?php if(\Carbon\Carbon::parse($task->deadline)->isPast() && $task->status != 'Completed'): ?>
                                                        <br><small class="text-danger">Overdue</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?php echo e(route('supervisor.tasks.show', $task->id)); ?>" 
                                                       class="btn btn-sm btn-outline-primary" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center">
                                <?php echo e($tasks->links()); ?>

                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-tasks fa-3x mb-3"></i>
                                <p>No tasks assigned to this student yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Student not found.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\admin\student_tasks.blade.php ENDPATH**/ ?>