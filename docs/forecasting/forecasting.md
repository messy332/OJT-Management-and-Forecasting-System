# Coordinator Dashboard — Forecasting Documentation

## Overview

The forecasting system on the coordinator dashboard is split into two parts:

1. **Server-side** — `getEvaluationForecast()` in `CoordinatorController.php` builds company-level deployment and skill signal data from historical supervisor evaluations.
2. **Client-side** — A JavaScript module in `coordinator/dashboard.blade.php` handles the date filter and predicted completed student count using `localStorage`.

---

## Part 1: Server-Side — Evaluation Forecast

### Entry Point

```
CoordinatorController::getEvaluationForecast(string $coordinatorName): array
```

Called inside `dashboard()` and passed to the view as `$evaluationForecast`.

---

### Step-by-Step Procedure

#### Step 1 — Scope to coordinator's students

Fetches all `student_id` values from `ojt_infomation` where `coordinator_fname` matches the logged-in coordinator. This scopes all downstream calculations to only that coordinator's students.

#### Step 2 — Load evaluations

Loads all `SupervisorStudentEvaluation` records for those students that have a non-null `ratings` field. If none exist, returns empty arrays early.

#### Step 3 — Group by company

Evaluations are grouped by `company_name`. Each group represents one company's full history of internship evaluations.

#### Step 4 — Extract rating dimensions (per evaluation)

`extractRatingDimensions(array $ratings)` parses the JSON `ratings` field of each evaluation:

- Keys prefixed with `attendance_` → averaged into an **attendance score**
- Keys prefixed with `performance_` → averaged into a **performance score**
- All numeric values → averaged into an **overall score**

Scores are on a 1–5 scale.

#### Step 5 — Compute company helpfulness score

For each company:

| Input | Weight |
|---|---|
| Average percentage score across all evaluations | 70% |
| Success rate (% of students scoring ≥ 85%) | 30% |

```
helpfulnessScore = (avgPercent × 0.70) + (successRate × 100 × 0.30)
```

The percentage score is taken from `coord_total_percentage` if available, otherwise derived as `(total_points / 60) × 100`.

#### Step 6 — Derive skill/strength tags

`deriveStrengthTags()` assigns human-readable tags to each evaluation based on:

- `attendance score ≥ 4.2` → "Punctuality & Reliability"
- `performance score ≥ 4.2` → "Task Execution"
- `overall score ≥ 4.0` → "Work Quality"
- Text in `strengths` or `comments_suggestions` containing keywords:
  - "team" → "Teamwork"
  - "communic" → "Communication"
  - "initiative" → "Initiative"
  - "honest" → "Integrity"
  - "safety" → "Safety Awareness"
- If no tags match → "General Adaptability"

Tags are counted across all evaluations per company. The top 4 most frequent tags become that company's **skill signals**.

#### Step 7 — Compute deployment forecast score

This is the main forecast value shown in the **Company Deployment Forecast** chart.

**Confidence** — how reliable the forecast is based on sample size:

```
confidence = (1 - e^(-evaluationCount / 3)) × 100
```

This saturates toward 100% as more evaluations accumulate. A company with 1 evaluation gets ~28% confidence; 5 evaluations gives ~81%.

**Momentum delta** — detects whether performance is improving or declining:

- Requires at least 4 evaluations
- Splits evaluations chronologically into early half and recent half
- `momentumDelta = recentAvg - earlyAvg`
- Positive = improving trend, negative = declining trend

**Quality score** — blends evaluation dimensions:

```
qualityScore = (avgPercent × 0.60) + (successRate × 100 × 0.25) + (avgPerformance × 20 × 0.15)
```

**Confidence factor** — scales down volatile low-sample predictions:

```
confidenceFactor = 0.65 + (0.35 × confidence / 100)
```

Ranges from 0.65 (no data) to 1.0 (fully confident).

**Final deployment score** (clamped 0–100):

```
deploymentScore = (qualityScore × confidenceFactor) + (momentumDelta × 0.40)
```

#### Step 8 — Sort and trim

- `company_helpfulness` → sorted by helpfulness score descending, top 10
- `company_deployment_forecast` → sorted by deployment score descending, top 10
- `company_skill_signals` → sorted to match the top 10 deployment companies

---

### Output Shape

```php
[
    'evaluated_students'       => int,   // unique students with evaluations
    'company_helpfulness'      => [...], // top 10 companies by helpfulness
    'company_skill_signals'    => [...], // top skills per company
    'company_deployment_forecast' => [...], // deployment scores per company
]
```

---

### Charts

| Chart | Data source | What it shows |
|---|---|---|
| Company Deployment Forecast | `company_deployment_forecast` | Line chart: deployment score, historical avg %, confidence % per company |
| Company Skill Signals | `company_skill_signals` | Line chart: evaluation count and skill diversity (number of top skills) per company |

---

## Part 2: Client-Side — Predicted Completed Students

### Location

JavaScript IIFE at the bottom of `resources/views/coordinator/dashboard.blade.php`, runs after the Chart.js block.

### Inputs (from Blade/PHP)

| Variable | Source |
|---|---|
| `completedBase` | `$metrics['completed_students']` — actual completed count right now |
| `totalStudents` | `$metrics['total_students']` — total students under this coordinator |

### Date Filter

A `<input type="date">` defaults to today. When the user changes it, `onDateChange()` fires.

### Prediction Formula

```js
ratio    = daysElapsedInYear / totalDaysInYear          // 0.0 → 1.0
ongoing  = totalStudents - completedBase
projected = round(completedBase + ongoing × ratio × 0.85)
predicted = min(projected, totalStudents)
```

The `0.85` factor accounts for the reality that not all ongoing students will complete by year-end (dropouts, extensions, etc.).

### Persistence Rules (localStorage key: `coord_forecast_predictions`)

The store is a plain object: `{ "YYYY-MM-DD": predictedCount, ... }`

| Scenario | Behaviour |
|---|---|
| First visit / no stored data | Compute fresh, store under today's date |
| Switch to another date in the **same year** | Reuse the last stored value for that year — no recalculation |
| Switch to a date in a **different year** | Clear the entire store, compute fresh for the new date |
| Revisit the same date | Return the stored value immediately |

This means the predicted count is stable within a year — it won't jump around as the user browses different dates in the same year. But switching years always gives a clean recalculation.

---

## Summary of What Was Built

| Feature | Where | What it does |
|---|---|---|
| `getEvaluationForecast()` | `CoordinatorController.php` | Builds per-company deployment scores, skill signals, and helpfulness rankings from supervisor evaluation history |
| `extractRatingDimensions()` | `CoordinatorController.php` | Parses raw ratings JSON into attendance, performance, and overall averages |
| `deriveStrengthTags()` | `CoordinatorController.php` | Maps rating scores and free-text fields into human-readable skill tags |
| Company Deployment Forecast chart | `coordinator/dashboard.blade.php` | Line chart showing predicted deployment fit, historical average, and confidence per company |
| Company Skill Signals chart | `coordinator/dashboard.blade.php` | Line chart showing evaluation volume and skill diversity per company |
| Date filter | `coordinator/dashboard.blade.php` | Lets the coordinator select a reference date for the predicted completion count |
| Predicted completed count | `coordinator/dashboard.blade.php` (JS) | Projects how many students will complete OJT by the selected date, with localStorage persistence |
| `FixEvaluationCompanyNamesSeeder` | `database/seeders/` | One-time seeder that distributed seeded evaluations across 15 realistic company names for meaningful chart data |
