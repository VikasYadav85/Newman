<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_sub_regionseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_sub_region')->insert(array(
					array(
					'region' => "1",
					'sub_region_code' => 'SRC0009',										
					'sub_region_name' => 'SRN',										
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'region' => "2",
					'sub_region_code' => 'SRC0008',										
					'sub_region_name' => 'North',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
