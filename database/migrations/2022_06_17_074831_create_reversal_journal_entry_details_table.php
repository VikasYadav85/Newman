<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReversalJournalEntryDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_reversal_journal_entry_details', function (Blueprint $table) {
            $table->id();
            $table->string('gl_id',20);
            $table->string('header_id',20);
			$table->string('post_reference',120);
			$table->string('cost_center_id',10);
			$table->decimal('debit',10,2);
			$table->decimal('credit',10,2);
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
        Schema::dropIfExists('tbl_reversal_journal_entry_details');
    }
}
