<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UnitOfConversionModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class UnitConversionController extends Controller
 {
    public function list()
     {
		//$get_data = UnitOfConversionModel::all()->sortByDesc('id');
		$get_data = DB::table('tbl_unit_of_conversion')
		->leftJoin('tbl_unit_of_measurement', 'tbl_unit_of_conversion.uom_id', '=', 'tbl_unit_of_measurement.id')
		
		->select('tbl_unit_of_conversion.*', 'tbl_unit_of_measurement.uom_name')
		->orderBy('id', 'DESC')
		->get();
		//dd($get_data);

        return view('Parameters_Configuration.unit_conversion_list',compact('get_data'));
     }
    public function add()
	 {
		$result =UnitOfConversionModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->conversion_code;
			 
		   }
		 else
		   {
			 $getcode = $result->conversion_code; 
			 $last_code = ++$getcode;
		   }
		 $uom_name = UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 return view('Parameters_Configuration.unit_conversion',compact('last_code','uom_name'));
		
     }
    public function edit($id)
     {		
		$get_data=UnitOfConversionModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('unit_conversion_list'))->with('successMessage', "No Record Found");
			  } 
		  
		$uom_name = UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$last_code = $get_data->conversion_code;
		
		return view('Parameters_Configuration.unit_conversion',compact('get_data','last_code','uom_name'));		
     }
    public function save(Request $request)
     {   
	   $data=new UnitOfConversionModel;           
	   if($request->updated_id) 
		 {           
				$data = UnitOfConversionModel::find($request->updated_id);
				$data->conversion_code   = $request->conversion_code;
				$data->uom_id            = $request->uom_name;
				$data->alternate_unit    = $request->alternate_unit;
				$data->conversion        = $request->conversion;
				$data->updated_user      = Session::get('user_id');
				$data->status            = $request->status;
				$data->save();
			 return redirect(route('unit_conversion_list'))->with('successMessage','UnitConversion Updated Successfully');
		
		 } 
	   else 
		 {     
			DB::beginTransaction();
		    try{
  
				$data->conversion_code  = $request->conversion_code;
				$data->uom_id           = $request->uom_name;
				$data->alternate_unit   = $request->alternate_unit;
				$data->conversion       = $request->conversion;
				$data->created_user     = Session::get('user_id');
				$data->status           = $request->status;
				$data->save();
            

			 DB::commit();
			 return redirect(route('unit_conversion_list'))->with('successMessage','UnitConversion  Added Successfully');
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('unit_conversion_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('unit_conversion_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('unit_conversion_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		 }           
         
     }  
	 
	 public function unit_conversion_list_ajax1()
	 {
		
	
	   
	
		 $query = DB::table('tbl_unit_of_conversion') 
			->leftJoin('tbl_unit_of_measurement', 'tbl_unit_of_conversion.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_unit_of_conversion.*', 'tbl_unit_of_measurement.uom_name');
			$get_filtered_datas = $query->orderBy('tbl_unit_of_conversion.id', 'DESC')->get();


		
			$stock_requests = [];
			foreach ($get_filtered_datas as $key => $get_filters) {
				$stock_requests[$key]['conversion_code'] = $get_filters->conversion_code;
				$stock_requests[$key]['uom_name'] = ucfirst($get_filters->uom_name); // Assuming  
				$stock_requests[$key]['alternate_unit'] = $get_filters->alternate_unit;
				$stock_requests[$key]['conversion'] = $get_filters->conversion;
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
							<a class="dropdown-item" href="unit_conversion/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
	 
	 
						</ul>
					</div>';
	
	 
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
			
			 

				
  }
	 
    
 }
