<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceEnrollmentModel;
use App\Models\ManageCodeModel;
use Session;
use DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class DeviceEnrollmentController extends Controller
{
   public function list()
   {
	   
	    $get_data = DeviceEnrollmentModel::all()->sortByDesc('id');
		//dd($get_data);
	  return view('Device_Management.device_enrollment_list',compact('get_data'));
   }
   
   public function save(Request $request)
   {
	 //dd($request);
	 $data=new DeviceEnrollmentModel;

			if($request->updated_id) 
			{
			$data = DeviceEnrollmentModel::find($request->updated_id);		
	        $data->device_code=            $request->device_code;
			$data->device_name=            $request->device_name;
			$data->device_discription=     $request->device_discription;
			$data->brand=                  $request->brand;
			$data->operating_sys=          $request->operating_sys;
			$data->imei_1=                 $request->imei_1;
			$data->imei_2=                 $request->imei_2;
			$data->serial_num=             $request->serial_num;
			$data->status=                 $request->status;
			$data->company_id   = Session::get('company_id');
			$data->updated_user = Session::get('user_id');
			$data->save(); 
			return redirect(route('device_enrollment_list'))->with('successMessage','Device Updated Successfully');
			
			}
	 else
	 {
		DB::beginTransaction();
		try{
	       $data=new DeviceEnrollmentModel;
	   
	        $data->device_code=            $request->device_code;
			$data->device_name=            $request->device_name;
			$data->device_discription=     $request->device_discription;
			$data->brand=                  $request->brand;
			$data->operating_sys=          $request->operating_sys;
			$data->imei_1=                 $request->imei_1;
			$data->imei_2=                 $request->imei_2;
			$data->serial_num=             $request->serial_num;
			$data->status=                 $request->status;
			$data->company_id   = Session::get('company_id');
			$data->created_user = Session::get('user_id');
			$data->save(); 

			DB::commit();
			return redirect(route('device_enrollment_list'))->with('successMessage','Device Added Successfully');
            		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('device_enrollment_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('device_enrollment_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('device_enrollment_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

   }
   }
   public function add()
   {
	   
	   $user_id=Session::get('user_id');	  
		$result = DB::table('tbl_device_enrollment')
		 ->select('tbl_device_enrollment.device_code')->get()->last();
 
		if($result=='')
		  {
			  
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->device_enrollment_code;
		  }
		else
		  {
			$getcode = $result->device_code;
			
			 $last_code = ++$getcode;
			 
		  }//DD($last_code);
       
			
	
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			
			return view('Device_Management.device_enrollment',compact('last_code','login_user'));
 
	 }
	    
	public function view($id)
	{
		
		$get_data=DB::table('tbl_device_enrollment')
		->select('tbl_device_enrollment.*')
		->where('tbl_device_enrollment.id','=',$id)
		->get()
		->all();
	
		if($get_data==null)
		{
			return redirect(route('device_enrollment_list'))->with('successMessage', "No Record Found");

		}
		return view('Device_Management.device_enrollment_view',compact('get_data'));
	}
	
   public function edit($id)
	{
		
		$get_data=DeviceEnrollmentModel::find($id);
	
		if (!is_object($get_data)) {
			return redirect(route('device_enrollment_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->device_code;
		return view('Device_Management.device_enrollment',compact('get_data','last_code'));
	} 
	
	public function device_enrollment_list_ajax(Request $request)
	{
	  ini_set('memory_limit',-1);
		  
	  if ($request->ajax())
	   {
		   
		   $get_data = DB::table('tbl_device_enrollment')
				   ->select('tbl_device_enrollment.*')
				   ->orderBy('id', 'DESC')
				   ->get();
		  
	   $warehouse_stock=array();
	   foreach($get_data as $key=>$get_filter)
		{
			 $warehouse_stock[$key]['device']        = $get_filter->device_code .'-'. $get_filter->device_name;
			 $warehouse_stock[$key]['brand']         = $get_filter->brand;
			 $warehouse_stock[$key]['operating_sys'] = $get_filter->operating_sys;
			 $warehouse_stock[$key]['imei_1']        = $get_filter->imei_1;
			 $warehouse_stock[$key]['serial_num']    = $get_filter->serial_num;
			 $warehouse_stock[$key]['status']        = $get_filter->status;
			 $warehouse_stock[$key]['id']            = $get_filter->id;

	   }  
	 return Datatables::of($warehouse_stock)
		 ->addColumn('action', function ($warehouse_stock) {
			 $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="device_enrollment/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="device_enrollment_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
			 
			 return $edit_button;  
		 })
	 ->rawColumns(['action'])
	 ->make(true);
	 }
 }

	
}
