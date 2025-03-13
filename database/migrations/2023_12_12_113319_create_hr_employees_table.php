<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('hr_employees', function (Blueprint $table) {
        $table->id();
        $table->string('emp_code', 20);
        $table->string('emp_id', 20);
        $table->string('emp_name', 20);
        $table->string('emp_address', 20);
        $table->unsignedBigInteger('country_id');
        $table->unsignedBigInteger('city_id');
        $table->string('company_mob_no', 20);
        $table->string('personal_mob_no', 20);
        $table->string('email_id', 20);
        $table->string('gender', 20);
        $table->string('image', 2000);
        $table->date('dob');
        $table->date('hire_date');
        $table->date('leave_date');
        $table->unsignedBigInteger('location');
        $table->string('position', 20);
        $table->unsignedBigInteger('department');
        $table->string('id_proof', 20);
        $table->string('id_number', 20);
        $table->date('expiry_date');
        $table->string('labour_rate_hourly', 20);
        $table->string('billing_rate_hourly', 20);
        $table->string('status', 20);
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
        Schema::dropIfExists('hr_employees');
    }
}
