<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_salesmanseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_salesman')->insert(array(
					array(	
					'company_id' => "001",
					'salesman_type' => 'Cell',
					'salesman_code' => 'SC0012',
					'salesman_name' => 'ABC',
					'salesman_password' => '1234',
					'contact_number' => '+919800000022',
					'block_from_date' => '10/01/2022',					
					'block_to_date' => '10/01/2023',
					'salesman_picture' => 'abc.jpg',
					'erp_employee_code' => 'EEC440',
					'customer_from' => 'XYZ',
					'customer_to' => 'AXZ',
					'invoice_from' => 'ACC',
					'invoice_to' => 'BCC',
					'order_from' => '22',
					'order_to' => '20',
					'delivery_from' => '10',
					'delivery_to' => '5',
					'collection_from' => '7',
					'collection_to' => '5',
					'return_order_from' => '10',
					'return_order_to' => '5',
					'exchange_from' => '40',
					'exchange_to' => '10',
					'block_salesman' => 'ABC',
					'created_user' => '1',
					'created_at' => $current,
					'status' => 'Active',
					),
					array(
					'company_id' => "002",
					'salesman_type' => 'Cell1',
					'salesman_code' => 'SC0013',
					'salesman_name' => 'ABC1',
					'salesman_password' => '12341',
					'contact_number' => '+919800001122',
					'block_from_date' => '11/01/2022',					
					'block_to_date' => '11/01/2023',
					'salesman_picture' => 'abc1.jpg',
					'erp_employee_code' => 'EEC4401',
					'customer_from' => 'XYZ1',
					'customer_to' => 'AXZ1',
					'invoice_from' => 'ACC1',
					'invoice_to' => 'BCC1',
					'order_from' => '20',
					'order_to' => '10',
					'delivery_from' => '5',
					'delivery_to' => '5',
					'collection_from' => '4',
					'collection_to' => '8',
					'return_order_from' => '9',
					'return_order_to' => '6',
					'exchange_from' => '30',
					'exchange_to' => '20',
					'block_salesman' => 'ABC1',
					'created_user' => '2',
					'created_at' => $current,
					'status' => 'inactive',
					)
					));
   }
}
