@extends('reports.layout')

@section('title', 'Dashboard Overview')
@section('heading', 'Student OJT Management System — Dashboard Overview')

@section('content')
  <div class="section">
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Student</th>
          <td style="width:30%">{{ $student->fname }} {{ $student->lname }} ({{ $student->student_id }})</td>
          <th style="width:20%">Generated</th>
          <td style="width:30%">{{ now()->format('F d, Y | g:i A') }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Quick Stats</h3>
    <div style="display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap:8px;">
      <div class="panel">
        <div style="font-weight:bold">OJT PROGRESS</div>
        <div style="font-size:22px; margin:6px 0">{{ number_format($pct, 2) }}%</div>
        <div>{{ $completed }} / {{ $required }} hrs</div>
      </div>
      <div class="panel">
        <div style="font-weight:bold">ATTENDANCE RATE</div>
        <div style="font-size:22px; margin:6px 0">{{ number_format($attendanceRate, 0) }}%</div>
        <div>{{ $present }} of {{ ($present + $late + $excused + $absent) }} days</div>
      </div>
      <div class="panel">
        <div style="font-weight:bold">DAYS REMAINING</div>
        <div style="font-size:22px; margin:6px 0">{{ $daysRemaining ?? '—' }}</div>
        <div>Until {{ $ojt?->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->toFormattedDateString() : '—' }}</div>
      </div>
      <div class="panel">
        <div style="font-weight:bold">CURRENT STATUS</div>
        <div style="font-size:22px; margin:6px 0">{{ $ojt->ojt_status_overall ?? '—' }}</div>
        <div>{{ ($ojt?->ojt_status_overall==='Ongoing') ? '🟢 Active' : '' }}</div>
      </div>
    </div>
  </div>

  <div class="section">
    <h3>OJT Hours Completion</h3>
    <div class="panel">
      <div class="progress"><div style="width: {{ min(100, $pct) }}%"></div></div>
      <div style="margin-top:6px; font-weight:bold">{{ $completed }} / {{ $required }} hours ({{ number_format($pct, 2) }}%)</div>
      <div style="margin-top:4px; font-size:12px; color:#555;">Completed: {{ $completed }} | Remaining: {{ $remaining }} | On Track: {{ ($remaining>0 && ($needPerDay > $requiredAvg)) ? '⚠️ Behind Schedule' : '✅ On Track' }}</div>
    </div>
    <div class="panel" style="margin-top:8px;">
      <div>OJT Period: {{ $ojt?->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date)->toFormattedDateString() : '—' }} - {{ $ojt?->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date)->toFormattedDateString() : '—' }} ({{ $daysTotal ?? '—' }} days total)</div>
      <div>Days Elapsed: {{ $daysElapsed ?? '—' }} | Days Remaining: {{ $daysRemaining ?? '—' }}</div>
      <div>Average Hours/Day: {{ number_format($requiredAvg, 1) }} | Required Average: {{ ($daysRemaining && $daysRemaining>0) ? number_format($needPerDay,1) : 0 }} hours/day to complete on time</div>
    </div>
  </div>

  <div class="section">
    <h3>Attendance Summary</h3>
    <div class="panel">
      <div>Total Attendance Days: {{ $present + $late + $excused + $absent }}</div>
      <div>Present: {{ $present }} ({{ $present + $late + $excused + $absent > 0 ? number_format($present/($present+$late+$excused+$absent)*100,0) : 0 }}%) 🟢</div>
      <div>Excused: {{ $excused }} ({{ $present + $late + $excused + $absent > 0 ? number_format($excused/($present+$late+$excused+$absent)*100,0) : 0 }}%) 🟡</div>
      <div>Absent: {{ $absent }} ({{ $present + $late + $excused + $absent > 0 ? number_format($absent/($present+$late+$excused+$absent)*100,0) : 0 }}%) 🔴</div>
      <div style="margin-top:6px;">Attendance Rate: {{ number_format($attendanceRate,0) }}% (Present only) | Compliance Rate: {{ number_format($complianceRate,0) }}% (Present + Excused)</div>
    </div>
  </div>

  <div class="section">
    <h3>Recent Attendance (Last 7 Days)</h3>
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Time In</th>
          <th>Time Out</th>
          <th>Status</th>
          <th>Office</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recent as $r)
          <tr>
            <td class="nowrap">{{ \Carbon\Carbon::parse($r->attendance_date)->format('M d, Y') }}</td>
            <td class="nowrap">{{ $r->time_in ? \Carbon\Carbon::parse($r->time_in)->format('h:i:s A') : '—' }}</td>
            <td class="nowrap">{{ $r->time_out ? \Carbon\Carbon::parse($r->time_out)->format('h:i:s A') : '—' }}</td>
            <td>{{ $r->attendance_status }}</td>
            <td>{{ $r->attendance_office }}</td>
          </tr>
        @empty
          <tr><td colspan="5" style="text-align:center">No recent attendance.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>OJT Assignment Details</h3>
    <table>
      <tbody>
        <tr>
          <th style="width:20%">Primary Office</th>
          <td style="width:30%">{{ $ojt->assigned_office ?? '—' }}</td>
          <th style="width:20%">Supervisor</th>
          <td style="width:30%">{{ $ojt->supervisor_fname ?? '—' }}</td>
        </tr>
        <tr>
          <th>Coordinator</th>
          <td>{{ $ojt->coordinator_fname ?? '—' }} @if(!empty($ojt?->coordinator_contact_number)) ({{ $ojt->coordinator_contact_number }}) @endif</td>
          <th>Specialization</th>
          <td>{{ $ojt->skills_specialization ?? '—' }}</td>
        </tr>
        <tr>
          <th>OJT Status</th>
          <td colspan="3">{{ $ojt->ojt_status_overall ?? '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Weekly Performance (Hours)</h3>
    <table>
      <thead>
        <tr>
          <th>Week</th>
          <th>Hours</th>
        </tr>
      </thead>
      <tbody>
        @php $i=0; @endphp
        @forelse($weeks as $wk=>$h)
          @php $i++; @endphp
          <tr>
            <td>{{ $wk }}</td>
            <td>{{ $h }}</td>
          </tr>
        @empty
          <tr><td colspan="2" style="text-align:center">No weekly data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="section">
    <h3>Office Rotation Summary</h3>
    <div class="panel">
      @if(empty($offices))
        <div>No office data.</div>
      @else
        <ul style="margin:0; padding-left:18px; columns:2; -webkit-columns:2; -moz-columns:2;">
          @foreach($offices as $name=>$count)
            <li>{{ $name }} ({{ $count }})</li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>

  <div class="section">
    <h3>Alerts & Notifications</h3>
    <div class="panel">
      @if(empty($alerts))
        <div>No alerts at this time.</div>
      @else
        <ul style="margin:0; padding-left:18px;">
          @foreach($alerts as $a)
            <li>{{ $a }}</li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>

  <div class="section">
    <h3>Action Buttons</h3>
    <div class="panel" style="display:flex; gap:8px; flex-wrap:wrap;">
      <a class="btn" href="{{ route('reports.ojt', $student->per_id) }}" target="_blank">📊 Full Report</a>
      <a class="btn" href="{{ route('students.attendance.student', $student->per_id) }}" target="_blank">📅 View DTR</a>
      <button class="btn" onclick="window.print()">🖨️ Print</button>
      <a class="btn" href="mailto:?subject=Dashboard Overview&body={{ urlencode(request()->fullUrl()) }}">📧 Email Report</a>
    </div>
  </div>

  <div class="section">
    <h3>Monthly Calendar ({{ $monthStart->format('F Y') }})</h3>
    <div class="panel">
      @php
        $start = $monthStart->copy()->startOfWeek();
        $end = $monthStart->copy()->endOfMonth()->endOfWeek();
      @endphp
      <table>
        <thead>
          <tr>
            <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
          </tr>
        </thead>
        <tbody>
          @for($d=$start->copy(); $d<=$end; $d->addDay())
            @if($d->dayOfWeek === 0)
              <tr>
            @endif
            @php $key = $d->toDateString(); $st = $monthMap[$key] ?? ''; @endphp
            <td class="nowrap" style="height:28px; vertical-align:top; {{ $d->month !== $monthStart->month ? 'color:#aaa' : '' }}">
              {{ $d->day }}
              @if($st==='Present') 🟢 @elseif($st==='Excused' || $st==='Late') 🟡 @elseif($st==='Absent') 🔴 @endif
            </td>
            @if($d->dayOfWeek === 6)
              </tr>
            @endif
          @endfor
        </tbody>
      </table>
      <div style="margin-top:6px; font-size:12px; color:#555;">🟢 Present | 🟡 Excused/Late | 🔴 Absent</div>
    </div>
  </div>

  <div class="section">
    <h3>Summary Footer</h3>
    <div class="panel">
      <div>Last Updated: {{ now()->format('F d, Y \a\t g:i A') }}</div>
      <div>Next Review Date: {{ now()->copy()->startOfMonth()->addMonth()->subDay()->format('F d, Y') }}</div>
      <div style="margin-top:6px;">Student Signature: ________________  Date: __________</div>
    </div>
  </div>

  <div class="section">
    <h3>Generate Detailed Reports</h3>
    <div class="panel" style="display:flex; gap:8px; flex-wrap:wrap;">
      <a class="btn" href="{{ route('reports.profile', $student->per_id) }}" target="_blank">Personal Info</a>
      <a class="btn" href="{{ route('reports.profile', $student->per_id) }}#academic" target="_blank">School Info</a>
      <a class="btn" href="{{ route('reports.ojt', $student->per_id) }}" target="_blank">OJT Details</a>
      <a class="btn" href="{{ route('students.attendance.student', $student->per_id) }}" target="_blank">Full DTR</a>
      <a class="btn" href="#" target="_blank">Monthly Report</a>
      <a class="btn" href="#" target="_blank">Certificate</a>
      <a class="btn" href="#" target="_blank">Performance Analysis</a>
    </div>
  </div>
@endsection
