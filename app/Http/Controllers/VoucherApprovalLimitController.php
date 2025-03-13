<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\VehicleTypeModel;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;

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
		$last_code = $get_data->vehicle_type_code;

		return view('System_Configuration.vehicle_type',compact('get_data','last_code'));
	}
	
   public function save(Request $request)
	{	
		$data=new VehicleTypeModel;		
		if($request->updated_id) 
		  {
			$data = VehicleTypeModel::find($request->updated_id);
			$data->vehicle_type_code=$request->vehicle_type_code;
			$data->vehicle_type_name=$request->vehicle_type_name;
			$data->updated_user= Session::get('user_id');
			$data->status=$request->status;
			$data->save();
			return redirect(route('vehicle_type_list'))->with('successMessage','Vehicle Type Updated Successfully');		
		  }else{			
				 $data->vehicle_type_code=$request->vehicle_type_code;
				 $data->vehicle_type_name=$request->vehicle_type_name;
				 $data->created_user= Session::get('user_id');
				 $data->status=$request->status;
				 $data->save();
				 return redirect(route('vehicle_type_list'))->with('successMessage','Vehicle Type Added Successfully');		
			  }	   			
    }
	 public function vehicle_list_ajax()
	  { 
	    	header('Content-Type: application/json'); 
		
			$page = $_GET['page'];
			
		if(isset($_GET['limit'])){
				$limit = $_GET['limit'];
			}       
			else{
				$limit = 10;
			}
			  
          $totalCount = 0;
			$start = $page * $limit;
			
			$filter = '';
  
			if(isset($_GET['filter'])){
			  $_filter = urldecode($_GET['filter']);	
			  $_filter = json_decode($_filter);
			  
			  $filterdata = $_filter[0]->value;
			}  else  {
				$filterdata = '';
			}
   
	      $get_data = DB::table('tbl_vehicle_type') 
			->select('tbl_vehicle_type.*')
			->where(function($query) use ($filterdata) {
                $query->where('vehicle_type_code', 'like', '%' . $filterdata . '%')
				->orWhere('vehicle_type_name', 'like', '%' . $filterdata . '%') 
				->orWhere('status', 'like', '%' . $filterdata . '%') ;
            })
			 ->orderBy('id', 'DESC')
			->take($limit)->skip($start)->get();
	    
			$responce="";
			
		       $data = '[ ';
  
				foreach($get_data as $row){
 
					$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"vehicle_type_code": "'.ucfirst($row->vehicle_type_code).'","vehicle_type_name":"'.ucfirst($row->vehicle_type_name).'","status":"'.ucfirst($row->status).'"';

					$data .= '},';
					 
				  }
				  
				$data = substr($data, 0, -1);
        
			 $totalCount =  DB::table('tbl_vehicle_type')->count();
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				   
				echo $responce;	
   }

 }
