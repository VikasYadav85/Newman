<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UnitOfMeasurementModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class UnitOfMeasurementController extends Controller
 {
   public function list()
	{
	
		$get_data = UnitOfMeasurementModel::all()->sortByDesc('id');
	
		return view('Parameters_Configuration.unit_of_measurement_list',compact('get_data'));
	}
	
 public function add() 
	{ 
		$result =UnitOfMeasurementModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->uom_code;			
		  }
		else
		  {
		 	$getcode = $result->uom_code; 
			$last_code = ++$getcode;
		  }
		return view('Parameters_Configuration.unit_of_measurement',compact('last_code'));
	 }

	public function edit($id)
	 {
		 $get_data=UnitOfMeasurementModel::find($id);
		 if (!is_object($get_data)) {
			return redirect(route('unit_of_measurement_list'))->with('successMessage', "No Record Found");
			  } 

		 $last_code = $get_data->uom_code;
		 return view('Parameters_Configuration.unit_of_measurement',compact('get_data','last_code'));
	 }
	
	public function save(Request $request)
	 {	
	   $data=new UnitOfMeasurementModel;
				
	   if($request->updated_id) 
		 {
					$data = UnitOfMeasurementModel::find($request->updated_id);
					$data->uom_code      = $request->uom_code;
					$data->uom_name      = $request->uom_name;
					$data->uom_type      = $request->uom_type;
					$data->unit_notation = $request->unit_notation;
					$data->updated_user  = Session::get('user_id');
					$data->status        = $request->status;
					$data->save();
					return redirect(route('unit_of_measurement_list'))->with('successMessage','UOM  Updated Successfully');
				
		 }
		else 
		 {
				DB::beginTransaction();
		       try{
					$data->uom_code       = $request->uom_code;
					$data->uom_name       = $request->uom_name;
					$data->unit_notation  = $request->unit_notation;
					$data->uom_type       = $request->uom_type;
					$data->created_user   = Session::get('user_id');
					$data->status         = $request->status;
					$data->save();

				DB::commit();
				return redirect(route('unit_of_measurement_list'))->with('successMessage','UOM  Added Successfully');
           
			 }

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('unit_of_measurement_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('unit_of_measurement_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('unit_of_measurement_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

				
			 }	
    	
     }
	 public function uom_list_ajax()
	  {
	 
   
	      $query = DB::table('tbl_unit_of_measurement')
			 
			->select('tbl_unit_of_measurement.*');
			$get_filtered_datas = $query->orderBy('tbl_unit_of_measurement.id', 'DESC')->get();

 
		$stock_requests = [];
		foreach ($get_filtered_datas as $key => $get_filters) {


			if($get_filters->uom_type==1)
			{
				$reson_type='Base Quantity';
			}
			else if($get_filters->uom_type==2)
			{
				$reson_type='Alt Quantity';
			}
			$stock_requests[$key]['uom_code'] = $get_filters->uom_code;
			$stock_requests[$key]['uom_name'] = ucfirst($get_filters->uom_name); // Assuming  
			$stock_requests[$key]['unit_notation'] = $get_filters->unit_notation;
			$stock_requests[$key]['reson_type'] = $reson_type;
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
						<a class="dropdown-item" href="unit_of_measurement/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 
 
					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		

		  

				 
   }

 }
