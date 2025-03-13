<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_material_categoryseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_material_category')->insert(array(
					array(
					'category_code' => "CC0011",
					'category_name' => 'Biscuit',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'category_code' => "CC0010",
					'category_name' => 'Juice',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}