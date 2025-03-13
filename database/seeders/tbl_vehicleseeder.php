<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_vehicleseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_vehicle')->insert(array(
					array(
					'company_id' => "10",
					'vehicle_code' => 'VC0010',
					'vehicle_number' => 'UP62AB8055',
					'brand' => 'Hero',
					'type' => '1',
					'capacity' => '22',
					'vehicle_owner' => 'Jack',					
					'warehouse_name' => '1',
					'erp_asset_code' => 'EAC0009',
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'vehicle_code' => 'VC0011',
					'vehicle_number' => 'UP62AB8056',
					'brand' => 'Hero1',
					'type' => '1',
					'capacity' => '221',
					'vehicle_owner' => 'Jacki',					
					'warehouse_name' => '1',
					'erp_asset_code' => 'EAC0008',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}