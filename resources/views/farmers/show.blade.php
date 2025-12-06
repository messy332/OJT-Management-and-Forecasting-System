@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">{{ $farmer->name }}</h1>
            <p class="text-gray-500 mt-2">Farmer Profile & Crop Monitoring</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('farmers.edit', $farmer) }}" 
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit Profile
            </a>
            <a href="{{ route('crops.create') }}?farmer_id={{ $farmer->id }}" 
                class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Crop
            </a>
            <form action="{{ route('farmers.destroy', $farmer) }}" method="POST" onsubmit="return confirm('Delete this farmer? This cannot be undone.');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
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
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Farmer Information -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Personal Information Card -->
            <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Personal Information</h2>
                </div>
                
                <div class="p-6 space-y-5">
                    <div class="border-b border-gray-100 pb-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Full Name</p>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $farmer->name }}</p>
                    </div>
                    
                    <div class="border-b border-gray-100 pb-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Age & Gender</p>
                        <p class="text-gray-900 mt-1">{{ $farmer->age }} years old • <span class="capitalize">{{ $farmer->gender }}</span></p>
                    </div>
                    
                    <div class="border-b border-gray-100 pb-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Birth Date</p>
                        <p class="text-gray-900 mt-1">{{ $farmer->birthdate->format('M d, Y') }}</p>
                    </div>
                    
                    <div class="border-b border-gray-100 pb-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Email</p>
                        <p class="text-gray-900 mt-1 break-all">{{ $farmer->email }}</p>
                    </div>
                    
                    <div class="border-b border-gray-100 pb-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Phone</p>
                        <p class="text-gray-900 mt-1">{{ $farmer->phone ?: '—' }}</p>
                    </div>
                    
                    <div class="border-b border-gray-100 pb-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Address</p>
                        <p class="text-gray-900 mt-1">{{ $farmer->address ?: '—' }}</p>
                    </div>
                    
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</p>
                        <span class="inline-block mt-2 px-3 py-1 text-sm font-semibold rounded-full 
                            {{ $farmer->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($farmer->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Farm Information Card -->
            <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Farm Information</h2>
                </div>
                
                <div class="p-6 space-y-5">
                    <div class="border-b border-gray-100 pb-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Farm Size</p>
                        <p class="text-lg font-semibold text-gray-900 mt-1">{{ $farmer->farm_size }} hectares</p>
                    </div>
                    
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Farm Type</p>
                        <p class="text-gray-900 mt-1 capitalize">{{ $farmer->farm_type ?: '—' }}</p>
                    </div>
                </div>
            </div>

            <!-- Farm Statistics Card -->
            <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Farm Statistics</h2>
                </div>
                
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <span class="text-gray-700 font-medium">Total Crops</span>
                        <span class="text-2xl font-bold text-blue-600">{{ $farmer->crops->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <span class="text-gray-700 font-medium">Active Crops</span>
                        <span class="text-2xl font-bold text-green-600">{{ $farmer->activeCrops->count() }}</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
                        <span class="text-gray-700 font-medium">Total Yield</span>
                        <span class="text-2xl font-bold text-amber-600">{{ number_format($farmer->total_yield, 2) }} kg</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-indigo-50 rounded-lg">
                        <span class="text-gray-700 font-medium">Avg Growth Stage</span>
                        <span class="text-2xl font-bold text-indigo-600">{{ $farmer->average_growth_stage }}/10</span>
                    </div>
                </div>
            </div>

            <!-- Supporting Document -->
            @if($farmer->supporting_document)
                <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-4">
                        <h2 class="text-lg font-semibold text-white">Supporting Document</h2>
                    </div>
                    
                    <div class="p-6">
                        <p class="text-sm text-gray-600 mb-4">Proof of farm ownership</p>
                        <a href="{{ asset('storage/' . $farmer->supporting_document) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-medium transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            View Document
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Crops Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Crops Overview</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Crop Name</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Area</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Progress</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Yield</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($farmer->crops as $crop)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $crop->crop_name }}</div>
                                        <div class="text-xs text-gray-500 mt-1">{{ $crop->variety }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-900">{{ $crop->area_planted }} ha</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                            @switch($crop->status)
                                                @case('planted') bg-blue-100 text-blue-800 @break
                                                @case('growing') bg-green-100 text-green-800 @break
                                                @case('harvested') bg-gray-100 text-gray-800 @break
                                                @case('failed') bg-red-100 text-red-800 @break
                                            @endswitch">
                                            {{ ucfirst($crop->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-xs">
                                                <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full transition-all" style="width: {{ $crop->progress_percentage }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-gray-700 min-w-fit">{{ $crop->progress_percentage }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-900">
                                            @if($crop->actual_yield)
                                                {{ number_format($crop->actual_yield, 2) }} kg
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <a href="{{ route('crops.show', $crop) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 transition" title="View Crop">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center">
                                        <p class="text-gray-500 mb-3">No crops registered yet.</p>
                                        <a href="{{ route('crops.create') }}?farmer_id={{ $farmer->id }}" class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                            Add the first crop
                                        </a>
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