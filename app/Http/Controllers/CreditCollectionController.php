<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CreditCollectionModel;
use App\Models\MaterialCategoryModel;
use App\Models\CustomerTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\OutstandingDetailsModels;
use App\Models\TradingCenterModel;
use App\Models\RouteModel;
use App\Models\ManageCodeModel;
use App\Models\SalesmanModel;
use App\Models\WarehouseModel;
use App\Models\RouteCollectionModel;
use App\Models\LoginDetailsModels;
use App\Models\CustomerModel;
use Illuminate\Support\Facades\DB;
use Session;
use PDF;
use Carbon\Carbon;
use Response;
use App\Exports\RouteCollectionExport; 
use Maatwebsite\Excel\Facades\Excel;
use Yajra\Datatables\Datatables;
use App\Models\GLMasterModel; 

class CreditCollectionController extends Controller
 {
   public function list(Request $request)
	{
		$role=login_role_info();
         
		if($role->is_route_access==1) 
		{
			
			 $warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type', [2])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		}
		else{
			
		    $warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type', [2])->where('status', '=', 'active')->get();
		}
		  
			return view('Route_Transaction.credit_collection_list',compact('warehouse'));
     }
	 
	  public function credit_collection_list_ajax(Request $request)
      {
		ini_set('memory_limit',-1);
		 $role = login_role_info();
		 $current_date=date("Y-m-d");
		if ($request->ajax()) {
		 $get_data = DB::table('tbl_route_collection_header as riheader')
		     ->leftJoin('tbl_route', 'riheader.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_warehouse', 'riheader.warehouse_id', '=', 'tbl_warehouse.id') 
  			 ->leftJoin('tbl_customer', 'riheader.customer_id', '=', 'tbl_customer.id')
			 
			   ->leftJoin('tbl_trip_code', 'riheader.trip_id', '=', 'tbl_trip_code.id')

			
			 ->select('riheader.created_at','riheader.*', 
			  'tbl_route.route_name','tbl_route.route_code','tbl_warehouse.warehouse_code',
			  'tbl_warehouse.warehouse_name',
			  'tbl_customer.customer_name','tbl_trip_code.trip_code') 
			//  ->where('tbl_route_invoice_header.is_counter','=', '0')
			   ->orderBy('id', 'DESC');
			    
              if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdates') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
		    	}
               if($request->get('warehouse') != ''){
                   $get_data->where('riheader.warehouse_id' ,$request->get('warehouse'));
               }
               if($request->get('route') != ''){

                 $get_data->where('riheader.route_id' ,$request->get('route'));

		    	}   
				
				if($role->is_route_access==1)
			     {
				     $get_data->whereIn('riheader.warehouse_id' ,explode(",",$role->warehouse_id));
			     }
				 
			   $get_filtered_datas=$get_data->get()->all();
			 
			  
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){

					$get_data = DB::table('tbl_route_collection_details')
					->select(DB::raw('SUM(tbl_route_collection_details.paid_amt) AS total_amount'))
					->where('tbl_route_collection_details.header_id',$get_filters->id)->get()->first();
				
                 $stock_requests[$key]['collection_number']=$get_filters->collection_number;
				 $stock_requests[$key]['created_at']= date("d M Y g:i A", strtotime($get_filters->created_at));
                 $stock_requests[$key]['trip_code']=ucfirst($get_filters->trip_code);
                 $stock_requests[$key]['customer_name']=ucfirst($get_filters->customer_name);
                 $stock_requests[$key]['warehouse_name']=ucfirst($get_filters->warehouse_name);
                 $stock_requests[$key]['route_name']=ucfirst($get_filters->route_name);
                 $stock_requests[$key]['paid_amount']=number_format($get_data->total_amount,2);
                 $stock_requests[$key]['id']    =$get_filters->id;
				 
                 } 
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				  <i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
				  <a class="dropdown-item" href="credit_collection_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> 
				  <a class="dropdown-item" href="route_collection_export/' .$stock_requests['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
				  <a class="dropdown-item" href="route_collection_pdf/' .$stock_requests['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>'
                        ; 
				  return $edit_button;
			    })
			  ->rawColumns(['action'])
			  ->make(true);
	   } 
    }
	  
    public function view($id)
	 {   
		$result = DB::table('tbl_route_collection_header')->select
		(
		'tbl_route_collection_header.*',					
		'tbl_route.route_code',
		'tbl_route.route_name',
		'tbl_customer.customer_code',
		'tbl_customer.customer_name',
		'tbl_warehouse.warehouse_code',
		'tbl_warehouse.warehouse_name',
        'tbl_trading_center.trading_name',
        'tbl_trading_center.trading_center_code',
		'tbl_user.first_name',
      )
		 
		 ->leftJoin('tbl_route', 'tbl_route.id', '=', 'tbl_route_collection_header.route_id')
		 ->leftJoin('tbl_trading_center', 'tbl_trading_center.id', '=', 'tbl_route_collection_header.trading_center_id')
		 ->leftJoin('tbl_customer', 'tbl_customer.id', '=', 'tbl_route_collection_header.customer_id')
		 ->leftJoin('tbl_user', 'tbl_user.id', '=', 'tbl_route_collection_header.created_user')
		 ->leftJoin('tbl_warehouse', 'tbl_warehouse.id', '=', 'tbl_route_collection_header.warehouse_id')
		 ->leftJoin('tbl_route_collection_details', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id')
		  ->where('tbl_route_collection_header.id', '=',$id)->get()->first();
		 
		 $get_data=DB::table('tbl_route_collection_details')
		 
		 ->select('tbl_route_collection_details.*')
		->where('tbl_route_collection_details.header_id', '=',$id)->get()->all();

		if (!is_object($result))

		{
			
			   return redirect(route('credit_collection_list'))->with('alertMessage', "No Record Found");
	    }  
		 
		return view('Route_Transaction.credit_collection_view',compact('result','get_data'));
     }
	 
     public function add()
	 {  

		$role=login_role_info();
         
		if($role->is_route_access==1)
		{
			 $route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",",$role->route_id))->get();
		
		}
		else{
			$route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->get();
		  
		}

		$user_id=Session::get('user_id');
		 
		 $result = DB::table('tbl_route_collection_header')
		 ->select('tbl_route_collection_header.collection_number','tbl_route_collection_header.id')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
				if($result=='')
				{
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->route_collection_code;
				}
				else
				{
				$getcode = $result->collection_number; 
				$last_code = ++$getcode;
				}
	  
		  $cus_outstanding = DB::table('tbl_outstanding_details')
			->leftJoin('tbl_customer', 'tbl_outstanding_details.customer_id', '=', 'tbl_customer.id')
			->select('tbl_outstanding_details.customer_id','tbl_customer.customer_name','tbl_customer.customer_code')->orderByDesc('customer_id')->groupBy('customer_id')->get()->all();
		   
		  $login_user = DB::table('tbl_user')
			         ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			         ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			         ->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation')
			         ->where('tbl_user.id', '=', $user_id)
			         ->get()->first();

		  $gl_bank =GLMasterModel::where('account_group',1)->whereIn('account_sub_group',[13,6])->get()->sortByDesc('id')->where('status', '=', 'active');
		  $gl_banks = GLMasterModel::where('account_group',1)->whereIn('account_sub_group',[13,6])->get()->sortByDesc('id')->where('status', '=', 'active');
			  
		 return view('Route_Transaction.route_collection',compact('route','login_user','last_code','gl_banks','gl_bank','cus_outstanding'));
	 }

  public function get_outstanding($cus_id)
	  {	  
         /*  echo $cus_id;	 
		  exit;   */
		 $role=login_role_info();

		 $cus_outstanding = DB::table('tbl_outstanding_details')
		 ->leftJoin('tbl_route_invoice_header','tbl_outstanding_details.invoice_id','=','tbl_route_invoice_header.id')
		 ->leftJoin('tbl_route','tbl_route_invoice_header.route_id' , '=', 'tbl_route.id' )
		 ->leftjoin('tbl_trading_center','tbl_route_invoice_header.trading_center_id','=','tbl_trading_center.id')
		 ->leftJoin('tbl_customer', 'tbl_outstanding_details.customer_id', '=', 'tbl_customer.id')
		->select('tbl_outstanding_details.customer_id','tbl_outstanding_details.route_id','tbl_outstanding_details.region','tbl_route_invoice_header.trading_center_id','tbl_trading_center.trading_name','tbl_trading_center.trading_center_code',
		'tbl_customer.customer_name','tbl_customer.customer_code','tbl_route.route_name','tbl_route.route_code')->orderByDesc('customer_id')
		->where('customer_id',$cus_id)
		->groupBy('customer_id')->get();
    
	   $total_outstanding =OutstandingDetailsModels::where('customer_id', $cus_id)->sum('amount_outsatnding');
	   
	    $outstanding1=DB::table('tbl_outstanding_details')
			   ->leftJoin('tbl_route_invoice_header','tbl_outstanding_details.invoice_id','=','tbl_route_invoice_header.id')
			   ->leftJoin('tbl_route','tbl_route_invoice_header.route_id' , '=', 'tbl_route.id' )
			   ->leftjoin('tbl_trading_center','tbl_route_invoice_header.trading_center_id','=','tbl_trading_center.id')
			   ->leftJoin('tbl_customer','tbl_route_invoice_header.customer_name','=','tbl_customer.id')
			   ->select('tbl_outstanding_details.*','tbl_route_invoice_header.invoice_number','tbl_route_invoice_header.invoice_date','tbl_trading_center.trading_name','tbl_trading_center.trading_center_code','tbl_customer.customer_name','tbl_customer.customer_code','tbl_route.route_name','tbl_route.route_code','tbl_route_invoice_header.salesman_id')
			   ->where('customer_id',$cus_id)
			   ->get();
	   
	   $customer_type =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', $cus_id)->where('status', '=', 'active');
	 
	   $user_id=Session::get('user_id'); 
		 $result = DB::table('tbl_route_collection_header')
		 ->select('tbl_route_collection_header.*')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
				if($result=='')
				{
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->route_collection_code;
				}
				else
				{
				$getcode = $result->collection_number; 
				$last_code = ++$getcode;
				}
		 
		  $material_master = DB::table('tbl_material_master')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id') 
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name') 
			->get()->all();
	
		  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
		  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  
		 
		  if($role->is_route_access==1)
		  {
			   $route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",",$role->route_id))->get();
		  
		  }
		  else{
			  $route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->get();
			
		  }
          //  $trading=TradingCenterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('route_id','=',$route_id);
	      //  $customer =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('trading_center_id','=',$trading_id);
		  
		  $login_user = DB::table('tbl_user')
			    ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			    ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			    ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			    ->where('tbl_user.id', '=', $user_id)
			    ->get()->first();

		  $gl_bank =GLMasterModel::where('account_group',1)->whereIn('account_sub_group',[13,6])->get()->sortByDesc('id')->where('status', '=', 'active');
		  $gl_banks = GLMasterModel::where('account_group',1)->whereIn('account_sub_group',[13,6])->get()->sortByDesc('id')->where('status', '=', 'active');
	    
		  return view('Route_Transaction.route_collection',compact('gl_bank','gl_banks','customer_type','material_master',	'material_category','route','material','login_user','total_outstanding','outstanding1','last_code','cus_outstanding'));
		
	   }

 public function route_collection_save(Request $request)
     {
		ini_set('memory_limit', '-1');
		  
		$out_id                 =explode(",",$request->out_id);
		$paid_now               =explode(",",$request->paid_now);
		$total_invoice_amount   =explode(",",$request->total_invoice_amount);
		$invoice_id             =explode(",",$request->invoice_id);
		$outstanding            =explode(",",$request->outstanding);
		$invoice_dates          =explode(",",$request->invoice_dates);
		$invoice_number         =explode(",",$request->invoice_number);
		$salesman_id         =explode(",",$request->salesman_id);
         
		$final_salesman = array();
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
		 
		 $result = DB::table('tbl_route_collection_header')
		       ->select('tbl_route_collection_header.*')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
		  if($result=='')
		  {
			$getcode    = ManageCodeModel::where('id', 1)->first();
			$last_code1 = $getcode->route_collection_code;
		  }
		else
		  {
			 $getcode    = $result->collection_number; 
			 $last_code1 = ++$getcode;
		  }
		 
		   $current = Carbon::now(); 
		   $newDate = date("d-m-Y");
	
	    DB::beginTransaction();
		    try{  

		   $warehouse=DB::table('tbl_route')
		   ->select('tbl_route.warehouse_id')->where('id',$request->route)
		   ->first();
		   $invoice=DB::table('tbl_route_invoice_header')
		   ->select('tbl_route_invoice_header.*')
		   ->get();

		   $save_data=array( 	 
									 'route_id'                         =>  $request->route,
									 'region'                           =>  $request->region,
									 'customer_id'                      =>  $request->customer_type,
									 'trading_center_id'                =>  $request->trading_type,
									 'warehouse_id'                     =>  $warehouse->warehouse_id,
									 'collection_type'                  =>  $request->collection_type,
									 'created_by_salesman'              =>  0,
									 'collection_number'                =>  $last_code1, 
									 'cheque_number'                    =>  $request->cheque_number, 
									 'collection_date'                  =>  $request->collection_date,  
									 'cheque_date'                      =>  $request->cheque_date,
									 'bank_name'                        =>  $request->bank_name,
									 'account_number'                   =>  $request->account_number,
									//  'branch_name'                   =>  $request->branch_name,
									 'remark'                     		=>  $request->remark,
									 'created_at'                       =>  $current, 
									 'created_user'                     =>  $user_id,
									 'company_id'                       =>  $user_id,
									);
		    
		        $header_id =DB::table('tbl_route_collection_header')->insertGetId($save_data); 
	 
		   foreach($outstanding as $key => $n)
		     {  
			      if($paid_now[$key]!=0)
			       {
					 
				        $data=OutstandingDetailsModels::find($out_id[$key]); 
						$data->increment('amount_paid',$paid_now[$key]);
						$data->decrement('amount_outsatnding',$paid_now[$key]); 				    
				        $data->save(); 

				        $s= $data->amount_outsatnding;
					
					                $data2=array
									(
										 'invoice_id'      	 => $invoice_id[$key],
										 'header_id'       	 => $header_id,
										 'invoice_no'      	 => $invoice_number[$key],
										 'invoice_date'      => $invoice_dates[$key], 
										 'outstanding_amt' 	 => $s,
										 'paid_amt'        	 => $paid_now[$key],
										 'total_outstanding' => $total_invoice_amount[$key],
										 'created_at'      	 => $current,
									 );
									
								   DB::table('tbl_route_collection_details')->insert($data2); 
				           if($s < 1)
				           {
					          OutstandingDetailsModels::find($out_id[$key])->delete(); 
				          }
			   
				    }
									
				}

				foreach($outstanding as $key1 => $n)
				{ 
				    
					 if($paid_now[$key1]!=0)
					  { 
   
						if(isset($final_salesman['amounts'][$salesman_id[$key1]]))
						{
						  $final_salesman['saelsmanid'][$salesman_id[$key1]] = $salesman_id[$key1] ;
						  $final_salesman['amounts'][$salesman_id[$key1]]    = $final_salesman['amounts'][$salesman_id[$key1]] + $paid_now[$key1] ;
						}else{
							  $final_salesman['saelsmanid'][$salesman_id[$key1]] = $salesman_id[$key1] ;
							  $final_salesman['amounts'][$salesman_id[$key1]]    = $paid_now[$key1] ;
						  }	


					   }
									   
				   }
						// dd($paid_now,$final_salesman['saelsmanid']);

				$current_now=Carbon::now();
				$financial_year = financial_year();
					
				$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
				
				if($financial_dates){

				 //finance data store in explode  Company_wise_menu() 
				 $finace = explode(',', $login_user->menu_id);  
 
				 //finance junral entry data store 
			   if(in_array("22", $finace)){ 
	   
				   $gl_master = DB::table('tbl_gl_master')
				   ->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
				   ->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
				   ->where('customer_gl', '=', $request->customer_type)
				   ->first(); 
				 
				   //gl master customer id get in data insert 
				   if($gl_master!=''){ 
	   
					   $result = DB::table('tbl_journal_entry_header')
					   ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
		   
					   if($result=='')
					   {
						   $getcode     = ManageCodeModel::where('id', 1)->first();
						   $last_codess = $getcode->journal_code;
					   }
					   else  
					   {
						   $getcode     = $result->journal_code; 
						   $last_codess = ++$getcode;
					   }
							   
					   $j_e_date=date("Y-m-d");  
					   $date=date_create($j_e_date);
					 
					   //get paid amount 
					   $total_invoic_amount = 0;
					   if($request->collection_type!=4)
					   { 
						foreach($outstanding as $key => $n)
						{
							$total_invoic_amount +=$paid_now[$key];
						}
					   }
 
					   $total_debit 	= 0;
					   $total_credit 	= 0;
	                   
					   //finance tbl j entery insert   
					   if($total_invoic_amount>0){
	   
						   $data6=array(
						   'journal_code'        	=>	$last_codess,
						   'journal_date'       	=>  $j_e_date,
						   'remark'				    =>	$request->remark,
						   'currency'           	=> 	$login_user->currency_id,
						   'company_id'         	=>  $login_user->company_id, 
						   'total_dr'       	    =>  $total_invoic_amount, 
						   'total_cr'           	=>  $total_invoic_amount,
						   'created_at'         	=> 	$current,
						   'entered_by'         	=> 	$user_id,
						   'approved_by'     	    =>  $user_id, 
						   'approved_date'			=>  $j_e_date,
						   'status'		            =>	'approved', 
						   'transaction_code'       =>  $last_code1,
						   'transaction_id'	        =>	$header_id,
						   'transaction_source' 	=>	'Route Collection', 
						   );
						 
						   $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
						   
						   if($request->collection_type==1)
						   {
							   $gl_bank_cash=$request->gl_bank;
							   
						   }else{
							   $gl_bank_cash=$request->gl_banks;
				   
						   }
						  
						   //updated in credit tbl 
						   DB::table('tbl_route_collection_header')
						   ->where('id',$header_id)  
						   ->update(['jv_id'          => $header, 
						   'journal_entry_code'       => $last_codess,
						   'journal_entry_date'       => $j_e_date]); 
	   
						   $data7=array(
						   'header_id'    		=>  $header, 
						   'gl_id'		 		=>  $gl_master->id,
						   'credit' 		    =>  $total_invoic_amount,
						   'created_at'     	=>  $current, 
						   'cost_center_id' 	=> 	null,
						   'is_approve'  	    => 	'1',
						   'post_reference' 	=> 	$last_code1 .'/'. $j_e_date .'/'. 'Route Collection',
						   ); 
						  
						   DB::table('tbl_journal_entry_details')->insert($data7);
	   
						   $total_debit += $total_invoic_amount;
						  
						   foreach($final_salesman['saelsmanid'] as $saleman_id){
							 
							 $gl_salesman = DB::table('tbl_gl_master')
								->leftJoin('tbl_salesman','tbl_gl_master.gl_code','=', 'tbl_salesman.gl_code')
								->select('tbl_gl_master.id','tbl_gl_master.salesman_gl') 
								->where('salesman_gl', '=', $saleman_id)
								->first(); 
						       
							$data8=array(
								'header_id'    		=>  $header, 
								'gl_id'		 		=>  $gl_salesman->id,
								'debit'         	=>  $final_salesman['amounts'][$saleman_id] ,  
								'cost_center_id' 	=>  null,
								'is_approve'  	    => 	'1',
								'post_reference' 	=>  $last_code1 .'/'. $j_e_date .'/'. 'Route Collection',
								'created_at'     	=>  $current, 

							); 
		                  
							DB::table('tbl_journal_entry_details')->insert($data8);
		
							$total_credit += $final_salesman['amounts'][$saleman_id];
						      
						  }
						     if($total_debit != $total_credit){
	   
							   DB::rollback();
							   return redirect(route('credit_collection_list'))->with('alertMessage','Collection not save because Debit and Credit value is not same!');
	   
						   }else{
	   
							   DB::commit();
							 
							   return ajax_response(true, [],'', $last_code1.' '.'Collection save successfully', $this->success);
						   }
	   
	   
					   }else{
						   DB::rollback();
						   return redirect(route('credit_collection_list'))->with('alertMessage',"Oops!!!, Paid amount less than 0!");
						   
					   }
		   
				   }else{
					   DB::rollback();
					   return redirect(route('credit_collection_list'))->with('alertMessage',"Oops!!!, Customer doesn't have GL.");
	                 }
	   
			   }
			   else{
				   DB::rollback();
				   return redirect(route('credit_collection_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again. Finance");
				  }
				}
				else
				{
					DB::rollback();
					return redirect(route('credit_collection_list'))->with('alertMessage',"The current date is NOT within the financial year");
				}
			   }
			   catch (\Exception $exception) {
				    
				   DB::rollback();  
				   return redirect(route('credit_collection_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
				    
			   }catch (\Throwable $exception) {
				   DB::rollback(); 
				   return redirect(route('credit_collection_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
				    
			   }  
		   }
	    /* 
				  
		   return redirect(route('credit_collection_list'))->with('successMessage','Collection Save Successfully');
	 }  */
	 public function get_salesman($id1)
	{ 
	  $get_data=SalesmanModel::all()->sortByDesc('id')->where('route_id', '=', $id1)->where('status', '=', 'active');		
	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($get_data as $salesman)
		{
			?>
			<option value="<?php echo $salesman->id ?>"  ><?php echo $salesman->salesman_code." - ".$salesman->salesman_name ?></option>					
			<?php		
		}
    }
	
	 public function get_trading($route)
	{ 
		$trading_center=TradingCenterModel::get()->where('status', '=', 'active')->sortByDesc('id')->where('route_id', '=', $route)->all();
		 
		?>
		<option  value=""> </option>
		<?php
		
		foreach($trading_center as $trading_center_name)
	      {
			?>
			<option value="<?php echo $trading_center_name->id ?>"><?php echo $trading_center_name->trading_center_code." - ".$trading_center_name->trading_name ?></option>	
			<?php		
		  }
		
	}
	
	public function get_customer($trading)
	{ 
		$customer_type=CustomerModel::get()->where('status', '=', 'active')->sortByDesc('id')->where('trading_center_id','=',$trading)->all();
		 
		?>
		<option  value=""> </option>
		<?php
		
		foreach($customer_type as $customer_name)
	      {
			?>
			<option value="<?php echo $customer_name->id ?>"> <?php echo $customer_name->customer_code." - ".$customer_name->customer_name ?></option>	
			<?php		
		  } 
	}
	 
	  public function route_collection_export($id)
	    {
		  
		  return Excel::download(new RouteCollectionExport($id), 'route_collection.xlsx');
	   }
	  
	   public function route_collection_pdf($id)
	    {
		  
		  $result = DB::table('tbl_route_collection_header')->select
		   (
		   'tbl_route_collection_header.*','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_logo','tbl_company.company_tin_no','tbl_route.route_code','tbl_route.route_name','tbl_customer.address','tbl_customer.tin_no','tbl_customer.contact_no','tbl_customer.email','tbl_customer.customer_code','tbl_customer.customer_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_trading_center.trading_name','tbl_trading_center.trading_center_code','tbl_route_collection_header.created_at','tbl_user.first_name',
            )
			->leftJoin('tbl_company', 'tbl_route_collection_header.company_id', '=', 'tbl_company.id')
		    ->leftJoin('tbl_route', 'tbl_route.id', '=', 'tbl_route_collection_header.route_id')
		    ->leftJoin('tbl_trading_center', 'tbl_trading_center.id', '=', 'tbl_route_collection_header.trading_center_id')
		    ->leftJoin('tbl_customer', 'tbl_customer.id', '=', 'tbl_route_collection_header.customer_id')
		    ->leftJoin('tbl_warehouse', 'tbl_warehouse.id', '=', 'tbl_route_collection_header.warehouse_id')
		    ->leftJoin('tbl_route_collection_details', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id')
			->leftJoin('tbl_user', 'tbl_route_collection_header.created_user', '=', 'tbl_user.id')
			
	
		    ->where('tbl_route_collection_header.id', '=',$id)->get()->first();
			
		 
		 $get_data=DB::table('tbl_route_collection_details')
		   ->select('tbl_route_collection_details.*')
		   ->where('tbl_route_collection_details.header_id', '=',$id)->get()->all();
		   
		   $pdf=PDF::loadView('export.pdf.route_collection_pdf', compact('result','get_data'));
		  return  $pdf->download('route_collection.pdf');
	    }
 }
