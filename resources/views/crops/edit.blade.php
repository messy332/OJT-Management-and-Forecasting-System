@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit Crop</h1>
        <p class="text-gray-600 mt-2">Update {{ $crop->crop_name }} information</p>
    </div>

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
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Farmer Selection -->
                <div class="md:col-span-2">
                    <label for="farmer_id" class="block text-sm font-medium text-gray-700 mb-2">Select Farmer</label>
                    <select name="farmer_id" id="farmer_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            required>
                        <option value="">Choose a farmer</option>
                        @foreach($farmers as $farmer)
                            <option value="{{ $farmer->id }}" {{ old('farmer_id', $crop->farmer_id) == $farmer->id ? 'selected' : '' }}>
                                {{ $farmer->name }} ({{ $farmer->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('farmer_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Crop Information -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Crop Information</h3>
                </div>
                
                <div>
                    <label for="crop_name" class="block text-sm font-medium text-gray-700 mb-2">Crop Name</label>
                    <input type="text" name="crop_name" id="crop_name" value="{{ old('crop_name', $crop->crop_name) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           required>
                    @error('crop_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Letters only. Words separated by a single space. Each word capitalized.</p>
                </div>

                <div>
                    <label for="variety" class="block text-sm font-medium text-gray-700 mb-2">Variety</label>
                    <input type="text" name="variety" id="variety" value="{{ old('variety', $crop->variety) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('variety')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Letters only. Words separated by a single space. Each word capitalized.</p>
                </div>

                <div>
                    <label for="area_planted" class="block text-sm font-medium text-gray-700 mb-2">Area Planted (hectares)</label>
                    <input type="number" name="area_planted" id="area_planted" value="{{ old('area_planted', $crop->area_planted) }}" step="0.01" min="0.01"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           required>
                    @error('area_planted')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="season" class="block text-sm font-medium text-gray-700 mb-2">Season</label>
                    <select name="season" id="season" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            required>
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
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            required>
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
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Planting Schedule</h3>
                </div>

                <div>
                    <label for="planting_date" class="block text-sm font-medium text-gray-700 mb-2">Planting Date</label>
                    <input type="date" name="planting_date" id="planting_date" value="{{ old('planting_date', $crop->planting_date->format('Y-m-d')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           required>
                    @error('planting_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="plantingHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="expected_harvest_date" class="block text-sm font-medium text-gray-700 mb-2">Expected Harvest Date</label>
                    <input type="date" name="expected_harvest_date" id="expected_harvest_date" 
                           value="{{ old('expected_harvest_date', $crop->expected_harvest_date ? $crop->expected_harvest_date->format('Y-m-d') : '') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('actual_harvest_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Yield Information -->
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Yield Information</h3>
                </div>

                <div>
                    <label for="expected_yield" class="block text-sm font-medium text-gray-700 mb-2">Expected Yield (kg)</label>
                    <input type="number" name="expected_yield" id="expected_yield" value="{{ old('expected_yield', $crop->expected_yield) }}" step="0.01" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('expected_yield')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="actual_yield" class="block text-sm font-medium text-gray-700 mb-2">Actual Yield (kg)</label>
                    <input type="number" name="actual_yield" id="actual_yield" value="{{ old('actual_yield', $crop->actual_yield) }}" step="0.01" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('actual_yield')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" id="notes" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $crop->notes) }}</textarea>
                    @error('notes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center justify-between mt-1">
                        <p class="text-gray-500 text-xs">Optional</p>
                        <p class="text-gray-500 text-xs"><span id="notesCount">0</span>/1000</p>
                    </div>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
  const planting = document.getElementById('planting_date');
  const harvest = document.getElementById('expected_harvest_date');
  const plantingHint = document.getElementById('plantingHint');
  const harvestHint = document.getElementById('harvestHint');
  const notes = document.getElementById('notes');
  const cropName = document.getElementById('crop_name');
  const variety = document.getElementById('variety');
  const harvestSuggestWrap = document.getElementById('harvestSuggestWrap');
  const harvestSuggest = document.getElementById('harvestSuggest');
  const applyHarvestSuggest = document.getElementById('applyHarvestSuggest');

  const today = new Date();
  const todayStr = today.toISOString().slice(0,10);
  // Disallow past planting dates: min is today
  planting.min = todayStr;
  // Disallow past harvest dates by default (will be overridden by planting+1)
  harvest.min = todayStr;

  // Rules for suggestion (days to harvest)
  const cropRules = {
    'Rice': 120,
    'Corn': 100,
    'Tomato': 100,
    'Lettuce': 45,
    'Carrot': 110,
    'Eggplant': 100,
    'Cabbage': 110
  };
  const cropVarietyRules = {
    'rice:ir64': 115,
    'tomato:cherry tomato': 95,
    'corn:yellow corn': 105
  };
  function normalizedName(v){ return (v || '').trim().toLowerCase(); }
  function ruleDaysFor(name, variety){
    const cropKey = Object.keys(cropRules).find(k => k.toLowerCase() === normalizedName(name));
    const v = normalizedName(variety);
    const c = normalizedName(name);
    const cvKey = `${c}:${v}`;
    if (cropVarietyRules[cvKey] != null) return cropVarietyRules[cvKey];
    return cropKey ? cropRules[cropKey] : null;
  }

  function parseDate(v){
    const d = new Date(v);
    return isNaN(d.getTime()) ? null : d;
  }
  function addDays(date, days){
    const d = new Date(date);
    d.setDate(d.getDate() + days);
    return d;
  }
  function fmt(d){ return d.toISOString().slice(0,10); }
  function daysBetween(a, b){
    const ms = b.getTime() - a.getTime();
    return Math.floor(ms / (1000*60*60*24));
  }

  function validateDates(){
    plantingHint.classList.add('hidden'); plantingHint.textContent='';
    harvestHint.classList.add('hidden'); harvestHint.textContent='';
    harvestSuggestWrap.classList.add('hidden'); harvestSuggest.textContent='';

    const p = parseDate(planting.value);
    const h = parseDate(harvest.value);

    if (p){
      const minHarvest = addDays(p, 1);
      harvest.min = fmt(minHarvest);
      if (p < parseDate(todayStr)){
        plantingHint.textContent = 'Planting date cannot be in the past.';
        plantingHint.classList.remove('hidden');
      }
    }

    // Show suggestion chip (do not auto-fill)
    const daysRule = ruleDaysFor(cropName.value, variety.value);
    if (p && daysRule){
      const effectiveDays = Math.max(daysRule, 90);
      const suggested = addDays(p, effectiveDays);
      const s = fmt(suggested);
      harvestSuggest.textContent = `Suggested based on crop${variety.value ? ' & variety' : ''} (${effectiveDays} days): ${s}`;
      harvestSuggestWrap.classList.remove('hidden');
      applyHarvestSuggest.onclick = () => { harvest.value = s; validateDates(); };
    } else if (p && !daysRule) {
      // Fallback: suggest 90 days if no rule available
      const suggested = addDays(p, 90);
      const s = fmt(suggested);
      harvestSuggest.textContent = `Suggested default (90 days): ${s}`;
      harvestSuggestWrap.classList.remove('hidden');
      applyHarvestSuggest.onclick = () => { harvest.value = s; validateDates(); };
    }

    if (p && h){
      if (fmt(p) === fmt(h)){
        harvestHint.textContent = 'Harvest date must be after planting date (not the same day).';
        harvestHint.classList.remove('hidden');
      } else if (h <= p){
        harvestHint.textContent = 'Harvest date must be after the planting date.';
        harvestHint.classList.remove('hidden');
      } else {
        const diff = daysBetween(p, h);
        if (diff < 90) {
          harvestHint.textContent = 'Harvest date should be at least 90 days after the planting date.';
          harvestHint.classList.remove('hidden');
        }
      }
    }
  }

  planting.addEventListener('change', validateDates);
  planting.addEventListener('input', validateDates);
  harvest.addEventListener('change', validateDates);
  harvest.addEventListener('input', validateDates);
  validateDates();

  // Name/Variety: letters only, single spaces, title-case
  function formatWords(v){
    v = v.replace(/[^A-Za-z ]+/g, '');
    v = v.replace(/\s+/g, ' ').trim();
    v = v.split(' ').filter(Boolean).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ');
    return v;
  }
  cropName.addEventListener('input', () => {
    const pos = cropName.selectionStart;
    const formatted = formatWords(cropName.value);
    cropName.value = formatted;
    cropName.setSelectionRange(pos, pos);
  });
  variety.addEventListener('input', () => {
    const pos = variety.selectionStart;
    const formatted = formatWords(variety.value);
    variety.value = formatted;
    variety.setSelectionRange(pos, pos);
  });

  // Notes: live counter and sentence-case on blur
  function updateNotesCount(){
    if (!notes) return;
    if (notes.value.length > 1000) notes.value = notes.value.slice(0, 1000);
    const c = document.getElementById('notesCount');
    if (c) c.textContent = notes.value.length;
  }
  function formatNotes(){
    if (!notes) return;
    let lines = notes.value.split(/\r?\n/).map(line => {
      line = line.replace(/\s+/g, ' ').trim();
      if (line.length === 0) return line;
      return line.charAt(0).toUpperCase() + line.slice(1);
    });
    notes.value = lines.join('\n');
    updateNotesCount();
  }
  if (notes){
    notes.addEventListener('input', updateNotesCount);
    notes.addEventListener('blur', formatNotes);
    updateNotesCount();
  }
});
</script>
@endpush