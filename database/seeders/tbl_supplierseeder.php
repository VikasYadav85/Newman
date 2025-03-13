<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class tbl_supplierseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_supplier')->insert(array(
					array(
					'company_id' => "10",
					'supplier_type' => 'Bank',
					'supplier_code' => 'SC0010',
					'supplier_name' => 'BOB',
					'tin_number' => '2DS19000Y',					
					'supplier_currency' => 'Rupees',					
					'payment_term' => 'Any',					
					'country' => 'India',					
					'city' => 'BSB',					
					'address' => 'BSB U.P',					
					'email_id' => 'bob1234@gmail.com',					
					'contact_number' => '+91980000200',					
					'bank_account_number1' => '219000100000',					
					'bank_account_number2' => '2190001201212',					
					'bank_branch' => 'BSB',					
					'erp_material_code' => '2141',					
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'supplier_type' => 'Bank',
					'supplier_code' => 'SC0011',
					'supplier_name' => 'HDFC',
					'tin_number' => '2DS190040Y',					
					'supplier_currency' => 'Rupees',					
					'payment_term' => 'Any',					
					'country' => 'India',					
					'city' => 'jnu',					
					'address' => 'jnu U.P',					
					'email_id' => 'hdfc1234@gmail.com',					
					'contact_number' => '+91980000222',					
					'bank_account_number1' => '2190001003220',					
					'bank_account_number2' => '21900012017777',					
					'bank_branch' => 'jnu',					
					'erp_material_code' => '21855',		
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
