<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvancePayableHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advance_payable_histories', function (Blueprint $table) {
            $table->id();
            $table->string('company_id',20);
            $table->string('update_count',20);
            $table->string('employee_name',200);
            $table->string('Position',200);
            $table->string('Department',200);
            $table->string('Advance_Type',200);
            $table->string('Amount',200);
            $table->string('advance_date',200);
            $table->string('Entered_By',200);
            $table->string('Prepared_Date',200);
            $table->string('Approved_By',200);
            $table->string('Advance_Remark',200);
            $table->string('File_Upload',200);
            $table->string('created_user',20);
            $table->string('updated_user',20);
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
        Schema::dropIfExists('advance_payable_histories');
    }
}
