<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class RegionController extends Controller
 {   
   public function list()
    {		
		$get_data = RegionTypeModel::all()->sortByDesc('id');		
		 		
		return view('Parameters_Configuration.region_list',compact('get_data'));
    }
   public function add()
    { 
		$result =RegionTypeModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->region_code;
		  }
	    else
		  {
		    $getcode = $result->region_code; 
		    $last_code = ++$getcode;
		  } 
			return view('Parameters_Configuration.region',compact('last_code'));
	 }
	 
	
    public function edit($id)
	 {
		$get_data=RegionTypeModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('region_list'))->with('successMessage', "No Record Found");
			  } 

		 $last_code = $get_data->region_code;		
		return view('Parameters_Configuration.region',compact('get_data','last_code'));
	 }
	
	public function save(Request $request)
	 {		
		 $data=new RegionTypeModel;			
		 if($request->updated_id) 
		   {			
				$data = RegionTypeModel::find($request->updated_id);			
				$data->region_code   = $request->region_code;
				$data->region_name   = $request->region_name;
				$data->updated_user  = Session::get('user_id');
				$data->company_id    = Session::get('company_id');
				$data->status        = $request->status;
				$data->save();
				return redirect(route('region_list'))->with('successMessage','Region Updated Successfully');
		    } 
		
		  else 
		    {
				DB::beginTransaction();
				try{

				$data->region_code   = $request->region_code;
				$data->region_name   = $request->region_name;
				$data->created_user  = Session::get('user_id');
				$data->company_id    = Session::get('company_id');
				$data->status        = $request->status;
				$data->save();

				DB::commit();
				return redirect(route('region_list'))->with('successMessage','Region Added Successfully');
            
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('region_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('region_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('region_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			}	 
      }
	  
	  public function region_list_ajax()
	  { 
	     
	      $query = DB::table('tbl_region')
			->select('tbl_region.*');
			$get_filtered_datas = $query->orderBy('tbl_region.id', 'DESC')->get();

 
		 
			$stock_requests = [];
			foreach ($get_filtered_datas as $key => $get_filters) {
				$stock_requests[$key]['region_code'] = $get_filters->region_code;
				$stock_requests[$key]['region_name'] = ucfirst($get_filters->region_name);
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
							<a class="dropdown-item" href="region_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
	 
	 
						</ul>
					</div>';
	
	 
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
			
		  
				 
   }

	
 }
