<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UserRoleModel;
use Session; 
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB; 
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserRoleExport;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class UserRoleController extends Controller
 {
   public function list()
    {	
         $get_data = UserRoleModel::all()->sortByDesc('id');
		 return view('User & Role Configuration.user_role_list',compact('get_data'));		
     }

    public function add()
     { 
		$result = UserRoleModel::select('id','role_code')
		->orderByDesc('id')
		->first();

	//    $result =UserRoleModel::get()->sortByDesc('id')->first();
	   if($result=='')
		 {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->role_code;
		 }
	   else
		 {
			 $getcode = $result->role_code; 
			 $last_code = ++$getcode;
		 } 

	   return view('System_Configuration.user_role',compact('last_code'));
     }

    public function edit($id)
     {
		 $get_data=UserRoleModel::find($id);
		 $last_code = $get_data->role_code;
		
		return view('System_Configuration.user_role',compact('get_data','last_code'));	
     }

	public function save(Request $request)
     {	
	    $data=new UserRoleModel;			
		if($request->updated_id) 
		  {
					
			 $data = UserRoleModel::find($request->updated_id);
			 $data->role_code=$request->role_code;
			 $data->role_name=$request->role_name;
			 $data->updated_user= Session::get('user_id');
			 $data->status=$request->status;
			 $data->save();
			 return redirect(route('user_role_list'))->with('successMessage','User Role Updated Successfully');
		
		  } else 
		     {
				
				DB::beginTransaction();
		    try{
				$data->role_code=$request->role_code;
				$data->role_name=$request->role_name;
				$data->created_user= Session::get('user_id');
				$data->status=$request->status;
				$data->save();
				
				DB::commit();
				return redirect(route('user_role_list'))->with('successMessage','User Role Added Successfully');
            	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('user_role_list'))->with('alertMessage', 'Please Reload The Page And Try Again');  
				 }
				else
				 {
					return redirect(route('user_role_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('user_role_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			  }	 
     }
	 
	 
	 public function user_role_list_ajax(Request $request)
	 { 
		ini_set('memory_limit',-1);
				
		if ($request->ajax())
		 {
			
			  $query1 = DB::table('tbl_user_role') 
			        ->select('tbl_user_role.*');
					 if(Session::get('user_id')!=1){
							$query1->where('id','!=',1);
					}

		        $query1->orderBy('id', 'DESC');
		        $get_data = $query1->get();
			
			$warehouse_stock=array();
			foreach($get_data as $key=>$get_filter)
			 {
					 
				$warehouse_stock[$key]['role_code'] = $get_filter->role_code;
				$warehouse_stock[$key]['role_name'] = $get_filter->role_name;
			    $warehouse_stock[$key]['status']    = $get_filter->status;
				$warehouse_stock[$key]['id']        = $get_filter->id;

			 }  
		  return Datatables::of($warehouse_stock)
			->addColumn('action', function ($warehouse_stock) {
				$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="javascript::/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
				
				return $edit_button;  
			})
		->rawColumns(['action'])
		->make(true);
		}   
	 }
	 

     public function user_role_export()    
       {    
	   return Excel::download(new UserRoleExport, 'user_role.xlsx');	 
       } 

 }
