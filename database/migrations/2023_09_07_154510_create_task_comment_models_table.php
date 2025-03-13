<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskCommentModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_task_comment', function (Blueprint $table) {
            $table->id();
            $table->integer('project_id');
            $table->integer('phase_id');
            $table->integer('task_id');
            $table->string('created_user',250);
            $table->string('updated_user',250);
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
        Schema::dropIfExists('tbl_task_comment');
    }
}
