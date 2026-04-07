@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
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
                                            <option value="{{ $student->student_id }}" data-name="{{ trim(($student->fname ?? '') . ' ' . ($student->lname ?? '')) }}" {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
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
                                <input type="text" name="student_name" id="student_name" value="{{ old('student_name', $form->student_name) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Course/Year</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="course_year" value="{{ old('course_year', $form->course_year) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Semester</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="semester" value="{{ old('semester', $form->semester) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Company</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="company_name" value="{{ old('company_name', $form->company_name) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Company Address</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="company_address" value="{{ old('company_address', $form->company_address) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Training Hours</td>
                            <td class="border border-black px-4 py-2">
                                <input type="text" name="training_hours" value="{{ old('training_hours', $form->training_hours) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                            <td class="border border-black px-4 py-2 font-medium">Evaluation Date</td>
                            <td class="border border-black px-4 py-2">
                                <input type="date" name="evaluation_date" value="{{ old('evaluation_date', optional($form->evaluation_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="border border-black px-4 py-3 font-semibold bg-white">B. Performance Rating (1 to 5)</td>
                        </tr>
                        @foreach($criteria as $key => $label)
                            <tr>
                                <td colspan="3" class="border border-black px-4 py-2">{{ $label }}</td>
                                <td class="border border-black px-4 py-2">
                                    <select name="ratings[{{ $key }}]" class="w-full border border-gray-300 rounded px-3 py-2">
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
                                <textarea name="strengths" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('strengths', $form->strengths) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Weaknesses</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="weaknesses" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('weaknesses', $form->weaknesses) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Comments/Suggestions</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <textarea name="comments_suggestions" rows="4" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('comments_suggestions', $form->comments_suggestions) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-black px-4 py-2 font-medium">Rated By</td>
                            <td colspan="3" class="border border-black px-4 py-2">
                                <input type="text" name="rated_by_name" value="{{ old('rated_by_name', $form->rated_by_name ?? auth()->user()->name) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex items-center gap-3">
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
                    {{ $mode === 'edit' ? 'Update Appraisal' : 'Submit Appraisal' }}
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
@endsection

