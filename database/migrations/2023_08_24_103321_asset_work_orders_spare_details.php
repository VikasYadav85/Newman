<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AssetWorkOrdersSpareDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_work_order_spares_details', function (Blueprint $table) {
            $table->id();
            $table->string('header_id',50)->nullable();
            $table->string('spare_part',200)->nullable();  
            $table->string('quantity',50)->nullable(); 
            $table->decimal('price_per_unite',18,2);
           
            $table->decimal('spare_amunt',18,2); 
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
        Schema::dropIfExists('tbl_asset_work_order_spares_details');
    }
}
