<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetAllocationModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_budget_allocation', function (Blueprint $table) {
            $table->id();
            $table->string('budget_code',20);
            $table->string('year_from',20);
            $table->string('year_to',20);
            $table->string('cost_center_id',20);
            $table->string('budget_amount',20);
            $table->string('status',20); 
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
        Schema::dropIfExists('tbl_budget_allocation'); 
    }
}
