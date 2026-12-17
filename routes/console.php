<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

if (! config('release.public_only')) {
    Schedule::command('examinations:finalize-expired')->everyMinute()->withoutOverlapping();
}

if (config('admissions.enabled')) {
    Schedule::command('admissions:deliver-notifications --limit=10')->everyFiveMinutes()->withoutOverlapping();
}
