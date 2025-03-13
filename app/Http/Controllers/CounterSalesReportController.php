<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request; 
use App\Models\CustomerModel;
use App\Models\CompanyCounterSalesModel;
use App\Models\WarehouseModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CompanyCounterSalesReportExport;
 
class CounterSalesReportController extends Controller
{
     
    public function list()
     {		 
		 $customer =DB::table('tbl_route_invoice_header')
		     ->select('tbl_route_invoice_header.*', 'tbl_route_invoice_header.is_counter')
			 ->where('is_counter', '=', '1')
		     ->get();  
	      
       return view('Report.counter_sales_report_list',compact('customer'));  
     }

    

		 
public function get_report($warehouse,$customer,$report_type,$fromdate,$todate)
	{ 

		$final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array(); 
		$counter_number = array();
		$date = array();
		$customers = array();
		//$customer_t = array();
		$total = array();
		$status = array();
		$id = array();
		
		if($report_type == 1)
		{

		
			$get_data1 = DB::select("SELECT header.id,header.created_at,header.counter_sales_code, header.cash_customer, header.invoice_date, header.total_invoice_value 
			
			FROM `tbl_route_invoice_header` as header 
			 WHERE header.is_counter = '1' AND date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."'");
			// dd($get_data1);
			
			$i = 1;
		  	foreach($get_data1 as $key=> $warehous)
			{
				$coun_date=str_split($warehous->created_at,10);
			  $counter_number[$i] = $warehous->counter_sales_code;
			  $date[$i] = date("d M Y g:i A",strtotime($warehous->invoice_date/* .' '.$coun_date[1] */)); 
			   $customers[$i] = $warehous->cash_customer /* .' - '. $warehous->customer_name */;
			  $total[$i] =  number_format($warehous->total_invoice_value,2);
			    $id[$i] = $warehous->id;
			    $agent_id[]=$i;
				$i++;
			} 
			
   
			$html = "
			<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='height: 56px;color: white; background-color: #00000f;'>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-left'>Counter No</th>
			<th style='width:19%;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-left'>Payment Status</th>";
			$i=5;

			$count=count($get_data1);	
			if($count<1)
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
			$total_base_sales  = array();
				// dd($agent_id);
			foreach($agent_id as $agent)
			{
				
				
	           
			  $payment_status1="Fully Paid";
				  
				 $flag=0;
			
			
			$model  = $id[$agent] > 0  ? "modal" : "";
			$data_target  = $id[$agent] > 0  ? "#myModal_sales" : "";
			$class= $id[$agent] > 0  ? "detail_report_modal" : "";



			$html .= "<tr class='font-weight-bold  text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$id[$agent].','.$flag.">
				
					<td class='font-weight-bold  text-left'>".$counter_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$date[$agent]."</td>
					
					<td class='font-weight-bold  text-left'>".$customers[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$total[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$payment_status1."</td>
					
					</tr>";

			}
		  
			}
			$html .="</tr> 
			</tfoot> 
			</tbody>
				</table>";
			$return['html'] = $html;
			echo json_encode($return);die;  
   		}
		elseif($report_type == 2)
		{
			 
			$material_c = array();
			$material_d = array();
			$unit = array();
			$unit_price = array();
			$currency_n = array();
			 $quantity = array();
			$total = array();
			$id = array();
			$final_total = 0; 

			$get_data1 = DB::select("SELECT detail.id, header.counter_sales_code,header.created_at, material.material_code, material.material_name,
			uom.unit_notation ,detail.unite_price, detail.quantity, detail.total, header.invoice_date, 
			tbl_currency_type.currency_notation	FROM `tbl_route_invoice_header` as header
			LEFT JOIN tbl_route_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_code = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			WHERE header.is_counter = '1' AND date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."'");
			  
			foreach($get_data1 as $key=> $warehous)
			{
				$coun_date=str_split($warehous->created_at,10);
				$counter_number[$warehous->id] = $warehous->counter_sales_code;
				$date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->invoice_date.' '.$coun_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				//$customers[$warehous->id] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$warehous->id] = number_format($warehous->total_order_value,2);

				$material_c[$warehous->id] = $warehous->material_code;
				$material_d[$warehous->id] = $warehous->material_name;
				$unit[$warehous->id] = $warehous->unit_notation;
				$currency_n[$warehous->id] = $warehous->currency_notation;
				 $unit_price[$warehous->id] = number_format($warehous->unite_price,2);
				$quantity[$warehous->id] = $warehous->quantity;
				$total[$warehous->id] =  number_format($warehous->total,2);
				 $id[$warehous->id] = $warehous->id;
				$final_total += $warehous->total; 

			//	$status[$warehous->id] = $warehous->is_counter;
				$agent_id[]=$warehous->id;
			} 
			// dd($final_total);
			// dd($counter_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total, $reason_good, $reason_g);


			$html = "
			<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'> 
			<thead class='bg-secondary text-white'> 	
			<tr style='height: 56px;color: white; background-color: #00000f;'>
			<th style='width:10%;' class='text-justify tfont-weight-bold  text-left'>Counter No</th>
			<th style='width:14%;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
			
			<th style='width:12%;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='width:25%;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='width:7%;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
			<th style='width:10%;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
			<th style='width:8%;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>   
			<th style='width:25%;' class='text-justify tfont-weight-bold  text-right'>Total Value</th> 
			</tr>";
 
			$i=10;

			$count=count($get_data1);	
			if($count<1)
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
			$total_base_sales  = array();
				// dd($agent_id);
			foreach($agent_id as $agent)
			{
				
					$html .= "<tr>

					<td class='font-weight-bold  text-left'>".$counter_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$date[$agent]."</td>
					 <td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$unit[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$unit_price[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($quantity[$agent])."</td>
			        <td class='font-weight-bold  text-right'>".$total[$agent]."</td>
					
                  </tr>";
 //dd($html);
			}
		  
			}
			$html .="<tr> 
		  
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='7'>Total </th>
			
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' >".number_format($final_total,2). "</th>
 
			</tr> 
			</tfoot> 
			</tbody>
			</table>";
			$return['html'] = $html;
			echo json_encode($return);die;  


		}  
		 
	}
	
	
			public function material_popup($fromdate, $todate, $mate_id)
				{  
				$mat_id = explode(",", $mate_id);
			       // dd($mat_id[0]); 
			$material_c = array();
			$material_d = array();
			$unit = array();
			$unit_price = array();
			$currency_n = array();
			 $quantity = array();
			$id = array();
			$total = array();
			$final_total = 0; 
				 
			$get_data1 = DB::select("SELECT detail.id, header.counter_sales_code,header.created_at, material.material_code, material.material_name,
			uom.unit_notation ,detail.unite_price, detail.quantity, detail.total, header.invoice_date, 
			tbl_currency_type.currency_notation	FROM `tbl_route_invoice_header` as header
			LEFT JOIN tbl_route_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_code = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			WHERE header.is_counter = '1' AND date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.id = '".$mat_id[0]."' ");
			     // dd($get_data1);  
			   
			foreach($get_data1 as $key=> $warehous)
			{
				$coun_date=str_split($warehous->created_at,10);
				$counter_number[$key] = $warehous->counter_sales_code;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->invoice_date.' '.$coun_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				//$customers[$warehous->id] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$warehous->id] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				 $unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = $warehous->quantity;
				$id[$key] = $warehous->id;
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 

			//	$status[$warehous->id] = $warehous->is_counter;
				$agent_id[]=$key; 
			} 
			  
			// dd($final_total);
			// dd($counter_number, $date, $customers, $total, $material_c, $material_d, $unit, $unit_price, $quantity, $total, $status, $agent_id, $final_total, $reason_good, $reason_g);


			$html = "
			<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='height: 56px;color: white; background-color: #00000f;'>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-center'>Counter No</th>
			<th style='min-width:190px;' class='text-justify tfont-weight-bold  text-center'>Invoice Date</th>
			
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-center'>Material Code</th>
			<th style='min-width:250px;' class='text-justify tfont-weight-bold  text-center'>Material Name</th>
			<th style='min-width:110px;' class='text-justify tfont-weight-bold  text-center'>Unit</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-center'>Unit Price</th>
			<th style='min-width:120px;' class='text-justify tfont-weight-bold  text-center'>Quantity</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-center'>Total Value</th>
			</tr>";
 
			$i=10;

			$count=count($get_data1);	
			if($count<1)
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
			$total_base_sales  = array();
				// dd($agent_id);
			foreach($agent_id as $agent)
			{
				
					$html .= "<tr>

					<td class='font-weight-bold  text-left'>".$counter_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$date[$agent]."</td>
					 <td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$unit[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$unit_price[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($quantity[$agent])."</td>
			        <td class='font-weight-bold  text-right'>".$total[$agent]."</td>
					
                  </tr>";
			//dd($html);
			}
		  
			}
			$html .="<tr> 
		  
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='7'>Total </th>
			
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' >".number_format($final_total,2). "</th>
 
			</tr> 
			</tfoot> 
			</tbody>
			</table>";
			$return['html'] = $html;
			echo json_encode($return);die;  
		   
		}     
	
	public function company_counter_sales_report_export(Request $request){
		 
		    // dd($request);
        return Excel::download(new CompanyCounterSalesReportExport($request->fromdate1,$request->todate1,$request->customer_id1,$request->warehouse_id1,$request->report_type1), 'company_counter_report.xlsx');
 
	}







}
