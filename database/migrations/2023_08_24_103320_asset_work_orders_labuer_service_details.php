<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AssetWorkOrdersLabuerServiceDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_work_order_labour_details', function (Blueprint $table) {
            $table->id();
            $table->string('header_id',50)->nullable();
            $table->string('service_labour',200)->nullable();  
            $table->string('hours',50)->nullable(); 
            $table->decimal('rate',18,2);
            $table->decimal('service_amount',18,2);
         //   $table->decimal('service_labour_total',18,2); 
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
        Schema::dropIfExists('tbl_asset_work_order_labour_details');
    }
}
