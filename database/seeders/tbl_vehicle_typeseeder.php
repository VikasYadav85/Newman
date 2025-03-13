<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_vehicle_typeseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_vehicle_type')->insert(array(
					array(
					'vehicle_type_code' => "VTC0002",
					'vehicle_type_name' => 'Tata Moters',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'vehicle_type_code' => "VTC0003",
					'vehicle_type_name' => 'Bajaj Bike',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}