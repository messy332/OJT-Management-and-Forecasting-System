@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $isCoordinatorOnlyEdit = ($coordinatorOnlyEdit ?? false) === true;
        @endphp
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ $mode === 'edit' ? 'Edit Student Performance Appraisal' : 'Student Trainee Performance Appraisal' }}
            </h2>
            <a href="{{ route('evaluations.supervisor-student.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Back to list</a>
        </div>

        <form method="POST" action="{{ $mode === 'edit' ? route('evaluations.supervisor-student.update', $form->id) : route('evaluations.supervisor-student.store') }}">
            @csrf
            @if($mode === 'edit')
                @method('PUT')
            @endif

            <div class="bg-white border border-black overflow-hidden">
                <table class="w-full border-collapse text-sm">
                    <tbody>
                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">A. Trainee Information</td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium w-1/4">Student ID</td>
                            <td class="border border-black px-4 py-2 w-1/4">
                                @if($mode === 'create')
                                    <select name="student_id" id="student_id" class="w-full border border-gray-300 rounded px-3 py-2">
                                        <option value="">Select student</option>
                                        @foreach($students as $student)
                                            <option
                                                value="{{ $student->student_id }}"
                                                data-name="{{ $student->prefill_name }}"
                                                data-course-year="{{ $student->prefill_course_year }}"
                                                data-semester="{{ $student->prefill_semester }}"
                                                data-company-name="{{ $student->prefill_company_name }}"
                                                data-company-address="{{ $student->prefill_company_address }}"
                                                data-training-hours="{{ $student->prefill_training_hours }}"
                                                {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
                                                {{ $student->student_id }} - {{ trim(($student->fname ?? '') . ' ' . ($student->lname ?? '')) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('student_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                                @else
                                    <input type="text" value="{{ $form->student_id }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" disabled>
                                    <input type="hidden" name="student_id" value="{{ $form->student_id }}">
                                @endif
                            </td>
                            <td class="border border-black px-4 py-2 font-medium w-1/4">Name</td>
                            <td class="border border-black px-4 py-2 w-1/4">
                                <input type="text" name="student_name" id="student_name" value="{{ old('student_name', $form->student_name) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Course/Year</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="course_year" id="course_year" value="{{ old('course_year', $form->course_year) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Semester</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="semester" id="semester" value="{{ old('semester', $form->semester) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Company</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $form->company_name) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Company Address</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="company_address" id="company_address" value="{{ old('company_address', $form->company_address) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Training Hours</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="training_hours" id="training_hours" value="{{ old('training_hours', $form->training_hours) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Evaluation Date</td>
                            <td class="border border-black px-4 py-2">
                                <input type="date" name="evaluation_date" value="{{ old('evaluation_date', optional($form->evaluation_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">B. Performance Rating (1 to 5)</td>
                        </tr>
                        @foreach($criteria as $key => $label)
                            <tr>
                                <td colspan="3" class="border border-black px-4 py-2">{{ $label }}</td>
                                <td class="border border-black px-4 py-2">
                                    <select name="ratings[{{ $key }}]" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) disabled @endif>
                                        <option value="">Select</option>
                                        @for($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}" {{ (string) old("ratings.$key", $form->ratings[$key] ?? '') === (string) $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </td>
                            </tr>
                        @endforeach

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">C. Assessment</td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Strengths</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="strengths" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>{{ old('strengths', $form->strengths) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Weaknesses</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="weaknesses" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>{{ old('weaknesses', $form->weaknesses) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Comments/Suggestions</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="comments_suggestions" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>{{ old('comments_suggestions', $form->comments_suggestions) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Rated By</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <input type="text" name="rated_by_name" value="{{ old('rated_by_name', $form->rated_by_name ?? auth()->user()->name) }}" class="w-full border border-gray-300 rounded px-3 py-2 {{ $isCoordinatorOnlyEdit ? 'bg-gray-100' : '' }}" @if($isCoordinatorOnlyEdit) readonly @endif>
                            </td>
                        </tr>

                        @if(auth()->user()->isCoordinator() || auth()->user()->isSuperAdmin())
                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">Part II - To be accomplished by the OJT Coordinator/Director</td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Name of student-trainee</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" id="coord_student_name" value="{{ old('student_name', $form->student_name) }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Course/Year</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" id="coord_course_year" value="{{ old('course_year', $form->course_year) }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Name of Company</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" id="coord_company_name" value="{{ old('company_name', $form->company_name) }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Semester / S.Y.</td>
                            <td class="border border-black px-4 py-2">
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" id="coord_semester" value="{{ old('semester', $form->semester) }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
                                    <input type="text" name="coord_school_year" value="{{ old('coord_school_year', $form->coord_school_year) }}" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="e.g. 2025-2026">
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">Part III - In-Plant Performance Appraisal</td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">In-Plant Performance Appraisal (%)</td>
                            <td class="border border-black px-4 py-2">
                                <input type="number" min="0" max="100" step="0.01" name="coord_in_plant_percentage" id="coord_in_plant_percentage" value="{{ old('coord_in_plant_percentage', $form->coord_in_plant_percentage) }}" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="60">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Coordinator Appraisal / Requirements (%)</td>
                            <td class="border border-black px-4 py-2">
                                <input type="number" min="0" max="100" step="0.01" name="coord_requirements_percentage" id="coord_requirements_percentage" value="{{ old('coord_requirements_percentage', $form->coord_requirements_percentage) }}" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="40">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Total (%)</td>
                            <td class="border border-black px-4 py-2">
                                <input type="number" min="0" max="100" step="0.01" name="coord_total_percentage" id="coord_total_percentage" value="{{ old('coord_total_percentage', $form->coord_total_percentage) }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Final Grade</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="coord_final_grade" id="coord_final_grade" value="{{ old('coord_final_grade', $form->coord_final_grade) }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" placeholder="Auto-computed" readonly>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Rater (OJT Coordinator/Head)</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <input type="text" name="coord_rater_name" value="{{ old('coord_rater_name', $form->coord_rater_name ?? auth()->user()->name) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex items-center gap-3">
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                    {{ $isCoordinatorOnlyEdit ? 'Save Coordinator Section' : ($mode === 'edit' ? 'Update Appraisal' : 'Submit Appraisal') }}
                </button>
                <a href="{{ route('evaluations.supervisor-student.index') }}" class="inline-flex items-center px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const studentSelect = document.getElementById('student_id');
    const studentName = document.getElementById('student_name');
    const courseYear = document.getElementById('course_year');
    const semester = document.getElementById('semester');
    const companyName = document.getElementById('company_name');
    const companyAddress = document.getElementById('company_address');
    const trainingHours = document.getElementById('training_hours');
    const coordStudentName = document.getElementById('coord_student_name');
    const coordCourseYear = document.getElementById('coord_course_year');
    const coordCompanyName = document.getElementById('coord_company_name');
    const coordSemester = document.getElementById('coord_semester');
    const coordInPlant = document.getElementById('coord_in_plant_percentage');
    const coordRequirements = document.getElementById('coord_requirements_percentage');
    const coordTotal = document.getElementById('coord_total_percentage');
    const coordFinalGrade = document.getElementById('coord_final_grade');

    function fillFromSelectedOption(force) {
        if (!studentSelect) return;
        const opt = studentSelect.options[studentSelect.selectedIndex];
        if (!opt) return;

        const apply = function (input, value) {
            if (!input || !value) return;
            if (force || !input.value) {
                input.value = value;
            }
        };

        apply(studentName, opt.dataset.name || '');
        apply(courseYear, opt.dataset.courseYear || '');
        apply(semester, opt.dataset.semester || '');
        apply(companyName, opt.dataset.companyName || '');
        apply(companyAddress, opt.dataset.companyAddress || '');
        apply(trainingHours, opt.dataset.trainingHours || '');

        if (coordStudentName) coordStudentName.value = studentName.value || '';
        if (coordCourseYear) coordCourseYear.value = courseYear ? (courseYear.value || '') : '';
        if (coordCompanyName) coordCompanyName.value = companyName ? (companyName.value || '') : '';
        if (coordSemester) coordSemester.value = semester ? (semester.value || '') : '';
    }

    function syncCoordinatorReadonlyFields() {
        if (coordStudentName) coordStudentName.value = studentName ? (studentName.value || '') : '';
        if (coordCourseYear) coordCourseYear.value = courseYear ? (courseYear.value || '') : '';
        if (coordCompanyName) coordCompanyName.value = companyName ? (companyName.value || '') : '';
        if (coordSemester) coordSemester.value = semester ? (semester.value || '') : '';
    }

    function recomputeCoordinatorTotal() {
        if (!coordTotal) return;
        const a = parseFloat(coordInPlant && coordInPlant.value ? coordInPlant.value : '0');
        const b = parseFloat(coordRequirements && coordRequirements.value ? coordRequirements.value : '0');
        if (!coordInPlant?.value && !coordRequirements?.value) {
            coordTotal.value = '';
            if (coordFinalGrade) coordFinalGrade.value = '';
            return;
        }
        const total = a + b;
        coordTotal.value = total.toFixed(2).replace(/\.00$/, '');
        recomputeCoordinatorFinalGrade(total);
    }

    function computeFinalGrade(total) {
        if (total === null || Number.isNaN(total)) return '';
        if (total >= 98) return '1.00';
        if (total >= 94) return '1.25';
        if (total >= 90) return '1.50';
        if (total >= 88) return '1.75';
        if (total >= 85) return '2.00';
        if (total >= 83) return '2.25';
        if (total >= 80) return '2.50';
        if (total >= 78) return '2.75';
        if (total >= 75) return '3.00';
        if (total >= 70) return '4.00';
        return '5.00';
    }

    function recomputeCoordinatorFinalGrade(total) {
        if (!coordFinalGrade) return;
        coordFinalGrade.value = computeFinalGrade(total);
    }

    if (studentSelect) {
        studentSelect.addEventListener('change', function () {
            fillFromSelectedOption(true);
            syncCoordinatorReadonlyFields();
        });

        // Initial pass: only fill empty fields (keeps old() values after validation errors)
        if (studentSelect.value) {
            fillFromSelectedOption(false);
        }
    }

    [studentName, courseYear, companyName, semester].forEach(function (el) {
        if (!el) return;
        el.addEventListener('input', syncCoordinatorReadonlyFields);
    });

    [coordInPlant, coordRequirements].forEach(function (el) {
        if (!el) return;
        el.addEventListener('input', recomputeCoordinatorTotal);
    });

    syncCoordinatorReadonlyFields();
    recomputeCoordinatorTotal();
});
</script>
@endpush
@endsection
