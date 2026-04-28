# Forecasting Documentation — Coordinator & Admin Dashboard

## Overview

The forecasting system is split into two parts:

1. **Server-side** — `getEvaluationForecast()` builds company-level deployment and skill signal data from historical supervisor evaluations.
2. **Client-side** — JavaScript renders the charts and computes the **Predicted Completed** count directly from the same evaluation data.

Both the coordinator dashboard and admin dashboard use identical logic. The only difference is scope:
- Coordinator → scoped to students under that coordinator (`coordinator_fname`)
- Admin → system-wide, all students

---

## Part 1: Server-Side — Evaluation Forecast

### Entry Points

```
CoordinatorController::getEvaluationForecast(string $coordinatorName): array
AdminController::getEvaluationForecast(): array
```

Both are called inside their respective `dashboard()` methods and passed to the view as `$evaluationForecast`.

---

### Step-by-Step Procedure

#### Step 1 — Scope to students

**Coordinator:** fetches `student_id` values from `ojt_infomation` where `coordinator_fname` matches the logged-in user.
**Admin:** uses all students system-wide.

#### Step 2 — Load evaluations

Loads all `SupervisorStudentEvaluation` records for those students with a non-null `ratings` field. Returns empty arrays early if none exist.

#### Step 3 — Group by company

Evaluations are grouped by `company_name`. Each group represents one company's full history of internship evaluations.

#### Step 4 — Extract rating dimensions

`extractRatingDimensions(array $ratings)` parses the JSON `ratings` field:

- Keys prefixed with `attendance_` → averaged into an **attendance score**
- Keys prefixed with `performance_` → averaged into a **performance score**
- All numeric values → averaged into an **overall score**

Scores are on a 1–5 scale.

#### Step 5 — Compute company helpfulness score

| Input | Weight |
|---|---|
| Average percentage score across all evaluations | 70% |
| Success rate (% of students scoring ≥ 85%) | 30% |

```
helpfulnessScore = (avgPercent × 0.70) + (successRate × 100 × 0.30)
```

The percentage score is taken from `coord_total_percentage` if available, otherwise derived as `(total_points / 60) × 100`.

#### Step 6 — Derive skill/strength tags

`deriveStrengthTags()` assigns human-readable tags per evaluation:

- `attendance score ≥ 4.2` → "Punctuality & Reliability"
- `performance score ≥ 4.2` → "Task Execution"
- `overall score ≥ 4.0` → "Work Quality"
- Text in `strengths` or `comments_suggestions`:
  - "team" → "Teamwork"
  - "communic" → "Communication"
  - "initiative" → "Initiative"
  - "honest" → "Integrity"
  - "safety" → "Safety Awareness"
- No tags matched → "General Adaptability"

Top 4 most frequent tags per company become its **skill signals**.

#### Step 7 — Compute deployment forecast score

**Confidence** — reliability based on sample size:

```
confidence = (1 - e^(-evaluationCount / 3)) × 100
```

~28% at 1 evaluation, ~81% at 5 evaluations.

**Momentum delta** — trend direction (requires ≥ 4 evaluations):

```
momentumDelta = recentHalfAvg - earlyHalfAvg
```

Positive = improving, negative = declining.

**Quality score:**

```
qualityScore = (avgPercent × 0.60) + (successRate × 100 × 0.25) + (avgPerformance × 20 × 0.15)
```

**Confidence factor** (ranges 0.65 → 1.0):

```
confidenceFactor = 0.65 + (0.35 × confidence / 100)
```

**Final deployment score** (clamped 0–100):

```
deploymentScore = (qualityScore × confidenceFactor) + (momentumDelta × 0.40)
```

#### Step 8 — Sort and trim

- `company_helpfulness` → sorted by helpfulness score descending, top 10
- `company_deployment_forecast` → sorted by deployment score descending, top 10
- `company_skill_signals` → filtered and sorted to match the top 10 deployment companies

---

### Output Shape

```php
[
    'evaluated_students'          => int,   // unique students with evaluations
    'company_helpfulness'         => [...], // top 10 companies by helpfulness
    'company_skill_signals'       => [...], // top skills per company
    'company_deployment_forecast' => [...], // deployment scores per company
]
```

---

## Part 2: Client-Side — Predicted Completed Students

### What it shows

A count of students predicted to successfully complete their OJT, derived entirely from filled evaluation forms — not from OJT status or date projections.

### How it is calculated

```js
helpfulnessRows.forEach(function (row) {
    const forecast    = forecastRows.find(r => r.company === row.company);
    const confidence  = forecast ? (forecast.confidence / 100) : 0.5;
    const successRate = row.avg_percent >= 85 ? 1 : (row.avg_percent / 100);
    predicted += Math.round(row.students_evaluated * successRate * confidence);
});

return Math.min(predicted, evaluatedStudents);
```

**Per company:**
- `students_evaluated` — how many students at that company have a completed evaluation
- `successRate` — 1.0 if the company's average score is ≥ 85%, otherwise `avg_percent / 100`
- `confidence` — from the deployment forecast (grows with more evaluation data)

The result is capped at `evaluated_students` (total unique students with evaluations).

### Why this approach

The prediction is grounded in actual evaluation outcomes, not assumptions about time or OJT status. A student is only counted as "predicted to complete" if the evaluation data from their company supports it — high scores, high confidence, and a strong success rate all contribute.

### Data sources (passed from Blade)

| JS variable | Blade source |
|---|---|
| `evaluatedStudents` | `$evaluationForecast['evaluated_students']` |
| `forecastRows` | `$evaluationForecast['company_deployment_forecast']` |
| `helpfulnessRows` | `$evaluationForecast['company_helpfulness']` |

---

## Charts

| Chart | Canvas ID (coordinator) | Canvas ID (admin) | Data source |
|---|---|---|---|
| Company Deployment Forecast | `forecastCompanyLineChart` | `adminForecastCompanyLineChart` | `company_deployment_forecast` |
| Company Skill Signals | `forecastSkillLineChart` | `adminForecastSkillLineChart` | `company_skill_signals` |

---

## Key Files

| File | Role |
|---|---|
| `app/Http/Controllers/CoordinatorController.php` | Core forecasting logic (coordinator-scoped) |
| `app/Http/Controllers/AdminController.php` | Admin-scoped forecasting |
| `resources/views/coordinator/dashboard.blade.php` | Coordinator forecast UI, charts, predicted count JS |
| `resources/views/admin/dashboard.blade.php` | Admin forecast UI, charts, predicted count JS |
| `app/Models/SupervisorStudentEvaluation.php` | Source evaluation data |
| `app/Models/OjtInfomation.php` | OJT status and coordinator assignment |
