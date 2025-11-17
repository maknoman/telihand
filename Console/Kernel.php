<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        // Run the attendance fetch command every minute, without overlapping
        $schedule->command('attendance:fetch')->everyMinute()->withoutOverlapping();
        
        // Run the queue worker every minute without overlapping
        $schedule->command('queue:work --sleep=3 --tries=3 --timeout=60')->everyMinute()->withoutOverlapping();

        // Restart the queue workers hourly to prevent memory leaks
        $schedule->command('queue:restart')->hourly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
