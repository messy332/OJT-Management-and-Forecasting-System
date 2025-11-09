@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('announcements.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Announcements
            </a>
        </div>

        <!-- Announcement Content -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-8">
                <!-- Title and Priority -->
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-3xl font-bold text-gray-900">{{ $announcement->title }}</h1>
                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                @if($announcement->priority == 'urgent') bg-red-100 text-red-800
                                @elseif($announcement->priority == 'high') bg-orange-100 text-orange-800
                                @elseif($announcement->priority == 'normal') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($announcement->priority) }} Priority
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Meta Information -->
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-6 pb-6 border-b">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Posted by: <span class="font-medium">{{ $announcement->posted_by }}</span> ({{ ucfirst(str_replace('_', ' ', $announcement->posted_by_role)) }})</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>{{ $announcement->published_at ? $announcement->published_at->format('F d, Y g:i A') : $announcement->created_at->format('F d, Y g:i A') }}</span>
                    </div>
                    @if($announcement->expires_at)
                    <div class="flex items-center text-orange-600">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Expires: {{ $announcement->expires_at->format('F d, Y') }}</span>
                    </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="prose max-w-none mb-6">
                    <p class="text-gray-700 text-lg leading-relaxed whitespace-pre-line">{{ $announcement->content }}</p>
                </div>

                <!-- Visible To -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Visible to:</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($announcement->visible_to_roles as $role)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $role)) }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <!-- Actions -->
                @if(Auth::user()->isSuperAdmin() || Auth::user()->isCoordinator() || Auth::user()->isSupervisor())
                <div class="mt-6 pt-6 border-t flex items-center gap-3">
                    <a href="{{ route('announcements.edit', $announcement->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Edit Announcement
                    </a>
                    
                    @if($announcement->status == 'active')
                    <form action="{{ route('announcements.archive', $announcement->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors duration-200"
                            onclick="return confirm('Are you sure you want to archive this announcement?')">
                            Archive
                        </button>
                    </form>
                    @endif
                    
                    @if(Auth::user()->isSuperAdmin())
                    <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200"
                            onclick="return confirm('Are you sure you want to delete this announcement? This action cannot be undone.')">
                            Delete
                        </button>
                    </form>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
