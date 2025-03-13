<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceAllotmentModel;
use App\Models\DeviceEnrollmentModel;
use App\Models\SalesmanModel;
use DB;
use Session;
use Yajra\Datatables\Datatables;

class DeviceAllotmentController extends Controller
{
    //
	   public function list()
    {  
	  
	$get_data=DB::table('tbl_device_allotment')
	->leftjoin('tbl_device_enrollment','tbl_device_allotment.device_name','=','tbl_device_enrollment.id')
	->leftjoin('tbl_salesman_type','tbl_device_allotment.user_type','=','tbl_salesman_type.id')
	->leftjoin('tbl_salesman','tbl_device_allotment.user_name','=','tbl_salesman.id')
	 
	->select(
	'tbl_device_allotment.*',
	'tbl_device_enrollment.device_code',
	'tbl_device_enrollment.device_name',
	'tbl_device_enrollment.imei_1',
	'tbl_salesman_type.salesman_type_code',
	'tbl_salesman_type.salesman_type_name',
	'tbl_salesman.salesman_code',
	'tbl_salesman.salesman_name') 
	->get()->all();
	//dd($get_data);
	 
		return view('Device_Management.device_allotment_list',compact('get_data'));
     }
	 
	 
	     public function add()
	 {    
	      $deviceName =  DB::table('tbl_device_enrollment')
	      ->select('tbl_device_enrollment.*')->where('is_alloted', '=', '0')->where('status', '=', 'active')->orderBy('id','desc')
	      ->get()->all();
		  
		  $usertype =  DB::table('tbl_salesman_type')
	      ->select('tbl_salesman_type.*')->where('status', '=', 'active')->orderBy('id','desc')
	      ->get()->all();
		 
		  return view('Device_Management.device_allotment',compact('deviceName','usertype'));
		   
     }
	 
	  public function get_username($usertypeid,$user_name)
	 { 
	 
		$username = SalesmanModel::all()->sortByDesc('id')->where('salesman_type_id','=' , $usertypeid)
		->where('status', '=', 'active');  
		    
		   ?>
		<option  value="">     </option>
		<?php
     	foreach($username as $get_data)
		  {
			?>
			<option <?php if($get_data->id==$user_name){ echo "selected"; } ?> value="<?php echo $get_data->id ?>"  ><?php echo $get_data->salesman_code." - ".$get_data->salesman_name ?></option>	     
			<?php		
		  } 
	}
		 
	     public function save(Request $request)
	 {   
 //dd($request);	 
	 	$data=new DeviceAllotmentModel;
		if($request->updated_id) 
			{
			$data = DeviceAllotmentModel::find($request->updated_id);		
	        $data->device_name  =$request->device_name; 
			$data->user_type    =$request->user_id; 
			$data->user_name    =$request->user_name; 
			$data->company_id   = Session::get('company_id');
			$data->updated_user = Session::get('user_id');
			$data->assign_date  =$request->assign_date;  
			$data->validate_date =$request->validate_date;  
			$data->registered_line=$request->registered_line;
			$data->status=$request->status;
			  
			$sql=$data->save(); 
			
			if($sql)
				{
				 DB::table('tbl_device_enrollment')->where('id', $request->device_name_hide_edit)
		             ->update(['is_alloted' => '0']);
				}
			 
			if($sql)
				{
				 DB::table('tbl_device_enrollment')->where('id', $request->device_name)
		             ->update(['is_alloted' => '1']);
				}
			
			return redirect(route('device_allotment_list'))->with('successMessage','Device Updated Successfully'); 
			}
	 else
	 {
			$data->device_name=$request->device_name; 
			$data->user_type=$request->user_id;
			$data->user_name=$request->user_name; 
			$data->assign_date=$request->assign_date;  
			$data->validate_date=$request->validate_date;  
			$data->registered_line=$request->registered_line;
			$data->status=$request->status;
			$data->company_id= Session::get('company_id');
			$data->created_user= Session::get('user_id');
			$data->save(); 
			 
			 $sql = $data->save(); 
			 
			if($sql)
				{
				 DB::table('tbl_device_enrollment')->where('id', $request->device_name)
		             ->update(['is_alloted' => '1']);
				}
		return redirect(route('device_allotment_list'))->with('successMessage','Device Allotment Save Successfully');
		  
     }}
	 
	 public function view($id)
	 {
		 
	$get_data=DB::table('tbl_device_allotment')
	->leftjoin('tbl_device_enrollment','tbl_device_allotment.device_name','=','tbl_device_enrollment.id')
	->leftjoin('tbl_salesman_type','tbl_device_allotment.user_type','=','tbl_salesman_type.id')
	->leftjoin('tbl_salesman','tbl_device_allotment.user_name','=','tbl_salesman.id')
	 
	->select(
	'tbl_device_allotment.*',
	'tbl_device_enrollment.device_code',
	'tbl_device_enrollment.device_name',
	'tbl_device_enrollment.imei_1',
	'tbl_salesman_type.salesman_type_code',
	'tbl_salesman_type.salesman_type_name',
	'tbl_salesman.salesman_code',
	'tbl_salesman.salesman_name') 
	->where('tbl_device_allotment.id','=',$id)
	->first();
	if (!is_object($get_data)) {
		return redirect(route('device_allotment_list'))->with('successMessage', "No Record Found");
		  }
		return view('Device_Management.device_allotment_view',compact('get_data'));
	 }
	 
	  public function edit($id)
	 {
	    $get_data = DeviceAllotmentModel::find($id);
	
		if (!is_object($get_data)) {
			return redirect(route('device_allotment_list'))->with('successMessage', "No Record Found");
			  } 

	 	$deviceName_selected =  DB::table('tbl_device_enrollment')
	      ->select('tbl_device_enrollment.*')->where('id', '=', $get_data->device_name) 
	      ->get()->first(); 
		//  dd($deviceName_selected); 
		
		$deviceName =  DB::table('tbl_device_enrollment')
	      ->select('tbl_device_enrollment.*')->where('is_alloted', '=', '0')->where('status', '=', 'active')->orderBy('id','desc')
	      ->get()->all();
		    
		  $usertype =  DB::table('tbl_salesman_type')
	      ->select('tbl_salesman_type.*')->where('status', '=', 'active')->orderBy('id','desc')
	      ->get()->all();
		 //  dd($get_data,$deviceName);
		return view('Device_Management.device_allotment',compact('get_data','deviceName','usertype','deviceName_selected'));
	 } 
	 
	 public function device_allotment_list_ajax(Request $request)
	 { 
		   ini_set('memory_limit',-1);
				   
		   if ($request->ajax())
			{  
				 
			   $get_data=DB::table('tbl_device_allotment')
				   ->leftjoin('tbl_device_enrollment','tbl_device_allotment.device_name','=','tbl_device_enrollment.id')
				   ->leftjoin('tbl_salesman_type','tbl_device_allotment.user_type','=','tbl_salesman_type.id')
				   ->leftjoin('tbl_salesman','tbl_device_allotment.user_name','=','tbl_salesman.id')
				   ->select('tbl_device_allotment.*','tbl_device_enrollment.device_code','tbl_device_enrollment.device_name',
				   'tbl_device_enrollment.imei_1','tbl_salesman_type.salesman_type_code','tbl_salesman_type.salesman_type_name',
				   'tbl_salesman.salesman_code','tbl_salesman.salesman_name')
				   ->orderBy('id', 'DESC')
				   ->get();
			   
			   $warehouse_stock=array();
			   foreach($get_data as $key=>$get_filter)
				{
					   $warehouse_stock[$key]['device']        = $get_filter->device_code.'-'.$get_filter->device_name. ($get_filter->imei_1);
					   $warehouse_stock[$key]['user_type']     = $get_filter->salesman_type_name;
					   $warehouse_stock[$key]['user']          = $get_filter->salesman_name;
					   $warehouse_stock[$key]['validate_date'] = date("d-m-Y ", strtotime($get_filter->validate_date));
					   $warehouse_stock[$key]['assign_date']   = date("d-m-Y ", strtotime($get_filter->assign_date));
					   $warehouse_stock[$key]['status']        = $get_filter->status;
					   $warehouse_stock[$key]['id']            = $get_filter->id;
	 
				}  
			   return Datatables::of($warehouse_stock)
				->addColumn('action', function ($warehouse_stock) {
				   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="device_allotment/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="device_allotment_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
				   
				   return $edit_button;  
				})
			  ->rawColumns(['action'])
			  ->make(true);
		   }
	   }
 
}
