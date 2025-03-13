<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEarningdeductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('earningdeductions', function (Blueprint $table) {
            $table->id();
            $table->string('Code',200)->nullable();
            $table->string('Description',1000)->nullable();
            $table->string('Type',100)->nullable();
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
        Schema::dropIfExists('earningdeductions');
    }
}
