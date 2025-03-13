<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFGModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_fg_header', function (Blueprint $table) {
            $table->id();
            $table->string('fg_code',50);
            $table->integer('production_id')->nullable();
            $table->integer('bom_id')->nullable();
            $table->integer('working_center_id')->nullable();
            $table->string('qty_to_produced',250)->nullable();
            $table->decimal('total_consumed',10,2)->nullable();
            $table->string('created_user',20)->nullable();
            $table->string('updated_user',20)->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_fg_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_fg_header')->onDelete('cascade');
            $table->integer('product_id')->nullable();
            $table->integer('uom_id')->nullable();
            $table->string('weight',250)->nullable();
            $table->string('confirmed_fg',250)->nullable();
            $table->string('consumed_semi_finished',250)->nullable();
            $table->string('confirm_qty',250)->nullable();
            $table->string('remark',250)->nullable();
            $table->string('batch_number',250)->nullable();
            $table->string('manufucturing_date',250)->nullable();
            $table->string('expiry_date',250)->nullable();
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
        Schema::dropIfExists('tbl_fg_header');
        Schema::dropIfExists('tbl_fg_details');
       
    }
}
