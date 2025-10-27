<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .print-btn {
            margin: 20px 0;
            text-align: center;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <h2>Student Attendance Report</h2>

    <div class="print-btn">
        <button onclick="window.print()">Print Report</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Contact</th>
                <th>School</th>
                <th>Department</th>
                <th>Course</th>
                <th>Year</th>
                <th>Section</th>
                <th>Student Type</th>
                <th>Academic Year</th>
                <th>Assigned Office</th>
                <th>OJT Hours</th>
                <th>Hours Rendered</th>
                <th>OJT Start</th>
                <th>OJT End</th>
                <th>Supervisor</th>
                <th>Coordinator</th>
                <th>Coordinator Contact</th>
                <th>Skills</th>
                <th>OJT Status</th>
                <th>Attendance Date</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th>Attendance Status</th>
                <th>Attendance Office</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceData as $att)
            <tr>
                <td>{{ $att->student_id }}</td>
                <td>{{ $att->student_name }}</td>
                <td>{{ $att->age }}</td>
                <td>{{ $att->date_of_birth }}</td>
                <td>{{ $att->gender }}</td>
                <td>{{ $att->address }}</td>
                <td>{{ $att->student_contact }}</td>
                <td>{{ $att->school_name }}</td>
                <td>{{ $att->department }}</td>
                <td>{{ $att->course }}</td>
                <td>{{ $att->year_level }}</td>
                <td>{{ $att->section }}</td>
                <td>{{ $att->student_type }}</td>
                <td>{{ $att->academic_year }}</td>
                <td>{{ $att->assigned_office }}</td>
                <td>{{ $att->required_ojt_hours }}</td>
                <td>{{ $att->hours_rendered }}</td>
                <td>{{ $att->ojt_start_date }}</td>
                <td>{{ $att->ojt_end_date }}</td>
                <td>{{ $att->supervisor_fname }}</td>
                <td>{{ $att->coordinator_fname }}</td>
                <td>{{ $att->coordinator_contact_number }}</td>
                <td>{{ $att->skills_specialization }}</td>
                <td>{{ $att->ojt_status_overall }}</td>
                <td>{{ $att->attendance_date }}</td>
                <td>{{ $att->time_in ? \Carbon\Carbon::parse($att->time_in)->format('h:i:s A') : '—' }}</td>
                <td>{{ $att->time_out ? \Carbon\Carbon::parse($att->time_out)->format('h:i:s A') : '—' }}</td>
                <td>{{ $att->attendance_status }}</td>
                <td>{{ $att->attendance_office }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
