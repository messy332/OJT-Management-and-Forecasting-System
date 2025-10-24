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
                        <button onclick="openRegisterModal()" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-lg font-semibold transition duration-200 shadow">
                            Get Started
                        </button>
                        <button onclick="openLoginModal()" class="px-8 py-4 bg-white border border-slate-300 hover:bg-slate-50 rounded-xl text-lg font-semibold transition duration-200">
                            Sign In
                        </button>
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

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeLoginModal()"></div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="w-full">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-xl text-white">
                                        N
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900">Sign In to NGIPA</h3>
                                </div>
                                <button onclick="closeLoginModal()" class="text-gray-400 hover:text-gray-600 transition duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Login form -->
                            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                                @csrf
                                
                                <!-- Session Status -->
                                @if (session('status'))
                                    <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-md text-sm">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <!-- Email Address -->
                                <div>
                                    <label for="modal_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input id="modal_email" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror" 
                                           type="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required 
                                           autofocus 
                                           autocomplete="username"
                                           placeholder="Enter your email"
                                           onblur="validateEmail(this)">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                    <div id="modal_email_error" class="mt-1 text-sm text-red-600 hidden"></div>
                                </div>

                                <!-- Password -->
                                <div>
                                    <label for="modal_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                    <div class="relative">
                                        <input id="modal_password" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 pr-10 @error('password') border-red-500 @enderror" 
                                               type="password" 
                                               name="password" 
                                               required 
                                               autocomplete="current-password"
                                               placeholder="Enter your password"
                                               onblur="validatePassword(this)">
                                        <button type="button" 
                                                onclick="togglePassword('modal_password')" 
                                                class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                                id="password-toggle-btn">
                                            <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <svg id="eye-off-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                    <div id="modal_password_error" class="mt-1 text-sm text-red-600 hidden"></div>
                                </div>

                                <!-- Remember Me -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <input id="modal_remember_me" 
                                               type="checkbox" 
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" 
                                               name="remember">
                                        <label for="modal_remember_me" class="ml-2 block text-sm text-gray-900">
                                            Remember me
                                        </label>
                                    </div>
                                    @if (Route::has('password.request'))
                                        <button type="button" onclick="openForgotPasswordModal()" class="text-sm text-blue-600 hover:text-blue-500">
                                            Forgot password?
                                        </button>
                                    @endif
                                </div>

                                <!-- Submit button -->
                                <div class="flex flex-col space-y-3">
                                    <button type="submit" 
                                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                        Sign In
                                    </button>
                                    <div class="text-center">
                                        <span class="text-sm text-gray-600">Don't have an account? </span>
                                        <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium">
                                            Register here
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeRegisterModal()"></div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="w-full">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-xl text-white">
                                        N
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900">Create Account</h3>
                                </div>
                                <button onclick="closeRegisterModal()" class="text-gray-400 hover:text-gray-600 transition duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Register form -->
                            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                                @csrf
                                
                                <!-- Session Status -->
                                @if (session('status'))
                                    <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-md text-sm">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <!-- Name -->
                                <div>
                                    <label for="register_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                    <input id="register_name" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror" 
                                           type="text" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           required 
                                           autofocus 
                                           autocomplete="name"
                                           placeholder="Enter your full name"
                                           onblur="validateName(this)">
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                    <div id="register_name_error" class="mt-1 text-sm text-red-600 hidden"></div>
                                </div>

                                <!-- Email Address -->
                                <div>
                                    <label for="register_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input id="register_email" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror" 
                                           type="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required 
                                           autocomplete="email"
                                           placeholder="Enter your email"
                                           onblur="validateEmail(this)">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                    <div id="register_email_error" class="mt-1 text-sm text-red-600 hidden"></div>
                                </div>

                                <!-- Password -->
                                <div>
                                    <label for="register_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                    <div class="relative">
                                        <input id="register_password" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 pr-10 @error('password') border-red-500 @enderror" 
                                               type="password" 
                                               name="password" 
                                               required 
                                               autocomplete="new-password"
                                               placeholder="Create a password"
                                               onblur="validateRegisterPassword(this)">
                                        <button type="button" 
                                                onclick="togglePassword('register_password')" 
                                                class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                                id="register-password-toggle-btn">
                                            <svg id="register-eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <svg id="register-eye-off-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                    <div id="register_password_error" class="mt-1 text-sm text-red-600 hidden"></div>
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label for="register_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                    <input id="register_password_confirmation" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                           type="password" 
                                           name="password_confirmation" 
                                           required 
                                           autocomplete="new-password"
                                           placeholder="Confirm your password"
                                           onblur="validatePasswordConfirmation(this)">
                                    <div id="register_password_confirmation_error" class="mt-1 text-sm text-red-600 hidden"></div>
                                </div>

                                <!-- Submit button -->
                                <div class="flex flex-col space-y-3">
                                    <button type="submit" 
                                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                        Create Account
                                    </button>
                                    <div class="text-center">
                                        <span class="text-sm text-gray-600">Already have an account? </span>
                                        <button type="button" onclick="switchToLoginModal()" class="text-sm text-blue-600 hover:text-blue-500 font-medium">
                                            Sign in here
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div id="forgotPasswordModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeForgotPasswordModal()"></div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="w-full">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-xl text-white">
                                        N
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900">Reset Password</h3>
                                </div>
                                <button onclick="closeForgotPasswordModal()" class="text-gray-400 hover:text-gray-600 transition duration-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Description -->
                            <div class="mb-6">
                                <p class="text-sm text-gray-600">
                                    Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
                                </p>
                            </div>

                            <!-- Forgot password form -->
                            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                                @csrf
                                
                                <!-- Session Status -->
                                @if (session('status'))
                                    <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-md text-sm">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <!-- Email Address -->
                                <div>
                                    <label for="forgot_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input id="forgot_email" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror" 
                                           type="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required 
                                           autofocus 
                                           autocomplete="email"
                                           placeholder="Enter your email address"
                                           onblur="validateEmail(this)">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                    <div id="forgot_email_error" class="mt-1 text-sm text-red-600 hidden"></div>
                                </div>

                                <!-- Submit button -->
                                <div class="flex flex-col space-y-3">
                                    <button type="submit" 
                                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                        Email Password Reset Link
                                    </button>
                                    <div class="text-center">
                                        <span class="text-sm text-gray-600">Remember your password? </span>
                                        <button type="button" onclick="switchToLoginModal()" class="text-sm text-blue-600 hover:text-blue-500 font-medium">
                                            Sign in here
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Validation functions
        function validateEmail(input) {
            const email = input.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const errorDiv = document.getElementById(input.id + '_error');
            
            if (!email) {
                showFieldError(input, errorDiv, 'Email is required');
                return false;
            } else if (!emailRegex.test(email)) {
                showFieldError(input, errorDiv, 'Please enter a valid email address');
                return false;
            } else {
                clearFieldError(input, errorDiv);
                return true;
            }
        }

        function validateName(input) {
            const name = input.value.trim();
            const nameRegex = /^[A-Za-z\s]{2,50}$/;
            const errorDiv = document.getElementById(input.id + '_error');
            
            if (!name) {
                showFieldError(input, errorDiv, 'Full name is required');
                return false;
            } else if (!nameRegex.test(name)) {
                showFieldError(input, errorDiv, 'Name must be 2-50 letters and spaces only');
                return false;
            } else {
                clearFieldError(input, errorDiv);
                return true;
            }
        }

        function validatePassword(input) {
            const password = input.value;
            const errorDiv = document.getElementById(input.id + '_error');
            
            if (!password) {
                showFieldError(input, errorDiv, 'Password is required');
                return false;
            } else if (password.length < 8) {
                showFieldError(input, errorDiv, 'Password must be at least 8 characters');
                return false;
            } else {
                clearFieldError(input, errorDiv);
                return true;
            }
        }

        function validateRegisterPassword(input) {
            const password = input.value;
            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            const errorDiv = document.getElementById(input.id + '_error');
            
            if (!password) {
                showFieldError(input, errorDiv, 'Password is required');
                return false;
            } else if (password.length < 8) {
                showFieldError(input, errorDiv, 'Password must be at least 8 characters');
                return false;
            } else if (!passwordRegex.test(password)) {
                showFieldError(input, errorDiv, 'Password must contain uppercase, lowercase, number, and special character');
                return false;
            } else {
                clearFieldError(input, errorDiv);
                return true;
            }
        }

        function validatePasswordConfirmation(input) {
            const password = document.getElementById('register_password').value;
            const confirmation = input.value;
            const errorDiv = document.getElementById(input.id + '_error');
            
            if (!confirmation) {
                showFieldError(input, errorDiv, 'Please confirm your password');
                return false;
            } else if (password !== confirmation) {
                showFieldError(input, errorDiv, 'Passwords do not match');
                return false;
            } else {
                clearFieldError(input, errorDiv);
                return true;
            }
        }

        function showFieldError(input, errorDiv, message) {
            input.classList.add('border-red-500');
            input.classList.remove('border-gray-300');
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
        }

        function clearFieldError(input, errorDiv) {
            input.classList.remove('border-red-500');
            input.classList.add('border-gray-300');
            errorDiv.classList.add('hidden');
        }

        // Modal functions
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

        function openForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function switchToLoginModal() {
            closeRegisterModal();
            closeForgotPasswordModal();
            openLoginModal();
        }

        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            
            if (inputId === 'modal_password') {
                const eyeIcon = document.getElementById('eye-icon');
                const eyeOffIcon = document.getElementById('eye-off-icon');
                
                if (input.getAttribute('type') === 'password') {
                    input.setAttribute('type', 'text');
                    eyeIcon.classList.add('hidden');
                    eyeOffIcon.classList.remove('hidden');
                } else {
                    input.setAttribute('type', 'password');
                    eyeIcon.classList.remove('hidden');
                    eyeOffIcon.classList.add('hidden');
                }
            } else if (inputId === 'register_password') {
                const eyeIcon = document.getElementById('register-eye-icon');
                const eyeOffIcon = document.getElementById('register-eye-off-icon');
                
                if (input.getAttribute('type') === 'password') {
                    input.setAttribute('type', 'text');
                    eyeIcon.classList.add('hidden');
                    eyeOffIcon.classList.remove('hidden');
                } else {
                    input.setAttribute('type', 'password');
                    eyeIcon.classList.remove('hidden');
                    eyeOffIcon.classList.add('hidden');
                }
            }
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLoginModal();
                closeRegisterModal();
                closeForgotPasswordModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('loginModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeLoginModal();
            }
        });

        document.getElementById('registerModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeRegisterModal();
            }
        });

        document.getElementById('forgotPasswordModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeForgotPasswordModal();
            }
        });
    </script>

</body>
</html>