<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $demoData['name'] }} Demo - NGIPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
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
        <div class="bg-white rounded-lg border border-gray-200 p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold text-slate-900">Interactive Walkthrough</h2>
                <span class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm font-medium">
                    {{ count($demoData['screenshots']) }} Steps
                </span>
            </div>

            <!-- Steps -->
            <div class="space-y-8">
                @foreach($demoData['screenshots'] as $index => $screenshot)
                <div class="border-l-2 {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-300' : 'border-slate-300' }} pl-6 py-4">
                    <div class="flex items-start">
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
                            <div class="w-10 h-10 {{ $stepColorClass }} text-white rounded-lg flex items-center justify-center font-semibold text-sm">
                                {{ $index + 1 }}
                            </div>
                        </div>
                        <div class="ml-6 flex-1">
                            <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $screenshot['title'] }}</h3>
                            <p class="text-slate-600 mb-4">{{ $screenshot['description'] }}</p>
                            
                            <!-- Screenshot Placeholder -->
                            <div class="{{ in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50' : 'bg-slate-50' }} rounded-lg p-8 border {{ in_array($role, ['coordinator', 'supervisor']) ? 'border-green-200' : 'border-slate-200' }}">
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
                                           class="inline-block mt-4 px-6 py-2 {{ $btnColorClass }} text-white rounded-lg font-medium transition text-sm">
                                            <i class="fas fa-external-link-alt mr-2"></i>View Live
                                        </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>

                            <!-- Feature Highlights -->
                            @if($index === 0)
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="{{ in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50 border-green-100' : 'bg-slate-50 border-slate-100' }} rounded-lg p-4 border">
                                    <i class="fas fa-bolt {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }} mb-2"></i>
                                    <h4 class="font-semibold {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-900' : 'text-slate-900' }} mb-1 text-sm">Quick Access</h4>
                                    <p class="text-sm {{ in_array($role, ['coordinator', 'supervisor']) ? 'text-green-600' : 'text-slate-600' }}">Navigate easily with intuitive interface</p>
                                </div>
                                <div class="{{ in_array($role, ['coordinator', 'supervisor']) ? 'bg-green-50 border-green-100' : 'bg-slate-50 border-slate-100' }} rounded-lg p-4 border">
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

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center">
            <p class="text-sm text-slate-600">&copy; {{ date('Y') }} NGIPA. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
