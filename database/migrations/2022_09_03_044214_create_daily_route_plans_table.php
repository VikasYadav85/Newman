<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDailyRoutePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_daily_route_plans', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('route_id')->nullable();
            $table->unsignedBigInteger('salesman_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('sub_region_id')->nullable();
            $table->time('check_in_time');
            $table->time('check_out_time');
            $table->boolean('shop_open')->comment('0:open 1:close')->nullable();
            $table->string('lat')->nullable();
            $table->string('long')->nullable();
            $table->boolean('plan_visite')->comment('0:plan 1:unplan')->nullable();
            $table->boolean('used_pass')->comment('0:used 1:not used')->nullable();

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
        Schema::dropIfExists('tbl_daily_route_plans');
    }
}
