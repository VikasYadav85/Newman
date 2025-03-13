<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubRegionTypeModel;
use App\Models\RegionTypeModel;
use Illuminate\Support\Facades\DB;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SubRegionController extends Controller
 {
    public function list()
	 {
		//$get_data = SubRegionTypeModel::all()->sortByDesc('id');
	
		$get_data = DB::table('tbl_sub_region')
		->leftJoin('tbl_region', 'tbl_sub_region.region_id', '=', 'tbl_region.id')
		
		->select('tbl_sub_region.*', 'tbl_region.region_name')
		->orderBy('id', 'DESC')
		->get();
	 
		//$get_data =DB::table('tbl_sub_region')
		//->join('tbl_region','tbl_sub_region.region','=','tbl_region.id')
		//->select('tbl_sub_region.*','tbl_region.region_name')->latest();
		
	
		return view('Parameters_Configuration.sub_region_list',compact('get_data'));
	}
   public function add()
	{ 
	  $result =SubRegionTypeModel::get()->sortByDesc('id')->first();
	  if($result=='')
		{
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->sub_region_code;
		}
	  else
		{
		   $getcode = $result->sub_region_code; 
		   $last_code = ++$getcode;
		} 

		   $region = RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		   return view('Parameters_Configuration.sub_region',compact('region','last_code'));
     }
	public function edit($id)
	 {
		  //$region = RegionTypeModel::all()->sortByDesc('id');
		  $get_data = SubRegionTypeModel::find($id);

		  if (!is_object($get_data)) {
			return redirect(route('subregion_list'))->with('successMessage', "No Record Found");
			  } 

		  $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  $last_code = $get_data->sub_region_code;
		
		  return view('Parameters_Configuration.sub_region',compact('get_data','region','last_code'));
	 }
	public function save(Request $request)
	 {
		 $data=new SubRegionTypeModel;			
		 if($request->updated_id) 
		   {			
				$data = SubRegionTypeModel::find($request->updated_id);
				$data->sub_region_code    = $request->sub_region_code;
				$data->region_id          = $request->region;
				$data->sub_region_name    = $request->sub_region_name;
				$data->updated_user       = Session::get('user_id');
				$data->status             = $request->status;
				$data->save();
				return redirect(route('subregion_list'))->with('successMessage','Sub Region Updated Successfully');		
		   } 
		 else 
		   {	
			DB::beginTransaction();
		    try{	  	
				$data->sub_region_code   = $request->sub_region_code;
				$data->region_id         = $request->region;
				$data->sub_region_name   = $request->sub_region_name;
				$data->created_user      = Session::get('user_id');
				$data->status            = $request->status;
				$data->save();

				DB::commit();
				return redirect(route('subregion_list'))->with('successMessage','Sub Region Added Successfully');
           
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('subregion_list'))->with('alertMessage', "Please Reload The Page And Try Again");  
				 }
				else
				 {
					return redirect(route('subregion_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('subregion_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   }	
	 }
	 
	 public function subregion_list_ajax()
	  { 

	     $query = DB::table('tbl_sub_region')
		->leftJoin('tbl_region', 'tbl_sub_region.region_id', '=', 'tbl_region.id') 
		->select('tbl_sub_region.*', 'tbl_region.region_name');
			$get_filtered_datas = $query->orderBy('tbl_sub_region.id', 'DESC')->get();
			 
					$stock_requests = [];
					foreach ($get_filtered_datas as $key => $get_filters) {
						$stock_requests[$key]['sub_region_code'] = $get_filters->sub_region_code;
						$stock_requests[$key]['sub_region_name'] = ucfirst($get_filters->sub_region_name); // Assuming  
						$stock_requests[$key]['region_name'] = $get_filters->region_name;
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
									<a class="dropdown-item" href="subregion_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
			 
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					



   }
	 
 }
