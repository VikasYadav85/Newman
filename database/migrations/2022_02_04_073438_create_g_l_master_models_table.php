<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGLMasterModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_gl_master', function (Blueprint $table) {
            $table->integer('id');
            $table->string('gl_code',20);
            $table->string('gl_name',120);
            $table->string('account_group',20);
            $table->string('account_sub_group',20);
            $table->integer('gl_type',20);
			$table->integer('created_user')->length(11)->nullable();
			$table->integer('updated_user')->length(11)->nullable();
            $table->enum('status', ['active', 'inactive']);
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
        Schema::dropIfExists('tbl_gl_master');
    }
}
