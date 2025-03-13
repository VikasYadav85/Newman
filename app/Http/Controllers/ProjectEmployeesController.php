<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectEmployeesModel; 
use App\Models\ManageCodeModel; 
use App\Models\CityTypeModel; 
use Session;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;

class ProjectEmployeesController extends Controller
{
    public function list()
     {  
        return view('Project_Master.project_employees_list');   
     } 
	 
     public function save(Request $request)
	  { 
	  
			$company_id = Session::get('company_id');
			$user_id = Session::get('user_id');
			$save=new ProjectEmployeesModel;  
			$image=$request->file('image'); 
		if($image) {   
		   $filenameWithExt = $request->file('image')->getClientOriginalName();
			// Get just filename
			$filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
		    // Get just ext
			$extension = $request->file('image')->getClientOriginalExtension();
			//Filename to store
			$fileNameToStore = $filename.'_'.time().'.'.$extension;                       
		    // Upload Image
			$path = $request->file('image')->storeAs('public/emp_image', $fileNameToStore); 
			} 
			elseif($request->updated_id !='' && $image == '')
			{
			$old_path = ProjectEmployeesModel::find($request->updated_id);
			$path= $old_path->image;   
			}else{
			$path = '';
			}
		if($request->updated_id){
		$save = ProjectEmployeesModel::find($request->updated_id); 
		//$save->emp_code          	=$request->emp_code;
        $save->emp_id   			=$request->emp_id;
        $save->emp_name   			=$request->emp_name;
        $save->emp_address   		=$request->emp_address;
        $save->country_id   		=$request->country;
        $save->city_id   			=$request->city;
        $save->company_mob_no   	=$request->company_mob_no;
        $save->personal_mob_no   	=$request->personal_mob_no;
        $save->email_id   			=$request->email_id;
        $save->gender   			=$request->gender;
        $save->image   				=$path;
        $save->dob   				=$request->dob;
        $save->hire_date   			=$request->hire_date;
        $save->leave_date   		=$request->leave_date; 
        $save->location   			=$request->location; 
        $save->position   			=$request->position; 
        $save->department   		=$request->department; 
        $save->id_proof   			=$request->id_proof; 
        $save->id_number   			=$request->id_number; 
        $save->expiry_date   		=$request->expiry_date; 
        $save->labour_rate_hourly   =$request->labour_rate_hourly; 
        $save->billing_rate_hourly  =$request->billing_rate_hourly; 
        $save->status            	=$request->status;
		$save->company_id           = $company_id;
        $save->updated_user         = $user_id;
		$save->save();
		return redirect(route('project_employees_list'))->with('successMessage','Employee Updated Successfully');
		}
		else{
			DB::beginTransaction();
		try{  
				$save->emp_code          	=$request->emp_code;
				$save->emp_id   			=$request->emp_id;
				$save->emp_name   			=$request->emp_name;
				$save->emp_address   		=$request->emp_address;
				$save->country_id   		=$request->country;
				$save->city_id   			=$request->city;
				$save->company_mob_no   	=$request->company_mob_no;
				$save->personal_mob_no   	=$request->personal_mob_no;
				$save->email_id   			=$request->email_id;
				$save->gender   			=$request->gender;
				$save->image   				=$path;
				$save->dob   				=$request->dob;
				$save->hire_date   			=$request->hire_date;
				$save->leave_date   		=$request->leave_date; 
				$save->location   			=$request->location; 
				$save->position   			=$request->position; 
				$save->department   		=$request->department; 
				$save->id_proof   			=$request->id_proof; 
				$save->id_number   			=$request->id_number; 
				$save->expiry_date   		=$request->expiry_date; 
				$save->labour_rate_hourly   =$request->labour_rate_hourly; 
				$save->billing_rate_hourly  =$request->billing_rate_hourly; 
				$save->status            	=$request->status;  
				$save->company_id           = $company_id;
				$save->created_user         = $user_id;
			    $save->save(); 
	  
				DB::commit();
				return redirect(route('project_employees_list'))->with('successMessage','Employee Added Successfully');	
						
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('project_employees_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('project_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('project_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		} 
	}
	
	public function add( ){ 
		$result = ProjectEmployeesModel::select('id','emp_code')
		->orderByDesc('id')
		->first();

		// $result =ProjectEmployeesModel::get()->sortByDesc('id')->first();
		if($result=='')
		{
		$getcode = ManageCodeModel::where('id', 1)->first();
		$last_code = $getcode->project_employee_code; 
		}
		else
		{
		$getcode = $result->emp_code; 
		$last_code = ++$getcode; 
		} 
		$country = DB::table('tbl_country')->select('tbl_country.*')->where('status','=','active')->OrderByDesc('id')->get();
		$location = DB::table('tbl_project_location')->select('tbl_project_location.*')->where('status','=','active')->OrderByDesc('id')->get();
		$department = DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->OrderByDesc('id')->get();
	 
		return view('Project_Master.project_employees',compact('last_code','country','location','department'));
	}
	
	public function get_emp_project_city($country,$for_edit){
	 
	$city=CityTypeModel::all()->sortByDesc('id')->where('country_id',$country)->where('status', '=', 'active'); 
	//dd($city);
	 ?>
	   <option  value="">     </option>
		 <?php
		foreach($city as $city) 
		  {
			?>  
			  <option <?php if($city->id==$for_edit){ echo "selected"; } ?> value="<?php echo $city->id ?>"  ><?php echo $city->city_code.' - '.ucfirst($city->city_name) ?></option>	
		    <?php  	   	 
		  }
	}
 
	public function edit($id){ 
	$get_data=ProjectEmployeesModel::find($id); 

	 if (!is_object($get_data)) {
		return redirect(route('asset_employees_list'))->with('successMessage', "No Record Found");
		  } 
	$country_edit=DB::table('tbl_country')->select('tbl_country.*')->where('status','=','active')->OrderByDesc('id')->get();
	$location_edit = DB::table('tbl_project_location')->select('tbl_project_location.*')->where('status','=','active')->OrderByDesc('id')->get();	
	$department_edit = DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->OrderByDesc('id')->get();
	
	return view('Project_Master.project_employees',compact('get_data','country_edit','location_edit','department_edit')); 
	}
	 
	public function employees_master_project_list_ajax(Request $request) { 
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
			$get_data = DB::table('tbl_project_employees')
			->leftjoin('tbl_project_location','tbl_project_employees.location','=','tbl_project_location.id')
		->leftjoin('tbl_asset_department','tbl_project_employees.department','=','tbl_asset_department.id')
		->leftjoin('tbl_country','tbl_project_employees.country_id','=','tbl_country.id')
		->leftjoin('tbl_city','tbl_project_employees.city_id','=','tbl_city.id')
		->select('tbl_project_employees.*','tbl_project_location.location_name','tbl_asset_department.name as dep_name','tbl_country.country_name','tbl_city.city_name')
				->where(function($query) use ($filterdata) {
				$query->where('tbl_project_employees.emp_code', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_employees.emp_id', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_employees.emp_name', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_employees.country_id', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_employees.city_id', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_employees.company_mob_no', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_asset_department.name', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_project_employees.status', 'like', '%' . $filterdata . '%'); 
				})  
				->orderBy('id', 'DESC')
				->take($limit)->skip($start)->get();  
		 $responce="";    
		    $data = '[ '; 
			  foreach($get_data as $row){ 
				$data .= '{ '; 
					$data .=  '"id": '. $row->id . ', "emp_id": "'. $row->emp_id. '","emp_name": "'. ucfirst($row->emp_name). '","position": "'. ucfirst($row->position). '" ,"department": "'. ucfirst($row->dep_name). '"  ,"company_mob_no": "'. $row->company_mob_no. '" ,"status": "' .ucfirst($row->status) .'"';  
					$data .= '},';   
				  }   
				$data = substr($data, 0, -1); 
			 $totalCount =  DB::table('tbl_project_employees')->count();
		 
				$data .= ']'; 
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				 
				echo $responce;	
    }
	
	public function del($id){
		$data= ProjectEmployeesModel::find($id)->delete();
		return redirect(route('project_employees_list'))->with('successMessage','Employee Deleted Successfully'); 
	}
	public function view($id){
		$get_data=DB::table('tbl_project_employees')
		->leftjoin('tbl_project_location','tbl_project_employees.location','=','tbl_project_location.id')
		->leftjoin('tbl_asset_department','tbl_project_employees.department','=','tbl_asset_department.id')
		->leftjoin('tbl_country','tbl_project_employees.country_id','=','tbl_country.id')
		->leftjoin('tbl_city','tbl_project_employees.city_id','=','tbl_city.id')
		->select('tbl_project_employees.*','tbl_project_location.location_name','tbl_asset_department.name as dep_name','tbl_country.country_name','tbl_city.city_name')
		->where('tbl_project_employees.id','=',$id)
		->first();  
		if (!is_object($get_data)) {
			return redirect(route('project_employees_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Project_Master.project_employees_view',compact('get_data')); 
	}  
}
