<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSendforRepairModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_sendforrepair', function (Blueprint $table) {
            $table->id();
            $table->string('asset_id',20);
            $table->string('asset_tag_no',20);
            $table->string('date_send_for_repair',20);
            $table->string('description',20);
            $table->string('vendor_id',20);
            $table->string('repair_cost',20);
            $table->string('return_date',20); 
            $table->string('entered_by',20); 
            $table->string('entered_date',20); 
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
        Schema::dropIfExists('tbl_sendforrepair');
    }
}
