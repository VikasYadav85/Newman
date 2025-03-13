<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectExpnesesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_project_expenses', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id')->nullable(); 
			$table->string('project_expense_code',25);
			$table->string('project_type_id',25);
			$table->string('supplier_id',25);
			$table->string('expense_date',25); 
			$table->string('expense_amount',25);  
			$table->string('entered_by',25); 
			$table->string('remark',200);
            $table->string('expense_image',250)->nullable(); 
            $table->string('approved_by',50)->nullable(); 
            $table->string('approved_date',50)->nullable(); 
            $table->string('rejected_by',50)->nullable(); 
            $table->string('rejected_date',50)->nullable(); 
            $table->string('rejected_reason',250)->nullable();  
			$table->integer('created_user')->length(11)->nullable();
			$table->integer('updated_user')->length(11)->nullable();
	        $table->enum('status', ['Pending', 'Approved', 'Rejected']); 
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
        Schema::dropIfExists('tbl_project_expenses');
    }
}
