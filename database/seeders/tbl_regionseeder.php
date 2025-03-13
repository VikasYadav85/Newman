<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_regionseeder extends Seeder


{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_region')->insert(array(
					array(
					'company_id' => "10",
					'region_code' => 'REC0006',										
					'region_name' => 'East',										
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'region_code' => 'REC0007',										
					'region_name' => 'South',						
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
