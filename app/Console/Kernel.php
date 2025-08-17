<?php

namespace App\Console;

use App\Console\Commands\LoanPaymentDue;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        LoanPaymentDue::class
    ];
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('loan:reminder')->daily()->at('00:01');
        $schedule->command('training:review')->daily()->at('02:00');
        $schedule->command('reminder:invoice')->daily()->at('05:00');
        $schedule->command('reminder:expiry')->daily()->at('07:00');
        $schedule->command('license:expiry')->daily()->at('09:00');



    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
