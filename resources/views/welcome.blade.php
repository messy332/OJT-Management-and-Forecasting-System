<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGIPA - NextGen Internship Progress and Assessment System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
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

                <!-- Right Image Carousel -->
                <div class="relative">
                    <!-- Carousel Container -->
                    <div class="rounded-2xl overflow-hidden shadow-2xl border border-slate-200 relative">
                        <div id="heroCarousel" class="relative h-[500px] overflow-hidden">
                            <!-- Slides Container - Horizontal Sliding -->
                            <div id="slidesContainer" class="flex transition-transform duration-500 ease-in-out h-full" style="transform: translateX(0%);">
                                <!-- Slide 1 -->
                                <div class="carousel-slide min-w-full h-full flex-shrink-0">
                                    <img src="{{ asset('images/hero1.jpg') }}" alt="Internship collaboration" class="w-full h-full object-cover" loading="lazy">
                                </div>
                                <!-- Slide 2 -->
                                <div class="carousel-slide min-w-full h-full flex-shrink-0">
                                    <img src="{{ asset('images/hero2.jpg') }}" alt="Student progress tracking" class="w-full h-full object-cover" loading="lazy">
                                </div>
                                <!-- Slide 3 -->
                                <div class="carousel-slide min-w-full h-full flex-shrink-0">
                                    <img src="{{ asset('images/hero3.jpg') }}" alt="Performance assessment" class="w-full h-full object-cover" loading="lazy">
                                </div>
                            </div>
                        </div>

                        <!-- Previous Button -->
                        <button id="heroPrevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white/90 hover:bg-white rounded-full flex items-center justify-center text-slate-700 hover:text-blue-600 transition-all shadow-lg backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>

                        <!-- Next Button -->
                        <button id="heroNextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white/90 hover:bg-white rounded-full flex items-center justify-center text-slate-700 hover:text-blue-600 transition-all shadow-lg backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <!-- Dots Indicator -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-2">
                            <button class="hero-dot w-2.5 h-2.5 rounded-full bg-white shadow-md transition-all" data-index="0"></button>
                            <button class="hero-dot w-2.5 h-2.5 rounded-full bg-white/50 shadow-md transition-all" data-index="1"></button>
                            <button class="hero-dot w-2.5 h-2.5 rounded-full bg-white/50 shadow-md transition-all" data-index="2"></button>
                        </div>
                    </div>

                    <!-- Floating Stats Card -->
                    <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl p-6 border border-slate-200 max-w-xs z-20">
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

                        {{-- <button onclick="openRegisterModal()" class="px-8 py-4 bg-green-600 hover:bg-green-700 text-white rounded-xl text-lg font-semibold transition duration-200 shadow-lg inline-flex items-center">
                            Get Started
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button> --}}
                    </div>

                    <!-- Right Stats Card -->
                    <div>
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-4xl font-bold text-slate-900">Quick Stats</h3>
                            <span class="px-4 py-2 bg-green-100 text-green-600 rounded-full text-sm font-semibold">Live Data</span>
                        </div>

                        <!-- Line Graph -->
                        <div class="relative h-96 bg-white">
                            <canvas id="statsLineChart"></canvas>
                        </div>
                    </div>

                    <!-- Chart.js Script -->
                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const ctx = document.getElementById('statsLineChart').getContext('2d');
                            
                            // Sample data - you can replace this with actual historical data
                            const chart = new Chart(ctx, {
                                type: 'line',
                                data: {
                                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
                                    datasets: [
                                        {
                                            label: 'Active Interns',
                                            data: [{{ max(0, $stats['activeInterns'] - 15) }}, {{ max(0, $stats['activeInterns'] - 10) }}, {{ max(0, $stats['activeInterns'] - 8) }}, {{ max(0, $stats['activeInterns'] - 5) }}, {{ max(0, $stats['activeInterns'] - 2) }}, {{ $stats['activeInterns'] }}],
                                            borderColor: 'rgb(59, 130, 246)',
                                            backgroundColor: 'transparent',
                                            tension: 0.4,
                                            fill: false,
                                            borderWidth: 3,
                                            pointRadius: 6,
                                            pointBackgroundColor: 'rgb(59, 130, 246)',
                                            pointBorderColor: '#fff',
                                            pointBorderWidth: 2
                                        },
                                        {
                                            label: 'Completion Rate (%)',
                                            data: [{{ max(0, $stats['completionRate'] - 5) }}, {{ max(0, $stats['completionRate'] - 4) }}, {{ max(0, $stats['completionRate'] - 3) }}, {{ max(0, $stats['completionRate'] - 2) }}, {{ max(0, $stats['completionRate'] - 1) }}, {{ $stats['completionRate'] }}],
                                            borderColor: 'rgb(34, 197, 94)',
                                            backgroundColor: 'transparent',
                                            tension: 0.4,
                                            fill: false,
                                            borderWidth: 3,
                                            pointRadius: 6,
                                            pointBackgroundColor: 'rgb(34, 197, 94)',
                                            pointBorderColor: '#fff',
                                            pointBorderWidth: 2
                                        },
                                        {
                                            label: 'Avg. Duration (weeks)',
                                            data: [{{ max(0, $stats['avgDuration'] - 1.5) }}, {{ max(0, $stats['avgDuration'] - 1.2) }}, {{ max(0, $stats['avgDuration'] - 0.8) }}, {{ max(0, $stats['avgDuration'] - 0.5) }}, {{ max(0, $stats['avgDuration'] - 0.2) }}, {{ $stats['avgDuration'] }}],
                                            borderColor: 'rgb(6, 182, 212)',
                                            backgroundColor: 'transparent',
                                            tension: 0.4,
                                            fill: false,
                                            borderWidth: 3,
                                            pointRadius: 6,
                                            pointBackgroundColor: 'rgb(6, 182, 212)',
                                            pointBorderColor: '#fff',
                                            pointBorderWidth: 2
                                        }
                                    ]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    layout: {
                                        padding: {
                                            top: 20,
                                            right: 20,
                                            bottom: 20,
                                            left: 20
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            display: true,
                                            position: 'bottom',
                                            labels: {
                                                usePointStyle: true,
                                                padding: 20,
                                                font: {
                                                    size: 13,
                                                    family: "'Inter', sans-serif"
                                                },
                                                color: '#64748b'
                                            }
                                        },
                                        tooltip: {
                                            mode: 'index',
                                            intersect: false,
                                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                            padding: 12,
                                            cornerRadius: 8,
                                            titleFont: {
                                                size: 13
                                            },
                                            bodyFont: {
                                                size: 12
                                            }
                                        }
                                    },
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            grid: {
                                                color: 'rgba(148, 163, 184, 0.15)',
                                                drawBorder: false
                                            },
                                            border: {
                                                display: false
                                            },
                                            ticks: {
                                                font: {
                                                    size: 12
                                                },
                                                color: '#94a3b8',
                                                padding: 10
                                            }
                                        },
                                        x: {
                                            grid: {
                                                display: false,
                                                drawBorder: false
                                            },
                                            border: {
                                                display: false
                                            },
                                            ticks: {
                                                font: {
                                                    size: 12
                                                },
                                                color: '#94a3b8',
                                                padding: 10
                                            }
                                        }
                                    },
                                    interaction: {
                                        mode: 'nearest',
                                        axis: 'x',
                                        intersect: false
                                    }
                                }
                            });
                        });
                    </script>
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
                        Get Started
                    </button>
                    {{-- <button class="px-10 py-4 bg-blue-700 hover:bg-blue-600 text-white border-2 border-white rounded-xl text-lg font-semibold transition duration-200">
                        Schedule a Demo
                    </button> --}}
                </div>
            </div>
        </div>

        <!-- Partner Companies Card Section -->
        <div class="bg-gradient-to-br from-slate-50 to-blue-50 py-20 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4">
                        Trusted by <span class="text-blue-600">Leading Organizations</span>
                    </h2>
                    <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                        Join hundreds of companies and institutions partnering with us to deliver exceptional internship experiences.
                    </p>
                </div>

                <!-- Partner Company Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <!-- Card 1: Startech Computer Sales Center -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide1.jpg') }}" alt="Startech Computer Sales Center" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">Retail</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Startech Computer Sales Center</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                A local supplier of computer hardware and peripherals in Surigao City. Operates as a single proprietorship providing IT products to both individual and business customers.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Surigao del Norte</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Sto. Domingo Associates Agency -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide2.jpg') }}" alt="Sto. Domingo Associates Agency" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded-full">Insurance</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Sto. Domingo Associates (AIA)</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Top-performing insurance agency under AIA/Philam Life since 2005. Focuses on recruiting and developing financial advisors with a wide network across the Philippines.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span>Nationwide</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Radisson Blu Cebu -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide3.jpg') }}" alt="Radisson Blu Cebu" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-purple-600 text-white text-xs font-semibold rounded-full">Hospitality</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Radisson Blu Cebu</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Five-star hotel in Cebu with modern amenities, pool, spa, and business facilities. Known for panoramic Mactan Channel views and high-quality hospitality services.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                    <span>Cebu City</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Provincial Government of Agusan del Norte -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide1.jpg') }}" alt="Provincial Government of Agusan del Norte" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-orange-600 text-white text-xs font-semibold rounded-full">Government</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Provincial Government of Agusan del Norte</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Local government unit in Caraga region, Mindanao. Oversees provincial development, agriculture, infrastructure, and public welfare in the area.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>Cabadbaran City</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 5: Pacific Cebu Resort -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide2.jpg') }}" alt="Pacific Cebu Resort" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-cyan-600 text-white text-xs font-semibold rounded-full">Resort</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Pacific Cebu Resort</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Resort on Mactan Island with 135 rooms, private beach, and pier. Famous for diving and marine activities, meeting international 4-star standards.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"/>
                                    </svg>
                                    <span>Mactan Island</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 6: Mevec Corporation -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide3.jpg') }}" alt="Mevec Corporation" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-indigo-600 text-white text-xs font-semibold rounded-full">Corporate</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Mevec Corporation</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                A trusted corporate partner providing diverse internship opportunities. Committed to developing future professionals through hands-on experience and mentorship.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Philippines</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 7: Hezron Computer Store -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide1.jpg') }}" alt="Hezron Computer Store" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">Electronics</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Hezron Computer Store</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Electronics retailer in Cabadbaran City. Sells computers, peripherals, and IT equipment with personalized customer service and diverse inventory.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Agusan del Norte</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 8: DPWH Agusan del Norte -->
                    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide2.jpg') }}" alt="DPWH Agusan del Norte" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-red-600 text-white text-xs font-semibold rounded-full">Infrastructure</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">DPWH - DEO Agusan del Norte</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Department of Public Works and Highways district office. Handles planning, funding, and execution of infrastructure projects including roads and flood control.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>Government Agency</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Card 1 -->
                    {{-- <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide1.jpg') }}" alt="Industry-Leading Partners" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">Featured</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Industry-Leading Partners</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Collaborating with top organizations to provide world-class internship opportunities. Our partners represent excellence across technology, finance, healthcare, and more.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>150+ Companies</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Card 2 -->
                    {{-- <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide2.jpg') }}" alt="Global Network" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded-full">Global</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Global Network</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Connecting students with opportunities across diverse industries and sectors worldwide. Access internships in multiple countries and experience international work culture.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>25+ Countries</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Card 3 -->
                    {{-- <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide3.jpg') }}" alt="Excellence in Education" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-purple-600 text-white text-xs font-semibold rounded-full">Academic</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Excellence in Education</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Partnering with prestigious institutions to shape the future workforce. Our academic partners ensure students receive quality education and practical experience.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                    </svg>
                                    <span>50+ Universities</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Card 4 -->
                    {{-- <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide1.jpg') }}" alt="Technology Innovators" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-orange-600 text-white text-xs font-semibold rounded-full">Tech</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Technology Innovators</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Leading tech companies offering cutting-edge internship programs in software development, AI, cybersecurity, and emerging technologies.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Tech Sector</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Card 5 -->
                    {{-- <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide2.jpg') }}" alt="Healthcare Leaders" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-red-600 text-white text-xs font-semibold rounded-full">Healthcare</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Healthcare Leaders</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Premier healthcare institutions providing hands-on clinical experience and medical research opportunities for aspiring healthcare professionals.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    <span>Medical Field</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Card 6 -->
                    {{-- <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2"> --}}
                        {{-- <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('images/slide3.jpg') }}" alt="Financial Services" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-indigo-600 text-white text-xs font-semibold rounded-full">Finance</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">Financial Services</h3>
                            <p class="text-slate-600 mb-4 leading-relaxed">
                                Top financial institutions offering internships in banking, investment, fintech, and financial analysis with real-world market exposure.
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-2 text-sm text-slate-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Finance Sector</span>
                                </div>
                                <button class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                                    Learn More
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- Stats Below Cards -->
                {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-200 text-center hover:shadow-lg transition-shadow">
                        <div class="text-4xl font-bold text-blue-600 mb-2">8+</div>
                        <div class="text-slate-600 font-medium">Partner Organizations</div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-200 text-center hover:shadow-lg transition-shadow">
                        <div class="text-4xl font-bold text-blue-600 mb-2">5+</div>
                        <div class="text-slate-600 font-medium">Industry Sectors</div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-200 text-center hover:shadow-lg transition-shadow">
                        <div class="text-4xl font-bold text-blue-600 mb-2">100%</div>
                        <div class="text-slate-600 font-medium">Partner Satisfaction</div>
                    </div>
                </div> --}}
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
                        <a href="https://www.facebook.com" target="_blank" class="text-slate-400 hover:text-blue-600 transition duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>Facebook</title>
                                <path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/>
                            </svg>
                        </a>
                        <a href="https://www.instagram.com" target="_blank" class="text-slate-400 hover:text-pink-600 transition duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>Instagram</title>
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="https://www.linkedin.com" target="_blank" class="text-slate-400 hover:text-blue-700 transition duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <title>LinkedIn</title>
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

        // Slideshow functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.slide-dot');
        let slideInterval;

        function showSlide(index) {
            // Wrap around
            if (index >= slides.length) currentSlide = 0;
            else if (index < 0) currentSlide = slides.length - 1;
            else currentSlide = index;

            // Hide all slides
            slides.forEach(slide => {
                slide.style.opacity = '0';
            });

            // Show current slide
            slides[currentSlide].style.opacity = '1';

            // Update dots
            dots.forEach((dot, i) => {
                if (i === currentSlide) {
                    dot.classList.remove('bg-white/50');
                    dot.classList.add('bg-white');
                } else {
                    dot.classList.remove('bg-white');
                    dot.classList.add('bg-white/50');
                }
            });
        }

        function changeSlide(direction) {
            showSlide(currentSlide + direction);
            resetSlideInterval();
        }

        function goToSlide(index) {
            showSlide(index);
            resetSlideInterval();
        }

        function resetSlideInterval() {
            clearInterval(slideInterval);
            slideInterval = setInterval(() => {
                showSlide(currentSlide + 1);
            }, 5000);
        }

        // Auto-advance slides every 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            showSlide(0);
            slideInterval = setInterval(() => {
                showSlide(currentSlide + 1);
            }, 5000);
        });
    </script>
    <script src="{{ asset('js/animations.js') }}"></script>
    <script>
        // Additional welcome page animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate hero section elements
            const heroTitle = document.querySelector('h2.text-5xl');
            const heroText = document.querySelector('p.text-xl');
            const heroButtons = document.querySelectorAll('.flex.flex-col.sm\\:flex-row a, .flex.flex-col.sm\\:flex-row button');
            const stats = document.querySelectorAll('.grid.grid-cols-3 > div');
            
            if (heroTitle) heroTitle.classList.add('animate-fade-in-up');
            if (heroText) {
                heroText.classList.add('animate-fade-in-up', 'delay-200');
                setTimeout(() => heroText.style.opacity = '1', 200);
            }
            
            heroButtons.forEach((btn, index) => {
                btn.classList.add('animate-fade-in-up', `delay-${(index + 3) * 100}`);
                setTimeout(() => btn.style.opacity = '1', (index + 3) * 100);
            });
            
            stats.forEach((stat, index) => {
                stat.classList.add('animate-fade-in-up', `delay-${(index + 5) * 100}`);
                setTimeout(() => stat.style.opacity = '1', (index + 5) * 100);
            });
            
            // Animate feature cards
            const featureCards = document.querySelectorAll('.bg-white.rounded-2xl');
            featureCards.forEach((card, index) => {
                card.classList.add('hover-lift', 'animate-fade-in-up');
                card.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Animate trust badge
            const trustBadge = document.querySelector('.inline-flex.items-center.px-4.py-2.rounded-full');
            if (trustBadge) {
                trustBadge.classList.add('animate-fade-in-down');
            }
            
            // Add floating animation to hero image
            const heroImage = document.querySelector('.rounded-2xl.overflow-hidden');
            if (heroImage) {
                heroImage.classList.add('animate-fade-in-right', 'delay-300');
                setTimeout(() => heroImage.style.opacity = '1', 300);
            }

            // Hero Carousel Functionality - Horizontal Sliding
            const slidesContainer = document.getElementById('slidesContainer');
            const slides = document.querySelectorAll('.carousel-slide');
            const prevBtn = document.getElementById('heroPrevBtn');
            const nextBtn = document.getElementById('heroNextBtn');
            const dots = document.querySelectorAll('.hero-dot');
            let currentSlide = 0;
            let autoplayInterval;

            function showSlide(index) {
                // Calculate the transform value
                const offset = -index * 100;
                slidesContainer.style.transform = `translateX(${offset}%)`;

                // Update dots
                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.style.backgroundColor = 'white';
                        dot.style.width = '2.5rem';
                    } else {
                        dot.style.backgroundColor = 'rgba(255, 255, 255, 0.5)';
                        dot.style.width = '0.625rem';
                    }
                });

                currentSlide = index;
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function prevSlide() {
                currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                showSlide(currentSlide);
            }

            function startAutoplay() {
                autoplayInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
            }

            function stopAutoplay() {
                clearInterval(autoplayInterval);
            }

            // Event listeners
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    stopAutoplay();
                    prevSlide();
                    startAutoplay();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    stopAutoplay();
                    nextSlide();
                    startAutoplay();
                });
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    stopAutoplay();
                    showSlide(index);
                    startAutoplay();
                });
            });

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    stopAutoplay();
                    prevSlide();
                    startAutoplay();
                } else if (e.key === 'ArrowRight') {
                    stopAutoplay();
                    nextSlide();
                    startAutoplay();
                }
            });

            // Pause autoplay on hover
            const carouselContainer = document.getElementById('heroCarousel');
            if (carouselContainer) {
                carouselContainer.addEventListener('mouseenter', stopAutoplay);
                carouselContainer.addEventListener('mouseleave', startAutoplay);
            }

            // Start autoplay
            if (slidesContainer) {
                startAutoplay();
            }
        });
    </script>
</body>
</html>
