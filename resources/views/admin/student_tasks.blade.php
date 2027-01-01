@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Student Tasks</h1>
                    @if($student)
                        <p class="text-sm text-gray-500 mt-0.5">
                            {{ $student->fname }} {{ $student->lname }}
                            <span class="text-gray-400">&middot;</span>
                            {{ $student->student_id }}
                        </p>
                    @endif
                </div>
            </div>

            <a href="{{ route('admin.tasks') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Tasks
            </a>
        </div>

        @if($student)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                @if($tasks->count() > 0)
                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Task</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned By</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Priority</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Deadline</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($tasks as $task)
                                    <tr class="hover:bg-gray-50 transition duration-100">

                                        {{-- Task Title + Description --}}
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-semibold text-gray-900">{{ $task->title }}</p>
                                            @if($task->description)
                                                <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($task->description, 100) }}</p>
                                            @endif
                                        </td>

                                        {{-- Assigned By --}}
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $task->assigned_by }}</td>

                                        {{-- Priority Badge --}}
                                        <td class="px-6 py-4">
                                            @php
                                                $priorityClass = match($task->priority) {
                                                    'High'   => 'bg-red-100 text-red-700',
                                                    'Medium' => 'bg-yellow-100 text-yellow-700',
                                                    default  => 'bg-blue-100 text-blue-700',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $priorityClass }}">
                                                {{ $task->priority }}
                                            </span>
                                        </td>

                                        {{-- Status Badge --}}
                                        <td class="px-6 py-4">
                                            @php
                                                $statusClass = match($task->status) {
                                                    'Completed'   => 'bg-green-100 text-green-700',
                                                    'In Progress' => 'bg-blue-100 text-blue-700',
                                                    default       => 'bg-gray-100 text-gray-600',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                                {{ $task->status }}
                                            </span>
                                        </td>

                                        {{-- Deadline --}}
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            {{ \Carbon\Carbon::parse($task->deadline)->timezone('Asia/Manila')->format('F j, Y g:i A') }}
                                            @if(\Carbon\Carbon::parse($task->deadline)->isPast() && $task->status != 'Completed')
                                                <p class="text-xs text-red-500 mt-0.5 font-medium">Overdue</p>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="px-6 py-4">
                                            <a href="{{ route('supervisor.tasks.show', $task->id) }}"
                                               title="View Details"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-700 text-xs font-medium rounded-lg hover:bg-blue-100 transition duration-150">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                View
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($tasks->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">
                            {{ $tasks->links() }}
                        </div>
                    @endif

                @else
                    {{-- Empty State --}}
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <p class="text-gray-500 text-sm">No tasks assigned to this student yet.</p>
                    </div>
                @endif

            </div>

        @else
            {{-- Student Not Found --}}
            <div class="flex items-center gap-3 px-4 py-3 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg text-sm">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                Student not found.
            </div>
        @endif

    </div>
</div>
@endsection
