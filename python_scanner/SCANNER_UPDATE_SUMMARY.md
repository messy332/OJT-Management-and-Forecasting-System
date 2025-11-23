# Python Scanner Update Summary

**Date:** November 23, 2025  
**Update:** Unified all office scanners to use AM/PM session functionality

---

## Changes Made

### ✅ Updated All Office Scanners

All three office scanners now use the **same functionality** as the MIS Office scanner:

1. **HR Office Scanner** - `python_scanner/office_testing/hr_office/recall_app.py`
2. **IT Office Scanner** - `python_scanner/office_testing/it_office/recall_app.py`
3. **MIS Office Scanner** - `python_scanner/office_testing/mis_office/recall_app.py` (original)

---

## New Features (All Offices)

### 1. AM/PM Session Tracking

Each scanner now tracks **two separate sessions per day**:

- **☀️ Morning Session (AM):** 7:00 AM - 12:00 PM
- **🌙 Afternoon Session (PM):** 12:00 PM - 6:00 PM

### 2. Daily Time Records Integration

All scanners now use the `daily_time_records` table with these fields:

```sql
- am_time_in   (Morning arrival)
- am_time_out  (Morning departure)
- pm_time_in   (Afternoon arrival)
- pm_time_out  (Afternoon departure)
```

### 3. Compact UI Design

The new interface shows:
- Side-by-side AM/PM session displays
- Real-time time in/out tracking
- Session-aware button states
- Clear instructions for users

### 4. Office Validation

Each scanner validates that students scan at their **assigned office only**:
- ✅ Correct office → Allow time in/out
- ❌ Wrong office → Show error message with assigned office

---

## Configuration Files

Each office has its own configuration file that loads automatically:

### HR Office
**File:** `python_scanner/office_testing/hr_office/office_config.json`
```json
{
  "office": "HR Office",
  "laptop_id": "LAPTOP-HR-001",
  "description": "HR Office testing laptop",
  "web_registration_url": "http://127.0.0.1:8000/register"
}
```

### IT Office
**File:** `python_scanner/office_testing/it_office/office_config.json`
```json
{
  "office": "IT Office",
  "laptop_id": "LAPTOP-IT-001",
  "description": "IT Office testing laptop",
  "web_registration_url": "http://127.0.0.1:8000/register"
}
```

### MIS Office
**File:** `python_scanner/office_testing/mis_office/office_config.json`
```json
{
  "office": "MIS Office",
  "laptop_id": "LAPTOP-MIS-001",
  "description": "MIS Office testing laptop",
  "web_registration_url": "http://127.0.0.1:8000/register"
}
```

---

## How It Works

### 1. QR Code Scanning
```
Student scans QR code
    ↓
Extract student ID
    ↓
Validate student exists in database
    ↓
Check assigned office matches current location
    ↓
Display today's attendance (AM/PM sessions)
    ↓
Enable appropriate buttons based on current session
```

### 2. Time In Process
```
Click "TIME IN" button
    ↓
Detect current session (AM or PM)
    ↓
Record time in database:
  - AM session → am_time_in
  - PM session → pm_time_in
    ↓
Update display
    ↓
Enable "TIME OUT" button
```

### 3. Time Out Process
```
Click "TIME OUT" button
    ↓
Detect current session (AM or PM)
    ↓
Verify time in exists for this session
    ↓
Record time in database:
  - AM session → am_time_out
  - PM session → pm_time_out
    ↓
Update display
    ↓
Disable both buttons (session complete)
```

---

## Session Logic

### Working Hours
- **AM Session:** 7:00 AM - 12:00 PM
- **PM Session:** 12:00 PM - 6:00 PM
- **Outside Hours:** Buttons disabled with message

### Button States

| Scenario | TIME IN Button | TIME OUT Button | Message |
|----------|----------------|-----------------|---------|
| No record today (AM) | ✅ Enabled | ❌ Disabled | "Ready to record AM Time In" |
| AM time in recorded | ❌ Disabled | ✅ Enabled | "Click TIME OUT to record AM departure" |
| AM session complete | ❌ Disabled | ❌ Disabled | "AM session completed" |
| No record today (PM) | ✅ Enabled | ❌ Disabled | "Ready to record PM Time In" |
| PM time in recorded | ❌ Disabled | ✅ Enabled | "Click TIME OUT to record PM departure" |
| PM session complete | ❌ Disabled | ❌ Disabled | "PM session completed" |
| Outside hours | ❌ Disabled | ❌ Disabled | "Outside working hours (7AM-12PM, 12PM-6PM)" |

---

## Database Schema

### daily_time_records Table

```sql
CREATE TABLE daily_time_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    ojt_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    am_time_in DATETIME NULL,
    am_time_out DATETIME NULL,
    pm_time_in DATETIME NULL,
    pm_time_out DATETIME NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_student_date (student_id, date),
    INDEX idx_ojt_date (ojt_id, date)
);
```

---

## Testing Instructions

### Prerequisites
1. Install Python 3.11+ (see PYTHON_PATH_VERIFICATION_REPORT.md)
2. Install dependencies: `pip install -r python_scanner/requirements.txt`
3. Ensure MySQL is running with `nextgen` database
4. Run Laravel migrations to create `daily_time_records` table

### Test Each Office

#### Test HR Office
```powershell
cd python_scanner\office_testing\hr_office
python recall_app.py
```

#### Test IT Office
```powershell
cd python_scanner\office_testing\it_office
python recall_app.py
```

#### Test MIS Office
```powershell
cd python_scanner\office_testing\mis_office
python recall_app.py
```

### Test Scenarios

1. **Valid Student at Correct Office**
   - Scan student QR code assigned to that office
   - Should show student info and enable TIME IN button
   - Click TIME IN → Should record time
   - Click TIME OUT → Should record time out

2. **Valid Student at Wrong Office**
   - Scan student QR code assigned to different office
   - Should show error message with assigned office
   - Buttons should remain disabled

3. **AM/PM Session Switching**
   - Test during AM hours (7AM-12PM)
   - Should only allow AM time in/out
   - Test during PM hours (12PM-6PM)
   - Should only allow PM time in/out

4. **Outside Working Hours**
   - Test before 7AM or after 6PM
   - Buttons should be disabled
   - Should show "Outside working hours" message

---

## Key Improvements

### Before (Old System)
- ❌ Single check in/out per day
- ❌ Used old `attendance` table
- ❌ Different functionality per office
- ❌ Complex UI with unnecessary fields
- ❌ No session awareness

### After (New System)
- ✅ Separate AM/PM sessions
- ✅ Uses new `daily_time_records` table
- ✅ Identical functionality across all offices
- ✅ Clean, compact UI
- ✅ Session-aware with time validation

---

## File Structure

```
python_scanner/
├── requirements.txt                    # Python dependencies
├── PYTHON_PATH_VERIFICATION_REPORT.md  # Path verification report
├── SCANNER_UPDATE_SUMMARY.md           # This file
└── office_testing/
    ├── hr_office/
    │   ├── office_config.json          # HR Office configuration
    │   └── recall_app.py               # HR Office scanner (NEW)
    ├── it_office/
    │   ├── office_config.json          # IT Office configuration
    │   └── recall_app.py               # IT Office scanner (NEW)
    └── mis_office/
        ├── office_config.json          # MIS Office configuration
        ├── recall_app.py               # MIS Office scanner (original)
        └── test_time.py                # Time/session testing utility
```

---

## Next Steps

1. **Install Python** (if not already installed)
   - See PYTHON_PATH_VERIFICATION_REPORT.md for instructions

2. **Install Dependencies**
   ```powershell
   pip install -r python_scanner/requirements.txt
   ```

3. **Test Each Scanner**
   - Run each office scanner
   - Test with real student QR codes
   - Verify database records are created correctly

4. **Deploy to Production**
   - Copy scanner folders to respective office laptops
   - Ensure each laptop has correct office_config.json
   - Test camera functionality on each laptop

---

## Support

### Common Issues

**Issue:** "Cannot connect to database"
- **Solution:** Ensure MySQL is running and `nextgen` database exists

**Issue:** "Missing tables"
- **Solution:** Run Laravel migrations: `php artisan migrate`

**Issue:** "Camera not found"
- **Solution:** Check camera connection and permissions

**Issue:** "Outside working hours" during valid hours
- **Solution:** Check system time and timezone settings

### Debug Mode

To see detailed logs, check the console output when running the scanner:
```powershell
python recall_app.py
```

Look for messages like:
- `✅ Loaded configuration: Office=HR Office, Laptop=LAPTOP-HR-001`
- `Current time: 09:30 AM`
- `Session: AM`
- `Attendance record for CSU-12345: {...}`

---

**Update Completed:** November 23, 2025  
**Status:** ✅ All scanners updated and ready for testing  
**Next Action:** Install Python and test functionality
