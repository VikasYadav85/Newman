<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoutingModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_routing_header', function (Blueprint $table) {
            $table->id();
            $table->string('routing_code',50);
            $table->string('routing_name',100);
            $table->integer('working_center_id');
            $table->enum('status', ['Active', 'Inactive']);
            $table->string('created_user',20)->nullable();
            $table->string('updated_user',20)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_routing_details', function (Blueprint $table) {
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
        Schema::dropIfExists('tbl_routing_header');
        Schema::dropIfExists('tbl_routing_details');
    }
}
