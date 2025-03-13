<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetDepartmentModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;
 
class AssetDepartmentController extends Controller
{
    //
    public function list(){
        
        $get_data = DB::table('tbl_asset_department')
         ->select('tbl_asset_department.*')->orderBy('id', 'DESC')->get();
        //dd($get_data);
        return view('Field_Services.asset_department_list',compact('get_data'));
    }
	public function department_ajax_list(Request $request)
	{
	if ($request->ajax()) { 
		$role = login_role_info();
		$current_date=date("Y-m-d");  
		$get_data = DB::table('tbl_asset_department')
		        ->select('tbl_asset_department.*')

						->orderBy('id', 'DESC')->get();

	 
		
		$array_data=array();
		foreach($get_data as $key=>$row){
		 
		 	$array_data[$key]['department_code'] 	 	        = ucfirst($row->department_code);  
			$array_data[$key]['department_name'] 	 	        = ucfirst($row->name); 
			$array_data[$key]['status'] 	 	               = ucfirst($row->status); 
			$array_data[$key]['id']         		          = $row->id;
		} 
		   //dd($row);
   
		return Datatables::of($array_data)
		->addColumn('action', function ($array_data) {
		$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
		<a class="dropdown-item" href="material_category/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
		 
		return $edit_button;
		})
		->rawColumns(['action'])
		->make(true);
   
		}	
		 
	}


    public function add(){

		$result = AssetDepartmentModel::select('id','department_code')
		->orderByDesc('id')
		->first();

        // $result =AssetDepartmentModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_department_code;
			
		  }
		else
		  {
			 $getcode = $result->department_code; 
			 $last_code = ++$getcode; 
			  
		  }
          
       //dd($last_code);  
        return view('Field_Services.asset_department',compact('last_code'));
    }

    
    public function edit($id){

        $get_data = AssetDepartmentModel::find($id);

     
	   if (!is_object($get_data)) {
		return redirect(route('asset_department_list'))->with('successMessage', "No Record Found");
		  } 
        return view('Field_Services.asset_department',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new AssetDepartmentModel;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = AssetDepartmentModel::find($request->updated_id);         
		 $data->department_code      =$request->department_code;
		 $data->name                 =$request->name;
		  $data->status              =$request->status;
		  $data->company_id          = Session::get('company_id');
		  $data->updated_user        = Session::get('user_id');
		 $data->save();

		 return redirect(route('asset_department_list'))->with('successMessage','Department Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{ 
				  
				$data->department_code      =$request->department_code;
				$data->name                 =$request->name;
				$data->status              =$request->status;
				$data->company_id          = Session::get('company_id');
				$data->created_user        = Session::get('user_id');
                $data->save();
			 
			DB::commit();
			return redirect(route('asset_department_list'))->with('successMessage','Department Added Successfully');
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_department_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
