<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_salesman_typeseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_salesman_type')->insert(array(
					array(
					'salesman_type_code' => "STC0005",
					'salesman_type_name' => 'Abc',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'salesman_type_code' => "STC0004",
					'salesman_type_name' => 'Xyz',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}