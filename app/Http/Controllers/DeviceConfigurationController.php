<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceConfigurationModel;
use Session;
use DB;

class DeviceConfigurationController extends Controller
 {
   public function save(Request $request)
	{ 
	$data=new DeviceConfigurationModel;
    $get_data=DeviceConfigurationModel::get()->first();
       if($get_data)
	   {
				$data=DeviceConfigurationModel::find($request->updated_id);
				$get_data->synchronize=$request->synchronize;
				$get_data->google_api_key=$request->google_api_key;
				$get_data->gcm_notification=$request->gcm_notification;
				$get_data->pre_sale=$request->pre_sale;
				$get_data->disclaimer=$request->disclaimer;
				$get_data->printer_type=$request->printer_type;
				$get_data->geofence_radius=$request->geofence_radius;
				$get_data->save();
				return redirect(route('device_configuration'))->with('successMessage','Updated Successfully');
		   
		   
	   }
	   else
	   {
		        $data->synchronize=$request->synchronize;
				$data->google_api_key=$request->google_api_key;
				$data->gcm_notification=$request->gcm_notification;
				$data->pre_sale=$request->pre_sale;
				$data->disclaimer=$request->disclaimer;
				$data->printer_type=$request->printer_type;
				$data->geofence_radius=$request->geofence_radius;
				$data->save();
				return redirect(route('device_configuration'))->with('successMessage','Inserted Successfully');
	   }
	  }	
   public function add()
	{ 
	
	$get_data=DB::table('tbl_device_configuration')
    ->select("tbl_device_configuration.*")
	->get()
	->first();
	 $get_data=DeviceConfigurationModel::get()->first();
	
	//dd($get_data);
	
	  return view('System_Configuration.device_configuration',compact('get_data'));
	}
	
	
  }
