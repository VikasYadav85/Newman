<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionOrderModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_production_order_header', function (Blueprint $table) {
            $table->id();
            $table->string('production_order',250);
            $table->string('production_date',250)->nullable();
            $table->integer('product')->nullable();
            $table->integer('bill_of_material')->nullable();
            $table->integer('workcenter')->nullable();
            $table->string('created_by',250)->nullable();
            $table->string('qty_to_produced',250)->nullable();
            $table->string('production_unit',250)->nullable();
            $table->string('damaged_percentage',250)->nullable();
            $table->string('production_remark',250)->nullable();
            $table->enum('status', ['Pending', 'Start', 'In-Progress', 'Complete', 'Cancel'])->default('Pending');
            $table->string('created_user',20)->nullable();
            $table->string('updated_user',20)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_production_order_material_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_production_order_header')->onDelete('cascade');
            $table->string('material_description',250)->nullable();
            $table->decimal('unit_price',10,2)->nullable();
            $table->integer('quantity')->nullable();
            $table->integer('uom')->nullable();
            $table->decimal('spare_amunt',10,2)->nullable();
            $table->integer('production_uom')->nullable();
            $table->integer('production_quantity')->nullable();
            $table->integer('consumed_qty')->nullable();
            $table->integer('remaining_qty')->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_production_order_operation_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_production_order_header')->onDelete('cascade');
            $table->integer('operation_id')->nullable();
            $table->integer('work_station_id')->nullable();
            $table->string('description',100)->nullable();
            $table->string('sequence_id',100)->nullable();
            $table->string('operation_time',100)->nullable();
            $table->enum('status', ['Pending', 'Closed'])->default('Pending');
            $table->timestamps();
        });

        Schema::create('tbl_production_order_cost', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_production_order_header')->onDelete('cascade');
            $table->decimal('planned_operating_cost',10,2)->nullable();
            $table->decimal('additional_operating_cost',10,2)->nullable();
            $table->decimal('total_operating_cost',10,2)->nullable();
            $table->decimal('actual_operating_cost',10,2)->nullable();
            $table->decimal('total_material_cost',10,2)->nullable();
            $table->decimal('total_production_cost',10,2)->nullable();
            $table->decimal('production_per_unit_cost',10,2)->nullable();
            $table->string('remark',250)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_production_order_confirmation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_production_order_header')->onDelete('cascade');
            $table->date('start_date')->nullable();
            $table->time('start_time')->nullable();
            $table->date('completion_date')->nullable();
            $table->time('completion_time')->nullable();
            $table->time('total_production_hours')->nullable();
            $table->integer('produced_qty')->nullable();
            $table->string('batch_number',250)->nullable();
            $table->date('manufactured_date')->nullable();
            $table->date('expiry_date')->nullable();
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
        Schema::dropIfExists('tbl_production_order_header');
        Schema::dropIfExists('tbl_production_order_material_details');
        Schema::dropIfExists('tbl_production_order_operation_status');
        Schema::dropIfExists('tbl_production_order_cost');
        Schema::dropIfExists('tbl_production_order_confirmation');
    }
}
