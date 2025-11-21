<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <a href="{{ url()->previous() }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Student-Trainee's Performance Appraisal Report</h1>
                <p class="text-gray-600 mt-1">Office of the Student Internship Program</p>
            </div>

            <form action="{{ route('evaluations.store') }}" method="POST" id="evaluationForm">
                @csrf
                <input type="hidden" name="student_id" value="{{ $student->student_id }}">
                @if(isset($ojtInfo) && $ojtInfo)
                    <input type="hidden" name="ojt_id" value="{{ $ojtInfo->ojt_id }}">
                @endif
                <input type="hidden" name="evaluation_date" value="{{ date('Y-m-d') }}">

                @php
                    $user = Auth::user();
                    $userRole = $user->role ? $user->role->slug : null;
                    $canEditPart1 = in_array($userRole, ['super_admin', 'supervisor', 'ojt_student']);
                    $canEditPart2 = in_array($userRole, ['super_admin', 'coordinator']);
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Form -->
                    <div class="lg:col-span-2 space-y-6">
                        
                        <!-- Student Information Card -->
                        <div class="bg-white shadow-sm rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Information</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-600">Name of student-trainee:</p>
                                    <p class="font-semibold">{{ $student->fname }} {{ $student->lname }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Course/Year:</p>
                                    <p class="font-semibold">{{ $student->student_id }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Name of Company:</p>
                                    <p class="font-semibold">{{ $ojtInfo->assigned_office ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Semester/S.Y.:</p>
                                    <p class="font-semibold">{{ date('Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Part I - In-Plant Performance Appraisal (Supervisor) -->
                        @include('evaluations.partials.part1-form', ['canEdit' => $canEditPart1, 'user' => $user])

                        <!-- Part II - OJT Coordinator Performance Appraisal (Coordinator) -->
                        @include('evaluations.partials.part2-form', ['canEdit' => $canEditPart2, 'user' => $user])

                        <!-- Grading System -->
                        @include('evaluations.partials.grading-system')

                        <!-- Training Supervisor's Feedback Form -->
                        @include('evaluations.partials.feedback-form', ['canEdit' => $canEditPart1, 'user' => $user])

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-4">
                            <a href="{{ url()->previous() }}" 
                               class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Cancel
                            </a>
                            @if($canEditPart1 || $canEditPart2)
                            <button type="submit" 
                                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                </svg>
                                Save Evaluation
                            </button>
                            @endif
                        </div>
                    </div>

                    <!-- Sidebar -->
                    @include('evaluations.partials.sidebar', ['student' => $student, 'ojtInfo' => $ojtInfo])
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        // Calculate Part I total points
        document.querySelectorAll('input[name^="part1_"]').forEach(input => {
            if (input.type === 'radio') {
                input.addEventListener('change', calculatePart1Total);
            }
        });

        function calculatePart1Total() {
            let total = 0;
            const criteria = [
                'part1_reports_on_time', 'part1_reports_regularly', 'part1_request_permission',
                'part1_knows_work_well', 'part1_completes_assignment', 'part1_works_with_speed',
                'part1_ensures_quality', 'part1_produces_output', 'part1_displays_resourcefulness',
                'part1_requires_less_supervision', 'part1_has_initiative', 'part1_shows_interest',
                'part1_accepts_suggestions', 'part1_cooperates_well', 'part1_exhibits_honesty',
                'part1_follows_instruction', 'part1_observes_safety', 'part1_accepts_responsibility',
                'part1_respects_superiors', 'part1_shows_friendliness'
            ];

            criteria.forEach(name => {
                const selected = document.querySelector(`input[name="${name}"]:checked`);
                if (selected) {
                    total += parseInt(selected.value);
                }
            });

            document.getElementById('part1_total_display').textContent = total;
            document.getElementById('part1_total_points').value = total;
        }
    </script>
    @endpush
</x-app-layout>
