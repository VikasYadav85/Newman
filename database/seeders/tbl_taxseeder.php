<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_taxseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_tax')->insert(array(
					array(
					'company_id' => "10",
					'tax_code' => 'TC0010',
					'tax_name' => 'IT',
					'tax_percentage' => '80%',
					'tax_amount' => '219000',					
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'tax_code' => 'TC0011',
					'tax_name' => 'IT Company',
					'tax_percentage' => '75%',
					'tax_amount' => '219990',	
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
