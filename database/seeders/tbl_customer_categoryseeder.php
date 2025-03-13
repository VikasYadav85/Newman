<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_customer_categoryseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_customer_category')->insert(array(
					array(
					'customer_category_code' => "CUCC0007",
					'customer_category_name' => 'Nokia',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'customer_category_code' => "CUCC0008",
					'customer_category_name' => 'Hero',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
