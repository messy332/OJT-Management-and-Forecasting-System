<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Evaluations') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Evaluate Assigned Students</h3>
                        <button onclick="openEvaluationModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            New Evaluation
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($students as $student)
                        <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900">
                                        {{ $student->schoolInformation->personalInformation->fname ?? 'N/A' }}
                                        {{ $student->schoolInformation->personalInformation->lname ?? '' }}
                                    </h4>
                                    <p class="text-sm text-gray-600">{{ $student->assigned_office ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="flex justify-between text-sm text-gray-600 mb-1">
                                    <span>Progress</span>
                                    <span>
                                        @if($student->required_ojt_hours > 0)
                                            {{ number_format(($student->hours_rendered ?? 0) / $student->required_ojt_hours * 100, 1) }}%
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </div>
                                @if($student->required_ojt_hours > 0)
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(($student->hours_rendered ?? 0) / $student->required_ojt_hours * 100, 100) }}%"></div>
                                </div>
                                @endif
                            </div>

                            <div class="flex space-x-2">
                                <button onclick="openEvaluationModal({{ $student->ojt_id }})" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-sm font-medium">
                                    Evaluate
                                </button>
                                <a href="{{ route('supervisor.students.show', $student->ojt_id) }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded text-sm font-medium text-center">
                                    View Details
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-lg font-medium text-gray-900">No students to evaluate</p>
                            <p class="text-sm text-gray-500">You don't have any assigned students yet.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Evaluation Modal -->
    <div id="evaluationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-slate-900">Student Evaluation</h3>
                    <button onclick="closeEvaluationModal()" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form id="evaluationForm" method="POST" action="{{ route('supervisor.evaluations.store') }}">
                    @csrf
                    <input type="hidden" id="student_id" name="ojt_id">

                    <div class="space-y-6">
                        <!-- Student Info Display -->
                        <div id="studentInfo" class="bg-gray-50 p-4 rounded-lg hidden">
                            <h4 class="font-semibold text-gray-900 mb-2">Evaluating:</h4>
                            <p id="studentName" class="text-gray-700"></p>
                            <p id="studentOffice" class="text-sm text-gray-600"></p>
                        </div>

                        <!-- Evaluation Criteria -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Technical Skills (1-5)</label>
                                <select name="technical_skills" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select rating</option>
                                    <option value="1">1 - Poor</option>
                                    <option value="2">2 - Below Average</option>
                                    <option value="3">3 - Average</option>
                                    <option value="4">4 - Good</option>
                                    <option value="5">5 - Excellent</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Work Attitude (1-5)</label>
                                <select name="work_attitude" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select rating</option>
                                    <option value="1">1 - Poor</option>
                                    <option value="2">2 - Below Average</option>
                                    <option value="3">3 - Average</option>
                                    <option value="4">4 - Good</option>
                                    <option value="5">5 - Excellent</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Communication Skills (1-5)</label>
                                <select name="communication" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select rating</option>
                                    <option value="1">1 - Poor</option>
                                    <option value="2">2 - Below Average</option>
                                    <option value="3">3 - Average</option>
                                    <option value="4">4 - Good</option>
                                    <option value="5">5 - Excellent</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Punctuality (1-5)</label>
                                <select name="punctuality" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select rating</option>
                                    <option value="1">1 - Poor</option>
                                    <option value="2">2 - Below Average</option>
                                    <option value="3">3 - Average</option>
                                    <option value="4">4 - Good</option>
                                    <option value="5">5 - Excellent</option>
                                </select>
                            </div>
                        </div>

                        <!-- Remarks/Feedback -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Remarks & Feedback</label>
                            <textarea name="remarks" rows="4" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Provide detailed feedback, strengths, areas for improvement, and recommendations..."></textarea>
                        </div>

                        <!-- Evaluation Period -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Evaluation Period Start</label>
                                <input type="date" name="evaluation_start" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Evaluation Period End</label>
                                <input type="date" name="evaluation_end" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="flex space-x-3 pt-4">
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
                                Submit Evaluation
                            </button>
                            <button type="button" onclick="closeEvaluationModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-3 px-4 rounded-lg transition duration-200">
                                Cancel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEvaluationModal(ojtId = null) {
            if (ojtId) {
                // Fetch student details and populate modal
                fetch(`/supervisor/students/${ojtId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('student_id').value = ojtId;
                        document.getElementById('studentName').textContent = `${data.student.fname} ${data.student.lname}`;
                        document.getElementById('studentOffice').textContent = data.student.assigned_office || 'N/A';
                        document.getElementById('studentInfo').classList.remove('hidden');
                    })
                    .catch(error => {
                        console.error('Error fetching student data:', error);
                    });
            }
            document.getElementById('evaluationModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeEvaluationModal() {
            document.getElementById('evaluationModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            document.getElementById('evaluationForm').reset();
            document.getElementById('studentInfo').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('evaluationModal');
            if (event.target === modal) {
                closeEvaluationModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeEvaluationModal();
            }
        });
    </script>
</x-app-layout>