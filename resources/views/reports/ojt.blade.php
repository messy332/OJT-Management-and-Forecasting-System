@extends('reports.layout')

@section('title','OJT Details Report')
@section('heading','OJT Details Report')

@push('styles')
<style>
  .report-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
  }
  .report-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    color: #111827;
  }
  .report-meta {
    margin-top: 6px;
    color: #6b7280;
    font-size: 13px;
    line-height: 1.6;
  }
  .print-btn {
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
  }
  .report-section {
    margin-bottom: 20px;
  }
  .section-title {
    margin: 0 0 10px;
    font-size: 16px;
    font-weight: 700;
    color: #111827;
  }
  .report-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border: 1px solid #d1d5db;
  }
  .report-table th,
  .report-table td {
    border: 1px solid #d1d5db;
    padding: 10px 12px;
    text-align: left;
    vertical-align: top;
    font-size: 14px;
  }
  .report-table th {
    width: 220px;
    background: #f3f4f6;
    color: #374151;
    font-weight: 600;
  }
  .report-table-wide th,
  .report-table-wide td {
    text-align: left;
  }
  .report-table-wide thead th {
    background: #f3f4f6;
    color: #374151;
    font-weight: 600;
  }
  .status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 12px;
    font-weight: 600;
  }
  .muted {
    color: #6b7280;
  }
  @media print {
    .print-btn {
      display: none;
    }
  }
</style>
@endpush

@section('content')
  @php
    $status = $ojt->ojt_status_overall ?? null;
  @endphp

  <div class="report-header">
    <div>
      <h1 class="report-title">{{ $student->fname }} {{ $student->lname }}</h1>
      <div class="report-meta">
        <div>Student ID: {{ $student->student_id }}</div>
        <div>Generated: {{ now()->format('Y-m-d H:i') }}</div>
      </div>
    </div>

    <button class="print-btn" onclick="window.print()">Print Report</button>
  </div>

  <div class="report-section">
    <h2 class="section-title">Student Information</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Full Name</th>
          <td>{{ $student->fname }} {{ $student->lname }}</td>
        </tr>
        <tr>
          <th>Student ID</th>
          <td>{{ $student->student_id }}</td>
        </tr>
        <tr>
          <th>School</th>
          <td>{{ $student->school_name ?: '—' }}</td>
        </tr>
        <tr>
          <th>Course</th>
          <td>{{ $student->course ?: '—' }}</td>
        </tr>
        <tr>
          <th>Year Level</th>
          <td>{{ $student->year_level ?: '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">OJT Summary</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Assigned Office</th>
          <td>{{ $ojt->assigned_office ?? '—' }}</td>
        </tr>
        <tr>
          <th>Status</th>
          <td>
            @if($status)
              <span class="status-badge">{{ $status }}</span>
            @else
              —
            @endif
          </td>
        </tr>
        <tr>
          <th>Training Hours</th>
          <td>{{ $totalHours }} / {{ $required }} hours</td>
        </tr>
        <tr>
          <th>Completion</th>
          <td>
            {{ number_format($pct, 1) }}% completed
            <span class="muted">({{ $remaining }} hours remaining)</span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">OJT Details</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Start Date</th>
          <td>{{ $ojt->ojt_start_date ?? '—' }}</td>
        </tr>
        <tr>
          <th>End Date</th>
          <td>{{ $ojt->ojt_end_date ?? '—' }}</td>
        </tr>
        <tr>
          <th>Supervisor</th>
          <td>{{ $ojt->supervisor_fname ?? '—' }}</td>
        </tr>
        <tr>
          <th>Coordinator</th>
          <td>
            {{ $ojt->coordinator_fname ?? '—' }}
            @if(!empty($ojt?->coordinator_contact_number))
              <span class="muted">({{ $ojt->coordinator_contact_number }})</span>
            @endif
          </td>
        </tr>
        <tr>
          <th>Skills & Specialization</th>
          <td>{{ $ojt->skills_specialization ?? '—' }}</td>
        </tr>
        <tr>
          <th>Remarks</th>
          <td>{{ $ojt->remarks ?? '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">Weekly Hours Breakdown</h2>
    <table class="report-table report-table-wide">
      <thead>
        <tr>
          <th>Week</th>
          <th>Hours</th>
          <th>Days Count</th>
        </tr>
      </thead>
      <tbody>
        @forelse($weeks as $w)
          <tr>
            <td>{{ $w['week'] }}</td>
            <td>{{ $w['hours'] }}</td>
            <td>{{ $w['days'] }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="3" class="muted">No attendance within OJT window.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
