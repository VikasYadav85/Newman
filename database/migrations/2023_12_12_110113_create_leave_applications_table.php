<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_applications', function (Blueprint $table) {
                  $table->id();
                  $table->string('application_code', 200)->nullable();
                  $table->date('application_date')->nullable();
                  $table->string('leave_type', 100)->nullable();
                  $table->string('employee_id', 100)->nullable();
                  $table->string('employee_name', 100)->nullable();
                  $table->integer('position')->nullable();
                  $table->string('balance_leave')->nullable();
                  $table->date('start_date')->nullable();
                  $table->date('end_date')->nullable();
                  $table->date('leave_days')->nullable();
                  $table->string('created_by', 200)->nullable();
                  $table->string('authorised_by', 200)->nullable();
                  $table->string('remark', 100)->nullable();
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
        Schema::dropIfExists('leave_applications');
    }
}
