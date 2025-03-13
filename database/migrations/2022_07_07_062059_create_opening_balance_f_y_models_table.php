<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpeningBalanceFYModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
            Schema::create('tbl_opening_balance_f_y', function (Blueprint $table) {
            $table->id();
            $table->string('company_code');
            $table->date('fin_start_date');
            $table->date('fin_end_date');
            $table->string('name');
            $table->string('nu_open_amount');
            $table->string('ch_open_type');
            $table->string('status')->default('active');
            $table->unsignedBigInteger('update_by');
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
        Schema::dropIfExists('tbl_opening_balance_f_y');
    }
}
