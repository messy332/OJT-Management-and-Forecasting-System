
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consolidated Daily Time Record Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 15px;
            color: #000;
        }
        
        .header {
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 12px;
            font-weight: normal;
        }
        
        .dtr-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .dtr-table th,
        .dtr-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
            font-size: 10px;
        }
        
        .dtr-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .student-col {
            width: 120px;
            text-align: left;
        }
        
        .date-col {
            width: 70px;
        }
        
        .time-col {
            width: 50px;
        }
        
        .hours-col {
            width: 40px;
        }
        
        .status-col {
            width: 50px;
        }
        
        @media print {
            body {
                margin: 0;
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
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .print-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">Print Report</button>
    
    <div class="header">
        <h1>CONSOLIDATED DAILY TIME RECORD REPORT</h1>
        <h2>All Students - Civil Service Form No. 48</h2>
        <p>Generated on: <?php echo e(now()->format('F d, Y g:i A')); ?></p>
    </div>
    
    <table class="dtr-table">
        <thead>
            <tr>
                <th rowspan="2" class="student-col">Student</th>
                <th rowspan="2" class="date-col">Date</th>
                <th colspan="2">A.M.</th>
                <th colspan="2">P.M.</th>
                <th rowspan="2" class="hours-col">Total Hours</th>
                <th rowspan="2" class="status-col">Status</th>
                <th rowspan="2" class="student-col">Office</th>
            </tr>
            <tr>
                <th class="time-col">In</th>
                <th class="time-col">Out</th>
                <th class="time-col">In</th>
                <th class="time-col">Out</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $dtrData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="student-col">
                        <strong><?php echo e($record->student_name); ?></strong>
                        <br><small><?php echo e($record->student_id); ?></small>
                    </td>
                    <td class="date-col"><?php echo e(\Carbon\Carbon::parse($record->date)->format('M d, Y')); ?></td>
                    <td class="time-col">
                        <?php if($record->am_time_in): ?>
                            <?php echo e(\Carbon\Carbon::parse($record->am_time_in)->format('g:i A')); ?>

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td class="time-col">
                        <?php if($record->am_time_out): ?>
                            <?php echo e(\Carbon\Carbon::parse($record->am_time_out)->format('g:i A')); ?>

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td class="time-col">
                        <?php if($record->pm_time_in): ?>
                            <?php echo e(\Carbon\Carbon::parse($record->pm_time_in)->format('g:i A')); ?>

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td class="time-col">
                        <?php if($record->pm_time_out): ?>
                            <?php echo e(\Carbon\Carbon::parse($record->pm_time_out)->format('g:i A')); ?>

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td class="hours-col">
                        <?php if($record->total_hours > 0): ?>
                            <?php echo e(number_format($record->total_hours, 1)); ?>

                        <?php else: ?>
                            0
                        <?php endif; ?>
                    </td>
                    <td class="status-col"><?php echo e($record->daily_status ?? 'Absent'); ?></td>
                    <td class="student-col"><?php echo e($record->assigned_office ?? 'Not Assigned'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">
                        No DTR records found.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\attendance\print_dtr_consolidated.blade.php ENDPATH**/ ?>