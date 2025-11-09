<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">My Students</h2>
                            <p class="text-gray-600 mt-1">Manage and monitor your assigned OJT students</p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="<?php echo e(route('students.personal.index')); ?>#add-student" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200 hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add New Student
                        </a>
                    </div>
                </div>

                <?php if($students->count() > 0): ?>
                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-blue-600">Total Students</p>
                                    <p class="text-2xl font-bold text-blue-900"><?php echo e($students->total()); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-green-600">Active</p>
                                    <p class="text-2xl font-bold text-green-900"><?php echo e($students->where('ojt_status', 'Ongoing')->count()); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-purple-600">Completed</p>
                                    <p class="text-2xl font-bold text-purple-900"><?php echo e($students->where('ojt_status', 'Completed')->count()); ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-yellow-600">Pending</p>
                                    <p class="text-2xl font-bold text-yellow-900"><?php echo e($students->where('ojt_status', 'Pending')->count()); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Print Controls -->
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 space-y-4 sm:space-y-0">
                        <div class="flex items-center space-x-4 w-full sm:w-auto">
                            <div class="relative flex-1 sm:flex-initial">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" 
                                       id="studentSearch" 
                                       class="block w-full sm:w-80 pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                                       placeholder="Search by name, ID, or course...">
                            </div>
                            <button onclick="clearSearch()" 
                                    class="px-3 py-2 text-gray-500 hover:text-gray-700 transition-colors duration-200"
                                    title="Clear search">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="text-sm text-gray-500">
                                <span id="filteredCount"><?php echo e($students->count()); ?></span> of <?php echo e($students->total()); ?> students
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200" id="studentsTable">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Office</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="studentsTableBody">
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
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        <?php echo e($students->links()); ?>

                    </div>
                <?php else: ?>
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Students Assigned</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">You don't have any students assigned to you yet. Students will appear here once they are assigned to your supervision.</p>
                        <div class="flex justify-center space-x-4">
                            <a href="<?php echo e(route('students.personal.create')); ?>" 
                               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-200 hover:scale-105">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add New Student
                            </a>
                            <a href="<?php echo e(route('supervisor.dashboard')); ?>" 
                               class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.student-row {
    transition: all 0.3s ease;
}

.student-row:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.action-button {
    transition: all 0.2s ease;
}

.action-button:hover {
    transform: scale(1.05);
}

/* Search input focus styles */
#studentSearch:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    border-color: #3b82f6;
}

/* Loading state for buttons */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Action icons styling */
.action-icon {
    transition: all 0.2s ease-in-out;
    cursor: pointer;
}

.action-icon:hover {
    transform: scale(1.1);
}

.action-icon:active {
    transform: scale(0.95);
}

.action-icon:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .action-icon svg {
        width: 20px;
        height: 20px;
    }
    
    .action-icon {
        padding: 8px;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('studentSearch');
    const studentsTableBody = document.getElementById('studentsTableBody');
    const filteredCount = document.getElementById('filteredCount');
    let searchTimeout;
    
    // Live search functionality with debouncing
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
            // Set new timeout for debounced search
            searchTimeout = setTimeout(() => {
                if (searchTerm.length === 0) {
                    // Show all rows if search is empty
                    const rows = studentsTableBody.querySelectorAll('.student-row');
                    rows.forEach(row => {
                        row.style.display = '';
                    });
                    if (filteredCount) {
                        filteredCount.textContent = rows.length;
                    }
                } else {
                    // Filter rows based on search term
                    const rows = studentsTableBody.querySelectorAll('.student-row');
                    let visibleCount = 0;
                    
                    rows.forEach(row => {
                        const studentName = row.getAttribute('data-student-name') || '';
                        const studentId = row.getAttribute('data-student-id') || '';
                        const course = row.getAttribute('data-course') || '';
                        
                        const isVisible = studentName.includes(searchTerm) || 
                                        studentId.includes(searchTerm) || 
                                        course.includes(searchTerm);
                        
                        if (isVisible) {
                            row.style.display = '';
                            visibleCount++;
                        } else {
                            row.style.display = 'none';
                        }
                    });
                    
                    if (filteredCount) {
                        filteredCount.textContent = visibleCount;
                    }
                }
            }, 300); // 300ms debounce delay
        });
    }
});

// Clear search function
function clearSearch() {
    const searchInput = document.getElementById('studentSearch');
    const studentsTableBody = document.getElementById('studentsTableBody');
    const filteredCount = document.getElementById('filteredCount');
    
    if (searchInput) {
        searchInput.value = '';
        const rows = studentsTableBody.querySelectorAll('.student-row');
        rows.forEach(row => {
            row.style.display = '';
        });
        
        if (filteredCount) {
            filteredCount.textContent = rows.length;
        }
    }
}

// Print student DTR function
function printStudentDTR(perId) {
    try {
        // Show loading state
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        const originalColor = button.className;
        
        button.classList.add('opacity-50', 'cursor-not-allowed');
        button.disabled = true;
        button.innerHTML = '<svg class="w-6 h-6 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
        
        // Open DTR print page in new window
        const printUrl = `<?php echo e(route('students.dtr.print', ':id')); ?>`.replace(':id', perId);
        const printWindow = window.open(printUrl, '_blank', 'width=900,height=700,scrollbars=yes,resizable=yes,menubar=no,toolbar=no,status=no');
        
        // Reset button state after a short delay
        setTimeout(() => {
            button.classList.remove('opacity-50', 'cursor-not-allowed');
            button.disabled = false;
            button.innerHTML = originalContent;
        }, 1500);
        
        // Focus on print window if it opened successfully
        if (printWindow) {
            printWindow.focus();
        } else {
            alert('Pop-up blocked! Please allow pop-ups for this site to print DTR.');
        }
    } catch (error) {
        console.error('Error printing DTR:', error);
        alert('Error opening print window. Please try again.');
    }
}

// Edit student function
function editStudent(perId) {
    try {
        // Show loading state
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        
        button.classList.add('opacity-50', 'cursor-not-allowed');
        button.disabled = true;
        button.innerHTML = '<svg class="w-6 h-6 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
        
        // Redirect to edit page
        const editUrl = `<?php echo e(route('students.edit', ':id')); ?>`.replace(':id', perId);
        window.location.href = editUrl;
    } catch (error) {
        console.error('Error navigating to edit page:', error);
        alert('Error opening edit page. Please try again.');
        
        // Reset button state on error
        const button = event.target.closest('button');
        button.classList.remove('opacity-50', 'cursor-not-allowed');
        button.disabled = false;
        button.innerHTML = originalContent;
    }
}

// Delete student function with confirmation
function deleteStudent(perId, studentName) {
    // Create a more user-friendly confirmation dialog
    const confirmMessage = `⚠️ Delete Student Confirmation\n\nAre you sure you want to delete "${studentName}"?\n\nThis will permanently remove:\n• Personal information\n• Academic records\n• Attendance history\n• All related data\n\nThis action cannot be undone!`;
    
    if (confirm(confirmMessage)) {
        // Show loading state on button
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.classList.add('loading');
        button.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
        
        // Create a form to submit DELETE request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?php echo e(route('students.destroy', ':id')); ?>`.replace(':id', perId);
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '<?php echo e(csrf_token()); ?>';
        form.appendChild(csrfToken);
        
        // Add method spoofing for DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// AJAX function for dynamic updates (optional enhancement)
function refreshStudentRow(ojtId) {
    fetch(`<?php echo e(route('supervisor.students.show', ':id')); ?>`.replace(':id', ojtId), {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        // Update the specific row with new data
        // This would require additional backend support
        console.log('Student data refreshed:', data);
    })
    .catch(error => {
        console.error('Error refreshing student data:', error);
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/supervisor/students.blade.php ENDPATH**/ ?>