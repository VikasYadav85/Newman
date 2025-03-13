<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use App\Models\BrandTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\MaterialCategoryModel;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\CustomerCategoryModel;
use App\Models\CustomerModel;
use App\Models\WarehouseModel; 
use App\Models\RouteModel;
use App\Models\SalesmanModel;

class RouteDashboardController extends Controller
{
    public function index(Request $request)
	{  
	 
            $now = date('Y-m-d');
		 
		    $previous=   date('Y-m-d', strtotime('-1 day')); 
	    
			$role=login_role_info();
       
			if($role->is_route_access==1)
			   {	
			   $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->get();
			 }else{
			  $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 }
			  foreach($region as $key=> $reg){
	
				$all_region[$key] = $reg->id; 
			 
			 }
		 
			  $regId=implode(",",$all_region);

			 $role=login_role_info();
	 
			 if($role->is_route_access==1)
			 {	
				$warehouse = WarehouseModel::where('warehouse_type', '!=',2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
	 
			 }else {  
			  $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type','!=',2);
			 }
			  foreach($warehouse as $key=> $war){
	
				$all_warehouse[$key] = $war->id; 
			 
			  }
		 
			 $warId=implode(",",$all_warehouse);

			 $role=login_role_info();
			 if($role->is_route_access==1)
			 {
				$route = RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id))->get();
 
			 }else{ 
			  $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			}
			  foreach($route as $key=> $rou){
	
				$all_route[$key] = $rou->id; 
			 
			 }
               $routeId=implode(",",$all_route);
			   
			    $all_salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
              
			  foreach($all_salesman as $key=> $sal){
	
				$salesman[$key] = $sal->id; 
			 
			 }
               $salesmanId=implode(",",$salesman);
			   
              
			 $routess=DB::table('tbl_route')
		      ->select(DB::raw('count(tbl_route.id)as id'))
		      ->where('tbl_route.status','=','active')
			  // ->whereDate('tbl_route.created_at', '<=', $now ) 
		      //->whereDate('tbl_route.created_at', '>=', $now ) 
			  //->get()->first();	 
              ->count();
			 // dd($routess);
			  $salesmans=DB::table('tbl_salesman')
		      ->select(DB::raw('count(tbl_salesman.id)as id'))
		      ->where('tbl_salesman.status','=','active') 
			  ->count();
			  
			  $outlets=DB::table('tbl_customer')
		      ->select(DB::raw('count(tbl_customer.id)as id'))
		      ->where('tbl_customer.status','=','active') 
			  ->count();

			     $customers= round($outlets /  $routess) ;

			//DB::table('tbl_customer')
			//    ->leftJoin('tbl_route','tbl_customer.route_id','=','tbl_route.id')
		    //  // ->select('tbl_customer.route_id as all_route')
			//  ->select(DB::raw('count(tbl_customer.id)/(tbl_route.id) as all_route'))
		    //   ->where('tbl_customer.status','=','active') 
			//   //->whereDate('tbl_customer.created_at', '<=', $now ) 
		    //   //->whereDate('tbl_customer.created_at', '>=', $now )
		    //    // ->avg('route_id');
			//   //->count();
			//   //(float)$today_salesfilter[0]->all_route;
			//  ->get()[0]->all_route;
			//  dd($customers,$outlets,$salesmans, $routess);
		 return view('Dashboard.route_dashboard',compact('region','warehouse','warId','routeId','regId','route','routess','salesmans','outlets','customers','now','previous'));
	 } 

	 public function get_subregion($regId){ 
	//dd($region);
		$all_sub_region=array();
		    	$sub_region = SubRegionTypeModel::WhereIn('region_id', explode(",",$regId))->where('status', '=', 'active')->get();
				foreach($sub_region as $key=> $sub){

						$all_sub_region[$key] = $sub->id; 
						
			  	}
				  $subId=implode(",",$all_sub_region);
				 
				?>
				  	<option selected value="0" data-valuew="<?php echo $subId; ?>">Select All</option>
				<?php
			foreach($sub_region as $key=> $sub){
                     ?>
				      <option value="<?php echo $sub->id; ?> "><?php echo $sub->sub_region_name; ?></option>
					<?php
			   }

	 }
	 
	 
	 public function route_data($from_date,$to_date,$region,$warehouse,$route)
	  { 
		 $now = date('Y-m-d');
		  $data=DB::table('tbl_route')
		    ->select('tbl_route.id')
		   ->where('tbl_route.status','=','active');
		   
		   $role=login_role_info();
		   if($role->is_route_access==1)
		   {
			   $data->leftJoin('tbl_warehouse','tbl_route.warehouse_id','=','tbl_warehouse.id');
			   $data ->leftJoin('tbl_region','tbl_warehouse.region','=','tbl_region.id');
			  
			   $data->WhereIn('tbl_region.id',explode(",",$role->regin_id)); 
			   $data->WhereIn('tbl_route.warehouse_id',explode(",",$role->warehouse_id));  
				$data->WhereIn('tbl_route.id',explode(",",$role->route_id)); 
		   }  else{

			if($region!=0 || $warehouse!=0)
			{
			   $reg_Id=explode(",",$region);
			   $ware_Id=explode(",",$warehouse);
				
			   $rrr=explode(",",$route);
			   $data->leftJoin('tbl_warehouse','tbl_route.warehouse_id','=','tbl_warehouse.id');
			   $data ->leftJoin('tbl_region','tbl_warehouse.region','=','tbl_region.id');
				if($region!=0) 
				$data->whereIn('tbl_region.id' ,$reg_Id); 
				if($warehouse!=0) 
				$data->whereIn('tbl_route.warehouse_id' ,$ware_Id);
						  
			}
			if($route!=0)
			{
			   $rrr=explode(",",$route);
				 
				if($route!=0) 
				$data->whereIn('tbl_route.id' ,$rrr); 
					  
			} 
		   }
          
		     
			
			 $today_salesfilter=$data->count();
			  	// dd($today_salesfilter);
			if(isset($today_salesfilter))
			{
				 
			  return $today_salesfilter;
			}
		    else{ 
		      return 0 ;
			}
	 }
	 
	 public function sales_data($from_date,$to_date,$region,$warehouse,$route)
	 { 
		 $now = date('Y-m-d');
		  $data=DB::table('tbl_salesman')
		    ->select('tbl_salesman.id')
		   ->where('tbl_salesman.status','=','active');  
		   
		     if($region!=0 || $warehouse!=0)
			 {
				$reg_Id=explode(",",$region);
				$ware_Id=explode(",",$warehouse);
				$rrr=explode(",",$route);
				$data->leftJoin('tbl_warehouse','tbl_salesman.warehouse_id','=','tbl_warehouse.id');
				$data ->leftJoin('tbl_region','tbl_warehouse.region','=','tbl_region.id');
				 if($region!=0) 
				 $data->whereIn('tbl_warehouse.region' ,$reg_Id); 
				 if($warehouse!=0) 
				 $data->whereIn('tbl_salesman.warehouse_id' ,$ware_Id); 
			 }
			 if($route!=0)
			 {
				$rrr=explode(",",$route); 
			 	 if($route!=0) 
				 $data->whereIn('tbl_salesman.route_id' ,$rrr);  
			 }
			 $role=login_role_info();
			 if($role->is_route_access==1)
			 {
				//$data->leftJoin('tbl_warehouse','tbl_salesman.warehouse_id','=','tbl_warehouse.id');
				//$data ->leftJoin('tbl_region','tbl_warehouse.region','=','tbl_region.id');
				
				// $data->WhereIn('tbl_warehouse.region',explode(",",$role->regin_id)); 
				 $data->WhereIn('tbl_salesman.warehouse_id',explode(",",$role->warehouse_id));  
				  $data->WhereIn('tbl_salesman.route_id',explode(",",$role->route_id)); 
			 }  
			 $today_salesfilter=$data->count(); 
			if(isset($today_salesfilter))
			{ 
			  return $today_salesfilter;
			}
		    else{ 
		      return 0 ;
			}
	 }
	 
	  public function outlet_data($from_date,$to_date,$region,$warehouse,$route)
	 { 
		$now = date('Y-m-d');
		$data=DB::table('tbl_customer')
		->leftJoin('tbl_route','tbl_customer.route_id','=','tbl_route.id')
	  // ->select(DB::raw(tbl_customer.id))
	   ->select('tbl_customer.id')
	  ->where('tbl_customer.status','=','active') ; 
	   if($region!=0 || $warehouse!=0) 
	  {
		 $reg_Id=explode(",",$region);
		 $ware_Id=explode(",",$warehouse);
		 $rrr=explode(",",$route);
		 $data->leftJoin('tbl_warehouse','tbl_route.warehouse_id','=','tbl_warehouse.id');
		   if($region!=0) 
		  $data->whereIn('tbl_customer.region' ,$reg_Id); 
		  if($warehouse!=0) 
		  $data->whereIn('tbl_route.warehouse_id' ,$ware_Id);
				   
	  }
	  if($route!=0)
	  {
		 $rrr=explode(",",$route); 
		   if($route!=0) 
		  $data->whereIn('tbl_customer.route_id' ,$rrr);  
	  }
	  $role=login_role_info();
	  if($role->is_route_access==1)
	  {
		  $data->WhereIn('tbl_customer.region',explode(",",$role->regin_id)); 
		  $data->WhereIn('tbl_route.warehouse_id',explode(",",$role->warehouse_id));  
		   $data->WhereIn('tbl_customer.route_id',explode(",",$role->route_id)); 
	  }  

			 $today_salesfilter=$data->count();
			// dd($today_salesfilter);	 
			if(isset($today_salesfilter))
			{
				 
			  return $today_salesfilter;
			}
		    else{ 
		      return 0 ;
			}
	 }
	 
	  public function customer_data($from_date,$to_date,$region,$warehouse,$route)
	     { 
		//  $now = date('Y-m-d');
		//        $data=DB::table('tbl_customer')
		// 	   ->leftJoin('tbl_route','tbl_customer.route_id','=','tbl_route.id')
		//       ->select(DB::raw('count(tbl_customer.id)/(tbl_route.id) as all_route'))
		//      ->where('tbl_customer.status','=','active') ; 
		//       if($region!=0 || $warehouse!=0) 
		// 	 {
		// 		$reg_Id=explode(",",$region);
		// 		$ware_Id=explode(",",$warehouse);
		// 		$rrr=explode(",",$route);
		// 		$data->leftJoin('tbl_warehouse','tbl_route.warehouse_id','=','tbl_warehouse.id');
		// 	 	 if($region!=0) 
		// 		 $data->whereIn('tbl_customer.region' ,$reg_Id); 
		// 		 if($warehouse!=0) 
		// 		 $data->whereIn('tbl_route.warehouse_id' ,$ware_Id);
                 		 
		// 	 }
		// 	 if($route!=0)
		// 	 {
		// 		$rrr=explode(",",$route); 
		// 	 	 if($route!=0) 
		// 		 $data->whereIn('tbl_customer.route_id' ,$rrr);  
		// 	 }
		// 	 $role=login_role_info();
		// 	 if($role->is_route_access==1)
		// 	 {
		// 		 $data->WhereIn('tbl_customer.region',explode(",",$role->regin_id)); 
		// 		 $data->WhereIn('tbl_route.warehouse_id',explode(",",$role->warehouse_id));  
		// 		  $data->WhereIn('tbl_customer.route_id',explode(",",$role->route_id)); 
		// 	 }  
		// 	 $today_salesfilter=$data->get(); 

		$today_salesfilter = 0;
		$data=DB::table('tbl_route')
		->select('tbl_route.id')
	   ->where('tbl_route.status','=','active');
	   
	   $role=login_role_info();
	   if($role->is_route_access==1)
	   {
		   $data->leftJoin('tbl_warehouse','tbl_route.warehouse_id','=','tbl_warehouse.id');
		   $data ->leftJoin('tbl_region','tbl_warehouse.region','=','tbl_region.id');
		  
		   $data->WhereIn('tbl_region.id',explode(",",$role->regin_id)); 
		   $data->WhereIn('tbl_route.warehouse_id',explode(",",$role->warehouse_id));  
			$data->WhereIn('tbl_route.id',explode(",",$role->route_id)); 
	   }  else{

		if($region!=0 || $warehouse!=0)
		{
		   $reg_Id=explode(",",$region);
		   $ware_Id=explode(",",$warehouse);
			
		   $rrr=explode(",",$route);
		   $data->leftJoin('tbl_warehouse','tbl_route.warehouse_id','=','tbl_warehouse.id');
		   $data ->leftJoin('tbl_region','tbl_warehouse.region','=','tbl_region.id');
			if($region!=0) 
			$data->whereIn('tbl_region.id' ,$reg_Id); 
			if($warehouse!=0) 
			$data->whereIn('tbl_route.warehouse_id' ,$ware_Id);
					  
		}
		if($route!=0)
		{
		   $rrr=explode(",",$route);
			 
			if($route!=0) 
			$data->whereIn('tbl_route.id' ,$rrr); 
				  
		} 
	   } 
				$today_route=$data->count(); 

	 $datac=DB::table('tbl_customer')
		->leftJoin('tbl_route','tbl_customer.route_id','=','tbl_route.id')
	  // ->select(DB::raw(tbl_customer.id))
	   ->select('tbl_customer.id')
	  ->where('tbl_customer.status','=','active') ; 
	   if($region!=0 || $warehouse!=0) 
	  {
		 $reg_Id=explode(",",$region);
		 $ware_Id=explode(",",$warehouse);
		 $rrr=explode(",",$route);
		 $datac->leftJoin('tbl_warehouse','tbl_route.warehouse_id','=','tbl_warehouse.id');
		   if($region!=0) 
		  $datac->whereIn('tbl_customer.region' ,$reg_Id); 
		  if($warehouse!=0) 
		  $datac->whereIn('tbl_route.warehouse_id' ,$ware_Id);
				   
	  }
	  if($route!=0)
	  {
		 $rrr=explode(",",$route); 
		   if($route!=0) 
		  $datac->whereIn('tbl_customer.route_id' ,$rrr);  
	  }
	  $role=login_role_info();
	  if($role->is_route_access==1)
	  {
		  $datac->WhereIn('tbl_customer.region',explode(",",$role->regin_id)); 
		  $datac->WhereIn('tbl_route.warehouse_id',explode(",",$role->warehouse_id));  
		   $datac->WhereIn('tbl_customer.route_id',explode(",",$role->route_id)); 
	  }  

			 $today_customer=$datac->count();

			 if(isset($today_route))
			 { 
			 $today_r = $today_route;
			 }
			 else{ 
				$today_r = 0 ;
			 }

			 if(isset($today_customer))
			 { 
			 $today_c = $today_customer;
			 }
			 else{ 
				$today_c = 0 ;
			 }
			if($today_c!=0 && $today_r!=0){
			 $today_salesfilter = round($today_c / $today_r);
			} 
			
			if(isset($today_salesfilter))
			{  
			  return (float)$today_salesfilter;
			}
		    else{ 
		      return 0 ;
			}
	 } 
	 
	 public function route_completion_rate_dashboard($from_date,$to_date,$month, $region, $route)
	 {
		   $now = date('Y-m-d');
		  $year= date("Y"); 
		 $month_sale=array();
		  $total = array();
		  $final_array=array();
		   $data =DB::table('tbl_route_completion_dashboard')
		   ->leftJoin('tbl_region','tbl_route_completion_dashboard.region_id','=','tbl_region.id')
	          ->select (DB::raw('tbl_route_completion_dashboard.id as id'),
			  DB::raw('sum(tbl_route_completion_dashboard.visited_customer) AS visited_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.total_today_customer) AS total_today_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.closed_customer) AS closed_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.unplanned_customer) AS unplanned_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.sold_customer) AS sold_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.unvisited_customer) AS unvisited_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.planned_visit) AS planned_visit'),
			 'tbl_region.region_name',
			  DB::raw('YEAR(tbl_route_completion_dashboard.created_at) year, 
			  MONTHNAME(tbl_route_completion_dashboard.created_at) month')) 
			     ->groupby('year','month')
				 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
 
		   if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			  	if($region!=0) 
				$data->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$data->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
		       }
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				   $data->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				    $data->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			   }  
			   
			   $year_chart_sales=$data->get(); 
               foreach($year_chart_sales as $key =>$month_wise)
			 { 
				  $month_sale['month'][$key]=  $month_wise->id;
			     $month_sale['visited_customer'][$key] =  $month_wise->visited_customer;
			    $month_sale['total_today_customer'][$key] =  $month_wise->total_today_customer;
			    $month_sale['closed_customer'][$key] =  $month_wise->closed_customer;
			     $month_sale['sold_customer'][$key] =  $month_wise->sold_customer;
		     $month_sale['unvisited_customer'][$key] =  $month_wise->unvisited_customer;  
			  }  
			 // dd($month_sale['month']);
			    $total_completion = 0;
			   $total1 = 0;
			   
			  if(!isset($month_sale['month']))
			  {
				$month_sale['month'] = 0;
			  }
			  else{
			  foreach($month_sale['month'] as $months =>$month_name)
			{  
				//dd($month_name);
				$total_completion = ( $month_sale['visited_customer'][$months] + $month_sale['closed_customer'][$months]) * 100 / $month_sale['total_today_customer'][$months] ;
				$total1 =  number_format($total_completion,2);  
				 
				 // dd($total1);
				}
			}
		       return $total1;  
			  
	 }
	 
	  public function route_completion_rate_dashboard1($from_date,$to_date,$month, $region, $route)
	 {
		 // dd($month,$region);
		  $now = date('Y-m-d');
		  $year= date("Y"); 
		 $month_sale=array();
		  $total = array();
		  $final_array=array();
		   $data =DB::table('tbl_route_completion_dashboard')
		   ->leftJoin('tbl_region','tbl_route_completion_dashboard.region_id','=','tbl_region.id')
	          ->select (DB::raw('tbl_route_completion_dashboard.id as id'),
		     DB::raw('sum(tbl_route_completion_dashboard.visited_customer) AS visited_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.total_today_customer) AS total_today_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.closed_customer) AS closed_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.unplanned_customer) AS unplanned_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.sold_customer) AS sold_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.unvisited_customer) AS unvisited_customer'),
			 DB::raw('sum(tbl_route_completion_dashboard.planned_visit) AS planned_visit'),
			 'tbl_region.region_name',
			  DB::raw('YEAR(tbl_route_completion_dashboard.created_at) year, 
			  MONTHNAME(tbl_route_completion_dashboard.created_at) month')) 
		 ->groupby('year','month')
		 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
 
				  if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			  // $data->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				if($region!=0)
				$data->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$data->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
		       }
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				   $data->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				   	$data->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			   }
			   
			   $year_chart_sales=$data->get(); 
             foreach($year_chart_sales as $key =>$month_wise)
			 { 
				 $month_sale['month'][$key]=  $month_wise->id;
			    $month_sale['visited_customer'][$key] =  $month_wise->visited_customer;
			    $month_sale['total_today_customer'][$key] =  $month_wise->total_today_customer;
			    $month_sale['closed_customer'][$key] =  $month_wise->closed_customer;
			     $month_sale['sold_customer'][$key] =  $month_wise->sold_customer;
			     $month_sale['unvisited_customer'][$key] =  $month_wise->unvisited_customer;  
			  }  
			    $total_success = 0;
			   $total2 = 0;
			 
			  if(!isset($month_sale['month']))
			  {
				$month_sale['month'] = 0;
			  }
			  else{
		    foreach($month_sale['month'] as $months => $month_name)
			{ 
			  
				$total_success =  $month_sale['sold_customer'][$months] * 100 / ($month_sale['visited_customer'][$months] + $month_sale['closed_customer'][$months]) ;
				$total2 = number_format($total_success,2); 
			 
			} 
		}
			 
		       return $total2;  
			    
	 }
	  
	 
	  public function route_completion_rate_dashboard2($from_date,$to_date,$month, $region, $route)
	  {
		   $now = date('Y-m-d');
		  $year= date("Y"); 
		 $month_sale=array();
		  $total = array();
		  $final_array=array();
		   $data =DB::table('tbl_route_completion_dashboard')
		   ->leftJoin('tbl_region','tbl_route_completion_dashboard.region_id','=','tbl_region.id')
	          ->select (DB::raw('tbl_route_completion_dashboard.id as id'),
		 
			 DB::raw('sum(tbl_route_completion_dashboard.visited_customer) AS visited_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.total_today_customer) AS total_today_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.closed_customer) AS closed_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.unplanned_customer) AS unplanned_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.sold_customer) AS sold_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.unvisited_customer) AS unvisited_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.planned_visit) AS planned_visit'),
			 'tbl_region.region_name',
			  DB::raw('YEAR(tbl_route_completion_dashboard.created_at) year, 
			  MONTHNAME(tbl_route_completion_dashboard.created_at) month')) 
			     ->groupby('year','month')
           ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
	
		       if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			  // $data->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				if($region!=0)
				$data->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$data->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
		       }
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				   $data->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				  	$data->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			   }
			  
			  $year_chart_sales=$data->get(); 
               foreach($year_chart_sales as $key =>$month_wise)
			 { 
				 $month_sale['month'][$key]=  $month_wise->id;
			   $month_sale['visited_customer'][$key] =  $month_wise->visited_customer;
			    $month_sale['total_today_customer'][$key] =  $month_wise->total_today_customer;
			    $month_sale['closed_customer'][$key] =  $month_wise->closed_customer;
			     $month_sale['sold_customer'][$key] =  $month_wise->sold_customer;
			     $month_sale['unvisited_customer'][$key] =  $month_wise->unvisited_customer;  
			  }  
			    $total_uncompletion = 0;
			   $total3 = 0;
			 
			   if(!isset($month_sale['month']))
			  {
				$month_sale['month'] = 0;
			  }
			  else{
		    foreach($month_sale['month'] as $months => $month_name)
			{ 
			 	$total_uncompletion = $month_sale['unvisited_customer'][$months] * 100 / $month_sale['total_today_customer'][$months] ;
				$total3 = number_format($total_uncompletion,2); 
		 	      
			} 
		}
		       return $total3;  
	 }
	 
  public function drop_size_by_revenue_chart($from_date,$to_date,$month, $region, $route)
	   {
		 
		 $month_sale=array();
		  $total = array();
		   $now = date('Y-m-d');
		   $year= date("Y");  
		   $day_sale=array();
		   $final_array=array();
		   $data =DB::table('tbl_route_completion_dashboard')
		   ->leftJoin('tbl_region','tbl_route_completion_dashboard.region_id','=','tbl_region.id')
		   ->leftJoin('tbl_route_invoice_header','tbl_route_completion_dashboard.route_id','=','tbl_route_invoice_header.route_id')
		   ->Join('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id') 
		    ->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')
	          ->select (DB::raw('tbl_route_completion_dashboard.id as id'),
			  'r.warehouse_id', 
			  'tbl_route_completion_dashboard.route_id', 
			  DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS total_invoice_value'),
			  DB::raw('sum(tbl_route_completion_dashboard.visited_customer) AS visited_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.total_today_customer) AS total_today_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.closed_customer) AS closed_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.unplanned_customer) AS unplanned_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.sold_customer) AS sold_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.unvisited_customer) AS unvisited_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.planned_visit) AS planned_visit'),
			  DB::raw('YEAR(tbl_route_completion_dashboard.created_at) year, 
			  DATE(tbl_route_completion_dashboard.created_at) day')) 
			     ->groupby('year','day')
				 ->where('tbl_route_invoice_header.is_counter' ,'0')
		         ->whereYear('tbl_route_completion_dashboard.created_at', '=', $year)
		       ->whereMonth('tbl_route_completion_dashboard.created_at', '=', $month)
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]); 
			  			 
			   if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			  	if($region!=0)
				$data->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$data->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
		       }
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				   $data->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				  	$data->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			   }
 
			  $month_chart_sales=$data->get(); 
			 // dd($month_chart_sales);
			      foreach($month_chart_sales as $month_wise) 
			   {  
				$drop_by_revenue[$month_wise->day] = $month_wise->total_invoice_value / ($month_wise->visited_customer + $month_wise->closed_customer);
				$success[$month_wise->day]  =  $month_wise->sold_customer * 100 / ($month_wise->visited_customer + $month_wise->closed_customer);
				$final_revenue[$month_wise->day] =  ($month_wise->unvisited_customer / $month_wise->total_today_customer) * $success[$month_wise->day] *  $drop_by_revenue[$month_wise->day];
				//$final_revenue_total = floor($final_revenue) ; 
				//  dd($final_revenue[$month_wise->day]);
			   }    
			   // dd($month_wise);
				 
   
				$day=cal_days_in_month(CAL_GREGORIAN,$month,$year);
		   
			   if($month<=9){
					 $f_date=$year.'-0'.$month.'-01';
					 $l_date=$year.'-0'.$month.'-'.$day;
			   }else{
					 $f_date=$year.'-'.$month.'-01';
					 $l_date=$year.'-'.$month.'-'.$day;
				}   
 
			   $first_date     = date($f_date);
			   $last_date      = date($l_date);
			 
			  while($first_date <= $last_date) {
				 
					$days[] =$first_date;
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
				}  
				
		   foreach($days as $key=>$month_wise)
			  {  
				$final_revenue1   = isset($final_revenue[$month_wise]) ? $final_revenue[$month_wise] : 0;
			 	 $final_array[$key]['label']= date('d', strtotime($month_wise));
				 $final_array[$key]['y']=floor($final_revenue1);
				 }
			// dd($final_array);
			   
			 return $final_array;
	  } 
	  

           
	 
	 //Drop Size by Volume 
	 public function drop_size_by_volume_chart($from_date,$to_date,$month, $region, $route)
	 {
	   
	   $month_sale=array();
		$total = array();
		 $now = date('Y-m-d');
		 $year= date("Y");  
		 $day_sale=array();
		 $final_array=array();
		 $data =DB::table('tbl_route_completion_dashboard')
		 ->leftJoin('tbl_region','tbl_route_completion_dashboard.region_id','=','tbl_region.id')
		 ->leftJoin('tbl_route_invoice_header','tbl_route_completion_dashboard.route_id','=','tbl_route_invoice_header.route_id')
		  ->leftJoin('tbl_route_invoice_details','tbl_route_invoice_header.id','=','tbl_route_invoice_details.header_id')
		   ->leftJoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id')
		// ->Join('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id') 
		   ->leftJoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
			->select (DB::raw('tbl_route_completion_dashboard.id as id'),
			//'r.warehouse_id', 
			'tbl_route_invoice_header.route_id as in_r', 
			 'tbl_route_invoice_header.id as in_id',
			// 'tbl_material_master.material_name',
			'tbl_route_invoice_details.uom_id',
			// 'tbl_material_uom.packing_size',
			//DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS total_invoice_value'),
			DB::raw('sum(tbl_route_invoice_details.base_qty) AS base_qty'),
			DB::raw('sum(tbl_route_completion_dashboard.visited_customer) AS visited_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.total_today_customer) AS total_today_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.closed_customer) AS closed_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.unplanned_customer) AS unplanned_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.sold_customer) AS sold_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.unvisited_customer) AS unvisited_customer'),
			DB::raw('sum(tbl_route_completion_dashboard.planned_visit) AS planned_visit'),
			DB::raw('YEAR(tbl_route_completion_dashboard.created_at) year, 
			DATE(tbl_route_completion_dashboard.created_at) day')) 
			   ->groupby('year','day')
			  ->whereYear('tbl_route_completion_dashboard.created_at', '=', $year)
		    ->whereMonth('tbl_route_completion_dashboard.created_at', '=', $month) 
		   ->where('tbl_route_invoice_header.is_counter' ,'=', '0')
		 //  ->where('tbl_material_uom.uom_id',2)
		   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]); 
						 
			 if($region!=0 || $route!=0)
			 {
			 $reg_Id=explode(",",$region);
			 $rout_Id=explode(",",$route);
				if($region!=0)
			  $data->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
			  if($route!=0)
			  $data->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
			 }
			 $role=login_role_info();
			 if($role->is_route_access==1)
			 {
				 $data->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				   $data->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			 }

			$month_chart_sales=$data->get();  
		   // dd($month_chart_sales);
		   foreach($month_chart_sales as $month_wise) 
		   {  
			//$base_q[$month_wise->day] = $month_wise->base_qty / $month_wise->packing_size ;
			
			$drop_by_valume[$month_wise->day] = $month_wise->base_qty / ($month_wise->visited_customer + $month_wise->closed_customer);
			$success[$month_wise->day]  =  $month_wise->sold_customer * 100 / ($month_wise->visited_customer + $month_wise->closed_customer);
			$final_valume[$month_wise->day] =  ($month_wise->unvisited_customer / $month_wise->total_today_customer) * $success[$month_wise->day] *  $drop_by_valume[$month_wise->day];
		 
		   }    
		  // dd($month_wise->base_qty);
		  // dd($final_valume[$month_wise->day]);

			$day=cal_days_in_month(CAL_GREGORIAN,$month,$year);
	   
		   if($month<=9){
				 $f_date=$year.'-0'.$month.'-01';
				 $l_date=$year.'-0'.$month.'-'.$day;
		   }else{
				 $f_date=$year.'-'.$month.'-01';
				 $l_date=$year.'-'.$month.'-'.$day;
			}   

		   $first_date     = date($f_date);
		   $last_date      = date($l_date);
		 
		  while($first_date <= $last_date) {
			 
				$days[] =$first_date;
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
			}  
			
	   foreach($days as $key=>$month_wise)
		  {  
			$final_valume1   = isset($final_valume[$month_wise]) ? $final_valume[$month_wise] : 0;
			  $final_array[$key]['label']= date('d', strtotime($month_wise));
			 $final_array[$key]['y']=floor($final_valume1);
			 }
		 // dd($final_array);
		   
		 return $final_array;
  } 
    
	  public function sales_route_year_chart_dashboard($year,$routes,$region,$warehouse,$route,$flag)
	      {
			  
			  if($flag==1){
		  $month_sale=array();
		  $final_array=array();
		   $year_chart =DB::table('tbl_route_invoice_header')
		     ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_header.created_at) year, MONTHNAME(tbl_route_invoice_header.created_at) month'))
			  ->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			  ->where('tbl_route_invoice_header.is_counter' ,'0')
			 ->where('tbl_route_invoice_header.route_id' ,$routes)
			  ->whereYear('tbl_route_invoice_header.created_at', '=', $year)
			  ->groupby('year','month');
			  
			  if($region!=0 || $warehouse!=0)
			  {
				  $reg_Id=explode(",",$region);
				  $ware_Id=explode(",",$warehouse);
				    if($region!=0)
				   $year_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				   if($warehouse!=0)
				   $year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
			  }
  
			 if($route!=0)
			  { 
				  $rou_Id=explode(",",$route);
				   if($route!=0)
				  $year_chart->whereIn('tbl_route_invoice_header.route_id' ,$rou_Id);		
			  }

			  $role=login_role_info();
			  if($role->is_route_access==1)
			  {
				  $year_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				  $year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
				   $year_chart->WhereIn('tbl_route_invoice_header.route_id',explode(",",$role->route_id)); 
			  }
  
			$region_sales=$year_chart->get();
 
			 foreach($region_sales as $month_wise)
			 {
				$month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			 }
			
			 $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
		}else{
			$month_sale=array();
			$final_array=array();
			 $year_chart =DB::table('tbl_route_invoice_header') 
	         	->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS today_sales'),
				DB::raw('YEAR(tbl_route_invoice_header.created_at) year, MONTHNAME(tbl_route_invoice_header.created_at) month'))
				  ->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
				  ->where('tbl_route_invoice_header.is_counter' ,'0')
				->whereYear('tbl_route_invoice_header.created_at', '=', $year)
				->groupby('year','month');
				
				if($region!=0 || $warehouse!=0)
				{
					$reg_Id=explode(",",$region);
					$ware_Id=explode(",",$warehouse);
					//$year_chart->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');;
					 if($region!=0)
					 $year_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					 if($warehouse!=0)
					 $year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
	
			   if($route!=0)
				{
					 
					$rou_Id=explode(",",$route);
					//$year_chart->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
					if($route!=0)
					$year_chart->whereIn('tbl_route_invoice_header.route_id' ,$rou_Id);		
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$year_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $year_chart->WhereIn('tbl_route_invoice_header.route_id',explode(",",$role->route_id)); 
				}
			 
			  $region_sales=$year_chart->get();
			 
			   foreach($region_sales as $month_wise)
			   {
				  $month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			   }
			  
			   $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
			  foreach($month as $key=> $month_name)
			  {
				  $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				  $final_array[$key]['label']=$month_name;
				  $final_array[$key]['y']=$total_sales;
			  }
 
		}

            return $final_array;
			 
	 }
	 
  
	  public function fetch_total_route_dashboard($from_date,$to_date,$region,$warehouse,$route)
           { 
		    $route_sales=array();
		   $routes =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
	    	foreach($routes as $route_data){ 
                $route_wise_sales =DB::table('tbl_route_invoice_header')
				->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS route_wise_sales'))
				 ->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
				  ->where('tbl_route_invoice_header.route_id' ,$route_data->id)
				 ->where('tbl_route_invoice_header.is_counter' ,'=', '0')
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
				
				if($region!=0 || $warehouse!=0)
				{
					$reg_Id=explode(",",$region);
					$ware_Id=explode(",",$warehouse);
					  if($region!=0)
					 $route_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					 if($warehouse!=0)
					 $route_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
	
			   if($route!=0)
				{
				    $rou_Id=explode(",",$route);
				 	if($route!=0)
					$route_wise_sales->whereIn('tbl_route_invoice_header.route_id' ,$rou_Id);		
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$route_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$route_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $route_wise_sales->WhereIn('tbl_route_invoice_header.route_id',explode(",",$role->route_id)); 
				}
	 
				 
			    $route_wise_salesa=$route_wise_sales->get()->first();	
			     if(isset($route_wise_sales))	 
			     $sales = $route_wise_salesa->route_wise_sales;
			     else 
				$sales = 0 ;
				
				$route_sales[$route_data->id]['total_sales']=(float) $sales;
				
 				$brand_wise_collection =DB::table('tbl_route_collection_details')
				->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS brand_wise_collection'))
				->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id')
				->Join('tbl_route_invoice_header', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_collection_details.header_id')
				 ->where('tbl_route_invoice_header.route_id' ,$route_data->id)
				 ->where('tbl_route_invoice_header.is_counter' ,'0')
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			  if($region!=0 || $warehouse!=0)
				{
					$reg_Id=explode(",",$region);
					$ware_Id=explode(",",$warehouse);
				 	 if($region!=0)
					 $brand_wise_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
					 if($warehouse!=0)
					 $brand_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
				}
	
			   if($route!=0)
				{
				 	$rou_Id=explode(",",$route);
				 	if($route!=0)
					$brand_wise_collection->whereIn('tbl_route_collection_header.route_id' ,$rou_Id);		
				} 
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$brand_wise_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
					$brand_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $brand_wise_collection->WhereIn('tbl_route_collection_header.route_id',explode(",",$role->route_id)); 
				}
	 
			
			    $brand_wise_collectiona=$brand_wise_collection->get()->first();	
				if(isset($brand_wise_collectiona))	 
			     $collection = $brand_wise_collectiona->brand_wise_collection;
			     else 
				$collection = 0 ;
				

				$route_sales[$route_data->id]['total_collection']=(float)$collection;

				$route_wise_return =DB::table('tbl_return_sales_details')
				->select(DB::raw('sum(tbl_return_sales_details.total) AS route_wise_return'))
				->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id')
			 	->where('tbl_return_sales_details.material_id' ,$route_data->id)
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);

				  if($region!=0 || $warehouse!=0)
				{
					$reg_Id=explode(",",$region);
					$ware_Id=explode(",",$warehouse);
					  if($region!=0)
					 $route_wise_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
					 if($warehouse!=0)
					 $route_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
				}
	
			   if($route!=0)
				{
					 
					$rou_Id=explode(",",$route);
				 		if($route!=0)
					$route_wise_return->whereIn('tbl_return_sales_header.route_id' ,$rou_Id);		
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$route_wise_return->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 
					$route_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $route_wise_return->WhereIn('tbl_return_sales_header.route_id',explode(",",$role->route_id)); 
				}
			
			    $route_wise_returna=$route_wise_return->get()->first();	
				if(isset($route_wise_returna))	 
			     $returns = $route_wise_returna->route_wise_return;
			     else 
				$returns = 0 ;
				

				$brand_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
				->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS brand_wise_exchange'))
			    ->leftJoin('tbl_route_exchange_header', 'tbl_route_exchange_invoice_details.header_id', '=', 'tbl_route_exchange_header.id')
			    ->leftJoin('tbl_route', 'tbl_route_exchange_header.route_id', '=', 'tbl_route.id')
			    ->where('tbl_route.id' ,$route_data->id)
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
				->get()->first();
				
				$material_group_sales[$route_data->id]['total_exchange']=(float)$brand_wise_exchange->brand_wise_exchange;
				$route_sales[$route_data->id]['total_return']=(float)$returns;
			    $route_sales[$route_data->id]['route_name']=$route_data->route_name;
			    $route_sales[$route_data->id]['id']=$route_data->id;
				

		 }

		 $price = array_column($route_sales, 'total_sales');
		 array_multisort($price, SORT_DESC, $route_sales); 

		 $html =""; 
         foreach($route_sales as $key => $route_details){

			$html .= "<tr class='route_sales' brand_id='".$route_details['id']."' route_name='".$route_details['route_name']."'>
						<td class='font-weight-bold  text-left fontsize'>".(isset($route_details['route_name'])? ucfirst($route_details['route_name']) :'-')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_sales']) && $route_details['total_sales']>0 ? number_format($route_details['total_sales']):'0')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_collection']) && $route_details['total_collection']>0 ? number_format($route_details['total_collection']):'0')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_return']) && $route_details['total_return']>0 ? number_format($route_details['total_return']):'0')."</td> 
			         </tr>";

		 }
		 $return['html'] = $html;
        echo json_encode($return);die; 
		   
	 } 
	 
	   public function sales_salesman_year_chart_dashboard($year,$salesman,$region,$warehouse,$route,$all_salesman,$flag)
			{
			 
		if($flag==1){
		  $month_sale=array();
		  $final_array=array();
		   $year_chart =DB::table('tbl_route_invoice_header')
		       ->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
	          ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_header.created_at) year, MONTHNAME(tbl_route_invoice_header.created_at) month'))
			  ->where('tbl_route_invoice_header.is_counter' ,'0')
			   ->where('tbl_route_invoice_header.salesman_id' ,$salesman)
			  ->whereYear('tbl_route_invoice_header.created_at', '=', $year)
			  ->groupby('year','month');
			   
			 
			$region_sales=$year_chart->get();
			
			 foreach($region_sales as $month_wise)
			 {
				$month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			 }
			$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
			
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
		}else{
			$month_sale=array();
			$final_array=array();
			 $year_chart =DB::table('tbl_route_invoice_header')
			   ->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
	         	->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS today_sales'),
				DB::raw('YEAR(tbl_route_invoice_header.created_at) year, MONTHNAME(tbl_route_invoice_header.created_at) month'))
				->where('tbl_route_invoice_header.is_counter' ,'0')
				->whereYear('tbl_route_invoice_header.created_at', '=', $year)
				->groupby('year','month');
				
				if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
			    if($region!=0)
				 $year_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				 if($route!=0)
				 $year_chart->whereIn('tbl_route_invoice_header.route_id' ,$rout_Id);	
				}

				if($warehouse!=0)
				{
				$war_Id=explode(",",$warehouse);
			   
					if($warehouse!=0)
				 $year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$war_Id);
				
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$year_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $year_chart->WhereIn('tbl_route_invoice_header.route_id',explode(",",$role->route_id)); 
				}
			 
			  $region_sales=$year_chart->get();
			 
			   foreach($region_sales as $month_wise)
			   {
				  $month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			   }
			 
			 $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
				
			  foreach($month as $key=> $month_name)
			  {
				  $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				  $final_array[$key]['label']=$month_name;
				  $final_array[$key]['y']=$total_sales;
				 
			  }
 
		}
		 
           return $final_array;
	 }
	     
	 public function fetch_total_salesman_dashboard($from_date,$to_date,$region,$warehouse,$route,$all_salesman)
         { 
		       $salesman_sales=array();
		      $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  	  foreach($salesman as $salesman_data){
		 		
                $brand_wise_sales =DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_region', 'tbl_route_invoice_header.region_id','=','tbl_region.id')
				->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id','=','tbl_route.id')
				->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id','=','tbl_warehouse.id')
				->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id','=','tbl_salesman.id') 
				->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS brand_wise_sales'))
				  ->where('tbl_route_invoice_header.salesman_id' ,$salesman_data->id)
				 ->where('tbl_route_invoice_header.is_counter' ,'=', '0')
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
				if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
			     if($region!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				 if($route!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.route_id' ,$rout_Id);	
				}

				if($warehouse!=0 || $all_salesman!=0)
				{
				$war_Id=explode(",",$warehouse);
				$sal_Id=explode(",",$all_salesman);
			  	 if($warehouse!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$war_Id);
				 if($all_salesman!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$sal_Id);	
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $brand_wise_sales->WhereIn('tbl_route_invoice_header.route_id',explode(",",$role->route_id)); 
				}
			    $brand_wise_salesa=$brand_wise_sales->get()->first();	
			 	if(isset($brand_wise_salesa))	 
			     $sales = $brand_wise_salesa->brand_wise_sales;
			     else 
				$sales = 0 ;
				
				$salesman_sales[$salesman_data->id]['total_sales']=(float) $sales;
			   
			   $brand_wise_collection =DB::table('tbl_route_collection_details')
				->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS brand_wise_collection'))
				->Join('tbl_route_invoice_header', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_collection_details.header_id')
				 ->where('tbl_route_invoice_header.salesman_id' ,$salesman_data->id)
				 ->where('tbl_route_invoice_header.is_counter' ,'0')
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
				if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
			  	 if($region!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				 if($route!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.route_id' ,$rout_Id);	
				}

				if($warehouse!=0 || $all_salesman!=0)
				{
				$war_Id=explode(",",$warehouse);
				$sal_Id=explode(",",$all_salesman);
			  	 if($warehouse!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$war_Id);
				 if($all_salesman!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$sal_Id);	
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $brand_wise_sales->WhereIn('tbl_route_invoice_header.route_id',explode(",",$role->route_id)); 
				}
				 
			    $brand_wise_collectiona=$brand_wise_collection->get()->first();	
				if(isset($brand_wise_collectiona))	 
			     $collection = $brand_wise_collectiona->brand_wise_collection;
			     else 
				$collection = 0 ;
				

				$salesman_sales[$salesman_data->id]['total_collection']=(float)$collection;

				$brand_wise_return =DB::table('tbl_return_sales_details')
				->select(DB::raw('sum(tbl_return_sales_details.total) AS brand_wise_return'))
				->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id')
			 	->where('tbl_return_sales_details.material_id' ,$salesman_data->id)
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
				if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
			   	 if($region!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				 if($route!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.route_id' ,$rout_Id);	
				}

				if($warehouse!=0 || $all_salesman!=0)
				{
				$war_Id=explode(",",$warehouse);
				$sal_Id=explode(",",$all_salesman);
			  	 if($warehouse!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$war_Id);
				 if($all_salesman!=0)
				 $brand_wise_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$sal_Id);	
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					 $brand_wise_sales->WhereIn('tbl_route_invoice_header.route_id',explode(",",$role->route_id)); 
				}
  
			    $brand_wise_returna=$brand_wise_return->get()->first();	
				if(isset($brand_wise_returna))	 
			     $returns = $brand_wise_returna->brand_wise_return;
			     else 
				$returns = 0 ;
				 
				$brand_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
				->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS brand_wise_exchange'))
				 ->where('tbl_route_exchange_invoice_details.material_id' ,$salesman_data->id)
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
				->get()->first();
				
				$material_group_sales[$salesman_data->id]['total_exchange']=(float)$brand_wise_exchange->brand_wise_exchange;
				$salesman_sales[$salesman_data->id]['total_return']=(float)$returns;
			    $salesman_sales[$salesman_data->id]['salesman_name']=$salesman_data->salesman_name;
			    $salesman_sales[$salesman_data->id]['id']=$salesman_data->id;
				

		 }

		 $price = array_column($salesman_sales, 'total_sales');
		 array_multisort($price, SORT_DESC, $salesman_sales); 

		 $html =""; 
         foreach($salesman_sales as $key => $route_details){

			$html .= "<tr class='salesman_sales' salesman_ids='".$route_details['id']."' salesman_name='".$route_details['salesman_name']."'>
						<td class='font-weight-bold  text-left fontsize'>".(isset($route_details['salesman_name'])? ucfirst($route_details['salesman_name']) :'-')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_sales']) && $route_details['total_sales']>0 ? number_format($route_details['total_sales']):'0')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_collection']) && $route_details['total_collection']>0 ? number_format($route_details['total_collection']):'0')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_return']) && $route_details['total_return']>0 ? number_format($route_details['total_return']):'0')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_exchange']) && $route_details['total_exchange']>0 ? number_format($route_details['total_exchange']):'0')."</td> 
			         </tr>";

		 } 
		 $return['html'] = $html;
        echo json_encode($return);die; 
		
		   }
		   
	//Route Expense Chart  Start
	 
	public function route_expense_year_chart_dashboard($year,$route_expense,$region,$warehouse,$route,$flag)
			{
		if($flag==1){
		  $month_sale=array();
		  $finals_array=array();
		   $year_chart =DB::table('tbl_route_expenses')
		        ->leftJoin('tbl_route', 'tbl_route_expenses.route_id', '=', 'tbl_route.id')
				->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
				->Join('tbl_warehouse as w', 'tbl_route_expenses.warehouse_id', '=', 'w.id')
				->leftJoin('tbl_region', 'w.region', '=', 'tbl_region.id')
	          ->select(DB::raw('sum(tbl_route_expenses.expense_amount) AS today_sales'),
			  DB::raw('YEAR(tbl_route_expenses.created_at) year, MONTHNAME(tbl_route_expenses.created_at) month'))
			  ->where('tbl_route_expenses.route_id' ,$route_expense)
			  ->whereYear('tbl_route_expenses.created_at', '=', $year)
			  ->groupby('year','month');
			  
			  if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			 	if($region!=0)
				$year_chart->whereIn('w.region' ,$reg_Id);
				if($route!=0)
				$year_chart->whereIn('tbl_route_expenses.route_id' ,$rout_Id);	
		       }

			   if($warehouse!=0) 
			   {
			   $ware_Id=explode(",",$warehouse);
			   
				   $year_chart->whereIn('tbl_route_expenses.warehouse_id' ,$ware_Id);	
			   }
			   $role=login_role_info();
				if($role->is_route_access==1)
				{
					$year_chart->WhereIn('w.region',explode(",",$role->regin_id)); 
					$year_chart->WhereIn('tbl_route_expenses.warehouse_id',explode(",",$role->warehouse_id));  
					 $year_chart->WhereIn('tbl_route_expenses.route_id',explode(",",$role->route_id)); 
				}

			$region_sales=$year_chart->get();
		 foreach($region_sales as $month_wise)
			{
			   $month_sales[$month_wise->month]= (int)$month_wise->today_sales;
			}
		   $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		   foreach($month as $keys=> $month_names)
		   { 
			   $total_saless   = isset($month_sales[$month_names]) ? $month_sales[$month_names] : 0;
			   $finals_array[$keys]['label']=$month_names;
			   $finals_array[$keys]['y']=$total_saless;
			   }
		}else{ 
			$month_sale=array();
			$final_array=array();
			 $year_chart =DB::table('tbl_route_expenses')
			 ->leftJoin('tbl_route', 'tbl_route_expenses.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
			 ->Join('tbl_warehouse as w', 'tbl_route_expenses.warehouse_id', '=', 'w.id')
			 ->leftJoin('tbl_region', 'w.region', '=', 'tbl_region.id')
	         	->select(DB::raw('sum(tbl_route_expenses.expense_amount) AS today_sales'),
				DB::raw('YEAR(tbl_route_expenses.created_at) year, MONTHNAME(tbl_route_expenses.created_at) month'))
				->whereYear('tbl_route_expenses.created_at', '=', $year)
				->groupby('year','month');
				  
		 if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			 	if($region!=0)
				$year_chart->whereIn('w.region' ,$reg_Id);
				if($route!=0)
				$year_chart->whereIn('tbl_route_expenses.route_id' ,$rout_Id);	
		       }

			   if($warehouse!=0) 
			   {
			   $ware_Id=explode(",",$warehouse);
			   
				   $year_chart->whereIn('tbl_route_expenses.warehouse_id' ,$ware_Id);	
			   }
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				   $year_chart->WhereIn('w.region',explode(",",$role->regin_id)); 
				   $year_chart->WhereIn('tbl_route_expenses.warehouse_id',explode(",",$role->warehouse_id));  
					$year_chart->WhereIn('tbl_route_expenses.route_id',explode(",",$role->route_id)); 
			   }

			  $region_sales=$year_chart->get();
 			   foreach($region_sales as $month_wise)
			   {
				  $month_sales[$month_wise->month]= (int)$month_wise->today_sales;
			   }
			  	$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
			  foreach($month as $keys=> $month_names)
			  { 
				  $total_saless   = isset($month_sales[$month_names]) ? $month_sales[$month_names] : 0;
				  $finals_array[$keys]['label']=$month_names;
				  $finals_array[$keys]['y']=$total_saless;
			  }
 
		}
		     return $finals_array;
 
	 }
	    

	 public function fetch_total_route_expense_dashboard($from_date,$to_date,$region,$warehouse,$route)
         { 
		       $route_expense_s=array();
		      $route_expense =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  	  foreach($route_expense as $route_expense_data){
		 		    
                $route_expense_sales =DB::table('tbl_route_expenses')
				->select(DB::raw('sum(tbl_route_expenses.expense_amount) AS route_expense_sales'))
				   ->leftJoin('tbl_route', 'tbl_route_expenses.route_id', '=', 'tbl_route.id')
				   ->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
				   ->Join('tbl_warehouse as w', 'tbl_route_expenses.warehouse_id', '=', 'w.id')
				   ->leftJoin('tbl_region', 'w.region', '=', 'tbl_region.id')
				  ->where('tbl_route_expenses.route_id' ,$route_expense_data->id)
				 	->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_expenses.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			
		if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			 	if($region!=0)
				$route_expense_sales->whereIn('w.region' ,$reg_Id);
				if($route!=0)
				$route_expense_sales->whereIn('tbl_route_expenses.route_id' ,$rout_Id);	
		       }

			   if($warehouse!=0) 
			   {
			   $ware_Id=explode(",",$warehouse);
			   
				   $route_expense_sales->whereIn('tbl_route_expenses.warehouse_id' ,$ware_Id);	
			   }
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				   $route_expense_sales->WhereIn('w.region',explode(",",$role->regin_id)); 
				   $route_expense_sales->WhereIn('tbl_route_expenses.warehouse_id',explode(",",$role->warehouse_id));  
					$route_expense_sales->WhereIn('tbl_route_expenses.route_id',explode(",",$role->route_id)); 
			   }
				  
			      $route_expense_salesa=$route_expense_sales->get()->first();	
			 	if(isset($route_expense_salesa))	 
			     $sales = $route_expense_salesa->route_expense_sales;
			     else 
				$sales = 0 ;
				
				$route_expense_s[$route_expense_data->id]['total_sales']=(float) $sales;  
			    $route_expense_s[$route_expense_data->id]['route_expense_name']=$route_expense_data->route_name;
			    $route_expense_s[$route_expense_data->id]['id']=$route_expense_data->id;
				 
		 }

		 $price = array_column($route_expense_s, 'total_sales');
		 array_multisort($price, SORT_DESC, $route_expense_s); 

		 $html =""; 
         foreach($route_expense_s as $key => $route_details){

			$html .= "<tr class='route_expense_s' r_expense_ids='".$route_details['id']."' route_expense_name='".$route_details['route_expense_name']."'>
						<td class='font-weight-bold  text-left fontsize'>".(isset($route_details['route_expense_name'])? ucfirst($route_details['route_expense_name']) :'-')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_sales']) && $route_details['total_sales']>0 ? number_format($route_details['total_sales']):'0')."</td> 
						    </tr>";

		    }
		 $return['html'] = $html;
        echo json_encode($return);die; 
		
		   }  
	 // Route Expense End
	 
	 
	   
	  public function monthly_comparison_trend_graph_function($month, $region,$warehouse, $route)
	     { 
		   $now = date('Y-m-d');
		   $year= date("Y");  
		   $day_sale=array();
		   $final_array=array();
		   $data =DB::table('tbl_route_completion_dashboard')
		   ->leftJoin('tbl_region','tbl_route_completion_dashboard.region_id','=','tbl_region.id')
		   ->Join('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id') 
		    ->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')
	          ->select (DB::raw('tbl_route_completion_dashboard.id as id'),
			  'r.warehouse_id',
			  DB::raw('sum(tbl_route_completion_dashboard.visited_customer) AS visited_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.total_today_customer) AS total_today_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.closed_customer) AS closed_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.unplanned_customer) AS unplanned_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.sold_customer) AS sold_customer'),
			  DB::raw('sum(tbl_route_completion_dashboard.unvisited_customer) AS unvisited_customer'),
			  DB::raw('YEAR(tbl_route_completion_dashboard.created_at) year, 
			  DATE(tbl_route_completion_dashboard.created_at) day')) 
			    ->groupby('year','day')
		        ->whereYear('tbl_route_completion_dashboard.created_at', '=', $year)
		      ->whereMonth('tbl_route_completion_dashboard.created_at', '=', $month);
			 
			   if($region!=0 || $route!=0)
		       {
			   $reg_Id=explode(",",$region);
			   $rout_Id=explode(",",$route);
			  	if($region!=0)
				$data->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$data->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
		       }

			   if($warehouse!=0) 
			   {
			   $ware_Id=explode(",",$warehouse);
			   
				   $data->whereIn('r.warehouse_id' ,$ware_Id);	
			   }  
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				   $data->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				   $data->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
					$data->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			   }
			
			  $month_chart_sales=$data->get(); 
		   foreach($month_chart_sales as $month_wise) 
			   {  
			   
			      $completion[$month_wise->day] = ($month_wise->visited_customer + $month_wise->closed_customer) * 100 / $month_wise->total_today_customer;
			      $incomplection[$month_wise->day]  =  $month_wise->unvisited_customer * 100 / $month_wise->total_today_customer;
			      $success[$month_wise->day]  =  $month_wise->sold_customer * 100 / ($month_wise->visited_customer + $month_wise->closed_customer);
			     
			   }
  
	           $day=cal_days_in_month(CAL_GREGORIAN,$month,$year);
          
		      if($month<=9){
					$f_date=$year.'-0'.$month.'-01';
					$l_date=$year.'-0'.$month.'-'.$day;
              }else{
					$f_date=$year.'-'.$month.'-01';
					$l_date=$year.'-'.$month.'-'.$day;
               }   

              $first_date     = date($f_date);
			  $last_date      = date($l_date);
			
             while($first_date <= $last_date) {
				
				   $days[] =$first_date;
				   $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
               }  
			   
          foreach($days as $key=>$month_wise)
			 {  
			   $completion1   = isset($completion[$month_wise]) ? $completion[$month_wise] : 0;
			   $incomplection1   = isset($incomplection[$month_wise]) ? $incomplection[$month_wise] : 0;
			   $success1   = isset($success[$month_wise]) ? $success[$month_wise] : 0;
				$final_completion[$key]['label']= date('d', strtotime($month_wise));
				$final_completion[$key]['y']=floor($completion1);
				$final_incompletion[$key]['label']= date('d', strtotime($month_wise));
				$final_incompletion[$key]['y']=floor($incomplection1);
				$final_success[$key]['label']= date('d', strtotime($month_wise));
				$final_success[$key]['y']=floor($success1);
  		    }
		    $final_array[0]=$final_completion; 
		    $final_array[1]=$final_success;
			$final_array[2]=$final_incompletion;
			  
	 	   return $final_array;
	 } 
	 
	 // Route Efficency Overview
   public function fetch_route_efficency_overview($from_date,$to_date,$region,$warehouse,$route)
	 { 
	  	$now = date('Y-m-d');
		$year= date("Y"); 
		$month= date("m"); 
		$route_sales=array(); 
		$fetch_data_query =DB::table('tbl_route_completion_dashboard')
		->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
		->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
		//->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
		//->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
	//	->leftJoin('tbl_route_invoice_header','tbl_route_completion_dashboard.route_id','=','tbl_route_invoice_header.route_id')
		 ->select (DB::raw('tbl_route_completion_dashboard.id as id'),
		'tbl_route_completion_dashboard.route_id',
		'r.route_name',
		'tbl_warehouse.warehouse_name',
		//DB::raw('count(tbl_route_visit_plan_details.customer_id) as customer_count'),
		//DB::raw('count(tbl_route_invoice_header.route_id) as total_in_count'),
		'tbl_route_completion_dashboard.unplanned_customer',
		'tbl_route_completion_dashboard.visited_customer',
		'tbl_route_completion_dashboard.total_today_customer',
		'tbl_route_completion_dashboard.closed_customer',
		'tbl_route_completion_dashboard.sold_customer',
		'tbl_route_completion_dashboard.unvisited_customer',  
		'tbl_route_completion_dashboard.planned_visit'

		) 
		 	->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
		
		if($region!=0 || $route!=0)
			{
			$reg_Id=explode(",",$region);
			$rout_Id=explode(",",$route);
			// $data->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				if($region!=0)
				$fetch_data_query->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$fetch_data_query->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
			}
			if($warehouse!=0) 
			{
			$ware_Id=explode(",",$warehouse);
			
				$fetch_data_query->whereIn('r.warehouse_id' ,$ware_Id);	
			}
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$fetch_data_query->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				$fetch_data_query->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				 $fetch_data_query->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			}
			 
			$fetch_data1 = $fetch_data_query->groupby('tbl_route_completion_dashboard.route_id')->get();
     // dd($fetch_data1);
	 $fetch_data_visit_plan =DB::table('tbl_route_completion_dashboard')
		->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
		->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
		->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
		->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
	//	->leftJoin('tbl_route_invoice_header','tbl_route_completion_dashboard.route_id','=','tbl_route_invoice_header.route_id')
		 ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
		 'r.route_name',
		 'tbl_route_completion_dashboard.route_id',
		DB::raw('count(tbl_route_visit_plan_details.customer_id) as customer_count') 
		) 
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
		
		if($region!=0 || $route!=0)
			{
			$reg_Id=explode(",",$region);
			$rout_Id=explode(",",$route);
			// $data->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				if($region!=0)
				$fetch_data_visit_plan->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$fetch_data_visit_plan->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
			}
			if($warehouse!=0) 
			{
			$ware_Id=explode(",",$warehouse);
			
				$fetch_data_visit_plan->whereIn('r.warehouse_id' ,$ware_Id);	
			}
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$fetch_data_visit_plan->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				$fetch_data_visit_plan->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				 $fetch_data_visit_plan->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			}
			 
	 $fetch_data_visit = $fetch_data_visit_plan->groupby('tbl_route_visit_plan_header.route_id')->get();

	 $fetch_data_visit_plan_day_mon =DB::table('tbl_route_completion_dashboard')
		->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
		->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
		->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
		->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
 	 ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
		 'tbl_route_visit_plan_details.header_id',
		 'tbl_route_visit_plan_header.route_id as visit_plan',
		 'tbl_route_completion_dashboard.route_id',
		 'r.route_name',
		 DB::raw('sum(case when mon = "1" then 1 else 0 end) as customer_day_mon') )
	 	//DB::raw('sum(tbl_route_visit_plan_details.mon) as customer_day_mon')) 
		//->where('tbl_route_visit_plan_details.mon', '=', '1')
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
		
		if($region!=0 || $route!=0)
			{
			$reg_Id=explode(",",$region);
			$rout_Id=explode(",",$route);
		 	if($region!=0)
				$fetch_data_visit_plan_day_mon->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$fetch_data_visit_plan_day_mon->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
			}
			if($warehouse!=0) 
			{
			$ware_Id=explode(",",$warehouse);
			
				$fetch_data_visit_plan_day_mon->whereIn('r.warehouse_id' ,$ware_Id);	
			}
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$fetch_data_visit_plan_day_mon->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				$fetch_data_visit_plan_day_mon->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				 $fetch_data_visit_plan_day_mon->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			}
			 
			$fetch_data_visit_day_mon = $fetch_data_visit_plan_day_mon->groupby('tbl_route_visit_plan_header.route_id')->get();

			$fetch_data_visit_plan_day_tue =DB::table('tbl_route_completion_dashboard')
			->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
			->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
			->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
			->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
		  ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
			 'tbl_route_visit_plan_details.header_id',
			 'tbl_route_visit_plan_header.route_id as visit_plan',
		 'tbl_route_completion_dashboard.route_id',
			 'r.route_name',
			 DB::raw('sum(case when tue = "1" then 1 else 0 end) as customer_day_tue') 
			// DB::raw('sum(tbl_route_visit_plan_details.tue) as customer_day_tue') 
			) 
			//->where('tbl_route_visit_plan_details.tue', '=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			
			if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
				 if($region!=0)
					$fetch_data_visit_plan_day_tue->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
					if($route!=0)
					$fetch_data_visit_plan_day_tue->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
				}
				if($warehouse!=0) 
				{
				$ware_Id=explode(",",$warehouse);
				
					$fetch_data_visit_plan_day_tue->whereIn('r.warehouse_id' ,$ware_Id);	
				}
				$role=login_role_info();
			if($role->is_route_access==1)
			{
				$fetch_data_visit_plan_day_tue->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				$fetch_data_visit_plan_day_tue->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				 $fetch_data_visit_plan_day_tue->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			}
				 
				$fetch_data_visit_day_tue = $fetch_data_visit_plan_day_tue->groupby('tbl_route_visit_plan_header.route_id')->get();

	 $fetch_data_visit_plan_day_wed =DB::table('tbl_route_completion_dashboard')
			->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
			->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
			->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
			->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
			//->where('tbl_route_visit_plan_details.wed', '=', '1')
		  ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
			 'tbl_route_visit_plan_details.header_id',
			 'tbl_route_visit_plan_header.route_id as visit_plan',
		 'tbl_route_completion_dashboard.route_id',
			 'r.route_name',
			 DB::raw('sum(case when wed = "1" then 1 else 0 end) as customer_day_wed') 
			) 
			// ->addSelect(DB::raw('sum(case when status = "completed" then 1 else 0 end) as completed_orders_count'))
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			
			if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
				 if($region!=0)
					$fetch_data_visit_plan_day_wed->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
					if($route!=0)
					$fetch_data_visit_plan_day_wed->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
				}
				if($warehouse!=0) 
				{
				$ware_Id=explode(",",$warehouse);
				
					$fetch_data_visit_plan_day_wed->whereIn('r.warehouse_id' ,$ware_Id);	
				}
				$role=login_role_info();
			if($role->is_route_access==1)
			{
				$fetch_data_visit_plan_day_wed->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				$fetch_data_visit_plan_day_wed->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				 $fetch_data_visit_plan_day_wed->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			}
				 
				$fetch_data_visit_day_wed = $fetch_data_visit_plan_day_wed->groupby('tbl_route_visit_plan_header.route_id')->get();
				  
		 	$fetch_data_visit_plan_day_thu =DB::table('tbl_route_completion_dashboard')
			->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
			->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
			->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
			->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
		  ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
			 'tbl_route_visit_plan_details.header_id',
			 'tbl_route_visit_plan_header.route_id as visit_plan',
		 'tbl_route_completion_dashboard.route_id',
			 'r.route_name',
			 DB::raw('sum(case when thu = "1" then 1 else 0 end) as customer_day_thu') 
			// DB::raw('ifnull(sum(tbl_route_visit_plan_details.thu),0) as customer_day_thu') 
			) 
			//('ifnull(sum(amount),0) as amount')
			//->where('tbl_route_visit_plan_details.thu', '=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			
			if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
				 if($region!=0)
					$fetch_data_visit_plan_day_thu->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
					if($route!=0)
					$fetch_data_visit_plan_day_thu->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
				}
				if($warehouse!=0) 
				{
				$ware_Id=explode(",",$warehouse);
				
					$fetch_data_visit_plan_day_thu->whereIn('r.warehouse_id' ,$ware_Id);	
				}
			 $role=login_role_info();
			if($role->is_route_access==1)
			{
				$fetch_data_visit_plan_day_thu->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
				$fetch_data_visit_plan_day_thu->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				 $fetch_data_visit_plan_day_thu->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
			}
				 
				$fetch_data_visit_day_thu = $fetch_data_visit_plan_day_thu->groupby('tbl_route_visit_plan_header.route_id')->get();
				 // dd($fetch_data_visit_day_thu);
	  $fetch_data_visit_plan_day_fri =DB::table('tbl_route_completion_dashboard')
			->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
			->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
			->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
			->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
		  ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
			 'tbl_route_visit_plan_details.header_id',
			 'tbl_route_visit_plan_header.route_id as visit_plan',
		 'tbl_route_completion_dashboard.route_id',
			 DB::raw('sum(case when fri = "1" then 1 else 0 end) as customer_day_fri') 
			// DB::raw('sum(tbl_route_visit_plan_details.fri) as customer_day_fri') 
			) 
			//->where('tbl_route_visit_plan_details.fri', '=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			
			if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
				 if($region!=0)
					$fetch_data_visit_plan_day_fri->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
					if($route!=0)
					$fetch_data_visit_plan_day_fri->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
				}
				if($warehouse!=0) 
				{
				$ware_Id=explode(",",$warehouse);
				
					$fetch_data_visit_plan_day_fri->whereIn('r.warehouse_id' ,$ware_Id);	
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$fetch_data_visit_plan_day_fri->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
					$fetch_data_visit_plan_day_fri->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
					 $fetch_data_visit_plan_day_fri->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
				}
				 
				$fetch_data_visit_day_fri = $fetch_data_visit_plan_day_fri->groupby('tbl_route_visit_plan_header.route_id')->get();

		 $fetch_data_visit_plan_day_sat =DB::table('tbl_route_completion_dashboard')
			->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
			->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
			->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
			->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
		  ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
			 'tbl_route_visit_plan_details.header_id',
			 'tbl_route_visit_plan_header.route_id as visit_plan',
		 'tbl_route_completion_dashboard.route_id',
			 DB::raw('sum(case when sat = "1" then 1 else 0 end) as customer_day_sat') 
			// DB::raw('sum(tbl_route_visit_plan_details.sat) as customer_day_sat') 
			) 
			//->where('tbl_route_visit_plan_details.sat', '=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			
			if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
				 if($region!=0)
					$fetch_data_visit_plan_day_sat->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
					if($route!=0)
					$fetch_data_visit_plan_day_sat->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
				}
				if($warehouse!=0) 
				{
				$ware_Id=explode(",",$warehouse);
				
					$fetch_data_visit_plan_day_sat->whereIn('r.warehouse_id' ,$ware_Id);	
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$fetch_data_visit_plan_day_sat->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
					$fetch_data_visit_plan_day_sat->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
					 $fetch_data_visit_plan_day_sat->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
				}
				 
	 	$fetch_data_visit_day_sat = $fetch_data_visit_plan_day_sat->groupby('tbl_route_visit_plan_header.route_id')->get();

		 $fetch_data_visit_plan_day_sun =DB::table('tbl_route_completion_dashboard')
			->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
			->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
			->leftJoin('tbl_route_visit_plan_header','tbl_route_completion_dashboard.route_id','=','tbl_route_visit_plan_header.route_id')
			->leftJoin('tbl_route_visit_plan_details','tbl_route_visit_plan_header.id','=','tbl_route_visit_plan_details.header_id')
		  ->select (DB::raw('tbl_route_completion_dashboard.id as id'), 
			 'tbl_route_visit_plan_details.header_id',
			 'tbl_route_visit_plan_header.route_id as visit_plan',
		 'tbl_route_completion_dashboard.route_id',
			 DB::raw('sum(case when sun = "1" then 1 else 0 end) as customer_day_sun') 
			// DB::raw('sum(tbl_route_visit_plan_details.sun) as customer_day_sun') 
			) 
			//->where('tbl_route_visit_plan_details.sun', '=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
			
			if($region!=0 || $route!=0)
				{
				$reg_Id=explode(",",$region);
				$rout_Id=explode(",",$route);
				 if($region!=0)
					$fetch_data_visit_plan_day_sun->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
					if($route!=0)
					$fetch_data_visit_plan_day_sun->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
				}
				if($warehouse!=0) 
				{
				$ware_Id=explode(",",$warehouse);
				
					$fetch_data_visit_plan_day_sun->whereIn('r.warehouse_id' ,$ware_Id);	
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$fetch_data_visit_plan_day_sun->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
					$fetch_data_visit_plan_day_sun->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
					 $fetch_data_visit_plan_day_sun->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
				}
				 
				$fetch_data_visit_day_sun = $fetch_data_visit_plan_day_sun->groupby('tbl_route_visit_plan_header.route_id')->get();
 
			// dd($fetch_data_visit_day_sun);
		$invoice_count_quary =DB::table('tbl_route_completion_dashboard')
		->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id')  
		->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id') 
		  ->leftJoin('tbl_route_invoice_header','tbl_route_completion_dashboard.route_id','=','tbl_route_invoice_header.route_id')
		 ->select (DB::raw('tbl_route_completion_dashboard.id as id'),
		'tbl_route_completion_dashboard.route_id',
		//'tbl_route_invoice_header.created_at',
		 DB::raw('count(tbl_route_invoice_header.route_id) as total_in_count'),
		 DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_in_value')

		) 
		->where('tbl_route_invoice_header.is_counter' ,'0')
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
		 
		if($region!=0 || $route!=0)
			{
			$reg_Id=explode(",",$region);
			$rout_Id=explode(",",$route);
			// $data->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				if($region!=0)
				$invoice_count_quary->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$invoice_count_quary->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
			}
			if($warehouse!=0) 
			{
			$ware_Id=explode(",",$warehouse);
			
				$invoice_count_quary->whereIn('r.warehouse_id' ,$ware_Id);	
			}
			$role=login_role_info();
				if($role->is_route_access==1)
				{
					$invoice_count_quary->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
					$invoice_count_quary->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
					 $invoice_count_quary->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
				}
			$invoice_count = $invoice_count_quary->groupby('tbl_route_invoice_header.route_id')->get();

	 //	dd($invoice_count);
		$collection_count_quary =DB::table('tbl_route_completion_dashboard')
		->leftJoin('tbl_route as r','tbl_route_completion_dashboard.route_id','=','r.id') 
		->leftJoin('tbl_warehouse','r.warehouse_id','=','tbl_warehouse.id')  
		 ->leftJoin('tbl_route_collection_header','tbl_route_completion_dashboard.route_id','=','tbl_route_collection_header.route_id')
		 ->leftJoin('tbl_route_collection_details','tbl_route_collection_header.id','=','tbl_route_collection_details.header_id')
		->select (DB::raw('tbl_route_completion_dashboard.id as id'),
		'tbl_route_completion_dashboard.route_id',
		  DB::raw('sum(tbl_route_collection_details.paid_amt) as collecton_value'),
		  DB::raw('sum(tbl_route_collection_details.outstanding_amt) as outstanding_collecton_value')

		) 
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_completion_dashboard.created_at,'%Y-%m-%d'))"),[$from_date,$to_date])
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
		
		

		if($region!=0 || $route!=0)
			{
			$reg_Id=explode(",",$region);
			$rout_Id=explode(",",$route);
			// $data->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				if($region!=0)
				$collection_count_quary->whereIn('tbl_route_completion_dashboard.region_id' ,$reg_Id);
				if($route!=0)
				$collection_count_quary->whereIn('tbl_route_completion_dashboard.route_id' ,$rout_Id);	
			}
			if($warehouse!=0) 
			{
			$ware_Id=explode(",",$warehouse);
			
				$collection_count_quary->whereIn('r.warehouse_id' ,$ware_Id);	
			}
			$role=login_role_info();
				if($role->is_route_access==1)
				{
					$collection_count_quary->WhereIn('tbl_route_completion_dashboard.region_id',explode(",",$role->regin_id)); 
					$collection_count_quary->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
					 $collection_count_quary->WhereIn('tbl_route_completion_dashboard.route_id',explode(",",$role->route_id)); 
				}
		$collection_count = $collection_count_quary->groupby('tbl_route_collection_header.route_id')->get();
	  
		foreach($fetch_data1 as $key => $fetch_route) 
			{  
				$get_salesman = DB::table('tbl_salesman')
				->select('tbl_salesman.salesman_code', 'tbl_salesman.salesman_name')
				->where('salesman_type_id','=', '21' )
				->where('route_id','=', $fetch_route->id )
				->get()->first();
				 
		    $route_sales[$fetch_route->id]['route_drop'] = $fetch_route->id ;
			$route_sales[$fetch_route->id]['route_drop'] = $fetch_route->unvisited_customer / $fetch_route->total_today_customer * $fetch_route->planned_visit;
		 	$route_sales[$fetch_route->id]['route_name']=$fetch_route->route_name;
			$route_sales[$fetch_route->id]['warehouse_name']=$fetch_route->warehouse_name;  
			$route_sales[$fetch_route->id]['unplanned_customer']=$fetch_route->unplanned_customer; 
			$route_sales[$fetch_route->id]['planned_visit']=$fetch_route->planned_visit;
			$route_sales[$fetch_route->id]['salesman_name']=$get_salesman->salesman_name; 
			//visit plan    fetch_data_visit_day_sun
			$route_sales[$fetch_route->id]['customer_count']=(isset($fetch_data_visit[$key]->customer_count) ? $fetch_data_visit[$key]->customer_count : 0);
			//$route_sales[$fetch_route->id]['customer_count_days']=  $fetch_data_visit_day_mon[$key]->customer_day_mon + $fetch_data_visit_day_tue[$key]->customer_day_tue + $fetch_data_visit_day_wed[$key]->customer_day_wed + $fetch_data_visit_day_thu[$key]->customer_day_thu + $fetch_data_visit_day_fri[$key]->customer_day_fri + $fetch_data_visit_day_sat[$key]->customer_day_sat + $fetch_data_visit_day_sun[$key]->customer_day_sun ;
			$route_sales[$fetch_route->id]['customer_count_day_total']= (isset($fetch_data_visit_day_mon[$key]->customer_day_mon) ? $fetch_data_visit_day_mon[$key]->customer_day_mon + $fetch_data_visit_day_tue[$key]->customer_day_tue + $fetch_data_visit_day_wed[$key]->customer_day_wed + $fetch_data_visit_day_thu[$key]->customer_day_thu + $fetch_data_visit_day_fri[$key]->customer_day_fri + $fetch_data_visit_day_sat[$key]->customer_day_sat + $fetch_data_visit_day_sun[$key]->customer_day_sun : 0);
		 
			//Invoice total vlaue
			$route_sales[$fetch_route->id]['total_in_count']=(isset ($invoice_count[$key]->total_in_count) ? $invoice_count[$key]->total_in_count : 0);
			$route_sales[$fetch_route->id]['per_day_in_count']=(isset ($invoice_count[$key]->total_in_count ) ? $invoice_count[$key]->total_in_count / 30 : 0);
			$route_sales[$fetch_route->id]['total_in_value']=(isset ($invoice_count[$key]->total_in_value) ? $invoice_count[$key]->total_in_value :0);
			$route_sales[$fetch_route->id]['total_per_day_value']=(isset ($invoice_count[$key]->total_in_value ) ? $invoice_count[$key]->total_in_value / 30 : 0) ;
			
			//collection total 
			$route_sales[$fetch_route->id]['collecton_value']=(isset ($collection_count[$key]->collecton_value) ? $collection_count[$key]->collecton_value : 0);
			$route_sales[$fetch_route->id]['per_day_collection']=(isset ($collection_count[$key]->collecton_value) ? $collection_count[$key]->collecton_value / 30 : 0) ;
			$route_sales[$fetch_route->id]['outstanding_collecton_value']=(isset ($collection_count[$key]->outstanding_collecton_value) ? $collection_count[$key]->outstanding_collecton_value : 0);
			 
			} 
			// dd($route_sales);	
$i = 1;
   $html =""; 
   foreach($route_sales as $key => $route_details){
    	  $html .= "  
	  <tr class=''> 
	  			  <td class='font-weight-bold  text-left fontsize'>". $i ." </td> 
				  <td class='font-weight-bold  text-left fontsize'>".(isset($route_details['route_name'])? ucfirst($route_details['route_name']) :'-')."</td> 
				  <td class='font-weight-bold text-left fontsize'>".(isset($route_details['warehouse_name'])? ucfirst($route_details['warehouse_name']) :'-')."</td> 
				  <td class='font-weight-bold text-left fontsize'>".(isset($route_details['salesman_name'])? ucfirst($route_details['salesman_name']) :'-')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['customer_count']) && $route_details['customer_count']>0 ? number_format($route_details['customer_count']):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['customer_count_day_total']) && $route_details['customer_count_day_total']>0 ? number_format($route_details['customer_count_day_total']):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['planned_visit']) && $route_details['planned_visit']>0 ? number_format($route_details['planned_visit']):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['unplanned_customer']) && $route_details['unplanned_customer']>0 ? number_format($route_details['unplanned_customer']):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['route_drop']) && $route_details['route_drop']>0 ? number_format($route_details['route_drop'],1):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_exchange']) && $route_details['total_exchange']>0 ? number_format($route_details['total_exchange']):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_in_count']) && $route_details['total_in_count']>0 ? number_format($route_details['total_in_count']):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['per_day_in_count']) && $route_details['per_day_in_count']>0 ? number_format($route_details['per_day_in_count'],1):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_in_value']) && $route_details['total_in_value']>0 ? number_format($route_details['total_in_value'],2):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['total_per_day_value']) && $route_details['total_per_day_value']>0 ? number_format($route_details['total_per_day_value'],2):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['collecton_value']) && $route_details['collecton_value']>0 ? number_format($route_details['collecton_value'],2):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['per_day_collection']) && $route_details['per_day_collection']>0 ? number_format($route_details['per_day_collection'],1):'0')."</td> 
				  <td class='font-weight-bold text-right fontsize'>".(isset($route_details['outstanding_collecton_value']) && $route_details['outstanding_collecton_value']>0 ? number_format($route_details['outstanding_collecton_value'],2):'0')."</td> 
				    </tr>  ";
               $i++ ;
        }
   $return['html'] = $html;
  echo json_encode($return);die;  
	 
}  
   
		 
}