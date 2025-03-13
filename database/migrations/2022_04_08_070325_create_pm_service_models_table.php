<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePmServiceModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_pm_service', function (Blueprint $table) {
            $table->id();
			$table->string('asset_category_id',20); 
			$table->string('pm_services',20); 
            $table->string('check_type',20); 
            $table->string('labourhour',20); 
            $table->string('enabled',20); 
            $table->string('inspection_type',20); 
			
            $table->string('due_every',20); 
            $table->string('due_every_type',20); 
            $table->string('notify_avd_day',20); 
            $table->string('due_every_hour',20); 
            $table->string('notify_hour',20); 
            $table->string('due_mileage',20); 
            $table->string('notify_mileage',20); 
			
            $table->string('part_tabs',20); 
            $table->string('equipment',20); 
            $table->string('image',2000);  
            $table->string('email_notification_check',20); 
            $table->string('linked_pm_service_box',20); 
            $table->string('linked_pm_service',20); 
			
            $table->string('term_track_date_box',20); 
            $table->string('term_track_date',20); 
            $table->string('term_track_meter_box',20); 
            $table->string('term_track_meter',20); 
            $table->string('st_term_track_date_box',20); 
            $table->string('st_term_track_date_strt_date',20);  
            $table->string('st_term_track_date_end_date',20);   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_pm_service');
    }
}
