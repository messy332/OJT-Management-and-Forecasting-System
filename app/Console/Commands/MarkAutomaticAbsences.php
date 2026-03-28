<?php

namespace App\Console\Commands;

use App\Models\DailyTimeRecord;
use App\Models\OjtInfomation;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkAutomaticAbsences extends Command
{
    protected $signature = 'attendance:mark-automatic-absences {--session=full}';

    protected $description = 'Create absent attendance records for active OJT students who missed a scheduled attendance window';

    private const TIMEZONE = 'Asia/Manila';

    public function handle(): int
    {
        $now = Carbon::now(self::TIMEZONE);
        $today = $now->toDateString();
        $session = strtolower((string) $this->option('session'));

        if ($now->isWeekend()) {
            $this->info('Skipping automatic absences on weekends.');
            return self::SUCCESS;
        }

        if (!in_array($session, ['am', 'pm', 'full'], true)) {
            $this->error('Invalid session option. Use am, pm, or full.');
            return self::FAILURE;
        }

        $eligibleOjts = OjtInfomation::query()
            ->whereNotNull('student_id')
            ->whereNotNull('ojt_start_date')
            ->whereDate('ojt_start_date', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('ojt_end_date')
                    ->orWhereDate('ojt_end_date', '>=', $today);
            })
            ->get();

        $created = 0;

        foreach ($eligibleOjts as $ojt) {
            if ($ojt->auto_ojt_status !== 'Ongoing') {
                continue;
            }

            if ($session === 'am') {
                $record = DailyTimeRecord::firstOrNew([
                    'student_id' => $ojt->student_id,
                    'date' => $today,
                ]);

                if ($record->am_time_in) {
                    continue;
                }

                if (!$record->exists) {
                    $record->ojt_id = $ojt->ojt_id;
                }

                $record->remarks = $this->mergeRemarks(
                    $record->remarks,
                    'Automatically marked AM absent because no QR morning time-in was recorded by 8:15 AM.'
                );
                $record->save();
                $created++;
                $this->line("Marked AM absent: {$ojt->student_id}");
                continue;
            }

            if ($session === 'pm') {
                $record = DailyTimeRecord::firstOrNew([
                    'student_id' => $ojt->student_id,
                    'date' => $today,
                ]);

                if ($record->pm_time_in) {
                    continue;
                }

                if (!$record->exists) {
                    $record->ojt_id = $ojt->ojt_id;
                }

                $record->remarks = $this->mergeRemarks(
                    $record->remarks,
                    'Automatically marked PM absent because no QR afternoon time-in was recorded by 1:30 PM.'
                );
                $record->save();
                $created++;
                $this->line("Marked PM absent: {$ojt->student_id}");
                continue;
            }

            $record = DailyTimeRecord::firstOrCreate(
                [
                    'student_id' => $ojt->student_id,
                    'date' => $today,
                ],
                [
                    'ojt_id' => $ojt->ojt_id,
                    'remarks' => 'Automatically marked absent because no QR attendance scan was recorded for the day.',
                ]
            );

            if ($record->wasRecentlyCreated) {
                $created++;
                $this->line("Marked absent: {$ojt->student_id}");
            }
        }

        $this->info("Automatic absence check complete for session [{$session}]. Updated {$created} record(s).");

        return self::SUCCESS;
    }

    private function mergeRemarks(?string $existing, string $message): string
    {
        $existing = trim((string) $existing);

        if ($existing === '') {
            return $message;
        }

        if (str_contains($existing, $message)) {
            return $existing;
        }

        return $existing . ' ' . $message;
    }
}
