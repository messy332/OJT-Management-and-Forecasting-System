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
        .nowrap { white-space: nowrap; }
        .print-btn { margin: 10px 0; text-align: right; }
        .footer { margin-top: 10px; color: var(--muted); font-size: 11px; display: flex; justify-content: space-between; }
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
        <button onclick="window.print()">Print</button>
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
        <h3>OJT &amp; Attendance</h3>
        <table>
            <thead>
            <tr>
                <th>Assigned Office</th>
                <th>OJT Hours (Required / Completed)</th>
                <th>OJT Dates</th>
                <th>Supervisor</th>
                <th>Coordinator</th>
                <th>Skills</th>
                <th>OJT Status</th>
                <th class="nowrap">Attendance Date</th>
                <th class="nowrap">Time In</th>
                <th class="nowrap">Time Out</th>
                <th>Attendance Status</th>
                <th>Attendance Office</th>
            </tr>
            </thead>
            <tbody>
            @forelse($rows as $r)
                <tr>
                    <td>{{ $r->assigned_office }}</td>
                    <td class="nowrap">{{ $r->required_ojt_hours }} / {{ $r->hours_rendered }}</td>
                    <td class="nowrap">{{ $r->ojt_start_date }} — {{ $r->ojt_end_date }}</td>
                    <td>{{ $r->supervisor_fname }}</td>
                    <td>{{ $r->coordinator_fname }} ({{ $r->coordinator_contact_number }})</td>
                    <td>{{ $r->skills_specialization }}</td>
                    <td>{{ $r->ojt_status_overall }}</td>
                    <td class="nowrap">{{ $r->attendance_date }}</td>
                    <td class="nowrap">{{ $r->time_in }}</td>
                    <td class="nowrap">{{ $r->time_out }}</td>
                    <td>{{ $r->attendance_status }}</td>
                    <td>{{ $r->attendance_office }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="text-align:center">No OJT/attendance data.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        <div>Prepared by: ____________________</div>
        <div>Signature: ____________________</div>
        <div>Date: ____________</div>
    </div>
</div>
</body>
</html>
