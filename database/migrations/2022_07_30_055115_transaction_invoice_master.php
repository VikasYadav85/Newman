<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TransactionInvoiceMaster extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		
        Schema::create('tbl_transaction_invoice_master', function (Blueprint $table) {
            $table->increments('id');
			$table->string('invoice_number',20);
			$table->string('salesman_id',20)->length(11)->nullable();
			$table->integer('warehouse_id')->length(11)->nullable();
			$table->string('invoice_date',20);
			$table->integer('customer_name')->length(11)->nullable();
			$table->integer('route_id')->length(11)->nullable();
			$table->integer('region_id')->length(11)->nullable();
			$table->integer('subregion_id')->length(11)->nullable();
			$table->integer('trading_center_id')->length(11)->nullable();
			$table->tinyInteger('created_by_salesman')->default('0');
			$table->string('material_code',20);
			$table->string('uom_id',20);
			$table->integer('quantity');
			$table->integer('header_id');
			$table->decimal('unite_price',10,2);
			$table->decimal('gross_total',10,2);
			$table->decimal('vat',10,2);
			$table->decimal('net_amount',10,2);
			$table->decimal('discount',10,2)->nullable();
			$table->string('discount_id',20)->nullable();
			$table->decimal('total',10,2);
            $table->integer('pricing_plan')->nullable();
            $table->integer('base_qty')->nullable();
            $table->integer('created_user')->nullable();
            $table->integer('updated_user')->nullable();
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
        Schema::dropIfExists('tbl_transaction_invoice_master');

    }
}
