<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaintenanceRequestModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_maintainance_request', function (Blueprint $table) {
            $table->id();
            $table->string('maintenance_request_no',20);
            $table->string('maintenance_request_date',30); 
            $table->string('maintenance_type',30); 
            $table->string('asset_description',30); 
            $table->string('asset_tag',30); 
            $table->string('location',30); 
            $table->string('customer',30); 
            $table->string('priority',30);  
            $table->string('technician',30); 
            $table->string('request_note',300); 
            $table->string('entered_by',30); 
            $table->string('entered_date',30); 
            $table->string('image1',300); 
            $table->string('image2',300); 
            $table->string('company_id',30); 
            $table->enum('status', ['Pending', 'Approved','Rejected']); 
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
        Schema::dropIfExists('tbl_asset_maintainance_request');
    }
}
