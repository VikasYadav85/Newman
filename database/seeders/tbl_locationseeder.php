<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 

class tbl_locationseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_location')->insert(array(
					array(
					'location_code' => "LC0002",
					'location_name' => 'Uganda',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'location_code' => "LC0003",
					'location_name' => 'India',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}