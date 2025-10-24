<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGIPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    
    <!-- Navigation -->
    <nav class="absolute top-0 w-full z-50 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-xl text-white">
                            N
                        </div>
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
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium transition duration-300">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition duration-200 shadow">
                          Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="flex-grow relative overflow-hidden">

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-16">
            <!-- Hero gallery (organized static images) -->
            <div class="mb-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="overflow-hidden rounded-2xl border border-slate-200">
                    <img src="{{ asset('images/hero1.jpg') }}" alt="Students collaborating" class="w-full h-64 object-cover" loading="lazy">
                </div>
                <div class="overflow-hidden rounded-2xl border border-slate-200">
                    <img src="{{ asset('images/hero2.jpg') }}" alt="Partner offices" class="w-full h-64 object-cover" loading="lazy">
                </div>
                <div class="overflow-hidden rounded-2xl border border-slate-200">
                    <img src="{{ asset('images/hero3.jpg') }}" alt="On-the-job training" class="w-full h-64 object-cover" loading="lazy">
                </div>
            </div>

            <div class="text-center">
                <h2 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight text-slate-900">
                    Elevate Your
                    <br/>
                    <span class="text-blue-600">Workflow Experience</span>
                </h2>
                <p class="mt-6 max-w-2xl mx-auto text-xl text-slate-600 leading-relaxed">
                    NGIPA transforms the way you manage data with cutting-edge technology, 
                    intuitive design, and enterprise-grade security.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center items-center">
                    @guest
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-lg font-semibold transition duration-200 shadow">
                            Get Started
                        </a>
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-white border border-slate-300 hover:bg-slate-50 rounded-xl text-lg font-semibold transition duration-200">
                            Sign In
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-green-600 hover:bg-green-700 text-white rounded-xl text-lg font-semibold transition duration-200 shadow">
                            Go to Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group relative bg-white border border-slate-200 rounded-2xl p-8 hover:border-blue-300 transition duration-200 hover:shadow">
                    <div class="relative">
                        <div class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center mb-6 text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Lightning Fast</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Experience blazing-fast performance with our optimized infrastructure designed for speed and reliability.
                        </p>
                    </div>
                </div>

                <div class="group relative bg-white border border-slate-200 rounded-2xl p-8 hover:border-blue-300 transition duration-200 hover:shadow">
                    <div class="relative">
                        <div class="w-14 h-14 bg-green-600 rounded-xl flex items-center justify-center mb-6 text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Fort Knox Security</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Military-grade encryption and advanced security protocols keep your data safe from any threat.
                        </p>
                    </div>
                </div>

                <div class="group relative bg-white border border-slate-200 rounded-2xl p-8 hover:border-blue-300 transition duration-200 hover:shadow">
                    <div class="relative">
                        <div class="w-14 h-14 bg-teal-600 rounded-xl flex items-center justify-center mb-6 text-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">Always Available</h3>
                        <p class="text-slate-600 leading-relaxed">
                            Round-the-clock support and 99.9% uptime guarantee ensures you're never left in the dark.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="bg-blue-50 border border-blue-200 rounded-3xl p-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <div>
                        <div class="text-5xl font-bold text-blue-600 mb-2">99.9%</div>
                        <div class="text-slate-600 text-lg">Uptime Guarantee</div>
                    </div>
                    <div>
                        <div class="text-5xl font-bold text-blue-600 mb-2">10k+</div>
                        <div class="text-slate-600 text-lg">Active Users</div>
                    </div>
                    <div>
                        <div class="text-5xl font-bold text-blue-600 mb-2">24/7</div>
                        <div class="text-slate-600 text-lg">Expert Support</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center text-sm">
            © 2025. All rights reserved in NGIPA.
        </div>
    </footer>

</body>
</html>