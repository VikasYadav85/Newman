<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\OutletExpenseModel ;
use App\Models\ManageCodeModel;
use App\Models\SalesmanModel;
use App\Models\ExpenseTypeModel;
use App\Models\RouteModel;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class OutletExpenseController extends Controller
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
		 
	  if($request->warehouse!='')
		{
			$where .= "AND warehouse.id = '".$request->warehouse."'";
		}
		$role=login_role_info();
		$data=explode(",",$role->warehouse_id);
		  
		if($role->is_route_access==1)
		{
		 
		  $warehouse=WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->whereIn('outlet_warehouse',explode(",",$role->warehouse_id))->get();
		 }
		else
		{
			$warehouse=WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->get();
		}	
			$get_data = DB::select("SELECT riheader.*, 
			expense.expense_code,expense.expense_name,
			warehouse.warehouse_code,warehouse.warehouse_name,currency.currency_notation
			FROM tbl_outlet_expenses as riheader
			LEFT JOIN tbl_expense_type as expense on riheader.expense_type=expense.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC");	
			 	
			return view('Outlet_Transaction.outlet_expenses_list',compact('get_data','warehouse'));		
	}
	
	public function outlet_expenses_list_ajax(Request $request)
    { 

	if ($request->ajax()) { 
		$role = login_role_info();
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
		 
		   if($request->warehouse_stock1!='')
			{
				$where .= "AND warehouse.id = '".$request->warehouse_stock1."'";
			}
			if($role->is_route_access==1)
			{
				
				$where .= "AND riheader.warehouse_id in(".$role->warehouse_id.")";
				 
			}
			 
			$get_data = DB::select("SELECT riheader.*, 
			expense.expense_code,expense.expense_name,
			warehouse.warehouse_code,warehouse.warehouse_name,currency.currency_notation
			
			FROM tbl_outlet_expenses as riheader 
			LEFT JOIN tbl_expense_type as expense on riheader.expense_type=expense.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id 
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC");
			 
	         $stock_requests=array();
			 	foreach($get_data as $key=>$get_filters){ 
                 $stock_requests[$key]['expense_no']		=$get_filters->expense_no;
                 $stock_requests[$key]['expense_date']		= date("d-m-Y", strtotime($get_filters->expense_date));
                 $stock_requests[$key]['expense_name']		=$get_filters->expense_name;
                 $stock_requests[$key]['warehouse_name']	=$get_filters->warehouse_name;
                 $stock_requests[$key]['expense_amount']    =$get_filters->currency_notation .' '. number_format($get_filters->expense_amount,2);
				 $stock_requests[$key]['status']            =ucfirst($get_filters->status);
                 $stock_requests[$key]['id']                =$get_filters->id;
			    }
				 
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				<i class="fas fa-ellipsis-v"></i></button>
				<ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				<a class="dropdown-item" href="outlet_expenses_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
				</i> </a>'; 
				if($stock_requests['status']=='Pending'){
				  $edit_button .='<a class="dropdown-item" href="outlet_expenses/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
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
		$role=login_role_info();
		$result =OutletExpenseModel::get()->sortByDesc('id')->first();
		if($result=='')
		{
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->outlet_expense_number;
		}
	  else
		{
			$getcode = $result->expense_no; 
			$last_code = ++$getcode;
		}
		if($role->is_route_access==1)
		{
		    $warehouse=WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_type', '=', 3)->whereIn('outlet_warehouse',explode(",",$role->warehouse_id))->get();
		}
		else{
			$warehouse=WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_type', '=', 3)->get();
		}
		
		
		$expense_type =ExpenseTypeModel::all()->sortByDesc('id')->where('expense_category', '=', 2)->where('status', '=', 'active');

		return view('Outlet_Transaction.outlet_expenses',compact('last_code','warehouse','expense_type'));

    }
		
   public function edit($id)
	{
	
		$warehouse=WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type', '=', 3);
	
		$expense_type =ExpenseTypeModel::all()->sortByDesc('id')->where('expense_category', '=', 3)->where('status', '=', 'active');
		
		$get_data = DB::table('tbl_outlet_expenses')
	
		->leftJoin('tbl_warehouse', 'tbl_outlet_expenses.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_expense_type', 'tbl_outlet_expenses.expense_type', '=', 'tbl_expense_type.id')
		
		->select('tbl_outlet_expenses.*','tbl_outlet_expenses.warehouse_id', 'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_expense_type.expense_code','tbl_expense_type.expense_name')
		
		->where('tbl_outlet_expenses.id', '=', $id)
		
		->first();
		
		$last_code = $get_data->expense_no;


		return view('Outlet_Transaction.outlet_expenses',compact('get_data','warehouse','expense_type','last_code'));
	}
	
   public function save(Request $request)
	{
		ini_set('memory_limit', '-1');
		$data=new OutletExpenseModel;
		 
		$user_id=Session::get('user_id');  
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();		 

		if($request->updated_id)
		  {
            
			$data = OutletExpenseModel::find($request->updated_id);
			$data->currency                =$login_user->currency_id;
			$data->expense_no              =$request->expense_no;
			$data->warehouse_id            =2;
			$data->expense_type            =$request->expense_type;
			$data->expense_date            =$request->expense_date;
			$data->expense_amount          =$request->expense_amt;
			$data->comment                 =$request->comment;
			$data->company_id              =$user_id;
			$data->updated_user            =$user_id;

			
			$data->save();
			return redirect(route('outlet_expenses_list'))->with('successMessage','Expenses Updated Successfully');
	
		  } else 
			
			{
				DB::beginTransaction();
				try{

				$data->currency          =$login_user->currency_id;
				$data->expense_no        =$request->expense_no;
				$data->warehouse_id      =2;
				$data->expense_type      =$request->expense_type;
				$data->expense_date      =$request->expense_date;
				$data->expense_amount    =$request->expense_amt;
				$data->comment           =$request->comment;
				$data->company_id        =$user_id;
				$data->created_user      =$user_id;
				$data->save(); 
				
				DB::commit();
				return redirect(route('outlet_expenses_list'))->with('successMessage','Expenses Added Successfully');
            	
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
	 
	 public function view($id)
      { 
			$user_id=Session::get('user_id');
			$get_data =DB::table('tbl_outlet_expenses')				
			->leftJoin('tbl_expense_type', 'tbl_outlet_expenses.expense_type', '=', 'tbl_expense_type.id')
			->leftJoin('tbl_warehouse', 'tbl_outlet_expenses.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_user', 'tbl_outlet_expenses.approved_by', '=',   'tbl_user.id') 
		    ->leftJoin('tbl_user as u', 'tbl_outlet_expenses.created_user', '=', 'u.id')
		    ->leftJoin('tbl_user as us', 'tbl_outlet_expenses.cancel_by', '=', 'us.id')
			->select('tbl_outlet_expenses.*','tbl_outlet_expenses.expense_no','tbl_outlet_expenses.expense_date','tbl_expense_type.expense_code','tbl_expense_type.expense_name','tbl_user.first_name','tbl_user.user_code', 'u.first_name as enterd_user', 'us.first_name as canceled_user',
			'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_outlet_expenses.expense_amount')->where('tbl_outlet_expenses.id', '=',$id)->get()->first();
			 
			return view('Outlet_Transaction.outlet_expenses_view',compact('get_data'));
	
	  }
	 
	  public function approval($id)
			{
			//dd($id);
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

			$get_data = DB::table('tbl_outlet_expenses')
			->where('tbl_outlet_expenses.id', '=', $id)
			->update([
						'status'         => 'approved',
						'approved_date'  => $current,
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

		$outlet_exp_gl = DB::table('tbl_outlet_expenses')
		->leftJoin('tbl_expense_type','tbl_outlet_expenses.expense_type','=', 'tbl_expense_type.id')
	 	->select('tbl_outlet_expenses.id','tbl_outlet_expenses.expense_type','tbl_outlet_expenses.expense_amount',
		'tbl_expense_type.debit_gl','tbl_expense_type.credti_gl','tbl_outlet_expenses.expense_no','tbl_outlet_expenses.comment') 
	 	->where('tbl_outlet_expenses.id', '=', $id) 
		->first(); 
		 
		//gl master customer id get in data insert 
		if($outlet_exp_gl->debit_gl>0 &&  $outlet_exp_gl->credti_gl>0){ 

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
				'remark'				=>	$outlet_exp_gl->comment,
				'currency'          	=> 	$login_user->currency_id,
				'company_id'        	=>  $login_user->company_id, 
				'total_dr'       		=>  $outlet_exp_gl->expense_amount, 
				'total_cr'          	=>  $outlet_exp_gl->expense_amount,
				'created_at'        	=> 	$current,
				'entered_by'        	=> 	$user_id,
				'status'		    	=>	'pending',
				'transaction_code'   	=> 	$outlet_exp_gl->expense_no,
				'transaction_id'			=>	$outlet_exp_gl->id,
				'transaction_source' 	=>	'Outlet Expenses', 
				); 
			//dd($data6); 
				$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			
				//updated in credit tbl 
				DB::table('tbl_outlet_expenses')
				->where('id',$outlet_exp_gl->id)  
				->update(['jv_id'          => $header, 
				'journal_entry_code'       => $last_codess,
				'journal_entry_date'       => $j_e_date]); 

				if($outlet_exp_gl->expense_amount>0){ 

				$data7=array(
				'header_id'    		=>  $header, 
				'gl_id'		 		=>  $outlet_exp_gl->debit_gl,
				'debit' 		 	=>  $outlet_exp_gl->expense_amount,
				'created_at'     	=>  $current, 
				'cost_center_id' 	=> 	null,
				'post_reference' 	=> 	$outlet_exp_gl->expense_no .'/'. $j_e_date .'/'. 'Outlet Expenses',
				);  
				DB::table('tbl_journal_entry_details')->insert($data7);
				$total_debit += $outlet_exp_gl->expense_amount; 

			}
				if($outlet_exp_gl->expense_amount>0){ 

				$data8=array(
					'header_id'    	=>  $header, 
					'gl_id'		 	=>  $outlet_exp_gl->credti_gl,
					'credit'         	=>  $outlet_exp_gl->expense_amount ,  
					'created_at'     	=>  $current, 
					'cost_center_id' 	=> null,
					'post_reference' 	=> $outlet_exp_gl->expense_no .'/'. $j_e_date .'/'. 'Outlet Expenses',
				);  
				DB::table('tbl_journal_entry_details')->insert($data8);
				$total_credit += $outlet_exp_gl->expense_amount; 

				}

				if($total_debit != $total_credit){
					DB::rollback();
					return redirect(route('outlet_expenses_list'))->with('alertMessage','Outle Expenses not save because Debit and Credit value is not same!');
		
		
				}else{
					DB::commit();
					return redirect(route('outlet_expenses_list'))->with('successMessage','Outle Expenses Approved Save Successfully');
		
				} 
		
				}else{
					DB::rollback();
			     return redirect(route('outlet_expenses_list'))->with('alertMessage','Outlet Expenses not save because Debit GL and Credit GL Id not issue!');

				} 
		
				}else{
				DB::commit();
					return redirect(route('outlet_expenses_list'))->with('successMessage','Outle Expenses Approved Save Successfully');
		
				} 
				}
				else
				{
					DB::rollback();
					return redirect(route('outlet_expenses_list'))->with('alertMessage','The current date is NOT within the financial year');
		
				}
				}catch (\Exception $exception) {
				DB::rollback();
				//dd($exception);
				return redirect(route('outlet_expenses_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);
		
				}catch (\Throwable $exception) {
				DB::rollback();
				return redirect(route('outlet_expenses_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
		
				}   
				//return redirect(route('outlet_expenses_list'))->with('successMessage','Outle Expenses Approved Save Successfully');
		  }
		 
	     
	public function cancel_outlet_exp(Request $request)
	{

	  $current = Carbon::now()->format('Y-m-d H:i:s'); 
	 $user_id=Session::get('user_id');	
	  DB::table('tbl_outlet_expenses')
	   ->where('id', $request->out_exp_id)
	   ->update([
				 'status'        => 'rejected',
				 'cancel_by'     => $user_id,
			     'cancel_date'   => $current,
				 'rejected_reason'         => $request->reason_name
		       ]);
		return redirect(route('outlet_expenses_list'))->with('successMessage','Status 
		Rejected Successfully');
		
    }
 }
