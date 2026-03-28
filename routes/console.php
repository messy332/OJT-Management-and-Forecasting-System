<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule automatic OJT status updates
Schedule::command('ojt:update-statuses')->daily();
Schedule::command('attendance:mark-automatic-absences --session=am')
    ->weekdays()
    ->dailyAt('08:16')
    ->timezone('Asia/Manila');
Schedule::command('attendance:mark-automatic-absences --session=pm')
    ->weekdays()
    ->dailyAt('13:31')
    ->timezone('Asia/Manila');
Schedule::command('attendance:mark-automatic-absences')
    ->weekdays()
    ->dailyAt('20:05')
    ->timezone('Asia/Manila');
