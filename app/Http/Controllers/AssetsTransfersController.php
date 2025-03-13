<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetTransferModel; 
use App\Models\AssetMasterModel;  
use DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetsTransfersController extends Controller
	{
     public function list()
	  {
	   $get_data=DB::table('tbl_asset_transfers')->select('tbl_asset_transfers.*')->get()->all();  
		
		return view('Field_Services.asset_transfer_list');
	  }
	 
	  public function assets_transfers_list_ajax()  
	  { 
	   
	  $get_data=DB::table('tbl_asset_transfers')
	   ->leftjoin('tbl_asset_location','tbl_asset_transfers.location_id','=','tbl_asset_location.id') 
	   ->leftjoin('tbl_employees','tbl_asset_transfers.responsible_person','=','tbl_employees.id') 
	   ->leftjoin('tbl_asset_master','tbl_asset_transfers.asset_name','=','tbl_asset_master.id') 
		 ->select('tbl_asset_transfers.*','tbl_asset_location.location_name as l_name','tbl_employees.emp_name as em_name','tbl_asset_master.asset_description as assets_n','tbl_asset_master.asset_code' )->get(); 	    
				  $stock_requests = [];
				  foreach ($get_data as $key => $get_filters) {
					  $stock_requests[$key]['asset_code'] = $get_filters->asset_code.' - '.$get_filters->assets_n;
					  $stock_requests[$key]['initial_assign_date'] = date('d-m-Y', strtotime($get_filters->initial_assign_date));
					  $stock_requests[$key]['l_name'] = $get_filters->l_name;
					  $stock_requests[$key]['responsible_person'] = $get_filters->em_name;
					  $stock_requests[$key]['transfer_date'] = date('d-m-Y',strtotime($get_filters->transfer_date));
					  $stock_requests[$key]['id'] = $get_filters->id;
				  }
				  
				  return Datatables::of($stock_requests)
					  ->addColumn('action', function ($stock_requests) {
						  $edit_button = '<div class="dropdown">
							  <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
								  <i class="fas fa-ellipsis-v"></i>
							  </button>
							  <ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
							   <a class="dropdown-item" href="asset_transfer_view/' . $stock_requests['id'] .'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>   
							  </ul>
						  </div>';
		  
						  return $edit_button;
					  })
					  ->rawColumns(['action'])
					  ->make(true);

 }
   
   public function add(){
	   
	   $department= DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->orderBy('id','desc')->get();
	   $tr_department= DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->orderBy('id','desc')->get();	   
	   $location= DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->orderBy('id','desc')->get();
	   $tr_location= DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->orderBy('id','desc')->get();	   
	   $employee= DB::table('tbl_employees')->select('tbl_employees.*')->where('status','=','active')->orderBy('id','desc')->get();
	   $tr_employee= DB::table('tbl_employees')->select('tbl_employees.*')->where('status','=','active')->orderBy('id','desc')->get();
	  // $asset= DB::table('tbl_asset_master')->select('tbl_asset_master.*')->where('status','=','reserved')->orderBy('id','desc')->get();   
	   $asset =DB::table('tbl_assign_to_location')
	   ->leftjoin('tbl_asset_master','tbl_assign_to_location.asset_id','=','tbl_asset_master.id') 
	   ->select('tbl_assign_to_location.*','tbl_asset_master.asset_code','tbl_asset_master.asset_description') 
	   ->where('tbl_assign_to_location.transfer_status','Pending')
	   ->orderBy('id','desc')
	   ->get();
	   $login_data = session()->all(); 
		$login_user = DB::table('tbl_user')
		->select('tbl_user.*')
		->where('id',$login_data["user_id"])->get();  
	   return view('Field_Services.add_asset_transfer',compact('department','location','employee','tr_employee','asset','tr_department','tr_location','login_user'));
    }
 
	   public function get_assign_to_loaction_detils($id){ 
		$get_assign_to_loaction =DB::table('tbl_assign_to_location')
		->leftjoin('tbl_asset_master','tbl_assign_to_location.asset_id','=','tbl_asset_master.id') 
		->leftjoin('tbl_asset_department','tbl_assign_to_location.department','=','tbl_asset_department.id')
		->leftjoin('tbl_asset_location','tbl_assign_to_location.location','=','tbl_asset_location.id')
		->leftjoin('tbl_employees','tbl_assign_to_location.responsible_person','=','tbl_employees.id')
		
		->select('tbl_assign_to_location.*','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_department.department_code','tbl_asset_department.name'  
		,'tbl_asset_location.asset_location_code','tbl_asset_location.location_name','tbl_employees.emp_code','tbl_employees.emp_name') 
		->where('tbl_assign_to_location.id',$id)->get()->first();
       
		 // dd($get_assign_to_loaction); 
	   echo json_encode($get_assign_to_loaction);
         die;
    }
    
      public function edit($id){
		  
		$get_data=AssetTransferModel::find($id);
	//   dd($get_data);
	if (!is_object($get_data)) {
		return redirect(route('asset_transfer_list'))->with('successMessage', "No Record Found");
			  } 
	   $department_edit= DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->orderBy('id','desc')->get();
	   $tr_department_edit= DB::table('tbl_asset_department')->select('tbl_asset_department.*')->where('status','=','active')->orderBy('id','desc')->get();   
	   
	   $location_edit= DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->orderBy('id','desc')->get();
	   $tr_location_edit= DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->orderBy('id','desc')->get();	   
	   $employee_edit= DB::table('tbl_employees')->select('tbl_employees.*')->where('status','=','active')->orderBy('id','desc')->get();
	   $tr_employee_edit= DB::table('tbl_employees')->select('tbl_employees.*')->where('status','=','active')->orderBy('id','desc')->get();
	   $asset_edit =DB::table('tbl_assign_to_location')
	   ->leftjoin('tbl_asset_master','tbl_assign_to_location.asset_id','=','tbl_asset_master.id') 
	   ->select('tbl_assign_to_location.*','tbl_asset_master.asset_code','tbl_asset_master.asset_description') 
	   ->where('tbl_assign_to_location.transfer_status','Pending')
	   ->orderBy('id','desc')
	   ->get();
	   $login_data = session()->all(); 
	   $login_users = DB::table('tbl_user')
	   ->select('tbl_user.*')
	   ->where('id',$login_data["user_id"])->get();
	   return view('Field_Services.add_asset_transfer',compact('login_users','get_data','department_edit','location_edit','employee_edit','tr_employee_edit','asset_edit','tr_department_edit','tr_location_edit'));
   }
   
    public function view($id){
		$get_data = DB::table('tbl_asset_transfers') 
		->leftjoin('tbl_asset_master','tbl_asset_transfers.asset_name','=','tbl_asset_master.id')
		->leftjoin('tbl_asset_department','tbl_asset_transfers.department_id','=','tbl_asset_department.id')
		->leftjoin('tbl_asset_location','tbl_asset_transfers.location_id','=','tbl_asset_location.id')
		->leftjoin('tbl_employees','tbl_asset_transfers.responsible_person','=','tbl_employees.id')
		 ->leftjoin('tbl_asset_department as t_dep','tbl_asset_transfers.transfer_department','=','t_dep.id')
		->leftjoin('tbl_asset_location as t_loc','tbl_asset_transfers.transfer_location','=','t_loc.id')
		->leftjoin('tbl_employees as t_emp','tbl_asset_transfers.transfer_responsible_person','=','t_emp.id')
		->leftjoin('tbl_user','tbl_asset_transfers.entered_date_first','=','tbl_user.id')	 

		
		->select(
		'tbl_asset_transfers.*' 
		,'tbl_asset_master.asset_code','tbl_asset_master.asset_description'  
		,'tbl_asset_department.department_code','tbl_asset_department.name'  
		,'tbl_asset_location.asset_location_code','tbl_asset_location.location_name'  
		,'tbl_employees.emp_code','tbl_employees.emp_name'		
		,'t_dep.department_code as t_dep_code','t_dep.name   as t_dep_name'  
		,'t_loc.asset_location_code as t_loc_code','t_loc.location_name as t_loc_name'  
		,'t_emp.emp_code  as t_emp_code','t_emp.emp_name  as t_emp_name'
		,'tbl_user.first_name'	
		,'tbl_user.last_name'	
		) 		
		->where('tbl_asset_transfers.id',$id)->first();   
		// dd($get_data);
		if (!is_object($get_data)) {
			return redirect(route('asset_transfer_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Field_Services.asset_transfer_view',compact('get_data')); 	     		
   }
   
   public function save(Request $request){	   
	    $save=new AssetTransferModel;   
		if($request->updated_id){
		$save = AssetTransferModel::find($request->updated_id);  
		  
		$save->asset_name        					=$request->asset_name;
		$save->asset_tag_no          				=$request->asset_tag_no;
        $save->initial_assign_date   				=$request->initial_assign_date;
		$save->department_id            			=$request->department_id; 
        $save->location_id   						=$request->location_id; 
        $save->return_date   						=$request->return_date; 
        $save->responsible_person   				=$request->responsible_person; 
        $save->assign_note   						=$request->assign_note; 
        $save->transfer_date   						=$request->transfer_date; 
        $save->transfer_department   				=$request->transfer_department; 
        $save->transfer_location   					=$request->transfer_location; 
        $save->transfer_return_date   				=$request->transfer_return_date; 
        $save->transfer_responsible_person   		=$request->transfer_responsible_person;  
        $save->transfer_note   						=$request->transfer_note; 
        $save->entered_date_first   				=$request->entered_date_first;  
        $save->entered_date_second   				=$request->entered_date_second;    
		$save->company_id                           = Session::get('company_id');
		$save->updated_user                         = Session::get('user_id');
		$save->save();
		return redirect(route('asset_transfer_list'))->with('successMessage','Asset Transfer Updated Successfully');
		}else{  
			DB::beginTransaction();
			try{
		$save->asset_name         					=$request->asset_name;
		$save->asset_tag_no          				=$request->asset_tag_no;
        $save->initial_assign_date   				=$request->initial_assign_date;
		$save->department_id            			=$request->department_id; 
        $save->location_id   						=$request->location_id; 
        $save->return_date   						=$request->return_date; 
        $save->responsible_person   				=$request->responsible_person; 
        $save->assign_note   						=$request->assign_note; 
        $save->transfer_date   						=$request->transfer_date; 
        $save->transfer_department   				=$request->transfer_department; 
        $save->transfer_location   					=$request->transfer_location; 
        $save->transfer_return_date   				=$request->transfer_return_date; 
        $save->transfer_responsible_person   		=$request->transfer_responsible_person;  
        $save->transfer_note   						=$request->transfer_note;  
        $save->entered_date_first   				=$request->entered_date_first; 
        $save->entered_date_second   				=$request->entered_date_second;  
		$save->company_id                           = Session::get('company_id');
		$save->created_user                         = Session::get('user_id');
        $save->assign_to_location_id   				=$request->assign_to_location_id; 
		 
        $save->save(); 
		
		DB::table('tbl_assign_to_location')
			->where('tbl_assign_to_location.id', $request->assign_to_location_id)
			->update([
				'transfer_status' => 'Transfer' 
			  ]); 
			  
			  DB::commit();
			  return redirect(route('asset_transfer_list'))->with('successMessage','Asset Transfer Added Successfully');	
            			
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_transfer_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_transfer_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_transfer_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		}  
   }
    
   
}
