<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_brand_typeseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_brand_type')->insert(array(
					array(
					'brand_code' => "BC0003",
					'brand_name' => 'Realme Mobile',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'brand_code' => "BC0004",
					'brand_name' => 'Nokia Mobile',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}