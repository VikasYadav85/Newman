<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetMasterModel;
use App\Models\CustomerModel;
use App\Models\CheckTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\AssetMaintenanceRequestModels;
use App\Models\AssetDaillyInspectionMaintainanceModel;
use App\Models\DailyInspectionModel;
use App\Models\AssetMaintenanceTypeModel;
use App\Models\AssetLocationModel;
use App\Models\EmployeesModel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use QrCode; 
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class MaintenanceRequestController extends Controller
{
    public function list(){
       
        return view('Field_Services.maintenance_request_list');
    }

    public function maintenance_request_list_ajax(Request $request){
     
		  $current_date=date("Y-m-d");
		if ($request->ajax()) {
		 
           $get_data = DB::table('tbl_asset_maintainance_request')
		     ->leftJoin('tbl_asset_master', 'tbl_asset_maintainance_request.asset_description', '=', 'tbl_asset_master.id')
			   ->leftJoin('tbl_asset_location', 'tbl_asset_maintainance_request.location', '=', 'tbl_asset_location.id') 
			   ->leftJoin('tbl_customer', 'tbl_asset_maintainance_request.customer', '=', 'tbl_customer.id')
			   ->leftJoin('tbl_employees', 'tbl_asset_maintainance_request.technician', '=', 'tbl_employees.id')
			   ->select('tbl_asset_maintainance_request.created_at','tbl_asset_maintainance_request.*',
		  	 'tbl_asset_maintainance_request.id',
			   'tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_location.location_name',
			   'tbl_asset_location.asset_location_code','tbl_customer.customer_code','tbl_customer.customer_name',
			  'tbl_employees.position') 
			    ->orderBy('tbl_asset_maintainance_request.id', 'DESC'); 
     if(count($request->all()) < 1)
		   {
			$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_asset_maintainance_request.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
		   }	
		    
			if($request->get('fromdates') != ''){
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_asset_maintainance_request.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
			}
    //   $status = explode (" ",$request->get('statuss'));
    //    dd($status);
		//   if($request->get('statuss') != ''){
		// 	  $get_data->whereIn('tbl_asset_maintainance_request.status' ,$status);
		//   }  
		   
				 
			   $get_filtered_datas=$get_data->get()->all(); 
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
                  $stock_requests[$key]['maintenance_request_no']=$get_filters->maintenance_request_no;
                  $stock_requests[$key]['maintenance_request_date']=date("d-m-Y",strtotime($get_filters->maintenance_request_date));
                  $stock_requests[$key]['asset_code']=ucfirst($get_filters->asset_code .' - '. ucfirst($get_filters->asset_description));
                  $stock_requests[$key]['asset_tag']=ucfirst($get_filters->asset_tag);
                  $stock_requests[$key]['technician']=  ucfirst($get_filters->position);
                  $stock_requests[$key]['priority']=ucfirst($get_filters->priority); 
                  $stock_requests[$key]['id']    = $get_filters->id;
				          $stock_requests[$key]['status']    = ucfirst($get_filters->status);
                 }
			  
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown">
				   <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                    <i class="fas fa-ellipsis-v"></i>
				  </button> 
				   <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
          <a class="dropdown-item" href="maintenance_request_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
				  </a> 
           '; 
          if($stock_requests['status']=='Pending'){
            $edit_button .=' <a class="dropdown-item" href="maintenance_request/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul></div>';
             } 
				   
                 return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
  }

    public function add(){
      $result = AssetMaintenanceRequestModels::select('id','maintenance_request_no')
      ->orderByDesc('id')
      ->first();
        // $result =AssetMaintenanceRequestModels::get()->sortByDesc('id')->first();
            if($result=='')
              {  
                $getcode = ManageCodeModel::where('id', 1)->first();
                $last_code = $getcode->maintainance_request;
              }
              //maintenance_request_no
            else
              {
                 $getcode = $result->maintenance_request_no; 
                 $last_code = ++$getcode; 
              }
              
              $login_data = session()->all(); 
              $login_user = DB::table('tbl_user')
                ->select('tbl_user.*')
          ->where('id',$login_data["user_id"])->get(); 
             $customer = CustomerModel::where('customer_type','=','1')->where('status','=','active')->OrderByDesc('id')->get();
             $asset =  AssetMasterModel::where('status','=','available')->OrderByDesc('id')->get();
             $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
             $maintance_type = AssetMaintenanceTypeModel::where('status','=','active')->OrderByDesc('id')->get();
             $technician = EmployeesModel::where('status','=','active')->OrderByDesc('id')->get(); 

              return view('Field_Services.maintenance_request',compact('login_user','last_code','technician','maintance_type','asset','location','customer'));
            }

            public function edit($id){
       
              $get_data =AssetMaintenanceRequestModels::where('id','=',$id)->first();
                  
                    $login_data = session()->all(); 
                    $login_user = DB::table('tbl_user')
                      ->select('tbl_user.*')
                ->where('id',$login_data["user_id"])->get(); 
                   $customer = CustomerModel::where('customer_type','=','1')->where('status','=','active')->OrderByDesc('id')->get();
                   $asset =  AssetMasterModel::where('status','=','available')->OrderByDesc('id')->get();
                   $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
                   $maintance_type = AssetMaintenanceTypeModel::where('status','=','active')->OrderByDesc('id')->get();
                   $technician = EmployeesModel::where('status','=','active')->OrderByDesc('id')->get(); 
      
                    return view('Field_Services.maintenance_request',compact('login_user','get_data','technician','maintance_type','asset','location','customer'));
                  }

                  public function get_maintnance_request_data($id){
                    $data=explode(',',$id);
                    $get_asset = DB::table('tbl_asset_master')->select('tbl_asset_master.asset_tag_id')
                    ->whereIn('tbl_asset_master.id',$data)
                    ->orderBy('id','desc')
                    ->get(); 
                     echo json_encode($get_asset[0]);
                       die;
                  }
          public function view($id){

                  $get_viewdata = DB::table('tbl_asset_maintainance_request')
                  ->leftJoin('tbl_asset_master', 'tbl_asset_maintainance_request.asset_description', '=', 'tbl_asset_master.id')
                  ->leftJoin('tbl_asset_location', 'tbl_asset_maintainance_request.location', '=', 'tbl_asset_location.id') 
                  ->leftJoin('tbl_customer', 'tbl_asset_maintainance_request.customer', '=', 'tbl_customer.id')
                  ->leftJoin('tbl_employees', 'tbl_asset_maintainance_request.technician', '=', 'tbl_employees.id')
                  ->leftJoin('tbl_maintenance_type', 'tbl_asset_maintainance_request.maintenance_type', '=', 'tbl_maintenance_type.id')
                  ->leftJoin('tbl_user', 'tbl_asset_maintainance_request.entered_by', '=', 'tbl_user.id')
                  ->select('tbl_asset_maintainance_request.created_at','tbl_asset_maintainance_request.*',
                  'tbl_asset_maintainance_request.id',
                  'tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_location.location_name',
                  'tbl_asset_location.asset_location_code','tbl_customer.customer_code','tbl_customer.customer_name',
                  'tbl_employees.emp_code','tbl_employees.emp_name','tbl_maintenance_type.type_code','tbl_maintenance_type.type_description','tbl_user.first_name','tbl_user.last_name') 
                 ->where('tbl_asset_maintainance_request.id',$id)
                 ->get()
                 ->first();
                // dd($get_viewdata);
                 return view('Field_Services.maintenance_request_view',compact('get_viewdata'));

          }
            public function save(Request $request){ 
              
                $save=new AssetMaintenanceRequestModels; 

                $maintance_image1=$request->file('image1');
		   
                if($maintance_image1)
                 {  
                  // dd($maintance_image1);
                    $filenameWithExt = $request->file('image1')->getClientOriginalName();
                  // Get just filename
                  $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
                    // Get just ext
                  $extension = $request->file('image1')->getClientOriginalExtension();
                  //Filename to store
                  $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
                    // Upload Image
                  $path1 = $request->file('image1')->storeAs('public/maintancerequeste', $fileNameToStore);
                 }
                  elseif($request->updated_id !='' && $maintance_image1 == '')
                   {
                      $old_path = AssetMaintenanceRequestModels::find($request->updated_id);
                      $path1= $old_path->image1;
                  
                   }   
                  else 
                   {
                     $path1 = '';
                   }		   

                   $maintance_image2=$request->file('image2');
                   //dd($maintance_image2);
                   if($maintance_image2)
                    {  
                      
                       $filenameWithExt = $request->file('image2')->getClientOriginalName();
                     // Get just filename
                     $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
                       // Get just ext
                     $extension = $request->file('image2')->getClientOriginalExtension();
                     //Filename to store
                     $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
                       // Upload Image
                     $path2 = $request->file('image2')->storeAs('public/maintancerequeste', $fileNameToStore);
                    }
                     elseif($request->updated_id !='' && $maintance_image2 == '')
                      {
                         $old_path = AssetMaintenanceRequestModels::find($request->updated_id);
                         $path2= $old_path->image2;
                     
                      }   
                     else 
                      {
                        $path2 = '';
                      }		   
              
              if($request->updated_id){
                 
              $save = AssetMaintenanceRequestModels::find($request->updated_id); 
                  $save->maintenance_request_no   =$request->maintenance_request_no;
                  $save->maintenance_request_date =$request->maintenance_request_date;
                  $save->maintenance_type         =$request->maintenance_type;
                  $save->asset_description   	    =$request->asset_description;
                  $save->asset_tag   		        	=$request->asset_tag; 
                  $save->location   	            =$request->location; 
                  $save->customer   	            =$request->customer;
                  $save->priority   		          =$request->priority;
                  $save->status   		            =$request->status;
                  $save->technician   		        =$request->technician;
                  $save->request_note   		      =$request->request_note;
                  $save->entered_by               =$request->entered_by;
                  $save->entered_date   	        =$request->entered_date;
                  $save->image1   	            	=$path1;
                  $save->image2   		          	=$path2;
                  $save->company_id               = Session::get('company_id');
                  $save->updated_user             = Session::get('user_id');
                  $save->save(); 
              
          
              return redirect(route('maintenance_request_list'))->with('successMessage','Maintenance Request Updated Successfully');
              
              }
              else
               {  
          
                DB::beginTransaction();
		             try{

                  $save->maintenance_request_no   = $request->maintenance_request_no;
                  $save->maintenance_request_date = $request->maintenance_request_date;
                  $save->maintenance_type         = $request->maintenance_type;
                  $save->asset_description   	    = $request->asset_description;
                  $save->asset_tag   		        	= $request->asset_tag; 
                  $save->location   	            = $request->location; 
                  $save->customer   	            = $request->customer;
                  $save->priority   		          = $request->priority;
                  $save->status   		            = $request->status;
                  $save->technician   		        = $request->technician;
                  $save->request_note   		      = $request->request_note;
                  $save->entered_by               = $request->entered_by;
                  $save->entered_date   	        = $request->entered_date;
                  $save->image1   	            	= $path1;
                  $save->image2   		          	= $path2;
                  $save->company_id               = Session::get('company_id');
                  $save->created_user             = Session::get('user_id');          
                  $save->save(); 
            
                  DB::commit();
                  return redirect(route('maintenance_request_list'))->with('successMessage','Maintenance Request Added Successfully');	
           
                }

                catch (\Exception $exception)
                {
                  
                  DB::rollback();

                  if ($exception->getCode() == 23000)
                   {
                    return redirect(route('maintenance_request_list'))->with('alertMessage', "Please Reload The Page And Try Again");  
                   }
                  else
                   {
                    return redirect(route('maintenance_request_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                   }
                  
                }
                  catch (\Throwable $exception)
                {
                    
                  DB::rollback();
                  return redirect(route('maintenance_request_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                }

              }
     }
 
}
