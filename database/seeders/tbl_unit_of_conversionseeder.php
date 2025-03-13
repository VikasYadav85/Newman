<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_unit_of_conversionseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_unit_of_conversion')->insert(array(
					array(
					'uom_code' => "UOMC0002",
					'uom_name' => 'PCS',													
					'alternate_unit' => '2500',													
					'conversion' => '222',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'uom_code' => "UOMC0003",
					'uom_name' => 'CSE',													
					'alternate_unit' => '4000',													
					'conversion' => '411',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
