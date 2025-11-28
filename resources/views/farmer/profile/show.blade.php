@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Profile Header -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $farmer->name }}</h1>
                <p class="text-gray-600 mt-1">Farmer Profile</p>
            </div>
            <a href="{{ route('farmer.profile.edit') }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Edit Profile
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500">Email</h3>
                <p class="mt-1 text-gray-900">{{ $farmer->email }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Phone</h3>
                <p class="mt-1 text-gray-900">{{ $farmer->phone }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Address</h3>
                <p class="mt-1 text-gray-900">{{ $farmer->address }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Age</h3>
                <p class="mt-1 text-gray-900">{{ $farmer->age }} years old</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Gender</h3>
                <p class="mt-1 text-gray-900">{{ ucfirst($farmer->gender) }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Farm Size</h3>
                <p class="mt-1 text-gray-900">{{ $farmer->farm_size ? $farmer->farm_size . ' hectares' : 'Not specified' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Farm Type</h3>
                <p class="mt-1 text-gray-900">{{ $farmer->farm_type ?? 'Not specified' }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Status</h3>
                <p class="mt-1">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        {{ $farmer->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($farmer->status) }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <!-- Crops Summary -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900">My Crops</h2>
            <a href="{{ route('farmer.crops.index') }}" 
               class="text-blue-600 hover:text-blue-800">
                View All →
            </a>
        </div>

        @if($crops->isEmpty())
            <p class="text-gray-500 text-center py-8">No crops registered yet.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($crops->take(3) as $crop)
                    <div class="border rounded-lg p-4">
                        <h3 class="font-semibold text-gray-900">{{ $crop->crop_name }}</h3>
                        <p class="text-sm text-gray-600">{{ $crop->variety }}</p>
                        <div class="mt-2 text-sm">
                            <p class="text-gray-700">Area: {{ $crop->area_planted }} ha</p>
                            <p class="text-gray-700">Season: {{ ucfirst($crop->season) }}</p>
                            <p class="mt-2">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $crop->status === 'planted' ? 'bg-blue-100 text-blue-800' : 
                                       ($crop->status === 'growing' ? 'bg-green-100 text-green-800' : 
                                       ($crop->status === 'harvested' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800')) }}">
                                    {{ ucfirst($crop->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
