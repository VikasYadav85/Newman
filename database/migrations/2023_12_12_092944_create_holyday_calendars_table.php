<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHolydayCalendarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_holyday_calendars', function (Blueprint $table) {
            $table->id();
            $table->string('calendar_code',250)->nullable();
            $table->integer('calendar_year')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('created_user')->nullable();
            $table->integer('updated_user')->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_holyday_calendars_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->string('holiday_code', 250)->nullable();
            $table->string('holiday_name', 250)->nullable();
            $table->date('holiday_day')->nullable();
            $table->timestamps();

            $table->foreign('header_id')->references('id')->on('tbl_holyday_calendars')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_holyday_calendars','tbl_holyday_calendars_details');
    }
}
