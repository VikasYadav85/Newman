<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CountryTypeModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class CountryController extends Controller
 {
   
   public function list()
	{
		//$get_data=CountryTypeModel::get()->all();
		
		$get_data = CountryTypeModel::all()->sortByDesc('id');
		
		//dd($get_data);
		
		return view('Parameters_Configuration.country_list',compact('get_data'));
	}
	
   public function add()
	{ 
		 $result =CountryTypeModel::get()->sortByDesc('id')->first();
		if($result=='')
	      {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->country_code;
		  }
		else
		  {
			 $getcode = $result->country_code; 
			 $last_code = ++$getcode;
		  } 
			return view('Parameters_Configuration.country',compact('last_code'));
	}

   public function edit($id)
	{
		$get_data=CountryTypeModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('country_type_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->country_code;
		
		return view('Parameters_Configuration.country',compact('get_data','last_code'));
	}

   public function save(Request $request)
	{
		$data=new CountryTypeModel;			
		if($request->updated_id) 
		  {
			$data = CountryTypeModel::find($request->updated_id);
			$data->country_code  = $request->country_code;
			$data->country_name  = $request->country_name;
			$data->updated_user  = Session::get('user_id');
			$data->status        = $request->status;
			$data->save();
			return redirect(route('country_type_list'))->with('successMessage','Country Updated Successfully');
		  } 
	    else 
	      {
			DB::beginTransaction();
			try{

			$data->country_code  = $request->country_code;
			$data->country_name  = $request->country_name;
			$data->created_user  = Session::get('user_id');
			$data->status        = $request->status;
			$data->save();

			DB::commit();
			return redirect(route('country_type_list'))->with('successMessage','Country Added Successfully');

			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('country_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('country_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('country_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		  }	
		
	 }
	 
	 public function country_list_ajax()
	 {
		
		 $query = DB::table('tbl_country')
		   ->select('tbl_country.*');
		   $get_filtered_datas = $query->orderBy('tbl_country.id', 'DESC')->get();

		   $stock_requests = [];
		   foreach ($get_filtered_datas as $key => $get_filters) {
			   $stock_requests[$key]['country_code'] = $get_filters->country_code;
			   $stock_requests[$key]['country_name'] = ucfirst($get_filters->country_name); // Assuming  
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
						   <a class="dropdown-item" href="country_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
	
	
					   </ul>
				   </div>';
   
	
				   return $edit_button;
			   })
			   ->rawColumns(['action'])
			   ->make(true);
		   
		 
					
  }

	 
	 
	
 }

