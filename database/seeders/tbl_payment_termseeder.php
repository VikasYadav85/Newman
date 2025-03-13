<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_payment_termseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_payment_term')->insert(array(
					array(
					'payment_code' => "PC0002",
					'payment_term' => 'All',													
					'condition' => 'Marketing',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'payment_code' => "PC0003",
					'payment_term' => 'Any',					
					'condition' => 'Wholesale',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}