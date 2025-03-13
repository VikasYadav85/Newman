<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class tbl_manage_codeseeder extends Seeder
{  
    public function run()
    {
   $current = Carbon::now();

					DB::table('tbl_manage_code')->insert(array(				
					array(	
				
					'company_code' => "CC0001",
					'customer_code' => 'CUS0001',
					'warehouse_code' => 'WC0001',
					'erp_asset_code' => 'EAC0001',
					'sales_area_code' => 'SAC0001',
					'route_code' => 'RC0001',
					'salesman_code' => 'SC0001',
					'erp_employee_code' => 'EEC0001',
					'material_code' => 'MC0001',
					'erp_material_code' => 'EMC0001',
					'bank_code' => 'BC0001',
					'user_code' => 'UC0001',
					'tax_code' => 'TC0001',
					'discount_code' => 'DC0001',
					'supplier_code' => 'SC0001',
					'outlet_code' => 'OC0001',
					'company_type_code' => 'CTC0001',
					'currency_code' => 'CUC0001',
					'country_code' => 'COC0001',
					'city_code' => 'CIC0001',
					'region_code' => 'REC0001',
					'sub_region_code' => 'SRC0001',
					'customer_type_code' => 'CUTC0001',
					'customer_category_code' => 'CUCC0001',
					'vehicle_brand_code' => 'VBC0001',
					'vehicle_type_code' => 'VTC0001',
					'salesman_type_code' => 'STC0001',
					'uom_code' => 'UOMC0001',
					'category_code' => 'CC0001',
					'brand_code' => 'BC0001',
					'role_code' => 'RC0001',
					'expense_code' => 'EC0001',
					'target_code' => 'TC0001',
					'location_code' => 'LC0001',
					'payment_code' => 'PC0001',
					'supplier_type_code' => 'STC0001',
					'expense_category_code' => 'ECC0001',
					'vehicle_code' => 'VC0001',
					'trading_center_code' => 'TCC0001',
					'invoice_number_code' => 'INC0001',
					'unload_code' => 'UC0001',
					'load_code' => 'LC0001',
					'return_sales_code' => 'RS0001',
					'company_order_code' => 'ORD00001',
					'expense_no' => 'EX0001',
					'company_expense_no' => 'CEX0001',
					'delivery_order_no' => 'DHD00001',
					'company_invoice_no' => 'CIN0001',
					'company_credit_note_number' => 'CCN0001',
					'company_colletion_number' => 'CCL0001',					
					'updated_user' => '1',
					'created_at' => $current,
					'updated_at' => $current,
					)
					));
   }
}
