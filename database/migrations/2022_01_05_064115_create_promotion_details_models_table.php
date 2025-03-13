<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromotionDetailsModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void        
 
     */
    public function up()
    {
        Schema::create('tbl_promotion_details', function (Blueprint $table) {
            $table->id();
            $table->integer('header_id');
            $table->integer('material_id');
            $table->integer('uom_id');
            $table->string('lower_unit');
            $table->string('upper_unit');
            $table->string('free_qty');
            $table->integer('free_uom_id');
            $table->string('applied_on');
            $table->string('applied_item');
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
        Schema::dropIfExists('tbl_promotion_details');
    }
}
