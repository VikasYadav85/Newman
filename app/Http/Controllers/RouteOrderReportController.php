<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockOutReportExport;

class RouteOrderReportController extends Controller
{
    public function list() 
	{		
		$role=login_role_info();
	
       
		if($role->is_route_access==1)
		{	
			
	        $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->OrderByDesc('id')->get();
			
		}else{

			$region =RegionTypeModel::where('status', '=', 'active')->where('status', '=', 'active')->OrderByDesc('id')->get();
		}
	 	 
		 foreach($region as $key=> $reg){

            $all_region[$key] = $reg->id; 
		 
	   }
     
      $regId=implode(",",$all_region);
	
       
		return view('Report.stock_out_report_list' ,compact('regId','region') );  
	 }
	
	   public function get_subregion_datas($id)
	{
	    $data = explode(',',$id);
		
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
	  public function get_warehouse_datas($id)
	 { 
		 $data1 = explode(',',$id);
		 $type=['0','1','2','4'];
		// dd($data9);
		 $role=login_role_info();
     
		 if($role->is_route_access==1)
		 {	
			$warehouse = WarehouseModel::whereIn('warehouse_type',$type)->where('status', '=', 'active')
					->Where(function ($query) use($data1) {
						for ($i = 0; $i < count($data1); $i++){
							$query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
						}      
					})
					->WhereIn('id', explode(",",$role->warehouse_id))->get();
 
		 }else {
 
			 $warehouse = WarehouseModel::whereIn('warehouse_type',$type) 
					->Where(function ($query) use($data1) {
						for ($i = 0; $i < count($data1); $i++){
							$query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
						}      
					})
					->where('status', '=', 'active')->get();
		 } 
		      
			 if(count($warehouse)>0){
				foreach($warehouse as $cus){ 
					$all_warehouse[] = $cus->id;
				} 
				$warehouseId=$all_warehouse;
			}else{

				$warehouseId = 0; 
			} 
		 
		$route =DB::table('tbl_route')
		 ->whereIn('warehouse_id',$warehouseId)
		->where('status', '=', 'active')->OrderByDesc('id')->get()->all();
		//dd($route);
		if(count($route)>0){
				foreach($route as $cus){ 
					$all_route[] = $cus->id;
				} 
				$routeId=implode(",",$all_route);
			}else{

				$routeId = 0;
			} 
		?>
		 
		<?php if(count($route) > 0){ ?>
		<option  value="0" data-value="<?php echo $routeId ?>">Select All</option>
		<?php }

		  foreach($route as $route_name)
		  {
			?>
			  <option value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name  ?></option>	
		   <?php  	   	
		  }
		  }
		  
		  // for customer dropdown function 
		  public function get_customer_datas($id,$customeradd)
		  { 
			 
			  $data1 = explode(',',$id);
			 
			 $customer =DB::table('tbl_customer')
			  ->whereIn('route_id',$data1)
			 ->where('status', '=', 'active')->OrderByDesc('id')->get()->all();
			 $cert=explode(",",$customeradd);
			 
			 if(count($customer)>0){
					 foreach($customer as $cus){ 
						 $all_customer[] = $cus->id;
					 } 
					 $customerId=implode(",",$all_customer);
				 }else{
	 
					 $customerId = 0;
				 } 
			 ?>
			  <?php
			  
			   foreach($customer as $customer_name)
			   {
				 ?>
				   <option value="<?php echo $customer_name->id ?>"  <?php if($customer_name->id ==in_array($customer_name->id,$cert)) { echo "selected"; } ?> ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	 
				<?php  	   	
			   }
		  }
				
			   
	  public function get_route_transaction_sales_reports(Request $request,$report_with,$region,$subregion,$route,$fromdate,$todate)
		{ 	
		  
				if($report_with==1)
				  { 
					
					 $final_data  = array();
					 $agent_name  = array(); 
					 $agent_id    = array(); 
					 $final_total = 0;
		   
				$query = DB::table('tbl_route_order_header as h')
					 ->select('h.*','h.total_invoice_value as total_invoice_value','h.order_number','h.order_date','h.id as header_ids',
						 'h.total_invoice_value','customer.customer_code as cust_code','customer.customer_name','customer.id','route.route_code',
						 'route.route_name','route.id','h.created_at','delivery.load_status','delivery.status')
					 ->leftJoin('tbl_customer as customer', 'h.customer_id', '=', 'customer.id')
					 ->leftJoin('tbl_currency_type', 'h.currency_id', '=', 'tbl_currency_type.id')
					 ->leftJoin('tbl_route as route', 'h.route_id', '=', 'route.id')
					 ->leftJoin('tbl_route_delivery_header as delivery', 'h.order_number', '=', 'delivery.order_number')
					 ->where('h.status', 'approved');
					  
					 if ($fromdate && $todate)
					 {
					   $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
					 }
					if($region){
					   $query->whereIn('h.region_id',explode(",",$region));
					 }
					if($subregion){
					   $query->whereIn('h.subregion_id',explode(",",$subregion));
					  }
					if($route){
					   $query->whereIn('h.route_id',explode(",",$route));
					 }
				   if($request->customer){
					   $query->whereIn('h.customer_id',$request->customer);
					}
	 
				   $get_sales_header_data=$query->groupBy('h.id')->get();
				   
			   $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
				 <thead class='bg-secondary text-white'> 	
				 <tr style=' color: white; background-color: #00000f;'>
				 <th style='min-width: 150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Order No.</th>
				 <th style='min-width: 220px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Order Date</th>
				 <th style='min-width: 208px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
				 <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
				 <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Order Value</th>
				 <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Delivery Status</th>
				  
				 ";
				 $i=5;
			   
			   $count=count($get_sales_header_data);	 
			   
				 if($count<1)
				 {
				 $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
				 }
				 else 
				 {
				 $html .= "</thead>
				 <tbody>";
				 $total_base_sales  = array(); 
					  
				 foreach($get_sales_header_data as $key=> $route)  
				   {   
					 $rtname=$route->route_code.'-'.$route->route_name;
					 $final_total += $route->total_invoice_value;			  
				  
					 $model  =  $rtname  >  0   ? "modal" : "";
					 $data_target  = $rtname  > 0  ? "#myModal_sales" : "";
					 $class= $rtname  > 0  ? " report_modal" : "";  
	 
						 $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$rtname." date-id=".$fromdate." dates-id=".$todate." invoice-no=".$route->header_ids.">
						 <td class='font-weight-bold  text-left'>".$route->order_number."</td>
						 <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($route->order_date))."</td>
						 <td class='font-weight-bold  text-left'>".$rtname."</td>
						 <td class='font-weight-bold  text-left'>".$route->cust_code.'-'.$route->customer_name."</td>
						 <td class='font-weight-bold  text-right'>".number_format($route->total_invoice_value,2)."</td>
						 <td class='font-weight-bold  text-left'>".ucfirst($route->load_status)."</td>
						 
						 </tr>"; 
				 }  			
				 $html .="<tr>
				 <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='4'>Total</th>
				 <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th></tr> 
				 </tfoot> 
				 </tbody>
					 </table>";
					 }
				 $return['html'] = $html;
				 echo json_encode($return);die;      
				}
		  elseif($report_with==2)
		   {
			   
			   $final_data  = array();
			   $agent_name  = array(); 
			   $agent_id    = array(); 
			   $final_total = 0;
			  
			 $query = DB::table('tbl_route_order_header as h')
					 ->select('h.order_number','h.order_date','route.route_code','route.route_name','customer.customer_code as cust_code',
						 'customer.customer_name','customer.id','item.material_code','item.material_name','d.unite_price','unit.unit_notation',
						 'd.quantity','d.net_amount as net_amount','d.vat','h.created_at','d.base_qty','h.status','h.id as headers_id','d.header_id','d.material_id')
					 ->leftJoin('tbl_route_order_details as d', 'h.id', '=', 'd.header_id')
					 ->leftJoin('tbl_material_master as item', 'd.material_id', '=', 'item.id')
					 ->leftJoin('tbl_unit_of_measurement as unit', 'd.uom_id', '=', 'unit.id')
					 ->leftJoin('tbl_customer as customer', 'h.customer_id', '=', 'customer.id')
					 ->leftJoin('tbl_route as route', 'h.route_id', '=', 'route.id')
					 ->where('h.status', 'approved');
					  
					 if ($fromdate && $todate)
					 {
					   $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
					 }
					if($region){
					   $query->whereIn('h.region_id',explode(",",$region));
					 }
					if($subregion){
					   $query->whereIn('h.subregion_id',explode(",",$subregion));
					  }
					if($route){
					   $query->whereIn('h.route_id',explode(",",$route));
					 }
				   if($request->customer){
					   $query->whereIn('h.customer_id',$request->customer);
					}
	 
				   $get_stock_out_data=$query->groupBy('d.id')->orderBy('d.id', 'ASC')->get();
					 $count=count($get_stock_out_data); 
					 $total_varience = 0; 
					 $percentege =0; 
					 $i=0;
					 $get_details_delivery=array();
					 $get_details_hist = array();
			  foreach($get_stock_out_data as $key=> $route_data)   
				   { 
					  
					$inv_date=str_split($route_data->created_at,10); 
					$final_data['in_no'][$key] = $route_data->order_number;
					$final_data['headers_id'][$key] = $route_data->headers_id; 
					$final_data['m_code'][$key] = $route_data->material_code;
					$final_data['m_name'][$key] = $route_data->material_name;
					 $final_data['qty'][$key] = $route_data->base_qty; 
					$final_data['rr_name'][$key] = $route_data->route_code.'-'.$route_data->route_name;   
				   
			 
				  $get_header_delivery = DB::table('tbl_route_delivery_header') 
				  ->select('tbl_route_delivery_header.id','tbl_route_delivery_details.id as d_ids','tbl_route_delivery_details.base_qty','tbl_route_delivery_details.material_id','tbl_route_delivery_header.route_order_id')
				  ->leftJoin('tbl_route_delivery_details', 'tbl_route_delivery_header.id', '=', 'tbl_route_delivery_details.header_id')
				  ->where('tbl_route_delivery_header.route_order_id', '=', $route_data->headers_id)	
				  ->first();
					  
				  if (DB::table('tbl_route_delivery_header') 
				   ->select('tbl_route_delivery_header.*')
				   ->where('tbl_route_delivery_header.route_order_id', '=', $route_data->headers_id)->exists()) {  
				  
					$get_details_delivery = DB::table('tbl_route_delivery_details') 
				 ->select('tbl_route_delivery_details.base_qty','tbl_route_delivery_details.material_id' )
				 ->leftJoin('tbl_route_delivery_header', 'tbl_route_delivery_details.header_id', '=', 'tbl_route_delivery_header.id')
				 ->where('tbl_route_delivery_header.route_order_id', '=', $route_data->headers_id)
				  ->orderby('tbl_route_delivery_details.id','asc')
				 ->get();  
			  
				 $get_details_hist  = DB::table('tbl_order_details_histories') 		 
				 ->select('tbl_order_details_histories.base_qty','tbl_order_details_histories.material_id')
				 ->leftJoin('tbl_route_order_header', 'tbl_order_details_histories.header_id', '=', 'tbl_route_order_header.id')
				 ->where('tbl_order_details_histories.count','=', 1)			
				 ->where('tbl_route_order_header.id', '=',  $route_data->headers_id)	
				 ->where('tbl_route_order_header.status' , '=',  'approved')	
				   ->orderby('tbl_order_details_histories.id','asc')
				 ->get(); 
						 
						 $hist_details = array($get_details_hist); 
						 $delivery_details = array($get_details_delivery);
						 $hist_count = count($hist_details);
						 
						 $delivery_count = count($delivery_details);
						 for($x = 0; $x < $hist_count; $x++) {
						  
								 if($hist_details[$x][$x]->material_id == $delivery_details[$x][$x]->material_id){
	 
									 if($delivery_details[$x][$x]->base_qty >= $hist_details[$x][$x]->base_qty){
									 $total_varience = $delivery_details[$x][$x]->base_qty - $hist_details[$x][$x]->base_qty;
									  
									 $final_data['delivery_qty'][$key] = (isset($delivery_details[$x][$x]->base_qty) ? $delivery_details[$x][$x]->base_qty : '0'); 
									  
									 $percentege = abs($total_varience) / 100  ;
									 $final_data['total_varience'][$key] = abs($total_varience); 
									 $final_data['percentege'][$key] = $percentege;  
									   
									 } else{
										 $get_details_hist  = DB::table('tbl_order_details_histories') 		 
										 ->select('tbl_order_details_histories.base_qty','tbl_order_details_histories.material_id')
										 ->leftJoin('tbl_route_order_header', 'tbl_order_details_histories.header_id', '=', 'tbl_route_order_header.id')   
										 ->where('tbl_order_details_histories.count','=', 1)			
										 ->where('tbl_route_order_header.id', '=',  $route_data->headers_id)	
										 ->where('tbl_route_order_header.status' , '=',  'approved')	
										   ->orderby('tbl_order_details_histories.id','asc')
										 ->get(); 
												 
												 $hist_details = array($get_details_hist); 
												 $hist_count = count($hist_details);
										 $final_data['delivery_qty'][$key]=(isset($delivery_details[$x][$x]->base_qty) ? $delivery_details[$x][$x]->base_qty : '0'); 
		  
										 $total_varience =0;
										 $percentege = abs($total_varience) / 100  ;
										 $final_data['total_varience'][$key] = $total_varience; 
										 $final_data['percentege'][$key] = $percentege;   
									 }
								  
							 }  else{
								 $get_details_hist  = DB::table('tbl_order_details_histories') 		 
								 ->select('tbl_order_details_histories.base_qty','tbl_order_details_histories.material_id')
								 ->leftJoin('tbl_route_order_header', 'tbl_order_details_histories.header_id', '=', 'tbl_route_order_header.id')
								 ->where('tbl_order_details_histories.count','=', 1)			
								 ->where('tbl_route_order_header.id', '=',  $route_data->headers_id)	
								 ->where('tbl_route_order_header.status' , '=',  'approved')	
								   ->orderby('tbl_order_details_histories.id','asc')
								 ->get(); 
										 
										 $hist_details = array($get_details_hist); 
										 $hist_count = count($hist_details);
								 $final_data['delivery_qty'][$key] = "0"; 
		  
								 $total_varience =0;
								 $percentege = abs($total_varience) / 100  ;
								 $final_data['total_varience'][$key] = $total_varience; 
								 $final_data['percentege'][$key] = $percentege; 
								  
							 }
						  
						 }
	   
				  }  
				  else
				  {
					 $get_details_hist  = DB::table('tbl_order_details_histories') 		 
					 ->select('tbl_order_details_histories.base_qty','tbl_order_details_histories.material_id')
					 ->leftJoin('tbl_route_order_header', 'tbl_order_details_histories.header_id', '=', 'tbl_route_order_header.id')
					 ->where('tbl_order_details_histories.count','=', 1)			
					 ->where('tbl_route_order_header.id', '=',  $route_data->headers_id)	
					 ->where('tbl_route_order_header.status' , '=',  'approved')	
					   ->orderby('tbl_order_details_histories.id','asc')
					 ->get(); 
							 
							 $hist_details = array($get_details_hist); 
							 $hist_count = count($hist_details);
				   
				   foreach($get_details_hist as $key=> $mat_ids)   
					 {
						  
						  $final_data['delivery_qty'][$key] = "0";	
						  $total_varience =0;
						  $percentege = abs($total_varience) / 100  ;
						  $final_data['total_varience'][$key] = $total_varience; 
						  $final_data['percentege'][$key] = $percentege;  		
					 }
				} 
			  
			 $query = DB::table('tbl_route_order_header as h')
						 ->select('h.order_number','h.order_date','route.route_code','route.route_name','customer.customer_code as cust_code',
							 'customer.customer_name','customer.id','item.material_code','item.material_name','d.unite_price','unit.unit_notation',
							 'd.quantity','d.net_amount as net_amount','d.vat','h.created_at','d.base_qty','h.status','h.id as headers_id')
						 ->leftJoin('tbl_order_details_histories as d', 'h.id', '=', 'd.header_id')
						 ->leftJoin('tbl_material_master as item', 'd.material_id', '=', 'item.id')
						 ->leftJoin('tbl_unit_of_measurement as unit', 'd.uom_id', '=', 'unit.id')
						 ->leftJoin('tbl_customer as customer', 'h.customer_id', '=', 'customer.id')
						 ->leftJoin('tbl_route as route', 'h.route_id', '=', 'route.id')
						 ->where('h.status', 'approved')
						 ->where('d.count', '1');
						  
						 if ($fromdate && $todate)
						 {
						   $query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
						 }
						if($region){
						   $query->whereIn('h.region_id',explode(",",$region));
						 }
						if($subregion){
						   $query->whereIn('h.subregion_id',explode(",",$subregion));
						  }
						if($route){
						   $query->whereIn('h.route_id',explode(",",$route));
						 }
					   if($request->customer){
						   $query->whereIn('h.customer_id',$request->customer);
						}
		 
					   $get_details_hist=$query->groupBy('d.id')->orderBy('d.id', 'ASC')->get();
				   
						foreach($get_details_hist as $key=> $routes)   
						{ 
						
						  $final_data['initial_qty'][$key] = (isset($routes->base_qty) ? $routes->base_qty : '0');
						}
			  }  
			  
			   $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
				 <thead class='bg-secondary text-white'> 	
				 <tr style=' color: white; background-color: #00000f;'>			
				 <th style='min-width: 130px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Order No.</th>
				 <th style='min-width: 130px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
				 <th style='min-width: 130px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
				 <th style='min-width: 242px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Discription</th>
				 <th style='min-width: 80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
				 <th style='min-width: 100px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Initial Qty</th>
				 <th style='min-width: 130px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Approved Qty</th>
				 <th style='min-width: 120px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Delivery Qty</th>
				 <th style='min-width: 100px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Stock Out</th> 
				 <th style='min-width: 100px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Percentage</th> 
				 ";
				  $i=5;
			   
			   $count=count($get_stock_out_data);	 
			   
				 if($count<1)
				 {
				 $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
				 }
				 else 
				 {
				 $html .= "</thead>
				 <tbody>";
				 $total_base_sales  = array(); 
					  
				  foreach($final_data['rr_name'] as $r_names => $rtname ) 			 
					 {  
						  
						 $test = isset($final_data['delivery_qty'][$r_names]) ? $final_data['delivery_qty'][$r_names] : 0;
						 $test1 = isset($final_data['total_varience'][$r_names]) ? $final_data['total_varience'][$r_names] : 0;
						 $test2 = isset($final_data['percentege'][$r_names]) ? $final_data['percentege'][$r_names] : 0;
						 $test3 = isset($final_data['initial_qty'][$r_names]) ? $final_data['initial_qty'][$r_names] : 0;
						  
						  
						$html .= "<tr><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
						<td class='font-weight-bold  text-left'>".$rtname."</td> 
						<td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
						<td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
						<td class='font-weight-bold  text-left'>PCS</td>
						<td class='font-weight-bold  text-right'>".number_format($test3)."</td>
						<td class='font-weight-bold  text-right'>".number_format($final_data['qty'][$r_names])."</td>
						<td class='font-weight-bold  text-right'>".number_format($test)."</td>
						<td class='font-weight-bold  text-right'>".number_format($test1)."</td>
						<td class='font-weight-bold  text-right'>".($test2)."</td>
						</tr>";  
					 }		
					  
				 $html .=" 
				 </tfoot> 
				 </tbody>
					 </table>";
					 }
				 $return['html'] = $html;
				 echo json_encode($return);die;  		
			 }
			 
		  }// function ending
			  
			   public function get_order_report_pop(Request $request)
			   { 
				  //dd($request);
				  
				 $final_data  = array();
				 $agent_name     = array(); 
				 $agent_id     = array(); 
				 $final_total = 0;
				 
			 $get_sales_details_data = DB::select("SELECT h.order_number,h.order_date,route.route_code,route.route_name,customer.customer_code as cust_code,
			 customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
			 d.quantity, d.net_amount as net_amount,d.vat as vat,h.created_at,d.base_qty  
			 FROM `tbl_route_order_header` as h
			 left JOIN tbl_route_order_details as d on h.id=d.header_id 
			 LEFT JOIN tbl_material_master as item on d.material_id=item.id
			 LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
			 LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
			  
			 LEFT JOIN tbl_route as route on h.route_id=route.id  
			 WHERE h.id in(".$request->invoice_no.")  ") ; 
		  // dd($get_sales_details_data);
	 
			 $count=count($get_sales_details_data); 
			 $total_varience = 0; 
			 $percentege =0; 
			 $i=0;
		   foreach($get_sales_details_data as $key=> $route)   
			   { 
				   $inv_date=str_split($route->created_at,10); 
				   $final_data['in_no'][$key] = $route->order_number;
				 //  $final_data['in_date'][$key] = $route->order_date;  
				   $final_data['m_code'][$key] = $route->material_code;
				   $final_data['m_name'][$key] = $route->material_name;
				 //  $final_data['unit'][$key] = $route->unit_notation;
				 //  $final_data['unit_price'][$key] = $route->unite_price;
				   $final_data['qty'][$key] = $route->base_qty; 
				 //  $final_data['total_value'][$key] = $route->net_amount; 
				 //  $final_data['vat'][$key] = $route->vat; 
				 //  $final_total += $route->net_amount + $route->vat; 
				   $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
				 //  $agent_id[]=$final_data;
			   } 
			  
			   $get_header_delivery = DB::table('tbl_route_delivery_header') 
			   ->select('tbl_route_delivery_header.*')
				->where('tbl_route_delivery_header.order_number', '=', $route->order_number)	
			   ->get()->first();
			  if(isset($get_header_delivery->id) ?  $get_header_delivery->id : ''){
				 //if( $get_header_delivery->id >0){
			   $get_details_delivery = DB::table('tbl_route_delivery_details') 
			   ->select('tbl_route_delivery_details.*')
			  // ->where('tbl_route_delivery_header.count','=', 1)			
			   ->where('tbl_route_delivery_details.header_id', '=', $get_header_delivery->id)	
			   ->get();
				  //dd($get_details_delivery[0]->base_qty,$get_details_hist[0]->base_qty );
				  
				  /*  foreach($get_details_hist as $key=> $mat_ids)   
				   { */ 
					  foreach($get_details_delivery as $key=> $del_mat_ids)   
					  {	
						 $get_details_hist = DB::table('tbl_order_details_histories') 		 
						 ->select('tbl_order_details_histories.*')
						 ->where('tbl_order_details_histories.count','=', 1)			
						 ->where('tbl_order_details_histories.header_id', '=', $request->invoice_no)	
						 ->get()->all();
						 $final_data['initial_qty'][$i] = (isset($get_details_hist[$i]->base_qty) ? $get_details_hist[$i]->base_qty : '0');			
						  $final_data['delivery_qty'][$key] = (isset($del_mat_ids->base_qty) ? $del_mat_ids->base_qty : '0');
						 
						  if($del_mat_ids->base_qty >= $get_details_hist[$i]->base_qty){
							 $total_varience = $get_details_hist[$i]->base_qty - $del_mat_ids->base_qty ;
						 }
						 $i++;
						 $percentege = abs($total_varience) / 100  ;
						  $final_data['total_varience'][$key] = abs($total_varience); 
						  $final_data['percentege'][$key] = $percentege;  
					  /* } */					 
				 }
			 }     else{
				 $get_details_hist = DB::table('tbl_order_details_histories') 		 
						 ->select('tbl_order_details_histories.*')
						 ->where('tbl_order_details_histories.count','=', 1)			
						 ->where('tbl_order_details_histories.header_id', '=', $request->invoice_no)	
						 ->get()->all();
				   foreach($get_details_hist as $key=> $mat_ids)   
				 {
					 $final_data['initial_qty'][$key] = (isset($mat_ids->base_qty) ? $mat_ids->base_qty : '0'); 
					 $final_data['delivery_qty'][$key] = 0;	
					 $percentege = abs($total_varience) / 100  ;
						  $final_data['total_varience'][$key] = $total_varience; 
						  $final_data['percentege'][$key] = $percentege;  		
				 }
			 }     
			 //} 
					
				   $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		 
						 <thead class='text-white'>                        
						 <tr style='background-color: #00000f;'>
						 <th >Order No.</th> 
						 <th >Route Name</th> 
						 <th >Material Code</th>
						 <th >Material Discription</th>
						 <th >Unit</th> 
						 <th >Initial Qty</th> 
						 <th >Approved Qty</th>
					   
						 <th >Deliverd Qty</th>
						 <th >Stock Out Qty</th> 
						 <th >%</th>  
						</tr>
						</thead>
						<tbody>";
						$total_qty =0;
						foreach($final_data['rr_name'] as $r_names => $rtname ) 
						
					   {  
								  $initial_qty= $final_data['initial_qty'][$r_names] ?? 0;
								  $delivery_qty= $final_data['delivery_qty'][$r_names] ?? 0;
								  $qty= $final_data['qty'][$r_names] ?? 0;
								  $total_varience= $final_data['total_varience'][$r_names] ?? 0;
								  $percentege= $final_data['percentege'][$r_names] ?? 0;
	 
							   $html .= "<tr><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
								<td class='font-weight-bold  text-left'>".$rtname."</td> 
							   <td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
							   <td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
							   <td class='font-weight-bold  text-left'>PCS</td>
							   <td class='font-weight-bold  text-right'>".number_format($initial_qty)."</td>
							   <td class='font-weight-bold  text-right'>".number_format($qty)."</td>
							 
							   <td class='font-weight-bold  text-right'>".number_format($delivery_qty)."</td>
							   <td class='font-weight-bold  text-right'>".number_format($total_varience)."</td>
							   <td class='font-weight-bold  text-right'>".($percentege)."</td>
	 
							   </tr>";  
					   }
						$html .= "
						 ";
					   $html .= " 
								 </tbody>
							 </table>";
					 $return['html'] = $html;
						echo json_encode($return);die; 
				  } 
				  
	 
			 public function route_order_report_excel_export(Request $request){   
			  //dd($request);
			 return Excel::download(new StockOutReportExport($request->fromdate1,$request->todate1,$request->report_with1,$request->region1,$request->subregion1,$request->route1,$request->customer1), 'stock_out_report.xlsx'); 
	  
		 }
		 
	 }