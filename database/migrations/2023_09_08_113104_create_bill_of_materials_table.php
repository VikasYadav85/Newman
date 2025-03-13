<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillOfMaterialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_bills_material_header', function (Blueprint $table) {
            $table->id();
            $table->string('bom_code',200);
            $table->string('bom_name',200);
            $table->string('product_description',250);
            $table->integer('routing_id');
            $table->string('bom_description');
            $table->string('created_user',20)->nullable();
            $table->string('updated_user',20)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_bills_material_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_bills_material_header')->onDelete('cascade');
            $table->string('material_description',250);
            $table->decimal('unit_price',10,2);
            $table->integer('quantity');
            $table->timestamps();
        });

        Schema::create('tbl_bills_routing_operation_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_routing_header')->onDelete('cascade');
            $table->integer('operation_id');
            $table->integer('work_station_id');
            $table->string('description',100)->nullable();
            $table->string('operation_time',100)->nullable();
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
        Schema::dropIfExists('tbl_bills_material_header');
        Schema::dropIfExists('tbl_bills_material_details');
        Schema::dropIfExists('tbl_bills_routing_operation_details');
    }
}
