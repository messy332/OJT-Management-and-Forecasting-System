@extends('reports.layout')

@section('title','Student Profile Report')
@section('heading','Student Profile Summary')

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
    $required = $ojt->required_ojt_hours ?? null;
    $completed = $ojt->hours_rendered ?? 0;
    $percentage = $required ? ($completed / $required) * 100 : null;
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

    <button class="print-btn" onclick="window.print()">Print Profile</button>
  </div>

  <div class="report-section">
    <h2 class="section-title">Personal Information</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>Full Name</th>
          <td>{{ $student->fname }} {{ $student->lname }}</td>
        </tr>
        <tr>
          <th>Date of Birth</th>
          <td>{{ $student->date_of_birth }}</td>
        </tr>
        <tr>
          <th>Age / Gender</th>
          <td>{{ $student->age }} years / {{ $student->gender }}</td>
        </tr>
        <tr>
          <th>Email</th>
          <td>{{ $student->email ?: '—' }}</td>
        </tr>
        <tr>
          <th>Contact Number</th>
          <td>{{ $student->student_contact ?: '—' }}</td>
        </tr>
        <tr>
          <th>Address</th>
          <td>{{ $student->address ?: '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">Academic Information</h2>
    <table class="report-table">
      <tbody>
        <tr>
          <th>School</th>
          <td>{{ $student->school_name ?: '—' }}</td>
        </tr>
        <tr>
          <th>Department</th>
          <td>{{ $student->department ?: '—' }}</td>
        </tr>
        <tr>
          <th>Course</th>
          <td>{{ $student->course ?: '—' }}</td>
        </tr>
        <tr>
          <th>Year Level</th>
          <td>{{ $student->year_level ?: '—' }}</td>
        </tr>
        <tr>
          <th>Semester</th>
          <td>{{ $student->semester ?: '—' }}</td>
        </tr>
        <tr>
          <th>Section</th>
          <td>{{ $student->section ?: '—' }}</td>
        </tr>
        <tr>
          <th>Student Type</th>
          <td>{{ $student->student_type ?: '—' }}</td>
        </tr>
        <tr>
          <th>Academic Year</th>
          <td>{{ $student->academic_year ?: '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="report-section">
    <h2 class="section-title">OJT Information</h2>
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
          <td>
            @if($required)
              {{ $completed }} / {{ $required }} hours
              <span class="muted">({{ number_format($percentage, 1) }}% completed)</span>
            @else
              —
            @endif
          </td>
        </tr>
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
          <th>HTE Admin</th>
          <td>{{ $ojt->hte_admin_fname ?? '—' }}</td>
        </tr>
        <tr>
          <th>Skills Specialization</th>
          <td>{{ $ojt->skills_specialization ?? '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>
@endsection
