<?php

namespace Database\Seeders;

use App\Models\PersonalInformation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BackfillStudentUsersSeeder extends Seeder
{
    public function run(): void
    {
        $studentRole = Role::where('slug', 'ojt_student')->first();

        if (!$studentRole) {
            $this->command?->error('OJT Student role not found. Run RolesTableSeeder first.');
            return;
        }

        $created = 0;
        $skipped = 0;

        PersonalInformation::orderBy('per_id')->chunk(100, function ($students) use ($studentRole, &$created, &$skipped) {
            foreach ($students as $student) {
                $email = $this->resolveEmail($student);

                if (User::where('email', $email)->exists()) {
                    $skipped++;
                    continue;
                }

                User::create([
                    'name' => trim(($student->fname ?? '') . ' ' . ($student->lname ?? '')),
                    'email' => $email,
                    'password' => Hash::make('12345678'),
                    'role_id' => $studentRole->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'must_change_password' => true,
                    'is_default_password' => true,
                ]);

                $created++;
            }
        });

        $this->command?->info("Created {$created} missing student user account(s).");
        $this->command?->info("Skipped {$skipped} student record(s) that already had a matching email in users.");
    }

    private function resolveEmail(PersonalInformation $student): string
    {
        $baseEmail = trim((string) $student->email);

        if ($baseEmail !== '' && !User::where('email', $baseEmail)->exists()) {
            return $baseEmail;
        }

        $baseLocalPart = Str::of(trim(($student->fname ?? 'student') . '.' . ($student->lname ?? 'user')))
            ->lower()
            ->replaceMatches('/[^a-z0-9.]+/', '')
            ->trim('.')
            ->value();

        if ($baseLocalPart === '') {
            $baseLocalPart = 'student';
        }

        $candidate = "{$baseLocalPart}.{$student->student_id}@gmail.com";
        $candidate = Str::lower(str_replace(' ', '', $candidate));

        if (!User::where('email', $candidate)->exists()) {
            return $candidate;
        }

        $suffix = 1;
        do {
            $fallback = "{$baseLocalPart}.{$student->student_id}.{$suffix}@gmail.com";
            $suffix++;
        } while (User::where('email', Str::lower($fallback))->exists());

        return Str::lower($fallback);
    }
}
