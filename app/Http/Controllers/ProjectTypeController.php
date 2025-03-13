<?php

namespace App\Http\Controllers; 
use Illuminate\Http\Request;
use App\Models\ProjectType;
use App\Models\ManageCodeModel; 
use Session;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;

class ProjectTypeController extends Controller
{
    public function list(){
        
        $get_data = DB::table('tbl_project_type')
         ->select('tbl_project_type.*')->orderBy('id', 'DESC')->get();
         
        return view('Project_Master.project_type_list',compact('get_data'));
    }
	public function project_type_list_ajax(Request $request)
	 {
		   
		  header('Content-Type: application/json');  
		 
	   $page = $_GET['page'];
			
		if(isset($_GET['limit'])){
				$limit = $_GET['limit'];
			}       
			else{
				$limit = 10;
			}
			  
          $totalCount = 0;
			$start = $page * $limit;
			$filter = '';
  
			if(isset($_GET['filter'])){
			  $_filter = urldecode($_GET['filter']);	
			  $_filter = json_decode($_filter);
			  
			  $filterdata = $_filter[0]->value;
			}  else  {
				$filterdata = '';
			}


			$get_data = DB::table('tbl_project_type')
		        ->select('tbl_project_type.*')

			->where(function($query) use ($filterdata) {
                $query->where('tbl_project_type.project_type_name', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_type.project_type_code', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_type.status', 'like', '%' . $filterdata . '%');

            })
			->orderBy('id', 'DESC')
			->take($limit)->skip($start)->get();

	 
		 $responce="";
			
		    $data = '[ ';
  
			  foreach($get_data as $row){
					 
				$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"project_type_code": "'. $row->project_type_code. '","project_type_name": "'.ucfirst($row->project_type_name).'","status": "' .ucfirst($row->status) .'"';

					$data .= '},';
					 
				  }
				   
				$data = substr($data, 0, -1);
                $totalCount =  DB::table('tbl_project_type')->count();
				 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				   
				echo $responce;	
    }


    public function add(){

		$result = ProjectType::select('id','project_type_code')
		->orderByDesc('id')
		->first();
        // $result =ProjectType::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->project_type_code;
		  }
		else
		  {
			 $getcode = $result->project_type_code; 
			 $last_code = ++$getcode; 
		  }
           
         
        return view('Project_Master.project_type',compact('last_code'));
    }
 
    public function edit($id){

        $get_data = ProjectType::find($id);
     if (!is_object($get_data)) {
	return redirect(route('project_type_list'))->with('successMessage', "No Record Found");
	  } 
        return view('Project_Master.project_type',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new ProjectType;           
	   
	   if($request->updated_id)
	   {  
		
		  $data = ProjectType::find($request->updated_id);         
		  $data->project_type_code   = $request->project_type_code;
		  $data->project_type_name   = $request->project_type_name;
		  $data->status              = $request->status;
		  $data->company_id          = Session::get('company_id');
		  $data->updated_user        = Session::get('user_id');
		  $data->save();

		 return redirect(route('project_type_list'))->with('successMessage','Project Type Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{

				$data->project_type_code   = $request->project_type_code;
				$data->project_type_name   = $request->project_type_name;
				$data->status              = $request->status;
				$data->company_id          = Session::get('company_id');
				$data->created_user        = Session::get('user_id');
				$data->save();
			  
			 DB::commit();
			 return redirect(route('project_type_list'))->with('successMessage','Project Type Added Successfully');
           		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('project_type_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('project_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('project_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }

}
