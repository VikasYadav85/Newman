<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\VehicleBrandModel;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;


class VehicleBrandController extends Controller
 {
   public function list()
    {		
		$get_data = VehicleBrandModel::all()->sortByDesc('id');
		
		return view('Parameters_Configuration.vehicle_brand_list',compact('get_data'));
    }
	
   public function add()
    {  
	   $result =VehicleBrandModel::get()->sortByDesc('id')->first();
	   if($result=='')
		 {
			$getcode = ManageCodeModel::where('id', 1)->first();
		 	$last_code = $getcode->vehicle_brand_code;
		 }
	   else
		   {
			 $getcode = $result->vehicle_brand_code; 
			 $last_code = ++$getcode; 
		   } 
       return view('Parameters_Configuration.vehicle_brand',compact('last_code'));
    }
	
   public function edit($id)
    {
	   $get_data=VehicleBrandModel::find($id);


	   if (!is_object($get_data)) {
		return redirect(route('vehicle_brand_list'))->with('successMessage', "No Record Found");
		  } 
	   $last_code = $get_data->vehicle_brand_code;

	   return view('Parameters_Configuration.vehicle_brand',compact('get_data','last_code'));
    }
	
   public function save(Request $request)
    {		
	   $data=new VehicleBrandModel;		
	   if($request->updated_id) 
		 {
			$data = VehicleBrandModel::find($request->updated_id);
			$data->vehicle_brand_code  = $request->vehicle_brand_code;
			$data->vehicle_brand_name  = $request->vehicle_brand_name;
			$data->updated_user        = Session::get('user_id');
			$data->status              = $request->status;
			$data->save();
			return redirect(route('vehicle_brand_list'))->with('successMessage','Vehicle Brand  Updated Successfully');
				
		 } 
		 else 
			 {
				DB::beginTransaction();
		      try{
				$data->vehicle_brand_code  = $request->vehicle_brand_code;
				$data->vehicle_brand_name  = $request->vehicle_brand_name;
				$data->created_user        = Session::get('user_id');
				$data->status              = $request->status;
				$data->save();

				DB::commit();
				return redirect(route('vehicle_brand_list'))->with('successMessage',' Vehicle Brand Added Successfully');
       
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('vehicle_brand_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('vehicle_brand_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('vehicle_brand_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			 } 
     }
	 
	 public function vehicle_brand_list_ajax(Request $request)
	 { 
		 ini_set('memory_limit',-1);
				 
		 if ($request->ajax())
		 {
			 
			 $get_data = DB::table('tbl_vehicle_brand')
				 ->select('tbl_vehicle_brand.*')
				 ->orderBy('id', 'DESC')
				 ->get(); 
			 
		 $warehouse_stock=array();
		 foreach($get_data as $key=>$get_filter)
		  {
			  
			 $warehouse_stock[$key]['vehicle_brand_code']  = $get_filter->vehicle_brand_code;
			 $warehouse_stock[$key]['vehicle_brand_name']  = $get_filter->vehicle_brand_name;
			 $warehouse_stock[$key]['status']              = $get_filter->status;
			 $warehouse_stock[$key]['id']                  = $get_filter->id;

		  }  
	 return Datatables::of($warehouse_stock)
		 ->addColumn('action', function ($warehouse_stock) {
			 $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="vehicle_brand_type/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
			 
			 return $edit_button;  
		 })
	 ->rawColumns(['action'])
	 ->make(true);
	 }	
	 }

	 
 }
