<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Time Record - <?php echo e($personal->fname); ?> <?php echo e($personal->lname); ?></title>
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
    

    
    <div class="page">
        <!-- Left DTR Form -->
        <div class="dtr-form">
            <div class="header">
                <h1>Daily Time Record</h1>
            </div>
            
            <div class="name-section">
                <div class="label">(Name)</div>
                <div class="name-line"><?php echo e(strtoupper($personal->fname . ' ' . $personal->lname)); ?></div>
            </div>
            
            <div class="month-info">
                <div><strong>For the month of</strong> <?php echo e(now()->format('F Y')); ?></div>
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
                    <?php
                        $recordsByDate = collect($records)->keyBy('date');
                        $totalUndertimeHours = 0;
                        $totalUndertimeMinutes = 0;
                    ?>
                    
                    <?php for($day = 1; $day <= 31; $day++): ?>
                        <?php
                            $currentDate = now()->startOfMonth()->addDays($day - 1)->format('Y-m-d');
                            $record = $recordsByDate->get($currentDate);
                            
                            // Calculate undertime for this day
                            $dayUndertimeHours = 0;
                            $dayUndertimeMinutes = 0;
                            $hasAttendance = false;
                            $showUndertime = false;
                            
                            // Check if there's any attendance record
                            if($record && ($record->am_time_in || $record->am_time_out || $record->pm_time_in || $record->pm_time_out)) {
                                $hasAttendance = true;
                                
                                // Calculate actual hours worked by manually calculating from time records
                                $actualMinutes = 0;
                                
                                // Calculate AM hours if both in and out exist
                                if($record->am_time_in && $record->am_time_out) {
                                    try {
                                        $amIn = \Carbon\Carbon::parse($record->am_time_in);
                                        $amOut = \Carbon\Carbon::parse($record->am_time_out);
                                        // Use absolute value to handle any time issues
                                        $actualMinutes += abs($amOut->diffInMinutes($amIn, false));
                                    } catch (\Exception $e) {
                                        // Skip if there's a parsing error
                                    }
                                }
                                
                                // Calculate PM hours if both in and out exist
                                if($record->pm_time_in && $record->pm_time_out) {
                                    try {
                                        $pmIn = \Carbon\Carbon::parse($record->pm_time_in);
                                        $pmOut = \Carbon\Carbon::parse($record->pm_time_out);
                                        // Use absolute value to handle any time issues
                                        $actualMinutes += abs($pmOut->diffInMinutes($pmIn, false));
                                    } catch (\Exception $e) {
                                        // Skip if there's a parsing error
                                    }
                                }
                                
                                // Convert to hours
                                $actualHours = $actualMinutes / 60;
                                
                                // Required hours per day
                                $requiredHours = 8;
                                
                                // Always show undertime column if there's attendance
                                $showUndertime = true;
                                
                                // Calculate undertime if actual hours is less than required
                                if($actualHours < $requiredHours) {
                                    $undertimeMinutesTotal = ($requiredHours * 60) - $actualMinutes;
                                    $dayUndertimeHours = floor($undertimeMinutesTotal / 60);
                                    $dayUndertimeMinutes = $undertimeMinutesTotal % 60;
                                    
                                    $totalUndertimeHours += $dayUndertimeHours;
                                    $totalUndertimeMinutes += $dayUndertimeMinutes;
                                } else {
                                    // No undertime if worked 8 hours or more
                                    $dayUndertimeHours = 0;
                                    $dayUndertimeMinutes = 0;
                                }
                            }
                        ?>
                        
                        <tr>
                            <td class="day-col"><?php echo e($day); ?></td>
                            <td class="time-col">
                                <?php if($record && $record->am_time_in): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->am_time_in)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="time-col">
                                <?php if($record && $record->am_time_out): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->am_time_out)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="time-col">
                                <?php if($record && $record->pm_time_in): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->pm_time_in)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="time-col">
                                <?php if($record && $record->pm_time_out): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->pm_time_out)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="undertime-col">
                                <?php if($showUndertime): ?>
                                    <?php echo e($dayUndertimeHours); ?>h
                                <?php elseif($hasAttendance): ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="undertime-col">
                                <?php if($showUndertime): ?>
                                    <?php echo e($dayUndertimeMinutes); ?>m
                                <?php elseif($hasAttendance): ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endfor; ?>
                    
                    <tr class="total-row">
                        <td class="day-col"></td>
                        <td colspan="4" style="text-align: center; font-weight: bold;">Total</td>
                        <td class="undertime-col"><?php echo e(floor($totalUndertimeMinutes / 60) + $totalUndertimeHours); ?>h</td>
                        <td class="undertime-col"><?php echo e($totalUndertimeMinutes % 60); ?>m</td>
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
            </div>
            
            <div class="name-section">
                <div class="label">(Name)</div>
                <div class="name-line"><?php echo e(strtoupper($personal->fname . ' ' . $personal->lname)); ?></div>
            </div>
            
            <div class="month-info">
                <div><strong>For the month of</strong> <?php echo e(now()->format('F Y')); ?></div>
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
                    <?php for($day = 1; $day <= 31; $day++): ?>
                        <?php
                            $currentDate = now()->startOfMonth()->addDays($day - 1)->format('Y-m-d');
                            $record = $recordsByDate->get($currentDate);
                            
                            // Calculate undertime for this day
                            $dayUndertimeHours = 0;
                            $dayUndertimeMinutes = 0;
                            $hasAttendance = false;
                            $showUndertime = false;
                            
                            // Check if there's any attendance record
                            if($record && ($record->am_time_in || $record->am_time_out || $record->pm_time_in || $record->pm_time_out)) {
                                $hasAttendance = true;
                                
                                // Calculate actual hours worked by manually calculating from time records
                                $actualMinutes = 0;
                                
                                // Calculate AM hours if both in and out exist
                                if($record->am_time_in && $record->am_time_out) {
                                    try {
                                        $amIn = \Carbon\Carbon::parse($record->am_time_in);
                                        $amOut = \Carbon\Carbon::parse($record->am_time_out);
                                        // Use absolute value to handle any time issues
                                        $actualMinutes += abs($amOut->diffInMinutes($amIn, false));
                                    } catch (\Exception $e) {
                                        // Skip if there's a parsing error
                                    }
                                }
                                
                                // Calculate PM hours if both in and out exist
                                if($record->pm_time_in && $record->pm_time_out) {
                                    try {
                                        $pmIn = \Carbon\Carbon::parse($record->pm_time_in);
                                        $pmOut = \Carbon\Carbon::parse($record->pm_time_out);
                                        // Use absolute value to handle any time issues
                                        $actualMinutes += abs($pmOut->diffInMinutes($pmIn, false));
                                    } catch (\Exception $e) {
                                        // Skip if there's a parsing error
                                    }
                                }
                                
                                // Convert to hours
                                $actualHours = $actualMinutes / 60;
                                
                                // Required hours per day
                                $requiredHours = 8;
                                
                                // Always show undertime column if there's attendance
                                $showUndertime = true;
                                
                                // Calculate undertime if actual hours is less than required
                                if($actualHours < $requiredHours) {
                                    $undertimeMinutesTotal = ($requiredHours * 60) - $actualMinutes;
                                    $dayUndertimeHours = floor($undertimeMinutesTotal / 60);
                                    $dayUndertimeMinutes = $undertimeMinutesTotal % 60;
                                } else {
                                    // No undertime if worked 8 hours or more
                                    $dayUndertimeHours = 0;
                                    $dayUndertimeMinutes = 0;
                                }
                            }
                        ?>
                        
                        <tr>
                            <td class="day-col"><?php echo e($day); ?></td>
                            <td class="time-col">
                                <?php if($record && $record->am_time_in): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->am_time_in)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="time-col">
                                <?php if($record && $record->am_time_out): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->am_time_out)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="time-col">
                                <?php if($record && $record->pm_time_in): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->pm_time_in)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="time-col">
                                <?php if($record && $record->pm_time_out): ?>
                                    <?php echo e(\Carbon\Carbon::parse($record->pm_time_out)->format('g:i')); ?>

                                <?php endif; ?>
                            </td>
                            <td class="undertime-col">
                                <?php if($showUndertime): ?>
                                    <?php echo e($dayUndertimeHours); ?>h
                                <?php elseif($hasAttendance): ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="undertime-col">
                                <?php if($showUndertime): ?>
                                    <?php echo e($dayUndertimeMinutes); ?>m
                                <?php elseif($hasAttendance): ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endfor; ?>
                    
                    <tr class="total-row">
                        <td class="day-col"></td>
                        <td colspan="4" style="text-align: center; font-weight: bold;">Total</td>
                        <td class="undertime-col"><?php echo e(floor($totalUndertimeMinutes / 60) + $totalUndertimeHours); ?>h</td>
                        <td class="undertime-col"><?php echo e($totalUndertimeMinutes % 60); ?>m</td>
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
</html><?php /**PATH C:\xampp\htdocs\ngipa\resources\views/students/dtr_print.blade.php ENDPATH**/ ?>