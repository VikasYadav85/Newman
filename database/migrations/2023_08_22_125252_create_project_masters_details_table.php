<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectMastersDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_project_masters_details', function (Blueprint $table) {
            $table->id();
            $table->string('header_id',20); 
            $table->string('estimate_time',100); 
            $table->string('start_date',50);
            $table->string('end_date',50);
            $table->string('estimate_cost',100); 
            $table->string('phase',100);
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
        Schema::dropIfExists('tbl_project_masters_details');
    }
}
