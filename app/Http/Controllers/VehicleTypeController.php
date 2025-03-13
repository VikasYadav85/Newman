<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\VehicleTypeModel; 
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class VehicleTypeController extends Controller 
 {
   public function list()
    {		
		$get_data = VehicleTypeModel::all()->sortByDesc('id'); 
		return view('System_Configuration.vehicle_type_list',compact('get_data'));
    }
	
   public function add()
    { 
	  $result =VehicleTypeModel::get()->sortByDesc('id')->first();
	  if($result=='')
		{
		  $getcode = ManageCodeModel::where('id', 1)->first();
		  $last_code = $getcode->vehicle_type_code;
		}
	  else
		   {
			 $getcode = $result->vehicle_type_code; 
			 $last_code = ++$getcode; 
		   }  
      return view('System_Configuration.vehicle_type',compact('last_code'));
    }
	
   public function edit($id)
	{
		$get_data=VehicleTypeModel::find($id);


		if (!is_object($get_data)) {
			return redirect(route('vehicle_type_list'))->with('successMessage', "No Record Found");
			  } 

		$last_code = $get_data->vehicle_type_code;

		return view('System_Configuration.vehicle_type',compact('get_data','last_code'));
	}
	
   public function save(Request $request)
	{	
		$data=new VehicleTypeModel;		
		if($request->updated_id) 
		  {
			$data = VehicleTypeModel::find($request->updated_id);
			$data->vehicle_type_code  = $request->vehicle_type_code;
			$data->vehicle_type_name  = $request->vehicle_type_name;
			$data->updated_user       = Session::get('user_id');
			$data->status             = $request->status;
			$data->save();
			return redirect(route('vehicle_type_list'))->with('successMessage','Vehicle Type Updated Successfully');		
		  }
		  else{	
			DB::beginTransaction();
			try{

				 $data->vehicle_type_code  = $request->vehicle_type_code;
				 $data->vehicle_type_name  = $request->vehicle_type_name;
				 $data->created_user       = Session::get('user_id');
				 $data->status             = $request->status;
				 $data->save();

				 DB::commit();
				 return redirect(route('vehicle_type_list'))->with('successMessage','Vehicle Type Added Successfully');		
           
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('vehicle_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('vehicle_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('vehicle_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

	   }	   			
    }
	public function vehicle_list_ajax(Request $request)
	{ 
		ini_set('memory_limit',-1);
			
		if ($request->ajax())  
		 {
			  
			 $get_data = DB::table('tbl_vehicle_type') 
				->select('tbl_vehicle_type.*')
				->orderBy('id', 'DESC')
				->get();
			
			$warehouse_stock=array();
			foreach($get_data as $key=>$get_filter)
			 {
					 
				$warehouse_stock[$key]['vehicle_type_code']  = $get_filter->vehicle_type_code;
				$warehouse_stock[$key]['vehicle_type_name']  = $get_filter->vehicle_type_name;
			    $warehouse_stock[$key]['status']             = $get_filter->status;
				$warehouse_stock[$key]['id']                 = $get_filter->id;

			 }  
			return Datatables::of($warehouse_stock)
			->addColumn('action', function ($warehouse_stock) {
				$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="vehicle_type/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
				  
				return $edit_button;  
			})
		  ->rawColumns(['action'])
		  ->make(true);
	   }
   }

 }
