<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGIPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .gradient-animation {
            background-size: 200% 200%;
            animation: gradient 15s ease infinite;
        }
    </style>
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
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent">NGIPA</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium transition duration-300">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-gradient-to-r from-blue-600 to-green-600 hover:from-blue-700 hover:to-green-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition duration-300 shadow-lg hover:shadow-blue-500/50">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2 rounded-lg text-sm font-medium transition duration-300">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-green-600 hover:from-blue-700 hover:to-green-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition duration-300 shadow-lg hover:shadow-blue-500/50">
                          Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="flex-grow relative overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 float-animation"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-green-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 float-animation" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-cyan-400 rounded-full mix-blend-multiply filter blur-3xl opacity-10 float-animation" style="animation-delay: 4s;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20">
            <div class="text-center">
                <!-- <div class="inline-block mb-4 px-4 py-2 bg-gradient-to-r from-purple-500/10 to-pink-500/10 border border-purple-500/20 rounded-full">
                    <span class="text-sm font-medium bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                        ✨ Welcome to the Future of Data Management
                    </span>
                </div> -->
                <h2 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                    <span class="bg-gradient-to-r from-slate-900 via-blue-600 to-green-600 bg-clip-text text-transparent">
                        Elevate Your
                    </span>
                    <br/>
                    <span class="bg-gradient-to-r from-blue-500 via-teal-500 to-green-500 bg-clip-text text-transparent gradient-animation">
                        Workflow Experience
                    </span>
                </h2>
                <p class="mt-6 max-w-2xl mx-auto text-xl text-slate-600 leading-relaxed">
                    NGIPA transforms the way you manage data with cutting-edge technology, 
                    intuitive design, and enterprise-grade security.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center items-center">
                    @guest
                        <a href="{{ route('register') }}" class="group relative px-8 py-4 bg-gradient-to-r from-blue-600 to-green-600 rounded-xl text-lg font-semibold transition duration-300 hover:scale-105 shadow-2xl hover:shadow-blue-500/50 overflow-hidden">
                            <span class="relative z-10">Get Started</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-blue-600 opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        </a>
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-white/70 backdrop-blur-sm border border-slate-300 rounded-xl text-lg font-semibold transition duration-300 hover:bg-white hover:scale-105">
                            Sign In
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="group relative px-8 py-4 bg-gradient-to-r from-blue-600 to-green-600 rounded-xl text-lg font-semibold transition duration-300 hover:scale-105 shadow-2xl hover:shadow-blue-500/50 overflow-hidden">
                            <span class="relative z-10">Go to Dashboard</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-green-600 to-blue-600 opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        </a>
                    @endguest
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group relative bg-white border border-slate-200 rounded-2xl p-8 hover:border-blue-300 transition duration-300 hover:scale-105 shadow-sm">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-100/50 to-green-100/50 rounded-2xl opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    <div class="relative">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300 text-white">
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

                <div class="group relative bg-white border border-slate-200 rounded-2xl p-8 hover:border-blue-300 transition duration-300 hover:scale-105 shadow-sm">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-100/50 to-green-100/50 rounded-2xl opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    <div class="relative">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300 text-white">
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

                <div class="group relative bg-white border border-slate-200 rounded-2xl p-8 hover:border-blue-300 transition duration-300 hover:scale-105 shadow-sm">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-100/50 to-green-100/50 rounded-2xl opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    <div class="relative">
                        <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300 text-white">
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
            <div class="bg-gradient-to-r from-blue-100 to-green-100 border border-blue-200 rounded-3xl p-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <div>
                        <div class="text-5xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent mb-2">99.9%</div>
                        <div class="text-slate-600 text-lg">Uptime Guarantee</div>
                    </div>
                    <div>
                        <div class="text-5xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent mb-2">10k+</div>
                        <div class="text-slate-600 text-lg">Active Users</div>
                    </div>
                    <div>
                        <div class="text-5xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent mb-2">24/7</div>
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