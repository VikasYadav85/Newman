<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockReconciationDetailModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() 
    {
        Schema::create('tbl_stock_reconciation_detail', function (Blueprint $table) {
            $table->id();
			$table->integer('material_id',20); 
            $table->integer('loaded_unit_id',20);
            $table->string('loaded_qty',20);
            $table->string('sold_qty',20);
            $table->string('sold_value',20);
            $table->integer('bad_return_unit_id',20);
            $table->string('bad_return_qty',20);
            $table->integer('exchange_unit_id',20);
            $table->string('exchange_qty',20);
            $table->integer('variance_unit_id',20);
            $table->string('variance_qty',20);
            $table->integer('unload_unit_id',20);
            $table->string('unload_qty',20);  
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
        Schema::dropIfExists('tbl_stock_reconciation_detail');
    }
}
