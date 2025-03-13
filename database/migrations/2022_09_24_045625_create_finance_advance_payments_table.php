<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinanceAdvancePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_finance_advance_payment', function (Blueprint $table) {
            $table->id();
			$table->string('fin_advance_paym_code',20);
            $table->integer('company_id');
			$table->string('supplier_id',20);
			$table->date('adv_date');
			$table->decimal('adv_amount',10,2);
		 	$table->string('adv_bank_gl',20);
			$table->string('comment',200);
            $table->enum('status', ['pending', 'approve','rejected']);
			$table->string('currency',10);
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
        Schema::dropIfExists('tbl_finance_advance_payment');
    }
}
