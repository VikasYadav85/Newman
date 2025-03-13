<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeavehistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_leave_histories', function (Blueprint $table) {
            $table->id();
            $table->string('emp_id', 200)->nullable();
            $table->string('leave_quata', 200)->nullable();
            $table->string('company_id', 200)->nullable();
            $table->string('leave_type_id', 200)->nullable();
            $table->string('leave_date', 200)->nullable();
            $table->string('created_user', 200)->nullable();
            $table->string('updated_user', 200)->nullable();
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
        Schema::dropIfExists('tbl_leave_histories');
    }
}
