<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesmanTargetHeaderModelsTable extends Migration
{
    /**
     * Run the migrations.
     *          
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_salesman_target_header', function (Blueprint $table) {
            $table->id();
            $table->integer('target_category');
            $table->integer('apply_on_distributor');
            $table->integer('apply_on_territory_supervisor');
            $table->integer('apply_on_salesman');
            $table->integer('apply_on_merchandiser');
            $table->integer('apply_on_rm');
            $table->string('status');
            $table->integer('target_based');
            $table->string('year');
            $table->string('month');
            $table->integer('selection_criteria');
            $table->integer('monthaly_target');  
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
        Schema::dropIfExists('tbl_salesman_target_header');
    }
}
