@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $farmer->name }}</h1>
            <p class="text-gray-600 mt-1">Farmer Profile & Crop Monitoring</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('farmer.profile.edit') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md font-medium">
                Edit Profile
            </a>
            <a href="{{ route('farmer.crops.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium">
                Add Crop
            </a>
            <form action="{{ route('farmer.profile.destroy') }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md font-medium"
                        onclick="return confirm('Are you sure you want to delete your account? This will delete ALL your data including crops and logs. This action cannot be undone.')">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Personal Information -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Personal Information</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Full Name</label>
                        <p class="text-gray-900">{{ $farmer->name }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Age & Gender</label>
                        <p class="text-gray-900">{{ $farmer->age }} years old, {{ ucfirst($farmer->gender) }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Birth Date</label>
                        <p class="text-gray-900">{{ $farmer->birthdate ? $farmer->birthdate->format('F j, Y') : 'Not set' }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p class="text-gray-900">{{ $farmer->email }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Phone</label>
                        <p class="text-gray-900">{{ $farmer->phone ?: 'Not set' }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Address</label>
                        <p class="text-gray-900">{{ $farmer->address ?: 'Not set' }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Farm Size</label>
                        <p class="text-gray-900">{{ $farmer->farm_size }} hectares</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Farm Type</label>
                        <p class="text-gray-900 capitalize">{{ $farmer->farm_type }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-500">Status</label>
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full {{ $farmer->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($farmer->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Crops Overview -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Crops Overview</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Crop</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yield</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($crops as $crop)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $crop->crop_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $crop->variety }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $crop->area_planted }} ha
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @switch($crop->status)
                                                @case('planted') bg-blue-100 text-blue-800 @break
                                                @case('growing') bg-green-100 text-green-800 @break
                                                @case('harvested') bg-gray-100 text-gray-800 @break
                                                @case('failed') bg-red-100 text-red-800 @break
                                                @case('planned') bg-yellow-100 text-yellow-800 @break
                                            @endswitch">
                                            {{ ucfirst($crop->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $crop->progress_percentage ?? 0 }}%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $crop->progress_percentage ?? 0 }}%"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $crop->actual_yield ? number_format($crop->actual_yield, 2) . ' kg' : 'Pending' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('farmer.crops.show', $crop) }}" class="text-blue-600 hover:text-blue-900 inline-block" title="View Details">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        No crops registered yet. 
                                        <a href="{{ route('farmer.crops.create') }}" class="text-green-600 hover:text-green-900 font-medium">Add your first crop</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
