<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeesModel; 
use App\Models\ManageCodeModel; 
use App\Models\CityTypeModel; 
use Session;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetEmployeeController extends Controller
{ 
 
    public function list()
    {  
    return view('Field_Services.asset_employees_list');   
    } 
	 
     public function save(Request $request){ 
	  //dd($request);
	  $company_id = Session::get('company_id');
	  $user_id = Session::get('user_id');
	 $save=new EmployeesModel;  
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
			$old_path = EmployeesModel::find($request->updated_id);
			$path= $old_path->image;   
			}else{
			$path = '';
			}
		if($request->updated_id){
		$save = EmployeesModel::find($request->updated_id); 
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
		return redirect(route('asset_employees_list'))->with('successMessage','Employee Updated Successfully');
		}else{  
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
				return redirect(route('asset_employees_list'))->with('successMessage','Employee Added Successfully');	
          	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_employees_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		} 
	}
	
	public function add( ){ 

		$result = EmployeesModel::select('id','emp_code')
		->orderByDesc('id')
		->first();

		// $result =EmployeesModel::get()->sortByDesc('id')->first();
		if($result=='')
		{
		$getcode = ManageCodeModel::where('id', 1)->first();
		$last_code = $getcode->employees_code; 
		}
		else
		{
		$getcode = $result->emp_code; 
		$last_code = ++$getcode; 
		} 
		$country = DB::table('tbl_country')->select('tbl_country.*')->where('status','=','active')->OrderByDesc('id')->get();
		$location = DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->OrderByDesc('id')->get();
		$department = DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->OrderByDesc('id')->get();
	 
		return view('Field_Services.add_asset_employees',compact('last_code','country','location','department'));
	}
	
	public function get_emp_city($country,$for_edit){
	 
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
	$get_data=EmployeesModel::find($id); 

	 if (!is_object($get_data)) {
		return redirect(route('asset_employees_list'))->with('successMessage', "No Record Found");
		  } 
	$country_edit=DB::table('tbl_country')->select('tbl_country.*')->where('status','=','active')->OrderByDesc('id')->get();
	$location_edit = DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->OrderByDesc('id')->get();	
	$department_edit = DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->OrderByDesc('id')->get();
	
	return view('Field_Services.add_asset_employees',compact('get_data','country_edit','location_edit','department_edit')); 
	}
	 
	public function employees_master_list_ajax(Request $request) { 
		$get_data = DB::table('tbl_employees')
		->leftjoin('tbl_asset_location','tbl_employees.location','=','tbl_asset_location.id')
	->leftjoin('tbl_asset_department','tbl_employees.department','=','tbl_asset_department.id')
	->leftjoin('tbl_country','tbl_employees.country_id','=','tbl_country.id')
	->leftjoin('tbl_city','tbl_employees.city_id','=','tbl_city.id')
	->select('tbl_employees.*','tbl_asset_location.location_name','tbl_asset_department.name as dep_name','tbl_country.country_name','tbl_city.city_name')
		 ->get();  

	 
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['emp_id'] = $get_filters->emp_id;
						$stock_requests[$key]['emp_name'] = ucfirst($get_filters->emp_name); // Assuming  
						$stock_requests[$key]['position'] = $get_filters->position;
						$stock_requests[$key]['dep_name'] = $get_filters->dep_name;
						$stock_requests[$key]['company_mob_no'] = $get_filters->company_mob_no;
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
									<a class="dropdown-item" href="type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
			 <a class="dropdown-item" href="asset_employees_view/' . $stock_requests['id'] .'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  <a class="dropdown-item" href="asset_employees_del/' . $stock_requests['id'] .'"><i class="fas fa-trash" aria-hidden="true"> Delete</i> </a>
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					 
    }
	
	public function del($id){
		$data= EmployeesModel::find($id)->delete();
		return redirect(route('asset_employees_list'))->with('successMessage','Employee Deleted Successfully'); 
	}
	public function view($id){
		$get_data=DB::table('tbl_employees')
		->leftjoin('tbl_asset_location','tbl_employees.location','=','tbl_asset_location.id')
		->leftjoin('tbl_asset_department','tbl_employees.department','=','tbl_asset_department.id')
		->leftjoin('tbl_country','tbl_employees.country_id','=','tbl_country.id')
		->leftjoin('tbl_city','tbl_employees.city_id','=','tbl_city.id')
		->select('tbl_employees.*','tbl_asset_location.location_name','tbl_asset_department.name as dep_name','tbl_country.country_name','tbl_city.city_name')
		->where('tbl_employees.id','=',$id)
		->first();  
		if (!is_object($get_data)) {
			return redirect(route('asset_employees_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Field_Services.asset_employees_view',compact('get_data')); 
	}  
 
}
