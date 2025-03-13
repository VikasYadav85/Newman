<?php

namespace App\Http\Controllers;
use App\Models\SalesmanLoadModel;
use Illuminate\Support\Facades\DB;
use App\Exports\StockRequestReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\LoginDetailsModels;
class StockRequestReportController extends Controller
{
   
    public function list()   
      {		
		$details = new LoginDetailsModels;
		$login_details=$details->login_details();
		$routes=explode(",",$login_details['route_id']);
		//dd($routes);
		 if($login_details['role']==1)
	   {  
		 
        $salesman_load =DB::table('tbl_route_salesmanload_header')  
		->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
        ->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name')
	    ->whereIn('tbl_route_salesmanload_header.route_id',$routes)
        ->groupBy('tbl_route_salesmanload_header.route_id')
		->OrderByDesc('id')
        ->get();
		//dd($salesman_load);
	   }else{
		$salesman_load =DB::table('tbl_route_salesmanload_header')  
		->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
        ->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name')
	   //->where('tbl_route_salesmanload_header.route_id',$role->route_id)
	   ->OrderByDesc('id')
        ->groupBy('tbl_route_salesmanload_header.route_id')
        ->get();
	   }
		//dd($salesman_load );
		//storing id in data-value attribute  
			if(count($salesman_load)>0){
			foreach($salesman_load as $sload){
				
				$all_load_id[] = $sload->route_id;
			}
			$loadId = implode(",",$all_load_id);
			}else{
	
				$loadId = 0;
			}
		//end 
        return view('Report.stock_request_report_list',compact('salesman_load','loadId'));  
    }


    public function get_report($route,$report_type,$fromdate,$todate) 
	  
	  {   
		$final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array();  
		$order_number = array();
		$load_date = array();
		$total_value = array(); 
		$total = array();
		$status = array();
		
		if($report_type == 1)
		  { 
			$details = new LoginDetailsModels;
			$login_details=$details->login_details();
		    $routes=explode(",",$login_details['route_id']);
			//dd($routes);
		     if($login_details['role']==1)
		   {  
			$get_data1 = DB::table('tbl_route_salesmanload_header as header') 
			->select( 'header.id', 'header.load_date', 'header.status',
			'header.load_number', 'header.total_load_value' )
			->whereIn('header.route_id',$routes)
			 ->whereBetween('created_at', [$fromdate, $todate]) 
			->get();
		   }else{

			$get_data1 = DB::select("SELECT header.id, header.load_date, header.status,
			 header.load_number, header.total_load_value 
			 FROM `tbl_route_salesmanload_header` as header  
			WHERE date(header.created_at) >= '".$fromdate."' 
			AND  date(header.created_at) <= '".$todate."'
			 AND header.route_id in (".$route.")");
		   }
			// dd($get_data1);
		  	foreach($get_data1 as $key=> $warehous)
			  {  
			  $order_number[$warehous->id] = $warehous->load_number;
			  $load_date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->load_date));
			  $total_value[$warehous->id] = $warehous->total_load_value;
			  $status[$warehous->id] = $warehous->status; 
			  $agent_id[]=$warehous->id;
			  } 
   
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='height: 56px;color: white; background-color: #00000f;'>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-left'>Stock Request No.</th>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-left'>Stock Request Date</th>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-right'>Total Value </th>
			<th style='width:18%;' class='text-justify tfont-weight-bold  text-left'> Status</th></tr>";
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
				
					$html .= "<tr><td class='font-weight-bold  text-left'>".$order_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$load_date[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($total_value[$agent],2)."</td>
					<td class='font-weight-bold  text-left'>".ucfirst($status[$agent])."</td>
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
			$quantity = array();
			$total = array();
			$final_total = 0; 
            $route_c = array();
            $route_n = array(); 

			$details = new LoginDetailsModels;
			$login_details=$details->login_details();
		    $routes=explode(",",$login_details['route_id']);
			//dd($routes);
		     if($login_details['role']==1)
		   {  
			$get_data1 = DB::select("SELECT detail.id, header.load_number, header.load_date, tbl_route.route_code, tbl_route.route_name,
            material.material_code, material.material_name, uom.unit_notation, detail.price, detail.quantity, detail.total 
            FROM `tbl_route_salesmanload_header` as header
			LEFT JOIN tbl_route_salesmanload_details as detail on header.id = detail.header_id  
			LEFT JOIN tbl_route on header.route_id = tbl_route.id
            LEFT JOIN tbl_material_master as material on detail.material_id = material.id
            LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id 
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' 
			AND header.route_id in (".implode(',',$routes).") ");
			//dd($get_data1);
		   }else{
			$get_data1 = DB::select("SELECT detail.id, header.load_number, header.load_date, tbl_route.route_code, tbl_route.route_name,
            material.material_code, material.material_name, uom.unit_notation, detail.price, detail.quantity, detail.total 
            FROM `tbl_route_salesmanload_header` as header
			LEFT JOIN tbl_route_salesmanload_details as detail on header.id = detail.header_id  
			LEFT JOIN tbl_route on header.route_id = tbl_route.id
            LEFT JOIN tbl_material_master as material on detail.material_id = material.id
            LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id 
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' 
			AND header.route_id in (".$route.")");
		   }
			foreach($get_data1 as $key=> $warehous)
			{ 
				$order_number[$key] = $warehous->load_number;
				$load_date[$key] = date("d M Y g:i A",strtotime($warehous->load_date));
				$route_c[$key] = $warehous->route_code;
				$route_n[$key] = $warehous->route_name; 
                $material_c[$key] = $warehous->material_code;
                $material_d[$key] = $warehous->material_name; 
				$unit[$key] = $warehous->unit_notation;
				$unit_price[$key] = $warehous->price;
				$quantity[$key] = $warehous->quantity;
				$total[$key] = $warehous->total; 
				$final_total += $warehous->total;
                $agent_id[]=$key; 
			} 
			 
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-bordered'>
			
			<thead class='bg-secondary text-white'> 	
			<tr style='height: 56px;color: white; background-color: #00000f;'>
			<th style='min-width:152px;' class='text-justify tfont-weight-bold  text-left'>Stock Request No.</th>
			<th style='min-width:170px;' class='text-justify tfont-weight-bold  text-left'>Stock Request Date</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Route No.</th> 
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='min-width:200px;' class='text-justify tfont-weight-bold  text-left'>Material Description</th>
			<th style='min-width:60px;' class='text-justify tfont-weight-bold  text-center'>Unit</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
			<th style='min-width:110px;' class='text-justify tfont-weight-bold  text-left'>Quantity</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Total Value</th></tr>"; 
			$i=9; 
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
				  
			foreach($agent_id as $agent) 
			    { 
					$html .= "<tr> 
					<td class='font-weight-bold  text-left'>".$order_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$load_date[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$route_c[$agent]. '-' .$route_n[$agent]. "</td>
					<td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$unit[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($unit_price[$agent],2)."</td>
					<td class='font-weight-bold  text-left'>".$quantity[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($total[$agent],2)."</td> 
					</tr>"; 
			    }
			
			}
			$html .="<tr>  
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='8'>Total</th>
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
        	</tr> 
			</tfoot> 
			</tbody>
			</table>";
			$return['html'] = $html;
			echo json_encode($return);die;  
 
		} 
	}  
	
 public function export(Request $request){  
      return Excel::download(new StockRequestReportExport($request->fromdate1,$request->todate1,$request->route_id1,$request->report_type1), 'stock_request_report.xlsx');
 
	}
 
}
