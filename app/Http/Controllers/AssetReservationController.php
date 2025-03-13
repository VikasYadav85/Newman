<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetReservationModels;
use App\Models\AssetMasterModel;
use DateTime;
use Session;
use Carbon\Carbon;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetReservationController extends Controller
{
    public function list()
    {
        return view('Field_Services.asset_reservation_list');
    }
 
    public function asset_reservation_list_ajax(Request $request) 
    { 
           ini_set('memory_limit',-1);
           
           if ($request->ajax())
           {
             
             $role=login_role_info();
             
             if($role->is_route_access==1)
              {
                     $get_data = DB::table('tbl_asset_reservation')
                       ->leftjoin('tbl_employees','tbl_asset_reservation.employee_id','=','tbl_employees.id')
                       ->leftjoin('tbl_sites','tbl_asset_reservation.site_id','=','tbl_sites.id')
                       ->leftjoin('tbl_asset_master','tbl_asset_reservation.asset_id','=','tbl_asset_master.id')
                       ->leftjoin('tbl_customer','tbl_asset_reservation.customer_id','=','tbl_customer.id')
                       ->select('tbl_asset_reservation.*','tbl_employees.emp_name','tbl_sites.site_name','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_customer.customer_name')
                       ->whereIn('tbl_customer.route_id',explode(",",$role->route_id))
                       ->orderBy('id', 'DESC')
                       ->get();
              }
             else
              {
                     $get_data = DB::table('tbl_asset_reservation')
                       ->leftjoin('tbl_employees','tbl_asset_reservation.employee_id','=','tbl_employees.id')
                       ->leftjoin('tbl_sites','tbl_asset_reservation.site_id','=','tbl_sites.id')
                       ->leftjoin('tbl_asset_master','tbl_asset_reservation.asset_id','=','tbl_asset_master.id')
                       ->leftjoin('tbl_customer','tbl_asset_reservation.customer_id','=','tbl_customer.id')
                       ->select('tbl_asset_reservation.*','tbl_employees.emp_name','tbl_sites.site_name','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_customer.customer_name')
                       ->orderBy('id', 'DESC')
                       ->get();
              }  
                     
           $warehouse_stock=array();
           foreach($get_data as $key=>$get_filter)
             {
                   $assign_to='';
                   $assign_name = '';
                     if($get_filter->usage==1)
                       {
                       $assign_name =  $get_filter->site_name;
                       $assign_to='Job Site';
                       }else if($get_filter->usage==2){
                       $assign_name =  $get_filter->emp_name;
                       $assign_to='Employee';
                       }else{
                       $assign_name =  $get_filter->customer_name;
                       $assign_to='Customer';
                       }

                   $warehouse_stock[$key]['reservation']  = $get_filter->asset_reservation_code;
                   $warehouse_stock[$key]['asset']        = $get_filter->asset_code .'-'. $get_filter->asset_description;
                   $warehouse_stock[$key]['site_name']    = $assign_name;
                   $warehouse_stock[$key]['assign_to']    = $assign_to;
                   $warehouse_stock[$key]['reserve_date'] = date('d-m-Y',strtotime($get_filter->reserve_date));
                   $warehouse_stock[$key]['status']       = $get_filter->status;
                   $warehouse_stock[$key]['id']           = $get_filter->id;
             }  

           return Datatables::of($warehouse_stock)
             ->addColumn('action', function ($warehouse_stock) {
               $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">';
               if($warehouse_stock['status']=='Pending'){
                 $edit_button ='<a class="dropdown-item" href="asset_reservation/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="asset_reservation_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
               }else{
                 $edit_button = '<a class="dropdown-item" href="asset_reservation_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  </ul> </div>';
               }
              
               return $edit_button;  
             })  
           ->rawColumns(['action'])
           ->make(true);
           }
   }

    public function add()
    { 
      $role=login_role_info();
      
      $result = AssetReservationModels::select('id','asset_reservation_code')
		->orderByDesc('id')
		->first();
		  // $result =AssetReservationModels::get()->sortByDesc('id')->first();
 
		  if($result=='')
		   {
        $getcode = ManageCodeModel::where('id', 1)->first();
        $last_code = $getcode->reservation_code; 
        }
        else
        {
        $getcode = $result->asset_reservation_code;  
        $last_code = ++$getcode; 
        } 

        if($role->is_route_access==1)
        {
          $customer = DB::table('tbl_customer')->OrderByDesc('id')->select('tbl_customer.*')->where('tbl_customer.customer_type',1)->where('status','=','active')->whereIn('route_id',explode(",",$role->route_id))->get();
         }
        else{
          $customer = DB::table('tbl_customer')->OrderByDesc('id')->select('tbl_customer.*')->where('tbl_customer.customer_type',1)->where('status','=','active')->get();
          
        }
      $employee = DB::table('tbl_employees')->select('tbl_employees.*')->where('status','=','active')->OrderByDesc('id')->get();
      $site = DB::table('tbl_sites')->select('tbl_sites.*')->where('status','=','active')->OrderByDesc('id')->get(); 
      $asset = DB::table('tbl_asset_master')->select('tbl_asset_master.*')->where('status','=','available')->OrderByDesc('id')->get();
     
      
		return view('Field_Services.asset_reservation',compact('last_code','site','asset','customer','employee')); 
	}
 
public function edit($id){
  $role=login_role_info();
	   $get_data = AssetReservationModels::find($id);


     if (!is_object($get_data)) {
      return redirect(route('asset_reservation_list'))->with('successMessage', "No Record Found");
        } 

	   $assetdata = DB::table('tbl_asset_master')->select('tbl_asset_master.*')->where('id','=',$get_data->asset_id)->OrderByDesc('id')->get();
   	$get_site = DB::table('tbl_sites')->select('tbl_sites.*')->where('status','=','active')->OrderByDesc('id')->get(); 
    $total_site=count($get_site);
   	$get_employee = DB::table('tbl_employees')->select('tbl_employees.*')->where('status','=','active')->OrderByDesc('id')->get();
    $total_employee=count($get_employee);
	  if($role->is_route_access==1)
        {
          $customer = DB::table('tbl_customer')->select('tbl_customer.*')->OrderByDesc('id')->where('tbl_customer.customer_type',1)->where('status','=','active')->whereIn('route_id',explode(",",$role->route_id))->get();
         }
        else{
          $customer = DB::table('tbl_customer')->select('tbl_customer.*')->OrderByDesc('id')->where('tbl_customer.customer_type',1)->where('status','=','active')->get();
          
        }
    $total_customer=count($customer);
	  
	return view('Field_Services.asset_reservation',compact('get_data','assetdata','get_site','total_site','get_employee','total_employee','customer','total_customer' ));
}
 


    public function get_site($id)
    {
        $data=explode(',',$id);
       
        $get_site = DB::table('tbl_sites')
        ->leftjoin('tbl_city','tbl_sites.city','=','tbl_city.id')
        ->select('tbl_sites.id','tbl_sites.site_code','tbl_sites.site_name','tbl_sites.address','tbl_city.city_name','tbl_sites.city')
        ->whereIn('tbl_sites.id',$data)
        ->orderBy('id','desc')
         ->get();
        echo json_encode($get_site[0]);
         die;
 
    }

    public function get_employee($id)
    {
      $data=explode(',',$id);
       $get_employee = DB::table('tbl_employees')
       ->leftjoin('tbl_asset_department','tbl_employees.department','=','tbl_asset_department.id')
       ->select('tbl_employees.id','tbl_employees.emp_code','tbl_employees.emp_name','tbl_employees.position','tbl_asset_department.name',
       'tbl_employees.department')
       ->where('tbl_employees.status','=','active')
       ->whereIn('tbl_employees.id',$data)
       ->orderBy('id','desc')
       ->get();
     // dd($data);
       echo json_encode($get_employee[0]);
         die;
 
    }

    public function get_customer($id)
    {
          $data=explode(',',$id);
     // dd($id);
       $get_customer = DB::table('tbl_customer')
       ->leftjoin('tbl_city','tbl_customer.city_id','=','tbl_city.id')
       ->leftjoin('tbl_region','tbl_customer.region','=','tbl_region.id')
       ->select('tbl_customer.id','tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.address','tbl_city.city_name',
       'tbl_region.region_name','tbl_customer.city_id','tbl_customer.region')
       ->where('tbl_customer.status','=','active')
       ->where('tbl_customer.customer_type',1)
        ->whereIn('tbl_customer.id',$data)
       ->orderBy('id','desc')
       ->get();
          echo json_encode($get_customer[0]);
         die;
 
    }
 
    public function get_asset($id)
    {
      $data=explode(',',$id);
      $get_asset = DB::table('tbl_asset_master')->select('tbl_asset_master.asset_tag_id')
      ->whereIn('tbl_asset_master.id',$data)
      ->orderBy('id','desc')
      ->get(); 
       echo json_encode($get_asset[0]);
         die;
       }
     
    public function get_duration($outdate,$indate)
    {
         
           $data=explode(',',$outdate);      
           $data1=explode(',',$indate);      
        
         $datetime1 = new DateTime($data[0]);
         $datetime2 = new DateTime($data1[0]);
         $interval = $datetime1->diff($datetime2);
         $days[0] = $interval->format('%a')/7;
           
        $week=array();
        $week['totalweek']= round($days[0],1);
       
        echo json_encode($week);
        die;
    }

    public function view($id)
	 {
		 
		$get_data1=DB::table('tbl_asset_reservation')
        ->leftjoin('tbl_sites','tbl_asset_reservation.site_id','=','tbl_sites.id')
        ->leftjoin('tbl_city as city_tbl','tbl_sites.city','=','city_tbl.id')
        ->leftjoin('tbl_user as user_tbl','tbl_asset_reservation.approved_by','=','user_tbl.id')
        ->leftjoin('tbl_user as users','tbl_asset_reservation.cancel_by','=','users.id')

        ->leftjoin('tbl_asset_master','tbl_asset_reservation.asset_id','=','tbl_asset_master.id')
        ->leftjoin('tbl_employees','tbl_asset_reservation.employee_id','=','tbl_employees.id')
        ->leftjoin('tbl_asset_department','tbl_employees.department','=','tbl_asset_department.id')
        ->leftjoin('tbl_customer','tbl_asset_reservation.customer_id','=','tbl_customer.id')
        ->leftjoin('tbl_city','tbl_customer.city_id','=','tbl_city.id')
        ->leftjoin('tbl_region','tbl_customer.region','=','tbl_region.id')
         ->select('tbl_asset_reservation.*','tbl_sites.site_name','tbl_sites.site_code','tbl_sites.address as site_address','city_tbl.city_name as city','tbl_employees.emp_code','tbl_employees.emp_name','tbl_employees.position','tbl_asset_department.name','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.asset_tag_id','tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.address','tbl_city.city_name','tbl_region.region_name','user_tbl.first_name','users.first_name as user_name')
         ->where('tbl_asset_reservation.id',$id)
        ->get()->first();
        
         if (!is_object($get_data1)) {
          return redirect(route('asset_reservation_list'))->with('successMessage', "No Record Found");
            } 
            return view('Field_Services.asset_reservation_view',compact('get_data1'));
          }

    public function save(Request $request){
             
               $data=new AssetReservationModels;  
         
                    if($request->usage=='1'){

                      $site_id                  = $request->site_id;
                      $site_address             = $request->site_address;
                      $site_city_name                = $request->site_city_name;

                      $employee_id              = null;
                      $employee_position        = null;
                      $employee_department      = null;

                      $customer_id              = null;
                      $customer_city            = null;
                      $customer_address         = null;
                      $customer_region          = null;

                }else if($request->usage=='2'){
                
                      $site_id                  = null;
                      $site_address             = null;
                      $site_city_name           = null;

                      $employee_id             	=$request->employee_id;
                      $employee_position        =$request->emp_position; 
                      $employee_department      =$request->emp_departments;  

                      $customer_id              = null;
                      $customer_city            = null;
                      $customer_address         = null;
                      $customer_region          = null;

                }else if($request->usage=='3'){

                      $site_id                  = null;
                      $site_address             = null;
                      $site_city_name           = null;

                      $employee_id              = null;
                      $employee_position        = null;
                      $employee_department      = null;

                      $customer_region          =$request->cust_region_id;
                      $customer_city            =$request->cust_city_id;
                      $customer_address         =$request->cust_address;
                      $customer_id              =$request->customer_id;

                }

        if($request->updated_id)
        {   
             
                 $data = AssetReservationModels::find($request->updated_id);                
                
                 $data->usage                          	=$request->usage;

                 $data->site_id                        	=$site_id; 
                 $data->site_address                    =$site_address;
                 $data->site_city                       =$site_city_name;

                 $data->employee_id                    	=$employee_id;
                 $data->employee_position               =$employee_position; 
                 $data->employee_department             =$employee_department; 

                 $data->customer_id                    	=$customer_id;
                 $data->customer_region                 =$customer_region;
                 $data->customer_city                   =$customer_city;
                 $data->customer_address                =$customer_address;

                 $data->check_out_date                 	=$request->check_out_date;
                 $data->check_out_time                 	=$request->check_out_time;
                 $data->check_out_hour                 	=$request->check_out_hour;
                 $data->check_in_date                  	=$request->check_in_date;
                 $data->check_in_time                  	=$request->check_in_time;
                 $data->check_in_hour                  	=$request->check_in_hour; 
                 $data->check_reserve_time                =$request->check_reserve_time;
                 $data->check_reserve_hour                =$request->check_reserve_hour; 
                 $data->reserve_date                   	=$request->reserve_date;  
                 $data->total_weeks              		    =$request->total_weeks;
                 $data->exclude_weakends              	=$request->exclude_weakends;
                 $data->remark              	          =$request->remark;
                 $data->reservation_type                =$request->reservation_type;
                 $data->company_id                      = Session::get('company_id');
                 $data->updated_user                    = Session::get('user_id');
                  // dd($data);
				         $currentdate = date('Y-m-d'); 
				      if($request->check_in_date==$currentdate){
				        $asset=AssetMasterModel::find($request->asset_id_hi); 
                $asset->status   			= "1";  
				        $asset->save();
				      } 
                 $data->save(); 
				  
          return redirect(route('asset_reservation_list'))->with('successMessage','Asset Reservation Updated Successfully');
     
        } else
            {
              DB::beginTransaction();
              try{     
                 $data->asset_reservation_code         	=$request->asset_reservation_code;
                 $data->asset_id                       	=$request->asset_id;
                 
                 $data->usage                          	=$request->usage;

                 $data->site_id                        	=$site_id; 
                 $data->site_address                    =$site_address;
                 $data->site_city                       =$site_city_name;

                 $data->employee_id                    	=$employee_id;
                 $data->employee_position               =$employee_position; 
                 $data->employee_department             =$employee_department; 

                 $data->customer_id                    	=$customer_id;
                 $data->customer_region                 =$customer_region;
                 $data->customer_city                   =$customer_city;
                 $data->customer_address                =$customer_address;
                 $data->check_out_date                 	=$request->check_out_date;
                 $data->check_out_time                 	=$request->check_out_time;
                 $data->check_out_hour                 	=$request->check_out_hour;
                 $data->check_in_date                  	=$request->check_in_date;
                 $data->check_in_time                  	=$request->check_in_time;
                 $data->check_in_hour                  	=$request->check_in_hour; 
                 $data->check_reserve_time                =$request->check_reserve_time;
                 $data->check_reserve_hour                =$request->check_reserve_hour;
				         $data->reserve_date                   	=$request->reserve_date; 				 
                 $data->total_weeks              		    =$request->total_weeks;
                 $data->exclude_weakends              	=$request->exclude_weakends;
                 $data->remark              	          =$request->remark;
                 $data->reservation_type                =$request->reservation_type;
                 $data->company_id                      = Session::get('company_id');
                 $data->created_user                    = Session::get('user_id');
				         $data->save(); 
                  
                 $asset=AssetMasterModel::find($request->asset_id);
                 $asset->status   			= "2";
                 $asset->save();
             
                 DB::commit();
                 return redirect(route('asset_reservation_list'))->with('successMessage','Asset Reservation Added Successfully');
                        
                    }

                    catch (\Exception $exception)
                    {
                      
                      DB::rollback();

                      if ($exception->getCode() == 23000)
                      {
                        return redirect(route('asset_reservation_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                      }
                      else
                      {
                        return redirect(route('asset_reservation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                      }
                      
                    }
                      catch (\Throwable $exception)
                    {
                        
                      DB::rollback();
                      return redirect(route('asset_reservation_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                    }



            }
               
             
     }

         public function rejected_resveration(Request $request){
    
                  $current = Carbon::now();
                  $currents = Carbon::now()->format('Y-m-d H:i:s'); 
                  $user_id=Session::get('user_id');
          
                  DB::table('tbl_asset_reservation')
                  ->where('tbl_asset_reservation.id', $request->load_id)
                  ->update([
                      'status' => 'Rejected',
                      'cancel_by'     => $user_id,
                      'cancel_date'   => $current,
                      'reject_reson'  => $request->reason_name
                    ]);   
              
                  return redirect(route('asset_reservation_list'))->with('successMessage','Status Rejected Successfully');
            
            }

      public function reservation_approved($id){

          $current = Carbon::now();
          $currents = Carbon::now()->format('Y-m-d H:i:s'); 
          $user_id=Session::get('user_id'); 
            
             DB::table('tbl_asset_reservation')      
             ->where('tbl_asset_reservation.id', '=', $id)
      
             ->update(['status' => 'Approved',
             'approved_date'  => $current,
             'approved_by'    => $user_id ]);

             return redirect(route('asset_reservation_list'))->with('successMessage','Status Approved Successfully');
        }
   
}
