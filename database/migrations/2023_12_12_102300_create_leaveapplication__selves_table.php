<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveapplicationSelvesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leaveapplication__selves', function (Blueprint $table) {
            $table->id();

            $table->string('Application_Code',200)->nullable();
            $table->string('Application_Date',1000)->nullable();
            $table->string('Leave_Type',100)->nullable();
            $table->string('Employee_Id',100)->nullable();
            $table->string('Employee_Name',100)->nullable();
            $table->string('Position',100)->nullable();
            $table->string('Balance_Leave',100)->nullable();
            $table->string('Start_Date',100)->nullable();
            $table->string('End_Date',100)->nullable();
            $table->string('Remark',100)->nullable();
			// $table->enum('status', ['active', 'inactive'])->nullable();
			$table->integer('company_id')->nullable();
			$table->string('created_user',200)->nullable();
			$table->string('updated_user',200)->nullable();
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
        Schema::dropIfExists('leaveapplication__selves');
    }
}
