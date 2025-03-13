<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSampleDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sample_details', function (Blueprint $table) {
            $table->id();
            $table->string('header_id', 200)->nullable();
            $table->string('material_code', 200)->nullable();
            $table->string('uom_id', 200)->nullable();
            $table->string('quantity', 200)->nullable();
            $table->string('unite_price', 200)->nullable();
            $table->string('gross_total', 200)->nullable();
            $table->string('vat', 200)->nullable();
            $table->string('discount', 200)->nullable();
            $table->string('discount_id', 200)->nullable();
            $table->string('pricing_plan', 200)->nullable();
            $table->string('total', 200)->nullable();
            $table->string('base_qty', 200)->nullable();
            $table->string('net_amount', 200)->nullable();
            $table->string('remark', 200)->nullable();
            $table->string('created_user', 200)->nullable();
            $table->string('updated_user', 200)->nullable();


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
        Schema::dropIfExists('sample_details');
    }
}
