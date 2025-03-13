<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SendforRepairModel;
use App\Models\SupplierModel;
use App\Models\AssetMasterModel;
use App\Models\AssetLocationModel;
use App\Models\RepairReturnModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetRepairReturnController extends Controller
{
    public function add(){

      $result = DB::table('tbl_sendrepair_return')
		->select('tbl_sendrepair_return.repair_return_code','tbl_sendrepair_return.id')->get()->sortByDesc('id')->first();
			 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->repair_return_code;
		  }
		else
		  {
			 $getcode = $result->repair_return_code; 
			 $last_code = ++$getcode;
		  }
     
        $login_data = session()->all();
         
         $login_user = DB::table('tbl_user')
               ->select('tbl_user.*')
               ->where('id',$login_data["user_id"])->get();  
       $asset = SendforRepairModel::where('status', '=', 'Approved')->where('return_flag','0')->OrderByDesc('id')->get(); 
       $vendor = SupplierModel::where('status','=','active')->OrderByDesc('id')->get();
       $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
    return view('Field_Services.asset_repair_return',compact('asset','vendor','login_user','location','last_code'));
    
   }
   public function save(Request $request){ 
        // dd($request);
        $current = Carbon::now();
        $user_id=Session::get('user_id');		
    $save=new RepairReturnModel; 
    if($request->updated_id){
        
           $save = RepairReturnModel::find($request->updated_id); 
            $save->send_for_repair_code     =$request->send_for_repair_code;
            $save->asset_id          	      =$request->asset;
            $save->asset_tag_no   	        =$request->tag_no;
            $save->location_id            	=$request->location_id;
            $save->repair_return_code   		=$request->repair_return_code;            
            $save->vendor_id   		          =$request->vendor_id;
            $save->returned_date            =$request->returned_date;
            $save->return_date   	          =$request->return_date;
            $save->entered_by   			      =$request->entered_by;
            $save->entered_date   		    	=$request->entered_date;            
            $save->check_out_date           =$request->check_out_date;
            $save->remark                   =$request->remark;
            $save->returned_by              =$request->returned_by;
            $save->status                   =$request->status;

            $save->updated_at               =$current;
            $save->updated_user             = Session::get('user_id');
            $save->company_id               = Session::get('company_id');
            $save->save();
    
          return redirect(route('asset_repair_return_list'))->with('successMessage','Repair Return Updated Successfully');
    
     }
     else{

          DB::beginTransaction();
          try{ 

              $save->send_for_repair_code     =$request->send_for_repair_cxode;
              $save->asset_id          	      =$request->asset;
              $save->asset_tag_no   	        =$request->tag_no;
              $save->location_id            	=$request->location_id;
              $save->repair_return_code   		=$request->repair_return_code;            
              $save->vendor_id   		          =$request->vendor_id;
              $save->returned_date            =$request->returned_date;
              $save->return_date   	          =$request->return_date;
              $save->entered_by   			      =$request->entered_by;
              $save->entered_date   		    	=$request->entered_date;            
              $save->check_out_date           =$request->check_out_date;
              $save->remark                   =$request->remark;
              $save->returned_by              =$request->returned_by;
              $save->status                   =$request->status;
              $save->created_user             = Session::get('user_id');
              $save->created_at               =$current;
              $save->company_id               = Session::get('company_id');
              $save->save();
            
            DB::table('tbl_sendforrepair')
             ->where('tbl_sendforrepair.id', $request->send_for_repair_code)
             ->update([
                'return_flag' => '1' ,
                'repair_return_status' => $request->status
              ]);   

              DB::commit();
              return redirect(route('asset_repair_return_list'))->with('successMessage','Repair Return Added Successfully');	
           
            }
      
            catch (\Exception $exception)
             {
              
              DB::rollback();
      
              if ($exception->getCode() == 23000)
               {
                return redirect(route('asset_repair_return_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
               }
              else
               {
                return redirect(route('asset_repair_return_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
               }
              
             }
              catch (\Throwable $exception)
             {
                
               DB::rollback();
               return redirect(route('asset_repair_return_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
             }

    }		

    }

    public function view($id){
       
      $get_data = DB::table('tbl_sendrepair_return') 
      ->leftjoin('tbl_supplier','tbl_sendrepair_return.vendor_id','=','tbl_supplier.id')
      ->leftjoin('tbl_sendforrepair','tbl_sendrepair_return.send_for_repair_code','=','tbl_sendforrepair.id')
      ->leftjoin('tbl_asset_location','tbl_sendrepair_return.location_id','=','tbl_asset_location.id')
      ->leftjoin('tbl_asset_master','tbl_sendrepair_return.asset_id','=','tbl_asset_master.id')
      ->leftjoin('tbl_user','tbl_sendrepair_return.entered_by','=','tbl_user.id')
      ->leftjoin('tbl_user as cancel_user','tbl_sendrepair_return.cancel_by','=','cancel_user.id')
      ->leftjoin('tbl_user as approved_user','tbl_sendrepair_return.approved_by','=','approved_user.id') 

      ->select('tbl_sendrepair_return.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_asset_master.asset_description','tbl_asset_master.asset_code','tbl_asset_location.asset_location_code','tbl_asset_location.location_name','tbl_user.first_name','approved_user.first_name as approved_name','cancel_user.first_name as cancel_name','tbl_sendforrepair.send_for_repair_code as sendforrepair_code')
      ->where('tbl_sendrepair_return.id' , $id)
      ->get()->first();
      return view('Field_Services.asset_repair_return_view',compact('get_data'));
      //dd($get_data);
    }
    public function get_forrepair_detials($id){
          
          $get_data = DB::table('tbl_sendforrepair') 
          ->leftjoin('tbl_supplier','tbl_sendforrepair.vendor_id','=','tbl_supplier.id')
          ->leftjoin('tbl_asset_location','tbl_sendforrepair.location_id','=','tbl_asset_location.id')
          ->leftjoin('tbl_asset_master','tbl_sendforrepair.asset_id','=','tbl_asset_master.id')
          ->leftjoin('tbl_user','tbl_sendforrepair.entered_by','=','tbl_user.id')
          ->leftjoin('tbl_user as cancel_user','tbl_sendforrepair.cancel_by','=','cancel_user.id')
          ->leftjoin('tbl_user as approved_user','tbl_sendforrepair.approved_by','=','approved_user.id') 

          ->select('tbl_sendforrepair.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_asset_master.asset_description','tbl_asset_master.asset_code','tbl_asset_location.asset_location_code','tbl_asset_location.location_name','tbl_user.first_name','approved_user.first_name as approved_name','cancel_user.first_name as cancel_name')
          ->where('tbl_sendforrepair.id' , $id)
          ->get();
            //  dd($get_data);
	   echo json_encode($get_data[0]);
         die;
    }

    public function list(){
        
        $get_data = DB::table('tbl_sendrepair_return') 
          ->select('tbl_sendrepair_return.*')->get();
      
        return view('Field_Services.asset_repair_return_list',compact('get_data'));
    }

    public function asset_repair_return_list_ajax(Request $request)
     {
    
        $get_data = DB::table('tbl_sendrepair_return')
          ->leftjoin('tbl_supplier','tbl_sendrepair_return.vendor_id','=','tbl_supplier.id')
          ->leftjoin('tbl_sendforrepair','tbl_sendrepair_return.send_for_repair_code','=','tbl_sendforrepair.id')
          ->leftjoin('tbl_asset_master','tbl_sendrepair_return.asset_id','=','tbl_asset_master.id')
          ->select('tbl_sendrepair_return.*','tbl_supplier.supplier_name','tbl_asset_master.asset_description','tbl_sendforrepair.send_for_repair_code')->get();
  
          $stock_requests = [];
          foreach ($get_data as $key => $get_filters) {
            $stock_requests[$key]['repair_return_code'] = $get_filters->repair_return_code;
            $stock_requests[$key]['send_for_repair_code'] =  $get_filters->send_for_repair_code;  
            $stock_requests[$key]['returned_date'] = date("d-m-Y", strtotime($get_filters->returned_date));
            $stock_requests[$key]['supplier_name'] = $get_filters->supplier_name;
            $stock_requests[$key]['asset_description'] = $get_filters->asset_description;
            $stock_requests[$key]['return_date'] = date("d-m-Y", strtotime($get_filters->return_date));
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
                  <a class="dropdown-item" href="asset_repair_return_view/' . $stock_requests['id'] .'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  
        
                </ul>
              </div>';
        
              return $edit_button;
            })
            ->rawColumns(['action'])
            ->make(true);
      
     }
      
}
