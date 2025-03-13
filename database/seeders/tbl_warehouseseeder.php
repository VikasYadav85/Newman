<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_warehouseseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_warehouse')->insert(array(
					array(
					'company_id' => "10",
					'warehouse_code' => 'WC0010',
					'warehouse_name' => 'Apple',
					'distributor' => 'Mobile',
					'region' => '1',
					'sub_region' => '2',
					'warehouse_manager' => 'Jaunpur',					
					'contact_no' => '+919852000440',
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'warehouse_code' => 'WC0011',
					'warehouse_name' => 'Apple1',
					'distributor' => 'Mobile',
					'region' => '1',
					'sub_region' => '2',
					'warehouse_manager' => 'Jaunpur2',					
					'contact_no' => '+91984440000',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
