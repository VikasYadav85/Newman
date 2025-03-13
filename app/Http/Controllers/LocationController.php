<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\LocationModel;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class LocationController extends Controller
 {
   public function list()
	{
		$get_data = LocationModel::all()->sortByDesc('id');
	 $get_data = DB::table('tbl_location') 
		
		 ->select('tbl_location.*')
		 ->orderBy('id', 'DESC')->get();
		return view('Parameters_Configuration.location_list',compact('get_data'));
	}
	
   public function add()
	{ 
		$result =LocationModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			 $getcode = ManageCodeModel::where('id', 1)->first();
			 $last_code = $getcode->location_code;
		  }
	    else
		  {
			 $getcode = $result->location_code; 
			 $last_code = ++$getcode; 
		  } 

			return view('Parameters_Configuration.location',compact('last_code'));
	 }
		
    public function edit($id)
	 {
		$get_data=LocationModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('location_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->location_code;

		
		return view('Parameters_Configuration.location',compact('get_data','last_code'));
	 }
		
	public function save(Request $request)
	 {

		$data=new LocationModel;
		
		if($request->updated_id)
		  {
		
				$data = LocationModel::find($request->updated_id);
				$data->location_code   = $request->location_code;
				$data->location_name   = $request->location_name;
				$data->updated_user    = Session::get('user_id');
				$data->status          = $request->status;
				$data->save();

			return redirect(route('location_list'))->with('successMessage','Location Updated Successfully');
		
			} 
		  else 
			{
				DB::beginTransaction();
				try{
					
					$data->location_code = $request->location_code;
					$data->location_name = $request->location_name;
					$data->created_user  = Session::get('user_id');
					$data->status        = $request->status;
					$data->save();

				DB::commit();
				return redirect(route('location_list'))->with('successMessage','Location Added Successfully');
      		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('location_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			
			}	    		
		
	  }
	  
	  
	  public function storage_location_list_ajax()
	  {
		 
	      $query = DB::table('tbl_location') 
			 ->select('tbl_location.*');
			 $get_filtered_datas = $query->orderBy('tbl_location.id', 'DESC')->get();

		$stock_requests = [];
		foreach ($get_filtered_datas as $key => $get_filters) {
			$stock_requests[$key]['location_code'] = $get_filters->location_code;
			$stock_requests[$key]['location_name'] = ucfirst($get_filters->location_name);  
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
						<a class="dropdown-item" href="location/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 
 
					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		
		  
			 
   }
 }
