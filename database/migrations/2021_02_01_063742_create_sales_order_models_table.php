<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrderModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
        public function up()
    {
		
        Schema::create('tbl_company_order_header', function (Blueprint $table) {
            $table->integer('id');
			$table->string('company_order_number',20);
			$table->string('delevary_date',20);
			$table->string('customer_name',20);
			$table->string('remark',100);
			$table->integer('currency_id',20); 
			$table->decimal('total_gross',10,2);
			$table->decimal('total_Excise',10,2);
			$table->decimal('total_vat',10,2);
			$table->decimal('net_total_amount',10,2);
			$table->decimal('total_discount',10,2)->nullable();
			
			$table->decimal('total_order_value',10,2);			           
			$table->integer('distribution_type_id');
			$table->integer('region_id');
			$table->integer('subregion_id');
			$table->integer('warehouse_id');
			$table->integer('order_type_id');
			$table->string('tin_no',15);
		
	
			$table->integer('created_user');
			$table->integer('updated_user');
			//$table->enum('is_deliver','0', '1');
			$table->timestamps();
        });  
		
		Schema::create('tbl_company_order_detail', function (Blueprint $table) {
            $table->integer('id');
			$table->string('material_code',20);
			$table->string('uom',20);
			$table->string('quantity',20);
			$table->string('header_id',20);
			$table->decimal('unite_price',10,2);
			$table->decimal('gross_total',10,2);
			$table->decimal('vat',10,2);
			$table->decimal('excise',10,2);
			$table->decimal('net_amount',10,2);
			$table->decimal('discount',10,2)->nullable();
			$table->string('discount_id',20)->nullable();
			$table->decimal('total',10,2);
			$table->integer('return_type');
			$table->integer('base_qty');
			$table->integer('resion');
			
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
        Schema::dropIfExists('tbl_company_order_header','tbl_company_order_detail');
    }
}
