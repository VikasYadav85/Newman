<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
//use Faker\Factory as Faker;
class tbl_companyseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_company')->insert(array(
					array(
					'company_logo' => "app.jpg",
					'company_code' => 'CC0009',
					'company_name' => 'Apple',
					'company_type' => '1',
					'currency' => '2',
					'address' => 'Jaunpur U.P',
					'city' => '4',
					'country' => '1',
					'email_id' => 'apple.mobile@gmail.com',
					'contact_no' => '+919852000000',
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_logo' => "app1.jpg",
					'company_code' => 'CC0008',
					'company_name' => 'Nokia',
					'company_type' => '1',
					'currency' => '1',
					'address' => 'kampala Uganda',
					'city' => '3',
					'country' => '2',
					'email_id' => 'nokiamobile@gmail.com',
					'contact_no' => '+91981110000',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
