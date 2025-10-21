@extends('reports.layout')

@section('title','Student Profile Report')
@section('heading','Student Profile Summary')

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
        <tr>
          <th>Email</th>
          <td>{{ $student->email }}</td>
          <th></th>
          <td></td>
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
          <td>{{ $ojt->ojt_start_date ?? '—' }} — {{ $ojt->ojt_end_date ?? '—' }}</td>
          <th>Hours (Req/Completed)</th>
          <td>{{ $ojt->required_ojt_hours ?? '—' }} / {{ $ojt->hours_rendered ?? '—' }}</td>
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
  </div>
@endsection
