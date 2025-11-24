<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DemoController extends Controller
{
    public function index()
    {
        $roles = [
            [
                'name' => 'OJT Student',
                'icon' => 'user-graduate',
                'color' => 'blue',
                'description' => 'Track attendance, complete tasks, and view evaluations',
                'features' => [
                    'Check-in/Check-out attendance tracking',
                    'View and update assigned tasks',
                    'Access performance evaluations',
                    'View announcements and updates',
                    'Print DTR (Daily Time Record)',
                    'Submit attendance requests'
                ],
                'demo_steps' => [
                    ['title' => 'Dashboard Overview', 'description' => 'View your OJT progress, attendance summary, and pending tasks'],
                    ['title' => 'Attendance Management', 'description' => 'Check-in when you arrive and check-out when you leave'],
                    ['title' => 'Task Completion', 'description' => 'View assigned tasks and mark them as complete'],
                    ['title' => 'View Evaluations', 'description' => 'Access your performance evaluations from supervisors']
                ]
            ],
            [
                'name' => 'Coordinator',
                'icon' => 'user-tie',
                'color' => 'green',
                'description' => 'Manage students, offices, and monitor overall progress',
                'features' => [
                    'Full student management (CRUD operations)',
                    'Office and company management',
                    'Monitor all attendance records',
                    'View all tasks and evaluations',
                    'Approve/reject leave requests',
                    'Generate comprehensive reports',
                    'Assign students to offices',
                    'Update OJT status'
                ],
                'demo_steps' => [
                    ['title' => 'Student Management', 'description' => 'Add, edit, and manage student information across personal, school, and OJT tabs'],
                    ['title' => 'Office Management', 'description' => 'Create and manage partner offices and companies'],
                    ['title' => 'Monitoring Dashboard', 'description' => 'View real-time statistics and student progress'],
                    ['title' => 'Reports Generation', 'description' => 'Export comprehensive reports for analysis']
                ]
            ],
            [
                'name' => 'Supervisor',
                'icon' => 'user-check',
                'color' => 'purple',
                'description' => 'Supervise assigned students and manage their daily activities',
                'features' => [
                    'View assigned students',
                    'Approve/edit attendance records',
                    'Create and assign tasks',
                    'Conduct performance evaluations',
                    'Add manual attendance entries',
                    'Generate student reports',
                    'Post announcements'
                ],
                'demo_steps' => [
                    ['title' => 'Student Overview', 'description' => 'View all students assigned to your office'],
                    ['title' => 'Attendance Management', 'description' => 'Approve, edit, or add manual attendance records'],
                    ['title' => 'Task Assignment', 'description' => 'Create tasks and assign them to students'],
                    ['title' => 'Performance Evaluation', 'description' => 'Evaluate student performance and provide feedback']
                ]
            ],
            [
                'name' => 'HTE Admin',
                'icon' => 'building',
                'color' => 'indigo',
                'description' => 'Manage offices, students, and coordinators for your institution',
                'features' => [
                    'Manage institution offices',
                    'View and manage students',
                    'Assign coordinators',
                    'Monitor office capacity',
                    'Track student progress',
                    'Generate institution reports',
                    'Manage tasks and evaluations'
                ],
                'demo_steps' => [
                    ['title' => 'Office Management', 'description' => 'Create and manage offices within your institution'],
                    ['title' => 'Student Overview', 'description' => 'View all students assigned to your institution'],
                    ['title' => 'Coordinator Assignment', 'description' => 'Assign and manage coordinators for offices'],
                    ['title' => 'Progress Monitoring', 'description' => 'Track student progress and generate reports']
                ]
            ],
            [
                'name' => 'Super Admin',
                'icon' => 'user-shield',
                'color' => 'red',
                'description' => 'Complete system control with all administrative privileges',
                'features' => [
                    'User management (all roles)',
                    'Full access to all features',
                    'System-wide attendance management',
                    'Override capabilities',
                    'Manage all tasks and evaluations',
                    'Office and company management',
                    'Announcement management',
                    'View override history',
                    'Export all data'
                ],
                'demo_steps' => [
                    ['title' => 'User Management', 'description' => 'Create and manage users with different roles'],
                    ['title' => 'System Overview', 'description' => 'Monitor all activities across the entire system'],
                    ['title' => 'Administrative Controls', 'description' => 'Access advanced features and override capabilities'],
                    ['title' => 'Data Management', 'description' => 'Export and analyze system-wide data']
                ]
            ]
        ];

        return view('demo.index', compact('roles'));
    }

    public function roleDemo($role)
    {
        $demoData = $this->getRoleDemoData($role);
        
        if (!$demoData) {
            abort(404);
        }

        return view('demo.role', compact('demoData', 'role'));
    }

    private function getRoleDemoData($role)
    {
        $demos = [
            'student' => [
                'name' => 'OJT Student',
                'screenshots' => [
                    ['title' => 'Dashboard', 'description' => 'Your personalized dashboard showing attendance, tasks, and evaluations', 'route' => 'ojt.dashboard'],
                    ['title' => 'Attendance', 'description' => 'Check-in and check-out with real-time tracking', 'route' => 'ojt.attendance'],
                    ['title' => 'Tasks', 'description' => 'View and complete assigned tasks', 'route' => 'ojt.tasks'],
                    ['title' => 'Print DTR', 'description' => 'Generate and print your Daily Time Record for submission', 'route' => 'reports.profile'],
                    ['title' => 'Evaluations', 'description' => 'Access your performance evaluations', 'route' => 'ojt.evaluation']
                ]
            ],
            'coordinator' => [
                'name' => 'Coordinator',
                'screenshots' => [
                    ['title' => 'Dashboard', 'description' => 'Comprehensive overview of all students and activities', 'route' => 'coordinator.dashboard'],
                    ['title' => 'Student Management', 'description' => 'Full CRUD operations for student records', 'route' => 'coordinator.students'],
                    ['title' => 'Office Management', 'description' => 'Manage partner offices and companies', 'route' => 'coordinator.offices'],
                    ['title' => 'Manage Tasks', 'description' => 'Create, assign, and monitor student tasks', 'route' => 'coordinator.tasks'],
                    ['title' => 'Attendance Monitoring', 'description' => 'Track and manage student attendance records', 'route' => 'coordinator.attendance']
                ]
            ],
            'supervisor' => [
                'name' => 'Supervisor',
                'screenshots' => [
                    ['title' => 'Dashboard', 'description' => 'Overview of your assigned students', 'route' => 'supervisor.dashboard'],
                    ['title' => 'Students', 'description' => 'View and manage assigned students', 'route' => 'supervisor.students'],
                    ['title' => 'Attendance', 'description' => 'Approve and manage attendance records', 'route' => 'supervisor.attendance'],
                    ['title' => 'Tasks', 'description' => 'Create and assign tasks to students', 'route' => 'supervisor.tasks'],
                    ['title' => 'Evaluations', 'description' => 'Conduct performance evaluations', 'route' => 'supervisor.evaluations']
                ]
            ],
            'hte' => [
                'name' => 'HTE Admin',
                'screenshots' => [
                    ['title' => 'Dashboard', 'description' => 'Overview of your institution activities', 'route' => 'hte.dashboard'],
                    ['title' => 'Office Management', 'description' => 'Manage offices within your institution', 'route' => 'hte.offices'],
                    ['title' => 'Students', 'description' => 'View and manage institution students', 'route' => 'hte.students'],
                    ['title' => 'Tasks', 'description' => 'Monitor and manage student tasks', 'route' => 'hte.tasks']
                ]
            ],
            'admin' => [
                'name' => 'Super Admin',
                'screenshots' => [
                    ['title' => 'Dashboard', 'description' => 'System-wide overview and statistics', 'route' => 'admin.dashboard'],
                    ['title' => 'User Management', 'description' => 'Create and manage all system users', 'route' => 'admin.users'],
                    ['title' => 'Students', 'description' => 'Complete student management', 'route' => 'students.personal.index'],
                    ['title' => 'Attendance', 'description' => 'System-wide attendance management', 'route' => 'admin.attendance'],
                    ['title' => 'Tasks', 'description' => 'View and manage all tasks', 'route' => 'admin.tasks'],
                    ['title' => 'Evaluations', 'description' => 'Access all evaluations', 'route' => 'admin.evaluations']
                ]
            ]
        ];

        return $demos[$role] ?? null;
    }
}
