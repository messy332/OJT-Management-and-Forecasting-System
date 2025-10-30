<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📝 {{ __('Create Evaluation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Evaluate {{ $student->schoolInformation->personalInformation->fname ?? 'Student' }} 
                                {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                            </h3>
                            <p class="text-sm text-gray-600">Student ID: {{ $student->student_id }}</p>
                        </div>
                        <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                            ← Back to Student
                        </a>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Evaluation System Under Development</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>The evaluation system is currently being developed. This feature will allow you to:</p>
                                    <ul class="list-disc list-inside mt-2 space-y-1">
                                        <li>Rate student performance across multiple criteria</li>
                                        <li>Provide detailed feedback and comments</li>
                                        <li>Track evaluation history and progress</li>
                                        <li>Generate evaluation reports</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Placeholder Evaluation Form -->
                    <form method="POST" action="{{ route('supervisor.evaluations.store', $student->ojt_id) }}" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Overall Performance</label>
                                <select name="overall_performance" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                                    <option value="">Select Rating</option>
                                    <option value="excellent">Excellent (5)</option>
                                    <option value="very_good">Very Good (4)</option>
                                    <option value="good">Good (3)</option>
                                    <option value="fair">Fair (2)</option>
                                    <option value="poor">Poor (1)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Attendance Rating</label>
                                <select name="attendance_rating" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                                    <option value="">Select Rating</option>
                                    <option value="excellent">Excellent (5)</option>
                                    <option value="very_good">Very Good (4)</option>
                                    <option value="good">Good (3)</option>
                                    <option value="fair">Fair (2)</option>
                                    <option value="poor">Poor (1)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Work Quality</label>
                                <select name="work_quality" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                                    <option value="">Select Rating</option>
                                    <option value="excellent">Excellent (5)</option>
                                    <option value="very_good">Very Good (4)</option>
                                    <option value="good">Good (3)</option>
                                    <option value="fair">Fair (2)</option>
                                    <option value="poor">Poor (1)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Communication Skills</label>
                                <select name="communication_skills" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                                    <option value="">Select Rating</option>
                                    <option value="excellent">Excellent (5)</option>
                                    <option value="very_good">Very Good (4)</option>
                                    <option value="good">Good (3)</option>
                                    <option value="fair">Fair (2)</option>
                                    <option value="poor">Poor (1)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Comments and Feedback</label>
                            <textarea name="comments" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Provide detailed feedback about the student's performance, strengths, and areas for improvement..."></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recommendations</label>
                            <textarea name="recommendations" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Any recommendations for the student's future development..."></textarea>
                        </div>

                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                                Cancel
                            </a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700" disabled>
                                Submit Evaluation (Coming Soon)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>