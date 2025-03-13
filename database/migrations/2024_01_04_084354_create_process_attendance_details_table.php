<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessAttendanceDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('process_attendance_details', function (Blueprint $table) {
            $table->id();
            $table->string('header_id', 200)->nullable();
            $table->string('date', 200)->nullable();
            $table->string('days', 200)->nullable();
            $table->string('First_half', 200)->nullable();
            $table->string('Second_alf', 200)->nullable();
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
        Schema::dropIfExists('process_attendance_details');
    }
}
