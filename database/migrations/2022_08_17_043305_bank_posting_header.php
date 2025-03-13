<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class BankPostingHeader extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_bank_posting_header', function (Blueprint $table) {
            $table->id();
            $table->string('bank_posting_code',20);
			$table->string('bank_posting_date',20)->nullable();
			$table->string('entered_by',20)->nullable();
			$table->string('remark',500)->nullable();
			$table->decimal('total_dr',10,2)->nullable();
			$table->decimal('total_cr',10,2)->nullable();
			$table->string('approved_by',25)->nullable();
			$table->string('reson',25)->nullable();
			$table->enum('status',['pending', 'approved', 'cancel', 'is_reversal'])->default('pending');
            $table->integer('company_id')->nullable();
            $table->integer('currency')->nullable();
            $table->string('approved_date',20)->nullable();
            $table->string('cancel_date',20)->nullable();
            $table->string('cancel_by',100)->nullable();  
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
        Schema::dropIfExists('tbl_bank_posting_header');
    }
}
