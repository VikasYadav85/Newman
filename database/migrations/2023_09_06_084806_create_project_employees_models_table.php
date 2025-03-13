<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectEmployeesModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_project_employees', function (Blueprint $table) {
            $table->id();
            $table->string('company_id',100)->nullable();
            $table->string('emp_code',20);
            $table->string('emp_id',20)->nullable();
            $table->string('emp_name',20)->nullable();
            $table->string('emp_address',20)->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('company_mob_no',20)->nullable();
            $table->string('personal_mob_no',20)->nullable();
            $table->string('email_id',20)->nullable();
            $table->string('gender',20)->nullable(); 
            $table->string('image',2000)->nullable();
            $table->string('dob',20)->nullable(); 
            $table->string('hire_date',20)->nullable(); 
            $table->string('leave_date',20)->nullable(); 
            $table->integer('location')->nullable(); 
            $table->string('position',20)->nullable(); 
            $table->integer('department')->nullable(); 
            $table->string('id_proof',20)->nullable(); 
            $table->string('id_number',20)->nullable(); 
            $table->string('expiry_date',20)->nullable(); 
            $table->string('labour_rate_hourly',20)->nullable(); 
            $table->string('billing_rate_hourly',20)->nullable();  
            $table->string('status',20)->nullable();  
            $table->integer('created_user')->nullable(); 
            $table->integer('updated_user')->nullable(); 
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
        Schema::dropIfExists('tbl_project_employees');
    }
}
