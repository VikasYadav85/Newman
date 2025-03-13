<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InspectionTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class InspectionTypeController extends Controller
{
    public function list(){
        
        $get_data = DB::table('tbl_pm_Inspection_type')
         ->select('tbl_pm_Inspection_type.*')->orderBy('id', 'DESC')->get();
        //dd($get_data);
        return view('Field_Services.pm_inspection_type_list',compact('get_data'));
    }
	public function inspection_type_ajax_list(Request $request)
	{
	 

			$get_data = DB::table('tbl_pm_Inspection_type')
			->select('tbl_pm_Inspection_type.*')->get();
		 
    
			 
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['inspection_code'] = $get_filters->inspection_code;
						$stock_requests[$key]['description'] = ucfirst($get_filters->description);   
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
									<a class="dropdown-item" href="add_pm_inspection_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
			                          <a class="dropdown-item" href="pm_inspection_type_view/' . $stock_requests['id'] .'"> <i class="fas fa-eye" aria-hidden="true"> View</i> </a>
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					
    }
	public function add(){

		$result = InspectionTypeModel::select('id','inspection_code')
		->orderByDesc('id')
		->first();

        // $result =InspectionTypeModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->inspection_code;
		  }
		else
		  {
			 $getcode = $result->inspection_code; 
			 $last_code = ++$getcode; 
		  }
          
       
        return view('Field_Services.add_pm_inspection_type',compact('last_code'));
    }
	
	public function save(Request $request){

	   $data=new InspectionTypeModel;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = InspectionTypeModel::find($request->updated_id);         
		  $data->inspection_code      =$request->inspection_code;
		  $data->description          =$request->description;
		  $data->status               =$request->status;
		  $data->company_id           = Session::get('company_id');
		  $data->updated_user         = Session::get('user_id');
		  $data->save();

		 return redirect(route('pm_inspection_type_list'))->with('successMessage','PM Inspection Type Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{

			   $data->inspection_code      =$request->inspection_code;
			   $data->description          =$request->description;
			   $data->status               =$request->status;
			   $data->company_id           = Session::get('company_id');
			   $data->created_user         = Session::get('user_id');
			   $data->save(); 
			 
			   DB::commit();
			   return redirect(route('pm_inspection_type_list'))->with('successMessage','PM Inspection Type Added Successfully');
           
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('pm_inspection_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('pm_inspection_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('pm_inspection_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }
	public function edit($id){

        $get_data = InspectionTypeModel::find($id);
		if (!is_object($get_data)) {
			return redirect(route('pm_inspection_type_list'))->with('successMessage', "No Record Found");
			  } 
       
        return view('Field_Services.add_pm_inspection_type',compact('get_data'));
    }
	public function view($id){

        $get_data = InspectionTypeModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('pm_inspection_type_list'))->with('successMessage', "No Record Found");
			  } 
       
        return view('Field_Services.pm_inspection_type_view',compact('get_data'));
    }
}
