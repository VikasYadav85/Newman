<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockRecancellationDetailModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_stock_recancellation_detail', function (Blueprint $table) {
            $table->id();
            $table->string('mat_code');
            $table->string('mat_name');
            $table->string('loaded_unit_id');
            $table->string('loaded_qty');
            $table->string('sold_qty');
            $table->string('sold_value');
            $table->string('bad_return_unit_id');
            $table->string('bad_return_qty');
            $table->string('exchange_unit_id');
            $table->string('exchange_qty');
            $table->string('variance_unit_id');
            $table->string('variance_qty');
            $table->string('unload_unit_id');
            $table->string('unload_qty');  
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
        Schema::dropIfExists('tbl_stock_recancellation_detail');
    }
}
