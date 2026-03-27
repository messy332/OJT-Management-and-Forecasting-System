# Implementation Plan: Web Scanner Integration

## Overview

Replace the Python desktop QR scanner with a browser-based attendance scanner in Laravel. Implementation proceeds in layers: controller + routes first, then the Blade view, then the JS client, finishing with wiring and error handling.

## Tasks

- [ ] 1. Create ScannerController with private helpers
  - Create `app/Http/Controllers/ScannerController.php`
  - Implement `parseStudentId(string $raw): ?string` — plain-string and JSON key priority (`student_id` → `id` → `studentId`)
  - Implement `getCurrentSession(): ?string` — Carbon `Asia/Manila`, returns `'AM'`, `'PM'`, or `null`
  - Implement `getSupervisorOffice(User $user): ?string` — queries `offices` by `supervisor_id` or `supervisor_name`, falls back to `$user->name`
  - Implement `formatDtr(?DailyTimeRecord $dtr): array` — returns all four fields formatted as `HH:MM AM/PM` or `—`
  - Stub `index()`, `validate()`, `timeIn()`, `timeOut()` as empty methods returning `response()->json([])`
  - _Requirements: 8.1–8.7, 5.1–5.3, 3.1, 9.6_

  - [-] 1.1 Write property test for `parseStudentId`
    - **Property 1 (Req 8.8): Round-trip consistency** — parsing a plain ID string returns the same string; parsing a JSON-encoded ID returns the same ID regardless of which key is used
    - **Validates: Requirements 8.2, 8.3, 8.4, 8.5, 8.6, 8.8**


- [ ] 2. Register scanner routes in `routes/web.php`
  - Inside the existing `supervisor-or-admin` middleware group, add:
    - `GET /scanner` → `ScannerController@index` named `scanner.index`
    - `POST /scanner/validate` → `ScannerController@validate` named `scanner.validate`
    - `POST /scanner/time-in` → `ScannerController@timeIn` named `scanner.time-in`
    - `POST /scanner/time-out` → `ScannerController@timeOut` named `scanner.time-out`
  - Add `use App\Http\Controllers\ScannerController;` import
  - _Requirements: 1.1, 1.2, 9.1–9.5, 9.7_

- [ ] 3. Implement `validate()` endpoint
  - Validate `student_id` input; call `parseStudentId()` and return 400 if null
  - Query `personal_information`, `school_information`, `ojt_infomation` for the student; return 404 if not found
  - Resolve supervisor office via `getSupervisorOffice()`; compare case-insensitively against `assigned_office`; return 403 with office name on mismatch
  - Fetch today's DTR record (`daily_time_records` where `student_id` + PST date)
  - Return 200 JSON with `student`, `dtr` (via `formatDtr()`), and `session` (via `getCurrentSession()`)
  - Wrap DB calls in try/catch; log and return 500 on exception
  - _Requirements: 3.1–3.4, 4.1–4.5, 5.1–5.3, 9.1, 9.4–9.6_

- [ ] 4. Implement `timeIn()` endpoint
  - Validate and parse `student_id`; return 400 if invalid
  - Resolve supervisor office and validate student office match (same as `validate()`)
  - Call `getCurrentSession()`; return 400 with "Outside working hours" message if `null`
  - Load today's DTR; return 409 if the session's time-in field is already set
  - Use `firstOrNew` upsert pattern; set `ojt_id` only on new records; write `am_time_in` or `pm_time_in` with `Carbon::now('Asia/Manila')`; save
  - Return 200 JSON with `message` and updated `dtr` via `formatDtr()`
  - Wrap DB calls in try/catch; log and return 500 on exception
  - _Requirements: 6.1–6.9, 5.1–5.3, 9.2, 9.4–9.6_

- [ ] 5. Implement `timeOut()` endpoint
  - Validate and parse `student_id`; return 400 if invalid
  - Resolve supervisor office and validate student office match
  - Call `getCurrentSession()`; return 400 if `null`
  - Load today's DTR; return 400 with "No time-in recorded for this session" if the session's time-in field is null
  - Return 409 if the session's time-out field is already set
  - Write `am_time_out` or `pm_time_out` with `Carbon::now('Asia/Manila')`; save
  - Return 200 JSON with `message` and updated `dtr` via `formatDtr()`
  - Wrap DB calls in try/catch; log and return 500 on exception
  - _Requirements: 7.1–7.8, 5.1–5.3, 9.3–9.6_

- [ ] 6. Checkpoint — verify controller and routes
  - Ensure all tests pass, ask the user if questions arise.


- [ ] 7. Create `scanner.blade.php`
  - Create `resources/views/scanner.blade.php` extending the existing app layout
  - Two-column layout: left panel contains the `#qr-reader` div (html5-qrcode mount point) and a `#status-message` bar; right panel contains the "Today Attendance" card
  - Attendance card: student name/course/year placeholder elements (`#student-name`, `#student-course`), AM In/Out and PM In/Out display fields, Time In and Time Out buttons (both `disabled` by default)
  - Include html5-qrcode via CDN (`<script src="https://unpkg.com/html5-qrcode">`) and load `public/js/scanner.js`
  - Ensure `<meta name="csrf-token">` is present (already in base layout — verify and document)
  - _Requirements: 2.1–2.3, 4.5_

- [ ] 8. Create `public/js/scanner.js` — core scanning
  - Implement `parseQrCode(raw)` — mirrors PHP logic: plain alphanumeric/hyphen/underscore string returned as-is; JSON parsed with `student_id` → `id` → `studentId` priority; returns `{ ok, studentId }` or `{ ok: false, error }`
  - Initialize `Html5QrcodeScanner` on `DOMContentLoaded`; configure `fps: 10`, `qrbox: 250`
  - Implement 2-second debounce: track `lastScanTime`; skip decode callback if `Date.now() - lastScanTime < 2000`
  - On successful decode: call `parseQrCode`; if `ok: false`, show error in `#status-message` and return; otherwise call `POST /scanner/validate`
  - On camera permission denied: display "Please allow camera access" in `#status-message`
  - _Requirements: 2.1–2.8, 8.1–8.7_

  - [ ]* 8.1 Write property test for `parseQrCode`
    - **Property 1 (Req 8.8): Round-trip consistency** — for any valid plain-string ID, `parseQrCode(id).studentId === id`; for any JSON with a recognized key, result matches the key value
    - **Validates: Requirements 8.2, 8.3, 8.4, 8.5, 8.6, 8.8**

- [ ] 9. Implement `scanner.js` — UI update and button logic
  - Implement `renderStudent(data)` — populates `#student-name`, `#student-course`, AM/PM time fields from `data.student` and `data.dtr`
  - Implement `updateButtons(dtr, session)` — applies the enable/disable rules from the design's button table; disables both buttons when `session` is `null`
  - Implement `showStatus(msg)` — updates `#status-message` text
  - On successful `/scanner/validate` response: call `renderStudent`, `updateButtons`, `showStatus('Ready')`
  - On error response: show `error` field in `#status-message`, disable both buttons, clear student card
  - _Requirements: 3.2–3.4, 4.1–4.5, 5.3, 6.1–6.2, 6.7–6.8, 7.1–7.2, 7.6–7.7_

- [ ] 10. Implement `scanner.js` — Time In / Time Out button handlers
  - Attach click handler to Time In button: POST to `/scanner/time-in` with `student_id` and CSRF token header; on 200 call `renderStudent` with updated `dtr` and `showStatus(message)`; on error show `error` in status bar
  - Attach click handler to Time Out button: POST to `/scanner/time-out` with same pattern
  - Disable the clicked button immediately on click to prevent double-submit; re-enable on error
  - After a successful time-in or time-out, call `updateButtons` with the refreshed DTR and current session
  - _Requirements: 6.3–6.6, 6.9, 7.3–7.5, 7.8, 9.7_

- [ ] 11. Final checkpoint — end-to-end wiring
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP
- Each task references specific requirements for traceability
- Property tests validate universal correctness properties (round-trip parsing)
- PST time is always computed server-side; the JS layer never trusts the client clock
- The `supervisor-or-admin` middleware group already handles auth + role checks — no new middleware needed
