# Role Functionality Breakdown

## System Roles Overview

### 1. **Super Admin** (super_admin)
**Highest level access - Can do everything**

#### Access Rights:
- ✅ Full system access
- ✅ Manage all users (create, edit, delete)
- ✅ Manage all roles
- ✅ View and manage ALL students (regardless of who created them)
- ✅ View and manage ALL offices
- ✅ View and manage ALL tasks
- ✅ View and manage ALL evaluations
- ✅ View and manage ALL attendance records
- ✅ Full access to Part I (Supervisor section) of evaluations
- ✅ Full access to Part II (Coordinator section) of evaluations

#### Key Features:
- Can override any data
- Can see system-wide statistics
- Can manage HTE Admins, Coordinators, Supervisors, and Students
- No restrictions on data access

---

### 2. **HTE Admin** (hte_admin)
**Host Training Establishment Administrator - Manages their organization**

#### Access Rights:
- ✅ Manage users within their HTE organization
- ✅ Create and manage Coordinators (linked to their HTE)
- ✅ View students assigned to their HTE
- ✅ Manage offices within their HTE
- ✅ View and manage tasks for their HTE students
- ✅ View and manage evaluations for their HTE students
- ✅ View attendance records for their HTE students
- ✅ Full access to Part I (Supervisor section) of evaluations
- ✅ Full access to Part II (Coordinator section) of evaluations

#### Data Scope:
- **Users**: Only coordinators they created (NOT supervisors)
- **Students**: Only students assigned to their HTE
- **Offices**: Only offices in their HTE
- **Tasks**: Only tasks for their HTE students
- **Evaluations**: Only evaluations for their HTE students

#### Key Features:
- Has `created_by_hte_admin` field to track their created users
- Can see HTE-specific dashboard statistics
- Cannot see data from other HTEs

---

### 3. **Coordinator** (coordinator)
**OJT Coordinator - Manages students and completes Part II of evaluations**

#### Access Rights:
- ✅ View students assigned to them (by name matching in coordinator_fname)
- ✅ View student personal, school, and OJT information (READ ONLY)
- ✅ View tasks assigned to their students (READ ONLY)
- ✅ View attendance records for their students (READ ONLY)
- ✅ **VIEW ONLY** Part I (Supervisor section) of evaluations
- ✅ **FULL ACCESS** to Part II (Coordinator section) of evaluations
- ✅ View reports for their students
- ❌ **NO ACCESS** to manage offices

#### Data Scope:
- **Students**: Only students where `ojt_infomation.coordinator_fname` matches their name
- **Tasks**: Only tasks for their assigned students (view only)
- **Evaluations**: Only evaluations for their assigned students
- **Attendance**: Only attendance for their assigned students (view only)
- **Offices**: No access

#### Evaluation Access:
**Part I (Supervisor Section) - VIEW ONLY:**
- Can see all 20 criteria ratings
- Can see strengths, weaknesses, comments
- Can see total points
- **CANNOT EDIT** any Part I fields

**Part II (Coordinator Section) - FULL ACCESS:**
- Can input In-Plant Performance (60%)
- Can input Coordinator Appraisal (40%)
- Can calculate and input Final Grade (100%)
- Can add coordinator comments

#### Key Features:
- Has `coordinator_id` field linking them to their HTE Admin
- Student assignment based on name matching in `ojt_infomation.coordinator_fname`
- Completes the final grading (Part II) of evaluations

---

### 4. **Supervisor** (supervisor)
**Training Supervisor - Evaluates students on-site**

#### Access Rights:
- ✅ View students assigned to them (by name matching in supervisor_fname)
- ✅ **FULL ACCESS** to student personal, school, and OJT information (can edit)
- ✅ Create and manage tasks for their students
- ✅ Mark tasks as complete/incomplete
- ✅ View and manage attendance/DTR for their students
- ✅ **FULL ACCESS** to Part I (Supervisor section) of evaluations
- ✅ **VIEW ONLY** Part II (Coordinator section) of evaluations
- ✅ Complete Training Supervisor's Feedback Form

#### Data Scope:
- **Students**: Only students where `ojt_infomation.supervisor_fname` matches their name
- **Student Info**: Full edit access to personal, school, and OJT information
- **Tasks**: Only tasks they created for their students (can create, edit, delete, mark complete)
- **Evaluations**: Only evaluations for their assigned students
- **Attendance**: Only attendance for their assigned students

#### Evaluation Access:
**Part I (Supervisor Section) - FULL ACCESS:**
- Rate students on 20 criteria (1-5 scale):
  - **Attendance & Punctuality** (3 criteria)
  - **Performance** (8 criteria)
  - **General Attitude** (9 criteria)
- Input strengths, weaknesses, comments
- System calculates total points automatically
- Complete Training Supervisor's Feedback Form (7 criteria with SA/A/N/D/SD scale)

**Part II (Coordinator Section) - VIEW ONLY:**
- Can see coordinator's performance percentages
- Can see final grade
- Can see coordinator comments
- **CANNOT EDIT** any Part II fields

#### Key Features:
- Has `assigned_by` field linking them to their HTE Admin
- Student assignment based on name matching in `ojt_infomation.supervisor_fname`
- Primary evaluator for day-to-day student performance

---

### 5. **OJT Student** (ojt)
**Student undergoing internship**

#### Access Rights:
- ✅ View their own personal information
- ✅ Edit their own personal information (with approval)
- ✅ View their own school information
- ✅ View their own OJT information
- ✅ View tasks assigned to them (READ ONLY)
- ❌ **CANNOT** mark tasks as complete (only supervisor can)
- ✅ View their own attendance/DTR records
- ✅ View their own evaluations (READ ONLY)
- ✅ Submit feedback about their OJT experience

#### Data Scope:
- **Personal Data**: Only their own data
- **Tasks**: Only tasks assigned to them (view only, cannot mark complete)
- **Evaluations**: Only their own evaluations (view only)
- **Attendance**: Only their own attendance records

#### Key Features:
- Cannot edit evaluations
- Can see both Part I and Part II of their evaluations
- Can track their OJT progress (hours, tasks, attendance)

---

## Evaluation Data Flow

### Step 1: Supervisor Creates Part I
```
Supervisor logs in
→ Views their assigned students
→ Clicks "Create Evaluation" for a student
→ Sees Part I (editable) and Part II (view only/empty)
→ Rates student on 20 criteria (1-5 scale)
→ Fills strengths, weaknesses, comments
→ Completes feedback form
→ Submits evaluation
→ Part I data saved with supervisor_id and timestamp
```

### Step 2: Coordinator Completes Part II
```
Coordinator logs in
→ Views their assigned students
→ Opens existing evaluation or creates new one
→ Sees Part I (view only/filled by supervisor)
→ Sees Part II (editable)
→ Inputs In-Plant Performance (60%)
→ Inputs Coordinator Appraisal (40%)
→ Calculates Final Grade (100%)
→ Adds coordinator comments
→ Submits evaluation
→ Part II data saved with coordinator_id and timestamp
```

### Step 3: Student Views Evaluation
```
Student logs in
→ Views "My Evaluation"
→ Sees complete evaluation (Part I + Part II)
→ Can see all ratings and comments
→ Cannot edit anything
```

---

## Database Relationships

### Users Table
```
- id (primary key)
- name
- email
- password
- role_id (foreign key to roles)
- assigned_by (foreign key to users - for supervisors)
- coordinator_id (foreign key to users - for coordinators)
- created_by_hte_admin (foreign key to users - for HTE created users)
```

### Personal Information Table
```
- student_id (primary key)
- fname, lname, mname
- Other personal details
```

### OJT Information Table
```
- ojt_id (primary key)
- student_id (foreign key)
- supervisor_fname (matches supervisor's name)
- coordinator_fname (matches coordinator's name)
- hte_name (HTE organization name)
- assigned_office
- ojt_start_date, ojt_end_date
- hours_rendered, required_ojt_hours
- ojt_status
```

### Evaluations Table
```
- id (primary key)
- student_id (foreign key)
- ojt_id (foreign key)
- evaluator_id (who created the record)
- evaluation_date

PART I (Supervisor):
- part1_reports_on_time (1-5)
- part1_reports_regularly (1-5)
- ... (18 more criteria)
- part1_total_points (calculated)
- part1_strengths (text)
- part1_weaknesses (text)
- part1_comments (text)
- part1_evaluator_id (supervisor who filled Part I)
- part1_submitted_at (timestamp)

PART II (Coordinator):
- part2_in_plant_performance (60%)
- part2_coordinator_appraisal (40%)
- part2_final_grade (100%)
- part2_comments (text)
- part2_evaluator_id (coordinator who filled Part II)
- part2_submitted_at (timestamp)

FEEDBACK FORM:
- feedback_supervisor_name
- feedback_department
- feedback_monitoring_date
- feedback_punctual (SA/A/N/D/SD)
- ... (6 more criteria)
- feedback_problems (text)
- feedback_concerns (text)
```

---

## Access Control Summary Table

| Feature | Super Admin | HTE Admin | Coordinator | Supervisor | Student |
|---------|-------------|-----------|-------------|------------|---------|
| View All Students | ✅ | HTE Only | Assigned Only | Assigned Only | Self Only |
| Edit Student Info | ✅ | ✅ | ❌ View Only | ✅ Full Access | Self (Pending) |
| Create Tasks | ✅ | ✅ | ❌ View Only | ✅ | ❌ |
| Mark Tasks Complete | ✅ | ✅ | ❌ | ✅ | ❌ |
| View Tasks | ✅ | HTE Only | 👁️ View Only | ✅ Full Access | 👁️ View Self |
| Manage Attendance | ✅ | ✅ | 👁️ View Only | ✅ | 👁️ View Self |
| Part I Evaluation | ✅ Edit | ✅ Edit | 👁️ View Only | ✅ Edit | 👁️ View Self |
| Part II Evaluation | ✅ Edit | ✅ Edit | ✅ Edit | 👁️ View Only | 👁️ View Self |
| Manage Users | ✅ | Coordinators Only | ❌ | ❌ | ❌ |
| Manage Offices | ✅ | ✅ | ❌ | ❌ | ❌ |

---

## Seeder Requirements

### 1. Roles Seeder
```php
- super_admin (level 1)
- hte_admin (level 2)
- coordinator (level 3)
- supervisor (level 4)
- ojt (level 5)
```

### 2. Users Seeder
```php
Super Admin:
- email: admin@csucc.edu.ph
- role: super_admin

HTE Admin (Example):
- email: hte@company.com
- role: hte_admin
- name: "Company HTE Admin"

Coordinator (Example):
- email: coordinator@csucc.edu.ph
- role: coordinator
- name: "John Coordinator"
- coordinator_id: (HTE Admin ID)

Supervisor (Example):
- email: supervisor@company.com
- role: supervisor
- name: "Jane Supervisor"
- assigned_by: (HTE Admin ID)

Student (Example):
- email: student@csucc.edu.ph
- role: ojt
- name: "Student Name"
```

### 3. Sample Data Seeder
```php
- Personal Information (students)
- School Information (students)
- OJT Information (with supervisor_fname and coordinator_fname matching)
- Offices (assigned to HTE)
- Tasks (created by supervisors)
- Sample Evaluations (with Part I and Part II data)
```

---

## Testing Checklist

### Super Admin Tests:
- [ ] Can view all students
- [ ] Can create/edit/delete any user
- [ ] Can edit both Part I and Part II of evaluations
- [ ] Can see all system data

### HTE Admin Tests:
- [ ] Can only see their HTE's data
- [ ] Can create coordinators and supervisors
- [ ] Can manage their HTE's offices
- [ ] Can view evaluations for their HTE students

### Coordinator Tests:
- [ ] Can only see students assigned to them (name match)
- [ ] Can VIEW Part I but cannot edit
- [ ] Can EDIT Part II fully
- [ ] Cannot see other coordinators' students

### Supervisor Tests:
- [ ] Can only see students assigned to them (name match)
- [ ] Can EDIT Part I fully
- [ ] Can VIEW Part II but cannot edit
- [ ] Can create tasks for their students
- [ ] Can manage attendance for their students

### Student Tests:
- [ ] Can only see their own data
- [ ] Can view their evaluations (both parts) but cannot edit
- [ ] Can mark tasks as complete
- [ ] Can view their attendance

---

This breakdown should help you understand the complete data flow and relationships before doing a fresh migration!
