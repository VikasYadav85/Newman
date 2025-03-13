<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CheckTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\AssetMaintenanceRequestModels;
use App\Models\AssetDaillyInspectionMaintainanceModel;
use App\Models\DailyInspectionModel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use QrCode;
use Session;

class AssetMaintenanceRequestController extends Controller
 {
    
  public function list(){
       
       return view('Field_Services.asset_maintenance_request_list');
   }

   public function asset_maintenance_request_list_ajax(Request $request)
    {
   
            header('Content-Type: application/json');  
            $role=login_role_info();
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
            if($role->is_route_access==1)
            {
            $get_data = DB::table('tbl_asset_maintainance_request_header')
               ->leftJoin('tbl_asset_master', 'tbl_asset_maintainance_request_header.asset_id', '=', 'tbl_asset_master.id')
              ->leftJoin('tbl_customer', 'tbl_asset_maintainance_request_header.customer_id', '=', 'tbl_customer.id')
            
                 ->select('tbl_asset_maintainance_request_header.*','tbl_asset_master.asset_code',
				          'tbl_customer.customer_code','tbl_customer.customer_name',
				           'tbl_asset_maintainance_request_header.call_duration')
                  ->whereIn('tbl_customer.route_id',explode(",",$role->route_id)) 
                ->where(function($query) use ($filterdata) {
                  $query->where('tbl_asset_master.asset_code', 'like', '%' . $filterdata . '%')
                  ->orWhere('tbl_asset_maintainance_request_header.technician_name', 'like', '%' . $filterdata . '%')
                  ->orWhere('tbl_asset_maintainance_request_header.serial_no', 'like', '%' . $filterdata . '%')
                  ->orWhere('tbl_asset_maintainance_request_header.maintainance_request', 'like', '%' . $filterdata . '%')
                  ->orWhere('tbl_asset_master.asset_code', 'like', '%' . $filterdata . '%')
                  ->orWhere('tbl_customer.customer_code', 'like', '%' . $filterdata . '%')
                  ->orWhere('tbl_customer.customer_name', 'like', '%' . $filterdata . '%')
                  ->orWhere('tbl_asset_maintainance_request_header.call_duration', 'like', '%' . $filterdata . '%');
                   })
                  ->orderBy('id', 'DESC')
                  ->take($limit)->skip($start)->get();
                }
                else
                {
                  $get_data = DB::table('tbl_asset_maintainance_request_header')
                  ->leftJoin('tbl_asset_master', 'tbl_asset_maintainance_request_header.asset_id', '=', 'tbl_asset_master.id')
                 ->leftJoin('tbl_customer', 'tbl_asset_maintainance_request_header.customer_id', '=', 'tbl_customer.id')
               
                    ->select('tbl_asset_maintainance_request_header.*','tbl_asset_master.asset_code',
                     'tbl_customer.customer_code','tbl_customer.customer_name',
                      'tbl_asset_maintainance_request_header.call_duration')
                      
                   ->where(function($query) use ($filterdata) {
                     $query->where('tbl_asset_master.asset_code', 'like', '%' . $filterdata . '%')
                     ->orWhere('tbl_asset_maintainance_request_header.technician_name', 'like', '%' . $filterdata . '%')
                     ->orWhere('tbl_asset_maintainance_request_header.serial_no', 'like', '%' . $filterdata . '%')
                     ->orWhere('tbl_asset_maintainance_request_header.maintainance_request', 'like', '%' . $filterdata . '%')
                     ->orWhere('tbl_asset_master.asset_code', 'like', '%' . $filterdata . '%')
                     ->orWhere('tbl_customer.customer_code', 'like', '%' . $filterdata . '%')
                     ->orWhere('tbl_customer.customer_name', 'like', '%' . $filterdata . '%')
                     ->orWhere('tbl_asset_maintainance_request_header.call_duration', 'like', '%' . $filterdata . '%');
                     
           
                     })
                     ->orderBy('id', 'DESC')
                     ->take($limit)->skip($start)->get();
                }       
            $responce="";
            
            $data = '[ ';

                foreach($get_data as $row){
                
                $data .= '{ ';
                     $data .=  '"id": '. $row->id . ',"asset_code": "'.$row->asset_code.'",
					"customer_code": "'.$row->customer_code.' - '.$row->customer_name.'",
					"call_duration": "'.$row->call_duration.'",
					"technician_name": "'.$row->technician_name.'",
					"serial_no": "'.$row->serial_no.'",
					"maintainance_request": "'.$row->maintainance_request.'"';
					 
                    $data .= '},'; 
            
                    }
                    
                    
                $data = substr($data, 0, -1);

                $totalCount =  DB::table('tbl_asset_maintainance_request_header')->count();

                $data .= ']';
                    
                $responce .= '{"success":true,';
                $responce .= "\"data\": $data,";
                $responce .= "\"totalCount\": $totalCount";
                $responce .= '}';
                
                    echo $responce;

             }

   public function add(){
    $role=login_role_info();
    $data=array();
    
    $result =AssetMaintenanceRequestModels::get()->sortByDesc('id')->first();
		if($result=='')
		  {  
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->maintainance_request;
		  }
		else
		  {
			 $getcode = $result->maintainance_request; 
			 $last_code = ++$getcode; 
		  }
		  
		  $getcode_for_bd =DB::table('tbl_maintainance_request_bd')
      ->select('tbl_maintainance_request_bd.*')
      ->orderBy('id', 'DESC')
      ->get()
      ->first();
       
      if($getcode_for_bd=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$maintenance_bd_last_code = $getcode->maintainance_request_ticket_no;
		  }
		else
		  {
			 $getcode = $getcode_for_bd->maintainance_request_ticket_no; 
			 $maintenance_bd_last_code = ++$getcode; 
		  }

      if($role->is_route_access==1)
		{
    $customer_data =DB::table('tbl_customer')
      ->select('tbl_customer.id','tbl_customer.customer_name','tbl_customer.customer_code')
      ->Join('tbl_asset_reservation','tbl_customer.id','=','tbl_asset_reservation.customer_id')
      ->where('tbl_customer.status','=','active')
      ->whereIn('tbl_customer.route_id',explode(",",$role->route_id))
      ->get();
    }else{
      $customer_data =DB::table('tbl_customer')
      ->select('tbl_customer.id','tbl_customer.customer_name','tbl_customer.customer_code')
      ->Join('tbl_asset_reservation','tbl_customer.id','=','tbl_asset_reservation.customer_id')
      ->where('tbl_customer.status','=','active')
      ->get();
    }
    $category =DB::table('tbl_assets_category')
    ->select('tbl_assets_category.*')
    ->where('tbl_assets_category.status','=','active')
    ->get();
	
	 $user_id=Session::get('user_id'); 
	     $login_user = DB::table('tbl_user') 
		 ->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first(); 
     
   
    return view('Field_Services.asset_maintenance_request',compact('login_user','user_id','customer_data','data','last_code','maintenance_bd_last_code'));
}

public function get_customer_asset_request($customer_id){
   $role=login_role_info();
	 $getcode_for_bd =DB::table('tbl_maintainance_request_bd')
  ->select('tbl_maintainance_request_bd.*')
  ->orderBy('id', 'DESC')
  ->get()
  ->first();
   
  if($getcode_for_bd=='')
  {
  $getcode = ManageCodeModel::where('id', 1)->first();
  $maintenance_bd_last_code = $getcode->maintainance_request_ticket_no;
  }
else
  {
   $getcode = $getcode_for_bd->maintainance_request_ticket_no; 
   $maintenance_bd_last_code = ++$getcode; 
  }
  
   $user_id=Session::get('user_id'); 
	     $login_user = DB::table('tbl_user') 
		 ->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first(); 
		 
  
     if($role->is_route_access==1)
     {
       $customer_data =DB::table('tbl_customer')
        ->select('tbl_customer.id','tbl_customer.customer_name','tbl_customer.customer_code')
        ->Join('tbl_asset_reservation','tbl_customer.id','=','tbl_asset_reservation.customer_id')
        ->where('tbl_customer.status','=','active')
        ->whereIn('tbl_customer.route_id',explode(",",$role->route_id))
        ->get();
     }else{
       $customer_data =DB::table('tbl_customer')
        ->select('tbl_customer.id','tbl_customer.customer_name','tbl_customer.customer_code')
        ->Join('tbl_asset_reservation','tbl_customer.id','=','tbl_asset_reservation.customer_id')
        ->where('tbl_customer.status','=','active')
        ->get();
     }
 
	  $customer_datas =DB::table('tbl_customer')
      ->select('tbl_customer.*','tbl_customer.id','tbl_customer.customer_name','tbl_customer.customer_code','tbl_country.country_name',
      'tbl_city.city_name','tbl_asset_master.id as asset_id','tbl_asset_master.asset_code','tbl_asset_master.asset_category_id','tbl_asset_master.serial_number','tbl_asset_master.model_number','tbl_salesman.salesman_name','tbl_salesman.id as salesman_ids','tbl_country.id as country_ids','tbl_city.id as city_ids','tbl_asset_master.id as asset_m_ids')
      ->Join('tbl_asset_reservation','tbl_customer.id','=','tbl_asset_reservation.customer_id')
      ->leftJoin('tbl_salesman','tbl_customer.id','=','tbl_salesman.allocation_customer')
      ->leftJoin('tbl_country','tbl_customer.country_id','=','tbl_country.id')
      ->leftJoin('tbl_city','tbl_customer.city_id','=','tbl_city.id')
      ->leftJoin('tbl_asset_master','tbl_asset_reservation.asset_id','=','tbl_asset_master.id')
      ->where('tbl_customer.status','=','active')
      ->where('tbl_customer.id','=', $customer_id)
      ->get()->first();
     
        $get_check_type =DB::table('tbl_check_type')
         ->select('tbl_check_type.id','tbl_check_type.description' )
	       ->where('tbl_check_type.status','=','active')
         ->get();
     
        foreach($get_check_type as $key => $check_value){
          $check_data[$check_value->id][$key] = $get_pm_services =DB::table('tbl_pm_service')
          ->select('tbl_pm_service.id','tbl_pm_service.check_type','tbl_check_type.check_code','tbl_check_type.description','tbl_pm_service.pm_services' )
          ->leftJoin('tbl_check_type','tbl_pm_service.check_type','=','tbl_check_type.id')
          ->where('tbl_pm_service.asset_category_id','=','1')
          ->where('tbl_pm_service.check_type','=',$check_value->id)
          ->get();
        } 
       
      $html = "<div class='page-title-heading text-white'><h4 style='background:#5bb6e6;' >Customer Details</h4></div> 
          <div class='form-row'>";

           if(count($customer_data)>1) {
        $html .= " <div class='col-md-4'>
             <div class='position-relative form-group'>
             <label for='price_applied_on' class='ml-2 font-weight-bold'>Customer</label>
               <select class='mb-2 form-control' name='customer' id='customer'>
               <option> </option>";
                  foreach($customer_data as $c_data){
					  $sel=$c_data->id==$customer_id ? "selected":"";
                    $html .= "<option  ".$sel."  value='".$c_data->id."'  >".$c_data->customer_code." - ".$c_data->customer_name." </option>";   
                  }
                  
                  $html .= "</select>   
                     </div>   
                  </div>  "; 
                 }else { 
                  $html .= " <input  maxlength='120' readonly name='customer' id='customer'  type='hidden' class='form-control' value='{{$customer_data[0]->id}}' autocomplete='off' required>";
                 }

                 $html .= " <div class='col-md-4'  id='distributor_div'> 
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Address</label>
              <input maxlength='25' name='address' id='address'  value=' ".$customer_datas->address ."' type='text'  class='form-control' autocomplete='off' required readonly>
           </div>
         </div>
         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Country</label>
              <input maxlength='25' name='' id='' value='".$customer_datas->country_name."' readonly type='text'  class='form-control' autocomplete='off' required>
              <input maxlength='25' name='country' id='country' value='".$customer_datas->country_ids."' readonly type='hidden'  class='form-control' autocomplete='off' required>
            
              </div>
         </div>
 
         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>City</label>
              <input maxlength='25' name='' id='' type='text'  class='form-control' autocomplete='off' required value='".$customer_datas->city_name."' readonly>
              <input maxlength='25' name='city' id='city' type='hidden'  class='form-control' autocomplete='off' required value='".$customer_datas->city_ids."' readonly>
           </div>
         </div>

         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Contact Number </label>
              <input maxlength='25' name='contanct_no' id='contanct_no' type='text'  class='form-control' autocomplete='off' required value='".$customer_datas->contact_no."' readonly>
           </div>
         </div>

         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Email</label>
              <input maxlength='25' name='email_id' id='email_id'  type='text'  class='form-control' autocomplete='off' required readonly value='".$customer_datas->email."' >
           </div>
         </div>
 
         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Technician Name</label>
              <input maxlength='25' name='' id=''  type='text'  class='form-control' autocomplete='off' required value='".$customer_datas->salesman_name."' readonly>
              <input maxlength='25' name='technician_name' id='technician_name'  type='hidden'  class='form-control' autocomplete='off' required value='".$customer_datas->salesman_ids."' readonly>
           </div>
         </div>

         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Technician Comment</label>
              <input maxlength='25' name='technician_comment' id='technician_comment' type='text'  class='form-control' autocomplete='off' required value=' '  >
           </div>
         </div>

          <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Show On Map</label></br>
             <i class='fas fa-map-marker-alt' data-toggle='modal' data-target='#myModal' style='font-size:40px; color:red; margin-left: 50px;' > </i>
  
           </div>
         </div>
     </div>  

     <div class='page-title-heading text-white'><h4 style='background:#5bb6e6;' >Asset Details</h4></div>
      <div class='form-row'>
      <div class='col-md-4'  id='distributor_div'>
      <div class='position-relative form-group'>
        <label for='cat_region' class='ml-2 font-weight-bold'>Asset Code </label>
         <input maxlength='25' name='' id=''  type='text'  class='form-control' autocomplete='off' required value='".$customer_datas->asset_code."' readonly>
         <input maxlength='25' name='asset_id' id='asset_id'  type='hidden'  class='form-control' autocomplete='off' required value='".$customer_datas->asset_m_ids."' readonly>
         
      </div>
    </div>

         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Model Number</label>
              <input maxlength='25' name='model_no' id='model_no'  type='text' class='form-control' autocomplete='off' required value='".$customer_datas->model_number."' readonly>
           </div>
         </div>
        
         <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Serial Number</label>
              <input maxlength='25' name='serial_no' id='serial_no'  type='text'  class='form-control' autocomplete='off' required value='".$customer_datas->serial_number."' readonly>
           </div>
         </div>
  
         <div class='col-md-4'  id='distributor_div'>
         <div class='position-relative form-group'>
           <label for='cat_region' class='ml-2 font-weight-bold' class='dropdown-item' data-toggle='modal' data-toggle='modal' type='text' data-target='#view '><i class='fas fa-qrcode qrcode' aria-hidden='true'> View QR Code </i></label>
   </br>
             <i  class='fa fa-qrcode'  style='font-size:45px'  class='dropdown-item' data-toggle='modal' data-toggle='modal' type='text' data-target='#view '> </i>
             <a >  </a>
    </div> 
         </div>	 
		 </div>
       
         <div class='page-title-heading text-white'><h4 style='background:#5bb6e6; padding: 8px 3px 8px 10px;'>Ticket</h4></div>
         <label for='cat_region' class='ml-2 font-weight-bold'>Do you want to generate BD ticket?</label>

         <div class='form-row'>
               <div class='col-md-2'  id=''>
            <div class='position-relative form-group'>
            <br>
            <input type='radio' id='bd_ticket' class='yes_any_bd_ticket' name='any_bd_ticket' value='1'>
            <label for='html'>Yes</label><br>
            <input type='radio' id='bd_ticket' class='no_any_bd_ticket' name='any_bd_ticket' value='2'>
              <label for='css'>No</label><br>
                 </div>
                </div>
        <div class='col-md-3 ticket_bd_yes'  id='' style= 'display:none;' >
			<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Ticket Type</label>
				<select class='mb-2 form-control' name='ticket_type' id='ticket_type' > 
					  <option></option> 
					   
				       <option value='BD'>BD</option>  
		    	  </select> 
				</div>   
            </div>

			<div class='col-md-3 ticket_bd_yes'  id='' style='display:none;'>
			<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Ticket Number</label>
				<input maxlength='25' name='maintainance_request_ticket_no' id='maintainance_request_ticket_no' placeholder='' type='text' value='$maintenance_bd_last_code' class='form-control' autocomplete='off' readonly>
				</div>
            </div>
	
			<div class='col-md-3 ticket_bd_yes'  id='' style='display:none;'>
				<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Ticket Date</label>
				<input maxlength='25' name='ticket_date' id='ticket_date' placeholder='' type='date' value='' class='form-control' autocomplete='off' >
				</div>
            </div>
			<div class='col-md-3 ticket_bd_yes'  id='' style='display:none;'>
				<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Complaint</label>
				<input maxlength='25' name='complaint' id='complaint' placeholder='' type='text' value='' class='form-control' autocomplete='off' >
			     <input maxlength='25' name='asset_ids' id='asset_id'  type='hidden'  class='form-control' autocomplete='off' required value='".$customer_datas->asset_m_ids."' readonly>
			    <input maxlength='25' name='ticket_created_from' id='ticket_created_from' placeholder='DI' type='hidden' value='DI' class='form-control' autocomplete='off' readonly >
			
				<input maxlength='25' name='technician_id' id='technician_id'  type='hidden'  class='form-control' autocomplete='off' required value='".$login_user->id."' readonly>
         	</div>
            </div>
			 
			 
				<div class='col-md-3 ticket_bd_yes'  id='' style='display:none;'>
				<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Status</label>
				<input maxlength='25' name='status' id='status' placeholder='Pending' type='text' value='Pending' class='form-control' autocomplete='off' readonly >
				</div>
            </div>

            </div>  
         
        <div class='page-title-heading text-white'><h4 style='background:#5bb6e6; padding: 8px 3px 8px 10px;' >Check List </h4></div>

        <input id='customer_latitude'  value=' ".$customer_datas->latitude ."' type='hidden'>
        <input id='customer_longitude'  value=' ".$customer_datas->longitude ."' type='hidden'>
	      ";
	    	 
	   foreach($get_check_type as $check_d)
		{ 
		  $html .= "<h6><u><b>
            ".ucfirst($check_d->description)."</b></u></h6><br>
            ";
         
		 foreach($check_data[$check_d->id] as $p_data)
		 { 
      
       foreach($p_data as $key => $pm_s){      
       
		$html .= "<div class='form-row'>
      <div class='col-md-6'  id='distributor_div'>
		        <div class='position-relative form-group'>
              <label for='cat_region' class='ml-2 font-weight-bold'>
			         ".ucfirst($pm_s->pm_services)."   </label>
              <div class='col-md-4' style='margin-top:-30px;'>
              <label class='switch' style='margin:0px 0px 0px 80px; !important'>
                <input type='hidden' id='checkbox' name='check_box[".$pm_s->id."]' style='margin-left:100px' value='0' >
                <input type='checkbox' id='checkbox' name='check_box[".$pm_s->id."]' style='margin-left:100px' value='1' >
                  
                <span class='slider round'></span>
              </label>
             </div>
			 <div style='margin:0px 0px 0px 40px;'>
               <input maxlength='25' name='check_list_name1[".$pm_s->id."]' id='check_list_name'  class='form-control' autocomplete='off' 
                 value='' type='text' style='margin: -39px 0px 0px 200px;' placeholder='Enter The Comment'>
			        <input maxlength='25' name='check_list1[".$pm_s->id."] id='check_list' type='hidden'  class='form-control' autocomplete='off'   value='".$pm_s->pm_services."' >
			        <input maxlength='25' name='check_type_id1[".$pm_s->id."]' id='check_type_id' type='hidden'  class='form-control' autocomplete='off'   value='".$check_d->id."' > 
            </div> 
            </div>  
      </div> 
      </div>
      </br>
    ";
		  
    }
    }
    $html .= "</div><br><br>
    ";
			}
    
     
     $html .="	<div class='modal mt-5 fade'  id='view' role='dialog' abindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'>
         <div class='modal-dialog mt-5 ' role='document'>
         <div class='modal-content ' > 
           <div class='modal-header'>
           <h5 class='modal-title' id='exampleModalLabel'>QR Code</h5>
             <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
             <span aria-hidden='true'>&times;</span>
             </button>
           </div>
             
           <div class='modal-body'>
             <div class='card-body d-flex justify-content-center'> ";
                  
              $html .="        
					  ".QrCode::size(300)->generate('Serial Number : ".$customer_datas->serial_number." \nModel Number : ".$customer_datas->model_number."')."       ";
                   
       			 $html .="
              </div>  
           </div>  
           <div class='modal-footer'>
           <button type='button' class='btn btn-default' data-dismiss='modal'>Close</button>
           </div>
         </div>  
         </div>  
       </div> 
      ";
	  
      $return['html'] = $html;
      echo json_encode($return);die;   
}
 
   public function save(Request $request)
      {
         
		  $current = Carbon::now();
			$save_data=new AssetMaintenanceRequestModels;
       
         $before_s_images=$request->file('before_service_image');
        
           if($before_s_images)
          { 
           
            $filenameWithExt = $request->file('before_service_image')->getClientOriginalName();
           // Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
           // Get just ext
           $extension = $request->file('before_service_image')->getClientOriginalExtension();
           //Filename to store
          $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
           // Upload Image
            $path2 = $request->file('before_service_image')->storeAs('public/maintainancerequest', $fileNameToStore);
           }
       
          else
         {
          $path2 = '';
         }	 	
		  
		  $after_service_i=$request->file('after_service_image');
        
           if($after_service_i)
          { 
         
            $filenameWithExt = $request->file('after_service_image')->getClientOriginalName();
           // Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
           // Get just ext
           $extension = $request->file('after_service_image')->getClientOriginalExtension();
           //Filename to store
          $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
           // Upload Image
            $path1 = $request->file('after_service_image')->storeAs('public/maintainancerequest', $fileNameToStore);
           }
       
          else
         {
          $path1 = '';
         }	 	
		 
		  $asset_working_i=$request->file('asset_working_image');
         
           if($asset_working_i)
          { 
           
            $filenameWithExt = $request->file('asset_working_image')->getClientOriginalName();
           // Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
           // Get just ext
           $extension = $request->file('asset_working_image')->getClientOriginalExtension();
           //Filename to store
          $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
           // Upload Image
            $path = $request->file('asset_working_image')->storeAs('public/maintainancerequest', $fileNameToStore);
           }
       
          else
         {
          $path = '';
         }	 	
		  
		 $customre_si=$request->file('customre_singnature');
         
           if($customre_si)
          { 
           
            $filenameWithExt = $request->file('customre_singnature')->getClientOriginalName();
           // Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
           // Get just ext
           $extension = $request->file('customre_singnature')->getClientOriginalExtension();
           //Filename to store
          $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
           // Upload Image
            $paths = $request->file('customre_singnature')->storeAs('public/maintainancerequest', $fileNameToStore);
           }
       
          else
         {
          $paths = '';
         }	 	 
       
         
			  $save_data=array(
									 
		     'maintainance_request'     =>  $request->maintainance_request,
				 'time_in'                      =>  $request->time_in,
				 'time_out'                =>  $request->time_out,
				 'call_duration'                  =>  $request->call_duration,
				 'customer_id'                  =>  $request->customer,
				 'address'                    =>  $request->address, 
				 'city'                      =>  $request->city,
				 'country'                        =>  $request->country,
				 'contanct_no'                   =>  $request->contanct_no,
				 'email_id'                   =>  $request->email_id,
				 'technician_name'                   =>  $request->technician_name,
				 'technician_comment'                   =>  $request->technician_comment,
				 'asset_id'                   =>  $request->asset_id,
				 'model_no'                   =>  $request->model_no,
				 'serial_no'                   =>  $request->serial_no,
				 'bd_ticket'                   =>  $request->bd_ticket,
				 'any_comment'                   =>  $request->any_comment,
				 'before_service_image'                      =>  $path2,
				 'after_service_image'                      =>  $path1,
				 'customre_singnature'                      =>  $paths,
				 'asset_working_image'                      =>  $path,
				  'created_at'                       => $current,
				);
		  
		   $header_id =DB::table('tbl_asset_maintainance_request_header')->insertGetId($save_data);
		 
       if($request['check_type_id1']!=''){
	  foreach($request['check_type_id1'] as $key => $n)
			  {
		  $data2=array
				(
					   
					 'header_id'       => $header_id,
					 'check_type_id'      => $request->check_type_id1[$key],
					 'check_list'        => $request->check_list1[$key],
					 'check_list_name' => $request->check_list_name1[$key],
					 'check_box'       => $request->check_box[$key], 
					 'created_at'      => $current,
				 );
				  
			 
			   DB::table('tbl_asset_maintainance_request_details')->insert($data2); 
					}
        }
	   if ($request->any_bd_ticket==1)   {  
						 
				$data5=array
			  	(
					   
					 'ticket_from_id'       => $header_id,
					 'bd_ticket'      => $request->any_bd_ticket,
					 'ticket_type'        => $request->ticket_type,
					 'maintainance_request_ticket_no' => $request->maintainance_request_ticket_no,
					 'ticket_date'       => $request->ticket_date, 
					 'complaint'       => $request->complaint, 
					 'asset_id'       => $request->asset_ids, 
					 'technician_id'       => $request->technician_id, 
					 'ticket_created_from'       => $request->ticket_created_from, 
					 'status'       => $request->status, 
					 'created_at'      => $current,
				 ); 
				                
			    DB::table('tbl_maintainance_request_bd')->insert($data5); 
					}   
					 
			 	   
         return redirect(route('asset_maintenance_request_list'))->with('successMessage','Maintainance Request Added Successfully');

      }
	  
	  public function view($id)
	  {  
	    $final = array();
	  
		   $get_data = DB::table('tbl_asset_maintainance_request_header')
		    ->leftJoin('tbl_country','tbl_asset_maintainance_request_header.country','=','tbl_country.id')
			  ->leftJoin('tbl_salesman','tbl_asset_maintainance_request_header.technician_name','=','tbl_salesman.id')
        ->leftJoin('tbl_city','tbl_asset_maintainance_request_header.city','=','tbl_city.id')
        ->leftJoin('tbl_customer','tbl_asset_maintainance_request_header.customer_id','=','tbl_customer.id')
        ->leftJoin('tbl_asset_master','tbl_asset_maintainance_request_header.asset_id','=','tbl_asset_master.id')
        ->select('tbl_asset_maintainance_request_header.*','tbl_country.country_name',
		    'tbl_city.city_name','tbl_customer.customer_name','tbl_customer.latitude','tbl_customer.longitude','tbl_asset_master.asset_code',
		    'tbl_salesman.salesman_name')
		    ->where('tbl_asset_maintainance_request_header.id', '=',$id)
		    ->get()->first();
		    if (!is_object($get_data)) {
          return redirect(route('asset_maintenance_request_list'))->with('successMessage', "No Record Found");
            } 
			$get_details = DB::table('tbl_asset_maintainance_request_details')
			  ->leftJoin('tbl_check_type','tbl_asset_maintainance_request_details.check_type_id','=','tbl_check_type.id')
			  ->select('tbl_asset_maintainance_request_details.check_type_id','tbl_check_type.check_code','tbl_check_type.description','tbl_asset_maintainance_request_details.check_list','tbl_asset_maintainance_request_details.check_list_name')
			  ->where('tbl_asset_maintainance_request_details.header_id', '=',$id)
		    ->get()->all();
   
			 foreach($get_details as $key =>  $details)  
        {  
          $final[$details->check_type_id][$details->check_list] =  $details->check_list_name; 
        }	
     
			$get_data_bd = DB::table('tbl_maintainance_request_bd') 
		   ->select('tbl_maintainance_request_bd.*') 
		   ->where('tbl_maintainance_request_bd.ticket_from_id', '=',$id)
		   ->get()->first();
		   
		    $get_check_type = DB::table('tbl_asset_maintainance_request_details')
			  ->leftJoin('tbl_check_type','tbl_asset_maintainance_request_details.check_type_id','=','tbl_check_type.id')
			  ->select('tbl_asset_maintainance_request_details.check_type_id','tbl_check_type.check_code','tbl_check_type.description','tbl_asset_maintainance_request_details.check_list','tbl_asset_maintainance_request_details.check_list_name')
			  ->where('tbl_asset_maintainance_request_details.header_id', '=',$id)
		    ->get();
        
        $check_data=array();
        foreach($get_check_type as   $check_value){
        
          $check_data[$check_value->check_type_id][$key] = $gets = DB::table('tbl_asset_maintainance_request_details')
			     ->leftJoin('tbl_check_type','tbl_asset_maintainance_request_details.check_type_id','=','tbl_check_type.id')
			     ->select('tbl_asset_maintainance_request_details.check_type_id','tbl_check_type.check_code',
		      	'tbl_check_type.description',
			      'tbl_asset_maintainance_request_details.check_box',
			      'tbl_asset_maintainance_request_details.check_list',
			      'tbl_asset_maintainance_request_details.check_list_name')
			       ->where('tbl_asset_maintainance_request_details.header_id', '=',$id) 
				   ->where('tbl_asset_maintainance_request_details.check_type_id', '=',$check_value->check_type_id) 
		       ->get();
 
			    $check_data[$check_value->check_type_id]['name']=$check_value->description;
         
        }
       
			
			return view('Field_Services.asset_maintenance_request_view',compact('get_data_bd','get_check_type','get_data','get_details','final','check_data'));
	  }
}

    