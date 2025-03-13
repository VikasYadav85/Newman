<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectTaskOverviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_task_overviews', function (Blueprint $table) {
            $table->id();
            $table->integer('project_id')->nullable();
            $table->integer('phase_id')->nullable();
            $table->integer('task_id')->nullable();
            $table->string('created_by',20)->nullable();
            $table->text('comment')->nullable();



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
        Schema::dropIfExists('project_task_overviews');
    }
}
