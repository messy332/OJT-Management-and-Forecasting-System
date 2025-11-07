<div class="flex flex-wrap gap-3">
    @for($i = 1; $i <= 5; $i++)
    <label class="flex-1 min-w-[80px] cursor-pointer">
        <input type="radio" 
               name="{{ $name }}" 
               value="{{ $i }}" 
               class="peer sr-only" 
               required
               {{ (old($name) == $i || (isset($value) && $value == $i)) ? 'checked' : '' }}>
        <div class="border-2 border-gray-300 rounded-lg p-4 text-center transition-all peer-checked:border-green-500 peer-checked:bg-green-50 hover:border-green-300">
            <svg class="w-8 h-8 mx-auto mb-2 text-gray-400 peer-checked:text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
            <div class="text-2xl font-bold text-gray-900">{{ $i }}</div>
            <div class="text-xs text-gray-600 mt-1">
                @if($i == 1) Poor
                @elseif($i == 2) <span class="hidden sm:inline">Needs Improvement</span><span class="sm:hidden">Fair</span>
                @elseif($i == 3) Satisfactory
                @elseif($i == 4) Good
                @elseif($i == 5) Excellent
                @endif
            </div>
        </div>
    </label>
    @endfor
</div>
@error($name)
    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
@enderror
