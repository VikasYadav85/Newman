<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaintenanceChecklistModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_maintenance_checklist', function (Blueprint $table) {
            $table->id();
            $table->string('checklist_code',20);
            $table->string('checklist_discription',20);
            $table->string('maintenance_type_id',20);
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
        Schema::dropIfExists('tbl_maintenance_checklist');
    }
}
