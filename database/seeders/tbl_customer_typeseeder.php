<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_customer_typeseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_customer_type')->insert(array(
					array(
					'id' => '1',
					'customer_type_code' => "CUTC0001",
					'customer_type_name' => 'Distributor Customer',													
					'created_user' => '10',
					'updated_user' => '1',
					'created_at' => $current,
					'updated_at' => $current,
					'status' => 'Active',
					),
					array(
					'id' => '2',
					'customer_type_code' => "CUTC0002",
					'customer_type_name' => 'Company Customer',					
					'created_user' => '10',
					'updated_user' => '1',
					'created_at' => $current,
					'updated_at' => $current,
					'status' => 'Active',
					),
					array(
					'id' => '3',
					'customer_type_code' => "CUTC0008",
					'customer_type_name' => 'Merchandiser Customer',					
					'created_user' => '10',
					'updated_user' => '1',
					'created_at' => $current,
					'updated_at' => $current,
					'status' => 'Active',
					)
					));
   }
}
