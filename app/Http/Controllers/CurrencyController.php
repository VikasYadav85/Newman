<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class CurrencyController extends Controller
 { 
   public function list()
	{
		//$get_data=CurrencyTypeModel::get()->all();
		$get_data = CurrencyTypeModel::all()->sortByDesc('id');
	
		return view('Parameters_Configuration.currency_list',compact('get_data'));
	}
		
   public function add()
    {   
		 $result =CurrencyTypeModel::get()->sortByDesc('id')->first();
		if($result=='')
	      {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->currency_code;
		  }
		else
		{
			 $getcode = $result->currency_code; 
			 $last_code = ++$getcode;
		} 
			return view('Parameters_Configuration.currency',compact('last_code'));
	}

   public function edit($id)
	{
		$get_data=CurrencyTypeModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('currency_type_list'))->with('successMessage', "No Record Found");
			  } 

		$last_code = $get_data->currency_code;
	
		return view('Parameters_Configuration.currency',compact('get_data','last_code'));
	}
	
   public function save(Request $request)
	{
		//dd($request);
		$data=new CurrencyTypeModel;
			
		if($request->updated_id)
		  {
		
			$data = CurrencyTypeModel::find($request->updated_id);
			$data->currency_code     = $request->currency_code;
			$data->currency_name     = $request->currency_name;
			$data->currency_notation = $request->currency_notation;
			$data->updated_user      = Session::get('user_id');
			$data->status            = $request->status;
			$data->save();
			return redirect(route('currency_type_list'))->with('successMessage','Currency Updated Successfully');
		
		  }
		else
		  {
			DB::beginTransaction();
		  try{
				$data->currency_code      = $request->currency_code;
				$data->currency_name      = $request->currency_name;
				$data->currency_notation  = $request->currency_notation;
				$data->created_user       = Session::get('user_id');
				$data->status             = $request->status;
				$data->save();
				
				DB::commit();
				return redirect(route('currency_type_list'))->with('successMessage','Currency Added Successfully');
						
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('currency_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('currency_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('currency_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		 }	
		
	}
	
	
	public function currency_list_ajax()
	{
   
		$query = DB::table('tbl_currency_type')
		   
		  ->select('tbl_currency_type.*');
	   
		  $get_filtered_datas = $query->orderBy('tbl_currency_type.id', 'DESC')->get();
		  
	  $stock_requests = [];
	  foreach ($get_filtered_datas as $key => $get_filters) {
		  $stock_requests[$key]['currency_code'] = $get_filters->currency_code;
		  $stock_requests[$key]['currency_name'] = ucfirst($get_filters->currency_name); // Assuming  
		  $stock_requests[$key]['currency_notation'] = $get_filters->currency_notation;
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
					  <a class="dropdown-item" href="currency_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>


				  </ul>
			  </div>';


			  return $edit_button;
		  })
		  ->rawColumns(['action'])
		  ->make(true);
	  

 }

 }
