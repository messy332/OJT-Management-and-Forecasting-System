# Evaluation Form Setup Guide

This document explains how the evaluation forms were built across different rows/sections, roles, routes, controller logic, and database tables.

## 1. Forms Created

- Student -> Supervisor form:
  - `resources/views/evaluations/student_supervisor/form.blade.php`
- Supervisor -> Student form:
  - `resources/views/evaluations/supervisor_student/form.blade.php`

Each form uses a table layout and is divided into row sections:

1. `A` row section: Trainee/Student information
2. `B` row section: Rating criteria (`1` to `5`)
3. `C` row section: Comments/assessment fields
4. `Part II / Part III` coordinator section (Supervisor -> Student only, edit phase)

## 2. Row-by-Row Structure

### Student -> Supervisor (feedback by student)

1. Row `A`:
   - `student_id` (admin-select or student-fixed)
   - `student_name`
   - `course`
   - `year_level`
   - `company_name`
   - `department`
   - `monitoring_date`
2. Row `B`:
   - `ratings[...]` array from criteria list
3. Row `C`:
   - `problems_met`
   - `other_concerns`
   - `signature_name`

### Supervisor -> Student (appraisal by supervisor)

1. Row `A`:
   - `student_id`
   - `student_name`
   - `course_year`
   - `company_name`
   - `company_address`
   - `semester`
   - `training_hours`
   - `evaluation_date`
2. Row `B`:
   - `ratings[...]` array from performance criteria
3. Row `C`:
   - `strengths`
   - `weaknesses`
   - `comments_suggestions`
   - `rated_by_name`
4. Part `II / III` (Coordinator/Director section):
   - visible in form for `Coordinator` and `Super Admin`
   - `coord_school_year`
   - `coord_in_plant_percentage`
   - `coord_requirements_percentage`
   - `coord_total_percentage` (auto-computed)
   - `coord_final_grade`
   - `coord_rater_name`

## 3. Routes

Defined in `routes/web.php` under `prefix('evaluations')`:

- `evaluations.student-supervisor.*`
  - `index/create/store/show/edit/update/destroy`
- `evaluations.supervisor-student.*`
  - `index/create/store/show/edit/update/destroy`

## 4. Controller Logic

Main controller:

- `app/Http/Controllers/EvaluationFormController.php`

Important responsibilities:

1. Loads criteria arrays for row `B`
2. Validates each row's inputs
3. Saves ratings as JSON
4. Computes `total_points` for Supervisor -> Student
5. Enforces per-role permissions for View vs CRUD

## 5. Role Permissions Implemented

### Student -> Supervisor

1. Supervisor: `View`
2. Student: `CRUD` (own records)
3. HTE Admin: `View`
4. Coordinator: `View`
5. Super Admin: `CRUD` (all records)

### Supervisor -> Student

1. Supervisor: `CRUD` (own records)
2. Student: `View` (own records)
3. HTE Admin: `View`
4. Coordinator: `View + Edit coordinator section only`
5. Super Admin: `CRUD` (all records)

Coordinator workflow:

1. Supervisor submits evaluation first.
2. Coordinator opens the same record via `Edit`.
3. Supervisor fields are read-only in coordinator edit mode.
4. Coordinator can update only Part II / Part III fields.

## 6. Models

- `app/Models/StudentSupervisorEvaluation.php`
- `app/Models/SupervisorStudentEvaluation.php`

Both models use:

1. `fillable` fields for mass assignment
2. `casts` for date + ratings array

## 7. Database Tables

Created to match form rows and fields:

1. `student_supervisor_evaluations`
2. `supervisor_student_evaluations`

Reference SQL:

- `database/sql/supabase_evaluation_tables.sql`

Required coordinator columns in `supervisor_student_evaluations`:

1. `coord_school_year`
2. `coord_in_plant_percentage`
3. `coord_requirements_percentage`
4. `coord_total_percentage`
5. `coord_final_grade`
6. `coord_rater_name`

## 8. List and Show Pages

Views used:

1. Student -> Supervisor:
   - `index.blade.php`, `show.blade.php`
2. Supervisor -> Student:
   - `index.blade.php`, `show.blade.php`

Actions (`view/edit/delete`) were updated to icon buttons with popup confirmation for delete.
