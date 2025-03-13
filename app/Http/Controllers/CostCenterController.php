<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CostCenterModel;
use App\Models\ManageCodeModel; 
use DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class CostCenterController extends Controller
 { 
 
	public function add()
	 {
		 $result =CostCenterModel::get()->sortByDesc('id')->first();
      
		if($result=='') 
            {
                $getcode = ManageCodeModel::where('id', 1)->first();
                $last_code = $getcode->cost_center_code	;
				
            }
		else
            {
                $getcode = $result->cost_center_code; 
                $last_code = ++$getcode; 
				 
            } 
		
		return view('Account_Setup.cost_center',compact('last_code')); 
	}
	
	public function list() 
     {
		
		$get_data= CostCenterModel::get();  
		return view('Account_Setup.cost_center_list',compact( 'get_data' ));
	 }
	 
	 
	 public function cost_center_list_ajax()
	 {
	   
  
		 $get_data = DB::table('tbl_cost_center')
			
		   ->select('tbl_cost_center.*')
		   ->orderBy('tbl_cost_center.id','DESC') 
		   ->get();
		   $warehouse_stock=array();
		   foreach($get_data as $key=>$get_filter)
			{
				  

				 $warehouse_stock[$key]['cost_center_code']        = $get_filter->cost_center_code;
				 $warehouse_stock[$key]['cost_center_name']        = $get_filter->cost_center_name;
				 $warehouse_stock[$key]['status']           = $get_filter->status;
				 $warehouse_stock[$key]['id']               = $get_filter->id;
 
		   }     

		 return Datatables::of($warehouse_stock)
			 ->addColumn('action', function ($warehouse_stock) {
				 $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="cost_center/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
				  
				 return $edit_button;  
			 })
		 ->rawColumns(['action'])
		 ->make(true);
	   

  }
	 
	 public function edit($id) 
	  {
		  
		$get_data=CostCenterModel::find($id);
		if (!is_object($get_data)) {
			return redirect(route('cost_center_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->cost_center_code;
		    
		return view('Account_Setup.cost_center',compact('get_data','last_code'));
	  }
	 
	 public function save(Request $request)
	   {
			$user_id=Session::get('user_id');
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				'tbl_company.menu_id','tbl_user.company_id')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

		   $get_data=new CostCenterModel;
			
			if($request->updated_id) 
			{
				$get_data = CostCenterModel::find($request->updated_id);
				$get_data-> cost_center_code  = $request->cost_center_code;
				$get_data-> cost_center_name  = $request->cost_center_name;
				$get_data-> status            = $request->status;
				$get_data->updated_user       = $user_id;  
				$get_data->company_id         = $login_user->company_id;
				$get_data-> save();
				return redirect(route('cost_center_list'))->with('successMessage','Cost center updated successfully');
			} 
			else 
			{
				DB::beginTransaction();
		       try{

				$get_data-> cost_center_code  = $request->cost_center_code;
				$get_data-> cost_center_name  = $request->cost_center_name;
				$get_data-> status            = $request->status;
				$get_data->created_user       = $user_id;  
				$get_data->company_id         = $login_user->company_id;
				$get_data-> save();

				DB::commit();
				return redirect(route('cost_center_list'))->with('successMessage','Cost center added successfully');
           	
			  }

			catch (\Exception $exception)
			 {
				 
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('cost_center_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('cost_center_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('cost_center_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

			}	
		
	  }
	 
	
  }
