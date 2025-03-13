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
		$details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		
		if($login_details['role']==1)
		{
			
	         $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distibutor_id', '=', $login_details['distributor_id']);
		     $warehouse=WarehouseModel::all()->sortByDesc('id')->where('warehouse_type','=','1')->where('status', '=', 'active')->where('distributor', '=', $login_details['distributor_id']);
		     $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}
		else{
			
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		   $warehouse=WarehouseModel::all()->sortByDesc('id')->where('warehouse_type','=','1')->where('status', '=', 'active');
		   $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}
		return view('Route_Transaction.salesman_load_list',compact('route','warehouse','salesman','login_details'));
    }
	
   public function view($id)
	{ 
		$get_data =DB::table('tbl_route_salesmanload_header')
		->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_salesman', 'tbl_route_salesmanload_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_route_salesmanload_header.currency', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_warehouse', 'tbl_route_salesmanload_header.warehouse_id', '=', 'tbl_warehouse.id')
	  
		->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')->where('tbl_route_salesmanload_header.id', '=', $id)->get()->first();
		
		$get_data_details =DB::table('tbl_route_salesmanload_details')
 
		->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id')

		->select('tbl_route_salesmanload_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_salesmanload_details.header_id', '=', $id)->get()->all();	  
		//dd($get_data_details);
		return view('Route_Transaction.salesman_load_view',compact('get_data','get_data_details'));
	
		 
	
    }
   public function add()
	{	
		$details = new LoginDetailsModels;
		 $login_details=$details->login_details();
	   $user_id=Session::get('user_id');
 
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
		 
		if($login_details['role']==1)
		{
		    $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distibutor_id', '=', $login_details['distributor_id']);
		}
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}
		
		 $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=',3);
		 //dd($route);
		 $login_user = DB::table('tbl_user')
		 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();
		 
		
		 return view('Route_Transaction.salesman_load',compact('route','salesman','material','last_code','login_user','login_details'));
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
					  
					 /* stock movement functionality start from here */
					    /*     $stock = DB::table('tbl_warehouse_stock')
							  ->where('tbl_warehouse_stock.warehouse_id',$get_data->warehouse_id)
							  ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
							  ->get()->all();
							   $count=count($stock);
							 // dd($stock);
							  if($count>0)
								{
								  // reducing stock from warehouse
								  $query = DB::table('tbl_warehouse_stock')
								  ->where('warehouse_id',$get_data->warehouse_id)
								  ->where('material_id','=',$request->material_name[$key]);
								  
								   $query->decrement('qty',$request->packing_size[$key]);
					 			    // dd($query);
								}	   				
				 $data4=array(  
				               'header_id'          => $request->load_id1,
				               'warehouse_id'       => $get_data->warehouse_id,
							 //  'route_warehouse_id' => $request->route_warehouse,
							   'item_id'            => $request->material_name[$key],
							   'uom'                => $material_details->uom_id,
							   'qty'                => $request->quantity[$key ],
							   'base_qty'           => $request->packing_size[$key ],
							  // 'route_id'           => $get_route_transfer_details[0]->route,
							   'created_at'  => $current,
							  );	
					  // dd($data4);
    				DB::table('tbl_stock_reserve')->insert($data4);   
					 */
				    } 
			       }
	 
			}
		  
		  return redirect(route('salesman_load_list'))->with('successMessage','Salesman Load Modified Successfully');	
		}  
    }  
	
   public function save(Request $request)
	{
	//   dd($request);
	  $user_id=Session::get('user_id');
	   $get_route_transfer_details=DB::table('tbl_warehouse')
			->select('tbl_warehouse.route')
			->where('warehouse_type','=',2)
			->where('id','=',$request->route_warehouse)
			->get();
	//dd($get_route_transfer_details); 
	  $login_user = DB::table('tbl_user')
	   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
	   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
	   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
	   ->where('tbl_user.id', '=', $user_id)
	   ->get()->first();
		//dd($login_user);

	  $current = Carbon::now();
	  $data=$request->all(); 
	   $time = date('H:i:s');
	   $load_date = Carbon::parse($request->load_date)->format('Y-m-d H:i:s');
	    // dd($request->load_date.' '.$time);
	  $data3=array
	        (				 
			 'currency'        =>  $login_user->currency_id,
			 'route_id'         =>  $request->route,
			 'total_load_value' =>  $request->invoice_amount_totali,
			 'created_by_salesman' =>  $request->created_by_salesman,
			  'salesman_id'      =>  $request->salesman,
			  'load_date'        =>  $request->load_date.' '.$time,
			 'load_number'      =>  $request->invoice_number,
			 'pricing_plan_id'           =>  $request->pricing_plan_applied,
			 'route_id'			=>  $request->route_id1,
			 'warehouse_id'		=>	$request->warehaouse_id,
			 'status'		    =>	'approved',
			 'created_at'       =>  $current,
		    );
		 //dd($data3);
	   $header_id =DB::table('tbl_route_salesmanload_header')->insertGetId($data3);		        
	  if(count($request->material_name)>0)
		{
			
		  foreach($request['material_name'] as $key => $n)
		    {
				$material=DB::table('tbl_material_master')
                 ->select('uom_id')->where('id','=',$request->material_name[$key ])->first();
              
			   
		     if($request->quantity[$key ]!='')
			   {
				$material_details= DB::table('tbl_material_master')
								->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
								->where('tbl_material_master.id','=',$request->material_name[$key ])
								->get()->first();
								
				 $data2=array
				 (				 
				  'header_id'     => $header_id,
				  'material_id'   => $request->material_name[$key ],
				  'uom_id'           => $request->uom[$key ],
				  'quantity'      => $request->quantity[$key ],
				  'price'         => $request->price[$key ],
				  'base_qty'      => $request->packing_size[$key ],
				  'pricing_plan'    => $request->pricing_plan[$key ],
				  'total'         => $request->total[$key ],
				  'created_at'    => $current,
				 );
				 DB::table('tbl_route_salesmanload_details')->insert($data2);
				 
				 /* stock movement functionality start from here */
					    $stock = DB::table('tbl_warehouse_stock')
							  ->where('tbl_warehouse_stock.warehouse_id','=',$request->warehaouse_id)
							  ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
							  ->get()->all();
							  $count=count($stock);
							  if($count>0)
								{
								  // reducing stock from warehouse
								  $query = DB::table('tbl_warehouse_stock')
								  ->where('warehouse_id',$request->warehaouse_id)
								  ->where('material_id','=',$request->material_name[$key]);
								  
								   $query->decrement('qty',$request->packing_size[$key]);
								}	   				
				 $data4=array(
				               'header_id'          => $header_id,
				               'warehouse_id'       => $request->warehaouse_id,
							   'route_warehouse_id' => $request->route_warehouse,
							   'item_id'            => $request->material_name[$key],
							   'uom'                => $material_details->uom_id,
							   'qty'                => $request->quantity[$key ],
							   'base_qty'           => $request->packing_size[$key ],
							   'route_id'           => $get_route_transfer_details[0]->route,
							   'created_at'  => $current,
							  );	

    				DB::table('tbl_stock_reserve')->insert($data4);
			   } 
		    }
			
 
		 }
  
	   return redirect(route('salesman_load_list'))->with('successMessage','Stock Request Save Successfully');	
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

				/* 	$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
                    $alt_uom = explode(",",$material->alt_uom);
					$key = array_search($id, $alt_uom);
					$alt_unit_price = explode(",",$material->alt_unit_price); */
	               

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
	  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=',3);
      	  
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
		//'load_date' => $current,
		$current = Carbon::now()->format('Y-m-d H:i:s');  
		//dd($current);
		$get_data =DB::table('tbl_route_salesmanload_header')
		->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_salesman', 'tbl_route_salesmanload_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_route_salesmanload_header.currency', '=', 'tbl_currency_type.id')
	  
		->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation')->where('tbl_route_salesmanload_header.id', '=', $id)->get()->first();

		$get_data_details =DB::table('tbl_route_salesmanload_details')
 
		->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id')

		->select('tbl_route_salesmanload_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_salesmanload_details.header_id', '=', $id)->get()->all();

		$route_w=1;
		
		 if($get_data->route_id!=''){
			 
			 $route_warehouse=$stock_reserve=DB::table('tbl_warehouse')
			          ->where('warehouse_type', 2)
			         ->where('route', $get_data->route_id)
			         ->get()->first();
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
						$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id',$get_data->warehouse_id)
						->where('material_id','=',$details->material_id);
						 $query->decrement('qty',$details->base_qty);


					}	   				
		    	$data4=array(
					'header_id'           => $id,
					'warehouse_id'        => $get_data->warehouse_id,
					'route_warehouse_id'  => $route_w,
					'item_id'             => $details->material_id,
					'uom'                 => $details->uom_id,
					'qty'                 => $details->quantity,
					'base_qty'            => $details->base_qty,
					'route_id'            => $get_data->route_id,
					'created_at'          => $current,
					);
				DB::table('tbl_stock_reserve')->insert($data4);

			}
  
     
	  DB::table('tbl_route_salesmanload_header')
	   ->where('id', $id)
	   ->update(['status' => 'approved']); 
	   
	   DB::table('tbl_route_salesmanload_header')
	   ->where('id', $id) 
	   ->update(['load_date' => $current]);
	   return redirect(route('salesman_load_list'))->with('successMessage','Status Approved Successfully');	

	}
	
   public function get_cancel_load(Request $request)
	{
    	
	  DB::table('tbl_route_salesmanload_header')
	   ->where('id', $request->load_id)
	   ->update([
				'status' => 'cancel',
				'reson'  => $request->region_name
		       ]);
		return redirect(route('salesman_load_list'))->with('successMessage','Status Cancel Successfully');
		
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
		 // dd($warehouse,$id,$val);
	 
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
			<option <?php if($routename->id==$url_route) { echo "selected";} ?> value="<?php echo $routename->id ?>"  ><?php echo $routename->route_code.' - '.$routename->route_name ?></option>	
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
	  
		->select('tbl_route_salesmanload_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_salesman.contact_number','tbl_currency_type.currency_notation','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')->where('tbl_route_salesmanload_header.id', '=', $id)->get()->first();

		$get_data_details =DB::table('tbl_route_salesmanload_details')
 
		->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id')

		->select('tbl_route_salesmanload_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_salesmanload_details.header_id', '=', $id)->get()->all();	
		 
		 $pdf=PDF::loadView('export.pdf.stock_request_pdf',compact('get_data','get_data_details'));
		 
		 
      return  $pdf->download('salesmanloadexcelexport.pdf'); 
	  
         
	}
	
	/*  public function list_ajax(Request $request)
    {
		
		$details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 
		   $warehouse=explode(",",$login_details['warehouse_id']);
		   $route=explode(",",$login_details['route_id']);
   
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
  
	   if($request->warehouse!='')
		 {
			$where .= "AND warehouse.id = '".$request->warehouse."'";
		 }
 
	   if($request->route!='')
		 {
			$where .= "AND route.id = '".$request->route."'";
		 }
		 
	   if($request->salesman!='')
		 {
			$where .= "AND salesman.id = '".$request->salesman."'";
		 }
			
	  if($login_details['role']==1)
		{
			$where .= "AND riheader.route_id in (".$login_details['route_id'].")";
		}
		  
		  header('Content-Type: application/json');  
		
		
	   $page = $_GET['page'];
			
		if(isset($_GET['limit'])){
				$limit = $_GET['limit'];
			}       
			else{
				$limit = 10;
			}
			  
          $totalCount = 0;
			$start = $page * $limit;
			
			$filter = '';
  
			if(isset($_GET['filter'])){
			  $_filter = urldecode($_GET['filter']);	
			  $_filter = json_decode($_filter);
			  
			  $filterdata = $_filter[0]->value;
			}  else  {
				$filterdata = '';
			}
		if($filterdata  != '')
              {
				  
				 $where .= '
                    AND riheader.load_number LIKE "%'.str_replace(' ', '%', $filterdata).'%"
					OR route.route_name LIKE "%'.str_replace(' ', '%', $filterdata).'%"
					OR warehouse.warehouse_code LIKE "%'.str_replace(' ', '%', $filterdata).'%"
                    OR warehouse.warehouse_name LIKE "%'.str_replace(' ', '%', $filterdata).'%"  
					OR salesman.salesman_name LIKE "%'.str_replace(' ', '%', $filterdata).'%" 
					OR riheader.load_number LIKE "%'.str_replace(' ', '%', $filterdata).'%" 
					OR riheader.load_date LIKE "%'.str_replace(' ', '%', $filterdata).'%" 
					OR riheader.status LIKE "%'.str_replace(' ', '%', $filterdata).'%"'; 
					
			 }
		$get_data = DB::select("SELECT riheader.*, route.route_name,route.route_code,

		warehouse.warehouse_code,warehouse.warehouse_name,
		salesman.salesman_name,salesman.salesman_code,currency.currency_notation  
		
		FROM tbl_route_salesmanload_header as riheader
		LEFT JOIN tbl_route as route on riheader.route_id=route.id
		LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
		LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
		LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
		WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC LIMIT ".$start." , ".$limit." ");
		
		
		 $responce="";
			
		    $data = '[ ';
  
			  foreach($get_data as $row){
				  
				 // $load_date=str_split($row->created_at,10);
 
				$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"load_code": "'. $row->load_number.
					'","route":"'.ucfirst($row->route_name) .'",
					"salesman": "' .ucfirst($row->salesman_name) .'",
					"warehouse": "'.ucfirst($row->warehouse_code).' - '.ucfirst($row->warehouse_name) . '",
					"load_date": "' .date("d M Y g:i a", strtotime($row->created_at)).'",
					"load_total": "' . $row->total_load_value .'","status":"'.ucfirst($row->status).'"';

					$data .= '},';
					 
				  }
				  
				$data = substr($data, 0, -1);
         
			
			 
	    if($login_details['role']==1)
		   {
			 $totalCount =  DB::table('tbl_route_salesmanload_header')->whereIn('route_id',$route)->count();
			 $totalCount =  DB::table('tbl_route_salesmanload_header')->count();
		   }else{
			   $totalCount =  DB::table('tbl_route_salesmanload_header')->count();
		   }
		   
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				   
				echo $responce;	 
		
	
		
    } */
	public function list_ajax(Request $request)
    {
		//$created_at=date("Y-m-d");
		if ($request->ajax()) {
		
           $get_data = DB::table('tbl_route_salesmanload_header')
		     ->leftJoin('tbl_route', 'tbl_route_salesmanload_header.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_warehouse', 'tbl_route_salesmanload_header.warehouse_id', '=', 'tbl_warehouse.id') 
			 ->leftJoin('tbl_salesman', 'tbl_route_salesmanload_header.salesman_id', '=', 'tbl_salesman.id')
			 ->select('tbl_route_salesmanload_header.created_at','tbl_route_salesmanload_header.id',
			 'tbl_route_salesmanload_header.load_number',
			 'tbl_route_salesmanload_header.load_date',
			 'tbl_route_salesmanload_header.status',
			  'tbl_route.route_name','tbl_route.route_code','tbl_warehouse.warehouse_code',
			  'tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name') 
			   ->orderBy('id', 'DESC');
 
               if($request->get('warehouse') != ''){
                   $get_data->where('tbl_route_salesmanload_header.warehouse_id' ,$request->get('warehouse'));
               }
               if($request->get('route') != ''){

                 $get_data->where('tbl_route_salesmanload_header.route_id' ,$request->get('route'));

		    	} 
				   if($request->get('fromdate') != ''){
					$get_data->wherebetween('tbl_route_salesmanload_header.created_at' ,$request->get('fromdate'));
		    	}
				 if($request->get('todate') != ''){
					$get_data->wherebetween('tbl_route_salesmanload_header.created_at', '%Y-%m-%d' ,$request->get('todate'));
		    	}    
				 
			   $get_filtered_datas=$get_data->get()->all();
			 
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
                 $stock_requests[$key]['load_number']=$get_filters->load_number;
                 $stock_requests[$key]['created_at']= date("d M Y g:i a", strtotime($get_filters->created_at));
                 $stock_requests[$key]['route_name']=$get_filters->route_name;
                 $stock_requests[$key]['salesman_name']=$get_filters->salesman_name;
                 $stock_requests[$key]['warehouse_name']=$get_filters->warehouse_name;
                 $stock_requests[$key]['status']    =$get_filters->status;
                // $stock_requests[$key]['id']    =$get_filters->id;
                 }
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				  <i class="fas fa-ellipsis-v"></i></button>
				  <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="salesman_load_view/"><i class="fas fa-eye" aria-hidden="true"> View
				  </i> </a> <a class="dropdown-item" href="salesmanloadexcelexport/"><i class="fas fa-download" aria-hidden="true"> Export
				  </i> </a><a class="dropdown-item" href="salesmanloadpdfexport/"><i class="fas fa-download" aria-hidden="true"> PDF
				  </i> </a></ul>  </div>';
				  
  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	
	 
	
 }
