<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_supplier_typeseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_supplier_type')->insert(array(
					array(
					'supplier_type_code' => "STC0002",
					'supplier_type_name' => 'Realme',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'supplier_type_code' => "STC0003",
					'supplier_type_name' => 'Nokia',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}