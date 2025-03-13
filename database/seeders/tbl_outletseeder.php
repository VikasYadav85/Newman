<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_outletseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_outlet')->insert(array(
					array(
					'company_id' => "10",
					'outlet_code' => 'OC0012',
					'outlet_name' => 'ABA',
					'contact_persion' => 'ABB',
					'contact_number' => '+919701001212',					
					'country' => 'India',					
					'city' => 'jaunpur',					
					'address' => 'Juanpur Uttar Pradesh',														
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "10",
					'outlet_code' => 'OC0013',
					'outlet_name' => 'ABC',
					'contact_persion' => 'ABD',
					'contact_number' => '+9174445001212',					
					'country' => 'India',					
					'city' => 'Lucknow',					
					'address' => 'Virndavan Yojana Lucknow Uttar Pradesh',	
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
