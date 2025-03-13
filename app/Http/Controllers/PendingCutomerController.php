<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\LoginDetailsModels;
use App\Models\PendingCustomer;
use App\Models\CustomerModel;
use App\Models\CountryTypeModel;
use App\Models\GLMasterModel;
use App\Models\CityTypeModel;
use App\Models\PaymentTermModel;
use App\Models\RouteModel;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Session;

class PendingCutomerController extends Controller
{
    public function list(Request $request)
     {
	   $current_date=date("Y-m-d");
	
       $where="";		 
	   
	   if(count($request->all()) < 1)
	     {
		   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
	     }
	   
	   if($request->fromdate!='')
	     {
		    $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
	     }
		 
		 if($request->approval_status!='')
		  {
		    $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
			 
	     }
		 
		  
		    if($request->approval_status ==  1 ) {
			 $status_q = " and riheader.approval_status = 'pending'";
				//dd($status_q);
		   }else if($request->approval_status ==  2 ) {
				$status_q = " and riheader.approval_status = 'Approved'";
		   }else if($request->approval_status ==  3 ) {
				$status_q = " and riheader.approval_status = 'Rejected'";
		   }else{
				 $status_q = " ";
				}
		  
		 $get_data = DB::select("SELECT 
			riheader.id,riheader.customer_code,riheader.customer_name,
			customer_type.customer_type_code,customer_type.customer_type_name,
			route.route_code,route.route_name,
			city.city_name,city.city_code,riheader.approval_status
			FROM tbl_pending_customer as riheader
			 
			LEFT JOIN tbl_route as route on riheader.route_id=route.id
			LEFT JOIN tbl_region as region on riheader.region=region.id
			LEFT JOIN tbl_sub_region as sub_region  on riheader.sub_region =sub_region.id
			LEFT JOIN tbl_customer_type as customer_type on riheader.customer_type=customer_type.id
			LEFT JOIN tbl_city as city on riheader.city=city.id
						
			WHERE riheader.id IS NOT NULL".$where." ".$status_q."ORDER BY ID DESC");
	  
	  return view('Route_Transaction.pending_customer_list',compact('get_data'));  
	 } 
	 
	 
	 
	    public function pending_customer_list_ajax(Request $request)
        {
		 $current_date=date("Y-m-d");
		if ($request->ajax()) {
		 $get_data = DB::table('tbl_pending_customer as riheader')
		     ->leftJoin('tbl_route', 'riheader.route_id', '=', 'tbl_route.id')
			  ->leftJoin('tbl_customer_type', 'riheader.customer_type', '=', 'tbl_customer_type.id')
			  ->leftJoin('tbl_city', 'riheader.city', '=', 'tbl_city.id')
			  ->leftJoin('tbl_trading_center', 'riheader.trading_center_id', '=', 'tbl_trading_center.id')
			  ->leftJoin('tbl_trip_code', 'riheader.trip_id', '=', 'tbl_trip_code.id')
			
			 ->select('riheader.created_at','riheader.*', 
			  'tbl_route.route_name','tbl_route.route_code','tbl_trading_center.trading_name as city_name',
			  'tbl_customer_type.customer_type_name','tbl_trip_code.trip_code') 
			   
			   ->orderBy('id', 'DESC');
			    
              if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdate') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
		    	}
               if($request->get('approval_status') != ''){
                   $get_data->where('riheader.approval_status' ,$request->get('approval_status'));
               } 
                
			   $get_filtered_datas=$get_data->get()->all();
			 // dd($get_data);
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){ 
                 $stock_requests[$key]['customer_name']=ucfirst($get_filters->customer_name);
                 $stock_requests[$key]['date']=date("d M Y h:i A",strtotime($get_filters->created_at));
			     $stock_requests[$key]['trip_code']=($get_filters->trip_code);
			     $stock_requests[$key]['customer_type_name']=ucfirst($get_filters->customer_type_name);
                 $stock_requests[$key]['route_name']=ucfirst($get_filters->route_name);
                 $stock_requests[$key]['city_name']=ucfirst($get_filters->city_name);
                 $stock_requests[$key]['approval_status']=$get_filters->approval_status;
                 $stock_requests[$key]['id']    =$get_filters->id; 
                 }
				    
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="pending_customer_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>'

; 
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   } 
    } 
	 
	
	 public function get_reject_load(Request $request)
	{
		 
		$current = Carbon::now();
    	  $currents = Carbon::now()->format('Y-m-d H:i:s'); 
		  $user_id=Session::get('user_id');
		  $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();

		  $get_data = DB::table('tbl_pending_customer')
	        ->select('tbl_pending_customer.*')
	        ->where('tbl_pending_customer.id', '=', $request->load_id)->get()->first();
			 
        if($get_data->company_id==''){
			 
			DB::table('tbl_pending_customer')
			->where('id', $request->load_id)
		    ->update([
					'approval_status' => 'Rejected',
					'cancel_by'     => $user_id,
					'cancel_date'   => $current,
					'reject_reson'  => $request->region_name,
					'company_id'      =>  $login_user->company_id
				]);  
	    }else{
			DB::table('tbl_pending_customer')
				->where('id', $request->load_id)
			->update([
						'approval_status' => 'Rejected',
						'cancel_by'     => $user_id,
						'cancel_date'   => $current,
						'reject_reson'  => $request->region_name
					]);  

			}
		return redirect(route('pending_customer_list'))->with('successMessage','Status Rejected Successfully');
		
    }
	 
	  public function get_approval($id)
	{	

		
		DB::beginTransaction();
		try{
		$revenue_gl=204;	
		$current = Carbon::now();
		$currents = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');  
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
	   $get_data = DB::table('tbl_pending_customer')
	   ->select('tbl_pending_customer.*')
	    ->where('tbl_pending_customer.id', '=', $id)
		 
		  ->update(['approval_status' => 'Approved',
					'approved_date'  => $current,
					'approved_by'    => $user_id ]);
					 
		  $get_data = DB::table('tbl_pending_customer')
	        ->select('tbl_pending_customer.*')
	        ->where('tbl_pending_customer.id', '=', $id)->get()->first();

			$journey_plan=DB::table('tbl_route_visit_plan_header')
			->where('tbl_route_visit_plan_header.route_id','=',$get_data->route_id)
			 ->first();
			$day =Carbon::parse($get_data->created_at)->format('l');

		$result = DB::table('tbl_customer')
			->select('tbl_customer.*')->get()->sortByDesc('id')->first();
		  
		 if($result=='')
		   {
			   $getcode = ManageCodeModel::where('id', 1)->first();
			   $last_code = $getcode->customer_code;
		   }
		 else
		   {
				$getcode = $result->customer_code; 
				$last_code = ++$getcode;
		   }
		  
		/*    DB::rollback();
		   dd($last_code); */
           
		 if($get_data->company_id==''){
			 $data3=array   
		    	(
			  'company_id'                      =>  $login_user->company_id,
			  'customer_type'                   =>  $get_data->customer_type,
			  'customer_category'               =>  $get_data->customer_category,
			  'customer_code'                   =>  $last_code,
			  'customer_name'                   =>  $get_data->customer_name,
			  'tin_no'                          =>  $get_data->tin_no,
			  'address'                         =>  $get_data->address,
			  'language_for_mobile'             =>  $get_data->language,
			  'city_id'                         =>  $get_data->city,
			  'country_id'                      =>  $get_data->country,
			  'owner_name'                      =>  $get_data->owner_name,
			   'email'                          =>  $get_data->email,
			  'contact_no'                      =>  $get_data->contact_no, 
			  'payment_term'                    =>  $get_data->payment_term,
			  'credit_limit'                    =>  $get_data->credit_limit,
			  'credit_days'                     =>  $get_data->credit_days,
			  'region'                          =>  $get_data->region,
			  'sub_region'                      =>  $get_data->sub_region,
			  'warehouse_for_mobile'            =>  $get_data->warehouse,
			  'route_id'                        =>  $get_data->route_id,
			  'distributor_id_for_mobile'       =>  $get_data->distributor_id,
			  'salesman_id_for_mobile'          =>  $get_data->salesman_id,
			  'created_by_salesman'             =>  "1",
			  'trading_center_id'               =>  $get_data->trading_center_id,
			  'bank_account_name1'              =>  $get_data->bank_account_name1,
			  'bank_account_number1'            =>  $get_data->bank_account_number1,
			  'bank_branch1'                    =>  $get_data->bank_branch1,
			  'bank_account_name2'              =>  $get_data->bank_account_name2,
			  'bank_account_number2'            =>  $get_data->bank_account_number2,
			  'bank_branch2'                    =>  $get_data->bank_branch2,
			  'latitude'                        =>  $get_data->latitude,
			  'longitude'                       =>  $get_data->longitude,
			  'thresold_frequency'              =>  $get_data->thresold_frequency,
			  'erp_customer'                    =>  $get_data->erp_customer,
			  'credit_balance'                  =>  $get_data->credit_balance,
			  'efris_category'                  =>  $get_data->efris_category,
			  'revenu_gl'                       =>  $revenue_gl,
              'status'                          =>  "active",
			  'approved_date'                   => $current,
			  'approved_by'                     => $user_id 
			);  
 
			$header_id = DB::table('tbl_customer')->insertGetId($data3);
		   }else{
		 $data3=array   
				   (
					 'company_id'                  =>  $get_data->company_id,
					 'customer_type'               =>  $get_data->customer_type,
					 'customer_category'           =>  $get_data->customer_category,
					 'customer_code'               =>  $last_code,
					 'customer_name'               =>  $get_data->customer_name,
					 'tin_no'                      =>  $get_data->tin_no,
					 'address'                     =>  $get_data->address,
					 'language_for_mobile'         =>  $get_data->language,
					 'city_id'                     =>  $get_data->city,
					 'country_id'                  =>  $get_data->country,
					 'owner_name'                  =>  $get_data->owner_name,
					  'email'                      =>  $get_data->email,
					 'contact_no'                  =>  $get_data->contact_no, 
					 'payment_term'                =>  $get_data->payment_term,
					 'credit_limit'                =>  $get_data->credit_limit,
					 'credit_days'                 =>  $get_data->credit_days,
					 'region'                      =>  $get_data->region,
					 'sub_region'                  =>  $get_data->sub_region,
					 'warehouse_for_mobile'        =>  $get_data->warehouse,
					 'route_id'                    =>  $get_data->route_id,
					 'distributor_id_for_mobile'   =>  $get_data->distributor_id,
					 'salesman_id_for_mobile'      =>  $get_data->salesman_id,
					 'created_by_salesman'         =>  "1",
					 'trading_center_id'           =>  $get_data->trading_center_id,
					 'bank_account_name1'          =>  $get_data->bank_account_name1,
					 'bank_account_number1'        =>  $get_data->bank_account_number1,
					 'bank_branch1'                =>  $get_data->bank_branch1,
					 'bank_account_name2'          =>  $get_data->bank_account_name2,
					 'bank_account_number2'        =>  $get_data->bank_account_number2,
					 'bank_branch2'                =>  $get_data->bank_branch2,
					 'latitude'                    =>  $get_data->latitude,
					 'longitude'                   =>  $get_data->longitude,
					 'thresold_frequency'          =>  $get_data->thresold_frequency,
					 'erp_customer'                =>  $get_data->erp_customer,
					 'credit_balance'              =>  $get_data->credit_balance,
					 'efris_category'              =>  $get_data->efris_category,
					 'revenu_gl'                   =>  $revenue_gl,
					 'status'                      =>  "active",
					 'approved_date'               => $current,
			         'approved_by'                 => $user_id 
			       );   
				 $header_id =  DB::table('tbl_customer')->insertGetId($data3);
				}


				$result = GLMasterModel::where('account_group', 1)->get()->sortByDesc('id')->first();  
				if($result=='') 
				{
					$getcode = DB::table('tbl_account_group as group')
					->select('group.group_code')->where('group.id','=',1)->get();  
					$last_code = $getcode[0]->group_code; 
					}
			else
				{
					$getcode = $result->gl_code;  
					$last_code = ++$getcode;    
					
				}  
				
	
			$gldata=new GLMasterModel; 
			$gldata->gl_code=$last_code;
			$gldata->gl_name=$get_data->customer_name;
			$gldata->account_group=1;
			$gldata->account_sub_group=26;
			$gldata->gl_type=2;
			$gldata->general_ledger=0; 
			$gldata->budget_check=0; 
			
			$gldata->created_user= Session::get('user_id');
			$gldata->company_id= isset($get_data->company_id)? $get_data->company_id : $login_user->company_id; 
				$customer = new CustomerModel; 
				$customer = CustomerModel::where("id",$header_id)->update(['gl_code'=> $last_code]);
				$gldata->customer_gl=$header_id;
			 

			$gldata->save();

			$get_data = DB::table('tbl_pending_customer')
	        ->select('tbl_pending_customer.*')
	        ->where('tbl_pending_customer.id', '=', $id)->get()->first();
			$day =Carbon::parse($get_data->created_at)->format('l');
			$journey_plan=DB::table('tbl_route_visit_plan_header')
			->where('tbl_route_visit_plan_header.route_id','=',$get_data->route_id)
			 ->first();
			 
			 if($journey_plan){
				$insert_data=array(); 
				$insert_data['customer_id'] = $header_id;
				$insert_data['header_id'] = $journey_plan->id;
               
				if($day=='Monday'){
				  $insert_data['mon'] =1; 
				}
				else if($day=='Tuesday'){
					$insert_data['tue'] =1;
				}
				else if($day=='Wednesday'){
					$insert_data['wed'] =1;
				}
				else if($day=='Thursday'){
					$insert_data['thu'] =1;
				}
				else if($day=='Friday'){
					$insert_data['fri'] =1;
				}
				else if($day=='Saturday'){
					$insert_data['sat'] =1;
				}else{
					$insert_data['sun'] =1;

				}
			   
			 
				DB::table('tbl_route_visit_plan_details')->insert($insert_data);
			 }
	 

		 

		 	
				
					 				  
		 DB::commit();
		 return redirect(route('pending_customer_list'))->with('successMessage','Status Approved Successfully');	
		  
		}catch (\Exception $exception) {
			DB::rollback(); 
			/* dd($exception); */
			return redirect(route('pending_customer_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);

		}catch (\Throwable $exception) {
			DB::rollback();
		/* 	dd($exception); */
			return redirect(route('pending_customer_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again."); 
		}
 }		

	 public function edit($id)
	 {
		
		$get_data = DB::table('tbl_pending_customer')
			->leftJoin('tbl_country', 'tbl_pending_customer.country', '=', 'tbl_country.id')
			->leftJoin('tbl_region', 'tbl_pending_customer.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_pending_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_warehouse', 'tbl_pending_customer.warehouse', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_city', 'tbl_pending_customer.city', '=', 'tbl_city.id')
			
			->leftJoin('tbl_payment_term', 'tbl_pending_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_customer_category', 'tbl_pending_customer.customer_category', '=', 'tbl_customer_category.id')
			->leftJoin('tbl_customer_type', 'tbl_pending_customer.customer_type', '=', 'tbl_customer_type.id')
			
			->leftJoin('tbl_route', 'tbl_pending_customer.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_trading_center', 'tbl_pending_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_user', 'tbl_pending_customer.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_user as u', 'tbl_pending_customer.cancel_by', '=', 'u.id')
			->leftJoin('tbl_user as us', 'tbl_pending_customer.approved_by', '=', 'us.id')
			->select('tbl_pending_customer.*', 'tbl_country.country_code','tbl_country.country_name',
			'tbl_region.region_code','tbl_region.region_name','tbl_sub_region.sub_region_code',
			'tbl_sub_region.sub_region_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name',
			'tbl_payment_term.payment_code','tbl_payment_term.payment_term as payment_name',
			'tbl_customer_category.customer_category_code',
			'tbl_customer_category.customer_category_name','tbl_customer_type.customer_type_name'
			,'tbl_customer_type.customer_type_code','tbl_city.city_name','tbl_city.city_code',
			'tbl_route.route_name','tbl_route.route_code','tbl_trading_center.trading_name',
			'tbl_trading_center.trading_center_code','tbl_user.first_name','u.first_name as uname','us.first_name as usname')
			->where('tbl_pending_customer.id', '=', $id)
			->first();
			$route =RouteModel::where('status', '=', 'active')->orderByDesc('id')->get();
			$city_id= CityTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		    $country_id =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		    $payment_id =PaymentTermModel::where('status', '=', 'active')->orderByDesc('id')->get();
			if (!is_object($get_data)) { 
				
				return redirect(route('pending_customer_list'))->with('alertMessage', "No Record Found");
				
				  }  
				 
	  return view('Route_Transaction.pending_customer_view',compact('get_data','route','country_id','city_id','payment_id'));
	 }

	 public function update_data(Request $request){
       
		  
		   $user_id=Session::get('user_id');  
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			DB::beginTransaction();
			try{
				 
		       $data=PendingCustomer::find($request->update_id);
			   $data->company_id              =$login_user->company_id;
			   $data->customer_code           =$request->customer_codes;
			   $data->customer_name           =$request->customer_names;
			   $data->customer_type           =$request->customer_types;
			   $data->customer_category       =$request->customer_categorys;
			   $data->tin_no                  =$request->tin_no;
			   $data->email                   =$request->email;
			   $data->contact_no              =$request->contact_no;
			   $data->credit_days             =$request->credit_days;
			   $data->erp_customer            =$request->erp_customer;
			   $data->route_id                =$request->route;
			   $data->region                  =$request->region;
			   $data->sub_region              =$request->sub_region;
			   $data->trading_center_id       =$request->trading_center_id;
			   $data->payment_term            =$request->payment_term;
			   $data->credit_limit            =$request->credit_limit;
			   $data->credit_balance          =$request->credit_balance;
			   $data->language                =$request->language;
			   $data->approval_status         ="pending";
			   $data->bank_account_name1      =$request->bank_account_name1;
			   $data->bank_account_number1    =$request->bank_account_number1;
			   $data->bank_branch1            =$request->bank_branch1;
			   $data->bank_account_name2      =$request->bank_account_name2;
			   $data->bank_account_number2    =$request->bank_account_number2;
			   $data->bank_branch2            =$request->bank_branch2;
			   $data->address                 =$request->address;
			   $data->country                 =$request->country_id_name;
			   $data->city                    =$request->citys;
			   $data->latitude                =$request->latitude;
			   $data->longitude               =$request->longitude;
			   $data->thresold_frequency      =$request->thresold_frequency;
			   $data->owner_name              =$request->owner_name;
			   $data->efris_category          =$request->efris_category;
			   
			   $data->save();
		  
			   
			 //end 
	
				 
					 
				//dd($request->efris_category);
		  
				  DB::commit();
				// return redirect(route('customer_list'))->with('successMessage','Customer Added Successfully');
				return ajax_response(true, [],'', "Pending Customer Updated Successfully", $this->success);
			  
		   // return redirect(route('pending_customer_list'))->with('successMessage','Pending Customer Update Successfully');

		}catch (\Exception $exception) {
			DB::rollback(); 
			 	return ajax_response(false, [],'', "something went wrong, please try again", $this->unauthorized);
		}catch (\Throwable $exception) {
			DB::rollback();			 
			return ajax_response(false, [],'', "something went wrong, please try again", $this->unauthorized);
		}
	 }

  public function view($id)
	 {   
     
		//$get_data=CustomerModel::find($id);
		$get_data = DB::table('tbl_pending_customer')
		->leftJoin('tbl_country', 'tbl_pending_customer.country', '=', 'tbl_country.id')
		->leftJoin('tbl_region', 'tbl_pending_customer.region', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_pending_customer.sub_region', '=', 'tbl_sub_region.id')
		->leftJoin('tbl_warehouse', 'tbl_pending_customer.warehouse', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_city', 'tbl_pending_customer.city', '=', 'tbl_city.id')
		
		->leftJoin('tbl_payment_term', 'tbl_pending_customer.payment_term', '=', 'tbl_payment_term.id')
		->leftJoin('tbl_customer_category', 'tbl_pending_customer.customer_category', '=', 'tbl_customer_category.id')
		->leftJoin('tbl_customer_type', 'tbl_pending_customer.customer_type', '=', 'tbl_customer_type.id')
		
		->leftJoin('tbl_route', 'tbl_pending_customer.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_trading_center', 'tbl_pending_customer.trading_center_id', '=', 'tbl_trading_center.id')
		->leftJoin('tbl_user', 'tbl_pending_customer.created_user', '=', 'tbl_user.id')
		->leftJoin('tbl_user as u', 'tbl_pending_customer.cancel_by', '=', 'u.id')
		->leftJoin('tbl_user as us', 'tbl_pending_customer.approved_by', '=', 'us.id')
	    ->select('tbl_pending_customer.*', 'tbl_country.country_code','tbl_country.country_name',
		'tbl_region.region_code','tbl_region.region_name','tbl_sub_region.sub_region_code',
		'tbl_sub_region.sub_region_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name',
		'tbl_payment_term.payment_code','tbl_payment_term.payment_term',
		'tbl_customer_category.customer_category_code',
		'tbl_customer_category.customer_category_name','tbl_customer_type.customer_type_name'
		,'tbl_customer_type.customer_type_code','tbl_city.city_name','tbl_city.city_code',
		'tbl_route.route_name','tbl_route.route_code','tbl_trading_center.trading_name',
		'tbl_trading_center.trading_center_code','tbl_user.first_name','u.first_name as uname','us.first_name as usname')
	    ->where('tbl_pending_customer.id', '=', $id)
		->first();
		      
	return view('Route_Transaction.pending_customer_view',compact('get_data'));
     }	 
	
   public function get_subregion_data($id)
	{
	  if($id!=0)
		{
		  $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->where('region', '=', $id)->where('status', '=', 'active');
		}
	  else 	
		{
		 $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}	
   
		?>
		<option  value="">     </option>
		<option  value="0">Select All</option>
		<?php
		foreach($sub_region as $sub_region_name)
		  {
			?>
			  <option value="<?php echo $sub_region_name->id ?>"  ><?php echo $sub_region_name->sub_region_code.' - '.$sub_region_name->sub_region_name  ?></option>	
		   <?php  	   	
		  }
	 }
			
	public function get_warehouse_data($id)
	 {
		if($id!=0)
		  {		
			 $warehouse =WarehouseModel::all()->sortByDesc('id')->where('sub_region', '=', $id)->where('status', '=', 'active')->where('warehouse_type', '=',1);
		  }
		else{
		     $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type', '=',1);
	        }
   
		?>
		<option  value="">     </option>
		<option  value="0">Select All</option>
		<?php
	    foreach($warehouse as $warehouse_name)
		  {
			?>
			  <option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name  ?></option>	
		   <?php  	   	
		  }
	 }

	 public function get_region_pending($id)
	 {
		
	   $get_data= DB::table('tbl_route')
	       ->leftJoin('tbl_region', 'tbl_route.region_id', '=', 'tbl_region.id')
		   ->select('tbl_region.id','tbl_region.region_code','tbl_region.region_name')
		   ->where('tbl_route.id', '=', $id)
		   ->get()->all();
		  
		  ?>
	 
		<?php
		foreach($get_data as $region)
		{
		  ?>
		  <option value="<?php echo $region->id ?>" <?php if($region->id == $id) { echo "selected"; } ?> ><?php echo $region->region_code." - ".$region->region_name ?></option>	
		  <?php		
		}
 
		//   return response()->json($get_data);
      }

	  public function get_subregion_pending($id)
	  {
		  
		$get_data= DB::table('tbl_route')
		    ->leftJoin('tbl_sub_region', 'tbl_route.sub_region_id', '=', 'tbl_sub_region.id')
		    ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
		   ->where('tbl_route.id', '=', $id)
		   ->get()->all();
	  
		   ?>
	  
		 <?php
		 foreach($get_data as $region)
		 {
		   ?>
		   <option value="<?php echo $region->id ?>" <?php if($region->id == $id) { echo "selected"; } ?> ><?php echo $region->sub_region_code." - ".$region->sub_region_name ?></option>	
		   <?php		
		 }
  
		 //   return response()->json($get_data);
	   }
	 
	
	public function get_trading_pending($id1, $trading_id)
	 {
	
		$get_data=TradingCenterModel::all()->sortByDesc('id')->where('route_id', '=', $id1)->where('status', '=', 'active');
		//dd($get_data);
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $trading)
		  {
			?>
			<option value="<?php echo $trading->id ?>" <?php if($trading->id == $trading_id) { 
			echo "selected"; } ?> ><?php echo $trading->trading_center_code." - ".$trading->trading_name; ?></option>	
			<?php		
		  }
			//dd($trading->trading_center_code);			
			//return response()->json($get_data);
	
	 }
		
	public function get_customer_category($id, $customer_category_id)
	 {		 
		$get_data=CustomerCategoryModel::all()->sortByDesc('id')->where('customer_type_id', '=', $id)->where('status', '=', 'active');
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $cityname)
	      {
			?>
			<option value="<?php echo $cityname->id ?>" <?php if($cityname->id == $customer_category_id) { echo "selected"; } ?> ><?php echo $cityname->customer_category_code." - ".$cityname->customer_category_name ?></option>	
			<?php		
		  }
	  }

 public function get_customer_subregion($customer_region,$customer_subregion)
	{
		//dd($customer_region , $customer_subregion);
		$region_ids = explode(",",$customer_region);  
		$subregions=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
		$sub = explode(",",$customer_subregion);  
		//dd($sub);
		?> 
		<?php
		foreach($subregions as $subregionname)
		  {
			?>
			   <option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id ==in_array($subregionname->id,$sub)) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
        	<?php		
		  } 
	}

	 
	 
}
