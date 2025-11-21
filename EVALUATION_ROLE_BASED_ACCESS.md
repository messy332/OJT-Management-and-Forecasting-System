# Evaluation Role-Based Access Control Implementation

## Overview
Implemented role-based access control for the Student-Trainee's Performance Appraisal Report with two main sections:
- **Part I**: In-Plant Performance Appraisal (Supervisor - 60%)
- **Part II**: OJT Coordinator Performance Appraisal (Coordinator - 40%)

## Access Control Rules

### Super Admin
- **Full access** to both Part I and Part II
- Can edit all fields in both sections
- Can view and modify all evaluations

### Supervisor Role
- **Full access** to Part I (In-Plant Performance Appraisal)
- **View only** access to Part II (cannot edit)
- Can rate students on 20 criteria (5-point scale)
- Can provide strengths, weaknesses, and comments
- Can complete Training Supervisor's Feedback Form

### OJT Student Role
- **Full access** to Training Supervisor's Feedback Form (Part I)
- **View only** access to Part II (cannot edit)
- Can complete feedback form with SA/A/N/D/SD ratings
- Can provide problems met and other concerns

### Coordinator Role
- **View only** access to Part I (cannot edit)
- **Full access** to Part II (OJT Coordinator Performance Appraisal)
- Can input final grades and performance percentages
- Can provide coordinator comments

## Database Changes

### Migration: `2025_11_21_074544_add_part_one_and_part_two_to_evaluations_table`

Added fields to `evaluations` table:

#### Part I Fields (Supervisor - 20 criteria, 1-5 rating scale):
**Attendance & Punctuality:**
- `part1_reports_on_time`
- `part1_reports_regularly`
- `part1_request_permission`

**Performance:**
- `part1_knows_work_well`
- `part1_completes_assignment`
- `part1_works_with_speed`
- `part1_ensures_quality`
- `part1_produces_output`
- `part1_displays_resourcefulness`
- `part1_requires_less_supervision`
- `part1_has_initiative`

**General Attitude:**
- `part1_shows_interest`
- `part1_accepts_suggestions`
- `part1_cooperates_well`
- `part1_exhibits_honesty`
- `part1_follows_instruction`
- `part1_observes_safety`
- `part1_accepts_responsibility`
- `part1_respects_superiors`
- `part1_shows_friendliness`

**Part I Summary:**
- `part1_total_points` (decimal 5,2) - Sum of all ratings
- `part1_strengths` (text)
- `part1_weaknesses` (text)
- `part1_comments` (text)
- `part1_evaluator_id` (foreign key to users)
- `part1_submitted_at` (timestamp)

#### Part II Fields (Coordinator):
- `part2_in_plant_performance` (decimal 5,2) - 60% weight
- `part2_coordinator_appraisal` (decimal 5,2) - 40% weight
- `part2_final_grade` (decimal 5,2) - Total 100%
- `part2_comments` (text)
- `part2_evaluator_id` (foreign key to users)
- `part2_submitted_at` (timestamp)

## Model Updates

### `app/Models/Evaluation.php`

Added methods:
- `canEditPart1($user)` - Check if user can edit Part I
- `canViewPart1($user)` - Check if user can view Part I
- `canEditPart2($user)` - Check if user can edit Part II
- `canViewPart2($user)` - Check if user can view Part II
- `calculatePart1TotalPoints()` - Calculate sum of all Part I ratings
- `part1Evaluator()` - Relationship to Part I evaluator
- `part2Evaluator()` - Relationship to Part II evaluator

## View Structure

### Main Evaluation Form
`resources/views/evaluations/create.blade.php`
- Unified form with role-based field access
- Displays "View Only" badges for restricted sections
- Disables inputs for sections user cannot edit

### Partial Views

#### `resources/views/evaluations/partials/part1-form.blade.php`
- In-Plant Performance Appraisal table
- 20 criteria with 1-5 rating scale
- Automatic total points calculation
- Strengths, weaknesses, and comments fields
- Shows supervisor name as rater

#### `resources/views/evaluations/partials/part2-form.blade.php`
- OJT Coordinator Performance Appraisal
- In-plant performance (60%) input
- Coordinator appraisal (40%) input
- Final grade calculation (100%)
- Coordinator comments
- Shows coordinator name

#### `resources/views/evaluations/partials/grading-system.blade.php`
- Displays grading system breakdown
- Shows percentage weights (60% + 40% = 100%)
- Numerical grade conversion table
- Percentage to grade mapping

#### `resources/views/evaluations/partials/feedback-form.blade.php`
- Training Supervisor's Feedback Form
- 7 criteria with SA/A/N/D/SD scale
- Problems met and other concerns fields
- Supervisor signature section
- Legend for rating scale

#### `resources/views/evaluations/partials/rating-row.blade.php`
- Reusable component for rating table rows
- Radio buttons for 1-5 scale
- Handles disabled state for view-only mode

#### `resources/views/evaluations/partials/sidebar.blade.php`
- Student information display
- OJT details (office, supervisor, dates, hours, status)
- Evaluation guidelines
- Rating scale reference (1-5 with descriptions)
- Tips for evaluators

## Controller Updates

### `app/Http/Controllers/EvaluationController.php`

#### `store()` method:
- Validates fields based on user role
- Only processes Part I data for supervisors/super_admin
- Only processes Part II data for coordinators/super_admin
- Sets appropriate evaluator IDs and timestamps
- Creates evaluation with role-specific data

## JavaScript Functionality

### Automatic Calculation
- Part I total points calculated in real-time
- Updates as supervisor selects ratings
- Displays total out of 100 possible points (20 criteria × 5 points)

## Grading System

### Component Breakdown:
1. **Company Evaluation (Part I)**: 60%
   - Based on Training Supervisor's Performance Appraisal

2. **OJT Coordinator Evaluation (Part II)**: 40%
   - Department Technical Report/Narrative: 30%
   - Requirements Assessment: 10%

### Numerical Grade Scale:
- 1.0 = 98-100%
- 1.25 = 94-97%
- 1.50 = 90-93%
- 1.75 = 88-89%
- 2.00 = 85-87%
- 2.25 = 83-84%
- 2.50 = 80-82%
- 2.75 = 78-79%
- 3.00 = 75-77%
- 5.0 = Below 75%
- INC = Incomplete
- DRP = Dropped

## Training Supervisor's Feedback Form

### Rating Scale:
- **SA** - Strongly Agree
- **A** - Agree
- **N** - Neither agree or disagree
- **D** - Disagree
- **SD** - Strongly Disagree

### Criteria:
1. Is punctual in attending work and assignments
2. Has sufficient knowledge to contribute in the organization
3. Knows how to work with the group
4. Performs tasks as prescribed in the Internship Training Plan
5. Follows and abides with the policies of the company
6. Maintains an upright conduct while in the company
7. Shows desirable traits, virtues and work habits

## Usage

### For Supervisors:
1. Navigate to student evaluation page
2. Complete Part I (all 20 criteria required)
3. Fill in strengths, weaknesses, and comments
4. Complete Training Supervisor's Feedback Form
5. Part II will be visible but read-only
6. Submit evaluation

### For Coordinators:
1. Navigate to student evaluation page
2. Part I will be visible but read-only
3. Complete Part II with performance percentages
4. Enter final grade calculation
5. Add coordinator comments
6. Submit evaluation

### For Super Admin:
1. Full access to all sections
2. Can complete or modify both Part I and Part II
3. Can override any evaluation data

## Security Features
- Role-based field validation
- Disabled inputs for unauthorized sections
- Visual indicators ("View Only" badges)
- Backend validation ensures users can only submit data they're authorized to edit
- Separate evaluator IDs and timestamps for Part I and Part II

## Form Reference
Document: F-OSIP-TSFF-007, Rev. 1, 01-16-2024
