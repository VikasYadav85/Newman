<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetLocationModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Carbon\Carbon;
use Session;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;


class AssetLocationController extends Controller
{
    //
    public function list(){
        
        $get_data = DB::table('tbl_asset_location')
         ->select('tbl_asset_location.*')->orderBy('id', 'DESC')->get();
        //dd($get_data);
        return view('Field_Services.asset_location_list',compact('get_data'));
    }
	public function location_ajax_list(Request $request)
			{
		     
			$get_data = DB::table('tbl_asset_location')
			->select('tbl_asset_location.*')->get();
			$stock_requests = [];
			foreach ($get_data as $key => $get_filters) {
				$stock_requests[$key]['asset_location_code'] = $get_filters->asset_location_code;
				$stock_requests[$key]['location_name'] = ucfirst($get_filters->location_name); // Assuming  
				 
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
							<a class="dropdown-item" href="asset_location/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
	 
	 
						</ul>
					</div>';
	
	 
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
      
					$data .=  '"id": '. $row->id . ',"location": "'.$row->asset_location_code.'","location_name": "'.ucfirst($row->location_name).'","status": "' .ucfirst($row->status) .'"';

					 
    }
 
    public function add(){
		 
		$result = AssetLocationModel::select('id','asset_location_code')
		->orderByDesc('id')
		->first();

        // $result =AssetLocationModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_location_code;
		  }
		else
		  {
			 $getcode = $result->asset_location_code; 
			 $last_code = ++$getcode; 
		  }
          
		 
	 
        return view('Field_Services.asset_location',compact('last_code'));
    }
 
    public function edit($id){

        $get_data = AssetLocationModel::find($id);
		if (!is_object($get_data)) {
			return redirect(route('asset_location_list'))->with('successMessage', "No Record Found");
			  } 
       
        return view('Field_Services.asset_location',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new AssetLocationModel;           
	   
	   if($request->updated_id)
	    {  
		
			$data = AssetLocationModel::find($request->updated_id);         
			$data->asset_location_code  = $request->asset_location_code;
			$data->location_name        = $request->location_name;
			$data->status               = $request->status;
			$data->company_id           = Session::get('company_id');
			$data->updated_user         = Session::get('user_id');
			$data->save();

		 return redirect(route('asset_location_list'))->with('successMessage','Location Updated Successfully');
	
	   } 
	   else
	       {
			DB::beginTransaction();
			try{

				$data->asset_location_code  = $request->asset_location_code;
				$data->location_name        = $request->location_name;
				$data->status               = $request->status;
				$data->company_id           = Session::get('company_id');
				$data->created_user         = Session::get('user_id');
				$data->save();
 
				DB::commit();
				return redirect(route('asset_location_list'))->with('successMessage','Location Added Successfully');
					
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					
					return redirect(route('asset_location_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
