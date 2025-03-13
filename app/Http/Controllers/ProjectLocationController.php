<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectLocationModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class ProjectLocationController extends Controller
 {
    public function list()
	 {
        
        $get_data = DB::table('tbl_project_location')
         ->select('tbl_project_location.*')->orderBy('id', 'DESC')->get();
        
        return view('Project_Master.project_location_list',compact('get_data'));
     }
	public function location_project_ajax_list(Request $request)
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

			$get_data = DB::table('tbl_project_location')
			->select('tbl_project_location.*')

		->where(function($query) use ($filterdata) {
			$query->where('tbl_project_location.location_name', 'like', '%' . $filterdata . '%')
			->orWhere('tbl_project_location.asset_location_code', 'like', '%' . $filterdata . '%')
			->orWhere('tbl_project_location.status', 'like', '%' . $filterdata . '%');

		})
		->orderBy('id', 'DESC')
		->take($limit)->skip($start)->get();
		 
                    
		 $responce="";
			
		    $data = '[ ';
      
			  foreach($get_data as $row){
           
				$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"location": "'.$row->asset_location_code.'","location_name": "'.ucfirst($row->location_name).'","status": "' .ucfirst($row->status) .'"';

					$data .= '},'; 
          
				  }
				 
				  
				$data = substr($data, 0, -1);
        
			 $totalCount =  DB::table('tbl_project_location')->count();
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				  
				echo $responce;	
    }


    public function add(){
		 
		$result = ProjectLocationModel::select('id','asset_location_code')
		->orderByDesc('id')
		->first();

        // $result =ProjectLocationModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->project_location_code;
		  }
		else
		  {
			 $getcode = $result->asset_location_code; 
			 $last_code = ++$getcode; 
		  }
          
		 
	 
        return view('Project_Master.project_location',compact('last_code'));
    }

    
    public function edit($id){

        $get_data = ProjectLocationModel::find($id);
		if (!is_object($get_data)) {
			return redirect(route('project_location_list'))->with('successMessage', "No Record Found");
			  } 
       
        return view('Project_Master.project_location',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new ProjectLocationModel;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = ProjectLocationModel::find($request->updated_id);         
		 $data->asset_location_code  =$request->asset_location_code;
		 $data->location_name        =$request->location_name;
		  $data->status              =$request->status;
		  $data->company_id          = Session::get('company_id');
		  $data->updated_user        = Session::get('user_id');
		 $data->save();

		 return redirect(route('project_location_list'))->with('successMessage','Location Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{

             $data->asset_location_code  = $request->asset_location_code;
             $data->location_name        = $request->location_name;
             $data->status               = $request->status;
			 $data->company_id           = Session::get('company_id');
			 $data->created_user         = Session::get('user_id');
			 $data->save();
			  
			 DB::commit();
			 return redirect(route('project_location_list'))->with('successMessage','Location Added Successfully');
           			
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('project_location_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('project_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('project_location_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }
 }
