# Requirements Document

## Introduction

This feature replaces the Python desktop QR attendance scanner (tkinter + OpenCV + MySQL) with a web-based scanner embedded directly in the Laravel application. Supervisors use their device camera in the browser to scan student QR codes and record AM/PM time-in and time-out entries into the Supabase PostgreSQL `daily_time_records` table. The scanner enforces session windows, office assignment validation, and duplicate-entry prevention — preserving all business logic from the original Python app.

## Glossary

- **Scanner**: The web-based QR attendance scanner page within the Laravel application
- **Supervisor**: An authenticated Laravel user with the `supervisor` or `super_admin` role who operates the Scanner
- **Student**: An OJT student whose attendance is being recorded
- **QR_Code**: A QR code that encodes a student identifier, either as a plain string (e.g., `CSU-XXXX`) or as a JSON object containing a `student_id`, `id`, or `studentId` field
- **AM_Session**: The morning attendance window from 07:00 to 13:00 Philippine Standard Time
- **PM_Session**: The afternoon attendance window from 13:00 to 19:00 Philippine Standard Time
- **DTR**: The `daily_time_records` table in Supabase PostgreSQL, which stores `am_time_in`, `am_time_out`, `pm_time_in`, and `pm_time_out` per student per date
- **Office_Assignment**: The `assigned_office` value from the `ojt_infomation` table, which must match the Supervisor's office
- **html5-qrcode**: The browser-based JavaScript library used to access the device camera and decode QR codes
- **PST**: Philippine Standard Time (Asia/Manila, UTC+8)

---

## Requirements

### Requirement 1: Access Control

**User Story:** As a system administrator, I want the scanner page restricted to authorized roles, so that only supervisors and admins can record attendance.

#### Acceptance Criteria

1. WHEN an unauthenticated user requests the scanner page, THE Scanner SHALL redirect the user to the login page.
2. WHEN an authenticated user without the `supervisor` or `super_admin` role requests the scanner page, THE Scanner SHALL return a 403 Forbidden response.
3. WHILE a Supervisor is authenticated, THE Scanner SHALL render the scanner page without requiring re-authentication.

---

### Requirement 2: Camera and QR Code Scanning

**User Story:** As a supervisor, I want to use my device camera to scan student QR codes, so that I can identify students without manual data entry.

#### Acceptance Criteria

1. WHEN the scanner page loads, THE Scanner SHALL initialize the html5-qrcode library and request camera permission from the browser.
2. WHEN camera permission is granted, THE Scanner SHALL display a live camera viewfinder in the left panel with a centered scan-box overlay.
3. IF camera permission is denied, THEN THE Scanner SHALL display an error message instructing the Supervisor to allow camera access.
4. WHEN a QR_Code is detected in the camera feed, THE Scanner SHALL decode the QR_Code and extract the student identifier.
5. WHEN the extracted QR_Code value begins with `CSU-` or contains only alphanumeric characters and hyphens, THE Scanner SHALL treat the raw value as the student identifier.
6. WHEN the extracted QR_Code value is a valid JSON object, THE Scanner SHALL extract the student identifier from the `student_id`, `id`, or `studentId` field, in that priority order.
7. IF the QR_Code cannot be decoded into a valid student identifier, THEN THE Scanner SHALL display an "Invalid QR code" status message and leave the action buttons disabled.
8. WHEN the same QR_Code is detected within 2 seconds of the previous detection, THE Scanner SHALL ignore the duplicate detection.

---

### Requirement 3: Student Validation

**User Story:** As a supervisor, I want the scanner to validate that the scanned student belongs to my office, so that students cannot record attendance at the wrong location.

#### Acceptance Criteria

1. WHEN a valid student identifier is extracted from a QR_Code, THE Scanner SHALL query the database for the student's profile including `fname`, `lname`, `course`, `year_level`, and `assigned_office` from the `personal_information`, `school_information`, and `ojt_infomation` tables.
2. IF the student identifier does not exist in the `personal_information` table, THEN THE Scanner SHALL display a "Student not found" error message and leave the action buttons disabled.
3. WHEN the student's `assigned_office` does not match the authenticated Supervisor's office (case-insensitive), THE Scanner SHALL display an office mismatch error showing the student's assigned office and leave the action buttons disabled.
4. WHEN the student's `assigned_office` matches the Supervisor's office, THE Scanner SHALL display the student's name in the right panel and proceed to load today's attendance.

---

### Requirement 4: Attendance Display

**User Story:** As a supervisor, I want to see the student's attendance for today at a glance, so that I know which time entries are still missing.

#### Acceptance Criteria

1. WHEN a student is successfully validated, THE Scanner SHALL fetch the student's DTR record for the current PST date from the `daily_time_records` table.
2. WHEN a DTR record exists for today, THE Scanner SHALL display `am_time_in`, `am_time_out`, `pm_time_in`, and `pm_time_out` values in the right panel, formatted as `HH:MM AM/PM`.
3. WHEN a field in the DTR record is null, THE Scanner SHALL display `—` for that field.
4. WHEN no DTR record exists for today, THE Scanner SHALL display `—` for all four time fields.
5. THE Scanner SHALL display the attendance in a "Today Attendance" card with two sub-sections: Morning (AM) showing In and Out, and Afternoon (PM) showing In and Out.

---

### Requirement 5: Session Window Enforcement

**User Story:** As a supervisor, I want the scanner to enforce AM and PM session windows, so that time entries are only recorded during valid working hours.

#### Acceptance Criteria

1. WHEN the current PST time is between 07:00 (inclusive) and 13:00 (exclusive), THE Scanner SHALL treat the active session as AM_Session.
2. WHEN the current PST time is between 13:00 (inclusive) and 19:00 (exclusive), THE Scanner SHALL treat the active session as PM_Session.
3. WHEN the current PST time is outside both AM_Session and PM_Session windows, THE Scanner SHALL disable the Time In and Time Out buttons and display an "Outside working hours (7AM–1PM, 1PM–7PM)" message.

---

### Requirement 6: Time In Recording

**User Story:** As a supervisor, I want to record a student's time in for the current session, so that their arrival is logged in the system.

#### Acceptance Criteria

1. WHEN a student is validated and the active session is AM_Session and `am_time_in` is null, THE Scanner SHALL enable the Time In button.
2. WHEN a student is validated and the active session is PM_Session and `pm_time_in` is null, THE Scanner SHALL enable the Time In button.
3. WHEN the Supervisor clicks the Time In button during AM_Session, THE Scanner SHALL record the current PST timestamp into `am_time_in` in the DTR record for the student and today's date.
4. WHEN the Supervisor clicks the Time In button during PM_Session, THE Scanner SHALL record the current PST timestamp into `pm_time_in` in the DTR record for the student and today's date.
5. WHEN no DTR record exists for the student and today's date, THE Scanner SHALL insert a new DTR record with the appropriate time-in field and the student's `ojt_id`.
6. WHEN a DTR record already exists for the student and today's date, THE Scanner SHALL update the appropriate time-in field.
7. WHEN `am_time_in` is already recorded for the current AM_Session, THE Scanner SHALL disable the Time In button and display "AM session time-in already recorded".
8. WHEN `pm_time_in` is already recorded for the current PM_Session, THE Scanner SHALL disable the Time In button and display "PM session time-in already recorded".
9. WHEN the Time In is successfully recorded, THE Scanner SHALL refresh the attendance display and update the status message to confirm the recorded time.

---

### Requirement 7: Time Out Recording

**User Story:** As a supervisor, I want to record a student's time out for the current session, so that their departure is logged in the system.

#### Acceptance Criteria

1. WHEN a student is validated and the active session is AM_Session and `am_time_in` is recorded and `am_time_out` is null, THE Scanner SHALL enable the Time Out button.
2. WHEN a student is validated and the active session is PM_Session and `pm_time_in` is recorded and `pm_time_out` is null, THE Scanner SHALL enable the Time Out button.
3. WHEN the Supervisor clicks the Time Out button during AM_Session, THE Scanner SHALL record the current PST timestamp into `am_time_out` in the DTR record.
4. WHEN the Supervisor clicks the Time Out button during PM_Session, THE Scanner SHALL record the current PST timestamp into `pm_time_out` in the DTR record.
5. IF the Supervisor clicks the Time Out button and no time-in exists for the current session, THEN THE Scanner SHALL display an error message "No time-in recorded for this session" and abort the operation.
6. WHEN `am_time_out` is already recorded for the current AM_Session, THE Scanner SHALL disable the Time Out button and display "AM session complete".
7. WHEN `pm_time_out` is already recorded for the current PM_Session, THE Scanner SHALL disable the Time Out button and display "PM session complete".
8. WHEN the Time Out is successfully recorded, THE Scanner SHALL refresh the attendance display and update the status message to confirm the recorded time.

---

### Requirement 8: QR Code Parsing

**User Story:** As a developer, I want the QR code parser to handle both plain-text and JSON-encoded student IDs, so that all existing student QR codes remain compatible.

#### Acceptance Criteria

1. THE QR_Parser SHALL accept a raw QR string and return a student identifier string or a parse error.
2. WHEN the raw QR string begins with `CSU-`, THE QR_Parser SHALL return the trimmed raw string as the student identifier.
3. WHEN the raw QR string contains only alphanumeric characters, hyphens, and underscores, THE QR_Parser SHALL return the trimmed raw string as the student identifier.
4. WHEN the raw QR string is a valid JSON object containing a `student_id` key, THE QR_Parser SHALL return the value of `student_id` as the student identifier.
5. WHEN the raw QR string is a valid JSON object without `student_id` but containing an `id` key, THE QR_Parser SHALL return the value of `id` as the student identifier.
6. WHEN the raw QR string is a valid JSON object without `student_id` or `id` but containing a `studentId` key, THE QR_Parser SHALL return the value of `studentId` as the student identifier.
7. IF the raw QR string is a JSON object with none of the expected keys, THEN THE QR_Parser SHALL return a parse error.
8. THE QR_Parser SHALL produce a student identifier such that parsing a QR string and re-encoding the identifier back to a QR string and parsing again yields the same identifier (round-trip property).

---

### Requirement 9: API Endpoints

**User Story:** As a developer, I want well-defined API endpoints for the scanner frontend, so that the JavaScript client can communicate with the Laravel backend reliably.

#### Acceptance Criteria

1. THE Scanner SHALL expose a `POST /scanner/validate` endpoint that accepts a `student_id` and returns the student profile and today's DTR record, or an error response.
2. THE Scanner SHALL expose a `POST /scanner/time-in` endpoint that accepts a `student_id` and records the time-in for the current session, returning the updated DTR record or an error.
3. THE Scanner SHALL expose a `POST /scanner/time-out` endpoint that accepts a `student_id` and records the time-out for the current session, returning the updated DTR record or an error.
4. WHEN a request to any scanner endpoint is made by an unauthenticated user, THE Scanner SHALL return a 401 Unauthorized response.
5. WHEN a request to any scanner endpoint is made by a user without the `supervisor` or `super_admin` role, THE Scanner SHALL return a 403 Forbidden response.
6. WHEN a database error occurs during any scanner endpoint operation, THE Scanner SHALL return a 500 response with a descriptive error message and log the error.
7. THE Scanner SHALL protect all `POST` endpoints with Laravel's CSRF protection.
