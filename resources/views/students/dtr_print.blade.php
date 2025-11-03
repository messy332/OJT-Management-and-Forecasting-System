<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Time Record - {{ $personal->fname }} {{ $personal->lname }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 15px;
            color: #000;
            background: white;
        }
        
        .page {
            width: 100%;
            display: flex;
            gap: 20px;
            page-break-after: always;
        }
        
        .dtr-form {
            flex: 1;
            border: 2px solid #000;
            padding: 10px;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header .ornament {
            font-size: 12px;
            margin: 3px 0;
        }
        
        .name-section {
            border: 1px solid #000;
            padding: 5px;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .name-section .label {
            font-size: 9px;
            margin-bottom: 3px;
        }
        
        .name-line {
            border-bottom: 1px solid #000;
            height: 20px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .month-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 8px;
        }
        
        .month-info div {
            border: 1px solid #000;
            padding: 2px 4px;
            flex: 1;
            margin-right: 2px;
        }
        
        .month-info div:last-child {
            margin-right: 0;
        }
        
        .dtr-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        
        .dtr-table th,
        .dtr-table td {
            border: 1px solid #000;
            padding: 1px 2px;
            text-align: center;
            vertical-align: middle;
            font-size: 8px;
            height: 18px;
        }
        
        .dtr-table th {
            background-color: #f8f8f8;
            font-weight: bold;
        }
        
        .day-col {
            width: 20px;
            font-weight: bold;
        }
        
        .time-col {
            width: 35px;
        }
        
        .undertime-col {
            width: 25px;
        }
        
        .total-row {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .certification {
            margin-top: 10px;
            font-size: 7px;
            line-height: 1.2;
            text-align: justify;
        }
        
        .signature-section {
            margin-top: 15px;
            font-size: 8px;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            height: 25px;
            margin-bottom: 3px;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
            
            .no-print {
                display: none;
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
    <button class="print-button no-print" onclick="window.print()">Print DTR</button>
    
    <!-- Summary Information (No Print) -->
    <div class="no-print" style="background: #f8f9fa; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #dee2e6;">
        <h3 style="margin: 0 0 10px 0; color: #495057;">DTR Summary for {{ $personal->fname }} {{ $personal->lname }}</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; font-size: 12px;">
            <div><strong>Student ID:</strong> {{ $personal->student_id }}</div>
            <div><strong>Total Records:</strong> {{ count($records) }} days</div>
            @if($ojtInfo)
            <div><strong>Office:</strong> {{ $ojtInfo->assigned_office }}</div>
            <div><strong>Supervisor:</strong> {{ $ojtInfo->supervisor_fname }}</div>
            @endif
        </div>
        @if(count($records) > 0)
        <div style="margin-top: 10px; padding: 10px; background: white; border-radius: 3px;">
            <strong>Recent Entries Preview:</strong>
            @foreach($records->take(3) as $record)
            <div style="margin: 5px 0; font-size: 11px;">
                <strong>{{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}:</strong>
                AM: {{ $record->am_time_in ? \Carbon\Carbon::parse($record->am_time_in)->format('g:i A') : '--' }} - 
                {{ $record->am_time_out ? \Carbon\Carbon::parse($record->am_time_out)->format('g:i A') : '--' }} |
                PM: {{ $record->pm_time_in ? \Carbon\Carbon::parse($record->pm_time_in)->format('g:i A') : '--' }} - 
                {{ $record->pm_time_out ? \Carbon\Carbon::parse($record->pm_time_out)->format('g:i A') : '--' }}
                ({{ number_format($record->total_hours ?? 0, 1) }} hrs)
            </div>
            @endforeach
        </div>
        @endif
    </div>
    
    <div class="page">
        <!-- Left DTR Form -->
        <div class="dtr-form">
            <div class="header">
                <h1>Daily Time Record</h1>
                <div class="ornament">———◊◊◊———</div>
            </div>
            
            <div class="name-section">
                <div class="label">(Name)</div>
                <div class="name-line">{{ strtoupper($personal->fname . ' ' . $personal->lname) }}</div>
            </div>
            
            <div class="month-info">
                <div><strong>For the month of</strong> {{ now()->format('F Y') }}</div>
            </div>
            
            <div class="month-info">
                <div><strong>Official hours for<br>arrival and departure</strong></div>
                <div><strong>Regular days<br>Saturdays</strong></div>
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
                        <th class="undertime-col">Hours</th>
                        <th class="undertime-col">Minutes</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $recordsByDate = collect($records)->keyBy('date');
                        $totalUndertimeHours = 0;
                        $totalUndertimeMinutes = 0;
                    @endphp
                    
                    @for($day = 1; $day <= 31; $day++)
                        @php
                            $currentDate = now()->startOfMonth()->addDays($day - 1)->format('Y-m-d');
                            $record = $recordsByDate->get($currentDate);
                            
                            // Calculate undertime for this day
                            $dayUndertimeHours = 0;
                            $dayUndertimeMinutes = 0;
                            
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
                                if($totalMinutes < $standardMinutes && $totalMinutes > 0) {
                                    $undertimeTotal = $standardMinutes - $totalMinutes;
                                    $dayUndertimeHours = floor($undertimeTotal / 60);
                                    $dayUndertimeMinutes = $undertimeTotal % 60;
                                    
                                    $totalUndertimeHours += $dayUndertimeHours;
                                    $totalUndertimeMinutes += $dayUndertimeMinutes;
                                }
                            }
                        @endphp
                        
                        <tr>
                            <td class="day-col">{{ $day }}</td>
                            <td class="time-col">
                                @if($record && $record->am_time_in)
                                    {{ \Carbon\Carbon::parse($record->am_time_in)->format('g:i') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->am_time_out)
                                    {{ \Carbon\Carbon::parse($record->am_time_out)->format('g:i') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->pm_time_in)
                                    {{ \Carbon\Carbon::parse($record->pm_time_in)->format('g:i') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->pm_time_out)
                                    {{ \Carbon\Carbon::parse($record->pm_time_out)->format('g:i') }}
                                @endif
                            </td>
                            <td class="undertime-col">
                                @if($dayUndertimeHours > 0)
                                    {{ $dayUndertimeHours }}
                                @endif
                            </td>
                            <td class="undertime-col">
                                @if($dayUndertimeMinutes > 0)
                                    {{ $dayUndertimeMinutes }}
                                @endif
                            </td>
                        </tr>
                    @endfor
                    
                    <tr class="total-row">
                        <td class="day-col"></td>
                        <td colspan="4" style="text-align: center; font-weight: bold;">Total</td>
                        <td class="undertime-col">{{ floor($totalUndertimeMinutes / 60) + $totalUndertimeHours }}</td>
                        <td class="undertime-col">{{ $totalUndertimeMinutes % 60 }}</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="certification">
                I certify on my honor that the above is a true and correct report of the hours of work performed, record of which was made daily at the time of arrival and departure from office.
            </div>
            
            <div class="signature-section">
                <div class="signature-line"></div>
                <div style="text-align: center; margin-bottom: 15px;">
                    <strong>VERIFIED</strong> as to the prescribed office hours:
                </div>
                <div class="signature-line"></div>
                <div style="text-align: center;">
                    <strong>In Charge</strong>
                </div>
            </div>
        </div>
        
        <!-- Right DTR Form (Duplicate) -->
        <div class="dtr-form">
            <div class="header">
                <h1>Daily Time Record</h1>
                <div class="ornament">———◊◊◊———</div>
            </div>
            
            <div class="name-section">
                <div class="label">(Name)</div>
                <div class="name-line">{{ strtoupper($personal->fname . ' ' . $personal->lname) }}</div>
            </div>
            
            <div class="month-info">
                <div><strong>For the month of</strong> {{ now()->format('F Y') }}</div>
            </div>
            
            <div class="month-info">
                <div><strong>Official hours for<br>arrival and departure</strong></div>
                <div><strong>Regular days<br>Saturdays</strong></div>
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
                        <th class="undertime-col">Hours</th>
                        <th class="undertime-col">Minutes</th>
                    </tr>
                </thead>
                <tbody>
                    @for($day = 1; $day <= 31; $day++)
                        @php
                            $currentDate = now()->startOfMonth()->addDays($day - 1)->format('Y-m-d');
                            $record = $recordsByDate->get($currentDate);
                            
                            // Calculate undertime for this day
                            $dayUndertimeHours = 0;
                            $dayUndertimeMinutes = 0;
                            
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
                                if($totalMinutes < $standardMinutes && $totalMinutes > 0) {
                                    $undertimeTotal = $standardMinutes - $totalMinutes;
                                    $dayUndertimeHours = floor($undertimeTotal / 60);
                                    $dayUndertimeMinutes = $undertimeTotal % 60;
                                }
                            }
                        @endphp
                        
                        <tr>
                            <td class="day-col">{{ $day }}</td>
                            <td class="time-col">
                                @if($record && $record->am_time_in)
                                    {{ \Carbon\Carbon::parse($record->am_time_in)->format('g:i') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->am_time_out)
                                    {{ \Carbon\Carbon::parse($record->am_time_out)->format('g:i') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->pm_time_in)
                                    {{ \Carbon\Carbon::parse($record->pm_time_in)->format('g:i') }}
                                @endif
                            </td>
                            <td class="time-col">
                                @if($record && $record->pm_time_out)
                                    {{ \Carbon\Carbon::parse($record->pm_time_out)->format('g:i') }}
                                @endif
                            </td>
                            <td class="undertime-col">
                                @if($dayUndertimeHours > 0)
                                    {{ $dayUndertimeHours }}
                                @endif
                            </td>
                            <td class="undertime-col">
                                @if($dayUndertimeMinutes > 0)
                                    {{ $dayUndertimeMinutes }}
                                @endif
                            </td>
                        </tr>
                    @endfor
                    
                    <tr class="total-row">
                        <td class="day-col"></td>
                        <td colspan="4" style="text-align: center; font-weight: bold;">Total</td>
                        <td class="undertime-col">{{ floor($totalUndertimeMinutes / 60) + $totalUndertimeHours }}</td>
                        <td class="undertime-col">{{ $totalUndertimeMinutes % 60 }}</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="certification">
                I certify on my honor that the above is a true and correct report of the hours of work performed, record of which was made daily at the time of arrival and departure from office.
            </div>
            
            <div class="signature-section">
                <div class="signature-line"></div>
                <div style="text-align: center; margin-bottom: 15px;">
                    <strong>VERIFIED</strong> as to the prescribed office hours:
                </div>
                <div class="signature-line"></div>
                <div style="text-align: center;">
                    <strong>In Charge</strong>
                </div>
            </div>
        </div>
    </div>
</body>
</html>