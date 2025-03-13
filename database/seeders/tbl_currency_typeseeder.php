<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_currency_typeseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_currency_type')->insert(array(
					array(
					'currency_code' => "CUC0021",
					'currency_name' => 'Rupees',										
					'currency_notation' => 'India',										
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'currency_code' => "CUC0022",
					'currency_name' => 'Dollar',										
					'currency_notation' => 'Uganda',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}
