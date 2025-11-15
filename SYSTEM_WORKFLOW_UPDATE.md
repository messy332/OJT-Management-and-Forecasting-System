# OJT Monitoring System - Workflow Update

## Date: November 16, 2025

## Overview
This document outlines the updated workflow and access control structure for the OJT Monitoring System.

## Key Changes

### 1. Task and Evaluation Management Location
- **New Route**: `/students/ojt/action`
- **Purpose**: Centralized location for managing tasks and evaluations
- **Access**: Admin and Supervisors (full CRUD), Coordinators (view-only), Students (view-only)

### 2. Role-Based Permissions

#### **Coordinator Role**
- **Company/Office Management**: Full CRUD access
  - Add new companies/offices
  - Update company/office information
  - Assign students to companies
  - Manage supervisor assignments
- **Student Management**: Full CRUD access
- **Tasks**: View-only access
- **Evaluations**: View-only access
- **Attendance**: View and approve leave requests

#### **Student Role**
- **Tasks**: View-only access
  - Can view assigned tasks
  - Can submit task requirements/attachments
  - Can update task progress/status
  - Cannot create, edit, or delete tasks
- **Evaluations**: View-only access
  - Can view their evaluation results
  - Can see feedback from supervisors
  - Cannot create or modify evaluations
- **Attendance**: Can check-in/check-out and view their own records
- **Profile**: Can update personal information

#### **Supervisor Role**
- **Tasks**: Full CRUD access for their assigned students
- **Evaluations**: Full CRUD access for their assigned students
- **Attendance**: Can verify and approve attendance for their students
- **Students**: View and monitor assigned students

#### **Admin Role**
- **Full System Access**: Can override all actions
- **Tasks**: Full CRUD access for all students
- **Evaluations**: Full CRUD access for all students
- **Companies/Offices**: Full CRUD access
- **Users**: Full CRUD access
- **System Settings**: Full access

## Route Structure

### Task Management Routes
```
GET  /students/ojt/action/tasks              - List all tasks (filtered by role)
GET  /students/ojt/action/tasks/create       - Create task form (Admin/Supervisor only)
POST /students/ojt/action/tasks              - Store new task (Admin/Supervisor only)
GET  /students/ojt/action/tasks/{id}         - View task details
GET  /students/ojt/action/tasks/{id}/edit    - Edit task form (Admin/Supervisor only)
PUT  /students/ojt/action/tasks/{id}         - Update task (Admin/Supervisor only)
DELETE /students/ojt/action/tasks/{id}       - Delete task (Admin/Supervisor only)
POST /students/ojt/action/tasks/{id}/submit  - Submit task requirement (Student only)
```

### Evaluation Management Routes
```
GET  /students/ojt/action/evaluations              - List all evaluations (filtered by role)
GET  /students/ojt/action/evaluations/create       - Create evaluation form (Admin/Supervisor only)
POST /students/ojt/action/evaluations              - Store new evaluation (Admin/Supervisor only)
GET  /students/ojt/action/evaluations/{id}         - View evaluation details
GET  /students/ojt/action/evaluations/{id}/edit    - Edit evaluation form (Admin/Supervisor only)
PUT  /students/ojt/action/evaluations/{id}         - Update evaluation (Admin/Supervisor only)
DELETE /students/ojt/action/evaluations/{id}       - Delete evaluation (Admin/Supervisor only)
```

### Company/Office Management Routes (Coordinator Access)
```
GET  /coordinator/companies                  - List all companies
GET  /coordinator/companies/create           - Create company form
POST /coordinator/companies                  - Store new company
GET  /coordinator/companies/{id}/edit        - Edit company form
PUT  /coordinator/companies/{id}             - Update company
DELETE /coordinator/companies/{id}           - Delete company
```

## Implementation Checklist

- [ ] Create new route group for `/students/ojt/action`
- [ ] Move task management to new route structure
- [ ] Move evaluation management to new route structure
- [ ] Update coordinator routes for company management
- [ ] Create middleware for role-based access control
- [ ] Update views to reflect new permissions
- [ ] Add student task submission functionality
- [ ] Update navigation menus
- [ ] Test all role-based access controls
- [ ] Update documentation

## Security Considerations

1. **Middleware Protection**: All routes must be protected by appropriate middleware
2. **Data Filtering**: Users should only see data relevant to their role
3. **Action Logging**: All CRUD operations should be logged for audit purposes
4. **Validation**: Strict input validation on all forms
5. **Authorization Checks**: Double-check permissions in controllers

## User Experience Improvements

1. **Clear Navigation**: Role-specific navigation menus
2. **Contextual Actions**: Show only available actions based on role
3. **Status Indicators**: Clear visual indicators for task/evaluation status
4. **Notifications**: Real-time notifications for task assignments and evaluations
5. **Mobile Responsive**: Ensure all interfaces work on mobile devices

## Next Steps

1. Implement route changes
2. Update controllers with new logic
3. Create/update views for new structure
4. Test with different user roles
5. Deploy to staging environment
6. Conduct user acceptance testing
7. Deploy to production
