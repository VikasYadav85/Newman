<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReservationModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_reservation', function (Blueprint $table) {
            $table->id();
            $table->string('asset_reservation_code');
            $table->integer('asset_id');
            $table->integer('site_id');
            $table->string('usage');
            $table->integer('employee_id');
            $table->integer('customer_id');
            $table->date('reserve_date');
            $table->date('check_out_date');
            $table->time('check_out_time');
            $table->string('check_out_hour');
            $table->date('check_in_date');
            $table->time('check_in_time');
			$table->string('check_in_hour');			
              
            $table->string('exclude_weakends');   
            $table->integer('is_checked');   
             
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
        Schema::dropIfExists('tbl_asset_reservation');
    }
}
