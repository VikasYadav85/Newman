<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SendforRepairModel;
use App\Models\SupplierModel;
use App\Models\AssetMasterModel;
use App\Models\AssetLocationModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SendForRepairController extends Controller
{
    public function add(){

      $result = DB::table('tbl_sendforrepair')
		->select('tbl_sendforrepair.send_for_repair_code','tbl_sendforrepair.id')->get()->sortByDesc('id')->first();
			 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->send_for_repair_code;
		  }
		else
		  {
			 $getcode = $result->send_for_repair_code; 
			 $last_code = ++$getcode;
		  }
     
        $login_data = session()->all();
         
         $login_user = DB::table('tbl_user')
               ->select('tbl_user.*')
               ->where('id',$login_data["user_id"])->get(); 
               
       $asset = AssetMasterModel::where('status', '=', 'available')->OrderByDesc('id')->get();

      //dd($asset);
       $vendor = SupplierModel::where('status','=','active')->OrderByDesc('id')->get();
       $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
    return view('Field_Services.add_send_forrepair',compact('asset','vendor','login_user','location','last_code'));
    
   }

   public function edit($id){
 
   $get_data = SendforRepairModel::find($id);
		 
   $login_data = session()->all(); 
   $login_users = DB::table('tbl_user')
   ->select('tbl_user.*')
   ->where('id',$login_data["user_id"])->get(); 
   
   if (!is_object($get_data)) {
     return redirect(route('asset_send_for_repair_list'))->with('successMessage', "No Record Found");
     } 
   $asset =DB::table('tbl_asset_master')
   ->select('tbl_asset_master.*')
    ->where('tbl_asset_master.status','=','available')
    ->orderBy('id','desc')
   ->get();
   //dd($asset);
   $vendor = SupplierModel::where('status','=','active')->OrderByDesc('id')->get();
   $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
   
       return view('Field_Services.add_send_forrepair',compact('get_data','asset','vendor','location','login_users'));
   }


   public function save(Request $request){ 
       // dd($request);
        $current = Carbon::now();
        $user_id=Session::get('user_id');		
    $save=new SendforRepairModel; 
    if($request->updated_id){
        
           $save = SendforRepairModel::find($request->updated_id); 
            $save->send_for_repair_code     =$request->send_for_repair_code;
            $save->asset_id          	      =$request->asset;
            $save->asset_tag_no   	        =$request->tag_no;
            $save->location_id            	=$request->location_id;
            $save->description   		        =$request->description;            
            $save->vendor_id   		          =$request->vendor_id;
            $save->repair_cost              =$request->repair_cost;
            $save->return_date   	          =$request->return_date;
            $save->entered_by   			      =$request->entered_by;
            $save->entered_date   		    	=$request->entered_date;            
            $save->check_out_date           =$request->check_out_date;
            $save->requested_by             =$request->requested_by;
            $save->quantity                 =$request->quantity;
            $save->solution_recommendation  =$request->solution_recommendation;
            $save->updated_at               =$current;
            $save->updated_user             = Session::get('user_id');
            $save->company_id               = Session::get('company_id');
            $save->save();
    
    return redirect(route('asset_send_for_repair_list'))->with('successMessage','Send For Repair Updated Successfully');
    
     }else{ 
      DB::beginTransaction();
      try{
            $save->send_for_repair_code     =$request->send_for_repair_code;
            $save->asset_id          	      =$request->asset;
            $save->asset_tag_no   	        =$request->tag_no;
            $save->location_id            	=$request->location_id;
            $save->description   		        =$request->description;            
            $save->vendor_id   		          =$request->vendor_id;
            $save->repair_cost              =$request->repair_cost;
            $save->return_date   	          =$request->return_date;
            $save->entered_by   			      =$request->entered_by;
            $save->entered_date   		    	=$request->entered_date;            
            $save->check_out_date           =$request->check_out_date;
            $save->requested_by             =$request->requested_by;
            $save->quantity                 =$request->quantity;
            $save->solution_recommendation  =$request->solution_recommendation;
            $save->created_user             = Session::get('user_id');
            $save->created_at               =$current;
            $save->company_id               = Session::get('company_id');
            $save->save();
    
            DB::commit();
				    return redirect(route('asset_send_for_repair_list'))->with('successMessage','Send For Repair Added Successfully');	
        
						
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_send_for_repair_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_send_for_repair_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_send_for_repair_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

    }		
    }

    public function view($id){
       
      $get_data = DB::table('tbl_sendforrepair') 
      ->leftjoin('tbl_supplier','tbl_sendforrepair.vendor_id','=','tbl_supplier.id')
      ->leftjoin('tbl_asset_location','tbl_sendforrepair.location_id','=','tbl_asset_location.id')
      ->leftjoin('tbl_asset_master','tbl_sendforrepair.asset_id','=','tbl_asset_master.id')
      ->leftjoin('tbl_user','tbl_sendforrepair.entered_by','=','tbl_user.id')
      ->leftjoin('tbl_user as cancel_user','tbl_sendforrepair.cancel_by','=','cancel_user.id')
      ->leftjoin('tbl_user as approved_user','tbl_sendforrepair.approved_by','=','approved_user.id') 

      ->select('tbl_sendforrepair.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_asset_master.asset_description','tbl_asset_master.asset_code','tbl_asset_location.asset_location_code','tbl_asset_location.location_name','tbl_user.first_name','approved_user.first_name as approved_name','cancel_user.first_name as cancel_name')
      ->where('tbl_sendforrepair.id' , $id)
      ->get()->first();
      return view('Field_Services.asset_send_for_repair_view',compact('get_data'));
      //dd($get_data);
    }
    public function get_forrepair_tag($id){
           $get_data = DB::table('tbl_asset_master') 
		        ->select('tbl_asset_master.*')
			    	->where('id',$id)->get(); 
			     
	   echo json_encode($get_data[0]);
         die;
    }

    public function list(){
        
        $get_data = DB::table('tbl_sendforrepair') 
          ->select('tbl_sendforrepair.*')->get();
          //dd($get_data);
        return view('Field_Services.asset_send_for_repair_list',compact('get_data'));
    }
    public function send_for_repair_list_ajax(Request $request)
    {
        $get_data = DB::table('tbl_sendforrepair')
            ->leftJoin('tbl_supplier', 'tbl_sendforrepair.vendor_id', '=', 'tbl_supplier.id')
            ->leftJoin('tbl_asset_master', 'tbl_sendforrepair.asset_id', '=', 'tbl_asset_master.id')
            ->select('tbl_sendforrepair.*', 'tbl_supplier.supplier_name', 'tbl_asset_master.asset_description')
            ->get();
    
        $stock_requests = [];
        foreach ($get_data as $key => $get_filters) {
            $stock_requests[$key]['send_for_repair_code'] = $get_filters->send_for_repair_code;
            $stock_requests[$key]['check_out_date'] = date("d-m-Y", strtotime($get_filters->check_out_date));
            $stock_requests[$key]['supplier_name'] = $get_filters->supplier_name;
            $stock_requests[$key]['asset_description'] = $get_filters->asset_description;
            $stock_requests[$key]['return_date'] = date("d-m-Y", strtotime($get_filters->return_date));
            $stock_requests[$key]['repair_return_status'] = $get_filters->repair_return_status;
            $stock_requests[$key]['status'] = ucfirst($get_filters->status);
            $stock_requests[$key]['id'] = $get_filters->id;
        }
    
        return Datatables::of($stock_requests)
            ->addColumn('action', function ($stock_request) {
                $edit_button = '<div class="dropdown">
                    <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">';
    
                if ($stock_request['status'] == 'Pending') {
                    $edit_button .= '<a class="dropdown-item" href="add_send_forrepair/' . $stock_request['id'] .  '"><i class="fas fa-edit" aria-hidden="true"> Edit </i></a>';
                }
    
                $edit_button .= '<a class="dropdown-item" href="asset_send_for_repair_view/' . $stock_request['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View </i></a>
                    </ul>
                </div>';
    
                return $edit_button;
            })
            ->rawColumns(['action'])
            ->make(true);
    }


      public function rejected_send_for_repair(Request $request){
           
          $current = Carbon::now();
          $currents = Carbon::now()->format('Y-m-d H:i:s'); 
          $user_id=Session::get('user_id');

          DB::table('tbl_sendforrepair')
          ->where('tbl_sendforrepair.id', $request->load_id)
          ->update([
              'status' => 'Rejected',
              'cancel_by'     => $user_id,
              'cancel_date'   => $current,
              'reject_reson'  => $request->reason_name
            ]);   
      
          return redirect(route('asset_send_for_repair_list'))->with('successMessage','Status Rejected Successfully');

    }
    
      public function send_for_repair_approved($id){
          $current = Carbon::now();
          $currents = Carbon::now()->format('Y-m-d H:i:s'); 
          $user_id=Session::get('user_id'); 
           
          DB::table('tbl_sendforrepair')      
          ->where('tbl_sendforrepair.id', '=', $id)

          ->update(['status' => 'Approved',
          'approved_date'  => $current,
          'approved_by'    => $user_id ]);

          return redirect(route('asset_send_for_repair_list'))->with('successMessage','Status Approved Successfully');
          }
}
