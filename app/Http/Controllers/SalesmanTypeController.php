<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SalesmanTypeModel;
use App\Models\MenuModel;
use Illuminate\Support\Facades\DB;
use Session;
use App\Models\ManageCodeModel;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SalesmanTypeController extends Controller
 {
   public function list() 
	{
		//$get_data = SalesmanTypeModel::all()->sortByDesc('id');
		 $get_data = DB::table('tbl_salesman_type') 
		
		 ->select('tbl_salesman_type.*')
		 ->orderBy('id', 'DESC')->get();
		
		return view('Parameters_Configuration.salesman_type_list',compact('get_data'));
	}
	
   public function add()
	{ 
		
		$result =SalesmanTypeModel::get()->sortByDesc('salesman_type_code')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->salesman_type_code;
		  }
		else
		  {
			$getcode = $result->salesman_type_code; 
			$last_code = ++$getcode; 
		  } 

		  $menu = MenuModel::get()->where('status', '=','active');

		  $mobile_menu = DB::table('tbl_mobile_menu') 
			  ->select('tbl_mobile_menu.*')
			  ->where('status','=','active')
			  ->get();
		  $customer_menu_action = DB::table('tbl_mobile_customer_action_menu') 
			  ->select('tbl_mobile_customer_action_menu.*')
			  ->where('status','=','active')
			  ->get();
	    return view('Parameters_Configuration.salesman_type',compact('last_code','menu','mobile_menu','customer_menu_action'));
	}

   public function edit($id)
	{
		$get_data=SalesmanTypeModel::find($id);
		$last_code = $get_data->salesman_type_code;

		$menu = MenuModel::get()->where('status', '=','active');

	
		$mobile_menu = DB::select("SELECT riheader.*,user_p.mobile_menu_id,user_p.salesman_type
		   FROM  tbl_mobile_menu as riheader
			LEFT JOIN (SELECT * FROM tbl_mobile_menu_permission WHERE salesman_type=".$id.") as user_p on riheader.id=user_p.mobile_menu_id");

		$customer_menu_action = DB::select("SELECT riheader.*,user_p.customer_action_id,user_p.salesman_type
		   FROM  tbl_mobile_customer_action_menu as riheader
			LEFT JOIN (SELECT * FROM tbl_customer_action_permission WHERE salesman_type=".$id.") as user_p on riheader.id=user_p.customer_action_id");

      /*  dd($mobile_menu,$customer_menu_action); */
	   
		return view('Parameters_Configuration.salesman_type',compact('get_data','last_code','menu','mobile_menu','customer_menu_action'));
	}

   public function save(Request $request)
	{
		
		$data=new SalesmanTypeModel;

		if($request->updated_id) 
		  {
			$data = SalesmanTypeModel::find($request->updated_id);
			$data->salesman_type_code  = $request->salesman_type_code;
			$data->salesman_type_name  = $request->saleman_type_name;
			$data->updated_user        = Session::get('user_id');
			$data->status              = $request->status;
			$data->save();
			
			$mobile_menu = DB::table('tbl_mobile_menu_permission') 
			->select('tbl_mobile_menu_permission.*')
			->where('salesman_type',$data->id)
			->get();
			if(count($mobile_menu)>0)   
			{
				
			    DB::table('tbl_mobile_menu_permission')->where('salesman_type',$data->id)->delete();
				 
			}

			$insert_data=array();
						  
			
			if(count($request->mobile_menu)>0){
			   foreach($request->mobile_menu as $menu){

					$insert_data['salesman_type'] = $data->id;
					$insert_data['created_user'] = Session::get('user_id');;
					$insert_data['company_id'] = Session::get('company_id');;
					$insert_data['mobile_menu_id'] =  $menu;
					DB::table('tbl_mobile_menu_permission')->insert($insert_data);

				}

				

			}
	

			$cust_menu_perm = DB::table('tbl_customer_action_permission') 
			->select('tbl_customer_action_permission.*')
			->where('salesman_type',$data->id)
			->get();
			if(count($cust_menu_perm)>0)   
			{
				
			    DB::table('tbl_customer_action_permission')->where('salesman_type',$data->id)->delete();
				 
			}


			$insert_data=array();
						  
			
			if(count($request->cust_act)>0){
				foreach($request->cust_act as $menu){

					$insert_data['salesman_type'] = $data->id;
					$insert_data['created_user'] = Session::get('user_id');;
					$insert_data['company_id'] = Session::get('company_id');;
					$insert_data['customer_action_id'] =  $menu;
					DB::table('tbl_customer_action_permission')->insert($insert_data);

				}
				
			

			}


			return redirect(route('salesman_type_list'))->with('successMessage','Salesmsn Type Updated Successfully');
	
		  }
		 else
  		  {
			DB::beginTransaction();
		  try{
				$data->salesman_type_code  = $request->salesman_type_code;
				$data->salesman_type_name  = $request->saleman_type_name;
				$data->created_user        = Session::get('user_id');
				$data->status              = $request->status;
				$data->save();
				
				$mobile_menu = DB::table('tbl_mobile_menu_permission') 
				->select('tbl_mobile_menu_permission.*')
				->where('salesman_type',$data->id)
				->get();
				if(count($mobile_menu)>0)   
				{
					
					DB::table('tbl_mobile_menu_permission')->where('salesman_type',$data->id)->delete();
					 
				}
	
				$insert_data=array();
							  
				
				if(count($request->mobile_menu)>0){
				   foreach($request->mobile_menu as $menu){
	
						$insert_data['salesman_type'] = $data->id;
						$insert_data['created_user'] = Session::get('user_id');;
						$insert_data['company_id'] = Session::get('company_id');;
						$insert_data['mobile_menu_id'] =  $menu;
						DB::table('tbl_mobile_menu_permission')->insert($insert_data);
	
					}
	
					
	
				}
		
	
				$cust_menu_perm = DB::table('tbl_customer_action_permission') 
				->select('tbl_customer_action_permission.*')
				->where('salesman_type',$data->id)
				->get();
				if(count($cust_menu_perm)>0)   
				{
					
					DB::table('tbl_customer_action_permission')->where('salesman_type',$data->id)->delete();
					 
				}
	
	
				$insert_data=array();
							  
				
				if(count($request->cust_act)>0)
				 {

					foreach($request->cust_act as $menu)
					 {
	
						$insert_data['salesman_type'] = $data->id;
						$insert_data['created_user'] = Session::get('user_id');;
						$insert_data['company_id'] = Session::get('company_id');;
						$insert_data['customer_action_id'] =  $menu;
						DB::table('tbl_customer_action_permission')->insert($insert_data);
	
					 }
					 
				 }

				DB::commit();
				return redirect(route('salesman_type_list'))->with('successMessage','Salesmsn Type Added Successfully');
            
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('salesman_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('salesman_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('salesman_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
		
	    }	
 
		
		// if($request->updated_id) 
		//   {
		// 	return redirect(route('salesman_type_list'))->with('successMessage','Salesmsn Type Updated Successfully');
		//   }else{
		// 	return redirect(route('salesman_type_list'))->with('successMessage','Salesmsn Type Added Successfully');
		//   }
			
    }
	
	public function salesman_type_list_ajax()
	{
	   
	
   
		$query = DB::table('tbl_salesman_type') 
		   ->select('tbl_salesman_type.*');
		   $get_filtered_datas = $query->orderBy('tbl_salesman_type.id', 'DESC')->get();


	   
	  $stock_requests = [];
	  foreach ($get_filtered_datas as $key => $get_filters) {
		  $stock_requests[$key]['salesman_type_code'] = $get_filters->salesman_type_code;
		  $stock_requests[$key]['salesman_type_name'] = ucfirst($get_filters->salesman_type_name); // Assuming  
		   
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
					  <a class="dropdown-item" href="salesman_type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>


				  </ul>
			  </div>';


			  return $edit_button;
		  })
		  ->rawColumns(['action'])
		  ->make(true);
	  
		
			   
 }
	 
 }
