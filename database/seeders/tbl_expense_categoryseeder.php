<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 

class tbl_expense_categoryseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_expense_category')->insert(array(
					array(
					'expense_category_code' => "ECC0002",
					'expense_category' => 'Laptop',													
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'expense_category_code' => "ECC0003",
					'expense_category' => 'Mobile',					
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'Inactive',
					)
					));
   }
}