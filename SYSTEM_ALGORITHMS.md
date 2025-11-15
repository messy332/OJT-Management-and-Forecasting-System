# OJT Management System - Core Algorithms Documentation

## Overview
This document outlines the mathematical algorithms and computational logic implemented in the OJT (On-the-Job Training) Management System. These algorithms automate calculations, status determinations, and performance tracking.

---

## 1. DAILY TIME RECORD (DTR) ALGORITHMS

### 1.1 Total Hours Calculation Algorithm
**Purpose:** Calculate total working hours per day from AM and PM sessions

**Formula:**
```
Total Hours = (AM Hours + PM Hours) / 60

Where:
AM Hours (minutes) = AM Time Out - AM Time In
PM Hours (minutes) = PM Time Out - PM Time In
```

**Implementation Location:** `app/Models/DailyTimeRecord.php` - `calculateTotalHours()`

**Pseudocode:**
```
FUNCTION calculateTotalHours():
    totalMinutes = 0
    
    IF am_time_in AND am_time_out EXIST THEN
        amMinutes = DIFFERENCE(am_time_out, am_time_in) in minutes
        totalMinutes = totalMinutes + amMinutes
    END IF
    
    IF pm_time_in AND pm_time_out EXIST THEN
        pmMinutes = DIFFERENCE(pm_time_out, pm_time_in) in minutes
        totalMinutes = totalMinutes + pmMinutes
    END IF
    
    RETURN ROUND(totalMinutes / 60, 2)
END FUNCTION
```

**Example:**
- AM: 8:00 AM - 12:00 PM = 240 minutes (4 hours)
- PM: 1:00 PM - 5:00 PM = 240 minutes (4 hours)
- Total = (240 + 240) / 60 = 8.00 hours

---

### 1.2 Attendance Status Determination Algorithm
**Purpose:** Automatically determine if student is Present, Late, or Absent

**Formula:**
```
AM Status = {
    Absent,  if am_time_in is NULL
    Late,    if am_time_in > 8:30 AM
    Present, if am_time_in ≤ 8:30 AM
}

PM Status = {
    Absent,  if pm_time_in is NULL
    Late,    if pm_time_in > 1:30 PM
    Present, if pm_time_in ≤ 1:30 PM
}

Daily Status = {
    Absent,  if AM Status = Absent AND PM Status = Absent
    Late,    if AM Status = Late OR PM Status = Late
    Present, if AM Status = Present OR PM Status = Present
}
```

**Implementation Location:** `app/Models/DailyTimeRecord.php` - `getAmStatusAttribute()`, `getPmStatusAttribute()`, `getDailyStatusAttribute()`

**Pseudocode:**
```
FUNCTION getAmStatus():
    IF am_time_in is NULL THEN
        RETURN "Absent"
    END IF
    
    lateThreshold = date + "08:30:00"
    
    IF am_time_in > lateThreshold THEN
        RETURN "Late"
    ELSE
        RETURN "Present"
    END IF
END FUNCTION

FUNCTION getDailyStatus():
    amStatus = getAmStatus()
    pmStatus = getPmStatus()
    
    IF amStatus = "Absent" AND pmStatus = "Absent" THEN
        RETURN "Absent"
    END IF
    
    IF amStatus = "Late" OR pmStatus = "Late" THEN
        RETURN "Late"
    END IF
    
    IF amStatus = "Present" OR pmStatus = "Present" THEN
        RETURN "Present"
    END IF
    
    RETURN "Absent"
END FUNCTION
```

---

### 1.3 Attendance Summary Algorithm
**Purpose:** Calculate attendance statistics for a given period

**Formula:**
```
Attendance Rate (%) = ((Present Days + Late Days) / Total Days) × 100

Average Hours per Day = Total Hours / Total Days

Attendance Summary = {
    total_days: COUNT(records)
    present_days: COUNT(daily_status = "Present")
    late_days: COUNT(daily_status = "Late")
    absent_days: COUNT(daily_status = "Absent")
    total_hours: SUM(total_hours)
    average_hours: total_hours / total_days
    attendance_rate: ((present_days + late_days) / total_days) × 100
}
```

**Implementation Location:** `app/Models/DailyTimeRecord.php` - `getAttendanceSummary()`

**Pseudocode:**
```
FUNCTION getAttendanceSummary(studentId, startDate, endDate):
    records = GET_RECORDS(studentId, startDate, endDate)
    
    totalDays = COUNT(records)
    presentDays = COUNT(records WHERE daily_status = "Present")
    lateDays = COUNT(records WHERE daily_status = "Late")
    absentDays = COUNT(records WHERE daily_status = "Absent")
    totalHours = SUM(records.total_hours)
    
    IF totalDays > 0 THEN
        averageHours = ROUND(totalHours / totalDays, 2)
        attendanceRate = ROUND(((presentDays + lateDays) / totalDays) × 100, 1)
    ELSE
        averageHours = 0
        attendanceRate = 0
    END IF
    
    RETURN {
        total_days: totalDays,
        present_days: presentDays,
        late_days: lateDays,
        absent_days: absentDays,
        total_hours: totalHours,
        average_hours: averageHours,
        attendance_rate: attendanceRate
    }
END FUNCTION
```

---

### 1.4 Undertime Calculation Algorithm
**Purpose:** Calculate hours not worked compared to required daily hours

**Formula:**
```
Daily Undertime = MAX(0, Required Hours - Actual Hours)

Where:
Required Hours = 8 hours per day (standard)
Actual Hours = Total Hours Worked

Undertime Hours = FLOOR(Daily Undertime)
Undertime Minutes = ROUND((Daily Undertime - Undertime Hours) × 60)

Total Undertime = SUM(Daily Undertime for all days)
```

**Implementation Location:** `resources/views/students/dtr_print.blade.php`

**Pseudocode:**
```
FUNCTION calculateUndertime(record):
    requiredHours = 8
    actualHours = 0
    
    IF record.am_time_in AND record.am_time_out THEN
        amHours = DIFFERENCE(am_time_out, am_time_in) / 60
        actualHours = actualHours + amHours
    END IF
    
    IF record.pm_time_in AND record.pm_time_out THEN
        pmHours = DIFFERENCE(pm_time_out, pm_time_in) / 60
        actualHours = actualHours + pmHours
    END IF
    
    IF actualHours < requiredHours THEN
        undertimeDecimal = requiredHours - actualHours
        undertimeHours = FLOOR(undertimeDecimal)
        undertimeMinutes = ROUND((undertimeDecimal - undertimeHours) × 60)
    ELSE
        undertimeHours = 0
        undertimeMinutes = 0
    END IF
    
    RETURN {hours: undertimeHours, minutes: undertimeMinutes}
END FUNCTION
```

**Example:**
- Required: 8 hours
- Worked: 6.5 hours (AM: 4h, PM: 2.5h)
- Undertime: 8 - 6.5 = 1.5 hours = 1h 30m

---

## 2. OJT PROGRESS ALGORITHMS

### 2.1 OJT Progress Percentage Algorithm
**Purpose:** Calculate completion percentage of required OJT hours

**Formula:**
```
Progress (%) = (Hours Rendered / Required OJT Hours) × 100

Where:
Hours Rendered = Total accumulated working hours
Required OJT Hours = Total hours needed (typically 480-500 hours)
```

**Implementation Location:** `resources/views/ojt/dashboard.blade.php`

**Pseudocode:**
```
FUNCTION calculateProgress(ojt):
    IF ojt.required_ojt_hours > 0 THEN
        progress = (ojt.hours_rendered / ojt.required_ojt_hours) × 100
        RETURN ROUND(progress, 0)
    ELSE
        RETURN 0
    END IF
END FUNCTION
```

**Example:**
- Hours Rendered: 240 hours
- Required Hours: 480 hours
- Progress: (240 / 480) × 100 = 50%

---

### 2.2 OJT Status Determination Algorithm
**Purpose:** Automatically determine OJT status based on dates and hours

**Formula:**
```
OJT Status = {
    "Pending",    if today < start_date OR start_date is NULL
    "Completed",  if hours_rendered ≥ required_hours AND required_hours > 0
    "Completed",  if today > end_date AND hours_rendered ≥ required_hours
    "Ongoing",    if start_date ≤ today ≤ end_date AND hours_rendered < required_hours
    "Ongoing",    if today > end_date AND hours_rendered < required_hours
}
```

**Implementation Location:** `app/Models/OjtInfomation.php` - `getAutoOjtStatusAttribute()`

**Pseudocode:**
```
FUNCTION getAutoOjtStatus(ojt):
    today = CURRENT_DATE()
    startDate = ojt.ojt_start_date
    endDate = ojt.ojt_end_date
    requiredHours = ojt.required_ojt_hours
    renderedHours = ojt.hours_rendered
    
    IF startDate is NULL THEN
        RETURN "Pending"
    END IF
    
    IF today < startDate THEN
        RETURN "Pending"
    END IF
    
    IF endDate is NOT NULL AND today > endDate THEN
        IF renderedHours ≥ requiredHours AND requiredHours > 0 THEN
            RETURN "Completed"
        ELSE
            RETURN "Ongoing"
        END IF
    END IF
    
    IF requiredHours > 0 AND renderedHours ≥ requiredHours THEN
        RETURN "Completed"
    END IF
    
    RETURN "Ongoing"
END FUNCTION
```

---

### 2.3 Days Remaining Calculation Algorithm
**Purpose:** Calculate remaining days until OJT completion

**Formula:**
```
Days Remaining = MAX(0, end_date - current_date)

Where:
end_date = OJT end date
current_date = today's date
```

**Implementation Location:** `resources/views/ojt/dashboard.blade.php`

**Pseudocode:**
```
FUNCTION calculateDaysRemaining(ojt):
    IF ojt.end_date EXISTS THEN
        daysRemaining = DIFFERENCE(ojt.end_date, CURRENT_DATE()) in days
        RETURN MAX(0, daysRemaining)
    ELSE
        defaultEndDate = CURRENT_DATE() + 90 days
        daysRemaining = DIFFERENCE(defaultEndDate, CURRENT_DATE()) in days
        RETURN MAX(0, daysRemaining)
    END IF
END FUNCTION
```

---

## 3. TASK MANAGEMENT ALGORITHMS

### 3.1 Task Completion Rate Algorithm
**Purpose:** Calculate percentage of completed tasks

**Formula:**
```
Task Completion Rate (%) = (Completed Tasks / Total Tasks) × 100

Task Statistics = {
    total: COUNT(all tasks)
    completed: COUNT(status = "Completed")
    in_progress: COUNT(status = "In Progress")
    assigned: COUNT(status = "Assigned")
    submitted: COUNT(status = "Submitted")
}
```

**Implementation Location:** `resources/views/ojt/dashboard.blade.php`

**Pseudocode:**
```
FUNCTION getTaskStats(studentId):
    tasks = GET_TASKS(studentId)
    
    total = COUNT(tasks)
    completed = COUNT(tasks WHERE status = "Completed")
    inProgress = COUNT(tasks WHERE status = "In Progress")
    assigned = COUNT(tasks WHERE status = "Assigned")
    submitted = COUNT(tasks WHERE status = "Submitted")
    
    IF total > 0 THEN
        completionRate = (completed / total) × 100
    ELSE
        completionRate = 0
    END IF
    
    RETURN {
        total: total,
        completed: completed,
        in_progress: inProgress,
        assigned: assigned,
        submitted: submitted,
        completion_rate: completionRate
    }
END FUNCTION
```

---

### 3.2 Task Overdue Detection Algorithm
**Purpose:** Automatically detect and flag overdue tasks

**Formula:**
```
Is Overdue = {
    TRUE,  if deadline < current_date AND status ∉ {"Completed", "Submitted"}
    FALSE, otherwise
}

Days Until Deadline = deadline - current_date
```

**Implementation Location:** `app/Models/Task.php` - `getIsOverdueAttribute()`, `getDaysUntilDeadlineAttribute()`

**Pseudocode:**
```
FUNCTION isOverdue(task):
    IF task.deadline < CURRENT_DATE() AND 
       task.status NOT IN ["Completed", "Submitted"] THEN
        RETURN TRUE
    ELSE
        RETURN FALSE
    END IF
END FUNCTION

FUNCTION getDaysUntilDeadline(task):
    RETURN DIFFERENCE(task.deadline, CURRENT_DATE()) in days
END FUNCTION
```

---

## 4. WEEKLY HOURS AGGREGATION ALGORITHM

### 4.1 Weekly Hours Calculation
**Purpose:** Calculate total hours worked per week for trend analysis

**Formula:**
```
Weekly Hours = SUM(total_hours WHERE date BETWEEN week_start AND week_end)

Where:
week_start = start of week (Monday)
week_end = end of week (Sunday)
```

**Implementation Location:** `resources/views/ojt/dashboard.blade.php`

**Pseudocode:**
```
FUNCTION getWeeklyHours(studentId, numberOfWeeks):
    weeklyHours = []
    
    FOR i = numberOfWeeks - 1 DOWN TO 0 DO
        weekStart = CURRENT_DATE() - (i weeks) at START_OF_WEEK
        weekEnd = CURRENT_DATE() - (i weeks) at END_OF_WEEK
        
        hours = SUM(
            DailyTimeRecord.total_hours 
            WHERE student_id = studentId 
            AND date BETWEEN weekStart AND weekEnd
        )
        
        weeklyHours.APPEND(ROUND(hours, 1))
    END FOR
    
    RETURN weeklyHours
END FUNCTION
```

**Example:**
- Week 1: 40 hours
- Week 2: 38 hours
- Week 3: 42 hours
- Week 4: 40 hours

---

## 5. SYSTEM PERFORMANCE METRICS

### 5.1 Overall System Statistics
**Purpose:** Calculate system-wide metrics for admin dashboard

**Formula:**
```
System Metrics = {
    total_users: COUNT(users)
    total_students: COUNT(personal_information)
    active_ojts: COUNT(ojt_infomation WHERE ojt_status = "Ongoing")
    completion_rate: (completed_ojts / total_ojts) × 100
    average_attendance_rate: AVG(attendance_rate for all students)
}
```

**Implementation Location:** `app/Http/Controllers/AdminController.php` - `dashboard()`

---

## ALGORITHM COMPLEXITY ANALYSIS

| Algorithm | Time Complexity | Space Complexity |
|-----------|----------------|------------------|
| Total Hours Calculation | O(1) | O(1) |
| Attendance Status | O(1) | O(1) |
| Attendance Summary | O(n) | O(1) |
| Undertime Calculation | O(n) | O(n) |
| Progress Percentage | O(1) | O(1) |
| OJT Status Determination | O(1) | O(1) |
| Task Statistics | O(n) | O(1) |
| Weekly Hours | O(n×w) | O(w) |

Where:
- n = number of records
- w = number of weeks

---

## VALIDATION RULES

### Time Validation
```
1. am_time_out > am_time_in
2. pm_time_out > pm_time_in
3. pm_time_in > am_time_out (with lunch break consideration)
4. total_hours ≤ 24 hours per day
```

### Status Validation
```
1. Status transitions must follow: Pending → Ongoing → Completed
2. Cannot mark as Completed if hours_rendered < required_hours
3. Late threshold: AM = 8:30 AM, PM = 1:30 PM
```

---

## CONCLUSION

These algorithms form the computational backbone of the OJT Management System, providing:
- **Automated calculations** for time tracking and progress monitoring
- **Real-time status updates** based on predefined business rules
- **Data-driven insights** for performance evaluation
- **Consistent logic** across all system modules

All algorithms are implemented with efficiency, accuracy, and maintainability in mind, ensuring reliable operation for managing OJT student records and performance tracking.
