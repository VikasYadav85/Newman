<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockReconciationHeaderModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()  
    {
        Schema::create('tbl_stock_reconciation_header', function (Blueprint $table) {
            $table->id();
			$table->integer('trip_id',20);
            $table->integer('salesman_id',20);
            $table->integer('route_id',20);
            $table->dateTime('trip_start_date');
            $table->string('remark',200);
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
        Schema::dropIfExists('tbl_stock_reconciation_header');
    }
}
