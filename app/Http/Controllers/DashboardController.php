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
use App\Models\WarehouseModel;
use Carbon\Carbon;

use Session;
class DashboardController extends Controller
 {
   public function index(Request $request)
	{  
        $now = date('Y-m-d');
		$previous=   date('Y-m-d', strtotime('-1 day'));
	   $today_sales =DB::table('tbl_route_invoice_details')
	          ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id') 
	          ->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'))
			  ->where('tbl_route_invoice_header.is_counter', '=', '0') 
			  ->whereDate('tbl_route_invoice_details.created_at', '<=', $now ) 
		      ->whereDate('tbl_route_invoice_details.created_at', '>=', $now ) 
			  ->get()->first();	 
	         
			   
		$yesterday_sales =DB::table('tbl_route_invoice_header')
	          ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS yesterday_sales'))
			  ->where('tbl_route_invoice_header.is_counter', '=', '0') 
			   ->whereDate('created_at', '<=', $previous) 
		    	->whereDate('created_at', '>=', $previous ) 
			  ->groupBy('created_at')
			  ->get()->first();	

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

			  $today_return =DB::table('tbl_return_sales_details')
	          ->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id') 
	          ->select(DB::raw('sum(tbl_return_sales_details.total) AS today_return'))
			  ->where('tbl_return_sales_header.status', '=', 'approved') 
			  ->whereDate('tbl_return_sales_details.created_at', '<=', $now ) 
		      ->whereDate('tbl_return_sales_details.created_at', '>=', $now ) 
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
				  $warehouse = WarehouseModel::where('warehouse_type', '=',1)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
	   
			   }else {  
				$warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type' ,0);
			   }  
				foreach($warehouse as $key=> $war){
	  
				  $all_warehouse[$key] = $war->id; 
			   
				}

				$role=login_role_info();
				if($role->is_route_access==1)
				{	
                   $distibutor =CustomerModel::where('customer_type', 2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get()->sortByDesc('id');
		
				}else {  
					$distibutor =CustomerModel::where('customer_type', 2)->where('status', '=', 'active')->get()->sortByDesc('id');
				
				}  
				 foreach($distibutor as $key=> $war){
	   
				   $all_distibutor[$key] = $war->id; 
				
				 }
				// dd($distibutor);
			
		 
			 $distId=implode(",",$all_distibutor);
			 $warId=implode(",",$all_warehouse);
			  $brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

			  foreach($brand as $key=> $brands){
	
				$all_brand[$key] = $brands->id; 
			 
			 }
		 
			 $brandId=implode(",",$all_brand);

			  $material_group =DB::table('tbl_material_category')
			  ->select('tbl_material_category.id','tbl_material_category.category_name')
			  ->where('status','=','active')
		      ->get()->all();	

			  foreach($material_group as $key=> $mat_group){
	
				$all_mat_group[$key] = $mat_group->id; 
			 
			 }
		 
			 $mat_groupId=implode(",",$all_mat_group);


			 $material_list =DB::table('tbl_material_master')
			 ->select('tbl_material_master.id','tbl_material_master.material_name')
			 ->where('status','=','active')
			 ->orderByDesc('id')
			 ->get()->all();	

			 foreach($material_list as $key=> $mat_list){
   
			   $all_mat_list[$key] = $mat_list->id; 
			
			}
		
			$mat_listId=implode(",",$all_mat_list);
			//dd($mat_listId); 
			$currency = DB::table('tbl_user')
			->leftJoin('tbl_company','tbl_user.company_id','=','tbl_company.id')
			->leftJoin('tbl_currency_type','tbl_company.currency_id','=','tbl_currency_type.id')
			->select('tbl_currency_type.currency_notation')
			->where('tbl_user.id',session()->get('user_id'))
			->get()->first();
			

			//SALES REVENUE VS TARGET tbl_salesman_target_header  tbl_route_invoice_header

			 // Import the Carbon library

			 $now = Carbon::now();
			 $selectedMonth = $now->format('m');
			 $selectedYear = $now->format('Y');
			 
			 $sales_months_wise = DB::table('tbl_route_invoice_header')
				 ->select(DB::raw('SUM(tbl_route_invoice_header.total_gross) AS total_gross'))
				 ->where('tbl_route_invoice_header.is_counter', '=', '0') 
				 ->whereMonth('tbl_route_invoice_header.created_at', '=', $selectedMonth)
				 ->get()
				 ->first();
			 
			 $totalGrossMonth = ($sales_months_wise && $sales_months_wise->total_gross !== null)
				 ? round($sales_months_wise->total_gross, 2)
				 : 0;
			 
			 $sales_year_wise = DB::table('tbl_route_invoice_header')
				 ->select(DB::raw('SUM(tbl_route_invoice_header.total_gross) AS total_gross'))
				 ->where('tbl_route_invoice_header.is_counter', '=', '0') 
				 ->whereYear('tbl_route_invoice_header.created_at', '=', $selectedYear)
				 ->get()
				 ->first();
			 
			 $totalGrossYear = ($sales_year_wise && $sales_year_wise->total_gross !== null)
				 ? round($sales_year_wise->total_gross, 2)
				 : 0;
			 
			 $target_months_wise = DB::table('tbl_salesman_target_header')
				 ->select(DB::raw('SUM(tbl_salesman_target_header.monthaly_target) AS monthaly_target'))
				 ->where('tbl_salesman_target_header.status', '=', 'active') 
				 ->where('tbl_salesman_target_header.target_category', '=', '6') 
				 ->whereMonth('tbl_salesman_target_header.created_at', '=', $selectedMonth)
				 ->get()
				 ->first();
			 
			 $totalTargetMonth = ($target_months_wise && $target_months_wise->monthaly_target !== null)
				 ? round($target_months_wise->monthaly_target, 2)
				 : 0;
			 
			 $target_years_wise = DB::table('tbl_salesman_target_header')
				 ->select(DB::raw('SUM(tbl_salesman_target_header.monthaly_target) AS monthaly_target'))
				 ->where('tbl_salesman_target_header.status', '=', 'active') 
				 ->where('tbl_salesman_target_header.target_category', '=', '6') 
				 ->whereYear('tbl_salesman_target_header.created_at', '=', $selectedYear)
				 ->get()
				 ->first();
			 
			 $totalTargetYear = ($target_years_wise && $target_years_wise->monthaly_target !== null)
				 ? round($target_years_wise->monthaly_target, 2)
				 : 0;
			 
			 $finaltotalGrossYear = 0;
			 $finaltotalGrossMonth = 0;
			 
			 if ($totalTargetMonth != 0) {
				 $finaltotalGrossMonth = round(($totalGrossMonth) / ($totalTargetMonth), 2);
			 }
			 
			 if ($totalTargetYear != 0) {
				 $finaltotalGrossYear = round(($totalGrossYear) / ($totalTargetYear), 2);
			 }
			 

			// 	dd($totalGrossYear,$totalTargetYear,$finaltotalGrossYear,$finaltotalGrossMonth);     
    	
		 return view('Dashboard.dashboard',compact('distibutor','distId','today_sales','today_collection','region','warehouse','warId','brand','brandId','material_group','mat_groupId','regId','currency','today_return','mat_listId','material_list','finaltotalGrossMonth','finaltotalGrossYear','totalGrossYear','totalTargetYear'));
	 }

	 public function get_warehouse($distiID){
	
		$all_warehouse=array();
		    	$warehouse = WarehouseModel::where('warehouse_type', '=',1)->WhereIn('distributor', explode(",",$distiID))->where('status', '=', 'active')->get();
				foreach($warehouse as $key=> $war){

						$all_warehouse[$key] = $war->id; 
						
			  	}
				  $warId=implode(",",$all_warehouse);
				 
				?>
				  	<option selected value="0" data-valuew="<?php echo $warId; ?>">Select All</option>
				<?php
			foreach($warehouse as $key=> $war){
                     ?>
				      <option value="<?php echo $war->id; ?> "><?php echo $war->warehouse_name; ?></option>
					<?php
			   }

	 }
	  
		//,$all_mat_list
		//fetch_today_collection_dashboard 
		//fetch_total_collection_dashboard
		//fetch_total_invoice_dashboard
		//fetch_today_invoice_dashboard
		//fetch_today_return_dashboard
		//fetch_total_return_dashboard
		//fetch_total_brand_dashboard
		//fetch_total_material_group_dashboard
		//fetch_total_region_dashboard
		//sales_year_chart_dashboard 
		//	sales_month_chart_dashboard
		//	fetch_total_customer_segment_dashboard

	 public function fetch_today_invoice_dashboard($all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
	 {
			$now = date('Y-m-d');
			$today_sales =DB::table('tbl_route_invoice_details')
			 ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id') 
			->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales','tbl_route_invoice_details.header_id'))
			 ->where('tbl_route_invoice_header.is_counter', '=', '0')  
			->whereDate('tbl_route_invoice_details.created_at', '<=', $now ) 
			->whereDate('tbl_route_invoice_details.created_at', '>=', $now );
		
		$role=login_role_info();
		if($role->is_route_access==1)
		{
			$today_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
			$today_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
		}  

		 
	  if($all_region!=0 || $all_warehouse!=0)
			{
				$reg_Id=explode(",",$all_region);
				$ware_Id=explode(",",$all_warehouse);
				//$today_sales->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id');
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

			if($all_mat_list!=0)
			{
				$materials_Id=explode(",",$all_mat_list); 
				if($all_mat_list!=0)
				$today_sales->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);				 	
			}
 
	       $today_salesfilter=$today_sales->get()->first();

		   if(isset($today_salesfilter))	 
		   return $today_salesfilter->today_sales;
		   else 
		   return 0 ;
		
	 }

	 public function fetch_today_collection_dashboard($all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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

		  /*  if($all_mat_list!=0)
			{
				$materials_Id=explode(",",$all_mat_list); 
				$today_collection->Join('tbl_route_invoice_details', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_details.header_id');
				//->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id');
				if($all_mat_list!=0)
				$today_collection->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);	
				//$today_collection->groupBy('tbl_route_collection_details.header_id');			 	
			}
 */
		   $role=login_role_info();
		   if($role->is_route_access==1)
		   {
			 //  $today_collection->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id');
   
			   $today_collection->WhereIn('tbl_route_collection_header.region' ,explode(",",$role->regin_id));
			   $today_collection->WhereIn('tbl_route_collection_header.warehouse_id',explode(",",$role->warehouse_id)); 
		   }  
	   
		$today_collectiona=$today_collection->get()->first();
		if(isset($today_collectiona))	 
		return $today_collectiona->today_collection;
		else 
		  return 0 ;
	 }

	 public function fetch_today_return_dashboard($all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
	 {
			$now = date('Y-m-d');
			$today_return =DB::table('tbl_return_sales_details')
			->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id') 
			->select(DB::raw('sum(tbl_return_sales_details.total) AS today_return','tbl_return_sales_details.header_id'))	  
			->where('tbl_return_sales_header.status', '=', 'approved') 
			->whereDate('tbl_return_sales_details.created_at', '<=', $now ) 
			->whereDate('tbl_return_sales_details.created_at', '>=', $now );
		
		$role=login_role_info();
		if($role->is_route_access==1)
		{
			$today_return->WhereIn('tbl_return_sales_header.region' ,explode(",",$role->regin_id));
			$today_return->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id)); 
		}  

		 
	  if($all_region!=0 || $all_warehouse!=0)
			{
				$reg_Id=explode(",",$all_region);
				$ware_Id=explode(",",$all_warehouse);
				//$today_return->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id');
				 if($all_region!=0)
				 $today_return->whereIn('tbl_return_sales_header.region' ,$reg_Id);
				 if($all_warehouse!=0)
				 $today_return->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
			}

		   if($all_brand!=0 || $all_mat_group!=0)
			{
				$brand_Id=explode(",",$all_brand);
				$mat_group_Id=explode(",",$all_mat_group);
				$today_return->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
				if($all_brand!=0)
				$today_return->whereIn('tbl_material_master.brand' ,$brand_Id);
				if($all_mat_group!=0)
				$today_return->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			}
 
			if($all_mat_list!=0)
			{
				$materials_Id=explode(",",$all_mat_list); 
				if($all_mat_list!=0)
				$today_return->whereIn('tbl_return_sales_details.material_id' ,$materials_Id);				 	
			}
 
	       $today_returnfilter=$today_return->get()->first();

		   if(isset($today_returnfilter))	 
		   return $today_returnfilter->today_return; 
		   else 
		   return 0 ;
		
	 }


	 public function fetch_total_count_pending_collection_dashboard($from_date,$to_date,$all_distributor,$all_warehouse)
	 {
		   if($all_warehouse=='0'){
			$today_s =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.approval_status) AS total_count'))
		    ->where('tbl_company_order_header.approval_status', '=', '0') 
			//->whereIn('tbl_company_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_company_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_company_order_header.created_at', '<=', $to_date )
			->groupBy('approval_status');
			 
			$today_sales =DB::table('tbl_purchase_order_header')
			->select(DB::raw('count(tbl_purchase_order_header.status) AS total_count'))
		    ->where('tbl_purchase_order_header.status', '=', '0') 
			//->whereIn('tbl_purchase_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_purchase_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_purchase_order_header.created_at', '<=', $to_date )			
			->groupBy('status')
			->unionAll($today_s)
			 	->get();
		   } else{
		   $ware_Id=explode(",",$all_warehouse);
			$now = date('Y-m-d');
			$today_s =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.approval_status) AS total_count'))
		    ->where('tbl_company_order_header.approval_status', '=', '0') 
			->whereIn('tbl_company_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_company_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_company_order_header.created_at', '<=', $to_date )
			->groupBy('approval_status');
			 
			$today_sales =DB::table('tbl_purchase_order_header')
			->select(DB::raw('count(tbl_purchase_order_header.status) AS total_count'))
		    ->where('tbl_purchase_order_header.status', '=', '0') 
			->whereIn('tbl_purchase_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_purchase_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_purchase_order_header.created_at', '<=', $to_date )
			->groupBy('status')
			->unionAll($today_s)
			 	->get();
		   }	  
	  
		   $totals =0;
			$final_array = array();
		   foreach($today_sales as $key => $counts){
			$final_array['count'][$key] = $counts->total_count;
			  $totals += $counts->total_count;
		   }
		 //  dd($final_array);
		   if(isset($totals))	 
		   return $totals;
		   else 
		   return 0 ;
		
	 }
	 

	 public function fetch_total_count_collection_dashboard($from_date,$to_date,$all_distributor,$all_warehouse)
	 {
		   if($all_warehouse=='0'){
			$today_s =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.approval_status) AS total_count'))
		    ->where('tbl_company_order_header.approval_status', '=', '1') 
			//->whereIn('tbl_company_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_company_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_company_order_header.created_at', '<=', $to_date )
			->groupBy('approval_status');
			 
			$today_sales =DB::table('tbl_purchase_order_header')
			->select(DB::raw('count(tbl_purchase_order_header.status) AS total_count'))
		    ->where('tbl_purchase_order_header.status', '=', '8') 
			//->whereIn('tbl_purchase_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_purchase_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_purchase_order_header.created_at', '<=', $to_date )
			->groupBy('status')
			->unionAll($today_s)
			 	->get();
		   } else{
		   $ware_Id=explode(",",$all_warehouse);
			$now = date('Y-m-d');
			$today_s =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.approval_status) AS total_count'))
		    ->where('tbl_company_order_header.approval_status', '=', '1') 
			->whereIn('tbl_company_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_company_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_company_order_header.created_at', '<=', $to_date )
			->groupBy('approval_status');
			 
			$today_sales =DB::table('tbl_purchase_order_header')
			->select(DB::raw('count(tbl_purchase_order_header.status) AS total_count'))
		    ->where('tbl_purchase_order_header.status', '=', '8') 
			->whereIn('tbl_purchase_order_header.warehouse_id' ,$ware_Id)
			->whereDate('tbl_purchase_order_header.created_at', '>=', $from_date ) 
			->whereDate('tbl_purchase_order_header.created_at', '<=', $to_date )
			->groupBy('status')
			->unionAll($today_s)
			 	->get();
		   }	  
	 
		   $total =0;
			$final_array = array();
		   foreach($today_sales as $key => $counts){
			$final_array['count'][$key] = $counts->total_count;
			  $total += $counts->total_count;
		   }
		   //dd($final_array);
		   if(isset($total))	 
		   return $total;
		   else 
		   return 0 ;
		
	 }
	 
	 public function sales_year_chart_dashboard($year,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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

			  if($all_mat_list!=0)
			{
				$materials_Id=explode(",",$all_mat_list); 
				if($all_mat_list!=0)
				$year_chart->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);				 	
			}

			  $role=login_role_info();
			  if($role->is_route_access==1)
			  {
				 
				  $year_chart->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
				  $year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
			  }  
			 $year_chart_sales=$year_chart->get();

			 
		
			 foreach($year_chart_sales as $month_wise)
			 {
				$month_sale[substr($month_wise->month,0,3)]= (int)$month_wise->today_sales;
			 }
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
			//dd($final_array);

		   return $final_array;
	 }

	 public function sales_month_chart_dashboard($month,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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

			  if($all_mat_list!=0)
			  {
				  $materials_Id=explode(",",$all_mat_list); 
				  if($all_mat_list!=0)
				  $month_chart->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);				 	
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
			//dd($final_array);

	 
		   return $final_array;
	 }

   /* FETCH REGION MONTH CHART FROM HERE */
	 public function sales_region_month_chart_dashboard($year,$region_id,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
		if($flag==1){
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
				$month_name=substr($month_wise->month,0,3);
				$month_sale[$month_name]= (int)$month_wise->today_sales;
			 }
			
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
		}else{
			$month_sale=array();
			$final_array=array();
			 $year_chart =DB::table('tbl_route_invoice_details')
				->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
				->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
				DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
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
		
			  $region_sales=$year_chart->get();
			
  
			   foreach($region_sales as $month_wise)
			   {
				  $month_name=substr($month_wise->month,0,3);
				  $month_sale[$month_name]= (int)$month_wise->today_sales;
			   }
			  
				$month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
			  foreach($month as $key=> $month_name)
			  {
				  $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				  $final_array[$key]['label']=$month_name;
				  $final_array[$key]['y']=$total_sales;
			  }


		}

           return $final_array;
	 }

	 /* FETCH REGION MONTH CHART FROM HERE */
     public function sales_brand_month_chart_dashboard($year,$brand,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
		if($flag==1){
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
			
	 
				$year_charta=$year_chart->get();	
				

		

			 foreach($year_charta as $month_wise)
			 {
				$month_name=substr($month_wise->month,0,3);
				$month_sale[$month_name]= (int)$month_wise->today_sales;
			 }
			
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
		}else{

			$month_sale=array();
			$final_array=array();
			 $year_chart =DB::table('tbl_route_invoice_details')
				->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
				->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
				->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
				DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
				 ->whereYear('tbl_route_invoice_details.created_at', '=', $year)
				->groupby('year','month');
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
			
				  $year_charta=$year_chart->get();	
				  
			   foreach($year_charta as $month_wise)
			   {
				$month_name=substr($month_wise->month,0,3);
				
				  $month_sale[$month_name]= (int)$month_wise->today_sales;
			   }
			  
				$month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
			  foreach($month as $key=> $month_name)
			  {
				  $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				  $final_array[$key]['label']=$month_name;
				  $final_array[$key]['y']=$total_sales;
			  }


		}
           return $final_array;
	 }
	 
	 public function sales_mat_group_month_chart_dashboard($year,$mat_group_id,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
		if($flag==1){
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
				   
					$year_chart->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
					$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
				}  
  
				$year_chartA=$year_chart->get();	
			

				foreach($year_chartA as $month_wise)
				{
					$month_name=substr($month_wise->month,0,3);
					$month_sale[$month_name]= (int)$month_wise->today_sales;
				}
			
				$month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
				foreach($month as $key=> $month_name)
				{
					$total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
					$final_array[$key]['label']=$month_name;
					$final_array[$key]['y']=$total_sales;
				}
		}else{

			 $month_sale=array();
			 $final_array=array();
			 $year_chart =DB::table('tbl_route_invoice_details')
				->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
				->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
				->select(DB::raw('sum(tbl_route_invoice_details.total) AS today_sales'),
				DB::raw('YEAR(tbl_route_invoice_details.created_at) year, MONTHNAME(tbl_route_invoice_details.created_at) month'))
				 ->whereYear('tbl_route_invoice_details.created_at', '=', $year)
				->groupby('year','month');
  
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
					 
					  $year_chart->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
					  $year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
				  }  
	
				  $year_chartA=$year_chart->get();	
			  
  
				  foreach($year_chartA as $month_wise)
				  {
					  $month_name=substr($month_wise->month,0,3);
					  $month_sale[$month_name]= (int)$month_wise->today_sales;
				  }
			  
				  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
				  foreach($month as $key=> $month_name)
				  {
					  $total_sales   = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
					  $final_array[$key]['label']=$month_name;
					  $final_array[$key]['y']=$total_sales;
				  }



		}	
				return $final_array;
	 }
	 

	 public function sales_customer_segment_month_chart_dashboard($year,$customer_segment,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
		if($flag==1){ 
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
				 
				  $year_chart->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
				  $year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
			      }  

				
				$year_chartA=$year_chart->get();	
				
			 foreach($year_chartA as $month_wise)
			 {
				$month_name=substr($month_wise->month,0,3);
				$month_sale[$month_name]= (int)$month_wise->today_sales;
			 }
			
			  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
		    foreach($month as $key=> $month_name)
			{
			    $total_sales = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0.00;
				$final_array[$key]['label']=$month_name;
				$final_array[$key]['y']=$total_sales;
			}
		}else{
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
				  ->groupby('year','month');
	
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
					   
						$year_chart->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
						$year_chart->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
					}  
	  
					
					$year_chartA=$year_chart->get();	
					
				 foreach($year_chartA as $month_wise)
				 {
					$month_name=substr($month_wise->month,0,3);
					$month_sale[$month_name]= (int)$month_wise->today_sales;
				
				 }
				
				  $month=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
				foreach($month as $key=> $month_name)
				{
					$total_sales = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0.00;
					 
					$final_array[$key]['label']=$month_name;
					$final_array[$key]['y']=$total_sales;
				}
               
		}
           return $final_array;
	 }
	

    /* SALES REGION PI CHART START */
	 public function sales_region_pi_chart_dashboard($form_daete,$to_date,$region_id,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
         if($flag==1){
		       $region_wise_sales =DB::table('tbl_route_invoice_details')
			   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS region_wise_sales'))
			   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			   ->where('tbl_route_invoice_header.region_id' ,$region_id)
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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

		 }else{
				$region_group_sales=array();
				$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
				$i=0;
				foreach($region as $key => $region_details){
					
					$region_wise_sales =DB::table('tbl_route_invoice_details')
					->select(DB::raw('sum(tbl_route_invoice_details.total) AS region_wise_sales'))
					->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
					->where('tbl_route_invoice_header.region_id' ,$region_details->id)
					->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
				    $region_group_sales[$i]['y']=$sales;
					$region_group_sales[$i]['label']=$region_details->region_name;
					
					$i++;
				}
			
			  return $region_group_sales;

		 }   
	 }
    /* SALES REGION PI CHART END */
	/* SALES CUSTOMER PI CHART START */ 
	 public function sales_customer_segment_pi_chart_dashboard($form_daete,$to_date,$customer_segment,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
         if($flag==1){
				  $cust_seg_array=array();
				   $customer_master =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_category' ,$customer_segment);
					foreach($customer_master as  $customer){
					 $cust_seg_array[]=  $customer->id;
					 
				   }
				    $customer_sales =DB::table('tbl_route_invoice_details')
				   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS customer_wise_sales'))
				   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
				   ->whereIn('tbl_route_invoice_header.customer_name' ,$cust_seg_array)
				   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
					  
					   $customer_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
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
				   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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
					   
						$customer_wise_collection->WhereIn('tbl_route_collection_header.region' ,explode(",",$role->regin_id));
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
				   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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
						$customer_wise_return->WhereIn('tbl_return_sales_header.region' ,explode(",",$role->regin_id));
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
					->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
		 }else{
			    $j=0;
				$customer_category =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

			foreach($customer_category as $cust_category){
				  $cust_seg_array=array();
				   $customer_master =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_category' ,$cust_category->id);
					foreach($customer_master as  $customer){
					 $cust_seg_array[]=  $customer->id;
					 
				   }
				    $customer_sales =DB::table('tbl_route_invoice_details')
				   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS customer_wise_sales'))
				   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
				   ->whereIn('tbl_route_invoice_header.customer_name' ,$cust_seg_array)
				   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
					   $customer_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
					   $customer_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
				   }
		   
				   $customer_salesA=$customer_sales->get()->first();	
				   if(isset($customer_salesA))	 
				   $sales = $customer_salesA->customer_wise_sales;
				   else 
				   $sales = 0 ;
					
					$brand_sales[$j]['y']=$sales;
					$brand_sales[$j]['label']=$cust_category->customer_category_name;
					$j++;
				}

				return $brand_sales;

		    }
				
		 }
	 
 /* SALES CUSTOMER PI CHART END */ 
 /* SALES BRAND PI CHART START */ 
	 public function sales_brand_pi_chart_dashboard($form_daete,$to_date,$brand_id,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
     
	 if($flag==1){	
		$mat_array=array();
		$brand=array();
		$material_master =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('brand' ,$brand_id);
		foreach($material_master as  $material){
		 $mat_array[]=  $material->id;
		 
	       }

		$brand_wise_sales =DB::table('tbl_route_invoice_details')
		->select(DB::raw('sum(tbl_route_invoice_details.total) AS brand_wise_sales'))
		->whereIn('tbl_route_invoice_details.material_code' ,$mat_array)
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
			$brand_wise_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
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
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
		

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
			$brand_wise_collection->WhereIn('tbl_route_collection_header.region' ,explode(",",$role->regin_id));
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
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
	
		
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
			$brand_wise_return->WhereIn('tbl_return_sales_header.region' ,explode(",",$role->regin_id));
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
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
	 } else{
	    	$j=0;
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
					$brand_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
				}

			
				$brand_wise_salesa=$brand_wise_sales->get()->first();	
				if(isset($brand_wise_salesa))	 
				$sales = $brand_wise_salesa->brand_wise_sales;
				else 
				$sales = 0 ;
				
				$brand_sales[$j]['y']=$sales;
				$brand_sales[$j]['label']=$brand_data->brand_name;
				$j++;
             }
		
	        return $brand_sales;

	 }
 }
	 /* SALES CUSTOMER PI CHART END */ 
     /* MATERIAL GROUP PI CHART START */
	 public function sales_mat_group_pi_chart_dashboard($form_daete,$to_date,$mat_group_id,$all_region,$all_warehouse,$all_brand,$all_mat_group,$flag)
	 {
	  if($flag==1){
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
					$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
					$mat_group_wise_collection->WhereIn('tbl_route_collection_header.region' ,explode(",",$role->regin_id));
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
					$mat_group_wise_return->WhereIn('tbl_return_sales_header.region' ,explode(",",$role->regin_id));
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
			}else{
				  $j=0;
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
					   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
								$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
								$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id)); 
							}
						$mat_group_wise_salesA=$mat_group_wise_sales->get()->first();	
						if(isset($mat_group_wise_salesA))	 
						$sales = $mat_group_wise_salesA->mat_group_wise_sales;
						else 
						$sales = 0 ;
					    $material_group_sales[$j]['y']= $sales;
					   $material_group_sales[$j]['label']=$mat_group->category_name;
					   $j++;
					}
					return $material_group_sales;


			}
	 }
	  /* MATERIAL GROUP PI CHART END */
	  /* MATERIAL GROUP DASHBOARD LIST START */
	public function fetch_total_material_group_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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
		        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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
				if($all_mat_list!=0)
				{
					$materials_Id=explode(",",$all_mat_list); 
					if($all_mat_list!=0)
					$mat_group_wise_sales->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);				 	
				}

						$role=login_role_info();
							if($role->is_route_access==1)
							{
								$mat_group_wise_sales->WhereIn('tbl_route_invoice_header.region_id' ,explode(",",$role->regin_id));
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
				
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
						$mat_group_wise_collection->WhereIn('tbl_route_collection_header.region' ,explode(",",$role->regin_id));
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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

					if($all_mat_list!=0)
				{
					$materials_Id=explode(",",$all_mat_list); 
					if($all_mat_list!=0)
					$mat_group_wise_return->whereIn('tbl_return_sales_details.material_id' ,$materials_Id);				 	
				}
					$role=login_role_info();
					if($role->is_route_access==1)
					{
						$mat_group_wise_return->WhereIn('tbl_return_sales_header.region' ,explode(",",$role->regin_id));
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
						<td class='font-weight-bold  text-left fontsize'>".(isset($mat_group_sales['material_group_name'])? $mat_group_sales['material_group_name']:'-')."</td> 
						<td class='font-weight-bold  text-right fontsize'>".(isset($mat_group_sales['total_sales']) && $mat_group_sales['total_sales']>0 ? number_format($mat_group_sales['total_sales'],2):'0')."</td> 
						<td class='font-weight-bold  text-right fontsize'>".(isset($mat_group_sales['total_collection']) && $mat_group_sales['total_collection']>0 ? number_format($mat_group_sales['total_collection'],2):'0')."</td> 
						<td class='font-weight-bold  text-right fontsize'>".(isset($mat_group_sales['total_return']) && $mat_group_sales['total_return']>0 ? number_format($mat_group_sales['total_return'],2):'0')."</td> 
						
			         </tr>";
					//  <td class='font-weight-bold  text-right fontsize'>".(isset($mat_group_sales['total_exchange']) && $mat_group_sales['total_exchange']>0 ? number_format($mat_group_sales['total_exchange']):'0')."</td> 
		 }
		 $return['html'] = $html;
        echo json_encode($return);die; 
		  
	 }
    /* MATERIAL GROUP DASHBOARD LIST END */
    /* FETCH REGION LIST FROM HERE */
	/* public function fetch_total_region_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
	{
		
          $region_group_sales=array();
		  $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		   foreach($region as $region_details){
			   $mat_array=array();

			  $region_wise_sales =DB::table('tbl_route_invoice_details')
			   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS region_wise_sales'))
			   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			   ->where('tbl_route_invoice_header.region_id' ,$region_details->id)
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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

					if($all_mat_list!=0)
					{
						$materials_Id=explode(",",$all_mat_list); 
						if($all_mat_list!=0)
						$region_wise_sales->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);				 	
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
			   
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
			  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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

			  if($all_mat_list!=0)
					{
						$materials_Id=explode(",",$all_mat_list); 
						if($all_mat_list!=0)
						$region_wise_return->whereIn('tbl_return_sales_details.material_id' ,$materials_Id);				 	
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
					   <td class='font-weight-bold  text-left fontsize'>".(isset($region_sales['region'])? $region_sales['region']:'-')."</td> 
					   <td class='font-weight-bold  text-right fontsize'>".(isset($region_sales['total_sales']) && $region_sales['total_sales']>0 ? number_format($region_sales['total_sales']):'0')."</td> 
					   <td class='font-weight-bold  text-right fontsize'>".(isset($region_sales['total_collection']) && $region_sales['total_collection']>0 ? number_format($region_sales['total_collection']):'0')."</td> 
					   <td class='font-weight-bold  text-right fontsize'>".(isset($region_sales['total_return']) && $region_sales['total_return']>0 ? number_format($region_sales['total_return']):'0')."</td> 
					  
					</tr>";
					// <td class='font-weight-bold  text-right fontsize'>".(isset($region_sales['total_exchange']) && $region_sales['total_exchange']>0 ? number_format($region_sales['total_exchange']):'0')."</td> 
		}
		$return['html'] = $html;
	   echo json_encode($return);die; 
		 
	} */

	public function fetch_total_region_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
	{
		
          $region_group_sales=array();
		  $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		   foreach($region as $region_details){
			   $mat_array=array();

			  $region_wise_sales =DB::table('tbl_route_invoice_details')
			   ->select(DB::raw('sum(tbl_route_invoice_details.total) AS region_wise_sales'))
			   ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			   ->where('tbl_route_invoice_header.region_id' ,$region_details->id)
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
			   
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
			  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
					   <td class='font-weight-bold  text-left fontsize'>".(isset($region_sales['region'])? $region_sales['region']:'-')."</td> 
					   <td class='font-weight-bold  text-center fontsize'>".(isset($region_sales['total_sales']) && $region_sales['total_sales']>0 ? number_format($region_sales['total_sales'],2):'0')."</td> 
					   <td class='font-weight-bold  text-center fontsize'>".(isset($region_sales['total_collection']) && $region_sales['total_collection']>0 ? number_format($region_sales['total_collection'],2):'0')."</td> 
					   <td class='font-weight-bold  text-center fontsize'>".(isset($region_sales['total_return']) && $region_sales['total_return']>0 ? number_format($region_sales['total_return'],2):'0')."</td> 
					  
					</tr>";
					// <td class='font-weight-bold  text-center fontsize'>".(isset($region_sales['total_exchange']) && $region_sales['total_exchange']>0 ? number_format($region_sales['total_exchange']):'0')."</td> 
		}
		
		$return12['html'] = $html;
		
	   echo json_encode($return12);die; 
		 
	}

/* End FETCH REGION LIST FROM HERE */
	
/* START FETCH CUSTOMER SEGMENT LIST FROM HERE */
	public function fetch_total_customer_segment_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
			   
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

				if($all_mat_list!=0)
				{
					$materials_Id=explode(",",$all_mat_list); 
					if($all_mat_list!=0)
					$customer_sales->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);				 	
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
			   
			  // dd($customer_wise_sales);

			   $customer_wise_collection =DB::table('tbl_route_collection_details')
			   ->select(DB::raw('sum(tbl_route_collection_details.paid_amt) AS customer_wise_collection'))
			   ->Join('tbl_route_invoice_header', 'tbl_route_collection_details.invoice_id', '=', 'tbl_route_invoice_header.id')
			   ->whereIn('tbl_route_invoice_header.customer_name' ,$cust_seg_array)
			  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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

				if($all_mat_list!=0)
				{
					$materials_Id=explode(",",$all_mat_list); 
					if($all_mat_list!=0)
					$customer_wise_return->whereIn('tbl_return_sales_details.material_id' ,$materials_Id);				 	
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
			    ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
					   <td class='font-weight-bold  text-left fontsize'>".(isset($customer_seg['category'])? $customer_seg['category']:'-')."</td> 
					   <td class='font-weight-bold  text-right fontsize'>".(isset($customer_seg['total_sales']) && $customer_seg['total_sales']>0? number_format($customer_seg['total_sales'],2):'0')."</td> 
					   <td class='font-weight-bold  text-right fontsize'>".(isset($customer_seg['total_collection']) && $customer_seg['total_collection']>0? number_format($customer_seg['total_collection'],2):'0')."</td> 
					   <td class='font-weight-bold  text-right fontsize'>".(isset($customer_seg['total_return']) && $customer_seg['total_return']>0? number_format($customer_seg['total_return'],2):'0')."</td> 
					  
					</tr>";
					// <td class='font-weight-bold  text-right fontsize'>".(isset($customer_seg['total_exchange']) && $customer_seg['total_exchange']>0? number_format($customer_seg['total_exchange']):'0')."</td> 
		}
		$return['html'] = $html;
	   echo json_encode($return);die; 
		 
	}

	/* END FETCH CUSTOMER SEGMENT LIST FROM HERE */

             // Dashboard Bottom 10 SALESMAN PERFORMANCE
    public function fetch_total_collection_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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

    public function fetch_total_invoice_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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

			if($all_mat_list!=0)
				{
					$materials_Id=explode(",",$all_mat_list); 
					if($all_mat_list!=0)
					$month_sales->whereIn('tbl_route_invoice_details.material_code' ,$materials_Id);				 	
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

	 public function fetch_total_return_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
     { 
	 
		 $month_sales =DB::table('tbl_return_sales_details')
	     ->select(DB::raw('sum(tbl_return_sales_details.total) AS month_sales'))
		->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

		 if($all_region!=0 || $all_warehouse!=0)
			{
				$reg_Id=explode(",",$all_region);
				$ware_Id=explode(",",$all_warehouse);
				$month_sales->leftJoin('tbl_return_sales_header', 'tbl_return_sales_details.header_id', '=', 'tbl_return_sales_header.id');
				 if($all_region!=0)
				 $month_sales->whereIn('tbl_return_sales_header.region' ,$reg_Id);
				 if($all_warehouse!=0)
				 $month_sales->whereIn('tbl_return_sales_header.warehouse_id' ,$ware_Id);	
			}

		   if($all_brand!=0 || $all_mat_group!=0)
			{
				$brand_Id=explode(",",$all_brand);
				$mat_group_Id=explode(",",$all_mat_group);
				$month_sales->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id');
				if($all_brand!=0)
				$month_sales->whereIn('tbl_material_master.brand' ,$brand_Id);
				if($all_mat_group!=0)
				$month_sales->whereIn('tbl_material_master.material_category_id' ,$mat_group_Id);		
			}

			if($all_mat_list!=0)
				{
					$materials_Id=explode(",",$all_mat_list); 
					if($all_mat_list!=0)
					$month_sales->whereIn('tbl_return_sales_details.material_id' ,$materials_Id);				 	
				}

			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$month_sales->WhereIn('tbl_return_sales_header.region',explode(",",$role->regin_id)); 

				 $month_sales->WhereIn('tbl_return_sales_header.warehouse_id',explode(",",$role->warehouse_id)); 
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

    public function fetch_total_brand_dashboard($form_daete,$to_date,$all_region,$all_warehouse,$all_brand,$all_mat_group,$all_mat_list)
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);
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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]);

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
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_exchange_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date])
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
						<td class='font-weight-bold  text-left fontsize'>".(isset($brand_details['brand_name'])? $brand_details['brand_name'] :'-')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($brand_details['total_sales']) && $brand_details['total_sales']>0 ? number_format($brand_details['total_sales'],2):'0')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($brand_details['total_collection']) && $brand_details['total_collection']>0 ? number_format($brand_details['total_collection'],2):'0')."</td> 
						<td class='font-weight-bold text-right fontsize'>".(isset($brand_details['total_return']) && $brand_details['total_return']>0 ? number_format($brand_details['total_return'],2):'0')."</td> 
						
			         </tr>";
					//  <td class='font-weight-bold text-right fontsize'>".(isset($brand_details['total_exchange']) && $brand_details['total_exchange']>0 ? number_format($brand_details['total_exchange']):'0')."</td> 
		 }
		 $return['html'] = $html;
        echo json_encode($return);die; 
		
	
	 }			 
  /* BRAND WISE SALES LIST IS END */
  }
