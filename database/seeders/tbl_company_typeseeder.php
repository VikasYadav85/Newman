<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_company_typeseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_company_type')->insert(array(
					array(
					'company_type_code' => "CTC0021",
					'company_type_name' => 'IT',										
					'created_user' => '10',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_type_code' => "CTC0022",
					'company_type_name' => 'Bank',					
					'created_user' => '10',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
