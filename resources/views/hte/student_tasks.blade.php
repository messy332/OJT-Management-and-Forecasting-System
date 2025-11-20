@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Student Tasks</h1>
                <a href="{{ route('admin.evaluations') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Evaluations
                </a>
            </div>

            @if($student)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Tasks for {{ $student->fname }} {{ $student->lname }} ({{ $student->student_id }})
                        </h6>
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
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tasks as $task)
                                            <tr>
                                                <td>
                                                    <strong>{{ $task->title }}</strong>
                                                    @if($task->description)
                                                        <br><small class="text-muted">{{ Str::limit($task->description, 100) }}</small>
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
                                                <td>
                                                    <a href="{{ route('supervisor.tasks.show', $task->id) }}" 
                                                       class="btn btn-sm btn-outline-primary" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center">
                                {{ $tasks->links() }}
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-tasks fa-3x mb-3"></i>
                                <p>No tasks assigned to this student yet.</p>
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