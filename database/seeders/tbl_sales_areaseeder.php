<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_sales_areaseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_sales_area')->insert(array(
					array(
					'company_id' => "10",
					'sales_area_code' => 'SAC0010',
					'sales_area_name' => 'Jnu1',
					'warehouse' => '1',
					'region' => '1',
					'sub_region' => '3',					 
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'sales_area_code' => 'SAC0011',
					'sales_area_name' => 'bsb1',
					'warehouse' => '1',
					'region' => '1',
					'sub_region' => '3',	
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}