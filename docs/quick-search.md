# Quick Search & Voice Search

## Overview

A global search bar with voice input available to all admin roles across all their pages.

## Roles & Visibility

| Role | Visible on routes |
|---|---|
| Super Admin | `admin.*` |
| HTE Admin | `hte.*` |
| Coordinator | `coordinator.*` |
| Supervisor | `supervisor.*` |

The bar is rendered in `resources/views/layouts/app.blade.php` inside the condition:

```php
@if (
    (Auth::user()->isSuperAdmin() && request()->routeIs('admin.*')) ||
    (Auth::user()->isHteAdmin()   && request()->routeIs('hte.*'))   ||
    (Auth::user()->isCoordinator() && request()->routeIs('coordinator.*')) ||
    (Auth::user()->isSupervisor() && request()->routeIs('supervisor.*'))
)
```

## How Search Works

### On dashboard pages
(`admin.dashboard`, `hte.dashboard`, `coordinator.dashboard`, `supervisor.dashboard`)

Filters content **in-place** without a page reload. Targets:
- Metric cards
- Task panel
- Recent activities
- System overview items
- Chart containers

Results are announced via `aria-live` and read aloud using the Web Speech API (`speechSynthesis`).

### On all other admin pages

1. **Page has an `id="search"` input** (Users, Tasks, Offices, Attendance) — the Quick Search value is synced into that input and the page's own form is submitted (server-side search, 400ms debounce).
2. **Page has a table but no search input** — filters table rows client-side.
3. **Neither** — navigates to the best matching admin page using keyword mapping (see below).

On page load the bar pre-fills from the page's existing search input or the `?search=` URL param.

## Voice Search (Mic Button)

Uses the browser's `SpeechRecognition` / `webkitSpeechRecognition` API.

- Click the mic icon → browser asks for microphone permission
- Speak your query → transcript is placed in the search bar and search runs automatically
- If the browser doesn't support the API the button is disabled with a tooltip
- Requires HTTPS in production (browser security requirement)

## Keyword Navigation Map

When no searchable content exists on the current page, the search term is matched against these keywords and the user is redirected:

| Keywords | Navigates to |
|---|---|
| user, users, account, coordinator, supervisor | `/admin/users` |
| student, students, ojt, intern | `/admin/students` |
| attendance, dtr, time, record, scan, scanner | `/admin/attendance` |
| task, tasks, assignment | `/admin/tasks` |
| office, offices, company, hte | `/admin/offices` |
| role, roles, hierarchy, permission | `/admin/roles` |
| overview, summary | `/admin/overview` |
| report, reports, export | `/admin/reports` |

## Files

| File | Purpose |
|---|---|
| `resources/js/admin/dashboard-search-voice.js` | All search & voice logic |
| `resources/views/layouts/app.blade.php` | Search bar HTML, role visibility condition |
| `resources/js/app.js` | Imports and calls `initAdminDashboardSearchVoice()` |
