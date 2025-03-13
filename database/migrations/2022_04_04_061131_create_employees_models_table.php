<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_employees', function (Blueprint $table) {
            $table->id();
            $table->string('emp_code',20);
            $table->string('emp_id',20);
            $table->string('emp_name',20);
            $table->string('emp_address',20);
            $table->integer('country_id',20);
            $table->integer('city_id',20);
            $table->string('company_mob_no',20);
            $table->string('personal_mob_no',20);
            $table->string('email_id',20);
            $table->string('gender',20); 
            $table->string('image',2000);
            $table->string('dob',20); 
            $table->string('hire_date',20); 
            $table->string('leave_date',20); 
            $table->integer('location',20); 
            $table->string('position',20); 
            $table->integer('department',20); 
            $table->string('id_proof',20); 
            $table->string('id_number',20); 
            $table->string('expiry_date',20); 
            $table->string('labour_rate_hourly',20); 
            $table->string('billing_rate_hourly',20);  
            $table->string('status',20);     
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
        Schema::dropIfExists('tbl_employees');
    }
}
