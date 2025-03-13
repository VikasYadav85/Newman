<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BrandTypeModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MaterialWiseSaleReportExport;
use PDF;

class MaterialWiseSaleReportController extends Controller
{
    
    public function list()
	 {		
		$group=DB::table('tbl_material_category')
			->select('tbl_material_category.id','tbl_material_category.category_code','tbl_material_category.category_name')
			->where('status','=','active')
			->get();

		$category=DB::table('tbl_material_category_new')
			->select('tbl_material_category_new.id','tbl_material_category_new.category_codes','tbl_material_category_new.category_names')
			->where('status','=','active')
			->get();

		$brand_type=BrandTypeModel::where('status','=','active')->get();
		$material=MaterialMasterModel::where('status','=','active')->get();

		return view('Report.material_wise_sale_report_list',compact('group','category','brand_type','material'));  
	 }
 
	 public function get_material_wise_sale_report($fromdate,$todate,$type,$v_type,$group_type,$brand_type,$material_type,$category_type)
	  {
			  $html="";
			  $html .= "<table class='table table-bordered'>
					<thead>
					<tr>
						<th>Invoice Code</th> 
						<th>Invoice Date</th> 
						<th>Item</th> 
						<th>Qty</th> 
						<th>Invoice Value</th> 
						<th>Return Value</th> 
						<th>Sales Value</th> 
					</tr>
					</thead>
					<tbody>";
				 
			 if($type==1)
			  {        
				$query = DB::table('tbl_company_invoice_details as details')
					->leftJoin('tbl_company_invoice_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_company_order_header as header', 'invoice_header.order_id', '=', 'header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"));
				
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query->groupBy('details.material_id', 'details.header_id');
					
			    $query1 = DB::table('tbl_return_order_detail as details')
					->leftJoin('tbl_return_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_order_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				
					if ($fromdate) {
						$query1->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query1->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
			       $query1->groupBy('details.material_id', 'details.header_id');
			
			    $query2 = DB::table('tbl_company_order_detail as details')
					->leftJoin('tbl_company_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.company_order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate) {
						$query2->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query2->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query2->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query2->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery = $query->union($query1)->union($query2);
					$result = $finalQuery->get();
					

			  }   
			 if($type==2)
			  {
 
				$query = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'inv_id0' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','0');
				
					if ($fromdate) {
						$query->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query->whereIn('details.material_code', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query->groupBy('details.material_code', 'details.header_id');
					
			    $query1 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id0' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate) {
						$query1->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query1->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
			       $query1->groupBy('details.material_id', 'details.header_id');
			
			    $query2 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id0' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate) {
						$query2->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query2->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query2->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query2->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery = $query->union($query1)->union($query2);
					$result = $finalQuery->get();
   
			  }
			 if($type==3)
			  {
				  
					$query = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'inv_id1' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','1');
				
					if ($fromdate) {
						$query->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query->whereIn('details.material_code', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query->groupBy('details.material_code', 'details.header_id');
					
			    $query1 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id1' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate) {
						$query1->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query1->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
			       $query1->groupBy('details.material_id', 'details.header_id');
			
			    $query2 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id1' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate) {
						$query2->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query2->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query2->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query2->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery = $query->union($query1)->union($query2);
					$result = $finalQuery->get();

			  }
			  if($type==0){

				$query = DB::table('tbl_company_invoice_details as details')
					->leftJoin('tbl_company_invoice_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_company_order_header as header', 'invoice_header.order_id', '=', 'header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"));
				
					if ($fromdate) {
						$query->whereDate('header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query->whereDate('header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query->groupBy('details.material_id', 'details.header_id');
					
			    $query1 = DB::table('tbl_return_order_detail as details')
					->leftJoin('tbl_return_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_order_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				
					if ($fromdate) {
						$query1->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query1->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query1->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query1->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query1->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
			       $query1->groupBy('details.material_id', 'details.header_id');
			
			    $query2 = DB::table('tbl_company_order_detail as details')
					->leftJoin('tbl_company_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.company_order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'sale_id' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate) {
						$query2->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query2->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query2->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query2->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query2->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query2->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery1 = $query->union($query1)->union($query2);
					// $result = $finalQuery->get();


					$query3 = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'inv_id0' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','0');
				
					if ($fromdate) {
						$query3->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query3->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query3->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query3->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query3->whereIn('details.material_code', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query3->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query3->groupBy('details.material_code', 'details.header_id');
					
			    $query4 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id0' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate) {
						$query4->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query4->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query4->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query4->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query4->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query4->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
			       $query4->groupBy('details.material_id', 'details.header_id');
			
			    $query5 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id0' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate) {
						$query5->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query5->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query5->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query5->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query5->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query5->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query5->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery2 = $query3->union($query4)->union($query5);
					// $result1 = $finalQuery1->get();
				 

					$query6 = DB::table('tbl_route_invoice_details as details')
				    ->leftJoin('tbl_route_invoice_header as invoice_header','details.header_id','=','invoice_header.id')
                    ->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.invoice_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code', 'tbl_material_master.material_name', DB::raw("'inv_id1' as id"), DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw("'Invoice' as record_type"))
					->where('invoice_header.is_counter','=','1');
				
					if ($fromdate) {
						$query6->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query6->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query6->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query6->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query6->whereIn('details.material_code', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query6->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query6->groupBy('details.material_code', 'details.header_id');
					
			    $query7 = DB::table('tbl_return_sales_details as details')
					->leftJoin('tbl_return_sales_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids', 'invoice_header.return_number as company_invoice_number', 'invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id1' as id"), DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Return' as record_type"));
				 
					if ($fromdate) {
						$query7->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query7->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query7->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query7->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query7->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query7->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
			       $query7->groupBy('details.material_id', 'details.header_id');
			
			    $query8 = DB::table('tbl_route_order_details as details')
					->leftJoin('tbl_route_order_header as invoice_header', 'details.header_id', '=', 'invoice_header.id')
					->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->select('invoice_header.id as ids','invoice_header.order_number as company_invoice_number','invoice_header.created_at', 'tbl_material_master.material_code','tbl_material_master.material_name', DB::raw("'inv_id1' as id"),DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'), DB::raw("'Sale' as record_type"));
				
					if ($fromdate) {
						$query8->whereDate('invoice_header.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query8->whereDate('invoice_header.created_at', '<=', $todate);
					}
					if ($group_type != 0) {
						$query8->whereIn('tbl_material_master.material_category_id', explode(",", $group_type));
					}
					if ($brand_type != 0) {
						$query8->whereIn('tbl_material_master.brand', explode(",", $brand_type));
					}
					if ($material_type != 0) {
						$query8->whereIn('details.material_id', explode(",", $material_type));
					}
					if ($category_type != 0) {
						$query8->whereIn('tbl_material_master.material_category_new_id', explode(",", $category_type));
					}
					$query8->groupBy('details.material_id', 'details.header_id');
					
					$finalQuery3 = $query6->union($query7)->union($query8);
					$finaldata=$finalQuery1->union($finalQuery2)->union($finalQuery3);
				    $result = $finaldata->get();
 
			  }
			    // dd($result);
			  $total=0;
			  $total1=0;
			  $total2=0;
				foreach($result as $key=>$get_invoice_data)
				 {
					   
					$html .= "<tr class='popup' data-id='".$get_invoice_data->id."' data-sale='".$get_invoice_data->ids."' data-type='".$get_invoice_data->record_type."'>";
                    $html .= "<td class='text-left'>" . $get_invoice_data->company_invoice_number . "</td>";
					$html .= "<td class='text-left'>" . date("d-m-Y", strtotime($get_invoice_data->created_at)) . "</td>";
					$html .= "<td class='text-left'>" . $get_invoice_data->material_code . '-' . $get_invoice_data->material_name . "</td>";
					$html .= "<td class='text-right'>" . (isset($get_invoice_data->base_qty) ? $get_invoice_data->base_qty : '0') . "</td>";
				    $html .= "<td class='text-right'>" . ($get_invoice_data->record_type === 'Invoice' ? number_format($get_invoice_data->total, 2) : '0.00') . "</td>";
					$html .= "<td class='text-right'>" . ($get_invoice_data->record_type === 'Return' ? number_format($get_invoice_data->total, 2) : '0.00') . "</td>";
					$html .= "<td class='text-right'>" . ($get_invoice_data->record_type === 'Sale' ? number_format($get_invoice_data->total, 2) : '0.00') . "</td>";
				    $html .= "</tr>";  
				
					if($get_invoice_data->record_type == 'Invoice') {
						$total +=$get_invoice_data->total;
					}
					if($get_invoice_data->record_type == 'Return') {
						$total1 +=$get_invoice_data->total;
					}
					if($get_invoice_data->record_type == 'Sale') {
						$total2 +=$get_invoice_data->total;
					}
 
				 }   

				 $html.="<tr>
				             <th class='text-right' colspan='4'>Total</th>
					         <th class='text-right'>".number_format($total,2)."</th>
					         <th class='text-right'>".number_format($total1,2)."</th>
					         <th class='text-right'>".number_format($total2,2)."</th>
					          ";
    
			 $html=['html'=>$html];  
			 $table=$html;
			 return response()->json($table);
					
	  }

	 public function get_popup_data_show_material_wise_sale_details($type,$inv_id,$inv_type)
	  {
                
			 if($type=='sale_id')
			 {
				 
                if($inv_type=='Invoice')
				{
					$get_invoice = DB::table('tbl_company_invoice_details as details')
						->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
						->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price'))
						->where('details.header_id',$inv_id)
						->groupBy('details.material_id')
						->get();
				}
				
				if($inv_type=='Return')
				{	
					$get_invoice = DB::table('tbl_return_order_detail as details')
						->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
						->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price'))
						->where('details.header_id',$inv_id)
						->groupBy('details.material_id')
						->get();
				}
				if($inv_type=='Sale')
				{
					$get_invoice = DB::table('tbl_company_order_detail as details')
						->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
						->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price'))
						->where('details.header_id',$inv_id)
						->groupBy('details.material_id')
						->get();
				}
				 	  
			 }
			 if($type=='inv_id0')
			 {
				 
					if($inv_type=='Invoice')
					{
						$get_invoice = DB::table('tbl_route_invoice_details as details')
							->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
							->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',
							DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price'))
							->where('details.header_id',$inv_id)
							->groupBy('details.material_code')
							->get();
					}
					
					if($inv_type=='Return')
					{	
						$get_invoice =DB::table('tbl_return_sales_details as details')
							->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
							->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price')) 
							->where('details.header_id',$inv_id)
							->groupBy('details.material_id') 
							->get();
					}
					if($inv_type=='Sale')
					{
						$get_invoice =DB::table('tbl_route_order_details as details')
							->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
							->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price')) 
							->groupBy('details.material_id') 
							->get();
					}
					 
			 }
			 if($type=='inv_id1')
			 {
				if($inv_type=='Invoice')
					{
						$get_invoice = DB::table('tbl_route_invoice_details as details')
							->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
							->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',
							DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price'))
							->where('details.header_id',$inv_id)
							->groupBy('details.material_code')
							->get();
					}
					
					if($inv_type=='Return')
					{	
						$get_invoice =DB::table('tbl_return_sales_details as details')
							->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
							->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(details.total) as total'), DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price')) 
							->where('details.header_id',$inv_id)
							->groupBy('details.material_id') 
							->get();
					}
					if($inv_type=='Sale')
					{
						$get_invoice =DB::table('tbl_route_order_details as details')
							->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
							->select('details.header_id','tbl_material_master.material_code','tbl_material_master.material_name',DB::raw('SUM(details.total) as total'),DB::raw('SUM(details.base_qty) as base_qty'),DB::raw('SUM(details.unite_price) as unite_price')) 
							->groupBy('details.material_id') 
							->get();
					}
			 }
			  
			 $html="";
			 $html.="<table class='table table-bordered'>
			        <thead>
					 <tr>
					   <th>Material</th>
					   <th>UOM</th>
					   <th>Quantity</th>
					   <th>Unit Price</th>
					   <th>Total</th>
					 </tr>
					</thead><tbody>";

				foreach($get_invoice as $key=> $get_invoice_data)
				 {
					$html.="<tr>
					        <td class='text-left'>".$get_invoice_data->material_code .' - '.$get_invoice_data->material_name."</td>
					        <td class='text-left'>Pcs</td>
					        <td class='text-right'>".$get_invoice_data->base_qty."</td>
					        <td class='text-right'>".number_format($get_invoice_data->unite_price,2)."</td>
					        <td class='text-right'>".number_format($get_invoice_data->total,2)."</td>
					      </tr>";
				 }
  
				 $html=['html'=>$html];
				 $table=$html;
				 return response()->json($table);

	  }
	 public function material_wise_sale_report_export(Request $request)
	   {
		  
		 return Excel::download(new MaterialWiseSaleReportExport($request->fromdate1,$request->todate1,$request->type1,$request->v_type1,$request->group_type1,$request->brand_type1,$request->material_type1,$request->category_type1), 'material_wise_sale_report.xlsx'); 
  
	   }	   
  } 
  