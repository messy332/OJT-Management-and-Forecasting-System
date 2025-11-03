<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Time Record - Civil Service Form No. 48</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 20px;
            color: #000;
        }
        
        .page {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            page-break-after: always;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .header .ornament {
            font-size: 14px;
            margin: 5px 0;
        }
        
        .student-info {
            margin-bottom: 15px;
        }
        
        .student-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .student-info td {
            padding: 3px 5px;
            border: 1px solid #000;
            font-size: 10px;
        }
        
        .student-info .label {
            font-weight: bold;
            background-color: #f8f8f8;
            width: 120px;
        }
        
        .month-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 10px;
        }
        
        .month-info div {
            border: 1px solid #000;
            padding: 3px 8px;
        }
        
        .dtr-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .dtr-table th,
        .dtr-table td {
            border: 1px solid #000;
            padding: 2px 4px;
            text-align: center;
            vertical-align: middle;
            font-size: 9px;
        }
        
        .dtr-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .day-col {
            width: 25px;
            font-weight: bold;
        }
        
        .time-col {
            width: 45px;
        }
        
        .hours-col {
            width: 35px;
        }
        
        .minutes-col {
            width: 35px;
        }
        
        .total-row {
            background-color: #f8f8f8;
            font-weight: bold;
        }
        
        .certification {
            margin-top: 20px;
            font-size: 9px;
            line-height: 1.3;
        }
        
        .signature-section {
            margin-top: 30px;
            text-align: center;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            width: 300px;
            height: 30px;
            margin: 0 auto 5px;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
            
            .no-print {
                display: none;
            }
            
            .page {
                page-break-after: always;
            }
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            z-index: 1000;
        }
        
        .print-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">Print DTR Forms</button>
    
    @php
        $studentsGrouped = collect($dtrData ?? [])->groupBy('student_id');
    @endphp
    
    @foreach($studentsGrouped as $studentId => $studentRecords)
        @php
            $firstRecord = $studentRecords->first();
            $recordsByDate = $studentRecords->keyBy('date');
        @endphp
        
        <div class="page">
            <div class="header">
                <h1>Daily Time Record</h1>
                <div class="ornament">———◊◊◊———</div>
            </div>
            
            <div class="student-info">
                <table>
                    <tr>
                        <td class="label">Name:</td>
                        <td colspan="3">{{ strtoupper($firstRecord->student_name ?? 'N/A') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Student ID:</td>
                        <td>{{ $firstRecord->student_id ?? 'N/A' }}</td>
                        <td class="label">Office:</td>
                        <td>{{ $firstRecord->assigned_office ?? 'Not Assigned' }}</td>
                    </tr>
                </table>
            </div>
            
            <div class="month-info">
                <div><strong>For the month of:</strong> {{ now()->format('F Y') }}</div>
                <div><strong>Official hours for arrival and departure:</strong> Regular days: 8:00 AM - 5:00 PM | Saturdays: 8:00 AM - 12:00 NN</div>
            </div>
            
            <table class="dtr-table">
                <thead>
                    <tr>
                        <th rowspan="2" class="day-col">Day</th>
                        <th colspan="2">A.M.</th>
                        <th colspan="2">P.M.</th>
                        <th colspan="2">Undertime</th>
                    </tr>
                    <tr>
                        <th class="time-col">Arrival</th>
                        <th class="time-col">Departure</th>
                        <th class="time-col">Arrival</th>
                        <th class="time-col">Departure</th>
                        <th class="hours-col">Hours</th>
                        <th class="minutes-col">Minutes</th>
                    </tr>
                </thead>
                <tbody>
                    @for($day = 1; $day <= 31; $day++)
                        @php
                            $currentDate = now()->startOfMonth()->addDays($day - 1)->format('Y-m-d');
                            $record = $recordsByDate->get($currentDate);
                            
                            // Calculate undertime
                            $undertimeHours = 0;
                            $undertimeMinutes = 0;
                            
                            if($record) {
                                $totalMinutes = 0;
                                
                                // Calculate AM hours
                                if($record->am_time_in && $record->am_time_out) {
                                    $amIn = \Carbon\Carbon::parse($record->am_time_in);
                                    $amOut = \Carbon\Carbon::parse($record->am_time_out);
                                    $totalMinutes += $amOut->diffInMinutes($amIn);
                                }
                                
                                // Calculate PM hours
                                if($record->pm_time_in && $record->pm_time_out) {
                                    $pmIn = \Carbon\Carbon::parse($record->pm_time_in);
                                    $pmOut = \Carbon\Carbon::parse($record->pm_time_out);
                                    $totalMinutes += $pmOut->diffInMinutes($pmIn);
                                }
                                
                                // Standard work day is 8 hours (480 minutes)
                                $standardMinutes = 480;
                                if($totalMinutes < $standardMinutes) {
                                    $undertimeTotal = $standardMinutes - $totalMinutes;
                                    $undertimeHours = floor($undertimeTotal / 60);
                                    $undertimeMinutes = $undertimeTotal % 60;
                                }
                            }
                        @endphp
                        
                        <tr>
                            <td class="day-col">{{ $day }}</td>
                            <td class="time-col">
                                @if($record && $record->am_time_in)
                                    {{ \Carbon\Carbon::parse($record->am_time_in)->format('g:i A') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->am_time_out)
                                    {{ \Carbon\Carbon::parse($record->am_time_out)->format('g:i A') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->pm_time_in)
                                    {{ \Carbon\Carbon::parse($record->pm_time_in)->format('g:i A') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->pm_time_out)
                                    {{ \Carbon\Carbon::parse($record->pm_time_out)->format('g:i A') }}
                                @endif
                            </td>
                            <td class="hours-col">
                                @if($undertimeHours > 0)
                                    {{ $undertimeHours }}
                                @endif
                            </td>
                            <td class="minutes-col">
                                @if($undertimeMinutes > 0)
                                    {{ $undertimeMinutes }}
                                @endif
                            </td>
                        </tr>
                    @endfor
                    
                    <tr class="total-row">
                        <td class="day-col">Total</td>
                        <td colspan="4"></td>
                        <td class="hours-col">
                            @php
                                $totalUndertimeHours = 0;
                                foreach($studentRecords as $rec) {
                                    $totalMinutes = 0;
                                    if($rec->am_time_in && $rec->am_time_out) {
                                        $amIn = \Carbon\Carbon::parse($rec->am_time_in);
                                        $amOut = \Carbon\Carbon::parse($rec->am_time_out);
                                        $totalMinutes += $amOut->diffInMinutes($amIn);
                                    }
                                    if($rec->pm_time_in && $rec->pm_time_out) {
                                        $pmIn = \Carbon\Carbon::parse($rec->pm_time_in);
                                        $pmOut = \Carbon\Carbon::parse($rec->pm_time_out);
                                        $totalMinutes += $pmOut->diffInMinutes($pmIn);
                                    }
                                    if($totalMinutes < 480) {
                                        $totalUndertimeHours += (480 - $totalMinutes) / 60;
                                    }
                                }
                            @endphp
                            {{ floor($totalUndertimeHours) }}
                        </td>
                        <td class="minutes-col">{{ ($totalUndertimeHours * 60) % 60 }}</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="certification">
                <p>I certify on my honor that the above is a true and correct report of the hours of work performed, record of which was made daily at the time of arrival and departure from office.</p>
            </div>
            
            <div class="signature-section">
                <div class="signature-line"></div>
                <p><strong>VERIFIED</strong> as to the prescribed office hours:</p>
                <br><br>
                <div class="signature-line"></div>
                <p><strong>In Charge</strong></p>
            </div>
        </div>
    @endforeach
    
    @if($studentsGrouped->isEmpty())
        <div class="page">
            <div class="header">
                <h1>Daily Time Record</h1>
                <div class="ornament">———◊◊◊———</div>
            </div>
            
            <div style="text-align: center; padding: 50px; font-size: 16px; color: #666;">
                <p>No DTR records found.</p>
                <p>Please ensure students have recorded their attendance in the new DTR system.</p>
            </div>
        </div>
    @endif
</body>
</html>