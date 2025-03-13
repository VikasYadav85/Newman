<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\TaxModel;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Session;
use Yajra\Datatables\Datatables;

use Illuminate\Http\Response;

class TaxationController extends Controller
 {
   public function list()
	{
		$get_data = TaxModel::all()->sortByDesc('id');
		
		return view('Master_Configuration.taxation_list',compact('get_data'));
	}
	
	public function tax_list_ajax(Request $request)
	{ 
	if ($request->ajax()) { 
	$role = login_role_info();
	$current_date=date("Y-m-d");  
	$get_data = DB::table('tbl_tax')
			->select('tbl_tax.*') 
			->orderBy('id', 'DESC') ->get();
	//dd($get_data);
	$array_data=array();
	foreach($get_data as $key=>$row){
	 
		  $array_data[$key]['tax_code']  			= $row->tax_code;
		$array_data[$key]['tax_name'] 	 	    	= ucfirst($row->tax_name);
		$array_data[$key]['tax_percentage'] 	 	        = ucfirst($row->tax_percentage); 
		$array_data[$key]['status'] 	 	            = ucfirst($row->status); 
		$array_data[$key]['id']         		        = $row->id;
	} 
	   //dd($row);

	return Datatables::of($array_data)
	->addColumn('action', function ($array_data) {
	$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="taxation/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> <a class="dropdown-item" href="taxation_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
	 
	return $edit_button;
	})
	->rawColumns(['action'])
	->make(true);

	}	
	 
}


   public function add()
	{ 
		$result =TaxModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->tax_code;
			
		  }
		else
		  {
			 $getcode = $result->tax_code; 
			 $last_code = ++$getcode;
		  }
		return view('Master_Configuration.taxation',compact('last_code'));
	 }
	
    public function edit($id)
	 {
		$get_data=TaxModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('taxation_list'))->with('successMessage', "No Record Found");
			  } 
		  
		$last_code = $get_data->tax_code;
		
		return view('Master_Configuration.taxation',compact('get_data','last_code'));
	 }
	public function view($id)
	 {
		$get_data=TaxModel::find($id);
		//dd($get_data);
		//$last_code = $get_data->tax_code;
		
		if (!is_object($get_data)) {
			return redirect(route('taxation_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Master_Configuration.taxation_view',compact('get_data'));
	 }

	public function save(Request $request)
     {	
		$data=new TaxModel;			
		if($request->updated_id) 
		  {
				$data =TaxModel::find($request->updated_id);
				$data->tax_code=$request->tax_code;
				$data->tax_name=$request->tax_name;
				$data->tax_percentage=$request->tax_percentage;
				$data->tax_amount=$request->tax_amount;
				$data->updated_user= Session::get('user_id');
				$data->company_id=   Session::get('company_id');
				$data->status=$request->status;
				$data->save();
				return redirect(route('taxation_list'))->with('successMessage','Tax Updated Successfully');
		
		  } else 
		      {	
				DB::beginTransaction();
				try{
					
				$data->tax_code=$request->tax_code;
				$data->tax_name=$request->tax_name;
				$data->tax_percentage=$request->tax_percentage;
				$data->tax_amount=$request->tax_amount;
				$data->created_user= Session::get('user_id');
				$data->company_id= Session::get('company_id');
				$data->status=$request->status;
				$data->save();

				DB::commit();
				return redirect(route('taxation_list'))->with('successMessage','Tax Added Successfully');
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('taxation_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('taxation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('taxation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			  }	
    	
     }
    
 }
  

