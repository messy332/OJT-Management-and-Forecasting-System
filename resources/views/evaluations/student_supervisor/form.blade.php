@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ $mode === 'edit' ? 'Edit Supervisor Feedback' : 'Student Trainees Feedback Form' }}
            </h2>
            <a href="{{ route('evaluations.student-supervisor.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Back to list</a>
        </div>

        <form method="POST" action="{{ $mode === 'edit' ? route('evaluations.student-supervisor.update', $form->id) : route('evaluations.student-supervisor.store') }}">
            @csrf
            @if($mode === 'edit')
                @method('PUT')
            @endif

            <div class="bg-white border border-black overflow-hidden">
                <table class="w-full border-collapse text-sm">
                    <tbody>
                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">A. Student Information</td>
                        </tr>

                        @if(auth()->user()->isSuperAdmin() && $mode === 'create')
                            <tr>
                                <td class="border border-black px-4 py-2 font-medium w-1/4">Student</td>
                                <td colspan="3" class="border border-black px-4 py-2">
                                    <select name="student_id" id="student_id" class="w-full border border-gray-300 rounded px-3 py-2">
                                        <option value="">Select student</option>
                                        @foreach($students as $student)
                                            <option value="{{ $student->student_id }}" data-name="{{ trim(($student->fname ?? '') . ' ' . ($student->lname ?? '')) }}" {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
                                                {{ $student->student_id }} - {{ trim(($student->fname ?? '') . ' ' . ($student->lname ?? '')) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('student_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </td>
                            </tr>
                        @endif

                        <tr>
                            <td class="border border-black px-4 py-2 font-medium w-1/4">Name</td>
                            <td class="border border-black px-4 py-2 w-1/4">
                                <input type="text" name="student_name" id="student_name" value="{{ old('student_name', $form->student_name ?? ($profile ? trim(($profile->fname ?? '') . ' ' . ($profile->lname ?? '')) : '')) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium w-1/4">Course/Year</td>
                            <td class="border border-black px-4 py-2 w-1/4">
                                <input type="text" name="course" value="{{ old('course', $form->course ?? (optional($profile)->course ?? '')) }}" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" placeholder="Course">
                                <input type="text" name="year_level" value="{{ old('year_level', $form->year_level ?? '') }}" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Year Level">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Company</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="company_name" value="{{ old('company_name', $form->company_name ?? (optional($ojt)->company_institution ?? '')) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Department</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="department" value="{{ old('department', $form->department) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Date</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <input type="date" name="monitoring_date" value="{{ old('monitoring_date', optional($form->monitoring_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">B. Evaluation Proper</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="border border-black px-4 py-2 text-xs text-gray-700">
                                Rate each item from 1 to 5 (1 = Poor, 5 = Excellent).
                            </td>
                        </tr>
                        @foreach($criteria as $num => $label)
                            <tr>
                                <td class="border border-black px-4 py-2" colspan="3">{{ $num }}. {{ $label }}</td>
                                <td class="border border-black px-4 py-2">
                                    <select name="ratings[{{ $num }}]" class="w-full border border-gray-300 rounded px-3 py-2">
                                        <option value="">Select</option>
                                        @for($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}" {{ (string) old("ratings.$num", $form->ratings[$num] ?? '') === (string) $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </td>
                            </tr>
                        @endforeach

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">C. Comments</td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Problems Met</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="problems_met" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('problems_met', $form->problems_met) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Other Concerns</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="other_concerns" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('other_concerns', $form->other_concerns) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Signature Over Printed Name</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <input type="text" name="signature_name" value="{{ old('signature_name', $form->signature_name ?? auth()->user()->name) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex items-center gap-3">
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                    {{ $mode === 'edit' ? 'Update Evaluation' : 'Submit Evaluation' }}
                </button>
                <a href="{{ route('evaluations.student-supervisor.index') }}" class="inline-flex items-center px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200">Cancel</a>
            </div>
        </form>
    </div>
</div>

@if(auth()->user()->isSuperAdmin())
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const studentSelect = document.getElementById('student_id');
    const studentName = document.getElementById('student_name');
    if (!studentSelect || !studentName) return;
    studentSelect.addEventListener('change', function () {
        const opt = studentSelect.options[studentSelect.selectedIndex];
        if (opt && opt.dataset.name) {
            studentName.value = opt.dataset.name;
        }
    });
});
</script>
@endpush
@endif
@endsection

