<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetWorkOrderClosureModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_work_order_closure_models', function (Blueprint $table) {
            $table->id();
            $table->string('order_closure_no',50);
            $table->date('order_closure_date');
            $table->string('work_order_no',50);
            $table->date('work_order_date');
            $table->string('asset_description');
            $table->text('work_description');
            $table->decimal('total_maintenance_cost', 10, 2);
            $table->string('work_order_status');
            $table->string('work_inspected_by')->nullable();
            $table->text('work_inspected_note',200)->nullable();
            $table->string('entered_by');
            $table->timestamp('entered_date');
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
        Schema::dropIfExists('asset_work_order_closure_models');
    }
}





