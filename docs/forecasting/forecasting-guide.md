# Forecasting Guide

The forecasting system helps coordinators and admins make informed decisions about **where to deploy OJT students**. It answers two core questions:

1. **Which company is the best fit for deploying a student?**
2. **Which company best develops skills in OJT students?**

All data is derived from completed `SupervisorStudentEvaluation` records. The system surfaces the top 10 companies per coordinator, or system-wide for admin.s
s
---s

## Chart 1 — Company Deployment Forecast

Answers: *"Which company should I deploy a student to for the best OJT outcome?"*

### What you see

A line chart with three datasets across the top companies.

**Predicted Deployment Fit**
Overall score predicting how well a company supports student success.

**Historical Average %**
Raw average evaluation percentage score from past students at that company.

**Forecast Confidence %**
How reliable the prediction is. Grows as more evaluations are available for that company.

---

### How the Deployment Fit score is calculated

```php
// Quality blends average score, success rate, and performance ratings
$qualityScore = ($avgPercent * 0.60)
              + (($successRate * 100) * 0.25)
              + (($avgPerformance * 20) * 0.15);

// Confidence factor reduces volatility for companies with few evaluations
$confidenceFactor = 0.65 + (0.35 * ($confidence / 100));

// Momentum rewards companies where recent students scored higher than earlier ones
$deploymentScore = min(100, max(0,
    ($qualityScore * $confidenceFactor) + ($momentumDelta * 0.40)
));
```

**Score components:**

`$avgPercent` — 60% weight
Average `coord_total_percentage` across all evaluations for the company.

`$successRate` — 25% weight
Fraction of evaluations scoring 85% or above.

`$avgPerformance` — 15% weight
Average of `performance_*` rating fields on a 1–5 scale, normalized to 100.

`$confidenceFactor` — modifier
Scales down scores for companies with few data points to avoid misleading results.

`$momentumDelta` — bonus/penalty
Difference between the recent half and early half of evaluation scores. Requires at least 4 evaluations before it is applied.

---

### Confidence formula

```php
$confidence = (1 - exp(-($evaluationCount / 3))) * 100;
```

A company with 1 evaluation has roughly 28% confidence. At 5 evaluations it reaches around 81%. This prevents a single outlier from making a company look artificially great or poor.

---

## Chart 2 — Company Skill Signals

Answers: *"Which company best helps students gain and develop skills?"*

### What you see

A line chart with two datasets per company.

**Evaluation Count**
Total number of completed evaluations for that company.

**Skill Diversity (Top Skills)**
Number of distinct skill areas students gained at that company. Maximum of 4.

A higher Skill Diversity value means students consistently came out of that company with a broader skill set, making it a stronger deployment choice for skill development.

---

### How skill tags are derived

Each evaluation is analyzed to produce up to 4 skill tags based on rating scores and text in the strengths and comments fields.

**From rating scores:**

`Punctuality & Reliability` — attendance ratings average 4.2 or above
`Task Execution` — performance ratings average 4.2 or above
`Work Quality` — overall ratings average 4.0 or above

**From text in strengths / comments:**

`Teamwork` — contains "team"
`Communication` — contains "communic"
`Initiative` — contains "initiative"
`Integrity` — contains "honest"
`Safety Awareness` — contains "safety"
`General Adaptability` — fallback when no other tag matched

---

## How to read the two charts together

**High Deployment Fit + High Skill Diversity**
Best overall company. Deploy here first.

**High Deployment Fit + Low Skill Diversity**
Company produces good evaluation scores but limited skill growth for students.

**Low Deployment Fit + High Skill Diversity**
Students gain skills here but evaluation scores are inconsistent.

**Low Confidence %**
Not enough past students to trust the prediction. Gather more evaluation data before relying on this company's score.

---

## Implementation

### Backend

The core logic lives in `app/Http/Controllers/CoordinatorController.php`.

`getEvaluationForecast(string $coordinatorName)` — main method that builds all forecast data.
`extractRatingDimensions(array $ratings)` — parses `attendance_*` and `performance_*` keys from the ratings JSON.
`deriveStrengthTags($row, $dims)` — produces skill tags per evaluation.

The Admin version in `app/Http/Controllers/AdminController.php` calls the same logic scoped to all students system-wide instead of a single coordinator's students.

---

## Predicted Completed Count

The **Predicted completed** badge on both dashboards is derived entirely from filled evaluation forms — not from OJT status or date projections.

For each company in `company_helpfulness`, the formula is:

```
predicted += round(students_evaluated × successRate × confidence)
```

- `students_evaluated` — students at that company with a completed evaluation
- `successRate` — 1.0 if `avg_percent ≥ 85`, otherwise `avg_percent / 100`
- `confidence` — from `company_deployment_forecast`, grows with more evaluation data (see confidence formula above)

The total is capped at `evaluated_students`. This means the number only reflects students whose evaluation data actually supports a successful completion prediction.

---

### Adding forecasting to a new role

**Step 1 — Controller**
Call `getEvaluationForecast()` scoped to the role's students and pass `$evaluationForecast` to the view.

**Step 2 — View HTML**
Copy the Evaluation-based section from `resources/views/coordinator/dashboard.blade.php`. Use unique canvas IDs to avoid conflicts with other dashboards.

**Step 3 — View Charts JS**
Copy the two `DOMContentLoaded` chart blocks for `forecastCompanyLineChart` and `forecastSkillLineChart`. Update the canvas IDs to match what you set in Step 2.

---

### Key files

`app/Http/Controllers/CoordinatorController.php` — core forecasting logic
`app/Http/Controllers/AdminController.php` — admin-scoped forecasting
`resources/views/coordinator/dashboard.blade.php` — coordinator forecast UI and charts JS
`resources/views/admin/dashboard.blade.php` — admin forecast UI and charts JS
`app/Models/SupervisorStudentEvaluation.php` — source evaluation data
`app/Models/OjtInfomation.php` — OJT status and coordinator assignment

---

## Tuning

**Success rate threshold** — default `85%`
Minimum score for an evaluation to count as successful.

**Confidence saturation rate** — default `exp(-n/3)`
Lower the `3` to make confidence grow faster with fewer samples.

**Momentum weight** — default `0.40`
How much the recent trend influences the final deployment score.

**Min evaluations for momentum** — default `4`
Number of evaluations needed before momentum delta is calculated.

**Top companies shown** — default `10`
Change `array_slice(..., 0, 10)` in the controller to show more or fewer companies.
