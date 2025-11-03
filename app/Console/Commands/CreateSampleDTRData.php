<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PersonalInformation;
use App\Models\DailyTimeRecord;
use Carbon\Carbon;

class CreateSampleDTRData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dtr:create-sample {--student_id=} {--days=10}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create sample DTR data for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $studentId = $this->option('student_id');
        $days = (int) $this->option('days');

        if (!$studentId) {
            // Get the first available student
            $student = PersonalInformation::first();
            if (!$student) {
                $this->error('No students found. Please create a student first.');
                return 1;
            }
            $studentId = $student->student_id;
        } else {
            // Verify student exists
            $student = PersonalInformation::where('student_id', $studentId)->first();
            if (!$student) {
                $this->error("Student with ID {$studentId} not found.");
                return 1;
            }
        }

        $this->info("Creating {$days} days of sample DTR data for student: {$studentId}");

        // Get OJT ID
        $ojtInfo = \App\Models\OjtInfomation::where('student_id', $studentId)->first();
        $ojtId = $ojtInfo ? $ojtInfo->ojt_id : null;

        $createdCount = 0;

        for ($i = 0; $i < $days; $i++) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            
            // Skip weekends for more realistic data
            $dayOfWeek = Carbon::parse($date)->dayOfWeek;
            if ($dayOfWeek == Carbon::SATURDAY || $dayOfWeek == Carbon::SUNDAY) {
                continue;
            }

            // Check if record already exists
            if (DailyTimeRecord::where('student_id', $studentId)->where('date', $date)->exists()) {
                continue;
            }

            // Generate realistic time data
            $scenarios = [
                'normal' => [
                    'am_in' => '08:00:00',
                    'am_out' => '12:00:00',
                    'pm_in' => '13:00:00',
                    'pm_out' => '17:00:00',
                    'status' => 'Present'
                ],
                'late_morning' => [
                    'am_in' => '08:15:00',
                    'am_out' => '12:00:00',
                    'pm_in' => '13:00:00',
                    'pm_out' => '17:00:00',
                    'status' => 'Late'
                ],
                'early_out' => [
                    'am_in' => '08:00:00',
                    'am_out' => '12:00:00',
                    'pm_in' => '13:00:00',
                    'pm_out' => '16:30:00',
                    'status' => 'Present'
                ],
                'half_day' => [
                    'am_in' => '08:00:00',
                    'am_out' => '12:00:00',
                    'pm_in' => null,
                    'pm_out' => null,
                    'status' => 'Present'
                ]
            ];

            // Randomly select a scenario (80% normal, 10% late, 5% early out, 5% half day)
            $rand = rand(1, 100);
            if ($rand <= 80) {
                $scenario = $scenarios['normal'];
            } elseif ($rand <= 90) {
                $scenario = $scenarios['late_morning'];
            } elseif ($rand <= 95) {
                $scenario = $scenarios['early_out'];
            } else {
                $scenario = $scenarios['half_day'];
            }

            // Calculate total hours
            $totalHours = 0;
            if ($scenario['am_in'] && $scenario['am_out']) {
                $amIn = Carbon::parse($date . ' ' . $scenario['am_in']);
                $amOut = Carbon::parse($date . ' ' . $scenario['am_out']);
                $totalHours += $amOut->diffInHours($amIn, true);
            }
            if ($scenario['pm_in'] && $scenario['pm_out']) {
                $pmIn = Carbon::parse($date . ' ' . $scenario['pm_in']);
                $pmOut = Carbon::parse($date . ' ' . $scenario['pm_out']);
                $totalHours += $pmOut->diffInHours($pmIn, true);
            }

            DailyTimeRecord::create([
                'student_id' => $studentId,
                'ojt_id' => $ojtId,
                'date' => $date,
                'am_time_in' => $scenario['am_in'] ? $date . ' ' . $scenario['am_in'] : null,
                'am_time_out' => $scenario['am_out'] ? $date . ' ' . $scenario['am_out'] : null,
                'am_status' => $scenario['am_in'] ? $scenario['status'] : 'Absent',
                'pm_time_in' => $scenario['pm_in'] ? $date . ' ' . $scenario['pm_in'] : null,
                'pm_time_out' => $scenario['pm_out'] ? $date . ' ' . $scenario['pm_out'] : null,
                'pm_status' => $scenario['pm_in'] ? $scenario['status'] : 'Absent',
                'daily_status' => $scenario['status'],
                'total_hours' => $totalHours,
                'supervisor_approved' => rand(0, 1) == 1,
                'approved_at' => rand(0, 1) == 1 ? Carbon::now() : null,
                'approved_by' => 'Test Supervisor',
                'remarks' => rand(0, 10) == 1 ? 'Sample remark for testing' : null,
            ]);

            $createdCount++;
        }

        $this->info("✅ Created {$createdCount} DTR records for student {$studentId}");
        $this->info("📋 You can now test the DTR print at: /students/{$student->per_id}/dtr/print");
        
        return 0;
    }
}