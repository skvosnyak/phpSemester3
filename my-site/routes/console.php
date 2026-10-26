<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Статистика модераторам. По заданию — каждую минуту, чтобы проверить работу планировщика;
// для реального сайта логичнее ->dailyAt('23:55').
Schedule::command('stats:daily')->everyMinute();
