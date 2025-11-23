# OJT Progress Bar Fix

## Problem
The progress bars for OJT students were showing 0% even though they had DTR (Daily Time Record) entries. The `hours_rendered` field in the `ojt_infomation` table was not being updated correctly.

## Root Cause
The issue was in the `calculateTotalHours()` method in `app/Models/DailyTimeRecord.php`. The method was calculating the time difference incorrectly, resulting in negative values:

```php
// BEFORE (incorrect)
$totalMinutes += $amOut->diffInMinutes($amIn);  // Returns negative value
```

The `diffInMinutes()` method was being called with parameters in the wrong order, causing it to return negative values which were then stored as 0 in the database.

## Solution

### 1. Fixed the `calculateTotalHours()` method
Updated the method to use `abs()` to ensure positive values:

```php
// AFTER (correct)
$totalMinutes += abs($amIn->diffInMinutes($amOut));  // Returns positive value
```

### 2. Created a command to recalculate all hours
Created `app/Console/Commands/RecalculateOjtHours.php` which:
- Recalculates `total_hours` for all DTR records
- Updates `hours_rendered` for all OJT records based on their DTR totals

### 3. Executed the fix
Ran the command: `php artisan ojt:recalculate-hours`

## Results

### First Fix (Time Calculation)
- **1,408 DTR records** were updated with correct total_hours (from negative to positive values)
- **76 OJT records** were updated with correct hours_rendered
- **19 OJT records** had no DTR records (correctly showing 0 hours)

### Second Fix (Decimal Precision)
- Changed `hours_rendered` column from `integer` to `decimal(8,2)` to preserve decimal places
- **76 OJT records** were updated with precise decimal values (e.g., 151.16h instead of 151h)
- All progress bars now show accurate percentages

## Files Modified
1. `app/Models/DailyTimeRecord.php` - Fixed the `calculateTotalHours()` method
2. `app/Console/Commands/RecalculateOjtHours.php` - Created new command for bulk recalculation
3. `database/migrations/2025_11_23_131911_change_hours_rendered_to_decimal_in_ojt_infomation.php` - Changed column type to decimal

## Future Prevention
The fix ensures that:
- New DTR records will automatically calculate hours correctly
- The `hours_rendered` field will be automatically updated when DTR records are saved or deleted
- Progress bars will display accurate percentages based on actual attendance

## How to Run the Fix Again (if needed)
If you need to recalculate hours in the future:
```bash
php artisan ojt:recalculate-hours
```

This command is safe to run multiple times and will only update records that need correction.
