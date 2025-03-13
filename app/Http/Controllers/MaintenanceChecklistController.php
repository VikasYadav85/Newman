<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\ManageCodeModel;
use App\Models\MaintenanceChecklistModel; 
use DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class MaintenanceChecklistController extends Controller
{
    //
	   public function list()
    {   
		return view('Field_Services.maintenance_checklist_list');
     } 
	     public function add()
	 {    
	    $result = DB::table('tbl_maintenance_checklist')->select('tbl_maintenance_checklist.checklist_code','tbl_maintenance_checklist.id')->get()->last();
 
		if($result=='')
		  { 
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->maintenance_checklist_code; 
		  }
		else
		  {
			$getcode = $result->checklist_code; 
			 $last_code = ++$getcode; 
		  } //dd($last_code);
       
		$get_data=DB::table('tbl_maintenance_type')->select('tbl_maintenance_type.*')->where('tbl_maintenance_type.status','active')->OrderByDesc('id')->get();
	   //dd($get_data); 
		  return view('Field_Services.maintenance_checklist',compact('get_data','last_code'));  
     }
	   
	 public function save(Request $request)
	   {   
          
	 	$data=new MaintenanceChecklistModel;
		  if($request->updated_id) 
			{
				$data = MaintenanceChecklistModel::find($request->updated_id); 
				$data->checklist_discription  = $request->checklist_discription;
				$data->maintenance_type_id    = $request->maintenance_type_id;  
				$data->status                 = $request->status;
				$data->company_id             = Session::get('company_id');
				$data->updated_user           = Session::get('user_id');
				$data->save();  
				return redirect(route('maintenance_checklist_list'))->with('successMessage','Maintenance Checklist Updated Successfully'); 
			}
		  else  
		   {
			DB::beginTransaction();
		    try{

				$data->checklist_code          = $request->checklist_code;
				$data->checklist_discription   = $request->checklist_discription;
				$data->maintenance_type_id     = $request->maintenance_type_id;  
				$data->status                  = $request->status;
				$data->company_id              = Session::get('company_id');
				$data->created_user            = Session::get('user_id');
				$data->save(); 
				
				DB::commit();
				return redirect(route('maintenance_checklist_list'))->with('successMessage','Maintenance Checklist Save Successfully');
							
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('maintenance_checklist_list'))->with('alertMessage', "Please Reload The Page And Try Again");
				 }
				else
				 {
					return redirect(route('maintenance_checklist_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('maintenance_checklist_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
 
     }
	}
	 
	/*  public function view($id)
	 {
		 
	$get_data=DB::table('tbl_assets_category')
	->leftjoin('tbl_asset_class','tbl_assets_category.asset_class_id','=','tbl_asset_class.id') 
	->select('tbl_assets_category.*','tbl_asset_class.asset_class_name',) 
	->where('tbl_assets_category.id','=',$id)->get();
		 // dd($get_data); 
		return view( 'Field_Services.assets_category_view' ,compact('get_data'));
	 } */
	  
	  public function edit($id)
	 {
	    $get_data = MaintenanceChecklistModel::find($id); 
		if (!is_object($get_data)) {
			return redirect(route('maintenance_checklist_list'))->with('successMessage', "No Record Found");
			} 
	   // $get_data1  = MaintenanceChecklistModel::get() ;  
		  $asset_class =DB::table('tbl_maintenance_type')->select('tbl_maintenance_type.*')->get()->all();
		 // dd($get_data);
		return view('Field_Services.maintenance_checklist',compact('get_data','asset_class'));
	 } 
	 
	 public function maintenance_checklist_list_ajax() 
	  { 
	    	 
	      $get_data=DB::table('tbl_maintenance_checklist')
	      ->leftjoin('tbl_maintenance_type','tbl_maintenance_checklist.maintenance_type_id','=','tbl_maintenance_type.id') 
	       ->select('tbl_maintenance_checklist.*','tbl_maintenance_type.type_code' ,'tbl_maintenance_type.type_description' )->get();
	      
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['checklist_code'] = $get_filters->checklist_code;
						$stock_requests[$key]['checklist_discription'] = ucfirst($get_filters->checklist_discription); // Assuming  
						$stock_requests[$key]['type_code'] = $get_filters->type_code .''.$get_filters->type_description;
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
								 
			 <a class="dropdown-item" href="add_maintenance_checklist/' . $stock_requests['id'] .'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>  <a class="dropdown-item" href="maintenance_checklist_del/' . $stock_requests['id'] .'"><i class="fas fa-trash" aria-hidden="true"> Delete</i> </a> 
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
   }

	 public function del($id){
		 $del= MaintenanceChecklistModel::find($id)->delete(); 
		 return redirect(route('maintenance_checklist_list'))->with('successMessage','Maintenance Checklist Deleted Successfully');
	 } 
}
 