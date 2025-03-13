<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditNoteHeaderModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_credit_note_header', function (Blueprint $table) {
            $table->id();

            $table->string('credit_code',20);
			$table->string('credit_date',20);
			$table->string('entered_by',20);
			$table->string('remark',150);
			$table->decimal('total_dr',10,2);
			$table->decimal('total_cr',10,2);
			$table->string('approved_by',25);
			$table->string('reson',25)->nullable();
			$table->enum('status',['pending', 'approved', 'cancel', 'is_reversal'])->default('pending');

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
        Schema::dropIfExists('tbl_credit_note_header');
    }
}
