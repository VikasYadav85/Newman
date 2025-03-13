<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SupplierTypeModel;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SupplierTypeController extends Controller
 {
   public function list()
	{		
		$get_data = SupplierTypeModel::all()->sortByDesc('id');
		 $get_data = DB::table('tbl_supplier_type')
		  
		 ->select('tbl_supplier_type.*')
		 ->orderBy('id', 'ASC')->get();
	
		return view('Parameters_Configuration.supplier_type_list',compact('get_data'));
	}
	
   public function add()
	{ 
	  $result =SupplierTypeModel::get()->sortByDesc('id')->first();
	  if($result=='')
	    {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->supplier_type_code;
		}
	  else
	    {
		   $getcode = $result->supplier_type_code; 
		   $last_code = ++$getcode; 
	    } 
		return view('Parameters_Configuration.supplier_type',compact('last_code'));
	}
	
   public function edit($id)
	{
		$get_data=SupplierTypeModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('supplier_type_list'))->with('successMessage', "No Record Found");
			  } 
		  

		$last_code = $get_data->supplier_type_code;
		
		return view('Parameters_Configuration.supplier_type',compact('get_data','last_code'));
	}

   public function save(Request $request)
	{	
	  $data=new SupplierTypeModel;			
	  if($request->updated_id) 
		{
				$data = SupplierTypeModel::find($request->updated_id);
				$data->supplier_type_code  = $request->supplier_type_code;
				$data->supplier_type_name  = $request->supplier_type_name;
				$data->updated_user        = Session::get('user_id');
				$data->status              = $request->status;
				$data->save();
			return redirect(route('supplier_type_list'))->with('successMessage','Supplier  Updated Successfully');

		} else
		  {
			DB::beginTransaction();
			try{
				$data->supplier_type_code  = $request->supplier_type_code;
				$data->supplier_type_name  = $request->supplier_type_name;
				$data->created_user        = Session::get('user_id');
				$data->status              = $request->status;
				$data->save();

			DB::commit();
			return redirect(route('supplier_type_list'))->with('successMessage','Supplier  Added Successfully');
           	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('supplier_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('supplier_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('supplier_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
 
		  
	   }	   	
	 }
	
	 public function supplier_type_list_ajax1()
	 {
	
		   $query = DB::table('tbl_supplier_type') 
			->select('tbl_supplier_type.*');
			$get_filtered_datas = $query->orderBy('tbl_supplier_type.id', 'DESC')->get();

	   $stock_requests = [];
	   foreach ($get_filtered_datas as $key => $get_filters) {
		   $stock_requests[$key]['supplier_type_code'] = $get_filters->supplier_type_code;
		   $stock_requests[$key]['supplier_type_name'] = ucfirst($get_filters->supplier_type_name); // Assuming  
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
					   <a class="dropdown-item" href="supplier_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>


				   </ul>
			   </div>';
 

			   return $edit_button;
		   })
		   ->rawColumns(['action'])
		   ->make(true);
	   
					
  }
	
 }