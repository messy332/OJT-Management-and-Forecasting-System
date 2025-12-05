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
        <form action="{{ route('crops.update', $crop) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-6 flex justify-center">
                <h1 class="text-3xl font-bold text-gray-900">EDIT CROP</h1>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-2">
                <!-- Farmer Selection -->
                <div class="md:col-span-4">
                    <label for="farmer_search" class="block text-sm font-medium text-gray-700 mb-2">Select Farmer</label>
                    <div class="relative">
                        <input type="text" id="farmer_search" placeholder="Search farmer by name..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500">
                        <select name="farmer_id" id="farmer_id" 
                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('farmer_id') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                                @if($errors->has('farmer_id')) aria-invalid="true" @endif required>
                            <option value="">Choose a farmer</option>
                            @foreach($farmers as $farmer)
                                <option value="{{ $farmer->id }}" data-name="{{ strtolower($farmer->name) }}" {{ old('farmer_id', $crop->farmer_id) == $farmer->id ? 'selected' : '' }}>
                                    {{ $farmer->name }} ({{ $farmer->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('farmer_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Crop Information -->
                <div class="md:col-span-4">
                    <h3 class="text-lg font-bold text-gray-900 mb-0">Crop Information</h3>
                </div>
                
                <div>
                    <label for="crop_name" class="block text-sm font-medium text-gray-700 mb-2">Crop Name</label>
                    <input type="text" name="crop_name" id="crop_name" value="{{ old('crop_name', $crop->crop_name) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('crop_name') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           @if($errors->has('crop_name')) aria-invalid="true" @endif required>
                    @error('crop_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="variety" class="block text-sm font-medium text-gray-700 mb-2">Variety</label>
                    <input type="text" name="variety" id="variety" value="{{ old('variety', $crop->variety) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('variety') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                    @error('variety')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="area_planted" class="block text-sm font-medium text-gray-700 mb-2">Area Planted (hectares)</label>
                    <input type="number" name="area_planted" id="area_planted" value="{{ old('area_planted', $crop->area_planted) }}" step="0.01" min="0.01"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('area_planted') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           @if($errors->has('area_planted')) aria-invalid="true" @endif required>
                    @error('area_planted')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="season" class="block text-sm font-medium text-gray-700 mb-2">Season</label>
                    <select name="season" id="season" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('season') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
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
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="status" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('status') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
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

                <!-- Dates -->
                <div class="md:col-span-4 mt-2">
                    <h3 class="text-lg font-bold text-gray-900 mb-0">Planting Schedule</h3>
                </div>

                <div>
                    <label for="planting_date" class="block text-sm font-medium text-gray-700 mb-2">Planting Date</label>
                    <input type="date" name="planting_date" id="planting_date" value="{{ old('planting_date', $crop->planting_date->format('Y-m-d')) }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('planting_date') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}" 
                           @if($errors->has('planting_date')) aria-invalid="true" @endif required>
                    @error('planting_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="plantingHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="expected_harvest_date" class="block text-sm font-medium text-gray-700 mb-2">Expected Harvest Date</label>
                    <input type="date" name="expected_harvest_date" id="expected_harvest_date" 
                           value="{{ old('expected_harvest_date', $crop->expected_harvest_date ? $crop->expected_harvest_date->format('Y-m-d') : '') }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('expected_harvest_date') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                    @error('expected_harvest_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="harvestHint" class="text-red-500 text-sm mt-1 hidden"></p>
                    <div id="harvestSuggestWrap" class="text-gray-500 text-xs mt-1 hidden">
                        <span id="harvestSuggest"></span>
                        <button type="button" id="applyHarvestSuggest" class="ml-2 inline-flex items-center px-2 py-0.5 border border-blue-300 text-blue-700 rounded hover:bg-blue-50">Apply</button>
                    </div>
                </div>

                <div>
                    <label for="actual_harvest_date" class="block text-sm font-medium text-gray-700 mb-2">Actual Harvest Date</label>
                    <input type="date" name="actual_harvest_date" id="actual_harvest_date" 
                           value="{{ old('actual_harvest_date', $crop->actual_harvest_date ? $crop->actual_harvest_date->format('Y-m-d') : '') }}" 
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('actual_harvest_date') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                    @error('actual_harvest_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="actualHarvestHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <!-- Yield Information -->
                <div class="md:col-span-4 mt-2">
                    <h3 class="text-lg font-bold text-gray-900 mb-0">Yield Information</h3>
                </div>

                <div>
                    <label for="expected_yield" class="block text-sm font-medium text-gray-700 mb-2">Expected Yield (kg)</label>
                    <input type="number" name="expected_yield" id="expected_yield" value="{{ old('expected_yield', $crop->expected_yield) }}" step="0.01" min="0"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('expected_yield') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                    @error('expected_yield')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="actual_yield" class="block text-sm font-medium text-gray-700 mb-2">Actual Yield (kg)</label>
                    <input type="number" name="actual_yield" id="actual_yield" value="{{ old('actual_yield', $crop->actual_yield) }}" step="0.01" min="0"
                           class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:border-blue-500 focus:ring-blue-500 {{ $errors->has('actual_yield') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}">
                    @error('actual_yield')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>


            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('crops.show', $crop) }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Update Crop
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/crops-edit.js')
@endpush