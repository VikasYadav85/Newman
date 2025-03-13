<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\CustomerModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TotalReturnReportExport;
use PDF;

class TotalReturnReportController extends Controller
{
    
    public function list()
	 {		
		 
		return view('Report.total_return_report_list');  
	 }
 
	 public function get_total_return_report($fromdate,$todate,$type,$v_type)
	  {
               
			  $html="";
			  $html .= "<table class='table table-bordered'>
			     <thead>
				  <tr>
					  <th>Invoice Code</th> 
					  <th>Invoice Date</th> 
					  <th>Customer Name</th> 
					  <th>Source</th>";
  
					if($v_type == '1') {
						$html .= "<th>Invoice Value</th>";
					}
					
					if($v_type == '2') {
						$html .= "<th>Invoice Quantity</th>";
					}
					
					$html .= "</tr>
								</thead>
								<tbody>";
				 
			 if($type==1)
			  {
			     $get_invoice=DB::table('tbl_return_order_header as invoice_header')
				    ->leftJoin('tbl_return_order_detail as details','invoice_header.id','=','details.header_id')
                    ->leftJoin('tbl_customer','invoice_header.customer_id','=','tbl_customer.id')
					->select('invoice_header.id as ids','invoice_header.return_order_number','invoice_header.total_order_value as total_invoice_value','tbl_customer.customer_code','tbl_customer.customer_name',DB::raw("'Direct' as type"),DB::raw("'sale_id' as id"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at')
					->whereDate('invoice_header.created_at','>=',$fromdate)
					->whereDate('invoice_header.created_at','<=',$todate)
					->orderBy('invoice_header.id','DESC')
					->groupBy('details.header_id')
                    ->get();
			  }
			 if($type==2)
			  {
			     $get_invoice=DB::table('tbl_return_sales_header as invoice_header')
				    ->leftJoin('tbl_return_sales_details as details','invoice_header.id','=','details.header_id')
                    ->leftJoin('tbl_customer','invoice_header.customer_id','=','tbl_customer.id')
					->select('invoice_header.id as ids','invoice_header.return_number as return_order_number','invoice_header.total_invoice_value','tbl_customer.customer_code','tbl_customer.customer_name',DB::raw("'Route Invoice' as type"),DB::raw("'inv_id0' as id"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at')
					->whereDate('invoice_header.created_at','>=',$fromdate)
					->whereDate('invoice_header.created_at','<=',$todate)
					->orderBy('invoice_header.id','DESC')
					->groupBy('details.header_id')
                    ->get();
				      
			  }
			 
			  if($type==0){

				$get_invoice = DB::table('tbl_return_order_header as invoice_header')
				    ->leftJoin('tbl_return_order_detail as details','invoice_header.id','=','details.header_id')
					->leftJoin('tbl_customer','invoice_header.customer_id','=','tbl_customer.id')
					->select('invoice_header.id as ids','invoice_header.return_order_number','invoice_header.total_order_value as total_invoice_value','tbl_customer.customer_code','tbl_customer.customer_name',DB::raw("'Direct' as type"),DB::raw("'sale_id' as id"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at')
					->whereDate('invoice_header.created_at','>=',$fromdate)
					->whereDate('invoice_header.created_at','<=',$todate)
					->groupBy('details.header_id')

					->union(DB::table('tbl_return_sales_header as invoice_header')
				    ->leftJoin('tbl_return_sales_details as details','invoice_header.id','=','details.header_id')
					->leftJoin('tbl_customer','invoice_header.customer_id','=','tbl_customer.id')
						->select('invoice_header.id as ids','invoice_header.return_number as return_order_number','invoice_header.total_invoice_value','tbl_customer.customer_code','tbl_customer.customer_name',DB::raw("'Route Invoice' as type"),DB::raw("'inv_id0' as id"),DB::raw('SUM(details.base_qty) as base_qty'),'invoice_header.created_at')
						->whereDate('invoice_header.created_at','>=',$fromdate)
						->whereDate('invoice_header.created_at','<=',$todate)
					   ->groupBy('details.header_id')
					)
                    ->orderBy('return_order_number', 'DESC')
					->get();
				 
			  }

			  $total=0;
		   
				foreach($get_invoice as $key=>$get_invoice_data)
				 {
					   
					$html.="<tr class='popup' data-id='".$get_invoice_data->id."' data-sale='".$get_invoice_data->ids."'>
					         <td class='text-left'>".$get_invoice_data->return_order_number."</td>
					         <td class='text-left'>".date("d-m-Y",strtotime($get_invoice_data->created_at))."</td>
					         <td class='text-left'>".$get_invoice_data->customer_code .'-'. $get_invoice_data->customer_name."</td>
					         <td class='text-left'>".$get_invoice_data->type."</td>";
							 if($v_type == '1') {
								$html .= "<td class='text-right'>".number_format($get_invoice_data->total_invoice_value, 2)."</td>";
							}
							
							if($v_type == '2') {
								$html .= "<td class='text-right'>".number_format($get_invoice_data->base_qty,2)."</td>";
							}
							
							$html .= "</tr>";

							if($v_type == '1') {
								$total +=$get_invoice_data->total_invoice_value;
							}
							if($v_type == '2') {
								$total +=$get_invoice_data->base_qty;
							}

				 }   

				 $html.="<tr>
				 <th class='text-right' colspan='4'>Total</th>
				  <th class='text-right'>".number_format($total,2)."</th>
				   ";

			 $html=['html'=>$html];
			 $table=$html;
			 return response()->json($table);
					
	  }

	 public function get_popup_data_show_total_return_details($type,$inv_id)
	  {
            
			 if($type=='sale_id')
			 {
				  $get_invoice=DB::table('tbl_return_order_detail as invoice_details')
					->leftJoin('tbl_material_master','invoice_details.material_id','=','tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement','invoice_details.uom_id','=','tbl_unit_of_measurement.id')
					->select('invoice_details.header_id',DB::raw('SUM(invoice_details.unite_price) as unite_price'),DB::raw('SUM(invoice_details.base_qty) as base_qty'),DB::raw('SUM(invoice_details.total) as total'),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')
					->where('invoice_details.header_id',$inv_id)
                    ->orderBy('invoice_details.id','DESC')
					->groupBy('invoice_details.material_id')
					->get();   
			   
			 }
			 if($type=='inv_id0')
			 {
				        
					$get_invoice=DB::table('tbl_return_sales_details as invoice_details')
				   ->leftJoin('tbl_material_master','invoice_details.material_id','=','tbl_material_master.id')
				   ->leftJoin('tbl_unit_of_measurement','invoice_details.uom','=','tbl_unit_of_measurement.id')
				   ->select('invoice_details.header_id',DB::raw('SUM(invoice_details.unite_price) as unite_price'),DB::raw('SUM(invoice_details.base_qty) as base_qty'),DB::raw('SUM(invoice_details.total) as total'),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')
				   ->where('invoice_details.header_id',$inv_id)
				   ->orderBy('invoice_details.id','DESC')
				   ->groupBy('invoice_details.material_id')
				   ->get();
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
	 public function total_return_report_export(Request $request)
	   {
		  
		 return Excel::download(new TotalReturnReportExport($request->fromdate1,$request->todate1,$request->type1,$request->v_type1), 'Total_Return.xlsx');
  
	   }	     
  } 
  