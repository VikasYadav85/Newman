<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_discountseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_discount')->insert(array(
					array(
					'company_id' => "10",
					'discount_code' => 'DC005',
					'discount_name' => 'Hero',
					'discount_percentage' => '12%',
					'discount_amount' => '25999',
					'discount_on' => 'Invoice',
					'distributor' => 'Bike',					
					'customer_type' => 'Hero1',
					'customer_category' => 'bi',
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'discount_code' => 'DC006',
					'discount_name' => 'Honda',
					'discount_percentage' => '15%',
					'discount_amount' => '20999',
					'discount_on' => 'Invoice value',
					'distributor' => 'Bike',					
					'customer_type' => 'Honda1',
					'customer_category' => 'bi',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
