<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouteExpensesModel;
use App\Models\ManageCodeModel;
use App\Models\SalesmanModel;
use App\Models\ExpenseTypeModel;
use App\Models\LoginDetailsModels;
use App\Models\ProjectExpneses; 
use App\Models\ProjectType;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class ProjectExpnesesController extends Controller
{
	public function list()
     {
		return view('Project_Master.project_expenses_list');
	 }

	public function project_expenses_list_ajax(Request $request)
	 { 
	   $role = login_role_info();	

	 if($request->ajax()) { 
	   $current_date=date("Y-m-d");	
	   //$where="";	 
		 
			$where="";		
	   if(count($request->all()) < 1)
		   {
			   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		   }	  
	   if($request->fromdate!='')
		   {
			   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		   }
	 	 
		  
		   $get_filtered_datas = DB::select("SELECT riheader.*, 
		   supplier.project_no,supplier.project_title,
		   p_type.expense_code,p_type.expense_name 
		   FROM tbl_project_expenses as riheader
		   
		   LEFT JOIN tbl_project_masters as supplier on riheader.supplier_id=supplier.id
		   LEFT JOIN tbl_expense_type as p_type on riheader.project_type_id=p_type.id
		  
		   WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC ");
		   //  dd($get_filtered_datas);
			$stock_requests=array();
				foreach($get_filtered_datas as $key=>$get_filters){
				 $stock_requests[$key]['project_expense_code']=$get_filters->project_expense_code;
				$stock_requests[$key]['expense_date']= date("d-m-Y", strtotime($get_filters->expense_date));
				$stock_requests[$key]['supplier_code']=$get_filters->project_no .' - '. $get_filters->project_title;
				 $stock_requests[$key]['project_type_code']=$get_filters->expense_name;
				$stock_requests[$key]['expense_amount']    = number_format($get_filters->expense_amount,2);
				$stock_requests[$key]['status']    =ucfirst($get_filters->status);
				 $stock_requests[$key]['id']    =$get_filters->id;
				 
				}
			   // dd($stock_requests);
			 return Datatables::of($stock_requests)
			 ->addColumn('action', function ($stock_requests) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
			   <i class="fas fa-ellipsis-v"></i></button>
			   <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
			   <a class="dropdown-item" href="project_expenses_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
			   </i> </a>'; 
			   if($stock_requests['status']=='Pending'){
				 $edit_button .='<a class="dropdown-item" href="project_expenses/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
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
		 $result = DB::table('tbl_project_expenses')
		 ->select('tbl_project_expenses.project_expense_code','tbl_project_expenses.id')->get()->sortByDesc('id')->first();
	   
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->project_expense_code;
		  }
		else
		  {
			 $getcode = $result->project_expense_code; 
			 $last_code = ++$getcode;
		   }

		$project_type =ExpenseTypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('expense_category','4');
		
		$user_id=Session::get('user_id');        		
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_user.first_name')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();	
		//dd($login_user);
		$projec_exp_gl = DB::table('tbl_gl_master')
			 ->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
			 ->Where('tbl_gl_master.account_sub_group', 5) 
			->get(); 

			$suppliers = DB::table('tbl_supplier')
			 ->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name') 
			 ->Where('tbl_supplier.status','=', 'active') 
			->get();

			$project = DB::table('tbl_project_masters')
			->select('tbl_project_masters.id','tbl_project_masters.project_no','tbl_project_masters.project_title') 
		   ->get();
		   
		return view('Project_Master.project_expenses',compact('last_code','project_type','login_user','projec_exp_gl','suppliers','project'));
		
	}
	
   public function edit($id)
    {
			$get_data = DB::table('tbl_project_expenses')
			   ->select('tbl_project_expenses.*')->where('id', '=', $id)->get()->first();
            
		    $project_type =ExpenseTypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('expense_category','4');		
		    $user_id=Session::get('user_id'); 

			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_user.first_name')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();	
   
		    $projec_exp_gl = DB::table('tbl_gl_master')
				->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
				->Where('tbl_gl_master.account_sub_group', 5) 
				->get(); 

			$suppliers = DB::table('tbl_supplier')
				->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name') 
				->Where('tbl_supplier.status','=', 'active') 
				->get(); 

			$project = DB::table('tbl_project_masters')
				->select('tbl_project_masters.id','tbl_project_masters.project_no','tbl_project_masters.project_title') 
			    ->get();
				 

	   return view('Project_Master.project_expenses',compact('get_data','project_type','login_user','projec_exp_gl','suppliers','project'));
    }
	
   public function save(Request $request)
    {
		$current = Carbon::now();
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();		 

		 
		$data=new ProjectExpneses;	
	     if($request->updated_id) 
		   {

			DB::beginTransaction();
			try{

					if($request->file('expense_image'))
					 {
						$image = $request->file('expense_image');
						$imageName = time() . '.' . $image->getClientOriginalExtension();
						$image->storeAs('public/images', $imageName);
					 }
					else
					 {
						$imageName='';
					 }

			     $user_id=Session::get('user_id');
				 
				 $data = ProjectExpneses::find($request->updated_id);			
				 
				 $data->project_expense_code              =$request->project_expense_code;
				 $data->project_expense_gl                =$request->project_expense_gl;  
				 $data->supplier_id                       =$request->supplier_id; 
				 $data->project_type_id                   =$request->project_type_id;
		 		 $data->expense_date           			  =$request->expense_date;
				 $data->expense_amount        		      =$request->expense_amount;
				 $data->entered_by           			  =$request->entered_by;
				 $data->remark         					  =$request->remark; 
				 $data->expense_image      		          =$imageName;
				 $data->company_id          		      =$login_user->company_id;
				 $data->created_user       			      =$user_id; 
				 $data->save();

				DB::commit();
				  return redirect(route('project_expenses_list'))->with('successMessage','Project Expenses Updated Successfully');

			}
			catch (\Exception $exception)
			   {
				  DB::rollback();
				  return redirect(route('project_expenses_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			   }

			 } 
		   else
 			 {
                DB::beginTransaction();
				try{
					if($request->file('expense_image')){
                        $image = $request->file('expense_image');
						$imageName = time() . '.' . $image->getClientOriginalExtension();
						$image->storeAs('public/images', $imageName);
					}else{
						$imageName='';
					}

                 $user_id=Session::get('user_id');
				 $data->project_expense_gl                =$request->project_expense_gl; 
				 $data->project_expense_code              =$request->project_expense_code;
				 $data->project_type_id                   =$request->project_type_id;
		 		 $data->expense_date           			  =$request->expense_date;
				 $data->expense_amount        		      =$request->expense_amount;
				 $data->entered_by           			  =$request->entered_by;
				 $data->remark         					  =$request->remark; 
				 $data->expense_image      		          =$imageName;
				 $data->company_id          		      =$login_user->company_id;
				 $data->created_user       			      =$user_id; 
				 $data->supplier_id                       =$request->supplier_id; 
				
				 $data->save();

				    DB::commit();
				    return redirect(route('project_expenses_list'))->with('successMessage','Project Expenses Added Successfully');
				}
				catch (\Exception $exception)
                   {
                      DB::rollback();
					  if ($exception->getCode() == 23000)
						{
							return redirect(route('project_expenses_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
						}
						else
						{
							return redirect(route('project_expenses_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
						}
                     
                   }
			 }   
	}
	
   public function get_salesman_name_filter($id)
	{ 
		$get_data = DB::table('tbl_project_expenses') 
		 ->leftJoin('tbl_salesman', 'tbl_project_expenses.salesman_name', '=', 'tbl_salesman.id')
		 ->leftJoin('tbl_warehouse', 'tbl_project_expenses.warehouse_id', '=', 'tbl_warehouse.id')
		 
		 ->select('tbl_project_expenses.*', 'tbl_salesman.salesman_code','tbl_salesman.salesman_name')
		
		 ->where('tbl_project_expenses.warehouse_id', '=', $id)
		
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
		 $get_data=DB::table('tbl_project_expenses') 
			->leftJoin('tbl_gl_master', 'tbl_project_expenses.project_expense_gl', '=', 'tbl_gl_master.id')
			// ->leftJoin('tbl_supplier', 'tbl_project_expenses.supplier_id', '=', 'tbl_supplier.id')
			->leftJoin('tbl_project_masters', 'tbl_project_expenses.supplier_id', '=', 'tbl_project_masters.id')
			->leftJoin('tbl_expense_type', 'tbl_project_expenses.project_type_id', '=', 'tbl_expense_type.id')
			->leftJoin('tbl_user', 'tbl_project_expenses.approved_by', '=',   'tbl_user.id') 
			->leftJoin('tbl_user as u', 'tbl_project_expenses.entered_by', '=', 'u.id')
			->leftJoin('tbl_user as us', 'tbl_project_expenses.rejected_by', '=', 'us.id')
			->select('tbl_project_expenses.*', 'tbl_gl_master.gl_code','tbl_gl_master.gl_name','tbl_expense_type.expense_name','tbl_expense_type.expense_code','tbl_user.first_name','tbl_user.last_name', 'u.first_name as enterd_user', 'us.first_name as canceled_user','tbl_project_masters.project_no','tbl_project_masters.project_title')
			->where('tbl_project_expenses.id', '=',$id)
			->get()->first();  
		//   dd($get_data);
			if (!is_object($get_data)) {
				return redirect(route('project_expenses_list'))->with('successMessage', "No Record Found");
				} 
		  return view('Project_Master.project_expenses_view',compact('get_data'));
		  
	 }

	 	public function project_expenses_approval($id)
	 		 {
				//  dd($id);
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
	    	   $get_data = DB::table('tbl_project_expenses')
		      ->where('tbl_project_expenses.id', '=', $id)
		      ->update([
				         'status'         => 'Approved',
				         'approved_date'  => $currents,
				         'approved_by'    => $user_id 
				      ]); 
	   //finance data store in explode  Company_wise_menu() 
	   $finace = explode(',', $login_user->menu_id);  
 
	   //finance junral entry data store 
	  if(in_array("22", $finace)){ 

		 $route_exp_gl = DB::table('tbl_project_expenses')
		 ->leftJoin('tbl_expense_type','tbl_project_expenses.project_type_id','=', 'tbl_expense_type.id')
		  ->select('tbl_project_expenses.id','tbl_project_expenses.project_type_id','tbl_project_expenses.expense_amount',
		 'tbl_expense_type.debit_gl','tbl_project_expenses.project_expense_gl as credti_gl','tbl_project_expenses.project_expense_code','tbl_project_expenses.remark') 
		   ->where('tbl_project_expenses.id', '=', $id) 
		 ->first(); 
		//dd($route_exp_gl);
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
				 'remark'				=>	$route_exp_gl->remark,
				 'currency'          	=> 	$login_user->currency_id,
				 'company_id'        	=>  $login_user->company_id, 
				 'total_dr'       		=>  $route_exp_gl->expense_amount, 
				 'total_cr'          	=>  $route_exp_gl->expense_amount,
				 'created_at'        	=> 	$current,
				 'entered_by'        	=> 	$user_id,
				 'status'		    	=>	'pending',
				 'transaction_code'   	=> 	$route_exp_gl->project_expense_code,
				 'transaction_id'			=>	$route_exp_gl->id,
				 'transaction_source' 	=>	'Project Expenses', 
				 ); 
			    //dd($data6); 
				 $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			  
				 //updated in credit tbl 
				 DB::table('tbl_project_expenses')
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
				 'cost_center_id' 	=> 	'1',
				 'post_reference' 	=> 	$route_exp_gl->project_expense_code .'/'. $j_e_date .'/'. 'Project Expenses',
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
					 'cost_center_id' 	=> '1',
					 'post_reference' 	=> $route_exp_gl->project_expense_code .'/'. $j_e_date .'/'. 'Project Expenses',
				 );  
				 DB::table('tbl_journal_entry_details')->insert($data8);
				 $total_credit += $route_exp_gl->expense_amount;
				}
			  
		if($total_debit != $total_credit){
			DB::rollback();
			return redirect(route('project_expenses_list'))->with('alertMessage','Project Expenses not saved because Debit and Credit value is not same!');

		}else{
			DB::commit();
			return redirect(route('project_expenses_list'))->with('successMessage','Project Expenses Approved Successfully');

		}
		 
		}else{
			DB::rollback();
			return redirect(route('project_expenses_list'))->with('alertMessage','Project Expenses not save because Debit GL and Credit GL Id not issue!');

		}

		}else{
		DB::commit();
			return redirect(route('project_expenses_list'))->with('successMessage','Project Expenses Approved Successfully');

		}

		}catch (\Exception $exception) {
		DB::rollback();
		//dd($exception);
		return redirect(route('project_expenses_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);

		}catch (\Throwable $exception) {
		DB::rollback();
		return redirect(route('project_expenses_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");

		} 
		
		//return redirect(route('project_expenses_list'))->with('successMessage','Project Expenses Approved Successfully');
	  	}
	public function cancel_project(Request $request)
		  {
			$current = Carbon::now()->format('Y-m-d H:i:s'); 
			$user_id=Session::get('user_id');	
			DB::table('tbl_project_expenses')
			 ->where('id', $request->route_id)
			 ->update([
					   'status'        => 'Rejected',
					   'rejected_by'     => $user_id,
					   'rejected_date'   => $current,
					   'rejected_reason'         => $request->reason_name
					 ]);
			  return redirect(route('project_expenses_list'))->with('successMessage','Status 
			  Rejected Successfully');
			  
		  } 
}
