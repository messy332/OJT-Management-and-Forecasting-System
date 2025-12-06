@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900">Edit Progress Log</h1>
        <p class="text-gray-500 mt-2">Update crop activity and monitoring information</p>
    </div>
    
    <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden">
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        <form action="{{ route('farmer.progress-logs.update', $progressLog) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <!-- Crop Selection Section -->
            <div>
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-purple-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 017.5 5.25h9a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25h-9a2.25 2.25 0 01-2.25-2.25v-9z" />
                        </svg>
                        Crop Information
                    </h2>
                </div>

                <div class="space-y-5">
                    <div>
                        <label for="crop_id" class="block text-sm font-semibold text-gray-700 mb-2">Select Crop <span class="text-red-500">*</span></label>
                        <select name="crop_id" id="crop_id" 
                                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition {{ $errors->has('crop_id') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}"
                                @if($errors->has('crop_id')) aria-invalid="true" @endif required>
                            <option value="">Choose a crop</option>
                            @foreach($crops as $crop)
                                <option 
                                    value="{{ $crop->id }}" 
                                    data-planting="{{ $crop->planting_date ? $crop->planting_date->format('Y-m-d') : '' }}"
                                    data-actual="{{ $crop->actual_harvest_date ? $crop->actual_harvest_date->format('Y-m-d') : '' }}"
                                    {{ old('crop_id', $progressLog->crop_id) == $crop->id ? 'selected' : '' }}
                                >
                                    {{ $crop->crop_name }} ({{ $crop->variety }})
                                </option>
                            @endforeach
                        </select>
                        @error('crop_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p id="cropError" class="text-red-500 text-sm mt-1 hidden">This input field is required</p>
                    </div>
                </div>
            </div>

            <!-- Activity Information Section -->
            <div>
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-indigo-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Activity Information
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="log_date" class="block text-sm font-semibold text-gray-700 mb-2">Activity Date <span class="text-red-500">*</span></label>
                            <input type="date" name="log_date" id="log_date" value="{{ old('log_date', $progressLog->log_date->format('Y-m-d')) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed" 
                                   readonly>
                            @error('log_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p id="dateHint" class="text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div>
                            <label for="activity_type" class="block text-sm font-semibold text-gray-700 mb-2">Activity Type <span class="text-red-500">*</span></label>
                            <select name="activity_type" id="activity_type" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed" 
                                    disabled>
                                <option value="">Select Activity</option>
                                @foreach(\App\Models\ProgressLog::getActivityTypes() as $key => $label)
                                    <option value="{{ $key }}" {{ old('activity_type', $progressLog->activity_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="activity_type" value="{{ old('activity_type', $progressLog->activity_type) }}">
                            @error('activity_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p id="activityError" class="text-red-500 text-sm mt-1 hidden">This input field is required</p>
                        </div>

                        <div>
                            <label for="cost" class="block text-sm font-semibold text-gray-700 mb-2">Cost per Activity (₱) <span class="text-red-500">*</span></label>
                            <input type="text" name="cost" id="cost" value="{{ old('cost', $progressLog->cost) }}" 
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition {{ $errors->has('cost') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}"
                                   inputmode="decimal" placeholder="0.00"
                                   @if($errors->has('cost')) aria-invalid="true" @endif>
                            @error('cost')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p id="costError" class="text-red-500 text-sm mt-1 hidden">This input field is required</p>
                        </div>

                        <div>
                            <label for="weather_condition" class="block text-sm font-semibold text-gray-700 mb-2">Weather Condition <span class="text-red-500">*</span></label>
                            <select name="weather_condition" id="weather_condition" 
                                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition {{ $errors->has('weather_condition') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}"
                                    @if($errors->has('weather_condition')) aria-invalid="true" @endif required>
                                <option value="">Select Weather</option>
                                @foreach(\App\Models\ProgressLog::getWeatherConditions() as $key => $label)
                                    <option value="{{ $key }}" {{ old('weather_condition', $progressLog->weather_condition) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('weather_condition')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p id="weatherError" class="text-red-500 text-sm mt-1 hidden">This input field is required</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Section -->
            <div>
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.66V6.75a9 9 0 015.25-1.526c.055 0 .11 0 .162.01A9 9 0 0121 6.75v3.072M9 15h3.75m9-15H3.375c-1.135 0-2.098.845-2.192 1.976a48.424 48.424 0 00-.08 1.123v3.75m13.5-13.5H3.375c-1.135 0-2.098.845-2.192 1.976a48.422 48.422 0 00-.08 1.123v13.5m0-3.75h.375a9 9 0 019-9h.375m0 0H21" />
                        </svg>
                        Activity Details
                    </h2>
                </div>

                <div class="space-y-5">
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description <span class="text-red-500">*</span></label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none {{ $errors->has('description') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}"
                                  @if($errors->has('description')) aria-invalid="true" @endif required>{{ old('description', $progressLog->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p id="descHint" class="text-red-500 text-sm mt-1 hidden"></p>
                        <div class="flex items-center justify-between mt-1">
                            <p class="text-gray-500 text-xs"><span id="descCount">0</span>/1000</p>
                        </div>
                    </div>

                    <div>
                        <label for="observations" class="block text-sm font-semibold text-gray-700 mb-2">Observations <span class="text-red-500">*</span></label>
                        <textarea name="observations" id="observations" rows="3" 
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none {{ $errors->has('observations') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'border-gray-300' }}"
                                  @if($errors->has('observations')) aria-invalid="true" @endif required>{{ old('observations', $progressLog->observations) }}</textarea>
                        @error('observations')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p id="obsHint" class="text-red-500 text-sm mt-1 hidden"></p>
                        <div class="flex items-center justify-between mt-1">
                            <p class="text-gray-500 text-xs"><span id="obsCount">0</span>/1000</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information Section -->
            <div>
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-teal-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Additional Details
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="growth_stage" class="block text-sm font-semibold text-gray-700 mb-2">Growth Stage (1-10) <span class="text-red-500">*</span></label>
                            <input type="number" name="growth_stage" id="growth_stage" value="{{ old('growth_stage', $progressLog->growth_stage) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 cursor-not-allowed" 
                                   readonly min="1" max="10">
                            @error('growth_stage')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end gap-4 px-8 py-6 bg-gray-50 border-t border-gray-200">
            <a href="{{ route('farmer.progress-logs.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-100 transition">
                Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
                Update Log
            </button>
        </div>
        </form>
    </div>
@endsection

@push('scripts')
@vite('resources/js/progress-logs-edit.js')
@endpush
