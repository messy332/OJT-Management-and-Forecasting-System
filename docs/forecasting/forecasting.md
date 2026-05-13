# Forecasting — Coordinator & Admin Dashboard

## Overview

The forecasting system helps coordinators and admins answer two questions:
1. **Which company is the best fit for deploying a student?**
2. **Which company best develops skills in OJT students?**

All data comes from completed `SupervisorStudentEvaluation` records. The system surfaces the top 10 companies per coordinator, or system-wide for admin.

Both dashboards use identical logic. The only difference is scope:
- Coordinator → students under that coordinator (`coordinator_fname`)
- Admin → all students system-wide


## Part 1: Server-Side — Evaluation Forecast
### Entry Points
```
CoordinatorController::getEvaluationForecast(string $coordinatorName): array
AdminController::getEvaluationForecast(): array
```

Both are called inside their respective `dashboard()` methods and passed to the view as `$evaluationForecast`.


### Step-by-Step Procedure

#### Step 1 — Scope to students
Coordinator fetches `student_id` values from `ojt_infomation` where `coordinator_fname` matches the logged-in user. Admin uses all students.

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
~28% at 1 evaluation, ~81% at 5 evaluations. Prevents a single outlier from skewing results.

**Momentum delta** — trend direction (requires ≥ 4 evaluations):
```
momentumDelta = recentHalfAvg - earlyHalfAvg
```
Positive = improving trend, negative = declining trend.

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
- `students_evaluated` — students at that company with a completed evaluation
- `successRate` — 1.0 if average score ≥ 85%, otherwise `avg_percent / 100`
- `confidence` — grows with more evaluation data (see confidence formula above)

Result is capped at `evaluated_students`.

### Data sources (passed from Blade)

| JS variable | Blade source |
|---|---|
| `evaluatedStudents` | `$evaluationForecast['evaluated_students']` |
| `forecastRows` | `$evaluationForecast['company_deployment_forecast']` |
| `helpfulnessRows` | `$evaluationForecast['company_helpfulness']` |

---

## Charts
Both charts are **bar charts**.

### Chart 1 — Company Deployment Forecast

Answers: *"Which company should I deploy a student to for the best OJT outcome?"*

Three datasets across the top companies:

| Dataset | Description |
|---|---|
| Predicted Deployment Fit | Overall score predicting how well a company supports student success |
| Historical Average % | Raw average evaluation percentage from past students at that company |
| Forecast Confidence % | How reliable the prediction is — grows as more evaluations are available |

**How to read it:**
- High Deployment Fit + High Confidence → strong, trustworthy recommendation
- High Deployment Fit + Low Confidence → promising but needs more data
- Low Confidence → not enough past students to trust the score yet

### Chart 2 — Company Skill Signals

Answers: *"Which company best helps students gain and develop skills?"*

Two datasets per company:

| Dataset | Description |
|---|---|
| Evaluation Count | Total completed evaluations for that company |
| Skill Diversity | Number of distinct skill areas students gained (max 4) |

Higher Skill Diversity = students consistently came out with a broader skill set.

**How to read both charts together:**

| Deployment Fit | Skill Diversity | Meaning |
|---|---|---|
| High | High | Best overall — deploy here first |
| High | Low | Good scores but limited skill growth |
| Low | High | Good skill development but inconsistent scores |
| Any | Low Confidence | Gather more evaluation data before relying on this company |

### Canvas IDs

| Chart | Coordinator | Admin |
|---|---|---|
| Deployment Forecast | `forecastCompanyLineChart` | `adminForecastCompanyLineChart` |
| Skill Signals | `forecastSkillLineChart` | `adminForecastSkillLineChart` |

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

---

## Tuning

| Parameter | Default | Effect |
|---|---|---|
| Success rate threshold | 85% | Minimum score to count as a successful evaluation |
| Confidence saturation rate | `exp(-n/3)` | Lower the `3` to make confidence grow faster |
| Momentum weight | 0.40 | How much recent trend influences the deployment score |
| Min evaluations for momentum | 4 | Evaluations needed before momentum delta is applied |
| Top companies shown | 10 | Change `array_slice(..., 0, 10)` in the controller |

---

## Adding Forecasting to a New Role

1. **Controller** — call `getEvaluationForecast()` scoped to the role's students, pass `$evaluationForecast` to the view.
2. **View HTML** — copy the evaluation forecast section from `coordinator/dashboard.blade.php`. Use unique canvas IDs.
3. **View JS** — copy the two `DOMContentLoaded` chart blocks for `forecastCompanyLineChart` and `forecastSkillLineChart`. Update canvas IDs to match step 2.
