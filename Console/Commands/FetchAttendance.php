<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\AttendanceController;

class FetchAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch attendance data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Call the fetchAttendance method from the AttendanceController
        $controller = new AttendanceController();
        $controller->fetchAttendance();

        $this->info('Attendance fetched successfully.');
    }
}
