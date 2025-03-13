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
use App\Models\RouteModel;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use App\Models\SalesmanModel;
use DateTime;
class OrderAnalysisDashboardController extends Controller
{
    public function index(Request $request)
	 {  
		$now = date('Y-m-d');
		$previous=   date('Y-m-d', strtotime('-1 day'));
        //sale order start
		$today_sales =DB::table('tbl_company_order_header')
		  ->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'))
		  ->whereDate('tbl_company_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_order_header.created_at', '>=', $now )
		  ->get()->first();
        
		$today_purchase_order =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'))
		  ->whereDate('tbl_purchase_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_order_header.created_at', '>=', $now ) 
		  ->get()->first();
		 
		$today_route_order =DB::table('tbl_route_order_header')
		  ->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'))
		  ->whereDate('tbl_route_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_order_header.created_at', '>=', $now ) 
		  ->get()->first();


        $all_data= $today_purchase_order->today_sales+$today_sales->today_sales+$today_route_order->today_sales;


		$today_sales_count =DB::table('tbl_company_order_header')
		  ->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
		  ->whereDate('tbl_company_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_order_header.created_at', '>=', $now )
		  ->get()->first();

		$today_purchase_order_count =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('count(tbl_purchase_order_header.id) AS today_sales'))
		  ->whereDate('tbl_purchase_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_route_order_count =DB::table('tbl_route_order_header')
		  ->select(DB::raw('count(tbl_route_order_header.id) AS today_sales'))
		  ->whereDate('tbl_route_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_order_header.created_at', '>=', $now ) 
		  ->get()->first();

        $all_data_count= $today_purchase_order_count->today_sales+$today_sales_count->today_sales+$today_route_order_count->today_sales;
        
   //sale order end
   //approved order start

        $today_approved_sales =DB::table('tbl_company_order_header')
		  ->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'))
		  ->where('tbl_company_order_header.approval_status','=','1')
		  ->whereDate('tbl_company_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_approved_purchase =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'))
		  ->where('tbl_purchase_order_header.status','=','1')
		  ->whereDate('tbl_purchase_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_approved_route =DB::table('tbl_route_order_header')
		  ->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'))
		  ->where('tbl_route_order_header.status','=','approved')
		  ->whereDate('tbl_route_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_approved=$today_approved_sales->today_sales+$today_approved_purchase->today_sales+$today_approved_route->today_sales;

		$today_approved_count_sales =DB::table('tbl_company_order_header')
		  ->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
		  ->where('tbl_company_order_header.approval_status','=','1')
		  ->whereDate('tbl_company_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_approved_count_purchase =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('count(tbl_purchase_order_header.id) AS today_sales'))
		  ->where('tbl_purchase_order_header.status','=','1')
		  ->whereDate('tbl_purchase_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_approved_count_route =DB::table('tbl_route_order_header')
		  ->select(DB::raw('count(tbl_route_order_header.id) AS today_sales'))
		  ->where('tbl_route_order_header.status','=','approved')
		  ->whereDate('tbl_route_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_order_header.created_at', '>=', $now ) 
		  ->get()->first();
 
		$today_approved_count=$today_approved_count_sales->today_sales+$today_approved_count_purchase->today_sales+$today_approved_count_route->today_sales;
		 
   //approved order end
   //pending order start

		$today_pending_sales =DB::table('tbl_company_order_header')
		  ->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'))
		  ->where('tbl_company_order_header.approval_status','=','0')
		  ->whereDate('tbl_company_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_order_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_pending_purchase =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'))
		  ->where('tbl_purchase_order_header.status','=','0')
		  ->whereDate('tbl_purchase_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_order_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_pending_route =DB::table('tbl_route_order_header')
		  ->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'))
		  ->where('tbl_route_order_header.status','=','pending')
		  ->whereDate('tbl_route_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_order_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_pending=$today_pending_sales->today_sales+$today_pending_purchase->today_sales+$today_pending_route->today_sales;

		$today_pending_count_sales =DB::table('tbl_company_order_header')
		  ->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
		  ->where('tbl_company_order_header.approval_status','=','0')
		  ->whereDate('tbl_company_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_order_header.created_at', '>=', $now ) 
		  ->get()->first();
		  
		$today_pending_count_purchase =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('count(tbl_purchase_order_header.id) AS today_sales'))
		  ->where('tbl_purchase_order_header.status','=','0')
		  ->whereDate('tbl_purchase_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_pending_count_route =DB::table('tbl_route_order_header')
		  ->select(DB::raw('count(tbl_route_order_header.id) AS today_sales'))
		  ->where('tbl_route_order_header.status','=','pending')
		  ->whereDate('tbl_route_order_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_order_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_pending_count=$today_pending_count_sales->today_sales+$today_pending_count_purchase->today_sales+$today_pending_count_route->today_sales;
   //pending order end

   //delivery order start
        $today_delivery_note_sale =DB::table('tbl_company_delivery_header')
		  ->select(DB::raw('sum(tbl_company_delivery_header.total_delivery_value) AS today_sales'))
		  ->leftJoin('tbl_company_order_header as order',function ($join) {
			$join->on('order.id', '=' , 'tbl_company_delivery_header.order_number');
		   })    
		  ->where('order.approval_status','=','1')
          ->whereDate('tbl_company_delivery_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_delivery_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_delivery_note_purchase =DB::table('tbl_purchase_debit_note_header')
		  ->select(DB::raw('sum(tbl_purchase_debit_note_header.total_grn_value) AS today_sales'))
		  ->leftJoin('tbl_purchase_order_header',function ($join) {
			$join->on('tbl_purchase_order_header.id', '=' , 'tbl_purchase_debit_note_header.purchase_order_id');
		})
		  ->where('tbl_purchase_order_header.status','=','1')
          ->whereDate('tbl_purchase_debit_note_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_debit_note_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_delivery_note_route =DB::table('tbl_route_delivery_header')
		  ->select(DB::raw('sum(tbl_route_delivery_header.total_order_value) AS today_sales'))
		  ->leftJoin('tbl_route_order_header as order',function ($join) {
			$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
		   })
		  ->where('order.status','=','approved')
          ->whereDate('tbl_route_delivery_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_delivery_header.created_at', '>=', $now ) 
		  ->get()->first();
 
		$today_delivery_note=$today_delivery_note_sale->today_sales+$today_delivery_note_purchase->today_sales+$today_delivery_note_route->today_sales;
		  
		$today_delivery_note_count_sale =DB::table('tbl_company_delivery_header')
		  ->select(DB::raw('count(tbl_company_delivery_header.id) AS today_sales'))
		  ->leftJoin('tbl_company_order_header as order',function ($join) {
			$join->on('order.id', '=' , 'tbl_company_delivery_header.order_number');
		   }) 
		  ->where('order.approval_status','=','1')
		  ->whereDate('tbl_company_delivery_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_delivery_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_delivery_note_count_purchase =DB::table('tbl_purchase_debit_note_header')
		  ->select(DB::raw('count(tbl_purchase_debit_note_header.id) AS today_sales'))
		  ->leftJoin('tbl_purchase_order_header',function ($join) {
			$join->on('tbl_purchase_order_header.id', '=' , 'tbl_purchase_debit_note_header.purchase_order_id');
		   })
		  ->where('tbl_purchase_order_header.status','=','1')
		  ->whereDate('tbl_purchase_debit_note_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_purchase_debit_note_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_delivery_note_count_route =DB::table('tbl_route_delivery_header')
		  ->select(DB::raw('count(tbl_route_delivery_header.id) AS today_sales'))
		  ->leftJoin('tbl_route_order_header as order',function ($join) {
			$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
		   })
		  ->where('order.status','=','approved')
		  ->whereDate('tbl_route_delivery_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_delivery_header.created_at', '>=', $now ) 
		  ->get()->first();

		$today_delivery_note_count=$today_delivery_note_count_sale->today_sales+$today_delivery_note_count_purchase->today_sales+$today_delivery_note_count_route->today_sales;
		     
   //delivery order end
   //invoice order start

		$today_invoice_data_sales =DB::table('tbl_company_invoice_header')
		  ->select(DB::raw('sum(tbl_company_invoice_header.total_invoice_value) AS today_sales'))
		  ->leftJoin('tbl_company_delivery_header',function ($join) {
			$join->on('tbl_company_delivery_header.id', '=' , 'tbl_company_invoice_header.delivery_number');
		   }) 
		  ->where('tbl_company_delivery_header.is_invoice','=','1')
		  ->whereDate('tbl_company_invoice_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_invoice_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_invoice_data_purchase =DB::table('tbl_invoice_verification_header')
		  ->select(DB::raw('sum(tbl_invoice_verification_header.total_invoice_value) AS today_sales'))
		  ->leftJoin('tbl_purchase_order_header',function ($join) {
			$join->on('tbl_purchase_order_header.id', '=' , 'tbl_invoice_verification_header.purchase_order_id');
		    })
		  ->leftJoin('tbl_purchase_debit_note_header',function ($join) {
				$join->on('tbl_purchase_debit_note_header.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
			})
		  ->where('tbl_purchase_debit_note_header.is_invoice','=','1')
		  ->whereDate('tbl_invoice_verification_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_invoice_verification_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_invoice_data_route =DB::table('tbl_route_invoice_header')
		  ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS today_sales'))
		  ->leftJoin('tbl_route_delivery_header',function ($join) {
			$join->on('tbl_route_delivery_header.id', '=' , 'tbl_route_invoice_header.delivery_id');
		   })
		  ->where('tbl_route_delivery_header.is_invoice','=','1')
		  ->whereDate('tbl_route_invoice_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_invoice_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_invoice_data=$today_invoice_data_sales->today_sales+$today_invoice_data_purchase->today_sales+$today_invoice_data_route->today_sales;

		$today_invoice_data_count_sales =DB::table('tbl_company_invoice_header')
		  ->select(DB::raw('count(tbl_company_invoice_header.id) AS today_sales'))
		  ->leftJoin('tbl_company_delivery_header',function ($join) {
			$join->on('tbl_company_delivery_header.id', '=' , 'tbl_company_invoice_header.delivery_number');
		   }) 
		  ->where('tbl_company_delivery_header.is_invoice','=','1')
		  ->whereDate('tbl_company_invoice_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_company_invoice_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_invoice_data_count_purchase =DB::table('tbl_invoice_verification_header')
		  ->select(DB::raw('count(tbl_invoice_verification_header.id) AS today_sales'))
		  ->leftJoin('tbl_purchase_order_header',function ($join) {
			$join->on('tbl_purchase_order_header.id', '=' , 'tbl_invoice_verification_header.purchase_order_id');
		    })
		  ->leftJoin('tbl_purchase_debit_note_header',function ($join) {
				$join->on('tbl_purchase_debit_note_header.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
			})
		  ->where('tbl_purchase_debit_note_header.is_invoice','=','1')
		  ->whereDate('tbl_invoice_verification_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_invoice_verification_header.created_at', '>=', $now ) 
		  ->get()->first();	

		$today_invoice_data_count_route =DB::table('tbl_route_invoice_header')
		  ->select(DB::raw('count(tbl_route_invoice_header.id) AS today_sales'))
		  ->leftJoin('tbl_route_delivery_header',function ($join) {
			$join->on('tbl_route_delivery_header.id', '=' , 'tbl_route_invoice_header.delivery_id');
		 })
		 ->where('tbl_route_delivery_header.is_invoice','=','1')
		  ->whereDate('tbl_route_invoice_header.created_at', '<=', $now ) 
		  ->whereDate('tbl_route_invoice_header.created_at', '>=', $now ) 
		  ->get()->first();	
     
		$today_invoice_data_count=$today_invoice_data_count_sales->today_sales+$today_invoice_data_count_purchase->today_sales+$today_invoice_data_count_route->today_sales;


   //invoice order end

		  $currency = DB::table('tbl_user')
			->leftJoin('tbl_company','tbl_user.company_id','=','tbl_company.id')
			->leftJoin('tbl_currency_type','tbl_company.currency_id','=','tbl_currency_type.id')
			->select('tbl_currency_type.currency_notation')
			->where('tbl_user.id',session()->get('user_id'))
			->get()->first();  
 

		$distribute = CustomerModel::get()->sortByDesc('id')->where('customer_type', '=','2')->where('route_id','=',null)->where('status', '=', 'active');
     
		    foreach($distribute as $key=> $dis){
 
				 $all_distributer[$key] = $dis->id; 
			  
			  }
			  
			//  $disId=implode(",",$all_distributer);
			  $disId= 0;
           
		  return view('Dashboard.order_analysis',compact('today_sales','currency','today_approved','today_pending','today_delivery_note','today_invoice_data','all_data','all_data_count','today_approved_count','today_pending_count','today_delivery_note_count','today_invoice_data_count','disId','distribute'));
	 } 
	 
	 public function get_order_distributer($id)
	  {
          
		if($id==1){
			$cust2 = CustomerModel::get()->sortByDesc('id')->where('customer_type', '=','3')->where('route_id','=',null)->where('status', '=', 'active');
		}
		if($id==2){
			$cust2 = CustomerModel::get()->sortByDesc('id')->where('customer_type', '=','2')->where('status', '=', 'active');
		}
		if($id==3){
			$sale2 = SalesmanModel::get()->sortByDesc('id')->where('salesman_type_id', '=','21')->where('status', '=', 'active');
		}
		if($id==4){
			$sale2 = SalesmanModel::get()->sortByDesc('id')->where('salesman_type_id', '=','3')->where('status', '=', 'active');
		}
		  
       if(isset($cust2)){
		$all_customer=array();
		foreach($cust2 as $key=> $cus)
		{

			$all_customer[$key] = $cus->id; 
			
	    }
	     $cusId=implode(",",$all_customer);

		?>
		   <option value=""> </option>  

           <option selected value="0" data-valuew="<?php echo $cusId; ?>">Select All</option>

		<?php  
	  
		 foreach($cust2 as $distributors)
		 {
			?>
			<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
			<?php		
		 } 
	  }
	  else if(count($sale2)>0){

		foreach($sale2 as $key=> $sals)
		{

			$all_salesman[$key] = $sals->id; 
			
	    }
	      $salsId=implode(",",$all_salesman);

		?>
		   <option value=""> </option>  

           <option value="0" data-valuew="<?php echo $salsId; ?>">Select All</option>
    
		<?php  
	  
		 foreach($sale2 as $salesman)
		 {
			?>
			<option value="<?php echo $salesman->id ?>"  ><?php echo $salesman->salesman_code.' - '.$salesman->salesman_name  ?></option>	
			<?php		
		 } 
	 }
		   

	  }

	  public function fetch_today_sales_order_dashboard($form_date,$to_date,$all_order_type,$all_distributer)
	   {
		 
		 if($all_order_type=='1')
		 {
		 
			$today_sales =DB::table('tbl_company_order_header')
			->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'))
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				$today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
			}  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					$dist=explode(",",$all_distributer);
					
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
				}  
		 
	         $today_salesfilter=$today_sales->get()->first();
		  
		 }

		if($all_order_type=='2'){

		  $today_purchase_order =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'))
		  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		      
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
		 }  

		 
		if($all_order_type!=0 || $all_distributer!=0)
		{
			$dist=explode(",",$all_distributer);
           if($all_distributer!=0)
		   $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	     }  

	      $today_salesfilter=$today_purchase_order->get()->first();
		}

		if($all_order_type=='3'){
			 
			$today_route_order =DB::table('tbl_route_order_header')
			->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'))
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
			 
			$role=login_role_info();
		  if($role->is_route_access==1)
		   {
			  $dist=explode(",",$all_distributer);
			  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		   }  
  
		   
		  if($all_order_type!=0 || $all_distributer!=0)
		  {
			  $dist=explode(",",$all_distributer);
             if($all_distributer!=0)
			 $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		   }  
  
			 $today_salesfilter=$today_route_order->get()->first();
		  }
		 $all_data=$today_salesfilter->today_sales;
		   if(isset($all_data))	 
		   return $all_data;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_order_dashboard_count($form_date,$to_date,$all_order_type,$all_distributer)
	   {
              
		 if($all_order_type=='1'){
		 
			$today_sales =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		
		$role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 $dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
			}  
		 
	       $today_salesfilter=$today_sales->get()->first();
		  
		}else{
			$today_sales =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			 ; 
		
		$role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 $dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
			}  
		 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){

		  $today_purchase_order =DB::table('tbl_purchase_order_header')
		  ->select(DB::raw('count(tbl_purchase_order_header.id) AS today_sales'))
		  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		   
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
		 }  
 
		if($all_order_type!=0 || $all_distributer!=0)
		{
			$dist=explode(",",$all_distributer);
           if($all_distributer!=0)
		   $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	     }  

	      $today_salesfilter=$today_purchase_order->get()->first();
		}

		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_order_header')
			->select(DB::raw('count(tbl_route_order_header.id) AS today_sales'))
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
			 
			$role=login_role_info();
		  if($role->is_route_access==1)
		   {
			  $dist=explode(",",$all_distributer);
			  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		   }  
  
		   
		  if($all_order_type!=0 || $all_distributer!=0)
		  {
			  $dist=explode(",",$all_distributer);
             if($all_distributer!=0)
			 $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		   }  
  
			 $today_salesfilter=$today_route_order->get()->first();
		  }
		$all_data_count=$today_salesfilter->today_sales;
		 
		   if(isset($all_data_count))	 
		   return $all_data_count;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_approved_data_dashboard($form_date,$to_date,$all_order_type,$all_distributer)
	    {
            if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_order_header')
			->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'))
			->where('tbl_company_order_header.approval_status','=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_purchase_order =DB::table('tbl_purchase_order_header')
			->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'))
			->where('tbl_purchase_order_header.status','=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_purchase_order->get()->first();
		}

		if($all_order_type=='3'){
			$today_sales =DB::table('tbl_route_order_header')
			->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'))
			->where('tbl_route_order_header.status','=', 'approved')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		    
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		$today_approved=$today_salesfilter->today_sales;
		   if(isset($today_approved))	 
		   return $today_approved;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_approved_data_dashboard_count($form_date,$to_date,$all_order_type,$all_distributer)
	    {
            if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
			->where('tbl_company_order_header.approval_status','=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		    
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_purchase_order =DB::table('tbl_purchase_order_header')
			->select(DB::raw('count(tbl_purchase_order_header.id) AS today_sales'))
			->where('tbl_purchase_order_header.status','=', '1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_purchase_order->get()->first();
		}

		if($all_order_type=='3'){
			$today_sales =DB::table('tbl_route_order_header')
			->select(DB::raw('count(tbl_route_order_header.id) AS today_sales'))
			->where('tbl_route_order_header.status','=', 'approved')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		    
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		$today_approved_count=$today_salesfilter->today_sales;
		   if(isset($today_approved_count))	 
		   return $today_approved_count;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_pending_data_dashboard($form_date,$to_date,$all_order_type,$all_distributer)
	   {
          if($all_order_type=='1'){    
			$today_sales =DB::table('tbl_company_order_header')
			->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'))
			->where('tbl_company_order_header.approval_status','=', '0')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_sales->where('tbl_company_order_header.customer_id' ,$dist);	

		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 
				$dist=explode(",",$all_distributer);

				 if($all_distributer!=0)
				 $today_sales->where('tbl_company_order_header.customer_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_purchase_order =DB::table('tbl_purchase_order_header')
			->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'))
			->where('tbl_purchase_order_header.status','=', '0')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_purchase_order->get()->first();
		}


		if($all_order_type=='3'){
			$today_sales =DB::table('tbl_route_order_header')
			->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'))
			->where('tbl_route_order_header.status','=', 'pending')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		    
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		$today_pending=$today_salesfilter->today_sales;
		   if(isset($today_pending))	 
		   return $today_pending;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_pending_data_dashboard_count($form_date,$to_date,$all_order_type,$all_distributer)
	   {
          if($all_order_type=='1'){    
			$today_sales =DB::table('tbl_company_order_header')
			->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
			->where('tbl_company_order_header.approval_status','=', '0')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);

			$today_sales->where('tbl_company_order_header.customer_id' ,$dist);	

		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 
				$dist=explode(",",$all_distributer);

				 if($all_distributer!=0)
				 $today_sales->where('tbl_company_order_header.customer_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_purchase_order =DB::table('tbl_purchase_order_header')
			->select(DB::raw('count(tbl_purchase_order_header.id) AS today_sales'))
			->where('tbl_purchase_order_header.status','=', '0')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_purchase_order->get()->first();
		}


		if($all_order_type=='3'){
			$today_sales =DB::table('tbl_route_order_header')
			->select(DB::raw('count(tbl_route_order_header.id) AS today_sales'))
			->where('tbl_route_order_header.status','=', 'pending')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		    
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			 $dist=explode(",",$all_distributer);
			$today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		$today_pending_count=$today_salesfilter->today_sales;
		   if(isset($today_pending_count))	 
		   return $today_pending_count;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_devilery_data_dashboard($form_date,$to_date,$all_order_type,$all_distributer)
	   {
                
		 if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_delivery_header')
			 ->select(DB::raw('sum(tbl_company_delivery_header.total_delivery_value) AS today_sales'))
			 ->leftJoin('tbl_company_order_header as order',function ($join) {
				$join->on('order.id', '=' , 'tbl_company_delivery_header.order_number');
			 }) 
			 ->where('order.approval_status','=','1')
             ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				$today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_sales =DB::table('tbl_purchase_debit_note_header')
			 ->select(DB::raw('sum(tbl_purchase_debit_note_header.total_grn_value) AS today_sales'))
			 ->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_purchase_debit_note_header.purchase_order_id');
			   })
			  ->where('tbl_purchase_order_header.status','=','1')
			  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_debit_note_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='3'){
			$today_sales =DB::table('tbl_route_delivery_header')
			 ->select(DB::raw('sum(tbl_route_delivery_header.total_order_value) AS today_sales'))
			 ->leftJoin('tbl_route_order_header as order',function ($join) {
				$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
			   })
			  ->where('order.status','=','approved')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				   
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}
		$today_delivery_note=$today_salesfilter->today_sales;
		   if(isset($today_delivery_note))	 
		   return $today_delivery_note;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_devilery_data_dashboard_count($form_date,$to_date,$all_order_type,$all_distributer)
	   {
                
		 if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_delivery_header')
			 ->select(DB::raw('count(tbl_company_delivery_header.id) AS today_sales'))
			 ->leftJoin('tbl_company_order_header as order',function ($join) {
				$join->on('order.id', '=' , 'tbl_company_delivery_header.order_number');
			 }) 
			 ->where('order.approval_status','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				$today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_sales =DB::table('tbl_purchase_debit_note_header')
			 ->select(DB::raw('count(tbl_purchase_debit_note_header.id) AS today_sales'))
			 ->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_purchase_debit_note_header.purchase_order_id');
			   })
			  ->where('tbl_purchase_order_header.status','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_debit_note_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='3'){
			$today_sales =DB::table('tbl_route_delivery_header')
			 ->select(DB::raw('count(tbl_route_delivery_header.id) AS today_sales'))
			 ->leftJoin('tbl_route_order_header as order',function ($join) {
				$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
			   })
			  ->where('order.status','=','approved')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				   
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get()->first();
		}

		$today_delivery_note_count=$today_salesfilter->today_sales;
		   if(isset($today_delivery_note_count))	 
		   return $today_delivery_note_count;
		   else 
		   return 0 ;
		
	   }

	   public function fetch_today_sales_invoice_data_dashboard($form_date,$to_date,$all_order_type,$all_distributer)
	   {
		 if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_invoice_header')
			 ->select(DB::raw('sum(tbl_company_invoice_header.total_invoice_value) AS today_sales'))
			 ->leftJoin('tbl_company_delivery_header',function ($join) {
				$join->on('tbl_company_delivery_header.id', '=' , 'tbl_company_invoice_header.delivery_number');
			   }) 
			  ->where('tbl_company_delivery_header.is_invoice','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_invoice_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$dist=explode(",",$all_distributer);
					$today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);
				}  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					$dist=explode(",",$all_distributer);
					  
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);	
				}  
 
	         $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_sales =DB::table('tbl_invoice_verification_header')
			 ->select(DB::raw('sum(tbl_invoice_verification_header.total_invoice_value) AS today_sales'))
			 ->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_invoice_verification_header.purchase_order_id');
				})
			  ->leftJoin('tbl_purchase_debit_note_header',function ($join) {
					$join->on('tbl_purchase_debit_note_header.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
				})
			  ->where('tbl_purchase_debit_note_header.is_invoice','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_invoice_verification_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist);
			}  

			
			if($all_order_type!=0 || $all_distributer!=0)
				{
				  $dist=explode(",",$all_distributer);
					 
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist);	
				}  
 
	         $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='3'){

			$today_sales =DB::table('tbl_route_invoice_header')
			 ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS today_sales'))
			 ->leftJoin('tbl_route_delivery_header',function ($join) {
				$join->on('tbl_route_delivery_header.id', '=' , 'tbl_route_invoice_header.delivery_id');
			   })
			  ->where('tbl_route_delivery_header.is_invoice','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			  {
				$dist=explode(",",$all_distributer);
				 
			 	$today_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$dist);
			  }  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					
				   $dist=explode(",",$all_distributer);
				 
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$dist);	
				}  
 
	        $today_salesfilter=$today_sales->get()->first();
 
	  	}
		  $today_invoice_data= $today_salesfilter->today_sales;
		   if(isset($today_invoice_data))	 
		   return $today_invoice_data;
		   else 
		   return 0 ;   
		
	   }

	   public function fetch_today_sales_invoice_data_dashboard_count($form_date,$to_date,$all_order_type,$all_distributer)
	   {
		 if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_invoice_header')
			 ->select(DB::raw('count(tbl_company_invoice_header.id) AS today_sales'))
			 ->leftJoin('tbl_company_delivery_header',function ($join) {
				$join->on('tbl_company_delivery_header.id', '=' , 'tbl_company_invoice_header.delivery_number');
			   }) 
			  ->where('tbl_company_delivery_header.is_invoice','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_invoice_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$dist=explode(",",$all_distributer);
					$today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);
				}  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					$dist=explode(",",$all_distributer);
					  
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);	
				}  
 
	         $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='2'){
			$today_sales =DB::table('tbl_invoice_verification_header')
			 ->select(DB::raw('count(tbl_invoice_verification_header.id) AS today_sales'))
			 ->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_invoice_verification_header.purchase_order_id');
				})
			  ->leftJoin('tbl_purchase_debit_note_header',function ($join) {
					$join->on('tbl_purchase_debit_note_header.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
				})
			  ->where('tbl_purchase_debit_note_header.is_invoice','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_invoice_verification_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist);
			}  

			
			if($all_order_type!=0 || $all_distributer!=0)
				{
				  $dist=explode(",",$all_distributer);
					 
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist);	
				}  
 
	         $today_salesfilter=$today_sales->get()->first();
		}

		if($all_order_type=='3'){

			$today_sales =DB::table('tbl_route_invoice_header')
			 ->select(DB::raw('count(tbl_route_invoice_header.id) AS today_sales'))
			 ->leftJoin('tbl_route_delivery_header',function ($join) {
				$join->on('tbl_route_delivery_header.id', '=' , 'tbl_route_invoice_header.delivery_id');
			   })
			  ->where('tbl_route_delivery_header.is_invoice','=','1')
			 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			  {
				$dist=explode(",",$all_distributer);
				 
			 	$today_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$dist);
			  }  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					
				   $dist=explode(",",$all_distributer);
				 
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$dist);	
				}  
 
	        $today_salesfilter=$today_sales->get()->first();
 
	  	}
		  $today_invoice_data_count=$today_salesfilter->today_sales;
		   if(isset($today_invoice_data_count))	 
		   return $today_invoice_data_count;
		   else 
		   return 0 ;   
		
	   }


	// public function sales_order_list_ajax_dashboard(Request $request)
	//    {
	// 	   $role = login_role_info();
			 
	//      if($request->ajax()) {
		
	//       $current_date=date("Y-m-d");	
	// 	   $where="";		
	// 	   if(count($request->all()) < 1)
	// 		 {
	// 		   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
	// 		 }
			  
	// 	   if($request->from_date!='')
	// 		 {
	// 		   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->from_date."' and '".$request->to_date."'"; 
	// 		 }
			 
	// 		  if($request->customer_type!='')
	// 		 {
	// 		   $where .= "AND riheader.customer_type = '".$request->customer_type."'";
	// 		 }
			 
	// 		 if($request->distribution_type!='')
	// 		 {
	// 		   $where .= "AND riheader.distribution_type_id = '".$request->distribution_type."'";
	// 		 }
			 
	// 		 if($role->is_route_access==1)
	// 		   {
				   
	// 			   $where .= "AND riheader.distribution_type_id in(".$role->distributor_id.")";
	// 		   }
			 
	// 		$get_data =DB::table('tbl_company_order_header as riheader')
	// 				->select('riheader.total_order_value as total','riheader.company_order_number as number','riheader.company_order_date as date','riheader.approved_date as app_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')

	// 				->leftJoin('tbl_customer as customer',function ($join) {
	// 					$join->on('customer.id', '=' , 'riheader.distribution_type_id');
	// 				 })
	// 				 ->leftJoin('tbl_company_delivery_header as deliver',function ($join) {
	// 					$join->on('deliver.order_number', '=' , 'riheader.id');
	// 				 })
	// 				 ->leftJoin('tbl_company_invoice_header as invoice',function ($join) {
	// 					$join->on('invoice.delivery_number', '=' , 'deliver.id');
	// 				 })
					 
	// 				 ->leftJoin('tbl_currency_type as currency',function ($join) {
	// 					$join->on('currency.id', '=' , 'riheader.currency_id');
	// 				 })
    //                 ->where('riheader.id','!=',$where)
    //                 ->OrderBy('riheader.id','DESC')
	// 				->groupby('riheader.company_order_number')  
	// 				->get();
     
	// 		   $array_data=array();
	// 		   foreach($get_data as $key=>$row){
				
	// 			   $array_data[$key]['company_order_number']  = $row->number;
	// 			   $array_data[$key]['company_order_date']    = date("d M Y g:i A", strtotime($row->date));
	// 			   $array_data[$key]['app_data']    = date("d M Y g:i A", strtotime($row->app_date));
	// 			   $array_data[$key]['customer']  			  = ucfirst($row->customer_name);
	// 			   $array_data[$key]['order_total'] 	 	  = $row->currency_notation .' '.number_format($row->total);
	// 			   $array_data[$key]['total_invoice_value']   = $row->currency_notation .' '.number_format($row->invoice_value);
				      
	// 		   }    
  
    //            return Datatables::of($array_data)
	// 		      ->make(true);
    //               }	
	//        }

	 public function fetch_today_sales_order_dashboard_list($form_date,$to_date,$all_order_type,$all_distributer)
	   {
             
		 if($all_order_type=='1'){
		 
		  $today_sales =DB::table('tbl_company_order_header')
			->select('tbl_company_order_header.total_order_value','tbl_company_order_header.company_order_number','tbl_company_order_header.company_order_date','tbl_company_order_header.approved_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_company_order_header.customer_id');
			 })  
			 ->leftJoin('tbl_company_delivery_header as deliver',function ($join) {
				$join->on('deliver.order_number', '=' , 'tbl_company_order_header.id');
			 })
			 ->leftJoin('tbl_company_invoice_header as invoice',function ($join) {
				$join->on('invoice.delivery_number', '=' , 'deliver.id');
			 })
		    ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_company_order_header.currency_id');
			 })
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->OrderBy('tbl_company_order_header.id','DESC')
			->GroupBY('tbl_company_order_header.company_order_number')
             ; 
		
		$role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 $dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
			}  
		 
	       $today_salesfilter=$today_sales->get();

		   $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->company_order_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->company_order_date))."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->approved_date))."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_order_value,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->invoice_value,2)."</td> 
				</tr>";
  
			  }
		  
		}

		if($all_order_type=='2'){

		  $today_purchase_order =DB::table('tbl_purchase_order_header')
		  ->select('tbl_purchase_order_header.total_invoice_value','tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.p_order_date','tbl_purchase_order_header.approved_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
		    // ->leftJoin('tbl_customer_type as customer_typ',function ($join) {
			//     $join->on('customer_typ.id', '=' , 'tbl_purchase_order_header.order_type');
		    // })
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_purchase_order_header.distributor_id');
			})
			->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_purchase_order_header.currency_id');
			})
		 
		    ->leftJoin('tbl_invoice_verification_header as invoice',function ($join) {
			   $join->on('invoice.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
		     })
		  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
		  ->OrderBy('tbl_purchase_order_header.id','DESC')
		  ->GroupBY('tbl_purchase_order_header.purchase_order_number')
		  ; 
		   
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
		 }  
   
		 
		if($all_order_type!=0 || $all_distributer!=0)
		{
			$dist=explode(",",$all_distributer);
           if($all_distributer!=0)
		   $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	     }  

	      $today_salesfilter=$today_purchase_order->get();

		  $final_data=array();
		  $html = '';
	   
		   foreach($today_salesfilter as $key=> $today_salesfilter_data){
			 
			 $html .= "<tr>
			 <td class='text-left'>".$today_salesfilter_data->purchase_order_number."</td> 
			 <td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->p_order_date))."</td> 
			 <td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->approved_date))."</td> 
			 <td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->invoice_value,2)."</td> 
			 </tr>";

		   }

		}

		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_order_header')
			->select('tbl_route_order_header.total_invoice_value','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_route_order_header.approved_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_route_order_header.customer_id');
			 })  
			 ->leftJoin('tbl_route_delivery_header as deliver',function ($join) {
				$join->on('deliver.order_number', '=' , 'tbl_route_order_header.order_number');
			 })
			 ->leftJoin('tbl_route_invoice_header as invoice',function ($join) {
				$join->on('invoice.delivery_id', '=' , 'deliver.id');
			 })
			 ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_route_order_header.currency_id');
			 })
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->OrderBy('tbl_route_order_header.id','DESC')
			->GroupBY('tbl_route_order_header.order_number')
			; 
			 
			$role=login_role_info();
		  if($role->is_route_access==1)
		   {
			  $dist=explode(",",$all_distributer);
			  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		   }  
  
		   
		  if($all_order_type!=0 || $all_distributer!=0)
		  {
			  $dist=explode(",",$all_distributer);
             if($all_distributer!=0)
			 $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		   }  
  
			 $today_salesfilter=$today_route_order->get();

			 $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->order_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->order_date))."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->approved_date))."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->invoice_value,2)."</td> 
				</tr>";
    
			  }

		  }
 
			  $return['html'] = $html;
			  echo json_encode($return);die;
			 
	   }

	 public function fetch_today_sales_approved_data_dashboard_list($form_date,$to_date,$all_order_type,$all_distributer)
	   {
              
		 if($all_order_type=='1'){
		 
		  $today_sales =DB::table('tbl_company_order_header')
			->select('tbl_company_order_header.total_order_value','tbl_company_order_header.company_order_number','tbl_company_order_header.company_order_date','tbl_company_order_header.approved_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_company_order_header.customer_id');
			 })  
			 ->leftJoin('tbl_company_delivery_header as deliver',function ($join) {
				$join->on('deliver.order_number', '=' , 'tbl_company_order_header.id');
			 })
			 ->leftJoin('tbl_company_invoice_header as invoice',function ($join) {
				$join->on('invoice.delivery_number', '=' , 'deliver.id');
			 })
		    ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_company_order_header.currency_id');
			 })
			->where('tbl_company_order_header.approval_status','=','1')
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->OrderBy('tbl_company_order_header.id','DESC')
			->GroupBY('tbl_company_order_header.company_order_number'); 
		
		$role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 $dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
			}  
		 
	       $today_salesfilter=$today_sales->get();

		   $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->company_order_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->company_order_date))."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->approved_date))."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_order_value,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->invoice_value,2)."</td> 
				</tr>";
  
			  }
		  
		}

		if($all_order_type=='2'){

		  $today_purchase_order =DB::table('tbl_purchase_order_header')
		  ->select('tbl_purchase_order_header.total_invoice_value','tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.p_order_date','tbl_purchase_order_header.approved_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
		    // ->leftJoin('tbl_customer_type as customer_typ',function ($join) {
			//     $join->on('customer_typ.id', '=' , 'tbl_purchase_order_header.order_type');
		    // })
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_purchase_order_header.distributor_id');
			})
			->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_purchase_order_header.currency_id');
			})
		 
		    ->leftJoin('tbl_invoice_verification_header as invoice',function ($join) {
			   $join->on('invoice.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
		     })
			->where('tbl_purchase_order_header.status','=','1')
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
		    ->OrderBy('tbl_purchase_order_header.id','DESC')
		    ->GroupBY('tbl_purchase_order_header.purchase_order_number'); 
		   
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
		 }  
   
		 
		if($all_order_type!=0 || $all_distributer!=0)
		{
			$dist=explode(",",$all_distributer);
           if($all_distributer!=0)
		   $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	     }  

	      $today_salesfilter=$today_purchase_order->get();

		  $final_data=array();
		  $html = '';
	   
		   foreach($today_salesfilter as $key=> $today_salesfilter_data){
			 
			 $html .= "<tr>
			 <td class='text-left'>".$today_salesfilter_data->purchase_order_number."</td> 
			 <td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->p_order_date))."</td> 
			 <td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->approved_date))."</td> 
			 <td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->invoice_value,2)."</td> 
			 </tr>";

		   }

		}

		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_order_header')
			 ->select('tbl_route_order_header.total_invoice_value','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_route_order_header.approved_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
			 ->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_route_order_header.customer_id');
			 })  
			 ->leftJoin('tbl_route_delivery_header as deliver',function ($join) {
				$join->on('deliver.order_number', '=' , 'tbl_route_order_header.order_number');
			 })
			 ->leftJoin('tbl_route_invoice_header as invoice',function ($join) {
				$join->on('invoice.delivery_id', '=' , 'deliver.id');
			 })
			 ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_route_order_header.currency_id');
			 })
			 ->where('tbl_route_order_header.status','=','approved')
             ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			 ->OrderBy('tbl_route_order_header.id','DESC')
			 ->GroupBY('tbl_route_order_header.order_number'); 
			 
			$role=login_role_info();
		  if($role->is_route_access==1)
		   {
			  $dist=explode(",",$all_distributer);
			  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		   }  
  
		   
		  if($all_order_type!=0 || $all_distributer!=0)
		  {
			  $dist=explode(",",$all_distributer);
             if($all_distributer!=0)
			 $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		   }  
  
			 $today_salesfilter=$today_route_order->get();

			 $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->order_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->order_date))."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->approved_date))."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->invoice_value,2)."</td> 
				</tr>";
    
			  }

		  }
 
			  $return['html'] = $html;
			  echo json_encode($return);die;
			 
	   }

	   public function fetch_today_sales_pending_data_dashboard_list($form_date,$to_date,$all_order_type,$all_distributer)
	   {
              
		 if($all_order_type=='1'){
		 
		  $today_sales =DB::table('tbl_company_order_header')
			->select('tbl_company_order_header.total_order_value','tbl_company_order_header.company_order_number','tbl_company_order_header.company_order_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_company_order_header.customer_id');
			 })  
			 ->leftJoin('tbl_company_delivery_header as deliver',function ($join) {
				$join->on('deliver.order_number', '=' , 'tbl_company_order_header.id');
			 })
			 ->leftJoin('tbl_company_invoice_header as invoice',function ($join) {
				$join->on('invoice.delivery_number', '=' , 'deliver.id');
			 })
		    ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_company_order_header.currency_id');
			 })
			->where('tbl_company_order_header.approval_status','=','0')
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->OrderBy('tbl_company_order_header.id','DESC')
			->GroupBY('tbl_company_order_header.company_order_number'); 
		
		$role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 $dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
			}  
		 
	       $today_salesfilter=$today_sales->get();

		   $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				$datetime1 = Carbon::parse(date('Y-m-d'));
				$datetime2 = Carbon::parse($today_salesfilter_data->company_order_date);
				$interval = $datetime1->diffInDays($datetime2).' '.'Day';
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->company_order_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->company_order_date))."</td> 
			    <td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_order_value,2)."</td> 
				<td class='text-left'>".$interval."</td> 
				</tr>";
  
			  }
		  
		}
  
		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_order_header')
			 ->select('tbl_route_order_header.total_invoice_value','tbl_route_order_header.order_number','tbl_route_order_header.order_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
			 ->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_route_order_header.customer_id');
			 })  
			 ->leftJoin('tbl_route_delivery_header as deliver',function ($join) {
				$join->on('deliver.order_number', '=' , 'tbl_route_order_header.order_number');
			 })
			 ->leftJoin('tbl_route_invoice_header as invoice',function ($join) {
				$join->on('invoice.delivery_id', '=' , 'deliver.id');
			 })
			 ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_route_order_header.currency_id');
			 })
			 ->where('tbl_route_order_header.status','=','pending')
             ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			 ->OrderBy('tbl_route_order_header.id','DESC')
			 ->GroupBY('tbl_route_order_header.order_number'); 
			 
			$role=login_role_info();
		  if($role->is_route_access==1)
		   {
			  $dist=explode(",",$all_distributer);
			  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		   }  
  
		   
		  if($all_order_type!=0 || $all_distributer!=0)
		  {
			  $dist=explode(",",$all_distributer);
             if($all_distributer!=0)
			 $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		   }  
  
			 $today_salesfilter=$today_route_order->get();

			 $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				// $datetime1 = Carbon::now();
				$datetime1 = Carbon::parse(date('Y-m-d'));
				$datetime2 = Carbon::parse($today_salesfilter_data->order_date);
				$interval = $datetime1->diffInDays($datetime2).' '.'Day';
				 
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->order_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->order_date))."</td> 
				 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
				<td class='text-left'>".$interval."</td> 
				</tr>";
    
			  }

		  }
 
			  $return['html'] = $html;
			  echo json_encode($return);die;
			 
	   }

	   public function fetch_today_distributer_pending_data_dashboard_list($form_date,$to_date,$all_order_type,$all_distributer)
	   {
       
		if($all_order_type=='2'){

		  $today_purchase_order =DB::table('tbl_purchase_order_header')
		  ->select('tbl_purchase_order_header.total_invoice_value','tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.p_order_date','tbl_purchase_order_header.approved_date','customer.customer_name','currency.currency_notation','invoice.total_invoice_value as invoice_value')
		    // ->leftJoin('tbl_customer_type as customer_typ',function ($join) {
			//     $join->on('customer_typ.id', '=' , 'tbl_purchase_order_header.order_type');
		    // })
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_purchase_order_header.distributor_id');
			})
			->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_purchase_order_header.currency_id');
			})
		 
		    ->leftJoin('tbl_invoice_verification_header as invoice',function ($join) {
			   $join->on('invoice.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
		     })
			->where('tbl_purchase_order_header.status','=','0')
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
		    ->OrderBy('tbl_purchase_order_header.id','DESC')
		    ->GroupBY('tbl_purchase_order_header.purchase_order_number'); 
		   
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
		 }  
   
		 
		if($all_order_type!=0 || $all_distributer!=0)
		{
			$dist=explode(",",$all_distributer);
           if($all_distributer!=0)
		   $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	     }  

	      $today_salesfilter=$today_purchase_order->get();

		  $final_data=array();
		  $html = '';
	   
		   foreach($today_salesfilter as $key=> $today_salesfilter_data){
				$datetime1 = Carbon::parse(date('Y-m-d'));
				$datetime2 = Carbon::parse($today_salesfilter_data->p_order_date);
				$interval = $datetime1->diffInDays($datetime2).' '.'Day';
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->purchase_order_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->p_order_date))."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
				<td class='text-left'>".$interval."</td> 
				</tr>";

		    }

		 }
  
			  $return['html'] = $html;
			  echo json_encode($return);die;
			 
	   }

	   public function fetch_today_sales_devilery_data_dashboard_list($form_date,$to_date,$all_order_type,$all_distributer)
	   {
              
		 if($all_order_type=='1'){
		 
		  $today_sales =DB::table('tbl_company_delivery_header')
			->select('tbl_company_delivery_header.company_delivery_number','tbl_company_delivery_header.delivery_date','tbl_company_delivery_header.total_delivery_value','customer.customer_name','currency.currency_notation','order.company_order_number','order.total_order_value','order.approval_status')
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_company_delivery_header.customer');
			 })  
			 ->leftJoin('tbl_company_order_header as order',function ($join) {
				$join->on('order.id', '=' , 'tbl_company_delivery_header.order_number');
			 })   
			  
		    ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_company_delivery_header.currency');
			 })
			 
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->where('order.approval_status','=','1')
            ->OrderBy('tbl_company_delivery_header.id','DESC')
			->GroupBY('tbl_company_delivery_header.company_delivery_number'); 
		
		$role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			 $today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 $dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);	
			}  
		 
	       $today_salesfilter=$today_sales->get();

		   $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->company_delivery_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->delivery_date))."</td> 
				<td class='text-left'>".$today_salesfilter_data->company_order_number."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_order_value,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_delivery_value,2)."</td> 
				</tr>";
  
			  }
		  
		}

		if($all_order_type=='2'){

		  $today_purchase_order =DB::table('tbl_purchase_debit_note_header')
		  ->select('tbl_purchase_debit_note_header.debit_note_code','tbl_purchase_debit_note_header.delivery_date','tbl_purchase_debit_note_header.total_grn_value','customer.customer_name','currency.currency_notation','tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.total_invoice_value','tbl_purchase_order_header.status')
		   ->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_purchase_debit_note_header.distributor_id');
			})
			->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_purchase_debit_note_header.purchase_order_id');
			})
			->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_purchase_debit_note_header.currency_id');
			})
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_debit_note_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->where('tbl_purchase_order_header.status','=','1')
            ->OrderBy('tbl_purchase_debit_note_header.id','DESC')
		    ->GroupBY('tbl_purchase_debit_note_header.debit_note_code'); 
		   
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist); 
		 }  
   
		 
		if($all_order_type!=0 || $all_distributer!=0)
		{
			$dist=explode(",",$all_distributer);
           if($all_distributer!=0)
		   $today_purchase_order->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);	
	     }  

	      $today_salesfilter=$today_purchase_order->get();

		  $final_data=array();
		  $html = '';
	   
		   foreach($today_salesfilter as $key=> $today_salesfilter_data){
			 
			 $html .= "<tr>
			 <td class='text-left'>".$today_salesfilter_data->debit_note_code."</td> 
			 <td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->delivery_date))."</td> 
			 <td class='text-left'>".$today_salesfilter_data->purchase_order_number."</td> 
			 <td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_grn_value,2)."</td> 
			 </tr>";

		   }

		}

		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_delivery_header')
			 ->select('tbl_route_delivery_header.total_order_value','tbl_route_delivery_header.route_delivery_number','tbl_route_delivery_header.order_date','customer.customer_name','currency.currency_notation','order.order_number','order.route_delivery_date','order.total_invoice_value','order.status')
			 ->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_route_delivery_header.customer_id');
			 })  
			 ->leftJoin('tbl_route_order_header as order',function ($join) {
				$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
			 })
			 
			 ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_route_delivery_header.currency_id');
			 })
             ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			 ->where('order.status','=','approved')
             ->OrderBy('tbl_route_delivery_header.id','DESC')
			 ->GroupBY('tbl_route_delivery_header.route_delivery_number'); 
			 
			$role=login_role_info();
		  if($role->is_route_access==1)
		   {
			  $dist=explode(",",$all_distributer);
			  $today_route_order->whereIn('tbl_route_delivery_header.salesman_id' ,$dist); 
		   }  
  
		   
		  if($all_order_type!=0 || $all_distributer!=0)
		  {
			  $dist=explode(",",$all_distributer);
             if($all_distributer!=0)
			 $today_route_order->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);	
		   }  
  
			 $today_salesfilter=$today_route_order->get();

			 $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->route_delivery_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->route_delivery_date))."</td> 
				<td class='text-left'>".$today_salesfilter_data->order_number."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_order_value,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
				</tr>";
    
			  }

		  }
 
			  $return['html'] = $html;
			  echo json_encode($return);die;
			 
	   } 


	   public function fetch_today_sales_invoice_data_dashboard_list($form_date,$to_date,$all_order_type,$all_distributer)
	   {
              
		 if($all_order_type=='1'){
		 
		  $today_sales =DB::table('tbl_company_invoice_header')
			->select('tbl_company_invoice_header.company_invoice_number','tbl_company_invoice_header.created_at','tbl_company_invoice_header.total_invoice_value','customer.customer_name','currency.currency_notation','order.company_order_number','order.total_order_value','tbl_company_delivery_header.is_invoice')
			->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_company_invoice_header.customer');
			 })  
			 ->leftJoin('tbl_company_order_header as order',function ($join) {
				$join->on('order.id', '=' , 'tbl_company_invoice_header.order_id');
			 })  
			 ->leftJoin('tbl_company_delivery_header',function ($join) {
				$join->on('tbl_company_delivery_header.id', '=' , 'tbl_company_invoice_header.delivery_number');
			 })  
			  
		    ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_company_invoice_header.currency');
			 })
			->where('tbl_company_delivery_header.is_invoice','=','1')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_invoice_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->OrderBy('tbl_company_invoice_header.id','DESC')
			->GroupBY('tbl_company_invoice_header.company_invoice_number'); 
		
		$role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			 $today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);
		 }  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 $dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);	
			}  
		 
	       $today_salesfilter=$today_sales->get();

		   $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->company_invoice_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->created_at))."</td> 
				<td class='text-left'>".$today_salesfilter_data->company_order_number."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_order_value,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
				</tr>";
  
			  }
		  
		}

		if($all_order_type=='2'){

		  $today_purchase_order =DB::table('tbl_invoice_verification_header')
		  ->select('tbl_invoice_verification_header.invoice_code','tbl_invoice_verification_header.created_at','tbl_invoice_verification_header.total_invoice_value as total','customer.customer_name','currency.currency_notation','tbl_purchase_order_header.purchase_order_number','tbl_purchase_debit_note_header.total_grn_value','tbl_purchase_debit_note_header.is_invoice')
		   ->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_invoice_verification_header.distributor_id');
			})
			
			->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_invoice_verification_header.purchase_order_id');
			})
			->leftJoin('tbl_purchase_debit_note_header',function ($join) {
				$join->on('tbl_purchase_debit_note_header.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
			})
			->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_invoice_verification_header.currency_id');
			})
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_invoice_verification_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			->where('tbl_purchase_debit_note_header.is_invoice','=','1')
            ->OrderBy('tbl_invoice_verification_header.id','DESC')
		    ->GroupBY('tbl_invoice_verification_header.invoice_code'); 
		   
		  $role=login_role_info();
		if($role->is_route_access==1)
		 {
			$dist=explode(",",$all_distributer);
			$today_purchase_order->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist); 
		 }  
   
		 
		if($all_order_type!=0 || $all_distributer!=0)
		{
			$dist=explode(",",$all_distributer);
           if($all_distributer!=0)
		   $today_purchase_order->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist);	
	     }  

	      $today_salesfilter=$today_purchase_order->get();

		  $final_data=array();
		  $html = '';
	   
		   foreach($today_salesfilter as $key=> $today_salesfilter_data){
			 
			 $html .= "<tr>
			 <td class='text-left'>".$today_salesfilter_data->invoice_code."</td> 
			 <td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->created_at))."</td> 
			 <td class='text-left'>".$today_salesfilter_data->purchase_order_number."</td> 
			 <td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_grn_value,2)."</td> 
			 <td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total,2)."</td> 
			 </tr>";

		   }

		}

		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_invoice_header')
			 ->select('tbl_route_invoice_header.total_invoice_value as total','tbl_route_invoice_header.invoice_number','tbl_route_invoice_header.created_at','customer.customer_name','currency.currency_notation','order.order_number','order.total_invoice_value','tbl_route_delivery_header.is_invoice')
			 ->leftJoin('tbl_customer as customer',function ($join) {
				$join->on('customer.id', '=' , 'tbl_route_invoice_header.customer_name');
			 })  
			 ->leftJoin('tbl_route_delivery_header',function ($join) {
				$join->on('tbl_route_delivery_header.id', '=' , 'tbl_route_invoice_header.delivery_id');
			 })
			 ->leftJoin('tbl_route_order_header as order',function ($join) {
				$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
			 })
			    
			 ->leftJoin('tbl_currency_type as currency',function ($join) {
				$join->on('currency.id', '=' , 'tbl_route_invoice_header.currency_id');
			 })
             ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date])
			 ->where('tbl_route_delivery_header.is_invoice','=','1')
             ->OrderBy('tbl_route_invoice_header.id','DESC')
			 ->GroupBY('tbl_route_invoice_header.invoice_number'); 
			 
			$role=login_role_info();
		  if($role->is_route_access==1)
		   {
			  $dist=explode(",",$all_distributer);
			  $today_route_order->whereIn('tbl_route_invoice_header.salesman_id' ,$dist); 
		   }  
  
		   
		  if($all_order_type!=0 || $all_distributer!=0)
		  {
			  $dist=explode(",",$all_distributer);
             if($all_distributer!=0)
			 $today_route_order->whereIn('tbl_route_invoice_header.salesman_id' ,$dist);	
		   }  
  
			 $today_salesfilter=$today_route_order->get();

			 $final_data=array();
		     $html = '';
		  
		      foreach($today_salesfilter as $key=> $today_salesfilter_data){
				   
				$html .= "<tr>
				<td class='text-left'>".$today_salesfilter_data->invoice_number."</td> 
				<td class='text-left'>".date("d M Y g:i A", strtotime($today_salesfilter_data->created_at))."</td> 
				<td class='text-left'>".$today_salesfilter_data->order_number."</td> 
				<td class='text-left'>".ucfirst($today_salesfilter_data->customer_name)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total,2)."</td> 
				<td class='text-right'>".$today_salesfilter_data->currency_notation .' '.number_format($today_salesfilter_data->total_invoice_value,2)."</td> 
				</tr>";
    
			  }

		  }
 
			  $return['html'] = $html;
			  echo json_encode($return);die;
			 
	   } 
 
 

	public function fetch_today_sales_order_dashboard_chart($year,$all_order_type,$all_distributer)
	{
		   
	  if($all_order_type=='1'){
	  
		 $today_sales =DB::table('tbl_company_order_header')
		 ->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'),
		 DB::raw('YEAR(tbl_company_order_header.created_at) year, MONTHNAME(tbl_company_order_header.created_at) month'))
		 ->whereYear('tbl_company_order_header.created_at', '=', $year)
		 ->groupby('year','month');
	 $role=login_role_info();
	 if($role->is_route_access==1)
	  {
		 $dist=explode(",",$all_distributer);
		  $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
	  }  

	  
	  if($all_order_type!=0 || $all_distributer!=0)
		   {
			  $dist=explode(",",$all_distributer);
			   
			  if($all_distributer!=0)
			  $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
		 }  
	  
		 $today_salesfilter=$today_sales->get();
	       $month_sale=array();
		   $final_array=array();
		   
		  foreach($today_salesfilter as $month_wise)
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
            
			return $final_array;
         }

	 if($all_order_type=='2'){

	   $today_purchase_order =DB::table('tbl_purchase_order_header')
	   ->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_purchase_order_header.created_at) year, MONTHNAME(tbl_purchase_order_header.created_at) month'))
	   ->whereYear('tbl_purchase_order_header.created_at', '=', $year)
	   ->groupby('year','month'); 
		
	   $role=login_role_info();
	 if($role->is_route_access==1)
	  {
		 $dist=explode(",",$all_distributer);
		 $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
	  }  

	  
	 if($all_order_type!=0 || $all_distributer!=0)
	 {
		 $dist=explode(",",$all_distributer);
		if($all_distributer!=0)
		$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	  }  

	   $today_salesfilter=$today_purchase_order->get();

	   $month_sale=array();
	   $final_array=array();

	  foreach($today_salesfilter as $month_wise)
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
		
		return $final_array;
	 }
  
	 if($all_order_type=='3'){

		 $today_route_order =DB::table('tbl_route_order_header')
		 ->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_route_order_header.created_at) year, MONTHNAME(tbl_route_order_header.created_at) month'))
		 ->whereYear('tbl_route_order_header.created_at', '=', $year)
	      ->groupby('year','month'); 
		  
		 $role=login_role_info();
	   if($role->is_route_access==1)
		{
		   $dist=explode(",",$all_distributer);
		   $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		}  

		
	   if($all_order_type!=0 || $all_distributer!=0)
	   {
		   $dist=explode(",",$all_distributer);
		  if($all_distributer!=0)
		  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		}  

		  $today_salesfilter=$today_route_order->get();
		  $month_sale=array();
		  $final_array=array();
   
		 foreach($today_salesfilter as $month_wise)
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
		   
		   return $final_array;
	   }
		 
	 }

	 public function fetch_today_sales_approved_dashboard_chart($year,$all_order_type,$all_distributer)
	 {
		   
	  if($all_order_type=='1'){
	  
		 $today_sales =DB::table('tbl_company_order_header')
		 ->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'),
		 DB::raw('YEAR(tbl_company_order_header.created_at) year, MONTHNAME(tbl_company_order_header.created_at) month'))
		 ->where('tbl_company_order_header.approval_status','=','1')
		 ->whereYear('tbl_company_order_header.created_at', '=', $year)
		 ->groupby('year','month');
	     
	 $role=login_role_info();
	 if($role->is_route_access==1)
	  {
		 $dist=explode(",",$all_distributer);
		  $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
	  }  

	  
	  if($all_order_type!=0 || $all_distributer!=0)
		   {
			  $dist=explode(",",$all_distributer);
			   
			  if($all_distributer!=0)
			  $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
		 }  
	  
		 $today_salesfilter=$today_sales->get();
	       $month_sale=array();
		   $final_array=array();

		  foreach($today_salesfilter as $month_wise)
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
            
			return $final_array;
         }

	 if($all_order_type=='2'){

	   $today_purchase_order =DB::table('tbl_purchase_order_header')
	   ->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_purchase_order_header.created_at) year, MONTHNAME(tbl_purchase_order_header.created_at) month'))
	   ->where('tbl_purchase_order_header.status','=','1')
	   ->whereYear('tbl_purchase_order_header.created_at', '=', $year)
	   ->groupby('year','month'); 
	   $role=login_role_info();
	 if($role->is_route_access==1)
	  {
		 $dist=explode(",",$all_distributer);
		 $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
	  }  

	  
	 if($all_order_type!=0 || $all_distributer!=0)
	 {
		 $dist=explode(",",$all_distributer);
		if($all_distributer!=0)
		$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	  }  

	   $today_salesfilter=$today_purchase_order->get();
		 
       $month_sale=array();
	   $final_array=array();
       
	  foreach($today_salesfilter as $month_wise)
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
		return $final_array;
  
	 }
  
	 if($all_order_type=='3'){

		 $today_route_order =DB::table('tbl_route_order_header')
		  ->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_route_order_header.created_at) year, MONTHNAME(tbl_route_order_header.created_at) month'))
		  ->where('tbl_route_order_header.status','=','approved')
		  ->whereYear('tbl_route_order_header.created_at', '=', $year)
	      ->groupby('year','month'); 
		     
		 $role=login_role_info();
	   if($role->is_route_access==1)
		{
		   $dist=explode(",",$all_distributer);
		   $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		}  

		
	   if($all_order_type!=0 || $all_distributer!=0)
	   {
		   $dist=explode(",",$all_distributer);
		  if($all_distributer!=0)
		  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		}  

		  $today_salesfilter=$today_route_order->get();
		  $month_sale=array();
		  $final_array=array();
   
		 foreach($today_salesfilter as $month_wise)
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
		   
		   return $final_array;
	   }
		 
	 }

	 public function fetch_today_sales_pending_dashboard_chart($year,$all_order_type,$all_distributer)
	 {
		    
	  if($all_order_type=='1'){
	  
		 $today_sales =DB::table('tbl_company_order_header')
		 ->select(DB::raw('sum(tbl_company_order_header.total_order_value) AS today_sales'),
		 DB::raw('YEAR(tbl_company_order_header.created_at) year, MONTHNAME(tbl_company_order_header.created_at) month'))
		 ->where('tbl_company_order_header.approval_status','=','0')
		 ->whereYear('tbl_company_order_header.created_at', '=', $year)
		 ->groupby('year','month');
	     
	 $role=login_role_info();
	 if($role->is_route_access==1)
	  {
		 $dist=explode(",",$all_distributer);
		  $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);
	  }  

	  
	  if($all_order_type!=0 || $all_distributer!=0)
		   {
			  $dist=explode(",",$all_distributer);
			   
			  if($all_distributer!=0)
			  $today_sales->whereIn('tbl_company_order_header.customer_id' ,$dist);	
		 }  
	  
		 $today_salesfilter=$today_sales->get();
	       $month_sale=array();
		   $final_array=array();

		  foreach($today_salesfilter as $month_wise)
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
            
			return $final_array;
         }

	 if($all_order_type=='2'){

	   $today_purchase_order =DB::table('tbl_purchase_order_header')
	   ->select(DB::raw('sum(tbl_purchase_order_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_purchase_order_header.created_at) year, MONTHNAME(tbl_purchase_order_header.created_at) month'))
	   ->where('tbl_purchase_order_header.status','=','0')
	   ->whereYear('tbl_purchase_order_header.created_at', '=', $year)
	   ->groupby('year','month'); 
	   $role=login_role_info();
	 if($role->is_route_access==1)
	  {
		 $dist=explode(",",$all_distributer);
		 $today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist); 
	  }  

	  
	 if($all_order_type!=0 || $all_distributer!=0)
	 {
		 $dist=explode(",",$all_distributer);
		if($all_distributer!=0)
		$today_purchase_order->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
	  }  

	   $today_salesfilter=$today_purchase_order->get();
		 
       $month_sale=array();
	   $final_array=array();
       
	  foreach($today_salesfilter as $month_wise)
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
		return $final_array;
  
	 }
  
	 if($all_order_type=='3'){

		 $today_route_order =DB::table('tbl_route_order_header')
		  ->select(DB::raw('sum(tbl_route_order_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_route_order_header.created_at) year, MONTHNAME(tbl_route_order_header.created_at) month'))
		  ->where('tbl_route_order_header.status','=','pending')
		  ->whereYear('tbl_route_order_header.created_at', '=', $year)
	      ->groupby('year','month'); 
		     
		 $role=login_role_info();
	   if($role->is_route_access==1)
		{
		   $dist=explode(",",$all_distributer);
		   $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist); 
		}  

		
	   if($all_order_type!=0 || $all_distributer!=0)
	   {
		   $dist=explode(",",$all_distributer);
		  if($all_distributer!=0)
		  $today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
		}  

		  $today_salesfilter=$today_route_order->get();
		  $month_sale=array();
		  $final_array=array();
   
		 foreach($today_salesfilter as $month_wise)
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
		   
		   return $final_array;
	   }
		 
	 }


	 public function fetch_today_sales_devilery_data_dashboard_chart($year,$all_order_type,$all_distributer)
	   {
                
		 if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_delivery_header')
			 ->select(DB::raw('sum(tbl_company_delivery_header.total_delivery_value) AS today_sales'),DB::raw('YEAR(tbl_company_delivery_header.created_at) year, MONTHNAME(tbl_company_delivery_header.created_at) month'))
			 ->leftJoin('tbl_company_order_header as order',function ($join) {
				$join->on('order.id', '=' , 'tbl_company_delivery_header.order_number');
			   }) 
			  ->where('order.approval_status','=','1')
             ->whereYear('tbl_company_delivery_header.created_at', '=', $year)
			 ->groupby('year','month'); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				$today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				 
				$dist=explode(",",$all_distributer);
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_company_delivery_header.customer' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get();
            
		   $month_sale=array();
		   $final_array=array();
	
		  foreach($today_salesfilter as $month_wise)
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

			return $final_array;


		}

		if($all_order_type=='2'){
			$today_sales =DB::table('tbl_purchase_debit_note_header')
			 ->select(DB::raw('sum(tbl_purchase_debit_note_header.total_grn_value) AS today_sales'),DB::raw('YEAR(tbl_purchase_debit_note_header.created_at) year, MONTHNAME(tbl_purchase_debit_note_header.created_at) month'))
			 ->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_purchase_debit_note_header.purchase_order_id');
			   })
			  ->where('tbl_purchase_order_header.status','=','1')
			 ->whereYear('tbl_purchase_debit_note_header.created_at', '=', $year)
			 ->groupby('year','month'); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				  
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get();

		   $month_sale=array();
		   $final_array=array();
	
		  foreach($today_salesfilter as $month_wise)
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
			
			return $final_array;
			

		}

		if($all_order_type=='3'){
			$today_sales =DB::table('tbl_route_delivery_header')
			 ->select(DB::raw('sum(tbl_route_delivery_header.total_order_value) AS today_sales'),DB::raw('YEAR(tbl_route_delivery_header.created_at) year, MONTHNAME(tbl_route_delivery_header.created_at) month'))
			 ->leftJoin('tbl_route_order_header as order',function ($join) {
				$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
			   })
			  ->where('order.status','=','approved')
			 ->whereYear('tbl_route_delivery_header.created_at', '=', $year)
			 ->groupby('year','month'); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);
			}  

		 
	     if($all_order_type!=0 || $all_distributer!=0)
	  		{
				$dist=explode(",",$all_distributer);
				   
				 if($all_distributer!=0)
				 $today_sales->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);	
			}  
 
	       $today_salesfilter=$today_sales->get();
		   $month_sale=array();
		   $final_array=array();
	
		  foreach($today_salesfilter as $month_wise)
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

			return $final_array;

		}
		 
		
	   }

	   public function fetch_today_sales_invoice_data_dashboard_chart($year,$all_order_type,$all_distributer)
	   {
		 if($all_order_type=='1'){
			$today_sales =DB::table('tbl_company_invoice_header')
			 ->select(DB::raw('sum(tbl_company_invoice_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_company_invoice_header.created_at) year, MONTHNAME(tbl_company_invoice_header.created_at) month'))
			 ->leftJoin('tbl_company_delivery_header',function ($join) {
				$join->on('tbl_company_delivery_header.id', '=' , 'tbl_company_invoice_header.delivery_number');
			   }) 
			  ->where('tbl_company_delivery_header.is_invoice','=','1')
			 ->whereYear('tbl_company_invoice_header.created_at', '=', $year)
			 ->groupby('year','month'); 
		  
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$dist=explode(",",$all_distributer);
					$today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);
				}  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					$dist=explode(",",$all_distributer);
					  
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_company_invoice_header.customer' ,$dist);	
				}  
 
	         $today_salesfilter=$today_sales->get();

			 $month_sale=array();
		   $final_array=array();
	
		  foreach($today_salesfilter as $month_wise)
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

			return $final_array;


		}

		if($all_order_type=='2'){
			$today_sales =DB::table('tbl_invoice_verification_header')
			 ->select(DB::raw('sum(tbl_invoice_verification_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_invoice_verification_header.created_at) year, MONTHNAME(tbl_invoice_verification_header.created_at) month'))
			 ->leftJoin('tbl_purchase_order_header',function ($join) {
				$join->on('tbl_purchase_order_header.id', '=' , 'tbl_invoice_verification_header.purchase_order_id');
				})
			  ->leftJoin('tbl_purchase_debit_note_header',function ($join) {
					$join->on('tbl_purchase_debit_note_header.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
				})
			  ->where('tbl_purchase_debit_note_header.is_invoice','=','1')
			 ->whereYear('tbl_invoice_verification_header.created_at', '=', $year)
			 ->groupby('year','month'); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_sales->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist);
			}  

			
			if($all_order_type!=0 || $all_distributer!=0)
				{
				  $dist=explode(",",$all_distributer);
					 
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_invoice_verification_header.distributor_id' ,$dist);	
				}  
 
	         $today_salesfilter=$today_sales->get();

			 $month_sale=array();
		   $final_array=array();
	
		  foreach($today_salesfilter as $month_wise)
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

			return $final_array;
 
		}

		if($all_order_type=='3'){

			$today_sales =DB::table('tbl_route_invoice_header')
			 ->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) AS today_sales'),DB::raw('YEAR(tbl_route_invoice_header.created_at) year, MONTHNAME(tbl_route_invoice_header.created_at) month'))
			 ->leftJoin('tbl_route_delivery_header',function ($join) {
				$join->on('tbl_route_delivery_header.id', '=' , 'tbl_route_invoice_header.delivery_id');
			   })
			  ->where('tbl_route_delivery_header.is_invoice','=','1')
			 ->whereYear('tbl_route_invoice_header.created_at', '=', $year)
			 ->groupby('year','month'); 
		  
			$role=login_role_info();
			if($role->is_route_access==1)
			  {
				$dist=explode(",",$all_distributer);
				 
			 	$today_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$dist);
			  }  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					
				   $dist=explode(",",$all_distributer);
				 
					if($all_distributer!=0)
					$today_sales->whereIn('tbl_route_invoice_header.salesman_id' ,$dist);	
				}  
 
	        $today_salesfilter=$today_sales->get();

			$month_sale=array();
		    $final_array=array();
	
		  foreach($today_salesfilter as $month_wise)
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
			return $final_array;

 
	  	}
		   
	   }


	   public function fetch_today_sales_gauge_kpi_dashboard($form_date,$to_date,$all_order_type,$all_distributer)
	   {
 
		 if($all_order_type=='1'){
			//order
			$today_order =DB::table('tbl_company_order_header')
		      ->select(DB::raw('count(tbl_company_order_header.id) AS today_sales'))
			  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$dist=explode(",",$all_distributer);
					$today_order->whereIn('tbl_company_order_header.customer_id' ,$dist);
				}  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					$dist=explode(",",$all_distributer);
					  
					if($all_distributer!=0)
					$today_order->whereIn('tbl_company_order_header.customer_id' ,$dist);	
				}  
 
	         $today_order_filter=$today_order->get()->first();
           
           //delivery
		   $today_delivery =DB::table('tbl_company_delivery_header')
				->select(DB::raw('count(tbl_company_delivery_header.id) AS today_sales'))
				->leftJoin('tbl_company_order_header as order',function ($join) {
					$join->on('order.id', '=' , 'tbl_company_delivery_header.order_number');
					})    
				->where('order.approval_status','=','1')
			    ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
		  
				$role=login_role_info();
				if($role->is_route_access==1)
				{
					$dist=explode(",",$all_distributer);
					$today_delivery->whereIn('tbl_company_delivery_header.customer' ,$dist);
				}  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					$dist=explode(",",$all_distributer);
					  
					if($all_distributer!=0)
					$today_delivery->whereIn('tbl_company_delivery_header.customer' ,$dist);	
				}  
 
	         $today_delivery_filter=$today_delivery->get()->first();
			  
			 if(is_object($today_delivery_filter->today_sales)){
				 
				$delivery=$today_delivery_filter->today_sales;

			 }else{
				 $delivery=0;

			 }
			 if(is_object($today_order_filter->today_sales)){
				 
                  $order=$today_order_filter->today_sales;
			 }else{
				 $order=0;
			 }
			  
			 if($delivery>1 || $order>1)
			 {
				$total=($delivery/$order)*100;

			 }
			 
			 if(isset($total))
			 return $total;
			 else
			 return 0;
		   

		}

		if($all_order_type=='2'){
			$today_purchase =DB::table('tbl_purchase_order_header')
			->select(DB::raw('count(tbl_purchase_order_header.id) AS today_sales')) 
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]);

			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_purchase->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);
			}  

			
			if($all_order_type!=0 || $all_distributer!=0)
				{
				  $dist=explode(",",$all_distributer);
					 
					if($all_distributer!=0)
					$today_purchase->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
				}  
 
	         $today_purchase_filter=$today_purchase->get()->first();


			 $today_debit =DB::table('tbl_purchase_debit_note_header')
			 ->select(DB::raw('count(tbl_purchase_debit_note_header.id) AS today_sales'))
			 ->leftJoin('tbl_purchase_order_header',function ($join) {
			   $join->on('tbl_purchase_order_header.id', '=' , 'tbl_purchase_debit_note_header.purchase_order_id');
		   })
			 ->where('tbl_purchase_order_header.status','=','1') 
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_debit_note_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]);

			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_debit->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);
			}  

			
			if($all_order_type!=0 || $all_distributer!=0)
				{
				  $dist=explode(",",$all_distributer);
					 
					if($all_distributer!=0)
					$today_debit->whereIn('tbl_purchase_debit_note_header.distributor_id' ,$dist);	
				}  
 
	         $today_debit_filter=$today_debit->get()->first();
			 
			 if($today_debit_filter->today_sales!=null){
				 
				$delivery=$today_debit_filter->today_sales;

			 }else{
				 $delivery=0;

			 }
			 if($today_purchase_filter->today_sales!=null){
				 
                  $order=$today_purchase_filter->today_sales;
			 }else{
				 $order=0;
			 }
			    
			 if($delivery>1 || $order>1)
			 {
				$total=($delivery/$order)*100;

			 }
			 
			 if(isset($total))
				return $total;
				else
				return 0;
		}

		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_order_header')
		       ->select(DB::raw('count(tbl_route_order_header.id) AS today_sales'))
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]);
			$role=login_role_info();
			if($role->is_route_access==1)
			  {
				$dist=explode(",",$all_distributer);
				 
			 	$today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);
			  }  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					
				   $dist=explode(",",$all_distributer);
				 
					if($all_distributer!=0)
					$today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
				}  
 
	        $today_route_order_filter=$today_route_order->get()->first();

			$today_delivery_route =DB::table('tbl_route_delivery_header')
				->select(DB::raw('count(tbl_route_delivery_header.id) AS today_sales'))
				->leftJoin('tbl_route_order_header as order',function ($join) {
				$join->on('order.order_number', '=' , 'tbl_route_delivery_header.order_number');
				})
				->where('order.status','=','approved')
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_delivery_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]);
			$role=login_role_info();
			if($role->is_route_access==1)
			  {
				$dist=explode(",",$all_distributer);
				 
			 	$today_delivery_route->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);
			  }  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					
				   $dist=explode(",",$all_distributer);
				 
					if($all_distributer!=0)
					$today_delivery_route->whereIn('tbl_route_delivery_header.salesman_id' ,$dist);	
				}  
 
	        $today_delivery_route_filter=$today_delivery_route->get()->first();
			$delivery=0;
			$order=0;
			$delivery=$today_delivery_route_filter->today_sales;
			$order=$today_route_order_filter->today_sales;
            
			if($delivery>1 || $order>1)
			 {
				$total=($delivery/$order)*100;

			 }
			 
			if(isset($total))
			return  $total;
			else
			return 0;   
	  	   }
	    }
		
	 public function fetch_today_sales_otif_hours_dashboard($form_date,$to_date,$all_order_type,$all_distributer)
	   {

		 if($all_order_type=='1'){
			 
			$today_order =DB::table('tbl_company_order_header')
		      ->select('tbl_company_order_header.id','tbl_company_invoice_header.created_at as invoice_date','tbl_company_order_header.created_at')
			  ->Join('tbl_company_invoice_header',function ($join) {
				$join->on('tbl_company_invoice_header.order_id', '=' , 'tbl_company_order_header.id');
			   }) 
			  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_company_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]);       
			       
			$role=login_role_info();
				if($role->is_route_access==1)
				{
					$dist=explode(",",$all_distributer);
					$today_order->whereIn('tbl_company_order_header.customer_id' ,$dist);
				}  
 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					$dist=explode(",",$all_distributer);
					  
					if($all_distributer!=0)
					$today_order->whereIn('tbl_company_order_header.customer_id' ,$dist);	
				}  
 
	         $today_order_filter=$today_order->get();
			 
			 $hours=array();
			 $total=array();
      
			 foreach($today_order_filter as $key=>$today_order_filter_data)
			 {
				$count=1;
				 
				$dateOne = Carbon::parse($today_order_filter_data->invoice_date);
				$dateTwo =  Carbon::parse($today_order_filter_data->created_at);
				$interval=$dateTwo->diffInHours($dateOne);

				if(isset($hours[$interval])) {
					
					$hours[$interval]+=$count;
					
				}else{
					$hours[$interval]=$count;
				}
				
			 }
		  
			 $hour = array(6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48);
			 
			 foreach($hour as $key=> $time_data)
			 {
				if($time_data>='6' && $time_data<='48'){
			  
					 $total_sales   = isset($hours[$time_data]) ? $hours[$time_data] : 0;
					if($total_sales!=0){
						$total[$key]['label']= $total_sales;
						$total[$key]['y']= $time_data;
					}
					else{
						$total[$key]['label']='';
						$total[$key]['y']='';
					}
					     
				} 
				 
			 } 
			 
			 if(isset($total))
			 return $total;
			      

		}

		if($all_order_type=='2'){
			$today_purchase =DB::table('tbl_purchase_order_header')
			->select('tbl_purchase_order_header.id','tbl_purchase_order_header.created_at','tbl_invoice_verification_header.created_at as invoice_date')
			->Join('tbl_invoice_verification_header',function ($join) {
				$join->on('tbl_invoice_verification_header.purchase_order_id', '=' , 'tbl_purchase_order_header.id');
			   })  
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_purchase_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]);

			$role=login_role_info();
			if($role->is_route_access==1)
			{
				$dist=explode(",",$all_distributer);
				 
				$today_purchase->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);
			}  

			
			if($all_order_type!=0 || $all_distributer!=0)
				{
				  $dist=explode(",",$all_distributer);
					 
					if($all_distributer!=0)
					$today_purchase->whereIn('tbl_purchase_order_header.distributor_id' ,$dist);	
				}  
 
	         $today_purchase_filter=$today_purchase->get();
			 
			 $hours=array();
			 $total=array();

			 foreach($today_purchase_filter as $today_purchase_filter_data)
			 {
				 
				$count=1;
				$dateOne = Carbon::parse($today_purchase_filter_data->invoice_date);
				$dateTwo =  Carbon::parse($today_purchase_filter_data->created_at);
				$interval=$dateTwo->diffInHours($dateOne); 
				if(isset($hours[$interval])) {
					
					$hours[$interval]+=$count;
					
				}else{
					$hours[$interval]=$count;
				}
			 }
			 
             $hour = array(6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48);
			 foreach($hour as $key=> $time_data)
			 {
				if($time_data>='6' && $time_data<='48'){
					 
					$total_sales   = isset($hours[$time_data]) ? $hours[$time_data] : 0;
			        if($total_sales!=0){
						$total[$key]['label']=$total_sales;
						$total[$key]['y']=$time_data;
					}
					else{
						$total[$key]['label']='';
						$total[$key]['y']='';
					}
				}  
				 
			 } 

			 if(isset($total))
				return $total;    
				 
		}

		if($all_order_type=='3'){

			$today_route_order =DB::table('tbl_route_order_header')
		       ->select('tbl_route_order_header.id','tbl_route_order_header.created_at','tbl_route_invoice_header.created_at as invoice_date')
			   ->leftJoin('tbl_route_delivery_header',function ($join) {
				$join->on('tbl_route_delivery_header.order_number', '=' , 'tbl_route_order_header.order_number');
			   }) 
			   ->Join('tbl_route_invoice_header',function ($join) {
				$join->on('tbl_route_invoice_header.delivery_id', '=' , 'tbl_route_delivery_header.id');
			   }) 
		       ->where('tbl_route_delivery_header.is_invoice','=','1')
			   ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$form_date,$to_date]); 
			$role=login_role_info();
			if($role->is_route_access==1)
			  {
				$dist=explode(",",$all_distributer);
				 
			 	$today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);
			  }  

		 
			if($all_order_type!=0 || $all_distributer!=0)
				{
					
				   $dist=explode(",",$all_distributer);
				 
					if($all_distributer!=0)
					$today_route_order->whereIn('tbl_route_order_header.salesman_id' ,$dist);	
				}  
 
	        $today_route_order_filter=$today_route_order->get();
			 $hours=array();
			 $total=array();

			 foreach($today_route_order_filter as $today_route_order_filter_data)
			 {
				$count=1;
				$dateOne =  Carbon::parse($today_route_order_filter_data->invoice_date);
				$dateTwo =  Carbon::parse($today_route_order_filter_data->created_at);
				$interval=$dateTwo->diffInHours($dateOne);
				if(isset($hours[$interval])) {
					
					$hours[$interval]+=$count;
					
				}else{
					$hours[$interval]=$count;
				}
			 }
			 
			 $hour = array(6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48);
			 foreach($hour as $key=> $time_data)
			 {
				if($time_data>='6' && $time_data<='48'){
					 
					$total_sales   = isset($hours[$time_data]) ? $hours[$time_data] : 0;
					if($total_sales!=0){
						$total[$key]['label']=$total_sales;
						$total[$key]['y']=$time_data;
					}
					else{
						$total[$key]['label']='';
						$total[$key]['y']='';
					}
				} 
				 
			 }    
			   
			if(isset($total))
			return  $total;
			       
	  	   }         
	    }

     }