<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_customerseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_customer')->insert(array(
					array(
					'company_id' => "10",
					'customer_type' => '2',
					'customer_category' => '2',
					'customer_code' => 'CUS0005',
					'customer_name' => 'Jack',
					'tin_no' => '9877',
					'address' => 'Yaswant katra Jaunpur',
					'city' => '4',
					'country' => '2',
					'email' => 'herohonda@gmail.com',
					'contact_no' => '9852088800',
					'payment_term' => '1',
					'credit_limit' => '900010',
					'credit_days' => '50',
					'region' => '1',
					'sub_region' => '3',
					'route_id' => '5',
					'trading_center_id' => '7',
					'bank_account_name1' => 'Jack',
					'bank_account_number1' => '9852001000',
					'bank_branch1' => 'Jaunpur',
					'bank_account_name2' => 'Jack2',
					'bank_account_number2' => '91001990000',
					'bank_branch2' => 'Jaunpur2',
					'latitude' => 'pass',
					'longitude' => 'abc',
					'thresold_frequency' => 'xyz',
					'erp_customer' => '20',
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'customer_type' => '2',
					'customer_category' => '2',
					'customer_code' => 'CUS0004',
					'customer_name' => 'Jackee',
					'tin_no' => '54433',
					'address' => 'Yaswant katra bsb',
					'city' => '3',
					'country' => '1',
					'email' => 'hero@gmail.com',
					'contact_no' => '9852088888',
					'payment_term' => '1',
					'credit_limit' => '9000',
					'credit_days' => '25',
					'region' => '2',
					'sub_region' => '3',
					'route_id' => '6',
					'trading_center_id' => '8',
					'bank_account_name1' => 'Jackee',
					'bank_account_number1' => '9850001000',
					'bank_branch1' => 'bsb',
					'bank_account_name2' => 'Jackee2',
					'bank_account_number2' => '919001990000',
					'bank_branch2' => 'bsb1',
					'latitude' => 'pas',
					'longitude' => 'ab',
					'thresold_frequency' => 'xy',
					'erp_customer' => '21',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}