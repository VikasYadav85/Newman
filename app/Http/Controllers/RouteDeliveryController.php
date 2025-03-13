<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseModel;
use App\Models\SalesmanModel;
use App\Models\RouteModel; 
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\ReasonTypeModel;
use App\Models\LoginDetailsModels;
use App\Models\RouteDeliveryModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session; 
use PDF;
use URL;
use Illuminate\Support\Facades\Storage;
use App\Exports\RouteDeliveryExport; 
use App\Exports\OrderDropdownExport; 
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class RouteDeliveryController extends Controller
{
   public function list(Request $request)
    {  

 
		$role=login_role_info();
		
		if($role->is_route_access==1)
		 {
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			$warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		 }
		else
		 {
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse=WarehouseModel::where('warehouse_type','=','1')->OrderByDesc('id')->where('status', '=', 'active')->get();
	  	 }
		    
			return view('Route_Transaction.route_delivery_list',compact('route','warehouse'));
    }
	public function route_delivery_list_ajax(Request $request)
     {
		ini_set('memory_limit',-1);
        $role = login_role_info();
		$current_date=date("Y-m-d");
		if ($request->ajax()) {
		

           $get_data = DB::table('tbl_route_delivery_header')
		      ->leftJoin('tbl_route', 'tbl_route_delivery_header.route_id', '=', 'tbl_route.id')
			  ->leftJoin('tbl_salesman', 'tbl_route_delivery_header.delivery_salesmain_id', '=', 'tbl_salesman.id')

			  ->leftJoin('tbl_route_order_header', 'tbl_route_delivery_header.route_order_id', '=', 'tbl_route_order_header.id')

			 ->leftJoin('tbl_warehouse', 'tbl_route_delivery_header.warehouse_id', '=', 'tbl_warehouse.id') 
			 ->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
			 ->leftJoin('tbl_trip_code as trip', 'tbl_route_order_header.trip_id', '=', 'trip.id')
			 ->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id')
			 ->select('tbl_route_delivery_header.created_at','tbl_route_delivery_header.*',
			 'tbl_route_order_header.id as route_order_id','tbl_route_order_header.order_number as route_order_number',
			  'tbl_route.route_name','tbl_route.route_code','tbl_warehouse.warehouse_code',
			  'tbl_warehouse.warehouse_name','tbl_currency_type.currency_notation','tbl_customer.customer_name','tbl_salesman.salesman_name','trip.trip_code') 
			   ->orderBy('id', 'DESC');
    
             if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_delivery_header.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdates') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_delivery_header.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
		    	}
               if($request->get('warehouse') != ''){
                   $get_data->where('tbl_route_delivery_header.warehouse_id' ,$request->get('warehouse'));
               }
               if($request->get('route') != ''){

                 $get_data->where('tbl_route_delivery_header.route_id' ,$request->get('route'));

		    	} 
				 
				if($role->is_route_access==1)
			    {
				
					$get_data->whereIn('tbl_route_delivery_header.warehouse_id' ,explode(",",$role->warehouse_id));
			    }  
				 
			   $get_filtered_datas=$get_data->get()->all();
			 
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
				 
					 if(empty($get_filters->route_order_number)){
						$data=$get_filters->return_number;
					 }else{
						$data=$get_filters->route_order_number;
					 }
					 if($get_filters->reverse_flag==1)
					 {
                        $reversed="REVERSED";
					 }
					 else if(($get_filters->reverse_flag==0))
					 {
						$reversed=$get_filters->load_status;
					 }
					 if ($get_filters->latitude && $get_filters->longitude) {
						// $class = '<span data-lat="' . $get_filters->latitude . '" data-lng="' . $get_filters->longitude . '"><i class="fa fa-map-marker" style="font-size:48px;color:red"></i></span>';
						$class='<i class="fa fa-map-marker" style="font-size:48px;color:red"></i>';
						 
					} else {
						$class = "";
						 
					}
		
                   $stock_requests[$key]['route_delivery_number']=$get_filters->route_delivery_number;
                   $stock_requests[$key]['route_delivery_date']=date('d M Y h:i A',strtotime($get_filters->created_at));
                   $stock_requests[$key]['customer_name']=ucfirst($get_filters->customer_name);
                   $stock_requests[$key]['warehouse_name']=ucfirst($get_filters->warehouse_name);
                   $stock_requests[$key]['total_order_value']=  $get_filters->currency_notation .' '. number_format($get_filters->total_order_value,2);
                   $stock_requests[$key]['order_number']    = $data;
                   $stock_requests[$key]['id']    =$get_filters->id;
				   $stock_requests[$key]['load_status	']    = $reversed;
				   $stock_requests[$key]['salesman_name	']    = ucfirst($get_filters->salesman_name	);
				   $stock_requests[$key]['trip_code']    =  $get_filters->trip_code;
				   $stock_requests[$key]['status']    = ucfirst($get_filters->status);
				   if($get_filters->status){
				   $stock_requests[$key]['latitude']             = $get_filters->latitude;
				   $stock_requests[$key]['longitude']            = $get_filters->longitude;
			    	}
				   $stock_requests[$key]['load_status_flag']    = ucfirst($get_filters->load_status_flag);
				   $stock_requests[$key]['delivery_cancel_id']    = ucfirst($get_filters->delivery_cancel_id);
				  
                 }
				  
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				
				 $class= $stock_requests['id'] > 0  ? "region_modal" : "";
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				  <i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
				  <a class="dropdown-item" href="route_delivery_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>
				
				  <a class="dropdown-item" href="route_delivery_export/' .$stock_requests['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
				  <a class="dropdown-item" href="route_delivery_pdf/'.$stock_requests['id']. '"><i class="fas fa-download" aria-hidden="true"> Print </i> </a>'
					;
				if($stock_requests['load_status_flag']=='0'){
					$edit_button .='<a class="dropdown-item" href="load_created_save/'.$stock_requests['id']. '"><i class="fa fa-save" aria-hidden="true"> Create Load </i> </a><a class="dropdown-item '.$class.'" href="delivery_cancel_id/'.$stock_requests['id']. '" value="'.$stock_requests['id']. '" id="del" data-toggle="modal" data-target="#myModal_reverse"><i class="fa fa fa-times" aria-hidden="true"> Delivery Cancel </i> </a>
					';
 					 } 

				if($stock_requests['load_status_flag']=='1'){
					$edit_button .='<a class="dropdown-item '.$class.'" href="delivery_cancel_id/'.$stock_requests['id']. '" value="'.$stock_requests['id']. '" id="del" data-toggle="modal" data-target="#myModal_reverse"><i class="fa fa fa-times" aria-hidden="true"> Delivery Cancel </i> </a>
					';
					} 
			    if($stock_requests['status']=='Pending'){
				   $edit_button .='  <a class="dropdown-item" href="route_delivery_edit/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
					}
				if($stock_requests['load_status_flag']=='2'){
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false"  data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
						<i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
						<a class="dropdown-item" href="route_delivery_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>
						
						<a class="dropdown-item" href="route_delivery_export/' .$stock_requests['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
						<a class="dropdown-item" href="route_delivery_pdf/'.$stock_requests['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a>'
					;
						}    
						
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
 
	   }
	//href="delivery_cancel_save/'.$stock_requests['id']. '"
		

    }

	public function delivery_cancel_id($id)
		{
			$data=$id;
			$class= "cancel_save";
			$class1= "cancel_save_id";
			$html ='					
		         <div class="form-row">
				  <div class="col-md-12">
				   <div class="position-relative form-group">
				   <input type="hidden" class="font-weight-bold  text-right '.$class1.'" value="'.$data.'" id="delivery_cancel_idss" name="delivery_cancel_idss">
					<label for="region_name" class="ml-2 font-weight-bold">Write Reason For Delivery Cancel</label>
					 <input maxlength="120" name="delivery_cancel_reason_name" id="delivery_cancel_reason_name" type="text" value="" class="form-control" required> 
					 <span id="error" class="text-danger" style="display:none;"></span>
					 </div>  
				    </div>    
				   </div>  
				 			
				 <div class=" ">
				  <div class="col-md-5"></div>  
				  <button id="submits" class="mt-3 btn btn-primary btn-lg '.$class.'">Save</button> 
				  <div class="col-md-0.5"></div> 
				  <a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a> 
				 </div>';
				 
			$return['html'] = $html;
			echo json_encode($return);die;
		 
		}

	 public function delivery_cancel_store_data(Request $request,$id,$name)
	 {
         
		   DB::table('tbl_route_delivery_header')
				  ->where('tbl_route_delivery_header.id', '=', $id)
				  ->update([  "load_status_flag" => "2",
				             "delivery_cancel_reason_name" => $name,
							 'load_status' => 'Canceled']);  
    
		 return redirect(route('route_delivery_list'));			  
	 }


	public function load_created_save($id)
	{
		ini_set('memory_limit', '-1');
		//   dd($id); 
/* 		  $user_id=Session::get('user_id'); 
		  $login_user = DB::table('tbl_user')
		   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		   ->where('tbl_user.id', '=', $user_id)
		   ->get()->first();
			//dd($login_user);
	    $get_data =DB::table('tbl_route_delivery_header')
		->leftJoin('tbl_route', 'tbl_route_delivery_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_salesman', 'tbl_route_delivery_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id') 
		->select('tbl_route_delivery_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name',
		'tbl_salesman.salesman_code','tbl_currency_type.currency_notation')
		->where('tbl_route_delivery_header.id', '=', $id)
		->get()->first();
            // dd($get_data); 
		$get_data_details =DB::table('tbl_route_delivery_details') 
		->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id') 
		->select('tbl_route_delivery_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
		'tbl_unit_of_measurement.unit_notation')->where('tbl_route_delivery_details.header_id', '=', $id)
		->get()->all();
		//dd($get_data_details); 
		$get_route_transfer_details= 0;
		$get_route_transfer_details=DB::table('tbl_warehouse')
		->select('tbl_warehouse.id')
		->where('warehouse_type','=',2)
		->where('route','=',$get_data->route_id)
		->get(); 
	    //	dd($get_route_transfer_details);  
		  $current = Carbon::now();
		  //dd( $current);
		 // $data=$request->all(); 
		   $time = date('H:i:s');
		   $load_date = Carbon::parse($get_data->order_date)->format('Y-m-d');
			 // dd($get_data->order_date.' '.$time);

			$result = DB::table('tbl_route_salesmanload_header')
			->select('tbl_route_salesmanload_header.*')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
				  
			if($result=='')
			  {
				 $getcode = ManageCodeModel::where('id', 1)->first();
				 $last_code = $getcode->load_code;
			  }
			else
			  {
				 $getcode = $result->load_number; 
				 $last_code = ++$getcode;
			  }


		  $data3=array
				(				 
				 'currency'        =>  $get_data->currency_id,
				 'route_id'         =>  $get_data->route_id,
				 'total_load_value' =>  $get_data->total_gross,
				 'created_by_salesman' =>  '0' ,
				  'salesman_id'      =>  $get_data->salesman_id,
				  'load_date'        =>  $load_date.' '.$time,
				 'load_number'      =>  $last_code,
				 'pricing_plan_id'           =>  $get_data->pricing_plan_id,
				 'route_id'			=>  $get_data->route_id,
				 'warehouse_id'		=>	$get_data->warehouse_id,
				 'status'		    =>	'approved',
				 'created_at'       =>  $current,
				);
			//dd($data3);
		 //  $header_id =DB::table('tbl_route_salesmanload_header')->insertGetId($data3);		        
		    
			    foreach($get_data_details as $key => $route_delive)
				{ 	
					   //dd($n->quantity);			
					 $data2=array
					 (				 
					 // 'header_id'     => $header_id ,
					  'material_id'   => $route_delive->material_id,
					  'uom_id'           => $route_delive->uom_id,
					  'quantity'      => $route_delive->quantity,
					  'price'         => $route_delive->unite_price,
					  'base_qty'      => $route_delive->base_qty,
					  'pricing_plan'    => $route_delive->pricing_plan,
					  'total'         => $route_delive->total,
					  'created_at'    => $current,
					 );
					// DB::table('tbl_route_salesmanload_details')->insert($data2);
					
				  }   */
				  
				  DB::table('tbl_route_delivery_header')
				  ->where('tbl_route_delivery_header.id', '=', $id)
				  ->update([  'load_status' => 'Load Created',
				  			  'load_status_flag' => '1']); 

		   return redirect(route('route_delivery_list'))->with('successMessage','Load Created Successfully');	
		}
 
   public function add()
	{    
		$user_id=Session::get('user_id');	  
		$result = DB::table('tbl_route_delivery_header')
		 ->select('tbl_route_delivery_header.*')->get()->sortByDesc('id')->first();
         
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->route_order_delivery;
		  }
		else
		  {
			$getcode = $result->route_delivery_number; 
			$last_code = ++$getcode;
		  }

			 
			$material_master = DB::table('tbl_material_master')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
		    ->get()->all();
			
			$material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  			
			$material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('efris_posted', '=', '1')->where('status', '=', 'active');
			 
			$role=login_role_info();
       
	    	if($role->is_route_access==1)
		    {
				$salesman = SalesmanModel::whereIn('route_id', explode(",", $role->route_id))
				->where('salesman_type_id', '=', '25')
				->where('status', '=', 'active')
				->orderByDesc('id')
				->get();
			
			}
			else{
				
				$salesman=SalesmanModel::all()->sortByDesc('id')->where('salesman_type_id','=','25')->where('status', '=', 'active'); 
				    
			}
 
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			
			return view('Route_Transaction.route_delivery',compact('last_code','material_master','material_category','material','login_user','salesman'));
 
	 }

	 public function edit($id)
	 {   
		 
		 $user_id=Session::get('user_id');	  
		 $result = DB::table('tbl_route_delivery_header')
		  ->select('tbl_route_delivery_header.*','tbl_salesman.salesman_type_id')
		  ->leftJoin('tbl_salesman','tbl_route_delivery_header.salesman_id','=','tbl_salesman.id')
		  ->where('tbl_route_delivery_header.id',$id)->get()->sortByDesc('tbl_route_delivery_header.id')->first();

		  if (!is_object($result)) 
		   {
			  return redirect(route('route_delivery_list'))->with('alertMessage', "No Record Found");
		   }  
		   else
		   {			
		  
			
		  //
		 if($result=='')
		   {
			 $getcode = ManageCodeModel::where('id', 1)->first();
			 $last_code = $getcode->route_order_delivery;
		   }
		 else
		   {
			 $getcode = $result->route_delivery_number; 
			 $last_code = ++$getcode;
		   }
 
			  
			 $material_master = DB::table('tbl_material_master')
			 ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			 ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
			 ->get()->all();
			 
			 $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
					   
			 $material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('status', '=', 'active');
			  
			 $role=login_role_info();
		
			 if($role->is_route_access==1)
			 {
				if($result->salesman_type_id=='1')
				 {
					  $salesman=DB::table('tbl_salesman')->where('salesman_type_id','=','1')->get(); 
   
				 }
				else
				 {
				      $salesman = SalesmanModel::whereIn('route_id', explode(",", $role->route_id))
						->where('salesman_type_id', '=', '25')
						->where('status', '=', 'active')
						->orderByDesc('id')
						->get();
				 }
			 }
			 else{
				if($result->salesman_type_id=='1')
				 {
					  $salesman=DB::table('tbl_salesman')->where('salesman_type_id','=','1')->get(); 
   
				 }
				else
				 {
				      $salesman=DB::table('tbl_salesman') 
						->select('tbl_salesman.*','tbl_salesman.id as sals_id')
						->whereRaw("find_in_set($result->route_id,tbl_salesman.delivery_route)") 
						->get()->all();
				 }
			 }
 
			 $login_user = DB::table('tbl_user')
			 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			 ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			 ->where('tbl_user.id', '=', $user_id)
			 ->get()->first();
			 
			 $get_data_details1  =DB::table('tbl_return_sales_details')	  
		     ->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
		     ->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
		      ->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.vat as material_vat','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id','=', $id)->get()->all();
 
			  $get_data_details =DB::table('tbl_route_delivery_details')	  
				->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_route_delivery_details.*','tbl_material_master.material_name','tbl_material_master.material_category_new_id','tbl_material_master.material_category_id',
				'tbl_material_master.brand','tbl_material_master.vat as material_vat','tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation')
				->where('tbl_route_delivery_details.header_id','=', $id)->get()->all();  
         
			  $get_data1  =DB::table('tbl_route_delivery_details')		
	         ->select('tbl_route_delivery_details.*')->where('tbl_route_delivery_details.header_id', '=',$id)->get()->first();   
			    //    dd($get_data1);
			  
			 $get_data =DB::table('tbl_route_delivery_header')
				->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')		
				->select('tbl_route_delivery_header.*','tbl_customer.region','tbl_customer.customer_category')
				->where('tbl_route_delivery_header.id', '=',$id)
				->get()->first();
             
			 return view('Route_Transaction.route_delivery_edit',compact('last_code','material_master','material_category','material','login_user','salesman','get_data_details1','get_data1','result','get_data_details','get_data'));
  
	  }
	}

    public function get_order_number($id, $order_date)
     {
		
	
		   $details = new LoginDetailsModels;
		   $login_details=$details->login_details();
		   $warehouse=explode(",",$login_details['warehouse_id']);
		   $route=explode(",",$login_details['route_id']);
		   $role=login_role_info();
		 
		if($id==1)
		  {		
	    	if($role->is_route_access==1){
                   			
				 
				$get_data1 = DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select(
						'tbl_route_order_header.route_id',
						'tbl_route_order_header.id',
						'tbl_route_order_header.order_number',
						'tbl_route_order_header.order_date',
						'tbl_customer.customer_name',
						'tbl_customer.customer_code'
					)
					->where('tbl_route_order_header.is_deliver', '=', '0')
					->whereIn('tbl_route_order_header.route_id', explode(",", rtrim($role->route_id, ','))) // Trim the trailing comma
					//->whereIn('tbl_route_order_header.warehouse_id', $warehouse_id)
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at', '=', $order_date)
					->get();

				  
					
				}else{
					$get_data1 =DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_route_order_header.id','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_customer.customer_name','tbl_customer.customer_code')
					->where('tbl_route_order_header.is_deliver', '=', '0')
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at',$order_date) 
					->get()->all();
				 
				}


				$role=login_role_info();
				if($role->is_route_access==1){
									   
					$get_data1 =DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_route_order_header.id','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_customer.customer_name','tbl_customer.customer_code')
					->where('tbl_route_order_header.is_deliver', '=', '0')->whereIn('tbl_route_order_header.route_id',explode(",",$role->route_id))
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at',$order_date)
					->get();
					
				}else{
					$get_data1 =DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_route_order_header.id','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_customer.customer_name','tbl_customer.customer_code')
					->where('tbl_route_order_header.is_deliver', '=', '0')
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at',$order_date) 
					->get();
					
				}
				echo '<option value=""></option>'; // Empty option
    
    foreach ($get_data1 as $get_data1s) {
        echo '<option value="' . $get_data1s->id . '">' . $get_data1s->order_number . ' ( ' . ($get_data1s->customer_code) . '-' . $get_data1s->customer_name . ' )-' . $get_data1s->order_date . '</option>';
    }

		    // 
		
		  }
		  else{
			if($role->is_route_access==1)
	        	 {
					 $get_data1 =DB::table('tbl_return_sales_header')
					->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_return_sales_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
					->where('tbl_return_sales_header.is_deliver', '=', '0')
					->where('tbl_return_sales_header.status', '=', 'approved')
					->whereIn('tbl_return_sales_header.route_id',explode(",",$role->route_id))->get()->all();
				 }else{
                     $get_data1 =DB::table('tbl_return_sales_header')
					->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_return_sales_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
					->where('tbl_return_sales_header.is_deliver', '=', '0')
					->where('tbl_return_sales_header.status', '=', 'approved')
					->get()->all();

				 }					 
				?>
				<option  value="">     </option>
				<?php
				foreach($get_data1 as $order_name)
				  {
					  
					?>
					<option value="<?php echo $order_name->id ?>"  ><?php echo $order_name->return_number .' ( '. $order_name->customer_code.' - '. ucfirst($order_name->customer_name).')'.'-'.date('d-m-Y ',strtotime($order_name->order_date)) ?> </option>	
					<?php		
				  }  
			  
		      }
	 }
	  
	 public function get_salesman_name_delivery($order_no)
	 {
		   
			$get_data1 =DB::table('tbl_route_order_header')
					->leftJoin('tbl_salesman', 'tbl_route_order_header.route_id', '=', 'tbl_salesman.route_id')
					->select('tbl_route_order_header.*','tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_salesman.salesman_type_id','tbl_salesman.id as sals_id')
					->where('tbl_route_order_header.id',$order_no)
					->where('tbl_salesman.salesman_type_id','=','25')
					->get()->all();
           
			   ?>
				<option  value="">     </option>
				<?php
				foreach($get_data1 as $order_name)
				  {
					  
					?>
					<option value="<?php echo $order_name->id ?>"  ><?php echo $order_name->salesman_code.' - '. ucfirst($order_name->salesman_name) ?> </option>	
					<?php		
				  }  
	 }

	public function get_order_number_details($id,$return,$order_date)
	 {
		 
		$get_route=DB::table('tbl_route_order_header')
		 	 ->select('tbl_route_order_header.*')
			 ->where('tbl_route_order_header.id',$id) 
			 ->first();
           $tbl_salesman=DB::table('tbl_salesman')->where('id',$get_route->salesman_id)->first(); 
 
		   $details = new LoginDetailsModels;
		   $login_details=$details->login_details();
		   $warehouse=explode(",",$login_details['warehouse_id']);
		   $route=explode(",",$login_details['route_id']);

		   $role=login_role_info();
		   if ($id) {
			Excel::store(new OrderDropdownExport($id,$order_date), 'order_drp_' . $role->user_id.'_'.$order_date.'.csv');
			
		    }
		  
		   $contents =asset('storage/app/'.'order_drp_' . $role->user_id.'_'.$order_date.'.csv');
	
		 /*   if(file_exists($contents)){	 */
		   $file = fopen($contents, "r");
		   $oderdetails = new Collection();
		   $i=0;
		   

			while (($row = fgetcsv($file, 10000, ",")) !== false) {
				if($i!=0){
 
					 $oderdetails->push((object) [
						 "id" => $row[0],
						 "order_number" =>$row[1],
						 "order_date" =>$row[2],
						 "customer_name" =>$row[3],
						 "customer_code" =>$row[4],
					 ]);
			 
				}
				$i++;
			}
			
		  /*  }else{
			 
			return redirect(route('route_delivery'))->with('successMessage','Please try again');

		   } */


	
		   if($role->is_route_access==1)
		   {
				$get_route_id=DB::table('tbl_route_order_header')
					->select('tbl_route_order_header.route_id')
					->where('tbl_route_order_header.id',$id) 
					->first();

				$salesman=DB::table('tbl_salesman') 
					->select('tbl_salesman.*','tbl_salesman.id as sals_id')
					->whereIn('salesman_type_id',[1,2])
					->where('status','=','active')
					->get();
					// if($tbl_salesman->salesman_type_id==1)
					// { 
					// 	$salesman=DB::table('tbl_salesman') 
					// 	  ->select('tbl_salesman.*','tbl_salesman.id as sals_id')
					// 	  // ->where('id',$tbl_salesman->id)
					// 	  ->where('salesman_type_id','=','1')
					// 	  ->where('status','=','active')
					// 	  ->get()->all(); 
					// }else if($tbl_salesman->salesman_type_id==2){
					//   $salesman=DB::table('tbl_salesman') 
					// 	  ->select('tbl_salesman.*','tbl_salesman.id as sals_id')
					// 	  ->where('id',$tbl_salesman->id)
					// 	  ->where('status','=','active')
					// 	  ->get()->all(); 
					  
					// }
					// else{
					//   $salesman=DB::table('tbl_salesman') 
					//   ->select('tbl_salesman.*','tbl_salesman.id as sals_id')
					//   ->whereRaw("find_in_set($get_route_id->route_id,tbl_salesman.delivery_route)") 
					//   ->where('salesman_type_id',25)
					//   ->where('status','=','active')
					//   ->get()->all();
					// }
		}
		   else{
			  
			$get_route_id=DB::table('tbl_route_order_header')
				->select('tbl_route_order_header.route_id')
				->where('tbl_route_order_header.id',$id) 
				->first();

			 $salesman=DB::table('tbl_salesman') 
				->select('tbl_salesman.*','tbl_salesman.id as sals_id')
				->whereIn('salesman_type_id',[1,2])
				->where('status','=','active')
				->get();

		// 	 if($tbl_salesman->salesman_type_id==1)
		// 	 {
				 
		// 	 $salesman=DB::table('tbl_salesman') 
		// 		 ->select('tbl_salesman.*','tbl_salesman.id as sals_id')
		// 		 // ->where('id',$tbl_salesman->id)
		// 		 ->where('salesman_type_id','=','1')
		// 		 ->where('status','=','active')
		// 		 ->get()->all();
		// 	}
		// 	else if($tbl_salesman->salesman_type_id==2){
		// 	 $salesman=DB::table('tbl_salesman') 
		// 		 ->select('tbl_salesman.*','tbl_salesman.id as sals_id')
		// 		 ->where('id',$tbl_salesman->id)
		// 		 ->where('status','=','active')
		// 		 ->get()->all(); 
			 
		//    }  
		// 	else{
		// 	$salesman=DB::table('tbl_salesman') 
		// 	 ->select('tbl_salesman.*','tbl_salesman.id as sals_id')
		// 	 ->whereRaw("find_in_set($get_route_id->route_id,tbl_salesman.delivery_route)") 
		// 	 ->where('salesman_type_id',25)
		// 	 ->where('status','=','active')
		// 	 ->get()->all();
		  
		//     }
		}
         
		   $random       =   rand(0,1);

		   sleep($random);
		   
		   if($role->is_route_access==1)
	       { 		 
		     $order_name =DB::table('tbl_route_order_header')
		     ->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
		    ->select('tbl_route_order_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
			->where('tbl_route_order_header.order_type_id', '=',$return)
			->where('tbl_route_order_header.is_deliver','=','0')
			->where('tbl_route_order_header.status', '=', 'approved')
			->whereIn('tbl_route_order_header.route_id', explode(",",$role->route_id))->get()->all();
		   }else{
			   
			   
			   $order_name =DB::table('tbl_route_order_header')
		      ->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
		      ->select('tbl_route_order_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
			  ->where('tbl_route_order_header.order_type_id', '=',$return)
			  ->where('tbl_route_order_header.is_deliver','=','0')
			  ->where('tbl_route_order_header.status', '=', 'approved')
			  ->get()->all();
		   }
		   
		$randomId       =   rand(1,2);

		sleep($randomId);
	    $get_data =DB::table('tbl_route_order_header')
			->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')		
			->select('tbl_route_order_header.*','tbl_customer.region','tbl_customer.customer_category')
			->where('tbl_route_order_header.id', '=',$id)
			->first();
		 
        sleep($randomId);
		$get_data_details =DB::table('tbl_route_order_details')	  
		  ->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
		  ->select('tbl_route_order_details.*','tbl_material_master.material_name','tbl_material_master.material_category_new_id','tbl_material_master.material_category_id',
		  'tbl_material_master.brand','tbl_material_master.vat as material_vat','tbl_unit_of_measurement.uom_name',
		  'tbl_unit_of_measurement.unit_notation')
		  ->where('tbl_route_order_details.header_id','=', $id)->get()->all();  
		    	
		  if($role->is_route_access==1)
	       {
		       $order_name1  =DB::table('tbl_return_sales_header')
		     ->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
		      ->select('tbl_return_sales_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
			  ->where('tbl_return_sales_header.is_deliver','=','0')
			  ->where('tbl_return_sales_header.status', '=', 'approved')
			  ->whereIn('tbl_return_sales_header.route_id', explode(",",$role->route_id))->get()->all();
		   }else{
               $order_name1  =DB::table('tbl_return_sales_header')
		     ->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
		      ->select('tbl_return_sales_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
			  ->where('tbl_return_sales_header.is_deliver','=','0')
			  ->where('tbl_return_sales_header.status', '=', 'approved') 
			  ->get()->all();
		    }			   
		      // dd($order_name1);
	        $get_data1  =DB::table('tbl_return_sales_header')		
	         ->select('tbl_return_sales_header.*')->where('tbl_return_sales_header.id', '=',$id)->get()->first();
     
		    $get_data_details1  =DB::table('tbl_return_sales_details')	  
		     ->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
		     ->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
		      ->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.vat as material_vat','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id','=', $id)->get()->all();
			         //dd($get_data_details1);   
		 
		  $reason =ReasonTypeModel::all()->sortByDesc('id');
		  $material_details=MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=',3);
		  //$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  $user_id=Session::get('user_id');
	
		  $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
			  
		  $user_id=Session::get('user_id');
  
			$result = DB::table('tbl_route_delivery_header')
			->select('tbl_route_delivery_header.route_delivery_number')
			->where('tbl_route_delivery_header.order_type', '=', $return)
			->get()->first();
			
	       if($result=='')
			 {
			   if($return=='1')
				 {
				   $getcode = ManageCodeModel::where('id', 1)->first();
				   $last_code = $getcode->route_order_delivery;
				 }
               else{
					  $getcode = ManageCodeModel::where('id', 1)->first();
					  $last_code = $getcode->route_return_delivery;
				   }
		        
			  }
			   
		    else{
		          $getcode = DB::table('tbl_route_delivery_header')
                            ->select('tbl_route_delivery_header.route_delivery_number')
			                ->where('tbl_route_delivery_header.order_type', '=', $return)->get()->last();
							
		          $last_code = ++$getcode->route_delivery_number;
				   
		        }
		
          $material_master = DB::table('tbl_material_master')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
		    ->get()->all();
			
		     $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  
		     /*$user_login =UserModel::all()->sortByDesc('id')->where('id','=',$user_id)->where('status', '=', 'active');
		  
		     echo $user_login->company_id;
		     exit;
		     */
			
			 $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=',3);
			 		 
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
			
		
			return view('Route_Transaction.route_delivery',compact('last_code','material_master','material_category','material','login_user','get_data','get_data_details','reason','order_name','order_name1','get_data1','get_data_details1','salesman','oderdetails'));
			
	 }

	 public function get_material_available_qtyddsdfsdf($uom_id,$material_id)
	 {
		   $available_stock = DB::table('tbl_material_uom')
			->join('tbl_material_master', 'tbl_material_uom.material_id', '=', 'tbl_material_master.id')
			->join('tbl_warehouse_stock', 'tbl_material_uom.material_id', '=', 'tbl_warehouse_stock.material_id')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_uom.*', 'tbl_warehouse_stock.qty','tbl_material_master.material_code', 'tbl_unit_of_measurement.uom_name')
			->where('tbl_material_master.id','=',$material_id)
			->get()->all();	
 
			  return view('Route_Transaction.route_delivery',compact('available_stock'));

	 }

		
	public function get_material()
	 {
		$material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('material_types_id', '=', '3')->where('status', '=', 'active');	
		?>
		<option  value="">     </option>
		<?php
		foreach($material as $material_name)
		  {
			?>
			<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
			<?php		
		  }		
					//return response()->json($get_data);		
	  }

	  public function get_material_available_qtydd($uom_id,$material_id)
	   {            
			$available_stock = DB::table('tbl_material_uom')
			  ->join('tbl_material_master', 'tbl_material_uom.material_id', '=', 'tbl_material_master.id')
			  ->join('tbl_warehouse_stock', 'tbl_material_uom.material_id', '=', 'tbl_warehouse_stock.material_id')
			  ->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
              ->select('tbl_material_uom.*', 'tbl_warehouse_stock.qty','tbl_material_master.material_code', 'tbl_unit_of_measurement.uom_name')
			  ->where('tbl_material_master.id','=',$material_id)
		      ->get()->all();	
 
			    // dd($available_stock);   
 
		  return response()->json($available_stock);

	   }
	  
	  public function get_resion($id)
      {		 
		$reason =ReasonTypeModel::all()->sortByDesc('id')->where('return_type', '=', $id);
         		
		foreach($reason as $key=>$data)
		  {				
			  ?>
			  <option   value ="<?php echo $data->id; ?>" ><?php echo $data->reasion_type; ?></option>
			  <?php				 
		  }	   
	  }  
		   
	 public function get_material_detailsUom1($id,$row)
	  {
		 $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		 t1.alt_uom) WHERE t1.`id`='.$id.'');				
		 $get_material_price=MaterialMasterModel::find($id);				
		 $alt_unit_price = explode(",",$get_material_price->alt_unit_price);				
		 //dd($alt_unit_price);	
		 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
	
		 foreach($material_master as $key=>$data)
		   {				
			 ?>
			 <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
				  <?php				 
		   }
	 }
	public function get_material_price($id,$val)
	 {	 
		 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	     
		 $alt_uom = explode(",",$material->alt_uom);				   
		 $key = array_search($id, $alt_uom);				   
		 $alt_unit_price = explode(",",$material->alt_unit_price);
		 // print_r($alt_unit_price);
		 echo $alt_unit_price[$key];
	 
	 }
		
	public function save(Request $request)
	 {
		$role=login_role_info();
		ini_set('memory_limit', '-1');
		$material_name        =explode(",",$request->material_name);
		$uom                  =explode(",",$request->uom);
		$brand                =explode(",",$request->brand);
		$material_category    =explode(",",$request->material_category);
		$quantity             =explode(",",$request->quantity);
		$packing_size         =explode(",",$request->packing_size);
		$begpacking_size      =explode(",",$request->begpacking_size);
		$pricing_plan         =explode(",",$request->pricing_plan);
		$vat                  =explode(",",$request->vat);
		$price                =explode(",",$request->price);
		$net_amount           =explode(",",$request->net_amount);
		$discount             =explode(",",$request->discount);
		$discount_id          =explode(",",$request->discount_id);
		$discount_type        =explode(",",$request->discount_type);
		$gross                =explode(",",$request->gross);
		$total                =explode(",",$request->total);
		
		
		Storage::delete('order_drp_' . $role->user_id.'_'.$request->order_date.'.csv');
	
		if($request->updated_id) 
		 {	

			$current = Carbon::now();
		    $user_id=Session::get('user_id');
			
		    $login_user = DB::table('tbl_user')
		      ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		      ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		      ->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		      ->where('tbl_user.id', '=', $user_id)
		      ->get()->first();
			 

			  DB::beginTransaction();
			  try{ 
		  if($request->order_typehidden=='1')  
			  { 

		       $get_cust =DB::table('tbl_route_delivery_header')		        
		        ->select('tbl_route_delivery_header.customer_id','tbl_route_delivery_header.warehouse_id',
				'tbl_route_delivery_header.order_date','tbl_route_delivery_header.route_id','tbl_route_delivery_header.salesman_id',
				'tbl_route_delivery_header.trading_center_id','tbl_route_delivery_header.order_number','tbl_route_delivery_header.remark')
				->where('tbl_route_delivery_header.id', '=',$request->updated_id)
			    ->first();	  
				$randomId       =   rand(10,20);

				sleep($randomId);
				$order_date = date("Y-m-d", strtotime($get_cust->order_date));
      
				$data3=array
				(
					'route_delivery_number'        =>  $request->route_delivery_number,
					'currency_id'                  =>  $login_user->currency_id,
					'order_number'                 =>  $request->order_number,
					'load_status'					=> 'Delivery Created',
					'order_date'                   =>  $order_date,
					'customer_id'                  =>  $get_cust->customer_id,
					'salesman_id'                  =>  $get_cust->salesman_id,
					'trading_center_id'            =>  $get_cust->trading_center_id,
					'warehouse_id'                 =>  $get_cust->warehouse_id,
					'route_id'                     =>  $get_cust->route_id,
					'order_type'                   =>  $request->order_typehidden,
					'total_gross'                  =>  $request->gross_amount_totali,
					'net_total_amount'             =>  $request->net_amount_totali,
					'remark'                       =>  $get_cust->remark,
					'total_vat'                    =>  $request->vat_amount_totali,
					'pricing_plan_id'              =>  $request->pricing_plan_applied,
					'total_discount'               =>  $request->discount_amount_totali,
					'delivery_salesmain_id'        =>  $request->salesman,
					'total_order_value'            =>  $request->invoice_amount_totali,
					'footer_total'        	        => $request->footer_amount_totali,
					'updated_at'                   =>  $current,
					'updated_user'                 =>  $user_id, 
					'company_id'                   =>  $login_user->company_id,  
				  );
				   
			  $header_id =DB::table('tbl_route_delivery_header')->where('id',$request->updated_id)->update($data3);
			  
			    }
			 
			 $detaildfd= DB::table('tbl_route_delivery_details')
				->where('header_id', $request->updated_id)
				->get()->first();
			if($detaildfd!='')   
			  {
					$detaildfd= DB::table('tbl_route_delivery_details')
						->where('header_id', $request->updated_id)
						->delete();   
			  }

			$get_material= DB::table('tbl_delivery_history_details')
			->select('count','header_id')
			->where('header_id',$request->updated_id)
			->orderby('id','desc')
			->first();
			 
			sleep($randomId);

			if($request->order_typehidden=='1')
			  {
			     foreach($material_name as $key => $n)
                   {
			         if($quantity[$key ]!='')
					   {
						 $data2=array(
						 'material_id'		 => $material_name[$key ],
						 'header_id'         => $request->updated_id,
						 'uom_id'            => $uom[$key ],
						 'unite_price'   	 => $price[$key ],
						 'gross_total'   	 => $gross[$key ],
						 'net_amount'    	 => $net_amount[$key ],
						 'vat'           	 => $vat[$key ],
						 'total'        	 => $total[$key ],
						 'discount'      	 => $discount[$key ],
						 'discount_id'       => $discount_id[$key ],
						 'quantity'      	 => $quantity[$key ],
						 'pricing_plan'   	 => $pricing_plan[$key ],
						 'base_qty'       	 => $packing_size[$key ],
						 'updated_at'   	 => $current,
						 );
						 
						 DB::table('tbl_route_delivery_details')->where('header_id', $request->updated_id)->insert($data2);
						 
						 if($get_material==''){
							  $i='null';
							}
							else
							{
								   $i=$get_material->count+1;
									$history=array
									(
										'material_id'		 => $material_name[$key ],
										'header_id'          => $request->updated_id,
										'uom_id'             => $uom[$key ],
										'unite_price'   	 => $price[$key ],
										'gross_total'   	 => $gross[$key ],
										'net_amount'    	 => $net_amount[$key ],
										'vat'           	 => $vat[$key ],
										'total'        	     => $total[$key ],
										'discount'      	 => $discount[$key ],
										'discount_id'        => $discount_id[$key ],
										'quantity'      	 => $quantity[$key ],
										'pricing_plan'   	 => $pricing_plan[$key ],
										'base_qty'       	 => $packing_size[$key ],
										'updated_at'   	     => $current,
										'count'              => $i,
									);
									
								
									DB::table('tbl_delivery_history_details')->insert($history);
							  }

					    } 
				   } 
			  } 

		//   if($request->order_typehidden=='2')  
		//     {
		// 	   $get_cust1  =DB::table('tbl_return_sales_header')
        //          ->select('tbl_return_sales_header.customer_id','tbl_return_sales_header.warehouse_id','tbl_return_sales_header.invoice_date',
		// 		 'tbl_return_sales_header.route_id','tbl_return_sales_header.salesman_id','tbl_return_sales_header.trading_center_id',
		// 		 'tbl_return_sales_header.return_number','tbl_return_sales_header.remark')
		// 		 ->where('tbl_return_sales_header.id', '=',$request->return_number)
		// 		 ->where('tbl_return_sales_header.is_deliver', '=', '0')
		// 		 ->where('tbl_return_sales_header.status', '=', 'approved')
		// 		 ->get()->first();	
		// 	    // dd($get_cust1);
			 
		//       DB::table('tbl_return_sales_header')
		//         ->where('id', $request->return_number)
		//        ->update(['is_deliver' => '1']);      
		// 	    $data4=array
		// 		 (
		// 		 'route_delivery_number'        =>  $request->route_delivery_number,
		// 		 'currency_id'                  =>  $login_user->currency_id,
		// 		 'return_number'                =>  $get_cust1 ->return_number, 
		// 		 'order_date'                   =>  $get_cust1 ->invoice_date,   
		// 		 'customer_id'                  =>  $get_cust1 ->customer_id,
		// 		 'salesman_id'                  =>  $get_cust1 ->salesman_id,
		// 		 'trading_center_id'            =>  $get_cust1 ->trading_center_id, 
		// 		 'warehouse_id'                 =>  $get_cust1 ->warehouse_id,
		// 		 'route_id'                     =>  $get_cust1 ->route_id,
		// 		 'order_type'                   =>  $request->order_typehidden,
		// 		 'total_gross'                  =>  $request->gross_amount_totali,
		// 		 'remark'            	 		=>  $get_cust1 ->remark,
		// 	     'delivery_salesmain_id'        =>  $request->salesman,
		// 		 'total_order_value'        	=>  $request->invoice_amount_totali,
		// 		 'created_at'                   =>  $current, 
		// 		 'created_user'                 =>  $user_id, 
		// 		 'company_id'                   =>  $login_user->company_id,  
		// 	     ); 

		// 	  $header_id1 =DB::table('tbl_route_delivery_header')->where('id',$request->updated_id)->insertGetId($data4);
			  
		// 	} 
			// if($request->order_typehidden=='2')  
			//   { 
			//      foreach($request['material_name1'] as $key => $n)
			// 	   {
			// 	     if($request->quantity1[$key ]!='')
			// 		   {
			// 			 $data2=array(
			// 			 'material_id' 			=> $request->material_name1[$key ],
			// 			 'header_id'    		=> $header_id1,
			// 			 'uom_id'           	=> $request->uom1[$key ],
			// 			 'unite_price'   		=> $request->price1[$key ],
			// 			 'gross_total'   		=> $request->gross1[$key ],
			// 			 'net_amount'    		=>  0,
			// 			 'vat'           		=>  0,
			// 			'total'         		=> $request->total1[$key ],
			// 			 'quantity'      		=> $request->quantity1[$key ],
			// 	  		 'return_type'   		=> $request->return_type[$key ],
			// 			 'resion'        		=> $request->resion[$key ],  
			//  			 'base_qty'      		=> $request->opacking_size[$key ],
			// 			 'created_at'    		=> $current,
			// 			 );
			// 			 DB::table('tbl_route_delivery_details')->insert($data2);
						 
			// 			 if($get_material==''){
			// 				$i='null';
			// 				 }else{
			// 					   $i=$get_material->count+1;
			// 						$history=array
			// 						(
			// 							'material_id'		 => $request->material_name[$key ],
			// 							'header_id'         => $request->updated_id,
			// 							'uom_id'            => $request->uom[$key ],
			// 							'unite_price'   	 => $request->price[$key ],
			// 							'gross_total'   	 => $request->gross[$key ],
			// 							'net_amount'    	 => $request->net_amount[$key ],
			// 							'vat'           	 => $request->vat[$key ],
			// 							'total'        	 => $request->total[$key ],
			// 							'discount'      	 => $quantity[$key ],
			// 							'discount_id'       => $request->discount_id[$key ],
			// 							'quantity'      	 => $request->quantity[$key ],
			// 							'pricing_plan'   	 => $request->pricing_plan[$key ],
			// 							'base_qty'       	 => $request->packing_size[$key ],
			// 							'created_at'   	 => $current,
			// 							'count'          => $i,
			// 						);
									
								
			// 						DB::table('tbl_delivery_history_details')->insert($history);
			// 				  }

			// 		     } 
			// 	    } 
			//   }				
			   
			  DB::commit();
			  return ajax_response(true, [],'', $request->route_delivery_number. ' Route Delivery Update Successfully', $this->success);           
						
			}
	  
			catch (\Exception $exception) {
			  
			  DB::rollback();
		  
			  // Return an error response with the exception message
				return ajax_response(false, [],'', 'Oops!!!, something went wrong, please try again.', $this->unauthorized );

		  } catch (\Throwable $exception) {
			  
			  DB::rollback();
		  
			  // Return an error response with a generic message
				return ajax_response(false, [],'', 'Oops!!!, something went wrong, please try again.', $this->unauthorized );

			  
		  }
 
		}
		else{
			 
			$current = Carbon::now();
		    $user_id=Session::get('user_id');
			
		    $login_user = DB::table('tbl_user')
		      ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		      ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		      ->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		      ->where('tbl_user.id', '=', $user_id)
		      ->get()->first();

		  DB::beginTransaction();
			try{ 
		          
		       $get_cust =DB::table('tbl_route_order_header')		        
		        ->select('tbl_route_order_header.id','tbl_route_order_header.customer_id','tbl_route_order_header.warehouse_id',
				'tbl_route_order_header.route_delivery_date','tbl_route_order_header.route_id','tbl_route_order_header.salesman_id',
				'tbl_route_order_header.trading_center_id','tbl_route_order_header.order_number','tbl_route_order_header.remark','tbl_route_order_header.trip_id')
				->where('tbl_route_order_header.id', '=',$request->order_number)
				->where('tbl_route_order_header.is_deliver', '=', '0')
				->where('tbl_route_order_header.status', '=', 'approved')
				->get()->first();	

			$get_ord_id =DB::table('tbl_route_order_header')		        
		        ->select('tbl_route_order_header.id')
				->where('tbl_route_order_header.id', '=',$request->order_number)
				
				->get()->first();	

		      DB::table('tbl_route_order_header')
		       ->where('id', $request->order_number)
		       ->update(['is_deliver' => '1']);

			   $check_order_id =DB::table('tbl_route_delivery_header')
				->leftJoin('tbl_user', 'tbl_route_delivery_header.created_user', '=', 'tbl_user.id')
				->select('tbl_route_delivery_header.id','tbl_user.first_name')
				->where('tbl_route_delivery_header.route_order_id', $get_ord_id->id)
				->get()->first();
		
			   if(is_object($check_order_id)){
					DB::rollback();
			  
					return ajax_response(false, [], '', 'Route Delivery Already Created Against This Order! By  '.$check_order_id->first_name . $this->success,$this->success);
				  
			   }
 
			   $result = DB::table('tbl_route_delivery_header')
			   ->select('tbl_route_delivery_header.*')->get()->sortByDesc('id')->first();
			   
		   if($result=='')
			   {
			   $getcode = ManageCodeModel::where('id', 1)->first();
			   $last_code = $getcode->route_order_delivery;
			   }
		   else
			   {
			   $getcode = $result->route_delivery_number; 
			   $last_code = ++$getcode;
			   }
			   $order_date = date("Y-m-d", strtotime($get_cust->route_delivery_date));
        
				$data3=array
				(
				 'trip_id' 						=>  $get_cust->trip_id,
				 'route_delivery_number'        =>  $last_code,
				 'currency_id'                  =>  $login_user->currency_id,
				 'order_number'                 =>  $get_cust->order_number,
				 'route_order_id'               =>  $get_cust->id,
				 'load_status'					=>  'Delivery Created',
				 'order_date'                   =>  $order_date,
				 'customer_id'                  =>  $get_cust->customer_id,
				 'salesman_id'                  =>  $get_cust->salesman_id,
				 'trading_center_id'            =>  $get_cust->trading_center_id,
				 'warehouse_id'                 =>  $get_cust->warehouse_id,
				 'route_id'                     =>  $get_cust->route_id,
				 'order_type'                   =>  $request->order_typehidden,
				 'total_gross'                  =>  $request->gross_amount_totali,
				 'net_total_amount'             =>  $request->net_amount_totali,
				 'remark'                       =>  $get_cust->remark,
				 'total_vat'                    =>  $request->vat_amount_totali,
				 'pricing_plan_id'              =>  $request->pricing_plan_applied,
				 'total_discount'               =>  $request->discount_amount_totali,
				 'delivery_salesmain_id'        =>  $request->salesman,
				 'total_order_value'            =>  $request->invoice_amount_totali,
				 'footer_total'        	        =>  $request->footer_amount_totali,
				 'created_at'                   =>  $current,
				 'created_user'                 =>  $user_id, 
				  'vat_flag'                    =>  $request->vat_flag_store, 
				  'company_id'                  =>  $login_user->company_id,  
				  );
				  
			  $header_id =DB::table('tbl_route_delivery_header')->insertGetId($data3);
	        
			   
			if($header_id)
			  {
			     foreach($material_name as $key => $n)
                   {
			         if($quantity[$key]!='')
					   {
						 
						 $data2=array(
						 'material_id'		 => $material_name[$key ],
						 'header_id'         => $header_id,
						 'uom_id'            => $uom[$key ],
						 'unite_price'   	 => $price[$key ],
						 'gross_total'   	 => $gross[$key ],
						 'net_amount'    	 => $net_amount[$key ],
						 'vat'           	 => $vat[$key ],
						 'total'        	 => $total[$key ],
						 'discount'      	 => $discount[$key ],
						 'discount_id'       => $discount_id[$key],
						 'quantity'      	 => $quantity[$key ],
						 'pricing_plan'   	 => $pricing_plan[$key ],
						 'base_qty'       	 => $packing_size[$key ],
						 'created_at'   	 => $current,
						 );
			 
						 DB::table('tbl_route_delivery_details')->insert($data2);
						 $data2['count'] = 1;
						 
						 // Insert into tbl_delivery_history_details
						 DB::table('tbl_delivery_history_details')->insert($data2);
					  
					    } 
				   } 
			  }
 
			  DB::commit();
			  return ajax_response(true, [],'', $request->route_delivery_number . ' Route Delivery Saved Successfully', $this->success);           
						
			}
	  
			catch (\Exception $exception) {
			  // Rollback the transaction if an exception occurs
			  DB::rollback();
			/*   dd($exception); */
			  if ($exception->getCode() == 23000)
			   {
				return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
			   }
			  else
			   {
			/* 	 dd($exception); */
				return ajax_response(false, [],'', 'Oops!!! Something went wrong, please try again: ', $this->unauthorized);

			   }
		     
		  } catch (\Throwable $exception) {
			  // Rollback the transaction if a throwable occurs
			  DB::rollback();
			/*   dd($exception); */
		     // Return an error response with a generic message
			  return ajax_response(false, [],'', 'Oops!!! Something went wrong, please try again', $this->unauthorized);

		  }
 
		} 
      } 
 
	  public function approval($id)
	  { 

	   $company_details=Company_details();   
	   $current_moving_price=null;
	   $total_value=0;
	   $current = Carbon::now();
	   $user_id=Session::get('user_id');
	   $login_user = DB::table('tbl_user')
	   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
	   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
	   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
	   'tbl_company.menu_id','tbl_user.company_id')
	   ->where('tbl_user.id', '=', $user_id)
	   ->get()->first();
		
	 DB::beginTransaction();
	   try{   

		 $check_approval_id =DB::table('tbl_route_delivery_header')
		 ->leftJoin('tbl_user', 'tbl_route_delivery_header.approved_by', '=', 'tbl_user.id')
		 ->select('tbl_route_delivery_header.id','tbl_user.first_name')
		 ->where('tbl_route_delivery_header.id', $id)
		 ->where('tbl_route_delivery_header.status','approved')
		 ->get()->first();
 
		 if(is_object($check_approval_id)){
			 DB::rollback();
			 return redirect(route('route_delivery_list'))->with('alertMessage','Route Delivery Already Approved  By  '.$check_approval_id->first_name); 

		 }
	$current = Carbon::now()->format('Y-m-d H:i:s');   
	 //dd($current);
	 $get_data =DB::table('tbl_route_delivery_header')
	 ->leftJoin('tbl_route', 'tbl_route_delivery_header.route_id', '=', 'tbl_route.id')
	 ->leftJoin('tbl_salesman', 'tbl_route_delivery_header.salesman_id', '=', 'tbl_salesman.id')
	 ->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id') 
	 ->select('tbl_route_delivery_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name',
	 'tbl_salesman.salesman_code','tbl_currency_type.currency_notation')
	 ->where('tbl_route_delivery_header.id', '=', $id)
	 ->get()->first();
	 // dd($get_data); 
	 $get_data_details =DB::table('tbl_route_delivery_details') 
	 ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
	 ->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id') 
	 ->select('tbl_route_delivery_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
	 'tbl_unit_of_measurement.unit_notation')->where('tbl_route_delivery_details.header_id', '=', $id)
	 ->get()->all();
	   // dd($get_data_details); 
	   $final_array = array();
	  if($get_data->order_type=='1'){
		 foreach($get_data_details as $key=> $details)
			 {    
				$current_moving_price=0;  
			 $stock = DB::table('tbl_warehouse_stock')
			 ->where('tbl_warehouse_stock.warehouse_id','=',$get_data->warehouse_id)
			 ->where('tbl_warehouse_stock.material_id','=',$details->material_id)
			 ->get()->all();
			 $prices= DB::table('tbl_material_master')
			 ->where('id','=',$details->material_id)
			->get()->first();  
			  
				 if(!$prices){
					 DB::rollback();
					 return array('Result'=>[], 'API_Status' => 0, 'Message' => "material not found"); 
				 }
						 $count=count($stock);
					   if($count>0)
					   {
						if($stock[0]->qty >= $details->base_qty)
						{ 
						 $query = DB::table('tbl_warehouse_stock')
						 ->where('warehouse_id', $get_data->warehouse_id)
						 ->where('material_id','=',$details->material_id);
						 $query->decrement('qty',$details->base_qty);

						 $moving_price = DB::table('tbl_warehouse_stock')
						 ->where('warehouse_id', $get_data->warehouse_id)
						 ->where('material_id','=',$details->material_id)->get()->first();
						 
						 $current_inventory=($moving_price->inventory_value)-round($details->base_qty*$prices->unit_price,2);
						 $current_moving_price= $moving_price->moving_average_price;

						 if($company_details->moving_average_price=='1'){
							DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $get_data->warehouse_id)
							->where('material_id','=',$details->material_id)
							->update(
								[
									'moving_average_price' =>  $moving_price->moving_average_price,
									'inventory_value' =>   $current_inventory,
								]);

								$moving_average_prices=array(
									'source'                   =>  'RouteDelivery',
									'is_opening_stock'         =>  '0',
									'warehouse_id'             =>  $get_data->warehouse_id,
									'item_id'                  =>  $details->material_id,
									'unite'                    => 1,
									'qty'                      =>  $details->base_qty,
									'current_stock'            =>  $moving_price->qty,
									'operation'                =>  'decrement',
									'header_id'                =>  $id,
									'standard_price'           =>  $prices->unit_price,
									'last_moving_price'        =>  $moving_price->moving_average_price,
									'current_moving_price'     =>  $moving_price->moving_average_price,
									'last_inventory_value'     =>  $moving_price->inventory_value,
									'current_inventory_value'  =>  $current_inventory,
									'date'                     =>  $current,
									'created_at'               =>  $current,
									);
	
								DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
						 }
					  
					   $data4=array( 
						 'delivery_id'       => $id,
						 'warehouse_id'      => $get_data->warehouse_id,
						 'salesman_id'       => $get_data->salesman_id,
						 'item_id'           => $details->material_id,
						 'uom'           	   => $details->uom_id,
						 'qty'               => $details->quantity,
						 'base_qty'          => $details->base_qty,
						 'created_at'        => $current,
						 'created_user'      => $user_id,
						 ); 
					  DB::table('tbl_temprary_delivery_stock')->insert($data4); 
					  } else{
						DB::rollback();
						return redirect(route('route_delivery_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
					   // break;  
					  }	   
			   } else{

						DB::rollback();
						return redirect(route('route_delivery_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
			   }

			   if($company_details->moving_average_price=='1'){ 
				 if($current_moving_price){
					$current_moving_price=$current_moving_price;
				}else{
					$current_moving_price=$details->unite_price;
				}
				}else{
					$current_moving_price=$details->unite_price;
				}

			   $total_value=$total_value + ($current_moving_price * abs($details->quantity));
			 
					  
				 
		  }
	  }

	 //update in status   
	 $user_id=Session::get('user_id');
		 $currents = Carbon::now()->format('Y-m-d H:i:s');   
		DB::table('tbl_route_delivery_header')
		->where('tbl_route_delivery_header.id', '=', $id)
		->update([  'status' => 'approved',
					  'load_status_flag' => '0','approved_date' => $currents, 'approved_by'    => $user_id]); 

	 $current_now=Carbon::now();
	 $financial_year = financial_year();
	 
	 $financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
 
	 if($financial_dates){
  //finance data store in explode  Company_wise_menu() 
	   $finace = explode(',', $login_user->menu_id);  

	   //finance junral entry data store 
	   if(in_array("22", $finace)){ 
	   $get_data = DB::table('tbl_route_delivery_header')
	   ->where('tbl_route_delivery_header.id', '=', $id)->first(); 
	  // dd($get_data);

	   $gl_master = DB::table('tbl_gl_master')
	   ->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
	   ->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
	   ->where('customer_gl','=', $get_data->customer_id)
	   ->first();

	  // dd($gl_master);
	   $total_amount = 0;	
	   $total_amount = ($get_data->net_total_amount) + ($get_data->total_vat);
			  // dd($total_amount);  
	   //gl master customer id get in data insert  

		   $result = DB::table('tbl_journal_entry_header')
		   ->select('tbl_journal_entry_header.journal_code','tbl_journal_entry_header.id')->get()->sortByDesc('id')->first();

		   if($result=='')
		   {
			   $getcode = ManageCodeModel::where('id', 1)->first();
			   $last_codess = $getcode->journal_code;
		   }
		   else  
		   {
			   $getcode = $result->journal_code; 
			   $last_codess = ++$getcode;
		   }
				   
		   $j_e_date=date("Y-m-d");  
		   $date=date_create($j_e_date); 
		   $total_debit 	= 0;
		   $total_credit 	= 0;

		   if($get_data->order_type=='1'){
		   //finance tbl j entery insert  
			   $data6=array(
			   'journal_code'      	=>	$last_codess,
			   'journal_date'      	=>  $j_e_date,
			   'remark'				=>	$get_data->remark,
			   'currency'          	=> 	$login_user->currency_id,
			   'company_id'        	=>  $login_user->company_id, 
			   'total_dr'       		=>  $total_value, 
			   'total_cr'          	=>  $total_value,
			   'created_at'        	=> 	$current,
			   'entered_by'        	=> 	$user_id,
			   'approved_by'     	    =>  $user_id, 
			   'approved_date'			=>  $j_e_date,
			   'status'		            =>	'approved',
			   'transaction_code'   	=> 	$get_data->route_delivery_number,
			   'transaction_id'			=>	$get_data->id,
			   'transaction_source' 	=>	'Route Order Delivery', 
			   ); 
			  // dd($data6 ,$total_amount); 
			   $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
		   
			   //updated in credit tbl 
			   DB::table('tbl_route_delivery_header')
			   ->where('id',$get_data->id)  
			   ->update(['jv_id'          => $header, 
			   'journal_entry_code'       => $last_codess,
			   'journal_entry_date'       => $j_e_date]); 
				   
			 $data7=array( 
				 'header_id'   	 	=>  $header, 
				 'gl_id'		 	 	=> 	 '211',
				 'credit' 		 	=>  $total_value ,
				 'debit' 		 	=> '0', 
				 'created_at'      	=>  $current, 
				 'cost_center_id'  	=> 	null,
				 'is_approve' 		=> '1',
				 'post_reference'  	=> 		$get_data->route_delivery_number .'/'. $j_e_date .'/'.'Route Order Delivery', 
			 );

			 DB::table('tbl_journal_entry_details')->insert($data7);

			 $data8=array( 
				 'header_id'   	 	=>  $header, 
				 'gl_id'		 	 	=> 	 '87',
				 'credit' 		 	=> '0',
				 'debit' 		 	=>   $total_value, 
				 'created_at'      	=>  $current, 
				 'cost_center_id'  	=> 	null,
				 'is_approve' 		=> '1',
				 'post_reference'  	=> $get_data->route_delivery_number .'/'. $j_e_date .'/'.'Route Order Delivery', 
			 );

			 DB::table('tbl_journal_entry_details')->insert($data8);

	 } 
		 if(("$total_debit")==("$total_credit")){
			 DB::commit();
		 return redirect(route('route_delivery_list'))->with('successMessage','Route Delivery Approve Save Successfully');
	 
	   }else{
		 DB::rollback();
		 return redirect(route('route_delivery_list'))->with('alertMessage','Route Delivery not save because Debit and Credit value is not same!');			
		 }     

		 DB::commit();
		 return redirect(route('route_delivery_list'))->with('successMessage','Route Delivery Approved  Successfully');
		
	   }
	   else{
	   DB::commit();
		   return redirect(route('route_delivery_list'))->with('successMessage','Route Delivery Approved Successfully');  
	   }
	 }
	 else
	 {
		 DB::rollback();
		 return redirect(route('route_delivery_list'))->with('alertMessage', "The current date is NOT within the financial year");

	 }
	   }catch (\Exception $exception) {
	   DB::rollback();
	 
	   return redirect(route('route_delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);

	   }catch (\Throwable $exception) {
	   DB::rollback();   
	
	   return redirect(route('route_delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
	   } 
	      
 } 	

	   public function cancel_route_delivery(Request $request)
		  { 
			$user_id=Session::get('user_id');
			$currents = Carbon::now()->format('Y-m-d H:i:s');  
			DB::table('tbl_route_delivery_header')
			 ->where('id', $request->route_id)
			 ->update([
					   'status'              => 'rejected',
					   'cancel_by'         => $user_id,
					   'cancel_date'       => $currents,
					   'rejected_reason'     => $request->reason_name
					 ]);
			  return redirect(route('route_delivery_list'))->with('successMessage','Status 
			  Rejected Successfully');			  
		  }

		  public function reverse(Request $request)
		  { 
			
			$current_moving_price=null;
			$total_value=0;
		   $current = Carbon::now();
		   $user_id=Session::get('user_id');
		   $login_user = DB::table('tbl_user')
		   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		   'tbl_company.menu_id','tbl_user.company_id')
		   ->where('tbl_user.id', '=', $user_id)
		   ->get()->first();

		   $company_details = DB::table('tbl_user')
		   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		   ->select('tbl_company.menu_id','tbl_user.id as user_idss','tbl_company.moving_average_price')
		   ->where('tbl_user.id', '=',$user_id)
		   ->get()->first(); 
			
		 DB::beginTransaction();
		   try{  

		$current = Carbon::now()->format('Y-m-d H:i:s');   
		 //dd($current);
		 $get_data =DB::table('tbl_route_delivery_header')
		 ->leftJoin('tbl_route', 'tbl_route_delivery_header.route_id', '=', 'tbl_route.id')
		 ->leftJoin('tbl_salesman', 'tbl_route_delivery_header.salesman_id', '=', 'tbl_salesman.id')
		 ->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id') 
		 ->select('tbl_route_delivery_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name',
		 'tbl_salesman.salesman_code','tbl_currency_type.currency_notation')
		 ->where('tbl_route_delivery_header.id', '=', $request->reverse_id)
		 ->get()->first();
		 // dd($get_data); 
		 $get_data_details =DB::table('tbl_route_delivery_details') 
		 ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
		 ->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id') 
		 ->select('tbl_route_delivery_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
		 'tbl_unit_of_measurement.unit_notation')->where('tbl_route_delivery_details.header_id', '=', $request->reverse_id)
		 ->get()->all();
		   // dd($get_data_details); 
	  
		  if($get_data->order_type=='1'){
			 foreach($get_data_details as $key=> $details)
				 {   
					
					$prices= DB::table('tbl_material_master')
					->where('id','=',$details->material_id)
				   ->get()->first();  
					 
						if(!$prices){
							DB::rollback();
							return array('Result'=>[], 'API_Status' => 0, 'Message' => "material not found"); 
						}
				 $stock = DB::table('tbl_warehouse_stock')
				 ->where('tbl_warehouse_stock.warehouse_id','=',$get_data->warehouse_id)
				 ->where('tbl_warehouse_stock.material_id','=',$details->material_id)
				 ->get()->all();
							 $count=count($stock);
						   if($count>0)
						   { 
							 $query = DB::table('tbl_warehouse_stock')
							 ->where('warehouse_id', $get_data->warehouse_id)
							 ->where('material_id','=',$details->material_id);
							 $query->increment('qty',$details->base_qty); 

							 $moving_price = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $get_data->warehouse_id)
							->where('material_id','=',$details->material_id)->get()->first();
							
							$current_inventory=($moving_price->inventory_value)+round($details->base_qty*$prices->unit_price,2);
							$current_moving_price= $moving_price->moving_average_price;

							if($company_details->moving_average_price=='1'){
							   DB::table('tbl_warehouse_stock')
							   ->where('warehouse_id', $get_data->warehouse_id)
							   ->where('material_id','=',$details->material_id)
							   ->update(
								   [
									   'moving_average_price' =>  $moving_price->moving_average_price,
									   'inventory_value' =>   $current_inventory,
								   ]);

								   $moving_average_prices=array(
									   'source'                   =>  'RouteDelivery',
									   'is_opening_stock'         =>  '0',
									   'warehouse_id'             =>  $get_data->warehouse_id,
									   'item_id'                  =>  $details->material_id,
									   'qty'                      =>  $details->base_qty,
									   'unite'                    => $details->uom_id,
									   'current_stock'            =>  $moving_price->qty,
									   'operation'                =>  'increment',
									   'header_id'                =>  $request->reverse_id,
									   'standard_price'           =>  $prices->unit_price,
									   'last_moving_price'        =>  $moving_price->moving_average_price,
									   'current_moving_price'     =>  $moving_price->moving_average_price,
									   'last_inventory_value'     =>  $moving_price->inventory_value,
									   'current_inventory_value'  =>  $current_inventory,
									   'date'                     =>  $current,
									   'created_at'               =>  $current,
									   );
	   
								   DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
							}
						 
						  } else{
							DB::rollback();
							return redirect(route('route_delivery_list'))->with('alertMessage',"Oops!!!, Stock issue!");
						  }	
			         }

					 if($company_details->moving_average_price=='1'){ 
						if($current_moving_price){
						   $current_moving_price=$current_moving_price;
					   }else{
						   $current_moving_price=$details->unite_price;
					   }
					   }else{
						   $current_moving_price=$details->unite_price;
					   }
	
					  $total_value=$total_value + ($current_moving_price * abs($details->base_qty));
		        }
		 //update in status   
		 $user_id=Session::get('user_id');
		 $currents = Carbon::now()->format('Y-m-d H:i:s');   
		 DB::table('tbl_route_delivery_header')
			 ->where('id', $request->reverse_id)
			 ->update([
						'reverse_flag'      => '1',
					   'reverse_by'         => $user_id,
					   'reverse_date'        => $currents,
					   'reverse_resoan'    => $request->reverse_reason_name
					 ]);

					 DB::table('tbl_route_order_header')
					 ->where('id', $get_data->route_order_id)
					 ->update([
								'is_deliver'      => '0'
							 ]);
							  
	 $res=DB::table('tbl_temprary_delivery_stock')->where('tbl_temprary_delivery_stock.delivery_id',$request->reverse_id)->delete();

	 DB::table('tbl_route_delivery_header')
	 ->where('id', $request->reverse_id)
	 ->update([
				'route_order_id'      => 'NULL'
			 ]);
			 
			 $current_now=Carbon::now();
			 $financial_year = financial_year();
				
			 $financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
			
          if($financial_dates){
			 
	  //finance data store in explode  Company_wise_menu() 
		   $finace = explode(',', $login_user->menu_id);  
   
		   //finance junral entry data store 
		   if(in_array("22", $finace)){ 
		   $get_data = DB::table('tbl_route_delivery_header')
		   ->where('tbl_route_delivery_header.id', '=', $request->reverse_id)->first(); 
		  // dd($get_data);
   
		   $gl_master = DB::table('tbl_gl_master')
		   ->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
		   ->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
		   ->where('customer_gl','=', $get_data->customer_id)
		   ->first();   
		 //  dd($gl_master);

		   $total_amount = 0;	
		   $total_amount = ($get_data->net_total_amount) + ($get_data->total_vat);
				  // dd($total_amount);  
		   //gl master customer id get in data insert  
   
			   $result = DB::table('tbl_journal_entry_header')
			   ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
   
			   if($result=='')
			   {
				   $getcode = ManageCodeModel::where('id', 1)->first();
				   $last_codess = $getcode->journal_code;
			   }
			   else  
			   {
				   $getcode = $result->journal_code; 
				   $last_codess = ++$getcode;
			   }
					   
			   $j_e_date=date("Y-m-d");  
			   $date=date_create($j_e_date); 
			   $total_debit 	= 0;
			   $total_credit 	= 0;
 
			   if($get_data->order_type=='1'){
			   //finance tbl j entery insert  
				   $data6=array(
				   'journal_code'      	=>	$last_codess,
				   'journal_date'      	=>  $j_e_date,
				   'remark'				=>	$get_data->remark,
				   'currency'          	=> 	$login_user->currency_id,
				   'company_id'        	=>  $login_user->company_id, 
				   'total_dr'       		=>  $total_value, 
				   'total_cr'          	=>   $total_value,
				   'created_at'        	=> 	$current,
				   'entered_by'        	=> 	$user_id,
				   'approved_by'     	    =>  $user_id, 
				   'approved_date'			=>  $j_e_date,
				   'status'		            =>	'approved',
				   'transaction_code'   	=> 	$get_data->route_delivery_number,
				   'transaction_id'			=>	$get_data->id,
				   'transaction_source' 	=>	'Reverse Route Order Delivery', 
				   ); 
				  // dd($data6 ,$total_amount); 
				   $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			   
				   //updated in credit tbl 
				   DB::table('tbl_route_delivery_header')
				   ->where('id',$get_data->id)  
				   ->update(['reverse_jv_id'          => $header, 
				   'reverse_journal_entry_code'       => $last_codess,
				   'reverse_journal_entry_date'       => $j_e_date]); 
					   
				   if( $total_value>0){
				   $data7=array(
				   'header_id'    		=>  $header, 
				   'gl_id'		 		=>  '194',
				   'credit' 		 		=>  $total_value,
				   'created_at'     		=>  $current, 
				   'cost_center_id'	 	=> 	null,
				   'is_approve'  	=> 	'1',
				   'post_reference' 		=> 	$get_data->route_delivery_number .'/'. $j_e_date .'/'. 'Reverse Route Order Delivery',
				   );  
				   DB::table('tbl_journal_entry_details')->insert($data7);
				   $total_debit +=  $total_value; 
				   }
  
				   if( $total_value>0){
				   $data8=array(
					   'header_id'    	=>  $header, 
					   'gl_id'		 	=>  '31',
					   'debit'         	=>   $total_value,
					    'created_at'     	=>  $current, 
					   'cost_center_id' 	=> null,
					   'is_approve'  	=> 	'1',
					   'post_reference' 	=> $get_data->route_delivery_number .'/'. $j_e_date .'/'. 'Reverse Route Order Delivery',
				   );  
				   DB::table('tbl_journal_entry_details')->insert($data8);
				   $total_credit +=  $total_value;
				   }
				    
				 } 
		   // dd($total_debit ,$total_credit);
			 if(("$total_debit")==("$total_credit")){
				 DB::commit();
			 return redirect(route('route_delivery_list'))->with('successMessage','Reverse Route Delivery Save Successfully');
		 
		   }else{
			 DB::rollback();
			 return redirect(route('route_delivery_list'))->with('alertMessage','Reverse Route Delivery not save because Debit and Credit value is not same!');			
			 }     
 
			 DB::commit();
			 return redirect(route('route_delivery_list'))->with('successMessage','Reverse Route Delivery Approved  Successfully');
			
		   }
		   else{
		   DB::commit();
			   return redirect(route('route_delivery_list'))->with('successMessage','Route Delivery Approved Successfully');  
		   }
			
		}
		else
		{
			DB::rollback();
			return redirect(route('route_delivery_list'))->with('alertMessage', "The current date is NOT within the financial year");

		}

		   }catch (\Exception $exception) {
		   DB::rollback();
		   //dd($exception);
		   return redirect(route('route_delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);
   
		   }catch (\Throwable $exception) {
		   DB::rollback();   
		   return redirect(route('route_delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
		   }     
	 } 				  
		 

		  public function view($id)
		       { 
				$user_id=Session::get('user_id');
				$get_data =DB::table('tbl_route_delivery_header')	 
				->leftJoin('tbl_route_order_header', 'tbl_route_delivery_header.route_order_id', '=', 'tbl_route_order_header.id')
				->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_salesman', 'tbl_route_delivery_header.delivery_salesmain_id', '=', 'tbl_salesman.id')
				->leftJoin('tbl_warehouse', 'tbl_route_delivery_header.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_user', 'tbl_route_delivery_header.created_user', '=', 'tbl_user.id')
				->leftJoin('tbl_user as u', 'tbl_route_delivery_header.cancel_by', '=', 'u.id')
				->leftJoin('tbl_user as us', 'tbl_route_delivery_header.approved_by', '=', 'us.id') 
				->leftJoin('tbl_user as revuser', 'tbl_route_delivery_header.reverse_by', '=', 'revuser.id') 
				->leftJoin('tbl_company as tc', 'tbl_route_delivery_header.company_id', '=', 'tc.id')
				->select('tbl_route_delivery_header.*','revuser.first_name  as reverse_uname','tbl_customer.customer_name','tbl_customer.customer_code',
				'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_currency_type.currency_notation','tc.company_name','tc.address','tbl_user.first_name','u.first_name as uname','us.first_name as usname','tc.email_id','tc.company_tin_no','tc.contact_no','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_salesman.salesman_type_id','tbl_route_order_header.order_number')->where('tbl_route_delivery_header.id', '=',$id)->get()->first();
				  
				$get_data_details =DB::table('tbl_route_delivery_details')
	                  ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
				      ->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
				      ->leftJoin('tbl_reason_type', 'tbl_route_delivery_details.resion', '=', 'tbl_reason_type.id')
				      ->select('tbl_route_delivery_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_route_delivery_details.header_id', '=', $id)->get()->all(); 


				$get_data_details1 =DB::table('tbl_delivery_history_details')
						->leftJoin('tbl_material_master', 'tbl_delivery_history_details.material_id', '=', 'tbl_material_master.id')
						->leftJoin('tbl_unit_of_measurement', 'tbl_delivery_history_details.uom_id', '=', 'tbl_unit_of_measurement.id')
						->leftJoin('tbl_reason_type', 'tbl_delivery_history_details.resion', '=', 'tbl_reason_type.id')
						->select('tbl_delivery_history_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_delivery_history_details.header_id', '=', $id)->get()->all();
                   
				$login_user = DB::table('tbl_user')
				  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				  ->where('tbl_user.id', '=', $user_id)
				  ->get()->first();			  
		
			 
				$reason =ReasonTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		

        
				
     if (is_object($get_data)) 
	 {
        	return view('Route_Transaction.route_delivery_view',compact('get_data','get_data_details','login_user','reason','user_id','get_data_details1'));
	  }  
	else
	 {			
	      return redirect(route('route_delivery_list'))->with('alertMessage', "No Record Found");
	  }
				// 
		
		  }
			
    public function get_material_alt_packing_size($id,$val)
		    {

				$discount_item=0; 
				$now = date('Y-m-d');
				$get_data_details =DB::table('tbl_discount as dheader')
				->select('dheader.*')
				 ->whereDate('dheader.from_date', '<=', $now ) 
				 ->whereDate('dheader.to_date', '>=', $now ) 
				 ->whereRaw("find_in_set($val,dheader.material_id)")
				 ->where('dheader.status','=','active') 
				 ->orderBy('dheader.id', 'DESC')
				 ->get();
		
				
			   if(count($get_data_details)>0){
				$discount_item=1;
		
			   }

			$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
			
			$alt_uom = explode(",",$material->alt_uom);
		   
			$key = array_search($id, $alt_uom);
		   
			$alt_alt_packing_size = explode(",",$material->alt_packing_size);
	
			echo $alt_alt_packing_size[$key].'-'.$material->material_category_id.'-'.$material->brand.'-'.$discount_item;
		
		  }

		 public function company_get_material_excise($id)
		  {
			$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	
	
			echo $material_vat->excise;
		  }
			
		 public function company_get_material_vat($id)
		  {
			$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	
	
			echo $material_vat->vat;
		  }
			
	 public function get_warehousename_filter_delivery($id,$warehouse_url)
		  {	
			$material =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distributor', '=', $id)->where('warehouse_type', '=',1);
		
			?>
			<option  value="">     </option>
			<?php
			  foreach($material as $material_name)
				{
					?>
					<option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>	
					<?php		
				}
					
		   }
			
		  public function get_return_code_delevery($id)
		     { 
			   $result = DB::table('tbl_route_delivery_header')
				->select('tbl_route_delivery_header.route_delivery_number')
				->where('tbl_route_delivery_header.order_type', '=', $id)
				->get()->first(); 
			   if($result=='') 
				{
				   if($id=='1')
					 {
					   $getcode = ManageCodeModel::where('id', 1)->first();
					   $last_code = $getcode->route_order_delivery;
					 }
				    else{
						  $getcode = ManageCodeModel::where('id', 1)->first();
						  $last_code = $getcode->route_return_delivery;
						}	 
				     } 
			        else{
					 $getcode = DB::table('tbl_route_delivery_header')
								->select('tbl_route_delivery_header.route_delivery_number')
								->where('tbl_route_delivery_header.order_type', '=', $id)->get()->last(); 
								$last_code = ++$getcode->route_delivery_number;
				    } 
					 echo $last_code; 
			 }
			
			public function route_delivery_export($id)
				 { 
				return Excel::download(new RouteDeliveryExport($id), 'route_delivery.xlsx');
				  }
			
			public function route_delivery_pdf($id)
				{
				 $get_data =DB::table('tbl_route_delivery_header')				
				->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
				->leftJoin('tbl_warehouse', 'tbl_route_delivery_header.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_company', 'tbl_route_delivery_header.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_user', 'tbl_route_delivery_header.created_user', '=', 'tbl_user.id')
				->leftJoin('tbl_user as user', 'tbl_route_delivery_header.approved_by', '=', 'user.id')
				->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_route_delivery_header.*','tbl_route_delivery_header.created_at as root_date','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.company_tin_no as com_tin_no','tbl_company.contact_no as com_contact','tbl_customer.customer_name','tbl_customer.customer_code','tbl_company.company_logo',
				'tbl_customer.address','tbl_customer.tin_no','tbl_customer.contact_no','tbl_customer.email','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code', 'tbl_currency_type.currency_notation','tbl_user.first_name as fname','user.first_name')->where('tbl_route_delivery_header.id', '=',$id)->get()->first();
					 
				$get_data_details =DB::table('tbl_route_delivery_details')
				   ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
				   ->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
				   ->leftJoin('tbl_reason_type', 'tbl_route_delivery_details.resion', '=', 'tbl_reason_type.id')
				   ->select('tbl_route_delivery_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_route_delivery_details.header_id', '=', $id)-> get()->all();
				
				  $pdf=PDF::loadView('export.pdf.route_delivery_pdf', compact('get_data','get_data_details'));
				 /*  return $pdf->download('route_delivery.pdf');   */
				  
				  // Stream the PDF directly to the browser for printing
				  return $pdf->stream('document.pdf');


			 }

			  
// 


public function delivery_history_api($id)
{ 
	 $fields = array();
	   $return_data1 = array();
	   $today = Carbon::now()->format('Y-m-d'); 
	   $get_data=DB::table('tbl_route_delivery_header') 
		 ->select('tbl_route_delivery_header.id',
		   'tbl_route_delivery_header.salesman_id',
		   'tbl_route_delivery_header.customer_id',
		   'tbl_route_delivery_header.order_date',
		   'tbl_route_delivery_header.subregion_id',
		   'tbl_route_delivery_header.order_number',
		   'tbl_route_delivery_header.region_id',
		   'tbl_route_delivery_header.trading_center_id',
		   'tbl_route_delivery_header.warehouse_id',
		   'tbl_route_delivery_header.currency_id',
		   'tbl_route_delivery_header.total_gross',
		   'tbl_route_delivery_header.total_vat', 
		   'tbl_route_delivery_header.net_total_amount',
		   'tbl_route_delivery_header.total_discount',
		   'tbl_route_delivery_header.status', 
		   'tbl_route_delivery_header.footer_total',
		   )
		 ->get(); 
		//   dd($get_data); 
	   if($get_data!='')
		 {		             
		  foreach($get_data as $key => $details)	
		  {
			  $return_data1[$key]['id']                           = $get_data[$key]->id;
			  $return_data1[$key]['order_number']                 = $get_data[$key]->order_number;
			  $return_data1[$key]['salesman_id']                  = $get_data[$key]->salesman_id;
			  $return_data1[$key]['customer_id']                  = $get_data[$key]->customer_id;
			  $return_data1[$key]['order_date']                   = $get_data[$key]->order_date;
			  $return_data1[$key]['warehouse_id']                 = $get_data[$key]->warehouse_id;
			  $return_data1[$key]['subregion_id']                 = $get_data[$key]->subregion_id;
			  $return_data1[$key]['region_id']                    = $get_data[$key]->region_id;
			  $return_data1[$key]['trading_center_id']            = $get_data[$key]->trading_center_id;
			  $return_data1[$key]['currency_id']                  = $get_data[$key]->currency_id;
			  $return_data1[$key]['total_gross']                  = $get_data[$key]->total_gross;
			  $return_data1[$key]['total_vat']                    = $get_data[$key]->total_vat;
			  $return_data1[$key]['total_discount']               = $get_data[$key]->total_discount;
			  $return_data1[$key]['net_total_amount']             = $get_data[$key]->net_total_amount;
			  $return_data1[$key]['footer_total']                 = $get_data[$key]->footer_total;
			  $return_data1[$key]['status']                       = ucfirst($get_data[$key]->status);
			  
			  $get_material_data=DB::table('tbl_route_delivery_details')
			  ->leftJoin('tbl_material_master','tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
			  ->leftJoin('tbl_unit_of_measurement','tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			  ->select('tbl_route_delivery_details.id',
			  'tbl_route_delivery_details.header_id',
			  'tbl_route_delivery_details.material_id',
			  'tbl_route_delivery_details.uom_id',
			  'tbl_route_delivery_details.quantity',
			  'tbl_route_delivery_details.total',
			  'tbl_route_delivery_details.gross_total',
			  'tbl_route_delivery_details.vat',
			  'tbl_route_delivery_details.net_amount',
			  'tbl_route_delivery_details.unite_price',
			  'tbl_material_master.material_code',
			  'tbl_material_master.material_name',
			  'tbl_unit_of_measurement.unit_notation' 
			  )
			  ->where('tbl_route_delivery_details.header_id','=',$get_data[$key]->id)
			  ->get(); 
		  
		  
	  if($get_material_data!='')	
		{
			foreach($get_material_data as $key1 => $load_details1)	
			{
				$fields[$key1] = 
				array( //this array must be created dynamic 
					'material_id'      => $get_material_data[$key1]->material_id,
					'material_name'    => $get_material_data[$key1]->material_name,
					'material_code'    => $get_material_data[$key1]->material_code,
					'uom_id'           => $get_material_data[$key1]->uom_id,
					'uom_name'         => $get_material_data[$key1]->unit_notation,
					'quantity'         => $get_material_data[$key1]->quantity,
					'total'            => $get_material_data[$key1]->total,
					'gross_total'            => $get_material_data[$key1]->gross_total,
					'unite_price'            => $get_material_data[$key1]->unite_price,
					'net_amount'            => $get_material_data[$key1]->net_amount,
					'vat'            => $get_material_data[$key1]->vat,
					);
			   } 
		  $return_data1[$key]['Details'] = $fields;
		  $fields=array();
	  }
	  $get_material_data=DB::table('tbl_delivery_history_details')
->leftJoin('tbl_material_master','tbl_delivery_history_details.material_id', '=', 'tbl_material_master.id')
->leftJoin('tbl_unit_of_measurement','tbl_delivery_history_details.uom_id', '=', 'tbl_unit_of_measurement.id')
->select('tbl_delivery_history_details.id',
'tbl_delivery_history_details.header_id',
'tbl_delivery_history_details.material_id',
'tbl_delivery_history_details.uom_id',
'tbl_delivery_history_details.quantity',
'tbl_delivery_history_details.total',
'tbl_delivery_history_details.gross_total',
'tbl_delivery_history_details.vat',
'tbl_delivery_history_details.net_amount',
'tbl_delivery_history_details.unite_price',
'tbl_material_master.material_code',
'tbl_material_master.material_name',
'tbl_unit_of_measurement.unit_notation'  
)
->where('tbl_delivery_history_details.header_id','=',$get_data[$key]->id)
->get(); 
if($get_material_data!='')	
{
foreach($get_material_data as $key1 => $load_details1)	
{
  $fields[$key1] =  
  array( //this array must be created dynamic 
	  'material_id'      => $get_material_data[$key1]->material_id,
	  'material_name'    => $get_material_data[$key1]->material_name,
	  'material_code'    => $get_material_data[$key1]->material_code,
	  'uom_id'           => $get_material_data[$key1]->uom_id,
	  'uom_name'         => $get_material_data[$key1]->unit_notation,
	  'quantity'         => $get_material_data[$key1]->quantity,
	  'total'            => $get_material_data[$key1]->total,
	  'gross_total'            => $get_material_data[$key1]->gross_total,
	  'unite_price'            => $get_material_data[$key1]->unite_price,
	  'net_amount'            => $get_material_data[$key1]->net_amount,
	  'vat'            => $get_material_data[$key1]->vat,
	  );
 } 
$return_data1[$key]['History'] = $fields;
$fields=array();
}
	  }
	  // 

// 

	 }	
		     if(count($get_data)>0)
			 {  
			  return array('Result'=>$return_data1 , 'API_Status' => 1, 'Message' => " Delivery Details");
			 }
			 else
			 {
			  return array('Result'=>[], 'API_Status' => 0, 'Message' => "No Data Found");
			 } 

	 }

// 
 
	  public function check_availbl_stock_route_delivery($warehouse,$id,$val)
		{
		   
			$get_data = DB::table('tbl_warehouse_stock')
				
				->select(DB::raw('sum(tbl_warehouse_stock.qty) as stock_total'))
				->where('warehouse_id','=',$warehouse)
				->where('material_id','=',$val)
				->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id')
				->get()->all();
			$total=count($get_data);
			if($total>0)
				echo $get_data[0]->stock_total;
			else
				echo $total;
			
		}

	 public function get_material_price9_route_delivery($id,$val,$uom,$reason)
	  {
		 	 
				$alt_unit_price =  DB::table('tbl_warehouse_stock')->select('qty as stock')
					->where('warehouse_id', $id)
					->where('material_id', $val)
					->get();  
   
				$s=0;
				$count=count($alt_unit_price);
						if($count > 0)
						echo $alt_unit_price[0]->stock;
						else
						echo $s;
	  }
}
 