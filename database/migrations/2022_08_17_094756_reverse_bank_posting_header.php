<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReverseBankPostingHeader extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_reverse_bank_posting_header', function (Blueprint $table) {
            $table->id();
            $table->string('reverse_bp_code',20)->nullable();
            $table->string('bank_posting_code',20)->nullable();
			$table->string('reverse_bp_date',20)->nullable();
			$table->string('bank_posting_date',20)->nullable();
			$table->string('reverse_by',20)->nullable();
			$table->string('remark',150)->nullable();
			$table->decimal('total_dr',10,2)->nullable();
			$table->decimal('total_cr',10,2)->nullable();
			$table->string('approved_by',25)->nullable();
		    $table->enum('status',['pending', 'approved', 'cancel', 'is_reversal'])->default('pending');
            $table->integer('company_id')->nullable();
            $table->integer('currency')->nullable();
            $table->string('approved_date',20)->nullable();
            $table->string('cancel_date',20)->nullable();
            $table->string('cancel_by',100)->nullable();  
            $table->string('reson',100)->nullable();   
            $table->integer('bank_posting_entry')->nullable();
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
        Schema::dropIfExists('tbl_reverse_bank_posting_header');
    }
}
