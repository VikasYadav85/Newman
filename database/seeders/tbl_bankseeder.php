<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_bankseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_bank')->insert(array(
					array(
					'company_id' => "10",
					'bank_code' => '1010',
					'bank_name' => 'BOB',
					'bank_account_number' => '880000011',
					'branch' => 'Jnu',
					'country' => 'India',
					'city' => 'Jaunpur',					
					'address' => 'Ambedkar tirha',
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'bank_code' => '1011',
					'bank_name' => 'SBI',
					'bank_account_number' => '50000000011',
					'branch' => 'Jnp',
					'country' => 'India',
					'city' => 'Jaunpur',					
					'address' => 'Ambedkar jaunpur',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
