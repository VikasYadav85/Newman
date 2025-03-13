<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_pricing_planseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_pricing_plan')->insert(array(
					array(
					'company_id' => "10",
					'plan_name' => 'DSY',
					'price_applied_on' => 'Route',
					'valid_from' => '2022-01-22',
					'valid_to' => '2023-01-21',					 
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					
					array(
					'company_id' => "10",
					'plan_name' => 'DY',
					'price_applied_on' => 'Route',
					'valid_from' => '2021-01-20',
					'valid_to' => '2023-01-19',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
