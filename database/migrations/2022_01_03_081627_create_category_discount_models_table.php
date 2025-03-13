<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoryDiscountModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void    
 
     */
    public function up()
    {
        Schema::create('tbl_category_discount_details', function (Blueprint $table) {
            $table->id();
            $table->integer('header_id');
            $table->integer('category_id');
            $table->string('discount_type');
            $table->string('lower_range');
            $table->string('upper_range');
            $table->string('discount_value');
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
        Schema::dropIfExists('tbl_category_discount_details');
    }
}
