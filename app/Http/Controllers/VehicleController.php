<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\VehicleModel;
use App\Models\VehicleTypeModel;
use App\Models\ManageCodeModel;
use App\Models\VehicleBrandModel;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use App\Models\LoginDetailsModels;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class VehicleController extends Controller
 { 
   public function list()
    {
		 
		$role=login_role_info(); 
		 
			if($role->is_route_access==1)
		  {
			$get_data = DB::table('tbl_vehicle')
	     	->leftJoin('tbl_warehouse', 'tbl_vehicle.warehouse_id', '=', 'tbl_warehouse.id')
	      	 ->leftJoin('tbl_vehicle_type', 'tbl_vehicle.type', '=', 'tbl_vehicle_type.id')
		    ->select('tbl_vehicle.*', 'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_vehicle_type.vehicle_type_name',
			'tbl_vehicle_type.vehicle_type_code')
			 ->WhereIn('warehouse_id', explode(",",$role->warehouse_id))
		    ->orderBy('id', 'DESC')->get();
		  }
	 
       else{	

		$get_data = DB::table('tbl_vehicle')
		->leftJoin('tbl_warehouse', 'tbl_vehicle.warehouse_id', '=', 'tbl_warehouse.id')
		 ->leftJoin('tbl_vehicle_type', 'tbl_vehicle.type', '=', 'tbl_vehicle_type.id')
		
		->select('tbl_vehicle.*', 'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_vehicle_type.vehicle_type_name','tbl_vehicle_type.vehicle_type_code')
		->orderBy('id', 'DESC')->get();
	   }
		 
	    return view('Master_Configuration.vehicle_list',compact('get_data'));
    }
	
	public function vehicle_list_ajax1(Request $request)
	{ 
	if ($request->ajax()) { 
	$role = login_role_info();
	$current_date=date("Y-m-d");   
	if($role->is_route_access==1)
	{
	$get_data = DB::table('tbl_vehicle')
	  ->leftJoin('tbl_warehouse', 'tbl_vehicle.warehouse_id', '=', 'tbl_warehouse.id')
	  ->leftJoin('tbl_vehicle_type', 'tbl_vehicle.type', '=', 'tbl_vehicle_type.id')
	  ->select('tbl_vehicle.*' ,'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_vehicle_type.vehicle_type_name')
	  ->WhereIn('warehouse_id', explode(",",$role->warehouse_id))  
	   ->orderBy('id', 'DESC')->get();
	}
  
   else{
	   
		$get_data = DB::table('tbl_vehicle')
	   ->leftJoin('tbl_warehouse', 'tbl_vehicle.warehouse_id', '=', 'tbl_warehouse.id')
	   ->leftJoin('tbl_vehicle_type', 'tbl_vehicle.type', '=', 'tbl_vehicle_type.id')
	   ->select('tbl_vehicle.*' ,'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_vehicle_type.vehicle_type_name')	  
	   ->orderBy('id', 'DESC') ->get();
	   
   }
   
	//dd($get_data);
	$array_data=array();
	foreach($get_data as $key=>$row){
	 
		  $array_data[$key]['vehicle']  			= ucfirst($row->vehicle_code).'-'. ucfirst($row->vehicle_number);
		$array_data[$key]['vehicle_type'] 	 	    	= ucfirst($row->vehicle_type_name);
		$array_data[$key]['vehicle_owner'] 	 	        = ucfirst($row->vehicle_owner); 
		$array_data[$key]['warehouse'] 	 	            = ucfirst($row->warehouse_code).'-'. ucfirst($row->warehouse_name); 
		$array_data[$key]['status'] 	 	            = ucfirst($row->status); 
		$array_data[$key]['id']         		        = $row->id;
	} 
	   //dd($row);
 
	return Datatables::of($array_data)
	->addColumn('action', function ($array_data) {
	$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="vehicle_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>   <a class="dropdown-item" href="vehicle/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
	 
	return $edit_button;
	})
	->rawColumns(['action'])
	->make(true);
 
	}	
	 
 }
	
   public function add()
    { 	
	    $result =VehicleModel::get()->sortByDesc('id')->first();
	    if($result=='')
	      {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->vehicle_code;				
			$get_erp_asset_code = ManageCodeModel::where('id', 1)->first();
			$last_code_erp_asset = $get_erp_asset_code->erp_asset_code;
		  }
		else
		  {
			 $getcode = $result->vehicle_code; 
			 $last_code = ++$getcode;			 
			 $get_erp_asset_code = $result->erp_asset_code; 
			 $last_code_erp_asset = ++$get_erp_asset_code;			 
		  }
	
			 $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type', '=', 1);
			 $brand =VehicleBrandModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 $vehicletype =VehicleTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 return view('Master_Configuration.vehicle',compact('warehouse','vehicletype','brand','last_code','last_code_erp_asset'));
     }
	
	public function vehicle_view($id)
     {
		   //$get_data=VehicleModel::find($id);		
		   $get_data = DB::table('tbl_vehicle')
		   ->leftJoin('tbl_warehouse', 'tbl_vehicle.warehouse_id', '=', 'tbl_warehouse.id')
		   ->leftJoin('tbl_vehicle_type', 'tbl_vehicle.type', '=', 'tbl_vehicle_type.id')
		   ->leftJoin('tbl_vehicle_brand', 'tbl_vehicle.brand', '=', 'tbl_vehicle_brand.id')
		 
		   ->select('tbl_vehicle.*', 'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_vehicle_type.vehicle_type_code','tbl_vehicle_type.vehicle_type_name','tbl_vehicle_brand.vehicle_brand_code','tbl_vehicle_brand.vehicle_brand_name')
		   ->where('tbl_vehicle.id', '=', $id)
		   ->first();
		   if (!is_object($get_data)) {
			return redirect(route('vehicle_list'))->with('successMessage', "No Record Found");
	  }  
           return view('Master_Configuration.vehicle_view',compact('get_data'));
     }
	
    public function edit($id)
     {
		  $get_data=VehicleModel::find($id);

		  
		if (!is_object($get_data)) {
			return redirect(route('vehicle_list'))->with('successMessage', "No Record Found");
	  }  
		  $brand =VehicleBrandModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_type', '=', 1);
		  $vehicletype =VehicleTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  $last_code = $get_data->vehicle_code;
		  $last_code_erp_asset=$get_data->erp_asset_code;
		
		  return view('Master_Configuration.vehicle',compact('get_data','warehouse','vehicletype','brand','last_code','last_code_erp_asset'));
     }
	
    public function save(Request $request)
     {	
	// dd($request);
		 $data=new VehicleModel;			
		 if($request->updated_id)
		   {			
				$data = VehicleModel::find($request->updated_id);		
				$data->vehicle_code=$request->vehicle;
				$data->vehicle_number=$request->vehicle_number;
				$data->brand=$request->brand;
				$data->type=$request->type;
				$data->capacity=$request->capacity;
				$data->vehicle_owner=$request->vehicle_owner;
				$data->vehicle_chechis_number=$request->vehicle_chechis_number;
				$data->tank_capacity=$request->tank_capacity;
				$data->vehicle_mileage=$request->vehicle_mileage;
				$data->warehouse_id=$request->warehouse_id;
				$data->erp_asset_code=$request->erp_asset_code;
				$data->company_id= Session::get('company_id');
				$data->updated_user= Session::get('user_id');
				$data->status=$request->status;
				$data->save();
				return redirect(route('vehicle_list'))->with('successMessage','Vehicle Updated Successfully');			
		   }
		 else 
		   {

			DB::beginTransaction();
		    try{

				$data->vehicle_code=$request->vehicle;
				$data->vehicle_number=$request->vehicle_number;
				$data->brand=$request->brand;
				$data->type=$request->type;
				$data->capacity=$request->capacity;
				$data->vehicle_owner=$request->vehicle_owner;
				$data->vehicle_chechis_number=$request->vehicle_chechis_number;
				$data->tank_capacity=$request->tank_capacity;
				$data->vehicle_mileage=$request->vehicle_mileage;
				$data->warehouse_id=$request->warehouse_id;
				$data->erp_asset_code=$request->erp_asset_code;
				$data->company_id= Session::get('company_id');
				$data->created_user= Session::get('user_id');
				$data->status=$request->status;
				$data->save();

				DB::commit();
				return redirect(route('vehicle_list'))->with('successMessage','Vehicle Added Successfully');			
           	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('vehicle_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('vehicle_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('vehicle_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   }	
    	
     }
	 
	 public function get_owner_warehouse_list($vehicle_owner,$warehouse)
	{
		 
		$role=login_role_info();
       
		if($role->is_route_access==1)
		  {
			if($vehicle_owner=='company') {
		    $comapany=WarehouseModel::all()->sortByDesc('id')
			// ->where('warehouse_type','=',0)
			-> whereIn('warehouse_type', ['1', '0', '4'])

			->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id));
			}else{
			$comapany=WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id));
			}
		  }
		else{
			
		if($vehicle_owner=='company')
		
		$comapany=WarehouseModel::get()->sortByDesc('id')->where('warehouse_type','=',0)->where('status', '=', 'active');
		else
			$comapany=WarehouseModel::get()->sortByDesc('id')
			// ->where('warehouse_type','=',1)
			-> whereIn('warehouse_type', ['1', '0', '4'])
			->where('status', '=', 'active');
		}
		?>
		<option  value=""> </option>
		<?php
		
		foreach($comapany as $comapany_name)
	      {
			?>
			<option <?php if($comapany_name->id==$warehouse){ echo "selected"; } ?> value="<?php echo $comapany_name->id ?>"  ><?php echo $comapany_name->warehouse_code.' - '.$comapany_name->warehouse_name ?></option>	
			<?php		
		  }
		  
	}
	// 

	public function get_owner_warehouse_company($vehicle_owner)
	{
	
		if( $vehicle_owner =='company')
		{
		$comapany=WarehouseModel::get()->sortByDesc('id')
		// ->where('warehouse_type','=',0)
		-> whereIn('warehouse_type', ['1', '0', '4'])
		->where('status', '=', 'active');
		}
		else if($vehicle_owner =='distributor') 
		{
			$comapany=WarehouseModel::get()->sortByDesc('id')
		// ->where('warehouse_type','=',0)
		  -> whereIn('warehouse_type', ['1'])
		  ->where('status', '=', 'active');
	
	    	}
    else{
	

		$comapany=WarehouseModel::get()->sortByDesc('id')
		// ->where('warehouse_type','=',0)
		-> whereIn('warehouse_type', ['1', '0', '4'])
		->where('status', '=', 'active');
		// dd($comapany);
          }

		?>
		<option  value=""> </option>
		<?php
		
		foreach($comapany as $comapany_name) 
	      {
			?>
			<option   value="<?php echo $comapany_name->id ?>"  ><?php echo $comapany_name->warehouse_code.' - '.$comapany_name->warehouse_name ?></option>	
			<?php		
		  }
		  
	}

	//  



	// 

	public function get_owner_warehouse_updated_id($vehicle_owner,$updated_id)
	{
		$get_data=VehicleModel::find($updated_id);
		// dd($get_data->warehouse_id);
		if( $vehicle_owner =='company')
		{
		$comapany=WarehouseModel::get()->sortByDesc('id')
		// ->where('warehouse_type','=',0)
		-> whereIn('warehouse_type', ['1', '0', '4'])
		->where('status', '=', 'active');
		}
		else if($vehicle_owner =='distributor') 
		{
			$comapany=WarehouseModel::get()->sortByDesc('id')
		// ->where('warehouse_type','=',0)
		  -> whereIn('warehouse_type', ['1'])
		  ->where('status', '=', 'active');
	
	    	}
    else{
	

		$comapany=WarehouseModel::get()->sortByDesc('id')
		// ->where('warehouse_type','=',0)
		-> whereIn('warehouse_type', ['1', '0', '4'])
		->where('status', '=', 'active');
          }
	

		?>
		<option  value=""> </option>
		<?php
		
		foreach($comapany as $comapany_name) 
	      {
			?>
			<option  <?php if($comapany_name->id==$get_data->warehouse_id){ echo "selected"; } ?>  value="<?php echo $comapany_name->id ?>"  ><?php echo $comapany_name->warehouse_code.' - '.$comapany_name->warehouse_name ?></option>	
			<?php		
		  }
		  
	}

	// 
 }

