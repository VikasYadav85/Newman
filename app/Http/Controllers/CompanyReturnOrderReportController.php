<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\WarehouseModel;
use App\Models\ReasonTypeModel;
use App\Models\CustomerTypeModel;
use App\Models\CustomerModel;
use App\Models\RouteModel;
use App\Exports\CompanyReturnOrderReportExport;

class CompanyReturnOrderReportController extends Controller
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


		return view('Report.company_return_order_report_list',compact('distribution_type','warehouse'));  
	 }
	 
	public function get_customer($order_type,$distributor_id)
	{ 
		if($distributor_id != 0)
		{ 
		$distributor = explode(',',$distributor_id); 
		$routes =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('distibutor_id',$distributor); 
		$route_id=array();
		foreach($routes as $route)
		{ 
	      $route_id[]=$route->id;
		}
		// dd($route_id);
		$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',3)->whereIn('route_id',$route_id)->where('status', '=', 'active');  
		}
		else
		{ 
		$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',$order_type)->where('route_id', '=',null)->where('status', '=', 'active'); 
		}
 
	   //storing id in data-value attribute 
	   if(count($customer)>0){
		foreach($customer as $cust)
		{ 
			$all_customer[] = $cust->id;
		}
		$customerId=implode(",",$all_customer);
		}
		else
		{ 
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
		//return response()->json($get_data); 
	}
 
	public function get_warehouse($id)
	{
		$i = explode(",",$id);

	   $datas =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('distributor',$i)->where('warehouse_type', '=', 1);
	   

		//storing id in data-value attribute 
		if(count($datas)>0){
			foreach($datas as $ware){
				
				$all_warehouse[] = $ware->id;
			}
			$warehouseId=implode(",",$all_warehouse);
			}else{
	
				$warehouseId = 0;
			}
		//end
 
	   ?>
	   <option  value="">     </option>
	   <?php if(count($datas) > 1){ ?>
			<option  value="0" data-value="<?php echo $warehouseId ?>">Select All</option>
		<?php } 
	
	   foreach($datas as $data)
		 {
		   ?>
		   <option value="<?php echo $data->id ?>"  ><?php echo $data->warehouse_code.' - '.$data->warehouse_name ?></option>	
		   <?php		
		 }
			   
		//return response()->json($get_data);
	   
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
	  // $distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active'); 
		//storing id in data-value attribute 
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
			    $cust1 = CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id));
			}else{
				$cust1 = CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active');
			}

			$cust2 = CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',3)->where('route_id', '=',null)->where('status', '=', 'active');
		 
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

public function get_report($order_type,$customer,$warehouse,$report_type,$fromdate,$todate)
	{ 

		$final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array(); 
		$order_number = array();
		$date = array();
		$customers = array();
		//$customer_t = array();
		$total = array();
		$status = array();
		$id = array();
		
		if($report_type == 1)
		{

			if($order_type == 3){ 
			
			$get_data1 = DB::select("SELECT header.id, header.status,header.created_at,header.return_order_number,header.delevary_date, header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,

			tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			// dd($get_data1);
			 
		  	foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
			  $order_number[$warehous->id] = $warehous->return_order_number;
			  $date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
			 // $customer_t[$warehous->id] = $warehous->customer_type;
			  $customers[$warehous->id] = $warehous->customer_code .' - '. $warehous->customer_name;
			  $total[$warehous->id] =  number_format($warehous->total_order_value,2);
			  $status[$warehous->id] = $warehous->status;
			$id[$warehous->id] = $warehous->id;
			  $agent_id[]=$warehous->id;
			} 
			}
			
			else if($order_type == 1){ 
				if($warehouse == 's'){
			$get_data1 = DB::select("SELECT header.id, header.is_deliver,header.created_at,header.purchase_return_code,header.delevary_date, header.total_order_value,tbl_customer.customer_name, tbl_customer.customer_code,tbl_warehouse.warehouse_name, tbl_warehouse.warehouse_code,
			tbl_currency_type.currency_notation FROM `tbl_purchase_return_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
			 LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			  //dd($get_data1); 
				}else{
					
					$get_data1 = DB::select("SELECT header.id, header.is_deliver,header.created_at,header.purchase_return_code,header.delevary_date, header.total_order_value,tbl_customer.customer_name, tbl_customer.customer_code,tbl_warehouse.warehouse_name, tbl_warehouse.warehouse_code,
			tbl_currency_type.currency_notation FROM `tbl_purchase_return_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
			 LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.") AND header.warehouse_id in (".$warehouse.")");
				}

		  	foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
			  $order_number[$warehous->id] = $warehous->purchase_return_code;
			  $date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
			 // $customer_t[$warehous->id] = $warehous->customer_type;
			  $customers[$warehous->id] = $warehous->customer_code .' - '. $warehous->customer_name;
			  $total[$warehous->id] =  number_format($warehous->total_order_value,2);
			  $status[$warehous->id] = $warehous->is_deliver;
				$id[$warehous->id] = $warehous->id;
			  $agent_id[]=$warehous->id;
			} 
			} 
			else { 
			
			$get_data1 = DB::select("SELECT header.id, header.status,header.created_at,header.return_order_number as order_number,header.delevary_date, header.total_order_value as total,
			 tbl_customer.customer_name, tbl_customer.customer_code,

			tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")
			
			 UNION
			 
			 SELECT header.id, header.is_deliver as status,header.created_at,header.purchase_return_code as order_number,header.delevary_date, header.total_order_value as total,tbl_customer.customer_name, tbl_customer.customer_code,
			tbl_currency_type.currency_notation FROM `tbl_purchase_return_header` as header 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")"); 
			
			     // dd($get_data1); 
			 
			$i = 1;
				foreach($get_data1 as $key=> $warehous)
				{
					$id[$i] = $warehous->id;
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$i] = $warehous->order_number;
				$date[$i] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				$customers[$i] = $warehous->customer_code .' - '. ucfirst($warehous->customer_name);
				$total[$i] =  $warehous->total;
				$status[$i] = $warehous->status;
				

				$agent_id[]=$i;
				$i++;
				} 
			} 
			
			 
			$html = "
			<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style=' color: white; background-color: #00000f;'>
			<th style='width:15%;' class='text-justify tfont-weight-bold  text-left'>Order No</th>
			<th style='width:15%;' class='text-justify tfont-weight-bold  text-left'>Order Date</th>
			<th style='width:35%;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
			<th style='width:15%;' class='text-justify tfont-weight-bold  text-right'>Return Value</th>
			<th style='width:20%;' class='text-justify tfont-weight-bold  text-left'>Order Status</th>";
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
				  //dd($agent_id);
			foreach($agent_id as $agent)
			{

			$flag=0;
			$tablename = substr($order_number[$agent],0,1);
			$flag  = $tablename=='R'  ? '1' : '2';

			$model  = $id[$agent] > 0  ? "modal" : "";
			$data_target  = $id[$agent] > 0  ? "#myModal_sales" : "";
			$class= $id[$agent] > 0  ? "report_modal" : "";
 
			$html .= "<tr class='font-weight-bold  text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$id[$agent].','.$flag.">
			<td class='font-weight-bold  text-left'>".$order_number[$agent]."</td>
			<td class='font-weight-bold  text-left'>".$date[$agent]."</td>
			<td class='font-weight-bold  text-left'>".$customers[$agent]."</td>
			<td class='font-weight-bold  text-right'>".$total[$agent]."</td>
			<td class='font-weight-bold  text-left'>".($status[$agent] == 3 ? 'Completed' : ($status[$agent] == 1 ? 'Approved':'Pending'))."</td>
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
		else if($report_type == 2)
		{
			 
			$material_c = array();
			$material_d = array();
			$unit = array();
			$unit_price = array();
			$currency_n = array();
			$reason_good = array();
			$reason_g = array(); 
			$quantity = array();
			$total = array();
			$final_total = 0;
			$status = array();			
			//$id = array();
			if($order_type == 3){ 

			$get_data1 = DB::select("SELECT detail.id, header.return_order_number,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date,  header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header
			LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_customer_type on header.distribution_type_id = tbl_customer_type.id
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			 // dd($get_data1);
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->return_order_number;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
			//	$customer_t[$key] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = $warehous->quantity;
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$warehous->id] = $warehous->is_deliver;
				$agent_id[]= $key;
			} 
			} 
			 
			else if($order_type == 1)
		{
			 if($warehouse == 's'){
				$get_data1 = DB::select("SELECT detail.id, header.purchase_return_code,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date,header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 
			tbl_currency_type.currency_notation	FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			 
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->purchase_return_code;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = $warehous->quantity;
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]= $key;
			} 
			  
			  }
			  else{
				  $get_data1 = DB::select("SELECT detail.id, header.purchase_return_code,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date,header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 
			tbl_currency_type.currency_notation	FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.") AND header.warehouse_id in (".$warehouse.")");
			 
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->purchase_return_code;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				//$customer_t[$warehous->id] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = $warehous->quantity;
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]= $key;
			    } 
			   }
			  
			  }
			   
			  else 
		      {
			 
			$get_data1 = DB::select("SELECT detail.id, header.return_order_number as order_number,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price as unit_price,detail.return_type_id as reason_good, detail.quantity, detail.total, header.delevary_date, header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header
			LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_customer_type on header.distribution_type_id = tbl_customer_type.id
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.") 
			
			UNION
				
			SELECT detail.id, header.purchase_return_code as order_number,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price as unit_price,detail.return_type_id as reason_good, detail.quantity, detail.total, header.delevary_date,header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 
			tbl_currency_type.currency_notation	FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			 
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->order_number;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->reason_good;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unit_price,2);
				$quantity[$key] = number_format($warehous->quantity);
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]=$key;
			} 
			  
			  }
			  
			$html = "
			<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='color: white; background-color: #00000f;'>
			<th style='min-width:140px;' class='text-justify tfont-weight-bold  text-left'>Return No</th>
			<th style='min-width:190px;' class='text-justify tfont-weight-bold  text-left'>Return Date</th>
			 
			<th style='min-width:350px;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>

			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='min-width:300px;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='min-width:120px;' class='text-justify tfont-weight-bold  text-left'>UOM</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
			<th style='min-width:130px;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
			 
			<th style='min-width:170px;' class='text-justify tfont-weight-bold  text-right'>Total Value</th>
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

					<td class='font-weight-bold  text-left'>".$order_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$date[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$customers[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$unit[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$unit_price[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$quantity[$agent]."</td>
					  <td class='font-weight-bold  text-right'>".$total[$agent]."</td>
			      
                  </tr>";
  
			}
		  
			}
			$html .="<tr> 
		  
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='8'>Total Amount</th>
			
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' >".number_format($final_total,2). "</th>
 
			</tr> 
			</tfoot> 
			</tbody>
			</table>";
			$return['html'] = $html;
			echo json_encode($return);die;  
  
		} 
		} 
		
		public function modal_popup($fromdate, $todate, $tabl_id)
   	{
		   	$tab_id = explode(",", $tabl_id);
			 // dd($tab_id[0]); 

			$final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array(); 
		$order_number = array();
		$date = array();
		$customers = array();
		//$customer_t = array();
		$total = array();
		 $status = array();
			$id = array();

			$material_c = array();
			$material_d = array();
			$unit = array();
			$unit_price = array();
			$currency_n = array();
			$reason_good = array();
			$reason_g = array(); 
			$quantity = array();
			$total = array();
			$final_total = 0;  
			
            if($tab_id[1] == '1')
			{
			$get_data1 = DB::select("SELECT detail.id, header.return_order_number,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date,  header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			tbl_currency_type.currency_notation	FROM `tbl_return_order_header` as header
			LEFT JOIN tbl_return_order_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			LEFT JOIN tbl_customer_type on header.distribution_type_id = tbl_customer_type.id
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			    
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.id = '".$tab_id[0]."' ");
			  // dd($get_data1);
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->return_order_number;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
			//	$customer_t[$key] = $warehous->customer_type;
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				//$total[$key] = number_format($warehous->total_order_value,2);

				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = number_format($warehous->quantity);
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]= $key;
			} 
			 
			}
			else
			{
			
			$get_data1 = DB::select("SELECT detail.id, header.purchase_return_code,header.created_at, material.material_code, material.material_name,reason.reasion_type,
			uom.unit_notation ,detail.unite_price,detail.return_type_id, detail.quantity, detail.total, header.delevary_date,header.total_order_value,
			header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,
			 
			tbl_currency_type.currency_notation	FROM `tbl_purchase_return_header` as header
			LEFT JOIN tbl_purchase_return_detail as detail on header.id = detail.header_id 
			LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			 
			LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id
			LEFT JOIN tbl_unit_of_measurement as uom on detail.uom_id = uom.id
			  
			LEFT JOIN tbl_reason_type as reason on detail.resion_id = reason.id
			WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.id = '".$tab_id[0]."' ");
			
			foreach($get_data1 as $key=> $warehous)
			{
				$inv_date=str_split($warehous->created_at,10);
				$order_number[$key] = $warehous->purchase_return_code;
				$date[$key] = date("d M Y g:i A",strtotime($warehous->delevary_date.' '.$inv_date[1])); 
				$customers[$key] = $warehous->customer_code .' - '. $warehous->customer_name;
				$material_c[$key] = $warehous->material_code;
				$material_d[$key] = $warehous->material_name;
				$unit[$key] = $warehous->unit_notation;
				$currency_n[$key] = $warehous->currency_notation;
				$reason_good[$key] = $warehous->return_type_id;
				$reason_g[$key] = $warehous->reasion_type;
				$unit_price[$key] = number_format($warehous->unite_price,2);
				$quantity[$key] = number_format($warehous->quantity);
				$total[$key] =  number_format($warehous->total,2);
				$final_total += $warehous->total; 
				$order_id[]=$warehous->id;
				$status[$key] = $warehous->is_deliver;
				$agent_id[]= $key;
			} 

			}
  
			$html = "
			<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style=' color: white; background-color: #00000f;'>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Return No</th>
			<th style='min-width:190px;' class='text-justify tfont-weight-bold  text-left'>Return Date</th> 
			<th style='min-width:350px;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th> 
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='min-width:300px;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='min-width:120px;' class='text-justify tfont-weight-bold  text-left'>UOM</th>
			<th style='min-width:150px;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
			<th style='min-width:120px;' class='text-justify tfont-weight-bold  text-right'>Quantity</th> 
			<th style='min-width:170px;' class='text-justify tfont-weight-bold  text-right'>Total Value</th>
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
					<td class='font-weight-bold  text-left'>".$order_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$date[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$customers[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_c[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$material_d[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$unit[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$unit_price[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$quantity[$agent]."</td> 
			        <td class='font-weight-bold  text-right'>".$total[$agent]."</td> 
                    </tr>"; 
			     } 
			 }
			
			$html .="<tr>  
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='8'>Total Amount</th> 
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' >".number_format($final_total,2). "</th>
 
			</tr> 
			</tfoot> 
			</tbody>
			</table>";
			$return['html'] = $html;
			echo json_encode($return);die;   
 
      }
 
	public function company_return_report_export(Request $request){ 
        return Excel::download(new CompanyReturnOrderReportExport($request->fromdate1,$request->todate1,$request->order_type1,$request->customer1,$request->warehouse1,$request->report_type1), 'company_return_report.xlsx');
 
	   } 
  }
