# DTR (Daily Time Record) User Guide

## Overview
The DTR system automatically tracks student attendance and calculates undertime based on the required 5:00 PM end time.

## Accessing the DTR

### Method 1: From Student Personal Page
1. Navigate to: `http://127.0.0.1:8000/students/personal`
2. Find the student in the list
3. Click the **printer icon** (🖨️) in the Actions column
4. DTR will open in a new tab

### Method 2: Direct URL
- Visit: `http://127.0.0.1:8000/students/{per_id}/dtr/print`
- Replace `{per_id}` with the student's personal ID (e.g., 36)

### Method 3: From DTR Management Page
1. Navigate to: `http://127.0.0.1:8000/students/{per_id}/dtr`
2. Click the **"Print DTR"** button at the top right

## Understanding the DTR Layout

### Header Section
```
┌─────────────────────────────────────┐
│      Daily Time Record              │
│         ———◊◊◊———                   │
│                                     │
│  (Name)                             │
│  JOHN DOE                           │
│                                     │
│  For the month of: November 2025    │
└─────────────────────────────────────┘
```

### Time Record Table
```
┌─────┬──────────┬──────────┬──────────┬──────────┬──────────┬──────────┐
│ Day │   A.M.   │   A.M.   │   P.M.   │   P.M.   │ Undertime│ Undertime│
│     │ Arrival  │Departure │ Arrival  │Departure │  Hours   │ Minutes  │
├─────┼──────────┼──────────┼──────────┼──────────┼──────────┼──────────┤
│  1  │  8:00    │  12:00   │  1:00    │  4:30    │    0     │    30    │
│  2  │  8:15    │  12:00   │  1:00    │  5:00    │          │          │
│  3  │  8:00    │  12:00   │  1:00    │  4:00    │    1     │    0     │
│ ... │   ...    │   ...    │   ...    │   ...    │   ...    │   ...    │
├─────┼──────────┴──────────┴──────────┴──────────┼──────────┼──────────┤
│     │              Total                        │    1     │    30    │
└─────┴───────────────────────────────────────────┴──────────┴──────────┘
```

## How Undertime is Calculated

### Rule
**Undertime is calculated when PM Time Out is before 5:00 PM (17:00)**

### Examples

#### Example 1: No Undertime
- **PM Time Out**: 5:00 PM
- **Required End**: 5:00 PM
- **Undertime**: None (0 hours, 0 minutes)
- **Display**: Empty cells

#### Example 2: 30 Minutes Undertime
- **PM Time Out**: 4:30 PM
- **Required End**: 5:00 PM
- **Undertime**: 30 minutes
- **Display**: 0 hours, 30 minutes

#### Example 3: 1 Hour Undertime
- **PM Time Out**: 4:00 PM
- **Required End**: 5:00 PM
- **Undertime**: 1 hour
- **Display**: 1 hour, 0 minutes

#### Example 4: 2 Hours 15 Minutes Undertime
- **PM Time Out**: 2:45 PM
- **Required End**: 5:00 PM
- **Undertime**: 2 hours 15 minutes
- **Display**: 2 hours, 15 minutes

#### Example 5: Overtime (No Undertime)
- **PM Time Out**: 6:00 PM
- **Required End**: 5:00 PM
- **Undertime**: None (stayed past required time)
- **Display**: Empty cells

## Attendance Recording

### Quick Record (From DTR Page)
1. Go to: `http://127.0.0.1:8000/students/{per_id}/dtr`
2. Use the quick buttons:
   - **AM Time In** (Blue button)
   - **AM Time Out** (Orange button)
   - **PM Time In** (Green button)
   - **PM Time Out** (Red button)
3. Select date and time
4. Click "Record"

### Manual Entry
1. Scroll to "Manual DTR Entry" section
2. Fill in all fields:
   - Date
   - AM Time In
   - AM Time Out
   - PM Time In
   - PM Time Out
3. Click "Add Manual Entry"

## Printing the DTR

### Print Button
1. Open the DTR print page
2. Click the **"Print DTR"** button (top right, blue button)
3. Or use browser print: `Ctrl+P` (Windows) or `Cmd+P` (Mac)

### Print Settings
- **Layout**: Portrait
- **Paper Size**: Letter (8.5" x 11")
- **Margins**: Default
- **Background Graphics**: Enabled (for borders)

### What Gets Printed
- Two-column layout (original and duplicate)
- Student name and information
- All attendance records for the month
- Undertime calculations
- Signature sections
- Certification statement

### What Doesn't Get Printed
- Print button
- Summary information box
- Navigation elements

## Reading the DTR

### Time Format
- **Display**: 12-hour format (8:00, 4:30, 5:00)
- **AM/PM**: Indicated by column (A.M. or P.M.)

### Empty Cells
- **Meaning**: No time recorded for that session
- **Common**: Weekends, holidays, or absences

### Undertime Display
- **Empty**: No undertime (left at or after 5:00 PM)
- **Numbers**: Hours and minutes of undertime

### Total Row
- **Location**: Bottom of the table
- **Shows**: Sum of all undertime hours and minutes
- **Format**: Hours | Minutes (e.g., 5 | 30 = 5 hours 30 minutes)

## Common Scenarios

### Scenario 1: Full Day Present
```
Day 1:
- AM In: 8:00 AM
- AM Out: 12:00 PM
- PM In: 1:00 PM
- PM Out: 5:00 PM
Result: No undertime
```

### Scenario 2: Left Early
```
Day 2:
- AM In: 8:00 AM
- AM Out: 12:00 PM
- PM In: 1:00 PM
- PM Out: 4:00 PM
Result: 1 hour undertime
```

### Scenario 3: Half Day (AM Only)
```
Day 3:
- AM In: 8:00 AM
- AM Out: 12:00 PM
- PM In: (none)
- PM Out: (none)
Result: No undertime calculated (no PM time-out)
```

### Scenario 4: Half Day (PM Only)
```
Day 4:
- AM In: (none)
- AM Out: (none)
- PM In: 1:00 PM
- PM Out: 4:30 PM
Result: 30 minutes undertime
```

## Troubleshooting

### Issue: DTR is blank
**Solution**: 
- Check if attendance records exist for the student
- Verify the student ID is correct
- Ensure records are for the current month

### Issue: Undertime not showing
**Solution**:
- Verify PM time-out is recorded
- Check if PM time-out is before 5:00 PM
- Ensure date format is correct

### Issue: Wrong undertime calculation
**Solution**:
- Verify PM time-out time is accurate
- Check system time zone settings
- Ensure database records are correct

### Issue: Print button not working
**Solution**:
- Try browser print: `Ctrl+P` or `Cmd+P`
- Check browser pop-up settings
- Ensure JavaScript is enabled

## Tips

1. **Regular Recording**: Record attendance daily for accurate tracking
2. **Verify Times**: Double-check times before recording
3. **Print Monthly**: Print DTR at the end of each month
4. **Keep Copies**: Save printed DTRs for records
5. **Review Undertime**: Check undertime totals regularly

## Support

For issues or questions:
- Contact system administrator
- Check database records in `daily_time_records` table
- Review controller method: `StudentsController::dtrPrint()`
- Check view file: `resources/views/students/dtr_print.blade.php`
