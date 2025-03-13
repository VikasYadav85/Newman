<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_project_masters', function (Blueprint $table) {
            $table->id();
            $table->string('project_no',20);
           
            $table->string('project_type',20);
            $table->string('project_title',200);
            $table->string('project_description',200);
            $table->string('project_estimation',200); 
            $table->string('project_contact_person',200);
            $table->string('project_contact_contact',200);
            $table->string('location',50);
            $table->string('project_start_date',50);
            $table->string('project_end_date',50);
            $table->string('total_estimate_time',100);
            $table->enum('status', ['upcoming', 'ongoing', 'hold', 'completed']); 
            $table->string('project_phase',100);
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
        Schema::dropIfExists('tbl_project_masters');
    }
}
