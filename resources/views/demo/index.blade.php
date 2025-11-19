<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGIPA System Demo - Role Overview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 animate-fade-in-down">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-slate-700">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                    <h1 class="text-xl font-semibold text-slate-900">NGIPA System Demo</h1>
                </div>
                <a href="{{ url('/') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2 text-sm font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Home
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-green-50 via-white to-slate-50 border-b-2 border-gray-200 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-block mb-4 px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold animate-fade-in-up">
                <i class="fas fa-rocket mr-2"></i>Interactive Demo
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 mb-6 leading-tight animate-fade-in-up delay-100">
                Explore NGIPA by <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-green-800">Role</span>
            </h1>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed animate-fade-in-up delay-200">
                Discover how each role interacts with the system. Click on any role below to see a detailed walkthrough of their features and capabilities.
            </p>
        </div>
    </div>

    <!-- Roles Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-12 animate-fade-in-up delay-300">
            <h2 class="text-3xl font-bold text-slate-900 mb-3">Choose Your Role</h2>
            <p class="text-slate-600">Select a role to explore its unique features and workflow</p>
        </div>
        <div class="relative px-16">
            <!-- Previous Button -->
            <button id="prevBtn" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-14 h-14 bg-white border-2 border-green-300 rounded-full flex items-center justify-center text-green-700 hover:bg-green-50 hover:border-green-500 transition-colors shadow-xl active:shadow-lg">
                <i class="fas fa-chevron-left text-lg"></i>
            </button>

            <!-- Cards Container -->
            <div class="overflow-hidden">
                <div id="rolesContainer" class="flex gap-6 transition-transform duration-500 ease-in-out">
                @foreach($roles as $role)
                <div class="bg-white rounded-xl border-2 border-gray-200 overflow-hidden hover:border-green-400 hover:shadow-xl transition-all duration-300 flex flex-col w-80 flex-shrink-0 transform hover:-translate-y-1 hover-lift card-hover">
                    <!-- Role Header -->
                    <div class="border-b-2 border-gray-200 p-6 bg-gradient-to-br from-slate-50 to-slate-100">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                <i class="fas fa-{{ $role['icon'] }} text-2xl text-white"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h2 class="text-xl font-bold text-slate-900">{{ $role['name'] }}</h2>
                                <p class="text-slate-600 text-sm mt-1 leading-snug">{{ $role['description'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Content -->
                    <div class="p-6 flex-1 flex flex-col">
                        <!-- Demo Steps Preview -->
                        <div class="bg-gradient-to-br from-slate-50 to-slate-100 rounded-lg p-5 mb-6 border border-slate-200 shadow-sm">
                            <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                </svg>
                                Demo Walkthrough
                            </h4>
                            <div class="space-y-3">
                                @foreach($role['demo_steps'] as $index => $step)
                                <div class="flex items-start text-sm group">
                                    <span class="w-7 h-7 bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg flex items-center justify-center text-xs font-bold mr-3 flex-shrink-0 shadow-sm group-hover:scale-110 transition-transform">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="text-slate-800 leading-relaxed font-medium pt-1">{{ $step['title'] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- View Demo Button -->
                        <a href="{{ route('demo.role', strtolower(str_replace(' ', '-', explode(' ', $role['name'])[count(explode(' ', $role['name'])) - 1]))) }}" 
                           class="block w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-center py-3.5 rounded-lg font-semibold transition-all duration-200 text-sm shadow-md hover:shadow-lg transform hover:-translate-y-0.5 btn-animate">
                            <i class="fas fa-play-circle mr-2"></i>View Interactive Demo
                        </a>
                    </div>
                </div>
                @endforeach
                </div>
            </div>

            <!-- Next Button -->
            <button id="nextBtn" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 w-14 h-14 bg-white border-2 border-green-300 rounded-full flex items-center justify-center text-green-700 hover:bg-green-50 hover:border-green-500 transition-colors shadow-xl active:shadow-lg">
                <i class="fas fa-chevron-right text-lg"></i>
            </button>
        </div>

        <!-- Dots Indicator -->
        <div class="flex justify-center gap-3 mt-10">
            <button class="dot w-3 h-3 rounded-full bg-green-600 transition-all hover:scale-125 shadow-md" data-index="0"></button>
            <button class="dot w-3 h-3 rounded-full bg-slate-300 transition-all hover:scale-125" data-index="1"></button>
            <button class="dot w-3 h-3 rounded-full bg-slate-300 transition-all hover:scale-125" data-index="2"></button>
            <button class="dot w-3 h-3 rounded-full bg-slate-300 transition-all hover:scale-125" data-index="3"></button>
        </div>
    </div>

    <script>
        const container = document.getElementById('rolesContainer');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const dots = document.querySelectorAll('.dot');
        let currentIndex = 0;
        const totalCards = {{ count($roles) }};
        const cardWidth = 320 + 24; // 320px (w-80) + 24px (gap-6)

        function updateCarousel() {
            const offset = -currentIndex * cardWidth;
            container.style.transform = `translateX(${offset}px)`;
            
            // Update dots
            dots.forEach((dot, index) => {
                if (index === currentIndex) {
                    dot.classList.remove('bg-slate-300');
                    dot.classList.add('bg-green-600', 'shadow-md');
                } else {
                    dot.classList.remove('bg-green-600', 'shadow-md');
                    dot.classList.add('bg-slate-300');
                }
            });
        }

        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateCarousel();
            }
        });

        nextBtn.addEventListener('click', () => {
            if (currentIndex < totalCards - 1) {
                currentIndex++;
                updateCarousel();
            }
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                updateCarousel();
            });
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft' && currentIndex > 0) {
                currentIndex--;
                updateCarousel();
            } else if (e.key === 'ArrowRight' && currentIndex < totalCards - 1) {
                currentIndex++;
                updateCarousel();
            }
        });

        // Initialize
        updateCarousel();
    </script>

    <!-- System Flow Section -->
    {{-- <div class="bg-gradient-to-br from-slate-50 to-white border-t-2 border-gray-200 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-block mb-4 px-4 py-2 bg-slate-100 text-slate-700 rounded-full text-sm font-semibold">
                    <i class="fas fa-sitemap mr-2"></i>System Architecture
                </div>
                <h2 class="text-4xl font-bold text-slate-900 mb-4">How Roles Work Together</h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">A seamless workflow connecting students, supervisors, coordinators, and administrators</p>
            </div>
            
            <!-- Main Flow -->
            <div class="flex flex-col items-center gap-8">
                <!-- Top Row: Student -> Supervisor -> Coordinator -->
                <div class="flex items-center justify-center gap-4 flex-wrap">
                    <!-- Student -->
                    <div class="text-center w-56 group">
                        <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-graduate text-4xl text-white"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 mb-2 text-lg">OJT Student</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Tracks attendance, completes tasks, receives evaluations</p>
                    </div>

                    <!-- Arrow -->
                    <div class="flex items-center justify-center px-4">
                        <i class="fas fa-arrow-right text-4xl text-green-400 animate-pulse"></i>
                    </div>

                    <!-- Supervisor -->
                    <div class="text-center w-56 group">
                        <div class="w-24 h-24 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-check text-4xl text-white"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 mb-2 text-lg">Supervisor</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Approves attendance, assigns tasks, evaluates performance</p>
                    </div>

                    <!-- Arrow -->
                    <div class="flex items-center justify-center px-4">
                        <i class="fas fa-arrow-right text-4xl text-green-400 animate-pulse"></i>
                    </div>

                    <!-- Coordinator -->
                    <div class="text-center w-56 group">
                        <div class="w-24 h-24 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-tie text-4xl text-white"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 mb-2 text-lg">Coordinator</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Manages students, monitors progress, generates reports</p>
                    </div>
                </div>

                <!-- Connecting Line -->
                <div class="w-1 h-16 bg-gradient-to-b from-green-400 to-red-400 rounded-full"></div>

                <!-- Bottom: Super Admin -->
                <div class="text-center">
                    <div class="inline-block bg-gradient-to-br from-white to-slate-50 rounded-2xl p-10 border-2 border-slate-200 max-w-md shadow-xl hover:shadow-2xl transition-shadow">
                        <div class="w-28 h-28 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                            <i class="fas fa-user-shield text-5xl text-white"></i>
                        </div>
                        <h3 class="font-bold text-slate-900 mb-3 text-xl">Super Admin</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">Oversees entire system with full access to all features and administrative controls</p>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center">
            <p class="text-sm text-slate-600">&copy; {{ date('Y') }} NGIPA. All rights reserved.</p>
        </div>
    </footer>
    <script src="{{ asset('js/animations.js') }}"></script>
    <script>
        // Additional demo page animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate role cards on load
            const roleCards = document.querySelectorAll('#rolesContainer > div');
            roleCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.classList.add('animate-fade-in-up');
                setTimeout(() => {
                    card.style.opacity = '1';
                }, 400 + (index * 100));
            });

            // Add pulse animation to navigation buttons
            const navButtons = document.querySelectorAll('#prevBtn, #nextBtn');
            navButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.classList.add('animate-pulse');
                });
                btn.addEventListener('mouseleave', function() {
                    this.classList.remove('animate-pulse');
                });
            });

            // Animate demo step numbers on hover
            const stepNumbers = document.querySelectorAll('.group-hover\\:scale-110');
            stepNumbers.forEach(step => {
                step.parentElement.addEventListener('mouseenter', function() {
                    step.classList.add('animate-bounce');
                });
                step.parentElement.addEventListener('mouseleave', function() {
                    step.classList.remove('animate-bounce');
                });
            });
        });
    </script>
</body>
</html>
