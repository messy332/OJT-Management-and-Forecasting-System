@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Create Student Evaluation</h1>
                <a href="{{ route('admin.student.evaluation.view', $student->ojt_id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Student Details
                </a>
            </div>

            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Evaluation Form</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.student.evaluation.store', $student->ojt_id) }}">
                                @csrf
                                
                                <!-- Technical Skills -->
                                <div class="mb-4">
                                    <label class="form-label font-weight-bold">Technical Skills</label>
                                    <p class="text-muted small">Rate the student's technical competency and ability to apply learned skills</p>
                                    <div class="rating-group">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="technical_skills" 
                                                       id="technical_{{ $i }}" value="{{ $i }}" required>
                                                <label class="form-check-label" for="technical_{{ $i }}">
                                                    {{ $i }} @if($i == 1) (Poor) @elseif($i == 5) (Excellent) @endif
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Communication -->
                                <div class="mb-4">
                                    <label class="form-label font-weight-bold">Communication Skills</label>
                                    <p class="text-muted small">Evaluate verbal and written communication abilities</p>
                                    <div class="rating-group">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="communication" 
                                                       id="communication_{{ $i }}" value="{{ $i }}" required>
                                                <label class="form-check-label" for="communication_{{ $i }}">
                                                    {{ $i }} @if($i == 1) (Poor) @elseif($i == 5) (Excellent) @endif
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Teamwork -->
                                <div class="mb-4">
                                    <label class="form-label font-weight-bold">Teamwork & Collaboration</label>
                                    <p class="text-muted small">Assess ability to work effectively with others</p>
                                    <div class="rating-group">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="teamwork" 
                                                       id="teamwork_{{ $i }}" value="{{ $i }}" required>
                                                <label class="form-check-label" for="teamwork_{{ $i }}">
                                                    {{ $i }} @if($i == 1) (Poor) @elseif($i == 5) (Excellent) @endif
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Punctuality -->
                                <div class="mb-4">
                                    <label class="form-label font-weight-bold">Punctuality & Attendance</label>
                                    <p class="text-muted small">Rate timeliness and attendance consistency</p>
                                    <div class="rating-group">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="punctuality" 
                                                       id="punctuality_{{ $i }}" value="{{ $i }}" required>
                                                <label class="form-check-label" for="punctuality_{{ $i }}">
                                                    {{ $i }} @if($i == 1) (Poor) @elseif($i == 5) (Excellent) @endif
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Initiative -->
                                <div class="mb-4">
                                    <label class="form-label font-weight-bold">Initiative & Proactiveness</label>
                                    <p class="text-muted small">Evaluate self-motivation and willingness to take on challenges</p>
                                    <div class="rating-group">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="initiative" 
                                                       id="initiative_{{ $i }}" value="{{ $i }}" required>
                                                <label class="form-check-label" for="initiative_{{ $i }}">
                                                    {{ $i }} @if($i == 1) (Poor) @elseif($i == 5) (Excellent) @endif
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Overall Performance -->
                                <div class="mb-4">
                                    <label class="form-label font-weight-bold">Overall Performance</label>
                                    <p class="text-muted small">General assessment of the student's overall performance</p>
                                    <div class="rating-group">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="overall_performance" 
                                                       id="overall_{{ $i }}" value="{{ $i }}" required>
                                                <label class="form-check-label" for="overall_{{ $i }}">
                                                    {{ $i }} @if($i == 1) (Poor) @elseif($i == 5) (Excellent) @endif
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Comments -->
                                <div class="mb-4">
                                    <label for="comments" class="form-label font-weight-bold">Comments & Feedback</label>
                                    <textarea class="form-control" id="comments" name="comments" rows="4" 
                                              placeholder="Provide detailed feedback about the student's performance, strengths, and areas for improvement..."></textarea>
                                </div>

                                <!-- Recommendations -->
                                <div class="mb-4">
                                    <label for="recommendations" class="form-label font-weight-bold">Recommendations</label>
                                    <textarea class="form-control" id="recommendations" name="recommendations" rows="3" 
                                              placeholder="Any recommendations for future development or career guidance..."></textarea>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-secondary me-2" onclick="history.back()">Cancel</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Evaluation
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Student Info Sidebar -->
                <div class="col-xl-4 col-lg-5">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">Student Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <div class="avatar-circle bg-primary text-white mb-2">
                                    @if($student->schoolInformation && $student->schoolInformation->personalInformation)
                                        {{ substr($student->schoolInformation->personalInformation->fname, 0, 1) }}{{ substr($student->schoolInformation->personalInformation->lname, 0, 1) }}
                                    @else
                                        ?
                                    @endif
                                </div>
                                <h5 class="mb-0">
                                    @if($student->schoolInformation && $student->schoolInformation->personalInformation)
                                        {{ $student->schoolInformation->personalInformation->fname }} 
                                        {{ $student->schoolInformation->personalInformation->lname }}
                                    @else
                                        Student Information Not Available
                                    @endif
                                </h5>
                                <p class="text-muted">{{ $student->student_id }}</p>
                            </div>

                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><strong>Course:</strong></td>
                                    <td>{{ $student->schoolInformation->course ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Department:</strong></td>
                                    <td>{{ $student->schoolInformation->department ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Supervisor:</strong></td>
                                    <td>{{ $student->supervisor_fname ?? 'Not Assigned' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Office:</strong></td>
                                    <td>{{ $student->assigned_office ?? 'Not Assigned' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ 
                                            $student->ojt_status == 'Completed' ? 'success' : 
                                            ($student->ojt_status == 'Ongoing' ? 'info' : 'warning') 
                                        }}">
                                            {{ $student->ojt_status }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Evaluation Guidelines -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-info">Evaluation Guidelines</h6>
                        </div>
                        <div class="card-body">
                            <div class="small">
                                <p><strong>Rating Scale:</strong></p>
                                <ul class="list-unstyled">
                                    <li><strong>5 - Excellent:</strong> Exceeds expectations</li>
                                    <li><strong>4 - Good:</strong> Meets expectations well</li>
                                    <li><strong>3 - Satisfactory:</strong> Meets basic expectations</li>
                                    <li><strong>2 - Needs Improvement:</strong> Below expectations</li>
                                    <li><strong>1 - Poor:</strong> Well below expectations</li>
                                </ul>
                                
                                <p class="mt-3"><strong>Tips:</strong></p>
                                <ul>
                                    <li>Be objective and fair in your assessment</li>
                                    <li>Provide specific examples in comments</li>
                                    <li>Focus on constructive feedback</li>
                                    <li>Consider the student's learning curve</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    margin: 0 auto;
}

.rating-group {
    padding: 10px;
    background-color: #f8f9fc;
    border-radius: 5px;
}

.rating-group .form-check-inline {
    margin-right: 20px;
}
</style>
@endsection