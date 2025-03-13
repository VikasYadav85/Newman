<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_clientseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_client')->insert(array(
					array(
					'client_code' => "CL0021",
					'client_name' => 'Harry',
					'country' => '1',					
					'max_uom' => '5',					
					'created_user' => '11',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'client_code' => "CL0022",
					'client_name' => 'Harry1',
					'country' => '2',					
					'max_uom' => '4',					
					'created_user' => '12',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
