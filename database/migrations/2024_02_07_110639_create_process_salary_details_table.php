<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessSalaryDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('process_salary_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('process_salaries')->onDelete('cascade');
            $table->integer('month')->nullable();  
            $table->integer('emp_id')->nullable();  
            $table->string('total_month_days', 200)->nullable();  
            $table->string('total_working_days', 200)->nullable();  
            $table->decimal('earning',18,6)->nullable();
            $table->decimal('basic_pay',18,6)->nullable();  
            $table->decimal('total_payment_days',18,6)->nullable();  
            $table->decimal('commission',18,6)->nullable();
            $table->decimal('accommodation',18,6)->nullable();
            $table->decimal('total_earning',18,6)->nullable(); 
            $table->decimal('deduction',18,6)->nullable();
            $table->decimal('penalty',18,6)->nullable();
            $table->decimal('advance',18,6)->nullable();
            $table->decimal('total_payment',18,6)->nullable();  
            $table->decimal('total_payee',18,6)->nullable();
            $table->decimal('total_local_service_tax',18,6)->nullable(); 
            $table->decimal('nssf',18,6)->nullable();
            $table->decimal('employee_p',18,6)->nullable();  
            $table->decimal('employer',18,6)->nullable();
            $table->decimal('total_tax_deduction',18,6)->nullable();  
            $table->decimal('total_deduction',18,6)->nullable(); 
            $table->decimal('net_payment',18,6)->nullable();
            $table->enum('status',['Pending','Update','Post'])->default('Pending');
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
        Schema::dropIfExists('process_salary_details');
    }
}
