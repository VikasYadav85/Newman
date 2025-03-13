<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBatchsetupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_batchsetups_header', function (Blueprint $table) {
            $table->integer('id');
			$table->string('material_type',20);
			$table->string('batch_type',20);
			$table->integer('created_user');
		    $table->timestamps();
        });
		
		Schema::create('tbl_batchsetups_details', function (Blueprint $table) {
            $table->integer('id');
            $table->string('header_id',20);
			$table->string('particulars',20);
			$table->string('batch_input_field',20);
			$table->enum('status', ['active', 'inactive'])->nullable();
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
        Schema::dropIfExists('batchsetups');
    }
}
