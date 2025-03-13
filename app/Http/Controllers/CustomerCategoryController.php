<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CustomerCategoryModel;
use App\Models\TripCodeModel;
use App\Models\CustomerTypeModel;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class CustomerCategoryController extends Controller
 {
   public function list()
	{
		
		$get_data = DB::table('tbl_customer_category')
		->leftJoin('tbl_customer_type', 'tbl_customer_category.customer_type_id', '=', 'tbl_customer_type.id')
		
		->select('tbl_customer_category.*', 'tbl_customer_type.customer_type_code','tbl_customer_type.customer_type_name')
		->orderBy('id', 'DESC')
		->get()->all();
		
		return view('Parameters_Configuration.customer_category_list',compact('get_data'));
	}
		
   public function add()
	{ 
		 $result =CustomerCategoryModel::get()->sortByDesc('id')->first();
		 $customer_type=CustomerTypeModel::get()->sortByDesc('id')->where('status', '=', 'active');
		 //dd($customer_type);   
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->customer_category_code;
		  }
		else
		{
			 $getcode = $result->customer_category_code; 
			 $last_code = ++$getcode; 
		} 
		return view('Parameters_Configuration.customer_category',compact('last_code','customer_type'));
	}
		
   public function edit($id)
	{
		$get_data=CustomerCategoryModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('customer_category_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->customer_category_code;
		$customer_type=CustomerTypeModel::get()->where('status', '=', 'active');
		
		return view('Parameters_Configuration.customer_category',compact('get_data','last_code','customer_type'));
	}
		
   public function save(Request $request)
	{

	  $data=new CustomerCategoryModel;				
	  if($request->updated_id)
        {
			
				$data = CustomerCategoryModel::find($request->updated_id);
				$data->customer_category_code  = $request->customer_category_code;
				$data->customer_category_name  = $request->customer_category_name;
				$data->customer_type_id        = $request->customer_type;  
				$data->updated_user            = Session::get('user_id');
				$data->status                  = $request->status;
				$data->save();
				
				return redirect(route('customer_category_list'))->with('successMessage','Customer Category Updated Successfully');

		 }
	   else
         {
			DB::beginTransaction();
		   try{

				$data->customer_category_code  = $request->customer_category_code;
				$data->customer_category_name  = $request->customer_category_name;
				$data->customer_type_id        = $request->customer_type;
				$data->created_user            = Session::get('user_id');
				$data->status                  = $request->status;
				$data->save();

			DB::commit();
			return redirect(route('customer_category_list'))->with('successMessage','Customer Category Added Successfully');
           	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('customer_category_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('customer_category_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('customer_category_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		
		 }	 
     }
	 public function list_ajax(Request $request)
	  {
		   ini_set('memory_limit',-1);
			
			if ($request->ajax())
			 {
				 
				 $get_data = DB::table('tbl_customer_category')
				           ->leftJoin('tbl_customer_type', 'tbl_customer_category.customer_type_id', '=', 'tbl_customer_type.id')
				 		   ->select('tbl_customer_category.*','tbl_customer_type.customer_type_name')
				 		   ->orderBy('id', 'DESC')
				 		   ->get();
                
			 $warehouse_stock=array();
			 foreach($get_data as $key=>$get_filter)
			  {
				   
				   $warehouse_stock[$key]['customer_category_code'] = $get_filter->customer_category_code;
				   $warehouse_stock[$key]['customer_category_name'] = $get_filter->customer_category_name;
				   $warehouse_stock[$key]['customer_type_name']     = $get_filter->customer_type_name;
				   $warehouse_stock[$key]['status']                 = $get_filter->status;
				   $warehouse_stock[$key]['id']                     = $get_filter->id;
   
			 }  
		   return Datatables::of($warehouse_stock)
			   ->addColumn('action', function ($warehouse_stock) {
				   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="customer_category_type/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
				   
				   return $edit_button;  
			   })
		   ->rawColumns(['action'])
		   ->make(true);   
		   }	
      }
	 
 }
