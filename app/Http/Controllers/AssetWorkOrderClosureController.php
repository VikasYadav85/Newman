<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetWorkOrder;
use App\Models\AssetWorkOrderClosureModel;
use App\Models\AssetMasterModel;
use App\Models\MaintenanceStatusModel;
use App\Models\AssetReservationModels;
use App\Models\ManageCodeModel;
use App\Models\EmployeesModel;
use App\Models\ReservationModel;
use Illuminate\Support\Facades\DB; 
use Session;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class AssetWorkOrderClosureController extends Controller
{
	public function list(){

        return view('Field_Services.asset_work_order_closure_list');
    }
	
   		 public function add()
			 {
				$result = AssetWorkOrderClosureModel::select('id','order_closure_no')
		        ->orderByDesc('id')
		        ->first();
				// $result =AssetWorkOrderClosureModel::get()->sortByDesc('id')->first();
		
				if($result=='') 
				{
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->order_closure_no; 
				}
				else
				{
				$getcode = $result->order_closure_no;  
				$last_code = ++$getcode; 
				} 
				
	            $login_data = session()->all(); 
		        $login_user = DB::table('tbl_user')
	            ->select('tbl_user.*')
				->where('id',$login_data["user_id"])->get();  
				$get_employee = EmployeesModel::orderByDesc('id')->where('status','=','active')->get();
				//dd($get_data);
				$get_work_order = AssetWorkOrder::orderByDesc('id')->where('status','=','Completed')->get();
				
    		  return view('Field_Services.asset_work_order_closure',compact('get_employee','get_work_order','login_user','last_code'));
	 
   			 }
				
		 public function get_work_order_no_data($id)
		 {
			$data=explode(',',$id);
			$get_work_orders = DB::table('tbl_asset_work_order_header')
			->leftJoin('tbl_asset_master', 'tbl_asset_work_order_header.asset_description', '=', 'tbl_asset_master.id')
			 
			->select('tbl_asset_work_order_header.work_order_no','tbl_asset_work_order_header.work_order_date','tbl_asset_work_order_header.work_description','tbl_asset_work_order_header.asset_description','tbl_asset_work_order_header.id','tbl_asset_work_order_header.maintaence_cost_total','tbl_asset_master.asset_code','tbl_asset_master.asset_description as asset_name') 
			->whereIn('tbl_asset_work_order_header.id',$data)
			->get(); 
		//dd($get_work_orders);
			 echo json_encode($get_work_orders[0]);
			   die;
		  }
	public function save(Request $request){ 
		 // dd($request);
	    $save=new AssetWorkOrderClosureModel; 
		
		if($request->updated_id){
			 
		$save = AssetWorkOrderClosureModel::find($request->updated_id); 
		$save->order_closure_no          	=$request->order_closure_no;
		$save->order_closure_date          	=$request->order_closure_date;
	    $save->work_order_no          	    =$request->work_order_no;
        $save->work_order_date   	        =$request->work_order_date;
		$save->asset_description   			=$request->asset_description; 
		$save->work_description   	        =$request->work_description; 
        $save->total_maintenance_cost   	=$request->total_maintenance_cost;
        $save->work_order_status   		    =$request->work_order_status;
        $save->work_inspected_by   		    =$request->work_inspected_by;
        $save->work_inspected_note   		=$request->work_inspected_note;
        $save->entered_by   			    =$request->entered_by;
        $save->entered_date   			    =$request->entered_date; 
		//dd($save);
		$save->save(); 
		if($request->work_order_status =='Closed'){
			DB::table('tbl_asset_work_order_header')
			->where('tbl_asset_work_order_header.id', $request->work_order_no)
			->update([ 
				'status'  => $request->work_order_status
			]);   

		 }
		return redirect(route('asset_work_order_closure_list'))->with('successMessage','Work Order Closure Updated Successfully');
		
		}else{  
			DB::beginTransaction();
			try{

				$save->order_closure_no          	= $request->order_closure_no;
				$save->order_closure_date          	= $request->order_closure_date;
				$save->work_order_no          	    = $request->work_order_no;
				$save->work_order_date   	        = $request->work_order_date;
				$save->asset_description   			= $request->asset_description; 
				$save->work_description   	        = $request->work_description; 
				$save->total_maintenance_cost   	= $request->total_maintenance_cost;
				$save->work_order_status   		    = $request->work_order_status;
				$save->work_inspected_by   		    = $request->work_inspected_by;
				$save->work_inspected_note   		= $request->work_inspected_note;
				$save->entered_by   			    = $request->entered_by;
				$save->entered_date   			    = $request->entered_date; 
				$save->save();  

			 if($request->work_order_status =='Closed'){
				DB::table('tbl_asset_work_order_header')
				->where('tbl_asset_work_order_header.id', $request->work_order_no)
				->update([ 
					'status'  => $request->work_order_status
				]);   

			 }

			 DB::commit();
			 return redirect(route('asset_work_order_closure_list'))->with('successMessage','Work Order Closure Added Successfully');	
          		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_work_order_closure_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_work_order_closure_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_work_order_closure_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
		  
		}
		}
   		

	public function asset_work_order_closure_list_ajax(Request $request) { 

		$current_date=date("Y-m-d");
		if ($request->ajax()) {
		 $get_data = DB::table('tbl_asset_work_order_closure as riheader')
				 ->leftjoin('tbl_asset_work_order_header','riheader.work_order_no','=','tbl_asset_work_order_header.id')
				 ->leftjoin('tbl_asset_master','riheader.asset_description','=','tbl_asset_master.id')
				 ->select('riheader.created_at','riheader.*','tbl_asset_master.asset_code','tbl_asset_master.asset_description as asset_name','tbl_asset_work_order_header.work_order_no as asset_work_code')  
			  	 ->orderBy('id', 'DESC');
			    
             	 if(count($request->all()) < 1)
			 	  {
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			  	 }	
               
					if($request->get('fromdates') != ''){
						$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
		    		}
            	  /*  if($request->get('warehouse') != ''){
           	        $get_data->where('riheader.warehouse_id' ,$request->get('warehouse'));
            	   }
            	   */
			 
  
			   $get_filtered_datas=$get_data->get()->all(); 
			$array_data=array();
			foreach($get_filtered_datas as $key=>$row){ 
	  
			  $array_data[$key]['order_closure_no']         	= $row->order_closure_no;
			  $array_data[$key]['order_closure_date']      		= date("d-m-Y",strtotime($row->order_closure_date));
			  $array_data[$key]['work_order_no']   				= ($row->asset_work_code);
			  $array_data[$key]['asset'] 	 					= $row->asset_code .' - '. $row->asset_name;
			  $array_data[$key]['inspected_by'] 	 			= ucfirst($row->work_inspected_by); 
			  $array_data[$key]['total_maintaence_cost'] 	 	= number_format($row->total_maintenance_cost,2); 
			  $array_data[$key]['work_order_status'] 	 		= ($row->work_order_status);
			  $array_data[$key]['id']         				 	= $row->id;
			} 
	  
			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
			 <a class="dropdown-item" href="asset_work_order_closure_view/'.$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
			  if($array_data['work_order_status']=='Hold'){
						  $edit_button .='<a class="dropdown-item" href="asset_work_order_closure/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
						}
						
			 $edit_button .=' </ul>  </div>';
	  
			return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
	  
			}	
		   
    }

   public function edit($id){

			$get_data = DB::table('tbl_asset_work_order_closure')->select('tbl_asset_work_order_closure.*') 
			->where('tbl_asset_work_order_closure.id','=',$id)->first();

			$login_data = session()->all(); 
			$login_user = DB::table('tbl_user')
			->select('tbl_user.*')
			->where('id',$login_data["user_id"])->get();  
			$get_employee = EmployeesModel::orderByDesc('id')->where('status','=','active')->get();
		 
			$get_work_order = AssetWorkOrder::orderByDesc('id')->where('status','=','Completed')->get();
		    $login_data = session()->all();
          
		    $login_user = DB::table('tbl_user')
	            ->select('tbl_user.*')
				->where('id',$login_data["user_id"])->get(); 
				
		return view('Field_Services.asset_work_order_closure',compact('get_data','login_user','get_work_order')); 
	}
    public function view($id){ 
		// dd($id);
		$get_viewdata = DB::table('tbl_asset_work_order_closure') 
				    ->leftjoin('tbl_asset_work_order_header','tbl_asset_work_order_closure.work_order_no','=','tbl_asset_work_order_header.id')
				    ->leftjoin('tbl_asset_master','tbl_asset_work_order_closure.asset_description','=','tbl_asset_master.id')
				    ->leftjoin('tbl_user','tbl_asset_work_order_closure.entered_by','=','tbl_user.id')
		          ->select('tbl_asset_work_order_closure.*','tbl_asset_master.asset_code','tbl_asset_master.asset_description as asset_name','tbl_asset_work_order_header.work_order_no as asset_work_code','tbl_user.first_name','tbl_user.last_name')
				  ->where('tbl_asset_work_order_closure.id',$id)
		          ->first(); 
				  
					if (!is_object($get_viewdata)) {
						return redirect(route('asset_work_order_closure_list'))->with('successMessage', "No Record Found");
						} 
				//  dd($get_viewdata); 
		return view('Field_Services.asset_work_order_closure_view',compact('get_viewdata'));
		
	}
}
