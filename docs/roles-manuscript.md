# OJT Management System — Role Overview Manuscript

## System Purpose
This system manages the entire On-the-Job Training (OJT) lifecycle — from student enrollment to completion — with five distinct roles working in a clear chain of authority.

## The 5 Roles at a Glance
Super Admin
    └── Coordinator
            └── HTE Admin (Host Training Establishment)
                    └── Supervisor
                            └── Student

## Role 1 — Coordinator
**Who:** School-side OJT coordinator (faculty/staff)
**What they do:**
- Manages and monitors all OJT students under their assignment
- Enrolls students, creates OJT records, and tracks progress
- Reviews attendance, tasks, and evaluations
- Approves or processes leave requests
- Manages company/office assignments
- Generates reports and exports data
- Assigns students to the companies

## Role 2 — HTE Admin (Host Training Establishment Admin)
**Who:** Admin representative from the company/institution hosting the student
**What they do:**
- Creates and manages supervisor accounts under their company
- Manages offices/departments within their establishment
- Monitors student attendance and daily time records (DTR)
- Can override attendance records and OJT statuses
- Assigns tasks to students
- Submits evaluations and feedback on student performance
- Approves students for OJT under their establishment


## Role 3 — Supervisor

**Who:** Direct supervisor of the student at the company

**What they do:**
- Monitors the daily activities and tasks of assigned students
- Views student attendance and DTR
- Evaluates student performance
- Provides feedback on student progress
- Created and managed by the HTE Admin

## Role 4 — Student (OJT Student)
**Who:** The intern/trainee
**What they do:**
- Logs time in/out via QR scanner or web
- Views their own attendance and DTR records
- Tracks OJT hours progress
- Receives and updates assigned tasks
- Submits self-evaluations
- Views feedback from supervisors

## Role 5 — Super Admin
**Who:** System administrator (highest authority)
**What they do:**
- Full access to everything in the system
- Manages all users across all roles
- Oversees all coordinators, HTE admins, supervisors, and students
- System configuration and maintenance
- Can override any record or status in the system

## Quick Reference Table
| Role | Manages | Key Actions |
|---|---|---|
| Super Admin | Everyone | Full system control |
| Coordinator | Students (school side) | Enroll, monitor, report, approve leave |
| HTE Admin | Supervisors + Students (company side) | Create supervisors, manage offices, override DTR |
| Supervisor | Assigned students | Monitor tasks, evaluate, give feedback |
| Student | Themselves | Log attendance, view progress, submit tasks |


## Hierarchy Rule
A user can only manage roles **below** their own level. No role can access or modify data belonging to a higher-level role.

```
Super Admin (Level 4)
Coordinator (Level 3)
Supervisor  (Level 2)
Student     (Level 1)
```
> HTE Admin sits between Coordinator and Supervisor — they operate on the company side while the Coordinator operates on the school side.
---