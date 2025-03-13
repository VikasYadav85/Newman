<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CustomerModel;
use App\Models\CustomerTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Exports\CompanyReturnByValueReportExport;


/* use App\Exports\SalesReportExport; */

class CompanyReturnByValueReportController extends Controller
  {
    public function list()
	 {		 
 
		$role=login_role_info();   
		 
		$distribution_type =CustomerTypeModel::Where('id','!=', '1')->where('status', '=', 'active')->get();
		if($role->is_route_access==1)
		 { 
		  $warehouseIds = explode(',', $role->warehouse_id);
		  $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
		 }
		else
		 {
		  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();
		 }  
		//  dd($distribution_type);
		return view('Report.company.company_return_by_value_report_list',compact('distribution_type','warehouse'));  
	}
 
	public function get_customer($customer_type ,$distributor_id )
	{ 
		if($distributor_id != 0){ 
		$distributor = explode(',',$distributor_id); 
		$routes =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('distibutor_id',$distributor);
		
		$route_id=array();
		foreach($routes as $route){ 
			    $route_id[]=$route->id;
		}
		// dd($route_id);
		$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',3)->whereIn('route_id',$route_id)->where('status', '=', 'active');  
		}else{ 
		$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',$customer_type)->where('route_id', '=',null)->where('status', '=', 'active'); 
		} 
	   //storing id in data-value attribute 
	   if(count($customer)>0){
		foreach($customer as $cust){ 
			$all_customer[] = $cust->id;
		}
		$customerId=implode(",",$all_customer);
		}else{ 
			$customerId = 0;
		}
		//end 
	   ?>
	   <option  value="">     </option>
	   <?php if(count($customer) > 1){ ?>
			<option  value="0" data-value="<?php echo $customerId ?>">Select All</option>
		<?php } 
	   foreach($customer as $customer_name)
		 {
		   ?>
			 <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		  <?php		
		 } 
	} 
	//Getting Distributor
	public function get_distributer($order_type)
	{    
		
		$role=login_role_info();
      
		if($role->is_route_access==1)
		{	
	        $distributor =CustomerModel::where('customer_type', '=',2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get();
		}else{

			$distributor =CustomerModel::where('customer_type', '=',2)->where('status', '=', 'active')->get();
		}
			if(count($distributor)>0){
			foreach($distributor as $cust){ 
				$all_distributor[] = $cust->id;
			}
			$distributorId=implode(",",$all_distributor);
			}else{
	
				$distributorId = 0;
			}
		//end 
		?>
		<option  value="">     </option>
		<?php if(count($distributor) > 1){ ?>
			<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option>
		<?php } 
		foreach($distributor as $distributors)
		 {
			?>
			<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
			<?php		
		 } 
	}
//Getting All Customer
		public function get_all_customer() 
		{ 
			 
			$role=login_role_info();
       
			if($role->is_route_access==1)
			{
			    $cust1 = CustomerModel::where('customer_type', '=',2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get();
			}else{
				$cust1 = CustomerModel::where('customer_type', '=',2)->where('status', '=', 'active')->get();
			}

			$cust2 = CustomerModel::where('customer_type', '=',3)->where('route_id', '=',null)->where('status', '=', 'active')->get();
			
			//storing id in data-value attribute 
				if(count($cust1)>0){ 
					foreach($cust1 as $cust){
					$all_distributor[] = $cust->id;
					}
					if(count($cust2)>0){
						foreach($cust2 as $cust){
							$all_distributor[] = $cust->id;
						}
					} 
					$distributorId=implode(",",$all_distributor);
				}else{ 
					$distributorId = 0;
				}
			//end 
			?>
			<option  value="">     </option>
			<?php if(count($cust1) > 1){ ?>
				<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option>
			<?php } 
			foreach($cust1 as $distributors)
			 {
				?>
				<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
				<?php		
			 } 
			 foreach($cust2 as $distributors)
			 {
				?>
				<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
				<?php		
			 } 
		}
		
		public function get_warehouse($id)
	{
		$data = explode(",",$id); 
	   $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('distributor',$data)->where('warehouse_type', '=', 1); 
		if(count($warehouse)>0){
			foreach($warehouse as $ware){ 
				$all_warehouse[] = $ware->id;
			}
			$warehouseId=implode(",",$all_warehouse);
			}else{ 
				$warehouseId = 0;
			}    
	   ?> 
	   <option  value="">     </option>
	   <?php if(count($warehouse) > 1){ ?>
			<option  value="0" data-value="<?php echo $warehouseId ?>">Select All</option>
		<?php }  
	   foreach($warehouse as $warehouses)
		 {
		   ?>
		   <option value="<?php echo $warehouses->id ?>"  ><?php echo $warehouses->warehouse_code.' - '.$warehouses->warehouse_name ?></option>	
		   <?php		
		 } 
	}

	
	public function get_report($order_type,$customer,$warehouse,$fromdate,$todate)
	{ 
     // dd($order_type,$customer,$warehouse,$fromdate,$todate);  
		if($order_type){ 
		$final_data  		= array();			$date 				= array();
		$agent_name_cust  	= array(); 			$customers 			= array(); 
		$agent_name     	= array(); 			$status 			= array();  
		$agent_id_cust     	= array(); 			$material_c 		= array();
		$agent_id     		= array(); 			$material_d 		= array();
		$unit 				= array();			$unit_price 		= array();
		$quantity 			= array();			$total 				= array();
		$final_total 		= 0;				$id					= array();
		 
		$data= explode(',',$customer);   
			 //dd($data); 
		$get_data= DB::table('tbl_customer')
		  ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
		  ->where('tbl_customer.status','=','active')
		  ->whereIn('tbl_customer.id',$data)->get(); 
		 // dd($get_data);
		  foreach($get_data as $key=> $tbl_customere)
		{
		  $agent_name_cust[$tbl_customere->id] = $tbl_customere->customer_name;
		  $agent_id_cust[]=$tbl_customere->id; 
		   
		}  
		// dd($agent_id_cust); 
		
		// $get_data1 = DB::select("
		// SELECT detail.id,  material.material_code, material.material_name, 
		// 	uom.unit_notation , SUM(detail.total) as total ,detail.material_id, detail.quantity,detail.uom_id,header.created_at, header.total_gross,tbl_currency_type.currency_notation,customer.customer_code as cust_code,
		//     customer.customer_name,customer.id,header.customer_id
			
		// 	FROM `tbl_return_order_header` as header
		// 	LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id  
		// 	LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
		// 	LEFT JOIN tbl_customer as customer on header.customer_id=customer.id
		// 	LEFT JOIN tbl_material_master as material on detail.material_id = material.id
		// 	LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
		// 	WHERE  date(header.created_at) >= '".$fromdate."'
		// 	AND  date(header.created_at) <= '".$todate."' 
		// 	AND header.customer_id in (".implode(',',$agent_id_cust).")
		// 	AND header.customer_type = '1'
		// 	GROUP BY detail.material_id "); 
	$get_data1 = DB::table('tbl_return_order_header as header')
    ->select('detail.id', 'material.material_code', 'material.material_name', 'uom.unit_notation', DB::raw('SUM(detail.total) as total'), 'detail.material_id', 'detail.quantity', 'detail.uom_id', 'header.created_at', 'header.total_gross', 'tbl_currency_type.currency_notation', 'customer.customer_code as cust_code', 'customer.customer_name', 'customer.id', 'header.customer_id')
    ->leftJoin('tbl_return_order_detail as detail', 'header.id', '=', 'detail.header_id')
    ->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
    ->leftJoin('tbl_customer as customer', 'header.customer_id', '=', 'customer.id')
    ->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
    ->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom_id', '=', 'uom.id')
    ->whereDate('header.created_at', '>=', date('Y-m-d', strtotime($fromdate)))
    ->whereDate('header.created_at', '<=', date('Y-m-d', strtotime($todate)))
    ->whereIn('header.customer_id', $agent_id_cust)
    ->whereIn('header.customer_type', explode(',', $order_type))
    ->groupBy('detail.material_id')
    ->get();

 
			      
			foreach($get_data1 as $key=> $warehous)
			{
				$id[$key] = $warehous->id;
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$total_gross[$key] = $warehous->total;
				$mat_id[$key] = $warehous->material_id;
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;  
	
				$agent_id[]=$key;
			}  

        //   dd($dl_details1);
			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='color: white; background-color: #00000f;'>
		 
			<th style='width:13%;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='width:47%;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-left'>Currency</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-right'>Amount</th> </tr>";
 
			$i=4;    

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
				$model  = $total_gross[$agent] > 0  ? "modal" : "";
				$data_target  = $total_gross[$agent] > 0  ? "#myModal_sales" : "";
				$class= $total_gross[$agent] > 0  ? "key_account_value_modal" : "";
 
					$html .= "<tr data-toggle=".$model." data-target=".$data_target." class='font-weight-bold  text-right ".$class."' data-agent-id=".$mat_id[$agent]." >
 
					<td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td> 
					<td class='font-weight-bold  text-left'>".$currency_notation[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($total_gross[$agent],2)."</td> 
					</tr>"; 
			} 
			$class1=  "key_account_material_quantity_modal";
			$data_target  = "#myModal_sales";
			$html .="<tr data-toggle=".$model."  data-target=".$data_target." class='font-weight-bold  text-right ".$class1."'> 
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='3'>Total</th>
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th> 
			</tr> 
			</tfoot> 
			</tbody> 
			</table>"; 
			}
			$return['html'] = $html;
			echo json_encode($return);die;    
		} //Order Type 3 condition close  
		
		else if($order_type == 1){
			
			if($warehouse != 's'){ 
		$final_data  		= array();			$date 				= array();
		$agent_name_cust  	= array(); 			$customers 			= array(); 
		$agent_name     	= array(); 			$status 			= array(); 
		$agent_id_cust     	= array(); 			$material_c 		= array();
		$agent_id     		= array(); 			$material_d 		= array();
		$unit 				= array();			$unit_price 		= array();
		$quantity 			= array();			$total 				= array();
		$final_total 		= 0;
		
			$data= explode(',',$warehouse);   
			 // dd($data); 
		$get_data= DB::table('tbl_warehouse')
		  ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id') 
		  ->where('tbl_warehouse.status','=','active')
		  ->whereIn('tbl_warehouse.id',$data)->get(); 
		 // dd($get_data);
		  foreach($get_data as $key=> $tbl_warehouseee)
		{
		  $agent_name_cust[$tbl_warehouseee->id] = $tbl_warehouseee->warehouse_name;
		  $agent_id_cust[]=$tbl_warehouseee->id; 
		   //dd($agent_id_cust);
		}   
		$get_data1 = DB::select("
		SELECT detail.id,  material.material_code, material.material_name, 
			uom.unit_notation ,detail.total,detail.material_id, detail.quantity,detail.uom_id, SUM(detail.total) as total, header.created_at, header.total_gross,tbl_currency_type.currency_notation,warehouse.warehouse_code as ware_code,
		    warehouse.warehouse_name,warehouse.id,header.warehouse_id
			
			FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id  
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id=warehouse.id  
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			WHERE  date(header.created_at) >= '".$fromdate."' 
			AND  date(header.created_at) <= '".$todate."' 
			AND header.warehouse_id in (".implode(',',$agent_id_cust).") 
			AND header.order_type = '1' 
			GROUP BY detail.material_id 
			");
			 // dd($get_data1);     
			foreach($get_data1 as $key=> $warehous) 
			{ 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$mat_id[$key] = $warehous->material_id; 
				$total_gross[$key] = $warehous->total;
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;   
				$agent_id[]=$key;
			} 
        //   dd($dl_details1);
			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='color: white; background-color: #00000f;'>
		 
			<th style='width:13%;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='width:47%;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-left'>Currency</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-right'>Amount</th> </tr>";
 
			$i=4;    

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
			$model  = $total_gross[$agent] > 0  ? "modal" : "";
				$data_target  = $total_gross[$agent] > 0  ? "#myModal_sales" : "";
				$class= $total_gross[$agent] > 0  ? "distributor_ware_value_modal" : ""; 
			
					$html .= "<tr data-toggle=".$model." data-target=".$data_target." class='font-weight-bold  text-right ".$class."' data-agent-id=".$mat_id[$agent]." > 
					
					<td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td> 
					<td class='font-weight-bold  text-left'>".$currency_notation[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($total_gross[$agent],2)."</td> 
					</tr>"; 
			} 
			$class1=  "distributor_ware_material_quantity_modal";
			$data_target  = "#myModal_sales";
			$html .="<tr data-toggle=".$model."  data-target=".$data_target." class='font-weight-bold  text-right ".$class1."'> 
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='3'>Total</th>
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th> 
			</tr> 
			</tfoot> 
			</tbody>
			</table>"; 
			}
			$return['html'] = $html;
			echo json_encode($return);die;
			}  //filter by warehouse end 
			
			else{
				//dd($customer);
			$final_data  		= array();			$date 				= array();
			$agent_name_cust  	= array(); 			$customers 			= array(); 
			$agent_name     	= array(); 			$status 			= array(); 
			$agent_id_cust     	= array(); 			$material_c 		= array();
			$agent_id     		= array(); 			$material_d 		= array();
			$unit 				= array();			$unit_price 		= array();
			$quantity 			= array();			$total 				= array();
			$final_total 		= 0;
				$data= explode(',',$customer);   
			 //dd($data);
			
		$get_data= DB::table('tbl_customer')
		  ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
		  ->where('tbl_customer.status','=','active')
		  ->whereIn('tbl_customer.id',$data)->get(); 
		 // dd($get_data);
		  foreach($get_data as $key=> $tbl_customere)
		{
		  $agent_name_cust[$tbl_customere->id] = $tbl_customere->customer_name;
		  $agent_id_cust[]=$tbl_customere->id; 
		   //dd($agent_id_cust);
		}  
		
		$get_data1 = DB::select("
		SELECT detail.id,  material.material_code, material.material_name, 
			uom.unit_notation ,detail.total,detail.material_id, detail.quantity,detail.uom_id, SUM(detail.total) as total, header.created_at, header.total_gross,tbl_currency_type.currency_notation,customer.customer_code as cust_code,
		    customer.customer_name,customer.id,header.customer_id
			
			FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id  
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_customer as customer on header.customer_id=customer.id  
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			WHERE  date(header.created_at) >= '".$fromdate."' 
			AND  date(header.created_at) <= '".$todate."' 
			AND header.customer_id in (".implode(',',$agent_id_cust).") 
			AND header.order_type = '1'
			GROUP BY detail.material_id 
			");
			   //dd($get_data1);  
			foreach($get_data1 as $key=> $warehous)
			{ 
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name; 
				$mat_id[$key] = $warehous->material_id; 
				$total_gross[$key] = $warehous->total;
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;  
 
				$agent_id[]=$key;
			}  
        //   dd($dl_details1);
			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='color: white; background-color: #00000f;'>
		 
			<th style='width:13%;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='width:47%;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-left'>Currency</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-right'>Amount</th> </tr>";
 
			$i=4;    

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
				$model  = $total_gross[$agent] > 0  ? "modal" : "";
				$data_target  = $total_gross[$agent] > 0  ? "#myModal_sales" : "";  
				$class= $total_gross[$agent] > 0  ? "distributor_cust_value_modal" : "";
					$html .= "<tr data-toggle=".$model." data-target=".$data_target." class='font-weight-bold  text-right ".$class."' data-agent-id=".$mat_id[$agent]." > 
 
					<td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td> 
					<td class='font-weight-bold  text-left'>".$currency_notation[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($total_gross[$agent],2)."</td> 
					</tr>"; 
			} 
			$class1=  "distributor_cust_material_quantity_modal";
			$data_target  = "#myModal_sales";
			$html .="<tr data-toggle=".$model."  data-target=".$data_target." class='font-weight-bold  text-right ".$class1."'> 
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='3'>Total</th>
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th> 
			</tr> 
			</tfoot> 
			</tbody>  
			</table>"; 
			}
			$return['html'] = $html;
			echo json_encode($return);die;   
			} // Distributor Customer Filter end 
		} // distributor filter End
		
			else{
				
			$final_data  		= array();			$date 				= array();
			$agent_name_cust  	= array(); 			$customers 			= array(); 
			$agent_name     	= array(); 			$status 			= array(); 
			$agent_id_cust     	= array(); 			$material_c 		= array();
			$agent_id     		= array(); 			$material_d 		= array();
			$unit 				= array();			$unit_price 		= array();
			$quantity 			= array();			$total 				= array();
			$final_total 		= 0;
		 
		
		//Union Query Start  
		$get_data1 = DB::select(" 
		SELECT 
		details_data.id,
		details_data.material_id,
		details_data.mcode,
		 
		details_data.mname,
		SUM(details_data.total)				as 	total,
		details_data.created_at,
		 
		details_data.for_customer,
		details_data.currency_notation     
		 
		FROM( 
		SELECT
		detail.id 							as	id ,
		detail.material_id 					as	material_id ,
		material.material_code 				as 	mcode,
		 
		material.material_name 				as 	mname,
		detail.total 						as 	total,
		header.created_at			 		as	created_at,
	 
		header.customer_id						as	for_customer,
		currency.currency_notation			as	currency_notation 
	
		FROM `tbl_return_order_header` as header
		LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id 
		LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
		LEFT JOIN tbl_currency_type as currency on header.currency_id = currency.id
		
		WHERE header.customer_id  in  (".$customer.")  
		AND header.customer_type = '1'
		
		UNION  
		
		SELECT 
		detail.id 							as	id ,
		detail.material_id 					as	material_id ,
		material.material_code 				as 	mcode,
		 
		material.material_name 				as 	mname,
		detail.total 						as 	total,
		header.created_at					as	created_at,
		 
		header.customer_id				as	for_customer, 
		currency.currency_notation			as	currency_notation     
		
		FROM `tbl_purchase_return_header` as header
		LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
		LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
		LEFT JOIN tbl_currency_type as currency on header.currency_id = currency.id
		
		WHERE header.customer_id  in  (".$customer.")   
			AND header.order_type = '1'
		 ) 
		as details_data   
	 
		WHERE 
		date(details_data.created_at) >= '".$fromdate."' 
		AND date(details_data.created_at) <= '".$todate."' 
		  GROUP BY details_data.material_id 
		 
	");  
	// dd($get_data1); 
	
			foreach($get_data1 as $key=> $warehous)
			{ 
				$material_c[$key] = $warehous->mcode;
				$material_d[$key] = $warehous->mname; 
				$mat_id[$key] = $warehous->material_id;  
				$total_gross[$key] = $warehous->total;
				$currency_notation[$key] = $warehous->currency_notation; 
				$final_total += $warehous->total;   
				$agent_id[]=$key;
			}  
        //  dd($agent_id);
			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='color: white; background-color: #00000f;'>
		 
			<th style='width:13%;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='width:47%;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-left'>Currency</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-right'>Amount</th> </tr>";
			$i=4;     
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
				$model  = $total_gross[$agent] > 0  ? "modal" : "";
				$data_target  = $total_gross[$agent] > 0  ? "#myModal_sales" : "";  
				$class= $total_gross[$agent] > 0  ? "all_ordertype_value_modal" : ""; 
					$html .= "<tr data-toggle=".$model." data-target=".$data_target." class='font-weight-bold  text-right ".$class."' data-agent-id=".$mat_id[$agent]." > 
					<td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td> 
					<td class='font-weight-bold  text-left'>".$currency_notation[$agent]."</td>
					<td class='font-weight-bold  text-right'>".number_format($total_gross[$agent],2)."</td> 
					</tr>"; 
			} 
			$class1=  "selcted_all_order_type_quantity_modal";
			$data_target  = "#myModal_sales";
			$html .="<tr data-toggle=".$model."  data-target=".$data_target." class='font-weight-bold  text-right ".$class1."'> 
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='3'>Total</th>
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th> 
			</tr> 
			</tfoot> 
			</tbody>
			</table>"; 
			}
			$return['html'] = $html;
			echo json_encode($return);die;  
		} // Select All Order Type   
	}
	
		//KEY ACCOUNT POPUP FUNCTION START
	public function get_key_account_popup($fromdate,$todate,$material_id,$customer)
	{   
	 
	//dd($c);
		// $get_data1 = DB::select(" 
		// SELECT    
		// item.material_name,
		// item.material_code as mat_code,
		// item.id,
		// DATE(h.created_at) as created_date,  
		// SUM(d.total) as gross_total
		// FROM `tbl_return_order_header` as h
		// LEFT JOIN tbl_return_order_detail as d on h.id = d.header_id   
		// LEFT JOIN tbl_material_master as item on d.material_id=item.id
		// WHERE date(h.created_at) >= '".$fromdate."' 
		// AND  date(h.created_at) <= '".$todate."'  
		// AND item.id= ".$material_id."  
		// AND h.customer_id IN (".$customer.")  
		// AND h.customer_type = '1'
		// GROUP BY item.id,DATE(h.created_at)
		// ORDER BY DATE(h.created_at)");  
		$get_data1 = DB::table('tbl_return_order_header as h')
    ->select('item.material_name', 'item.material_code as mat_code', 'item.id', DB::raw('DATE(h.created_at) as created_date'), DB::raw('SUM(d.total) as gross_total'))
    ->leftJoin('tbl_return_order_detail as d', 'h.id', '=', 'd.header_id')
    ->leftJoin('tbl_material_master as item', 'd.material_id', '=', 'item.id')
	->whereDate('h.created_at', '>=', date('Y-m-d', strtotime($fromdate)))
    ->whereDate('h.created_at', '<=', date('Y-m-d', strtotime($todate)))
    ->where('item.id', $material_id)
    ->whereIn('h.customer_id', explode(',', $customer))
    ->where('h.customer_type', '1')
    ->groupBy('item.id', DB::raw('DATE(h.created_at)'))
    ->orderBy(DB::raw('DATE(h.created_at)'))
    ->get();

		foreach($get_data1 as $row)   
		  {
			$temp_date = date('Y-m-d', strtotime($row->created_date));
            $item_name = $row->mat_code .' - '.$row->material_name;
            $final_data_base[$temp_date]  = $row->gross_total; 
		  }  
	    
       
		  $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		
		  <thead class='text-white'> 
            <tr style='background-color: #00000f;'>
             <th colspan='2' class='text-center'> ".ucfirst($item_name)." </th>
           </tr>
           <tr style='background-color: #00000f;'>
            <th> Date </th>
            <th>Total Item Sales</th>
           </tr>
           </thead>
           <tbody>";
            $current_date   = date('Y-m-d');
            $first_date     = date($fromdate);
            $last_date        = date($todate);
			$base_item_sales  = 0;
			
			while($first_date <= $last_date) {
                $date_sale_base  = isset($final_data_base[$first_date]) ? $final_data_base[$first_date] : 0;
				$base_item_sales +=$date_sale_base;
				if($date_sale_base!=0) 
				  {
                $html .= "
                           <tr>
                                <td>".date('d M y', strtotime($first_date))."</td>
                                <td>".number_format($date_sale_base,2)."</td>
                            <tr>
                        ";
				  }	
				   
                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            }
			$html .= "
                           <tr>
                               <th class='text-center'>Total</th>
                               <th colspan='2'>".number_format($base_item_sales,2)."</th>
                            <tr>";
							
			$html .= "
                    </tbody>
                </table>";
		    $return['html'] = $html;
           echo json_encode($return);die;
	}  
	/* } */  
// KEY ACCOUNT POPUP FUNCTION CLOSE

//DISTRIBUTOR CUSTOMER POPUP FUNCTION START 
	public function get_distributor_popup($fromdate,$todate,$material_id,$customer)
	{   
	 
		 $get_data1 = DB::select(" 
		SELECT  
		item.material_name,
		item.material_code as mat_code,
		item.id,
		DATE(h.created_at) as created_date, 
		SUM(d.total) as gross_total
		
		FROM `tbl_purchase_return_header` as h
		LEFT JOIN tbl_purchase_return_detail as d on h.id = d.header_id   
		  
		LEFT JOIN tbl_material_master as item on d.material_id=item.id
		
		WHERE date(h.created_at) >= '".$fromdate."' 
		AND  date(h.created_at) <= '".$todate."'  
		AND item.id= ".$material_id." 
		AND  h.customer_id  IN (".$customer.") 
		AND h.order_type = '1'
		GROUP BY item.id,DATE(h.created_at) 
		ORDER BY DATE(h.created_at)");  
	  
       //dd($get_data1);
	    
		foreach($get_data1 as $row) 
		  {
			$temp_date = date('Y-m-d', strtotime($row->created_date));
            $item_name = $row->mat_code .' - '.$row->material_name;
            $final_data_base[$temp_date]  = $row->gross_total;
		  } 
	 
		  $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		
		  <thead class='text-white'> 
            <tr style='background-color: #00000f;'>
             <th colspan='2' class='text-center'> ".ucfirst($item_name)." </th>
           </tr>
           <tr style='background-color: #00000f;'>
            <th> Date </th>
            <th>Total Item Sales</th>
           </tr>
           </thead>
           <tbody>";
            $current_date   = date('Y-m-d');
            $first_date     = date($fromdate);
            $last_date      = date($todate);
			$base_item_sales  = 0;
			
			while($first_date <= $last_date) {
                $date_sale_base  = isset($final_data_base[$first_date]) ? $final_data_base[$first_date] : 0;
				$base_item_sales +=$date_sale_base;
				if($date_sale_base!=0)
				  {
                $html .= "
                           <tr>
                                <td>".date('d M y', strtotime($first_date))."</td>
                                <td>".number_format($date_sale_base,2)."</td>
                            <tr>
                        ";
				  }	
				   
                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            }
			$html .= "
                           <tr>
                               <th class='text-center'>Total</th>
                               <th colspan='2'>".number_format($base_item_sales,2)."</th>
                            <tr>";
							
			$html .= "
                    </tbody>
                </table>";
		    $return['html'] = $html;
           echo json_encode($return);die;
	}  
	/* }  */ 
		// DISTRIBUTOR POPUP FUNCTION CLOSE	

	//DISTRIBUTOR WAREHOUSE POPUP FUNCTION START 
	  public function get_distributor_ware_popup($fromdate,$todate,$material_id,$customer)
	{     
	 
	 //dd($customer);
		$get_data1 = DB::select(" 
		SELECT  
		item.material_name,
		item.material_code as mat_code,
		item.id,
		DATE(h.created_at) as created_date,  
		SUM(d.total) as gross_total
		
		FROM `tbl_purchase_return_header` as h
		LEFT JOIN tbl_purchase_return_detail as d on h.id = d.header_id   
		  
		LEFT JOIN tbl_material_master as item on d.material_id=item.id  
		
		WHERE date(h.created_at) >= '".$fromdate."' 
		AND  date(h.created_at) <= '".$todate."'  
		AND item.id=  '".$material_id."'  
		AND h.warehouse_id IN (".$customer.")
				AND h.order_type = '1'
		GROUP BY item.id,DATE(h.created_at) 
		ORDER BY DATE(h.created_at)");  
		
       //dd($get_data1);
	     
		foreach($get_data1 as $row) 
		  {
			$temp_date = date('Y-m-d', strtotime($row->created_date));
            $item_name = $row->mat_code .' - '.$row->material_name;
            $final_data_base[$temp_date]  = $row->gross_total;
		  } 
	 
		  $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		
		  <thead class='text-white'> 
            <tr style='background-color: #00000f;'>
             <th colspan='2' class='text-center'> ".ucfirst($item_name)." </th>
           </tr>
           <tr style='background-color: #00000f;'>
            <th> Date </th>
            <th>Total Item Sales</th> 
           </tr> 
           </thead>
           <tbody>";
            $current_date   = date('Y-m-d');
            $first_date     = date($fromdate);
            $last_date      = date($todate);
			$base_item_sales  = 0;
			
			while($first_date <= $last_date) {
                $date_sale_base  = isset($final_data_base[$first_date]) ? $final_data_base[$first_date] : 0;
				$base_item_sales +=$date_sale_base;
				if($date_sale_base!=0)
				  {
                $html .= "
                           <tr>
                                <td>".date('d M y', strtotime($first_date))."</td>
                                <td>".number_format($date_sale_base,2)."</td>
                            <tr>
                        ";
				  }	
				   
                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            }
			$html .= "
                           <tr>
                               <th class='text-center'>Total</th>
                               <th colspan='2'>".number_format($base_item_sales,2)."</th>
                            <tr>";
							
			$html .= "
                    </tbody>
                </table>";
		    $return['html'] = $html;
           echo json_encode($return);die;
	}  
	/* }  */ 
		// DISTRIBUTOR WAREHOUSE POPUP FUNCTION CLOSE	


//SELECT ALL ORDER TYPE POPUP FUNCTION START 
	  public function get_all_order_type_popup($fromdate,$todate,$material_id,$customer)
	{     
	   //dd($customer); 
	         
		$get_data1 = DB::select(" 
		SELECT 
		 
		details_data.material_name,
		details_data.mat_code,
		details_data.id,
		details_data.created_at ,
		SUM(details_data.total) as total  
		   
		FROM
		(
		SELECT 
		item.material_name			as 		material_name,
		item.material_code 			as		mat_code,
		item.id						as 		id,
		h.created_at  				as 		created_at,  
		 d.total  					as 		total
		
		FROM `tbl_return_order_header` as h
		LEFT JOIN tbl_return_order_detail as d on h.id = d.header_id   
		LEFT JOIN tbl_material_master as item on d.material_id=item.id 
		
		WHERE  item.id=  '".$material_id."'  
		AND h.customer_id   IN (".$customer.")   
		AND h.customer_type = '1'
		 
		UNION  
		
		SELECT
		item.material_name 			as 		material_name,
		item.material_code  		as  	mat_code,
		item.id  					as 		id,
		 h.created_at   			as 		created_at,   
		SUM(d.total)   				as 		total
		
		FROM `tbl_purchase_return_header` as h
		LEFT JOIN tbl_purchase_return_detail as d on h.id = d.header_id   
		LEFT JOIN tbl_material_master as item on d.material_id=item.id  
		
		WHERE item.id=  '".$material_id."'    
		AND h.customer_id  IN (".$customer.")  
		AND h.order_type = '1'
		
		  )   
		as details_data 
		WHERE  date(details_data.created_at) >= '".$fromdate."' 
		AND  date(details_data.created_at) <= '".$todate."'  
		GROUP BY details_data.id , DATE(details_data.created_at) 
		ORDER BY DATE(details_data.created_at)
		");  
		     
         //dd($get_data1);  
	     
		foreach($get_data1 as $row) 
		  {
			$temp_date = date('Y-m-d', strtotime($row->created_at));
            $item_name = $row->mat_code .' - '.$row->material_name;
            $final_data_base[$temp_date]  = $row->total;
		  } 
	 
		  $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		
		  <thead class='text-white'> 
            <tr style='background-color: #00000f;'>
             <th colspan='2' class='text-center'> ".ucfirst($item_name)." </th>
           </tr>
           <tr style='background-color: #00000f;'>
            <th> Date </th>
            <th>Total Item Sales</th> 
           </tr> 
           </thead>
           <tbody>";
            $current_date   = date('Y-m-d');
            $first_date     = date($fromdate);
            $last_date      = date($todate);
			$base_item_sales  = 0;
			
			while($first_date <= $last_date) {
                $date_sale_base  = isset($final_data_base[$first_date]) ? $final_data_base[$first_date] : 0;
				$base_item_sales +=$date_sale_base;
				if($date_sale_base!=0)
				  {
                $html .= "
                           <tr>
                                <td>".date('d M y', strtotime($first_date))."</td>
                                <td>".number_format($date_sale_base,2)."</td>
                            <tr>
                        ";
				  }	
				   
                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            }
			$html .= "
                           <tr>
                               <th class='text-center'>Total</th>
                               <th colspan='2'>".number_format($base_item_sales,2)."</th>
                            <tr>";
							
			$html .= "
                    </tbody>
                </table>";
		    $return['html'] = $html;
           echo json_encode($return);die;
	}  
	/* }  */ 
		// SELECT ALL ORDER TYPE POPUP FUNCTION CLOSE	

//FOR DISTRIBUTOR WAREHOUSE TOTAL POP UP

		public function distributor_warehouse_total_pop_up($fromdate,$todate,$customer){
			
	//dd($customer);
		$agent_name     = array();  
		$agent_id     = array();
        $final_data = array(); 
			   
			 $get_data1 = DB::select("
			 SELECT 
			 SUM(d.total) as base_quantity,
			 item.material_name,
			 item.id,
			 item.material_code as mat_code,
			 DATE(h.created_at) as created_date 
			 
			 FROM `tbl_purchase_return_detail` as d
			 left join tbl_purchase_return_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_id=item.id
			 
			 WHERE date(h.created_at) >= '".$fromdate."' 
			 AND  date(h.created_at) <= '".$todate."' 
			 AND h.warehouse_id IN (".$customer.")  
			 AND h.order_type = '1'
			 group by item.id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		   //dd($get_data1);
			 foreach($get_data1 as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				  if(isset($final_data['alter'][$row->id]))
					{
					   $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
				  else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
				    }
			   } 
			    
			 $first_date     = date($fromdate);
			 $last_date      = date($todate);
			 $date1=date_create($fromdate);
             $date2=date_create($todate);

             $diff=date_diff($date1,$date2);
		     $colspan        =  $diff->format("%a");
		     $colspan = $colspan+3;
		    
		
			 $html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		     <thead class='bg-secondary text-white'><tr> </tr>
		    <tr style=' background-color: #00000f; color: white;'>
		    <th style='min-width: 350px;' class='text-justify text-center'>Material</th>";
			while($first_date <= $last_date)
				{
                 $html .="<th style='min-width: 130px;' class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
				$html .="<th style='min-width: 130px;' class='text-justify text-center'>Total Material Sales</th>
						</tr>
					</thead>
				    <tbody>";
				 $total_alter_sales = array();
				 $total_base_sales  = array();
				 foreach($final_data['item'] as $item_id => $item_name) 
					 {
					  $total_item_alter   = 0;
					  $html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td>";
					  $first_date = date($fromdate);
					  $alter_item_sales = 0;
					  $base_item_sales  = 0;
					  while($first_date <= $last_date)
						 {
						   if (!isset($total_base_sales[$first_date])) {
							$total_base_sales[$first_date] = 0;}
							$base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
							$total_base_sales[$first_date]    += $base_item_count;
							$base_item_sales +=$base_item_count;
                            $html .="<td class='font-weight-bold  text-right'>".number_format($base_item_count,2)."</td>";
							  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						 }
					$html .="<th class='font-weight-bold  text-right'>".number_format($base_item_sales,2)."</th></tr>";
							 	 
				  }
					$html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Sales</th>";
						
						$first_date     = date($fromdate);
						$total_item_alter_sales    = 0;
						$total_item_base_sales     = 0;
					    while($first_date <= $last_date) 
							{
							$item_total_alter_sales = isset($total_alter_sales[$first_date]) ? $total_alter_sales[$first_date] : 0;
							$item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
							$total_item_base_sales  += $item_total_base_sales;
							
							$html .="<th class='font-weight-bold  text-right'>".number_format($item_total_base_sales,2)."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".number_format($total_item_base_sales,2)."</th></tr>";
					
					 $html .="<tfoot></table>";		
		      $return['html'] = $html;
              echo json_encode($return);die;
	 
}
 
//END OF DISTRIBUTOR WAREHOUSE TOTAL POP UP




//FOR DISTRIBUTOR CUSTOMER TOTAL POP UP

		public function distributor_customer_total_pop_up($fromdate,$todate,$customer)
		{
			
	//dd($customer);
		$agent_name     = array();  
		$agent_id     = array();
        $final_data = array(); 
		 
			 $get_data1 = DB::select("SELECT 
			 SUM(d.total) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date 
			 FROM `tbl_purchase_return_detail` as d
			 left join tbl_purchase_return_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_id=item.id
			 
			 WHERE date(h.created_at) >= '".$fromdate."' 
			 AND  date(h.created_at) <= '".$todate."' 
			 AND h.customer_id IN (".$customer.")    
			 AND h.order_type = '1'
			 group by item.id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		   //dd($get_data1);
			 foreach($get_data1 as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				  if(isset($final_data['alter'][$row->id]))
					{
					   $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
				  else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
				    }
			   } 
			    
			 $first_date     = date($fromdate);
			 $last_date      = date($todate);
			 $date1=date_create($fromdate);
             $date2=date_create($todate);

             $diff=date_diff($date1,$date2);
		     $colspan        =  $diff->format("%a");
		     $colspan = $colspan+3;
		    
		
			 $html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		     <thead class='bg-secondary text-white'><tr></tr>
		    <tr style=' background-color: #00000f; color: white;'>
		    <th style='min-width: 350px;' class='text-justify text-center'>Material</th>";
			while($first_date <= $last_date)
				{
                 $html .="<th style='min-width: 130px;' class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
				$html .="<th style='min-width: 130px;' class='text-justify text-center'>Total Material Sales</th>
						</tr>
					</thead>
				    <tbody>";
				 $total_alter_sales = array();
				 $total_base_sales  = array();
				 foreach($final_data['item'] as $item_id => $item_name) 
					 {
					  $total_item_alter   = 0;
					  $html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td>";
					  $first_date = date($fromdate);
					  $alter_item_sales = 0;
					  $base_item_sales  = 0;
					  while($first_date <= $last_date)
						 {
						   if (!isset($total_base_sales[$first_date])) {
							$total_base_sales[$first_date] = 0;}
							$base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
							$total_base_sales[$first_date]    += $base_item_count;
							$base_item_sales +=$base_item_count;
                            $html .="<td class='font-weight-bold  text-right'>".number_format($base_item_count,2)."</td>";
							  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						 }
					$html .="<th class='font-weight-bold  text-right'>".number_format($base_item_sales,2)."</th></tr>";
								 
				  }
					$html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Sales</th>";
						
						$first_date     = date($fromdate);
						$total_item_alter_sales    = 0;
						$total_item_base_sales     = 0;
					    while($first_date <= $last_date) 
							{
							$item_total_alter_sales = isset($total_alter_sales[$first_date]) ? $total_alter_sales[$first_date] : 0;
							$item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
							$total_item_base_sales  += $item_total_base_sales;
							
							$html .="<th class='font-weight-bold  text-right'>".number_format($item_total_base_sales,2)."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".number_format($total_item_base_sales,2)."</th></tr>";
					
					 $html .="<tfoot></table>";		
		      $return['html'] = $html;
              echo json_encode($return);die; 
} 
//END OF DISTRIBUTOR CUSTOMER TOTAL POP UP


//FOR KEY ACCOUNT CUSTOMER TOTAL POP UP

		public function key_account_customer_total_pop_up($fromdate,$todate,$customer)
		{ 
	 //dd($customer);
		$agent_name     = array();  
		$agent_id     = array();
        $final_data = array(); 
			  
		 
			 $get_data1 = DB::select("SELECT 
			 SUM(d.total) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date 
			 FROM `tbl_return_order_detail` as d
			 left join tbl_return_order_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_id=item.id
			   
			 WHERE date(h.created_at) >= '".$fromdate."' 
			 AND  date(h.created_at) <= '".$todate."' 
			 AND h.customer_id IN (".$customer.")   
			 AND h.customer_type = '1'  
			 group by item.id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		   //dd($get_data1);
			 foreach($get_data1 as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				  if(isset($final_data['alter'][$row->id]))
					{
					   $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
				  else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
				    }
			   } 
			    
			 $first_date     = date($fromdate);
			 $last_date      = date($todate);
			 $date1=date_create($fromdate);
             $date2=date_create($todate);

             $diff=date_diff($date1,$date2);
		     $colspan        =  $diff->format("%a");
		     $colspan = $colspan+3;
		    
		
			 $html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		     <thead class='bg-secondary text-white'><tr> </tr>
		    <tr style=' background-color: #00000f; color: white;'>
		    <th style='min-width: 350px;' class='text-justify text-center'>Material</th>";
			while($first_date <= $last_date)
				{
                 $html .="<th style='min-width: 130px;' class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
				$html .="<th style='min-width: 130px;' class='text-justify text-center'>Total Material Sales</th>
						</tr>
					</thead>
				    <tbody>";
				 $total_alter_sales = array();
				 $total_base_sales  = array();
				 foreach($final_data['item'] as $item_id => $item_name) 
					 {
					  $total_item_alter   = 0;
					  $html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td>";
					  $first_date = date($fromdate);
					  $alter_item_sales = 0;
					  $base_item_sales  = 0;
					  while($first_date <= $last_date)
						 {
						   if (!isset($total_base_sales[$first_date])) {
							$total_base_sales[$first_date] = 0;}
							$base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
							$total_base_sales[$first_date]    += $base_item_count;
							$base_item_sales +=$base_item_count;
                            $html .="<td class='font-weight-bold  text-right'>".number_format($base_item_count,2)."</td>";
							  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						 }
					$html .="<th class='font-weight-bold  text-right'>".number_format($base_item_sales,2)."</th></tr>";
								 
				  }
					$html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Sales</th>";
						
						$first_date     = date($fromdate);
						$total_item_alter_sales    = 0;
						$total_item_base_sales     = 0;
					    while($first_date <= $last_date) 
							{
							$item_total_alter_sales = isset($total_alter_sales[$first_date]) ? $total_alter_sales[$first_date] : 0;
							$item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
							$total_item_base_sales  += $item_total_base_sales;
							
							$html .="<th class='font-weight-bold  text-right'>".number_format($item_total_base_sales,2)."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".number_format($total_item_base_sales,2)."</th></tr>";
					
					 $html .="<tfoot></table>";		
		      $return['html'] = $html;
              echo json_encode($return);die; 
} 
//END OF KEY ACCOUNT CUSTOMER TOTAL POP UP



//FOR SELECT ALL ORDER TYPE TOTAL POP UP

		public function select_all_order_type_total_pop_up($fromdate,$todate,$customer)
		{ 
	     //dd($customer);
		$agent_name     = array();  
		$agent_id     = array();
        $final_data = array(); 
			   
			 $get_data1 = DB::select("
			 SELECT 
		 
		details_data.material_id,
			 details_data.mcode,
			 details_data.mname,
			 DATE(details_data.created_at) as created_at,
			 SUM(details_data.qty) as total
			 
			 FROM 
			 (
			 SELECT 
			 detail.id as id ,
			 material.id as ids,
			 detail.material_id as material_id,
			 material.material_code as mcode, 
			 material.material_name as mname , 
			 header.created_at as created_at , 
			 detail.total as qty 
			 
			 FROM `tbl_return_order_header` as header 
			 LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id 
			 LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			  
			 WHERE header.customer_id in (".$customer.") 
			 AND header.customer_type = '1'
			 
				UNION
				
			SELECT 
			
			detail.id as id,
			material.id as ids ,
			detail.material_id as material_id, 
			material.material_code as mcode, 
			material.material_name as mname, 
			header.created_at as created_at ,
			detail.total as qty 
			
			FROM `tbl_purchase_return_header` as header 
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			 
			WHERE header.customer_id in (".$customer.")
			AND header.order_type = '1'
			)
			 
			as details_data 
			
			WHERE date(details_data.created_at) >= '".$fromdate."' 
			AND  date(details_data.created_at) <= '".$todate."'  
			GROUP BY details_data.ids,DATE(details_data.created_at) 
			ORDER BY DATE(details_data.created_at)
			  
			");  
		    // dd($get_data1);
			 foreach($get_data1 as $row) 
			   {
				$final_data['item'][$row->material_id]  = $row->mcode.' - '.$row->mname;
				  if(isset($final_data['alter'][$row->material_id]))
					{
					   $final_data['base'][$row->created_at][$row->material_id]   += $row->total;
					}
				  else
					{
					 $final_data['base'][$row->created_at][$row->material_id]   = $row->total;	
				    } 
			   } 
              
			
			 $first_date     = date($fromdate);
			 $last_date      = date($todate);
			 $date1=date_create($fromdate);
             $date2=date_create($todate);

             $diff=date_diff($date1,$date2);
		     $colspan        =  $diff->format("%a");
		     $colspan = $colspan+3;
		    
		
			 $html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		     <thead class='bg-secondary text-white'><tr> </tr>
		    <tr style=' background-color: #00000f; color: white;'>
		    <th style='min-width: 350px;' class='text-justify text-center'>Material</th>";
			while($first_date <= $last_date)
				{
                 $html .="<th style='min-width: 130px;' class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
				$html .="<th style='min-width: 130px;' class='text-justify text-center'>Total Material Sales</th>
						</tr>
					</thead>
				    <tbody>";
				 $total_alter_sales = array();
				 $total_base_sales  = array();
				 foreach($final_data['item'] as $item_id => $item_name) 
					 {
					  $total_item_alter   = 0;
					  $html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td>";
					  $first_date = date($fromdate);
					  $alter_item_sales = 0;
					  $base_item_sales  = 0;
					  while($first_date <= $last_date)
						 {
						   if (!isset($total_base_sales[$first_date])) {
							$total_base_sales[$first_date] = 0;}
							$base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
							$total_base_sales[$first_date]    += $base_item_count;
							$base_item_sales +=$base_item_count;
                            $html .="<td class='font-weight-bold  text-right'>".number_format($base_item_count,2)."</td>";
							  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						 }
					$html .="<th class='font-weight-bold  text-right'>".number_format($base_item_sales,2)."</th></tr>";
								 
				  }
					$html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Sales</th>";
						
						$first_date     = date($fromdate);
						$total_item_alter_sales    = 0;
						$total_item_base_sales     = 0;
					    while($first_date <= $last_date) 
							{
							$item_total_alter_sales = isset($total_alter_sales[$first_date]) ? $total_alter_sales[$first_date] : 0;
							$item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
							$total_item_base_sales  += $item_total_base_sales;
							
							$html .="<th class='font-weight-bold  text-right'>".number_format($item_total_base_sales,2)."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".number_format($total_item_base_sales,2)."</th></tr>";
					
					 $html .="<tfoot></table>" ;		
		      $return['html'] = $html;
              echo json_encode($return);die;
} 
//END OF SELECT ALL ORDER TYPE TOTAL POP UP 
	
	
	
	
	public function export(Request $request){

		// dd($request);
        return Excel::download(new CompanyReturnByValueReportExport($request->fromdate1,$request->todate1,$request->order_type1,$request->customer1,$request->warehouse1), 'company_return_by_value_report.xlsx'); 
	} 


	public function get_all_customers($ordert_type) 
	{ 
		  
		$role=login_role_info();
   
		if($role->is_route_access==1)
		{
			$cust1 = CustomerModel::whereIn('customer_type',explode(',',$ordert_type))->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get();
		}else{
			$cust1 = CustomerModel::whereIn('customer_type',explode(',',$ordert_type))->where('status', '=', 'active')->get();
		}

		$cust2 = CustomerModel::whereIn('customer_type',explode(',',$ordert_type))->where('route_id', '=',null)->where('status', '=', 'active')->get();
		
		//storing id in data-value attribute 
			if(count($cust1)>0){ 
				foreach($cust1 as $cust){
				$all_distributor[] = $cust->id;
				}
				if(count($cust2)>0){
					foreach($cust2 as $cust){
						$all_distributor[] = $cust->id;
					}
				} 
				$distributorId=implode(",",$all_distributor);
			}else{ 
				$distributorId = 0;
			}
		//end 
		?>
		<option  value="">     </option>
		<?php if(count($cust1) > 1){ ?>
			<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option>
		<?php } 
		foreach($cust1 as $distributors)
		 {
			?>
			<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
			<?php		
		 } 
		 foreach($cust2 as $distributors)
		 {
			?>
			<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
			<?php		
		 } 
	}
}
