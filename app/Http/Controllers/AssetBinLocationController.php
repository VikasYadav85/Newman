<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetBinLocationModel;
use App\Models\ManageCodeModel;
use App\Models\AssetLocationModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;


class AssetBinLocationController extends Controller
{
    // 
    public function list(){
        
        $get_data = DB::table('tbl_bin_location')
		->leftjoin('tbl_asset_location','tbl_bin_location.location_id','=','tbl_asset_location.id')
         ->select('tbl_bin_location.*','tbl_asset_location.location_name')->get();
          //dd($get_data);
        return view('Field_Services.asset_bin_location_list',compact('get_data'));
    }
	public function asset_bin_type_list_ajax(Request $request)
	 {
		   $get_data = DB::table('tbl_bin_location')
			  ->leftjoin('tbl_asset_location','tbl_bin_location.location_id','=','tbl_asset_location.id')
			  ->select('tbl_bin_location.*','tbl_asset_location.location_name')->get();
			  
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['bin_code'] = $get_filters->bin_code;
						$stock_requests[$key]['bin_description'] = ucfirst($get_filters->bin_description); // Assuming  
						$stock_requests[$key]['location_name'] = $get_filters->location_name;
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
									<a class="dropdown-item" href="asset_bin_location/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
			 
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);	
     }


    public function add(){
		 
		$result = AssetBinLocationModel::select('id','bin_code')
		->orderByDesc('id')
		->first();

        // $result =AssetBinLocationModel::get()->sortByDesc('id')->first();
        $data =DB::table('tbl_asset_location') 
		->select('tbl_asset_location.*')
		->where('tbl_asset_location.status','active')
		->orderBy('id','desc')
		->get()->all(); 
		//dd($data );
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_bin_location_code;
		  }
		else
		  {
			 $getcode = $result->bin_code; 
			 $last_code = ++$getcode; 
		  }
           
        return view('Field_Services.asset_bin_location',compact('last_code','data'));
    }
 
    public function edit($id){

        $get_data = AssetBinLocationModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('asset_bin_location_list'))->with('successMessage', "No Record Found");
			  } 
		 //$data =AssetLocationModel::get(); 
		 $data=DB::table('tbl_asset_location') 
		   ->select('tbl_asset_location.*')->get()->all(); 
        return view('Field_Services.asset_bin_location',compact('get_data','data'));
    }

    public function save(Request $request){

	   $data=new AssetBinLocationModel;           
	  
	   if($request->updated_id) 
	   {  
		
		 $data = AssetBinLocationModel::find($request->updated_id);         
		 $data->bin_code          =$request->bin_code;
		 $data->bin_description   =$request->bin_description;
		 $data->location_id       =$request->location_id;
		 $data->status            =$request->status;
		 $data->company_id        = Session::get('company_id');
         $data->updated_user      = Session::get('user_id');
         $data->save();

		 return redirect(route('asset_bin_location_list'))->with('successMessage','Asset Bin Location Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{    
				$data->bin_code          = $request->bin_code;
				$data->bin_description   = $request->bin_description;
				$data->location_id       = $request->location_id;
				$data->status            = $request->status;
				$data->company_id        = Session::get('company_id');
				$data->created_user      = Session::get('user_id');
				$data->save();  
			  
				DB::commit();
				return redirect(route('asset_bin_location_list'))->with('successMessage','Asset Bin Location Added Successfully');
							
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_bin_location_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_bin_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_bin_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
