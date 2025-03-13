<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CashDeposit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
          {
                Schema::create('tbl_cash_deposit', function (Blueprint $table) {
                $table->id();
                $table->integer('route_id')->length(11)->nullable();
                $table->enum('deposit_type', ['0', '1', '2']);
                
                $table->string('deposit_bank_name')->length(25)->nullable();
                $table->string('deposit_branch')->length(25)->nullable();
                $table->string('deposit_address')->length(25)->nullable();
                $table->string('deposit_date')->length(25)->nullable();
                $table->string('deposit_amount')->length(25)->nullable();
                $table->string('deposit_remark')->length(250)->nullable();
                $table->string('upload_receipt')->length(250)->nullable();
                $table->string('mobile_line')->length(25)->nullable();
                $table->string('mobile_number')->length(25)->nullable();
                $table->string('mobile_registered_name')->length(25)->nullable();
                $table->string('agent_name')->length(25)->nullable();
                $table->string('agent_number')->length(25)->nullable();
                $table->string('status')->length(25)->nullable();
               
                $table->integer('warehouse_id')->length(11)->nullable();
                $table->integer('salesman_id')->length(11)->nullable();
                $table->integer('region_id')->length(11)->nullable();
                $table->integer('sub_region_id')->length(11)->nullable();
                $table->integer('vehicle_id')->length(11)->nullable();
                $table->integer('currency_id')->length(11)->nullable(); 
    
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
        Schema::dropIfExists('tbl_cash_deposit');
    }
}
