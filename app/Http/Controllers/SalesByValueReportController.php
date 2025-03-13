<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\CustomerModel;
use App\Models\SalesmanModel;
use App\Models\CustomerTypeModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteSalesByValueReportExport;

use PDF;

class SalesByValueReportController extends Controller
{
    //

    public function list()
	 {	
	    $role=login_role_info();
      
		if($role->is_route_access==1)
		{
      $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->orderByDesc('id')->get();
		}
		else{
			$region =RegionTypeModel::where('status', '=', 'active')->orderByDesc('id')->get();
		}
		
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
          
		return view('Report.sales_by_values_report_list',compact('region','distribution_type','warehouse'));  
	 }

      public function  get_region($id)
	   {
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
          $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->orderByDesc('id')->get();
		}
		else{
			$region =RegionTypeModel::where('status', '=', 'active')->orderByDesc('id')->get();
		}
		// dd($region);
         if(count($region)>0){
			foreach($region as $subreg){
				
				$all_region[] = $subreg->id;
			}
			$subregId=implode(",",$all_region);
		}else{

			$subregId = 0;
		}

		 ?>
		<!-- <option  value="">     </option> -->
		<?php if(count($region) > 0){ ?>
			<option  value="0" data-value="<?php echo $subregId ?>">Select All</option>
		<?php } 
		foreach($region as $region_name)
		  {
			?>
			  <option value="<?php echo $region_name->id ?>"  ><?php echo $region_name->region_code.' - '.$region_name->region_name  ?></option>	
		    <?php  	   	
		  }
		   
	   }
	  
	  
    public function get_subregion($region)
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
		<!-- <option  value="">     </option> -->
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

    
   /*  public function get_distributor($sub_region)
       {
               $data=explode(',',$sub_region);
			   $data9 = implode(',',$data);
			   //dd($data9);
			$role=login_role_info();
       
                if($role->is_route_access==1)
                {
					$customers =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->whereIn('sub_region',$data9)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id));
                }
                else{
                  
					$customers =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->whereIn('sub_region',$data9)->where('status', '=', 'active');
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
		<!-- <option  value="">     </option> -->

		<?php if(count($customers) > 0){ ?>
		<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option>
		<?php }

		foreach($customers as $customer)
		  {
			?>
			  <option value="<?php echo $customer->id ?>"  ><?php echo $customer->customer_code.' - '.$customer->customer_name ?></option>	
		    <?php  	   	
		  }

       } */
  
     public function get_warehouse($sub_region,$sales_type)
	   {    
	         $data= explode(',',$sub_region);
			 $type=['0','1','2','4'];
	      
			  $role=login_role_info();
       
			  if($role->is_route_access==1)
			  {
				$warehouse =WarehouseModel::whereIn('warehouse_type',$type)->where('status', '=', 'active')
						->Where(function ($query) use($data) {
							for ($i = 0; $i < count($data); $i++){
								$query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
							}      
						})
				        ->WhereIn('id', explode(",",$role->sub_region_id))->get();
			  }
			  else{
				
				$warehouse =WarehouseModel::whereIn('warehouse_type',$type)
						->Where(function ($query) use($data) {
							for ($i = 0; $i < count($data); $i++){
								$query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
							}      
						})
				       ->where('status', '=', 'active')->get();
			  }
			 
			 
	      if(count($warehouse)>0){ 
		 foreach($warehouse as $war){
			   
			   $all_warehouse[]=$war->id;
			   
		 }
		     $warId=implode(",",$all_warehouse);
	    }
        else{
		  $warId=0;
	   }
           
		?>
		<!-- <option  value=""></option> -->
          <?php   if(count($warehouse) > 1){ ?>
		<option  value="0" data-value="<?php echo $warId ?>">Select All</option>
		<?php }  
           
		foreach($warehouse as $warehouses)
		  {
			   
			?>
			  <option value="<?php echo $warehouses->id ?>"  ><?php echo $warehouses->warehouse_code.' - '.$warehouses->warehouse_name ?></option>	
		    <?php  	   	
		  }
		   
		 }
     
   
     public function get_route($customer,$sales_type)      
       {
               $data=explode(',',$customer);
			  // $data9 = implode(',',$data);
			  // dd($data9);
			 $role=login_role_info();
       
                if($role->is_route_access==1)
                {
                  $routes =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
                }
                else{
                  
                  $routes =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data)->where('status', '=', 'active');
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
			<!-- <option  value="">     </option> -->
			<?php if(count($routes) > 1){ ?>
			<option  value="0" data-value="<?php echo $routeId ?>">Select All</option>
			<?php }
			foreach($routes as $route)
			  {
				?>
				  <option value="<?php echo $route->id ?>" ><?php echo $route->route_code.' - '.$route->route_name ?></option>	
				<?php  	   	
			  }
        }
	
	public function get_customer($sales_type,$route)
	  {      
		 
         $customer=array();	
	     $data =explode(',',$route);
		  if($sales_type){   
			  
			 $customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', explode(',',$sales_type))->whereIn('route_id',$data)->where('status', '=', 'active');  
			
			 }
			 else if($sales_type==2){ 
			$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',3)->whereIn('route_id',$data)->where('status', '=', 'active'); 
			} 	
         elseif($sales_type == 0)
		   {
				 $customer =DB::select("SELECT c.id,c.customer_code,c.customer_name
				  FROM `tbl_customer` as c 
				  WHERE c.customer_type=1 AND c.status='active' AND c.route_id in (".implode(',',$data).")
				  
				  UNION
				  
				  SELECT  c.id,c.customer_code,c.customer_name
				  FROM `tbl_customer` as c 
				  WHERE c.customer_type=3 AND c.route_id in (".implode(',',$data).") AND c.status='active'");
			}	
			
			if(count($customer)>0){
				foreach($customer as $customers){
					$all_customer[]=$customers->id;
				}
				$custId=implode(",",$all_customer);
			}
			else{
				$custId=0;
			}
		
			?>
			<!-- <option value=""> </option> -->
			 <?php 
			if(count($customer)>1) { ?>
			 
			<?php }
			  
			foreach($customer as $customer)
			{
				?>
				<option value="<?php echo $customer->id ?>"><?php echo $customer->customer_code.' - '.$customer->customer_name ?></option>
				<?php
			}
	   }
        

	   public function get_report_list(Request $request,$fromdate,$todate,$region,$sub_region,$route,$warehouse,$sales_type)
	   {
		   //dd($fromdate,$todate,$region,$sub_region,$route,$warehouse,$sales_type); 
		   $order_number = array();
		   $material = array();
		   $customers = array();
		   $total = array();
		   $id = array();
		   $agent_id = array();
		   $total_return=array(); 
		   $total_sales=array(); 
		if($sales_type)
		  {    
			
			   $get_value=DB::table("tbl_route_invoice_details as d")
			   ->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'item.material_code as mat_code','item.material_name','item.id','currency.currency_notation','h.route_id','customer1.id as cust_id') 
			   ->leftjoin('tbl_route_invoice_header as h', 'd.header_id','=','h.id')
			   ->leftjoin('tbl_material_master as item', 'd.material_code','=','item.id')
			   ->leftjoin('tbl_customer as customer1', 'h.customer_name','=','customer1.id')
			   ->leftjoin('tbl_currency_type as currency', 'h.currency_id','=','currency.id')
			   //->whereIn('h.customer_name',$request->customer)
			   ->where('h.is_counter','=','0')
			   ->where('h.reverse_flag','=','0')
			   ->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
			   ->groupBy('item.id');				

			   if($region != ''){
				   $get_value->WhereIn('h.region_id' ,explode(",",$region ));
			   }
			   if($sub_region != ''){
				   $get_value->WhereIn('h.subregion_id' ,explode(",",$sub_region ));
			   }
			   
			   if($route != ''){
				   $get_value->WhereIn('h.route_id' ,explode(",",$route ));
			   }
			   
			   if($request->customer != ''){
				   $get_value->WhereIn('h.customer_name' ,$request->customer);
			   } 
			   
			  $get_sales_material_wise =$get_value->get();  
			 // dd($get_sales_material_wise,$region,$sub_region,$route,$warehouse,$sales_type);
				  foreach($get_sales_material_wise as $key=> $customer)
					{
						
					   $get_values=DB::table('tbl_return_sales_details as d')
						   ->select(DB::raw('SUM(d.total) as total'),'h.route_id','h.customer_id','item.id') 
						   ->leftjoin('tbl_material_master as item','d.material_id','=','item.id')
						   ->leftjoin('tbl_return_sales_header as h', 'd.header_id','=','h.id')
						   ->where('item.id',$customer->id)
						   //->where('h.route_id',$customer->route_id)
						   ->where('h.status','=', 'approved')
						   ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
						   ->groupBy('d.material_id');
						   /* if($region != ''){
							   $get_values->WhereIn('h.region' ,explode(",",$region ));
						   }
						   if($sub_region != ''){
							   $get_values->WhereIn('h.subregion' ,explode(",",$sub_region ));
						   } */
						   
						   if($route != ''){
							   $get_values->WhereIn('h.route_id' ,explode(",",$route ));
						   }
						   
						   /* if($request->customer != ''){
							   $get_values->WhereIn('h.customer_name' ,$request->customer);
						   }  */
						   
						  $get_return_sales_material_wise =$get_values->get(); 
						  $counts=count($get_return_sales_material_wise);
							   if($counts > 0){
								   $return_total = $get_return_sales_material_wise[0]->total;
							   }else{
								   $return_total = '0';

							   }
						   // dd($return_total);
					   $id[$customer->id]=$customer->id;
					   $order_number[$customer->id] = $customer->mat_code;
					   $material[$customer->id] = $customer->material_name;
					   $customers[$customer->id] = $customer->currency_notation;
					   $total[$customer->id] = $customer->net_amount + $customer->vat;
					   $total_return[$customer->id] = ($return_total);
					   $total_sales[$customer->id] = ($total[$customer->id])-($total_return[$customer->id]);
					   $agent_id[]=$customer->id;
			  
					} 
						
			}
	   
		 /*   if($sales_type==2222)
			{ 
			
			   $get_value=DB::table("tbl_company_invoice_details as d")
			   ->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'item.material_code as mat_code','item.material_name','item.id','currency.currency_notation','customer1.route_id') 
			   ->leftjoin('tbl_company_invoice_header as h', 'd.header_id','=','h.id')
			   ->leftjoin('tbl_material_master as item', 'd.material_id','=','item.id')
			   ->leftjoin('tbl_customer as customer1', 'h.customer','=','customer1.id')
			   ->leftjoin('tbl_currency_type as currency', 'h.currency','=','currency.id')
				
				->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
				->groupBy('item.id');
				

			   if($region != ''){
				   $get_value->WhereIn('h.region_id' ,explode(",",$region ));
			   }
			   if($sub_region != ''){
				   $get_value->WhereIn('h.subregion_id' ,explode(",",$sub_region ));
			   }
			   
			   if($route != ''){
				   $get_value->WhereIn('h.route_id' ,explode(",",$route ));
			   }
			   
			   if($request->customer != ''){
				   $get_value->WhereIn('h.customer' ,$request->customer);
			   } 
			   
			  $get_sales_material_wise =$get_value->get();  
			  dd($get_sales_material_wise);
				 foreach($get_sales_material_wise as $key=> $customer)
				  {
					  
				   $get_return_sales_material_wise=DB::table("tbl_return_sales_details as d")
						   ->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'h.route_id','h.customer_id','item.id') 
						   ->leftjoin('tbl_material_master as item','d.material_id','=','item.id')
						   ->leftjoin('tbl_return_sales_header as h', 'd.header_id','=','h.id')
						   ->where('item.id',$customer->id)
						   ->where('h.route_id',$customer->route_id)
						   // ->whereIn('h.customer_id',$request->customer)
							->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
						   ->first();
	
					 $id[$customer->id]=$customer->id;
					 $order_number[$customer->id] = $customer->mat_code;
					 $material[$customer->id] = $customer->material_name;
					 $customers[$customer->id] = $customer->currency_notation;
					 $total[$customer->id] = $customer->net_amount + $customer->vat;
					 $total_return[$customer->id] = $get_return_sales_material_wise->net_amount+$get_return_sales_material_wise->vat;
					 $total_sales[$customer->id] = $total[$customer->id]-$total_return[$customer->id];
					 $agent_id[]=$customer->id;
			  
					} 
				
		   }
			 
	   else{
			
		   $get_sales_material_wise1 = DB::table("tbl_company_invoice_details as d")
		   ->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'item.material_code as mat_code','item.material_name','item.id','currency.currency_notation','customer1.route_id') 
		   ->leftjoin('tbl_company_invoice_header as h', 'd.header_id','=','h.id')
		   ->leftjoin('tbl_material_master as item', 'd.material_id','=','item.id')
		   ->leftjoin('tbl_customer as customer1', 'h.customer','=','customer1.id')
		   ->leftjoin('tbl_currency_type as currency', 'h.currency','=','currency.id')
		   //->whereIn('h.customer',$request->customer)
			->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
		   ->groupBy('item.id'); 

			$get_value = DB::table("tbl_route_invoice_details as d")
			->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'item.material_code as mat_code','item.material_name','item.id','currency.currency_notation','h.route_id') 
			->leftjoin('tbl_route_invoice_header as h', 'd.header_id','=','h.id')
			->leftjoin('tbl_material_master as item', 'd.material_code','=','item.id')
			->leftjoin('tbl_customer as customer1', 'h.customer_name','=','customer1.id')
			->leftjoin('tbl_currency_type as currency', 'h.currency_id','=','currency.id')
		   // ->whereIn('h.route_id',explode(",",$route))
			->where('h.is_counter','=','0')
			->where('h.reverse_flag','=','0')
			->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])->groupBy('item.id')
					->union($get_sales_material_wise1);
					if($region != ''){
					   $get_value->WhereIn('h.region_id' ,explode(",",$region ));
				   }
				   if($sub_region != ''){
					   $get_value->WhereIn('h.subregion_id' ,explode(",",$sub_region ));
				   }
				   
				   if($route != ''){
					   $get_value->WhereIn('h.route_id' ,explode(",",$route ));
				   }
				   
				   if($request->customer != ''){
					   $get_value->WhereIn('h.customer_name' ,$request->customer);
				   } 
				   
				  $get_sales_material_wise =$get_value->get(); 
					
			
			   dd($get_sales_material_wise);

			   foreach($get_sales_material_wise as $key=> $customer)
				  {
					
				   $get_return_sales_material_wise=DB::table("tbl_return_sales_details as d")
					   ->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'h.route_id','h.customer_id','item.id') 
					   ->leftjoin('tbl_material_master as item','d.material_id','=','item.id')
					   ->leftjoin('tbl_return_sales_header as h', 'd.header_id','=','h.id')
					   ->where('item.id',$customer->id)
					   // ->where('h.route_id',$customer->route_id)
					   // ->where('h.customer_id',$customer->customer_id)
					   ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
					   ->first();
					  
					 $id[$customer->id]=$customer->id;
					 $order_number[$customer->id] = $customer->mat_code;
					 $material[$customer->id] = $customer->material_name;
					 $customers[$customer->id] = $customer->currency_notation;
					 $total[$customer->id] = $customer->net_amount + $customer->vat;
					 $total_return[$customer->id] = $get_return_sales_material_wise->net_amount+$get_return_sales_material_wise->vat;
					 $total_sales[$customer->id] = abs($total[$customer->id]-$total_return[$customer->id]);
					 $agent_id[]=$customer->id;
			  
					} 
					
		   }   */
			
		   $html ="  
			 <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
			 <thead class='bg-secondary text-white'> 	
			 <tr style='height: 56px;background-color: #00000f;color: white;'>
			 <th style='min-width:200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			 <th style='min-width:200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Discription</th> 
			 <th style='min-width:190px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Currency</th> 
			 <th style='min-width:220px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Invoice Amount</th>
			 <th style='min-width:190px !important; text-align:left;'  class='text-justify font-weight-bold  text-right'>Return Amount</th> 
			 <th style='min-width:220px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Sales Amount</th>
			 </tr>";
		   
		   $i=5;
		   $count=count($get_sales_material_wise);
				 
		   if($count<1)
		   {
		   $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		   }
		   else
		   {
		   $html .= "</thead>
		   <tbody>";
			
				$alltotal =0;	
				$allreturn =0;	
				$final_data =0;	
		   foreach($agent_id as $key=> $agent)
			{		
				 
				$model  =  $id[$agent]  >  0   ? "modal" : "";
				$data_target  = $id[$agent]  > 0  ? "#myModal_sales" : "";
				$class= $id[$agent]  > 0  ? "invoice_value_report_modal" : "";  
				 $model1  =  $id[$agent]  >  0   ? "modal" : "";
				$data_target1  = $id[$agent]  > 0  ? "#myModal_sales" : "";
				$class1= $id[$agent]  > 0  ? " report_modal" : "";  
			   $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-customer-id=".$id[$agent].">
				   <td class='font-weight-bold  text-left'>".$order_number[$agent]."</td>
				   <td class='font-weight-bold  text-left'>".$material[$agent]."</td>
				   <td class='font-weight-bold  text-left'>".$customers[$agent]."</td>
				   <td class='font-weight-bold text-justify text-right'>".number_format($total[$agent],2) ."</td>
				   <td class='font-weight-bold  text-right'>".number_format($total_return[$agent],2)."</td>
				   <td class='font-weight-bold text-justify text-right'>".number_format($total_sales[$agent],2) ."</td>
					  </tr>";
					
						   $alltotal   += $total[$agent];		
						   $allreturn   += $total_return[$agent];	
						//  $final_data=abs(($allreturn)-($alltotal));
					   $final_data +=$total_sales[$agent];
			 }
			

			   $html .="<tr class='font-weight-bold text-justify text-left ".$class1."' data-toggle=".$model1." data-target=".$data_target1." data-id=".$id[$agent].">
			   <th colspan='3' class='font-weight-bold  text-left'>Total</th>
			   <th class='font-weight-bold text-right'>".number_format($alltotal,2)."</th>
			   <th class='font-weight-bold text-right'>".number_format($allreturn,2)."</th>
			   <th class='font-weight-bold text-right'>".number_format($final_data,2)."</th>
				</tr></tfoot></tbody></table>"; 
									 
		   } 
			
		   $return['html'] = $html;
		   echo json_encode($return);die;
			 
   }
 public function get_sales_by_value_report_pop(Request $request,$fromdate,$todate,$sales_type,$material_id,$route)
  {
		  
		if($sales_type ==1)
		  { 
				 if($request->all_customer!=null){
				   $get_popup = DB::select("SELECT SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,item.material_code as mat_code ,item.material_name,item.id,customer1.id as customer_id,currency.currency_notation,h.created_at 
				   FROM `tbl_route_invoice_details` as d
				   left join tbl_route_invoice_header as h on d.header_id=h.id 
				   LEFT JOIN tbl_material_master as item on d.material_code=item.id
				   LEFT JOIN tbl_customer as customer1 on h.customer_name=customer1.id
				   LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
				   WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.customer_name IN (".implode(",",$request->all_customer).")	AND item.id= ".$material_id." GROUP BY item.id,DATE(h.created_at)
				   ORDER BY DATE(h.created_at)"); 
				 }
				 if($route!=null){
				   $get_popup = DB::select("SELECT SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,item.material_code as mat_code ,item.material_name,item.id,customer1.id as customer_id,currency.currency_notation,h.created_at,h.route_id 
				   FROM `tbl_route_invoice_details` as d
				   left join tbl_route_invoice_header as h on d.header_id=h.id 
				   LEFT JOIN tbl_material_master as item on d.material_code=item.id
				   LEFT JOIN tbl_customer as customer1 on h.customer_name=customer1.id
				   LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
				   WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.route_id IN (".$route.")	AND item.id= ".$material_id." GROUP BY item.id,DATE(h.created_at)
				   ORDER BY DATE(h.created_at)"); 
				 }
				  
				   
					
					 foreach($get_popup as $customer) 
					  { 
						   
					   $date = date('Y-m-d', strtotime($customer->created_at)); ;
					   $item_name  = $customer->mat_code.' - '.$customer->material_name;
					   $value[$date]  =$customer->net_amount + $customer->vat;
						
					  }  
				 
		  }
		else if($sales_type ==2)
			{ 
			 if($request->all_customer!=null){
			   $get_data1 = DB::select("SELECT item.material_name,item.material_code as mat_code,item.id,DATE(h.created_at) as created_date,  
			   SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,
			   FROM `tbl_company_invoice_header` as h
			   LEFT JOIN tbl_company_invoice_details as d on h.id = d.header_id   
			   LEFT JOIN tbl_material_master as item on d.material_id=item.id
			   WHERE date(h.created_at) >= '".$fromdate."'AND  date(h.created_at) <= '".$todate."'AND item.id= ".$material_id." AND h.customer IN (".implode(",",$request->all_customer).") AND h.customer_type = '2' GROUP BY item.id,DATE(h.created_at) ORDER BY DATE(h.created_at)");
			 }
			 if($route!=null){
			   $get_data1 = DB::select("SELECT item.material_name,item.material_code as mat_code,item.id,DATE(h.created_at) as created_date,  
			   SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,customer1.route_id
			   FROM `tbl_company_invoice_header` as h
			   LEFT JOIN tbl_company_invoice_details as d on h.id = d.header_id   
			   LEFT JOIN tbl_material_master as item on d.material_id=item.id
			   LEFT JOIN tbl_customer as customer1 on h.customer=customer1.id
			   WHERE date(h.created_at) >= '".$fromdate."'AND  date(h.created_at) <= '".$todate."'AND item.id= ".$material_id." AND customer1.route_id IN (".$route.") AND h.customer_type = '2' GROUP BY item.id,DATE(h.created_at) ORDER BY DATE(h.created_at)");
			 }
			 
				   foreach($get_data1 as $row)   
					 {
					   $date = date('Y-m-d', strtotime($row->created_date));
					   $item_name = $row->mat_code .' - '.$row->material_name;
					   $value[$date]  =$row->net_amount + $row->vat;
					 } 
				
		   }
			 
	   else{
		   if($request->all_customer){
			   $get_sales_material_wise = DB::select("SELECT details_data.mcode,details_data.mname,details_data.for_customer,details_data. currency_notation,SUM(details_data.net_amount) as net_amount,  SUM(details_data.vat) as vat,details_data.item_id,details_data.created_at
			   FROM 
					 (SELECT d.id as id, d.material_id as ids,material.material_code as mcode,material.material_name as mname,h.created_at,
					 h.customer as for_customer,currency.currency_notation,SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,material.id as item_id
					 FROM `tbl_company_invoice_header` as h 
					 LEFT JOIN tbl_company_invoice_details as d on h.id = d.header_id 
					 LEFT JOIN tbl_material_master as material on d.material_id = material.id 
					 LEFT JOIN tbl_currency_type as currency  on h.currency=currency.id
					 WHERE h.customer IN(".implode(",",$request->all_customer).") 
					 AND h.customer_type = '2'
					 
					 UNION  
				 
					 SELECT d.id as id,d.material_code as ids,material.material_code as mcode,material.material_name as mname,h.created_at,
					 h.customer_name as for_customer,currency.currency_notation,d.net_amount as net_amount, d.vat as vat,material.id as item_id 
					 
					 FROM `tbl_route_invoice_header` as h
					 LEFT JOIN tbl_route_invoice_details as d on h.id = d.header_id 
					 LEFT JOIN tbl_material_master as material on d.material_code = material.id
					 LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id 
					 Where h.customer_name IN(".implode(",",$request->all_customer).")  )
					 as details_data
					 WHERE date(details_data.created_at) >= '".$fromdate."' AND date(details_data.created_at) <= '".$todate."' 
					 AND details_data.ids= ".$material_id." 
					 GROUP BY details_data.item_id, DATE(details_data.created_at) ORDER BY DATE(details_data.created_at)");
		   }
		   if($route!=null){
			   $get_sales_material_wise = DB::select("SELECT details_data.mcode,details_data.mname,details_data.for_customer,details_data. currency_notation,SUM(details_data.net_amount) as net_amount,  SUM(details_data.vat) as vat,details_data.item_id,details_data.created_at
			   FROM 
					 (SELECT d.id as id, d.material_id as ids,material.material_code as mcode,material.material_name as mname,h.created_at,
					 h.customer as for_customer,currency.currency_notation,SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,material.id as item_id,customer1.route_id
					 FROM `tbl_company_invoice_header` as h 
					 LEFT JOIN tbl_company_invoice_details as d on h.id = d.header_id 
					 LEFT JOIN tbl_material_master as material on d.material_id = material.id 
					 LEFT JOIN tbl_currency_type as currency  on h.currency=currency.id
					 LEFT JOIN tbl_customer as customer1 on h.customer=customer1.id
					 WHERE customer1.route_id IN(".$route.") 
					 AND h.customer_type = '2'
					 
					 UNION  
				 
					 SELECT d.id as id,d.material_code as ids,material.material_code as mcode,material.material_name as mname,h.created_at,
					 h.customer_name as for_customer,currency.currency_notation,d.net_amount as net_amount, d.vat as vat,material.id as item_id,h.route_id 
					 
					 FROM `tbl_route_invoice_header` as h
					 LEFT JOIN tbl_route_invoice_details as d on h.id = d.header_id 
					 LEFT JOIN tbl_material_master as material on d.material_code = material.id
					 LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id 
					 Where h.route_id IN(".$route.")  )
					 as details_data
					 WHERE date(details_data.created_at) >= '".$fromdate."' AND date(details_data.created_at) <= '".$todate."' 
					 AND details_data.ids= ".$material_id." 
					 GROUP BY details_data.item_id, DATE(details_data.created_at) ORDER BY DATE(details_data.created_at)");
		   }
						 
				
			   foreach($get_sales_material_wise as $row) 
				  {
					  
						  $date= date('Y-m-d', strtotime($row->created_at)); ;
					   $item_name = $row->mcode.' - '.$row->mname;
					   $value[$date]=$row->net_amount + $row->vat;
				  }  
		 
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
			   $date_sale_base  = isset($value[$first_date]) ? $value[$first_date] : 0;
			   $base_item_sales  +=$date_sale_base;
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
		
	public function get_total_report_pop(Request $request,$fromdate,$todate,$sales_type,$material_id,$route)
		{
			 
			$agent_name     = array();  
			   $agent_id     = array();
			   $final_data = array(); 
			
		if($sales_type ==1)
		  { 
			   if($request->all_customer!=null){
				   $get_sales_material_wise = DB::select("SELECT SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date 
				   FROM `tbl_route_invoice_details` as d
				   left join tbl_route_invoice_header as h on d.header_id=h.id 
				   LEFT JOIN tbl_material_master as item on d.material_code=item.id
				   WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."'  
				   AND h.customer_name in (".implode(",",$request->all_customer).") group by item.id,DATE(h.created_at)
				   ORDER BY DATE(h.created_at) DESC");
			   }
			   if($route!=null){
				   $get_sales_material_wise = DB::select("SELECT SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date,h.route_id 
				   FROM `tbl_route_invoice_details` as d
				   left join tbl_route_invoice_header as h on d.header_id=h.id 
				   LEFT JOIN tbl_material_master as item on d.material_code=item.id
				   WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."'  
				   AND h.route_id in (".$route.") group by item.id,DATE(h.created_at)
				   ORDER BY DATE(h.created_at) DESC");
			   }
				
							 
			foreach($get_sales_material_wise as $row) 
			  {
			   $final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				 if(isset($final_data['alter'][$row->id]))
				   {
					  $final_data['sales'][$row->created_date][$row->id]   += $row->net_amount + $row->vat;
				   }
				 else
				   {
					$final_data['sales'][$row->created_date][$row->id]   = $row->net_amount + $row->vat;	
				   }
			   } 
				  
			 }
	   
		  elseif($sales_type ==2)
			{ 
				if($request->all_customer!=null){
				   $get_sales_material_wise = DB::select("SELECT SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date 
				   FROM `tbl_company_invoice_details` as d
				   left join tbl_company_invoice_header as h on d.header_id=h.id 
				   LEFT JOIN tbl_material_master as item on d.material_id=item.id
				   
				   WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.customer_type = '2' AND h.customer in (".implode(",",$request->all_customer).") group by item.id,DATE(h.created_at) ORDER BY DATE(h.created_at) DESC"); 
				}
				if($route!=null){
				   $get_sales_material_wise = DB::select("SELECT SUM(d.net_amount) as net_amount,  SUM(d.vat) as vat,item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date,customer1.route_id 
				   FROM `tbl_company_invoice_details` as d
				   left join tbl_company_invoice_header as h on d.header_id=h.id 
				   LEFT JOIN tbl_material_master as item on d.material_id=item.id
				   LEFT JOIN tbl_customer as customer1 on h.customer=customer1.id
				   
				   WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.customer_type = '2' AND customer1.route_id in (".$route.") group by item.id,DATE(h.created_at) ORDER BY DATE(h.created_at) DESC"); 
				}
				
				 
				foreach($get_sales_material_wise as $row) 
			  {
			   $final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				 if(isset($final_data['alter'][$row->id]))
				   {
					  $final_data['sales'][$row->created_date][$row->id]   += $row->net_amount + $row->vat;
				   }
				 else
				   {
					$final_data['sales'][$row->created_date][$row->id]   = $row->net_amount + $row->vat;	
				   }
			  } 
				
		   }
			 
	   else{
			   if($request->all_customer!=null){
				   $get_sales_material_wise = DB::select("SELECT details_data.material_id,details_data.mcode,details_data.mname,DATE(details_data.created_at) as created_at,SUM(details_data.net_amount) as net_amount,  SUM(details_data.vat) as vat
				   FROM
				   (SELECT detail.id as id ,material.id as ids,detail.material_id as material_id, material.material_code as mcode, material.material_name as mname , header.created_at as created_at ,detail.net_amount as net_amount, detail.vat as vat
				   FROM `tbl_company_invoice_header` as header 
				   LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id 
				   LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
				   Where header.customer in (".implode(",",$request->all_customer).") AND header.customer_type = '2'
	
					UNION
	
				  SELECT detail.id as id,material.id as ids ,detail.material_code as material_id, material.material_code as mcode, material.material_name as mname, header.created_at as created_at, detail.net_amount as net_amount, detail.vat as vat
				  FROM `tbl_route_invoice_header` as header 
				  LEFT JOIN tbl_route_invoice_details as detail on header.id = detail.header_id 
				  LEFT JOIN tbl_material_master as material on detail.material_code = material.id 
				  Where header.customer_name in (".implode(",",$request->all_customer).") ) as details_data WHERE date(details_data.created_at) >= '".$fromdate."' AND  date(details_data.created_at) <= '".$todate."' group by details_data.ids, DATE(details_data.created_at) ORDER BY DATE(details_data.created_at)");
			   }
			   if($route!=null){
				   $get_sales_material_wise = DB::select("SELECT details_data.material_id,details_data.mcode,details_data.mname,DATE(details_data.created_at) as created_at,SUM(details_data.net_amount) as net_amount,  SUM(details_data.vat) as vat
				   FROM
				   (SELECT detail.id as id ,material.id as ids,detail.material_id as material_id, material.material_code as mcode, material.material_name as mname , header.created_at as created_at ,detail.net_amount as net_amount, detail.vat as vat,customer1.route_id
				   FROM `tbl_company_invoice_header` as header 
				   LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id 
				   LEFT JOIN tbl_customer as customer1 on header.customer=customer1.id
				   LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
				   Where customer1.route_id in (".$route.") AND header.customer_type = '2'
	
					UNION
	
				  SELECT detail.id as id,material.id as ids ,detail.material_code as material_id, material.material_code as mcode, material.material_name as mname, header.created_at as created_at, detail.net_amount as net_amount, detail.vat as vat,header.route_id
				  FROM `tbl_route_invoice_header` as header 
				  LEFT JOIN tbl_route_invoice_details as detail on header.id = detail.header_id 
				  LEFT JOIN tbl_material_master as material on detail.material_code = material.id 
				  Where header.route_id in (".$route.") ) as details_data WHERE date(details_data.created_at) >= '".$fromdate."' AND  date(details_data.created_at) <= '".$todate."' group by details_data.ids, DATE(details_data.created_at) ORDER BY DATE(details_data.created_at)");
			   }
			   
					   
			   foreach($get_sales_material_wise as $row) 
				{
			   $final_data['item'][$row->material_id]  = $row->mcode.' - '.$row->mname;
				 if(isset($final_data['alter'][$row->material_id]))
				   {
					  $final_data['sales'][$row->created_at][$row->material_id]   += $row->net_amount + $row->vat;
				   }
				 else
				   {
					$final_data['sales'][$row->created_at][$row->material_id]   = $row->net_amount + $row->vat;	
				   }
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
			<thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'> </th></tr>
		   <tr style='height: 56px; background-color: #00000f; color: white;'>
		   <th style='min-width: 250px;' class='text-justify text-center'>Material</th>";
		   while($first_date <= $last_date)
			   {
				$html .="<th style='min-width: 100px' class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
			   }
			   $html .="<th style='min-width: 160px;' class='text-justify text-center'>Total Material Sales</th>
					   </tr>
				   </thead>
				   <tbody>";
				$total_alter_sales = array();
				$total_base_sales  = array();
				foreach($final_data['item'] as $item_id => $item_name) 
					{
					 $total_item_alter   = 0;
					 $html .="<tr><td class='font-weight-bold  text-left'>".ucfirst($item_name)."</td>";
					 $first_date = date($fromdate);
					 $alter_item_sales = 0;
					 $base_item_sales  = 0;
					 while($first_date <= $last_date)
						{
						  if (!isset($total_base_sales[$first_date])) {
						   $total_base_sales[$first_date] = 0;}
						   $base_item_count = isset($final_data['sales'][$first_date][$item_id]) ? $final_data['sales'][$first_date][$item_id] : 0;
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
						   
						   $html .="<th class='font-weight-bold  text-right'>". number_format($item_total_base_sales,2)."</th>";
						   $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						   }
					   $html .="<th class='font-weight-bold  text-right'>".number_format($total_item_base_sales,2)."</th></tr>";
				   
					$html .="<tfoot></table>";		
			 $return['html'] = $html;
			 echo json_encode($return);die;
		}  
	 
  public function route_transaction_sales_by_value_report_export(Request $request)
	{
	   // dd($request);
	  return Excel::download(new RouteSalesByValueReportExport($request->fromdate1,$request->todate1,$request->region1,$request->sub_region1,$request->route1,$request->warehouse1,$request->sales_type1,$request->customer1), 'SalesByValue.xlsx');

	}	   
} 
