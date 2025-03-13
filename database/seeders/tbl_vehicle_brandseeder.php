<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_vehicle_brandseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_vehicle_brand')->insert(array(
					array(
					'vehicle_brand_code' => "VBC0002",
					'vehicle_brand_name' => 'Tata',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'vehicle_brand_code' => "VBC0003",
					'vehicle_brand_name' => 'HP',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}