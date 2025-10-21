@extends('reports.layout')

@section('title','OJT Details Report')
@section('heading','OJT Details Report')

@section('content')
  <div class="section">
    <h3>Student</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Student ID</th>
          <td style="width:30%">{{ $student->student_id }}</td>
          <th style="width:20%">Name</th>
          <td style="width:30%">{{ $student->fname }} {{ $student->lname }}</td>
        </tr>
        <tr>
          <th>School</th>
          <td>{{ $student->school_name }}</td>
          <th>Course / Year</th>
          <td>{{ $student->course }} / {{ $student->year_level }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>OJT Summary</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Assigned Office</th>
          <td style="width:30%">{{ $ojt->assigned_office ?? '—' }}</td>
          <th style="width:20%">Status</th>
          <td style="width:30%">{{ $ojt->ojt_status_overall ?? '—' }}</td>
        </tr>
        <tr>
          <th>OJT Dates</th>
          <td class="nowrap">{{ $ojt->ojt_start_date ?? '—' }} — {{ $ojt->ojt_end_date ?? '—' }}</td>
          <th>Hours (Required / Completed)</th>
          <td class="nowrap">{{ $required }} / {{ $totalHours }}</td>
        </tr>
        <tr>
          <th>Supervisor</th>
          <td>{{ $ojt->supervisor_fname ?? '—' }}</td>
          <th>Coordinator</th>
          <td>{{ $ojt->coordinator_fname ?? '—' }} @if(!empty($ojt?->coordinator_contact_number)) ({{ $ojt->coordinator_contact_number }}) @endif</td>
        </tr>
        <tr>
          <th>Skills</th>
          <td colspan="3">{{ $ojt->skills_specialization ?? '—' }}</td>
        </tr>
        <tr>
          <th>Remarks</th>
          <td colspan="3">{{ $ojt->remarks ?? '—' }}</td>
        </tr>
      </tbody>
    </table>
    <div class="panel" style="margin-top:8px;">
      <div style="display:flex; justify-content:space-between; font-weight:bold;">
        <div>OJT Progress</div>
        <div>{{ $required }} / {{ $totalHours }} hours ({{ $pct }}%)</div>
      </div>
      <div style="width:100%; background:#eee; height:10px; border-radius:6px; overflow:hidden;">
        <div style="height:100%; width: {{ $pct }}%; background:#2563eb"></div>
      </div>
      <div style="margin-top:4px; font-size:11px; color:#555;">Remaining hours: {{ $remaining }}</div>
    </div>
  </div>

  <div class="section">
    <h3>Weekly Hours Breakdown</h3>
    <table>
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
          <tr><td colspan="3" style="text-align:center">No attendance within OJT window.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
