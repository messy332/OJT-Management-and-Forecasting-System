# DTR Undertime Implementation

## Overview
Updated the DTR (Daily Time Record) print feature to automatically calculate undertime based on afternoon time-out vs the required 5:00 PM end time.

## Changes Made

### File: `resources/views/students/dtr_print.blade.php`

#### Previous Behavior
- Calculated undertime based on total hours worked vs 8-hour standard workday
- Did not specifically check PM time-out against 5:00 PM requirement

#### New Behavior
- **Automatic Attendance Display**: All student attendance records are automatically reflected in the DTR
- **Undertime Calculation**: System now specifically checks if PM time-out is before 5:00 PM (17:00)
- **Accurate Tracking**: Only calculates undertime when student leaves before the required end time

### Implementation Details

```php
// New undertime calculation logic
if($record && $record->pm_time_out) {
    // Check if PM time-out is before 5:00 PM (17:00)
    $pmOut = \Carbon\Carbon::parse($record->pm_time_out);
    $requiredEndTime = \Carbon\Carbon::parse($record->date . ' 17:00:00');
    
    // Calculate undertime only if they left before 5:00 PM
    if($pmOut->lt($requiredEndTime)) {
        $undertimeMinutes = $requiredEndTime->diffInMinutes($pmOut);
        $dayUndertimeHours = floor($undertimeMinutes / 60);
        $dayUndertimeMinutes = $undertimeMinutes % 60;
        
        $totalUndertimeHours += $dayUndertimeHours;
        $totalUndertimeMinutes += $dayUndertimeMinutes;
    }
}
```

## Features

### 1. Automatic Attendance Reflection
- All attendance records from `daily_time_records` table are automatically displayed
- Shows AM time in/out and PM time in/out for each day
- Displays data for the entire month (31 days)

### 2. Undertime Detection
- Automatically detects when PM time-out is before 5:00 PM
- Calculates the difference in hours and minutes
- Displays undertime in separate columns (Hours | Minutes)
- Totals all undertime at the bottom of the DTR

### 3. Example Scenarios

#### Scenario 1: Left at 4:00 PM
- PM Time Out: 4:00 PM (16:00)
- Required End: 5:00 PM (17:00)
- **Undertime: 1 hour, 0 minutes**

#### Scenario 2: Left at 4:30 PM
- PM Time Out: 4:30 PM (16:30)
- Required End: 5:00 PM (17:00)
- **Undertime: 0 hours, 30 minutes**

#### Scenario 3: Left at 5:00 PM or later
- PM Time Out: 5:00 PM (17:00) or later
- Required End: 5:00 PM (17:00)
- **Undertime: 0 hours, 0 minutes** (No undertime)

## Access Points

### For Administrators
- Navigate to: **Students > Personal Information**
- Click the printer icon next to any student
- Or visit: `http://127.0.0.1:8000/students/{per_id}/dtr/print`

### For Students
- Navigate to: **Student Personal Page** (`/students/personal`)
- Access DTR from the attendance section
- Click "Print DTR" button

## Database Structure

The DTR uses the following fields from `daily_time_records` table:
- `student_id` - Student identifier
- `date` - Date of attendance
- `am_time_in` - Morning time in
- `am_time_out` - Morning time out
- `pm_time_in` - Afternoon time in
- `pm_time_out` - Afternoon time out (used for undertime calculation)

## Print Format

The DTR is formatted to resemble a real-world Civil Service Form No. 48:
- Two-column layout (original and duplicate)
- Professional styling with borders
- Signature sections for student and supervisor
- Certification statement
- Monthly view with all 31 days

## Testing

To test the implementation:

1. **Create test attendance records**:
   ```bash
   php artisan db:seed --class=CreateSampleDTRData
   ```

2. **Access the DTR**:
   - Go to: `http://127.0.0.1:8000/students/36/dtr/print`
   - Replace `36` with actual student `per_id`

3. **Verify undertime calculation**:
   - Check records where PM time-out is before 5:00 PM
   - Confirm undertime hours and minutes are displayed correctly
   - Verify total undertime at bottom of form

## Notes

- Undertime is only calculated for PM time-out
- If no PM time-out is recorded, no undertime is calculated
- The system uses 24-hour format internally (17:00 for 5:00 PM)
- Display format uses 12-hour format (g:i for time display)
- Total undertime properly handles minute overflow (converts 60+ minutes to hours)

## Related Files

- Controller: `app/Http/Controllers/StudentsController.php` (dtrPrint method)
- Model: `app/Models/DailyTimeRecord.php`
- Route: `routes/web.php` (students.dtr.print route)
- View: `resources/views/students/dtr_print.blade.php`
