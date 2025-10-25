@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Progress Logs</h1>
        <a href="{{ route('progress-logs.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium">
            Add New Log
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Farmer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Crop</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Growth Stage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Weather</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $log->log_date->format('M j, Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $log->log_date->format('l') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $log->crop->farmer->name }}</div>
                                <div class="text-sm text-gray-500">{{ $log->crop->farmer->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $log->crop->crop_name }}</div>
                                <div class="text-sm text-gray-500">{{ $log->crop->variety }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @switch($log->activity_type)
                                        @case('planting') bg-green-100 text-green-800 @break
                                        @case('watering') bg-blue-100 text-blue-800 @break
                                        @case('fertilizing') bg-yellow-100 text-yellow-800 @break
                                        @case('weeding') bg-orange-100 text-orange-800 @break
                                        @case('pest_control') bg-red-100 text-red-800 @break
                                        @case('harvesting') bg-purple-100 text-purple-800 @break
                                        @default bg-gray-100 text-gray-800
                                    @endswitch">
                                    {{ ucfirst(str_replace('_', ' ', $log->activity_type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($log->growth_stage)
                                    <div class="flex items-center">
                                        <div class="text-sm text-gray-900 mr-2">{{ $log->growth_stage }}/10</div>
                                        <div class="w-16 bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($log->growth_stage / 10) * 100 }}%"></div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $log->cost ? '₱' . number_format($log->cost, 2) : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($log->weather_condition)
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        @switch($log->weather_condition)
                                            @case('sunny') bg-yellow-100 text-yellow-800 @break
                                            @case('cloudy') bg-gray-100 text-gray-800 @break
                                            @case('rainy') bg-blue-100 text-blue-800 @break
                                            @case('stormy') bg-red-100 text-red-800 @break
                                            @default bg-gray-100 text-gray-800
                                        @endswitch">
                                        {{ ucfirst($log->weather_condition) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('progress-logs.show', $log) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                <a href="{{ route('progress-logs.edit', $log) }}" class="text-green-600 hover:text-green-900 mr-3">Edit</a>
                                <form action="{{ route('progress-logs.destroy', $log) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" 
                                            onclick="return confirm('Are you sure you want to delete this log?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                No progress logs found. <a href="{{ route('progress-logs.create') }}" class="text-purple-600 hover:text-purple-900">Add the first log</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($logs->hasPages())
            <div class="px-6 py-3 border-t border-gray-200">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection