<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_cityseeder extends Seeder


{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_city')->insert(array(
					array(
					'city_code' => "CC0004",
					'city_name' => 'Jaunpur',										
					'Country_id' => '01',										
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'city_code' => "CC0005",
					'city_name' => 'Campala',						
					'Country_id' => '02',						
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
