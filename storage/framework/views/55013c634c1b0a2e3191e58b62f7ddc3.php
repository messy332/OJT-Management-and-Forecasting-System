<?php $__env->startSection('content'); ?>
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">System Role Hierarchy</h2>
                            <p class="text-gray-600 mt-1">Manage user roles and permissions in the OJT monitoring system</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Hierarchy Visualization -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Role Hierarchy & Workflow
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Admin Level -->
                    <div class="text-center">
                        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-red-600 mb-2">ADMIN</h4>
                        <p class="text-sm text-gray-600 mb-3">Level 4 - Highest Authority</p>
                        <div class="bg-red-50 p-3 rounded-lg text-left">
                            <p class="text-xs text-red-800 font-medium mb-2">Responsibilities:</p>
                            <ul class="text-xs text-red-700 space-y-1">
                                <li>• Manage all system accounts</li>
                                <li>• Configure system permissions</li>
                                <li>• Override any action</li>
                                <li>• System-wide configuration</li>
                            </ul>
                        </div>
                        <div class="mt-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                                <?php echo e(\App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'super_admin'))->count()); ?> Users
                            </span>
                        </div>
                    </div>

                    <!-- Coordinator Level -->
                    <div class="text-center">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-blue-600 mb-2">COORDINATOR</h4>
                        <p class="text-sm text-gray-600 mb-3">Level 3 - Management</p>
                        <div class="bg-blue-50 p-3 rounded-lg text-left">
                            <p class="text-xs text-blue-800 font-medium mb-2">Responsibilities:</p>
                            <ul class="text-xs text-blue-700 space-y-1">
                                <li>• Assign supervisors to offices</li>
                                <li>• Oversee supervisor performance</li>
                                <li>• Manage student placements</li>
                                <li>• Generate reports</li>
                            </ul>
                        </div>
                        <div class="mt-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                <?php echo e(\App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'coordinator'))->count()); ?> Users
                            </span>
                        </div>
                    </div>

                    <!-- Supervisor Level -->
                    <div class="text-center">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-green-600 mb-2">SUPERVISOR</h4>
                        <p class="text-sm text-gray-600 mb-3">Level 2 - Direct Oversight</p>
                        <div class="bg-green-50 p-3 rounded-lg text-left">
                            <p class="text-xs text-green-800 font-medium mb-2">Responsibilities:</p>
                            <ul class="text-xs text-green-700 space-y-1">
                                <li>• Monitor student attendance</li>
                                <li>• Manage evaluations</li>
                                <li>• Update student reports</li>
                                <li>• Approve attendance records</li>
                            </ul>
                        </div>
                        <div class="mt-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                <?php echo e(\App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'supervisor'))->count()); ?> Users
                            </span>
                        </div>
                    </div>

                    <!-- Student Level -->
                    <div class="text-center">
                        <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-yellow-600 mb-2">STUDENT</h4>
                        <p class="text-sm text-gray-600 mb-3">Level 1 - OJT Trainee</p>
                        <div class="bg-yellow-50 p-3 rounded-lg text-left">
                            <p class="text-xs text-yellow-800 font-medium mb-2">Responsibilities:</p>
                            <ul class="text-xs text-yellow-700 space-y-1">
                                <li>• Log daily attendance</li>
                                <li>• Complete assigned tasks</li>
                                <li>• Submit required reports</li>
                                <li>• View own records</li>
                            </ul>
                        </div>
                        <div class="mt-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                <?php echo e(\App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'ojt_student'))->count()); ?> Users
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Workflow Arrows -->
                <div class="flex justify-center items-center mt-8 space-x-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-gray-600">Workflow Direction:</span>
                        <div class="flex items-center space-x-1">
                            <span class="text-red-600 font-bold">ADMIN</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            <span class="text-blue-600 font-bold">COORDINATOR</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            <span class="text-green-600 font-bold">SUPERVISOR</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                            <span class="text-yellow-600 font-bold">STUDENT</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Management Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- User Management -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                            </svg>
                            User Management
                        </h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Manage user accounts and role assignments</p>
                    <a href="<?php echo e(route('admin.users')); ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Manage Users
                    </a>
                </div>
            </div>

            <!-- Assignment Management -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            Assignments
                        </h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-4">Manage supervisor and student assignments</p>
                    <a href="<?php echo e(route('coordinator.assignments.index')); ?>" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                        </svg>
                        View Assignments
                    </a>
                </div>
            </div>


        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/admin/role_hierarchy.blade.php ENDPATH**/ ?>