<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTextNfssesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('text_nfsses', function (Blueprint $table) {
            $table->id();
            $table->string('Tax_Type',200)->nullable();
            $table->string('Valid_from',200)->nullable();
            $table->string('Valid_to',100)->nullable();
			$table->enum('status', ['active', 'inactive'])->nullable();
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
        Schema::dropIfExists('text_nfsses');
    }
}
