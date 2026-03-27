# Design Document: Web Scanner Integration

## Overview

This feature replaces the Python desktop QR attendance scanner (tkinter + OpenCV + MySQL) with a browser-based scanner embedded in the existing Laravel application. Supervisors navigate to `/scanner` in their browser, grant camera permission, and scan student QR codes to record AM/PM time-in and time-out entries into the Supabase PostgreSQL `daily_time_records` table.

The design preserves all business logic from the Python app — session window enforcement, office assignment validation, duplicate-entry prevention, and dual QR format support — while eliminating the need for a locally installed Python environment.

Key design decisions:
- **html5-qrcode** handles camera access and QR decoding entirely in the browser, removing the OpenCV dependency.
- All attendance writes go through Laravel controller endpoints, keeping business logic server-side and CSRF-protected.
- PST timezone is enforced server-side via Carbon with `Asia/Manila`, not the client clock, to prevent tampering.
- The supervisor's office is resolved by querying the `offices` table where `supervisor_id = auth()->id()` or `supervisor_name = auth()->user()->name`, matching the existing `manageOffice` pattern.

---

## Architecture

```mermaid
graph TD
    Browser["Browser (Supervisor)"]
    JS["scanner.js\n(html5-qrcode)"]
    Blade["scanner.blade.php"]
    SC["ScannerController"]
    MW["Middleware\n(auth + role)"]
    PI["personal_information"]
    SI["school_information"]
    OI["ojt_infomation"]
    DTR["daily_time_records"]
    OF["offices"]
    DB["Supabase PostgreSQL"]

    Browser -->|"GET /scanner"| MW
    MW -->|authorized| SC
    SC -->|renders| Blade
    Blade -->|loads| JS
    JS -->|"POST /scanner/validate\nPOST /scanner/time-in\nPOST /scanner/time-out"| SC
    SC --> DB
    DB --- PI
    DB --- SI
    DB --- OI
    DB --- DTR
    DB --- OF
```

**Request flow:**
1. Supervisor loads `GET /scanner` — Laravel renders the Blade view with CSRF token embedded.
2. `scanner.js` initializes html5-qrcode, requests camera permission, and starts the decode loop.
3. On QR detection, JS calls `POST /scanner/validate` with the parsed student ID.
4. The controller returns the student profile and today's DTR; JS updates the right panel.
5. Supervisor clicks Time In or Time Out; JS calls the respective endpoint.
6. Controller writes to `daily_time_records` and returns the updated DTR; JS refreshes the display.

---

## Components and Interfaces

### ScannerController

`App\Http\Controllers\ScannerController`

| Method | Route | Description |
|--------|-------|-------------|
| `index()` | `GET /scanner` | Renders the scanner Blade view |
| `validate(Request)` | `POST /scanner/validate` | Validates student ID, returns profile + today's DTR |
| `timeIn(Request)` | `POST /scanner/time-in` | Records time-in for current PST session |
| `timeOut(Request)` | `POST /scanner/time-out` | Records time-out for current PST session |

All POST methods return JSON. HTTP status codes: 200 OK, 400 Bad Request, 401 Unauthorized, 403 Forbidden, 404 Not Found, 500 Internal Server Error.

**Supervisor office resolution** (used in `validate`, `timeIn`, `timeOut`):
```php
$office = Office::where(function($q) use ($user) {
    $q->where('supervisor_id', $user->id)
      ->orWhere('supervisor_name', $user->name);
})->first();
$supervisorOffice = $office?->name ?? $user->name; // fallback for super_admin
```

### Route Registration

Routes are added inside the existing `supervisor-or-admin` middleware group in `routes/web.php`:

```php
Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
Route::post('/scanner/validate', [ScannerController::class, 'validate'])->name('scanner.validate');
Route::post('/scanner/time-in', [ScannerController::class, 'timeIn'])->name('scanner.time-in');
Route::post('/scanner/time-out', [ScannerController::class, 'timeOut'])->name('scanner.time-out');
```

### scanner.blade.php

Extends the existing app layout. Two-column layout:
- **Left panel** — html5-qrcode viewfinder with scan-box overlay, status message bar.
- **Right panel** — "Today Attendance" card showing student name, AM In/Out, PM In/Out, and Time In / Time Out action buttons.

Passes `csrf_token()` to JS via a `<meta name="csrf-token">` tag (already present in the base layout).

### scanner.js

Responsibilities:
1. Initialize `Html5QrcodeScanner` on page load.
2. Implement `parseQrCode(raw)` — pure function, returns `{ ok: true, studentId }` or `{ ok: false, error }`.
3. On successful decode, debounce (2-second cooldown), then call `/scanner/validate`.
4. Render student profile and DTR into the right panel.
5. Determine which buttons to enable based on session and DTR state returned by the server.
6. Handle Time In / Time Out button clicks by calling the respective endpoints and refreshing the display.

**QR parsing logic (JS):**
```js
function parseQrCode(raw) {
    const trimmed = raw.trim();
    // Plain identifier: starts with CSU- or is purely alphanumeric/hyphens/underscores
    if (/^[A-Za-z0-9_-]+$/.test(trimmed)) return { ok: true, studentId: trimmed };
    // JSON format
    try {
        const obj = JSON.parse(trimmed);
        const id = obj.student_id ?? obj.id ?? obj.studentId ?? null;
        if (id) return { ok: true, studentId: String(id).trim() };
        return { ok: false, error: 'Invalid QR: no recognized ID field' };
    } catch {
        return { ok: false, error: 'Invalid QR code' };
    }
}
```

---

## Data Models

### Tables Used (read)

**`personal_information`**
| Column | Type | Notes |
|--------|------|-------|
| `student_id` | varchar | Lookup key from QR |
| `fname` | varchar | Display name |
| `lname` | varchar | Display name |

**`school_information`**
| Column | Type | Notes |
|--------|------|-------|
| `student_id` | varchar | Join key |
| `course` | varchar | Displayed in profile |
| `year_level` | varchar | Displayed in profile |

**`ojt_infomation`**
| Column | Type | Notes |
|--------|------|-------|
| `ojt_id` | int | FK for DTR insert |
| `student_id` | varchar | Join key |
| `assigned_office` | varchar | Office validation |

**`offices`**
| Column | Type | Notes |
|--------|------|-------|
| `name` | varchar | Compared against `assigned_office` |
| `supervisor_id` | int | FK to `users.id` |
| `supervisor_name` | varchar | Fallback match |

### Table Used (read/write)

**`daily_time_records`**
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint | PK |
| `student_id` | varchar | |
| `ojt_id` | int | |
| `date` | date | PST date |
| `am_time_in` | timestamp | Nullable |
| `am_time_out` | timestamp | Nullable |
| `pm_time_in` | timestamp | Nullable |
| `pm_time_out` | timestamp | Nullable |

### Student Profile Query

```php
$personal = PersonalInformation::where('student_id', $studentId)->firstOrFail();
$school   = SchoolInformation::where('student_id', $studentId)->first();
$ojt      = OjtInfomation::where('student_id', $studentId)
                ->orderBy('ojt_start_date', 'desc')->first();
```

### DTR Upsert Pattern

```php
$today = Carbon::now('Asia/Manila')->toDateString();
$now   = Carbon::now('Asia/Manila');

$dtr = DailyTimeRecord::firstOrNew([
    'student_id' => $studentId,
    'date'       => $today,
]);
if (!$dtr->exists) {
    $dtr->ojt_id = $ojt->ojt_id;
}
$dtr->{$field} = $now; // e.g. 'am_time_in'
$dtr->save();
```

### API Response Shapes

**POST /scanner/validate — 200 OK**
```json
{
  "student": {
    "student_id": "CSU-0001",
    "name": "Juan Dela Cruz",
    "course": "BSIT",
    "year_level": "3rd Year",
    "assigned_office": "MIS Office"
  },
  "dtr": {
    "am_time_in":  "7:30 AM",
    "am_time_out": "—",
    "pm_time_in":  "—",
    "pm_time_out": "—"
  },
  "session": "AM"
}
```

**POST /scanner/time-in — 200 OK**
```json
{
  "message": "AM Time In recorded",
  "dtr": { "am_time_in": "7:45 AM", "am_time_out": "—", "pm_time_in": "—", "pm_time_out": "—" }
}
```

**Error response (4xx / 5xx)**
```json
{ "error": "Student not found" }
```

---

## UI Layout

```
┌─────────────────────────────────────────────────────────────┐
│  QR Attendance Scanner                                       │
├──────────────────────────┬──────────────────────────────────┤
│  [Camera Viewfinder]     │  Today Attendance                │
│  ┌──────────────────┐    │  ┌────────────────────────────┐  │
│  │                  │    │  │  Juan Dela Cruz            │  │
│  │   ┌──────────┐   │    │  │  BSIT · 3rd Year           │  │
│  │   │ scan box │   │    │  ├────────────────────────────┤  │
│  │   └──────────┘   │    │  │  Morning (AM)              │  │
│  │                  │    │  │  In:  7:30 AM              │  │
│  └──────────────────┘    │  │  Out: —                    │  │
│                          │  ├────────────────────────────┤  │
│  Status: Scan a QR code  │  │  Afternoon (PM)            │  │
│                          │  │  In:  —                    │  │
│                          │  │  Out: —                    │  │
│                          │  ├────────────────────────────┤  │
│                          │  │  [Time In]   [Time Out]    │  │
│                          │  └────────────────────────────┘  │
└──────────────────────────┴──────────────────────────────────┘
```

Button enable/disable rules (evaluated client-side from server response, re-validated server-side on submit):

| Session | Time In enabled when | Time Out enabled when |
|---------|---------------------|-----------------------|
| AM | `am_time_in` is null | `am_time_in` set AND `am_time_out` null |
| PM | `pm_time_in` is null | `pm_time_in` set AND `pm_time_out` null |
| Outside hours | never | never |

---

## Session Detection Logic

Session is determined **server-side** on every request using Carbon:

```php
$now = Carbon::now('Asia/Manila');
$hour = (int) $now->format('G'); // 0–23

if ($hour >= 7 && $hour < 13)  return 'AM';
if ($hour >= 13 && $hour < 19) return 'PM';
return null; // outside working hours
```

The current session is included in every `/scanner/validate` response so the JS layer can enable/disable buttons without making a separate clock call.

---

## QR Parsing Logic

Parsing is implemented in both layers:

**JavaScript** (`parseQrCode`) — runs first, before any network call, to avoid unnecessary requests for clearly invalid codes.

**PHP** (`ScannerController::parseStudentId`) — re-validates on the server to prevent bypassing client-side checks:

```php
private function parseStudentId(string $raw): ?string
{
    $trimmed = trim($raw);
    if (preg_match('/^[A-Za-z0-9_-]+$/', $trimmed)) return $trimmed;
    $decoded = json_decode($trimmed, true);
    if (is_array($decoded)) {
        return $decoded['student_id'] ?? $decoded['id'] ?? $decoded['studentId'] ?? null;
    }
    return null;
}
```

Priority order for JSON keys: `student_id` → `id` → `studentId`.

---

## Security

| Concern | Mitigation |
|---------|-----------|
| Unauthenticated access | `auth` middleware on all scanner routes |
| Unauthorized role access | `supervisor-or-admin` middleware group (existing) |
| CSRF | All POST endpoints inside Laravel's CSRF-protected web middleware; `X-CSRF-TOKEN` header sent by JS from `<meta name="csrf-token">` |
| Office spoofing | `assigned_office` vs supervisor's office compared case-insensitively server-side; client never sends office name |
| Clock manipulation | PST time computed server-side via `Carbon::now('Asia/Manila')`; client clock is never trusted |
| SQL injection | All queries use Eloquent ORM / parameterized bindings |
| Mass assignment | `DailyTimeRecord::$fillable` already restricts writable columns |

---

## Error Handling

| Scenario | HTTP Status | Response |
|----------|-------------|----------|
| Unauthenticated | 401 | `{ "error": "Unauthenticated" }` |
| Wrong role | 403 | `{ "error": "Forbidden" }` |
| Invalid / unparseable QR | 400 | `{ "error": "Invalid QR code" }` |
| Student not found | 404 | `{ "error": "Student not found" }` |
| Office mismatch | 403 | `{ "error": "Student is assigned to [X], not your office" }` |
| Outside session hours | 400 | `{ "error": "Outside working hours (7AM–1PM, 1PM–7PM)" }` |
| Time-in already recorded | 409 | `{ "error": "AM session time-in already recorded" }` |
| Time-out without time-in | 400 | `{ "error": "No time-in recorded for this session" }` |
| Database error | 500 | `{ "error": "Database error" }` + `Log::error(...)` |

All errors are logged via Laravel's `Log::error()` with context (student ID, user ID, exception message).

---
