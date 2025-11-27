@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow p-6">
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('farmers.store') }}" method="POST" class="">
            @csrf
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 flex justify-center">FARMER PROFILE</h1>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-2">
                <!-- Personal Information -->
                <div class="md:col-span-4">
                    <h3 class="text-lg font-bold text-gray-900 mb-[-10px]">Personal Information</h3>
                </div>
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                           autocomplete="name" spellcheck="false" required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    {{-- <p id="nameHint" class="text-gray-500 text-xs mt-1">Letters only. Words separated by a single space. Each word capitalized.</p> --}}
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                           required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" inputmode="numeric" maxlength="15">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    {{-- <p class="text-gray-500 text-xs mt-1">Digits only, 10–15 digits.</p> --}}
                </div>

                <div>
                    <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Birth Date</label>
                    <input type="date" name="birthdate" id="birthdate" value="{{ old('birthdate') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                           required>
                    @error('birthdate')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="birthdateHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="age" class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                    <input type="number" name="age" id="age" value="{{ old('age') }}" min="18" max="100" readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-gray-50" 
                           required>
                    @error('age')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="ageHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Sex</label>
                    <select name="gender" id="gender" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                            required>
                        <option value="">Select Sex</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea name="address" id="address" rows="1" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Farm Information -->
                <div class="md:col-span-4 mt-0">
                    <h3 class="text-lg font-bold text-black mb-[-10px]">Farm Information</h3>
                </div>

                <div>
                    <label for="farm_size" class="block text-sm font-medium text-gray-700 mb-2">Farm Size (hectares)</label>
                    <input type="text" name="farm_size" id="farm_size" value="{{ old('farm_size') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" inputmode="decimal" placeholder="e.g. 2.50">
                    @error('farm_size')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    {{-- <p class="text-gray-500 text-xs mt-1">Number between 0.01 and 10000, up to 2 decimals.</p> --}}
                </div>

                <div>
                    <label for="farm_type" class="block text-sm font-medium text-gray-700 mb-2">Farm Type</label>
                    <select name="farm_type" id="farm_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 cursor-not-allowed" 
                            readonly disabled>
                        <option value="crop" selected>Crop</option>
                    </select>
                    <input type="hidden" name="farm_type" value="crop">
                    @error('farm_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Farm type is set to Crop (Rice focus)</p>
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('farmers.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Register Farmer
                </button>
            </div>
        </form>
    </div>

    <!-- Farmer Insights Section -->
    <div class="mt-8 pb-6">
        {{-- <h2 class="text-2xl font-bold text-white mb-4 text-center drop-shadow-lg">Why Register Farmers?</h2> --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Insight Card 1 -->
            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg p-5 border-l-4 border-green-500 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-3">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Track Progress</h3>
                </div>
                <p class="text-sm text-gray-600">Monitor crop growth and farming activities in real-time for better decision making.</p>
            </div>

            <!-- Insight Card 2 -->
            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg p-5 border-l-4 border-blue-500 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Data Analytics</h3>
                </div>
                <p class="text-sm text-gray-600">Generate insights from farming data to improve yield and productivity.</p>
            </div>

            <!-- Insight Card 3 -->
            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg p-5 border-l-4 border-yellow-500 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-3">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Resource Management</h3>
                </div>
                <p class="text-sm text-gray-600">Optimize resource allocation and reduce waste across all farming operations.</p>
            </div>

            <!-- Insight Card 4 -->
            <div class="bg-white/95 backdrop-blur-sm rounded-lg shadow-lg p-5 border-l-4 border-purple-500 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-3">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Community Support</h3>
                </div>
                <p class="text-sm text-gray-600">Connect farmers with resources, training, and support networks.</p>
            </div>
        </div>
    </div>
</div>
@push('scripts')
@vite('resources/js/farmers-create.js')
@endpush
@endsection