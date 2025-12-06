@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900">Edit Crop</h1>
        <p class="text-gray-500 mt-2">Update crop information and planting schedule</p>
    </div>
    
    <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden">
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        <form action="{{ route('farmer.crops.update', $crop) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            <!-- Crop Information Section -->
            <div>
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-green-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 017.5 5.25h9a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25h-9a2.25 2.25 0 01-2.25-2.25v-9z" />
                        </svg>
                        Crop Information
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="crop_name" class="block text-sm font-semibold text-gray-700 mb-2">Crop Name</label>
                            <input type="text" id="crop_name_display" value="{{ $crop->crop_name }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed" 
                                   readonly disabled>
                            <input type="hidden" name="crop_name" id="crop_name" value="{{ $crop->crop_name }}">
                            @error('crop_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="variety" class="block text-sm font-semibold text-gray-700 mb-2">Variety <span class="text-red-500">*</span></label>
                            <input type="text" name="variety" id="variety" value="{{ old('variety', $crop->variety) }}" 
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition {{ $errors->has('variety') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}"
                                   @if($errors->has('variety')) aria-invalid="true" @endif required>
                            @error('variety')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="area_planted" class="block text-sm font-semibold text-gray-700 mb-2">Area Planted (hectares) <span class="text-red-500">*</span></label>
                            <input type="number" name="area_planted" id="area_planted" value="{{ old('area_planted', $crop->area_planted) }}" step="0.01" min="0.01"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition {{ $errors->has('area_planted') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                                   @if($errors->has('area_planted')) aria-invalid="true" @endif required>
                            @error('area_planted')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="season" class="block text-sm font-semibold text-gray-700 mb-2">Season <span class="text-red-500">*</span></label>
                            <select name="season" id="season" 
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition {{ $errors->has('season') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                                    @if($errors->has('season')) aria-invalid="true" @endif required>
                                <option value="">Select Season</option>
                                <option value="wet" {{ old('season', $crop->season) === 'wet' ? 'selected' : '' }}>Wet Season</option>
                                <option value="dry" {{ old('season', $crop->season) === 'dry' ? 'selected' : '' }}>Dry Season</option>
                                <option value="year-round" {{ old('season', $crop->season) === 'year-round' ? 'selected' : '' }}>Year-round</option>
                            </select>
                            @error('season')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                            <select name="status" id="status" 
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition {{ $errors->has('status') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                                    @if($errors->has('status')) aria-invalid="true" @endif required>
                                <option value="planted" {{ old('status', $crop->status) === 'planted' ? 'selected' : '' }}>Planted</option>
                                <option value="growing" {{ old('status', $crop->status) === 'growing' ? 'selected' : '' }}>Growing</option>
                                <option value="harvested" {{ old('status', $crop->status) === 'harvested' ? 'selected' : '' }}>Harvested</option>
                                <option value="failed" {{ old('status', $crop->status) === 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Planting Schedule Section -->
            <div>
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-amber-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0121 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        Planting Schedule
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="planting_date" class="block text-sm font-semibold text-gray-700 mb-2">Planting Date <span class="text-red-500">*</span></label>
                            <input type="date" name="planting_date" id="planting_date" value="{{ old('planting_date', $crop->planting_date->format('Y-m-d')) }}" 
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition {{ $errors->has('planting_date') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                                   @if($errors->has('planting_date')) aria-invalid="true" @endif required>
                            @error('planting_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p id="plantingHint" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div>
                            <label for="expected_harvest_date" class="block text-sm font-semibold text-gray-700 mb-2">Expected Harvest Date</label>
                            <input type="date" name="expected_harvest_date" id="expected_harvest_date" 
                                   value="{{ old('expected_harvest_date', $crop->expected_harvest_date ? $crop->expected_harvest_date->format('Y-m-d') : '') }}" 
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition {{ $errors->has('expected_harvest_date') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                            @error('expected_harvest_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p id="harvestHint" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div>
                            <label for="actual_harvest_date" class="block text-sm font-semibold text-gray-700 mb-2">Actual Harvest Date</label>
                            <input type="date" name="actual_harvest_date" id="actual_harvest_date" 
                                   value="{{ old('actual_harvest_date', $crop->actual_harvest_date ? $crop->actual_harvest_date->format('Y-m-d') : '') }}" 
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition {{ $errors->has('actual_harvest_date') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                            @error('actual_harvest_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p id="actualHarvestHint" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Yield Information Section -->
            <div>
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-orange-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-6-3.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                        Yield Information
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="expected_yield" class="block text-sm font-semibold text-gray-700 mb-2">Expected Yield (kg)</label>
                            <input type="number" name="expected_yield" id="expected_yield" value="{{ old('expected_yield', $crop->expected_yield) }}" step="0.01" min="0"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition {{ $errors->has('expected_yield') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                            @error('expected_yield')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="actual_yield" class="block text-sm font-semibold text-gray-700 mb-2">Actual Yield (kg)</label>
                            <input type="number" name="actual_yield" id="actual_yield" value="{{ old('actual_yield', $crop->actual_yield) }}" step="0.01" min="0"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition {{ $errors->has('actual_yield') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                            @error('actual_yield')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="harvest_image" class="block text-sm font-semibold text-gray-700 mb-2">Proof Image</label>
                            <input type="file" name="harvest_image" id="harvest_image" accept="image/*"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition {{ $errors->has('harvest_image') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                            @error('harvest_image')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if($crop->harvest_image)
                        <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-sm font-medium text-green-800 mb-3">Current Proof Image:</p>
                            <img src="{{ asset('storage/' . $crop->harvest_image) }}" alt="Harvest proof" class="h-40 w-40 object-cover rounded border border-green-300">
                            <label class="flex items-center mt-3">
                                <input type="checkbox" name="remove_harvest_image" class="rounded border-gray-300">
                                <span class="ml-2 text-sm text-green-700">Remove image</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end gap-4 px-8 py-6 bg-gray-50 border-t border-gray-200">

            <a href="{{ route('farmer.crops.show', $crop) }}" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-100 transition">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
                Update Crop
            </button>
        </div>
        </form>
    </div>
@endsection

@push('scripts')
@vite('resources/js/crops-edit.js')
@endpush
