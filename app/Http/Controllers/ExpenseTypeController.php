<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ExpenseTypeModel;
use App\Models\ManageCodeModel;
use App\Models\ExpenseTypeCategorymModel;
use App\Models\GLMasterModel;

use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class ExpenseTypeController extends Controller
 {
   public function list()
    {
			  
		//$get_data = ExpenseTypeModel::all()->sortByDesc('id');
		
		$get_data = DB::table('tbl_expense_type')
			
			->leftJoin('tbl_expense_category', 'tbl_expense_type.expense_category', '=', 'tbl_expense_category.id')
		   
		   ->select('tbl_expense_type.*','tbl_expense_category.expense_category_code','tbl_expense_category.expense_category')
			->get()->all();

		 return view('Parameters_Configuration.expense_type_list',compact('get_data'));
	 }
		  
	public function add()
	 { 	
		 $result =ExpenseTypeModel::get()->sortByDesc('id')->first();
		 $expense_cat=ExpenseTypeCategorymModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $account_group=GLMasterModel::where('account_group',4)->get()->sortByDesc('id')->where('status', '=', 'active');
		 
		 $account_type =GLMasterModel::where('account_group',1)->whereIn('account_sub_group',[13,6])->get()->sortByDesc('id')->where('status', '=', 'active');
		
		 
		 if($result=='')
		   {
			 $getcode = ManageCodeModel::where('id', 1)->first();
			 $last_code = $getcode->expense_code;
			
		   }
		 else
		   {
			 $getcode = $result->expense_code; 
			 $last_code = ++$getcode;
		   }


			return view('Parameters_Configuration.expense_type',compact('account_type','last_code','expense_cat','account_group')); 
	  }
		
     public function edit($id)
	  {
		$expense_cat=ExpenseTypeCategorymModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$account_group=GLMasterModel::where('account_group',4)->get()->sortByDesc('id')->where('status', '=', 'active');
		$account_type =GLMasterModel::where('account_group',1)->whereIn('account_sub_group',[13,6])->get()->sortByDesc('id')->where('status', '=', 'active');
		 
		$get_data=ExpenseTypeModel::find($id);

		
		if (!is_object($get_data)) {
			return redirect(route('expense_type_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->expense_code;
		
		return view('Parameters_Configuration.expense_type',compact('account_type','get_data','last_code','expense_cat','account_group'));
	  }
		
	 public function save(Request $request)
	  {
		//dd($request);
		 $data=new ExpenseTypeModel;
		
		 if($request->updated_id)
		   {
				
			 $data = ExpenseTypeModel::find($request->updated_id);
			 $data->expense_code      = $request->expense_code;
			 $data->expense_name      = $request->expense_name;
			 $data->expense_category  = $request->expense_category;
			 $data->debit_gl          = $request->account_group;
			 $data->credti_gl         = $request->account_type;
			 $data->company_id        = Session::get('user_id');
			 $data->updated_user      = Session::get('user_id');
			 $data->status            = $request->status;
			 $data->save();
			 return redirect(route('expense_type_list'))->with('successMessage','Expense Type Updated Successfully');
	
		   }
		 else
			
		   {
				DB::beginTransaction();
				try{
						$data->expense_code      = $request->expense_code;
						$data->expense_name      = $request->expense_name;
						$data->expense_category  = $request->expense_category;
						$data->debit_gl          = $request->account_group;   
						$data->credti_gl         = $request->account_type;
						$data->company_id        = Session::get('user_id');
						$data->created_user      = Session::get('user_id');
						$data->status            = $request->status;
						$data->save();

				DB::commit();
				return redirect(route('expense_type_list'))->with('successMessage','Expense Type Added Successfully');
           
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('expense_type_list'))->with('alertMessage', "Please Reload The Page And Try Again");  
				 }
				else
				 {
					return redirect(route('expense_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('expense_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			
			}	
    	
      }
	  
	  public function expense_type_list_ajax()
	  {
		 
     
	     
	 
	      $query = DB::table('tbl_expense_type') 
			 	->leftJoin('tbl_expense_category', 'tbl_expense_type.expense_category', '=', 'tbl_expense_category.id')
			 	->leftJoin('tbl_gl_master', 'tbl_expense_type.debit_gl', '=', 'tbl_gl_master.id')
			 	->leftJoin('tbl_gl_master as gl_table', 'tbl_expense_type.credti_gl', '=', 'gl_table.id')

			 	->select('tbl_expense_type.*' ,'tbl_expense_category.expense_category','tbl_gl_master.gl_code','tbl_gl_master.gl_name',
				'gl_table.gl_code as glcodes','gl_table.gl_name as glnames');
				$get_filtered_datas = $query->orderBy('tbl_expense_type.id', 'DESC')->get();

 
		 
				$stock_requests = [];
				foreach ($get_filtered_datas as $key => $get_filters) {
					$stock_requests[$key]['expense_code'] = $get_filters->expense_code;
					$stock_requests[$key]['expense_name'] = ucfirst($get_filters->expense_name); // Assuming  
					$stock_requests[$key]['expense_category'] = $get_filters->expense_category;
					$stock_requests[$key]['gl_name'] = $get_filters->gl_name;
					$stock_requests[$key]['glnames'] = $get_filters->glnames ;
					$stock_requests[$key]['status'] = ucfirst($get_filters->status);
					$stock_requests[$key]['id'] = $get_filters->id;
				}
				
				return Datatables::of($stock_requests)
					->addColumn('action', function ($stock_requests) {
						$edit_button = '<div class="dropdown">
							<button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
								<i class="fas fa-ellipsis-v"></i>
							</button>
							<ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
								<a class="dropdown-item" href="expense_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
		 
		 
							</ul>
						</div>';
		
		 
						return $edit_button;
					})
					->rawColumns(['action'])  
					->make(true);
				
					
			 

			 
   }
 }
