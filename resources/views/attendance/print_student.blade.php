<!DOCTYPE html>
<html>
<head>
    <title>Student Report</title>
    <meta charset="utf-8" />
    <style>
        :root {
            --text: #111;
            --muted: #555;
            --border: #222;
            --bg-th: #f3f3f3;
        }
        html, body { height: 100%; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: var(--text); }
        .container { max-width: 1080px; margin: 0 auto; padding: 12px 18px; }
        h1, h2, h3 { margin: 0; }
        .header { text-align: center; margin-top: 6px; margin-bottom: 8px; }
        .header small { color: var(--muted); }
        .meta { margin-top: 10px; border: 1px solid var(--border); padding: 8px; border-radius: 4px; }
        .meta table { width: 100%; border-collapse: collapse; }
        .meta th, .meta td { text-align: left; padding: 6px 8px; border-bottom: 1px solid #ddd; vertical-align: top; }
        .section { margin-top: 14px; }
        table { width: 100%; border-collapse: collapse; page-break-inside: auto; }
        thead { display: table-header-group; }
        tfoot { display: table-row-group; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        th, td { border: 1px solid var(--border); padding: 6px 8px; text-align: left; }
        th { background: var(--bg-th); }
        tbody tr:nth-child(even) { background: #fafafa; }
        tbody tr:hover { background: #f0f7ff; }
        .nowrap { white-space: nowrap; }
        .print-btn { margin: 10px 0; text-align: right; }
        .footer { margin-top: 10px; color: var(--muted); font-size: 11px; display: flex; justify-content: space-between; }
        .panel { border: 1px solid var(--border); border-radius: 4px; padding: 8px; }
        .progress { width: 100%; background: #eee; height: 10px; border-radius: 6px; overflow: hidden; }
        .progress > div { height: 100%; background: #2563eb; }
        .chip { display:inline-block; padding: 2px 6px; border-radius: 9999px; background:#eee; margin-right:6px; font-size:11px; }
        .status { padding:2px 6px; border-radius:9999px; font-size:11px; font-weight:bold; }
        .status-present { background:#e6f4ea; color:#137333; }
        .status-late { background:#fff4e5; color:#b06000; }
        .status-excused { background:#fffde7; color:#8a6d00; }
        .status-absent { background:#fdecea; color:#b3261e; }
        @page { size: A4; margin: 12mm 10mm; }
        @media print {
            .print-btn { display: none; }
            .container { padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Student Attendance &amp; OJT Report</h2>
        <small>Generated: {{ now()->format('Y-m-d H:i') }}</small>
    </div>

    <div class="print-btn">
        <form method="GET" class="flex items-center gap-6" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" />
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" />
            <select name="status">
                <option value="">All Status</option>
                @foreach(['Present','Late','Absent','Excused'] as $s)
                  <option value="{{ $s }}" @selected(($filters['status'] ?? '')===$s)>{{ $s }}</option>
                @endforeach
            </select>
            <input type="text" name="office" placeholder="Office" value="{{ $filters['office'] ?? '' }}" />
            <select name="sort">
                <option value="date_desc" @selected(($filters['sort'] ?? '')==='date_desc')>Date ⬇</option>
                <option value="date_asc" @selected(($filters['sort'] ?? '')==='date_asc')>Date ⬆</option>
                <option value="status" @selected(($filters['sort'] ?? '')==='status')>Status</option>
                <option value="office" @selected(($filters['sort'] ?? '')==='office')>Office</option>
            </select>
            <button type="submit">Apply</button>
            <a href="{{ url()->current() }}">Reset</a>
            <button type="button" onclick="window.print()">Print</button>
        </form>
    </div>

    <div class="meta">
        <table>
            <tr>
                <th style="width: 20%">Student ID</th>
                <td style="width: 30%">{{ $student->student_id }}</td>
                <th style="width: 20%">Name</th>
                <td style="width: 30%">{{ $student->fname }} {{ $student->lname }}</td>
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
            <tr>
                <th>School</th>
                <td>{{ $student->school_name }}</td>
                <th>Department</th>
                <td>{{ $student->department }}</td>
            </tr>
            <tr>
                <th>Course / Year</th>
                <td>{{ $student->course }} / {{ $student->year_level }}</td>
                <th>Semester / Section</th>
                <td>{{ $student->semester }} / {{ $student->section }}</td>
            </tr>
            <tr>
                <th>Student Type</th>
                <td>{{ $student->student_type }}</td>
                <th>Academic Year</th>
                <td>{{ $student->academic_year }}</td>
            </tr>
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
              if (!empty($ojt?->ojt_end_date) && \Carbon\Carbon::parse($ojt->ojt_end_date)->diffInDays(now(), false) >= -7) { $alerts[] = '📅 OJT end date is approaching'; }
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
        <h3>OJT Summary</h3>
        <table>
            <tbody>
                <tr>
                    <th style="width: 20%">Assigned Office</th>
                    <td style="width: 30%">{{ $ojt->assigned_office ?? '—' }}</td>
                    <th style="width: 20%">OJT Hours (Required / Completed)</th>
                    <td style="width: 30%" class="nowrap">{{ ($ojt->required_ojt_hours ?? '—') }} / {{ ($ojt->hours_rendered ?? '—') }}</td>
                </tr>
                <tr>
                    <th>OJT Dates</th>
                    <td class="nowrap">{{ $ojt->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->format('Y-m-d') : '—' }} — {{ $ojt->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->format('Y-m-d') : '—' }}</td>
                    <th>OJT Status</th>
                    <td>{{ $ojt->ojt_status_overall ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Supervisor</th>
                    <td>{{ $ojt->supervisor_fname ?? '—' }}</td>
                    <th>Coordinator</th>
                    <td>{{ $ojt->coordinator_fname ?? '—' }} @if(!empty($ojt->coordinator_contact_number)) ({{ $ojt->coordinator_contact_number }}) @endif</td>
                </tr>
                <tr>
                    <th>Skills</th>
                    <td colspan="3">{{ $ojt->skills_specialization ?? '—' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Attendance</h3>
        <table>
            <thead>
            <tr>
                <th class="nowrap">Attendance Date</th>
                <th class="nowrap">Time In</th>
                <th class="nowrap">Time Out</th>
                <th>Hours</th>
                <th>Total Hours</th>
                <th>Status</th>
                <th>Office</th>
            </tr>
            </thead>
            <tbody>
            @forelse($rows as $r)
                <tr>
                    <td class="nowrap">{{ \Carbon\Carbon::parse($r->attendance_date)->format('Y-m-d') }}</td>
                    <td class="nowrap">{{ $r->time_in }}</td>
                    <td class="nowrap">{{ $r->time_out }}</td>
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
                    <td>{{ $r->attendance_office }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">No attendance data.</td>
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
        <tr>
          <td style="width:50%; vertical-align:top;">
            Prepared by: ____________________<br/>
            Date: ___________
          </td>
          <td style="width:50%; vertical-align:top;">
            Supervisor: ____________________<br/>
            Date: ___________
          </td>
        </tr>
        <tr>
          <td style="width:50%; vertical-align:top; padding-top:10px;">
            Coordinator: ____________________<br/>
            Date: ___________
          </td>
          <td style="width:50%; vertical-align:top; padding-top:10px;">
            Student: ____________________<br/>
            Date: ___________
          </td>
        </tr>
      </table>
    </div>
</div>
</body>
</html>
