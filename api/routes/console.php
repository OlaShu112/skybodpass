<?php

use Illuminate\Support\Facades\Schedule;

// Scheduled jobs (compliance expiry alerts, reminders, etc.) are registered here.
Schedule::command('compliance:refresh')->dailyAt('02:00'); // expire lapsed documents, refresh traffic lights
