@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit Farmer Profile</h1>
        <p class="text-gray-600 mt-2">Update {{ $farmer->name }}'s information</p>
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
        <form action="{{ route('farmers.update', $farmer) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Personal Information -->
                <div class="md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                </div>
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $farmer->name) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                           autocomplete="name" spellcheck="false" required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="nameHint" class="text-gray-500 text-xs mt-1">Letters only. Words separated by a single space. Each word capitalized.</p>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $farmer->email) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                           required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $farmer->phone) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" inputmode="numeric" maxlength="15">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Digits only, 10–15 digits.</p>
                </div>

                <div>
                    <label for="birthdate" class="block text-sm font-medium text-gray-700 mb-2">Birth Date</label>
                    <input type="date" name="birthdate" id="birthdate" value="{{ old('birthdate', $farmer->birthdate->format('Y-m-d')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                           required>
                    @error('birthdate')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="birthdateHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="age" class="block text-sm font-medium text-gray-700 mb-2">Age</label>
                    <input type="number" name="age" id="age" value="{{ old('age', $farmer->age) }}" min="18" max="100" readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-gray-50" 
                           required>
                    @error('age')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p id="ageHint" class="text-red-500 text-sm mt-1 hidden"></p>
                </div>

                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                    <select name="gender" id="gender" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                            required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $farmer->gender) === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $farmer->gender) === 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea name="address" id="address" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('address', $farmer->address) }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Farm Information -->
                <div class="md:col-span-2 mt-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Farm Information</h3>
                </div>

                <div>
                    <label for="farm_size" class="block text-sm font-medium text-gray-700 mb-2">Farm Size (hectares)</label>
                    <input type="text" name="farm_size" id="farm_size" value="{{ old('farm_size', $farmer->farm_size) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" inputmode="decimal" placeholder="e.g. 2.50">
                    @error('farm_size')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Number between 0.01 and 10000, up to 2 decimals.</p>
                </div>

                <div>
                    <label for="farm_type" class="block text-sm font-medium text-gray-700 mb-2">Farm Type</label>
                    <select name="farm_type" id="farm_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">Select Farm Type</option>
                        <option value="crop" {{ old('farm_type', $farmer->farm_type) === 'crop' ? 'selected' : '' }}>Crop</option>
                        <option value="livestock" {{ old('farm_type', $farmer->farm_type) === 'livestock' ? 'selected' : '' }}>Livestock</option>
                        <option value="mixed" {{ old('farm_type', $farmer->farm_type) === 'mixed' ? 'selected' : '' }}>Mixed</option>
                    </select>
                    @error('farm_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="status" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" 
                            required>
                        <option value="active" {{ old('status', $farmer->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $farmer->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('farmers.show', $farmer) }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const birthdateInput = document.getElementById('birthdate');
    const ageInput = document.getElementById('age');
    const ageHint = document.getElementById('ageHint');
    const birthdateHint = document.getElementById('birthdateHint');
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const farmSizeInput = document.getElementById('farm_size');
    function calcAge(dateStr) {
        if (!dateStr) return '';
        const dob = new Date(dateStr);
        if (isNaN(dob.getTime())) return '';
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
        return age;
    }
    function updateAge() {
        const a = calcAge(birthdateInput.value);
        if (a !== '' && a >= 0) ageInput.value = a;
        // Reset hints
        ageHint.classList.add('hidden');
        birthdateHint.classList.add('hidden');
        birthdateHint.textContent = '';
        ageHint.textContent = '';
        // Future date
        if (birthdateInput.value) {
            const dob = new Date(birthdateInput.value);
            const today = new Date();
            if (dob > today) {
                birthdateHint.textContent = 'Birth date must be in the past.';
                birthdateHint.classList.remove('hidden');
            }
        }
        // Age range hints
        if (a !== '' && (a < 0 || a < 18 || a > 100)) {
            if (a < 0) ageHint.textContent = 'Age is negative due to a future birth date and will not be accepted.';
            else if (a < 18) ageHint.textContent = 'Age must be at least 18 years old.';
            else if (a > 100) ageHint.textContent = 'Age cannot exceed 100 years.';
            ageHint.classList.remove('hidden');
        }
    }
    birthdateInput.addEventListener('change', updateAge);
    birthdateInput.addEventListener('input', updateAge);
    updateAge();

    // Name formatter: letters only, single spaces, title-case
    function formatName(v){
        v = v.replace(/[^A-Za-z ]+/g, '');
        v = v.replace(/\s+/g, ' ').trim();
        v = v.split(' ').filter(Boolean).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ');
        return v;
    }
    nameInput.addEventListener('input', () => {
        const pos = nameInput.selectionStart;
        const formatted = formatName(nameInput.value);
        nameInput.value = formatted;
        nameInput.setSelectionRange(pos, pos);
    });

    // Phone: digits only, limit 15
    phoneInput.addEventListener('input', () => {
        phoneInput.value = phoneInput.value.replace(/\D+/g, '').slice(0, 15);
    });

    // Farm size: allow up to 2 decimals
    function sanitizeFarmSize(v){
        v = v.replace(/[^\d.]/g, '');
        const parts = v.split('.');
        if (parts.length > 2) {
            v = parts[0] + '.' + parts.slice(1).join('');
        }
        v = v.replace(/^(\d{0,6})(?:\.(\d{0,2})?)?.*$/, (m, a, b) => b !== undefined ? (a + '.' + b) : a);
        return v;
    }
    farmSizeInput.addEventListener('input', () => {
        const sanitized = sanitizeFarmSize(farmSizeInput.value);
        farmSizeInput.value = sanitized;
    });
});
</script>
@endsection