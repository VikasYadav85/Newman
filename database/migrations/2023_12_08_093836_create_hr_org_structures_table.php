<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrOrgStructuresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_org_structures', function (Blueprint $table) {
            $table->id();
            $table->string('name',200);
			$table->string('parent',200)->nullable();
			$table->integer('company_id');
			$table->string('created_user',200)->nullable();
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
        Schema::dropIfExists('hr_org_structures');
    }
}
