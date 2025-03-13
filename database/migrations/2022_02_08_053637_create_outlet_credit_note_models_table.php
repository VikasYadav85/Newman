<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutletCreditNoteModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_outlet_credit_note_header', function (Blueprint $table) {

            $table->id();

			$table->integer('distibutor_id',20);
			$table->integer('warehouse_id',20);
			$table->integer('outlet_id',20);
			$table->string('outlet_return_sales_no',20);
			$table->string('remark',200);
			$table->decimal('total_gross',10,2);
			$table->string('currency',20);
			$table->decimal('total_invoice_value',10,2);
            $table->decimal('total_vat',10,2);
			$table->decimal('total_discount',10,2)->nullable();
			$table->decimal('net_total_amount',10,2);
            $table->integer('created_user')->length(11)->nullable();
			$table->integer('updated_user')->length(11)->nullable();


            $table->timestamps();
        });
			Schema::create('tbl_outlet_credit_note_details', function (Blueprint $table) {

            $table->integer('id');
            
			$table->string('material_id',20);
			$table->string('uom',20);
			$table->string('quantity',20);
			$table->string('header_id',20);
			$table->decimal('unite_price',10,2);
			$table->decimal('gross_total',10,2);
			$table->string('return_type',20);
			$table->string('resion_type',100);
			$table->decimal('total',10,2);
            $table->integer('base_qty');    
			$table->string('vat',20);
			$table->string('net_amount',20);
			$table->string('discount',20)->nullable();

            $table->integer('created_user')->length(11)->nullable();
			$table->integer('updated_user')->length(11)->nullable();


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
        Schema::dropIfExists('tbl_outlet_credit_note_header','tbl_outlet_credit_note_details');
    }
}
