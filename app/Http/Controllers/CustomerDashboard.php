<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use App\Models\BrandTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\MaterialCategoryModel;
use App\Models\RegionTypeModel;
use App\Models\CustomerCategoryModel;
use App\Models\CustomerModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\WarehouseModel;
use App\Models\SalesAreaModel;
use App\Models\RouteModel;
use DateTime;
use Carbon\Carbon;

class CustomerDashboard extends Controller
{
    public function index(Request $request)
	{  
		ini_set('memory_limit', '-1');
        $now = date('Y-m-d');
		 
		$previous=   date('Y-m-d', strtotime('-1 day'));
	    $today_sales =DB::table('tbl_route_invoice_details')
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'))
			  ->whereDate('tbl_route_invoice_details.created_at', '<=', $now ) 
		      ->whereDate('tbl_route_invoice_details.created_at', '>=', $now ) 
			  ->get()->first();	 

		$yesterday_sales =DB::table('tbl_route_invoice_header')
	          ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS yesterday_sales'))
			   ->whereDate('created_at', '<=', $previous) 
		    	->whereDate('created_at', '>=', $previous ) 
			  ->groupBy('created_at')
			  ->get()->first();	


		$customer_category = DB::table('tbl_customer_category')->select('id','customer_category_name')->where('status','active')->get()->all();


			  // Dashboard TOP 10 MATERIAL PERFORMANCE
		 $today_collection =DB::table('tbl_route_collection_details')
			->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS today_collection'))
			->whereDate('tbl_route_collection_details.created_at', '<=', $now ) 
			->whereDate('tbl_route_collection_details.created_at', '>=', $now ) 
			->get()->first();	 
  
	    $yesterday_collection =DB::table('tbl_route_collection_header')
			 ->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS yesterday_collection'))
			 ->leftJoin('tbl_route_collection_details', 'tbl_route_collection_header.id', '=', 'tbl_route_collection_details.header_id')
			 ->whereDate('tbl_route_collection_header.created_at', '<=', $previous ) 
			 ->whereDate('tbl_route_collection_header.created_at', '>=', $previous ) 
			 ->groupBy('tbl_route_collection_details.created_at')
			  ->get()->first();	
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
			      $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type' ,'!=',2);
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

//sales area
			 $salesarea =SalesAreaModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 		   
			  foreach($salesarea as $key=> $area){	
				$all_sales_area[$key] = $area->id; 			 
			 }      
		 
			 $salesareaId=implode(",",$all_sales_area);
          
		  
		$pending = DB::table('tbl_customer as c')
		 ->leftJoin('tbl_customer_category as cc','c.customer_category','=','cc.id')
		
        ->select('c.id','c.customer_code','c.customer_name','cc.customer_category_name',
		DB::Raw("(SELECT SUM(tbl_route_invoice_header.total_invoice_value) as last_transaction FROM tbl_route_invoice_header WHERE (tbl_route_invoice_header.customer_name =c.id ) group by tbl_route_invoice_header.customer_name ) as last_transaction"),

		DB::Raw("(SELECT SUM(total_invoice_value) as per_day FROM tbl_route_invoice_header  WHERE customer_name=c.id group by customer_name) as per_day"),
		 
		DB::Raw("(SELECT SUM(tbl_return_sales_header.total_invoice_value) as total_invoice_value FROM tbl_return_sales_header where (tbl_return_sales_header.customer_id =c.id ) group by tbl_return_sales_header.customer_id ) as total_invoice_value"),
		DB::Raw("(SELECT SUM(tbl_route_exchange_header.amount) as amount FROM tbl_route_exchange_header where (tbl_route_exchange_header.customer_id =c.id ) group by tbl_route_exchange_header.customer_id ) as amount"),
		DB::Raw("(SELECT SUM(tbl_outstanding_details.total_invoice_amount) as total_invoice_amount FROM tbl_outstanding_details where (tbl_outstanding_details.customer_id =c.id ) group by tbl_outstanding_details.customer_id ) as total_invoice_amount"),
		DB::Raw("(SELECT Date(tbl_route_invoice_header.created_at) as created_at FROM tbl_route_invoice_header where (c.id =tbl_route_invoice_header.customer_name ) group by tbl_route_invoice_header.customer_name ) as date"),
		DB::Raw("(SELECT SUM(cd.total_outstanding) as total_outstanding FROM tbl_route_collection_details  as cd
		left join tbl_route_collection_header as ch on ch.id=cd.header_id
		where (ch.customer_id =c.id ) group by ch.customer_id ) as total_outstanding"),)
		  ->where('c.customer_type',1)->where('c.status','active')  
		 ->groupby('c.id')
		 ->orderBy('per_day','desc')

		 ->get();
          // dd($pending); 
		$pendingss = array();

		foreach($pending as $key => $cus_data)
		{
			 
			$pendingss[$key] = $cus_data;
            $pendingss[$key]->date =$cus_data->date;
			$pendingss[$key]->per_day = number_format($cus_data->per_day,2);
            $pendingss[$key]->last_transaction = number_format($cus_data->last_transaction,2);
			$pendingss[$key]->total_outstanding = number_format($cus_data->total_outstanding,2);
			$pendingss[$key]->total_invoice_value = number_format($cus_data->total_invoice_value,2);
			$pendingss[$key]->amount = number_format($cus_data->amount,2);
			$pendingss[$key]->total_invoice_amount = number_format($cus_data->total_invoice_amount,2);
			
		}
 
		 
		$customer = CustomerModel::select('tbl_customer.id', 
		 'tbl_customer.customer_code as c_code',
	     'tbl_customer.customer_name as c_name','tbl_customer_category.customer_category_name', 
		  DB::raw("(SELECT SUM(total_invoice_value) FROM tbl_route_invoice_header WHERE customer_name = tbl_customer.id group by customer_name LIMIT 1) as last_transaction"),

		  DB::raw("(SELECT SUM(total_invoice_value) FROM tbl_return_sales_header WHERE customer_id = tbl_customer.id LIMIT 1) as total_invoice_value"),

		  DB::raw("(SELECT SUM(amount) FROM tbl_route_exchange_header WHERE customer_id = tbl_customer.id LIMIT 1) as amount"),

		  DB::raw("(SELECT SUM(total_invoice_amount) FROM tbl_outstanding_details WHERE customer_id = tbl_customer.id LIMIT 1) as total_invoice_amount"), 

		   DB::raw("(SELECT SUM(total_outstanding) FROM tbl_route_collection_details 
		   left join tbl_route_collection_header on tbl_route_collection_header.id = tbl_route_collection_details.header_id
		   WHERE tbl_route_collection_header.customer_id = tbl_customer.id LIMIT 1) as total_collection"), 

		    DB::Raw("(SELECT Date(tbl_route_invoice_header.created_at) as created_at FROM tbl_route_invoice_header where (tbl_route_invoice_header.customer_name =tbl_customer.id ) group by tbl_route_invoice_header.customer_name LIMIT 1) as date"),

		    DB::Raw("(SELECT SUM(tbl_route_invoice_header.total_invoice_value) FROM tbl_route_invoice_header
			where (tbl_route_invoice_header.customer_name =tbl_customer.id ) group by tbl_route_invoice_header.created_at LIMIT 1) as per_day") 

		   )
		   ->leftjoin('tbl_customer_category','tbl_customer.id','=','tbl_customer_category.id')
	       ->where('tbl_customer.customer_type',1)  
		   ->where('tbl_customer.status','active')           
		   ->groupby('tbl_customer.id')
		   ->orderBy('per_day','desc')
		   ->get();  
//   dd($customer);  

		   $customers = array();

		foreach($customer as $key => $cus_data)
		{
			 
			$customers[$key] = $cus_data;
            $customers[$key]->date =$cus_data->date;
			// $customers[$key]->per_day =number_format($cus_data->per_day,2);
            $customers[$key]->last_transaction = number_format($cus_data->last_transaction,2);
			$customers[$key]->total_collection = number_format($cus_data->total_collection,2);
		 
			$customers[$key]->total_invoice_value = number_format($cus_data->total_invoice_value,2);
			$customers[$key]->amount = number_format($cus_data->amount,2);
			$customers[$key]->total_invoice_amount = number_format($cus_data->total_invoice_amount,2);
			// $customers[$key]->total_invoice_value = number_format($cus_data->total_invoice_value);
			// $customers[$key]->total_invoice_amount = number_format($cus_data->total_invoice_amount);
  
		}
     
		// $perday=DB::table('tbl_customer')
		//  ->select('tbl_customer.id',DB::raw("(SELECT count(tbl_route_invoice_header.created_at)/customer_name as date FROM tbl_route_invoice_header WHERE tbl_route_invoice_header.created_at=tbl_customer.id group by date(created_at))"))
		// ->where('tbl_customer.customer_type',1)
		//  ->get();
		//dd($perday);
	 
		$total_customer = count(DB::table('tbl_customer')
		->select(
			'id'
		)
		// ->where('customer_type',1)
		->where('status','active')
		->get());

		$today_customer = count(DB::table('tbl_customer')
		->select(
			'id'
		)
		// ->where('customer_type',1)
		->where('status','active')
		->whereDate('created_at', Carbon::today())
		->get());


		$month_customer = count(DB::table('tbl_customer')
		->select(
			'id'
		)
		// ->where('customer_type',1)
		->where('status','active')
		->whereMonth('created_at', date('m'))
		->whereYear('created_at', date('Y'))
		->get());


	
		$pending_customer = count(DB::table('tbl_pending_customer')
		->select(
			'id'
		)
		->where('approval_status','Pending')

		->get());


		 return view('Dashboard.customer_dashboard',compact('today_sales','today_collection','region','warehouse','warId','routeId','regId','route','customer_category','customer','today_customer','month_customer','total_customer','pending_customer','pendingss','salesarea','salesareaId'));
	 } 

	 
	 public function get_route($distiID){
	 
		$all_route=array();
		      $route =RouteModel::where('status', '=', 'active')->WhereIn('sales_area_id', explode(",",$distiID))->get();		   
				foreach($route as $key=> $war){

						$all_route[$key] = $war->id; 
						
			  	}				  
				  $routeId=implode(",",$all_route);
				 
				?>
				  	<option selected value="0" data-valuert="<?php echo $routeId; ?>">Select All</option>
				<?php
			foreach($route as $key=> $war){
                     ?>
				      <option value="<?php echo $war->id; ?> "><?php echo $war->route_name; ?></option>
					<?php
			   }

	 }


	 public function fetch_today_invoice_dashboard($all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		$now = date('Y-m-d');
		  $today_sales =DB::table('tbl_route_invoice_details')
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'))
			  ->whereDate('tbl_route_invoice_details.created_at', '<=', $now ) 
		      ->whereDate('tbl_route_invoice_details.created_at', '>=', $now );
			 

		 if($all_region!=0 || $all_warehouse!=0)
			{
				$reg_Id=explode(",",$all_region);
				$ware_Id=explode(",",$all_warehouse);
				$today_sales->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
				 if($all_region!=0)
				 $today_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				 if($all_warehouse!=0)
				 $today_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
			}

		   if($all_brand!=0 || $all_mat_group!=0) 
			{
				$brand_Id=explode(",",$all_brand);
				$mat_group_Id=explode(",",$all_mat_group);
				$today_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				if($all_brand!=0)
				$today_sales->whereIn('tbl_material_master.brand' ,$brand_Id);
				if($all_mat_group!=0)
				$today_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			}
			$role=login_role_info();
			if($role->is_route_access==1)
			{
			    $today_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$today_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }  
		
	       $today_salesfilter=$today_sales->get()->first();

		if(isset($today_salesfilter)) 	 
		return $today_salesfilter->today_sales;
		else 
		  return 0 ;
		
	 }

	 public function fetch_today_collection_dashboard($all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		$now = date('Y-m-d');
		$today_collection =DB::table('tbl_route_collection_details')
		->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS today_collection'))
		->whereDate('tbl_route_collection_details.created_at', '<=', $now ) 
		->whereDate('tbl_route_collection_details.created_at', '>=', $now );
			
        if($all_region!=0 || $all_warehouse!=0)
		   {
			   $reg_Id=explode(",",$all_region);
			   $ware_Id=explode(",",$all_warehouse);
			   $today_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				if($all_region!=0)
				$today_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
				if($all_warehouse!=0)
				$today_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
		   }

		   if($all_brand!=0 || $all_mat_group!=0)
		   {
			   $brand_Id=explode(",",$all_brand);
			   $mat_group_Id=explode(",",$all_mat_group);
			   $today_collection->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_details.header_id')
			   ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
			   if($all_brand!=0)
			   $today_collection->whereIn('tbl_material_master.brand' ,$brand_Id);
			   if($all_mat_group!=0)
			   $today_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);
			   $today_collection->groupBy('tbl_route_collection_details.header_id');		
		   }
		   $role=login_role_info();
			if($role->is_route_access==1)
			{
			    $today_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
				$today_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }  
 
		$today_collectiona=$today_collection->get()->first();
		if(isset($today_collectiona))	 
		return $today_collectiona->today_collection;
		else 
		  return 0 ;
	 }
	 
	 public function sales_year_chart_dashboard($year,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		/* dd($year,$all_region,$all_warehouse,$all_brand,$all_mat_group); */
		  $month_sale=array();
		  $final_array=array();
		   $year_chart =DB::table('tbl_route_invoice_details')
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
			  ->groupby('year','month')
			 ->whereYear('tbl_route_invoice_details.created_at', '=', $year);
			
			  if($all_region!=0 || $all_warehouse!=0)
			  {
				  $reg_Id=explode(",",$all_region);
				  $ware_Id=explode(",",$all_warehouse);
				  $year_chart->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
				   if($all_region!=0)
				   $year_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				   if($all_warehouse!=0)
				   $year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
			  }
  
			 if($all_brand!=0 || $all_mat_group!=0)
			  {
				  $brand_Id=explode(",",$all_brand);
				  $mat_group_Id=explode(",",$all_mat_group);
				  $year_chart->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				  if($all_brand!=0)
				  $year_chart->whereIn('tbl_material_master.brand' ,$brand_Id);
				  if($all_mat_group!=0)
				  $year_chart->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			  }
			  $role=login_role_info();
			if($role->is_route_access==1)
			{
			    $year_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }  

			 $year_chart_sales=$year_chart->get();
		
			 foreach($year_chart_sales as $month_wise)
			 {
				$month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			 }
			
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
		   return $final_array;
	 }

	 public function sales_month_chart_dashboard($month,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		 
		 /* dd($month,$all_region,$all_warehouse,$all_brand,$all_mat_group); */
		  $year= date("Y");
		  $day_sale=array();
		  $final_array=array();
		   $month_chart =DB::table('tbl_route_invoice_details')
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_details.created_at) year, DATE(tbl_route_invoice_details.created_at) day'))
			  ->groupby('year','day')
		      ->whereYear('tbl_route_invoice_details.created_at', '=', $year)
		      ->whereMonth('tbl_route_invoice_details.created_at', '=', $month);
			  
			  if($all_region!=0 || $all_warehouse!=0)
			  {
				  $reg_Id=explode(",",$all_region);
				  $ware_Id=explode(",",$all_warehouse);
				  $month_chart->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
				   if($all_region!=0)
				   $month_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				   if($all_warehouse!=0)
				   $month_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
			  }
  
			 if($all_brand!=0 || $all_mat_group!=0)
			  {
				  $brand_Id=explode(",",$all_brand);
				  $mat_group_Id=explode(",",$all_mat_group);
				  $month_chart->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				  if($all_brand!=0)
				  $month_chart->whereIn('tbl_material_master.brand' ,$brand_Id);
				  if($all_mat_group!=0)
				  $month_chart->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			  }
			  $role=login_role_info();
			if($role->is_route_access==1)
			{
			    $month_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$month_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }  

			  $month_chart_sales=$month_chart->get();

            foreach($month_chart_sales as $month_wise)
			  {
				 $day_sale[$month_wise->day]= (int)$month_wise->today_sales;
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
				$total_sales   = isset($day_sale[$month_wise]) ? $day_sale[$month_wise] : 0;
				$final_array[$key]['label']= date('d', strtotime($month_wise));
				$final_array[$key]['y']=$total_sales;

				
			}

		   return $final_array;
	 }

   /* FETCH REGION MONTH CHART FROM HERE */
	 public function sales_region_month_chart_dashboard($year,$region_id,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		  $month_sale=array();
		  $final_array=array();
		   $year_chart =DB::table('tbl_route_invoice_details')
		      ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
			  ->where('tbl_route_invoice_header.region_id' ,$region_id)
			  ->whereYear('tbl_route_invoice_details.created_at', '=', $year)
			  ->groupby('year','month');
			  
			if($all_warehouse!=0)
			{
			$ware_Id=explode(",",$all_warehouse);
			
				$year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
			}

		   if($all_brand!=0 || $all_mat_group!=0)
			{
				$brand_Id=explode(",",$all_brand);
				$mat_group_Id=explode(",",$all_mat_group);
				$year_chart->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				if($all_brand!=0)
				$year_chart->whereIn('tbl_material_master.brand' ,$brand_Id);
				if($all_mat_group!=0)
				$year_chart->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			}
			$role=login_role_info();
			if($role->is_route_access==1)
			{
			    $year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }  


			$region_sales=$year_chart->get();

			 foreach($region_sales as $month_wise)
			 {
				$month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			 }
			
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
           return $final_array;
	 }

	 /* FETCH REGION MONTH CHART FROM HERE */

	 public function sales_brand_month_chart_dashboard($year,$brand,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		  $month_sale=array();
		  $final_array=array();
		   $year_chart =DB::table('tbl_route_invoice_details')
		      ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			  ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
			   ->whereYear('tbl_route_invoice_details.created_at', '=', $year)
			  ->groupby('year','month')
		      ->where('tbl_material_master.brand', '=', $brand);
				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					if($all_region!=0)
					$year_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					if($all_warehouse!=0)
					$year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}

				if($all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					if($all_mat_group!=0)
					$year_chart->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
				}
				$role=login_role_info();
			if($role->is_route_access==1)
			{
			    $year_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }

	 
				$year_charta=$year_chart->get();	
				

		

			 foreach($year_charta as $month_wise)
			 {
				$month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			 }
			
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
           return $final_array;
	 }
	 
	 public function sales_mat_group_month_chart_dashboard($year,$mat_group_id,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		
		  $month_sale=array();
		  $final_array=array();
		   $year_chart =DB::table('tbl_route_invoice_details')
		      ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			  ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
			   ->whereYear('tbl_route_invoice_details.created_at', '=', $year)
			  ->groupby('year','month')
		      ->where('tbl_material_master.material_category_id', '=', $mat_group_id);

			  if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					   if($all_region!=0)
						$year_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
						if($all_warehouse!=0)
						$year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
		
				if($all_brand!=0)
				{
					$brand_Id=explode(",",$all_brand);
					if($all_brand!=0)
					$year_chart->whereIn('tbl_material_master.brand' ,$brand_Id);		
				}
				$role=login_role_info();
			if($role->is_route_access==1)
			{
			    $year_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }
				$year_chartA=$year_chart->get();	
			

				foreach($year_chartA as $month_wise)
				{
					$month_sale[$month_wise->month]= (int)$month_wise->today_sales;
				}
			
				$month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
				foreach($month as $key=> $month_name)
				{
					$total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
					$final_array[$key]['label']=$month_name;
					$final_array[$key]['y']=$total_sales;
				}
				return $final_array;
	 }
	 

	 public function sales_customer_segment_month_chart_dashboard($year,$customer_segment,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		$cust_seg_array=array();
		$customer_master =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_category' ,$customer_segment);
		foreach($customer_master as  $customer){
		 $cust_seg_array[]=  $customer->id;
		 
	   }
		  $month_sale=array();
		  $final_array=array();
		   $year_chart =DB::table('tbl_route_invoice_details')
		      ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			  ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
			  DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
			   ->whereYear('tbl_route_invoice_details.created_at', '=', $year)
			  ->groupby('year','month')
		      ->where('tbl_route_invoice_header.customer_name', '=', $cust_seg_array);

			  if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					if($all_region!=0)
					$year_chart->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					if($all_warehouse!=0)
					$year_chart->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}

				if($all_brand!=0 || $all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					$year_chart->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_brand!=0)
					$year_chart->whereIn('tbl_material_master.brand' ,$brand_Id);
					if($all_mat_group!=0)
					$year_chart->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);
						
				}
				$role=login_role_info();
			if($role->is_route_access==1)
			{
			    $year_chart->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }

				
				$year_chartA=$year_chart->get();	
				
			 foreach($year_chartA as $month_wise)
			 {
				$month_sale[$month_wise->month]= (int)$month_wise->today_sales;
			 }
			
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
           return $final_array;
	 }
	

    /* SALES REGION PI CHART START */
	 public function sales_region_pi_chart_dashboard($year,$region_id,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		 
             $region_wise_sales =DB::table('tbl_route_invoice_details')
			   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS region_wise_sales'))
			   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			   ->where('tbl_route_invoice_header.region_id' ,$region_id)
			   ->whereYear('tbl_route_invoice_details.created_at', '=', $year);

				if($all_warehouse!=0)
				{
					$ware_Id=explode(",",$all_warehouse);
					
					$region_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
	
				if($all_brand!=0 || $all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					$region_wise_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_brand!=0)
					$region_wise_sales->whereIn('tbl_material_master.brand' ,$brand_Id);
					if($all_mat_group!=0)
					$region_wise_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
				}
				$role=login_role_info();
			if($role->is_route_access==1)
			{
			    $region_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }

				$region_sales=$region_wise_sales->get()->first();

				if(isset($region_sales))	
				$sales = $region_sales->region_wise_sales;
				else 
				$sales = 0 ;
				 
				
			    $region_group_sales[$region_id]['total_sales']=(float)$sales;

			   
			   $region_wise_collection =DB::table('tbl_route_collection_details')
			   ->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS region_wise_collection'))
			   ->Join('tbl_route_invoice_header', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_header.id')
			   ->where('tbl_route_invoice_header.region_id' ,$region_id)
			   ->whereYear('tbl_route_collection_details.created_at', '=', $year);

			   if($all_warehouse!=0)
			   {
				   $reg_Id=explode(",",$all_region);
				   $ware_Id=explode(",",$all_warehouse);
				   $region_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
					if($all_warehouse!=0)
					$region_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
			   }
	
			   if($all_brand!=0 || $all_mat_group!=0)
			   {
				   $brand_Id=explode(",",$all_brand);
				   $mat_group_Id=explode(",",$all_mat_group);
				   $region_wise_collection->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_details.header_id')
				   ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				   if($all_brand!=0)
				   $region_wise_collection->whereIn('tbl_material_master.brand' ,$brand_Id);
				   if($all_mat_group!=0)
				   $region_wise_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);
				   $region_wise_collection->groupBy('tbl_route_collection_details.header_id');		
			   }
			   $role=login_role_info();
			if($role->is_route_access==1)
			{
			    $region_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
			 }

			   $region_collection= $region_wise_collection->get()->first();

			   if(isset($region_collection))	
				$collection = $region_collection->region_wise_collection;
				else 
				$collection = 0 ;

			   $region_group_sales[$region_id]['total_collection']=(float)$collection;


			   $region_wise_return =DB::table('tbl_return_sales_details')
			   ->select(DB::raw('sum(tbl_return_sales_details.total) AS region_wise_return'))
			   ->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id')
			   ->where('tbl_return_sales_header.region' ,$region_id)
			   ->whereYear('tbl_return_sales_details.created_at', '=', $year);

			   if($all_warehouse!=0)
			    {
				  $ware_Id=explode(",",$all_warehouse);
				  
				   $region_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
			    }
  
			 if($all_brand!=0 || $all_mat_group!=0)
			  {
				  $brand_Id=explode(",",$all_brand);
				  $mat_group_Id=explode(",",$all_mat_group);
				  $region_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
				  if($all_brand!=0)
				  $region_wise_return->whereIn('tbl_material_master.brand' ,$brand_Id);
				  if($all_mat_group!=0)
				  $region_wise_return->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			  }
			  $role=login_role_info();
			  if($role->is_route_access==1)
			  {
				    $region_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
			   }

			    $region_returns= $region_wise_return->get()->first();

				if(isset($region_returns))	
				$returns = $region_returns->region_wise_return;
				else 
				$returns = 0 ;
			   
			    $region_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
				->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS region_wise_exchange'))
				->leftJoin('tbl_route_exchange_header', 'tbl_route_exchange_invoice_details.header_id', '=', 'tbl_route_exchange_header.id')
				->leftJoin('tbl_warehouse', 'tbl_route_exchange_header.warehouse_id', '=', 'tbl_warehouse.id')
				->where('tbl_warehouse.region' ,$region_id)
				->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
				->get()->first();
			  
			   $region_group_sales[$region_id]['total_return']=(float)$returns;
			   $region_group_sales[$region_id]['total_exchange']= (float)$region_wise_exchange->region_wise_exchange;

			   $brand_sales[0]['y']=$region_group_sales[$region_id]['total_sales'];
			   $brand_sales[0]['label']='Sales';
			   $brand_sales[1]['y']=$region_group_sales[$region_id]['total_collection'];
			   $brand_sales[1]['label']='Collection';
			   $brand_sales[2]['y']=$region_group_sales[$region_id]['total_return'];
			   $brand_sales[2]['label']='Return';
			   $brand_sales[3]['y']=$region_group_sales[$region_id]['total_exchange'];
			   $brand_sales[3]['label']='Exchange';
              
               return $brand_sales;
			   
	 }
    /* SALES REGION PI CHART END */
	 
	 public function sales_customer_segment_pi_chart_dashboard($year,$customer_segment,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
            
				  $cust_seg_array=array();
				   $customer_master =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_category' ,$customer_segment);
					foreach($customer_master as  $customer){
					 $cust_seg_array[]=  $customer->id;
					 
				   }
				    $customer_sales =DB::table('tbl_route_invoice_details')
				   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS customer_wise_sales'))
				   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
				   ->whereIn('tbl_route_invoice_header.customer_name' ,$cust_seg_array)
				   ->whereYear('tbl_route_invoice_details.created_at', '=', $year);
				   if($all_region!=0 || $all_warehouse!=0)
				   {
					   $reg_Id=explode(",",$all_region);
					   $ware_Id=explode(",",$all_warehouse);
					   if($all_region!=0)
					   $customer_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					   if($all_warehouse!=0)
					   $customer_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				   }
		   
				   if($all_brand!=0 || $all_mat_group!=0)
				   {
					   $brand_Id=explode(",",$all_brand);
					   $mat_group_Id=explode(",",$all_mat_group);
					   $customer_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					   if($all_brand!=0)
					   $customer_sales->whereIn('tbl_material_master.brand' ,$brand_Id);
					   if($all_mat_group!=0)
					   $customer_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);
						   
				   }
				   $role=login_role_info();
				   if($role->is_route_access==1)
				   {
					   $customer_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					   $customer_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					}
		   
				   $customer_salesA=$customer_sales->get()->first();	
				   if(isset($customer_salesA))	 
				   $sales = $customer_salesA->customer_wise_sales;
				   else 
				   $sales = 0 ;
				
				   $customer_wise_sales[$customer_segment]['total_sales']=(float)$sales;
				   
				   $customer_wise_collection =DB::table('tbl_route_collection_details')
				   ->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS customer_wise_collection'))
				   ->Join('tbl_route_invoice_header', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_header.id')
				   ->whereIn('tbl_route_invoice_header.customer_name' ,$cust_seg_array)
				   ->whereYear('tbl_route_collection_details.created_at', '=', $year);

					if($all_region!=0 || $all_warehouse!=0)
					{
						$reg_Id=explode(",",$all_region);
						$ware_Id=explode(",",$all_warehouse);
						$customer_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');;
						if($all_region!=0)
						$customer_wise_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
						if($all_warehouse!=0)
						$customer_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
					}
				
					if($all_brand!=0 || $all_mat_group!=0)
					{
						$brand_Id=explode(",",$all_brand);
						$mat_group_Id=explode(",",$all_mat_group);
						$customer_wise_collection->leftJoin('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_details.header_id')->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
						if($all_brand!=0)
						$customer_wise_collection->whereIn('tbl_material_master.brand' ,$brand_Id);		
						if($all_mat_group!=0)
							$customer_wise_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);	
					}
					$role=login_role_info();
					if($role->is_route_access==1)
					{
						$customer_wise_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
						$customer_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
					 }
			 
				   $customer_wise_collectiona=$customer_wise_collection->get()->first();	
				   if(isset($customer_wise_collectiona))	 
				   $collection = $customer_wise_collectiona->customer_wise_collection;
				   else 
				   $collection = 0 ;
				   
				   $customer_wise_sales[$customer_segment]['total_collection']=(float)$collection;
	
				   $customer_wise_return =DB::table('tbl_return_sales_details')
				   ->select(DB::raw('sum(tbl_return_sales_details.total) AS customer_wise_return'))
				   ->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id')
				   ->whereIn('tbl_return_sales_header.customer_id' ,$cust_seg_array)
				   ->whereYear('tbl_return_sales_details.created_at', '=', $year);

				   if($all_region!=0 || $all_warehouse!=0)
				   {
					   $reg_Id=explode(",",$all_region);
					   $ware_Id=explode(",",$all_warehouse);
					   if($all_region!=0)
					   $customer_wise_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
					   if($all_warehouse!=0)
					   $customer_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
				   }
		   
				   if($all_mat_group!=0)
				   {
					   $brand_Id=explode(",",$all_brand);
					   $customer_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
					   if($all_brand!=0)
						   $customer_wise_return->whereIn('tbl_material_master.brand' ,$brand_Id);
						   if($all_mat_group!=0)
						   $customer_wise_return->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);	
				   }
				   $role=login_role_info();
					if($role->is_route_access==1)
					{
						$customer_wise_return->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 
						$customer_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
					 }
		   
		   
				  $customer_wise_returna=$customer_wise_return->get()->first();	
				  if(isset($customer_wise_returna))	 
				  $returns = $customer_wise_returna->customer_wise_return;
				  else 
				  $returns = 0 ;
				   
					$customer_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
					->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS customer_wise_exchange'))
					->leftJoin('tbl_route_exchange_header', 'tbl_route_exchange_invoice_details.header_id', '=', 'tbl_route_exchange_header.id')
					->whereIn('tbl_route_exchange_header.customer_id' ,$cust_seg_array)
					->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
					->get()->first();
				  
				   $customer_wise_sales[$customer_segment]['total_return']=(float)$returns;
				   $customer_wise_sales[$customer_segment]['total_exchange']= (float)$customer_wise_exchange->customer_wise_exchange;
				   

			   $brand_sales[0]['y']=$customer_wise_sales[$customer_segment]['total_sales'];
			   $brand_sales[0]['label']='Sales';
			   $brand_sales[1]['y']=$customer_wise_sales[$customer_segment]['total_collection'];
			   $brand_sales[1]['label']='Collection';
			   $brand_sales[2]['y']=$customer_wise_sales[$customer_segment]['total_return'];
			   $brand_sales[2]['label']='Return';
			   $brand_sales[3]['y']=$customer_wise_sales[$customer_segment]['total_exchange'];
			   $brand_sales[3]['label']='Exchange';
              
               return $brand_sales;
	 }

	 
	 public function sales_brand_pi_chart_dashboard($year,$brand_id,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {

		$mat_array=array();
		$brand=array();
		$material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('brand' ,$brand_id);
		foreach($material_master as  $material){
		 $mat_array[]=  $material->id;
		 
	       }

		$brand_wise_sales =DB::table('tbl_route_invoice_details')
		->select(DB::raw('sum(tbl_route_invoice_details.total) AS brand_wise_sales'))
		->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
		->whereYear('tbl_route_invoice_details.created_at', '=', $year);

		if($all_region!=0 || $all_warehouse!=0)
		{
			$reg_Id=explode(",",$all_region);
			$ware_Id=explode(",",$all_warehouse);
			$brand_wise_sales->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
			 if($all_region!=0)
			 $brand_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
			 if($all_warehouse!=0)
			 $brand_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
		}

	   if($all_mat_group!=0)
		{
			$brand_Id=explode(",",$all_brand);
			$mat_group_Id=explode(",",$all_mat_group);
			$brand_wise_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
			if($all_mat_group!=0)
			$brand_wise_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
		}
		$role=login_role_info();
		if($role->is_route_access==1)
		{
			$brand_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
			$brand_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
		 }

	
		$brand_wise_salesa=$brand_wise_sales->get()->first();	
		if(isset($brand_wise_salesa))	 
		 $sales = $brand_wise_salesa->brand_wise_sales;
		 else 
		$sales = 0 ;
		
		$brand_sales[$brand_id]['total_sales']=(float)$sales;

		$brand_wise_collection =DB::table('tbl_route_collection_details')
		->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS brand_wise_collection'))
		->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_collection_details.header_id')
		->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
		->whereYear('tbl_route_collection_details.created_at', '=', $year);

		if($all_region!=0 || $all_warehouse!=0)
		{
			$reg_Id=explode(",",$all_region);
			$ware_Id=explode(",",$all_warehouse);
			$brand_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');;
			 if($all_region!=0)
			 $brand_wise_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
			 if($all_warehouse!=0)
			 $brand_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
		}

	   if($all_mat_group!=0)
		{
			$brand_Id=explode(",",$all_brand);
			$mat_group_Id=explode(",",$all_mat_group);
			$brand_wise_collection->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
			if($all_mat_group!=0)
			$brand_wise_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
		}
		$role=login_role_info();
		if($role->is_route_access==1)
		{
			$brand_wise_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
			$brand_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
		 }

	
		$brand_wise_collectiona=$brand_wise_collection->get()->first();	
		if(isset($brand_wise_collectiona))	 
		 $collection = $brand_wise_collectiona->brand_wise_collection;
		 else 
		$collection = 0 ;

		$brand_sales[$brand_id]['total_collection']=(float)$collection;

		$brand_wise_return =DB::table('tbl_return_sales_details')
		->select(DB::raw('sum(tbl_return_sales_details.total) AS brand_wise_return'))
		->whereIn('tbl_return_sales_details.material_id' ,$mat_array)
		->whereYear('tbl_return_sales_details.created_at', '=', $year);
		
		if($all_region!=0 || $all_warehouse!=0)
		{
			$reg_Id=explode(",",$all_region);
			$ware_Id=explode(",",$all_warehouse);
			$brand_wise_return->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id');;
			 if($all_region!=0)
			 $brand_wise_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
			 if($all_warehouse!=0)
			 $brand_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
		}

	   if($all_mat_group!=0)
		{
			$brand_Id=explode(",",$all_brand);
			$mat_group_Id=explode(",",$all_mat_group);
			$brand_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
			if($all_mat_group!=0)
			$brand_wise_return->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
		}
		$role=login_role_info();
		if($role->is_route_access==1)
		{
			$brand_wise_return->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 
			$brand_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
		 }

	
		$brand_wise_returna=$brand_wise_return->get()->first();	
		if(isset($brand_wise_returna))	 
		 $returns = $brand_wise_returna->brand_wise_return;
		 else 
		$returns = 0 ;
		

		$brand_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
		->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS brand_wise_exchange'))
		->whereIn('tbl_route_exchange_invoice_details.material_id' ,$mat_array)
		->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
		->get()->first();

		$brand_sales[$brand_id]['total_exchange']=(float)$brand_wise_exchange->brand_wise_exchange;
		$brand_sales[$brand_id]['total_return']=(float)$returns;

		$brand[0]['y']=$brand_sales[$brand_id]['total_sales'];
		$brand[0]['label']='Sales';
		$brand[1]['y']=$brand_sales[$brand_id]['total_collection'];
		$brand[1]['label']='Collection';
		$brand[2]['y']=$brand_sales[$brand_id]['total_return'];
		$brand[2]['label']='Return';
		$brand[3]['y']=$brand_sales[$brand_id]['total_exchange'];

		$brand[3]['label']='Exchange';

        return $brand;
	 }
	 
     /* MATERIAL GROUP PI CHART START */
	 public function sales_mat_group_pi_chart_dashboard($year,$mat_group_id,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	 {
		    $j=0;
            $material_group_sales=array();
		
		    $mat_array=array();

                $material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_category_id' ,$mat_group_id);
                foreach($material_master as  $material){
				 $mat_array[]=  $material->id;
                 
			   }

			   $mat_group_wise_sales =DB::table('tbl_route_invoice_details')
			   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS mat_group_wise_sales'))
			   ->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
			   ->whereYear('tbl_route_invoice_details.created_at', '=', $year);
			   if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					$mat_group_wise_sales->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
						if($all_region!=0)
						$mat_group_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
						if($all_warehouse!=0)
						$mat_group_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
		
				if($all_brand!=0)
				{
					$brand_Id=explode(",",$all_brand);
					
					$mat_group_wise_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_brand!=0)
					$mat_group_wise_sales->whereIn('tbl_material_master.brand' ,$brand_Id);		
				}
					$role=login_role_info();
					if($role->is_route_access==1)
					{
						$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
						$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					}
				$mat_group_wise_salesA=$mat_group_wise_sales->get()->first();	
				if(isset($mat_group_wise_salesA))	 
				$sales = $mat_group_wise_salesA->mat_group_wise_sales;
				else 
				$sales = 0 ;

			   $material_group_sales[$mat_group_id]['total_sales']=(float)$sales;
			  
			   $mat_group_wise_collection =DB::table('tbl_route_collection_details')
			   ->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS mat_group_wise_collection'))
			   ->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_collection_details.header_id')
			   ->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
			   ->whereYear('tbl_route_collection_details.created_at', '=', $year);
			   if($all_region!=0 || $all_warehouse!=0)
			   {
				   $reg_Id=explode(",",$all_region);
				   $ware_Id=explode(",",$all_warehouse);
				   $mat_group_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');;
				   if($all_region!=0)
				   $mat_group_wise_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
				   if($all_warehouse!=0)
				   $mat_group_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
			   }
	
			   if($all_brand!=0)
			   {
				   $brand_Id=explode(",",$all_brand);
				   $mat_group_Id=explode(",",$all_mat_group);
				   $mat_group_wise_collection->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				   if($all_brand!=0)
				   $mat_group_wise_collection->whereIn('tbl_material_master.brand' ,$brand_Id);			
			   }
			   $role=login_role_info();
					if($role->is_route_access==1)
					{
						$mat_group_wise_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
						$mat_group_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
					}
	
	
			   $mat_group_wise_collectiona=$mat_group_wise_collection->get()->first();	
			   if(isset($mat_group_wise_collectiona))	 
			   $collection = $mat_group_wise_collectiona->mat_group_wise_collection;
			   else 
			   $collection = 0 ;
			   
			   $material_group_sales[$mat_group_id]['total_collection']=(float)$collection;

			   $mat_group_wise_return =DB::table('tbl_return_sales_details')
			   ->select(DB::raw('sum(tbl_return_sales_details.total) AS mat_group_wise_return'))
			   ->whereIn('tbl_return_sales_details.material_id' ,$mat_array)
			   ->whereYear('tbl_return_sales_details.created_at', '=', $year);
				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					$mat_group_wise_return->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id');;
					if($all_region!=0)
					$mat_group_wise_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
					if($all_warehouse!=0)
					$mat_group_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
				}

				if($all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
					if($all_brand!=0)
						$mat_group_wise_return->whereIn('tbl_material_master.brand' ,$brand_Id);
					
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$mat_group_wise_return->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 
					$mat_group_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
				}


				$mat_group_wise_returna=$mat_group_wise_return->get()->first();	
				if(isset($mat_group_wise_returna))	 
				$returns = $mat_group_wise_returna->mat_group_wise_return;
				else 
				$returns = 0 ;

			   $material_group_sales[$mat_group_id]['total_return']=(float)$returns;


			   $mat_group_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
			   ->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS mat_group_wise_exchange'))
			   ->whereIn('tbl_route_exchange_invoice_details.material_id' ,$mat_array)
			   ->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
			   ->get()->first();
			   
			   $material_group_sales[$mat_group_id]['total_exchange']=(float)$mat_group_wise_exchange->mat_group_wise_exchange;
			   
                
			   $brand[0]['y']=$material_group_sales[$mat_group_id]['total_sales'];
			   $brand[0]['label']='Sales';
			   $brand[1]['y']=$material_group_sales[$mat_group_id]['total_collection'];
			   $brand[1]['label']='Collection';
			   $brand[2]['y']=$material_group_sales[$mat_group_id]['total_return'];
			   $brand[2]['label']='Return';
			   $brand[3]['y']=$material_group_sales[$mat_group_id]['total_exchange'];
	   
			   $brand[3]['label']='Exchange';
			  return $brand;

	 }
	  /* MATERIAL GROUP PI CHART END */
	  /* MATERIAL GROUP DASHBOARD LIST START */
	public function fetch_total_material_group_dashboard($year,$all_region,$all_warehouse,$all_brand,$all_mat_group)
     {
		   
		   $material_group_sales=array();
		   $material_group =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  
	    	foreach($material_group as $mat_group){
				$mat_array=array();

                $material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_category_id' ,$mat_group->id);
                foreach($material_master as  $material){
				 $mat_array[]=  $material->id;
                 
			   }
			  
                $mat_group_wise_sales =DB::table('tbl_route_invoice_details')
				->select(DB::raw('sum(tbl_route_invoice_details.total) AS mat_group_wise_sales'))
				->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
				->whereYear('tbl_route_invoice_details.created_at', '=', $year);

				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					$mat_group_wise_sales->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
					 if($all_region!=0)
					 $mat_group_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					 if($all_warehouse!=0)
					 $mat_group_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
	   
			   if($all_brand!=0)
				{
					$brand_Id=explode(",",$all_brand);
					
					$mat_group_wise_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_brand!=0)
					$mat_group_wise_sales->whereIn('tbl_material_master.brand' ,$brand_Id);		
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
				}
				$mat_group_wise_salesA=$mat_group_wise_sales->get()->first();	
				if(isset($mat_group_wise_salesA))	 
				$sales = $mat_group_wise_salesA->mat_group_wise_sales;
				else 
				$sales = 0 ;
				$material_group_sales[$mat_group->id]['total_sales']=(float)$sales;
               
				$mat_group_wise_collection =DB::table('tbl_route_collection_details')
				->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS mat_group_wise_collection'))
				->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_collection_details.header_id')
				->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
				->whereYear('tbl_route_invoice_details.created_at', '=', $year);
				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					$mat_group_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');;
					if($all_region!=0)
					$mat_group_wise_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
					if($all_warehouse!=0)
					$mat_group_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
				}

				if($all_brand!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					$mat_group_wise_collection->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_brand!=0)
					$mat_group_wise_collection->whereIn('tbl_material_master.brand' ,$brand_Id);			
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$mat_group_wise_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
					$mat_group_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
				}

	 
				$mat_group_wise_collectiona=$mat_group_wise_collection->get()->first();	
				if(isset($mat_group_wise_collectiona))	 
				$collection = $mat_group_wise_collectiona->mat_group_wise_collection;
				else 
				$collection = 0 ;

				$material_group_sales[$mat_group->id]['total_collection']=(float)$collection;

				$mat_group_wise_return =DB::table('tbl_return_sales_details')
				->select(DB::raw('sum(tbl_return_sales_details.total) AS mat_group_wise_return'))
				->whereIn('tbl_return_sales_details.material_id' ,$mat_array)
				->whereYear('tbl_return_sales_details.created_at', '=', $year);
				if($all_region!=0 || $all_warehouse!=0)
					{
						$reg_Id=explode(",",$all_region);
						$ware_Id=explode(",",$all_warehouse);
						$mat_group_wise_return->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id');;
						if($all_region!=0)
						$mat_group_wise_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
						if($all_warehouse!=0)
						$mat_group_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
					}

					if($all_mat_group!=0)
					{
						$brand_Id=explode(",",$all_brand);
					    $mat_group_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
						if($all_brand!=0)
					     $mat_group_wise_return->whereIn('tbl_material_master.brand' ,$brand_Id);
						
					}
					$role=login_role_info();
					if($role->is_route_access==1)
					{
						$mat_group_wise_return->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 
						$mat_group_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
					}

					$mat_group_wise_returna=$mat_group_wise_return->get()->first();	
					if(isset($mat_group_wise_returna))	 
					$returns = $mat_group_wise_returna->mat_group_wise_return;
					else 
					$returns = 0 ;

				$material_group_sales[$mat_group->id]['total_return']=(float)$returns;

				$mat_group_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
				->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS mat_group_wise_exchange'))
				->whereIn('tbl_route_exchange_invoice_details.material_id' ,$mat_array)
				->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
				->get()->first();
				
				$material_group_sales[$mat_group->id]['total_exchange']=(float)$mat_group_wise_exchange->mat_group_wise_exchange;
				$material_group_sales[$mat_group->id]['material_group_name']=$mat_group->category_name;
				$material_group_sales[$mat_group->id]['mat']=$mat_array;
				$material_group_sales[$mat_group->id]['id']=$mat_group->id;

		 }

		 $price = array_column($material_group_sales, 'total_sales');
		 array_multisort($price, SORT_DESC, $material_group_sales); 

		 $html =""; 
         foreach($material_group_sales as $key => $mat_group_sales){

			$html .= "<tr class='mat_group_sales' mat_group_id='".$mat_group_sales['id']."' mat_group_name='".$mat_group_sales['material_group_name']."'>
						<td class='font-weight-bold  text-left'>".(isset($mat_group_sales['material_group_name'])? $mat_group_sales['material_group_name']:'-')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($mat_group_sales['total_sales'])? number_format($mat_group_sales['total_sales'],2):'0')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($mat_group_sales['total_collection'])? number_format($mat_group_sales['total_collection'],2):'0')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($mat_group_sales['total_return'])? number_format($mat_group_sales['total_return'],2):'0')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($mat_group_sales['total_exchange'])? number_format($mat_group_sales['total_exchange'],2):'0')."</td> 
			         </tr>";

		 }
		 $return['html'] = $html;
        echo json_encode($return);die; 
		  
	 }
    /* MATERIAL GROUP DASHBOARD LIST END */
    /* FETCH REGION LIST FROM HERE */
	public function fetch_total_region_dashboard($year,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	{
		
          $region_group_sales=array();
		  $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		   foreach($region as $region_details){
			   $mat_array=array();

			  $region_wise_sales =DB::table('tbl_route_invoice_details')
			   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS region_wise_sales'))
			   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			   ->where('tbl_route_invoice_header.region_id' ,$region_details->id)
			   ->whereYear('tbl_route_invoice_details.created_at', '=', $year);
			     if($all_warehouse!=0)
			    {
				  $ware_Id=explode(",",$all_warehouse);
				  
				   $region_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
			    }
  
			 if($all_brand!=0 || $all_mat_group!=0)
			  {
				  $brand_Id=explode(",",$all_brand);
				  $mat_group_Id=explode(",",$all_mat_group);
				  $region_wise_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				  if($all_brand!=0)
				  $region_wise_sales->whereIn('tbl_material_master.brand' ,$brand_Id);
				  if($all_mat_group!=0)
				  $region_wise_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			  }
			  $role=login_role_info();
					if($role->is_route_access==1)
					{
						 $region_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
					}

			  $region_sales=$region_wise_sales->get()->first();
			  if(isset($region_sales))	 
			   $sales = $region_sales->region_wise_sales;
			  else 
				$sales = 0 ;
              $region_group_sales[$region_details->id]['total_sales']=(float)$sales;
			   
			   

			   $region_wise_collection =DB::table('tbl_route_collection_details')
			   ->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS region_wise_collection'))
			   ->Join('tbl_route_invoice_header', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_header.id')
			   ->where('tbl_route_invoice_header.region_id' ,$region_details->id)
			   ->whereYear('tbl_route_collection_details.created_at', '=', $year);
			   
              if($all_warehouse!=0)
			   {
				   $reg_Id=explode(",",$all_region);
				   $ware_Id=explode(",",$all_warehouse);
				   $region_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
					if($all_warehouse!=0)
					$region_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
			   }
	
			   if($all_brand!=0 || $all_mat_group!=0)
			   {
				   $brand_Id=explode(",",$all_brand);
				   $mat_group_Id=explode(",",$all_mat_group);
				   $region_wise_collection->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_details.header_id')
				   ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				   if($all_brand!=0)
				   $region_wise_collection->whereIn('tbl_material_master.brand' ,$brand_Id);
				   if($all_mat_group!=0)
				   $region_wise_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);
				   $region_wise_collection->groupBy('tbl_route_collection_details.header_id');		
			   }
			   $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				    $region_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
			   }
			  $region_collection= $region_wise_collection->get()->first();

			  if(isset($region_collection))	
			  $collection = $region_collection->region_wise_collection;
			  else 
				$collection = 0 ;
			   
			   $region_group_sales[$region_details->id]['total_collection']=(float)$collection;

			   $region_wise_return =DB::table('tbl_return_sales_details')
			   ->select(DB::raw('sum(tbl_return_sales_details.total) AS region_wise_return'))
			   ->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id')
			   ->where('tbl_return_sales_header.region' ,$region_details->id)
			   ->whereYear('tbl_return_sales_details.created_at', '=', $year);

			   if($all_warehouse!=0)
			    {
				  $ware_Id=explode(",",$all_warehouse);
				  
				   $region_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
			    }
  
			 if($all_brand!=0 || $all_mat_group!=0)
			  {
				  $brand_Id=explode(",",$all_brand);
				  $mat_group_Id=explode(",",$all_mat_group);
				  $region_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
				  if($all_brand!=0)
				  $region_wise_return->whereIn('tbl_material_master.brand' ,$brand_Id);
				  if($all_mat_group!=0)
				  $region_wise_return->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			  }
			  $role=login_role_info();
			   if($role->is_route_access==1)
			   {
				     $region_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
			   }

			    $region_returns= $region_wise_return->get()->first();

				if(isset($region_returns))	 
			   $return = $region_returns->region_wise_return;
			  else 
				$return = 0 ;
			   
			    $region_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
				->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS region_wise_exchange'))
				->leftJoin('tbl_route_exchange_header', 'tbl_route_exchange_invoice_details.header_id', '=', 'tbl_route_exchange_header.id')
				->leftJoin('tbl_warehouse', 'tbl_route_exchange_header.warehouse_id', '=', 'tbl_warehouse.id')
				->where('tbl_warehouse.region' ,$region_details->id)
				->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
				->get()->first();
			  
			   $region_group_sales[$region_details->id]['total_return']=(float)$return;
			   $region_group_sales[$region_details->id]['total_exchange']= (float)$region_wise_exchange->region_wise_exchange;
			   $region_group_sales[$region_details->id]['region']=$region_details->region_name;
			   $region_group_sales[$region_details->id]['id']=$region_details->id;
			
           
		}
		 $price = array_column($region_group_sales, 'total_sales');
	     array_multisort($price, SORT_DESC, $region_group_sales); 
	
		 $html =""; 
		foreach($region_group_sales as $key => $region_sales){
			
		   $html .= "<tr class='region_sales' region_id='".$region_sales['id']."' region_name='".$region_sales['region']."'>
					   <td class='font-weight-bold  text-left'>".(isset($region_sales['region'])? $region_sales['region']:'-')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($region_sales['total_sales'])? number_format($region_sales['total_sales'],2):'0')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($region_sales['total_collection'])? number_format($region_sales['total_collection'],2):'0')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($region_sales['total_return'])? number_format($region_sales['total_return'],2):'0')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($region_sales['total_exchange'])? number_format($region_sales['total_exchange'],2):'0')."</td> 
					</tr>";

		}
		$return['html'] = $html;
	   echo json_encode($return);die; 
		 
	}
/* End FETCH REGION LIST FROM HERE */
	
/* START FETCH CUSTOMER SEGMENT LIST FROM HERE */
	public function fetch_total_customer_segment_dashboard($year,$all_region,$all_warehouse,$all_brand,$all_mat_group)
	{
          $customer_group_sales=array();
		  $customer_category =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		   foreach($customer_category as $category_details){
			$cust_seg_array=array();
			   $customer_master =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_category' ,$category_details->id);
                foreach($customer_master as  $customer){
				 $cust_seg_array[]=  $customer->id;
                 
			   }
			 $customer_sales =DB::table('tbl_route_invoice_details')
			   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS customer_wise_sales'))
			   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			   ->whereIn('tbl_route_invoice_header.customer_name' ,$cust_seg_array)
			   ->whereYear('tbl_route_invoice_details.created_at', '=', $year);
			   if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					if($all_region!=0)
					$customer_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					if($all_warehouse!=0)
					$customer_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
		
				if($all_brand!=0 || $all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					$customer_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_brand!=0)
					$customer_sales->whereIn('tbl_material_master.brand' ,$brand_Id);
					if($all_mat_group!=0)
					$customer_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);
						
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$customer_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
					$customer_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
				}

				$customer_salesA=$customer_sales->get()->first();	
				if(isset($customer_salesA))	 
				$sales = $customer_salesA->customer_wise_sales;
				else 
				$sales = 0 ;
			
			   $customer_wise_sales[$category_details->id]['total_sales']=(float)$sales;
			   
			   

			   $customer_wise_collection =DB::table('tbl_route_collection_details')
			   ->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS customer_wise_collection'))
			   ->Join('tbl_route_invoice_header', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_header.id')
			   ->whereIn('tbl_route_invoice_header.customer_name' ,$cust_seg_array)
			   ->whereYear('tbl_route_collection_details.created_at', '=', $year);
			   if($all_region!=0 || $all_warehouse!=0)
			   {
				   $reg_Id=explode(",",$all_region);
				   $ware_Id=explode(",",$all_warehouse);
				   $customer_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');;
				   if($all_region!=0)
				   $customer_wise_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
				   if($all_warehouse!=0)
				   $customer_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
			   }
	
			   if($all_brand!=0 || $all_mat_group!=0)
			   {
				   $brand_Id=explode(",",$all_brand);
				   $mat_group_Id=explode(",",$all_mat_group);
				   $customer_wise_collection->leftJoin('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_details.header_id')->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				   if($all_brand!=0)
				   $customer_wise_collection->whereIn('tbl_material_master.brand' ,$brand_Id);		
				   if($all_mat_group!=0)
					$customer_wise_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);	
			   }
			   $role=login_role_info();
				if($role->is_route_access==1)
				{
					$customer_wise_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
					$customer_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
				}
	
	
			   $customer_wise_collectiona=$customer_wise_collection->get()->first();	
			   if(isset($customer_wise_collectiona))	 
			   $collection = $customer_wise_collectiona->customer_wise_collection;
			   else 
			   $collection = 0 ;
			   
			   $customer_wise_sales[$category_details->id]['total_collection']=(float)$collection;

			   $customer_wise_return =DB::table('tbl_return_sales_details')
			   ->select(DB::raw('sum(tbl_return_sales_details.total) AS customer_wise_return'))
			   ->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id')
			   ->whereIn('tbl_return_sales_header.customer_id' ,$cust_seg_array)
			   ->whereYear('tbl_return_sales_details.created_at', '=', $year);

				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					if($all_region!=0)
					$customer_wise_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
					if($all_warehouse!=0)
					$customer_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
				}

				if($all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$customer_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
					if($all_brand!=0)
						$customer_wise_return->whereIn('tbl_material_master.brand' ,$brand_Id);
						if($all_mat_group!=0)
						$customer_wise_return->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);	
				}
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$customer_wise_return->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 
					$customer_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
				}


			   $customer_wise_returna=$customer_wise_return->get()->first();	
			   if(isset($customer_wise_returna))	 
			   $returns = $customer_wise_returna->customer_wise_return;
			   else 
			   $returns = 0 ;
			   
			    $customer_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
				->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS customer_wise_exchange'))
				->leftJoin('tbl_route_exchange_header', 'tbl_route_exchange_invoice_details.header_id', '=', 'tbl_route_exchange_header.id')
				->whereIn('tbl_route_exchange_header.customer_id' ,$cust_seg_array)
				->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
				->get()->first();
			  
			   $customer_wise_sales[$category_details->id]['total_return']=(float)$returns;
			   $customer_wise_sales[$category_details->id]['total_exchange']= (float)$customer_wise_exchange->customer_wise_exchange;
			   $customer_wise_sales[$category_details->id]['category']=$category_details->customer_category_name;
			   $customer_wise_sales[$category_details->id]['id']=$category_details->id;
			
           
		}
		$price = array_column($customer_wise_sales, 'total_sales');
		array_multisort($price, SORT_DESC, $customer_wise_sales); 
		$html =""; 
		foreach($customer_wise_sales as $key => $customer_seg){
			
		   $html .= "<tr class='customer_seg' customer_seg_id='".$customer_seg['id']."' customer_seg_name='".$customer_seg['category']."'>
					   <td class='font-weight-bold  text-left'>".(isset($customer_seg['category'])? $customer_seg['category']:'-')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($customer_seg['total_sales'])? number_format($customer_seg['total_sales'],2):'0')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($customer_seg['total_collection'])? number_format($customer_seg['total_collection'],2):'0')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($customer_seg['total_return'])? number_format($customer_seg['total_return'],2):'0')."</td> 
					   <td class='font-weight-bold  text-left'>".(isset($customer_seg['total_exchange'])? number_format($customer_seg['total_exchange'],2):'0')."</td> 
					</tr>";

		}
		$return['html'] = $html;
	   echo json_encode($return);die; 
		 
	}

	/* END FETCH CUSTOMER SEGMENT LIST FROM HERE */

             // Dashboard Bottom 10 SALESMAN PERFORMANCE
    public function fetch_total_collection_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group)
     {
		
	    $month_collection =DB::table('tbl_route_collection_details')
			->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS month_collection'))
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
			if($all_region!=0 || $all_warehouse!=0)
			{
				$reg_Id=explode(",",$all_region);
				$ware_Id=explode(",",$all_warehouse);
				$month_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
				 if($all_region!=0)
				 $month_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
				 if($all_warehouse!=0)
				 $month_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
			}

		   if($all_brand!=0 || $all_mat_group!=0)
			{
				$brand_Id=explode(",",$all_brand);
				$mat_group_Id=explode(",",$all_mat_group);
				$month_collection->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_details.header_id')
				->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				if($all_brand!=0)
				$month_collection->whereIn('tbl_material_master.brand' ,$brand_Id);
				if($all_mat_group!=0)
				$month_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);
				$month_collection->groupBy('tbl_route_collection_details.header_id');		
			}
			   $role=login_role_info();
				if($role->is_route_access==1)
				{
					$month_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
					$month_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
				}
             

             $total_collection=$month_collection->get()->first();
			
			if(isset($total_collection))	 
			return $total_collection->month_collection;
			else 
			  return 0 ;
			
	   }

               //Dashboard Bottom 10 ROUTE PERFORMANCE	

    public function fetch_total_invoice_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group)
     {
		 $month_sales =DB::table('tbl_route_invoice_details')
	     ->select(DB::raw('sum(tbl_route_invoice_details.total) AS month_sales'))
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

		 if($all_region!=0 || $all_warehouse!=0)
			{
				$reg_Id=explode(",",$all_region);
				$ware_Id=explode(",",$all_warehouse);
				$month_sales->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
				 if($all_region!=0)
				 $month_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
				 if($all_warehouse!=0)
				 $month_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
			}

		   if($all_brand!=0 || $all_mat_group!=0)
			{
				$brand_Id=explode(",",$all_brand);
				$mat_group_Id=explode(",",$all_mat_group);
				$month_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				if($all_brand!=0)
				$month_sales->whereIn('tbl_material_master.brand' ,$brand_Id);
				if($all_mat_group!=0)
				$month_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			}
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$month_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$month_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			}

		
	     $month_salesa=$month_sales->get()->first();	 
	    if(isset($month_salesa))	 
		     return $month_salesa->month_sales;
		  else 
		     return 0 ;
	 }
 
	 public function fetch_total_customer_dashboard($form_daete,$to_date)
     {
		$month_sales =DB::table('tbl_route_invoice_details')
	    ->select(DB::raw('sum(tbl_route_invoice_details.total) AS month_sales'))
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
		->get()->first();	 
		 return $month_sales->month_sales;
	 }

      /* BRAND WISE SALES LIST IS START */

    public function fetch_total_brand_dashboard($year,$all_region,$all_warehouse,$all_brand,$all_mat_group)
       {
		  
		   $brand_sales=array();
		   $brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	    	foreach($brand as $brand_data){

				$mat_array=array();
                $material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('brand' ,$brand_data->id);
                foreach($material_master as  $material){
				 $mat_array[]=  $material->id;
                 
			   }

                $brand_wise_sales =DB::table('tbl_route_invoice_details')
				->select(DB::raw('sum(tbl_route_invoice_details.total) AS brand_wise_sales'))
				->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
				->whereYear('tbl_route_invoice_details.created_at', '=', $year);

				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					$brand_wise_sales->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
					 if($all_region!=0)
					 $brand_wise_sales->whereIn('tbl_route_invoice_header.region_id' ,$reg_Id);
					 if($all_warehouse!=0)
					 $brand_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id' ,$ware_Id);	
				}
	
			   if($all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					$brand_wise_sales->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_mat_group!=0)
					$brand_wise_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
				}
				$role=login_role_info();
			if($role->is_route_access==1)
			{
				$brand_wise_sales->WhereIn('tbl_route_invoice_header.region_id',explode(",",$role->regin_id)); 
				$brand_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));  
			}
	 
			    $brand_wise_salesa=$brand_wise_sales->get()->first();	
				if(isset($brand_wise_salesa))	 
			     $sales = $brand_wise_salesa->brand_wise_sales;
			     else 
				$sales = 0 ;
				
				$brand_sales[$brand_data->id]['total_sales']=(float) $sales;

				$brand_wise_collection =DB::table('tbl_route_collection_details')
				->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS brand_wise_collection'))
				->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_collection_details.header_id')
				->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
				->whereYear('tbl_route_collection_details.created_at', '=', $year);

				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					$brand_wise_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');;
					 if($all_region!=0)
					 $brand_wise_collection->whereIn('tbl_route_collection_header.region' ,$reg_Id);
					 if($all_warehouse!=0)
					 $brand_wise_collection->whereIn('tbl_route_collection_header.warehouse_id' ,$ware_Id);	
				}
	
			   if($all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					$brand_wise_collection->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
					if($all_mat_group!=0)
					$brand_wise_collection->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
				}
				  $role=login_role_info(); 
				 if($role->is_route_access==1)
					{
						$brand_wise_collection->WhereIn('tbl_route_collection_header.region',explode(",",$role->regin_id)); 
						$brand_wise_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id));  
					}
	 
			    $brand_wise_collectiona=$brand_wise_collection->get()->first();	
				if(isset($brand_wise_collectiona))	 
			     $collection = $brand_wise_collectiona->brand_wise_collection;
			     else 
				$collection = 0 ;
				 
				$brand_sales[$brand_data->id]['total_collection']=(float)$collection;

				$brand_wise_return =DB::table('tbl_return_sales_details')
				->select(DB::raw('sum(tbl_return_sales_details.total) AS brand_wise_return'))
				->whereIn('tbl_return_sales_details.material_id' ,$mat_array)
				->whereYear('tbl_return_sales_details.created_at', '=', $year);

				if($all_region!=0 || $all_warehouse!=0)
				{
					$reg_Id=explode(",",$all_region);
					$ware_Id=explode(",",$all_warehouse);
					$brand_wise_return->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id');;
					 if($all_region!=0)
					 $brand_wise_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
					 if($all_warehouse!=0)
					 $brand_wise_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
				}
	
			   if($all_mat_group!=0)
				{
					$brand_Id=explode(",",$all_brand);
					$mat_group_Id=explode(",",$all_mat_group);
					$brand_wise_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
					if($all_mat_group!=0)
					$brand_wise_return->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
				}
				$role=login_role_info(); 
				if($role->is_route_access==1)
				   {
					   $brand_wise_return->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 
					   $brand_wise_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id));  
				   }
	 
			    $brand_wise_returna=$brand_wise_return->get()->first();	
				if(isset($brand_wise_returna))	 
			     $returns = $brand_wise_returna->brand_wise_return;
			     else 
				$returns = 0 ;
				 
				$brand_wise_exchange =DB::table('tbl_route_exchange_invoice_details')
				->select(DB::raw('sum(tbl_route_exchange_invoice_details.amount) AS brand_wise_exchange'))
				->whereIn('tbl_route_exchange_invoice_details.material_id' ,$mat_array)
				->whereYear('tbl_route_exchange_invoice_details.created_at', '=', $year)
				->get()->first();
				
				$material_group_sales[$brand_data->id]['total_exchange']=(float)$brand_wise_exchange->brand_wise_exchange;
				$brand_sales[$brand_data->id]['total_return']=(float)$returns;
			    $brand_sales[$brand_data->id]['brand_name']=$brand_data->brand_name;
			    $brand_sales[$brand_data->id]['id']=$brand_data->id;
				 
		 }

		 $price = array_column($brand_sales, 'total_sales');
		 array_multisort($price, SORT_DESC, $brand_sales); 

		 $html =""; 
         foreach($brand_sales as $key => $brand_details){

			$html .= "<tr class='brand_sales' brand_id='".$brand_details['id']."' brand_name='".$brand_details['brand_name']."'>
						<td class='font-weight-bold  text-left'>".(isset($brand_details['brand_name'])? $brand_details['brand_name'] :'-')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($brand_details['total_sales'])? number_format($brand_details['total_sales'],2):'0')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($brand_details['total_collection'])? number_format($brand_details['total_collection'],2):'0')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($brand_details['total_return'])? number_format($brand_details['total_return'],2):'0')."</td> 
						<td class='font-weight-bold  text-left'>".(isset($brand_details['total_exchange'])? number_format($brand_details['total_exchange'],2):'0')."</td> 
			         </tr>";

		 }
		 $return['html'] = $html;
        echo json_encode($return);die; 
		 
	 }			 
  /* BRAND WISE SALES LIST IS END */
  
		public function fetch_today_customer_function($all_region,$all_warehouse,$all_route){

			$reg_Id=explode(",",$all_region);
			$ware_Id=explode(",",$all_warehouse);
			$rout_Id=explode(",",$all_route);

			$today_customer = DB::table('tbl_customer as c')
			->select(
				'c.id'
			)
			->where('c.customer_type',1)
			->where('c.status','active')
			->whereDate('c.created_at',Carbon::today());

			if($all_region!=0 )
			{
				$today_customer->whereIn('c.region',$reg_Id);
			}

			if($all_warehouse!=0 )
			{
				$today_customer->leftJoin('tbl_route as r','r.id','=','c.route_id');
				$today_customer->whereIn('r.warehouse_id',$ware_Id);
			}

			if($all_route!=0 )
			{
				$today_customer->whereIn('c.route_id',$rout_Id);
			}
			   $role=login_role_info(); 
				if($role->is_route_access==1)
				   {
					   $today_customer->WhereIn('c.region',explode(",",$role->regin_id)); 
					   $today_customer->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
					   $today_customer->WhereIn('c.route_id',explode(",",$role->route_id));  

				   }
			

			$today_customer = count($today_customer->get());

			return $today_customer;

		}

		public function fetch_month_customer_function($all_region,$all_warehouse,$all_route){

			$reg_Id=explode(",",$all_region);
			$ware_Id=explode(",",$all_warehouse);
			$rout_Id=explode(",",$all_route);


			$month_customer = DB::table('tbl_customer as c')
			->select(
				'c.id'
			)
			->where('c.customer_type',1)
			->where('c.status','active')
			->whereMonth('c.created_at', date('m'))
			->whereYear('c.created_at', date('Y'));

			if($all_region!=0 )
			{
				$month_customer->whereIn('c.region',$reg_Id);
			}

			if($all_warehouse!=0 )
			{
				
				$month_customer->leftJoin('tbl_route as r','r.id','=','c.route_id');
				$month_customer->whereIn('r.warehouse_id',$ware_Id);
			}

			if($all_route!=0 )
			{
				$month_customer->whereIn('c.route_id',$rout_Id);
			}
			$role=login_role_info(); 
			if($role->is_route_access==1)
			   {
				   $month_customer->WhereIn('c.region',explode(",",$role->regin_id)); 
				   $month_customer->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				   $month_customer->WhereIn('c.route_id',explode(",",$role->route_id));  

			   }

			$month_customer = count($month_customer->get());

			return $month_customer;

			
		
		}

		public function fetch_total_customer_function($all_region,$all_warehouse,$all_route){

			$reg_Id=explode(",",$all_region);
			$ware_Id=explode(",",$all_warehouse);
			$rout_Id=explode(",",$all_route);


			$total_customer = DB::table('tbl_customer as c')
			->select(
				'c.id'
			)
			->where('c.customer_type',1)
			->where('c.status','active');

			if($all_region!=0 )
			{
				$total_customer->whereIn('c.region',$reg_Id);
			}

			if($all_warehouse!=0 )
			{
				
				$total_customer->leftJoin('tbl_route as r','r.id','=','c.route_id');
				$total_customer->whereIn('r.warehouse_id',$ware_Id);
			}

			if($all_route!=0 )
			{
				$total_customer->whereIn('c.route_id',$rout_Id);
			}
			$role=login_role_info(); 
			if($role->is_route_access==1)
			   {
				   $total_customer->WhereIn('c.region',explode(",",$role->regin_id)); 
				   $total_customer->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				   $total_customer->WhereIn('c.route_id',explode(",",$role->route_id));  

			   }

			$total_customer = count($total_customer->get());

			return $total_customer;

		}

		public function fetch_pending_approval_function($all_region,$all_warehouse,$all_route){


			$reg_Id=explode(",",$all_region);
			$ware_Id=explode(",",$all_warehouse);
			$rout_Id=explode(",",$all_route);
 
			$pending_customer = DB::table('tbl_pending_customer as p')
			->select(
				'p.id'
			)
			->where('p.approval_status','Pending');

			if($all_region!=0 )
			{
				$pending_customer->whereIn('p.region',$reg_Id);
			}

			if($all_warehouse!=0 )
			{
				
				$pending_customer->leftJoin('tbl_route as r','r.id','=','p.route_id');
				$pending_customer->whereIn('r.warehouse_id',$ware_Id);
			}

			if($all_route!=0 )
			{
				$pending_customer->whereIn('p.route_id',$rout_Id);
			}
			$role=login_role_info(); 
			if($role->is_route_access==1)
			   {
				   $pending_customer->WhereIn('p.region',explode(",",$role->regin_id)); 
				   $pending_customer->WhereIn('r.warehouse_id',explode(",",$role->warehouse_id));  
				   $pending_customer->WhereIn('p.route_id',explode(",",$role->route_id));  

			   }
		
			$pending_customer =  count($pending_customer->get());

			return $pending_customer;
		}
 

	public function fetch_monthly_trend_graph_function($all_region,$all_warehouse,$all_route){

		$reg_Id=explode(",",$all_region);
		$ware_Id=explode(",",$all_warehouse);
		$rout_Id=explode(",",$all_route);

		$month_sale=array();
		$array_set=array();
		$final_array=array();
		$reg_Id=explode(",",$all_region);

		$chart_data =DB::table('tbl_customer as c')
		->select(
			DB::raw('count(c.id) AS total_customer'),
			DB::raw('MONTHNAME(c.created_at) month')
		)
		->where('c.customer_type',1)
		->where('c.status','active')
		->whereYear('c.created_at', date('Y'))
		->groupby('month');
		 
		if($all_region!=0 )
		{
			$chart_data->whereIn('c.region',$reg_Id);
		}
		if($all_warehouse!=0 )
		{
			
			$chart_data->leftJoin('tbl_route as r','c.route_id','=','r.id');
			$chart_data->whereIn('r.warehouse_id',$ware_Id);
		}
	
		if($all_route!=0 )
		{
			$chart_data->whereIn('c.route_id',$rout_Id);
		}
	 	   

		$chart_data = $chart_data->get();


		foreach($chart_data as $month_wise)
		{
		   $month_sale[substr($month_wise->month,0,3)]= (int)$month_wise->total_customer;
		}
        
		$month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		foreach($month as $key=> $month_name)
		{
			  
			$total_customer   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
			$final_array[$key]['label']=$month_name;
			$final_array[$key]['y']=$total_customer;
		}
	  
	  return $final_array;

	}

	public function customer_by_expense_graph_function($all_region,$all_warehouse,$all_route){
	
		$reg_Id=explode(",",$all_region);
		$ware_Id=explode(",",$all_warehouse);
		$rout_Id=explode(",",$all_route);
       
		$category_region=array();
		$category_sale=array();
		$array_set=array();
		$final_array=array();
		$array_region=array();
		$new=array();
		 
		$chart_data =CustomerModel::select(DB::raw('count(tbl_customer.id) AS total_customer'),'tbl_region.region_name','tbl_customer_category.customer_category_name','tbl_customer_category.id as cat_id')
			->leftJoin('tbl_customer_category', function ($join) {
				$join->on('tbl_customer_category.id', '=', 'tbl_customer.customer_category');
			})
			->leftJoin('tbl_region', function ($join) {
				$join->on('tbl_region.id', '=', 'tbl_customer.region');
			})
			->where('tbl_customer.status','active')
			->groupby('tbl_customer.customer_category') 
		    ->groupby('tbl_customer.region')
			;  
			
		if($all_region!=0 )
		{
			 
			$chart_data->whereIn('tbl_customer.region',$reg_Id);
		}
		if($all_warehouse!=0 )
		{
			
			$chart_data->leftJoin('tbl_route as r','tbl_customer.route_id','=','r.id');
			$chart_data->whereIn('r.warehouse_id',$ware_Id);
		}
	
		if($all_route!=0 )
		{
			$chart_data->whereIn('tbl_customer.route_id',$rout_Id);
		}
	 	   
          $chart_data = $chart_data->get();

		  foreach($chart_data as $chartdata){
			   $array_region[$chartdata->cat_id][$chartdata->region_name]=$chartdata->total_customer;

		  }

		/*   dd($array_region); */

		$category=CustomerCategoryModel::select('customer_category_name','id')->where('status','active')->get();

		$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	
		foreach($category as $key1 =>$category_name)
		{
		    $final_array['cat'][]=$category_name->customer_category_name;
		
		}

		foreach($region as $key=> $region_data){
			foreach($category as $key1=> $category_name)
			{

				$new[] = isset($array_region[$category_name->id][$region_data->region_name]) ? $array_region[$category_name->id][$region_data->region_name] : 0;
				
			}
			
			$array_set[]=array(
			                  	        'name' => $region_data->region_name,
			                            'data' => $new
			);
		
			$new=array();
		}
	     $final_array['ser']=$array_set;  
	
	    return $final_array;  

	}


	public function fetch_customer_region_function($id){

		$graph_value = array();

		$region_customer = DB::table('tbl_customer as c')
		->leftJoin('tbl_customer_category as cc','cc.id','=','customer_category')
		->select(
			DB::raw('count(cc.id) AS region_customer')
		)

		->where('c.customer_type',1)
		->where('c.status','active')
		->where('c.region',$id)
		->groupby('c.region')
		->get()
		->first();

		$customer_category = DB::table('tbl_customer_category')->select('id','customer_category_name')->where('status','active')->get()->all();
		

		foreach($customer_category as $key => $category){

				$category_customer[$key] = DB::table('tbl_customer as c')
				->leftJoin('tbl_customer_category as cc','cc.id','=','customer_category')
				->select(
					DB::raw('count(c.id) AS category_customer')
				)
		
				->where('c.customer_type',1)
				->where('c.status','active')
				->where('c.region',$id)
				->where('c.customer_category',$category->id)
				->groupby('c.customer_category')
				->get()->first();

				$graph_value[$key]['y'] = ($category_customer[$key] == null ? 0 : (int)number_format($category_customer[$key]->category_customer/$region_customer->region_customer * 100));
//dd($graph_value);
		}

		return $graph_value;
		
		
	}
    
	public function date_filter($from_date,$to_date)
	{
		  
		$customer = CustomerModel::select('tbl_customer.id', 
		'tbl_customer.customer_code as c_code',
		'tbl_customer.customer_name as c_name','tbl_customer_category.customer_category_name', 
		 DB::raw("(SELECT SUM(total_invoice_value) FROM tbl_route_invoice_header WHERE date(created_at) >= '".$from_date."' AND  date(created_at) <= '".$to_date."' AND customer_name=tbl_customer.id group by customer_name) as last_transaction"),  
		  DB::raw("(SELECT SUM(total_invoice_value) FROM tbl_return_sales_header WHERE date(created_at) >= '".$from_date."' AND  date(created_at) <= '".$to_date."' AND customer_id=tbl_customer.id) as total_invoice_value"),
		  DB::raw("(SELECT SUM(amount) FROM tbl_route_exchange_header WHERE date(created_at) >= '".$from_date."' AND  date(created_at) <= '".$to_date."' AND customer_id=tbl_customer.id group by customer_id) as amount"),
		  DB::raw("(SELECT SUM(total_invoice_amount) FROM tbl_outstanding_details WHERE  date(tbl_outstanding_details.created_at) >= '".$from_date."' AND  date(tbl_outstanding_details.created_at) <= '".$to_date."' AND customer_id=tbl_customer.id group by customer_id) as total_invoice_amount"), 
          DB::raw("(SELECT SUM(total_outstanding) FROM tbl_route_collection_details 
		  left join tbl_route_collection_header on tbl_route_collection_header.id = tbl_route_collection_details.header_id  
		  WHERE date(tbl_route_collection_details.created_at) >= '".$from_date."' AND  date(tbl_route_collection_details.created_at) <= '".$to_date."' AND tbl_route_collection_header.customer_id = tbl_customer.id group by tbl_route_collection_header.customer_id) as total_collection"),  
          DB::Raw("(SELECT Date(tbl_route_invoice_header.created_at) as created_at FROM tbl_route_invoice_header WHERE date(created_at) >= '".$from_date."' AND  date(created_at) <= '".$to_date."' AND customer_name=tbl_customer.id group by customer_name) as date"),
          DB::Raw("(SELECT SUM(total_invoice_value) FROM tbl_route_invoice_header WHERE date(created_at) >= '".$from_date."' AND  date(created_at) <= '".$to_date."' AND customer_name=tbl_customer.id group by customer_name) as per_day ")     
		  )
		   ->leftjoin('tbl_customer_category','tbl_customer.id','=','tbl_customer_category.id')
		   ->where('tbl_customer.customer_type',1)
		   ->where('tbl_customer.status','active') 
		   ->groupby('tbl_customer.id')
		   ->orderBy('per_day','desc')
		  ->get();  
	 // dd($customer);
		  $customers = array(); 

	   foreach($customer as $key => $cus_data)
	   {
			
		   $customers[$key] = $cus_data;
		   $customers[$key]->date =$cus_data->date;
		   $customers[$key]->per_day =number_format($cus_data->per_day,2);
		   $customers[$key]->last_transaction = number_format($cus_data->last_transaction,2);
		   $customers[$key]->total_collection = number_format($cus_data->total_collection,2);
		   $customers[$key]->total_invoice_value = number_format($cus_data->total_invoice_value,2);
		   $customers[$key]->amount = number_format($cus_data->amount,2);
		   $customers[$key]->total_invoice_amount = number_format($cus_data->total_invoice_amount,2);
		   
         }
            //dd($customers);

		 $html="<table class='table order-list table table-bordered datess' style='width:100%; height:100%;
		'> 
		 <tr>
		                     <thead>
							 <th class='text-right'>S. No.</th>
							 <th class='text-left'>Customer Code</th>
							 <th class='text-left'>Customer Name</th>
							 <th class='text-left'>Customer Segment</th>
							 <th class='text-left'>Last Transanction</th>
							  
							 <th class='text-right'>Total Invoice (Amount)</th>
							 <th class='text-right'>Total Collection</th>
							 <th class='text-right'>Total Return</th>
							 <th class='text-right'>Total Exchange</th>
							 <th class='text-right'>Pending Amount</th>
							</thead><tr>";
							
		 $i = 1;
		  
		//  $count=count($customers);	
		//  if($count<1)
		// 	{
		// 	$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
        //     }
		// 	else
		//     {
			 
		foreach($customers as $cust)
		{
			if($cust->last_transaction!='0'){
			 
			$html .= "<tbody><tr>
			<td class='font-weight-bold  text-right'>".$i++."</td>
			<td class='font-weight-bold  text-left'>".$cust->c_code."</td>
			<td class='font-weight-bold  text-left'>".ucfirst($cust->c_name)."</td>
			<td class='font-weight-bold  text-left'>".ucfirst($cust->customer_category_name)."</td>
			<td class='font-weight-bold  text-left'>".$cust->date."</td>
			  
			<td class='font-weight-bold  text-right'>".$cust->last_transaction."</td>
			<td class='font-weight-bold  text-right'>".$cust->total_collection."</td>
		    <td class='font-weight-bold  text-right'>".$cust->total_invoice_value."</td>
			<td class='font-weight-bold  text-right'>".$cust->amount."</td>
			<td class='font-weight-bold  text-right'>".$cust->total_invoice_amount."</td> ";
			}
		}
		 
		$html .="  
		</tr>
			</tbody>"; 
	// }
	$html .=" </table>";
	$return['html'] = $html;
	echo json_encode($return);die;
       
	}


	public function customer_list()
	{

		$customer = DB::table('tbl_customer as c')
		->leftJoin('tbl_customer_category as cc','c.customer_category','=','cc.id')
		->select(
			'c.customer_code',
			'c.id',
			'c.customer_name',
			'cc.customer_category_name'
		)
		->where('c.customer_type',1)
		->where('c.status','active')
		->get();

 
		$customers = array();

		foreach($customer as $key => $cus_data)
		{
			$customers[$key] = $cus_data;

			$customers[$key]->last_transaction = number_format(rand(1000,100000));
			$customers[$key]->invoice_total = number_format(rand(1000,100000));
			$customers[$key]->total_target = number_format(rand(1000,100000));
			$customers[$key]->total_invoice = number_format(rand(1000,100000));
			$customers[$key]->total_collection = number_format(rand(1000,100000));
			$customers[$key]->total_return = number_format(rand(1000,100000));
			$customers[$key]->total_exchange = number_format(rand(1000,100000));
			$customers[$key]->pending_amount = number_format(rand(1000,100000));
		}



		$i = 1;
		foreach($customer as $cust)
		{


			$html .= "<tr>
			<td class='font-weight-bold  text-left'>".$i."</td>
			<td class='font-weight-bold  text-left'>".$customers->customer_code."</td>
			<td class='font-weight-bold  text-left'>".$customers->customer_name."</td>
			<td class='font-weight-bold  text-left'>".$customers->customer_category_name."</td>
			<td class='font-weight-bold  text-left'>".$customers->last_transaction."</td>
			<td class='font-weight-bold  text-left'>".$customers->invoice_total."</td>
			<td class='font-weight-bold  text-left'>".$customers->total_target."</td>
			<td class='font-weight-bold  text-left'>".$customers->total_invoice."</td>
			<td class='font-weight-bold  text-left'>".$customers->total_collection."</td>
			<td class='font-weight-bold  text-left'>".$customers->total_return."</td>
			<td class='font-weight-bold  text-left'>".$customers->total_exchange."</td>
			<td class='font-weight-bold  text-left'>".$customers->pending_amount."</td>
			</tr>";



			$i++;
		}

		$i = 1;
 
	}

	public function view_id($id){
		$data = DB::table('tbl_customer as c')
		 ->select('c.id')
		 ->where('c.id', '=', $id)
		->get();
	 
		return redirect(route('Master_Configuration.customer_view'),compact('data'));
		 
	}



}
