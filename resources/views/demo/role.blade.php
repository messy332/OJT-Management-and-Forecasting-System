<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $demoData['name'] }} Demo - NGIPA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 animate-fade-in-down">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-slate-700">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                    <h1 class="text-xl font-semibold text-slate-900">{{ $demoData['name'] }} Demo</h1>
                </div>
                <a href="{{ route('demo.index') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2 text-sm font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Roles
                </a>
            </div>
        </div>
    </nav>

    <!-- Demo Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Interactive Tour -->
        <div class="bg-white rounded-lg border border-gray-200 p-8 mb-8 animate-fade-in-up delay-200 hover-lift">
            @php
                $videoOnlyRoles = ['student', 'coordinator', 'supervisor', 'hte', 'admin'];
                $isVideoOnlyRole = in_array($role, $videoOnlyRoles);
                $screenshotsToRender = $isVideoOnlyRole
                    ? array_slice($demoData['screenshots'], 0, 1)
                    : $demoData['screenshots'];
            @endphp

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold text-slate-900">Interactive Walkthrough</h2>
                @if(!$isVideoOnlyRole)
                <span class="px-4 py-2 @php
                    echo match($role) {
                        'student' => 'bg-blue-100 text-blue-700',
                        'coordinator' => 'bg-green-100 text-green-700',
                        'supervisor' => 'bg-purple-100 text-purple-700',
                        'admin' => 'bg-red-100 text-red-700',
                        default => 'bg-slate-100 text-slate-700'
                    };
                @endphp rounded-lg text-sm font-medium animate-pulse-slow">
                    <i class="fas fa-route mr-2"></i>{{ count($screenshotsToRender) }} Steps
                </span>
                @endif
            </div>

            <!-- Steps -->
            <div class="space-y-8">
                @foreach($screenshotsToRender as $index => $screenshot)
                <div class="{{ $isVideoOnlyRole ? '' : 'border-l-2' }} {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-300' : 'border-slate-300' }} {{ $isVideoOnlyRole ? '' : 'pl-6' }} py-4 animate-fade-in-left stagger-item transition-smooth">
                    <div class="flex items-start">
                        @if(!$isVideoOnlyRole)
                        <div class="flex-shrink-0">
                            @php
                                $stepColorClass = match($role) {
                                    'student' => 'bg-blue-600',
                                    'coordinator' => 'bg-green-600',
                                    'supervisor' => 'bg-purple-600',
                                    'admin' => 'bg-red-600',
                                    default => 'bg-slate-600'
                                };
                            @endphp
                            <div class="w-10 h-10 {{ $stepColorClass }} text-white rounded-lg flex items-center justify-center font-semibold text-sm hover-scale transition-bounce">
                                {{ $index + 1 }}
                            </div>
                        </div>
                        @endif
                        <div class="{{ $isVideoOnlyRole ? '' : 'ml-6' }} flex-1">
                            @if(!$isVideoOnlyRole)
                            <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $screenshot['title'] }}</h3>
                            <p class="text-slate-600 mb-4">{{ $screenshot['description'] }}</p>
                            @endif
                            
                            <!-- Screenshot / Video -->
                            @php
                                $videoCandidates = [
                                    'videos/demo/' . $role . '.mp4',
                                    'videoes/demo/' . $role . '.mp4',
                                ];

                                // Allow coordinator/admin demo page to reuse uploaded HTE demo video as fallback.
                                if ($role === 'coordinator') {
                                    $videoCandidates[] = 'videos/demo/hte.mp4';
                                    $videoCandidates[] = 'videoes/demo/hte.mp4';
                                }
                                if ($role === 'admin') {
                                    $videoCandidates[] = 'videos/demo/hte.mp4';
                                    $videoCandidates[] = 'videoes/demo/hte.mp4';
                                }

                                $videoPath = null;
                                foreach ($videoCandidates as $candidate) {
                                    if (file_exists(public_path($candidate))) {
                                        $videoPath = $candidate;
                                        break;
                                    }
                                }

                                $videoExists = !is_null($videoPath);
                                $imagePath = 'images/demo/' . $role . '-' . ($index + 1) . '.png';
                                $imageExists = file_exists(public_path($imagePath));
                            @endphp

                            @if($videoExists && $index === 0)
                            {{-- Show video only on first step --}}
                            <div class="rounded-lg overflow-hidden border-2 {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-200' : 'border-slate-200' }} hover-lift transition-smooth shadow-lg">
                                <video controls class="w-full h-auto" preload="metadata">
                                    <source src="{{ asset($videoPath) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                <div class="bg-white p-4 border-t {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-200' : 'border-slate-200' }}">
                                    <p class="text-sm {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }}">
                                        <i class="fas fa-video mr-2"></i>Demo walkthrough for {{ $demoData['name'] }}
                                    </p>
                                </div>
                            </div>
                            @elseif($imageExists)
                            <div class="rounded-lg overflow-hidden border-2 {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-200' : 'border-slate-200' }} hover-lift transition-smooth shadow-lg">
                                <img src="{{ asset($imagePath) }}" alt="{{ $screenshot['title'] }}" class="w-full h-auto">
                                <div class="bg-white p-4 border-t {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-200' : 'border-slate-200' }}">
                                    <p class="text-sm {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }}">
                                        <i class="fas fa-route mr-2"></i>Route: {{ $screenshot['route'] }}
                                    </p>
                                    @auth
                                        @if(auth()->user()->hasRole($role) || auth()->user()->hasRole('admin'))
                                        @php
                                            $btnColorClass = match($role) {
                                                'student' => 'bg-blue-600 hover:bg-blue-700',
                                                'coordinator' => 'bg-green-600 hover:bg-green-700',
                                                'supervisor' => 'bg-purple-600 hover:bg-purple-700',
                                                'admin' => 'bg-red-600 hover:bg-red-700',
                                                default => 'bg-slate-900 hover:bg-slate-800'
                                            };
                                        @endphp
                                        <a href="{{ route($screenshot['route']) }}" 
                                           class="inline-block mt-3 px-6 py-2 {{ $btnColorClass }} text-white rounded-lg font-medium transition text-sm btn-animate hover-scale">
                                            <i class="fas fa-external-link-alt mr-2"></i>View Live
                                        </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                            @else
                            <div class="{{ in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50' : 'bg-slate-50' }} rounded-lg p-8 border {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-200' : 'border-slate-200' }} hover-lift transition-smooth">
                                <div class="text-center">
                                    <i class="fas fa-image text-4xl {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-300' : 'text-slate-300' }} mb-3"></i>
                                    <p class="{{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-700' : 'text-slate-700' }} font-medium">{{ $screenshot['title'] }} Interface</p>
                                    <p class="text-sm {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-500' : 'text-slate-500' }} mt-2">Route: {{ $screenshot['route'] }}</p>
                                    @auth
                                        @if(auth()->user()->hasRole($role) || auth()->user()->hasRole('admin'))
                                        @php
                                            $btnColorClass = match($role) {
                                                'student' => 'bg-blue-600 hover:bg-blue-700',
                                                'coordinator' => 'bg-green-600 hover:bg-green-700',
                                                'supervisor' => 'bg-purple-600 hover:bg-purple-700',
                                                'admin' => 'bg-red-600 hover:bg-red-700',
                                                default => 'bg-slate-900 hover:bg-slate-800'
                                            };
                                        @endphp
                                        <a href="{{ route($screenshot['route']) }}" 
                                           class="inline-block mt-4 px-6 py-2 {{ $btnColorClass }} text-white rounded-lg font-medium transition text-sm btn-animate hover-scale">
                                            <i class="fas fa-external-link-alt mr-2"></i>View Live
                                        </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                            @endif

                            <!-- Feature Highlights -->
                            @if($index === 0)
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="{{ in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50 border-green-100' : 'bg-slate-50 border-slate-100' }} rounded-lg p-4 border hover-lift transition-smooth">
                                    <i class="fas fa-bolt {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }} mb-2"></i>
                                    <h4 class="font-semibold {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-900' : 'text-slate-900' }} mb-1 text-sm">Quick Access</h4>
                                    <p class="text-sm {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }}">Navigate easily with intuitive interface</p>
                                </div>
                                <div class="{{ in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50 border-green-100' : 'bg-slate-50 border-slate-100' }} rounded-lg p-4 border hover-lift transition-smooth">
                                    <i class="fas fa-chart-line {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }} mb-2"></i>
                                    <h4 class="font-semibold {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-900' : 'text-slate-900' }} mb-1 text-sm">Real-time Updates</h4>
                                    <p class="text-sm {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }}">See changes instantly as they happen</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>


    </div>

    <!-- CTA Section -->
    {{-- <div class="bg-green-700 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-semibold text-white mb-4">Ready to Experience It Live?</h2>
            <p class="text-lg text-green-100 mb-8">
                @auth
                    Access your dashboard to explore all features
                @else
                    Sign up now to start using NGIPA
                @endauth
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('demo.index') }}" class="px-8 py-3 bg-white text-green-700 rounded-lg font-medium hover:bg-green-50 transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>View Other Roles
                </a>
                @auth
                <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-green-800 hover:bg-green-900 text-white rounded-lg font-medium transition duration-200">
                    <i class="fas fa-tachometer-alt mr-2"></i>Go to Dashboard
                </a>
                @else
                <a href="{{ url('/') }}" class="px-8 py-3 bg-green-800 hover:bg-green-900 text-white rounded-lg font-medium transition duration-200">
                    <i class="fas fa-user-plus mr-2"></i>Sign Up Free
                </a>
                @endauth
            </div>
        </div>
    </div> --}}

    <!-- Floating Action Button - Scroll to Top -->
    <button id="scrollToTop" class="fixed bottom-8 right-8 w-14 h-14 {{ in_array($role, ['student', 'coordinator', 'supervisor', 'hte', 'admin']) ? 'hidden' : '' }} @php
        echo match($role) {
            'student' => 'bg-blue-600 hover:bg-blue-700',
            'coordinator' => 'bg-green-600 hover:bg-green-700',
            'supervisor' => 'bg-purple-600 hover:bg-purple-700',
            'admin' => 'bg-red-600 hover:bg-red-700',
            default => 'bg-slate-600 hover:bg-slate-700'
        };
    @endphp text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center z-50 opacity-0 pointer-events-none hover-scale">
        <i class="fas fa-arrow-up text-xl"></i>
    </button>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 animate-fade-in">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center">
            <p class="text-sm text-slate-600">&copy; {{ date('Y') }} NGIPA. All rights reserved.</p>
        </div>
    </footer>
    <script src="{{ asset('js/animations.js') }}"></script>
    <script>
        // Role demo page animations
        document.addEventListener('DOMContentLoaded', function() {
            const role = '{{ $role }}';
            
            // Role-specific color schemes
            const roleColors = {
                'student': { primary: '#2563eb', secondary: '#3b82f6', light: '#dbeafe' },
                'coordinator': { primary: '#16a34a', secondary: '#22c55e', light: '#dcfce7' },
                'supervisor': { primary: '#9333ea', secondary: '#a855f7', light: '#f3e8ff' },
                'admin': { primary: '#dc2626', secondary: '#ef4444', light: '#fee2e2' }
            };

            const colors = roleColors[role] || roleColors['student'];

            // Animate step items with stagger effect
            const steps = document.querySelectorAll('.stagger-item');
            steps.forEach((step, index) => {
                step.style.opacity = '0';
                setTimeout(() => {
                    step.style.opacity = '1';
                    step.style.transform = 'translateX(0)';
                }, 300 + (index * 150));
            });

            // Add hover effect to step numbers with role-specific colors
            const stepNumbers = document.querySelectorAll('.hover-scale');
            stepNumbers.forEach(num => {
                num.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.2) rotate(5deg)';
                    this.style.boxShadow = `0 8px 16px ${colors.primary}40`;
                });
                num.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0deg)';
                    this.style.boxShadow = '';
                });
            });

            // Animate screenshot placeholders on scroll
            const screenshots = document.querySelectorAll('.hover-lift');
            const observerOptions = {
                threshold: 0.2,
                rootMargin: '0px 0px -100px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-scale-in');
                        entry.target.style.animationDelay = '0.1s';
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            screenshots.forEach(screenshot => {
                observer.observe(screenshot);
            });

            // Animate feature highlight cards
            const featureCards = document.querySelectorAll('.hover-lift');
            featureCards.forEach((card, index) => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                    this.style.boxShadow = `0 20px 40px ${colors.primary}20`;
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '';
                });
            });

            // Add pulse animation to "View Live" buttons
            const viewLiveButtons = document.querySelectorAll('a[href*="route"]');
            viewLiveButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.classList.add('animate-pulse');
                });
                btn.addEventListener('mouseleave', function() {
                    this.classList.remove('animate-pulse');
                });
            });

            // Animate icons on hover
            const icons = document.querySelectorAll('.fa-bolt, .fa-chart-line, .fa-image');
            icons.forEach(icon => {
                icon.parentElement.addEventListener('mouseenter', function() {
                    icon.style.transform = 'scale(1.3) rotate(10deg)';
                    icon.style.transition = 'transform 0.3s ease';
                });
                icon.parentElement.addEventListener('mouseleave', function() {
                    icon.style.transform = 'scale(1) rotate(0deg)';
                });
            });

            // Add smooth scroll behavior
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Animate page title
            const pageTitle = document.querySelector('h2.text-2xl');
            if (pageTitle) {
                pageTitle.classList.add('animate-fade-in-up');
            }

            // Add gradient animation to role-specific elements
            const roleElements = document.querySelectorAll(`[class*="${role}"]`);
            roleElements.forEach(el => {
                el.style.transition = 'all 0.3s ease';
            });

            // Scroll to top button functionality
            const scrollToTopBtn = document.getElementById('scrollToTop');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    scrollToTopBtn.style.opacity = '1';
                    scrollToTopBtn.style.pointerEvents = 'auto';
                    scrollToTopBtn.classList.add('animate-fade-in-up');
                } else {
                    scrollToTopBtn.style.opacity = '0';
                    scrollToTopBtn.style.pointerEvents = 'none';
                }
            });

            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                this.classList.add('animate-bounce');
                setTimeout(() => {
                    this.classList.remove('animate-bounce');
                }, 1000);
            });

            // Add parallax effect to header banner
            const banner = document.querySelector('[class*="bg-gradient-to-r"]');
            if (banner) {
                window.addEventListener('scroll', function() {
                    const scrolled = window.pageYOffset;
                    banner.style.transform = `translateY(${scrolled * 0.5}px)`;
                    banner.style.opacity = 1 - (scrolled / 500);
                });
            }

            // Add number counter animation for step count
            const stepCount = document.querySelector('span.text-2xl.font-bold');
            if (stepCount) {
                const targetNumber = parseInt(stepCount.textContent);
                let currentNumber = 0;
                const increment = targetNumber / 30;
                
                const counter = setInterval(() => {
                    currentNumber += increment;
                    if (currentNumber >= targetNumber) {
                        stepCount.textContent = targetNumber + ' Steps';
                        clearInterval(counter);
                    } else {
                        stepCount.textContent = Math.floor(currentNumber) + ' Steps';
                    }
                }, 50);
            }

            // Add interactive hover effects to all links
            const links = document.querySelectorAll('a');
            links.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px)';
                });
                link.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });

            // Animate border on scroll
            const tourSection = document.querySelector('.bg-white.rounded-lg.border');
            if (tourSection) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.borderColor = colors.primary;
                            entry.target.style.transition = 'border-color 0.5s ease';
                        }
                    });
                }, { threshold: 0.5 });
                
                observer.observe(tourSection);
            }

            console.log(`🎨 ${role.charAt(0).toUpperCase() + role.slice(1)} demo animations loaded!`);
        });
    </script>
</body>
</html>
