<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkCenterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_work_center_header', function (Blueprint $table) {
            $table->id();
            $table->string('work_center_code',50)->nullable();
            $table->string('work_center_name',50)->nullable();
            $table->enum('status', ['Active', 'Inactive']);  
            $table->string('work_center_date',20)->nullable();
            $table->string('to_hour',30)->nullable(); 
            $table->string('operation_hour',100)->nullable(); 
           
            $table->string('created_user',30)->nullable();  
            $table->string('upadated_user',30)->nullable();  
            $table->string('company_id',30)->nullable();  
            $table->decimal('opration_total',18,2);
            $table->decimal('item_description_total',18,2);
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
        Schema::dropIfExists('tbl_work_center_header');
    }
}
