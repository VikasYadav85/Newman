<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_sales_target_typeseeder extends Seeder 
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_sales_target_type')->insert(array(
					array(
					'target_code' => "TC0003",
					'target_name' => 'million',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'target_code' => "TC0004",
					'target_name' => 'XZA',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
