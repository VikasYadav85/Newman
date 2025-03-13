<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempBudgetAllocationDetailModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_budget_allocation_detail_temp', function (Blueprint $table) {
            $table->id();
			$table->integer('header_id',20); 
            $table->string('january',20);
            $table->string('february',20);
            $table->string('march',20);
            $table->string('april',20);
            $table->string('may',20);
            $table->string('june',20);
            $table->string('july',20);
            $table->string('august',20);
            $table->string('september',20);
            $table->string('october',20);
            $table->string('november',20);  
            $table->string('december',20);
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
        Schema::dropIfExists('tbl_budget_allocation_detail_temp');
    }
}
