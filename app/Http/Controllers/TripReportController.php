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
use App\Exports\RouteTripReportExport;

use PDF;

class TripReportController extends Controller
{
    //

    public function list()
	{		
		//$get_data = SupplierTypeModel::all()->sortByDesc('id');
		$role=login_role_info();
     
		if($role->is_route_access==1)
		{	
	       $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id));
		}else {

			 $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');                  
		}   
       foreach($region as $key=> $reg){

            $all_region[$key] = $reg->id;         
		 
	   }
     
      $regId=implode(",",$all_region);
        // foreach($region as $reg){  
        //     $data[] = $reg->id;
        // }
        // $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id', $data)->where('status', '=', 'active');
        // foreach($sub_region as $sub){  
        //     $data1[] = $sub->id;
        // }
        // $customers =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', '1')->whereIn('sub_region',$data1)->where('status', '=', 'active');
        
        // dd($data1);


		return view('Report.trip_report',compact('region','regId'));         
	}


    public function get_trip_subregion($region)
	{
        $data = explode(',',$region);

		$role=login_role_info();
     
		if($role->is_route_access==1)
		{	
			$sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->sub_region_id));
		    
		}else {

			 $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
		
		} 
		
     
		if(count($sub_region)>0){
			foreach($sub_region as $subreg){
				
				$all_subregion[] = $subreg->id;
			}
			$subregId=implode(",",$all_subregion);
		}else{

			$subregId = 0;
		}

		
		?>
		 
		<?php if(count($sub_region) > 0){ ?>
			<option  value="0" data-value="<?php echo $subregId ?>">Select All</option>
		<?php } 
		foreach($sub_region as $sub_region_name)
		  {
			?>
			  <option value="<?php echo $sub_region_name->id ?>"  ><?php echo $sub_region_name->sub_region_code.' - '.$sub_region_name->sub_region_name  ?></option>	
		    <?php  	   	
		  }
	}

    
    public function get_trip_distributor($sub_region)
    {
			$data1 = explode(",",$sub_region);
			$type=['0','1','2','4'];
		 
			$role=login_role_info(); 
			if($role->is_route_access==1)
			{	 
			   $customers =WarehouseModel::all()->sortByDesc('id')->whereIn('warehouse_type',$type)
					->Where(function ($query) use($data1) {
						for ($i = 0; $i < count($data1); $i++){
							$query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
						}      
					})
			        ->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id));
			}else { 
				 $customers =WarehouseModel::whereIn('warehouse_type',$type)
					->Where(function ($query) use($data1) {
						for ($i = 0; $i < count($data1); $i++){
							$query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
						}      
					})
				  ->where('status', '=', 'active')->get();
			}     

			if(count($customers)>0){
				foreach($customers as $cus){ 
					$all_customer[] = $cus->id;
				} 
				$distributorId=implode(",",$all_customer);
			}else{

				$distributorId = 0;
			}
		
		?>
	 
		<?php if(count($customers) > 0){ ?>
		<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option>
		<?php }

		foreach($customers as $customer)
		  {
			?>
			  <option value="<?php echo $customer->id ?>"  ><?php echo $customer->warehouse_code.' - '.$customer->warehouse_name ?></option>	
		    <?php  	   	
		  }

    }

   
    public function get_trip_route($distributor)   //here distributor is a customer whose type is distributor
    {
           $data2 = explode(',',$distributor); 
		  // dd($data2);
			$role=login_role_info(); 
			if($role->is_route_access==1)
			{	
			   $routes =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));

			}else {

				$routes =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data2)->where('status', '=', 'active');
			} 
  
			if(count($routes) > 0){
				foreach($routes as $route){
					
					$all_route[] = $route->id;
				}
				
				$routeId=implode(",",$all_route);

			}else{

				$routeId = 0;
			}
   
		?>
	 	<?php if(count($routes) > 0){ ?>
		<option  value="0" data-value="<?php echo $routeId ?>">Select All</option>
		<?php }
		foreach($routes as $route)
		  {
			?>
			  <option value="<?php echo $route->id ?>" ><?php echo $route->route_code.' - '.$route->route_name ?></option>	
		    <?php  	   	
		  } 
    }
     
    public function get_trip_report_list($fromdate,$todate,$region,$sub_region,$distributor,$route){
		//dd($fromdate,$todate,$region,$sub_region,$distributor,$route)

			$get_distibuoter =DB::SELECT("SELECT ware_id.id,ware_id.distributor  
			
		    FROM tbl_warehouse as ware_id
			 
		    WHERE   ware_id.id IN (".$distributor.") ");
			 
			$distributor1 = explode(',',$get_distibuoter[0]->distributor); 
			$distributor = implode(',',$distributor1);
			//dd($distributor);
           	$final_array=array();
			$where = " "; 
			if($route != 's'){
			$where .= " AND trip.route_id  IN ($route) "; 
			} 
			// dd($where);
			$get_data = DB::SELECT("SELECT trip.trip_code,trip.id as trip_id,trip.start_time, trip.end_time, route.route_code,
			route.route_name,warehouse.warehouse_code,warehouse.warehouse_name,salesman.salesman_code,salesman.salesman_name,
			vehicle.vehicle_number
			
		    FROM tbl_trip_code as trip
			LEFT JOIN tbl_route as route on   route.id =trip.route_id
			LEFT JOIN tbl_warehouse as warehouse on warehouse.id  = route.warehouse_id 
			LEFT JOIN tbl_vehicle as vehicle on vehicle.id = route.vehicle_id  
			LEFT JOIN tbl_salesman as salesman on salesman.id  = trip.salesman_id 
			
		    WHERE date(trip.created_at) >= '".$fromdate."' AND  date(trip.created_at) <= '".$todate."' 
			AND trip.distributor_id IN (".$distributor.") ".$where."
			GROUP BY trip_id");
			//dd($get_data);
			foreach($get_data as $key=> $load){
				
				$load_info = DB::SELECT("SELECT COUNT(sload.id) as load_count,SUM(sload.total_load_value) as load_value
				FROM tbl_route_salesmanload_header as sload
				WHERE sload.trip_id=".$load->trip_id."
		    	GROUP BY sload.trip_id ");
				
				 if($load_info){
				 $final_array[$key][$load->trip_id]['load_total']= $load_info[0]->load_value;
				 $final_array[$key][$load->trip_id]['load_count']= $load_info[0]->load_count;
				}else{
					$final_array[$key][$load->trip_id]['load_total']= 0;
				    $final_array[$key][$load->trip_id]['load_count']= 0;
				}
			
			}
			 
			foreach($get_data as $key=> $unload){
				
				$unload_info = DB::SELECT("SELECT SUM(unload.unload_total) as unload_total
				FROM tbl_route_unload_header as unload
				WHERE unload.trip_id=".$unload->trip_id."
		    	GROUP BY unload.trip_id ");
				if($unload_info){
				 $final_array[$key][$unload->trip_id]['unload_total']= $unload_info[0]->unload_total;
				}else{
					$final_array[$key][$unload->trip_id]['unload_total']= 0;
				} 
			}
		
			foreach($get_data as $key=> $expense){
				
				$expense_info = DB::SELECT("SELECT sum(expense.expense_amount) as expense_amount
				FROM tbl_route_expenses as expense
				WHERE expense.trip_id=".$expense->trip_id."
		    	GROUP BY expense.trip_id ");
				
				 if($expense_info){
				  $final_array[$key][$expense->trip_id]['expense_total']= $expense_info[0]->expense_amount;
				}else{
					 $final_array[$key][$expense->trip_id]['expense_total']= 0;
				} 
			} 
			
			foreach($get_data as $key=> $collection){
				
				$collection_info = DB::SELECT("SELECT SUM(details_collection.paid_amt) as collection_amt 
				FROM tbl_route_collection_header as collection
				LEFT JOIN tbl_route_collection_details as details_collection on details_collection.header_id  = collection.id
				WHERE collection.trip_id=".$collection->trip_id."
		    	GROUP BY collection.trip_id");
				
				if($collection_info){
				    $final_array[$key][$collection->trip_id]['collection_total']= $collection_info[0]->collection_amt;
				}else{
					 $final_array[$key][$collection->trip_id]['collection_total']= 0;
				} 
			} 
			 
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
                     <table class='table table-bordered' id='myTable' style='width:100%;'>
                      <thead>
					   <tr>
						<th style='min-width:100px; text-align: left;' class='text-left'>Trip No.</th>
						<th style='min-width:285px; text-align: left;' class='text-left'>Warehouse</th>
						<th style='min-width:150px; text-align: left;' class='text-left'>Route</th>
						<th style='min-width:185px; text-align: left;' class='text-left'>Trip Start Date</th>
						<th style='min-width:182px; text-align: left;' class='text-left'>Trip End Date</th>
						<th style='min-width:203px; text-align: left;' class='text-left'>Salesman Name</th>
						<th style='min-width:120px; text-align: left;' class='text-left'>Vehicle</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>No. of Stock Load</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Total Load Stock </th>
						<th style='min-width:170px; text-align: right;' class='text-right'>Total Unload Stock</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Total Sales</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Total Collection</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Other Collection </th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Total Expenses</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Total Credit</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Total Deposit</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Variance</th>
						<th style='min-width:150px; text-align: right;' class='text-right'>Variance in</th>
						<th style='min-width:170px; text-align: left;' class='text-left'>Trip Closure Status</th> 
					   </tr>";
					 
					$count=count($get_data);	
					if($count<1)
					   {
					   $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='9' style='color:red;'>No Data Found </td></tr>";
					   }
				   else
					{
					   $html .= "</thead>
	  
				<tbody>";
 
				foreach($get_data as $key=> $data){
					
					$total_sales=$final_array[$key][$data->trip_id]['load_total']-$final_array[$key][$data->trip_id]['unload_total'];
					
					$total_credit=$total_sales-$final_array[$key][$data->trip_id]['collection_total'];
					$total_deposite=$final_array[$key][$data->trip_id]['collection_total']+$final_array[$key][$data->trip_id]['collection_total']-$final_array[$key][$data->trip_id]['expense_total'];
					
				$html .= "<tr>
					<td class='font-weight-bold text-justify text-left'>".$data->trip_code."</td>
					<td class='font-weight-bold text-justify text-left'>".$data->warehouse_code.' - '.$data->warehouse_name."</td>
					<td class='font-weight-bold text-justify text-left'>".$data->route_code.' - '.$data->route_name."</td>
						
					<td class='font-weight-bold text-justify text-left'>".date("d M Y g:i A", strtotime($data->start_time))."</td>
						
					<td class='font-weight-bold text-justify text-left'>".date("d M Y g:i A", strtotime($data->end_time))."</td>
					<td class='font-weight-bold text-justify text-left'>".$data->salesman_code.' - '.$data->salesman_name."</td>
					<td class='font-weight-bold text-justify text-left'>".$data->vehicle_number."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($final_array[$key][$data->trip_id]['load_count'])."</td>";
				 
				 $model  = $final_array[$key][$data->trip_id]['load_total'] > 0  ? "modal" : "";
				 $data_target  = $final_array[$key][$data->trip_id]['load_total'] > 0  ? "#myModal_sales" : "";
				 $class= $final_array[$key][$data->trip_id]['load_total'] > 0  ? "load_wise_trip_report_modal" : "";
				 $status= $data->end_time=='' ? "Pending" : " Completed";
						
				 $html.="<td class='font-weight-bold text-justify text-right ".$class."' data-toggle=".$model." data-target=".$data_target." data-trip-id=".$data->trip_id.">".number_format($final_array[$key][$data->trip_id]['load_total'])."</td>

					<td class='font-weight-bold text-justify text-right'>".number_format($final_array[$key][$data->trip_id]['unload_total'])."</td>
						
					<td class='font-weight-bold text-justify text-right'>".number_format($total_sales,2)."</td>
					
					<td class='font-weight-bold text-justify text-right' >".number_format($final_array[$key][$data->trip_id]['collection_total'],2)."</td>
					<td class='font-weight-bold text-justify text-right' >".number_format($final_array[$key][$data->trip_id]['collection_total'],2)."</td>

					<td class='font-weight-bold text-justify text-right'>".number_format($final_array[$key][$data->trip_id]['expense_total'],2)."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($total_credit,2)."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($total_deposite,2)."</td>
					<td class='font-weight-bold text-justify text-center'></td>
					<td class='font-weight-bold text-justify text-center'></td>
					
					<td class='font-weight-bold text-justify text-center'>".$status. "</td>

					
					
					</tr>";
				 }
					
				}
				$html .= "</tbody> 
	  
						<tfoot>
						 
						</tfoot>
				   		</table>";
					 
				$return['html'] = $html;
				echo json_encode($return);die;

		
    }
  public function get_load_wise_trip_report_pop($fromdate,$todate,$trip_id)
   {
             
		     $get_data = DB::SELECT("SELECT sload.created_at,sload.load_date,sload.load_number,rt.route_code,rt.route_name,rt.id as route_id1,unit.unit_notation,
			 item.material_name,item.material_code as mat_code,item.id,details.price,
			 details.total as total,details.base_qty as quantity
			 
			FROM `tbl_route_salesmanload_details` as details
			LEFT JOIN tbl_route_salesmanload_header as sload on details.header_id = sload.id 
			LEFT JOIN tbl_material_master as item on details.material_id=item.id
			LEFT JOIN tbl_unit_of_measurement as unit on details.uom_id=unit.id
			LEFT JOIN tbl_route as rt on sload.route_id = rt.id 
			
			WHERE date(sload.created_at) >= '".$fromdate."' AND  date(sload.created_at) <= '".$todate."' 
			AND sload.trip_id = ".$trip_id." group by details.id");
			
			
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
       <table class='table table-bordered' id='myTable' style='width:100%;'>
        <thead>
					<tr>
						<th style='min-width:160px; class='text-center'>Stock Request No.</th>
						<th style='min-width:180px; class='text-center'>Stock Request Date</th>
						<th style='min-width:155px; class='text-center'>Route</th>
						<th style='min-width:150px; class='text-center'>Material Code</th>
						<th style='min-width:210px; class='text-center'>Material Name</th>
						<th style='min-width:70px; class='text-center'>Unit</th>
						<th style='min-width:140px; class='text-center'>Unit Price</th>
						<th style='min-width:90px; class='text-center'>Quantity</th>
						<th style='min-width:140px; class='text-center'>Total Value</th>
					</tr>
				</thead>
	  
				<tbody>";
				
				$alltotal=0;
             foreach($get_data as $data){
				 $load_date=str_split($data->created_at,10);
				 
				$html .= "<tr>
				    <td class='font-weight-bold text-justify text-left'>".ucfirst($data->load_number)."</td>
					
				    <td class='font-weight-bold text-justify text-left'>".date("d M Y g:i A", strtotime($data->load_date.' '.$load_date[1]))."</td>
					
					<td class='font-weight-bold text-justify text-left'>".ucfirst($data->route_code)." - ".$data->route_name."</td>
					
					<td class='font-weight-bold text-justify text-left'>".ucfirst($data->mat_code)."</td>
					<td class='font-weight-bold text-justify text-left'>".ucfirst($data->material_name)."</td>
					
					<td class='font-weight-bold text-justify text-center'>".ucfirst($data->unit_notation)."</td>
						
					<td class='font-weight-bold text-justify text-right'>".number_format($data->price,2)."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($data->quantity)."</td>
					<td class='font-weight-bold text-justify text-right'>".number_format($data->total,2)."</td>
					
					</tr>";
					
					 $alltotal   += $data->total;
					 
				 }
				 $html .="<tr><th colspan='8' class='font-weight-bold  text-right'>Total</th>
				          <th class='font-weight-bold  text-right'>".number_format($alltotal).".00"."</th></tr>";							
				$html .= "</tbody>
	                </table>";
					 
				$return['html'] = $html;
				echo json_encode($return);die;

		
    }
	
   public function route_transaction_trip_report_export(Request $request)
     {
	   return Excel::download(new RouteTripReportExport($request->distributor1,$request->route1,$request->fromdate1,$request->todate1), 'Trip_report.xlsx');

     }	   
}
