<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShiftScheduleModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
      public function up()
        {
            Schema::create('tbl_shift_schedule', function (Blueprint $table) {
                $table->id();
                $table->string('shift_code', 250);
                $table->string('shift_name', 250)->nullable();
                $table->string('description', 1000)->nullable();
                $table->date('valid_from')->nullable();
                $table->date('valid_to')->nullable();
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->timestamps();
            });

            Schema::create('tbl_shift_schedule_day', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('shift_id');
                $table->string('days', 250)->nullable();
                $table->time('start_times')->nullable();
                $table->time('end_times')->nullable();
                $table->enum('active', ['1', '0'])->default('0');
                $table->timestamps();

                $table->foreign('shift_id')->references('id')->on('tbl_shift_schedule')->onDelete('cascade');
            });
        }

        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            Schema::dropIfExists('tbl_shift_schedule','tbl_shift_schedule_day');
        }

}
