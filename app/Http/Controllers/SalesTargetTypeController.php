<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SalesTargetTypeModel;
use Illuminate\Support\Facades\DB;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SalesTargetTypeController extends Controller
{
    public function list()
		{
			$get_data = SalesTargetTypeModel::all()->sortByDesc('id');
			 $get_data = DB::table('tbl_sales_target_type') 
		
		 ->select('tbl_sales_target_type.*')
		 ->orderBy('id', 'DESC')->get();
			return view('Parameters_Configuration.sales_target_type_list',compact('get_data'));
		}
	public function add()
		{ 	
				$result =SalesTargetTypeModel::get()->sortByDesc('id')->first();
				if($result=='')
			{
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->target_code;
			
			}
			else
			{
				 $getcode = $result->target_code; 
				 $last_code = ++$getcode;
			}
				return view('Parameters_Configuration.sales_target_type',compact('last_code'));
		}
    public function edit($id)
		{
			$get_data=SalesTargetTypeModel::find($id);

			if (!is_object($get_data)) {
				return redirect(route('sales_target_type_list'))->with('successMessage', "No Record Found");
				  } 
			  
			$last_code = $get_data->target_code;
			
			return view('Parameters_Configuration.sales_target_type',compact('get_data','last_code'));
		}
	public function save(Request $request)
	 {
	
				$data=new SalesTargetTypeModel;			
		  if($request->updated_id) 
			{			
					$data = SalesTargetTypeModel::find($request->updated_id);
					$data->target_code   = $request->target_code;
					$data->target_name   = $request->target_name;
					$data->updated_user  = Session::get('user_id');
					$data->status        = $request->status;
					$data->save();
				return redirect(route('sales_target_type_list'))->with('successMessage','Sales Target Type Updated Successfully');
		
			} else
   			 {
				DB::beginTransaction();
				try{

					$data->target_code   = $request->target_code;
					$data->target_name   = $request->target_name;
					$data->created_user  = Session::get('user_id');
					$data->status        = $request->status;
					$data->save();

				DB::commit();
				return redirect(route('sales_target_type_list'))->with('successMessage','Sales Target Type Added Successfully');

			 }

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('sales_target_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('sales_target_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('sales_target_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			
		  }	    		
		}
		
		public function sales_target_list_ajax()
		{
		   
		
	   
			$query = DB::table('tbl_sales_target_type') 
			   
			   ->select('tbl_sales_target_type.*');
			   $get_filtered_datas = $query->orderBy('tbl_sales_target_type.id', 'DESC')->get();
  
			   $stock_requests = [];
			   foreach ($get_filtered_datas as $key => $get_filters) {
				   $stock_requests[$key]['target_code'] = $get_filters->target_code;
				   $stock_requests[$key]['target_name'] = ucfirst($get_filters->target_name); // Assuming  
				   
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
							   <a class="dropdown-item" href="sales_target_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
		
		
						   </ul>
					   </div>';
	   
		
					   return $edit_button;
				   })
				   ->rawColumns(['action'])
				   ->make(true);
				
   
	 }
}
