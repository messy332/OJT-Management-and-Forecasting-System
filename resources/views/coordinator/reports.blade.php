<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 {{ __('Department Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Completion Rates -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">OJT Completion Rates</h3>
                        @if($reportData['completion_rates']->count() > 0)
                            <div class="space-y-4">
                                @foreach($reportData['completion_rates'] as $status)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-4 h-4 rounded-full mr-3
                                            @if($status->ojt_status == 'Completed') bg-green-500
                                            @elseif($status->ojt_status == 'Ongoing') bg-blue-500
                                            @else bg-gray-500 @endif">
                                        </div>
                                        <span class="text-gray-800 font-medium">{{ $status->ojt_status }}</span>
                                    </div>
                                    <span class="text-2xl font-bold text-gray-900">{{ $status->count }}</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No completion data available.</p>
                        @endif
                    </div>
                </div>

                <!-- Office Distribution -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Office Distribution</h3>
                        @if($reportData['office_distribution']->count() > 0)
                            <div class="space-y-4">
                                @foreach($reportData['office_distribution'] as $office)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <span class="text-blue-600 mr-3">🏢</span>
                                        <span class="text-gray-800 font-medium">{{ $office->assigned_office }}</span>
                                    </div>
                                    <span class="text-2xl font-bold text-gray-900">{{ $office->count }}</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No office distribution data available.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Export Options -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Export Reports</h3>
                    <div class="flex space-x-4">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            📄 Export PDF
                        </button>
                        <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            📊 Export Excel
                        </button>
                        <button class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                            📋 Export CSV
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>