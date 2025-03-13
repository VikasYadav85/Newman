<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetMaintenanceTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
 
class AssetMaintenanceTypeController extends Controller
{
    // 
    public function list(){
        
        $get_data = DB::table('tbl_maintenance_type')
         ->select('tbl_maintenance_type.*')->orderBy('id', 'DESC')->get();
        // dd($get_data);
        return view('Field_Services.asset_maintenance_type_list',compact('get_data'));
    }
	public function asset_maintenance_type_list_ajax(Request $request)
	 {
			$get_data = DB::table('tbl_maintenance_type')
				->select('tbl_maintenance_type.*')->get();
			$stock_requests = [];
			foreach ($get_data as $key => $get_filters) {
				$stock_requests[$key]['type_code'] = $get_filters->type_code;
				$stock_requests[$key]['type_description'] = ucfirst($get_filters->type_description); // Assuming  
				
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
							<a class="dropdown-item" href="asset_maintenance_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
						</ul>
						</div>';
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
					
     }



    public function add(){

		$result = AssetMaintenanceTypeModel::select('id','type_code')
		->orderByDesc('id')
		->first();

        // $result =AssetMaintenanceTypeModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_maintenance_type_code;
		  }
		else
		  {
			 $getcode = $result->type_code; 
			 $last_code = ++$getcode; 
		  }
           
        return view('Field_Services.asset_maintenance_type',compact('last_code'));
    }
 
    public function edit($id){

        $get_data = AssetMaintenanceTypeModel::find($id);
		if (!is_object($get_data)) {
			return redirect(route('asset_maintenance_type_list'))->with('successMessage', "No Record Found");
			  } 
		  
        return view('Field_Services.asset_maintenance_type',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new AssetMaintenanceTypeModel;           
	   
	   if($request->updated_id)
	   {  
		
			$data = AssetMaintenanceTypeModel::find($request->updated_id);         
			$data->type_code            =$request->type_code;
			$data->type_description     =$request->type_description;
			$data->status              =$request->status;
			$data->company_id          = Session::get('company_id');
			$data->updated_user        = Session::get('user_id');
			$data->save();

		 return redirect(route('asset_maintenance_type_list'))->with('successMessage','Maintenance Type Updated Successfully');
	
	   }
	  else
	    {
			DB::beginTransaction();
			try{  

				$data->type_code            = $request->type_code;
				$data->type_description     = $request->type_description;
				$data->status               = $request->status;
				$data->company_id           = Session::get('company_id');
				$data->created_user         = Session::get('user_id');
				$data->save();
			  
				DB::commit();
				return redirect(route('asset_maintenance_type_list'))->with('successMessage','Maintenance Type Added Successfully');
         
			 }

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_maintenance_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_maintenance_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_maintenance_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
