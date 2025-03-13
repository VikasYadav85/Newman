<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('Leave_Code',200)->nullable();
            $table->string('Leave_Type',1000)->nullable();
            $table->string('Leave_Quota',100)->nullable();
			$table->enum('status', ['active', 'inactive'])->nullable();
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
        Schema::dropIfExists('leave_types');
    }
}
