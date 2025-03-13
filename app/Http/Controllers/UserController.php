<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\UserRoleModel;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\CompanyModel;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\ManageCodeModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class UserController extends Controller
 {
   public function list()
    {
		 
		$get_data = UserModel::all()->sortByDesc('id');		
		$get_data = DB::table('tbl_user')
		->leftJoin('tbl_user_role', 'tbl_user.user_role', '=', 'tbl_user_role.id')
		->leftJoin('tbl_company', 'tbl_user.company_name', '=', 'tbl_company.id')
		->select('tbl_user.*', 'tbl_user_role.role_name','tbl_company.company_name')
		->orderBy('id', 'DESC')->get();

	    return view('User & Role Configuration.user_list',compact('get_data'));
    }
	
	
   public function view($id)    
	{    
	      
		$get_data = DB::table('tbl_user')
		->leftJoin('tbl_user_role', 'tbl_user.user_role', '=', 'tbl_user_role.id') 
		->leftJoin('tbl_company', 'tbl_user.company_name', '=', 'tbl_company.id')
		->leftJoin('tbl_region', 'tbl_user.region', '=', 'tbl_region.id')
		 ->select('tbl_user.*', 'tbl_user_role.role_name','tbl_company.company_name as comp','tbl_region.region_code','tbl_region.region_name')
		->where('tbl_user.id', '=', $id)
		->get()->first();
	    	if (!is_object($get_data)) {
			return redirect(route('user_list'))->with('successMessage', "No Record Found");
			  } 
		  $user_role = UserRoleModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $last_code = $get_data->user_code;
		 $region = RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
		  $company_name = CompanyModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$subregion = DB::select('SELECT t2.id, t2.sub_region_code,t2.sub_region_name FROM tbl_user as t1 LEFT JOIN  tbl_sub_region as t2 ON find_in_set(t2.id, 
			t1.sub_region) WHERE t1.`id`='.$id.'');
			$get_data1 = WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active');  
			
		  $warehouse = DB::select('SELECT t2.id, t2.customer_code,t2.customer_name FROM tbl_user as t1 LEFT JOIN  tbl_customer as t2 ON find_in_set(t2.id, t1.distributor_id) WHERE t1.`id`='.$id.'');	  	
		
		
	   return view('Master_Configuration.user_view',compact('get_data','subregion'  ,'warehouse','user_role','last_code','company_name','region','get_data1'));  
     } 

	 public function user_export($id)    
	     {    	      
	    	return Excel::download(new UserExport($id), 'users.xlsx');	 
         } 
	
	
	public function add()       
       { 
		$role=login_role_info();
		$result = UserModel::select('id','user_code')
		->orderByDesc('id')
		->first();
		// $result =UserModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->user_code;
		  }
		else
		  {
			 $getcode = $result->user_code; 
			 $last_code = ++$getcode;
		  } 
			
			 $user = Session::get('user_id');
   
				if($user==1) 
				{
				
				$user_role = UserRoleModel::all()->sortByDesc('id')->where('status', '=', 'active');
				}else{
					
					$user_role = UserRoleModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('id','!=',1);;
				}
          
			 if($role->is_route_access==1)
				{
					$region =RegionTypeModel::where('status', '=', 'active')->whereIn('id',explode(",",$role->regin_id))->get();
					 
				}
				else{
					$region =RegionTypeModel::where('status', '=', 'active')->get();
				}

				if($role->is_route_access==1)
				{
					$company_name = CompanyModel::all()->sortByDesc('id')->where('id',Session::get('company_id'))->where('status', '=', 'active');
					 
				}
				else{
					$company_name = CompanyModel::all()->sortByDesc('id')->where('status', '=', 'active');
				}
             
			 return view('Master_Configuration.user',compact('last_code','user_role','company_name','region'));
      }  
	
	 public function edit($id)
      {
		  $role=login_role_info();
		  $get_data=UserModel::find($id); 	
	
		if (!is_object($get_data)) {
			return redirect(route('user_list'))->with('successMessage', "No Record Found");
			  } 
		  $last_code = $get_data->user_code;
		  $user_role = UserRoleModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  if($role->is_route_access==1)
		  {

			  $company_name = CompanyModel::all()->sortByDesc('id')->where('id',Session::get('company_id'))->where('status', '=', 'active');

			   
		  }
		  else{
			  $company_name = CompanyModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  }

		


		  if($role->is_route_access==1)
				{
					$region =RegionTypeModel::where('status', '=', 'active')->whereIn('id',explode(",",$role->regin_id))->get();
					 
				}
				else{
					$region =RegionTypeModel::where('status', '=', 'active')->get();
				}
				
		  $subregion =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active');
           
		

	      return view('Master_Configuration.user',compact('get_data','last_code','user_role','company_name','region','subregion','warehouse'));
     }
	
    public function save(Request $request) 
     {
		
		 
		$subregion_ides ='';
		$distributer_ides ='';
		$warehouse_ides ='';
		$region_ides ='';
		 if($request->sub_region){
			$subregion_ides = implode(',', $request->sub_region);
		 }
		 if($request->warehouse_name){
			$distributer_ides = implode(',', $request->warehouse_name);
		 }
		 if($request->warehouse_select){
			$warehouse_ides = implode(',', $request->warehouse_select);
		 }
		 if($request->region){
			$region_ides = implode(',', $request->region);
		 }
	
         $user_image=$request->file('user_profile_pic');
		 
		  if($user_image!='')
			{
				$data=new UserModel;

				$filenameWithExt = $request->file('user_profile_pic')->getClientOriginalName();
				// Get just filename
				$filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
				// Get just ext
				$extension = $request->file('user_profile_pic')->getClientOriginalExtension();
				//Filename to store
				$fileNameToStore = $filename.'_'.time().'.'.$extension;                       
				// Upload Image
				$path = $request->file('user_profile_pic')->    storeAs('public/user', $fileNameToStore);
				
			}
			else if($user_image==''){
				$data=new UserModel;
				$path = $request->file('user_profile_pic')=='';
				 
			}
		  else
			{
			  $old_path = UserModel::find($request->updated_id);
			   $path= $old_path->user_profile_pic;
			}		   
					
		  if($request->updated_id) 
		    {					
				$tbl_company = DB::table('tbl_company')->first();
				$totalUserLimit = $tbl_company->back_user;

				$userCount = UserModel::where('company_id', Session::get('company_id'))->where('id','!=','1')->where('status', $request->status)->count();
				
				if ($userCount <= $totalUserLimit) {  

				$data = UserModel::find($request->updated_id);
				$data->user_role=$request->user_role;
				$data->user_code=$request->user_code;
				$data->user_name=$request->user_name;
				
				if($request->user_password!='')
				{
				  $data->user_password=md5($request->user_password);
				}
				$data->first_name=$request->first_name;
				$data->last_name=$request->last_name;
				$data->city=$request->city;
				$data->user_dob=$request->user_dob;
				$data->user_country=$request->user_country;
				if($request->is_administrator){
					$data->region='';
					$data->sub_region='';
					$data->distributor_id='';
					$data->warehouse_id='';
					$data->warehouse_type='';
				}else{
					$data->region=$region_ides;
					$data->sub_region=$subregion_ides;
					$data->distributor_id=$distributer_ides;
					$data->warehouse_id=$warehouse_ides;
					$data->warehouse_type=$request->warehouse_type;
				}
				$data->zip=$request->zip;
			    $data->address=$request->address;
				$data->is_administrator=$request->is_administrator;
			    $data->is_route_access=$request->is_route_access;	
					
				$data->email=$request->email;
				
				
				$data->contact_no=$request->contact_no;  
				$data->user_profile_pic=$path;
				 $data->company_name=$request->company_name;
				 
				$data->block_to=$request->block_to;
				$data->block_from=$request->block_from;
				$data->updated_user= Session::get('user_id');
				$data->company_id= Session::get('company_id');
				$data->status=$request->status;
			/* 	 dd($data,$request,$subregion_ides,$warehouse_ides ,$region_ides);  */
			/* 	dd($request,$subregion_ides,$warehouse_ides ,$region_ides); */
				$data->save();
				return redirect(route('user_list'))->with('successMessage','User Updated Successfully');
			} else {
				
				return redirect(route('user_list'))->with('successMessage', 'User creation denied: maximum user limit reached for this company');
			}
			
			} else 
				{
					DB::beginTransaction();
		         try{
					   
					$tbl_company = DB::table('tbl_company')->first();
					$totalUserLimit = $tbl_company->back_user;

					$userCount = UserModel::where('company_id', Session::get('company_id'))->where('id','!=','1')->where('status', $request->status)->count();
				    
					if ($userCount < $totalUserLimit) {  
					$data->user_role=$request->user_role;
					$data->user_code=$request->user_code;
					$data->user_name=$request->user_name;
					$data->user_password=md5($request->user_password);
					$data->email=$request->email;
					
					$data->first_name=$request->first_name;
					$data->last_name=$request->last_name;
					$data->city=$request->city;
					$data->user_dob=$request->user_dob;
					$data->user_country=$request->user_country;
					
					$data->zip=$request->zip;
					$data->region=$region_ides;
					$data->sub_region=$subregion_ides;
					$data->distributor_id=$distributer_ides; 
					$data->warehouse_id=$warehouse_ides; 
					$data->address=$request->address;
					$data->is_administrator=$request->is_administrator;
					$data->is_route_access=$request->is_route_access;
					$data->warehouse_type=$request->warehouse_type;
					$data->contact_no=$request->contact_no;
					$data->user_profile_pic=$path;
					 $data->company_name=Session::get('company_id');
					 
					$data->block_to=$request->block_to;
					$data->block_from=$request->block_from;
					$data->created_user= Session::get('user_id');
					$data->company_id= Session::get('company_id');
					$data->status=$request->status;
				    $data->save();

					DB::commit();
					return redirect(route('user_list'))->with('successMessage','User Added Successfully');	
				} else {
				
					return redirect(route('user_list'))->with('successMessage', 'User creation denied: maximum user limit reached for this company');
				}			
            
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('user_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('user_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
			
				 return redirect(route('user_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			    }	    	
       }
		 
	  public function get_subregion($id,$subregion_id)
	   {
		   $data=explode(",",$id);
		   $get_data=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
			$sub = explode(",",$subregion_id);  
			 
		  foreach($get_data as $subregionname)
		    {
			   ?>
			   <option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id ==in_array($subregionname->id,$sub)) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
			   <?php		
		     }
	 
	   }
    
	  public function get_distibutors($id, $distibutors_id)
	   {
		 
		 $get_data= DB::select("SELECT * FROM tbl_customer where sub_region in(".$id.") AND customer_type=2 AND status='active'");
		  
		 $dis = explode(",",$distibutors_id);

		 foreach($get_data as $subregionname)
		   {
				?>
				<option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id ==in_array($subregionname->id,$dis) ) { echo "selected"; } ?> ><?php echo $subregionname->customer_code." - ".$subregionname->customer_name; ?></option>	
				<?php		
		   }
		 
	   }

	   public function get_warehouse($id,$warehouse_id,$company_id,$warehouse_type)
	   {
		 
         $data=explode(",",$id);
        /*  $data1=$warehouse_type; */
	     $get_data=WarehouseModel::where('company_id','=',$company_id)->where('status','=','active')
		   ->Where(function ($query) use($data) {
				for ($i = 0; $i < count($data); $i++){
					$query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
				}      
	        })
		   ->where('warehouse_type',$warehouse_type)->get();
         
		$war=explode(",",$warehouse_id);
		 foreach($get_data as $warehouse)
		   {
				?>
				<option value="<?php echo $warehouse->id ?>" <?php if($warehouse->id ==in_array($warehouse->id,$war)) { echo "selected"; } ?> ><?php echo $warehouse->warehouse_code." - ".$warehouse->warehouse_name; ?></option>	
				<?php		
		   } 
		 
	   }
	   
	   public function user_list_ajax(Request $request)
	   { 
		 ini_set('memory_limit',-1);
			 
			 if ($request->ajax())
			  {
				 
				  $role=login_role_info();
				  
				  if($role->is_route_access==1)
				   {
						 $get_data = DB::table('tbl_user')
							 ->leftJoin('tbl_user_role', 'tbl_user.user_role', '=', 'tbl_user_role.id')
							 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
							 ->select('tbl_user.*', 'tbl_user_role.role_name','tbl_company.company_name')
							 ->where('tbl_user.id','!=',1) 
							 ->orderBy('id', 'DESC')
							 ->get(); 
 
				   }
				  else
				   {
						 $get_data =DB::table('tbl_user')
							 ->leftJoin('tbl_user_role', 'tbl_user.user_role', '=', 'tbl_user_role.id')
							 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
							 ->where('tbl_user.id','!=',1) 
							 ->select('tbl_user.*', 'tbl_user_role.role_name','tbl_company.company_name')
							 ->orderBy('id', 'DESC')
							 ->get(); 
				  }
 
				 
			  $warehouse_stock=array();
			  foreach($get_data as $key=>$get_filter)
				{
					 
					$warehouse_stock[$key]['role_name']    = $get_filter->role_name;
					$warehouse_stock[$key]['user_code']    = $get_filter->user_code;
					$warehouse_stock[$key]['user_name']    = $get_filter->user_name;
					$warehouse_stock[$key]['email']        = $get_filter->email;
					$warehouse_stock[$key]['contact_no']   = $get_filter->contact_no;
					$warehouse_stock[$key]['company_name'] = $get_filter->company_name;
					$warehouse_stock[$key]['status']       = $get_filter->status;
					$warehouse_stock[$key]['id']           = $get_filter->id;
				}  
 
			return Datatables::of($warehouse_stock)
				->addColumn('action', function ($warehouse_stock) {
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="user/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="user_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
					
					return $edit_button;  
				})
			->rawColumns(['action'])
			->make(true);
			}
		 }
	
   public function get_region()
   {
	    
	   $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
 
	   foreach($region as $region_name)
		 {
		   ?>
			 <option value="<?php echo $region_name->id ?>"  ><?php echo $region_name->region_code.' - '.ucfirst($region_name->region_name) ?></option>	
		   <?php  	   	
		 }
   }
    
 }



