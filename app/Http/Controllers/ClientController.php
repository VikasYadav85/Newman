<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ClientModel;
use App\Models\CountryTypeModel;
use App\Models\ManageCodeModel;
use Yajra\Datatables\Datatables;
use App\Exports\ClientExport;
use Session;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class ClientController extends Controller
 {
   public function list()
	 {
		//$get_data = ClientModel::all()->sortByDesc('id');
		$get_data = DB::table('tbl_client')
		->leftJoin('tbl_country', 'tbl_client.country_id', '=','tbl_country.id') 
		
		->select('tbl_client.*', 'tbl_country.country_name','tbl_country.country_code')
		->orderBy('id', 'DESC')->get();
		return view('Master_Configuration.client_list',compact('get_data'));
	}
	
   public function add()
	{ 	
			 $result = ClientModel::get()->sortByDesc('id')->first();			 
			 if($result=='')
			   {
				 $getcode = ManageCodeModel::where('id', 1)->first();
				 $last_code = $getcode->client_code;
			   }
			 else
			   {
				 $getcode = $result->client_code; 
				 $last_code = ++$getcode;
			   }
			 $country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			
			 return view('Master_Configuration.client',compact('country','last_code'));
	 }
	
	public function edit($id)
	 {
	    $get_data=ClientModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('client_list'))->with('successMessage', "No Record Found");
			  }
		$country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$last_code = $get_data->client_code;
		return view('Master_Configuration.client',compact('get_data','country','last_code'));
	 }
	
	public function save(Request $request) 
	 {
          
			$data=new ClientModel;

			if($request->updated_id) 
		      {			
			    $data = ClientModel::find($request->updated_id);			
			    $data->client_code=$request->client_code;
				$data->client_name=$request->client_name;
				
				$data->country_id=$request->country_id;
				$data->max_uom=$request->max_uom;
				$data->updated_user= Session::get('user_id');
				$data->company_id= Session::get('user_id'); 
				$data->status=$request->status;
				$data->save();
				return redirect(route('client_list'))->with('successMessage','Client Updated Successfully');
			
			  } 
			else 
			  {
				DB::beginTransaction();
		      try{
				$data->client_code=$request->client_code;
				$data->client_name=$request->client_name;
				$data->country_id=$request->country_id;
				$data->company_id= Session::get('user_id');
				$data->max_uom=$request->max_uom;
				$data->created_user= Session::get('user_id');
				$data->status=$request->status;
				$data->save();
				
				DB::commit();
				return redirect(route('client_list'))->with('successMessage','Client Added Successfully');
          
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('client_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('client_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('client_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			  }	
    	
      }
	  
	  public function clien_list_ajax(Request $request)
	  { 
	  if ($request->ajax()) { 
	  $role = login_role_info();
	  $current_date=date("Y-m-d");  
	  $get_data = DB::table('tbl_client')
					   ->leftJoin('tbl_country', 'tbl_client.country_id', '=','tbl_country.id') 
					   ->select('tbl_client.*', 'tbl_country.country_name','tbl_country.country_code')					 
					   ->orderBy('id', 'DESC') ->get();
	  //dd($get_data);
	  $array_data=array();
	  foreach($get_data as $key=>$row){
	   
			$array_data[$key]['client']  			= $row->client_code;
		  $array_data[$key]['country'] 	 	    	= ucfirst($row->country_name);
		  $array_data[$key]['status'] 	 	            = ucfirst($row->status); 
		  $array_data[$key]['id']         		        = $row->id;
	  } 
		 //dd($row);
   
	  return Datatables::of($array_data)
	  ->addColumn('action', function ($array_data) {
	  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
	  <a class="dropdown-item" href="client/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
	   
	  return $edit_button;
	  })
	  ->rawColumns(['action'])
	  ->make(true);
   
	  }	
	   
   }
	 
 }
  