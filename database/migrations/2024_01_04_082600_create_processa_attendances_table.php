<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessaAttendancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('processa_attendances', function (Blueprint $table) {
            $table->id();
            $table->string('emp_id', 200)->nullable();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->enum('status', ['pending'])->default('pending')->nullable();
            $table->string('company_id', 200)->nullable();
            $table->string('created_user', 200)->nullable();
            $table->string('updated_user', 200)->nullable();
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
        Schema::dropIfExists('processa_attendances');
    }
}
