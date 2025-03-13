<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\RouteExpensesModel;
use App\Models\ManageCodeModel;
use App\Models\SalesmanModel;
use App\Models\ExpenseTypeModel;
use App\Models\LoginDetailsModels;
use App\Models\RouteModel;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon; 
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class RouteExpensesController extends Controller
 { 
  public function list(Request $request)
   { 
	  ini_set('memory_limit','-1');	
	  $role=login_role_info();
	   
	  $expense_date=date("Y-m-d");
      $where="";		
	 if(count($request->all()) < 1)
	   {
		   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$expense_date."' and '".$expense_date."'"; 
	   }
			  
	  if($request->fromdate!='')
	   {
		 $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
	   }
				 
	  if($request->warehouse!='')
	   {
		$where .= "AND warehouse.id = '".$request->warehouse."'";
	   }
				 
	  if($request->salesman!='')
	    {
		  $where .= "AND salesman.id = '".$request->salesman."'";
	    }

		if($role->is_route_access==1)
		{
		 
		     $warehouse=WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->whereIn('id',explode(",",$role->warehouse_id))->get();
		     $salesman =SalesmanModel::where('status', '=', 'active')->get();
 
		}
		else{
			 
		    $warehouse=WarehouseModel::OrderByDesc('id')->where('status', '=', 'active')->get();
		    $salesman =SalesmanModel::where('status', '=', 'active')->get();
		}
 			
			$get_data = DB::select("SELECT riheader.*, route.route_name,route.route_code,
			expense.expense_code,expense.expense_name,
			warehouse.warehouse_code,warehouse.warehouse_name,
			salesman.salesman_name,salesman.salesman_code,currency.currency_notation
			
			FROM tbl_route_expenses as riheader
			LEFT JOIN tbl_route as route on riheader.route_id=route.id
			LEFT JOIN tbl_expense_type as expense on riheader.expense_type=expense.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_salesman as salesman on riheader.salesman_name=salesman.id 
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.id IS NOT NULL ".$where."ORDER BY id DESC");
 
			return view('Route_Transaction.route_expenses_list',compact('get_data','warehouse','salesman'));

	}
	public function route_expenses_list_ajax(Request $request)
    { 
		ini_set('memory_limit','-1');	
		$role = login_role_info();	
	   if ($request->ajax()) { 
	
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
		 
		   if($request->warehouse_id!='')
			{
				$where .= "AND warehouse.id = '".$request->warehouse_id."'";
			}
			
			if($request->salesman!='')
			{
				$where .= "AND salesman.id = '".$request->salesman."'";
			}

			if($role->is_route_access==1)
			{
				
				$where .= "AND warehouse.id in(".$role->warehouse_id.")";
			}
			 
			$get_data = DB::select("SELECT riheader.*, route.route_name,route.route_code,
			expense.expense_code,expense.expense_name,
			warehouse.warehouse_code,warehouse.warehouse_name,
			salesman.salesman_name,salesman.salesman_code,currency.currency_notation
			FROM tbl_route_expenses as riheader
			LEFT JOIN tbl_route as route on riheader.route_id=route.id
			LEFT JOIN tbl_expense_type as expense on riheader.expense_type=expense.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_salesman as salesman on riheader.salesman_name=salesman.id 
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC");
			
	         $stock_requests=array();  
			 	foreach($get_data as $key=>$get_filters){


					if ($get_filters->latitude && $get_filters->longitude) {
						// $class = '<span data-lat="' . $get_filters->latitude . '" data-lng="' . $get_filters->longitude . '"><i class="fa fa-map-marker" style="font-size:48px;color:red"></i></span>';
						$class='<i class="fa fa-map-marker" style="font-size:48px;color:red"></i>';
						 
					} else {
						$class = "";
						 
					}
					
                  $stock_requests[$key]['expense_no']=$get_filters->expense_no;
                  $stock_requests[$key]['expense_date']= date("d-m-Y", strtotime($get_filters->expense_date));
                  $stock_requests[$key]['expense_name']=$get_filters->expense_name;
                  $stock_requests[$key]['warehouse_name']=$get_filters->warehouse_name;
                  $stock_requests[$key]['route_name']=$get_filters->route_name;
                  $stock_requests[$key]['salesman_name']=$get_filters->salesman_name;
                  $stock_requests[$key]['expense_amount']    =$get_filters->currency_notation .' '. number_format($get_filters->expense_amount,2);
                  $stock_requests[$key]['status']    =ucfirst($get_filters->status);
				  $stock_requests[$key]['latitude']             = $get_filters->latitude;
                  $stock_requests[$key]['longitude']            = $get_filters->longitude;
                  $stock_requests[$key]['id']    =$get_filters->id;
				  
                 }
				 
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				<i class="fas fa-ellipsis-v"></i></button>
				<ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				<a class="dropdown-item" href="route_expenses_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
				</i> </a>'; 
				if($stock_requests['status']=='Pending'){
				  $edit_button .='<a class="dropdown-item" href="route_expenses/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
				  </i> </a>';
				}  
				  
               return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	 
   public function add()
    {
		ini_set('memory_limit','-1');	

		$role=login_role_info();	
		 $result = DB::table('tbl_route_expenses')
		 ->select('tbl_route_expenses.*')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
	   
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->expense_no;
		  }
		else
		  {
			 $getcode = $result->expense_no; 
			 $last_code = ++$getcode;
		   }

		   if($role->is_route_access==1)
		{
			$salesman =SalesmanModel::whereIn('route_id',explode(",",$role->route_id))->OrderByDesc('id')->where('status', '=', 'active')->get();
		}
		else{
			$salesman =SalesmanModel::where('status', '=', 'active')->OrderByDesc('id')->get();
		}
 
		$expense_type =ExpenseTypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('expense_category', '=', 1);
		
		$user_id=Session::get('user_id');        		
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_user.first_name')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();	
		//dd($login_user);

		return view('Route_Transaction.route_expenses',compact('last_code','salesman','expense_type','login_user'));
		
	}
	
   public function edit($id)
    {
		ini_set('memory_limit','-1');	
		$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$expense_type =ExpenseTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		$get_data = DB::table('tbl_route_expenses')
		->leftJoin('tbl_route', 'tbl_route_expenses.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_salesman', 'tbl_route_expenses.salesman_name', '=', 'tbl_salesman.id')
		->leftJoin('tbl_expense_type', 'tbl_route_expenses.expense_type', '=', 'tbl_expense_type.id')
		
		->select('tbl_route_expenses.*', 'tbl_route.route_code','tbl_route.route_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_expense_type.expense_code','tbl_expense_type.expense_name','tbl_route_expenses.salesman_name')
		
		->where('tbl_route_expenses.id', '=', $id)
		
		->first();
		
		if (!is_object($get_data)) {
			return redirect(route('route_expenses_list'))->with('successMessage', "No Record Found");
			  } 
	    $last_code = $get_data->expense_no;
	
	    //dd($get_data);
		$user_id=Session::get('user_id');        		
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_user.first_name')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();	
		//dd($login_user);
	   return view('Route_Transaction.route_expenses',compact('get_data','salesman','expense_type','last_code','login_user'));
    }
	
   public function save(Request $request)
    {
		ini_set('memory_limit', '-1');
		$current = Carbon::now();
		
	  $data=new RouteExpensesModel;		
	  
	  $get_data = DB::select("SELECT s.salesman_name,s.route_id,route.warehouse_id 
	  
	  FROM tbl_salesman as s 

	  LEFT JOIN tbl_route as route on s.route_id=route.id
	  LEFT JOIN tbl_warehouse as warehouse on route.warehouse_id=warehouse.id 
	  where s.id='".$request->salesman_id."'");
	 // dd($get_data);
	  $user_id=Session::get('user_id');        
	
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();		 

	

	     if($request->updated_id) 
		   {
			     $user_id=Session::get('user_id');
				 
				 $data = RouteExpensesModel::find($request->updated_id);			
				 $data->expense_no           =$request->expense_no;
				 $data->salesman_name        =$request->salesman_id;
				 $data->created_by_salesman  =$request->created_by_salesman;
				 $data->expense_type         =$request->expense_type;
				 $data->expense_date         =$request->expense_date;
				 $data->expense_amount       =$request->expense_amt;
				// $data->approved_by        =$user_id;
				 $data->status               ='pending';
				// $data->approved_date      =$current;
				 $data->route_id             =$get_data[0]->route_id;
				 $data->warehouse_id         =$get_data[0]->warehouse_id;
				 $data->comment              =$request->comment;            
				$data->updated_user          =$user_id;
				$data->company_id            =$user_id;
				$data->entered_by            =$request->entered_by;
				$data->save();
				return redirect(route('route_expenses_list'))->with('successMessage','Route Updated Successfully');
        
			 } 
		   else
 			 {

				DB::beginTransaction();
		       try{

                 $user_id=Session::get('user_id');
				 $data->currency                =$login_user->currency_id;
				 $data->expense_no              =$request->expense_no;
				 $data->created_by_salesman     =$request->created_by_salesman;
		 		 $data->salesman_name           =$request->salesman_id;
				 $data->expense_type            =$request->expense_type;
				 $data->expense_date            =$request->expense_date;
				 $data->expense_amount          =$request->expense_amt;
				 $data->route_id                =$get_data[0]->route_id;
				 $data->warehouse_id            =$get_data[0]->warehouse_id;
			 	 $data->comment                 =$request->comment;
				// $data->approved_by           =$user_id;
				 $data->status                  ='pending';
				// $data->approved_date         =$current;
				 $data->entered_by              =$request->entered_by;
				 $data->company_id              =$user_id;
				 $data->created_user            =$user_id;
				//$data->status                 =$request->status;
				
				$data->save();
				
				DB::commit();
				return redirect(route('route_expenses_list'))->with('successMessage','Expenses Added Successfully');
           
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('company_counter_sales_list'))->with('alertMessage',"Please Reload The Page And Try Again",''); 
				 }
				else
				 {
					 
					return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.",'');
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
			 }

			 }   
	}
	
   public function get_salesman_name_filter($id)
	{ 
		$get_data = DB::table('tbl_route_expenses') 
		 ->leftJoin('tbl_salesman', 'tbl_route_expenses.salesman_name', '=', 'tbl_salesman.id')
		 ->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
		 
		 ->select('tbl_route_expenses.expense_no', 'tbl_salesman.salesman_code','tbl_salesman.salesman_name')
		
		 ->where('tbl_route_expenses.warehouse_id', '=', $id)
		
		 ->get()->all();
		 //dd($get_data);

		 ?>
		 <option  value="">     </option>
				<?php
			foreach($get_data as $salesmanname1)
			  {
				?>
				<option value="<?php echo $salesmanname1->salesman_name ?>"  ><?php echo $salesmanname1->salesman_code ?> - <?php echo $salesmanname1->salesman_name ?> </option>	
				<?php		
			  }
		
			//return response()->json($get_data);
		
    }
   public function get_salesman_filter($id,$url_salesman)
    {
		ini_set('memory_limit','-1');	
		 $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);
		  ?>
			<option  value="">     </option>
			<?php  
		 foreach($salesman as $salesmanname)   
		   { 
				?>
				<option <?php if($salesmanname->id==$url_salesman) { echo "selected";} ?> value="<?php echo $salesmanname->id ?>"  ><?php echo $salesmanname->salesman_code.' - '.$salesmanname->salesman_name ?></option>	
				<?php		
			}
		 
	 }
	 
      public function view($id)
	  {
		 $get_data=DB::table('tbl_route_expenses')
		 
		->leftJoin('tbl_route', 'tbl_route_expenses.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_salesman', 'tbl_route_expenses.salesman_name', '=', 'tbl_salesman.id')
		->leftJoin('tbl_expense_type', 'tbl_route_expenses.expense_type', '=', 'tbl_expense_type.id')
		->leftJoin('tbl_user', 'tbl_route_expenses.approved_by', '=',   'tbl_user.id') 
		->leftJoin('tbl_user as u', 'tbl_route_expenses.entered_by', '=', 'u.id')
		->leftJoin('tbl_user as us', 'tbl_route_expenses.cancel_by', '=', 'us.id')
		->select('tbl_route_expenses.*', 'tbl_route.route_code','tbl_route.route_name','tbl_warehouse.warehouse_code',
		'tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_expense_type.expense_code',
		'tbl_expense_type.expense_name','tbl_user.user_name','tbl_user.user_code', 'u.first_name as enterd_user', 'us.first_name as canceled_user')
		->where('tbl_route_expenses.id', '=',$id)
		->get()->first(); 
		
		if (!is_object($get_data)) {
			return redirect(route('route_expenses_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Route_Transaction.route_expenses_view',compact('get_data'));
		  
	 }

	 	public function approval($id)
	 		 {
				ini_set('memory_limit','-1');	
				//dd($id);
				$currents = Carbon::now()->format('Y-m-d H:i:s'); 
		       $current = Carbon::now();
		        $user_id=Session::get('user_id');
			   $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				'tbl_company.menu_id','tbl_user.company_id')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

	 DB::beginTransaction();
		try{ 
	    	   $get_data = DB::table('tbl_route_expenses')
		      ->where('tbl_route_expenses.id', '=', $id)
		      ->update([
				         'status'         => 'approved',
				         'approved_date'  => $currents,
				         'approved_by'    => $user_id 
				      ]); 

			$current_now=Carbon::now();
			$financial_year = financial_year();
			
			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
			
	       if($financial_dates){
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $login_user->menu_id);  
			
				//finance junral entry data store 
				if(in_array("22", $finace)){ 

					$route_exp_gl = DB::table('tbl_route_expenses')
					->leftJoin('tbl_expense_type','tbl_route_expenses.expense_type','=', 'tbl_expense_type.id')
					->select('tbl_route_expenses.id','tbl_route_expenses.expense_type','tbl_route_expenses.expense_amount',
					'tbl_expense_type.debit_gl','tbl_expense_type.credti_gl','tbl_route_expenses.expense_no','tbl_route_expenses.comment') 
					->where('tbl_route_expenses.id', '=', $id) 
					->first(); 
		 
					//gl master customer id get in data insert 
					if($route_exp_gl->debit_gl>0 &&  $route_exp_gl->credti_gl>0){ 

						$result = DB::table('tbl_journal_entry_header')
						->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
			
						if($result=='')
						{
							$getcode = ManageCodeModel::where('id', 1)->first();
							$last_codess = $getcode->journal_code;
						}
						else  
						{
							$getcode = $result->journal_code; 
							$last_codess = ++$getcode;
						}
								
						$j_e_date=date("Y-m-d");  
						$date=date_create($j_e_date);
			
						$total_debit 	= 0;
						$total_credit 	= 0;

					//finance tbl j entery insert    
						$data6=array(
						'journal_code'      	=>	$last_codess,
						'journal_date'      	=>  $j_e_date,
						'remark'				=>	$route_exp_gl->comment,
						'currency'          	=> 	$login_user->currency_id,
						'company_id'        	=>  $login_user->company_id, 
						'total_dr'       		=>  $route_exp_gl->expense_amount, 
						'total_cr'          	=>  $route_exp_gl->expense_amount,
						'created_at'        	=> 	$current,
						'entered_by'        	=> 	$user_id,
						'status'		    	=>	'pending',
						'transaction_code'   	=> 	$route_exp_gl->expense_no,
						'transaction_id'			=>	$route_exp_gl->id,
						'transaction_source' 	=>	'Route Expenses', 
						); 
			    
				     $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			  
					//updated in credit tbl 
					DB::table('tbl_route_expenses')
					->where('id',$route_exp_gl->id)  
					->update(['jv_id'          => $header, 
					'journal_entry_code'       => $last_codess,
					'journal_entry_date'       => $j_e_date]); 

					if($route_exp_gl->expense_amount>0){
					$data7=array(
					'header_id'    		=>  $header, 
					'gl_id'		 		=>  $route_exp_gl->debit_gl,
					'debit' 		 	=>  $route_exp_gl->expense_amount,
					'created_at'     	=>  $current, 
					'cost_center_id' 	=> 	null,
					'post_reference' 	=> 	$route_exp_gl->expense_no .'/'. $j_e_date .'/'. 'Route Expenses',
					);  
					DB::table('tbl_journal_entry_details')->insert($data7);
					$total_debit += $route_exp_gl->expense_amount; 
					}
					// $total_debit += $total_invoic_amount;
					if($route_exp_gl->expense_amount>0){ 
					$data8=array(
						'header_id'    	=>  $header, 
						'gl_id'		 	=>  $route_exp_gl->credti_gl,
						'credit'         	=>  $route_exp_gl->expense_amount , 
						'debit' 		 	=>  null,
						'created_at'     	=>  $current, 
						'cost_center_id' 	=> null,
						'post_reference' 	=> $route_exp_gl->expense_no .'/'. $j_e_date .'/'. 'Route Expenses',
					);  
					DB::table('tbl_journal_entry_details')->insert($data8);
					$total_credit += $route_exp_gl->expense_amount;
					}
				
			if((int)$total_debit != (int)$total_credit){
				DB::rollback();
				return redirect(route('route_expenses_list'))->with('alertMessage','Route Expenses not saved because Debit and Credit value is not same!');

			}else{
				DB::commit();
				return redirect(route('route_expenses_list'))->with('successMessage','Route Expenses Approved Successfully');

			}
		 
			}else{
				DB::rollback();
				return redirect(route('route_expenses_list'))->with('alertMessage','Route Expenses not save because Debit GL and Credit GL Id not issue!');

			}

			}else{
			DB::commit();
				return redirect(route('route_expenses_list'))->with('successMessage','Route Expenses Approved Successfully');

			}
			}
			else
			{
				DB::rollback();
				return redirect(route('route_expenses_list'))->with('alertMessage','The current date is NOT within the financial year');

			}
			}catch (\Exception $exception) {
			DB::rollback();
			
			return redirect(route('route_expenses_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);

			}catch (\Throwable $exception) {
			DB::rollback();
			return redirect(route('route_expenses_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");

			} 
		
	  	}
	public function cancel_route(Request $request)
		  {
			$current = Carbon::now()->format('Y-m-d H:i:s'); 
			$user_id=Session::get('user_id');	
			DB::table('tbl_route_expenses')
			 ->where('id', $request->route_id)
			 ->update([
					   'status'        => 'rejected',
					   'cancel_by'     => $user_id,
					   'cancel_date'   => $current,
					   'rejected_reason'         => $request->reason_name
					 ]);
			  return redirect(route('route_expenses_list'))->with('successMessage','Status 
			  Rejected Successfully');
			    
		  } 
 }
