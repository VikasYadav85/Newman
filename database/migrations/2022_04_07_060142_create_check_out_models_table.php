<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCheckOutModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_check_out', function (Blueprint $table) {
            $table->id();
			$table->string('reservation_no',20);
            $table->string('reservation_date',20);
            $table->string('check_out_date',20);
            $table->string('usage_id',20);
            $table->string('employee_check_out_to',20);
            $table->string('return_date',20); 
            $table->string('check_out_note',20);
            $table->string('entered_by',20); 
            $table->string('entered_date',20); 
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
        Schema::dropIfExists('tbl_check_out');
    }
}
