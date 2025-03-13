<?php

namespace App\Http\Controllers;

use App\Models\AssetLocationModel;
use App\Models\AssetDepartmentModel;
use Illuminate\Http\Request;
use App\Models\CheckTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\AssignToLocationModel;
use Session;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
 
class AssetAssignToLocationController extends Controller
{
     
    public function list(){
        
         $get_data = DB::table('tbl_assign_to_location')->select('tbl_assign_to_location.*')->orderBy('id', 'DESC')->get();
          
        return view('Field_Services.assign_to_location_list',compact('get_data'));
     }
	 public function assign_to_location_ajax_list(Request $request)
	 {
			
		 ini_set('memory_limit',-1);
			 
			 if ($request->ajax())
			  {
				 
				 $get_data = DB::table('tbl_assign_to_location')
						  ->leftjoin('tbl_asset_master','tbl_assign_to_location.asset_id','=','tbl_asset_master.id')
						  ->leftjoin('tbl_employees','tbl_assign_to_location.responsible_person','=','tbl_employees.id')
						  ->leftjoin('tbl_user','tbl_assign_to_location.entered_by','=','tbl_user.id')
						  ->leftjoin('tbl_asset_location','tbl_assign_to_location.location','=','tbl_asset_location.id')
						  ->select('tbl_assign_to_location.*','tbl_asset_master.asset_code','tbl_employees.emp_code','tbl_employees.emp_name','tbl_user.first_name','tbl_asset_location.location_name','tbl_asset_location.asset_location_code','tbl_asset_master.asset_description')
						  ->orderBy('id', 'DESC')
						  ->get();
				 
			  $warehouse_stock=array();
			  foreach($get_data as $key=>$get_filter)
			   {
					   
					$warehouse_stock[$key]['asset']              = $get_filter->asset_code .'-'. $get_filter->asset_description;
					$warehouse_stock[$key]['assign_date']        = date('d-m-Y', strtotime($get_filter->assign_date));
					$warehouse_stock[$key]['department']         = $get_filter->department;
					$warehouse_stock[$key]['location']           = $get_filter->asset_location_code .'-'. $get_filter->location_name;
					$warehouse_stock[$key]['return_date']        = date('d-m-Y', strtotime($get_filter->return_date));
					$warehouse_stock[$key]['responsible_person'] = $get_filter->emp_code .'-'. $get_filter->emp_name;
					$warehouse_stock[$key]['assign_note']        = $get_filter->assign_note;
					$warehouse_stock[$key]['transfer_status']    = $get_filter->transfer_status;
					$warehouse_stock[$key]['entered_by']         = $get_filter->first_name .'-'. $get_filter->emp_name;
					$warehouse_stock[$key]['entered_date']       = date('d-m-Y', strtotime($get_filter->entered_date));
					$warehouse_stock[$key]['id']                 = $get_filter->id;
	
			  }  
			return Datatables::of($warehouse_stock)
				->addColumn('action', function ($warehouse_stock) {
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="add_assign_to_location/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="assign_to_location_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a><a class="dropdown-item" href="assign_to_location_delete/' .$warehouse_stock['id'].'"><i class="fas fa-trash" aria-hidden="true"> Delete</i> </a> </ul> </div>';
					
					return $edit_button;  
				})
			->rawColumns(['action'])
			->make(true);
			}
 
	 } 
 
    public function add(){

		$result = AssignToLocationModel::select('id','assign_to_location_code')
				->orderByDesc('id')
				->first();
		// $result =AssignToLocationModel::get()->sortByDesc('id')->first();
		
				if($result=='')
				{
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->assign_to_location_code; 
				}
				else
				{
				$getcode = $result->assign_to_location_code;  
				$last_code = ++$getcode; 
				} 

		$login_data = session()->all(); 
		$login_user = DB::table('tbl_user')
		->select('tbl_user.*')
		->where('id',$login_data["user_id"])->get();  

        $result =AssignToLocationModel::get()->sortByDesc('id')->first();
        $asset =DB::table('tbl_asset_master')
		  ->select('tbl_asset_master.*')
		  ->where('tbl_asset_master.status','=','available')
		  ->orderBy('id','desc')
		  ->get();
        $employee =DB::table('tbl_employees')
		->select('tbl_employees.*')
		->where('tbl_employees.status','=','active')
		->orderBy('id','desc')
		->get();
		  
        $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
        $department = AssetDepartmentModel::where('status','=','active')->OrderByDesc('id')->get();
        return view('Field_Services.add_assign_to_location',compact('result','asset','employee','location','department','login_user','last_code'));
    }

    
    public function edit($id){

        $get_data = AssignToLocationModel::find($id);
		 
		$login_data = session()->all(); 
		$login_users = DB::table('tbl_user')
		->select('tbl_user.*')
		->where('id',$login_data["user_id"])->get(); 
		
		if (!is_object($get_data)) {
			return redirect(route('assign_to_location_list'))->with('successMessage', "No Record Found");
			} 
		$asset_i =DB::table('tbl_asset_master')
		->select('tbl_asset_master.*')
	 	->where('tbl_asset_master.status','=','reserved')
		 ->orderBy('id','desc')
		->get();
		//dd($asset_i);
	  $employee_id =DB::table('tbl_employees')
	  ->select('tbl_employees.*')
	  ->where('tbl_employees.status','=','active')
	  ->orderBy('id','desc')
	  ->get();    
	  $location = AssetLocationModel::where('status','=','active')->get();
	  $department = AssetDepartmentModel::where('status','=','active')->get();
        return view('Field_Services.add_assign_to_location',compact('get_data','asset_i','employee_id','location','department','login_users'));
    }


	public function view($id)
	 {
		 
		$get_data = DB::table('tbl_assign_to_location')
		->leftjoin('tbl_asset_master','tbl_assign_to_location.asset_id','=','tbl_asset_master.id') 
		->leftjoin('tbl_user','tbl_assign_to_location.entered_by','=','tbl_user.id')
		->leftjoin('tbl_asset_department','tbl_assign_to_location.department','=','tbl_asset_department.id')
		->leftjoin('tbl_employees','tbl_assign_to_location.responsible_person','=','tbl_employees.id')
		->leftjoin('tbl_asset_location','tbl_assign_to_location.location','=','tbl_asset_location.id')
		->select('tbl_assign_to_location.*','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_employees.emp_code','tbl_employees.emp_name','tbl_user.first_name','tbl_asset_location.location_name','tbl_asset_location.asset_location_code','tbl_asset_department.name','tbl_asset_department.department_code') 
	    ->where('tbl_assign_to_location.id',$id)
		->first(); 
	// dd($get_data); 
	if (!is_object($get_data)) {
		return redirect(route('assign_to_location_list'))->with('successMessage', "No Record Found");
		  } 
		return view('Field_Services.assign_to_location_view',compact('get_data'));
	 }
	  
    public function save(Request $request){
			//dd($request);

	   $data=new AssignToLocationModel;           
	   
	   if($request->updated_id)
	   {  
		 
		 $data = AssignToLocationModel::find($request->updated_id);   
		 $data->assign_to_location_code              =$request->assign_to_location_code;      
		 $data->asset_id               =$request->asset_id;
		 $data->asset_tag_no           =$request->asset_tag_no; 
		 $data->assign_date            =$request->assign_date;
		 $data->department             =$request->department;
		  $data->location              =$request->location;
		  $data->return_date           =$request->return_date;
		  $data->responsible_person    =$request->responsible_person;
		  $data->assign_note           =$request->assign_note;
		  $data->entered_by            =$request->entered_by;
		  $data->entered_date          =$request->entered_date;
		  $data->company_id            =Session::get('company_id');
		  $data->updated_user          =Session::get('user_id');
		 $data->save();

		 return redirect(route('assign_to_location_list'))->with('successMessage','Assign To Location Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{

				$data->assign_to_location_code   = $request->assign_to_location_code;
				$data->asset_id                  = $request->asset_id;
				$data->asset_tag_no              = $request->asset_tag_no;
				$data->assign_date               = $request->assign_date;
				$data->department                = $request->department;
				$data->location                  = $request->location;
				$data->return_date               = $request->return_date;
				$data->responsible_person        = $request->responsible_person;
				$data->assign_note               = $request->assign_note;
				$data->entered_by                = $request->entered_by;
				$data->entered_date              = $request->entered_date;
				$data->company_id                = Session::get('company_id');
				$data->created_user              = Session::get('user_id');
				$data->save();  

			DB::table('tbl_asset_master')
			->where('tbl_asset_master.id', $request->asset_id)
			->update([
				'status' => 'reserved' 
			  ]);   


			  DB::commit();
			  return redirect(route('assign_to_location_list'))->with('successMessage','Assign To Location Added Successfully');
           	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
				
					return redirect(route('assign_to_location_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('assign_to_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('assign_to_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }

	public function del($id){
		$data= AssignToLocationModel::find($id)->delete();
		return redirect(route('assign_to_location_list'))->with('successMessage','Assign To Location Deleted Successfully'); 
	}
	public function get_ast_tag_no($id){

        $tag_no = DB::table('tbl_asset_master')->select('tbl_asset_master.asset_tag_id')->where('tbl_asset_master.id',$id)->get()->first(); 
			   // dd($tag_no); 
	   echo json_encode($tag_no);
         die;
    }

}
