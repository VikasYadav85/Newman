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
use App\Exports\RouteTransactionSalesInvoiceReportExport;

class RouteTransactionSalesInvoiceReportController extends Controller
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
		
	
		return view('Report.route_transaction_sales_invoice_report' ,compact('regId','region') );  
	}
	
	   public function get_subregion_data($id)
	{
	    $data = explode(',',$id);
		
		$role=login_role_info();
     
		if($role->is_route_access==1)
		{	
			$sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->sub_region_id));
			
		}
		else {
  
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
	  public function get_warehouse_data($id)
	 { 
		 $data1 = explode(',',$id);
         $type=['0','1','2','4'];
		 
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
	

	 public function get_customer_data($id,$customeradd)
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
			  <option value="<?php echo $customer_name->id ?>" <?php if($customer_name->id ==in_array($customer_name->id,$cert)) { echo "selected"; } ?> ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	 
		   <?php  	   	
		  } 
	 }
		   
		  
	 public function get_route_transaction_sales_report(Request $request,$report_with,$region,$subregion,$route,$fromdate,$todate)
	 {
		   
		   $dataArray = json_decode($request->input('customer'), true);
		   
	   if($report_with==1)
		  { 
			  $final_data  = array();
			  $agent_name  = array(); 
			  $agent_id    = array(); 
			  $final_total = 0;
			   
			  $query=DB::table("tbl_route_invoice_header as h")
				  ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"),'currency.currency_notation',
				  'h.invoice_number','h.invoice_date','h.id as header_ids',
				  'customer1.customer_code as cust_code',
				  'customer1.customer_name','customer1.id','route.route_code',
				  'route.route_name','route.id','h.created_at') 
				  ->leftjoin('tbl_customer as customer1', 'h.customer_name','=','customer1.id')
				  ->leftjoin('tbl_currency_type as currency', 'h.currency_id','=','currency.id')
				  ->leftjoin('tbl_route as route', 'h.route_id','=','route.id')
				  ->where('h.is_counter','=','0')
				  ->where('h.reverse_flag','=','0')
				  ->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
				  ->groupBy('h.id');
  
				  if($region != ''){
					  $query->WhereIn('h.region_id' ,explode(",",$region ));
				  }
				  if($subregion != ''){
					  $query->WhereIn('h.subregion_id' ,explode(",",$subregion ));
				  }
				  
				  if($route != ''){
					  $query->WhereIn('h.route_id' ,explode(",",$route ));
				  }
				  
				  if($dataArray != []){
				   
					  $query->WhereIn('h.customer_name' ,$dataArray);
				  }
				  
				  
				 $get_sales_header_data =$query->get();
			  // dd($get_sales_header_data);
			  $count=count($get_sales_header_data);  	   
			  $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
				  <thead class='bg-secondary text-white'> 	
				  <tr style=' color: white; background-color: #00000f;'>
				  <th style='min-width: 150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
				  <th style='min-width: 220px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
				  <th style='min-width: 208px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
				  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
				  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th>
				  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Payment Status</th>
				  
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
				   
			  foreach($get_sales_header_data as $key=> $header ) 
			  {  
				 $payment_status1='';
   
				 $outstanding= DB::table('tbl_outstanding_details')
							  ->select('tbl_outstanding_details.amount_outsatnding')
							  ->where('tbl_outstanding_details.invoice_id',$header->header_ids)
							  ->get()->first();
				  
					 if($outstanding==null){
						   $payment_status1="Fully Paid";
					  }
					  elseif($outstanding->amount_outsatnding == $header->total_invoice_value){
						   $payment_status1="Pending";
					  }elseif($outstanding->amount_outsatnding < $header->total_invoice_value){
						   $payment_status1="Partial";
					  } 
					 
					  $model  =  $header->header_ids  >  0   ? "modal" : "";
					  $data_target  = $header->header_ids  > 0  ? "#myModal_sales" : "";
					  $class= $header->header_ids  > 0  ? " report_modal" : "";  
					  $final_total += $header->total_invoice_value;	
  
					  $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$header->header_ids." date-id=".$fromdate." dates-id=".$todate." invoice-no=".$header->header_ids.">
					  <td class='font-weight-bold  text-left'>".$header->invoice_number."</td>
					  <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($header->invoice_date))."</td>
					  <td class='font-weight-bold  text-left'>". $header->route_code.'-'.$header->route_name."</td>
					  <td class='font-weight-bold  text-left'>".$header->cust_code.'-'.$header->customer_name."</td>
					  <td class='font-weight-bold  text-right'>".number_format($header->total_invoice_value,2)."</td>
					  <td class='font-weight-bold  text-left'>".$payment_status1."</td>
					   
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
			$final_qtys = 0; 
		  
		  $query=DB::table("tbl_route_invoice_header as h")
		  ->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'currency.currency_notation',
		  'h.invoice_number','h.invoice_date','h.id as header_ids',
		  'customer1.customer_code as cust_code',
		  'customer1.customer_name','customer1.id','route.route_code',
		  'route.route_name','route.id','h.created_at','h.is_counter','item.material_code','item.material_name','d.unite_price','unit.unit_notation','d.quantity') 
		  ->leftjoin('tbl_route_invoice_details as d', 'h.id','=','d.header_id')
		  ->leftjoin('tbl_material_master as item', 'd.material_code','=','item.id')
		  ->leftjoin('tbl_unit_of_measurement as unit', 'd.uom_id','=','unit.id')
		  ->leftjoin('tbl_customer as customer1', 'h.customer_name','=','customer1.id')
		  ->leftjoin('tbl_currency_type as currency', 'h.currency_id','=','currency.id')
		  ->leftjoin('tbl_route as route', 'h.route_id','=','route.id')
		  ->where('h.is_counter','=','0')
		  ->where('h.reverse_flag','=','0')
		  ->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
		  ->groupBy('d.id');
  
		  
			  if($region != ''){
				  $query->WhereIn('h.region_id' ,explode(",",$region ));
			  }
			  if($subregion != ''){
				  $query->WhereIn('h.subregion_id' ,explode(",",$subregion ));
			  }
			  
			  if($route != ''){
				  $query->WhereIn('h.route_id' ,explode(",",$route ));
			  }
			  
			  if($dataArray != []){
				  $query->WhereIn('h.customer_name' ,$dataArray);
			  }
		  
		  
		 $get_sales_details_data =$query->get();
			   //dd($agent_id);
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			  <thead class='bg-secondary text-white'> 	
			  <tr style=' color: white; background-color: #00000f;'>
			  
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
			  <th style='min-width: 211px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			  <th style='min-width: 242px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Description</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
			  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
			  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
			  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Total Value</th> ";
			  $i=5;
			
			$count=count($get_sales_details_data);	 
		   // dd($count);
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
			  foreach($get_sales_details_data as $key => $details ) 
			   //dd($rtname);
			  {  
				  $final_qtys += $details->quantity; 
				  $final_total += $details->net_amount + $details->vat;
					  $html .= "<tr>
					  <td class='font-weight-bold  text-left'>".$details->invoice_number."</td>
					  <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($details->invoice_date))."</td>
					  <td class='font-weight-bold  text-left'>".$details->route_code.'-'.$details->route_name."</td>
					  <td class='font-weight-bold  text-left'>".$details->cust_code.'-'.$details->customer_name ."</td>
					  <td class='font-weight-bold  text-left'>".$details->material_code."</td>
					  <td class='font-weight-bold  text-left'>".$details->material_name."</td>
					  <td class='font-weight-bold  text-left'>".$details->unit_notation."</td>
					  <td class='font-weight-bold  text-right'>".number_format($details->unite_price,2)."</td>
					  <td class='font-weight-bold  text-right'>".$details->quantity."</td>
					  <td class='font-weight-bold  text-right'>".number_format($details->net_amount + $details->vat,2)."</td>
					  </tr>";  
			  }
			  
			  $html .="<tr>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='8'>Total</th>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_qtys,2)."</th>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
			  </tr> 
			  </tfoot> 
			  </tbody>
				  </table>";
				  }
			  $return['html'] = $html;
			  echo json_encode($return);die;  
			}		  
					 
	   }// function ending
		   
			public function get_sales_invioce_report_pop(Request $request)
			{ 
			  //dd($request);
			   
			  $final_data  = array();
			  $agent_name     = array(); 
			  $agent_id     = array(); 
			  $final_total = 0;
			  
		  $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code,
		  customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
		  d.quantity, d.net_amount as net_amount,d.vat as vat,h.created_at  
		  FROM `tbl_route_invoice_header` as h
		  left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
		  LEFT JOIN tbl_material_master as item on d.material_code=item.id
		  LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
		  LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
		   
		  LEFT JOIN tbl_route as route on h.route_id=route.id  
		  WHERE h.id in(".$request->invoice_no.")  ") ; 
	   // dd($get_sales_details_data);
		  $count=count($get_sales_details_data);   
				foreach($get_sales_details_data as $key=> $route)   
			{
				$inv_date=str_split($route->created_at,10);
				
				$final_data['in_no'][$key] = $route->invoice_number;
				$final_data['in_date'][$key] = $route->invoice_date; 
			   
				$final_data['m_code'][$key] = $route->material_code;
				$final_data['m_name'][$key] = $route->material_name;
				$final_data['unit'][$key] = $route->unit_notation;
				$final_data['unit_price'][$key] = $route->unite_price;
				$final_data['qty'][$key] = $route->quantity;
				$final_data['total_value'][$key] = $route->net_amount; 
				$final_data['vat'][$key] = $route->vat; 
				$final_total += $route->net_amount + $route->vat; 
				$final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
				$agent_id[]=$final_data;
			} 
			 
		   
				   // dd($final_data_pop);  
				$html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
	  
					  <thead class='text-white'>                        
					 <tr style='background-color: #00000f;'>
					 <th >Invoice No.</th>
					  
					 <th >Route Name</th> 
					 <th >Material Code</th>
					 <th >Material Description</th>
					 <th >Unit</th>
					 <th >Unit Price</th>
					 <th >Quantity</th>
					 <th >Total Value</th>
					 </tr>
					 </thead>
					 <tbody>";
					 $total_qty =0;
					 foreach($final_data['rr_name'] as $r_names => $rtname ) 
					 //dd($rtname);
					{  
							$html .= "<tr><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
							 <td class='font-weight-bold  text-left'>".$rtname."</td> 
							<td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
							<td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
							<td class='font-weight-bold  text-left'>".$final_data['unit'][$r_names]."</td>
							<td class='font-weight-bold  text-right'>".number_format($final_data['unit_price'][$r_names],2)."</td>
							<td class='font-weight-bold  text-right'>".$final_data['qty'][$r_names]."</td>
							<td class='font-weight-bold  text-right'>".number_format($final_data['total_value'][$r_names] + $final_data['vat'][$r_names],2)."</td>
							</tr>"; 
					 
					}
					 $html .= "
						 <tr>
						 <th ></th>
						 <th ></th>
						 <th ></th>
						 <th ></th>
						 <th ></th>
						 <th ></th>
							 <th class='text-center'>Total</th>
							 <th class='   text-right'>".number_format($final_total,2)."</th>
						  <tr>";
				$html .= " 
							  </tbody>
						  </table>";
				  $return['html'] = $html;
					 echo json_encode($return);die;
				   
			   } 
			   
  
		  public function rtsr_export(Request $request){   
		   //dd($request);
		  return Excel::download(new RouteTransactionSalesInvoiceReportExport($request->fromdate1,$request->todate1,$request->report_with1,$request->region1,$request->subregion1,$request->route1,$request->customer1), 'route_sales_invoice_report.xlsx'); 
   
	  }
	
}