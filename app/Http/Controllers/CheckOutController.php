<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CheckOutModel;
use App\Models\AssetMasterModel;
use App\Models\MaintenanceStatusModel;
use App\Models\AssetReservationModels;
use App\Models\ManageCodeModel;
use App\Models\EmployeesModel;
use App\Models\ReservationModel;
use Illuminate\Support\Facades\DB; 
use Session; 
use DateTime; 
use Carbon\Carbon; 
use PDF;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class CheckOutController extends Controller
{
    public function add(){
     
		$result = CheckOutModel::select('id','check_out_code')
		->orderByDesc('id')
		->first();
		    //  $result =CheckOutModel::get()->sortByDesc('id')->first();
         
				if($result=='')
				{
				 
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->check_out_code; 
				}
				else
				{
					 
				$getcode = $result->check_out_code;  
			    $last_code = ++$getcode; 
				} 

	            $login_data = session()->all(); 
		        $login_user = DB::table('tbl_user')
	            ->select('tbl_user.*')
				->where('id',$login_data["user_id"])->get(); 
				 
		$get_data = EmployeesModel::orderByDesc('id')->where('status','=','active')->get();
	    $reserve_data = ReservationModel::all()->sortByDesc('id')->where('is_checked','=','0')->where('status','=','Approved'); 
		$customer = DB::table('tbl_customer')->OrderByDesc('id')->select('tbl_customer.*')->where('tbl_customer.customer_type',1)->where('status','=','active')->get();       
		$employee = DB::table('tbl_employees')->select('tbl_employees.*')->where('status','=','active')->OrderByDesc('id')->get();
		$site = DB::table('tbl_sites')->select('tbl_sites.*')->where('status','=','active')->OrderByDesc('id')->get(); 
		$asset = DB::table('tbl_asset_master')->select('tbl_asset_master.*')->where('status','=','available')->OrderByDesc('id')->get();

     return view('Field_Services.add_asset_check_out',compact('get_data','reserve_data','login_user','last_code','asset','customer','site','employee'));
	 
    }
	public function get_asset_tags($id)
    {
      $data=explode(',',$id);
      $get_asset = DB::table('tbl_asset_master')->select('tbl_asset_master.asset_tag_id')
      ->whereIn('tbl_asset_master.id',$data)
      ->orderBy('id','desc')
      ->get(); 
       echo json_encode($get_asset[0]);
         die;
       }
	public function get_reserve_data($id){ 
  
		$get_data = AssetReservationModels::leftJoin('tbl_asset_master', 'tbl_asset_reservation.asset_id', '=', 'tbl_asset_master.id')
            ->leftJoin('tbl_sites', 'tbl_asset_reservation.site_id', '=', 'tbl_sites.id')
            ->leftJoin('tbl_employees', 'tbl_asset_reservation.employee_id', '=', 'tbl_employees.id')
            ->leftJoin('tbl_customer', 'tbl_asset_reservation.customer_id', '=', 'tbl_customer.id')
            ->leftJoin('tbl_city as city', 'tbl_sites.city', '=', 'city.id')
            ->leftJoin('tbl_city as cus_city', 'tbl_customer.city_id', '=', 'cus_city.id')
            ->leftJoin('tbl_city as emp_city', 'tbl_employees.city_id', '=', 'emp_city.id')
            ->select('tbl_asset_reservation.*', 'tbl_asset_master.asset_code', 'tbl_asset_master.asset_description', 'tbl_sites.site_name', 'tbl_sites.site_code', 'tbl_sites.address as address_site', 'city.id as city_site', 'tbl_employees.emp_name','tbl_employees.emp_code', 'cus_city.id as cust_city', 'tbl_customer.customer_code', 'tbl_customer.customer_name', 'tbl_customer.address as cust_address','tbl_employees.emp_address','emp_city.id as emp_city','tbl_employees.id as emp_id','tbl_customer.id as customer_id','tbl_sites.id as site_id')
            ->where('tbl_asset_reservation.id', $id)
            ->orderBy('id', 'desc')
            ->get();
			 
	     echo json_encode($get_data[0]);  
         die;
    }
	
	public function save(Request $request)
	  {  
		// dd($request); 
	    $save=new CheckOutModel; 
		
		if($request->updated_id){ 
		$save = CheckOutModel::find($request->updated_id);  
		if($request->check_out_type=='1'){ 
			$save->resev_return_date   	    =$request->resev_return_date_without_res;
			$save->asset_name   			=$request->asset_id_without_res;
			$save->check_out_date   		=$request->check_out_date_without_res;
			$save->usage_id   		        =$request->usages_id_without_res;
			$save->site_id   			    =$request->site_name_id_without_res; 
			$save->employee_id   			=$request->emp_id_without_res; 
			$save->customer_id   			=$request->customer_code_id_without_res; 
			$save->reservation_type     	=$request->reservation_type_without_res;
			$save->asset_tag     			=$request->asset_tag_id_without_res;
			$save->check_out_type_status   	= 'Pending';

		 } else if($request->check_out_type=='2'){
			$save->reservation_no          	=$request->reservation_no;
			$save->reservation_date   	    =$request->reservation_date;
			$save->resev_return_date   	    =$request->resev_return_date;
			$save->asset_name   			=$request->asset_id;
			$save->check_out_date   		=$request->check_out_date;
			$save->usage_id   		        =$request->usages_id;
			$save->site_id   			    =$request->site_name_id;
			$save->site_address   			=$request->address_site;
			$save->site_city   			    =$request->city_site;
			$save->employee_id   			=$request->emp_id;
			$save->employee_city   			=$request->emp_city;
			$save->employee_address   	    =$request->emp_address;
			$save->customer_id   			=$request->customer_code_id;
			$save->customer_address   		=$request->cust_address;
			$save->customer_city   			=$request->cust_city;
			$save->reservation_type   			=$request->reservation_type;
			$save->check_out_type_status   	    = 'Approved';
		 }
			$save->check_out_code          	=$request->check_out_code; 
			$save->employee_check_out_to_id =$request->employee_check_out_to;
			$save->check_out_type   	    =$request->check_out_type;
			$save->check_out_note   	    =$request->check_out;
			$save->entered_by   			=$request->enter_by;
			$save->status   				=$request->status;
			$save->entered_date   			=$request->enter_date; 
			 
			$save->company_id               = Session::get('company_id');
			$save->updated_user             = Session::get('user_id');
			$save->save(); 
		 
		 

		return redirect(route('asset_check_out_list'))->with('successMessage','Check Out Updated Successfully');
		
		}else{ 
		 //dd("add");
		 DB::beginTransaction();
		 try{
			
		 if($request->check_out_type=='1'){ 
			$save->resev_return_date   	    =$request->resev_return_date_without_res;
			$save->asset_name   			=$request->asset_id_without_res;
			$save->check_out_date   		=$request->check_out_date_without_res;
			$save->usage_id   		        =$request->usages_id_without_res;
			$save->site_id   			    =$request->site_name_id_without_res; 
			$save->employee_id   			=$request->emp_id_without_res; 
			$save->customer_id   			=$request->customer_code_id_without_res; 
			$save->reservation_type     	=$request->reservation_type_without_res;
			$save->asset_tag     			=$request->asset_tag_id_without_res;
			$save->check_out_type_status   	= 'Pending';

		 } else if($request->check_out_type=='2'){
			$save->reservation_no          	=$request->reservation_no;
			$save->reservation_date   	    =$request->reservation_date;
			$save->resev_return_date   	    =$request->resev_return_date;
			$save->asset_name   			=$request->asset_id;
			$save->check_out_date   		=$request->check_out_date;
			$save->usage_id   		        =$request->usages_id;
			$save->site_id   			    =$request->site_name_id;
			$save->site_address   			=$request->address_site;
			$save->site_city   			    =$request->city_site;
			$save->employee_id   			=$request->emp_id;
			$save->employee_city   			=$request->emp_city;
			$save->employee_address   	    =$request->emp_address;
			$save->customer_id   			=$request->customer_code_id;
			$save->customer_address   		=$request->cust_address;
			$save->customer_city   			=$request->cust_city;
			$save->reservation_type   			=$request->reservation_type;
			$save->check_out_type_status   	    = 'Approved';
		 }
			$save->check_out_code          	=$request->check_out_code; 
			$save->employee_check_out_to_id =$request->employee_check_out_to;
			$save->check_out_type   	    =$request->check_out_type;
			$save->check_out_note   	    =$request->check_out;
			$save->entered_by   			=$request->enter_by;
			$save->status   				=$request->status;
			$save->entered_date   			=$request->enter_date; 
			$save->company_id               = Session::get('company_id');
			$save->created_user             = Session::get('user_id');
			$sv=$save->save();
		 
		if($request->check_out_type=='2'){
		    if($sv){
				$checked=AssetReservationModels::find($request->reservation_no); 
                $checked->is_checked   			= "1";
                $checked->save(); 
				  }
			}

			if($request->check_out_type=='1'){ 
				$asset=AssetMasterModel::find($request->asset_id_without_res);
				$asset->status   = "2"; // if status('2') is reserved , actualy if approved then checkout status('3') and rejected then avalable status('1')
				$asset->save();
				}else if($request->check_out_type=='2'){
				$asset=AssetMasterModel::find($request->asset_id);
				$asset->status   			= "3";
				$asset->save();
				}
		
				
				DB::commit();
				return redirect(route('asset_check_out_list'))->with('successMessage','Check Out Added Successfully');	
			
						
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_check_out_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				else
				 {
					return redirect(route('asset_check_out_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_check_out_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }


        }

		
		}
    public function list(){

        return view('Field_Services.asset_check_out_list');
    }		
	public function ajax(Request $request)
	 { 
		  ini_set('memory_limit',-1);
			
			if ($request->ajax())
			 {
				     $get_data = DB::table('tbl_check_out') 
						->leftjoin('tbl_asset_reservation','tbl_check_out.reservation_no','=','tbl_asset_reservation.id')
						->leftjoin('tbl_asset_master','tbl_check_out.asset_name','=','tbl_asset_master.id')
	                    ->leftjoin('tbl_user','tbl_check_out.entered_by','=','tbl_user.id')
						->leftjoin('tbl_employees','tbl_check_out.employee_check_out_to_id','=','tbl_employees.id')
					    ->select('tbl_check_out.*','tbl_asset_reservation.asset_reservation_code','tbl_employees.emp_name','tbl_employees.emp_code','tbl_user.first_name','tbl_user.last_name','tbl_asset_master.asset_code', 'tbl_asset_master.asset_description')
					    ->orderBy('id', 'DESC')
				        ->get();
                
				$warehouse_stock=array();
				foreach($get_data as $key=>$get_filter)
				 {
					$returnable = '';
					if($get_filter->check_out_type=='1'){
						$returnable = 'Without Reservation';
					}else{
						$returnable = 'With Reservation';
					}

					$warehouse_stock[$key]['check_out_code']        = $get_filter->check_out_code;
					$warehouse_stock[$key]['asset']                 = $get_filter->asset_code .'-'.$get_filter->asset_description;
					$warehouse_stock[$key]['emp_id']                = $get_filter->emp_code .'-'.$get_filter->emp_name;
					$warehouse_stock[$key]['reservation_no']        = $get_filter->asset_reservation_code;
					$warehouse_stock[$key]['usage_id']              = date('d-m-Y',strtotime($get_filter->reservation_date));
					$warehouse_stock[$key]['enter_name']            = $get_filter->first_name;
					$warehouse_stock[$key]['returnable']            = $returnable;
					$warehouse_stock[$key]['status']                = $get_filter->status;
					$warehouse_stock[$key]['check_out_type_status'] = $get_filter->check_out_type_status;
					$warehouse_stock[$key]['id']                    = $get_filter->id;
	
				 }  
          
			   return Datatables::of($warehouse_stock)
				->addColumn('action', function ($warehouse_stock) {
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item get_edit_id" data-toggle="modal" data-target="#myModal_sales" value="" id="'.$warehouse_stock['id'].'"><i class="fas fa-print" aria-hidden="true"> Print </i></a><a class="dropdown-item" href="view_asset_check_out/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
					return $edit_button;  
				})
			  ->rawColumns(['action'])
			  ->make(true);  
		   }
	 }
   public function edit($id){
			
			$get_data = EmployeesModel::get()->sortByDesc('id')->where('status','=','active');

			if (!is_object($get_data)) {
				return redirect(route('asset_check_out_list'))->with('successMessage', "No Record Found");
				} 

			$reserve_data = ReservationModel::get()->sortByDesc('id');
		    $login_data = session()->all();
          
		    $login_user = DB::table('tbl_user')
	            ->select('tbl_user.*')
				->where('id',$login_data["user_id"])->get();
				
			$get_editdata = DB::table('tbl_check_out')
	              ->leftjoin('tbl_employees','tbl_check_out.employee_check_out_to_id','=','tbl_employees.id')
				  ->leftjoin('tbl_asset_reservation','tbl_check_out.reservation_no','=','tbl_asset_reservation.id')
	              ->leftjoin('tbl_user','tbl_check_out.entered_by','=','tbl_user.id')
		          ->select('tbl_check_out.*','tbl_employees.emp_code','tbl_asset_reservation.asset_reservation_code','tbl_employees.emp_name','tbl_user.first_name','tbl_user.id as enterid','tbl_user.last_name','tbl_employees.id as emp_id')
				  ->where('tbl_check_out.id',$id)->get();	
				
		return view('Field_Services.add_asset_check_out',compact('get_editdata','get_data','reserve_data','login_user')); 
	}
    public function view($id){
		
	        	$get_viewdata = DB::table('tbl_check_out')
				  ->leftJoin('tbl_sites', 'tbl_check_out.site_id', '=', 'tbl_sites.id')
				  ->leftJoin('tbl_employees as employee', 'tbl_check_out.employee_id', '=', 'employee.id')
				  ->leftJoin('tbl_customer', 'tbl_check_out.customer_id', '=', 'tbl_customer.id')
	              ->leftjoin('tbl_employees','tbl_check_out.employee_check_out_to_id','=','tbl_employees.id')
				  ->leftjoin('tbl_asset_reservation','tbl_check_out.reservation_no','=','tbl_asset_reservation.id')
	              ->leftjoin('tbl_user','tbl_check_out.entered_by','=','tbl_user.id')
				  ->leftjoin('tbl_user as user_tbl','tbl_check_out.approved_by','=','user_tbl.id')
				  ->leftjoin('tbl_user as users','tbl_check_out.cancel_by','=','users.id')
				  ->leftjoin('tbl_asset_master','tbl_check_out.asset_name','=','tbl_asset_master.id')
		          ->select('tbl_check_out.*','tbl_employees.emp_code','tbl_employees.emp_name','tbl_user.first_name','tbl_user.last_name','tbl_asset_reservation.asset_reservation_code','tbl_sites.site_code','tbl_sites.site_name','tbl_customer.customer_code','tbl_customer.customer_name','employee.emp_code as em_code','employee.emp_name as em_name','tbl_asset_master.asset_code','tbl_asset_master.asset_description','user_tbl.first_name as f_name','user_tbl.last_name as l_name','users.first_name as user_name','users.last_name as la_name')
				  ->where('tbl_check_out.id',$id)
		          ->first(); 
				  
					if (!is_object($get_viewdata)) {
						return redirect(route('asset_check_out_list'))->with('successMessage', "No Record Found");
						} 
				 //dd($get_viewdata); 
		return view('Field_Services.view_asset_check_out',compact('get_viewdata'));
		
	}
	 public function asset_check_out_print($id){
		$current = Carbon::now();
			$currents = Carbon::now()->format('Y-m-d'); 
			 
				$get_data = DB::table('tbl_check_out')
				  ->leftJoin('tbl_sites', 'tbl_check_out.site_id', '=', 'tbl_sites.id')
				  ->leftJoin('tbl_employees as employee', 'tbl_check_out.employee_id', '=', 'employee.id')
				  ->leftJoin('tbl_customer', 'tbl_check_out.customer_id', '=', 'tbl_customer.id')
	              ->leftjoin('tbl_employees','tbl_check_out.employee_check_out_to_id','=','tbl_employees.id')
				  ->leftjoin('tbl_asset_reservation','tbl_check_out.reservation_no','=','tbl_asset_reservation.id')
	              ->leftjoin('tbl_user','tbl_check_out.entered_by','=','tbl_user.id')
				  ->leftjoin('tbl_user as user_tbl','tbl_check_out.approved_by','=','user_tbl.id')
				  ->leftjoin('tbl_user as users','tbl_check_out.cancel_by','=','users.id')
				  ->leftjoin('tbl_asset_master','tbl_check_out.asset_name','=','tbl_asset_master.id')
				  ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
		          ->select('tbl_check_out.*','tbl_employees.emp_code','tbl_employees.emp_name','tbl_user.first_name','tbl_user.last_name','tbl_asset_reservation.asset_reservation_code','tbl_sites.site_code','tbl_sites.site_name','tbl_customer.customer_code','tbl_customer.customer_name','employee.emp_code as em_code','employee.emp_name as em_name','tbl_asset_master.asset_code','tbl_asset_master.asset_description','user_tbl.first_name as f_name','user_tbl.last_name as l_name','users.first_name as user_name','users.last_name as la_name','tbl_asset_category.asset_category_name')
				  ->where('tbl_check_out.id',$id)
		          ->first(); 
				  $user_id=Session::get('user_id');			
				  $login_user = DB::table('tbl_user')
				  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				   ->select('tbl_user.id','tbl_company.company_logo','tbl_company.company_name','tbl_company.address','tbl_company.contact_no','tbl_company.email_id','tbl_user.first_name','tbl_user.last_name')
				  ->where('tbl_user.id', '=', $user_id)
				  ->get()->first(); 

				  $pdf=PDF::loadView('Field_Services.asset_check_out_print', compact('get_data','login_user','currents'));
				  return  $pdf->download('check_out.pdf');   
	 }



		public function print_check_out($id){
			$current = Carbon::now();
			$currents = Carbon::now()->format('Y-m-d'); 
			 
				$get_data = DB::table('tbl_check_out')
				  ->leftJoin('tbl_sites', 'tbl_check_out.site_id', '=', 'tbl_sites.id')
				  ->leftJoin('tbl_employees as employee', 'tbl_check_out.employee_id', '=', 'employee.id')
				  ->leftJoin('tbl_customer', 'tbl_check_out.customer_id', '=', 'tbl_customer.id')
	              ->leftjoin('tbl_employees','tbl_check_out.employee_check_out_to_id','=','tbl_employees.id')
				  ->leftjoin('tbl_asset_reservation','tbl_check_out.reservation_no','=','tbl_asset_reservation.id')
	              ->leftjoin('tbl_user','tbl_check_out.entered_by','=','tbl_user.id')
				  ->leftjoin('tbl_user as user_tbl','tbl_check_out.approved_by','=','user_tbl.id')
				  ->leftjoin('tbl_user as users','tbl_check_out.cancel_by','=','users.id')
				  ->leftjoin('tbl_asset_master','tbl_check_out.asset_name','=','tbl_asset_master.id')
				  ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
		          ->select('tbl_check_out.*','tbl_employees.emp_code','tbl_employees.emp_name','tbl_user.first_name','tbl_user.last_name','tbl_asset_reservation.asset_reservation_code','tbl_sites.site_code','tbl_sites.site_name','tbl_customer.customer_code','tbl_customer.customer_name','employee.emp_code as em_code','employee.emp_name as em_name','tbl_asset_master.asset_code','tbl_asset_master.asset_description','user_tbl.first_name as f_name','user_tbl.last_name as l_name','users.first_name as user_name','users.last_name as la_name','tbl_asset_category.asset_category_name')
				  ->where('tbl_check_out.id',$id)
		          ->first(); 
				  $user_id=Session::get('user_id');			
				  $login_user = DB::table('tbl_user')
				  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				   ->select('tbl_user.id','tbl_company.company_logo','tbl_company.company_name','tbl_company.address','tbl_company.contact_no','tbl_company.email_id','tbl_user.first_name','tbl_user.last_name')
				  ->where('tbl_user.id', '=', $user_id)
				  ->get()->first(); 
			//    dd($get_data,$login_user);
			   $usages_details = '';
			   $usages_code = '';
			   $usages_name = '';
			   
			   if($get_data->usage_id=='1'){
				$usages_details ='Site';
				$usages_code = $get_data->site_code;
				$usages_name = $get_data->site_name;
			   }else if($get_data->usage_id=='2'){
				$usages_details ='Employee';
				$usages_code = $get_data->em_code;
				$usages_name = $get_data->em_name;
			   }else if($get_data->usage_id=='3'){
				$usages_details ='Customer';
				$usages_code = $get_data->customer_code;
				$usages_name = $get_data->customer_name;
			   }
			   $qty = '1';
				  $html = '';
				 /*  table {
					border: 1px solid black;
				  } */
				//  border='3px solid'
				  $html .="<table class='table table-striped jambo_table bulk_action' style='border-collapse: collapse; width:100%; border: 1px solid black' border='9px solid'>  
						 <thead></thead>";

						
						
						 $html .="	 <tr>
						 <div class='float-container'> "; 
						 if(isset($login_user->company_logo)){
							$html .=" <div class='float-child'>
						   <img src='".asset('storage/app/'.$login_user->company_logo)."'   alt='Elite SoftLab'  height='120.px' width='190px'>
						 </div>	";
						 }else{
							$html .="	 <div class='float-child'>
						   <img src='".asset('/public/images/logos/sec_photo.jpg')."'   alt='Elite SoftLab'  height='120.px' width='190px'>
						 </div>";
						 }
						 
						 $html .="  
						 
						 <div class='float-child2' >
						 <b>
						 Company Name :</b> ".$login_user->company_name."  <br> 
						 
						 <b> Address : </b>".$login_user->address."  <br> 
						 
						 <b> Contact No. : </b>".$login_user->contact_no."  <b>Email ID : </b> ".$login_user->email_id."    
						 
						 </div>	  
						 </div> 
						  </tr>
					</table> ";
						  $html .="<table class='table table-striped' style='border-collapse: collapse; width:100%;' border='9px solid '>  
						  <thead></thead> 
						 <tr>
						 <div class='float-container2'>
						  <div class='float-child3' >
						 <b> <h3>For Check-Out Person :	</h3></b>
						  </div>
						  <div class='float-child4' >
						  <b><h3> <u> Gate Pass	</u></h3></b>
						  </div> 
						  </div> </tr>

						  <tr>
						  <div class='float-container2'>
						   <div class='float-child3' >
						   <b>  Checkout No : </b>  ".$get_data->check_out_code."<br>
						   <b> Checkout Date : </b>  ".date("d-M-Y",strtotime($get_data->check_out_date))."<br>
						   <b>  Checkout Type : </b> ".$get_data->reservation_type."<br>
						   <b>  Assign To : </b> ".$usages_details."<br>
						   <b> Particular Name : </b> ".$usages_code.' - '.$usages_name."<br>
						   <b> Check Out Note : </b> ".ucfirst($get_data->check_out_note)."
						   </div>
						   <div class='float-child4' >
						   <b> Asset Details : </b> ".$get_data->asset_code. ' - ' .$get_data->asset_description."<br>
						   <b>  Asset Category : </b> ".$get_data->asset_category_name."<br>
						   <b>  Quantity : </b> ".$qty."<br>
						   <b>  Expected Return Date : </b> ".date("d-M-Y",strtotime($get_data->resev_return_date))."<br>
						   <b>  Check Out Person : </b> ".$get_data->emp_code. ' - ' .$get_data->emp_name."
						   </div> 
						   </div> </tr> 
 
						   <tr>
						  <div class='float-container3'>
						   <div class='float-child5' >
						   <b>  Prepared By : </b>  ".$login_user->first_name. ' ' .$login_user->last_name."<br>
						   <b> Prepared Date : </b>  ".date("d-M-Y",strtotime($currents))." 
						   </div>
						   <div class='float-child6' >
						   <b> Authorised By : </b> ".$get_data->first_name. ' ' .$get_data->last_name."<br>
						   <b>  Authorised Date : </b> ".date("d-M-Y",strtotime($get_data->entered_date))."<br>
						   <b> Signature : </b> 
						   </div> 
						   </div>
						    </tr>  

						  </table> ";

						$html .=" <br> <br> <br> <br><br> <br> ";
						 
						  $html .="<table class='table table-striped jambo_table bulk_action' style='border-collapse: collapse; width:100%;' border='9px solid'>  
						  <thead></thead>";
 
						 
						 
						  $html .="	 <tr>
						  <div class='float-container'> "; 
						  if(isset($login_user->company_logo)){
							 $html .=" <div class='float-child'>
							<img src='".asset('storage/app/'.$login_user->company_logo)."'   alt='Elite SoftLab'  height='120.px' width='190px'>
						  </div>	";
						  }else{
							 $html .="	 <div class='float-child'>
							<img src='".asset('/public/images/logos/sec_photo.jpg')."'   alt='Elite SoftLab'  height='120.px' width='190px'>
						  </div>";
						  }
						  
						  $html .="  
						  
						  <div class='float-child2' >
						  <b>
						  Company Name :</b> ".$login_user->company_name."  <br> 
						  
						  <b> Address : </b>".$login_user->address."  <br> 
						  
						  <b> Contact No. : </b>".$login_user->contact_no."  <b>Email ID : </b> ".$login_user->email_id."    
						  
						  </div>	  
						  </div> 
						   </tr>
					 </table> ";
						   $html .="<table class='table table-striped jambo_table bulk_action' style='border-collapse: collapse; width:100%;' border='9px solid'>  
						   <thead></thead> 
						  <tr>
						  <div class='float-container2'>
						   <div class='float-child3' >
						  <b><h3> For Company Record :	</h3>	</b>
						   </div>
						   <div class='float-child4' >
						   <b> <h3><u> Gate Pass </u>	</h3></b>
						   </div> 
						   </div> </tr>
 
						  
						  <tr>
						  <div class='float-container2'>
						   <div class='float-child3' >
						   <b>  Checkout No : </b>  ".$get_data->check_out_code."<br>
						   <b> Checkout Date : </b>  ".date("d-M-Y",strtotime($get_data->check_out_date))."<br>
						   <b>  Checkout Type : </b> ".$get_data->reservation_type."<br>
						   <b>  Assign To : </b> ".$usages_details."<br>
						   <b> Particular Name : </b> ".$usages_code.' - '.$usages_name."<br>
						   <b> Check Out Note : </b> ".ucfirst($get_data->check_out_note)."
						   </div>
						   <div class='float-child4' >
						   <b> Asset Details : </b> ".$get_data->asset_code. ' - ' .$get_data->asset_description."<br>
						   <b>  Asset Category : </b> ".$get_data->asset_category_name."<br>
						   <b>  Quantity : </b> ".$qty."<br>
						   <b>  Expected Return Date : </b> ".date("d-M-Y",strtotime($get_data->resev_return_date))."<br>
						   <b>  Check Out Person : </b> ".$get_data->emp_code. ' - ' .$get_data->emp_name."
						   </div> 
						   </div> </tr> 
 
						   <tr>
						  <div class='float-container3'>
						   <div class='float-child5' >
						   <b>  Prepared By : </b>  ".$login_user->first_name. ' ' .$login_user->last_name."<br>
						   <b> Prepared Date : </b>  ".date("d-M-Y",strtotime($currents))." 
						   </div>
						   <div class='float-child6' >
						   <b> Authorised By : </b> ".$get_data->first_name. ' ' .$get_data->last_name."<br>
						   <b>  Authorised Date : </b> ".date("d-M-Y",strtotime($get_data->entered_date))."<br>
						   <b> Signature : </b> 
						   </div> 
						   </div>
						    </tr>  
 
						   </table> ";
						  
					  $html .='</tbody></table>
					  <br>
					  <br>
					  <table class="table  table-bordered float-right jambo_table" style="width: 40%;"><tbody>
					  
								    <center><button  onclick="window.print();"  value="{{$id}}"  id="popup_id" style="bottom:2px; 
					border:none;color: white; display: inline-block; cursor: pointer; padding: 5px 10px;" class="btn btn-primary btn-lg text-white b_hide get_edit_id">
					  PRINT</button> </center>
							   ';
					 $html.='</tbody></table>';
					 $return['html'] = $html;
					 
			   echo json_encode($return);die;
			}

	public function rejected_checkout(Request $request){
		 
		$current = Carbon::now();
		$currents = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');

		DB::table('tbl_check_out')
		->where('tbl_check_out.id', $request->load_id)
		->update([
			'check_out_type_status' => 'Rejected',
			'cancel_by'     => $user_id,
			'cancel_date'   => $current,
			'reject_reson'  => $request->reason_name
		  ]);   

		  $get_asset_id = DB::table('tbl_check_out') 
		          ->select('tbl_check_out.asset_name')
				  ->where('tbl_check_out.id',$request->load_id)
		          ->first(); 

		 	$asset=AssetMasterModel::find($get_asset_id->asset_name);
			$asset->status   			= "1"; // if status('2') is reserved , actualy if approved then checkout status('3') and rejected then avalable status('1')
			$asset->save();
	
		return redirect(route('asset_check_out_list'))->with('successMessage','Status Rejected Successfully');
  
  		}

		public function checkout_approved($id){
			 
			$current = Carbon::now();
			$currents = Carbon::now()->format('Y-m-d H:i:s'); 
			$user_id=Session::get('user_id'); 
			
			DB::table('tbl_check_out')      
			->where('tbl_check_out.id', '=', $id) 
			->update(['check_out_type_status' => 'Approved',
			'approved_date'  => $current,
			'approved_by'    => $user_id ]);

			$get_asset_id = DB::table('tbl_check_out') 
			->select('tbl_check_out.asset_name')
			->where('tbl_check_out.id',$id)
			->first(); 

			$asset=AssetMasterModel::find($get_asset_id->asset_name);
			$asset->status   	= "3"; // if status('2') is reserved , actualy if approved then checkout status('3') and rejected then avalable status('1')
			$asset->save();

			return redirect(route('asset_check_out_list'))->with('successMessage','Status Approved Successfully');
			}
}
