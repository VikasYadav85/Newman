<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_unit_of_measurementseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_unit_of_measurement')->insert(array(
					array(
					'uom_code' => "UOMC0005",
					'uom_name' => 'MG',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'uom_code' => "UOMC0006",
					'uom_name' => 'KG',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}