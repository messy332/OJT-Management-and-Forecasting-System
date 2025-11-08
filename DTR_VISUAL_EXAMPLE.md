# DTR Visual Example

## Sample DTR Output

### Student Information
```
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                            Daily Time Record
                               ———◊◊◊———

                                 (Name)
                    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                              JUAN DELA CRUZ
                    ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

                    For the month of: November 2025
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

### Attendance Records Table

```
┌─────┬──────────┬──────────┬──────────┬──────────┬──────────┬──────────┐
│ Day │   A.M.   │   A.M.   │   P.M.   │   P.M.   │ Undertime│ Undertime│
│     │ Arrival  │Departure │ Arrival  │Departure │  Hours   │ Minutes  │
├─────┼──────────┼──────────┼──────────┼──────────┼──────────┼──────────┤
│  1  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │ ← No undertime
│  2  │  8:00    │  12:00   │  1:00    │  4:30    │    0     │    30    │ ← 30 min undertime
│  3  │  8:00    │  12:00   │  1:00    │  4:00    │    1     │    0     │ ← 1 hour undertime
│  4  │  8:00    │  12:00   │  1:00    │  3:45    │    1     │    15    │ ← 1h 15m undertime
│  5  │  8:00    │  12:00   │  1:00    │  5:30    │          │          │ ← No undertime (overtime)
│  6  │          │          │          │          │          │          │ ← Weekend/No record
│  7  │          │          │          │          │          │          │ ← Weekend/No record
│  8  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │ ← No undertime
│  9  │  8:00    │  12:00   │  1:00    │  4:45    │    0     │    15    │ ← 15 min undertime
│ 10  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │ ← No undertime
│ ... │   ...    │   ...    │   ...    │   ...    │   ...    │   ...    │
│ 30  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │ ← No undertime
│ 31  │  8:00    │  12:00   │  1:00    │  4:00    │    1     │    0     │ ← 1 hour undertime
├─────┼──────────┴──────────┴──────────┴──────────┼──────────┼──────────┤
│     │              Total Undertime              │    4     │    0     │ ← Total: 4 hours
└─────┴───────────────────────────────────────────┴──────────┴──────────┘
```

## Detailed Breakdown

### Day 1: Perfect Attendance
```
Date: November 1, 2025
AM In:  8:00 AM  ✓
AM Out: 12:00 PM ✓
PM In:  1:00 PM  ✓
PM Out: 5:00 PM  ✓ (Exactly 5:00 PM)

Calculation:
PM Out (5:00 PM) >= Required End (5:00 PM)
Result: NO UNDERTIME
Display: Empty cells
```

### Day 2: Left 30 Minutes Early
```
Date: November 2, 2025
AM In:  8:00 AM  ✓
AM Out: 12:00 PM ✓
PM In:  1:00 PM  ✓
PM Out: 4:30 PM  ⚠️ (30 minutes before 5:00 PM)

Calculation:
Required End: 5:00 PM (17:00)
PM Out:       4:30 PM (16:30)
Difference:   30 minutes

Result: 0 hours, 30 minutes UNDERTIME
Display: 0 | 30
```

### Day 3: Left 1 Hour Early
```
Date: November 3, 2025
AM In:  8:00 AM  ✓
AM Out: 12:00 PM ✓
PM In:  1:00 PM  ✓
PM Out: 4:00 PM  ⚠️ (1 hour before 5:00 PM)

Calculation:
Required End: 5:00 PM (17:00)
PM Out:       4:00 PM (16:00)
Difference:   60 minutes = 1 hour

Result: 1 hour, 0 minutes UNDERTIME
Display: 1 | 0
```

### Day 4: Left 1 Hour 15 Minutes Early
```
Date: November 4, 2025
AM In:  8:00 AM  ✓
AM Out: 12:00 PM ✓
PM In:  1:00 PM  ✓
PM Out: 3:45 PM  ⚠️ (1 hour 15 minutes before 5:00 PM)

Calculation:
Required End: 5:00 PM (17:00)
PM Out:       3:45 PM (15:45)
Difference:   75 minutes = 1 hour 15 minutes

Result: 1 hour, 15 minutes UNDERTIME
Display: 1 | 15
```

### Day 5: Overtime (No Undertime)
```
Date: November 5, 2025
AM In:  8:00 AM  ✓
AM Out: 12:00 PM ✓
PM In:  1:00 PM  ✓
PM Out: 5:30 PM  ✓ (30 minutes AFTER 5:00 PM)

Calculation:
PM Out (5:30 PM) > Required End (5:00 PM)
Result: NO UNDERTIME (worked overtime)
Display: Empty cells
```

### Days 6-7: Weekend/No Record
```
Date: November 6-7, 2025
No attendance records

Result: NO DATA
Display: All cells empty
```

## Total Calculation Example

### Monthly Summary
```
Total Days with Records: 20 days
Days with Undertime: 8 days
Days without Undertime: 12 days

Undertime Breakdown:
Day 2:  0h 30m
Day 3:  1h  0m
Day 4:  1h 15m
Day 9:  0h 15m
Day 12: 0h 45m
Day 18: 0h 30m
Day 25: 1h  0m
Day 31: 1h  0m
─────────────────
Total:  5h 15m

Display at Bottom:
Hours: 5
Minutes: 15
```

## Visual Indicators

### Legend
```
✓  = On time / Complete
⚠️  = Undertime detected
❌ = Absent / No record
🕐 = Time recorded
```

### Color Coding (in actual DTR)
```
┌─────────────────────────────────────┐
│ No Undertime    │ [Empty cells]     │ ← White/Empty
│ Has Undertime   │ [Numbers shown]   │ ← Numbers displayed
│ No Record       │ [All empty]       │ ← Completely empty row
└─────────────────────────────────────┘
```

## Print Preview

### What You'll See on Screen
```
┌────────────────────────────────────────────────────────────────┐
│  [Print DTR Button]                                            │
│                                                                │
│  ┌──────────────────────────────────────────────────────────┐ │
│  │ DTR Summary (Not Printed)                                │ │
│  │ Student ID: 2024-0001                                    │ │
│  │ Total Records: 20 days                                   │ │
│  │ Office: IT Department                                    │ │
│  └──────────────────────────────────────────────────────────┘ │
│                                                                │
│  ┌─────────────────────┐  ┌─────────────────────┐            │
│  │  DTR Form (Left)    │  │  DTR Form (Right)   │            │
│  │  [Original]         │  │  [Duplicate]        │            │
│  │                     │  │                     │            │
│  │  [Attendance Table] │  │  [Attendance Table] │            │
│  │                     │  │                     │            │
│  │  [Signatures]       │  │  [Signatures]       │            │
│  └─────────────────────┘  └─────────────────────┘            │
└────────────────────────────────────────────────────────────────┘
```

### What Gets Printed
```
┌─────────────────────┐  ┌─────────────────────┐
│  DTR Form (Left)    │  │  DTR Form (Right)   │
│  [Original]         │  │  [Duplicate]        │
│                     │  │                     │
│  [Attendance Table] │  │  [Attendance Table] │
│                     │  │                     │
│  [Signatures]       │  │  [Signatures]       │
└─────────────────────┘  └─────────────────────┘

Note: Print button and summary box are hidden
```

## Real-World Example

### Student: Maria Santos
### Month: November 2025
### Office: Human Resources Department

```
┌─────┬──────────┬──────────┬──────────┬──────────┬──────────┬──────────┐
│ Day │   A.M.   │   A.M.   │   P.M.   │   P.M.   │ Undertime│ Undertime│
│     │ Arrival  │Departure │ Arrival  │Departure │  Hours   │ Minutes  │
├─────┼──────────┼──────────┼──────────┼──────────┼──────────┼──────────┤
│  1  │  7:55    │  12:00   │  1:00    │  5:00    │          │          │
│  2  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│  3  │  8:05    │  12:00   │  1:00    │  5:00    │          │          │
│  4  │  8:00    │  12:00   │  1:00    │  4:30    │    0     │    30    │ ← Doctor's appointment
│  5  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│  6  │          │          │          │          │          │          │ ← Saturday
│  7  │          │          │          │          │          │          │ ← Sunday
│  8  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│  9  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 10  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 11  │  8:00    │  12:00   │  1:00    │  4:00    │    1     │    0     │ ← Emergency leave
│ 12  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 13  │          │          │          │          │          │          │ ← Saturday
│ 14  │          │          │          │          │          │          │ ← Sunday
│ 15  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 16  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 17  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 18  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 19  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 20  │          │          │          │          │          │          │ ← Saturday
│ 21  │          │          │          │          │          │          │ ← Sunday
│ 22  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 23  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 24  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 25  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 26  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 27  │          │          │          │          │          │          │ ← Saturday
│ 28  │          │          │          │          │          │          │ ← Sunday
│ 29  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 30  │  8:00    │  12:00   │  1:00    │  5:00    │          │          │
│ 31  │          │          │          │          │          │          │ ← No record
├─────┼──────────┴──────────┴──────────┴──────────┼──────────┼──────────┤
│     │              Total Undertime              │    1     │    30    │
└─────┴───────────────────────────────────────────┴──────────┴──────────┘

Summary:
- Total Working Days: 20 days
- Days with Perfect Attendance: 18 days
- Days with Undertime: 2 days
- Total Undertime: 1 hour 30 minutes
- Attendance Rate: 100% (all working days present)
```

## Key Takeaways

1. **Undertime Only Counts PM Time-Out**
   - Only PM departure time is checked
   - Must be before 5:00 PM to count as undertime

2. **Empty Cells = No Undertime**
   - If cells are empty, student left at or after 5:00 PM
   - Or no PM time-out was recorded

3. **Total at Bottom**
   - Sum of all undertime hours and minutes
   - Minutes automatically convert to hours (60 min = 1 hour)

4. **Professional Format**
   - Matches Civil Service Form No. 48
   - Ready for official submission
   - Two copies (original and duplicate)

---

**This visual example demonstrates the actual DTR output with real-world scenarios.**
