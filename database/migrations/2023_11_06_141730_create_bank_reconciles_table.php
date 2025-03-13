<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBankReconcilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_bank_reconciles', function (Blueprint $table) {
            $table->id();
            $table->string('bank_id')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->decimal('total',10,2)->nullable();
            $table->enum('transaction_type',['debit','credit'])->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_bank_reconciles_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('header_id');
            $table->foreign('header_id')->references('id')->on('tbl_bank_reconciles')->onDelete('cascade');
            $table->integer('journal_code_id')->nullable();
            $table->date('transaction_date')->nullable();
            $table->string('transaction_type',200)->nullable();
            $table->decimal('amount',10,2)->nullable();
            $table->enum('reconcile',['0','1'])->nullable();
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
        Schema::dropIfExists('tbl_bank_reconciles');
        Schema::dropIfExists('tbl_bank_reconciles_details');

    }
}
