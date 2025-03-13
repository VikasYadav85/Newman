<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\SalesAreaModel;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use Carbon\Carbon;
use App\Models\ReasonTypeModel;
use Session;
use App\Models\LoginDetailsModels;
use PDF;
use App\Exports\ReturnSalesExport; 
use Maatwebsite\Excel\Facades\Excel;
use Yajra\Datatables\Datatables;


class ReturnSalesController extends Controller
 {
   public function list(Request $request)
	{ 
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type',[0,2])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		}
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		    $warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type',[0,2])->where('status', '=', 'active')->get();
		}
		    return view('Route_Transaction.return_sales_list',compact('route','warehouse'));
      }
	  
  public function return_sales_list_ajax(Request $request)
      {
		$role = login_role_info();
		$current_date=date("Y-m-d");
		if ($request->ajax()) 
		{
		  $get_data = DB::table('tbl_return_sales_header as riheader')
		     ->leftJoin('tbl_route', 'riheader.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_warehouse', 'riheader.warehouse_id', '=', 'tbl_warehouse.id') 
			 ->leftJoin('tbl_salesman', 'riheader.salesman_id', '=', 'tbl_salesman.id')
			  ->leftJoin('tbl_currency_type', 'riheader.currency', '=', 'tbl_currency_type.id')
			 ->leftJoin('tbl_customer', 'riheader.customer_id', '=', 'tbl_customer.id')
			 ->leftJoin('tbl_trip_code', 'riheader.trip_id', '=', 'tbl_trip_code.id')
			
			 ->select('riheader.created_at','riheader.*', 
			  'tbl_route.route_name','tbl_route.route_code','tbl_warehouse.warehouse_code',
			  'tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name',
			  'tbl_currency_type.currency_notation','tbl_customer.customer_name','tbl_trip_code.trip_code') 
			    ->orderBy('id', 'DESC');
			    
              if(count($request->all()) < 1)
			   {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdate') != ''){
					$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
		    	}
               if($request->get('warehouse') != ''){
                   $get_data->where('riheader.warehouse_id' ,$request->get('warehouse'));
               }
               if($request->get('route') != ''){

                 $get_data->where('riheader.route_id' ,$request->get('route'));

		    	} 

				if($role->is_route_access==1)
				{
					
					$get_data->whereIn('riheader.warehouse_id' ,explode(",",$role->warehouse_id));
				}
			   $get_filtered_datas=$get_data->get()->all();

			
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
					
                 $stock_requests[$key]['return_number']=$get_filters->return_number;
				  $stock_requests[$key]['created_at']= date("d M Y g:i A", strtotime($get_filters->created_at));
                  $stock_requests[$key]['customer_name']=$get_filters->customer_name;
                  $stock_requests[$key]['trip_code']=$get_filters->trip_code;
                 $stock_requests[$key]['warehouse_name']=$get_filters->warehouse_name;
                 $stock_requests[$key]['route_name']=$get_filters->route_name;
                 $stock_requests[$key]['salesman_name']    =$get_filters->salesman_name;
                 $stock_requests[$key]['total_invoice_value']    = $get_filters->currency_notation .' '. number_format($get_filters->total_invoice_value,2);
                  $stock_requests[$key]['id']    =$get_filters->id;
				  $stock_requests[$key]['status']    = ucfirst($get_filters->status); 
                 }
				  
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button =    '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v">
				  </i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="return_sales_view/' .$stock_requests['id'].  '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>
				  <a class="dropdown-item" href="return_sales_export/' .$stock_requests['id'].  '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
				  <a class="dropdown-item" href="return_sales_pdf/' .$stock_requests['id'].  '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a> 
				  </ul>  </div>';
				  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	 
    }
	 
	 public function view($id)
	  {   
		 $user_id=Session::get('user_id');
		 $get_data =DB::table('tbl_return_sales_header')
		->leftJoin('tbl_trading_center', 'tbl_return_sales_header.trading_center_id', '=', 'tbl_trading_center.id')
		->leftJoin('tbl_route', 'tbl_return_sales_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
		->leftJoin('tbl_warehouse', 'tbl_return_sales_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_salesman', 'tbl_return_sales_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_return_sales_header.currency', '=', 'tbl_currency_type.id') 
		->leftJoin('tbl_user', 'tbl_return_sales_header.created_user', '=', 'tbl_user.id')
		->leftJoin('tbl_user as u', 'tbl_return_sales_header.cancel_by', '=', 'u.id')
		->leftJoin('tbl_user as us', 'tbl_return_sales_header.approved_by', '=', 'us.id')          
		 ->select('tbl_return_sales_header.*', 'tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name','tbl_route.route_code','tbl_customer.customer_name','tbl_customer.customer_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation','tbl_user.first_name','u.first_name as uname','us.first_name as usname')->where('tbl_return_sales_header.id', '=',$id)->get()->first();		
		
		 $get_data_details =DB::table('tbl_return_sales_details')

		  ->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
		  ->leftJoin('tbl_reason_type', 'tbl_return_sales_details.resion', '=', 'tbl_reason_type.id')
  
		  ->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id', '=', $id)
		  ->orderBy('tbl_material_master.material_name', 'asc')
		  ->get()->all();

			$login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();			          
			$reason =ReasonTypeModel::all()->sortByDesc('id');		

			$material_master = DB::table('tbl_material_master')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation')
			->orderBy('tbl_material_master.material_name', 'asc')
			->get()->all();
			  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

			  $customer_type =CustomerModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', 1);

			  $material =MaterialMasterModel::where('status', '=', 'active')->orderBy('material_name', 'asc')->get()->all();

			  
			     if (!is_object($get_data)) {
				    return redirect(route('return_sales_list'))->with('alertMessage', "No Record Found");
				  }  

			  return view('Route_Transaction.return_sales_view',compact('get_data','get_data_details','login_user','reason','material_master','material_category','customer_type','material'));
		
      }
	 public function add()
      {   	
		    $role=login_role_info();
		  	$user_id=Session::get('user_id');

			$sales_area =SalesAreaModel::where('status', '=', 'active')->OrderByDesc('id')->get();

			$result = DB::table('tbl_return_sales_header')
			      ->select('tbl_return_sales_header.return_number','tbl_return_sales_header.id')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
				
			if($result=='')
			 {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->return_sales_code;
			 }
			else
			 {
				$getcode = $result->return_number; 
				$last_code = ++$getcode;
			 }

				$material_master = DB::table('tbl_material_master')
				   ->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				   ->select('tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation')
				   ->orderBy('tbl_material_master.material_name', 'asc')
			       ->get()->all();
					
				  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
				   
				  $customer_type =CustomerModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', 1);
				  
				  $material =MaterialMasterModel::where('unit_price', '>', 0)->where('status', '=', 'active') ->orderBy('material_name', 'asc')
				  ->get()->all();
				
				  if($role->is_route_access==1)
				  {
					  $route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",",$role->route_id))->get();
				  }
				  else{
					  $route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->get();
				  }
				  
				  $login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
					->where('tbl_user.id', '=', $user_id)
					->get()->first();
					 
				 
				return view('Route_Transaction.return_sales',compact('last_code','sales_area','customer_type','material_master','material_category','route','material','login_user'));
	  }
	
	 public function save(Request $request)
      {
		  
		ini_set('memory_limit', '-1');
			 
		$material_name        =explode(",",$request->material_name);
		$uom                  =explode(",",$request->uom);
		$quantity             =explode(",",$request->quantity);
		$price                =explode(",",$request->price);
		$packing_size         =explode(",",$request->packing_size);
		$vat                  =explode(",",$request->vat);
		$net_amount           =explode(",",$request->net_amount);
		$return_type          =explode(",",$request->return_type);
		$resion               =explode(",",$request->resion);
		$total                =explode(",",$request->total);
		$gross                =explode(",",$request->gross);
		 
	   $get_region_subregion = DB::table('tbl_customer')
		->select('tbl_customer.id', 'tbl_customer.region','tbl_customer.sub_region')
	   ->where('tbl_customer.id', '=', $request->customer_type)
	   ->get()->first();
	   
	   $current = Carbon::now();
		
		$user_id=Session::get('user_id');

		$salesman = DB::table('tbl_salesman')
		->select('tbl_salesman.id as salesman_id')
		->where('tbl_salesman.route_id', '=', $request->route_id1)
		->get()->first();

	   $login_user = DB::table('tbl_user')
	  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
	  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
	  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
	  ->where('tbl_user.id', '=', $user_id)
	  ->get()->first();

	  $result = DB::table('tbl_return_sales_header')
	  ->select('tbl_return_sales_header.*')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
	  
		if($result=='')
			{
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->return_sales_code;
			}
		else
			{
			$getcode = $result->return_number; 
			$last_code = ++$getcode;
			}
	  $time = date('H:i:s');
	  $date = str_replace('/', '-', $request->invoice_date);
	 
	  $salesman_id=2;
	  DB::beginTransaction();
	  try{

		 $data3=array
			(
			 'return_number'          =>  $last_code,
			 'currency'               =>  $login_user->currency_id,
			 'warehouse_id'           =>  2,
			 'salesman_id'            =>  $request->salesman,
			 'invoice_date'           =>  $request->invoice_date,
			 'customer_id'            =>  $request->customer_type,
			 'created_by_salesman'    =>  $request->created_by_salesman,
			 'remark'                 =>  $request->comment,
			 'order_type_id'          =>  $request->order_typehidden,
			 'region'                 =>  $get_region_subregion->region,
			 'subregion'              =>  $get_region_subregion->sub_region, 
			 'route_id'               =>  $request->route_id1,
			 'trading_center_id'      =>  $request->trading_center,
			 'total_gross'            =>  $request->gross_amount_totali,
			  'net_total_amount'      =>  $request->net_amount_totali,
			  'total_vat'             =>  $request->vat_amount_totali,
			//   'total_unite_price'  =>  $request->price_amount_totali,
			 'total_invoice_value'    =>  $request->invoice_amount_totali,
			  'created_at'            => $current,
			  'created_user'          => $user_id,
			  'company_id'            => $user_id,
			  'vat_flag'              => $request->vat_flag_store, 
			  'sales_area_name'       => $request->sales_area_name,
			);
			 
			$header_id =DB::table('tbl_return_sales_header')->insertGetId($data3);

		  if(count($material_name)>0)
			{
		   
			   foreach($material_name as $key => $n)
				 {
				   if($quantity[$key ]!='')
					 {
						 $data2=array
						 (
						 'material_id'    => $material_name[$key],
						 'header_id'      => $header_id,
						 'uom'            => $uom[$key],
						 'unite_price'    => $price[$key],
						 'return_type'    => $return_type[$key],
						 'resion'         => $resion[$key],
						 'gross_total'    => $gross[$key],
						 'vat'            => $vat[$key],
						 'total'          => $total[$key],
						 'base_qty'       => $packing_size[$key],
						 'net_amount'     => $net_amount[$key],
						 'quantity'       => $quantity[$key],
						 'created_at'     => $current,
						 );
						 DB::table('tbl_return_sales_details')->insert($data2);
						 
					} 
				  }		 
			  }

			  DB::commit();
		  return ajax_response(true, [],'','Return Order Store Successfully', $this->success);           
					
		}
		catch (\Exception $exception) {
			 
			// Rollback the transaction if an exception occurs
			DB::rollback();
		    
			if ($exception->getCode() == 23000)
			 {
				return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
			 }
			else
			 {
				return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
			 }

			// Return an error response with the exception message
			
		} catch (\Throwable $exception) {
			// Rollback the transaction if a throwable occurs
			DB::rollback();
		
			// Return an error response with a generic message
			return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
		}
		 
      }
	  
	 public function get_trading($id1)
	  {
		
			$get_data=TradingCenterModel::all()->sortByDesc('id')->where('route_id', '=', $id1)->where('status', '=', 'active');		
			?>
			<option  value="">     </option>
			<?php
			foreach($get_data as $trading)
			   {
				?>
				<option value="<?php echo $trading->id ?>"  ><?php echo $trading->trading_center_code." - ".$trading->trading_name ?></option>	
				<?php		
		       }
	  }
	  
	  public function salesman_return($id)
	  {
		
			$get_data=SalesmanModel::all()->sortByDesc('id')->where('route_id', '=', $id)->where('status', '=', 'active');		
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
	  
	 public function get_customer($id1)
      {
		
		$get_data=CustomerModel::all()->sortByDesc('id')->where('trading_center_id', '=', $id1)->where('status', '=', 'active');
		
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $customer)
		  {
			?>
			<option value="<?php echo $customer->id ?>"  ><?php echo $customer->customer_code." - ".$customer->customer_name ?></option>	
			<?php		
		  }
			
      }

	  public function get_route($id1)
      {
		
		$get_data=RouteModel::all()->sortByDesc('id')->where('sales_area_id', '=', $id1)->where('status', '=', 'active');
		?>
		<option  value=""> </option>
		<?php
		foreach($get_data as $customer)
		  {
			?>
			<option value="<?php echo $customer->id ?>"  ><?php echo $customer->route_code." - ".$customer->route_name ?></option>	
			<?php		
		  }
			
      }
	   
	 public function get_material()
	  {		
		   $material =MaterialMasterModel::where('unit_price', '>', 0)->where('status', '=', 'active')->orderBy('material_name', 'asc')
		   ->get()->all();
		  
		   ?> 
		   <option  value="">     </option>
		   <?php
		  foreach($material as $material_name)
			{
			  ?>
			  <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code .' - '. $material_name->material_name ?></option>	
			  <?php		
			}
			
	        //return response()->json($get_data);
		
      }
	  
     public function get_material_price($id,$val)
	  {
	 
		   $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	     
		   $alt_uom = explode(",",$material->alt_uom);				   
		   $key = array_search($id, $alt_uom);				   
		   $alt_unit_price = explode(",",$material->alt_unit_price);
			echo $alt_unit_price[$key];			
	  }    
	 
	 public function get_material_detailsUom($id,$row)
      {
			$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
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
		
     public function get_material_return_alt_packing_size($id,$val)
	  {
	 
	    $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	

		 $alt_uom = explode(",",$material->alt_uom);
	     $key = array_search($id, $alt_uom);
	     $alt_alt_packing_size = explode(",",$material->alt_packing_size);
         echo $alt_alt_packing_size[$key];
			
	   }	
	   
	   public function return_sales_export($id){
		   
		   return Excel::download(new  ReturnSalesExport($id), 'return_sales.xlsx');
	   }
	   
	    public function return_sales_pdf($id)
		{
		   
		   $user_id=Session::get('user_id');
		 $get_data =DB::table('tbl_return_sales_header')
		->leftJoin('tbl_trading_center', 'tbl_return_sales_header.trading_center_id', '=', 'tbl_trading_center.id')
		->leftJoin('tbl_route', 'tbl_return_sales_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
		->leftJoin('tbl_warehouse', 'tbl_return_sales_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_salesman', 'tbl_return_sales_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_return_sales_header.currency', '=', 'tbl_currency_type.id') 
		->leftJoin('tbl_company', 'tbl_return_sales_header.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_user', 'tbl_return_sales_header.created_user', '=', 'tbl_user.id')

		 ->select('tbl_return_sales_header.*','tbl_company.company_name', 'tbl_company.company_logo','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no','tbl_return_sales_header.created_at as return_date','tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name','tbl_route.route_code','tbl_customer.tin_no','tbl_customer.address','tbl_customer.email','tbl_customer.contact_no','tbl_customer.customer_name','tbl_customer.customer_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation','tbl_user.first_name as fname')->where('tbl_return_sales_header.id', '=',$id)->get()->first();		
		 $get_data_details =DB::table('tbl_return_sales_details')

		  ->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
		  ->leftJoin('tbl_reason_type', 'tbl_return_sales_details.resion', '=', 'tbl_reason_type.id')
  
		  ->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id', '=', $id)->get()->all();
	
		   $pdf=PDF::loadView('export.pdf.return_sales_pdf', compact('get_data','get_data_details'));
		   return $pdf->download('return_sales.pdf'); 
	    }
			
      public function get_return_filter($id,$url_return)
       {
		  // dd($url_return);
		 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);
		  ?>
			<option  value="">     </option>
			<?php  
			  foreach($route as $routename)   
				{ 
					?>
					<option <?php if($routename->id==$url_return) { echo "selected";} ?> value="<?php echo $routename->id ?>"  ><?php echo $routename->route_code.' - '.$routename->route_name ?></option>	
					<?php		
				 }				 
	    }
		
		public function approval($id)
		 {  
			 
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
			  
			$check_approval_id =DB::table('tbl_return_sales_header')
				->leftJoin('tbl_user', 'tbl_return_sales_header.approved_by', '=', 'tbl_user.id')
				->select('tbl_return_sales_header.id','tbl_user.first_name')
				->where('tbl_return_sales_header.id', $id)
				->where('tbl_return_sales_header.status','approved')
				->get()->first();
	
			if(is_object($check_approval_id))
			 {
				DB::rollback();
				return redirect(route('return_sales_list'))->with('alertMessage','Route Return Order Already Approved  By  '.$check_approval_id->first_name); 

			 }

	     $get_data =DB::table('tbl_return_sales_header')
			->leftJoin('tbl_route', 'tbl_return_sales_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_salesman', 'tbl_return_sales_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_currency_type', 'tbl_return_sales_header.currency', '=', 'tbl_currency_type.id') 
			->select('tbl_return_sales_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name',
			'tbl_salesman.salesman_code','tbl_currency_type.currency_notation')
			->where('tbl_return_sales_header.id', '=', $id)
			->get()->first();
         
		  $get_data_details =DB::table('tbl_return_sales_details') 
			->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id') 
			->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
			'tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id', '=', $id)
			->get()->all();
		 foreach($get_data_details as $key=> $details)
		  {    

		    $stock = DB::table('tbl_warehouse_stock')
				->where('tbl_warehouse_stock.warehouse_id',$get_data->warehouse_id)
				->where('tbl_warehouse_stock.material_id',$details->material_id)
				->get()->all(); 
			 
		    $count=count($stock);
			if($count>0)
				{
				    if($details->return_type==1){
						$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id',$get_data->warehouse_id)  
						->where('material_id','=',$details->material_id); 
						$query->increment('qty',$details->base_qty);

					}else{

						$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id',$get_data->warehouse_id)  
						->where('material_id','=',$details->material_id); 
						$query->increment('return_stock',$details->base_qty);
					}	 
				}else{

					DB::rollback();
					return redirect(route('return_sales_list'))->with('alertMessage','Item Not Available in Warehouse Stock!');

				}
		    } 

        	//update in status 
			$user_id=Session::get('user_id');
			$currents = Carbon::now()->format('Y-m-d H:i:s');    
		   DB::table('tbl_return_sales_header')
		   ->where('tbl_return_sales_header.id', '=', $id)
		   ->update([  'status' => 'approved', 'approved_date' => $currents, 'approved_by'    => $user_id]); 
   
	     //finance data store in explode  Company_wise_menu() 
		  $finace = explode(',', $login_user->menu_id);  
  
		  //finance junral entry data store 
		  if(in_array("22", $finace)){ 
		  $get_data = DB::table('tbl_return_sales_header')
		  ->where('tbl_return_sales_header.id', '=', $id)->first(); 
		   // dd($get_data);
  
		  $gl_master = DB::table('tbl_gl_master')
		  ->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
		  ->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
		  ->where('customer_gl','=', $get_data->customer_id)
		  ->first(); 
		  // dd($gl_master);
		  
		  //gl master customer id get in data insert 
		  if($gl_master->cust_gl_id>0 &&  $gl_master->revenu_gl>0){ 
  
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
 
					 //finance tbl j entery insert  
					 $data6=array(
						'journal_code'      	=>	$last_codess,
						'journal_date'      	=>  $j_e_date,
						'remark'				=>	$get_data->remark,
						'currency'          	=> 	$login_user->currency_id,
						'company_id'        	=>  $login_user->company_id, 
						'total_dr'       		=>  $get_data->total_invoice_value, 
						'total_cr'          	=>  $get_data->total_invoice_value, 
						'created_at'        	=> 	$current,
						'entered_by'        	=> 	$user_id,
						'approved_by'     	    =>  $user_id, 
					    'approved_date'			=>  $j_e_date,
				     	'status'		        =>	'approved',
						'transaction_code'   	=> 	$get_data->return_number,
						'transaction_id'			=>	$get_data->id,
						'transaction_source' 	=>	'Route Return Order', 
						); 
						 //dd($data6); 
						$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
					
						//updated in credit tbl 
						DB::table('tbl_return_sales_header')
						->where('id',$get_data->id)  
						->update(['jv_id'          => $header, 
						'journal_entry_code'       => $last_codess,
						'journal_entry_date'       => $j_e_date]); 
							
						if($get_data->total_invoice_value>0){
						$data7=array(
						'header_id'    		=>  $header, 
						'gl_id'		 		=>  $gl_master->cust_gl_id,
						'credit' 		 	=>  $get_data->total_invoice_value,
						'created_at'     	=>  $current, 
						'cost_center_id' 	=> 	'1',
						'is_approve'  	=> 	'1',
						'post_reference' 	=> 	$get_data->return_number .'/'. $j_e_date .'/'. 'Route Return Order',
						);  
						DB::table('tbl_journal_entry_details')->insert($data7);
						$total_debit += $get_data->total_invoice_value; 
						}
		
						// $total_debit += $total_invoic_amount;
						if($get_data->total_invoice_value>0){
						$data8=array(
							'header_id'    		=>  $header, 
							'gl_id'		 		=>   $gl_master->revenu_gl,
							'debit'         	=>  $get_data->total_invoice_value,
							//'debit' 		 	=>  null,
							'created_at'     	=>  $current, 
							'cost_center_id' 	=> '1',
							'is_approve'  	=> 	'1',
							'post_reference' 	=> $get_data->return_number .'/'. $j_e_date .'/'. 'Route Return Order',
						);  
						DB::table('tbl_journal_entry_details')->insert($data8);
						$total_credit += $get_data->total_invoice_value;
						}
					 
		   if($total_debit != $total_credit){
			  DB::rollback();
			  return redirect(route('return_sales_list'))->with('alertMessage',' Return Order not save because Debit and Credit value is not same!');
   
		  }else{
			  DB::commit();
			  return redirect(route('return_sales_list'))->with('successMessage',' Return Order Approve Save Successfully');
			} 
		  }else{
			  DB::rollback();
			  return redirect(route('return_sales_list'))->with('alertMessage',' Return Order not save because Debit GL and Credit GL Id not issue!');
		   } 
		  }else{
		  DB::commit();
			  return redirect(route('return_sales_list'))->with('successMessage',' Return Order Approve Save Successfully');
  
		  } 
		  }catch (\Exception $exception) {
		  DB::rollback();
		 // dd($exception);
		  return redirect(route('return_sales_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);
  
		  }catch (\Throwable $exception) {
		  DB::rollback();   
		  return redirect(route('return_sales_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
		  }      
		 
	}  

	public function route_return_modified(Request $request) 
    {
       
		DB::beginTransaction();
		try{

			$check_approval_id =DB::table('tbl_return_sales_header')
			->leftJoin('tbl_user', 'tbl_return_sales_header.approved_by', '=', 'tbl_user.id')
			->select('tbl_return_sales_header.id','tbl_return_sales_header.status','tbl_user.first_name')
			->where('tbl_return_sales_header.id', $request->return_id1)
			->where('tbl_return_sales_header.status','!=','pending')
			->get()->first();
			 
			if(is_object($check_approval_id)){
			     
				if($check_approval_id->status=='approved'){
					DB::rollback();
				    return redirect(route('return_sales_list'))->with('alertMessage','Route Return Order Already Approved  By  '.$check_approval_id->first_name); 
				}
				if($check_approval_id->status=='rejected'){
					DB::rollback();
				   return redirect(route('return_sales_list'))->with('alertMessage','Route Return Order Already Rejected  By  '.$check_approval_id->first_name); 
				}
			}
      $get_data =DB::table('tbl_return_sales_header') 
		->select('tbl_return_sales_header.warehouse_id')->get()->first();
		 
	    $current = Carbon::now();
	      DB::table('tbl_return_sales_header') 
	      ->where('id', $request->return_id1)
		  ->update([
				    'status'             => 'pending',
				   'total_gross'         => $request->invoice_amount_totali,
				   'total_invoice_value' => $request->invoice_amount_totali,
				   'net_total_amount'    =>  $request->net_amount_totali,
				   'total_vat'           =>  $request->vat_amount_totali,
			     ]);
			 	    // dd($request->return_id1); 
				 
	   $load_header=DB::table('tbl_return_sales_details')->where('header_id', '=', $request->return_id1);
	   if($load_header!='')   
	     {
		    DB::table('tbl_return_sales_details')->where('header_id', '=', $request->return_id1)->delete();
		 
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
					    'header_id'     => $request->return_id1,
					    'material_id'   => $request->material_name[$key ],
					    'uom'           => $request->uom[$key ],
					    'quantity'      => $request->quantity[$key ],
					    'unite_price'   => $request->price[$key ],
					    'return_type'   => $request->return_type[$key ],
						'resion'        => $request->resion[$key ],
					    'total'         => $request->total[$key ],
					    'gross_total'   => $request->total[$key ], 
						'vat'           => $request->vat[$key ],
						'net_amount'    => $request->net_amount[$key ],
						'base_qty'      => $request->packing_size[$key ],
					    'created_at'    => $current,
					   );
					    
					       //dd($data2); 
					  DB::table('tbl_return_sales_details')->insert($data2); 
				    } 
			       }
	 
			}
		   
       } 
	   DB::commit();
	   return redirect(route('return_sales_list'))->with('successMessage','Return Order Modified Successfully');
	}catch (\Exception $exception) {
		  DB::rollback();
		 
		  return redirect(route('return_sales_list'))->with('alertMessage', "Something Went Wrong, Please Try Again." . $exception);
  
		  }catch (\Throwable $exception) {
		  DB::rollback();   
		  return redirect(route('return_sales_list'))->with('alertMessage', "Something Went Wrong, Please Try Again.");
		  } 	
    }  
			  
		
	   public function cancel_route_return(Request $request)
		  { 
			$current=date("Y-m-d");
			$user_id=Session::get('user_id');
			DB::table('tbl_return_sales_header')
			 ->where('id', $request->return_id)
			 ->update([
					   'status'              => 'rejected',
					   'cancel_by'         => $user_id,
					    'cancel_date'       => $current,
					   'rejected_reason'     => $request->reason_name
					 ]);
			  return redirect(route('return_sales_list'))->with('successMessage','Status 
			  Rejected Successfully');
			  
		  }

		  public function get_material_detailsUom_route_return($id,$row)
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
 }
