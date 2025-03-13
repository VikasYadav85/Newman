<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesmanTargetCommissionDetailsModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void       
		 
		 
		 
     */
    public function up()
    {
        Schema::create('tbl_salesman_target_commission_details', function (Blueprint $table) {
            $table->id();
            $table->integer('header_id'); 
            $table->string('lover_range');
            $table->string('uper_range');
            $table->integer('commission_value');    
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
        Schema::dropIfExists('tbl_salesman_target_commission_details');
    }
}
