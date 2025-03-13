<?php

namespace App\Http\Controllers;
 
use App\Models\MaterialMasterModel;	
use App\Models\BrandTypeModel;
use App\Models\MaterialCategoryModel;
use App\Models\TypeModel;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MaterialRequirmentExport; 
use App\Models\FinancialYearModel;

use Carbon\Carbon;
use Session;     
use PDF;

class MaterialRequirmentController extends Controller
{
    public function list()
	{		
 
      $material =MaterialMasterModel::orderByDesc('id')->where('material_types_id','=','3')->where('status', '=', 'active')->get();
		return view('Manufacturing.MRP.material_requirment_list',compact('material'));  
	}
   // get_material_types

    public function get_material_groups($material){
        $material =MaterialMasterModel::where('material_types_id', 3)->where('id', '=', $material)->get()->first();
        // dd($material->material_category_id);
	   $category =MaterialCategoryModel::where('id',$material->material_category_id)->where('status', '=', 'active')->get();

	   echo json_encode($category[0]);
	   die; 
	  
   }
  
    // get_material_types
    public function get_material_types($material){
        $material =MaterialMasterModel::where('material_types_id', 3)->where('id', '=', $material)->get()->first();
        // dd($material->material_category_id);
	   $types =TypeModel::where('id',$material->material_types_id)->where('status', '=', 'active')->get(); 
	   echo json_encode($types[0]);
	   die;
       
   } 

 public function get_material_requirment_lists($material,$from_date,$to_date,$material_type,$material_group)
   {
 // dd($material,$from_date,$to_date,$material_type,$material_group);

			 
			$get_opening_stock = DB::table('tbl_stock_ledger_details as details')
			->select('details.material_stock as opening_qty', 'details.id as details_id', 'details.material_id', DB::raw('DATE(details.created_at) as created_at'))
			->leftJoin('tbl_stock_ledger_header as header', 'details.header_id', '=', 'header.id')
			->where('details.material_id',  $material)
			->whereBetween(DB::raw('DATE(details.created_at)'), [$from_date, $to_date])
			->groupBy('details.material_id')
			->get();
	
			 
			$route_order_details = DB::table('tbl_route_order_details as order_details')
			->select('order_details.material_id', 'header.order_number', 'header.id', 'header.customer_id', 'customer.customer_name', DB::raw('SUM(ABS(order_details.base_qty)) as base_qty'), DB::raw('DATE(order_details.created_at) as created_at'))
			->leftJoin('tbl_route_order_header as header', 'order_details.header_id', '=', 'header.id')
			->leftJoin('tbl_customer as customer', 'header.customer_id', '=', 'customer.id')
			->where('order_details.material_id', $material)
			->whereBetween(DB::raw('DATE(order_details.created_at)'), [$from_date, $to_date])
			->groupBy('order_details.material_id', 'header.id')
			->get();
			 

			$prodcution_details = DB::table('tbl_production_order_header')
			->select('product', DB::raw('SUM(abs(qty_to_produced)) as qty_to_produced'), DB::raw('DATE(created_at) as created_at'), 'production_order')
			->whereDate('created_at', '>=', $from_date)
			->whereDate('created_at', '<=', $to_date)
			->where('product', $material)
			->groupBy('product', 'id')
			->get();
			 
		 
 
			$purchase_requisiton_details = DB::table('tbl_purchase_requisition_details as requisiton_details')
			->select(
				'requisiton_details.material_id',
				DB::raw('SUM(abs(requisiton_details.base_qty)) as base_qty'),
				DB::raw('DATE(requisiton_details.created_at) as created_at'),
				'header.purchase_requisition_number',
				'header.id'
			)
			->leftJoin('tbl_purchase_requisition_header as header', 'requisiton_details.header_id', '=', 'header.id')
			->leftJoin('tbl_purchase_order_header', 'header.id', '=', 'tbl_purchase_order_header.p_rquisition_no')
			->whereDate('requisiton_details.created_at', '>=', $from_date)
			->whereDate('requisiton_details.created_at', '<=', $to_date)
			->where('requisiton_details.material_id', $material)
			->where(function ($query) {
				$query->where('tbl_purchase_order_header.grn_status', 'pending')
					->orWhereNull('tbl_purchase_order_header.p_rquisition_no');
			}) 
			->groupBy('requisiton_details.material_id', 'header.id')
			->get();
		

			// grn_status pending p_rquisition_no
			$sales_order_details = DB::table('tbl_company_order_detail as sales_details')
			->select('sales_details.material_id', DB::raw('SUM(abs(sales_details.base_qty)) as base_qty'), DB::raw('DATE(sales_details.created_at) as created_at'), 'header.company_order_number', 'header.id', 'header.customer_id', 'customer.customer_name')
			->leftJoin('tbl_company_order_header as header', 'sales_details.header_id', '=', 'header.id')
			->leftJoin('tbl_customer as customer', 'header.customer_id', '=', 'customer.id')
			->whereDate('sales_details.created_at', '>=', $from_date)
			->whereDate('sales_details.created_at', '<=', $to_date)
			->where('sales_details.material_id', $material)
			->groupBy('sales_details.material_id', 'header.id')			 
			->get();

			$stock_reservation_details = DB::table('tbl_stock_reservation_details as stock_rese_details')
			->select('stock_rese_details.material_id', DB::raw('SUM(abs(stock_rese_details.requested_qty)) as requested_qty'), DB::raw('DATE(stock_rese_details.created_at) as created_at'), 'header.reservation_no', 'header.id')
			->leftJoin('tbl_stock_reservation_header as header', 'stock_rese_details.header_id', '=', 'header.id')
			->whereDate('stock_rese_details.created_at', '>=', $from_date)
			->whereDate('stock_rese_details.created_at', '<=', $to_date)
			->where('stock_rese_details.material_id', $material)
			->where('header.is_stock_res', '2') 
			->groupBy('stock_rese_details.material_id', 'header.id')			 
			->get(); 
		 // dd($stock_reservation_details);
			 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			 <table class='table table-bordered' id='myTable' style='width:100%;'>
			<thead>			   
				  <th style='min-width:150px; text-align:left;' class='text-left'>Reference Date</th>
				  <th style='min-width:150px; text-align:left;' class='text-left'> Reference No.</th> 
				  <th style='min-width:150px; text-align:left;' class='text-left'> Refernece Desciption</th> 
				  <th style='min-width:150px; text-align:right;' class='text-right'> Receipt/Requirement</th> 
				  <th style='min-width:150px; text-align:right;' class='text-right'> Quantity</th> ";				 
			 $html .= "</tr>
			</thead>
		  <tbody>";			  
			  $i=15;
			// $count = 0;
		  $count=count($get_opening_stock);	
		  if($count<1)
		  {
		  $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		  }
		  else
		  { 
		  $html .= "</thead>
		  <tbody>";
		  $total_opening = 0;
		  
		  foreach($get_opening_stock as  $key=>$get_opening){ 
		 
		  $html .="<tr>		 
		  <td class='font-weight-bold  text-left ' >Opening Balance</td> 
		  <td class='font-weight-bold  text-right ' ></td> 
		  <td class='font-weight-bold  text-right ' ></td> 
		  <td class='font-weight-bold  text-right ' ></td> 
		  <td class='font-weight-bold  text-right ' >".number_format($get_opening->opening_qty)."</td> 
		  </tr>		  
		  ";
		  $total_opening = $get_opening->opening_qty;
		  }

		  $total_opening_qty =0;
		  $total_opens =0;

		  $counts1=count($route_order_details);	
		  if($counts1 >0)
		    { 
		   
		  foreach($route_order_details as $key=> $row) 
		  {  
			$total_opening_qty =  $total_opening;
			$total_open =  ($total_opening_qty - $row->base_qty);
			 $html .= "<tr>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->created_at."</td>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->order_number."</td> 
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->customer_name."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($row->base_qty)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($total_open)."</td> 			  
			  ";
			$total_opens = $total_open;
			$total_opening -= $row->base_qty;

		  }	
		}else{
			$total_opens = $total_opening;
		}

		  $total_opening_qtys =  0;
		  $total_open_qty =  0;
		  $total_saless =0;

		  $counts2=count($sales_order_details);	
		  if($counts2 >0)
		    {  
		  foreach($sales_order_details as $key=> $row) 
		  { 
			
			$total_opening_qtys =  $total_opens;
			$total_open_qty =  ($total_opening_qtys - $row->base_qty);
			 $html .= "<tr>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->created_at."</td>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->company_order_number."</td> 
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->customer_name."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($row->base_qty)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($total_open_qty)."</td> 
			  
			  ";
			 $total_saless = $total_open_qty; 
			 $total_opens -= $row->base_qty;	 
		   }	 
		 }else{
			$total_saless = $total_opens;
		 }
		 

		 $total_stock_reservation =  0;
		 $total_stock_reservation_qty =  0;
		 $final_total_stock =0;

		 $counts5=count($stock_reservation_details);	
		 if($counts5 >0)
		   { 
		 foreach($stock_reservation_details as $key=> $row) 
		 { 			
		   $total_stock_reservation =  $total_saless;
		   $total_stock_reservation_qty =  ($total_stock_reservation - $row->requested_qty);
			$html .= "<tr>
			 <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->created_at."</td>
			 <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->reservation_no."</td> 
			 <td class='font-weight-bold  text-left' style='font-size:13px;'>".'Stock Reservation'."</td> 
			 <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($row->requested_qty)."</td> 
			 <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($total_stock_reservation_qty)."</td> 			  
			 ";
			$final_total_stock = $total_stock_reservation_qty; 
			$total_saless -= $row->requested_qty;		 
		 }	
	   }else{ 
		   $final_total_stock = $total_saless;  
	   }

		 
		  $total_sales_order =  0;
		  $total_sales_qty =  0;
		  $final_total =0;

		  $counts3=count($prodcution_details);	
		  if($counts3 >0)
		    {   
		  foreach($prodcution_details as $key=> $row) 
		  { 			
			$total_sales_order =  $final_total_stock;
			$total_sales_qty =  ($total_sales_order + $row->qty_to_produced);
			 $html .= "<tr>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->created_at."</td>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->production_order."</td> 
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".'Production Order'."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($row->qty_to_produced)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($total_sales_qty)."</td> 			  
			  ";
			 $final_total = $total_sales_qty; 
			 $final_total_stock += $row->qty_to_produced;			 
		  }	
		}
		else{
			$final_total = $final_total_stock; 			 	
		}
		  $html .="<tr>
		  <th style='font-weight: bold;' class='font-weight-bold text-right' colspan='4'><b>Available Stock</th>
		  <th style='font-weight: bold;' class='font-weight-bold text-right'><b> ".number_format($final_total)."</th>
		   </tr> 
		   
		 	  
		  </tbody>
		  <tfoot> 		   
		  </tfoot> 
		  </table>";
		  }
		  $return['html'] = $html;
		  echo json_encode($return);die;  
  } 

  public function material_requiriment_export(Request $request)
		{    
		  
			return Excel::download(new MaterialRequirmentExport($request->material1,$request->from_date1,$request->to_date1,$request->material_type1,$request->material_group1),'material_requirment.xlsx');
		} 

   public function material_requirment_pdf(Request $request)
	{ 
	    
		 
	   $get_opening_stock = DB::table('tbl_stock_ledger_details as details')
			->select('details.material_stock as opening_qty', 'details.id as details_id', 'details.material_id', DB::raw('DATE(details.created_at) as created_at'))
			->leftJoin('tbl_stock_ledger_header as header', 'details.header_id', '=', 'header.id')
			->where('details.material_id',  $request->material12)
			->whereBetween(DB::raw('DATE(details.created_at)'), [$request->from_date12, $request->to_date12])
			->groupBy('details.material_id')
			->get();
		
	   $route_order_details = DB::table('tbl_route_order_details as order_details')
			->select('order_details.material_id', 'header.order_number', 'header.id', 'header.customer_id', 'customer.customer_name', DB::raw('SUM(ABS(order_details.base_qty)) as base_qty'), DB::raw('DATE(order_details.created_at) as created_at'))
			->leftJoin('tbl_route_order_header as header', 'order_details.header_id', '=', 'header.id')
			->leftJoin('tbl_customer as customer', 'header.customer_id', '=', 'customer.id')
			->where('order_details.material_id', $request->material12)
			->whereBetween(DB::raw('DATE(order_details.created_at)'), [$request->from_date12, $request->to_date12])
			->groupBy('order_details.material_id', 'header.id')
			->get();
		

	   $prodcution_details = DB::table('tbl_production_order_header')
			->select('product', DB::raw('SUM(abs(qty_to_produced)) as qty_to_produced'), DB::raw('DATE(created_at) as created_at'), 'production_order')
			->whereDate('created_at', '>=', $request->from_date12)
			->whereDate('created_at', '<=', $request->to_date12)
			->where('product', $request->material12)
			->groupBy('product', 'id')
			->get();
		
	   $purchase_requisiton_details = DB::table('tbl_purchase_requisition_details as requisiton_details')
			->select(
				'requisiton_details.material_id',
				DB::raw('SUM(abs(requisiton_details.base_qty)) as base_qty'),
				DB::raw('DATE(requisiton_details.created_at) as created_at'),
				'header.purchase_requisition_number',
				'header.id'
			)
			->leftJoin('tbl_purchase_requisition_header as header', 'requisiton_details.header_id', '=', 'header.id')
			->leftJoin('tbl_purchase_order_header', 'header.id', '=', 'tbl_purchase_order_header.p_rquisition_no')
			->whereDate('requisiton_details.created_at', '>=', $request->from_date12)
			->whereDate('requisiton_details.created_at', '<=', $request->to_date12)
			->where('requisiton_details.material_id', $request->material12)
			->where(function ($query) {
				$query->where('tbl_purchase_order_header.grn_status', 'pending')
					->orWhereNull('tbl_purchase_order_header.p_rquisition_no');
			}) 
			->groupBy('requisiton_details.material_id', 'header.id')
			->get();

	   
	   $sales_order_details = DB::table('tbl_company_order_detail as sales_details')
			->select('sales_details.material_id', DB::raw('SUM(abs(sales_details.base_qty)) as base_qty'), DB::raw('DATE(sales_details.created_at) as created_at'), 'header.company_order_number', 'header.id', 'header.customer_id', 'customer.customer_name')
			->leftJoin('tbl_company_order_header as header', 'sales_details.header_id', '=', 'header.id')
			->leftJoin('tbl_customer as customer', 'header.customer_id', '=', 'customer.id')
			->whereDate('sales_details.created_at', '>=', $request->from_date12)
			->whereDate('sales_details.created_at', '<=', $request->to_date12)
			->where('sales_details.material_id', $request->material12)
			->groupBy('sales_details.material_id', 'header.id')			 
			->get();

			$stock_reservation_details = DB::table('tbl_stock_reservation_details as stock_rese_details')
			->select('stock_rese_details.material_id', DB::raw('SUM(abs(stock_rese_details.requested_qty)) as requested_qty'), DB::raw('DATE(stock_rese_details.created_at) as created_at'), 'header.reservation_no', 'header.id')
			->leftJoin('tbl_stock_reservation_header as header', 'stock_rese_details.header_id', '=', 'header.id')
			->whereDate('stock_rese_details.created_at', '>=', $request->from_date12)
			->whereDate('stock_rese_details.created_at', '<=', $request->to_date12)
			->where('stock_rese_details.material_id', $request->material12)
			->where('header.is_stock_res', '2') 
			->groupBy('stock_rese_details.material_id', 'header.id')			 
			->get(); 
			  
			$material_details =DB::table('tbl_material_master')
			->select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id','tbl_material_category.category_code','tbl_material_category.category_name','tbl_type.type_code','tbl_type.type') 
			->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
			->leftJoin('tbl_type', 'tbl_material_master.material_types_id', '=', 'tbl_type.id')
			->where('tbl_material_master.id', $request->material12) 
			->get()->first(); 
			$fromdate = $request->from_date12 ;
			$todate = $request->to_date12 ;

		 $pdf=PDF::loadView('Manufacturing.MRP.material_requirment_pdf',compact('get_opening_stock','sales_order_details','route_order_details','purchase_requisiton_details','prodcution_details','stock_reservation_details','fromdate','todate','material_details'));
	     return $pdf->download('material_requirment.pdf');
	   
		}   
}
