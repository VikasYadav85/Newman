<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_routeseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_route')->insert(array(
					array(
					'company_id' => "10",
					'route_code' => 'SAC0010',
					'route_name' => 'Hero',
					'route_description' => 'jnu1',
					'sales_area_name' => '1',
					'warehouse_name' => '1',					 
					'vehicle_number' => '2',					 
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'route_code' => 'RC0011',
					'route_name' => 'Honda',
					'route_description' => 'jnu',
					'sales_area_name' => '1',
					'warehouse_name' => '2',					 
					'vehicle_number' => '1',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}