@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Student Evaluation Details</h1>
                <div>
                    <a href="{{ route('admin.evaluations') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Evaluations
                    </a>
                    <a href="{{ route('admin.student.evaluation.create', $student->student_id) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create New Evaluation
                    </a>
                </div>
            </div>

            <!-- Student Information -->
            <div class="row mb-4">
                <div class="col-xl-8 col-lg-7">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Student Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Name:</strong></td>
                                            <td>
                                                @if($student->schoolInformation && $student->schoolInformation->personalInformation)
                                                    {{ $student->schoolInformation->personalInformation->fname }} 
                                                    {{ $student->schoolInformation->personalInformation->lname }}
                                                @else
                                                    Not Available
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Student ID:</strong></td>
                                            <td>{{ $student->student_id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Course:</strong></td>
                                            <td>{{ $student->schoolInformation->course ?? 'Not Available' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Department:</strong></td>
                                            <td>{{ $student->schoolInformation->department ?? 'Not Available' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Supervisor:</strong></td>
                                            <td>{{ $student->supervisor_fname ?? 'Not Assigned' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Coordinator:</strong></td>
                                            <td>{{ $student->coordinator_fname ?? 'Not Assigned' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Office:</strong></td>
                                            <td>{{ $student->assigned_office ?? 'Not Assigned' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>OJT Status:</strong></td>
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
                        </div>
                    </div>
                </div>

                <!-- Progress Summary -->
                <div class="col-xl-4 col-lg-5">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">Progress Summary</h6>
                        </div>
                        <div class="card-body">
                            @php
                                $progress = $student->required_ojt_hours > 0 ? 
                                    ($student->hours_rendered / $student->required_ojt_hours) * 100 : 0;
                            @endphp
                            <div class="mb-3">
                                <div class="small mb-1">OJT Hours Progress</div>
                                <div class="progress mb-1">
                                    <div class="progress-bar bg-{{ $progress >= 100 ? 'success' : ($progress >= 75 ? 'info' : ($progress >= 50 ? 'warning' : 'danger')) }}" 
                                         role="progressbar" style="width: {{ min($progress, 100) }}%">
                                        {{ number_format($progress, 1) }}%
                                    </div>
                                </div>
                                <small class="text-muted">
                                    {{ $student->hours_rendered ?? 0 }} / {{ $student->required_ojt_hours ?? 480 }} hours
                                </small>
                            </div>

                            <div class="mb-3">
                                <div class="small mb-1">Task Completion</div>
                                @php
                                    $completedTasks = $tasks->where('status', 'Completed')->count();
                                    $totalTasks = $tasks->count();
                                    $taskProgress = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
                                @endphp
                                <div class="progress mb-1">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $taskProgress }}%">
                                        {{ number_format($taskProgress, 1) }}%
                                    </div>
                                </div>
                                <small class="text-muted">{{ $completedTasks }} / {{ $totalTasks }} tasks completed</small>
                            </div>

                            <div class="mb-3">
                                <div class="small mb-1">Attendance Rate</div>
                                <div class="progress mb-1">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $attendanceStats['attendance_rate'] }}%">
                                        {{ $attendanceStats['attendance_rate'] }}%
                                    </div>
                                </div>
                                <small class="text-muted">
                                    {{ $attendanceStats['present_days'] }} / {{ $attendanceStats['total_days'] }} days present
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tasks Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Tasks</h6>
                            <a href="{{ route('admin.student.tasks', $student->student_id) }}" class="btn btn-sm btn-outline-primary">
                                View All Tasks
                            </a>
                        </div>
                        <div class="card-body">
                            @if($tasks->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Task</th>
                                                <th>Assigned By</th>
                                                <th>Priority</th>
                                                <th>Status</th>
                                                <th>Deadline</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($tasks->take(5) as $task)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $task->title }}</strong>
                                                        @if($task->description)
                                                            <br><small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $task->assigned_by }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $task->priority == 'High' ? 'danger' : ($task->priority == 'Medium' ? 'warning' : 'info') }}">
                                                            {{ $task->priority }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ 
                                                            $task->status == 'Completed' ? 'success' : 
                                                            ($task->status == 'In Progress' ? 'info' : 
                                                            ($task->status == 'Submitted' ? 'primary' : 'secondary')) 
                                                        }}">
                                                            {{ $task->status }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($task->deadline)->format('M d, Y') }}
                                                        @if(\Carbon\Carbon::parse($task->deadline)->isPast() && $task->status != 'Completed')
                                                            <br><small class="text-danger">Overdue</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-tasks fa-3x mb-3"></i>
                                    <p>No tasks assigned to this student yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Previous Evaluations -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">Previous Evaluations</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                                <p>No evaluations found for this student.</p>
                                <a href="{{ route('admin.student.evaluation.create', $student->student_id) }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create First Evaluation
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection