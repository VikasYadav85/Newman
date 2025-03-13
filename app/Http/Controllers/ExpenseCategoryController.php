<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ExpenseTypeCategorymModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;


class ExpenseCategoryController extends Controller
 {
   public function list()
	{
		$get_data =ExpenseTypeCategorymModel::all()->sortByDesc('id');
	 
		return view('Parameters_Configuration.expense_category_list', compact('get_data'));
	}
		
   public function add()
	{
	 
		$result =ExpenseTypeCategorymModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->expense_category_code;
		  }
		else
		  {
			 $getcode = $result->expense_category_code; 
			 $last_code = ++$getcode;
		  }
			return view('Parameters_Configuration.expense_category',compact('last_code'));
	 }
		
    public function edit($id)
	 {
		
		$get_data=ExpenseTypeCategorymModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('expense_category_list'))->with('successMessage', "No Record Found");
			  } 

		$last_code = $get_data->expense_category_code;

		return view('Parameters_Configuration.expense_category', compact('get_data','last_code'));
	 }

    public function save(Request $request)
	 {

	    $data=new ExpenseTypeCategorymModel;
	
	    if($request->updated_id)
		  {
				
			$data = ExpenseTypeCategorymModel::find($request->updated_id);
			$data->expense_category_code  = $request->expense_category_code;
			$data->expense_category       = $request->expense_category;
			$data->company_id             = Session::get('user_id');
			$data->updated_user           = Session::get('user_id');
			$data->status                 = $request->status;
			$data->save();
			 return redirect(route('expense_category_list'))->with('successMessage','ExpenseCategory Updated Successfully');
		
		  }
		else
		  {
			
			DB::beginTransaction();
		  try{

			$data->expense_category_code   = $request->expense_category_code;
			$data->expense_category        = $request->expense_category;
			$data->created_user            = Session::get('user_id');
			$data->company_id              = Session::get('user_id');
			$data->status                  = $request->status;
			$data->save();

			DB::commit();
			return redirect(route('expense_category_list'))->with('successMessage','ExpenseCategory Added Successfully');
          	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('expense_category_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('expense_category_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('expense_category_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

					
		 }    
     }
	 
	 public function expense_category_list_ajax()
	 { 
			
		   
		$query = DB::table('tbl_expense_category') 
	   ->select('tbl_expense_category.*');
			
				   

	   $get_filtered_datas = $query->orderBy('tbl_expense_category.id', 'DESC')->get();


		
	   $stock_requests = [];
	   foreach ($get_filtered_datas as $key => $get_filters) {
		   $stock_requests[$key]['expense_category_code'] = $get_filters->expense_category_code;
		   $stock_requests[$key]['expense_category'] = ucfirst($get_filters->expense_category); // Assuming  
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
					   <a class="dropdown-item" href="expense_category_edit/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>


				   </ul>
			   </div>';


			   return $edit_button;
		   })
		   ->rawColumns(['action'])
		   ->make(true);
		   

				
  }
	 
	 
 }
