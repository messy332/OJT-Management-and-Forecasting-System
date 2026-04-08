<?php

namespace Database\Seeders;

use App\Models\Office;
use App\Models\OjtInfomation;
use App\Models\PersonalInformation;
use App\Models\Role;
use App\Models\SchoolInformation;
use App\Models\StudentSupervisorEvaluation;
use App\Models\SupervisorStudentEvaluation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class BackfillStudentRecordsWithMoaAndEvaluationsSeeder extends Seeder
{
    private const SAMPLE_MOA_FILE = 'OMNIBUS CSU-OJT-MOA-with-revision-1.0.docx';
    private const SAMPLE_MOA_SOURCE = 'database/seeders/samples/OMNIBUS CSU-OJT-MOA-with-revision-1.0.docx';
    private const SAMPLE_MOA_STORAGE_PATH = 'moa/samples/OMNIBUS CSU-OJT-MOA-with-revision-1.0.docx';

    public function run(): void
    {
        [$coordinator, $supervisor, $hteAdmin] = $this->ensureTestAccounts();
        $office = $this->ensureTestOffice($supervisor, $hteAdmin);

        if (!$coordinator || !$supervisor || !$hteAdmin) {
            $this->command?->error('Required test accounts are missing. Seed roles and admin users first.');
            return;
        }

        $moaPublished = $this->publishSampleMoa();

        $updatedOjt = 0;
        $studentSupervisorAligned = 0;
        $supervisorStudentAligned = 0;
        $legacyEvaluationAligned = 0;

        $canSeedStudentSupervisor = Schema::hasTable('student_supervisor_evaluations');
        $canSeedSupervisorStudent = Schema::hasTable('supervisor_student_evaluations');
        $hasLegacyEvaluationTable = Schema::hasTable('evaluations');
        $legacyColumns = $hasLegacyEvaluationTable ? Schema::getColumnListing('evaluations') : [];

        OjtInfomation::orderBy('ojt_id')->chunk(100, function ($rows) use (
            $coordinator,
            $supervisor,
            $hteAdmin,
            $office,
            $moaPublished,
            $canSeedStudentSupervisor,
            $canSeedSupervisorStudent,
            $hasLegacyEvaluationTable,
            $legacyColumns,
            &$updatedOjt,
            &$studentSupervisorAligned,
            &$supervisorStudentAligned,
            &$legacyEvaluationAligned
        ) {
            foreach ($rows as $ojt) {
                $profile = PersonalInformation::where('student_id', $ojt->student_id)->first();
                $school = SchoolInformation::where('student_id', $ojt->student_id)->first();

                if ($this->alignOjtRecord($ojt, $coordinator->name, $supervisor->name, $hteAdmin->name, $office?->name, $moaPublished)) {
                    $updatedOjt++;
                }

                if ($canSeedStudentSupervisor) {
                    $studentSupervisorAligned += $this->syncStudentSupervisorEvaluations($ojt, $profile, $school, $supervisor);
                }

                if ($canSeedSupervisorStudent) {
                    $supervisorStudentAligned += $this->syncSupervisorStudentEvaluations($ojt, $profile, $school, $supervisor, $coordinator);
                }

                if ($hasLegacyEvaluationTable) {
                    $legacyEvaluationAligned += $this->syncLegacyEvaluations($ojt, $supervisor->id, $coordinator->id, $legacyColumns);
                }
            }
        });

        $this->command?->info("Aligned OJT assignment rows: {$updatedOjt}");
        $this->command?->info("Aligned student_supervisor evaluation rows: {$studentSupervisorAligned}");
        $this->command?->info("Aligned supervisor_student evaluation rows: {$supervisorStudentAligned}");
        $this->command?->info("Aligned legacy evaluations rows: {$legacyEvaluationAligned}");
    }

    private function ensureTestAccounts(): array
    {
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $hteRole = Role::where('slug', 'hte_admin')->first();

        if (!$coordinatorRole || !$supervisorRole || !$hteRole) {
            return [null, null, null];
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

        $hteAdmin = User::updateOrCreate(
            ['email' => 'hte@gmail.com'],
            [
                'name' => 'Test HTE',
                'password' => Hash::make('hte_1010'),
                'role_id' => $hteRole->id,
                'coordinator_id' => $coordinator->id,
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
                'created_by_hte_admin_id' => $hteAdmin->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        return [$coordinator, $supervisor, $hteAdmin];
    }

    private function ensureTestOffice(User $supervisor, User $hteAdmin): ?Office
    {
        if (!Schema::hasTable('offices')) {
            return null;
        }

        return Office::updateOrCreate(
            ['name' => 'Test Office'],
            [
                'address' => 'Test Address',
                'contact_number' => '09123456789',
                'email' => 'test.office@example.com',
                'supervisor_name' => $supervisor->name,
                'status' => 'active',
                'description' => 'Default seeded office for aligned student assignments',
                'capacity' => 100,
                'created_by_hte_admin_id' => $hteAdmin->id,
            ]
        );
    }

    private function publishSampleMoa(): bool
    {
        $source = base_path(self::SAMPLE_MOA_SOURCE);
        $destination = storage_path('app/public/' . self::SAMPLE_MOA_STORAGE_PATH);
        $destinationDir = dirname($destination);

        if (!File::exists($source)) {
            $this->command?->warn('Sample MOA file not found at: ' . self::SAMPLE_MOA_SOURCE);
            return false;
        }

        if (!File::exists($destinationDir)) {
            File::makeDirectory($destinationDir, 0755, true);
        }

        File::copy($source, $destination);
        return true;
    }

    private function alignOjtRecord(
        OjtInfomation $ojt,
        string $coordinatorName,
        string $supervisorName,
        string $hteAdminName,
        ?string $defaultOffice,
        bool $moaPublished
    ): bool {
        $dirty = false;

        if ($ojt->coordinator_fname !== $coordinatorName) {
            $ojt->coordinator_fname = $coordinatorName;
            $dirty = true;
        }

        if ($ojt->company_institution !== $supervisorName) {
            $ojt->company_institution = $supervisorName;
            $dirty = true;
        }

        if ($ojt->hte_admin_fname !== $hteAdminName) {
            $ojt->hte_admin_fname = $hteAdminName;
            $dirty = true;
        }

        if (empty($ojt->assigned_office) && $defaultOffice) {
            $ojt->assigned_office = $defaultOffice;
            $dirty = true;
        }

        if ($moaPublished) {
            if ($ojt->memo_attachment_path !== self::SAMPLE_MOA_STORAGE_PATH) {
                $ojt->memo_attachment_path = self::SAMPLE_MOA_STORAGE_PATH;
                $dirty = true;
            }

            if ($ojt->memo_attachment_name !== self::SAMPLE_MOA_FILE) {
                $ojt->memo_attachment_name = self::SAMPLE_MOA_FILE;
                $dirty = true;
            }
        }

        if ($dirty) {
            $ojt->save();
        }

        return $dirty;
    }

    private function syncStudentSupervisorEvaluations(
        OjtInfomation $ojt,
        ?PersonalInformation $profile,
        ?SchoolInformation $school,
        User $supervisor
    ): int {
        $ratings = [
            1 => 4,
            2 => 4,
            3 => 4,
            4 => 4,
            5 => 4,
            6 => 4,
            7 => 4,
        ];

        $payload = [
            'student_name' => $this->resolveStudentName($ojt->student_id, $profile),
            'course' => $school->course ?? 'BSIT',
            'year_level' => (string) ($school->year_level ?? '4th Year'),
            'company_name' => $supervisor->name,
            'department' => $school->department ?? 'College of Information Technology',
            'monitoring_date' => now()->toDateString(),
            'ratings' => json_encode($ratings),
            'problems_met' => 'No major issues reported.',
            'other_concerns' => 'N/A',
            'signature_name' => $supervisor->name,
            'submitted_by_user_id' => $supervisor->id,
            'status' => 'submitted',
            'updated_at' => now(),
        ];

        $updated = DB::table('student_supervisor_evaluations')
            ->where('student_id', $ojt->student_id)
            ->update($payload);

        if ($updated > 0) {
            return $updated;
        }

        StudentSupervisorEvaluation::create(array_merge($payload, [
            'student_id' => $ojt->student_id,
            'ratings' => $ratings,
            'created_at' => now(),
        ]));

        return 1;
    }

    private function syncSupervisorStudentEvaluations(
        OjtInfomation $ojt,
        ?PersonalInformation $profile,
        ?SchoolInformation $school,
        User $supervisor,
        User $coordinator
    ): int {
        $ratings = [
            'attendance_1' => 4,
            'attendance_2' => 4,
            'attendance_3' => 4,
            'performance_1' => 4,
            'performance_2' => 4,
            'performance_3' => 4,
            'performance_4' => 4,
            'performance_5' => 4,
            'performance_6' => 4,
            'performance_7' => 4,
            'performance_8' => 4,
            'performance_9' => 4,
        ];

        $course = trim((string) ($school->course ?? 'BSIT'));
        $yearLevel = trim((string) ($school->year_level ?? '4th Year'));
        $courseYear = trim($course . ($yearLevel !== '' ? ' / ' . $yearLevel : ''));

        $payload = [
            'student_name' => $this->resolveStudentName($ojt->student_id, $profile),
            'course_year' => $courseYear,
            'company_name' => $supervisor->name,
            'company_address' => $ojt->assigned_office ?: 'Test Office',
            'semester' => (string) ($school->semester ?? '2nd'),
            'training_hours' => (string) ($ojt->hours_rendered ?? 0),
            'evaluation_date' => now()->toDateString(),
            'ratings' => json_encode($ratings),
            'total_points' => array_sum($ratings),
            'strengths' => 'Shows consistent performance and professionalism.',
            'weaknesses' => 'Needs minor improvement in speed and communication.',
            'comments_suggestions' => 'Continue good performance and keep improving.',
            'rated_by_name' => $supervisor->name,
            'evaluator_user_id' => $supervisor->id,
            'status' => 'submitted',
            'coord_school_year' => (string) ($school->academic_year ?? '2025-2026'),
            'coord_in_plant_percentage' => 60,
            'coord_requirements_percentage' => 40,
            'coord_total_percentage' => 100,
            'coord_final_grade' => '1.00',
            'coord_rater_name' => $coordinator->name,
            'updated_at' => now(),
        ];

        $updated = DB::table('supervisor_student_evaluations')
            ->where('student_id', $ojt->student_id)
            ->update($payload);

        if ($updated > 0) {
            return $updated;
        }

        SupervisorStudentEvaluation::create(array_merge($payload, [
            'student_id' => $ojt->student_id,
            'ratings' => $ratings,
            'created_at' => now(),
        ]));

        return 1;
    }

    private function syncLegacyEvaluations(
        OjtInfomation $ojt,
        int $supervisorUserId,
        int $coordinatorUserId,
        array $columns
    ): int {
        $payload = [];

        $this->setIfColumnExists($payload, $columns, 'student_id', $ojt->student_id);
        $this->setIfColumnExists($payload, $columns, 'ojt_id', $ojt->ojt_id);
        $this->setIfColumnExists($payload, $columns, 'evaluator_id', $supervisorUserId);
        $this->setIfColumnExists($payload, $columns, 'evaluation_date', now()->toDateString());
        $this->setIfColumnExists($payload, $columns, 'status', 'submitted');
        $this->setIfColumnExists($payload, $columns, 'part1_total_points', 80);
        $this->setIfColumnExists($payload, $columns, 'part1_strengths', 'Consistent output and good behavior.');
        $this->setIfColumnExists($payload, $columns, 'part1_weaknesses', 'Needs minor coaching for advanced tasks.');
        $this->setIfColumnExists($payload, $columns, 'part1_comments', 'Overall performance is satisfactory.');
        $this->setIfColumnExists($payload, $columns, 'part1_evaluator_id', $supervisorUserId);
        $this->setIfColumnExists($payload, $columns, 'part1_submitted_at', now());
        $this->setIfColumnExists($payload, $columns, 'part2_in_plant_performance', 60);
        $this->setIfColumnExists($payload, $columns, 'part2_coordinator_appraisal', 40);
        $this->setIfColumnExists($payload, $columns, 'part2_final_grade', 100);
        $this->setIfColumnExists($payload, $columns, 'part2_comments', 'Student met internship expectations.');
        $this->setIfColumnExists($payload, $columns, 'part2_evaluator_id', $coordinatorUserId);
        $this->setIfColumnExists($payload, $columns, 'part2_submitted_at', now());
        $this->setIfColumnExists($payload, $columns, 'feedback_supervisor_name', 'Test Supervisor');
        $this->setIfColumnExists($payload, $columns, 'feedback_department', 'IT Department');
        $this->setIfColumnExists($payload, $columns, 'feedback_company', 'Test Supervisor');
        $this->setIfColumnExists($payload, $columns, 'feedback_monitoring_date', now()->toDateString());
        $this->setIfColumnExists($payload, $columns, 'feedback_punctual', 'A');
        $this->setIfColumnExists($payload, $columns, 'feedback_knowledge', 'A');
        $this->setIfColumnExists($payload, $columns, 'feedback_teamwork', 'A');
        $this->setIfColumnExists($payload, $columns, 'feedback_tasks', 'A');
        $this->setIfColumnExists($payload, $columns, 'feedback_policies', 'A');
        $this->setIfColumnExists($payload, $columns, 'feedback_conduct', 'A');
        $this->setIfColumnExists($payload, $columns, 'feedback_traits', 'A');
        $this->setIfColumnExists($payload, $columns, 'feedback_problems', 'N/A');
        $this->setIfColumnExists($payload, $columns, 'feedback_concerns', 'N/A');
        $this->setIfColumnExists($payload, $columns, 'updated_at', now());

        if ($payload === []) {
            return 0;
        }

        $query = DB::table('evaluations')->where('student_id', $ojt->student_id);
        if (in_array('ojt_id', $columns, true)) {
            $query->where('ojt_id', $ojt->ojt_id);
        }

        $updated = $query->update($payload);
        if ($updated > 0) {
            return $updated;
        }

        $key = ['student_id' => $ojt->student_id];
        if (in_array('ojt_id', $columns, true)) {
            $key['ojt_id'] = $ojt->ojt_id;
        }

        $insertPayload = $payload;
        $this->setIfColumnExists($insertPayload, $columns, 'created_at', now());

        DB::table('evaluations')->updateOrInsert($key, $insertPayload);
        return 1;
    }

    private function setIfColumnExists(array &$payload, array $columns, string $column, mixed $value): void
    {
        if (in_array($column, $columns, true)) {
            $payload[$column] = $value;
        }
    }

    private function resolveStudentName(string $studentId, ?PersonalInformation $profile): string
    {
        $fullName = trim((string) (($profile->fname ?? '') . ' ' . ($profile->lname ?? '')));
        return $fullName !== '' ? $fullName : $studentId;
    }
}
