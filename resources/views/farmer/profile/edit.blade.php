@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow p-8">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900 uppercase">Edit Farmer Profile</h1>
        </div>

        <form action="{{ route('farmer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Personal Information Section -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Personal Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Full Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $farmer->name) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ $farmer->email }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-500 cursor-not-allowed" 
                               readonly>
                    </div>

                    <!-- Phone Number -->
                    <div class="md:col-span-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $farmer->phone) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               required>
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Birth Date -->
                    <div class="md:col-span-2">
                        <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-1">Birth Date</label>
                        <input type="date" name="birthdate" id="birthdate" value="{{ old('birthdate', $farmer->birthdate->format('Y-m-d')) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               required>
                        @error('birthdate')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div class="md:col-span-1">
                        <label for="age" class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                        <input type="text" id="age" value="{{ $farmer->age }}" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-500" readonly>
                    </div>

                    <!-- Sex -->
                    <div class="md:col-span-1">
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Sex</label>
                        <select name="gender" id="gender" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                                required>
                            <option value="">Select Sex</option>
                            <option value="male" {{ old('gender', $farmer->gender) === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $farmer->gender) === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('gender')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $farmer->address) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               required>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Farm Information Section -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Farm Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Farm Size -->
                    <div>
                        <label for="farm_size" class="block text-sm font-medium text-gray-700 mb-1">Farm Size (hectares)</label>
                        <input type="text" name="farm_size" id="farm_size" value="{{ old('farm_size', $farmer->farm_size) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               placeholder="e.g. 2.50" inputmode="decimal">
                        @error('farm_size')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Farm Type -->
                    <div>
                        <label for="farm_type" class="block text-sm font-medium text-gray-700 mb-1">Farm Type</label>
                        <select name="farm_type" id="farm_type" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-700 cursor-not-allowed" 
                                readonly onclick="return false;">
                            <option value="Crop" selected>Crop</option>
                        </select>
                        <p class="text-gray-500 text-xs mt-1">Farm type is set to Crop (Rice focus)</p>
                        <!-- Hidden input to ensure value is sent -->
                        <input type="hidden" name="farm_type" value="Crop">
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('farmer.profile.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 font-medium">
                    Update Profile
                </button>
            </div>
        </form>

        <!-- Delete Account Section -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Delete Account</h2>
            <div class="bg-red-50 border border-red-200 rounded-md p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Warning</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <p>
                                Once you delete your account, all of your data including crops and progress logs will be permanently deleted. This action cannot be undone.
                            </p>
                        </div>
                        <div class="mt-4">
                            <form action="{{ route('farmer.profile.destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone and all your data will be permanently deleted.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    Delete Account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const birthdateInput = document.getElementById('birthdate');
        const ageInput = document.getElementById('age');

        function calculateAge() {
            const birthdate = new Date(birthdateInput.value);
            const today = new Date();
            
            if (isNaN(birthdate.getTime())) {
                ageInput.value = '';
                return;
            }

            let age = today.getFullYear() - birthdate.getFullYear();
            const m = today.getMonth() - birthdate.getMonth();
            
            if (m < 0 || (m === 0 && today.getDate() < birthdate.getDate())) {
                age--;
            }

            ageInput.value = age;
        }

        birthdateInput.addEventListener('change', calculateAge);
        
        // Calculate on load if value exists
        if (birthdateInput.value) {
            calculateAge();
        }
    });
</script>
@endsection
