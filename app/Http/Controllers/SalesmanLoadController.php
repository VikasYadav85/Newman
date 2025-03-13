<?php

namespace App\Http\Controllers;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\SalesmanLoadModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;
use App\Models\WarehouseModel;
use App\Exports\SalesManLoadListExport; 
use PDF; 
use Yajra\Datatables\Datatables;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SalesmanLoadController extends Controller
 {
	 
   public function list(Request $request)
    {
        $role=login_role_info();
       
		if($role->is_route_access==1)
		 {
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::where('warehouse_type','=','1')->OrderByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		 }
		else
		 {
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse=WarehouseModel::where('warehouse_type','=','1')->OrderByDesc('id')->where('status', '=', 'active')->get();
		 }
	/* 	dd($route,$warehouse); */
		return view('Route_Transaction.salesman_load_list',compact('route','warehouse'));
    }
	
	public function view($id)
	{ 
		$role=login_role_info();
		$get_data =DB::table('tbl_route_salesmanload_header')
			->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_salesman', 'tbl_route_salesmanload_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_currency_type', 'tbl_route_salesmanload_header.currency', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_warehouse', 'tbl_route_salesmanload_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_trip_code', 'tbl_route_salesmanload_header.trip_id', '=', 'tbl_trip_code.id')
			->leftJoin('tbl_user', 'tbl_route_salesmanload_header.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_user as u', 'tbl_route_salesmanload_header.cancel_by', '=', 'u.id') 
			->leftJoin('tbl_user as us', 'tbl_route_salesmanload_header.approved_by', '=', 'us.id') 
			->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_user.first_name','u.first_name as uname','us.first_name as usname','tbl_trip_code.trip_code')->where('tbl_route_salesmanload_header.id', '=', $id)->first();
			
		$get_data_details =DB::table('tbl_route_salesmanload_details')
            ->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->select('tbl_route_salesmanload_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_salesmanload_details.header_id', '=', $id)->get()->all();	  
		 
		 if (!is_object($get_data))
		  {
			   return redirect(route('salesman_load_list'))->with('successMessage', "No Record Found");
		  } 
			  
		return view('Route_Transaction.salesman_load_view',compact('get_data','get_data_details','role'));
	 
    }
   public function add()
	{	
	   $role=login_role_info();
	   $user_id=Session::get('user_id');
 
	   $result = DB::table('tbl_route_salesmanload_header')
	   ->select('tbl_route_salesmanload_header.load_number','tbl_route_salesmanload_header.id')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
			 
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
		// dd($result);
		if($role->is_route_access==1)
		{
		    $route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",",$role->route_id))->get();
		}
		else{
			$route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->get();
		}
		 $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3);
		 //dd($route);
		 $login_user = DB::table('tbl_user')
		 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();
		 
		
		 return view('Route_Transaction.salesman_load',compact('route','material','last_code','login_user'));
    }
	
	public function get_available_stock_material_salesman($material_id){
               
	  $get_data =DB::table('tbl_warehouse_stock')
	        ->select('tbl_warehouse_stock.qty')
			->where('material_id','=',$material_id)
	        ->get()->all();
		  
	return count($get_data) > 0 ? $get_data[0]->qty : 0;
		 
  }

   public function salesman_load_modified(Request $request)
    
    {
		  //  dd($request);
		     $get_data =DB::table('tbl_route_salesmanload_header')
		 
		->select('tbl_route_salesmanload_header.warehouse_id')->get()->first();
		// dd($get_data);   
	    $current = Carbon::now();
	   DB::table('tbl_route_salesmanload_header') 
	    ->where('id', $request->load_id1)
		  ->update([
				  'status' => 'pending',
				   'total_load_value' => $request->invoice_amount_totali
			     ]);
			 	    // dd($request->load_id1); 
				 
	   $load_header=DB::table('tbl_route_salesmanload_details')->where('header_id', '=', $request->load_id1);
	   if($load_header!='')   
	     {
		   DB::table('tbl_route_salesmanload_details')->where('header_id', '=', $request->load_id1)->delete();
		 
		   if(count($request->material_name)>0)
			 {
		       foreach($request['material_name'] as $key => $n)
			     {
				   if($request->quantity[$key ]!='')
				     {
					   $material_details= DB::table('tbl_material_master')
								->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
								->where('tbl_material_master.id','=',$request->material_name[$key ])
								->get()->first(); 
								
					   $data2=array
					   (				 
					    'header_id'     => $request->load_id1,
					    'material_id'   => $request->material_name[$key ],
					    'uom_id'        => $request->uom[$key ],
					    'quantity'      => $request->quantity[$key ],
					    'price'         => $request->price[$key ],
					    'total'         => $request->total[$key ],
						'base_qty'      => $request->packing_size[$key ],
					    'created_at'    => $current,
					   );
					       // dd($data2); 
					  DB::table('tbl_route_salesmanload_details')->insert($data2);
					   
				    } 
			       }
	 
			}
		  
		  return redirect(route('salesman_load_list'))->with('successMessage','Stock Request Modified Successfully');	
		}  
    }  
	
	public function save(Request $request)
	 {
		   
		ini_set('memory_limit', '-1');

		$material_name = explode(",",$request->material_name);
		$uom           = explode(",",$request->uom);
		$quantity      = explode(",",$request->quantity);
		// $price         = explode(",",$request->price);
		$total         = explode(",",$request->total);
		$packing_size  = explode(",",$request->packing_size);
		$pricing_plan  = explode(",",$request->pricing_plan);
		$price1 = array_map('trim', explode(",", str_replace("\n", "", $request->price)));
		$price = array_filter($price1);
           
		$company_details=Company_details();   
		$current_moving_price=null;
		$total_value=0;
	
		$open_trip=DB::table('tbl_trip_code')->where('salesman_id', $request->salesman)->where('end_time','=',null)
		 ->whereDate('created_at','<',DB::raw('curdate()'))->first();
		if($open_trip){
			 return redirect(route('salesman_load_list'))->with('alertMessage',"Oops!!!, Please Unload Previous Load.");
		 }
 
	    $user_id=Session::get('user_id');
	    $get_route_transfer_details=DB::table('tbl_warehouse')
			->select('tbl_warehouse.route')
			->where('warehouse_type','=',2)
			->where('id','=',$request->route_warehouse)
			->get();
	 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->first();
		
		$current = Carbon::now();
		$data=$request->all(); 
		$time = date('H:i:s');
		$load_date = Carbon::parse($request->load_date)->format('Y-m-d H:i:s');
		 
		DB::beginTransaction();
		try{ 
			    $data3=array
					(				 
					'currency'            => $login_user->currency_id,
					'route_id'            => $request->route,
					'total_load_value'    => $request->invoice_amount_totali,
					'created_by_salesman' => $request->created_by_salesman,
					'salesman_id'         => $request->salesman,
					'load_date'           => $request->load_date.' '.$time,
					'load_number'         => $request->invoice_number,
					'pricing_plan_id'     => $request->pricing_plan_applied,
					'route_id'			  => $request->route_id1,
					'warehouse_id'		  => $request->warehaouse_id,
					'status'		      => 'approved',
					'created_at'          => $current,
					'created_user'        => $user_id,
					'company_id'          => $user_id,
					'approved_by'         => $user_id,
					);
		  
	         $header_id =DB::table('tbl_route_salesmanload_header')->insertGetId($data3);		        
		if(count($material_name)>0)
		 {
		   foreach($material_name as $key => $n)
		     {
				$material=DB::table('tbl_material_master')
                 ->select('uom_id')->where('id','=',$material_name[$key])->first(); 
				 
		     if($quantity[$key] !== '' && $quantity[$key] != 0)
			   {
				$material_details= DB::table('tbl_material_master')
					->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
					->where('tbl_material_master.id','=',$material_name[$key])
					->get()->first();
								
				 $data2=array
				 (				 
				  'header_id'     => $header_id,
				  'material_id'   => $material_name[$key],
				  'uom_id'        => $uom[$key],
				  'quantity'      => $quantity[$key],
				  'price'         => $price[$key],
				  'base_qty'      => $packing_size[$key],
				  'pricing_plan'  => $pricing_plan[$key],
				  'total'         => $total[$key],
				  'created_at'    => $current,
				 );
				 DB::table('tbl_route_salesmanload_details')->insert($data2);
				 
				 /* stock movement functionality start from here */
					      $stock = DB::table('tbl_warehouse_stock')
							  ->where('tbl_warehouse_stock.warehouse_id','=',$request->warehaouse_id)
							  ->where('tbl_warehouse_stock.material_id','=',$material_name[$key])
							  ->get()->all();
							  $count=count($stock);
							  if($count>0)
								{
									if($stock[0]->qty >= $packing_size[$key])
									{ 
								  // reducing stock from warehouse
										$query = DB::table('tbl_warehouse_stock')
										->where('warehouse_id',$request->warehaouse_id)
										->where('material_id','=',$material_name[$key]); 
										$query->decrement('qty',$packing_size[$key]);

									} else{
										DB::rollback();
										return redirect(route('salesman_load_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
									// break;  
									}	 	

/* 								   $moving_price = DB::table('tbl_warehouse_stock')
								   ->where('warehouse_id',$request->warehaouse_id)
								   ->where('material_id','=',$material_name[$key ])->get()->first();
								   
								   $current_inventory=($moving_price->inventory_value)-round($request->quantity[$key ]*$request->price[$key ],2);
								   $current_moving_price= $moving_price->moving_average_price;
		  
								   if($company_details->moving_average_price=='1'){
									  DB::table('tbl_warehouse_stock')
									  ->where('warehouse_id', $request->warehaouse_id)
									  ->where('material_id','=',$material_name[$key ])
									  ->update(
										  [
											  'moving_average_price' =>  $moving_price->moving_average_price,
											  'inventory_value' =>   $current_inventory,
										  ]);
		  
										  $moving_average_prices=array(
											  'source'                   =>  'StockRequest',
											  'is_opening_stock'         =>  '0',
											  'warehouse_id'             => $request->warehaouse_id,
											  'item_id'                  =>  $material_name[$key ],
											  'unite'                    =>  $request->uom[$key ],
											  'qty'                      =>  $request->quantity[$key ],
											  'current_stock'            =>  $moving_price->qty,
											  'operation'                =>  'decrement',
											  'header_id'                =>  $header_id,
											  'standard_price'           =>  $request->price[$key ],
											  'last_moving_price'        =>  $moving_price->moving_average_price,
											  'current_moving_price'     =>  $moving_price->moving_average_price,
											  'last_inventory_value'     =>  $moving_price->inventory_value,
											  'current_inventory_value'  =>  $current_inventory,
											  'date'                     =>  $current,
											  'created_at'               =>  $current,
											  );
			  
										  DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
								   } */
								}else{
									DB::rollback();
									return redirect(route('salesman_load_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
								// break;  
								}	   				
				            $data4=array(
				               'header_id'          => $header_id,
				               'warehouse_id'       => $request->warehaouse_id,
							   'route_warehouse_id' => $request->route_warehouse,
							   'item_id'            => $material_name[$key],
							   'uom'                => $material_details->uom_id,
							   'qty'                => $quantity[$key ],
							   'base_qty'           => $packing_size[$key ],
							   'route_id'           => $get_route_transfer_details[0]->route,
							   'created_at'         => $current,
							  ); 
    				        DB::table('tbl_stock_reserve')->insert($data4);  
			   } else{
				  DB::rollback();
			      return redirect(route('salesman_load'))->with('alertMessage',"Please Select Qty Greater than Zero");
			   }
   
/* 					if($company_details->moving_average_price=='1'){ 
						if($current_moving_price){
						$current_moving_price=$current_moving_price;
					}else{
						$current_moving_price=$request->price[$key ];
					}
					}else{
						$current_moving_price=$request->price[$key ];
					}

					$total_value=$total_value + ($current_moving_price * abs( $request->quantity[$key ])); */

		    } 
		 }

		 $user_id=Session::get('user_id'); 
		 DB::table('tbl_route_salesmanload_header')
		 ->where('id',  $header_id)
		 ->update(['status' => 'approved',
		 'load_date' => $current, 'approved_by'    => $user_id]); 
  
		 $login_user = DB::table('tbl_user')
		 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		 'tbl_company.menu_id','tbl_user.company_id')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();
		 

		  $current_now=Carbon::now();
		  $financial_year = financial_year();
		  
/* 		  $financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
	  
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
					'remark'				=>	 $request->invoice_number,
					'currency'          	=> 	$login_user->currency_id,
					'company_id'        	=>  $login_user->company_id, 
					'total_dr'       		=>  $total_value, 
					'total_cr'          	=>  $total_value,
					'created_at'        	=> 	$current,
					'entered_by'        	=> 	$user_id,
					'approved_by'     	    =>  $user_id, 
					'approved_date'			=>  $j_e_date,
					'status'		            =>	'approved',
					'transaction_code'   	=> 	 $request->invoice_number,
					'transaction_id'			=>	 $header_id,
					'transaction_source' 	=>	'Route Stock Request', 
					); 
				   // dd($data6 ,$total_amount); 
					$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
				
					//updated in credit tbl 
					DB::table('tbl_route_salesmanload_header')
					->where('id',$header_id)  
					->update(['jv_id'          => $header, 
					'journal_entry_code'       => $last_codess,
					'journal_entry_date'       => $j_e_date]); 
						
				  $data7=array( 
					  'header_id'   	 	=>  $header, 
					  'gl_id'		 	 	=> 	 '87',
					  'credit' 		 	=>  '0' ,
					  'debit' 		 	=>  $total_value, 
					  'created_at'      	=>  $current, 
					  'cost_center_id'  	=> 	null,
					  'is_approve' 		=> '1',
					  'post_reference'  	=> 		$request->invoice_number .'/'. $j_e_date .'/'.'Stock Request', 
				  );
  
				  DB::table('tbl_journal_entry_details')->insert($data7);
  
				  $data8=array( 
					  'header_id'   	 	=>  $header, 
					  'gl_id'		 	 	=> 	 '72',
					  'credit' 		 	=> $total_value,
					  'debit' 		 	=>   '0', 
					  'created_at'      	=>  $current, 
					  'cost_center_id'  	=> 	null,
					  'is_approve' 		=> '1',
					  'post_reference'  	=> 		$request->invoice_number .'/'. $j_e_date .'/'.'Stock Request', 
				  );
  
				  
				  DB::table('tbl_journal_entry_details')->insert($data8);
	
		  
		  if(("$total_value")==("$total_value")){
			
				  DB::commit();
			  return redirect(route('salesman_load_list'))->with('successMessage','Stock Request  Save Successfully');
		  
			}else{
			  DB::rollback();
			  return redirect(route('salesman_load_list'))->with('alertMessage','Stock Request not save because Debit and Credit value is not same!');			
			  }     
  
			  DB::commit();
			  return redirect(route('salesman_load_list'))->with('successMessage','Stock Request Save  Successfully');
			 
			}
			else{
			DB::commit();
				return redirect(route('salesman_load_list'))->with('successMessage','Stock Request Saved Successfully');  
			}
		  }
		  else
		  {
			  DB::rollback();
			  return redirect(route('salesman_load_list'))->with('alertMessage', "The current date is NOT within the financial year");
  
		  } */

		   DB::commit();
		   return ajax_response(true, [],'', 'Stock Request Saved Successfully', $this->success);

        }catch (\Exception $exception) {
			DB::rollback();
		    return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized);
  
		}catch (\Throwable $exception) {
			DB::rollback(); 
			return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized);
		}
    }
	
   public function get_salesman($id1)
	{

		
	  $get_data=SalesmanModel::all()->sortByDesc('id')->where('route_id', '=', $id1)->where('status', '=', 'active');		
	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($get_data as $salesman)
		{
			?>
			<option value="<?php echo $salesman->id ?>"  ><?php echo $salesman->salesman_code." - ".$salesman->salesman_name ?></option>					
			<?php		
		}
		
    }


	
	 public function get_route_warehouse($route_id)
	{ 
		$outlet_warehouse=WarehouseModel::get()->where('warehouse_type','=',2)->where('status', '=', 'active')->where('route','=',$route_id)->all();
		 
		?>
		<option  value=""> </option>
		<?php
		
		foreach($outlet_warehouse as $warehouse_name)
	      {
			?>
			<option value="<?php echo $warehouse_name->id ?>"> <?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
			<?php		
		  } 
	}
	
   public function get_material_price($id,$val,$route_id)
	{ 
		$p=0;
		$now = date('Y-m-d');
        $get_data_details =DB::table('tbl_pricing_plan as dheader')
				->leftJoin('tbl_new_price as details', 'dheader.id', '=', 'details.header_id')
				->select('details.*','dheader.id as pricing_id')
                ->where('dheader.price_applied_on','=',2)
				->where('details.material_id','=',$val)
				->where('details.uom_id','=',$id) 
				->whereDate('dheader.valid_from', '<=', $now ) 
				->whereDate('dheader.valid_to', '>=', $now ) 
				->whereRaw('FIND_IN_SET("'.$route_id.'",dheader.route_id)')  
				->where('dheader.status','=','active') 
				->orderBy('dheader.id', 'DESC')
				->get()
				->all();
				
				if(count($get_data_details)>0){
				   return $get_data_details[0]->new_price.'-'.$get_data_details[0]->pricing_id;
				}else{

					$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
					$alt_uom = explode(",",$material->alt_uom);				   
					$key = array_search($id, $alt_uom);				   
					$alt_unit_price = explode(",",$material->alt_unit_price); 
					return $alt_unit_price[$key].'-'.$p;
   
				} 
	    }
	
	
	 
   public function get_material_detailsUom11($id,$row)
    {
	  $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
	  t1.alt_uom) WHERE t1.`id`='.$id.'');				
	  $get_material_price=MaterialMasterModel::find($id);				
	  $alt_unit_price = explode(",",$get_material_price->alt_unit_price);
	  //dd($material_master);
	  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);

	  foreach($material_master as $key=>$data)
		{
	
		 ?>
		 <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
			  <?php
	 
		}
    }

   public function get_material1()
    {		
	  $material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('status', '=', 'active')->where('material_types_id', '=',3);
      	  
	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($material as $material_name)
	    {
		  ?>
		  <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
		  <?php		
	    }		
	}
	
	public function get_approved($id)
	{
		$company_details=Company_details();   
		$current_moving_price=null;
		$total_value=0;
		DB::beginTransaction();
		try{ 


			
		  $check_approval_id =DB::table('tbl_route_salesmanload_header')
		  ->leftJoin('tbl_user', 'tbl_route_salesmanload_header.approved_by', '=', 'tbl_user.id')
		  ->select('tbl_route_salesmanload_header.id','tbl_route_salesmanload_header.status','tbl_user.first_name')
		  ->where('tbl_route_salesmanload_header.id', $id)
		  ->get()->first();
		 
		  if(is_object($check_approval_id)){
			   
			  if($check_approval_id->status=='approved'){
				  DB::rollback();
				  return redirect(route('salesman_load_list'))->with('alertMessage','Stock Request Order Already Approved  By  '.$check_approval_id->first_name); 
			  }
			  if($check_approval_id->status=='rejected'){
				  DB::rollback();
				 return redirect(route('salesman_load_list'))->with('alertMessage','Stock Request Order Already Rejected'); 
			  }
		  }

		$current = Carbon::now()->format('Y-m-d H:i:s');   
		 
		$get_data =DB::table('tbl_route_salesmanload_header')
		->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_salesman', 'tbl_route_salesmanload_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_route_salesmanload_header.currency', '=', 'tbl_currency_type.id') 
		->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name',
		'tbl_salesman.salesman_code','tbl_currency_type.currency_notation')
		->where('tbl_route_salesmanload_header.id', '=', $id)
		->get()->first();
        
		$get_data_details =DB::table('tbl_route_salesmanload_details') 
		->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id') 
		->select('tbl_route_salesmanload_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
		'tbl_unit_of_measurement.unit_notation')->where('tbl_route_salesmanload_details.header_id', '=', $id)
		->get()->all();

		$route_w=1;
		
			 if($get_data->route_id!=''){
			 
			$route_warehouse=$stock_reserve=DB::table('tbl_warehouse')
				->where('warehouse_type', 2)
			    ->where('route', $get_data->route_id)
			    ->get()->first();
			if(!$route_warehouse){
				DB::rollback();   
				
				return redirect(route('salesman_load_list'))->with('alertMessage', "Unable to Find Route Warehouse. Please Create Route Warehouse");
			}
					// dd($get_data->route_id);
				$route_w = $route_warehouse->id;
		 } 
		   foreach($get_data_details as $key=> $details)
			     { 
					$stock = DB::table('tbl_warehouse_stock')
					->where('tbl_warehouse_stock.warehouse_id','=',$get_data->warehouse_id)
					->where('tbl_warehouse_stock.material_id','=',$details->material_id)
					->get()->all();
					$count=count($stock);

					if($count>0)
					{
						// reducing stock from warehouse

						if($stock[0]->qty >= $details->base_qty)
						{ 
						$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id',$get_data->warehouse_id)
						->where('material_id','=',$details->material_id);
						 $query->decrement('qty',$details->base_qty);
						}else{
							DB::rollback();
							
							return redirect(route('salesman_load_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");

						}
/* 						 $moving_price = DB::table('tbl_warehouse_stock')
						 ->where('warehouse_id', $get_data->warehouse_id)
						 ->where('material_id','=',$details->material_id)->get()->first();
						 
						 $current_inventory=($moving_price->inventory_value)-round($details->quantity*$details->price,2);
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
									'source'                   =>  'StockRequest',
									'is_opening_stock'         =>  '0',
									'warehouse_id'             =>  $get_data->warehouse_id,
									'item_id'                  =>  $details->material_id,
									'unite'                    => $details->uom_id,
									'qty'                      =>  $details->quantity,
									'current_stock'            =>  $moving_price->qty,
									'operation'                =>  'decrement',
									'header_id'                =>  $id,
									'standard_price'           =>  $details->unit_price,
									'last_moving_price'        =>  $moving_price->moving_average_price,
									'current_moving_price'     =>  $moving_price->moving_average_price,
									'last_inventory_value'     =>  $moving_price->inventory_value,
									'current_inventory_value'  =>  $current_inventory,
									'date'                     =>  $current,
									'created_at'               =>  $current,
									);
	
								DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
						 } */
 
					}else{
						DB::rollback();
						
						return redirect(route('salesman_load_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");

					}	   				
		    	$data4=array(
					'header_id'           => $id,
					'warehouse_id'        => $get_data->warehouse_id,
					'route_warehouse_id'  => $route_w,
					'item_id'             => $details->material_id,
					'uom'                 => $details->uom_id,
					'qty'                 => $details->quantity,
					'unite_price'         => $details->price,
					'base_qty'            => $details->base_qty,
					'route_id'            => $get_data->route_id,
					'created_at'          => $current,
					);
				 DB::table('tbl_stock_reserve')->insert($data4);

/* 				 if($company_details->moving_average_price=='1'){ 
					if($current_moving_price){
					   $current_moving_price=$current_moving_price;
				   }else{
					   $current_moving_price=$details->price;
				   }
				   }else{
					   $current_moving_price=$details->price;
				   }

				  $total_value=$total_value + ($current_moving_price * abs($details->quantity)); */

			}

	 $user_id=Session::get('user_id'); 
	   DB::table('tbl_route_salesmanload_header')
	   ->where('id', $id)
	   ->update(['status' => 'approved',
	   'load_date' => $current, 'approved_by'    => $user_id]); 

	   $login_user = DB::table('tbl_user')
	   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
	   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
	   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
	   'tbl_company.menu_id','tbl_user.company_id')
	   ->where('tbl_user.id', '=', $user_id)
	   ->get()->first();
	   
		$current_now=Carbon::now();
		$financial_year = financial_year();
		
/* 		$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
	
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
				  'remark'				=>	$get_data->load_number,
				  'currency'          	=> 	$login_user->currency_id,
				  'company_id'        	=>  $login_user->company_id, 
				  'total_dr'       		=>  $total_value, 
				  'total_cr'          	=>  $total_value,
				  'created_at'        	=> 	$current,
				  'entered_by'        	=> 	$user_id,
				  'approved_by'     	    =>  $user_id, 
				  'approved_date'			=>  $j_e_date,
				  'status'		            =>	'approved',
				  'transaction_code'   	=> 	$get_data->load_number,
				  'transaction_id'			=>	$get_data->id,
				  'transaction_source' 	=>	'Route Stock Request', 
				
				  ); 
				 // dd($data6 ,$total_amount); 
				  $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			  
				  //updated in credit tbl 
				  DB::table('tbl_route_salesmanload_header')
				  ->where('id',$get_data->id)  
				  ->update(['jv_id'          => $header, 
				  'journal_entry_code'       => $last_codess,
				  'journal_entry_date'       => $j_e_date]); 
					  
				$data7=array( 
					'header_id'   	 	=>  $header, 
					'gl_id'		 	 	=> 	 '87',
					'credit' 		 	=>  '0' ,
					'debit' 		 	=>  $total_value, 
					'created_at'      	=>  $current, 
					'cost_center_id'  	=> 	null,
					'is_approve' 		=> '1',
				
					'post_reference' 	=>	'Route Stock Request'.'/'.$j_e_date.'/'.$get_data->load_number, 
				);

				DB::table('tbl_journal_entry_details')->insert($data7);

				$data8=array( 
					'header_id'   	 	=>  $header, 
					'gl_id'		 	 	=> 	 '211',
					'credit' 		 	=> $total_value,
					'debit' 		 	=>   '0', 
					'created_at'      	=>  $current, 
					'cost_center_id'  	=> 	null,
					'is_approve' 		=> '1',
				
					'post_reference' 	=>	'Route Stock Request'.'/'.$j_e_date.'/'.$get_data->load_number, 
				);

				DB::table('tbl_journal_entry_details')->insert($data8);
  
		
		if(("$total_value")==("$total_value")){
				DB::commit();
			return redirect(route('salesman_load_list'))->with('successMessage','Stock Request Approve Save Successfully');
		
		  }else{
			DB::rollback();
			return redirect(route('salesman_load_list'))->with('alertMessage','Stock Request not save because Debit and Credit value is not same!');			
			}     

			DB::commit();
			return redirect(route('salesman_load_list'))->with('successMessage','Stock Request Approved  Successfully');
		   
		  }
		  else{
		  DB::commit();
			  return redirect(route('salesman_load_list'))->with('successMessage','Stock Request Approved Successfully');  
		  }
		}
		else
		{
			DB::rollback();
			return redirect(route('salesman_load_list'))->with('alertMessage', "The current date is NOT within the financial year");

		} */
	   
	      DB::commit();
	      return redirect(route('salesman_load_list'))->with('successMessage','Status Approved Successfully');	
        }catch (\Exception $exception) {
		  DB::rollback();

		
		  return redirect(route('salesman_load_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.".$exception);
  
		  }catch (\Throwable $exception) {
		  DB::rollback(); 

		  return redirect(route('salesman_load_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
		  }
	}

	public function get_available_stock_material_salesman_stock($material_id,$warehouse){
             
		$get_data =DB::table('tbl_warehouse_stock') 
			  ->select('tbl_warehouse_stock.qty')
			  ->where('material_id','=',$material_id)
			  ->where('warehouse_id','=',$warehouse)
			  ->get()->all();
			  //dd($get_data,$warehouse); 
	  return count($get_data) > 0 ? $get_data[0]->qty : 0;
		   
	}

	public function reverse_reserve_stock($id)
	{


		$company_details=Company_details();   
		$current_moving_price=null;
		$total_value=0;
		DB::beginTransaction();
		try{ 


			
		  $check_approval_id =DB::table('tbl_route_salesmanload_header')
		  ->leftJoin('tbl_user', 'tbl_route_salesmanload_header.approved_by', '=', 'tbl_user.id')
		  ->select('tbl_route_salesmanload_header.id','tbl_route_salesmanload_header.status','tbl_user.first_name')
		  ->where('tbl_route_salesmanload_header.id', $id)
		  ->get()->first();

		

		  if($check_approval_id){
			   
			  if($check_approval_id->status!='approved'){
				  DB::rollback();
				  return redirect(route('salesman_load_list'))->with('alertMessage',' Unable To Reverse Stock The Transaction Status is '.ucfirst($check_approval_id->status)); 
			  }

		  }



		$current = Carbon::now()->format('Y-m-d H:i:s');   
		 
		$stock_reserve=DB::table('tbl_stock_reserve')
		->where('header_id', $id)
		->get()->all();
	
			foreach($stock_reserve as $key => $n)
			{	
				$query = DB::table('tbl_warehouse_stock')
				->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
				->where('material_id','=',$stock_reserve[$key]->item_id)
				->get()->all();
				  $count=count($query);

				if($count>0)
				{
					// incrementing main warehouse stock
					$query = DB::table('tbl_warehouse_stock')
					->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
					->where('material_id','=',$stock_reserve[$key]->item_id); 
					$query->increment('qty',$stock_reserve[$key]->base_qty);
				} 

			} 
			DB::table('tbl_stock_reserve')
			->where('header_id', $id)
			->delete();

			DB::table('tbl_route_salesmanload_header')->where('tbl_route_salesmanload_header.id', $id)
			->update(["status"=>'reversed']);
	      DB::commit();
	      return redirect(route('salesman_load_list'))->with('successMessage','Stock Reverse From Reserve Successfully');	
        }catch (\Exception $exception) {
		  DB::rollback();
 
		  return redirect(route('salesman_load_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.".$exception);
  
		  }catch (\Throwable $exception) {
		  DB::rollback(); 
		 
		  return redirect(route('salesman_load_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
		  }
	}
	
   public function get_cancel_load(Request $request)
	{
		$current = Carbon::now()->format('Y-m-d H:i:s');  
		$user_id=Session::get('user_id');
		
		DB::beginTransaction();
		try{ 
			
		  $check_approval_id =DB::table('tbl_route_salesmanload_header')
		  ->leftJoin('tbl_user', 'tbl_route_salesmanload_header.cancel_by', '=', 'tbl_user.id')
		  ->select('tbl_route_salesmanload_header.id','tbl_route_salesmanload_header.status','tbl_user.first_name')
		  ->where('tbl_route_salesmanload_header.id', $request->load_id)
		//   ->where('tbl_route_salesmanload_header.status','!=','pending')
		  ->get()->first();
		   
		  if(is_object($check_approval_id)){
			   
			  if($check_approval_id->status=='approved'){
				  DB::rollback();
				  return redirect(route('salesman_load_list'))->with('alertMessage','Stock Request Order Already Approved'); 
			  }
			  if($check_approval_id->status=='cancel'){
				  DB::rollback();
				 return redirect(route('salesman_load_list'))->with('alertMessage','Stock Request Order Already Rejected  By  '.$check_approval_id->first_name); 
			  }
		  }

	  DB::table('tbl_route_salesmanload_header')
	   ->where('id', $request->load_id)
	   ->update([
				'status'            => 'cancel',
				'cancel_by'         => $user_id,
				'cancel_date'       => $current,
				'reson'  => $request->region_name
		       ]);

		  DB::commit();
          return redirect(route('salesman_load_list'))->with('successMessage','Status Cancelled Successfully');
		 }catch (\Exception $exception) {
		  DB::rollback();
		 
		  return redirect(route('salesman_load_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
  
		  }catch (\Throwable $exception) {
		  DB::rollback();   
		  return redirect(route('salesman_load_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
		  }
    }
   public function get_material_alt_packing_size($id,$val)
	{
	 
	  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	

	  $alt_uom = explode(",",$material->alt_uom);
   
	  $key = array_search($id, $alt_uom);
   
	  $alt_alt_packing_size = explode(",",$material->alt_packing_size);

	  echo $alt_alt_packing_size[$key];

    }
	
	public function check_availbl_stocks($warehouse,$id,$val)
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
	  
   public function get_route_filter($id,$url_route)
    {
	  $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);

	  ?>
	  <option  value="">     </option>
	  <?php
	  foreach($route as $routename)   
		{ 
			?>
			<option <?php if($routename->id==$url_route) { echo "selected";} ?> value="<?php echo $routename->id ?>"  ><?php echo $routename->route_code.' - '.ucfirst($routename->route_name) ?></option>	
			<?php		
		}
				 
    }
	
	public function salesmanloadexcelexport($id)  
	{
		 
      return Excel::download(new SalesManLoadListExport($id), 'salesmanloadexcelexport.xlsx'); 
         
	}
	
	
	public function salesmanloadpdfexport($id)  
	{
		 
		$get_data =DB::table('tbl_route_salesmanload_header')
			->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_salesman', 'tbl_route_salesmanload_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_currency_type', 'tbl_route_salesmanload_header.currency', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_warehouse', 'tbl_route_salesmanload_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_user as creator', 'tbl_route_salesmanload_header.created_user', '=', 'creator.id')
			->leftJoin('tbl_user as approver', 'tbl_route_salesmanload_header.approved_by', '=', 'approver.id')
			->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_salesman.contact_number','tbl_salesman.created_at as salesmancdate','tbl_currency_type.currency_notation','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no','creator.first_name as fname','approver.first_name as apr_name')->where('tbl_route_salesmanload_header.id', '=', $id)->first();

	    $get_data_details =DB::table('tbl_route_salesmanload_details')
			->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_route_salesmanload_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_salesmanload_details.header_id', '=', $id)->get()->all();	
				
		 $pdf=PDF::loadView('export.pdf.stock_request_pdf',compact('get_data','get_data_details'));
		 
		 
      return  $pdf->download('salesmanloadexcelexport.pdf'); 
	  
         
	}
	
	 
	public function list_ajax(Request $request)
     { 
		ini_set('memory_limit',-1);

		$status='';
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
		
		if($request->warehouse_id!='')
			{
				$where .= "AND warehouse.id = '".$request->warehouse_id."'";
			}
			
		if($request->route1!='')
			{
				$where .= "AND route.id = '".$request->route1."'";
			}
			 
			
		if($role->is_route_access==1)
			{
				
				$where .= "AND riheader.warehouse_id in(".$role->warehouse_id.")";
			}
			
			$get_data = DB::select("SELECT riheader.*, route.route_name,route.route_code,warehouse.warehouse_code,warehouse.warehouse_name,
		             salesman.salesman_name,salesman.salesman_code,currency.currency_notation,trip.trip_code  
		
					FROM tbl_route_salesmanload_header as riheader
					LEFT JOIN tbl_route as route on riheader.route_id=route.id
					LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
					LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
					LEFT JOIN tbl_trip_code as trip on riheader.trip_id=trip.id 
					LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
					WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC"); 
		
	 $stock_requests=array();
			 	foreach($get_data as $key=>$get_filters){
					
                 $stock_requests[$key]['load_number']=$get_filters->load_number;
                 $stock_requests[$key]['created_at']= date("d M Y g:i A", strtotime($get_filters->created_at));
                 $stock_requests[$key]['route_name']=$get_filters->route_name;
                 $stock_requests[$key]['trip_code'] =$get_filters->trip_code;
                 $stock_requests[$key]['salesman_name']=$get_filters->salesman_name;
                 $stock_requests[$key]['warehouse_name']=$get_filters->warehouse_name;
				 if(ucfirst($get_filters->status) == 'Confirm')
				 {
					 $status='Confirmed';
				 }
				 else if($get_filters->status == 'deleted_load')
				 {
					$status='Deleted Load';
				 }
				 elseif($get_filters->status == 'cancel')
				 {
					$status='Cancelled';
				 }
				 else
				 {
					$status=ucfirst($get_filters->status);
				 }
                 $stock_requests[$key]['status'] = $status;

                  $stock_requests[$key]['id']    = $get_filters->id;
				  
                 }
				 
				 
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				  <i class="fas fa-ellipsis-v"></i></button>
				  <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="salesman_load_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View
				  </i> </a> <a class="dropdown-item" href="salesmanloadexcelexport/'.$stock_requests['id'].'"><i class="fas fa-download" aria-hidden="true"> Export
				  </i> </a><a class="dropdown-item" href="salesmanloadpdfexport/'.$stock_requests['id'].'"><i class="fas fa-download" aria-hidden="true"> PDF
				  </i> </a></ul>  </div>';
				  
  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	 
	
 }
