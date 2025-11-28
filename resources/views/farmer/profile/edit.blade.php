@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('farmer.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-6 flex justify-center">
                <h1 class="text-3xl font-bold text-gray-900">EDIT PROFILE</h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $farmer->name) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('name') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           @if($errors->has('name')) aria-invalid="true" @endif required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $farmer->phone) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('phone') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           @if($errors->has('phone')) aria-invalid="true" @endif required>
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Birthdate</label>
                    <input type="date" name="birthdate" id="birthdate" value="{{ old('birthdate', $farmer->birthdate->format('Y-m-d')) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('birthdate') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           @if($errors->has('birthdate')) aria-invalid="true" @endif required>
                    @error('birthdate')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea name="address" id="address" rows="2" 
                              class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('address') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                              @if($errors->has('address')) aria-invalid="true" @endif required>{{ old('address', $farmer->address) }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                    <select name="gender" id="gender" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('gender') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                            @if($errors->has('gender')) aria-invalid="true" @endif required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $farmer->gender) === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $farmer->gender) === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $farmer->gender) === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="farm_size" class="block text-sm font-medium text-gray-700 mb-2">Farm Size (hectares)</label>
                    <input type="text" name="farm_size" id="farm_size" value="{{ old('farm_size', $farmer->farm_size) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('farm_size') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           inputmode="decimal" placeholder="e.g. 2.50">
                    @error('farm_size')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="farm_type" class="block text-sm font-medium text-gray-700 mb-2">Farm Type</label>
                    <input type="text" name="farm_type" id="farm_type" value="{{ old('farm_type', $farmer->farm_type) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('farm_type') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           placeholder="e.g. Rice Farm, Mixed Crop Farm">
                    @error('farm_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('farmer.profile.show') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Update Profile
                </button>
            </div>
        </form>

        <!-- Delete Account Section -->
        <div class="mt-8 pt-8 border-t border-gray-200">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Delete Account</h2>
            <p class="text-gray-600 mb-4">
                Once you delete your account, all of your data including crops and progress logs will be permanently deleted. This action cannot be undone.
            </p>
            <form action="{{ route('farmer.profile.destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone and all your data will be permanently deleted.');">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    Delete Account
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
