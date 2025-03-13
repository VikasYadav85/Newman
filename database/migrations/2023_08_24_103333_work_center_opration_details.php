<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WorkCenterOprationDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_work_center_opration_details', function (Blueprint $table) {
            $table->id();
            $table->string('header_id',50)->nullable();
            $table->string('operation',200)->nullable();  
            $table->string('operation_description',200)->nullable();  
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
        Schema::dropIfExists('tbl_work_center_opration_details');
    }
}
