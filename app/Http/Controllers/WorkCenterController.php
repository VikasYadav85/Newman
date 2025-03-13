<?php

namespace App\Http\Controllers;

use App\Models\WorkCenterModel; 
use Illuminate\Http\Request;
use App\Models\AssetWorkOrder;
use App\Models\SparePartMasterModel;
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

use DateTime; 
use Illuminate\Http\Response;

use PDF;

class WorkCenterController extends Controller
{ 
  
       public function list(){ 

            $work_center=DB::table('tbl_work_center_header')->select('tbl_work_center_header.*')->get();
         
          
           return view('Manufacturing.work_center_list',compact('work_center'));
       }
   
       public function work_center_list_ajax(Request $request)
       { 
   
        if ($request->ajax()) {
         $role = login_role_info();
          $current_date=date("Y-m-d"); 
             $where="";		
           if(count($request->all()) < 1)
             {
               $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
             } 
           if($request->fromdate!='')
             {
               $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
             }
        	if($request->customer_type!='')
             {
               $where .= "AND riheader.id = '".$request->work_center."'";
        
          } 
           
           $get_data = DB::select("SELECT riheader.*, cs.cost_center_name,pt.plant_code,pt.plant_name 
               FROM tbl_work_center_header as riheader 
               left Join tbl_cost_center as cs on riheader.cost_center=cs.id
               left Join plants as pt on riheader.plant_id=pt.id
               WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC"); 
            
            
         $array_data=array();
         foreach($get_data as $key=>$row){ 
   
           $array_data[$key]['work_center_code']      	= $row->work_center_code;
           $array_data[$key]['work_center_date']    		= $row->cost_center_name;
           $array_data[$key]['work_center_name']        = ucfirst($row->work_center_name);
           $array_data[$key]['plant']    		            = ucfirst($row->plant_code) .'-'. ucfirst($row->plant_name);

           $array_data[$key]['operation_hour'] 	 			  = date('H:i',strtotime($row->operation_hour)); 
           $array_data[$key]['to_hour'] 	 			        = date('H:i',strtotime($row->to_hour));  
           $array_data[$key]['status'] 	 				        = $row->status;
           $array_data[$key]['routing_flag'] 	 				  = $row->routing_flag;
           $array_data[$key]['id']         			        = $row->id;
         } 
   
         return Datatables::of($array_data)
         ->addColumn('action', function ($array_data) {
         $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
          <a class="dropdown-item" href="work_center_view/'.$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
          /*  if($array_data['routing_flag']=='0'){ */
                       $edit_button .='<a class="dropdown-item" href="work_center_edit/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
               /*       }  */
                     
                     $edit_button .=' </ul>  </div>';
   
         return $edit_button;
         })
         ->rawColumns(['action'])
         ->make(true); 
   
         }	
        
       }
    //href="asset_work_order_pdf/'.$array_data['id']. '"
   
       public function add(){
          
        
                $result = DB::table('tbl_work_center_header')->select('tbl_work_center_header.work_center_code','tbl_work_center_header.id') ->orderBy('id', 'DESC')->get()->first(); 
   
               if($result=='') 
                 {  
                   $getcode = ManageCodeModel::where('id', 1)->first();
                   $last_code = $getcode->work_center_code;
                 }
                 //work_center_code
               else
                 {
                    $getcode = $result->work_center_code; 
                    $last_code = ++$getcode; 
                 }
                // dd($last_code,$result);
                 $login_data = session()->all(); 
                 $login_user = DB::table('tbl_user')
                   ->select('tbl_user.*')
                   ->where('id',$login_data["user_id"])->get(); 

                 $cost_center=DB::table('tbl_cost_center')->select('tbl_cost_center.*')->get();
                 $plant=DB::table('plants')->select('plants.*')->get();

                    return view('Manufacturing.work_center',compact('login_user','last_code','cost_center','plant'));
               }
   
   
               public function edit($id){
          
                 $get_data =   DB::table('tbl_work_center_header')->select('tbl_work_center_header.*') 
                 ->where('tbl_work_center_header.id','=',$id)->first();
                     
                       $login_data = session()->all(); 
                       $login_user = DB::table('tbl_user')
                         ->select('tbl_user.*')
                   ->where('id',$login_data["user_id"])->get(); 
                      
                      $work_center_opration_details =DB::table('tbl_work_center_opration_details')	  
                       ->select('tbl_work_center_opration_details.*')
                      -> where('tbl_work_center_opration_details.header_id', '=', $id)->get()->all();
                      $work_center_item_description_details = DB::table('tbl_work_center_item_description_details')	  
                      ->select('tbl_work_center_item_description_details.*')
                     -> where('tbl_work_center_item_description_details.header_id', '=', $id)->get()->all();
                     $cost_center=DB::table('tbl_cost_center')->select('tbl_cost_center.*')->get();
                     // dd($get_data);
                    $plant=DB::table('plants')->select('plants.*')->get();

                       return view('Manufacturing.work_center_edit',compact('login_user','get_data','work_center_opration_details','work_center_item_description_details','cost_center','plant'));
                     }
   
                     
     public function view($id)
      {

                $get_data =DB::table('tbl_work_center_header')
                      ->select('tbl_work_center_header.*','tbl_cost_center.cost_center_name') 
                      ->leftjoin('tbl_cost_center','tbl_work_center_header.cost_center','=','tbl_cost_center.id')
                      ->where('tbl_work_center_header.id','=',$id)
                      ->first();

                $work_center_opration_details =DB::table('tbl_work_center_opration_details')	  
                  ->select('tbl_work_center_opration_details.*')
                  ->where('tbl_work_center_opration_details.header_id', '=', $id)->get()->all();
                $work_center_item_description_details = DB::table('tbl_work_center_item_description_details')	  
                  ->select('tbl_work_center_item_description_details.*')
                  -> where('tbl_work_center_item_description_details.header_id', '=', $id)->get()->all();
              
                $plant=DB::table('plants')
                    ->leftjoin('tbl_work_center_header','plants.id','=','tbl_work_center_header.plant_id')
                    ->select('plants.*')
                    ->where('plants.id',$get_data->plant_id)
                    ->first();
              return view('Manufacturing.work_center_view',compact('get_data','work_center_opration_details','work_center_item_description_details','plant'));

        }
        public function save(Request $request){ 
                    //  dd($request);
                  $user_id=Session::get('user_id'); 
                  $current = Carbon::now();
   
                  if($request->updated_id){
   
                   $detail_labour= DB::table('tbl_work_center_item_description_details')
                   ->where('header_id', $request->updated_id)
                   ->get()->first();
                 
                 if($detail_labour!='')   
                     {
                       $detail_labour= DB::table('tbl_work_center_item_description_details')
                       ->where('header_id', $request->updated_id)
                       ->delete();  
                     }
   
                  $detail_spare= DB::table('tbl_work_center_opration_details')
                  ->where('header_id', $request->updated_id)
                  ->get()->first();
                
                if($detail_spare!='')   
                     {
                      $detail_spare= DB::table('tbl_work_center_opration_details')
                      ->where('header_id', $request->updated_id)
                      ->delete();  
                     } 
                   
                       $data3=array( 
                        'work_center_code'                  =>  $request->work_center_code,
                        'work_center_name'                  =>  $request->work_center_name,
                        'plant_id'                          =>  $request->plant,
                        'work_center_date'                  =>  $request->work_center_date,
                        'operation_hour'                    =>  $request->operation_hour,
                        'cost_center'                       =>  $request->cost_center,
                        'to_hour'                           =>  $request->to_hour,
                        'status'                            =>  $request->status,                      
                        'item_description_total'            =>  $request->item_description_totali,
                        'opration_total'                    =>  $request->opration_totali,                          
                        'updated_at'                        =>  $current,
                        'created_user'                      =>  $user_id,
                        'company_id'                        =>  Session::get('company_id'),
                        );
                  
                      DB::table('tbl_work_center_header')->where('id',$request->updated_id)->update($data3);
                      
                foreach($request['item_description'] as $key => $n){ 
            
                    $data2=array(
                           'header_id'                   => $request->updated_id,
                           'item_description'            =>  $request->item_description[$key],
                           'unite_per_hour'              =>  $request->unite_per_hour[$key],
                           'item_description_cost'       =>  $request->item_description_cost[$key], 
                           'updated_at'                        =>  $current,
                           'created_at'                  => $current,
                    
                    );
            
                    DB::table('tbl_work_center_item_description_details')->insert($data2); 
                }
            
                foreach($request['operation'] as $key => $n){
            
                    $data1=array(
                     'header_id'                     => $request->updated_id,
                     'operation'                     =>  $request->operation[$key],
                     'operation_description'         =>  $request->operation_description[$key],
                     'updated_at'                        =>  $current,
                    'created_at'                     => $current,
                    );
            
                    DB::table('tbl_work_center_opration_details')->insert($data1);
                 
                }
                 
                        
             return redirect(route('work_center_list'))->with('successMessage','Work Order Updated Successfully'); 
    
               }
               else{
                DB::beginTransaction();
		            try{
                    $data3=array(
          
                      'work_center_code'        =>  $request->work_center_code,
                      'work_center_name'        =>  $request->work_center_name,
                      'plant_id'                =>  $request->plant,
                      'work_center_date'        =>  $request->work_center_date,
                      'operation_hour'          =>  $request->operation_hour,
                      'cost_center'                       =>  $request->cost_center,
                      'to_hour'                 =>  $request->to_hour,
                      'status'                  =>  $request->status,             
                      'item_description_total'  =>  $request->item_description_totali,
                      'opration_total'          =>  $request->opration_totali,                 
                      'created_at'              =>  $current,
                      'created_user'            =>  $user_id,
                      'company_id'              =>  Session::get('company_id'),
                      );
                    
                    $header_id =DB::table('tbl_work_center_header')->insertGetId($data3);
          
             
            foreach($request['item_description'] as $key => $n){ 
        
                $data2=array(
                        'header_id'              => $header_id,
                        'item_description'       =>  $request->item_description[$key],
                        'unite_per_hour'         =>  $request->unite_per_hour[$key],
                        'item_description_cost'  =>  $request->item_description_cost[$key],                 
                        'created_at'             => $current,           
                );
        
                DB::table('tbl_work_center_item_description_details')->insert($data2); 
            }
        
            foreach($request['operation'] as $key => $n){
        
                $data1=array(
                  'header_id'              => $header_id,
                  'operation'              =>  $request->operation[$key],
                  'operation_description'  =>  $request->operation_description[$key],
                  'created_at'             => $current,
                );
        
                DB::table('tbl_work_center_opration_details')->insert($data1);
              
            }
         
       
        DB::commit();
        return redirect(route('work_center_list'))->with('successMessage','Work Center Added Successfully');
          
			}

			catch (\Exception $exception)
			 {
				
				  DB::rollback();

          if ($exception->getCode() == 23000)
           {
             return redirect(route('work_center_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
           }
          else
           {
            return redirect(route('work_center_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
           }
				
			 }
		  catch (\Throwable $exception)
			 {
					
				    DB::rollback();
            return redirect(route('work_center_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
 
     }
     
    }
   
         public function work_order_pdf($id){
           $current = Carbon::now();
             $currents = Carbon::now()->format('Y-m-d');  
   
              $get_data = DB::table('tbl_asset_work_order_header')
                     ->leftJoin('tbl_asset_master', 'tbl_asset_work_order_header.asset_description', '=', 'tbl_asset_master.id')
                     ->leftJoin('tbl_asset_location', 'tbl_asset_work_order_header.location', '=', 'tbl_asset_location.id') 
                     ->leftJoin('tbl_customer', 'tbl_asset_work_order_header.customer', '=', 'tbl_customer.id')
                     ->leftJoin('tbl_employees', 'tbl_asset_work_order_header.technician', '=', 'tbl_employees.id')
                     ->leftJoin('tbl_asset_maintainance_request', 'tbl_asset_work_order_header.maintenance_request_no', '=', 'tbl_asset_maintainance_request.id')
                     ->select('tbl_asset_work_order_header.created_at','tbl_asset_work_order_header.*','tbl_asset_work_order_header.id',
                     'tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_location.location_name',
                     'tbl_asset_location.asset_location_code','tbl_customer.customer_code','tbl_customer.customer_name as c_name',
                    'tbl_employees.emp_code','tbl_employees.emp_name','tbl_asset_maintainance_request.maintenance_request_no as maintance_code') 
                    ->where('tbl_asset_work_order_header.id',$id)
                    ->get()
                    ->first();
   
                    $get_data_labour_and_service =DB::table('tbl_asset_work_order_labour_details')	  
                    ->select('tbl_asset_work_order_labour_details.*')
                    -> where('tbl_asset_work_order_labour_details.header_id', '=', $id)->get()->all();
                   $get_data_spare_part_details = DB::table('tbl_asset_work_order_spares_details')	  
                   ->select('tbl_asset_work_order_spares_details.*','tbl_spare_part_master.spare_code','tbl_spare_part_master.spare_name')
                   ->leftJoin('tbl_spare_part_master', 'tbl_asset_work_order_spares_details.spare_part', '=', 'tbl_spare_part_master.id') 
                   -> where('tbl_asset_work_order_spares_details.header_id', '=', $id)->get()->all();
                  
                 $pdf=PDF::loadView('Manufacturing.work_center_pdf',compact('get_data','get_data_labour_and_service','get_data_spare_part_details'));
                 return  $pdf->download('work_order.pdf');   
          }
    
   }
   