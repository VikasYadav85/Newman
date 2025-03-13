<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TradingCenterModel;
use App\Models\RouteModel;
use Illuminate\Support\Facades\DB;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class TradingCenterController extends Controller
 {
   public function list()
	{		
		$get_data = TradingCenterModel::all()->sortByDesc('id');
		 
		return view('Master_Configuration.trading_center_list',compact('get_data'));
	}
	
	public function trading_center_list_ajax(Request $request)
	{ 
	if ($request->ajax()) { 
	$role = login_role_info();
	$current_date=date("Y-m-d");  
	if($role->is_route_access==1)
			{
	      $get_data = DB::table('tbl_trading_center')
		     ->leftJoin('tbl_route', 'tbl_trading_center.route_id', '=', 'tbl_route.id')
		     ->select('tbl_trading_center.*', 'tbl_route.route_name', 'tbl_route.route_code')
             ->whereIn('tbl_trading_center.route_id',explode(",",$role-> route_id))			 
			 ->orderBy('id', 'DESC') ->get();
		}else{
			$get_data = DB::table('tbl_trading_center')
		     ->leftJoin('tbl_route', 'tbl_trading_center.route_id', '=', 'tbl_route.id')
		     ->select('tbl_trading_center.*', 'tbl_route.route_name', 'tbl_route.route_code')			 
			 ->orderBy('id', 'DESC')->get();
		}
	        
	//dd($get_data);
	$array_data=array();
	foreach($get_data as $key=>$row){
	 
		  $array_data[$key]['trading']  			= ucfirst($row->trading_center_code).' - '. ucfirst($row->trading_name);
		$array_data[$key]['route'] 	 	    	= ucfirst($row->route_name); 
		$array_data[$key]['status'] 	 	            = ucfirst($row->status); 
		$array_data[$key]['id']         		        = $row->id;
	} 
	   //dd($row);

	return Datatables::of($array_data)
	->addColumn('action', function ($array_data) {
	$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
	<a class="dropdown-item" href="trading_center/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
	 
	return $edit_button;
	})
	->rawColumns(['action'])
	->make(true);

	}	
	 
}
	
	 

   public function add()
	{ 
		$role=login_role_info();
		$result =TradingCenterModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->trading_center_code;
		  }
		else
		  {
			 $getcode = $result->trading_center_code; 
			 $last_code = ++$getcode;
		  } 
		  if($role->is_route_access==1)
		  {
			  $route =RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id))->orderByDesc('id')->get();
		  }
		  else{
			  $route =RouteModel::where('status', '=', 'active')->orderByDesc('id')->get();
		  }
		 
		return view('Master_Configuration.trading_center',compact('route','last_code'));
	}
	
   public function edit($id)
	{
		$role=login_role_info();
		$get_data=TradingCenterModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('trading_center_list'))->with('successMessage', "No Record Found");
			  } 

		if($role->is_route_access==1)
		  {
			  $route =RouteModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id))->orderByDesc('id')->get();
		  }
		  else{
			  $route =RouteModel::where('status', '=', 'active')->orderByDesc('id')->get();
		  }
		$last_code = $get_data->trading_center_code;
		return view('Master_Configuration.trading_center',compact('get_data','route','last_code'));
	}
		
   public function view($id)
	{    
	    $get_data=TradingCenterModel::find($id);
	    $get_data = DB::table('tbl_trading_center')
		->leftJoin('tbl_route', 'tbl_trading_center.route_id', '=', 'tbl_route.id')
		->select('tbl_trading_center.*', 'tbl_route.route_id','tbl_route.route_name')
		->where('tbl_trading_center.id', '=', $id)
		->first();
		if (!is_object($get_data)) {
			return redirect(route('trading_center_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Master_Configuration.trading_center_view',compact('get_data')); 
	}  

   public function save(Request $request)
	{
	
	   $data=new TradingCenterModel;			
	   if($request->updated_id) 
		 {
			
			$data = TradingCenterModel::find($request->updated_id);			
			$data->trading_center_code=$request->trading_center_code;
			$data->trading_name=$request->trading_name;
			$data->route_id=$request->route_id;
			$data->updated_user= Session::get('user_id');
            $data->company_id= Session::get('company_id');

			$data->status=$request->status;
			$data->save();
			return redirect(route('trading_center_list'))->with('successMessage','Trading Center Updated Successfully');
	
		 } else 
			 {		
				
				DB::beginTransaction();
		      try{

				$data->trading_center_code=$request->trading_center_code;
				$data->trading_name=$request->trading_name;
				$data->route_id=$request->route_id;
				$data->created_user= Session::get('user_id');
                $data->company_id= Session::get('company_id');
				$data->status=$request->status;
				$data->save();

				DB::commit();
				return redirect(route('trading_center_list'))->with('successMessage','Trading Center Added Successfully');
	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('trading_center_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('trading_center_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('trading_center_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }


		
			 }	
     }
 }
