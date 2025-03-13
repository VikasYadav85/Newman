<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetTransferModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asset_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('asset_name',20);
            $table->string('asset_tag_no',20);
            $table->string('initial_assign_date',20);
            $table->string('department_id',20);
            $table->string('location_id',20);
            $table->string('return_date',20);
            $table->string('responsible_person',20); 
            $table->string('assign_note',20);    
            $table->string('transfer_date',20);
            $table->string('transfer_department',20);
            $table->string('transfer_location',20);
            $table->string('transfer_return_date',20); 
            $table->string('transfer_responsible_person',20); 
            $table->string('transfer_note',20); 
            $table->string('entered_date_first',20);
            $table->string('entered_date_second',20); 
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
        Schema::dropIfExists('tbl_asset_transfers');
    }
}
