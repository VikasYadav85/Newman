<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTextNfssDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('text_nfss_details', function (Blueprint $table) {
            $table->id();
            $table->string('Lower_range',200)->nullable();
            $table->string('Upper_range',200)->nullable();
            $table->string('tax_amount',100)->nullable();
			$table->integer('header_id')->nullable();
			$table->integer('company_id')->nullable();
			$table->string('created_user',200)->nullable();
			$table->string('updated_user',200)->nullable();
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
        Schema::dropIfExists('text_nfss_details');
    }
}
