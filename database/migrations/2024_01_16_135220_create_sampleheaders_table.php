<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSampleheadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sampleheaders', function (Blueprint $table) {
            $table->id();

            $table->string('company_id', 200)->nullable();
            $table->string('invoice_number', 200)->nullable();
            $table->string('invoice_date', 200)->nullable();
            $table->string('cash_customer', 200)->nullable();
            $table->string('customer_name', 200)->nullable();
            $table->string('warehouse_id', 200)->nullable();
            $table->string('salesman_id', 200)->nullable();
            $table->string('region_id', 200)->nullable();
            $table->string('route_id', 200)->nullable();
            $table->string('delivery_id', 200)->nullable();
            $table->string('delivery_salesman_id', 200)->nullable();
            $table->string('subregion_id', 200)->nullable(); 
            $table->string('trading_center_id', 200)->nullable();
            $table->string('pricing_plan_id', 200)->nullable();
            $table->string('remark', 200)->nullable();
            $table->string('is_counter', 200)->nullable();
            $table->string('is_counter_collection', 200)->nullable();
            $table->string('counter_sales_code', 200)->nullable();
            $table->string('total_gross', 200)->nullable();
            $table->string('footer_total', 200)->nullable();
            $table->string('total_vat', 200)->nullable();
            $table->string('total_discount', 200)->nullable();
            $table->string('net_total_amount', 200)->nullable();
            $table->string('total_invoice_value', 200)->nullable();
            $table->string('jv_id', 200)->nullable();
            $table->string('journal_entry_date', 200)->nullable();
            $table->string('journal_entry_code', 200)->nullable();
            $table->string('currency_id', 200)->nullable();
            $table->string('created_user', 200)->nullable();
            $table->string('created_by', 200)->nullable(); 
            $table->string('ura_invoiceId', 200)->nullable();
            $table->string('ura_invoiceNo', 200)->nullable();
            $table->string('ura_antifakeCode', 200)->nullable();
            $table->string('ura_qrCode', 200)->nullable();
            $table->string('qr_image', 200)->nullable();
            $table->string('efris_posted', 200)->nullable();
            $table->string('updated_user', 200)->nullable();
            $table->string('efris_return_flag', 200)->nullable();
            $table->string('trip_id', 200)->nullable();
            $table->string('created_by_salesman', 200)->nullable();
            $table->string('invoie_type', 200)->nullable();
            $table->string('reverse_flag', 200)->nullable();
            $table->string('reverse_by', 200)->nullable();
            $table->string('reverse_date', 200)->nullable();
            $table->string('reverse_resoan', 200)->nullable();
            $table->string('reverse_jv_id', 200)->nullable();
            $table->string('reverse_journal_entry_code', 200)->nullable();
            $table->string('reverse_journal_entry_date', 200)->nullable();
            $table->string('counter_sales_dil_jv_id', 200)->nullable();
            $table->string('counter_sales_dil_jv_code', 200)->nullable();
            $table->string('counter_sales_dil_jv_date', 200)->nullable();
            $table->string('counter_sales_invo_jv_id', 200)->nullable();
            $table->string('counter_sales_invo_jv_code', 200)->nullable();
            $table->string('counter_sales_invo_jv_date', 200)->nullable();
            $table->string('approved_by', 200)->nullable();
            $table->string('approved_date', 200)->nullable();
            $table->string('collection_date', 200)->nullable();
            $table->string('collected_by', 200)->nullable();
            $table->string('cancel_by', 200)->nullable();
            $table->string('cancel_date', 200)->nullable();
            $table->string('status', 200)->nullable();
            $table->string('reason', 200)->nullable();
            $table->string('paid_collection', 200)->nullable();
            $table->string('remaining_collection', 200)->nullable();
            $table->string('collection_outstanding', 200)->nullable();
            $table->string('collection_status', 200)->nullable();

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
        Schema::dropIfExists('sampleheaders');
    }
}
