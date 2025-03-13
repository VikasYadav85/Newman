<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_countryseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_country')->insert(array(
					array(
					'country_code' => "COC0004",
					'country_name' => 'India',										
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'country_code' => "COC0005",
					'country_name' => 'Uganda',						
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
