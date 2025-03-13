<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectTaskModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('tbl_project_task_header', function (Blueprint $table) {
            $table->id();
            $table->integer('project_id');
            $table->integer('project_phase_id');
            $table->string('created_user',20)->nullable();
            $table->string('updated_user',20)->nullable();
            $table->timestamps();
        });

        // Create the detail table
        Schema::create('tbl_project_task_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_project_task_header')->onDelete('cascade');
            $table->string('task_title',250);
            $table->string('task_description',250);
            $table->enum('status', ['Open', 'Hold', 'Closed', 'Inprogress']);
            $table->integer('assign_id');
            $table->string('start_date',100);
            $table->string('end_date',100);
            $table->string('duration',100);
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
        Schema::dropIfExists('tbl_project_task_header');
        Schema::dropIfExists('tbl_project_task_details');
    }
}
