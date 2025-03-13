<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WorkCenterItemDescriptionDetails extends Migration
{  
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_work_center_item_description_details', function (Blueprint $table) {
            $table->id();
            $table->string('header_id',50)->nullable();
            $table->string('item_description',200)->nullable();  
            $table->string('unite_per_hour',200)->nullable();  
            $table->decimal('item_description_cost',18,2); 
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
        Schema::dropIfExists('tbl_work_center_item_description_details');
    }
}
