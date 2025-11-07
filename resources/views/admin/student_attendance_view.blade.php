@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Student Attendance</h1>
                <a href="{{ route('admin.evaluations') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Evaluations
                </a>
            </div>

            @if($student)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Attendance for {{ $student->fname }} {{ $student->lname }} ({{ $student->student_id }})
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($attendance->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Time In</th>
                                            <th>Time Out</th>
                                            <th>Hours</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($attendance as $record)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}</td>
                                                <td>{{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-' }}</td>
                                                <td>{{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-' }}</td>
                                                <td>{{ $record->hours ?? '0' }} hrs</td>
                                                <td>
                                                    <span class="badge badge-{{ 
                                                        $record->status == 'Present' ? 'success' : 
                                                        ($record->status == 'Late' ? 'warning' : 
                                                        ($record->status == 'Absent' ? 'danger' : 'secondary')) 
                                                    }}">
                                                        {{ $record->status }}
                                                    </span>
                                                </td>
                                                <td>{{ $record->remarks ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-calendar-check fa-3x mb-3"></i>
                                <p>No attendance records found for this student.</p>
                                <small class="text-muted">Attendance records will appear here once the student starts logging their daily time records.</small>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Student not found.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection