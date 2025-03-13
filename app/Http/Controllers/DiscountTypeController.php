<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\DiscountTypeModel;
use Illuminate\Support\Facades\DB;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class DiscountTypeController extends Controller
 {
   public function list()
	{
		$get_data = DiscountTypeModel::all()->sortByDesc('id');
	 $get_data = DB::table('tbl_discount_type') 
		
		 ->select('tbl_discount_type.*')
		 ->orderBy('id', 'DESC')->get();
		return view('Parameters_Configuration.discount_type_list',compact('get_data'));
	}
	 
   public function add()
	{ 
		$result =DiscountTypeModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
		    $getcode = ManageCodeModel::where('id', 1)->first();
		    $last_code = $getcode->discount_code;
		
		  }
	    else
	      {
			 $getcode = $result->discount_code; 
			 $last_code = ++$getcode;
		  }
		     return view('Parameters_Configuration.discount_type',compact('last_code'));
	 }
	
    public function edit($id)
	 {
		$get_data=DiscountTypeModel::find($id);
if (!is_object($get_data)) {
	return redirect(route('pending_customer_list'))->with('successMessage', "No Record Found");
	  } 
		$last_code = $get_data->discount_code;
		
		return view('Parameters_Configuration.discount_type',compact('get_data','last_code'));
	 }
		
	public function save(Request $request)
	 {	
		$data=new DiscountTypeModel;
			
		if($request->updated_id)
		  {
			
				$data = DiscountTypeModel::find($request->updated_id);
				$data->discount_code       = $request->discount_code;
				$data->discount_plan_name  = $request->discount_plan_name;
				$data->updated_user        = Session::get('user_id');
				$data->company_id          = Session::get('user_id');
				$data->status              = $request->status;
				$data->save();
			return redirect(route('discount_type_list'))->with('successMessage','Discount Type Updated Successfully');
	
		  }
		else
		  {
			DB::beginTransaction();
		try{
				$data->discount_code       = $request->discount_code;
				$data->discount_plan_name  = $request->discount_plan_name;
				$data->created_user        = Session::get('user_id');
				$data->company_id          = Session::get('user_id');
				$data->status              = $request->status;
				$data->save();

			DB::commit();
			return redirect(route('discount_type_list'))->with('successMessage','Discount Type Added Successfully');			
           	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('discount_type_list'))->with('alertMessage', "Please Reload The Page And Try Again");  
				 }
				else
				 {
					return redirect(route('discount_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('discount_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		  }	
    		
	 }
	 
	 public function discount_type_list_ajax()
	  {
		 
	          $query = DB::table('tbl_discount_type') 
			     ->select('tbl_discount_type.*');
			     $get_filtered_datas = $query->orderBy('tbl_discount_type.id', 'DESC')->get();

 
		 
			 $stock_requests = [];
			 foreach ($get_filtered_datas as $key => $get_filters) {
				 $stock_requests[$key]['discount_code'] = $get_filters->discount_code;
				 $stock_requests[$key]['discount_plan_name'] = ucfirst($get_filters->discount_plan_name); // Assuming  
			 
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
							 <a class="dropdown-item" href="discount_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
	  
	  
						 </ul>
					 </div>';
	 
	  
					 return $edit_button;
				 })
				 ->rawColumns(['action'])
				 ->make(true);
			 
	  

				 
   }
	 
 }
