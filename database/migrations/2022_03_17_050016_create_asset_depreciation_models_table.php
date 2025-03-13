<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetDepreciationModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_depreciation', function (Blueprint $table) {
            $table->id(); 
            $table->integer('asset_class_id',20);
            $table->integer('asset_category_id',20);
            $table->integer('depreciaton_method',20);
            $table->integer('depreciaton_apply',20); 
            $table->string('depreciaton_value',20);
            $table->string('status',20); 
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
        Schema::dropIfExists('tbl_asset_depreciation');
    }
}
