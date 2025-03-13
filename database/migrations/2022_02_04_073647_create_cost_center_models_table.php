<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCostCenterModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
     {
        Schema::create('tbl_cost_center', function (Blueprint $table) {
            $table->integer('id');
			$table->string('cost_center_code',20); 
			$table->string('cost_center_name',120);
	        $table->enum('status', ['active', 'inactive']); 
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
        Schema::dropIfExists('tbl_cost_center');
    }
}
