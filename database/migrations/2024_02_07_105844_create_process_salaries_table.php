<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessSalariesTable extends Migration
{
   
    public function up()
    {
        Schema::create('process_salaries', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id')->nullable();
            $table->integer('month')->nullable();
            $table->text('emp_id')->nullable();
            $table->enum('status',['Pending','Update','Post'])->default('Pending');
            $table->string('created_user',250)->nullable();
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
        Schema::dropIfExists('process_salaries');
    }
}
