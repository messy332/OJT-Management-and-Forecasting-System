# Requirements Document

## Introduction

This document specifies the requirements for the Admin Attendance Report Generation feature. The feature enables administrators to generate comprehensive attendance reports for OJT students with flexible filtering options (by month, year, or week) and detailed session-based attendance data. The reports will provide morning and afternoon session details including time in/out, missed attendance, late arrivals, and absences, with weekly summaries for easy review and printing.

## Glossary

- **Admin System**: The web-based administrative interface for managing OJT student attendance
- **Attendance Report**: A formatted document displaying student attendance data for a specified time period
- **Morning Session**: The first half of a workday, typically tracked with AM time in/out
- **Afternoon Session**: The second half of a workday, typically tracked with PM time in/out
- **Missed Attendance**: An occurrence where a student failed to record time in or time out
- **Late Status**: A designation indicating a student arrived after the expected time
- **Absent Status**: A designation indicating a student did not attend on a scheduled day
- **Weekly Summary**: An aggregated view of attendance data grouped by calendar week
- **Report Filter**: A user-selectable criterion to narrow the scope of attendance data
- **Print View**: A formatted display optimized for physical or PDF printing

## Requirements

### Requirement 1

**User Story:** As an admin, I want to access an attendance report generation interface from the main attendance page, so that I can create customized attendance reports for students.

#### Acceptance Criteria

1. WHEN THE Admin System displays the attendance page, THE Admin System SHALL render a visible "Generate Report" button or icon
2. WHEN the admin clicks the "Generate Report" button, THE Admin System SHALL display a report configuration modal or panel
3. THE Admin System SHALL maintain the current attendance page state while the report configuration interface is open

### Requirement 2

**User Story:** As an admin, I want to filter attendance reports by month, year, or week, so that I can generate reports for specific time periods relevant to my needs.

#### Acceptance Criteria

1. WHEN the report configuration interface is displayed, THE Admin System SHALL provide a filter type selector with options for "Month", "Year", and "Week"
2. WHERE the filter type is "Month", THE Admin System SHALL display a month selector and year selector
3. WHERE the filter type is "Year", THE Admin System SHALL display only a year selector
4. WHERE the filter type is "Week", THE Admin System SHALL display a week number selector and year selector
5. THE Admin System SHALL validate that the selected time period contains at least one attendance record before generating the report

### Requirement 3

**User Story:** As an admin, I want to select which students to include in the report, so that I can generate reports for individual students, specific groups, or all students.

#### Acceptance Criteria

1. WHEN the report configuration interface is displayed, THE Admin System SHALL provide a student selection interface
2. THE Admin System SHALL offer options to select "All Students", "By Office", or "Individual Students"
3. WHERE the selection is "By Office", THE Admin System SHALL display a list of available offices for selection
4. WHERE the selection is "Individual Students", THE Admin System SHALL display a searchable list of students with checkboxes
5. THE Admin System SHALL allow selection of multiple students when "Individual Students" option is chosen

### Requirement 4

**User Story:** As an admin, I want the report to display morning session attendance details, so that I can review the first half of each student's workday.

#### Acceptance Criteria

1. WHEN the report is generated, THE Admin System SHALL display a "Morning Session" section for each attendance record
2. THE Admin System SHALL display the morning time in value with format "HH:MM AM/PM" when available
3. THE Admin System SHALL display the morning time out value with format "HH:MM AM/PM" when available
4. WHERE morning time in is not recorded, THE Admin System SHALL display "Missed Time In" indicator
5. WHERE morning time out is not recorded, THE Admin System SHALL display "Missed Time Out" indicator
6. WHERE the student arrived late in the morning, THE Admin System SHALL display a "Late" indicator
7. WHERE the student was absent, THE Admin System SHALL display "Absent" status for the morning session

### Requirement 5

**User Story:** As an admin, I want the report to display afternoon session attendance details, so that I can review the second half of each student's workday.

#### Acceptance Criteria

1. WHEN the report is generated, THE Admin System SHALL display an "Afternoon Session" section for each attendance record
2. THE Admin System SHALL display the afternoon time in value with format "HH:MM AM/PM" when available
3. THE Admin System SHALL display the afternoon time out value with format "HH:MM AM/PM" when available
4. WHERE afternoon time in is not recorded, THE Admin System SHALL display "Missed Time In" indicator
5. WHERE afternoon time out is not recorded, THE Admin System SHALL display "Missed Time Out" indicator
6. WHERE the student arrived late in the afternoon, THE Admin System SHALL display a "Late" indicator
7. WHERE the student was absent, THE Admin System SHALL display "Absent" status for the afternoon session

### Requirement 6

**User Story:** As an admin, I want the report to include weekly attendance summaries, so that I can quickly assess each student's attendance patterns over time.

#### Acceptance Criteria

1. WHEN the report spans multiple weeks, THE Admin System SHALL group attendance records by calendar week
2. THE Admin System SHALL display the week number and date range for each weekly summary
3. THE Admin System SHALL calculate and display the count of present days per week
4. THE Admin System SHALL calculate and display the count of late days per week
5. THE Admin System SHALL calculate and display the count of absent days per week
6. THE Admin System SHALL calculate and display the count of missed time in occurrences per week
7. THE Admin System SHALL calculate and display the count of missed time out occurrences per week
8. THE Admin System SHALL calculate and display the total hours worked per week

### Requirement 7

**User Story:** As an admin, I want to view the generated report in a print-friendly format, so that I can easily print or save the report as a PDF.

#### Acceptance Criteria

1. WHEN the report is generated, THE Admin System SHALL display the report in a new browser window or tab
2. THE Admin System SHALL format the report with print-optimized styling including appropriate margins and page breaks
3. THE Admin System SHALL include a "Print" button that triggers the browser print dialog
4. THE Admin System SHALL hide navigation elements and non-essential UI components in print view
5. THE Admin System SHALL ensure all attendance data is visible and readable when printed on standard letter or A4 paper

### Requirement 8

**User Story:** As an admin, I want the report to display student identification information, so that I can clearly identify which student each report section belongs to.

#### Acceptance Criteria

1. WHEN the report is generated, THE Admin System SHALL display the student's full name for each student included
2. THE Admin System SHALL display the student's identification number for each student included
3. THE Admin System SHALL display the student's assigned office for each student included
4. WHERE the report includes multiple students, THE Admin System SHALL clearly separate each student's data with visual dividers or page breaks

### Requirement 9

**User Story:** As an admin, I want the report to include summary statistics, so that I can quickly understand overall attendance performance.

#### Acceptance Criteria

1. WHEN the report is generated, THE Admin System SHALL calculate and display the total number of attendance records
2. THE Admin System SHALL calculate and display the total number of present days
3. THE Admin System SHALL calculate and display the total number of late days
4. THE Admin System SHALL calculate and display the total number of absent days
5. THE Admin System SHALL calculate and display the overall attendance rate as a percentage
6. THE Admin System SHALL calculate and display the total hours worked across all included records

### Requirement 10

**User Story:** As an admin, I want to export the report data, so that I can use the data in other applications or share it with stakeholders.

#### Acceptance Criteria

1. WHEN the report is displayed, THE Admin System SHALL provide an "Export to Excel" button
2. WHEN the admin clicks "Export to Excel", THE Admin System SHALL generate an Excel file containing all report data
3. THE Admin System SHALL format the Excel export with appropriate column headers and data types
4. THE Admin System SHALL include all morning session data in the Excel export
5. THE Admin System SHALL include all afternoon session data in the Excel export
6. THE Admin System SHALL include weekly summaries in the Excel export
7. THE Admin System SHALL prompt the user to download the generated Excel file
