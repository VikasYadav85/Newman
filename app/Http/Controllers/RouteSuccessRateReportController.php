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
use App\Exports\RouteSuccessRateReportExport;
use PDF;

class RouteSuccessRateReportController extends Controller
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

	// dd($region);
		return view('Report.route_success_rate_report_list',compact('region','regId'));  
	}
	
	  
	 
		
   public function get_sales_subregion($region)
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
			
	public function get_sales_warehouse($sub_region)
	 {
		$data = explode(',',$sub_region);
		 
		$type=['0','1','2','4'];
		$role=login_role_info();
     
		if($role->is_route_access==1)
		{	
		   $warehouse = WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type',$type)
				->Where(function ($query) use($data) {
					for ($i = 0; $i < count($data); $i++){
						$query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
					}      
				})
		   ->WhereIn('id', explode(",",$role->warehouse_id))->get();

		}else {

			$warehouse = WarehouseModel::where('status', '=', 'active')->where('status', '=', 'active')
					->Where(function ($query) use($data) {
						for ($i = 0; $i < count($data); $i++){
							$query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
						}      
					})
				 ->whereIn('warehouse_type',$type)->get();
		} 
		
		if(count($warehouse)>0){
			foreach($warehouse as $subreg){
				
				$all_warehaouse[] = $subreg->id;
			}
			$allwarehaouse=implode(",",$all_warehaouse);
		}else{

			$allwarehaouse = 0;
		}

		
		?>
	 
		<?php if(count($warehouse) > 0){ ?>
			<option  value="0" data-value="<?php echo $allwarehaouse ?>">Select All</option>
		<?php } 
		foreach($warehouse as $warehouse_name)
		  {
			?>
			  <option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name  ?></option>	
		   <?php  	 	   	
		  }
	  }
	 public function get_route_sales($warehouse)
	 {
		$data = explode(',',$warehouse);
		
		$role=login_role_info();
     
			if($role->is_route_access==1)
			{	
			   $route =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));

			}else {

				$route =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data)->where('status', '=', 'active');
			} 
		
		if(count($route)>0){
			foreach($route as $routedata){
				
				$all_route[] = $routedata->id;
			}
			$allroute=implode(",",$all_route);
		}else{

			$allroute = 0;
		}

		
		?>
		 
		<?php if(count($route) > 0){ ?>
			<option  value="0" data-value="<?php echo $allroute ?>">Select All</option>
		<?php } 
		foreach($route as $route_name)
		  {
			?>
			  <option value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name  ?></option>	
		   <?php 	 	   	
		  }
	
	 }
		
    public function get_route_success_report($region,$subregion,$warehouse,$route,$fromdate,$todate)
      {	 
		 
		  	 $excludeId = 25;
		  	 $query = DB::table('tbl_daily_route_plans as d')
			   ->select('d.id as daily_id','d.route_id','d.region_id','d.sub_region_id','d.salesman_id','d.customer_id','salesman_id1.salesman_name','d.plan_visite','d.shop_open',DB::raw('DATE(d.created_at) as date'),'d.sold_customer','d.total_planned_customer','route1.route_name','route1.route_code','warehouse1.warehouse_name','salesman_id1.salesman_type_id') 
			   ->leftjoin('tbl_route as route1','d.route_id','=','route1.id')
			   ->leftjoin('tbl_warehouse as warehouse1','route1.warehouse_id','=','warehouse1.id')
			   ->leftjoin('tbl_salesman as salesman_id1','d.salesman_id','=','salesman_id1.id');
				
				   if ($fromdate && $todate) {
					   $query->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
				   }  
				   if ($fromdate) {
					    $query->whereDate('d.created_at', '>=', $fromdate);
					}
					
					if ($todate) {
						$query->whereDate('d.created_at', '<=', $todate);
					}
				   if ($region) {
					   $query->whereIn('d.region_id', explode(",",$region));
				   }
				   if ($subregion) {
					   $query->whereIn('d.sub_region_id', explode(",",$subregion));
				   }
				   if ($route) {
					   $query->whereIn('d.route_id', explode(",",$route));
				   }
				   if ($warehouse) {
					   $query->where('route1.warehouse_id', explode(",",$warehouse));
				   }
				   if ($excludeId) {
					   $query->whereNotIn('salesman_id1.salesman_type_id', [$excludeId]);
				   }

				   $get_route_success = $query->groupBy('d.salesman_id','date')->get();
				 
				   $final_data   = array();          
				   $success_rate_total =0;	
				   $call_comp_rate_total =0;			
				   $call_comp_rate_total1 =0;			
				   $totalCost=[];
				   $planCost=[];
				   $unplaneCost=[];
				   $closedCost=[];
				   $soldCost=[];
				
				   foreach($get_route_success as $key => $row) 
				   {
						
					  $salesman_id = $row->salesman_id ?? null;
					  $data1 = $row->total_planned_customer ?? null;
					  $plan_visite = $row->plan_visite ?? null;
					  $total_unvisited = $row->plan_visite ?? null;
					  $closed = $row->shop_open ?? null;
					  $sold = $row->sold_customer ?? null;

						  $query = DB::table('tbl_daily_route_plans as d')
							  ->select(DB::raw('COUNT(d.shop_open) as shop_open_count'),DB::raw('DATE(d.created_at) as date')) 
							  ->where('d.salesman_id',$salesman_id)
							  ->where('d.shop_open','=',1)
							  ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);

							  if ($fromdate) {
								    $query->whereDate('d.created_at', '>=', $fromdate);
								}
								
								if ($todate) {
									$query->whereDate('d.created_at', '<=', $todate);
								}

							  if ($region) {
								  $query->whereIn('d.region_id', explode(",",$region));
							  }
							  if ($subregion) {
								  $query->whereIn('d.sub_region_id', explode(",",$subregion));
							  }
							  if ($route) {
								  $query->whereIn('d.route_id', explode(",",$route));
							  }
							  $close_shop =$query->groupBy('d.customer_id','date')->get();

							  // $count3 = count($close_shop);
							  $count3 = $close_shop->sum('shop_open_count');

							   

						   $query = DB::table('tbl_daily_route_plans as d')
							  ->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'),DB::raw('DATE(d.created_at) as date'),'d.customer_id') 
							  ->where('d.salesman_id',$salesman_id)
							  ->where('d.plan_visite','=',1)
							  ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
							  if ($fromdate) {
								   $query->whereDate('d.created_at', '>=', $fromdate);
								}
								
								if ($todate) {
									$query->whereDate('d.created_at', '<=', $todate);
								}

							  if ($region) {
								  $query->whereIn('d.region_id', explode(",",$region));
							  }
							  if ($subregion) {
								  $query->whereIn('d.sub_region_id', explode(",",$subregion));
							  }
							  if ($route) {
								  $query->whereIn('d.route_id', explode(",",$route));
							  }
							  
							  $visit=$query->groupBy('d.customer_id','date')->get();
							  $count1 = count($visit);

						  $query = DB::table('tbl_daily_route_plans as d')
							  ->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'),DB::raw('DATE(d.created_at) as date'),'d.customer_id') 
							  ->where('d.salesman_id',$salesman_id)
							  ->where('d.plan_visite','=',0)
							  ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
							  if ($fromdate) {
								    $query->whereDate('d.created_at', '>=', $fromdate);
								}
								
								if ($todate) {
									$query->whereDate('d.created_at', '<=', $todate);
								}

							  if ($region) {
								  $query->whereIn('d.region_id', explode(",",$region));
							  }
							  if ($subregion) {
								  $query->whereIn('d.sub_region_id', explode(",",$subregion));
							  }
							  if ($route) {
								  $query->whereIn('d.route_id', explode(",",$route));
							  }
							  
						   $unvisit=$query->groupBy('d.customer_id','date')->get();
						  //  $unplannecount1 = count($unvisit);
						   $unplannecount1 = $unvisit->sum('plan_visite_count1');
							  
						  $query = DB::table('tbl_daily_route_plans as d')
							  ->select(DB::raw('COUNT(d.sold_customer) as sold_customer_count1'),DB::raw('DATE(d.created_at) as date'),'d.customer_id') 
							  ->where('d.salesman_id',$salesman_id)
							  ->where('d.sold_customer','=',1)
							  ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
							  if ($fromdate) {
								    $query->whereDate('d.created_at', '>=', $fromdate);
								}
								
								if ($todate) {
									$query->whereDate('d.created_at', '<=', $todate);
								}
							  if ($region) {
								  $query->whereIn('d.region_id', explode(",",$region));
							  }
							  if ($subregion) {
								  $query->whereIn('d.sub_region_id', explode(",",$subregion));
							  }
							  if ($route) {
								  $query->whereIn('d.route_id', explode(",",$route));
							  }
							  $sol_customer =$query->groupBy('d.customer_id','date')->get();
							  
							  $count2 = count($sol_customer);
						   
					 if ($salesman_id != null) {
							 $totalCost[$salesman_id] = isset($totalCost[$salesman_id]) ? $totalCost[$salesman_id] + $data1 : $data1;
					   }
					   $notvis=$totalCost[$salesman_id]-$count1;
					   $total_visite=$count1+$unplannecount1;

					   if($count1 != 0)
					   {    
						   $success_rate_total = ($count2/$total_visite)*100 ;							
						}
					  else
					   {    
						   $success_rate_total = 0;
					   }
			   
					  if($row->total_planned_customer != 0)
					   {    
						   $call_comp_rate_total = ($count1 / $totalCost[$salesman_id])*100;
						//    $call_comp_rate_total = ($count1 / $total_visite)*100;
					   }
					  else
					   {    
						   $call_comp_rate_total = 0;
					   }

					   if($row->total_planned_customer != 0)
					   {    
						  $call_comp_rate_total1 = ($total_visite / $totalCost[$salesman_id])*100;
                       }
					  else
					   {    
						   $call_comp_rate_total1 = 0;
					   }
					   

					  $data                                         = $row->salesman_id;
					  $final_data['salesman_id'][$data]             = $row->salesman_id;	
					  $final_data['total_unvisited'][$data]         = abs($notvis);
					  $final_data['closed'][$data]                  = $count3;
					  $final_data['plan_visite'][$data]             = $count1; 
					  $final_data['unplanne'][$data]                = $unplannecount1; 
					  $final_data['total_visite'][$data]            = $total_visite; 
					  $final_data['total_planned_customer'][$data]  = $totalCost[$salesman_id];
					  $final_data['sold_customer'][$data]           = $count2;
					  $final_data['salesman_name'] [$data]          = $row->salesman_name;
					  $final_data['route_name'][$data]              = $row->route_name;
					  $final_data['warehouse_name'][$data]          = $row->warehouse_name;
					  $final_data['route_code'][$data]              = $row->route_code;	
					  $final_data['daily_id'][$data]                = $row->daily_id;	
					  $final_data['route_id'][$data]                = $row->route_id;	
					  $final_data['region_id'][$data]               = $row->region_id;	
					  $final_data['sub_region_id'][$data]           = $row->sub_region_id;	
					  $final_data['success_rate_total'][$data]      = round($success_rate_total,2);	
					  $final_data['call_comp_rate_total'][$data]    = round($call_comp_rate_total,2);	
					  $final_data['call_comp_rate_total1'][$data]   = round($call_comp_rate_total1,2);	

				 }   
				
			  

		   $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		   <thead class='bg-secondary text-white'> 	
		   <tr style='height: 56px;color: white; background-color: #00000f;'>
		   <th style='min-width:150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route</th>
		   <th style='min-width:120px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Salesman</th>
		   <th style='min-width:180px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Warehouse</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Planned Customer</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Planned Visited</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>UnPlanned Visited</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Total Visited</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Not Visited</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Closed</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Sold</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Success Rate %</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Productivity Rate %</th>
		   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>OverAll Productivity Rate %</th>

		   ";
		   $i=2;
		   
		   $count=count($get_route_success);	

		   if($count<1)
			{
			   $html .= "<tr style='background-color: #fff;'><td></td><td></td><td></td> <td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
		   else
			{
			   $html .= "</thead>
				<tbody>";

			   $totalCost=[];
			   $planCost=[];
			   $unplaneCost=[];
			   $closedCost=[];
		
	  foreach($final_data['salesman_id'] as $item_id => $item_name) 
		{ 
			
			   $model  =  $final_data['salesman_id'][$item_id]  >  0   ? "modal" : "";
			   $data_target  = $final_data['salesman_id'][$item_id]  > 0  ? "#myModal_sales" : "";
			   $class= $final_data['salesman_id'][$item_id]  > 0  ? "get_report_modal" : "";
			   $total_visite=$final_data['plan_visite'][$item_id]+$final_data['unplanne'][$item_id];

		   $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$final_data['salesman_id'][$item_id]." data-get=".$final_data['route_id'][$item_id]." data-region=".$final_data['region_id'][$item_id]." data-subregion=".$final_data['sub_region_id'][$item_id].">  
		   <td class='font-weight-bold  text-left'>".$final_data['route_code'][$item_id]. ' - ' .$final_data['route_name'][$item_id]."</td>
		   <td class='font-weight-bold  text-left'>".$final_data['salesman_name'][$item_id]."</td>
		   <td class='font-weight-bold  text-left'>".$final_data['warehouse_name'][$item_id]."</td> 
		   <td class='font-weight-bold  text-right'>".$final_data['total_planned_customer'][$item_id]."</td>
		   <td class='font-weight-bold  text-right'>".$final_data['plan_visite'][$item_id]."</td>
		   <td class='font-weight-bold  text-right'>".$final_data['unplanne'][$item_id]."</td>
		   <td class='font-weight-bold  text-right'>".$total_visite."</td>
		   <td class='font-weight-bold  text-right'>".$final_data['total_unvisited'][$item_id]."</td>

		   <td class='font-weight-bold  text-right'>".$final_data['closed'][$item_id]."</td>
		   <td class='font-weight-bold  text-right'>".$final_data['sold_customer'][$item_id]."</td>
		   <td class='font-weight-bold  text-right'>".$final_data['success_rate_total'][$item_id]."</td> 
		   <td class='font-weight-bold  text-right'>".$final_data['call_comp_rate_total'][$item_id]."</td> 
		   <td class='font-weight-bold  text-right'>".$final_data['call_comp_rate_total1'][$item_id]."</td> 

			   </tr>";
		}
		
	 }
		 $html .="<tfoot>  </tfoot> </tbody>";
		 $html .=" </table>";
		 $return['html'] = $html;
		 echo json_encode($return);die; 
  }


 //route_success_rate_report_export
 public function route_success_rate_report_export(Request $request)
  {
	   
   return Excel::download(new RouteSuccessRateReportExport($request->route1,$request->region1,$request->subregion1,$request->warehouse1,$request->fromdate1,$request->todate1), 'Route Coverage Report.xlsx');

  }
  
  public function get_data_route_coverage_popup($fromdate,$todate,$cov_id,$route,$region,$subregion)
   {    
		 
		   $query = DB::table('tbl_daily_route_plans as d')
			   ->select('d.id as daily_id','d.route_id','d.salesman_id','d.customer_id','salesman_id1.salesman_name','trad_center.trading_name','customer.customer_code','customer.customer_name',DB::raw('DATE(d.created_at) as date'),'d.plan_visite','d.shop_open','d.sold_customer','d.reason') 
			   ->leftjoin('tbl_route as route1','d.route_id','=','route1.id')
			   ->leftjoin('tbl_salesman as salesman_id1','d.salesman_id','=','salesman_id1.id')
			   ->leftjoin('tbl_customer as customer','d.customer_id','=','customer.id')
			   ->leftjoin('tbl_trading_center as trad_center','customer.trading_center_id','=','trad_center.id');
				
				   if ($fromdate && $todate) {
					   $query->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
				   } 
				   if ($fromdate) {
					      $query->whereDate('d.created_at', '>=', $fromdate);
					}
					
					if ($todate) {
						  $query->whereDate('d.created_at', '<=', $todate);
					}
				
				   if ($region) {
					   $query->where('d.region_id',$region);
				   }
				   if ($subregion) {
					   $query->where('d.sub_region_id',$subregion);
				   } 
				   if ($route) {
					   $query->where('d.route_id',$route);
				   }
				   if ($cov_id) {
					   $query->where('d.salesman_id',$cov_id);
				   }
					
				$get_data = $query->groupBy('d.customer_id','date')->get();
			   
				$visit=[];
				$unvisit=[];
				$cloesd=[];
				$solded=[];
				$totalCost=[];
				$shop_open=0;
				foreach($get_data as $key=> $row){
						  
				   $data = $row->customer_id ?? null;
				   $plan_visite = $row->plan_visite ?? null;
				   $sold_customer = $row->sold_customer ?? null;
					
				   if($data!=null){
					   $visit[$data]=isset($visit[$data]) ? $visit[$data] + $plan_visite : $plan_visite;
				   }
					
				   if($row->shop_open==1){
					   $shop_open = $row->shop_open;
				   }

				   if($row->plan_visite==0){
					   $unplanne = $row->plan_visite;
				   }else{
					   $unplanne ='';
				   }

				   // if($data!=null){
				   //     $unvisit[$data]=isset($unvisit[$data]) ? $unvisit[$data] + $unplanne : $unplanne;
				   // }

				   $final_data['customer_id'][$data]             = $row->customer_id;	
				   $final_data['customer_code'] [$data]          = $row->customer_code;
				   $final_data['customer_name'] [$data]          = $row->customer_name;
				   $final_data['trading_center'][$data]          = $row->trading_name;
				   $final_data['plan_visite'][$data]             = $visit[$data]; 
				   $final_data['not_visit'][$data]               = $visit[$data]; 
				   $final_data['closed'][$data]                  = $shop_open;
				   $final_data['sold_customer'][$data]           = $sold_customer;
				   $final_data['reason'][$data]                  = $row->reason;
				 }
			   //   dd($final_data);
			   $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
					   <thead class='bg-secondary text-white'> 	
					   <tr style='height: 56px;color: white; background-color: #00000f;'>
					   <th style='min-width:150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Trading Center</th>
					   <th style='min-width:120px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer</th>
					   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Visited</th>
					   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Not Visited</th>
					   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Closed</th>
					   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Sold</th>
					   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unplanne</th>
					   <th style='min-width:80px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Reason</th>
					  ";
				$i=2;
		
				$count=count($get_data);	
   
		   if($count<1)
			 {
			   $html .= "<tr style='background-color: #fff;'><td></td><td></td><td></td> <td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			 }
		   else
			 {
				$html .= "</thead>
				<tbody>";
			 
		   foreach($final_data['customer_id'] as $key1 => $data) 
		   { 
				 
			   $cust=$data->customer_id ?? null;
			 
			   $unplane_data = DB::table('tbl_daily_route_plans as d')
				   ->select(DB::raw('COUNT(d.plan_visite) as plan_visite'), DB::raw('DATE(d.created_at) as date'), 'd.customer_id')
				   ->where('d.plan_visite', '=', 0)
				   ->where('d.customer_id', $data)
				   ->where('d.salesman_id', $cov_id)
				   ->where('d.region_id', $region)
				   ->where('d.sub_region_id', $subregion)
				   ->where('d.route_id', $route)
				   ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"), [$fromdate, $todate])
				   ->first();  

			   $visit_data = DB::table('tbl_daily_route_plans as d')
					 ->select('d.plan_visite',DB::raw('DATE(d.created_at) as date')) 
					 ->where('d.plan_visite','=',1)
					 ->where('d.customer_id',$data)
					 ->where('d.salesman_id',$cov_id)
					 ->where('d.region_id',$region)
					 ->where('d.sub_region_id',$subregion)
					 ->where('d.route_id',$route)
					 ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]) 
					 ->first();
                  
			   $close_data = DB::table('tbl_daily_route_plans as d')
					 ->select(DB::raw('COUNT(d.shop_open) as shop_open'),DB::raw('DATE(d.created_at) as date')) 
					 ->where('d.shop_open','=',1)
					 ->where('d.customer_id',$data)
					 ->where('d.salesman_id',$cov_id)
					 ->where('d.region_id',$region)
					 ->where('d.sub_region_id',$subregion)
					 ->where('d.route_id',$route)
					 ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
					 ->first();
					  
			   $sol_data = DB::table('tbl_daily_route_plans as d')
					 ->select(DB::raw('COUNT(d.sold_customer) as sold_customer'),DB::raw('DATE(d.created_at) as date')) 
					 ->where('d.sold_customer','=',1)
					 ->where('d.customer_id',$data)
					 ->where('d.salesman_id',$cov_id)
					 ->where('d.region_id',$region)
					 ->where('d.sub_region_id',$subregion)
					 ->where('d.route_id',$route)
					 ->whereBetween(DB::raw("(STR_TO_DATE(d.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
					 ->first();
				   
				 if($final_data['plan_visite'][$key1]!=0 || $visit_data!=null){
					
				   $not= abs($final_data['plan_visite'][$key1] - $visit_data->plan_visite);
				  }else{
				   $not='';
				  } 
				 
				 
			  $html .= "<tr>  
			  <td class='font-weight-bold  text-left'>".$final_data['trading_center'][$key1]."</td>
			  <td class='font-weight-bold  text-left'>".$final_data['customer_code'][$key1]. ' - ' .$final_data['customer_name'][$key1]."</td> 
			  <td class='font-weight-bold  text-center'>".($final_data['plan_visite'][$key1])."</td>
			  <td class='font-weight-bold  text-center'>".$not."</td>
			  <td class='font-weight-bold  text-center'>".$close_data->shop_open."</td>
			  <td class='font-weight-bold  text-center'>".$sol_data->sold_customer."</td>
			  <td class='font-weight-bold  text-center'>".$unplane_data->plan_visite."</td>
			  <td class='font-weight-bold  text-center'>".$final_data['reason'][$key1]."</td>
			  </tr>";
			}
			
		 }
			$html .="<tfoot>  </tfoot> </tbody>";
			$html .=" </table>";
			$return['html'] = $html;
			echo json_encode($return);die; 
	   }
		
 }
