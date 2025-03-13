<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesmanModel;
use App\Models\SalesmanTypeModel;
use App\Models\ManageCodeModel;		
use App\Models\UserModel;		
use App\Models\RouteModel;
use App\Models\EmployeesModel;
use App\Models\GLMasterModel;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;	
use App\Models\CustomerModel;	
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SalesmanController extends Controller
 {
   public function list()
	{ 
			 	$get_data = DB::table('tbl_salesman')
				->leftJoin('tbl_salesman_type', 'tbl_salesman.salesman_type_id', '=', 'tbl_salesman_type.id')
				->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
				->leftJoin('tbl_warehouse', 'tbl_salesman.warehouse_id', '=', 'tbl_warehouse.id')
				->select('tbl_salesman.*', 'tbl_route.route_code','tbl_route.route_name','tbl_salesman_type.salesman_type_name','tbl_salesman_type.salesman_type_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
				 ->orderBy('id', 'DESC')
				->get()->all();
		  
		return view('Master_Configuration.salesman_list',compact('get_data'));
	}	
	
	public function salesman_list_ajax(Request $request)
    {
		 $role = login_role_info();
		  $current_date=date("Y-m-d");
		 if ($request->ajax()) {
		  
				$query = DB::table('tbl_salesman')
					  ->leftJoin('tbl_salesman_type', 'tbl_salesman.salesman_type_id', '=', 'tbl_salesman_type.id')
					  ->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
					  ->leftJoin('tbl_warehouse', 'tbl_salesman.warehouse_id', '=', 'tbl_warehouse.id')
					  ->select('tbl_salesman.*', 'tbl_route.route_code','tbl_route.route_name','tbl_salesman_type.salesman_type_name','tbl_salesman_type.salesman_type_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name');
					  if($role->is_route_access==1){
					     $query->whereIn('tbl_salesman.route_id',explode(",",$role->route_id));
					  }
					$get_filtered_datas =  $query->orderBy('id', 'DESC')->get();
			  
			     $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){

					$del_route=null;
					if($get_filters->salesman_type_id==25 || $get_filters->salesman_type_id==2){
						$get_filters->delivery_route;
						$droute = RouteModel::select('route_code','route_name')->WhereIn('id',explode(",",$get_filters->delivery_route))->get();
			  
						foreach($droute as $route){
							if($del_route==''){
								$del_route=$route->route_name;
							}else{
								$del_route=$del_route.' , '.$route->route_name;
							}	
						}
				  
					}else{
						$del_route=$get_filters->route_name;
					}

                   $stock_requests[$key]['salesman_code']   = $get_filters->salesman_code;
                   $stock_requests[$key]['salesman_type']   = ucfirst($get_filters->salesman_type_name);
                   $stock_requests[$key]['salesman_name']   = ucfirst($get_filters->salesman_name);
                   $stock_requests[$key]['contact_number']  = ucfirst($get_filters->contact_number);
                   $stock_requests[$key]['route']           = ucfirst($del_route);
                   $stock_requests[$key]['warehouse']       = ucfirst($get_filters->warehouse_name);
                   $stock_requests[$key]['status']          = ucfirst($get_filters->status);
                   $stock_requests[$key]['id']              = $get_filters->id;

                 }
			  
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown">
				   <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                    <i class="fas fa-ellipsis-v"></i>
				  </button>
				   <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
				   <a class="dropdown-item" href="salesman/'.$stock_requests['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
				   <a class="dropdown-item" href="salesman_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i></a>';
				 return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	       }
        }
 
	
	
   public function add()
	{ 
		$role=login_role_info();
		$result =SalesmanModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->salesman_code;					
		  }
		else
		  {
			$getcode = $result->salesman_code; 
			$last_code = ++$getcode;
		  }
			$salesman_type =SalesmanTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			if($role->is_route_access==1)
		      {
		    $route =RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id))->orderByDesc('id')->get();
				}
				else{
			$route =RouteModel::where('status', '=', 'active')->orderByDesc('id')->get();
		      }
			$employee =EmployeesModel::all()->sortByDesc('id')->where('status', '=', 'active');

			return view('Master_Configuration.salesman',compact('salesman_type','last_code','route','employee'));
	 }	
	public function edit($id)
	 {
		$role=login_role_info();
		$get_data=SalesmanModel::find($id);
		
		if (!is_object($get_data)) {
			return redirect(route('salesman_list'))->with('successMessage', "No Record Found");
			  } 

		$salesman_type =SalesmanTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		if($role->is_route_access==1)
		      {
		    $route =RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id))->orderByDesc('id')->get();
				}
				else{
			$route =RouteModel::where('status', '=', 'active')->orderByDesc('id')->get();
		      }
		$last_code = $get_data->salesman_code;

		$customer = CustomerModel::select('id','customer_code','customer_name')->where('route_id',$get_data->allocation_route)
		->where('customer_type',1)->where('status','active')->orderByDesc('id')->get();

		$employee =EmployeesModel::all()->sortByDesc('id')->where('status', '=', 'active');

		return view('Master_Configuration.salesman',compact('get_data','salesman_type','last_code','route','customer','employee'));
	 }

	public function save(Request $request)
	 { 
	
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
	   $data=new SalesmanModel;
	   $salesman_image=$request->file('salesman_picture');
		   
	   if($salesman_image)
		  {  
	      
		     $filenameWithExt = $request->file('salesman_picture')->getClientOriginalName();
			 // Get just filename
			 $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
		     // Get just ext
			 $extension = $request->file('salesman_picture')->getClientOriginalExtension();
			 //Filename to store
			 $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
		     // Upload Image
			 $path = $request->file('salesman_picture')->storeAs('public/salesman', $fileNameToStore);
		  }
			 elseif($request->updated_id !='' && $salesman_image == '')
				{
				   $old_path = SalesmanModel::find($request->updated_id);
				   $path= $old_path->salesman_picture;
			 
				}   
			 else 
				{
					$path = '';
				}		   
						
			 if($request->updated_id) 
			   {			
				   $tbl_company = DB::table('tbl_company')->first();
					$totalUserLimit = $tbl_company->mob_user;   

					$userCount = SalesmanModel::where('company_id', Session::get('company_id'))->where('status', $request->status)->count();
				  
					if ($userCount < $totalUserLimit) {  

					$data = SalesmanModel::find($request->updated_id);	
					$data->salesman_type_id=$request->salesman_type_id;
					$data->salesman_code=$request->salesman_code; 
					$data->salesman_name=$request->salesman_name;
					$data->salesman_password=$request->salesman_password;
					$data->contact_number=$request->contact_number;
					$data->block_from_date=$request->block_from_date;
					$data->block_to_date=$request->block_to_date;
					$data->security_code=$request->security_code; 
					$data->salesman_picture=$path;	
					$data->erp_employee_code=$request->erp_employee_code;

					if($request->salesman_type_id == 20)
					{

					$data->daily_inspection=$request->daily_inspection;
					$data->pm_service=$request->pm_services;
					$data->break_down=$request->break_down;
					$data->allocation_radio=$request->radio;
					$data->allocation_select=$request->option;
					$data->allocation_route=$request->allocation_routename;
					$data->allocation_customer=$request->allocation_customer;
					$data->allocation_employee_list=$request->allocation_employee;


					}
					else{

						if($request->salesman_type_id == 25 || $request->salesman_type_id == 2)
						{

							$data->delivery_route=implode(",",$request->routename);
							$data->route_id=$request->routename[0];
							
						}else{
							$data->route_id=$request->routename;
	
						}
				
					$data->warehouse_id=$request->warehouse_id;
					$data->customer_from=$request->customer_from;
					$data->customer_to=$request->customer_to;
					$data->invoice_from=$request->invoice_from;
				 	$data->invoice_to=$request->invoice_to;
					$data->order_from=$request->order_from;
					$data->order_to=$request->order_to;
					$data->delivery_from=$request->delivery_from;
					$data->delivery_to=$request->delivery_to;
					$data->collection_from=$request->collection_from;
					$data->collection_to=$request->collection_to;
					$data->return_order_from=$request->return_order_from;
					$data->return_order_to=$request->return_order_to;
					$data->exchange_from=$request->exchange_from;
					$data->exchange_to=$request->exchange_to;
					$data->load_from=$request->load_from;
					$data->load_to=$request->load_to;
					$data->unload_from=$request->unload_from;
					$data->expense_from=$request->expense_from;
					
					}


					$data->block_salesman=$request->block_salesman;			
					$data->company_id= Session::get('company_id');
					$data->updated_user= Session::get('user_id');
					$data->status=$request->status;
					$data->save();

					if ($request->salesman_type_id == 29) {
						
						 
						$salesmanId = $data->id;
						DB::table('tbl_user')
							->updateOrInsert(
								['salesman_id' => $salesmanId],    
								[
									//'user_code'     => $request->salesman_code,
									'user_name'     => $request->salesman_code,
									'contact_no'     => $request->contact_number,
					            	'user_type'     => 3,
					            	'first_name'     => $request->salesman_name,
									'user_role'     => 1,
									'company_id'    => Session::get('company_id'),
									'user_password'      => md5($request->salesman_password),
								]
							);
					}
					
					 

					return redirect(route('salesman_list'))->with('successMessage','Salesman Updated Successfully');
				} else {
				
					return redirect(route('salesman_list'))->with('successMessage', 'User creation denied: maximum user limit reached for this company');
				}
				} 
			  else 
				{ 
					    
					DB::beginTransaction();
		           try{ 
					$tbl_company = DB::table('tbl_company')->first();
					$totalUserLimit = $tbl_company->mob_user;

					$userCount = SalesmanModel::where('company_id', Session::get('company_id'))->where('status', $request->status)->count();
				    
					if ($userCount < $totalUserLimit) {  
					$data->salesman_type_id=$request->salesman_type_id;
					$data->salesman_code=$request->salesman_code;
					$data->security_code=$request->security_code; 
					$data->salesman_name=$request->salesman_name;
					$data->salesman_password=$request->salesman_password;
					$data->contact_number=$request->contact_number;
					$data->block_from_date=$request->block_from_date;
					$data->block_to_date=$request->block_to_date;
					$data->salesman_picture=$path;
					$data->erp_employee_code=$request->erp_employee_code;

					if($request->salesman_type_id == 20)
					{

					$data->daily_inspection=$request->daily_inspection;
					$data->pm_service=$request->pm_services;
					$data->break_down=$request->break_down;
					$data->allocation_radio=$request->radio;
					$data->allocation_select=$request->option;
					$data->allocation_route=$request->allocation_routename;
					$data->allocation_customer=$request->allocation_customer;
					$data->allocation_employee_list=$request->allocation_employee;

					}
					else{

						if($request->salesman_type_id == 25 || $request->salesman_type_id == 2)
						{

							$data->delivery_route=implode(",",$request->routename);
							$data->route_id=$request->routename[0];
							
						}else{
							$data->route_id=$request->routename;
	
						}
					
					$data->warehouse_id=$request->warehouse_id; 
					$data->customer_from=$request->customer_from;
					$data->customer_to=$request->customer_to;
					$data->invoice_from=$request->invoice_from;
					$data->invoice_to=$request->invoice_to;
					$data->order_from=$request->order_from;
					$data->order_to=$request->order_to;
					$data->delivery_from=$request->delivery_from;
					$data->delivery_to=$request->delivery_to;
					$data->collection_from=$request->collection_from;
					$data->collection_to=$request->collection_to;
					$data->return_order_from=$request->return_order_from;
					$data->return_order_to=$request->return_order_to;
					$data->exchange_from=$request->exchange_from;
					$data->exchange_to=$request->exchange_to;
					
					$data->load_from=$request->load_from;
					$data->load_to=$request->load_to;
					$data->unload_from=$request->unload_from;
					$data->expense_from=$request->expense_from;

					}

					
					$data->block_salesman=$request->block_salesman;
					$data->created_user= Session::get('user_id');
					$data->company_id= Session::get('company_id');
					$data->status=$request->status;
					$data->save();    

					if ($request->salesman_type_id == 29) {
	
						$role=login_role_info();
						$result = UserModel::select('id','user_code')
						->orderByDesc('id')
						->first();
						if($result=='')
						{
							$getcode = ManageCodeModel::where('id', 1)->first();
							$last_code = $getcode->user_code;
						}  
						else
						{
							$getcode = $result->user_code; 
							$last_code = ++$getcode;
						} 
						
						DB::table('tbl_user')->insert([
							'user_code'     => $last_code,
							'user_name'     => $request->salesman_code,
							'contact_no'     => $request->contact_number,
							'user_type'     => 3,
							'first_name'     => $request->salesman_name,
							'user_role'     => 1,
							'salesman_id'   => $data->id,
							'company_id'    => Session::get('company_id'),
							'user_password'      => md5($request->salesman_password),
						]);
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
				$gldata->gl_name=$data->salesman_name;
				$gldata->account_group=1;
				$gldata->account_sub_group=4;
				$gldata->account_division=1; 
				$gldata->gl_type=2;
				$gldata->general_ledger=0; 
				$gldata->budget_check=0; 
				
				$gldata->created_user= Session::get('user_id');
				$gldata->company_id=$login_user->company_id; 
				$customer = new SalesmanModel; 
				$customer = SalesmanModel::where("id",$data->id)->update(['gl_code'=> $last_code]);
				$gldata->salesman_gl=$data->id;
				$gldata->save();




				DB::commit();
				return redirect(route('salesman_list'))->with('successMessage',' Salesman Added Successfully');
			} else {
				
				return redirect(route('salesman_list'))->with('successMessage', 'User creation denied: maximum user limit reached for this company');
			}
			 }

			catch (\Exception $exception)
			 {
			
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
			

					return redirect(route('salesman_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
			

					return redirect(route('salesman_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
	
					
				 DB::rollback();
				 return redirect(route('salesman_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

					 
		 }	
    	
	  }
	 
	public function view($id)
    {       
		//$get_data=SalesmanModel::find($id);
		$get_data = DB::table('tbl_salesman')
		->leftJoin('tbl_salesman_type', 'tbl_salesman.salesman_type_id', '=', 'tbl_salesman_type.id')
		->leftJoin('tbl_warehouse', 'tbl_salesman.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
		->select('tbl_salesman.*', 'tbl_salesman_type.salesman_type_name','tbl_salesman_type.salesman_type_code','tbl_route.route_code','tbl_route.route_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
		->where('tbl_salesman.id', '=',$id)
		->first();
        if (!is_object($get_data)) {
			return redirect(route('salesman_list'))->with('successMessage', "No Record Found");
			  } 
		$allocation_route = RouteModel::select('route_code','route_name')->where('id',$get_data->allocation_route)->first();

		$allocation_customer = CustomerModel::select('id','customer_code','customer_name')->where('id',$get_data->allocation_customer)->first();

		$employee =EmployeesModel::select('id','emp_name')->where('id',$get_data->allocation_employee_list)->where('status', '=', 'active')->first();
		$del_route=null;
		if($get_data->salesman_type_id==25 || $get_data->salesman_type_id==2){
			$get_data->delivery_route;
			$droute = RouteModel::select('route_code','route_name')->WhereIn('id',explode(",",$get_data->delivery_route))->get();

			foreach($droute as $route){
				if($del_route==''){
					$del_route=$route->route_name;
				}else{
					$del_route=$del_route.' , '.$route->route_name;
				}
				
			}
	

		}

	     
		return view('Master_Configuration.salesman_view',compact('get_data','employee','allocation_route','allocation_customer','del_route'));
	}
		
	 public function get_warehouse($id)
	  {
		 $get_data=DB::table('tbl_route')
		    ->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
			->select('tbl_route.warehouse_id','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')
			->where('tbl_warehouse.status', '=', 'active')
			 //->where('tbl_warehouse.warehouse_type', '=', '1')
			->where('tbl_route.id',$id)
			->orderBy('tbl_warehouse.id','desc')
			->get(); 
			 
			//echo ($get_data != null ? $get_data->warehouse_id.'-'.$get_data->warehouse_code.'-'.$get_data->warehouse_name : '');
			echo json_encode($get_data[0]);  
			die;
	  }


	  	public function get_customer($id)
	  	{

		  	$get_data=DB::table('tbl_route')
			->leftJoin('tbl_customer','tbl_route.id', '=', 'tbl_customer.route_id')
			->select('tbl_customer.id','tbl_customer.customer_code','tbl_customer.customer_name')
			->where('tbl_route.id',$id)
			->where('tbl_customer.customer_type',1)
			->where('tbl_customer.status','=','active')
			->orderBy('id','desc')
			->get();
  
		   
		  ?>
		  <option  value="">     </option>
		  <?php
		  foreach($get_data as $customer_detail)
			{
			   
			  ?>
			  <option value="<?php echo $customer_detail->id ?>" > <?php echo $customer_detail->customer_code." - ".$customer_detail->customer_name ?></option>	
			  <?php		
			}
		

		  
	   	}


 }
