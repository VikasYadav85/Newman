<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSparePartMasterModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_spare_part_master', function (Blueprint $table) {
            $table->id();
			 $table->string('spare_code',25);
			 $table->string('spare_name',25);
			 $table->string('serial_number',25);
			 $table->integer('uom_id',25);
			 $table->string('unit_price',25);
			 $table->string('manufacturer_code',25);
			 $table->string('manufacturer',25);
			 $table->string('link_to_asset',25); 
			 $table->string('upload_pic',2000)->nullable();
			 $table->enum('status', ['active', 'inactive']); 
			 $table->integer('location',25);
			 $table->string('bin_number',25);
			 $table->string('mininum_order_qty',25); 
			 $table->string('safety_stock_qty',25); 
			 $table->string('available_stock',25);  
			  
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
        Schema::dropIfExists('tbl_spare_part_master');
    }
}
