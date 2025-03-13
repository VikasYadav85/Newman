<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetDaillyInspectionMaintainanceModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_dailly_inspection_maintainance', function (Blueprint $table) {
            $table->id();
            $table->string('time_in',20);
            $table->string('time_out',20);
            $table->string('call_duration',20);
            $table->string('customer_id',20);
            $table->string('asset_id',20);
            $table->string('bd_ticket',20);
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
        Schema::dropIfExists('tbl_asset_dailly_inspection_maintainance');
    }
}
