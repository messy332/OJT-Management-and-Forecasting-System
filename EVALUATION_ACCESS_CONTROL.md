# Evaluation Form Access Control

## Overview
All roles use the **SAME evaluation form** with different access permissions based on their role.

## Important: Two Different Feedback Systems

### 1. OLD System: OJT Feedback (Student → About Experience)
- **Purpose**: Students provide feedback about their OJT experience
- **Who fills it**: OJT Students
- **About**: Company, Supervisor, Tasks, Work Environment
- **Rating**: 1-5 stars
- **Location**: Separate page/modal (not part of evaluation form)
- **Database**: `ojt_feedback` table
- **Access**: Students create, Admins review

### 2. NEW System: Training Supervisor's Feedback Form (Supervisor → About Student)
- **Purpose**: Supervisor evaluates student's performance and conduct
- **Who fills it**: Training Supervisor
- **About**: Student's punctuality, knowledge, teamwork, conduct, etc.
- **Rating**: SA/A/N/D/SD scale (Strongly Agree to Strongly Disagree)
- **Location**: Part of the evaluation form (below Part I and Part II)
- **Database**: `evaluations` table (feedback_* columns)
- **Access**: Same as Part I (Supervisor edits, others view)

**This document focuses on the NEW evaluation system with the Training Supervisor's Feedback Form.**

## Evaluation Form Structure

### Part I - In-Plant Performance Appraisal (Supervisor Section)
**20 Criteria rated 1-5:**
1. Reports on time
2. Reports regularly
3. Requests permission when absent
4. Knows work well
5. Completes assignment
6. Works with speed and accuracy
7. Ensures quality of work
8. Produces required output
9. Displays resourcefulness
10. Requires less supervision
11. Has initiative
12. Shows interest in work
13. Accepts suggestions
14. Cooperates well with others
15. Exhibits honesty and integrity
16. Follows instructions
17. Observes safety rules
18. Accepts responsibility
19. Respects superiors
20. Shows friendliness

**Additional Fields:**
- Total Points (calculated)
- Strengths
- Weaknesses
- Comments

### Part II - OJT Coordinator Performance Appraisal (Coordinator Section)
**Performance Metrics:**
- In-Plant Performance (60%)
- Coordinator Appraisal (40%)
- Final Grade (100%)
- Comments

### Training Supervisor's Feedback Form (NEW - Part of Evaluation)
**7 Criteria with SA/A/N/D/SD scale:**
1. Is punctual in attending work and assignments
2. Has sufficient knowledge to contribute in the organization
3. Knows how to work with the group
4. Performs tasks as prescribed in the Internship Training Plan
5. Follows and abides with the policies of the company
6. Maintains an upright conduct while in the company
7. Shows desirable traits, virtues and work habits

**Additional Fields:**
- Problems Met
- Other Concerns
- Training Supervisor's Signature

**Note:** This is different from the OLD "OJT Feedback" system where students rate their experience.

---

## Role-Based Access Control

### 1. Super Admin
**Access Level:** FULL CONTROL
- ✅ **Part I**: Can VIEW and EDIT
- ✅ **Part II**: Can VIEW and EDIT
- ✅ **Feedback Form**: Can VIEW and EDIT
- ✅ Can create evaluations for any student
- ✅ Can view all evaluations
- ✅ Can edit any evaluation
- ✅ Can delete evaluations

**Use Case:** System-wide oversight and management

---

### 2. HTE Admin
**Access Level:** FULL CONTROL (for their HTE students)
- ✅ **Part I**: Can VIEW and EDIT
- ✅ **Part II**: Can VIEW and EDIT
- ✅ **Feedback Form**: Can VIEW and EDIT
- ✅ Can create evaluations for students in their HTE
- ✅ Can view evaluations for their HTE students
- ✅ Can edit evaluations for their HTE students
- ❌ Cannot access evaluations from other HTEs

**Use Case:** Manage evaluations for their organization's students

---

### 3. Supervisor
**Access Level:** PART I EDITOR
- ✅ **Part I**: Can VIEW and EDIT (Primary evaluator)
- 👁️ **Part II**: Can VIEW ONLY (Read-only)
- ✅ **Feedback Form**: Can VIEW and EDIT
- ✅ Can create evaluations for assigned students
- ✅ Can view evaluations for assigned students
- ✅ Can edit Part I of evaluations
- ❌ Cannot edit Part II (Coordinator's section)

**Use Case:** Evaluate students' day-to-day performance on-site

**Workflow:**
1. Supervisor creates evaluation
2. Fills out Part I (20 criteria)
3. Completes Feedback Form
4. Submits evaluation
5. Can view Part II after Coordinator completes it

---

### 4. Coordinator
**Access Level:** PART II EDITOR
- 👁️ **Part I**: Can VIEW ONLY (Read-only)
- ✅ **Part II**: Can VIEW and EDIT (Primary evaluator)
- 👁️ **Feedback Form**: Can VIEW ONLY
- ✅ Can view evaluations for assigned students
- ✅ Can edit Part II of evaluations
- ❌ Cannot edit Part I (Supervisor's section)
- ❌ Cannot create new evaluations

**Use Case:** Complete final grading and appraisal

**Workflow:**
1. Coordinator views evaluation created by Supervisor
2. Reviews Part I (read-only)
3. Fills out Part II (performance percentages and final grade)
4. Submits Part II
5. Evaluation is now complete

---

### 5. OJT Student
**Access Level:** VIEW ONLY
- 👁️ **Part I**: Can VIEW ONLY
- 👁️ **Part II**: Can VIEW ONLY
- 👁️ **Feedback Form**: Can VIEW ONLY
- ✅ Can view their own evaluations
- ❌ Cannot create evaluations
- ❌ Cannot edit any part of evaluations
- ❌ Cannot delete evaluations

**Use Case:** Review their performance feedback

**Workflow:**
1. Student views completed evaluation
2. Sees all ratings and comments
3. Can see both Part I (Supervisor) and Part II (Coordinator)
4. Cannot make any changes

---

## Evaluation Workflow

### Step 1: Supervisor Creates and Completes Part I
```
Supervisor logs in
→ Navigates to assigned student
→ Clicks "Create Evaluation"
→ Sees FULL FORM (Part I editable, Part II view-only/empty)
→ Rates student on 20 criteria (1-5 scale)
→ Fills strengths, weaknesses, comments
→ Completes feedback form (7 criteria)
→ Submits evaluation
→ Part I saved with supervisor_id and timestamp
```

### Step 2: Coordinator Completes Part II
```
Coordinator logs in
→ Views assigned students
→ Opens existing evaluation
→ Sees FULL FORM (Part I view-only/filled, Part II editable)
→ Reviews Part I ratings (cannot edit)
→ Inputs In-Plant Performance (60%)
→ Inputs Coordinator Appraisal (40%)
→ Calculates Final Grade (100%)
→ Adds coordinator comments
→ Submits Part II
→ Part II saved with coordinator_id and timestamp
```

### Step 3: Student Views Complete Evaluation
```
Student logs in
→ Navigates to "My Evaluations"
→ Opens evaluation
→ Sees FULL FORM (all parts view-only)
→ Views Part I ratings and comments
→ Views Part II grades and comments
→ Views feedback form
→ Cannot edit anything
```

---

## Database Structure

### Evaluations Table
```sql
-- Common fields
student_id
ojt_id
evaluator_id (who created the record)
evaluation_date

-- Part I (Supervisor)
part1_reports_on_time (1-5)
part1_reports_regularly (1-5)
... (18 more criteria)
part1_total_points (calculated)
part1_strengths (text)
part1_weaknesses (text)
part1_comments (text)
part1_evaluator_id (supervisor who filled Part I)
part1_submitted_at (timestamp)

-- Part II (Coordinator)
part2_in_plant_performance (60%)
part2_coordinator_appraisal (40%)
part2_final_grade (100%)
part2_comments (text)
part2_evaluator_id (coordinator who filled Part II)
part2_submitted_at (timestamp)

-- Feedback Form (Supervisor)
feedback_punctual (SA/A/N/D/SD)
feedback_professional (SA/A/N/D/SD)
... (5 more criteria)
```

---

## Controller Logic

### EvaluationController@store
```php
// Determine what user can edit based on role
$userRole = Auth::user()->role->slug;

// Part I: Super Admin, HTE Admin, Supervisor can edit
if (in_array($userRole, ['super_admin', 'hte_admin', 'supervisor'])) {
    // Save Part I data
    $evaluation->part1_* = $request->part1_*;
    $evaluation->part1_evaluator_id = Auth::id();
    $evaluation->part1_submitted_at = now();
}

// Part II: Super Admin, HTE Admin, Coordinator can edit
if (in_array($userRole, ['super_admin', 'hte_admin', 'coordinator'])) {
    // Save Part II data
    $evaluation->part2_* = $request->part2_*;
    $evaluation->part2_evaluator_id = Auth::id();
    $evaluation->part2_submitted_at = now();
}
```

### View Logic
```blade
@php
    $userRole = Auth::user()->role->slug;
    $canEditPart1 = in_array($userRole, ['super_admin', 'hte_admin', 'supervisor']);
    $canEditPart2 = in_array($userRole, ['super_admin', 'hte_admin', 'coordinator']);
@endphp

<!-- Part I Form -->
@if($canEditPart1)
    <input type="number" name="part1_reports_on_time" min="1" max="5">
@else
    <input type="number" value="{{ $evaluation->part1_reports_on_time }}" disabled>
@endif

<!-- Part II Form -->
@if($canEditPart2)
    <input type="number" name="part2_in_plant_performance" min="0" max="100">
@else
    <input type="number" value="{{ $evaluation->part2_in_plant_performance }}" disabled>
@endif
```

---

## Key Points

1. **Same Form for All Roles**: Everyone sees the same evaluation form structure
2. **Role-Based Editing**: Only certain roles can edit certain sections
3. **Sequential Workflow**: Supervisor completes Part I first, then Coordinator completes Part II
4. **Transparency**: Students can see complete evaluations but cannot edit
5. **Audit Trail**: Each part tracks who filled it and when (evaluator_id, submitted_at)
6. **HTE Admin Flexibility**: HTE Admins have full control like Super Admin but scoped to their HTE

---

## Testing Checklist

### Super Admin
- [ ] Can create evaluation for any student
- [ ] Can edit Part I
- [ ] Can edit Part II
- [ ] Can view all evaluations
- [ ] Can delete evaluations

### HTE Admin
- [ ] Can create evaluation for HTE students
- [ ] Can edit Part I for HTE students
- [ ] Can edit Part II for HTE students
- [ ] Cannot access other HTE evaluations

### Supervisor
- [ ] Can create evaluation for assigned students
- [ ] Can edit Part I (all 20 criteria)
- [ ] Can complete feedback form
- [ ] Can VIEW Part II (read-only)
- [ ] Cannot edit Part II

### Coordinator
- [ ] Can view evaluations for assigned students
- [ ] Can VIEW Part I (read-only)
- [ ] Can edit Part II (performance and final grade)
- [ ] Cannot edit Part I
- [ ] Cannot create new evaluations

### OJT Student
- [ ] Can view their own evaluations
- [ ] Can see Part I (read-only)
- [ ] Can see Part II (read-only)
- [ ] Can see feedback form (read-only)
- [ ] Cannot edit anything
- [ ] Cannot create evaluations

---

## Summary

✅ **All roles use the SAME evaluation form**
✅ **Access is controlled by role-based permissions**
✅ **Super Admin and HTE Admin have full control**
✅ **Supervisor edits Part I, Coordinator edits Part II**
✅ **Students can only view their evaluations**
✅ **Clear workflow: Supervisor → Coordinator → Student**
