<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterPromotionModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void      






     */
    public function up()
    {
        Schema::create('tbl_promotion_header', function (Blueprint $table) {
            $table->id();
            $table->string('promotion_code');
            $table->string('promotion_name');
            $table->date('valid_from');
            $table->date('valid_to');
            $table->string('status');
            $table->string('promotion_on');
            $table->string('filter_promotion_material');
            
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
        Schema::dropIfExists('tbl_promotion_header');
    }
}
