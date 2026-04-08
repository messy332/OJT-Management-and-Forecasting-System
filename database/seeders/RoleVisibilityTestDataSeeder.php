<?php

namespace Database\Seeders;

use App\Models\Office;
use App\Models\OjtInfomation;
use App\Models\PersonalInformation;
use App\Models\Role;
use App\Models\StudentSupervisorEvaluation;
use App\Models\SupervisorStudentEvaluation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class RoleVisibilityTestDataSeeder extends Seeder
{
    public function run(): void
    {
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $hteRole = Role::where('slug', 'hte_admin')->first();

        if (!$coordinatorRole || !$supervisorRole || !$hteRole) {
            $this->command->warn('RoleVisibilityTestDataSeeder skipped: required roles not found.');
            return;
        }

        $coordinator = User::updateOrCreate(
            ['email' => 'coordinator@gmail.com'],
            [
                'name' => 'Test Coordinator',
                'password' => Hash::make('coordinator_1010'),
                'role_id' => $coordinatorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $supervisor = User::updateOrCreate(
            ['email' => 'supervisor@gmail.com'],
            [
                'name' => 'Test Supervisor',
                'password' => Hash::make('supervisor_1010'),
                'role_id' => $supervisorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $hte = User::updateOrCreate(
            ['email' => 'hte@gmail.com'],
            [
                'name' => 'Test HTE',
                'password' => Hash::make('hte_1010'),
                'role_id' => $hteRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $office = Office::firstOrCreate(
            ['name' => 'Test Office'],
            [
                'address' => 'Test Address',
                'contact_number' => '09123456789',
                'email' => 'test.office@example.com',
                'supervisor_name' => $supervisor->name,
                'status' => 'active',
                'description' => 'Seeded office for role visibility testing',
                'capacity' => 100,
            ]
        );

        $ojtRows = OjtInfomation::orderByDesc('updated_at')->limit(30)->get();
        if ($ojtRows->isEmpty()) {
            $this->command->warn('RoleVisibilityTestDataSeeder: no OJT rows found to link.');
            return;
        }

        foreach ($ojtRows as $ojt) {
            $ojt->company_institution = $supervisor->name;
            $ojt->coordinator_fname = $coordinator->name;
            $ojt->hte_admin_fname = $hte->name;
            $ojt->assigned_office = $ojt->assigned_office ?: $office->name;
            $ojt->save();
        }

        if (Schema::hasTable('supervisor_student_evaluations')) {
            $criteriaKeys = [
                'attendance_1','attendance_2','attendance_3',
                'performance_1','performance_2','performance_3','performance_4','performance_5',
                'performance_6','performance_7','performance_8','performance_9',
            ];

            foreach ($ojtRows->take(10) as $ojt) {
                $profile = PersonalInformation::where('student_id', $ojt->student_id)->first();
                $name = trim(($profile->fname ?? '') . ' ' . ($profile->lname ?? ''));
                $ratings = [];
                foreach ($criteriaKeys as $key) {
                    $ratings[$key] = 4;
                }

                SupervisorStudentEvaluation::updateOrCreate(
                    [
                        'student_id' => $ojt->student_id,
                        'evaluator_user_id' => $supervisor->id,
                    ],
                    [
                        'student_name' => $name ?: $ojt->student_id,
                        'course_year' => 'BSIT / 4th Year',
                        'company_name' => $ojt->company_institution ?: $supervisor->name,
                        'company_address' => $office->address,
                        'semester' => '2nd',
                        'training_hours' => (string) ($ojt->hours_rendered ?? 0),
                        'evaluation_date' => now()->toDateString(),
                        'ratings' => $ratings,
                        'total_points' => array_sum($ratings),
                        'strengths' => 'Consistent work quality.',
                        'weaknesses' => 'Needs minor improvement in speed.',
                        'comments_suggestions' => 'Continue current performance.',
                        'rated_by_name' => $supervisor->name,
                        'status' => 'submitted',
                        'coord_school_year' => '2025-2026',
                        'coord_in_plant_percentage' => 60,
                        'coord_requirements_percentage' => 40,
                        'coord_total_percentage' => 100,
                        'coord_final_grade' => '1.00',
                        'coord_rater_name' => $coordinator->name,
                    ]
                );
            }
        }

        if (Schema::hasTable('student_supervisor_evaluations')) {
            $criteriaKeys = [1, 2, 3, 4, 5, 6, 7];

            foreach ($ojtRows->take(10) as $ojt) {
                $profile = PersonalInformation::where('student_id', $ojt->student_id)->first();
                $name = trim(($profile->fname ?? '') . ' ' . ($profile->lname ?? ''));
                $ratings = [];
                foreach ($criteriaKeys as $key) {
                    $ratings[$key] = 4;
                }

                StudentSupervisorEvaluation::updateOrCreate(
                    [
                        'student_id' => $ojt->student_id,
                        'submitted_by_user_id' => $supervisor->id,
                    ],
                    [
                        'student_name' => $name ?: $ojt->student_id,
                        'course' => 'BSIT',
                        'year_level' => '4th Year',
                        'company_name' => $ojt->company_institution ?: $supervisor->name,
                        'department' => 'IT Department',
                        'monitoring_date' => now()->toDateString(),
                        'ratings' => $ratings,
                        'problems_met' => 'No major issues.',
                        'other_concerns' => 'N/A',
                        'signature_name' => 'Seed Test User',
                        'status' => 'submitted',
                    ]
                );
            }
        }

        $this->command->info('RoleVisibilityTestDataSeeder: test role visibility data prepared.');
        $this->command->info('HTE test account: hte@gmail.com / hte_1010');
    }
}

