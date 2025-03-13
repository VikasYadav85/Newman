<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignToLocationModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_assign_to_location', function (Blueprint $table) {
            $table->id();
            $table->integer('asset_id');
            $table->string('asset_tag_no');
            $table->date('assign_date');
            $table->string('department');
            $table->string('location');
            $table->date('return_date');
            $table->integer('responsible_person');
            $table->string('assign_note');
            $table->string('entered_by');
            $table->date('entered_date');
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
        Schema::dropIfExists('tbl_assign_to_location');
    }
}
