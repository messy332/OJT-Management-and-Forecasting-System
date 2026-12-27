<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>NextGen</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/animations.css')); ?>">

    <!-- NProgress — page load progress bar -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"></script>
    <script>
        NProgress.configure({ showSpinner: false, speed: 300, minimum: 0.1 });
        // Start bar immediately when any link/form navigates away
        document.addEventListener('DOMContentLoaded', function () {
            document.addEventListener('click', function (e) {
                const a = e.target.closest('a[href]');
                if (a && !a.target && !a.href.startsWith('#') && !a.href.startsWith('javascript')
                    && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
                    NProgress.start();
                }
            });
            document.addEventListener('submit', function () { NProgress.start(); });
            // Stop on full page load (back/forward cache)
            window.addEventListener('pageshow', function () { NProgress.done(); });
        });
        // Stop when page is done
        window.addEventListener('load', function () { NProgress.done(); });
    </script>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen bg-transparent pl-56 pb-20 pt-4 page-transition">
        <nav class="bg-slate-50 fixed top-0 left-0 h-screen w-56 z-50 overflow-y-auto text-black animate-fade-in-left border-black">
            <div class="h-full flex flex-col">
                <div class="px-4 py-3 flex items-center space-x-3">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-3 rtl:space-x-reverse">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                        <!-- <img src="<?php echo e(asset('images/logo.png')); ?>" class="h-12 object-contain drop-shadow-md saturate-150 contrast-125" alt="Logo" /> -->
                        <span class="text-xl font-semibold whitespace-nowrap"><span class="text-blue-700">Next</span><span class="text-green-700">Gen</span></span>
                    </a>
                </div>
                <div class="px-2 mt-2">
                    <ul class="space-y-1">
                        <?php if(Auth::user()->isSuperAdmin()): ?>
                            <!-- ?? Admin Dashboard -->
                            <li class="pt-2">
                                <div
                                    class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">
                                    Admin Dashboard
                                </div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('admin.dashboard')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <!-- ?? User & Student Management -->
                            <li class="pt-2">
                                <div
                                    class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">
                                    User & Student Management
                                </div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('admin.users')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('admin.users') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span>Manage Users</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('students.personal.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('students.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                                    </svg>
                                    <span>Manage OJT</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('admin.offices')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('admin.offices') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                                    </svg>
                                    <span>Manage Offices</span>
                                </a>
                            </li>

                            <!-- Reports & Monitoring -->
                            <li class="pt-2">
                                <div
                                    class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">
                                    Reports & Monitoring
                                </div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('admin.scanner')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('admin.scanner') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 7.5h10.5m-10.5 4.5h7.5m-7.5 4.5h10.5M5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25V6.75A2.25 2.25 0 0 1 5.25 4.5Z" />
                                    </svg>
                                    <span>Manage Scanner</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('admin.tasks')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('admin.tasks*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    <span>Manage All Tasks</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('admin.attendance')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('admin.attendance') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 8.25h18M4.5 9.75v8.25A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18V9.75M8.25 13.5h3.75" />
                                    </svg>
                                    <span>Manage OJT Attendance</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.student-supervisor.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7.5 3.75h9A2.25 2.25 0 0 1 18.75 6v12A2.25 2.25 0 0 1 16.5 20.25h-9A2.25 2.25 0 0 1 5.25 18V6A2.25 2.25 0 0 1 7.5 3.75Zm1.5 4.5h6m-6 3h6m-6 3h3" />
                                    </svg>
                                    <span>Manage Supervisor Feedback</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.supervisor-student.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.supervisor-student.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952m-7.5.58v-.582c0-1.386-.416-2.671-1.13-3.742m0 0A5.996 5.996 0 0 0 12 12.75a5.996 5.996 0 0 0-1.116.104m2.232 0a5.996 5.996 0 0 1 1.116 0m-2.232 0A5.996 5.996 0 0 0 10.884 15m0 0A6 6 0 0 0 9.75 18.546v.582m1.134-4.128a5.985 5.985 0 0 0-1.134 3.546m2.25-9.796A3 3 0 1 1 12 3a3 3 0 0 1 0 6Z" />
                                    </svg>
                                    <span>Manage OJT Performance</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('admin.archive')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('admin.archive*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8l1 12a2 2 0 002 2h8a2 2 0 002-2l1-12M10 12v4m4-4v4" />
                                    </svg>
                                    <span>Archive</span>
                                </a>
                            </li>

                        <?php elseif(Auth::user()->isHteAdmin()): ?>
                            <!-- HTE Admin Navigation -->
                            <li class="pt-2">
                                <div
                                    class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">
                                    HTE Admin Dashboard
                                </div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('hte.dashboard')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('hte.dashboard') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <!-- User & Student Management -->
                            <li class="pt-2">
                                <div
                                    class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">
                                    User & Student Management
                                </div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('students.personal.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('students.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                                    </svg>
                                    <span>Manage OJT Record</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('hte.offices')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('hte.offices') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                                    </svg>
                                    <span>Manage Offices</span>
                                </a>
                            </li>

                            <!-- Reports & Monitoring -->
                            <li class="pt-2">
                                <div
                                    class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">
                                    Reports & Monitoring
                                </div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('hte.scanner')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('hte.scanner') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 7.5h10.5m-10.5 4.5h7.5m-7.5 4.5h10.5M5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25V6.75A2.25 2.25 0 0 1 5.25 4.5Z" />
                                    </svg>
                                    <span>Manage Scanner</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('hte.tasks')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('hte.tasks*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    <span>View OJT Tasks</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('hte.attendance')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('hte.attendance', 'hte.attendance.*', 'hte.dtr.*', 'hte.student.attendance') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 8.25h18M4.5 9.75v8.25A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18V9.75M8.25 13.5h3.75" />
                                    </svg>
                                    <span>Manage OJT Attendance</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.student-supervisor.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7.5 3.75h9A2.25 2.25 0 0 1 18.75 6v12A2.25 2.25 0 0 1 16.5 20.25h-9A2.25 2.25 0 0 1 5.25 18V6A2.25 2.25 0 0 1 7.5 3.75Zm1.5 4.5h6m-6 3h6m-6 3h3" />
                                    </svg>
                                    <span>View Supervisor Feedback</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.supervisor-student.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.supervisor-student.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952m-7.5.58v-.582c0-1.386-.416-2.671-1.13-3.742m0 0A5.996 5.996 0 0 0 12 12.75a5.996 5.996 0 0 0-1.116.104m2.232 0a5.996 5.996 0 0 1 1.116 0m-2.232 0A5.996 5.996 0 0 0 10.884 15m0 0A6 6 0 0 0 9.75 18.546v.582m1.134-4.128a5.985 5.985 0 0 0-1.134 3.546m2.25-9.796A3 3 0 1 1 12 3a3 3 0 0 1 0 6Z" />
                                    </svg>
                                    <span>View Student Performance</span>
                                </a>
                            </li>
                        <?php elseif(Auth::user()->isCoordinator()): ?>

                        <!-- Coordinator Navigation -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">Coordinator Dashboard</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('coordinator.dashboard')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('coordinator.dashboard') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <!-- User & Student Management -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">User &amp; Student Management</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('coordinator.students')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('coordinator.students*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                                    </svg>
                                    <span>Manage Student Records</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('coordinator.offices')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('coordinator.offices*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                                    </svg>
                                    <span>View Offices</span>
                                </a>
                            </li>

                            <!-- Reports & Monitoring -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">Reports &amp; Monitoring</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('coordinator.tasks')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('coordinator.tasks*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <span>View OJT Tasks</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('coordinator.attendance')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('coordinator.attendance*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 8.25h18M4.5 9.75v8.25A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18V9.75M8.25 13.5h3.75" />
                                    </svg>
                                    <span>View OJT Attendance</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.student-supervisor.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7.5 3.75h9A2.25 2.25 0 0 1 18.75 6v12A2.25 2.25 0 0 1 16.5 20.25h-9A2.25 2.25 0 0 1 5.25 18V6A2.25 2.25 0 0 1 7.5 3.75Zm1.5 4.5h6m-6 3h6m-6 3h3" />
                                    </svg>
                                    <span>View Supervisor Evaluation</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.supervisor-student.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.supervisor-student.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952m-7.5.58v-.582c0-1.386-.416-2.671-1.13-3.742m0 0A5.996 5.996 0 0 0 12 12.75a5.996 5.996 0 0 0-1.116.104m2.232 0a5.996 5.996 0 0 1 1.116 0m-2.232 0A5.996 5.996 0 0 0 10.884 15m0 0A6 6 0 0 0 9.75 18.546v.582m1.134-4.128a5.985 5.985 0 0 0-1.134 3.546m2.25-9.796A3 3 0 1 1 12 3a3 3 0 0 1 0 6Z" />
                                    </svg>
                                    <span>Manage Student Performance</span>
                                </a>
                            </li>
                        <?php elseif(Auth::user()->isSupervisor()): ?>

                        <!-- Supervisor Navigation -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">Supervisor Dashboard</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('supervisor.dashboard')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('supervisor.dashboard') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <!-- User & Student Management -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">User &amp; Student Management</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('supervisor.students')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('supervisor.students*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                                    </svg>
                                    <span>Manage OJT Records</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('supervisor.office')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('supervisor.office') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                                    </svg>
                                    <span>View Offices</span>
                                </a>
                            </li>

                            <!-- Reports & Monitoring -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">Reports &amp; Monitoring</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('scanner.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('scanner.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 7.5h10.5m-10.5 4.5h7.5m-7.5 4.5h10.5M5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25V6.75A2.25 2.25 0 0 1 5.25 4.5Z" />
                                    </svg>
                                    <span>Manage Scanner</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('supervisor.tasks')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('supervisor.tasks*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    <span>Manage All Tasks</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('supervisor.attendance')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('supervisor.attendance*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 8.25h18M4.5 9.75v8.25A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18V9.75M8.25 13.5h3.75" />
                                    </svg>
                                    <span>Manage OJT Attendance</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.student-supervisor.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7.5 3.75h9A2.25 2.25 0 0 1 18.75 6v12A2.25 2.25 0 0 1 16.5 20.25h-9A2.25 2.25 0 0 1 5.25 18V6A2.25 2.25 0 0 1 7.5 3.75Zm1.5 4.5h6m-6 3h6m-6 3h3" />
                                    </svg>
                                    <span>View Supervisor Feedback</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.supervisor-student.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.supervisor-student.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952m-7.5.58v-.582c0-1.386-.416-2.671-1.13-3.742m0 0A5.996 5.996 0 0 0 12 12.75a5.996 5.996 0 0 0-1.116.104m2.232 0a5.996 5.996 0 0 1 1.116 0m-2.232 0A5.996 5.996 0 0 0 10.884 15m0 0A6 6 0 0 0 9.75 18.546v.582m1.134-4.128a5.985 5.985 0 0 0-1.134 3.546m2.25-9.796A3 3 0 1 1 12 3a3 3 0 0 1 0 6Z" />
                                    </svg>
                                    <span>Manage Student Performance</span>
                                </a>
                            </li>
                        <?php elseif(Auth::user()->isOjtStudent()): ?>

                        <!-- OJT Student Navigation -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">OJT Student Dashboard</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('ojt.dashboard')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('ojt.dashboard') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <!-- Reports & Monitoring -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">Reports &amp; Monitoring</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('ojt.tasks')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('ojt.tasks*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    <span>View Tasks</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('ojt.attendance')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('ojt.attendance*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 8.25h18M4.5 9.75v8.25A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18V9.75M8.25 13.5h3.75" />
                                    </svg>
                                    <span>View My Attendance</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.student-supervisor.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.student-supervisor.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M7.5 3.75h9A2.25 2.25 0 0 1 18.75 6v12A2.25 2.25 0 0 1 16.5 20.25h-9A2.25 2.25 0 0 1 5.25 18V6A2.25 2.25 0 0 1 7.5 3.75Zm1.5 4.5h6m-6 3h6m-6 3h3" />
                                    </svg>
                                    <span>Manage Supervisor Feedback</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('evaluations.supervisor-student.index')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('evaluations.supervisor-student.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952m-7.5.58v-.582c0-1.386-.416-2.671-1.13-3.742m0 0A5.996 5.996 0 0 0 12 12.75a5.996 5.996 0 0 0-1.116.104m2.232 0a5.996 5.996 0 0 1 1.116 0m-2.232 0A5.996 5.996 0 0 0 10.884 15m0 0A6 6 0 0 0 9.75 18.546v.582m1.134-4.128a5.985 5.985 0 0 0-1.134 3.546m2.25-9.796A3 3 0 1 1 12 3a3 3 0 0 1 0 6Z" />
                                    </svg>
                                    <span>View Student Performance</span>
                                </a>
                            </li>

                            <!-- Profile -->
                            <li class="pt-2">
                                <div class="px-3 text-xs uppercase tracking-wide text-slate-500 flex items-center gap-1">Profile</div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('ojt.profile.show')); ?>"
                                    class="flex items-center gap-3 py-2 px-3 rounded text-black hover:bg-slate-200 <?php echo e(request()->routeIs('ojt.profile.*') ? 'bg-slate-200' : ''); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                                    </svg>
                                    <span>Manage My Information</span>
                                </a>
                            </li>
                        <?php endif; ?>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <?php if(isset($header)): ?>
            <header class="bg-transparent text-slate-900">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    <?php echo e($header); ?>

                </div>
            </header>
        <?php endif; ?>

        <?php
            $routeName = request()->route()?->getName() ?? '';
            $quickSearchPlaceholder = 'Quick Search';

            if (Auth::user()->isSuperAdmin() || Auth::user()->isHteAdmin() || str_starts_with($routeName, 'admin.') || str_starts_with($routeName, 'hte.')) {
                $quickSearchPlaceholder = 'Search users, students, attendance, tasks, or offices';
            } elseif (Auth::user()->isCoordinator() || str_starts_with($routeName, 'coordinator.')) {
                $quickSearchPlaceholder = 'Search students, attendance, tasks, offices, or reports';
            } elseif (Auth::user()->isSupervisor() || str_starts_with($routeName, 'supervisor.')) {
                $quickSearchPlaceholder = 'Search students, attendance, tasks, office, or reports';
            } elseif (Auth::user()->isOjtStudent() || str_starts_with($routeName, 'ojt.')) {
                $quickSearchPlaceholder = 'Search attendance, tasks, requests, or profile';
            }
        ?>

        <?php if(
            (Auth::user()->isSuperAdmin() && (request()->routeIs('admin.*') || request()->routeIs('students.*') || request()->routeIs('evaluations.*'))) ||
            (Auth::user()->isHteAdmin() && (request()->routeIs('hte.*') || request()->routeIs('students.*') || request()->routeIs('evaluations.*'))) ||
            (Auth::user()->isCoordinator() && (request()->routeIs('coordinator.*') || request()->routeIs('evaluations.*'))) ||
            (Auth::user()->isSupervisor() && (request()->routeIs('supervisor.*') || request()->routeIs('students.*') || request()->routeIs('evaluations.*'))) ||
            (Auth::user()->isOjtStudent() && (request()->routeIs('ojt.*') || request()->routeIs('evaluations.*')))
        ): ?>
            <div class="px-4 sm:px-6 lg:px-8 mb-4">
                <div>
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex-1 max-w-3xl">
                                <form id="dashboardSearchForm" class="w-full"
                                    data-current-route="<?php echo e(request()->route()->getName()); ?>"
                                    data-user-role="<?php echo e(Auth::user()->isHteAdmin() ? 'hte' : (Auth::user()->isSuperAdmin() ? 'admin' : (Auth::user()->isCoordinator() ? 'coordinator' : (Auth::user()->isSupervisor() ? 'supervisor' : (Auth::user()->isOjtStudent() ? 'ojt' : 'admin'))))); ?>">
                                    <div class="flex w-full items-center rounded-2xl border border-black bg-white/90 px-4 py-3">
                                        <div class="pointer-events-none mr-3 shrink-0 text-black">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>
                                        <input type="text" id="dashboardSearch" name="search"
                                            value="<?php echo e(request('search')); ?>"
                                            placeholder="<?php echo e($quickSearchPlaceholder); ?>"
                                            class="block min-w-0 flex-1 border-0 bg-transparent p-0 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:outline-none focus:ring-0">
                                        <button type="button" id="voiceSearchBtn"
                                            class="ml-3 inline-flex h-8 w-8 shrink-0 items-center justify-center border-0 bg-transparent p-0 text-black shadow-none outline-none transition hover:text-slate-800 focus:outline-none focus:ring-0 disabled:cursor-not-allowed disabled:text-slate-300"
                                            aria-label="Start voice search" title="Search with voice">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 18.25a5.25 5.25 0 005.25-5.25v-1.5a.75.75 0 00-1.5 0V13a3.75 3.75 0 01-7.5 0v-1.5a.75.75 0 00-1.5 0V13A5.25 5.25 0 0012 18.25zm0 0V21m-3 0h6M12 3a2.25 2.25 0 00-2.25 2.25V13a2.25 2.25 0 104.5 0V5.25A2.25 2.25 0 0012 3z">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </form>
                                <p id="searchStatus" class="sr-only" aria-live="polite"></p>
                        </div>
                    <div x-data="notificationBell()" x-init="init()" class="relative flex items-center gap-3 self-end lg:self-auto">
                            
                            <div class="relative">
                                <button type="button" @click="toggle()"
                                    class="relative flex h-12 w-12 items-center justify-center rounded-2xl border border-white/80 bg-white/90 text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:text-slate-900">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9">
                                        </path>
                                    </svg>
                                </button>
                                
                                <span x-show="unread > 0" x-text="unread > 9 ? '9+' : unread"
                                    class="pointer-events-none absolute -top-1.5 -right-1.5 z-10 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white ring-2 ring-white"></span>

                                
                                <div x-show="open" @click.outside="open = false" x-transition x-cloak
                                    class="absolute right-0 top-14 z-50 w-80 rounded-2xl border border-slate-200 bg-white shadow-xl overflow-hidden">
                                    <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                                        <span class="text-sm font-semibold text-slate-800">Notifications</span>
                                        <button @click="markAllRead()" x-show="unread > 0"
                                            class="text-xs text-blue-600 hover:underline">Mark all read</button>
                                    </div>
                                    <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                        <template x-if="notifications.length === 0">
                                            <div class="px-4 py-6 text-center text-sm text-slate-400">No notifications yet</div>
                                        </template>
                                        <template x-for="n in notifications" :key="n.id">
                                            <div @click="markRead(n)" class="flex gap-3 px-4 py-3 cursor-pointer hover:bg-slate-50 transition"
                                                :class="n.read ? 'opacity-60' : ''">
                                                <div class="mt-0.5 flex-shrink-0">
                                                    <span class="flex h-2 w-2 rounded-full mt-1.5"
                                                        :class="n.read ? 'bg-slate-300' : 'bg-blue-500'"></span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-slate-800 truncate" x-text="n.title"></p>
                                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-2" x-text="n.message"></p>
                                                    <p class="text-xs text-slate-400 mt-1" x-text="n.time"></p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <button type="button" @click="settingsOpen = !settingsOpen"
                                class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/80 bg-white/90 text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:text-slate-900">
                               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                            </button>
                            <div x-show="settingsOpen" @click.outside="settingsOpen = false" x-transition x-cloak
                                class="absolute right-16 top-16 z-50 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                                <a href="<?php echo e(url('/help')); ?>"
                                    class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-black transition hover:bg-slate-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9.879 7.519a3 3 0 114.242 4.242l-.88.879A1.5 1.5 0 0012.75 14.25v.75m-.75 3h.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Help & Support</span>
                                </a>
                            </div>
                            <div class="relative">
                                <button type="button" @click="accountOpen = !accountOpen"
                                    class="flex h-12 items-center gap-2 rounded-2xl border border-white/80 bg-white/90 px-4 text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:text-slate-900">
                                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5.121 17.804A11.96 11.96 0 0112 15.75c2.469 0 4.763.746 6.879 2.054M15 11.25a3 3 0 11-6 0 3 3 0 016 0zM21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <span class="text-sm font-medium text-slate-700"><?php echo e(auth()->user()->name ?? 'Admin'); ?></span>
                                </button>
                                <div x-show="accountOpen" @click.outside="accountOpen = false" x-transition x-cloak
                                    class="absolute right-0 top-16 z-50 w-64 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                                    <div class="rounded-xl px-3 py-2">
                                        <div class="text-sm font-medium text-black"><?php echo e(auth()->user()->name ?? 'Admin'); ?></div>
                                        <div class="text-xs text-slate-500">Account</div>
                                    </div>
                                    <a href="<?php echo e(route('profile.edit')); ?>"
                                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-black transition hover:bg-slate-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0V21H4.5v-.882z" />
                                        </svg>
                                        <span>Profile</span>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit"
                                            class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-sm text-black transition hover:bg-slate-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                            </svg>
                                            <div>
                                                <div class="font-medium">Logout</div>
                                                <div class="text-xs text-slate-500">Safely log out</div>
                                            </div>
                                        </button>
                                    </form>
                    </div>
                </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Page Content -->
        <main>
            <?php echo $__env->yieldContent('content'); ?>
            <?php echo e($slot ?? ''); ?>

        </main>

        <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <script src="<?php echo e(asset('js/animations.js')); ?>"></script>
    <script>
        function notificationBell() {
            return {
                open: false,
                settingsOpen: false,
                accountOpen: false,
                notifications: [],
                unread: 0,
                init() {
                    this.fetchNotifications();
                    // Poll every 60 seconds
                    setInterval(() => this.fetchNotifications(), 60000);
                },
                fetchNotifications() {
                    fetch('<?php echo e(route("notifications.index")); ?>', {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        this.notifications = data.notifications;
                        this.unread = data.unread;
                    })
                    .catch(() => {});
                },
                toggle() {
                    this.open = !this.open;
                    if (this.open) {
                        this.settingsOpen = false;
                        this.accountOpen = false;
                    }
                },
                markRead(n) {
                    if (n.read) return;
                    fetch(`/notifications/${n.id}/read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(() => {
                        n.read = true;
                        this.unread = Math.max(0, this.unread - 1);
                    });
                },
                markAllRead() {
                    fetch('/notifications/read-all', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(() => {
                        this.notifications.forEach(n => n.read = true);
                        this.unread = 0;
                    });
                }
            };
        }
    </script>
    <script>
        // BACK NAVIGATION PREVENTION - NO INFINITE RELOAD
        (function() {
            'use strict';

            // Prevent back navigation by manipulating history
            function preventBack() {
                window.history.pushState(null, document.title, window.location.href);
            }

            // Execute on load
            preventBack();

            // Intercept popstate (back/forward button)
            window.addEventListener('popstate', function(event) {
                preventBack();
                // Stay on current page - do NOT reload
            });

            // Prevent keyboard shortcuts for navigation
            document.addEventListener('keydown', function(event) {
                // Alt+Left Arrow (back) or Alt+Right Arrow (forward)
                if (event.altKey && (event.keyCode === 37 || event.keyCode === 39)) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
                // Backspace (except in input fields)
                if (event.keyCode === 8 &&
                    event.target.tagName !== 'INPUT' &&
                    event.target.tagName !== 'TEXTAREA' &&
                    !event.target.isContentEditable) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }
            }, true);

        })();
    </script>

<!-- Global Popup System -->
<div id="popupOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div id="popupIconWrap" class="w-10 h-10 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                    <!-- icon injected by JS -->
                </div>
                <h3 id="popupTitle" class="text-lg font-semibold text-gray-900"></h3>
            </div>
            <p id="popupMessage" class="text-sm text-gray-600 mb-6"></p>
            <div id="popupActions" class="flex gap-3 justify-end"></div>
        </div>
    </div>
</div>

<script>
const _popup = {
    _resolve: null,

    _icons: {
        success: { bg: 'bg-green-100', svg: '<svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>' },
        error:   { bg: 'bg-red-100',   svg: '<svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' },
        warning: { bg: 'bg-yellow-100', svg: '<svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>' },
        confirm: { bg: 'bg-red-100',   svg: '<svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' },
        info:    { bg: 'bg-blue-100',  svg: '<svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' },
    },

    show(type, title, message, buttons) {
        const overlay = document.getElementById('popupOverlay');
        const icon = this._icons[type] || this._icons.info;
        document.getElementById('popupIconWrap').className = `w-10 h-10 rounded-full flex items-center justify-center mr-3 flex-shrink-0 ${icon.bg}`;
        document.getElementById('popupIconWrap').innerHTML = icon.svg;
        document.getElementById('popupTitle').textContent = title;
        document.getElementById('popupMessage').textContent = message;
        const actions = document.getElementById('popupActions');
        actions.innerHTML = '';
        buttons.forEach(btn => {
            const el = document.createElement('button');
            el.textContent = btn.label;
            el.className = btn.class;
            el.onclick = () => { this.close(); if (btn.onClick) btn.onClick(); };
            actions.appendChild(el);
        });
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
    },

    close() {
        const overlay = document.getElementById('popupOverlay');
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
    },

    alert(message, type = 'info', title = null) {
        const titles = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Notice' };
        return new Promise(resolve => {
            this.show(type, title || titles[type] || 'Notice', message, [
                { label: 'OK', class: 'px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors', onClick: resolve }
            ]);
        });
    },

    confirm(message, title = 'Confirm Action') {
        return new Promise(resolve => {
            this.show('confirm', title, message, [
                { label: 'Cancel', class: 'px-5 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors', onClick: () => resolve(false) },
                { label: 'Confirm', class: 'px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors', onClick: () => resolve(true) },
            ]);
        });
    }
};

// Close on backdrop click
document.getElementById('popupOverlay').addEventListener('click', function(e) {
    if (e.target === this) _popup.close();
});

// Global flash messages via popup
document.addEventListener('DOMContentLoaded', function () {
    if (window.__skipGlobalFlashPopup === true) {
        return;
    }

    const flash = {
        success: <?php echo json_encode(session('success'), 15, 512) ?>,
        error: <?php echo json_encode(session('error'), 15, 512) ?>,
        warning: <?php echo json_encode(session('warning'), 15, 512) ?>,
        info: <?php echo json_encode(session('info'), 15, 512) ?>,
        status: <?php echo json_encode(session('status'), 15, 512) ?>
    };

    if (flash.success) {
        _popup.alert(flash.success, 'success');
        return;
    }
    if (flash.error) {
        _popup.alert(flash.error, 'error');
        return;
    }
    if (flash.warning) {
        _popup.alert(flash.warning, 'warning');
        return;
    }
    if (flash.info) {
        _popup.alert(flash.info, 'info');
        return;
    }
    if (flash.status) {
        _popup.alert(flash.status, 'info');
    }
});
</script>
    <script>
        // Global: show "This field is required" on all required inputs when left blank
        document.addEventListener('invalid', function (e) {
            var el = e.target;
            if (el.validity.valueMissing) {
                el.setCustomValidity('This field is required');
            } else {
                el.setCustomValidity('');
            }
        }, true);
        document.addEventListener('input', function (e) {
            e.target.setCustomValidity('');
        }, true);
        document.addEventListener('change', function (e) {
            e.target.setCustomValidity('');
        }, true);
    </script>
        <?php if (isset($component)) { $__componentOriginale5bc9b34dd139a393f71cdc403b71855 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5bc9b34dd139a393f71cdc403b71855 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.notifications','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('notifications'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5bc9b34dd139a393f71cdc403b71855)): ?>
<?php $attributes = $__attributesOriginale5bc9b34dd139a393f71cdc403b71855; ?>
<?php unset($__attributesOriginale5bc9b34dd139a393f71cdc403b71855); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5bc9b34dd139a393f71cdc403b71855)): ?>
<?php $component = $__componentOriginale5bc9b34dd139a393f71cdc403b71855; ?>
<?php unset($__componentOriginale5bc9b34dd139a393f71cdc403b71855); ?>
<?php endif; ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\layouts\app.blade.php ENDPATH**/ ?>