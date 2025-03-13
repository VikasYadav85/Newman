<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CheckOutModel;
use App\Models\AssetCheckInModel;
use App\Models\AssetMasterModel;
use App\Models\MaintenanceStatusModel;
use App\Models\AssetReservationModels;
use App\Models\ManageCodeModel;
use App\Models\EmployeesModel;
use App\Models\ReservationModel;
use Illuminate\Support\Facades\DB; 
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetCheckInController extends Controller
{
   			 public function add(){
				$result = AssetCheckInModel::select('id','check_in_code')
				->orderByDesc('id')
				->first();
				// $result =AssetCheckInModel::get()->sortByDesc('id')->first();
		
				if($result=='')
				{
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->check_in_code; 
				}
				else
				{
				$getcode = $result->check_in_code;  
				$last_code = ++$getcode; 
				} 
				
	            $login_data = session()->all(); 
		        $login_user = DB::table('tbl_user')
	            ->select('tbl_user.*')
				->where('id',$login_data["user_id"])->get();  
				$get_data = EmployeesModel::orderByDesc('id')->where('status','=','active')->get();
				//dd($get_data);
       			 $reserve_data = CheckOutModel::orderByDesc('id')->where('is_check_in','=','0')->where('reservation_type','=','Returnable')->get(); 
    		 return view('Field_Services.asset_check_in',compact('get_data','reserve_data','login_user','last_code'));
	 
   			 }
				 
	public function get_reserve_data_in($id)
	        { 
				$get_data = CheckOutModel::leftJoin('tbl_asset_master', 'tbl_check_out.asset_name', '=', 'tbl_asset_master.id')
				->leftJoin('tbl_sites', 'tbl_check_out.site_id', '=', 'tbl_sites.id')
				->leftJoin('tbl_employees', 'tbl_check_out.employee_id', '=', 'tbl_employees.id')
				->leftJoin('tbl_customer', 'tbl_check_out.customer_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_city as city', 'tbl_sites.city', '=', 'city.id')
				->leftJoin('tbl_city as cus_city', 'tbl_customer.city_id', '=', 'cus_city.id')
				->leftJoin('tbl_city as emp_city', 'tbl_employees.city_id', '=', 'emp_city.id')
				->leftJoin('tbl_asset_reservation', 'tbl_check_out.reservation_no', '=', 'tbl_asset_reservation.id')
				->select('tbl_check_out.*', 'tbl_asset_master.asset_code', 'tbl_asset_master.asset_description', 'tbl_sites.site_name', 'tbl_sites.site_code', 'tbl_sites.address as address_site', 'city.id as city_site', 'tbl_employees.emp_name','tbl_employees.emp_code', 'cus_city.id as cust_city', 'tbl_customer.customer_code', 'tbl_customer.customer_name', 'tbl_customer.address as cust_address','tbl_employees.emp_address','emp_city.id as emp_city','tbl_employees.id as emp_id','tbl_customer.id as customer_id','tbl_sites.id as site_id','tbl_check_out.reservation_no','tbl_asset_reservation.asset_reservation_code')
				->where('tbl_check_out.id', $id)
				->orderBy('id', 'desc')
				->get(); 
			    
	    	     echo json_encode($get_data[0]);
       		     die;
    		}
	
	public function save(Request $request){ 
		 
	    $save=new AssetCheckInModel; 
		
		if($request->updated_id){
			 
		$save = AssetCheckInModel::find($request->updated_id); 
		$save->check_out_code          	=$request->check_out_code;
		$save->check_in_code          	=$request->check_in_code;
	    $save->reservation_no          	=$request->reservation_no;
        $save->reservation_date   	    =$request->reservation_date;
		$save->asset_name   			=$request->asset_id; 
		$save->resev_return_date   	    =$request->resev_return_date; 
        $save->check_out_date   		=$request->check_out_date;
        $save->usage_id   		        =$request->usages_id;
        $save->customer_id   		    =$request->customer_code_id;
        $save->site_id   		        =$request->site_name_id;
        $save->employee_id   		    =$request->emp_id;
        $save->employee_check_out_to_id =$request->employee_check_out_to;
        $save->check_in_date   	        =$request->return_date;
        $save->check_in_note   	    	=$request->check_in_note;
        $save->entered_by   			=$request->enter_by;
		$save->status   				=$request->status;
        $save->entered_date   			=$request->enter_date;
		$save->company_id               = Session::get('company_id');
		$save->updated_user             = Session::get('user_id');
		$save->save(); 
		

		return redirect(route('asset_check_in_list'))->with('successMessage','Check In Updated Successfully');
		
		}else{  

			DB::beginTransaction();
		try{

		$save->check_out_code          	=$request->check_out_code;
		$save->check_in_code          	=$request->check_in_code;
	    $save->reservation_no          	=$request->reservation_no;
        $save->reservation_date   	    =$request->reservation_date;
		$save->asset_name   			=$request->asset_id; 
		$save->resev_return_date   	    =$request->resev_return_date; 
        $save->check_out_date   		=$request->check_out_date;
        $save->usage_id   		        =$request->usages_id;
        $save->customer_id   		    =$request->customer_code_id;
        $save->site_id   		        =$request->site_name_id;
        $save->employee_id   		    =$request->emp_id;
        $save->employee_check_out_to_id =$request->employee_check_out_to;
        $save->check_in_date   	        =$request->return_date;
        $save->check_in_note   	    	=$request->check_in_note;
        $save->entered_by   			=$request->enter_by;
		$save->status   				=$request->status;
        $save->entered_date   			=$request->enter_date;
		$save->company_id               = Session::get('company_id');
		$save->created_user             = Session::get('user_id');

        $save->save(); 

		DB::table('tbl_check_out')
		->where('tbl_check_out.id', $request->check_out_code)
		->update([
			'is_check_in' => '1' ,
			'status' => $request->status
		  ]);   
		  if($request->status=='Received'){
		  $asset=AssetMasterModel::find($request->asset_id);
		  $asset->status   	= "1"; // if status('2') is reserved , actualy if approved then checkout status('3') and rejected then avalable status('1')
		  $asset->save();
		  }

			DB::commit();
			return redirect(route('asset_check_in_list'))->with('successMessage','Check In Added Successfully');	
			
						
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
				 }
				else
				 {
					return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
			 }
		}
		}
    public function list( ){

        return view('Field_Services.asset_check_in_list');
    }		
	public function ajax(Request $request) { 
		ini_set('memory_limit',-1);
			
			if ($request->ajax())
			 {
				
				$get_data = DB::table('tbl_check_in')
						     ->leftjoin('tbl_asset_reservation','tbl_check_in.reservation_no','=','tbl_asset_reservation.id')
							 ->leftjoin('tbl_asset_master','tbl_check_in.asset_name','=','tbl_asset_master.id') 
							 ->leftjoin('tbl_check_out','tbl_check_in.check_out_code','=','tbl_check_out.id')
							 ->leftjoin('tbl_user','tbl_check_in.entered_by','=','tbl_user.id')
						     ->leftjoin('tbl_employees','tbl_check_in.employee_check_out_to_id','=','tbl_employees.id')
				             ->select('tbl_check_in.*','tbl_asset_reservation.asset_reservation_code','tbl_employees.emp_name','tbl_employees.emp_code','tbl_user.first_name','tbl_user.last_name','tbl_asset_master.asset_code', 'tbl_asset_master.asset_description','tbl_check_out.check_out_code')
						     ->orderBy('id', 'DESC')
						     ->get();
                
			 $warehouse_stock=array();
			 foreach($get_data as $key=>$get_filter)
			  {
				  
				   $warehouse_stock[$key]['emp_id']         = $get_filter->emp_code .'-'. $get_filter->emp_name;
				   $warehouse_stock[$key]['reservation_no'] = $get_filter->asset_reservation_code;
				   $warehouse_stock[$key]['check_in_date']  = date('d-m-Y',strtotime($get_filter->check_in_date));
				   $warehouse_stock[$key]['check_in_code']  = $get_filter->check_in_code;
				   $warehouse_stock[$key]['asset']          = $get_filter->asset_code .'-'. $get_filter->asset_description;
				   $warehouse_stock[$key]['status']         = $get_filter->status;
				   $warehouse_stock[$key]['check_out_code'] = $get_filter->check_out_code;
				   $warehouse_stock[$key]['id']             = $get_filter->id;
   
			 }  
		   return Datatables::of($warehouse_stock)
			   ->addColumn('action', function ($warehouse_stock) {
				   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary"><i class="fas fa-ellipsis-v"></i></button><ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"><a class="dropdown-item" href="asset_check_in_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i></a></ul></div>';
				    
				   return $edit_button;  
			   })
		   ->rawColumns(['action'])
		   ->make(true);
		   }	
	  }
   public function edit($id){
			
			$get_data = EmployeesModel::get()->sortByDesc('id')->where('status','=','active');

			if (!is_object($get_data)) {
				return redirect(route('asset_check_in_list'))->with('successMessage', "No Record Found");
				} 

			$reserve_data = ReservationModel::get()->sortByDesc('id');
		    $login_data = session()->all();
          
		    $login_user = DB::table('tbl_user')
	            ->select('tbl_user.*')
				->where('id',$login_data["user_id"])->get();
				
			$get_editdata = DB::table('tbl_check_in')
	              ->leftjoin('tbl_employees','tbl_check_in.employee_check_out_to_id','=','tbl_employees.id')
				  ->leftjoin('tbl_asset_reservation','tbl_check_in.reservation_no','=','tbl_asset_reservation.id')
	              ->leftjoin('tbl_user','tbl_check_in.entered_by','=','tbl_user.id')
		          ->select('tbl_check_in.*','tbl_employees.emp_code','tbl_asset_reservation.asset_reservation_code','tbl_employees.emp_name','tbl_user.first_name','tbl_user.id as enterid','tbl_user.last_name','tbl_employees.id as emp_id')
				  ->where('tbl_check_in.id',$id)->get();	
				
		return view('Field_Services.add_asset_check_out',compact('get_editdata','get_data','reserve_data','login_user')); 
	}
    public function view($id){
		
		$get_viewdata = DB::table('tbl_check_in')
					->leftJoin('tbl_sites', 'tbl_check_in.site_id', '=', 'tbl_sites.id')
					->leftJoin('tbl_employees as employee', 'tbl_check_in.employee_id', '=', 'employee.id')
					->leftJoin('tbl_customer', 'tbl_check_in.customer_id', '=', 'tbl_customer.id')
	              ->leftjoin('tbl_employees','tbl_check_in.employee_check_out_to_id','=','tbl_employees.id')
				  ->leftjoin('tbl_asset_reservation','tbl_check_in.reservation_no','=','tbl_asset_reservation.id')
	              ->leftjoin('tbl_user','tbl_check_in.entered_by','=','tbl_user.id')
				  ->leftjoin('tbl_check_out','tbl_check_in.check_out_code','=','tbl_check_out.id')
				  ->leftjoin('tbl_asset_master','tbl_check_in.asset_name','=','tbl_asset_master.id')
		          ->select('tbl_check_in.*','tbl_employees.emp_code','tbl_employees.emp_name','tbl_user.first_name','tbl_user.last_name','tbl_asset_reservation.asset_reservation_code','tbl_check_out.check_out_code','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_sites.site_code','tbl_sites.site_name','tbl_customer.customer_code','tbl_customer.customer_name','employee.emp_code as em_code','employee.emp_name as em_name')
				  ->where('tbl_check_in.id',$id)
		          ->first(); 
				  
					if (!is_object($get_viewdata)) {
						return redirect(route('asset_check_in_list'))->with('successMessage', "No Record Found");
						} 
				 //dd($get_viewdata); ss	
		return view('Field_Services.asset_check_in_view',compact('get_viewdata'));
		
	}
}
