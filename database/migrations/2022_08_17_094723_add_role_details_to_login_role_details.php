<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoleDetailsToLoginRoleDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_login_user_role_info', function (Blueprint $table) {
            $table->id();
            $table->string('user_id',20)->nullable();
            $table->string('user_role_id',20)->nullable();
            $table->string('regin_id',20)->nullable();
			$table->string('sub_region_id',20)->nullable();
			$table->string('distributor_id',20)->nullable();
			$table->string('warehouse_id',500)->nullable();
			$table->string('route_id',500)->nullable();
			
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
        Schema::table('login_role_details', function (Blueprint $table) {
            //
        });
    }
}
