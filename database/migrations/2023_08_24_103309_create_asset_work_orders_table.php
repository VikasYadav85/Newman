<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetWorkOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_work_order_header', function (Blueprint $table) {
            $table->id();
            $table->string('work_order_no',50)->nullable();
            $table->string('work_order_date',50)->nullable();
            $table->enum('status', ['Pending', 'In-progress','Hold-Part','Hold-Labour','Completed','Closed']);  
            $table->string('expected_start_date',20)->nullable();
            $table->string('expected_end_date',20)->nullable();
            $table->string('technician',30)->nullable(); 
            $table->string('work_manual',100)->nullable(); 
            $table->string('next_service_date',30)->nullable(); 
            $table->text('work_description',500)->nullable();

            $table->string('maintenance_request_no',50)->nullable(); 
            $table->string('maintenance_request_date',50)->nullable(); 
            $table->string('priority',50)->nullable(); 
            $table->string('asset_description',50)->nullable(); 
            $table->string('location',50)->nullable(); 
            $table->string('customer',50)->nullable(); 
            $table->string('request_note',300)->nullable();  
            $table->string('created_user',30)->nullable();  
            $table->string('upadated_user',30)->nullable();  
            $table->string('company_id',30)->nullable();  
            $table->decimal('total_maintenance_cost',18,2);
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
        Schema::dropIfExists('tbl_asset_work_order_header');
    }
}
