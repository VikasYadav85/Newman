<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
class tbl_expense_typeseeder extends Seeder

{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_expense_type')->insert(array(
					array(
					'expense_code' => "EC0003",
					'expense_name' => 'JBL',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'expense_code' => "EC0002",
					'expense_name' => 'Boat',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}