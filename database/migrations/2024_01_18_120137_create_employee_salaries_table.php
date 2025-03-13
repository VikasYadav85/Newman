<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeSalariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_employee_salaries_header', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->integer('emp_id');
            $table->string('position',250)->nullable();
            $table->string('department',250)->nullable();
            $table->string('grade',250)->nullable();
            $table->enum('salary_status',['Hold', 'Process', 'Inactive'])->default('Inactive');
            $table->enum('emp_status',['Active', 'Inactive'])->default('Active');
            $table->string('created_user',20)->nullable();
            $table->string('updated_user',20)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_employee_salaries_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_employee_salaries_header')->onDelete('cascade');
            $table->string('salary_description',250)->nullable();
            $table->string('salary_type',250)->nullable();
            $table->decimal('amount',18,6)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_employee_salaries_details_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_employee_salaries_header')->onDelete('cascade');
            $table->string('salary_description',250)->nullable();
            $table->string('salary_type',250)->nullable();
            $table->decimal('amount',18,6)->nullable();
            $table->string('count')->nullable();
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
        Schema::dropIfExists('tbl_employee_salaries_header','tbl_employee_salaries_details','tbl_employee_salaries_details_history');
    }
}
