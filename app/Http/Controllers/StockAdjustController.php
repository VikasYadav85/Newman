<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\PICountModel;
use App\Models\WarehouseModel;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use Illuminate\Routing\UrlGenerator;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use App\Models\StockAdjustModel;
use App\Models\ReasonModel;
use App\Models\LoginDetailsModels;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
 
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockAdujestmentExport;
use PDF;
use Illuminate\Http\Response;

class StockAdjustController extends Controller
 {
	
   public function list(Request $request)  
	{   
		$details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	   
	  $current_date=date("Y-m-d");	
	 
	  $role=login_role_info();
       
	  if($role->is_route_access==1)
	  {
		   $warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get()->sortByDesc('id');
	  }
	  else{
		
		  $warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->get()->sortByDesc('id');    
	  }
		 
		return view('Stock_Management.stock_adjust_list',compact('warehouse'));
	}
	
	  public function stock_adjust_list_ajax(Request $request)
    { 
		$role=login_role_info();
		if ($request->ajax()) {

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
			
			if($request->warehouse_stock1!='')
				{
					$where .= "AND warehouse.id = '".$request->warehouse_stock1."'";
				}
				
			if($request->route!='')
				{
					$where .= "AND route.id = '".$request->route."'";
				}
				
				if($role->is_route_access==1)
				{
					
					$where .= "AND riheader.warehouse_id in(".$role->warehouse_id.")";
				}
				
		  
		  
		$get_data = DB::select("SELECT riheader.*, 
		warehouse.warehouse_code,warehouse.warehouse_name,customer.customer_code,customer.customer_name,pi_code.pi_count_no as pi_number,riheader.pi_count_date
		FROM tbl_stock_adjust_header as riheader
		LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
		LEFT JOIN tbl_customer as customer on riheader.distibutor=customer.id
		LEFT JOIN tbl_pi_count_header as pi_code on riheader.pi_count_no=pi_code.id
		WHERE riheader.id IS NOT NULL ".$where."ORDER BY id DESC");
		
		$array_data=array();
		foreach($get_data as $key=>$row){
			$array_data[$key]['stock_adjustment_number']      	= ucfirst($row->stock_adjustment_number);
			$array_data[$key]['pi_number']    					= ucfirst($row->pi_number);
			$array_data[$key]['distibutor']    					= ucfirst($row->customer_code).' - '.ucfirst($row->customer_name);
			$array_data[$key]['warehouse_id']  					= ucfirst($row->warehouse_name);
			$array_data[$key]['pi_count_date'] 	 				= date("d M Y g:i a", strtotime($row->pi_count_date));
			$array_data[$key]['efris_posted']         			= $row->efris_posted;
			$array_data[$key]['id']         					= $row->id;
		} 


		return Datatables::of($array_data)
		->addColumn('action', function ($array_data) {
		$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="stock_adjust_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="stock_adjust_excelexport/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="stock_adjust_pdfexport/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a>  ';
		/* if($array_data['efris_posted']=='0'){
			$edit_button .='<a class="dropdown-item" href="stock_upload_ifris_details/' .$array_data['id']. '"><i class="fas fa-sync"  aria-hidden="true"> Sync</i> </a>';
		  }  */
		return $edit_button;
		})
		->rawColumns(['action'])
		->make(true);

		}	

		
    }  
	
		
   public function add()
	{   
	 
	   $results =DB::table('tbl_stock_adjust_header')->get()->sortByDesc('id')->first();
	    if($results=='')
		  {
			$getcodes = ManageCodeModel::where('id', 1)->first();
		 	$last_codes = $getcodes->stock_adjustment_number;
		  }
	    else 
		  {
			 $getcodes = $results->stock_adjustment_number; 
			 $last_codes = ++$getcodes;
		  }
	
	
        $details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	    $warehouse=explode(",",$login_details['warehouse_id']);
	    $route=explode(",",$login_details['route_id']);
		
		$user_id=Session::get('user_id');	  
		$result = DB::table('tbl_route_invoice_header')
		  ->select('tbl_route_invoice_header.*')->get()->sortByDesc('id')->first();
	 
	    if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->invoice_number_code;
		  }
		else
		  {
			 $getcode = $result->invoice_number; 
			 $last_code = ++$getcode;
		  }

		  $material_master = DB::table('tbl_material_master')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
		    ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
	        ->get()->all();
		
		  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');		  
		  $customer_type =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  $order_name =DB::table('tbl_pi_count_header')
		     ->select('tbl_pi_count_header.*', 'tbl_pi_count_header.pi_count_no')
			 ->where('is_adjust', '=', '0')
			 ->where('status', '=', 'approved')
			 ->orderBy('id','desc')
		     ->get()->all();  
		 
		if($login_details['role']==1)
		  {
			$warehouse =WarehouseModel::all()->sortByDesc('id')->where('warehouse_type', 1)->where('status', '=', 'active')->where('distributor', '=', $login_details['distributor_id']);
		  }
		else
		  {
			$warehouse =WarehouseModel::all()->sortByDesc('id')->whereIn('warehouse_type', [0,1])->where('status', '=', 'active');
		  }
		   
		  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');	
		  $reason1 =ReasonModel::all()->sortByDesc('id')->where('status', '=', 'active');	
		  
          $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
		  //dd($login_user);
		   
    	  return view('Stock_Management.stock_adjust',compact('last_code','last_codes','customer_type','material_master','material_category','warehouse','login_user','material','reason1','login_details','order_name'));
	 }

	 /*  public function get_pi_count($id,$pi_count_no_id) 
	{
		  // dd($id);  
		$order_name =DB::table('tbl_pi_count_header')
		->select('tbl_pi_count_header.*', 'tbl_pi_count_header.pi_count_no')
		->where('tbl_pi_count_header.is_adjust', '=', '1')->get()->all();
		 ?>
		 <option  value="">     </option>
		 <?php
		 foreach($get_data1 as $order_name)
	       {
			 ?>
			 <option value="<?php echo $order_name->id ?>"  ><?php echo  $order_name->pi_count_no ?> </option>	
			 <?php		
		   }
 
		
	}   */
	
		
	  public function get_pi_count_details($id)
       {	
           	$order_name =DB::table('tbl_pi_count_header')
				->select('tbl_pi_count_header.*','tbl_pi_count_header.pi_count_no') 
				->where('tbl_pi_count_header.is_adjust', '=', '0')
				->where('status', '=', 'approved')
				->orderBy('id','desc')
				->get()->all();  
					 	   
		   $get_data =DB::table('tbl_stock_adjust_header')

             ->select('tbl_stock_adjust_header.*','tbl_stock_adjust_header.distibutor','tbl_stock_adjust_header.warehouse_id')->where('tbl_stock_adjust_header.id', '=',$id)->get()->first();
			 
		   $get_order_number =DB::table('tbl_pi_count_header')
			    ->leftJoin('tbl_customer', 'tbl_pi_count_header.distibutor', '=', 'tbl_customer.id')
			    ->leftJoin('tbl_warehouse', 'tbl_pi_count_header.warehouse_id', '=', 'tbl_warehouse.id') 
			    ->leftJoin('tbl_user', 'tbl_pi_count_header.entered_by', '=', 'tbl_user.id') 
                ->select('tbl_pi_count_header.*','tbl_customer.customer_code','tbl_customer.customer_name','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_user.first_name')->where('tbl_pi_count_header.id', '=', $id)->get()->first();
				
				// $get_order_number1 =DB::table('tbl_pi_count_header')
			    //   ->select('tbl_pi_count_header.ura_adjust_type')->where('tbl_pi_count_header.id', '=', $id)
				//   ->get();
				 
			    
		    $get_data_details =DB::table('tbl_pi_count_details')
	           ->leftJoin('tbl_material_master', 'tbl_pi_count_details.material_id', '=', 'tbl_material_master.id')
		       ->leftJoin('tbl_unit_of_measurement', 'tbl_pi_count_details.uom_id', '=', 'tbl_unit_of_measurement.id')
	           ->select('tbl_pi_count_details.*','tbl_material_master.material_name','tbl_material_master.material_code as mate_code','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.unit_notation')->where('tbl_pi_count_details.header_id', '=', $id)
			   ->orderBy('tbl_material_master.material_name', 'asc')
			   ->get()->all();
		 
			  $user_id=Session::get('user_id');
			
				$login_user = DB::table('tbl_user')
			  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
			  ->where('tbl_user.id', '=', $user_id)
			  ->get()->first(); 
			  
			  $result = DB::table('tbl_stock_adjust_header')
			  ->select('tbl_stock_adjust_header.*')->get()->sortByDesc('id')->first();
		 
				if($result=='')
			      {
				    $getcode = ManageCodeModel::where('id', 1)->first();
				    $last_codes = $getcode->stock_adjustment_number;
			      }
			    else
				  {
					 $getcode = $result->stock_adjustment_number; 
					 $last_codes = ++$getcode;
				  }

				$material_master = DB::table('tbl_material_master')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
            
				->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')		
				->get()->all();
			
				$material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		   
				$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
				 
				return view('Stock_Management.stock_adjust',compact('last_codes','material_master','material_category','material','login_user','get_data','get_data_details','order_name','get_order_number'));
	 		 
	}
	 

	public function save(Request $request)
	{
		ini_set('memory_limit','-1');
		$company_details=Company_details();
		$get_cust =DB::table('tbl_pi_count_header')		        
		 ->select('tbl_pi_count_header.*')->where('tbl_pi_count_header.id', '=',$request->pi_count_no_id)
		 ->where('tbl_pi_count_header.is_adjust', '=', '0')->get()->first();
	       
	   	$current = Carbon::now();
		$user_id=Session::get('user_id');
		
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_user.company_id','tbl_company.menu_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		
		$material_gl_stock_adust= DB::table('tbl_material_master')
			->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
			->leftJoin('tbl_gl_master','tbl_type.adjustment_gl','=', 'tbl_gl_master.gl_code')
			->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
			'tbl_material_master.material_types_id','tbl_gl_master.id as adjust_gl_id')
			->where('tbl_material_master.id','=',$request->material_name) 
			->get()->first();
	   
		  DB::beginTransaction();
		try{  

			  if($get_cust->ura_stock_type=='null'){
				$urastock='null';
			  }else{
				 $urastock=$get_cust->ura_stock_type;
			  }
			  if($get_cust->ura_remark=='null'){
				$uraremark='null';

			  }else{
				$uraremark=$get_cust->ura_remark;

			  }
			  if($get_cust->ura_adjust_type=='null'){
				$uraadjusttype='null';

			  }else{
				$uraadjusttype=$get_cust->ura_adjust_type;

			  }
			  if($get_cust->ura_efris_status=='null'){
				$urastatus='null';

			  }else{
				$urastatus=$get_cust->ura_efris_status;

			  }
			  if($get_cust->ura_opration_type=='null'){
				$uraoperateio='null';

			  }else{
				$uraoperateio=$get_cust->ura_opration_type;

			  }
			//   dd($uraremark);
			     
		//add flag in delevery
		$check_pi_id =DB::table('tbl_stock_adjust_header')
		->leftJoin('tbl_user', 'tbl_stock_adjust_header.created_user', '=', 'tbl_user.id')
		->select('tbl_stock_adjust_header.id','tbl_user.first_name')
		->where('tbl_stock_adjust_header.pi_count_no', $request->pi_count_no_id)
		->get()->first();
 
		if(is_object($check_pi_id)){
			 DB::rollback();
			return redirect(route('stock_adjust_list'))->with('alertMessage','Stock  Already Adjust Against This PI Count ! By  '.$check_pi_id->first_name); 

		}
		$results =DB::table('tbl_stock_adjust_header')->get()->sortByDesc('id')->first();
	    if($results=='')
		  {
			$getcodes = ManageCodeModel::where('id', 1)->first();
		 	$last_codes = $getcodes->stock_adjustment_number;
		  }
	    else 
		  {
			 $getcodes = $results->stock_adjustment_number; 
			 $last_codes = ++$getcodes;
		  }
		DB::table('tbl_pi_count_header')
		->where('id', $request->pi_count_no_id)
		->update(['is_adjust' => '1']);  
        $current_moving_price=null;
		$data3=array(

			'stock_adjustment_number'      	=>  $last_codes,
			'stock_adjust_date'				=> 	$request->stock_adjust_date,
			'pi_count_no'       			=>	$request->pi_count_no_id,
			'distibutor'                  	=>  $get_cust->distibutor,
			'pi_count_date'          		=>  $get_cust->pi_count_date,
			'warehouse_id'             		=>  $get_cust->warehouse_id,
			'remark'          				=>  $get_cust->remark,
			'entered_by'          			=>  $get_cust->entered_by,
			'created_at'         			=> 	$current,
			'company_id'         			=> 	$login_user->company_id,
			'created_user'         			=> 	$user_id,
			'ura_adjust_type'               =>  $uraadjusttype,
			'ura_remark'             		=>  $uraremark,
			'efris_posted'              =>  $urastatus,
			'ura_stock_type'                =>  $urastock,
			'ura_opration_type'             =>  $uraoperateio,
		   );
		$header_id =DB::table('tbl_stock_adjust_header')->insertGetId($data3);
		$final_array = array();
		$finals_array = array();
		$credit = 0;      
		$debit = 0;
		if(count($request->material_name)>0)
		{  
			foreach($request['material_name'] as $key => $n)
			{ 
				$current_moving_price=0; 
				if($request->onhand_qty[$key ]!='') 
				{   
					 $data2=array(
					 'material_id'    => $request->material_name[$key ],
					 'header_id'      => $header_id,
					 'uom_id'         => $request->uom_id[$key ],
					 'onhand_qty'     => $request->onhand_qty[$key ],
					 'available_qty'  => $request->available_qty[$key ],
					 'variance_qty'   => $request->variance_qty[$key ], 
					 'created_at'     => $current,
					 ); 
		 
				 DB::table('tbl_stock_adjust_details')->insert($data2); 
				 //storing data in warehouse_stock 
				 $material_master = DB::table('tbl_warehouse_stock')
				 ->where('tbl_warehouse_stock.warehouse_id','=',$get_cust->warehouse_id)
				 ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
				 ->get()->all();

				 $count=count($material_master);
				 
				 if($count>0)
				 { 
					 $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($request->material_name[$key]);	
					

					 if($get_cust->ura_opration_type=='101'){

						 if($material){
							 $total= abs($request->variance_qty[$key]); 
							 DB::table('tbl_warehouse_stock')->where('warehouse_id', $get_cust->warehouse_id)
							 ->where('material_id', $request->material_name[$key])
							 ->increment('qty',$total);

							 $moving_price = DB::table('tbl_warehouse_stock')
							 ->where('warehouse_id', $get_cust->warehouse_id)
							 ->where('material_id','=',$request->material_name[$key])->get()->first();
							
							 $current_inventory=round($material->unit_price*$total,2)+$moving_price->inventory_value;
							 if($company_details->moving_average_price=='1'){
								DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $get_cust->warehouse_id)
								->where('material_id','=',$request->material_name[$key])
								->update(
									[
										'moving_average_price' =>  $moving_price->moving_average_price,
										'inventory_value' =>  $current_inventory,
								    ]);
									$current_moving_price= $moving_price->moving_average_price;
									$moving_average_prices=array(
										'source'                   =>  'StockAdjustment',
										'is_opening_stock'         =>  '0',
										'warehouse_id'             =>  $get_cust->warehouse_id,
										'item_id'                  =>  $request->material_name[$key],
										'unite'                  =>  $request->uom_id[$key ],
										'qty'                      =>  $total,
										'current_stock'            =>  $moving_price->qty,
										'operation'                =>  'increament',
										'header_id'                =>  $header_id,
										'standard_price'           =>  $material->unit_price,
										'last_moving_price'        =>  $moving_price->moving_average_price,
										'current_moving_price'     =>  $moving_price->moving_average_price,
										'last_inventory_value'     =>  $moving_price->inventory_value,
										'current_inventory_value'  =>  $current_inventory,
										'date'                     =>  $current,
										'created_at'               =>  $current,
										);
		
									DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
							 }
						 }
								  
					 }else{
						 if($material){
						 
							 $total= abs($request->variance_qty[$key]);  
							if($material_master[0]->qty >= $total){
									 DB::table('tbl_warehouse_stock')->where('warehouse_id', $get_cust->warehouse_id)
									 ->where('material_id', $request->material_name[$key])
									 ->decrement('qty',$total);

									 DB::table('tbl_warehouse_stock')->where('warehouse_id', $get_cust->warehouse_id)
									 ->where('material_id', $request->material_name[$key])
									 ->increment('return_stock',$total);
									 $moving_price = DB::table('tbl_warehouse_stock')
									 ->where('warehouse_id', $get_cust->warehouse_id)
									 ->where('material_id','=',$request->material_name[$key])->get()->first();
									
									 $current_inventory=($moving_price->inventory_value)-round($material->unit_price*$total,2);
									 $current_moving_price= $moving_price->moving_average_price;
									 if($company_details->moving_average_price=='1'){
										DB::table('tbl_warehouse_stock')
										->where('warehouse_id', $get_cust->warehouse_id)
										->where('material_id','=',$request->material_name[$key])
										->update(
											[
												'moving_average_price' =>  $moving_price->moving_average_price,
												'inventory_value' =>   $current_inventory,
											]);
		
											$moving_average_prices=array(
												'source'                   =>  'StockAdjustment',
												'is_opening_stock'         =>  '0',
												'warehouse_id'             =>  $get_cust->warehouse_id,
												'item_id'                  =>  $request->material_name[$key],
												'unite'                  =>  $request->uom_id[$key ],
												'qty'                      =>  $total,
												'current_stock'            =>  $moving_price->qty,
												'operation'                =>  'decrement',
												'header_id'                =>  $header_id,
												'standard_price'           =>  $material->unit_price,
												'last_moving_price'        =>  $moving_price->moving_average_price,
												'current_moving_price'     =>  $moving_price->moving_average_price,
												'last_inventory_value'     =>  $moving_price->inventory_value,
												'current_inventory_value'  =>  $current_inventory,
												'date'                     =>  $current,
												'created_at'               =>  $current,
												);
				
											DB::table('tbl_moving_average_price')->insert($moving_average_prices);	
									 }

							}else{
								 DB::rollback();
								 return redirect(route('stock_adjust_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
							  
						   }	 
						 }
					  
					 }
					 
				 }
				 else
				 {
					 //when stock does not exist
					 if($get_cust->ura_opration_type=='101'){
					 $material=MaterialMasterModel::first()->find($request->material_name[$key]);	
							 if($material){
								
								 $total= abs($request->variance_qty[$key]); 

								 $warehouse_details = DB::table('tbl_warehouse')
								 ->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
								 ->where('tbl_warehouse.id','=',$get_cust->warehouse_id)
								 ->get()->first();
								 
								

								 $data4=array(

									 'region'                => $warehouse_details->region,
									 'subregion'             => $warehouse_details->sub_region,
									 'warehouse_id'          => $get_cust->warehouse_id,
									 'material_category_id'  => $material->material_category_id,
									 'material_id'           => $request->material_name[$key],
									 'uom_id'                => $material->uom_id,
									 'qty'                   => $total,
									 'material_type'         => $material->material_types_id,
									 'created_at'            => $current,
								 );
								 //dd($data4);							 
								 DB::table('tbl_warehouse_stock')->insert($data4);
								 if($company_details->moving_average_price=='1'){
								 $moving_average_prices=array(
									'source'                   =>  'StockAdjustment',
									'is_opening_stock'         =>  '1',
									'warehouse_id'             =>  $get_cust->warehouse_id,
									'item_id'                  =>  $request->material_name[$key],
									'unite'                  =>  $request->uom_id[$key ],
									'qty'                      =>  $total,
									'current_stock'            =>   $total,
									'operation'                =>  'increament',
									'header_id'                =>  $header_id,
									'standard_price'           =>  $material->unit_price,
									'last_moving_price'        =>  null,
									'current_moving_price'     =>  $material->unit_price,
									'last_inventory_value'     =>  null,
									'current_inventory_value'  =>  round($material->unit_price*$total,2),
									'date'                     =>  $current,
									'created_at'               =>  $current,
									);
	
							    	DB::table('tbl_moving_average_price')->insert($moving_average_prices);
								 }
							 }
						 }else{
							$material=MaterialMasterModel::first()->find($request->material_name[$key]);	
							 DB::rollback();
							
							 return redirect(route('stock_adjust_list'))->with('alertMessage',"Oops!!!, stock  not available for ".$material->material_name." please contact user.");

						 }
				 }

				 $moving_price = DB::table('tbl_warehouse_stock')
				 ->where('warehouse_id', $get_cust->warehouse_id)
				 ->where('material_id','=',$request->material_name[$key])->get()->first();

				 $material_gl= DB::table('tbl_material_master')
				 ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
				 ->leftJoin('tbl_gl_master','tbl_type.gl_code','=', 'tbl_gl_master.gl_code')
				 ->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
				 'tbl_material_master.material_types_id','tbl_type.gl_code','tbl_gl_master.id as gl_id','tbl_material_master.unit_price')
				 ->where('tbl_material_master.id','=',$n) 
				 ->get()->first();

			  if($company_details->moving_average_price=='1'){ 
				 if($current_moving_price){
					$current_moving_price=$current_moving_price;
				}else{
					$current_moving_price=$material_gl->unit_price;
				}
				}else{
					$current_moving_price=$material_gl->unit_price;
				}

				
				 if($request->variance_qty[$key] < 0){
				$data6=array(
 
						 'gl_id' 	=> $material_gl_stock_adust->adjust_gl_id,
						 'credit'    => $current_moving_price * abs($request->variance_qty[$key]),
						 'debit'     => 0,
						 'mat_id'     => $n,
					 ); 
 
					 $data7=array(
 
						 'gl_id'    	=> $material_gl->gl_id,
						 'debit'    	=> $current_moving_price * abs($request->variance_qty[$key]), 
						 'credit'   	=> 0,
						 'mat_id'     => $n,
					 );  
 
					  array_push($final_array ,$data7,$data6); 
					  
				 }elseif($request->variance_qty[$key] > 0){
 
					 $data99=array(
 
						 'gl_id' 	=> $material_gl_stock_adust->adjust_gl_id,
						 'debit'     => $current_moving_price * abs($request->variance_qty[$key]),
						 'credit'    => 0,
					  ); 
  
					 $data98=array(
 
						 'gl_id' 	=> $material_gl->gl_id,
						 'credit'    => $current_moving_price * abs($request->variance_qty[$key]), 
						 'debit' 	=> 0,
					 ); 
 
					  array_push($final_array ,$data99,$data98); 
  
				 }
			  
	  
						  
			  }	
				 
			}  
		
		}  
		 	
		$current_now=Carbon::now();
		$financial_year = financial_year();
		 
		$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
	   
        if($financial_dates){
		//finance data store in explode  Company_wise_menu()

		$finace = explode(',', $login_user->menu_id);   
 
		//finance junral entry data store  

		if(in_array("22", $finace))
		{   
		  
			if($material_gl!='')
			{
						 	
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

				$total_am = 0;

				$total_debit 	= 0;
				$total_credit 	= 0;
			 
				//finance tbl j entery insert   

				$data6=array(

					'journal_code'      	=>  $last_codess,
					'journal_date'      	=>  $j_e_date,
					'remark'				=>  $get_cust->remark,
					'currency'          	=>  $login_user->currency_id,
					'company_id'        	=>  $login_user->company_id, 
					'created_at'        	=>  $current,
					'entered_by'        	=>  $user_id,
					'approved_by'        	=>  $user_id,
					'approved_date'        	=>  $j_e_date,
					'status'		    	=>	'approved',
					'transaction_code'   	=>  $request->stock_adjustment_number,
					'transaction_id'	    =>	$header_id,
					'transaction_source' 	=>	'Stock Adjustment', 
					'created_user'          => $user_id,
				); 

				$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
 
				//updated in credit tbl 

				DB::table('tbl_stock_adjust_header')
				->where('id',$header_id)  
				->update(['jv_id'		 	=> 	$header,
				'journal_entry_code'       	=>  $last_codess,
				'journal_entry_date'       	=>  $j_e_date]); 

				$list_name = 'Stock Adjustment' ;
				if($get_cust->ura_opration_type=='101'){
				foreach($final_array as $k => $final){
			 
					$data7=array( 
						'header_id'   	 	=>  $header, 
						'gl_id'		 	 	=> 	$final['gl_id'] ,
						'debit' 		 	=>  $final['debit'] ,
						'credit' 		 	=>  $final['credit'] , 
						'created_at'      	=>  $current, 
						'cost_center_id'  	=> null,
						'is_approve' 		=> '1',
						'post_reference'  	=> 	$request->stock_adjustment_number .'/'. $j_e_date .'/'. $list_name, 
					);

					$total_debit	+=  $final['debit'];
					$total_credit	+=  $final['credit'];

					DB::table('tbl_journal_entry_details')->insert($data7);
				}
			}else{
				foreach($final_array as $k => $final){
			 
					$data7=array( 
						'header_id'   	 	=>  $header, 
						'gl_id'		 	 	=> 	$final['gl_id'] ,
						'credit' 		 	=>  $final['debit'] ,
						'debit' 		 	=>  $final['credit'] , 
						'created_at'      	=>  $current, 
						'cost_center_id'  	=> 	null,
						'is_approve' 		=> '1',
						'post_reference'  	=> 	$request->stock_adjustment_number .'/'. $j_e_date .'/'. $list_name, 
					);

					$total_debit	+=  $final['debit'];
					$total_credit	+=  $final['credit'];

					DB::table('tbl_journal_entry_details')->insert($data7);
				}

			}
				DB::table('tbl_journal_entry_header')
				->where('id',$header)  
				->update(['total_dr'    =>  $total_debit, 
				'total_cr'          	=>  $total_credit]);  
	
				  if($total_debit != $total_credit){
					DB::rollback();
					return redirect(route('stock_adjust_list'))->with('alertMessage','Stock Adjustment not saved because Debit and Credit value is not same!');


				}else{
					DB::commit();
					return redirect(route('stock_adjust_list'))->with('successMessage',$request->stock_adjustment_number.' '.'Stock Adjustment Saved Successfully'); 
				} 
					  
			}else{
				DB::rollback();
				return redirect(route('stock_adjust_list'))->with('alertMessage',"Oops!!!, Material doesn't have GL!");

			}

		}else{
			DB::rollback();
			return redirect(route('stock_adjust_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

		}
		}
		else
		{
			DB::rollback();
			return redirect(route('stock_adjust_list'))->with('alertMessage',"The current date is NOT within the financial year");

		}

		}catch (\Exception $exception) {
			DB::rollback();

			 dd($exception);

			if ($exception->getCode() == 23000)
			{
			   return redirect(route('stock_adjust_list'))->with('alertMessage',"Please Reload The Page And Try Again");

			}
		   else
			{
			   return redirect(route('stock_adjust_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

			}

		}catch (\Throwable $exception) {
			DB::rollback();

			dd($exception);

	        return redirect(route('stock_adjust_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
        }  
 
		// return redirect(route('stock_adjust_list'))->with('successMessage',$request->stock_adjustment_number.' '.'Stock Adjustment Saved Successfully');
    }


	public function view($id)
	{   
	 	
		$get_data =DB::table('tbl_stock_adjust_header')
		
		->leftJoin('tbl_warehouse', 'tbl_stock_adjust_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_customer', 'tbl_stock_adjust_header.distibutor', '=', 'tbl_customer.id')
		->leftJoin('tbl_pi_count_header', 'tbl_stock_adjust_header.pi_count_no', '=', 'tbl_pi_count_header.id')
		->leftJoin('tbl_user', 'tbl_stock_adjust_header.entered_by', '=', 'tbl_user.id')
		->select('tbl_stock_adjust_header.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer.customer_name','tbl_customer.customer_code','tbl_user.user_code','tbl_user.user_name','tbl_pi_count_header.pi_count_no as p_count_code')->where('tbl_stock_adjust_header.id', '=',$id)->get()->first(); 

		if (!is_object($get_data)) {
			return redirect(route('stock_adjust_list'))->with('successMessage', "No Record Found");
			  } 
		if($get_data->efris_posted==1)
		 {
			$efris="Posted";
		 }
		else 
		 {
			$efris="Not Posted";

		 }
	    $get_data_details =DB::table('tbl_stock_adjust_details')
        ->leftJoin('tbl_material_master', 'tbl_stock_adjust_details.material_id', '=', 'tbl_material_master.id')
	    ->leftJoin('tbl_unit_of_measurement', 'tbl_stock_adjust_details.uom_id', '=', 'tbl_unit_of_measurement.id')

	    ->select('tbl_stock_adjust_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_stock_adjust_details.header_id', '=', $id)->get()->all();
		  // dd($get_data_details);     
	    return view('Stock_Management.stock_adjustment_view',compact('get_data','get_data_details','efris'));
		 
    }
    /*  public function get_routename_filter_invoice($id,$warehouse_url)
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
		 //return response()->json($get_data);
	
     } */
	 
	 public function export($id){
		// dd($id);

		return Excel::download(new StockAdujestmentExport($id),'salesman_adujestment.xlsx');
	  }
	
	 public function pdfexport($id){
		 
		 	$get_data =DB::table('tbl_stock_adjust_header')
		->leftJoin('tbl_warehouse', 'tbl_stock_adjust_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_customer', 'tbl_stock_adjust_header.distibutor', '=', 'tbl_customer.id')
		  ->leftJoin('tbl_user', 'tbl_stock_adjust_header.entered_by', '=', 'tbl_user.id')
		  ->leftJoin('tbl_pi_count_header', 'tbl_stock_adjust_header.pi_count_no', '=', 'tbl_pi_count_header.id')
		  ->leftJoin('tbl_company', 'tbl_stock_adjust_header.distibutor', '=', 'tbl_company.id')


		->select('tbl_stock_adjust_header.*','tbl_company.company_name','tbl_company.address','tbl_company.contact_no','tbl_company.email_id','tbl_company.company_tin_no','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_customer.customer_code','tbl_customer.customer_name','tbl_user.user_code','tbl_user.user_name','tbl_pi_count_header.pi_count_no as pi_numner','tbl_company.company_logo')
		 ->where('tbl_stock_adjust_header.id', '=', $id)
		  ->get();
		    // dd($get_data);
		 $get_data_details =DB::table('tbl_stock_adjust_details')
        ->leftJoin('tbl_material_master', 'tbl_stock_adjust_details.material_id', '=', 'tbl_material_master.id')
	    ->leftJoin('tbl_unit_of_measurement', 'tbl_stock_adjust_details.uom_id', '=', 'tbl_unit_of_measurement.id')

	    ->select('tbl_stock_adjust_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_code')
		->where('tbl_stock_adjust_details.header_id', '=', $id)
		   ->get();
		   
		  $pdf=PDF::loadView('export.pdf.stock_adujestment_pdf',compact('get_data','get_data_details'));
		   
		             return  $pdf->download('stock_adjustment.pdf'); 
	 
	  }

	  public function stock_upload_ifris_details($id)
	  {  
		//dd($id);
		  $current = Carbon::now()->format('Y-m-d'); 
		 
		  $get_data =DB::table('tbl_stock_adjust_header') 
		  ->leftJoin('tbl_warehouse', 'tbl_stock_adjust_header.warehouse_id', '=', 'tbl_warehouse.id')
		  ->leftJoin('tbl_customer', 'tbl_stock_adjust_header.distibutor', '=', 'tbl_customer.id')
		  ->leftJoin('tbl_pi_count_header', 'tbl_stock_adjust_header.pi_count_no', '=', 'tbl_pi_count_header.id')
		  ->leftJoin('tbl_user', 'tbl_stock_adjust_header.entered_by', '=', 'tbl_user.id')
		  ->select('tbl_stock_adjust_header.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer.customer_name',
		  'tbl_customer.customer_code','tbl_user.user_code','tbl_user.user_name','tbl_pi_count_header.pi_count_no as p_count_code')
		  ->where('tbl_stock_adjust_header.id', '=',$id)->get()->first(); 
					  
		  $get_data_details =DB::table('tbl_stock_adjust_details')
		  ->leftJoin('tbl_material_master', 'tbl_stock_adjust_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_stock_adjust_details.uom_id', '=', 'tbl_unit_of_measurement.id') 
		  ->select('tbl_stock_adjust_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
		  'tbl_unit_of_measurement.unit_notation','tbl_material_master.unit_price','tbl_material_master.commodity_goods_id')->where('tbl_stock_adjust_details.header_id', '=', $id) 
		  ->get()->all();
		  
			/*    dd($get_data, $get_data_details); */
			$variance_qty = 0;
			  foreach($get_data_details as $key=> $value){ 
				$uom_ura = 0; 
                if($value->uom_id=='1'){
                    $uom_ura = 'CT' ;
                }
                if($value->uom_id=='2'){
                    $uom_ura = 'DZN' ;
                }
                if($value->uom_id=='3'){
                    $uom_ura = "PP" ; 
                }
				$variance_qty = abs($value->variance_qty);

				  $itemdetails[] = array( "commodityGoodsId" => "","goodsCode" => "$value->material_code","measureUnit" => "$uom_ura","quantity" => "$variance_qty","unitPrice" => "$value->unit_price","remarks" => "remark","fuelTankId" => "","lossQuantity" => "10","originalQuantity" => "110");
				  }  
				  // dd($itemdetails);
				  $count = count($itemdetails);  
				  $supplier_name = '';
				  $stocktype = '';
		     if($get_data->ura_opration_type=='101'){
		    	$supplier_name = 'stock adjust';
				$stocktype = $get_data->ura_stock_type ;
		       }
		  $goodsUpload = array("goodsStockIn" => array("operationType" => "$get_data->ura_opration_type","supplierTin" => "","supplierName" => "$supplier_name","adjustType" => "$get_data->ura_adjust_type","remarks" => "$get_data->ura_remark","stockInDate" => "$current","stockInType" => "$stocktype","productionBatchNo" => "","productionDate" => "","branchId" => "","invoiceNo" => "","isCheckBatchNo" => "0","rollBackIfError" => "0","goodsTypeCode" => "101"),"goodsStockInItem" => $itemdetails ); 
		   // dd($goodsUpload);
		   
		  $result = $this->make_post("T131", $goodsUpload);		 
		//  dd($result);
		   $resp = json_decode($result); 
		  // dd($resp);  
		    if($resp > 0){
				DB::table('tbl_stock_adjust_header')
				->where('stock_adjustment_number', $get_data->stock_adjustment_number)
				->update([
					'efris_posted'=> '1'
					]);
		   
			   return redirect(route('stock_adjust_list'))->with('successMessage','EFRIS Stock adjusment successfully');
			  }  else
			  {
				  $error_store=array
				(
				 'enterface_code'     => 'T131',
				 'error_massege'      => $result,
				 'tin_no'             => '1015520022',
				);
				   DB::table('tbl_efris_log_dashboard')->insert($error_store);     
				   return redirect(route('stock_adjust_list'))->with('alertMessage', $result);
			  }   
  
	  }
  
	  public function make_post($interfaceCode, $content)
	  {  
		   $deviceNo = "1015520022_01";
		   $data =  $this->fetchData();
		   $aesKey =  $this->getAESKey();
  
		   $json_content = json_encode($content); //request to get
		   // dd( $json_content);
		   $isAESEncrypted = openssl_encrypt($json_content, "aes-128-ecb", $aesKey);
  
		   if ($isAESEncrypted) {
			  $data['globalInfo']['interfaceCode'] = $interfaceCode;
			  $data['globalInfo']['deviceNo'] = $deviceNo;
			  $data['data']['content'] = $isAESEncrypted;
			  $data['data']['dataDescription']['codeType'] = "1";
			  $data['data']['dataDescription']['encryptCode'] = "2";
  
			  $privKey = $this->getPrivKey();
			  $isSigned = openssl_sign($isAESEncrypted, $signature, $privKey, OPENSSL_ALGO_SHA1);
			  if ($isSigned) {
				  $b4signature = base64_encode($signature);
				  // var_dump($b64signature); // var_dump
				  $data['data']['signature'] = $b4signature;
			  }
		  }
  
		  $jsonresp = $this->postReq($data);
		  $resp = json_decode($jsonresp);
		 // dd($resp);
		  $return_status = $resp->{'returnStateInfo'};
		  $data = $resp->{'data'};
		  $b64enc_content = $data->{'content'};
		  if ($return_status->{'returnCode'} == '00' & $b64enc_content != "") {
			  // decrypt content
			  $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
			  //Log::emergency($content);
			  return $content;
		  }
		  $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
	
		  return $return_status->{'returnMessage'};
	 
	  }
   
	  private function fetchData()
	  {
		  date_default_timezone_set("Africa/Nairobi");
  
		  return array("data" => array("content" => "", "signature" => "", "dataDescription" => array("codeType" => "0", "encryptCode" => "1", "zipCode" => "0")), "globalInfo" => array("appId" => "AP04", "version" => "1.1.20191201", "dataExchangeId" => "9230489223014123", "interfaceCode" => "T101", "requestTime" => date("Y-m-d H:i:s"), "requestCode" => "TP", "responseCode" => "TA", "userName" => "admin", "deviceMAC" => "FFFFFFFFFFFF", "deviceNo" => "", "tin" => "1015520022", "brn" => "", "taxpayerID" => "1", "longitude" => "116.397128", "latitude" => "39.916527", "extendField" => array("responseDateFormat" => "dd/MM/yyyy", "responseTimeFormat" => "dd/MM/yyyy HH:mm:ss")), "returnStateInfo" => array("returnCode" => "", "returnMessage" => ""));
  
	  }
  
	  private function getAESKey()
	  {
		  // GET AES KEY
		  $data = $this->fetchData();
		  $deviceNo = "1015520022_01";
		  $tin = "1015520022";
		  $brn = "";
		  $dataExchangeId = $this->guidv4();
  
		  $data['globalInfo']['interfaceCode'] = "T104";
		  $data['globalInfo']['dataExchangeId'] = $dataExchangeId;
		  $data['globalInfo']['deviceNo'] = $deviceNo;
		  $data['globalInfo']['tin'] = $tin;
		  $data['globalInfo']['brn'] = $brn;
		  
		  $resp = $this->postReq($data);
		  $jsonresp = json_decode($resp);
  
		  $b64content = $jsonresp->{'data'}->{'content'};
		  $content = json_decode(base64_decode($b64content, true));
		  
		  $b64passowrdDes = $content->{'passowrdDes'};
		  $passowrdDes = base64_decode($b64passowrdDes);
		  
		  // read private key
		  $privKey = $this->getPrivKey();
		  
		  $isDecrypted = openssl_private_decrypt($passowrdDes, $aesKey, $privKey, OPENSSL_PKCS1_PADDING);
  
		   return  base64_decode($aesKey);
		  
	  }
  
	  private function guidv4($data = null)
	  {
		  // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
		  $data = $data ?? random_bytes(16);
		  assert(strlen($data) == 16);
  
		  // Set version to 0100
		  $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
		  // Set bits 6-7 to 10
		  $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
  
		  // Output the 36 character UUID.
		  return vsprintf('%s%s-%s-%s-%s-%s%s', str_split(bin2hex($data), 4));
	  }
  
	  private function postReq($data)
	  {
		  
		  $url = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation';
			  
		  $curl = curl_init($url);
		  
		  curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'),));
  
		  $rst = curl_exec($curl);
		  curl_close($curl);
  
		  return $rst;
	  }
  
	  private function fetchUrl()
	  {
		  return "https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation";
	  }
  
	  private function getPrivKey()
	  { 
		  // read private key
		  $pkpath= url('')."/../public/ppk_key/ssevdprivkey.p12";
		 // dd($pkpath);
		  $cert_store = file_get_contents($pkpath);
		  $isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
		  return $cert_info['pkey'];
	  }
	
 }
