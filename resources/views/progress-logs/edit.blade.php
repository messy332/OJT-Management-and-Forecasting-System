@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
   

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('progress-logs.update', $progressLog) }}" method="POST">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900 flex justify-center">Edit Progress Log</h1>
                <p class="text-gray-600 mt-2 flex justify-center">Update activity record for {{ $progressLog->crop->crop_name }}</p>
            </div>
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <!-- Crop Selection -->
                <div class="md:col-span-2">
                    <label for="crop_id" class="block text-sm font-medium text-gray-700 mb-2">Select Crop</label>
                    <select name="crop_id" id="crop_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
                            required>
                        <option value="">Choose a crop</option>
                        @foreach($crops as $crop)
                            <option 
                                value="{{ $crop->id }}" 
                                data-planting="{{ $crop->planting_date ? $crop->planting_date->format('Y-m-d') : '' }}"
                                data-actual="{{ $crop->actual_harvest_date ? $crop->actual_harvest_date->format('Y-m-d') : '' }}"
                                {{ old('crop_id', $progressLog->crop_id) == $crop->id ? 'selected' : '' }}
                            >
                                {{ $crop->crop_name }} ({{ $crop->variety }}) - {{ $crop->farmer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('crop_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="cropHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <!-- Log Information -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-0">Activity Information</h3>
                </div>
                
                <div>
                    <label for="log_date" class="block text-sm font-medium text-gray-700 mb-2">Activity Date</label>
                    <input type="date" name="log_date" id="log_date" value="{{ old('log_date', $progressLog->log_date->format('Y-m-d')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
                           required>
                    @error('log_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="dateHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="activity_type" class="block text-sm font-medium text-gray-700 mb-2">Activity Type</label>
                    <select name="activity_type" id="activity_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
                            required>
                        <option value="">Select Activity</option>
                        @foreach(\App\Models\ProgressLog::getActivityTypes() as $key => $label)
                            <option value="{{ $key }}" {{ old('activity_type', $progressLog->activity_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('activity_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="activityHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                              required>{{ old('description', $progressLog->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center justify-between text-xs text-gray-500 mt-1">
                        <span>Required</span>
                        <span><span id="descCount">0</span>/1000</span>
                    </div>
                    <p id="descHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <!-- Additional Information -->
                <div class="md:col-span-2 mt-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-0">Additional Details</h3>
                </div>

                <div>
                    <label for="cost" class="block text-sm font-medium text-gray-700 mb-2">Cost (₱)</label>
                    <input type="number" name="cost" id="cost" value="{{ old('cost', $progressLog->cost) }}" step="0.01" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    @error('cost')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="costHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="weather_condition" class="block text-sm font-medium text-gray-700 mb-2">Weather Condition</label>
                    <select name="weather_condition" id="weather_condition" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <option value="">Select Weather</option>
                        @foreach(\App\Models\ProgressLog::getWeatherConditions() as $key => $label)
                            <option value="{{ $key }}" {{ old('weather_condition', $progressLog->weather_condition) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('weather_condition')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="weatherHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="growth_stage" class="block text-sm font-medium text-gray-700 mb-2">Growth Stage (1-10)</label>
                    <input type="number" name="growth_stage" id="growth_stage" value="{{ old('growth_stage', $progressLog->growth_stage) }}" min="1" max="10"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <p class="text-xs text-gray-500 mt-1">1 = Seedling, 10 = Ready for harvest</p>
                    @error('growth_stage')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="stageHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div class="md:col-span-2">
                    <label for="observations" class="block text-sm font-medium text-gray-700 mb-2">Observations</label>
                    <textarea name="observations" id="observations" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">{{ old('observations', $progressLog->observations) }}</textarea>
                    @error('observations')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center justify-end text-xs text-gray-500 mt-1">
                        <span><span id="obsCount">0</span>/1000</span>
                    </div>
                    <p id="obsHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('progress-logs.show', $progressLog) }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                    Update Log
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
@vite('resources/js/progress-logs-edit.js')
@endpush