<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGIPA - NextGen Internship Progress and Assessment System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-slate-900 min-h-screen flex flex-col">

    <!-- Navigation (Kept the same) -->
    <nav class="absolute top-0 w-full z-50 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <div class="flex items-center space-x-2">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
</svg>

                        <h1 class="text-2xl font-bold text-slate-900">NGIPA</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium transition duration-300">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition duration-200 shadow">
                                Logout
                            </button>
                        </form>
                    @else
                        <button onclick="openLoginModal()" class="text-slate-600 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium transition duration-300">
                            Login
                        </button>
                        <button onclick="openRegisterModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition duration-200 shadow">
                          Register
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="flex-grow relative overflow-hidden bg-white">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20">
            <!-- Trust Badge -->
            <div class="mb-8">
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-blue-50 text-blue-600 text-sm font-medium">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Trusted by Leading Organizations
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <h2 class="text-5xl md:text-6xl font-extrabold leading-tight text-slate-900 mb-6">
                        NextGen <span class="text-blue-600">Internship Progress</span> and Assessment System
                    </h2>
                    <p class="text-xl text-slate-600 leading-relaxed mb-8">
                        Revolutionize internship management with advanced progress tracking, automated assessments, and real-time analytics. Empower supervisors and interns with cutting-edge tools for excellence.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 relative z-10">
                        @guest
                            <button onclick="openRegisterModal()" class="px-8 py-4 bg-green-600 hover:bg-green-700 text-white rounded-xl text-lg font-semibold transition duration-200 shadow-lg inline-flex items-center justify-center cursor-pointer">
                                Get Started Free
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            <a href="{{ route('demo.index') }}" class="px-8 py-4 bg-white border-2 border-slate-300 hover:bg-slate-50 rounded-xl text-lg font-semibold transition duration-200 inline-flex items-center justify-center cursor-pointer hover:border-blue-500">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Watch Demo
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-green-600 hover:bg-green-700 text-white rounded-xl text-lg font-semibold transition duration-200 shadow-lg inline-flex items-center justify-center cursor-pointer">
                                Go to Dashboard
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                            <a href="{{ route('demo.index') }}" class="px-8 py-4 bg-white border-2 border-slate-300 hover:bg-slate-50 rounded-xl text-lg font-semibold transition duration-200 inline-flex items-center justify-center cursor-pointer hover:border-blue-500">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Watch Demo
                            </a>
                        @endguest
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-slate-200">
                        <div>
                            <div class="text-4xl font-bold text-blue-600 mb-1">{{ number_format($stats['activeInternships']) }}+</div>
                            <div class="text-sm text-slate-600">Active Internships</div>
                        </div>
                        <div>
                            <div class="text-4xl font-bold text-blue-600 mb-1">{{ number_format($stats['totalStudents']) }}+</div>
                            <div class="text-sm text-slate-600">Students Tracked</div>
                        </div>
                        <div>
                            <div class="text-4xl font-bold text-blue-600 mb-1">{{ $stats['completionRate'] }}%</div>
                            <div class="text-sm text-slate-600">Success Rate</div>
                        </div>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="relative">
                    <div class="rounded-2xl overflow-hidden shadow-2xl border border-slate-200">
                        <img src="{{ asset('images/hero1.jpg') }}" alt="Internship collaboration" class="w-full h-auto object-cover" loading="lazy">
                    </div>
                    <!-- Floating Stats Card -->
                    <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl p-6 border border-slate-200 max-w-xs z-0">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-slate-900">{{ number_format($stats['activeInterns']) }}</div>
                                <div class="text-sm text-slate-600">Active Interns</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-gray-50 py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4">
                        Everything You Need to <span class="text-blue-600">Succeed</span>
                    </h2>
                    <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                        Advanced features engineered to optimize internship programs and maximize learning outcomes.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-lg transition duration-300">
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Advanced Analytics</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Monitor intern progress with interactive dashboards and AI-powered insights that update in real-time.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-lg transition duration-300">
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Smart Scheduling</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Automate internship schedules, rotations, and task assignments with intelligent workflow management.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-lg transition duration-300">
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Multi-Level Access</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Granular permissions for administrators, supervisors, mentors, and interns with role-based controls.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-lg transition duration-300">
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Digital Assessments</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Create, manage, and evaluate performance reviews with comprehensive assessment tools and templates.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-lg transition duration-300">
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Intelligent Alerts</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Automated notifications for milestones, deadlines, evaluations, and critical progress updates.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-lg transition duration-300">
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Enterprise Security</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Bank-level encryption, secure data storage, and full compliance with educational data standards.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Why Choose Section -->
        <div class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <!-- Left Content -->
                    <div>
                        <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">
                            Why Universities & Companies Choose <span class="text-blue-600">NGIPA</span>
                        </h2>
                        <p class="text-lg text-slate-600 mb-8">
                            Built by education technology experts for academic institutions and corporate partners. NGIPA transforms how organizations manage and assess internship programs.
                        </p>

                        <div class="space-y-4 mb-8">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="ml-3 text-lg text-slate-700">Reduce administrative overhead by up to 80%</p>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="ml-3 text-lg text-slate-700">Improve intern completion and satisfaction rates</p>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="ml-3 text-lg text-slate-700">Generate comprehensive performance reports instantly</p>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="ml-3 text-lg text-slate-700">Ensure compliance with academic and industry standards</p>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="ml-3 text-lg text-slate-700">Enhance collaboration between supervisors and interns</p>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="ml-3 text-lg text-slate-700">Access from any device, anywhere, anytime</p>
                            </div>
                        </div>

                        <button onclick="openRegisterModal()" class="px-8 py-4 bg-green-600 hover:bg-green-700 text-white rounded-xl text-lg font-semibold transition duration-200 shadow-lg inline-flex items-center">
                            Start Your Free Trial
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Right Stats Card -->
                    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-bold text-slate-900">Quick Stats</h3>
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">Live Data</span>
                        </div>

                        <div class="space-y-8">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-slate-600">Active Interns</span>
                                    <span class="text-3xl font-bold text-blue-600">{{ number_format($stats['activeInterns']) }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    @php
                                        $activePercentage = $stats['totalStudents'] > 0 ? min(($stats['activeInterns'] / $stats['totalStudents']) * 100, 100) : 0;
                                    @endphp
                                    <div class="bg-gradient-to-r from-blue-500 to-teal-400 h-3 rounded-full" style="width: {{ $activePercentage }}%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-slate-600">Completion Rate</span>
                                    <span class="text-3xl font-bold text-green-600">{{ $stats['completionRate'] }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-green-500 to-blue-400 h-3 rounded-full" style="width: {{ $stats['completionRate'] }}%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-slate-600">Avg. Internship Duration</span>
                                    <span class="text-3xl font-bold text-blue-600">{{ $stats['avgDuration'] }} weeks</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    @php
                                        $durationPercentage = min(($stats['avgDuration'] / 16) * 100, 100); // Assuming max 16 weeks
                                    @endphp
                                    <div class="bg-gradient-to-r from-blue-500 to-cyan-400 h-3 rounded-full" style="width: {{ $durationPercentage }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        @if($stats['recentActivities']->count() > 0)
                        <div class="mt-8">
                            <h4 class="text-lg font-semibold text-slate-900 mb-4">Recent Activities</h4>
                            <div class="space-y-3">
                                @foreach($stats['recentActivities']->take(3) as $activity)
                                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-slate-900">
                                            {{ $activity->schoolInformation->personalInformation->fname ?? 'Student' }} {{ $activity->schoolInformation->personalInformation->lname ?? '' }}
                                        </p>
                                        <p class="text-xs text-slate-600">Started OJT at {{ $activity->assigned_office ?? 'Office' }}</p>
                                    </div>
                                    <span class="text-xs text-slate-500">{{ $activity->created_at->diffForHumans() }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Additional Images -->
                        <div class="grid grid-cols-2 gap-4 mt-8">
                            <div class="rounded-xl overflow-hidden border border-slate-200">
                                <img src="{{ asset('images/hero2.jpg') }}" alt="Partner offices" class="w-full h-32 object-cover" loading="lazy">
                            </div>
                            <div class="rounded-xl overflow-hidden border border-slate-200">
                                <img src="{{ asset('images/hero3.jpg') }}" alt="Training session" class="w-full h-32 object-cover" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <!-- Statistics Section -->
        <div class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4">
                        Real-Time <span class="text-blue-600">Statistics</span>
                    </h2>
                    <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                        Live data from our internship management system showing current activity and performance metrics.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                    <!-- Today's Attendance -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-blue-600 mb-2">{{ $stats['todayAttendance'] }}</h3>
                        <p class="text-slate-600 font-medium">Today's Attendance</p>
                    </div>

                    <!-- Monthly Attendance -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-green-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-green-600 mb-2">{{ number_format($stats['monthlyAttendance']) }}</h3>
                        <p class="text-slate-600 font-medium">This Month's Attendance</p>
                    </div>

                    <!-- Total Internships -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-purple-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-purple-600 mb-2">{{ number_format($stats['totalInternships']) }}</h3>
                        <p class="text-slate-600 font-medium">Total Internships</p>
                    </div>

                    <!-- Completed Internships -->
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-orange-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-bold text-orange-600 mb-2">{{ number_format($stats['completedInternships']) }}</h3>
                        <p class="text-slate-600 font-medium">Completed Internships</p>
                    </div>
                </div> --}}
{{--
                <!-- Office and School Statistics -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Top Offices -->
                    @if($stats['officeStats']->count() > 0)
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200">
                        <h3 class="text-2xl font-bold text-slate-900 mb-6">Top Partner Offices</h3>
                        <div class="space-y-4">
                            @foreach($stats['officeStats'] as $office)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $office->assigned_office }}</p>
                                        <p class="text-sm text-slate-600">{{ $office->count }} interns</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Top Schools -->
                    @if($stats['schoolStats']->count() > 0)
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200">
                        <h3 class="text-2xl font-bold text-slate-900 mb-6">Partner Schools</h3>
                        <div class="space-y-4">
                            @foreach($stats['schoolStats'] as $school)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $school->school_name }}</p>
                                        <p class="text-sm text-slate-600">{{ $school->count }} students</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div> --}}

        <!-- Final CTA Section -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-800 py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                    Ready to Transform Your Internship Program?
                </h2>
                <p class="text-xl text-blue-100 mb-10 max-w-3xl mx-auto">
                    Join hundreds of universities and companies already using NGIPA to create exceptional internship experiences.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button onclick="openRegisterModal()" class="px-10 py-4 bg-white text-blue-600 hover:bg-gray-100 rounded-xl text-lg font-semibold transition duration-200 shadow-lg">
                        Get Started Free
                    </button>
                    <button class="px-10 py-4 bg-blue-700 hover:bg-blue-600 text-white border-2 border-white rounded-xl text-lg font-semibold transition duration-200">
                        Schedule a Demo
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
</svg>

                        <h3 class="text-xl font-bold">NGIPA</h3>
                    </div>
                    <p class="text-slate-600 text-sm mb-4">
                        NextGen Internship Progress and Assessment System - Empowering institutions with intelligent internship management.
                    </p>
                </div>

                <!-- Product Links -->
                <div>
                    <h4 class="font-semibold text-slate-900 mb-4">Product</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Features</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Pricing</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Demo</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Documentation</a></li>
                    </ul>
                </div>

                <!-- Support Links -->
                <div>
                    <h4 class="font-semibold text-slate-900 mb-4">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Help Center</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Contact Us</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Status</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Community</a></li>
                    </ul>
                </div>

                <!-- Company Links -->
                <div>
                    <h4 class="font-semibold text-slate-900 mb-4">Company</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">About</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Blog</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Careers</a></li>
                        <li><a href="#" class="text-slate-600 hover:text-blue-600 text-sm">Privacy</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-8 mt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-slate-600 text-sm">
                        © 2024 NGIPA. All rights reserved.
                    </p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-slate-400 hover:text-blue-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <!-- <a href="#" class="text-slate-400 hover:text-blue-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a> -->
                        <a href="#" class="text-slate-400 hover:text-blue-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-slate-900">Welcome Back</h3>
                    <button onclick="closeLoginModal()" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Display validation errors -->
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex">
                            <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
                                <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Display success messages -->
                @if (session('status'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex">
                            <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('status') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter your email">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                            <input type="password" id="password" name="password" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter your password">
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="remember" class="ml-2 block text-sm text-slate-700">Remember me</label>
                            </div>
                            <a href="javascript:void(0)" onclick="closeLoginModal(); openForgotModal();" class="text-sm text-blue-600 hover:text-blue-500">Forgot password?</a>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 inline-flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            Sign In
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-slate-600">Don't have an account?
                        <button onclick="closeLoginModal(); openRegisterModal();" class="text-blue-600 hover:text-blue-500 font-medium">Sign up here</button>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="forgotModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-slate-900">Reset Password</h3>
                    <button onclick="closeForgotModal()" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="forgot_email" class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                            <input type="email" id="forgot_email" name="email" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter your email">
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 inline-flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            Send Password Reset Link
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <button onclick="closeForgotModal(); openLoginModal();" class="text-blue-600 hover:text-blue-500 font-medium">Back to Sign In</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-slate-900">Create Account</h3>
                    <button onclick="closeRegisterModal()" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter your full name">
                        </div>

                        <div>
                            <label for="reg_email" class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                            <input type="email" id="reg_email" name="email" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Enter your email">
                        </div>

                        <div>
                            <label for="reg_password" class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                            <input type="password" id="reg_password" name="password" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Create a password">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="Confirm your password">
                        </div>

                        <div>
                            <label for="role_id" class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                            <select id="role_id" name="role_id" required onchange="showRoleDescription()"
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select a role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" data-slug="{{ $role->slug }}">
                                        @if($role->slug == 'super_admin') 🥇 @endif
                                        @if($role->slug == 'supervisor') 🧑‍🏫 @endif
                                        @if($role->slug == 'coordinator') 🧑‍💼 @endif
                                        @if($role->slug == 'ojt_student') 🧑‍🎓 @endif
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="roleDescription" class="mt-2 text-sm text-slate-600 hidden"></div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="terms" name="terms" required class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="terms" class="ml-2 block text-sm text-slate-700">
                                I agree to the <a href="#" class="text-blue-600 hover:text-blue-500">Terms of Service</a> and <a href="#" class="text-blue-600 hover:text-blue-500">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 inline-flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            Create Account
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-slate-600">Already have an account?
                        <button onclick="closeRegisterModal(); openLoginModal();" class="text-blue-600 hover:text-blue-500 font-medium">Sign in here</button>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function openLoginModal() {
            document.getElementById('loginModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLoginModal() {
            document.getElementById('loginModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function openRegisterModal() {
            document.getElementById('registerModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeRegisterModal() {
            document.getElementById('registerModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function openForgotModal() {
            document.getElementById('forgotModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeForgotModal() {
            document.getElementById('forgotModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const loginModal = document.getElementById('loginModal');
            const registerModal = document.getElementById('registerModal');
            const forgotModal = document.getElementById('forgotModal');

            if (event.target === loginModal) {
                closeLoginModal();
            }
            if (event.target === registerModal) {
                closeRegisterModal();
            }
            if (event.target === forgotModal) {
                closeForgotModal();
            }
        });

        // Close modals with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLoginModal();
                closeRegisterModal();
                closeForgotModal();
            }
        });

        // Auto-open modals if there are errors
        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any())
                @if (old('_token') && request()->route()->getName() === 'register')
                    openRegisterModal();
                @elseif (old('_token') && request()->route()->getName() === 'password.email')
                    openForgotModal();
                @else
                    openLoginModal();
                @endif
            @endif
        });

        // Show role descriptions
        function showRoleDescription() {
            const select = document.getElementById('role_id');
            const description = document.getElementById('roleDescription');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption.value === '') {
                description.classList.add('hidden');
                return;
            }
            
            const roleSlug = selectedOption.getAttribute('data-slug');
            let descriptionText = '';
            
            switch(roleSlug) {
                case 'super_admin':
                    descriptionText = '🥇 <strong>Super Admin:</strong> Complete system oversight - manage all users, data, and configurations. Full access to analytics, reports, and system settings.';
                    break;
                case 'supervisor':
                    descriptionText = '🧑‍🏫 <strong>Supervisor:</strong> Monitor and evaluate assigned OJT students. Approve attendance, assign tasks, and generate progress reports.';
                    break;
                case 'coordinator':
                    descriptionText = '🧑‍💼 <strong>Coordinator:</strong> Manage internship coordination between schools and companies. Handle student assignments and company partnerships.';
                    break;
                case 'ojt_student':
                    descriptionText = '🧑‍🎓 <strong>OJT Student:</strong> Access personal information, log daily attendance, and track internship progress.';
                    break;
                default:
                    descriptionText = '';
            }
            
            if (descriptionText) {
                description.innerHTML = descriptionText;
                description.classList.remove('hidden');
            } else {
                description.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
