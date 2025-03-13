<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReverseBankPostingDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_reverse_bank_posting_details', function (Blueprint $table) {
            $table->id();
            $table->string('bank_gl_id',20)->nullable();
            $table->string('header_id',20)->nullable();
			$table->string('post_reference',120)->nullable();
			$table->string('cost_center_id',10)->nullable();
			$table->decimal('debit',10,2)->nullable();
			$table->decimal('credit',10,2)->nullable();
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
        Schema::dropIfExists('tbl_reverse_bank_posting_details');
    }
}
