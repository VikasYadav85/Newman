<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use App\Models\StockLedgerReportModel;
use App\Models\WarehouseStockModel;
use App\Console\Commands\StockLedgerReport;

use Carbon\Carbon; 
 

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    
	 protected $commands = [
	
	/* Commands\DayRemainder::class,   */
	 Commands\StockLedgerReport::class, 
	 Commands\DailyClosingBalanceUpdateCron::class, 
	 Commands\DailyClientRandomPasswordUpdateCron::class, 
	 Commands\StockRequestStatusUpdatedCron::class, 
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
     
protected function schedule(Schedule $schedule)
{  
	//$schedule->command('stock:ledgerreport')->everyMinute()->withoutOverlapping();
  //  $schedule->command('stockrequest:stockrequestupdated')->dailyAt('01:00')->timezone('Africa/Kampala')->withoutOverlapping();   
    $schedule->command('stock:ledgerreport')->dailyAt('01:00')->timezone('Africa/Kampala')->withoutOverlapping();   
    $schedule->command('closing:balance')->dailyAt('01:00')->timezone('Africa/Kampala')->withoutOverlapping()->runInBackground();
  // $schedule->command('random:passwrod')->dailyAt('01:00')->timezone('Africa/Kampala')->withoutOverlapping()->runInBackground();
    // $schedule->command('closing:balance')->everyMinute()->timezone('Asia/Kolkata')->withoutOverlapping()->runInBackground();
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
