<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function manageVideos()
    {
        $roles = ['student', 'coordinator', 'supervisor', 'hte', 'admin'];
        $videos = [];
        foreach ($roles as $role) {
            $path = public_path('videos/demo/' . $role . '.mp4');
            $videos[$role] = file_exists($path) ? asset('videos/demo/' . $role . '.mp4') : null;
        }
        return view('demo.manage-videos', compact('videos', 'roles'));
    }

    public function uploadVideo(Request $request)
    {
        $request->validate([
            'role' => 'required|in:student,coordinator,supervisor,hte,admin',
            'video' => 'required|file|mimetypes:video/mp4,video/webm,video/ogg|max:204800', // 200MB max
        ]);

        $role = $request->input('role');
        $dir = public_path('videos/demo');

        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $request->file('video')->move($dir, $role . '.mp4');

        return back()->with('success', ucfirst($role) . ' demo video uploaded successfully.');
    }

    public function deleteVideo($role)
    {
        $allowed = ['student', 'coordinator', 'supervisor', 'hte', 'admin'];
        if (!in_array($role, $allowed)) {
            abort(404);
        }

        $path = public_path('videos/demo/' . $role . '.mp4');
        if (file_exists($path)) {
            unlink($path);
        }

        return back()->with('success', ucfirst($role) . ' demo video deleted.');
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
                    ['title' => 'Print DTR', 'description' => 'Generate and print your Daily Time Record for submission', 'route' => 'reports.profile']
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
                    ['title' => 'Manage Offices', 'description' => 'Manage office information and settings', 'route' => 'supervisor.offices']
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
                'name' => 'HTEs',
                'screenshots' => [
                    ['title' => 'Dashboard', 'description' => 'System-wide overview and statistics', 'route' => 'admin.dashboard'],
                    ['title' => 'Office Management', 'description' => 'Manage all offices and companies in the system', 'route' => 'admin.offices'],
                    ['title' => 'Students', 'description' => 'Complete student management', 'route' => 'students.personal.index'],
                    ['title' => 'Attendance', 'description' => 'System-wide attendance management', 'route' => 'admin.attendance'],
                    ['title' => 'Tasks', 'description' => 'View and manage all tasks', 'route' => 'admin.tasks']
                ]
            ]
        ];

        return $demos[$role] ?? null;
    }
}
