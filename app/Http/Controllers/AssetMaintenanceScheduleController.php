<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetMaintenanceScheduleModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;


class AssetMaintenanceScheduleController extends Controller
{
    // 
    public function list(){
        
        $get_data = DB::table('tbl_asset_maintenance_schedule')
         ->select('tbl_asset_maintenance_schedule.*')->orderBy('id', 'DESC')->get();
        // dd($get_data);
        return view('Field_Services.asset_maintenance_schedule_list',compact('get_data'));
    }
	public function asset_maintenance_schedule_list_ajax(Request $request)
			{
		    

			$get_data = DB::table('tbl_asset_maintenance_schedule')
			            ->select('tbl_asset_maintenance_schedule.*')->get();
	 
					$stock_requests = [];
		foreach ($get_data as $key => $get_filters) {
			$stock_requests[$key]['schedule_code'] = $get_filters->schedule_code;
			$stock_requests[$key]['material_type'] = ucfirst($get_filters->schedule_description==0 ? 'Daily':($get_filters->schedule_description==1 ? 'Weekly':($get_filters->schedule_description==2 ? 'Monthly':($get_filters->schedule_description==3 ? 'Quarterly':($get_filters->schedule_description==4 ? 'Bi-Yearly':($get_filters->schedule_description==5 ? 'Anually':'')))))); // Assuming  
		 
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
						<a class="dropdown-item" href="asset_maintenance_schedule/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 
 
					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		 		 
    }

    public function add(){

		$result = AssetMaintenanceScheduleModel::select('id','schedule_code')
		->orderByDesc('id')
		->first();

        // $result =AssetMaintenanceScheduleModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_maintenance_schedule_code;
		  }
		else
		  {
			 $getcode = $result->schedule_code; 
			 $last_code = ++$getcode; 
		  }
           
        return view('Field_Services.asset_maintenance_schedule',compact('last_code'));
    }
 
    public function edit($id){

        $get_data = AssetMaintenanceScheduleModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('asset_maintenance_schedule_list'))->with('successMessage', "No Record Found");
			  } 

        return view('Field_Services.asset_maintenance_schedule',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new AssetMaintenanceScheduleModel;           
	   
	   if($request->updated_id)
	   {  
		
			$data = AssetMaintenanceScheduleModel::find($request->updated_id);         
			$data->schedule_code         = $request->schedule_code;
			$data->schedule_description  = $request->schedule_description;
			$data->status                = $request->status;
			$data->company_id            = Session::get('company_id');
			$data->updated_user          = Session::get('user_id');
			$data->save();

		 return redirect(route('asset_maintenance_schedule_list'))->with('successMessage','Maintenance Schedule Updated Successfully');
	
	   }
	  else
	   {
			DB::beginTransaction();
			try{    
				$data->schedule_code        = $request->schedule_code;
				$data->schedule_description = $request->schedule_description;
				$data->status               = $request->status;
				$data->company_id           = Session::get('company_id');
				$data->created_user         = Session::get('user_id');
				$data->save();
			 
			DB::commit();
			return redirect(route('asset_maintenance_schedule_list'))->with('successMessage','Maintenance Schedule Added Successfully');
            			
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_maintenance_schedule_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_maintenance_schedule_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_maintenance_schedule_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
