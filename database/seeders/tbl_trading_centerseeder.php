<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_trading_centerseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_trading_center')->insert(array(
					array(
					'trading_center_code' => "TCC003",
					'trading_name' => 'Hero',
					'route_code' => 'BSB',					 												
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'trading_center_code' => "TCC004",
					'trading_name' => 'Honda',
					'route_code' => 'JNU',		
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
