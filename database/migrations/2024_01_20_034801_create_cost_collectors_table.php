<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCostCollectorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_cost_collector_header', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->integer('production_order');
            $table->string('production_date',250)->nullable();
            $table->integer('material')->nullable();
            $table->integer('routing')->nullable();
            $table->string('created_user',20)->nullable();
            $table->string('updated_user',20)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_cost_collector_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_cost_collector_header')->onDelete('cascade');
            $table->string('routing',250)->nullable();
            $table->string('overhead',250)->nullable();
            $table->string('quantity',250)->nullable();
            $table->decimal('price',18,6)->nullable();
            $table->decimal('total',18,6)->nullable();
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
        Schema::dropIfExists('tbl_cost_collector_header','tbl_cost_collector_details');
    }
}
