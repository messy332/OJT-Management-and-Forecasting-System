@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Add Progress Log</h1>
        <p class="text-gray-600 mt-2">Record farming activity and observations</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('progress-logs.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Farmer Selection -->
                <div class="md:col-span-4">
                    <label for="farmer_filter" class="block text-sm font-medium text-gray-700 mb-2">Select Farmer</label>
                    <select id="farmer_filter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <option value="">Choose a farmer</option>
                        @php
                            $farmers = $crops->map(fn($c) => $c->farmer)->unique('id')->sortBy('name');
                        @endphp
                        @foreach($farmers as $farmer)
                            <option value="{{ $farmer->id }}">{{ $farmer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Variety Selection -->
                <div class="md:col-span-4">
                    <label for="crop_id" class="block text-sm font-medium text-gray-700 mb-2">Select Rice Variety</label>
                    <select name="crop_id" id="crop_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
                            required>
                        <option value="">Choose a rice variety</option>
                        
                        @php
                                // Premium / Aromatic Market Varieties
                                $premiumVarieties = [
                                    'Princess Bea',
                                    'Dinorado',
                                    'Super Dinorado',
                                    'Angelica',
                                    'Super Angelica',
                                    'Milagrosa',
                                    'Harvester',
                                    'Sinandomeng',
                                    'Sinandomeng Special',
                                    'Hasmine (PhilRice aromatic)',
                                    'Jasmine / Thai Jasmine',
                                ];
                                // Regular Milled / Well-Milled Categories (quality grades)
                                $regularVarieties = [
                                    'Regular Rice',
                                    'Well-Milled Rice',
                                    'Premium Rice',
                                    'Blue Label',
                                    'Red Label',
                                    'Gold Label',
                                    'Diamond Rice',
                                ];
                                // Glutinous / Sticky Rice (Malagkit)
                                $glutinousVarieties = [
                                    'Malagkit White',
                                    'Malagkit Black',
                                    'Ominio (Purple sticky rice)',
                                    'Diket (Cordillera sticky rice)',
                                ];
                                // Heirloom / Native Varieties (also sold commercially)
                                $heirloomVarieties = [
                                    'Tinawon (white, red, pink)',
                                    'Unoy',
                                    'Unoy red rice',
                                    'Balatinaw (black)',
                                    'Kintoman',
                                ];
                                
                                $groupedCrops = [
                                    'A. Premium / Aromatic Market Varieties' => $crops->filter(fn($c) => in_array($c->variety, $premiumVarieties)),
                                    'B. Regular Milled / Well-Milled Categories' => $crops->filter(fn($c) => in_array($c->variety, $regularVarieties)),
                                    'C. Glutinous / Sticky Rice (Malagkit)' => $crops->filter(fn($c) => in_array($c->variety, $glutinousVarieties)),
                                    'D. Heirloom / Native Varieties' => $crops->filter(fn($c) => in_array($c->variety, $heirloomVarieties)),
                                    'Other Varieties' => $crops->filter(function($c) use ($premiumVarieties, $regularVarieties, $glutinousVarieties, $heirloomVarieties) {
                                        return !in_array($c->variety, array_merge($premiumVarieties, $regularVarieties, $glutinousVarieties, $heirloomVarieties));
                                    })
                                ];
                            @endphp
                        
                        @foreach($groupedCrops as $groupName => $groupCrops)
                            @if($groupCrops->count() > 0)
                                <optgroup label="{{ $groupName }}">
                                    @foreach($groupCrops as $crop)
                                        <option 
                                            value="{{ $crop->id }}" 
                                            data-farmer="{{ $crop->farmer_id }}"
                                            data-planting="{{ $crop->planting_date ? $crop->planting_date->format('Y-m-d') : '' }}"
                                            data-actual="{{ $crop->actual_harvest_date ? $crop->actual_harvest_date->format('Y-m-d') : '' }}"
                                            {{ old('crop_id', request('crop_id')) == $crop->id ? 'selected' : '' }}
                                        >
                                            {{ $crop->variety }} - {{ $crop->farmer->name }} ({{ $crop->planting_date ? $crop->planting_date->format('M d, Y') : 'N/A' }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </select>
                    @error('crop_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="cropHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <!-- Log Information -->
                <div class="md:col-span-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Activity Information</h3>
                </div>
                
                <div>
                    <label for="log_date" class="block text-sm font-medium text-gray-700 mb-2">Activity Date</label>
                    <input type="date" name="log_date" id="log_date" value="{{ old('log_date', date('Y-m-d')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 cursor-not-allowed" 
                           readonly required>
                    @error('log_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Activity date is set to today</p>
                </div>

                <div>
                    <label for="activity_type" class="block text-sm font-medium text-gray-700 mb-2">Activity Type</label>
                    <select name="activity_type" id="activity_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
                            required>
                        <option value="">Select Activity</option>
                        @foreach(\App\Models\ProgressLog::getActivityTypes() as $key => $label)
                            <option value="{{ $key }}" {{ old('activity_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('activity_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="activityHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div class="md:col-span-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center justify-between text-xs text-gray-500 mt-1">
                        <span>Letters only, no numbers or special characters</span>
                        <span><span id="descCount">0</span>/1000</span>
                    </div>
                    <p id="descHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <!-- Additional Information -->
                <div class="md:col-span-4 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Additional Details</h3>
                </div>

                <div>
                    <label for="cost" class="block text-sm font-medium text-gray-700 mb-2">Cost (₱)</label>
                    <input type="text" name="cost" id="cost" value="{{ old('cost') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                           inputmode="decimal" placeholder="0.00">
                    @error('cost')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Numbers only, up to 2 decimal places</p>
                </div>

                <div>
                    <label for="weather_condition" class="block text-sm font-medium text-gray-700 mb-2">Weather Condition</label>
                    <select name="weather_condition" id="weather_condition" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <option value="">Select Weather</option>
                        @foreach(\App\Models\ProgressLog::getWeatherConditions() as $key => $label)
                            <option value="{{ $key }}" {{ old('weather_condition') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('weather_condition')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="weatherHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="growth_stage" class="block text-sm font-medium text-gray-700 mb-2">Growth Stage (1-10)</label>
                    <input type="number" name="growth_stage" id="growth_stage" value="{{ old('growth_stage') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 cursor-not-allowed" 
                           readonly min="1" max="10">
                    <p class="text-gray-500 text-xs mt-1">Auto-calculated based on activity type (1=Seedling, 10=Ready for harvest)</p>
                    @error('growth_stage')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-4">
                    <label for="observations" class="block text-sm font-medium text-gray-700 mb-2">Observations</label>
                    <textarea name="observations" id="observations" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">{{ old('observations') }}</textarea>
                    @error('observations')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center justify-between text-xs text-gray-500 mt-1">
                        <span>Letters only, no numbers or special characters</span>
                        <span><span id="obsCount">0</span>/1000</span>
                    </div>
                    <p id="obsHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('progress-logs.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700">
                    Save Log
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
@vite('resources/js/progress-logs-create.js')
@endpush