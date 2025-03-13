<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\AssignTaskModel;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class TaskListController extends Controller
 {
   public function list()
    {		
		$get_data = AssignTaskModel::all()->sortByDesc('id'); 
		return view('Merchandising.task_list',compact('get_data')); 
    }
	
   public function add() 
    { 
	   $result =AssignTaskModel::get()->sortByDesc('id')->first();
	  if($result=='')
		{
		  $getcode = ManageCodeModel::where('id', 1)->first();
		  $last_code = $getcode->task_code;
		}
	  else
		   {
			 $getcode = $result->task_code;  
			 $last_code = ++$getcode; 
		   }   
      return view('Merchandising.add_task',compact('last_code'));
    }
	
    public function edit($id)    
	{
		$get_data=AssignTaskModel::find($id);       

		if (!is_object($get_data)) {
			return redirect(route('task_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->task_code;

		return view('Merchandising.add_task',compact('get_data','last_code'));
	} 
	
   public function save(Request $request)
	{	
	 
	
		$data=new AssignTaskModel;    		
		if($request->updated_id) 
		  {
			$data = AssignTaskModel::find($request->updated_id);  
			$data->task_code=$request->task_code;
			$data->assign_task_name=$request->task_type_name;
			$data->assign_task_description=$request->description_type_name;
			$data->updated_user= Session::get('user_id'); 
			$data->status=$request->status;
			$data->company_id= Session::get('company_id');
            $data->updated_user= Session::get('user_id'); 
			$data->save();
			return redirect(route('task_list'))->with('successMessage','Assign TaskUpdated Successfully');		
		  }else{
			DB::beginTransaction();
		     try{
			
				 $data->task_code=$request->task_code;
				 $data->assign_task_name=$request->task_type_name;
				 $data->assign_task_description=$request->description_type_name;
				 $data->created_user= Session::get('user_id');
				 $data->status=$request->status;
				 $data->company_id= Session::get('company_id');
                 $data->created_user= Session::get('user_id'); 
				 $data->save();

				 DB::commit();
				 return redirect(route('task_list'))->with('successMessage','Assign Task  Added Successfully');		
           
			 }
 
			 catch (\Exception $exception)
			  {
				
				 DB::rollback();
 
				 if ($exception->getCode() == 23000)
				  {
					//  return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
					 return redirect(route('task_list'))->with('alertMessage','Please Reload The Page And Try Again');	
					 
				  }
				 else
				  {
					
					 return redirect(route('task_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage(),$exception->getMessage());
				  }
				 
			  }
			 catch (\Throwable $exception)
			  {
					 
				  DB::rollback();
				
				  return redirect(route('task_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			  }

			  }	   			
    }
	public function task_list_ajax()      
	{ 
  
	   $get_data = DB::table('tbl_assign_task') 
		 ->select('tbl_assign_task.*')->get();
	  
		 $stock_requests = [];
		 foreach ($get_data as $key => $get_filters) {
			 $stock_requests[$key]['task_code'] = $get_filters->task_code;
			 $stock_requests[$key]['assign_task_name'] = ucfirst($get_filters->assign_task_name); 
			 $stock_requests[$key]['assign_task_description'] = ucfirst($get_filters->assign_task_description );  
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
						 <a class="dropdown-item" href="add_task/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
  
  
					 </ul>
				 </div>';
 
  
				 return $edit_button;
			 })
			 ->rawColumns(['action'])
			 ->make(true);
		 
  }  

   } 
