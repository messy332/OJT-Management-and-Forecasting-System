@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Create New Announcement</h1>
                    <p class="text-gray-600 mt-1">Share important updates with students, supervisors, and coordinators</p>
                </div>
                <a href="{{ route('announcements.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Announcements
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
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
            <!-- Main Form - Left Side -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-blue-600 px-6 py-4">
                        <div class="flex items-center text-white">
                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                            </svg>
                            <div>
                                <h2 class="text-xl font-bold">Announcement Details</h2>
                                <p class="text-blue-100 text-sm">Fill in the information below to create a new announcement</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('announcements.store') }}" method="POST" class="p-6">
                        @csrf

                        <!-- Title -->
                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                </svg>
                                Announcement Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Enter a clear and concise title"
                                   value="{{ old('title') }}">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div class="mb-6">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Content <span class="text-red-500">*</span>
                            </label>
                            <textarea name="content" 
                                      id="content" 
                                      rows="8" 
                                      required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                      placeholder="Write your announcement content here. Be clear and provide all necessary details...">{{ old('content') }}</textarea>
                            @error('content')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Priority -->
                        <div class="mb-6">
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">
                                <svg class="w-4 h-4 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                Priority Level <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="priority-option cursor-pointer">
                                    <input type="radio" name="priority" value="low" class="priority-input hidden" {{ old('priority') == 'low' ? 'checked' : '' }}>
                                    <div class="priority-card bg-gray-50 border-2 border-gray-300 rounded-lg p-4 text-center transition-all hover:border-blue-500">
                                        <div class="text-lg font-bold text-gray-700">Low</div>
                                        <div class="text-xs text-gray-500 mt-1">General info</div>
                                    </div>
                                </label>
                                <label class="priority-option cursor-pointer">
                                    <input type="radio" name="priority" value="normal" class="priority-input hidden" {{ old('priority', 'normal') == 'normal' ? 'checked' : '' }}>
                                    <div class="priority-card bg-blue-50 border-2 border-blue-300 rounded-lg p-4 text-center transition-all hover:border-blue-500">
                                        <div class="text-lg font-bold text-blue-700">Normal</div>
                                        <div class="text-xs text-blue-500 mt-1">Standard</div>
                                    </div>
                                </label>
                                <label class="priority-option cursor-pointer">
                                    <input type="radio" name="priority" value="high" class="priority-input hidden" {{ old('priority') == 'high' ? 'checked' : '' }}>
                                    <div class="priority-card bg-orange-50 border-2 border-orange-300 rounded-lg p-4 text-center transition-all hover:border-orange-500">
                                        <div class="text-lg font-bold text-orange-700">High</div>
                                        <div class="text-xs text-orange-500 mt-1">Important</div>
                                    </div>
                                </label>
                                <label class="priority-option cursor-pointer">
                                    <input type="radio" name="priority" value="urgent" class="priority-input hidden" {{ old('priority') == 'urgent' ? 'checked' : '' }}>
                                    <div class="priority-card bg-red-50 border-2 border-red-300 rounded-lg p-4 text-center transition-all hover:border-red-500">
                                        <div class="text-lg font-bold text-red-700">Urgent</div>
                                        <div class="text-xs text-red-500 mt-1">Critical</div>
                                    </div>
                                </label>
                            </div>
                            @error('priority')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Visible To Roles -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                <svg class="w-4 h-4 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Visible To <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <label class="flex items-center p-4 bg-gray-50 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                                    <input type="checkbox" name="visible_to_roles[]" value="ojt_student" 
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                        {{ in_array('ojt_student', old('visible_to_roles', [])) ? 'checked' : '' }}>
                                    <span class="ml-3 text-gray-700 font-medium">OJT Students</span>
                                </label>
                                <label class="flex items-center p-4 bg-gray-50 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                                    <input type="checkbox" name="visible_to_roles[]" value="supervisor" 
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                        {{ in_array('supervisor', old('visible_to_roles', [])) ? 'checked' : '' }}>
                                    <span class="ml-3 text-gray-700 font-medium">Supervisors</span>
                                </label>
                                <label class="flex items-center p-4 bg-gray-50 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                                    <input type="checkbox" name="visible_to_roles[]" value="coordinator" 
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                        {{ in_array('coordinator', old('visible_to_roles', [])) ? 'checked' : '' }}>
                                    <span class="ml-3 text-gray-700 font-medium">Coordinators</span>
                                </label>
                                <label class="flex items-center p-4 bg-gray-50 border-2 border-gray-300 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-500 transition-all">
                                    <input type="checkbox" name="visible_to_roles[]" value="admin" 
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                        {{ in_array('admin', old('visible_to_roles', [])) ? 'checked' : '' }}>
                                    <span class="ml-3 text-gray-700 font-medium">Administrators</span>
                                </label>
                            </div>
                            @error('visible_to_roles')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Schedule Section -->
                        <div class="border-t border-gray-200 pt-6 mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                <svg class="w-5 h-5 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Schedule (Optional)
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Published At -->
                                <div>
                                    <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                                        Publish Date & Time
                                    </label>
                                    <input type="datetime-local" 
                                           name="published_at" 
                                           id="published_at"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           value="{{ old('published_at') }}">
                                    <p class="mt-1 text-xs text-gray-500">Leave empty to publish immediately</p>
                                    @error('published_at')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Expires At -->
                                <div>
                                    <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">
                                        Expiration Date & Time
                                    </label>
                                    <input type="datetime-local" 
                                           name="expires_at" 
                                           id="expires_at"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           value="{{ old('expires_at') }}">
                                    <p class="mt-1 text-xs text-gray-500">Leave empty for no expiration</p>
                                    @error('expires_at')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('announcements.index') }}" 
                               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-8 py-3 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                </svg>
                                Post Announcement
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="lg:col-span-1">
                <!-- Guidelines Card -->
                <div class="bg-blue-50 rounded-lg shadow-sm border border-blue-200 overflow-hidden mb-6">
                    <div class="bg-blue-600 px-6 py-4">
                        <h3 class="text-lg font-bold text-white">Announcement Guidelines</h3>
                    </div>

                    <div class="p-6">
                        <div class="space-y-4 text-sm">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">Be Clear and Concise</p>
                                    <p class="text-gray-600 mt-1">Use simple language and get straight to the point</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">Include Important Details</p>
                                    <p class="text-gray-600 mt-1">Add dates, times, locations, and action items</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">Choose Right Priority</p>
                                    <p class="text-gray-600 mt-1">Use urgent only for critical matters</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900">Select Target Audience</p>
                                    <p class="text-gray-600 mt-1">Choose who should see this announcement</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Priority Legend Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-900">Priority Levels</h3>
                    </div>

                    <div class="p-6">
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-gray-400 rounded-full mr-3"></div>
                                <div>
                                    <span class="font-semibold text-gray-900">Low:</span>
                                    <span class="text-gray-600"> General information, FYI</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <div>
                                    <span class="font-semibold text-gray-900">Normal:</span>
                                    <span class="text-gray-600"> Standard updates</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-orange-500 rounded-full mr-3"></div>
                                <div>
                                    <span class="font-semibold text-gray-900">High:</span>
                                    <span class="text-gray-600"> Important notices</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                                <div>
                                    <span class="font-semibold text-gray-900">Urgent:</span>
                                    <span class="text-gray-600"> Critical, immediate action</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Priority Selection Styles */
.priority-input:checked + .priority-card {
    border-width: 3px;
    transform: scale(1.05);
}

.priority-input:checked + .priority-card.bg-gray-50 {
    border-color: #6b7280;
    background-color: #f9fafb;
}

.priority-input:checked + .priority-card.bg-blue-50 {
    border-color: #3b82f6;
    background-color: #eff6ff;
}

.priority-input:checked + .priority-card.bg-orange-50 {
    border-color: #f97316;
    background-color: #fff7ed;
}

.priority-input:checked + .priority-card.bg-red-50 {
    border-color: #ef4444;
    background-color: #fef2f2;
}

.priority-card {
    transition: all 0.2s ease-in-out;
}

.priority-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add animation for priority selection
    const priorityInputs = document.querySelectorAll('.priority-input');
    
    priorityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const card = this.nextElementSibling;
            card.style.transform = 'scale(1.1)';
            setTimeout(() => {
                card.style.transform = 'scale(1.05)';
            }, 150);
        });
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const checkboxes = document.querySelectorAll('input[name="visible_to_roles[]"]');
        const checked = Array.from(checkboxes).some(cb => cb.checked);
        
        if (!checked) {
            e.preventDefault();
            alert('Please select at least one audience group for this announcement.');
            return false;
        }
    });
});
</script>
@endsection
