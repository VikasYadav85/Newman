<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesmanTargetMaterailDetailsModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void            
		 
		 
		 
     */
    public function up()
    {
        Schema::create('tbl_salesman_target_materail_details', function (Blueprint $table) {
            $table->id(); 
            $table->integer('header_id');    
            $table->integer('matreial_id');  
            $table->string('target_figure'); 
            $table->string('target_criteria'); 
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
        Schema::dropIfExists('tbl_salesman_target_materail_details');
    }
}
