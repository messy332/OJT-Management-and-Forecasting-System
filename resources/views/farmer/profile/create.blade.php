@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow p-8">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900 uppercase">Farmer Profile</h1>
        </div>

        <form action="{{ route('farmer.profile.store') }}" method="POST">
            @csrf
            
            <!-- Personal Information Section -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Personal Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Full Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-500 cursor-not-allowed" 
                               readonly>
                    </div>

                    <!-- Phone Number -->
                    <div class="md:col-span-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               required>
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Birth Date -->
                    <div class="md:col-span-2">
                        <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-1">
                            Birth Date *</span>
                        </label>
                        <input type="date" name="birthdate" id="birthdate" value="{{ old('birthdate') }}" 
                               min="{{ now()->subYears(75)->format('Y-m-d') }}" 
                               max="{{ now()->subYears(18)->format('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               required>
                        @error('birthdate')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        @error('age')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div class="md:col-span-1">
                        <label for="age" class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                        <input type="text" id="age" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 text-gray-500" readonly>
                    </div>

                    <!-- Sex -->
                    <div class="md:col-span-1">
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Sex *</label>
                        <select name="gender" id="gender" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                                required>
                            <option value="">Select Sex</option>
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                        @error('gender')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                        <input type="text" name="address" id="address" value="{{ old('address') }}" 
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
                        <label for="farm_size" class="block text-sm font-medium text-gray-700 mb-1">Farm Size (hectares) *</label>
                        <input type="text" name="farm_size" id="farm_size" value="{{ old('farm_size') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                               placeholder="e.g. 2.50" inputmode="decimal" required>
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
                            <option value="crop" selected>Crop</option>
                        </select>
                        <p class="text-gray-500 text-xs mt-1">Farm type is set to Crop (Rice focus)</p>
                        <!-- Hidden input to ensure value is sent -->
                        <input type="hidden" name="farm_type" value="crop">
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('dashboard') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 font-medium">
                    Register Farmer
                </button>
            </div>
        </form>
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
            
            // Show warning if age is out of range
            if (age < 18 || age > 75) {
                ageInput.classList.add('text-red-600', 'font-semibold');
            } else {
                ageInput.classList.remove('text-red-600', 'font-semibold');
            }
        }

        birthdateInput.addEventListener('change', calculateAge);
        
        // Calculate on load if value exists
        if (birthdateInput.value) {
            calculateAge();
        }
    });
</script>
@endsection
