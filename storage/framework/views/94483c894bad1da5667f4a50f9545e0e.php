<?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr class="hover:bg-gray-50 transition-colors duration-200 student-row" 
    data-student-name="<?php echo e(strtolower(($student->schoolInformation->personalInformation->fname ?? '') . ' ' . ($student->schoolInformation->personalInformation->lname ?? ''))); ?>"
    data-student-id="<?php echo e(strtolower($student->student_id ?? '')); ?>"
    data-course="<?php echo e(strtolower($student->schoolInformation->course ?? '')); ?>">
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-4 shadow-sm">
                <span class="text-white font-semibold text-sm">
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
                    <?php echo e($student->student_id); ?>

                </div>
            </div>
        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="text-sm font-medium text-gray-900"><?php echo e($student->schoolInformation->course ?? 'N/A'); ?></div>
        <div class="text-sm text-gray-500 flex items-center">
            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
            </svg>
            <?php echo e($student->schoolInformation->year_level ?? 'N/A'); ?>

        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center text-sm text-gray-900">
            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <?php echo e($student->assigned_office); ?>

        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
            <?php if($student->ojt_status == 'Completed'): ?> bg-green-100 text-green-800
            <?php elseif($student->ojt_status == 'Ongoing'): ?> bg-blue-100 text-blue-800
            <?php elseif($student->ojt_status == 'Pending'): ?> bg-yellow-100 text-yellow-800
            <?php else: ?> bg-gray-100 text-gray-800 <?php endif; ?>">
            <?php if($student->ojt_status == 'Completed'): ?>
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            <?php elseif($student->ojt_status == 'Ongoing'): ?>
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            <?php elseif($student->ojt_status == 'Pending'): ?>
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            <?php endif; ?>
            <?php echo e($student->ojt_status); ?>

        </span>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <?php
            $progress = $student->required_ojt_hours > 0 ? ($student->hours_rendered / $student->required_ojt_hours) * 100 : 0;
        ?>
        <div class="flex items-center">
            <div class="w-20 bg-gray-200 rounded-full h-2 mr-3">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full transition-all duration-300" style="width: <?php echo e(min($progress, 100)); ?>%"></div>
            </div>
            <span class="text-sm font-medium text-gray-700"><?php echo e(number_format($progress, 1)); ?>%</span>
        </div>
        <div class="text-xs text-gray-500 mt-1 flex items-center">
            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <?php echo e($student->hours_rendered); ?>/<?php echo e($student->required_ojt_hours); ?> hrs
        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <div class="flex items-center space-x-3">
            <!-- View Icon -->
            <a href="<?php echo e(route('supervisor.students.show', $student->ojt_id)); ?>" 
               class="text-blue-600 hover:text-blue-800 transition-colors duration-200"
               title="View Details">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
            </a>
            
            <!-- Edit Icon -->
            <button onclick="editStudent('<?php echo e($student->schoolInformation->personalInformation->per_id ?? $student->ojt_id); ?>')" 
                    class="text-orange-600 hover:text-orange-800 transition-colors duration-200"
                    title="Edit Student">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </button>
            
            <!-- Print DTR Icon -->
            <button onclick="printStudentDTR('<?php echo e($student->schoolInformation->personalInformation->per_id ?? $student->ojt_id); ?>')" 
                    class="text-green-600 hover:text-green-800 transition-colors duration-200"
                    title="Print DTR">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H8v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
            </button>
            
            <!-- Delete Icon -->
            <button onclick="deleteStudent('<?php echo e($student->schoolInformation->personalInformation->per_id ?? $student->ojt_id); ?>', '<?php echo e($student->schoolInformation->personalInformation->fname ?? 'Student'); ?> <?php echo e($student->schoolInformation->personalInformation->lname ?? ''); ?>')" 
                    class="text-red-600 hover:text-red-800 transition-colors duration-200"
                    title="Delete Student">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </button>
        </div>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\supervisor\partials\students_table.blade.php ENDPATH**/ ?>