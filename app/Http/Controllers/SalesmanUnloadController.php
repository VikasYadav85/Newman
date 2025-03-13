<?php

namespace App\Http\Controllers;
use App\Models\SalesmanUnloadModel;
use App\Models\ManageCodeModel;
use Illuminate\Http\Request;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use App\Models\WarehouseModel;
use App\Models\LoginDetailsModels;
use App\Models\TripCodeModel;
use Session;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Response;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesmanUnloadExport;
use PDF;



class SalesmanUnloadController extends Controller
 {
   public function list(Request $request)
	{ 
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
			 $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->get();
			$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}
		  
		 
			return view('Route_Transaction.salesman_unload_list',compact('route','salesman','warehouse','role'));
	}
	
	 public function add(Request $request)
	{
		ini_set('memory_limit',-1);

       $result = DB::table('tbl_stock_reconciation_header')
		 ->select('tbl_stock_reconciation_header.stock_recanciation_code','tbl_stock_reconciation_header.id')->get()->sortByDesc('id')->first();
	  
	    if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->stock_recanciation;
			 
		  }
		else
		  {
			$getcode = $result->stock_recanciation_code; 
		    $last_code = ++$getcode;
		  }		
		 
	      $trip_no = DB::table('tbl_trip_code') 
		          ->leftJoin('tbl_route','tbl_trip_code.route_id','=','tbl_route.id')
				  ->select('tbl_trip_code.*')
				  ->where('tbl_trip_code.is_reconciation','=',0)
			      ->get();
				  
          $get_details = DB::table('tbl_route_salesmanload_header')
	              ->leftJoin('tbl_route_salesmanload_details','tbl_route_salesmanload_header.id','=','tbl_route_salesmanload_details.header_id')
				  ->leftJoin('tbl_material_master','tbl_route_salesmanload_details.material_id','=','tbl_material_master.id')
				  ->leftJoin('tbl_unit_of_measurement','tbl_route_salesmanload_details.uom_id','=','tbl_unit_of_measurement.id')
	              ->select('tbl_route_salesmanload_details.quantity','tbl_material_master.id as mat_id','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.id as uom_id1')
				  ->where('tbl_route_salesmanload_header.trip_id',$request->trip_no)
				  ->get()->all();

          $get_data=DB::table('tbl_trip_code')
	             ->leftJoin('tbl_salesman','tbl_trip_code.salesman_id','=','tbl_salesman.id')
				 ->leftJoin('tbl_route','tbl_trip_code.route_id','=','tbl_route.id')
	             ->select('tbl_trip_code.*','tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_route.route_code','tbl_route.route_name')
				 ->where('tbl_trip_code.id',$request->trip_no)
				 ->get()->first();	
				  
        $material = MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=',3);
		 
		 return view('Route_Transaction.salesman_unload',compact('trip_no','material','get_data','get_details','request','last_code'));
    }

	public function stock_unload(Request $request)
	{
		ini_set('memory_limit',-1);

	      $route_warehouse = DB::table('tbl_route_warehouse_stock') 
		     ->leftJoin('tbl_route','tbl_route_warehouse_stock.route_id','=','tbl_route.id')
		     ->leftJoin('tbl_warehouse','tbl_route_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
				  ->select('tbl_route_warehouse_stock.*','tbl_route.route_code','tbl_route.route_name')
				  ->groupBy('route_id')
				   ->get(); 
        
		 return view('Route_Transaction.stock_unload',compact('route_warehouse'));
    }
	
	
	 

	public function get_warehouse_stock_id($id)
		{
			$get_data=DB::table('tbl_route_warehouse_stock')
			->leftJoin('tbl_warehouse','tbl_route_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
		   ->select('tbl_route_warehouse_stock.warehouse_id','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')
		   ->where('tbl_route_warehouse_stock.route_id',$id)
		   ->groupBy('tbl_route_warehouse_stock.route_id')
		   ->get();   
			return response()->json($get_data);
		}

	
 
	public function get_salesmans_id($id)
			{
			$salesmen = DB::table('tbl_salesman')
			->select('id', 'salesman_code', 'salesman_name')
			/* ->where('status','active') */
			->where('salesman_type_id','2')
			->whereRaw("FIND_IN_SET(?, delivery_route)", [$id])
			->get(); 
			return response()->json($salesmen); 
			}
  public function get_stock_unload($route,$warehouse,$salesman){
	//dd($route,$warehouse,$salesman);
	$get_data=DB::table('tbl_route_warehouse_stock')
	->leftJoin('tbl_warehouse','tbl_route_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
	->leftJoin('tbl_route','tbl_route_warehouse_stock.route_id','=','tbl_route.id') 
   ->select('tbl_route_warehouse_stock.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_route.route_code','tbl_route.route_name')
   ->where('tbl_route_warehouse_stock.route_id',$route) 
   ->where('tbl_route_warehouse_stock.warehouse_id',$warehouse) 
   ->get()->first(); 
   $salesmen = DB::table('tbl_salesman')
   ->select('id', 'salesman_code', 'salesman_name')
   ->where('id', $salesman)
   ->get()->first();
   $get_details_route_warehouse=DB::table('tbl_route_warehouse_stock')
   ->leftJoin('tbl_warehouse','tbl_route_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
	->leftJoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id')
	->leftJoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
   ->select('tbl_route_warehouse_stock.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')
   ->where('tbl_route_warehouse_stock.route_id',$route) 
   ->where('tbl_route_warehouse_stock.warehouse_id',$warehouse) 
   ->get(); 
   return view('Route_Transaction.stock_unload',compact('get_data','get_details_route_warehouse','salesmen'));
   
  }
	
	 public function get_salesmans($id1)
	{
		
	  /* $get_data=SalesmanModel::all()->where('status', '=', 'active')->where('id', '=', $id1); */		
	  $get_data=DB::table('tbl_trip_code')
	             ->leftJoin('tbl_salesman','tbl_trip_code.salesman_id','=','tbl_salesman.id')
				 ->leftJoin('tbl_route','tbl_trip_code.route_id','=','tbl_route.id')
	             ->select('tbl_trip_code.*','tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_route.route_code','tbl_route.route_name')
				 ->where('tbl_trip_code.id',$id1)
				  ->get()->first();
			   
	   echo $get_data->salesman_id.','.$get_data->salesman_code.','.$get_data->salesman_name.','.$get_data->route_id.','.$get_data->route_code.','.$get_data->route_name.','.$get_data->start_time;    
    }
	
	 public function get_route($id1)
	 {
	
		 
		$get_data=DB::table('tbl_trip_code')
		
		          ->leftJoin('tbl_route','tbl_trip_code.route_id','=','tbl_route.id')
	             ->select('tbl_trip_code.id','tbl_route.route_code','tbl_route.route_name')
				 //->where('tbl_trip_code.route_id',$id1)
				  ->get()->first();
		        
		   echo $get_data->route_code .' - '. $get_data->route_name ; 
	 }

	 public function save_route_unload(Request $request)	 
	 {
		 
			//dd($request);	   
	 
		 ini_set('memory_limit', '-1');
		 DB::beginTransaction();
	 try{ 
		 $created_by_salesman="1"; 
		//THIS IS FOR MAINTAIN TRIP FOR LOGOUT
	 /*    $log = TripCodeModel::where('id', $request->trip_id) 
				   ->first(); */
 
		 DB::table('tbl_trip_code')->where('salesman_id', $request->salesmans_id)->where('end_time','=',null)->update(['end_time'=>date('Y-m-d H:i:s')]);
		$trip_id = DB::table('tbl_trip_code')->where('salesman_id', $request->salesmans_id)->get()->sortByDesc('id')->first();
		 
		  $lDate = date('Y-m-d H:i:s');
		  $current = Carbon::now();
		/*   if($log) {
			$log->end_time = date('Y-m-d H:i:s');
			$log->save();
		 } */	
		 
		 $result = DB::table('tbl_route_unload_header')->where('salesman_id', $request->salesmans_id)->select('tbl_route_unload_header.id','tbl_route_unload_header.unload_code')->where('tbl_route_unload_header.created_by_salesman','0')->get()->sortByDesc('id')->first();
		if($result=='')
		{
		  $getcode = ManageCodeModel::where('id', 1)->first();
		  $last_code = $getcode->unload_code;
		   
		}
	  else
		{
		  $getcode = $result->unload_code; 
		  $last_code = ++$getcode;
		}	
	 //  dd($last_code);
		$route_warehouse=DB::table('tbl_warehouse')
		->where('warehouse_type','=',2)
		->where('status', '=', 'active')
		->where('route','=', $request->route_id)
		->get()->all();

		$login_user = DB::table('tbl_salesman')
		->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
			 ->select('tbl_salesman.id','tbl_salesman.company_id','tbl_company.menu_id','tbl_user.id as user_idss','tbl_company.moving_average_price')
		->where('tbl_salesman.id', '=',$request->salesmans_id)
		->get()->first(); 
		
	   if(!$route_warehouse)
	   {
		   return array( 'API_Status' => 0, 'Message' => "Route Warehouse is not Found"); 
	   }
	 
	   $total_value=0;
			$newDate = date("H:i:s"); 
			$save_data=array(
			  'salesman_id'                      =>  $request->salesmans_id,
			  'warehouse_id'                      =>  $request->warehouse_id,
			  'route_id'                         =>  $request->route_id,
			   'trip_id'                         =>  $trip_id->id,
			  'unload_time'                      =>  $newDate,
			  'created_by_salesman'           => '0',
			  'unload_code'                      =>  $last_code,
			  'created_at'                       =>  $lDate,
			  
			   );
			   // dd($save_data);
			  $header=DB::table('tbl_route_unload_header')->insertGetId($save_data);  
			
			   //route warehouse stock momvent condition start
		  $route_warehouse_stock = DB::table('tbl_route_warehouse_stock')
			  ->where('warehouse_id',  $request->warehouse_id)
			  ->where('route_id', $request->route_id)
			   ->get()->all();
				foreach($route_warehouse_stock as $route_war){
					 $material_master = DB::table('tbl_route_warehouse_stock')
					 ->where('warehouse_id',  $route_war->warehouse_id)
					 ->where('route_warehouse_id', $route_war->route_warehouse_id)
					 ->where('item_id','=',$route_war->item_id)
					 ->get()->all();
					 
					 $count = count($material_master);
					 if($count>0)
						 {
						 // reducing from 1st warehouse
						 $query = DB::table('tbl_warehouse_stock')
						 ->where('warehouse_id', $route_war->warehouse_id)
						 ->where('material_id','=',$route_war->item_id);
						 $query->increment('qty',$route_war->qty);
						 }	
						 
						 $data22=array( 
							 'header_id'                        =>   $header,
							 'material_id'                      =>   $route_war->item_id,
							 'uom_id'                           =>   $route_war->uom_id,							 
							 'base_qty'                         =>   $route_war->qty,
							 'warehouse_id'                     =>   $route_war->warehouse_id,
							 'route_warehouse_id'               =>   $route_war->route_warehouse_id,
							 'route_id'						   =>   $route_war->route_id,
							 'created_at'                       =>   $lDate,   
							 );
							// dd($data22);  
							 DB::table('tbl_route_unload_route_warehouse_details')->insertGetId($data22); 
							 $uom_ids = DB::table('tbl_material_master')
							 ->where('id','=',$route_war->item_id)
							  ->get()->first();
							 
							 $moving_price = DB::table('tbl_warehouse_stock')
							 ->where('warehouse_id', $route_war->warehouse_id)
							 ->where('material_id','=',$route_war->item_id)->get()->first();
							 $prices = DB::table('tbl_material_uom')
							 ->where('material_id','=',$route_war->item_id)
							 ->where('uom_id','=',$uom_ids->uom_id)
							 ->get()->first();
							// dd($prices);
							 $current_inventory=($moving_price->inventory_value)+round( $route_war->qty*$prices->unit_price,2);
						  $current_moving_price= $moving_price->moving_average_price;
 
						  if($login_user->moving_average_price=='1'){

							 DB::table('tbl_warehouse_stock')
							 ->where('warehouse_id', $request->warehouse_id)
							 ->where('material_id','=',$route_war->item_id)
							 ->update(
								 [
									 'moving_average_price' =>  $moving_price->moving_average_price,
									 'inventory_value' =>   $current_inventory,
								 ]);
 
								 $moving_average_prices=array(

									 'source'                   =>  'SalesmanUnload',
									 'is_opening_stock'         =>  '0',
									 'warehouse_id'             =>  $request->warehouse_id,
									 'item_id'                  =>  $route_war->item_id,
									 'unite'                    =>  $uom_ids->uom_id,
									 'qty'                      =>   $route_war->qty,
									 'current_stock'            =>  $moving_price->qty,
									 'operation'                =>  'decrement',
									 'header_id'                =>  $header,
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

						  if($login_user->moving_average_price=='1'){ 
							if($current_moving_price){
							   $current_moving_price=$current_moving_price;
						   }else{
							   $current_moving_price=$prices->unit_price;
						   }
						   }else{
							   $current_moving_price=$prices->unit_price;
						   }
		   
						  $total_value=$total_value + ($current_moving_price * abs($route_war->qty));
			 }
  //route warehouse stock momvent condition end
  
   
$materialIds = $request->input('material');   
$uomIds = $request->input('uom_id');         
$unloadQtys = $request->input('unloadqty');   

	foreach ($materialIds as $index => $key) {
		$uomId = $uomIds[$index];
		$unloadQty = $unloadQtys[$index];
			//dd($unloadQty); 
			 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($key);	
			 if($material){
						  $alt_uom = explode(",",$material->alt_uom);
						  $key1 = array_search($uomId, $alt_uom);
						  $alt_alt_packing_size = explode(",",$material->alt_packing_size);
						  $total= $alt_alt_packing_size[$key1]*$unloadQty;
						  $total1= $alt_alt_packing_size[$key1]*$unloadQty;
						  // tbl_new_price
						  $uom_ids = DB::table('tbl_material_master')
						  ->where('id','=',$key)
						   ->get()->first();
						  $get_material_price =DB::table('tbl_new_price')	
						  
						  ->leftJoin('tbl_pricing_plan','tbl_new_price.header_id','=','tbl_pricing_plan.id')  
							 ->select('tbl_new_price.new_price','tbl_pricing_plan.id as headersidss')
							 ->where('tbl_pricing_plan.status','active')
							 ->where('tbl_new_price.uom_id', '=', $uom_ids->uom_id)
							->where('tbl_new_price.material_id', '=', $key)
							->get()->first();	   
						  // dd($get_material_price->new_price);
						   $total_price =$get_material_price->new_price * $unloadQty;
						  $data2=array( 
						  'header_id'                        =>   $header,
						  'material_id'                      =>   $key,
						  'uom_id'                           =>   $uomId,
						  'quantity'                         =>   $unloadQty,
						  'available_qty'                    =>   $unloadQty,
					      'unite_price'                      =>   $get_material_price->new_price,
						  'total'                            =>   $total_price,
						  'base_qty'                         =>   $unloadQty,
						  'available_base_qty'               =>   $unloadQty,
						  'created_at'                      =>    $lDate,
 						  );
						  // dd($data2);
						  DB::table('tbl_route_unload_details')->insertGetId($data2);  
 
				 } 		
		   }

		   $current_now=Carbon::now();
		   $financial_year = financial_year();
		   
		   $financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
	   
		   if($financial_dates){
		//finance data store in explode  Company_wise_menu() 
			 $finace = explode(',', $login_user->menu_id);  
	 
			 //finance junral entry data store 
			 if(in_array("22", $finace)){ 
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
   
				
				 //finance tbl j entery insert  
					 $data6=array(
					 'journal_code'      	=>	$last_codess,
					 'journal_date'      	=>  $j_e_date,
					 'remark'				=>	"Route Unload",
					 'currency'          	=> 	'',
					 'company_id'        	=>  $login_user->company_id, 
					 'total_dr'           =>  $total_value, 
					 'total_cr'          	=>  $total_value,
					 'created_at'        	=> 	$current,
					 'entered_by'        	=> 	'',
					 'approved_by'        =>  '', 
					 'approved_date'		=>  $j_e_date,
					 'status'		        =>	'approved',
					 'transaction_code'   => 	'',
					 'transaction_id'		=>	$header,
					 'transaction_source' =>	'Route Unload', 
					 
					 ); 
					//  dd($data6); 
					 $header_je =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
				 
					 //updated in credit tbl 
  					//    DB::table('tbl_route_unload_header')
					//  ->where('id',$get_data->id)  
					//  ->update(['jv_id'          => $header, 
					//  'journal_entry_code'       => $last_codess,
					//  'journal_entry_date'       => $j_e_date]);   
						 
				   $data7=array( 
					   'header_id'   	 	=>  $header_je, 
					   'gl_id'		 	 	=> 	 '211',
					   'credit' 		 	=>  '0' ,
					   'debit' 		 	=>  $total_value, 
					   'created_at'      	=>  $current, 
					   'cost_center_id'  	=> 	null,
					   'is_approve' 		=> '1',
					   
					   'post_reference' 	=>	'Stock Unload'.'/'.$j_e_date.'/'.$last_code, 
				   );
   
				   DB::table('tbl_journal_entry_details')->insert($data7);
   
				   $data8=array( 
					   'header_id'   	 	=>  $header_je, 
					   'gl_id'		 	 	=> 	 '87',
					   'credit' 		 	=> $total_value,
					   'debit' 		 	=>   '0', 
					   'created_at'      	=>  $current, 
					   'cost_center_id'  	=> 	null,
					   'is_approve' 		=> '1',
					 
					   'post_reference' 	=>	'Stock Unload'.'/'.$j_e_date.'/'.$last_code, 
				   );
   
				   DB::table('tbl_journal_entry_details')->insert($data8);
				   DB::table('tbl_route_warehouse_stock')
				   ->where('route_id','=', $request->route_id)
				   ->delete();
		    
		   if(("$total_value")==("$total_value")){
					
				   DB::commit();
			   
			   return array('API_Status' => 1, 'Message' => "unload successfully0");
		   
			 }else{
			   DB::rollback();
				  
			   return array('API_Status' => 0, 'Message' => "salesman Unload not save because Debit and Credit value is not same!");		
			   }     
   
			   DB::commit();
			  
			   return array('API_Status' => 0, 'Message' => "unload successfully1");
			  
			 }
			 else{
			 DB::commit();
				
				 return array('API_Status' => 0, 'Message' => "unload successfully2");
			 }
		   }
		   else
		   {
			   DB::rollback();
			   return array('API_Status' => 0, 'Message' => "The current date is NOT within the financial year");
			  
   
		   }
		   
		   
			
			//  if($header)
			//   { 
			// 	 DB::commit();
			// 	 return redirect(route('salesman_unload_list'))->with('successMessage','Unload Stock Successfully');
			//   } 
			//   else
			//   { 
			// 	 DB::rollback();
				 
			// 	return array( 'API_Status' => 0, 'Message' => "Data Not Inserted"); 
			// 	return redirect(route('salesman_unload_list'))->with('successMessage','Data Not Inserted');
			//   } 
		
 
		  }catch (\Exception $exception) {
		  DB::rollback();
		  dd($exception);
		  return redirect(route('salesman_unload_list'))->with('successMessage','something went wrong, please try again');
  
		  }catch (\Throwable $exception) {
		  DB::rollback(); 
		  dd($exception);
		  return redirect(route('salesman_unload_list'))->with('successMessage','something went wrong, please try again');

		  
	  }   
	 } 
	 
	 
	 
   public function view($id)
	{   
		$unload_code1 = DB::table('tbl_route_unload_header')
		->select('tbl_route_unload_header.*')->get()->sortByDesc('id')->first();
	 
		if($unload_code1=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->unload_code;
		  }
		else
		  {    
			 $getcode = $unload_code1->unload_code; 
			 $last_code = ++$getcode;
		  }
			 //dd($unload_code1);

			 $result = DB::table('tbl_route_unload_header')->select
			       (
					 
					'tbl_salesman.salesman_code',
					'tbl_salesman.salesman_name',
					 
					'tbl_route.route_code',
					'tbl_route.route_name',
					'tbl_route_unload_header.unload_time',
					 
					'tbl_route_unload_header.unload_code',					
				   )
					 
					 
					->leftJoin('tbl_salesman', 'tbl_salesman.id', '=', 'tbl_route_unload_header.salesman_id')		
					->leftJoin('tbl_route', 'tbl_route.id', '=', 'tbl_route_unload_header.route_id')
				 
					
					 ->where('tbl_route_unload_header.id', '=', $id)
						
					->get()->first();
					
					if (!is_object($result)) {
						return redirect(route('salesman_unload_list'))->with('successMessage', "No Record Found");
						  } 
						  
					$result_details =DB::table('tbl_route_unload_details')
						->leftJoin('tbl_material_master', 'tbl_material_master.id', '=', 'tbl_route_unload_details.material_id')
					 
					 
					->leftJoin('tbl_unit_of_measurement', 'tbl_unit_of_measurement.id', '=', 'tbl_route_unload_details.uom_id')
		           ->select('tbl_route_unload_details.*','tbl_route_unload_details.quantity',
					'tbl_material_master.material_code',
					'tbl_material_master.material_name',
					 
					 
					'tbl_unit_of_measurement.uom_code',
					'tbl_unit_of_measurement.unit_notation')
		->where('tbl_route_unload_details.header_id', '=',$id)->get()->all();
					 
					  
			 //dd($result_details); 
					 
				 return view('Route_Transaction.salesman_unload_view',compact('result','result_details','last_code')); 
	 }
	 
	public function get_route_filter($id,$url_route)
     {
		 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_name', '=', $id);
		 
		    ?>
			<option  value="">     </option>
			<?php
		    foreach($route as $routename)   
			  { 
				?>
				<option <?php if($routename->id==$url_route) { echo "selected";} ?> value="<?php echo $routename->id ?>"  ><?php echo $routename->route_code.' - '.$routename->route_name ?></option>	
				<?php		
			  }
				 
	  }

	  public function export($id){

		return Excel::download(new SalesmanUnloadExport($id),'salesman_unload.xlsx');
	  }
	  
	  public function exportpdf($id){
		   
		  $get_data= DB::table('tbl_route_unload_header')
		  ->leftJoin('tbl_route','tbl_route_unload_header.route_id','=','tbl_route.id')
		  ->leftJoin('tbl_salesman','tbl_route_unload_header.salesman_id','=','tbl_salesman.id')
		  ->leftJoin('tbl_warehouse','tbl_route_unload_header.warehouse_id','=','tbl_warehouse.id')
		  ->select('tbl_route_unload_header.*','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_salesman.contact_number','tbl_route.route_code','tbl_route.route_name')
		  ->where('tbl_route_unload_header.id', '=', $id)
		  ->get();
		  
		   $get_data_details =DB::table('tbl_route_unload_details') 
		   ->leftJoin('tbl_material_master','tbl_route_unload_details.material_id','=','tbl_material_master.id')
		   ->leftJoin('tbl_unit_of_measurement','tbl_route_unload_details.uom_id','=','tbl_unit_of_measurement.id')
		   ->select('tbl_route_unload_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')
		   ->where('tbl_route_unload_details.header_id', '=', $id)
		   ->get();  
					 
					 $pdf=PDF::loadView('export.pdf.stock_unload_pdf',compact('get_data','get_data_details'));
		   
		             return  $pdf->download('stock_unload.pdf');
	  } 
	  
	   public function save(Request $request)
		{
			ini_set('memory_limit', '-1');
			$current = Carbon::now();
			$user_id=Session::get('user_id');
		      $data3=array
				       ( 
					     'stock_recanciation_code'      =>  $request->reconciation_code,
						 'trip_id'                      =>  $request->trip_id1,
						 'salesman_id'                  =>  $request->salesman_name1,
						 'route_id'                     =>  $request->route_name1,
					     'trip_start_date'              =>  $request->load_date1,
						 'remark'                       =>  $request->remark,
						 'created_at'                   =>  $current,
						 'created_user'                 =>  $user_id,
			            );
						
						
						
		  $header_id =DB::table('tbl_trip_code')->where('id', $request->trip_id1)
	                    ->update([
				                  'is_reconciation' => 1
		                         ]); 
			
		  $header_id =DB::table('tbl_stock_reconciation_header')->insertGetId($data3); 

				
				    foreach($request['material'] as $key => $n)
					  {
					     
							 $data2=array
							    (
									 'material_id'           => $request->material[$key ],
									 'header_id'             => $header_id,
									 'loaded_unit_id'        => $request->loadedunit[$key ],
									 'loaded_qty'            => $request->loadedqty[$key ],
									 'sold_qty'              => $request->sold_qty[$key ],
									 'sold_value'            => $request->sold_value[$key ],
									 'bad_return_unit_id'    => $request->bad_return_unit[$key ],
									 'bad_return_qty'        => $request->bad_return_qty[$key ],
									 'exchange_unit_id'      => $request->exchange_unit[$key ],
									 'exchange_qty'          => $request->exchange_qty[$key ],
									 'variance_unit_id'      => $request->variance_unit[$key ],
									 'variance_qty'          => $request->variance_qty[$key ],
									 'unload_unit_id'        => $request->unload_unit[$key ],
									 'unload_qty'            => $request->unload_qty[$key ],
									 'created_at'            => $current,
							    );
								
						      DB::table('tbl_stock_reconciation_detail')->insert($data2);
						     
					   }
				
			 return redirect(route('salesman_unload_list'))->with('successMessage','Stock Reconciation Updated Successfully');	  	
		}
	 
	public function salesman_unload_list_ajax(Request $request)
       {
		  ini_set('memory_limit',-1);
		
		 $role = login_role_info();
		 $current_date=date("Y-m-d");
		if ($request->ajax()) {
		
           $get_data = DB::table('tbl_route_unload_header')
		     ->leftJoin('tbl_route', 'tbl_route_unload_header.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_warehouse', 'tbl_route_unload_header.warehouse_id', '=', 'tbl_warehouse.id') 
			 ->leftJoin('tbl_salesman', 'tbl_route_unload_header.salesman_id', '=', 'tbl_salesman.id')
			 ->leftJoin('tbl_trip_code as trip', 'tbl_route_unload_header.trip_id', '=', 'trip.id')
			 ->select('tbl_route_unload_header.*','tbl_route_unload_header.id','tbl_route.route_name','tbl_route.route_code','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name','trip.trip_code') 
			   ->orderBy('id', 'DESC');
				
				if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_unload_header.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdate') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_unload_header.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
		    	}
               if($request->get('warehouse') != ''){
                   $get_data->where('tbl_route_unload_header.warehouse_id' ,$request->get('warehouse'));
               }
               if($request->get('route') != ''){

                 $get_data->where('tbl_route_unload_header.route_id' ,$request->get('route'));

		    	} 
				   
				if($role->is_route_access==1)
				{
					
					$get_data->whereIn('tbl_route_unload_header.warehouse_id' ,explode(",",$role->warehouse_id));
				}

			   $get_filtered_datas=$get_data->get()->all();
			 
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
					$stock_requests[$key]['unload_code']=ucfirst($get_filters->unload_code); 
                 $stock_requests[$key]['route_name']=ucfirst($get_filters->route_name);
                 $stock_requests[$key]['trip_code']=ucfirst($get_filters->trip_code);
                 $stock_requests[$key]['salesman_name']=ucfirst($get_filters->salesman_name);
                 $stock_requests[$key]['warehouse_name']=ucfirst($get_filters->warehouse_name);
                 $stock_requests[$key]['unload_time']    =date("d M Y h:i A",strtotime($get_filters->created_at));
                  $stock_requests[$key]['id']    =$get_filters->id;
                 }
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				  <i class="fas fa-ellipsis-v"></i></button>
				  <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
				  <a class="dropdown-item" href="salesman_unload_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>
				  <a class="dropdown-item" href="salesman_unloadexcelexport/'.$stock_requests['id'].'"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
				  <a class="dropdown-item" href="salesman_unloadpdfexport/'.$stock_requests['id'].'">
				  <i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				  
  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
 }
