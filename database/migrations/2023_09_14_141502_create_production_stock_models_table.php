<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionStockModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_production_stock', function (Blueprint $table) {
            $table->id();
            $table->string('product_stock',250);
            $table->integer('expense_id')->nullable();
            $table->integer('warehouse_id')->nullable();
            $table->string('expiry_date',230)->nullable();
            $table->string('batch_number',250)->nullable();
            $table->integer('material_id')->nullable();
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
        Schema::dropIfExists('tbl_production_stock');
    }
}
