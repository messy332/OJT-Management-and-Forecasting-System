@extends('reports.layout')

@section('title', 'Student Attendance & OJT Report')
@section('heading', 'Student Attendance & OJT Report')

@section('actions')
<button type="button" onclick="window.print()" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
    </svg>
    Print Report
</button>
@endsection

@section('filters')
<div class="flex items-center gap-6" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; color: #666; font-size: 0.9rem;">
    <div>
        <strong>Date Range:</strong> {{ $filters['from'] ?? 'All' }} to {{ $filters['to'] ?? 'Present' }}
    </div>
    <div>
        <strong>Status:</strong> {{ $filters['status'] ?? 'All' }}
    </div>
    <div>
        <strong>Office:</strong> {{ $filters['office'] ?? 'All' }}
    </div>
    <div>
        <strong>Sort:</strong> {{ $filters['sort'] ?? 'Date ⬇' }}
    </div>
</div>
@endsection

@section('content')

  <div class="section">
    <h3>Personal Information</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Student ID</th>
          <td style="width:30%">{{ $student->student_id }}</td>
          <th style="width:20%">Name</th>
          <td style="width:30%">{{ $student->fname }} {{ $student->lname }}</td>
        </tr>
        <tr>
          <th>Age</th>
          <td>{{ $student->age }}</td>
          <th>DOB</th>
          <td>{{ $student->date_of_birth }}</td>
        </tr>
        <tr>
          <th>Gender</th>
          <td>{{ $student->gender }}</td>
          <th>Contact</th>
          <td>{{ $student->student_contact }}</td>
        </tr>
        <tr>
          <th>Address</th>
          <td colspan="3">{{ $student->address }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Academic Information</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">School</th>
          <td style="width:30%">{{ $student->school_name }}</td>
          <th style="width:20%">Department</th>
          <td style="width:30%">{{ $student->department }}</td>
        </tr>
        <tr>
          <th>Course</th>
          <td>{{ $student->course }}</td>
          <th>Year Level</th>
          <td>{{ $student->year_level }}</td>
        </tr>
        <tr>
          <th>Semester</th>
          <td>{{ $student->semester }}</td>
          <th>Section</th>
          <td>{{ $student->section }}</td>
        </tr>
        <tr>
          <th>Student Type</th>
          <td>{{ $student->student_type }}</td>
          <th>Academic Year</th>
          <td>{{ $student->academic_year }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Attendance Summary</h3>
    <div class="panel">
      <div style="margin-bottom:6px;">
        <span class="chip">Total Days Attended: <strong>{{ $stats['present'] + $stats['late'] }}</strong></span>
        <span class="chip">Total Days Late: <strong>{{ $stats['late'] }}</strong></span>
        <span class="chip">Total Days Excused: <strong>{{ $stats['excused'] }}</strong></span>
        <span class="chip">Total Days Absent: <strong>{{ $stats['absent'] }}</strong></span>
        <span class="chip">Attendance Rate: <strong>{{ number_format($stats['attendanceRate'], 1) }}%</strong></span>
      </div>
      <div style="margin:8px 0;">
        <div style="display:flex; justify-content:space-between; font-weight:bold;">
          <div>OJT Progress</div>
          <div>{{ $stats['required'] }} / {{ $stats['completed'] }} hours ({{ $stats['progressPct'] }}%)</div>
        </div>
        <div class="progress"><div style="width: {{ min(100, $stats['progressPct']) }}%"></div></div>
        <div style="margin-top:4px; font-size:11px; color:var(--muted);">Remaining hours: {{ $stats['remaining'] }}</div>
      </div>
      @php
        $alerts = [];
        if (($stats['attendanceRate'] ?? 0) < 75) { $alerts[] = '🔴 Attendance rate below threshold'; }
        if ($ojt && !empty($ojt->ojt_end_date) && \Carbon\Carbon::parse($ojt->ojt_end_date)->diffInDays(now(), false) >= -7) { $alerts[] = '📅 OJT end date is approaching'; }
      @endphp
      @if(!empty($alerts))
        <ul style="margin-top:6px; padding-left:18px;">
          @foreach($alerts as $a)
            <li>{{ $a }}</li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>

  <div class="section">
    <h3>OJT Information</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Assigned Office</th>
          <td style="width:30%">{{ $ojt->assigned_office ?? '—' }}</td>
          <th style="width:20%">OJT Status</th>
          <td style="width:30%">{{ $ojt->ojt_status_overall ?? '—' }}</td>
        </tr>
        <tr>
          <th>OJT Dates</th>
          <td class="nowrap">{{ ($ojt && $ojt->ojt_start_date) ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('Y-m-d') : '—' }} — {{ ($ojt && $ojt->ojt_end_date) ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('Y-m-d') : '—' }}</td>
          <th>Hours (Required / Completed)</th>
          <td class="nowrap">{{ ($ojt->required_ojt_hours ?? '—') }} / {{ ($ojt->hours_rendered ?? '—') }}</td>
        </tr>
        <tr>
          <th>Supervisor</th>
          <td>{{ $ojt->supervisor_fname ?? '—' }}</td>
          <th>Coordinator</th>
          <td>{{ $ojt->coordinator_fname ?? '—' }} @if($ojt && !empty($ojt->coordinator_contact_number)) ({{ $ojt->coordinator_contact_number }}) @endif</td>
        </tr>
        <tr>
          <th>Skills</th>
          <td colspan="3">{{ $ojt->skills_specialization ?? '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Attendance at {{ $ojt->assigned_office ?? 'Assigned Office' }}</h3>
    <div class="panel" style="margin-bottom: 10px; background-color: #f8f9fa; padding: 8px; border-radius: 4px; font-size: 0.9rem;">
      <strong>Note:</strong> All attendance records are for the student's assigned office at <strong>{{ $ojt->assigned_office ?? 'Caraga State University' }}</strong>.
    </div>
    <table>
      <thead>
        <tr>
          <th class="nowrap">Attendance Date</th>
          <th class="nowrap">Time In</th>
          <th class="nowrap">Time Out</th>
          <th>Hours</th>
          <th>Total Hours</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
          <tr>
            <td class="nowrap">{{ \Carbon\Carbon::parse($r->attendance_date)->format('Y-m-d') }}</td>
            <td class="nowrap">{{ $r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i:s A') : '—' }}</td>
            <td class="nowrap">{{ $r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i:s A') : '—' }}</td>
            <td class="nowrap">{{ $r->hours }}</td>
            <td class="nowrap">{{ $r->total_hours }}</td>
            <td>
              @php
                $st = $r->attendance_status;
                $cls = match($st){
                  'Present' => 'status status-present',
                  'Late' => 'status status-late',
                  'Excused' => 'status status-excused',
                  'Absent' => 'status status-absent',
                  default => 'status'
                };
              @endphp
              <span class="{{ $cls }}">{{ $st }}</span>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align:center">No attendance data.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Remarks / Notes</h3>
    <div class="panel">
      <div><strong>Supervisor Comments:</strong> {{ $ojt->remarks ?? '—' }}</div>
      <div style="margin-top:6px;"><strong>Student Notes:</strong> ______________________________</div>
      <div style="margin-top:6px;"><strong>Special Accommodations / Explanations:</strong> ______________________________</div>
    </div>
  </div>

  <div class="section">
    <table style="width:100%; border:0;">
    </table>
  </div>
@endsection
