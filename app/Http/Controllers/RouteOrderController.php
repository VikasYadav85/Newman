<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\RouteOrderModel;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel; 
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\OrderDetailsHistory;  
use App\Models\UserModel;  
use App\Models\TradingCenterModel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteOrderExport;
use PDF;    
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;
 
class RouteOrderController extends Controller
 {
	 public function list(Request $request)
	  {
		$current = Carbon::now();
		 
		$role=login_role_info();
	 
		if($role->is_route_access==1)
		{
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::orderBy('id', 'DESC')->where('status', '=', 'active')->whereNotIn('warehouse_type', [2])->WhereIn('id', explode(",",$role->warehouse_id))->get();
			//  $warehouse=WarehouseModel::OrderByDesc('id')->where('status', '=', 'active')->whereNotIn('warehouse_type', [0,2])->get();
		}
		else{
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse=WarehouseModel::orderBy('id', 'DESC')->whereNotIn('warehouse_type', [2])->where('status', '=', 'active')->get();
		}
		  return view('Route_Transaction.route_order_list',compact('route','warehouse'));
	  }
	  
	  public function route_order_list_ajax(Request $request)
    {
		$role = login_role_info();
		  $current_date=date("Y-m-d");
		if ($request->ajax()) {
		 
           $get_data = DB::table('tbl_route_order_header')
		     ->leftJoin('tbl_route', 'tbl_route_order_header.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_warehouse', 'tbl_route_order_header.warehouse_id', '=', 'tbl_warehouse.id') 
			 ->leftJoin('tbl_salesman', 'tbl_route_order_header.salesman_id', '=', 'tbl_salesman.id')
			 ->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
			 ->leftJoin('tbl_currency_type', 'tbl_route_order_header.currency_id', '=', 'tbl_currency_type.id')


			 ->leftJoin('tbl_trip_code', 'tbl_route_order_header.trip_id', '=', 'tbl_trip_code.id')

			 ->select('tbl_route_order_header.created_at','tbl_route_order_header.*',
			 'tbl_route_order_header.id',
			  'tbl_route.route_name','tbl_route.route_code','tbl_warehouse.warehouse_code',
			  'tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name',
			  'tbl_customer.customer_name','tbl_currency_type.currency_notation','tbl_trip_code.trip_code') 
			   ->orderBy('tbl_route_order_header.id', 'DESC'); 
			 
               if(count($request->all()) < 1)
		   {
			$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
		   }	
		   
			if($request->get('fromdates') != ''){
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
			}
		   if($request->get('warehouse') != ''){
			   $get_data->where('tbl_route_order_header.warehouse_id' ,$request->get('warehouse'));
		   }
		   if($request->get('route') != ''){

			 $get_data->where('tbl_route_order_header.route_id' ,$request->get('route'));

			}   

			if($role->is_route_access==1)
			{
				
				$get_data->whereIn('tbl_route_order_header.warehouse_id' ,explode(",",$role->warehouse_id));
			}
				 
			   $get_filtered_datas=$get_data->get()->all();
			//    dd($get_filtered_datas);
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
                 $stock_requests[$key]['order_number']=$get_filters->order_number;
                 $stock_requests[$key]['order_date']=date("d M Y h:i A",strtotime($get_filters->created_at));
                   $stock_requests[$key]['trip_code']=ucfirst($get_filters->trip_code);
                   $stock_requests[$key]['customer_name']=ucfirst($get_filters->customer_name);
                   $stock_requests[$key]['route_name']=ucfirst($get_filters->route_name);
                 $stock_requests[$key]['salesman_name']=ucfirst($get_filters->salesman_name);
                 $stock_requests[$key]['warehouse_name']=ucfirst($get_filters->warehouse_name);
                // $stock_requests[$key]['currency_notation']    =$get_filters->currency_notation;
                  $stock_requests[$key]['total_invoice_value']    =$get_filters->currency_notation .' '. number_format($get_filters->total_invoice_value,2);
                  $stock_requests[$key]['id']    = $get_filters->id;
				  $stock_requests[$key]['status']    = ucfirst($get_filters->status);
                 }
			  
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown">
				   <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                    <i class="fas fa-ellipsis-v"></i>
				  </button>
				   <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">

				  <a class="dropdown-item" href="route_order_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
				  </a> 
				  <a class="dropdown-item" href="route_order_export/'.$stock_requests['id'].'"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>

				  <a class="dropdown-item" href="route_order_pdf_export/'.$stock_requests['id'].'"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a>';
				  if($stock_requests['status']=='Pending'){
					$edit_button .='<a class="dropdown-item" href="route_order_edit/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul></div>';
					 } 
				  
				   
                 return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	   
   public function add()
	 {   
		$user_id=Session::get('user_id');	  
	 	  $result = DB::table('tbl_route_order_header')
		  ->select('tbl_route_order_header.order_number','tbl_route_order_header.id')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
				
		  if($result=='')
			{
			   $getcode = ManageCodeModel::where('id', 1)->first();
			   $last_code = $getcode->order_number;
			}
		  else
			{
			   $getcode = $result->order_number; 
			   $last_code = ++$getcode;
			}

		 // dd($result);
			$material_master = DB::table('tbl_material_master')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
				->orderBy('tbl_material_master.material_name', 'asc')
				->get()->all();
			
			  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');		  
			  $customer_type =CustomerModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '!=', 1);
			  $material =MaterialMasterModel::where('unit_price', '>', 0)
			  ->where('status', '=', 'active')
			  ->where('material_types_id', '=', '3')
			  ->orderBy('material_name', 'asc')->get();
			  //MaterialMasterModel::all()->sortByDesc('id')->where('efris_posted', '=', '1')->where('status', '=', 'active')->where('unit_price', '>', 0);	
			  
		/* LOGIN USER FUNCTION	   */
		$role=login_role_info();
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
			   
 
    	  return view('Route_Transaction.route_order',compact('last_code','customer_type','material_master','material_category','route','material','login_user'));
	 }
	 public function view($id)
	  {   
	
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_route_order_header')
		->leftJoin('tbl_trading_center', 'tbl_route_order_header.trading_center_id', '=', 'tbl_trading_center.id')
		->leftJoin('tbl_route', 'tbl_route_order_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
		->leftJoin('tbl_warehouse', 'tbl_route_order_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_currency_type', 'tbl_route_order_header.currency_id', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_salesman', 'tbl_route_order_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_user', 'tbl_route_order_header.created_user', '=', 'tbl_user.id')
		->leftJoin('tbl_user as u', 'tbl_route_order_header.cancel_by', '=', 'u.id')
		->leftJoin('tbl_user as us', 'tbl_route_order_header.approved_by', '=', 'us.id')
		 ->select('tbl_route_order_header.*', 'tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name','tbl_route.route_code','tbl_customer.customer_name','tbl_customer.customer_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation','tbl_user.first_name','u.first_name as uname','us.first_name as usname')->where('tbl_route_order_header.id', '=',$id)->get()->first();
		 

		 $get_data_details =DB::table('tbl_route_order_details')
		    ->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->select('tbl_route_order_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_order_details.header_id', '=', $id)
			->orderBy('tbl_material_master.material_name', 'asc')
			->get()->all();

			$get_data_details1 =DB::table('tbl_order_details_histories')
		    ->leftJoin('tbl_material_master', 'tbl_order_details_histories.material_id', '=', 'tbl_material_master.id')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_order_details_histories.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->select('tbl_order_details_histories.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')->where('tbl_order_details_histories.header_id', '=', $id)
			->orderBy('tbl_material_master.material_name', 'asc')
			->get()->all();
				  $login_user = DB::table('tbl_user')
				  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				  ->where('tbl_user.id', '=', $user_id)
				  ->get()->first();

				  if (is_object($get_data)) {
					return view('Route_Transaction.route_order_view',compact('get_data','get_data_details','login_user','get_data_details1'));
				    }  
				  else
				   {			
			 		return redirect(route('route_order_list'))->with('alertMessage', "No Record Found");
			    	}

	 }

	 public function edit($id)
	 {   
        // dd($id); 
		$user_id=Session::get('user_id');	  
		$get_data=DB::table('tbl_route_order_header')
		    ->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
		    ->select('tbl_route_order_header.*','tbl_customer.customer_category')->where('tbl_route_order_header.id',$id)->first();

			if (!is_object($get_data))
			 {
				return redirect(route('route_order_list'))->with('alertMessage', "No Record Found");
			 }  
			

		$result = DB::table('tbl_route_order_header')
	   ->select('tbl_route_order_header.*')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
			 
	   if($result=='')
		 {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->order_number;
		 }
	   else
		 {
			$getcode = $result->order_number; 
			$last_code = ++$getcode;
		 }
 
	  // dd($result);
		  $material_master = DB::table('tbl_material_master')
			 ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			 ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
			 ->orderBy('tbl_material_master.material_name', 'asc')
			 ->get()->all();
		 
		   $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');		  
		   $customer_type =CustomerModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '!=', 1);
		   $material =MaterialMasterModel::where('status', '=', 'active')->where('unit_price', '>', 0)->orderBy('tbl_material_master.material_name', 'asc')->get()->all();	
		   
			/* LOGIN USER FUNCTION	   */
			$role=login_role_info();
			if($role->is_route_access==1)  
			{
				$route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",",$role->route_id))->get();
				
			}
			else{

				$route =RouteModel::where('status', '=', 'active')->OrderByDesc('id')->get();
			}
 
		    $get_data_tranding=TradingCenterModel::all()->sortByDesc('id')->where('route_id','=',$get_data->route_id)->where('status', '=', 'active');
        
		    $get_data_salesman=SalesmanModel::all()->sortByDesc('id')->where('route_id','=',$get_data->route_id)->where('status', '=', 'active');
   
			$get_data_customer=CustomerModel::all()->sortByDesc('id')->where('trading_center_id', '=', $get_data->trading_center_id)->where('customer_type', '=', 1)->where('status', '=', 'active');

			$get_data_details =DB::table('tbl_route_order_details')	  
			->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_route_order_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.material_category_new_id','tbl_material_master.material_category_id',
			'tbl_material_master.brand','tbl_material_master.vat as material_vat','tbl_unit_of_measurement.uom_name',
			'tbl_unit_of_measurement.unit_notation','tbl_material_master.material_name','tbl_material_master.material_category_new_id','tbl_material_master.material_category_id','tbl_material_master.brand','tbl_material_master.vat as material_vat')
			->where('tbl_route_order_details.header_id','=', $id)
			->orderBy('tbl_material_master.material_name', 'asc')
			->get()->all();
            //    dd($get_data_details); 
		   $login_user = DB::table('tbl_user')
		   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		   ->where('tbl_user.id', '=', $user_id)
		   ->get()->first();
			//dd($login_user); 
	   return view('Route_Transaction.route_order_edit',compact('last_code','customer_type','material_master','material_category','route','material','login_user','get_data','get_data_tranding','get_data_salesman','get_data_customer','get_data_details'));
	
	}

	public function save(Request $request)
	{ 
		     
	    $material_name       = explode(",",$request->material_name);
		$uom                 = explode(",",$request->uom);
		$brand               = explode(",",$request->brand);
		$material_category   = explode(",",$request->material_category);
		$quantity            = explode(",",$request->quantity);
		$rowm                = explode(",",$request->rowm);
		$is_greatter_qty     = explode(",",$request->is_greatter_qty);
		$packing_size        = explode(",",$request->packing_size);
		$begpacking_size     = explode(",",$request->begpacking_size);
		$pricing_plan        = explode(",",$request->pricing_plan);
		$vat                 = explode(",",$request->vat);
		$isvat               = explode(",",$request->isvat);
		$price               = explode(",",$request->price);
		$net_amount          = explode(",",$request->net_amount);
		$discount            = explode(",",$request->discount);
		$discount_id         = explode(",",$request->discount_id);
		$discount_type       = explode(",",$request->discount_type);
		$gross               = explode(",",$request->gross);
		$total               = explode(",",$request->total);
		 
	 $current = Carbon::now();
	 $user_id=Session::get('user_id');

	 $salesman = DB::table('tbl_salesman')
		->select('tbl_salesman.id as salesman_id','tbl_salesman.route_id','tbl_route.region_id','tbl_route.sub_region_id')
		->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
		->where('tbl_salesman.id', '=', $request->salesman_id)
		->get();
    
	$login_user = DB::table('tbl_user')
	 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
	 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
	 ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
	 'tbl_company.menu_id','tbl_user.company_id')
	 ->where('tbl_user.id', '=', $user_id)
	 ->get()->first();
	   $time = date('H:i:s');

	  if($request->updated_id){

		DB::beginTransaction();
		try{
		 $data3=array
		 (
			
		//	'vat_flag'               =>  $request->vat_flag_store, 
			'order_number'           =>  $request->order_number, 
		   'currency_id'            =>  $login_user->currency_id,
		   'warehouse_id'           =>  $request->warehaouse_id,
		   'salesman_id'            =>  $request->salesman_id,
		   'created_by_salesman'    =>  0,
		   'order_date'             =>  $request->invoice_date,
		   'customer_id'            =>  $request->customer_type,
		   'remark'                 =>  $request->comment,
		   'order_type_id'          =>  1, 
		   'region_id'              =>  $salesman[0]->region_id,
		   'subregion_id'           =>  $salesman[0]->sub_region_id,
		   'total_discount'         =>  $request->discount_amount_totali,
		   'route_id'               =>  $request->route_id1,
		   'trading_center_id'      =>  $request->trading_center,
		   'total_gross'            =>  $request->gross_amount_totali,
		   'net_total_amount'       =>  $request->net_amount_totali,
		   'total_vat'              =>  $request->vat_amount_totali,
		   'company_id'             =>  $login_user->company_id,
		   'total_invoice_value'    =>  $request->invoice_amount_totali,
		   'footer_total'           =>  $request->footer_totali,
		   'updated_at'             =>  $current,
		   'route_delivery_date'    =>  $request->route_delivery_date, 
		   'updated_user'           =>  $user_id,
			
		);  
         
	 
		 $header_id =DB::table('tbl_route_order_header')->where('id',$request->updated_id)->update($data3);
		 
		 $detaildfd= DB::table('tbl_route_order_details')
				 ->where('header_id', $request->updated_id)
				 ->get()->first();
		 if($detaildfd!='')   
		 {
			 $detaildfd= DB::table('tbl_route_order_details')
				 ->where('header_id', $request->updated_id)
				 ->delete();   
			 
		 }

		 $get_material= DB::table('tbl_order_details_histories')
		 ->select('count','header_id')
		 ->where('header_id',$request->updated_id)
		 ->orderby('id','desc')
		 ->first();

			 if(count($material_name)>0)
			 {
				 foreach($material_name as $key => $n)
				 {
					 if($quantity[$key ]!='')
					 {
					 
						 $data2=array
						 (
						 'material_id'    => $material_name[$key ],
						 'header_id'      => $request->updated_id,
						 'uom_id'         => $uom[$key],
						 'unite_price'    => $price[$key ],
						 'gross_total'    => $gross[$key ],
						 'vat'            => $vat[$key ],
						 'total'          => $total[$key ],
						 'net_amount'     => $net_amount[$key ],
						 'quantity'       => $quantity[$key ],
						 'pricing_plan'   => $pricing_plan[$key ],
						 'discount'       => $discount[$key ],
						 'discount_id'    => $discount_id[$key ],
						 'base_qty'       => $packing_size[$key ],
						 'updated_at'     => $current,
						 );
						 DB::table('tbl_route_order_details')->where('header_id', $request->updated_id)->insert($data2);

						
					    if($get_material==''){
						$i='null';
					     }else{
							   $i=$get_material->count+1;
								$data2=array
								(
								'material_id'    => $material_name[$key],
								'header_id'      => $request->updated_id,
								'uom_id'         => $uom[$key ],
								'unite_price'    => $price[$key ],
								'gross_total'    => $gross[$key ],
								'vat'            => $vat[$key ],
								'total'          => $total[$key ],
								'net_amount'     => $net_amount[$key ],
								'quantity'       => $quantity[$key ],
								'pricing_plan'   => $pricing_plan[$key ],
								'discount'       => $discount[$key ],
								'discount_id'    => $discount_id[$key ],
								'base_qty'       => $packing_size[$key ],
								'updated_at'     =>  $current,
								'count'          => $i,
								);
								 
								DB::table('tbl_order_details_histories')->insert($data2);
						  }
						  
					 } 
					 
				 }
		 
			 } 
 
		    DB::commit();
		    return ajax_response(true, [],'', "Route Order Updated Successfully", $this->success);           
				  
			}

			catch (\Exception $exception) {
				// Rollback the transaction if an exception occurs
				DB::rollback();
			
				// Return an error response with the exception message
				return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
			} catch (\Throwable $exception) {
				// Rollback the transaction if a throwable occurs
				DB::rollback();
			
				// Return an error response with a generic message
				return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
			}
		 }
	  else{

		DB::beginTransaction();
		try{
   

			$result = DB::table('tbl_route_order_header')
				->select('tbl_route_order_header.order_number','tbl_route_order_header.id')
				->where('created_by_salesman', '=', '0')
				->where('order_number', $request->order_number)
				->orderByDesc('id')
				->first();
		 
			if ($result === null) {

				$last_code = $request->order_number;
					
			} else {
		
				$getcode = $result->order_number; 
				$last_code = ++$getcode;
						
			}   
 
	        $data3=array
				(
				  'vat_flag'               =>  $request->vat_flag_store, 
				  'order_number'        =>  $last_code, 
				  'currency_id'         =>  $login_user->currency_id,
				  'warehouse_id'        =>  $request->warehaouse_id,
				  'salesman_id'         =>  $request->salesman_id,
				  'created_by_salesman' => 0,
				  'order_date'          =>  $request->invoice_date,
				  'customer_id'         =>  $request->customer_type,
				  'remark'              =>  $request->comment,
				  'order_type_id'       =>  1, 
			      'region_id'           =>  $salesman[0]->region_id,
				  'subregion_id'        =>  $salesman[0]->sub_region_id,
				  'total_discount'      =>  $request->discount_amount_totali,
				  'route_id'            =>  $request->route_id1,
				  'trading_center_id'   =>  $request->trading_center,
				  'total_gross'         =>  $request->gross_amount_totali,
				  'net_total_amount'    =>  $request->net_amount_totali,
				  'total_vat'           =>  $request->vat_amount_totali,
				  'company_id'          =>  $login_user->company_id,
			      'total_invoice_value' =>  $request->invoice_amount_totali,
				  'footer_total'        =>  $request->footer_totali,
				  'created_at'          =>  $current,
				  'route_delivery_date' =>  $request->route_delivery_date, 
				  'created_user'        =>  $user_id,				   
			   );   
			   
			  // dd($request,$data3);
			 
			  $header_id =DB::table('tbl_route_order_header')->insertGetId($data3);
  
	   if(count($material_name)>0)
		 {
		   foreach($material_name as $key => $n)
			 {
			   if($quantity[$key ]!='')
				  {
				   $data2=array
					 (
					  'material_id'    => $material_name[$key ],
					  'header_id'      => $header_id,
					  'uom_id'         => $uom[$key ],
					  'unite_price'    => $price[$key ],
					  'gross_total'    => $gross[$key ],
					  'vat'            => $vat[$key ],
					  'total'          => $total[$key ],
					  'net_amount'     => $net_amount[$key ],
					  'quantity'       => $quantity[$key ],
					  'pricing_plan'   => $pricing_plan[$key ],
                      'discount'       => $discount[$key ],
					  'discount_id'    => $discount_id[$key ],
					  'base_qty'       => $packing_size[$key ],
					  'created_at'     => $current,
					 );
					 DB::table('tbl_route_order_details')->insert($data2);
					 // DB::table('tbl_order_details_histories')->insert($data2);

					 $data2=array
					 (
					  'material_id'     => $material_name[$key ],
					  'header_id'       => $header_id,
					  'uom_id'          => $uom[$key ],
					  'unite_price'     => $price[$key ],
					  'gross_total'     => $gross[$key ],
					  'vat'             => $vat[$key ],
					  'total'           => $total[$key ],
					  'net_amount'      => $net_amount[$key ],
					  'quantity'        => $quantity[$key ],
					  'pricing_plan'    => $pricing_plan[$key ],
                      'discount'        => $discount[$key ],
					  'discount_id'     => $discount_id[$key ],
					  'base_qty'        => $packing_size[$key ],
					  'created_at'      => $current,
					  'count'           => 1,
					 );
					 DB::table('tbl_order_details_histories')->insert($data2);
				   
				 } 
				 
			}
	  
		}

			
		DB::commit();
		return ajax_response(true, [],'', "Route Order Uploaded Successfully", $this->success);           
				  
	  }

	  catch (\Exception $exception) {
		 
		DB::rollback();
             $errorCode = $exception->getCode();
                
			if ($errorCode == 1062 || $errorCode == 23000) {
				 
				$errorMessage = $exception->getMessage();
 
				if (strpos($errorMessage, 'Duplicate entry') !== false) {
					 
					return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
				}else{
					return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
				}
			}
			return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
		// if ($exception->getCode() == 23000) {
		// 	return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
		// }else{
		// 	return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
		// }
	  
	} catch (\Throwable $exception) {
		 
		DB::rollback();
	 
		return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
	}
 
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
	  
	  
	  public function salesman_order($id)
      {
			$get_data = SalesmanModel::where('status', 'active')
				->whereRaw("FIND_IN_SET(?, delivery_route)", [$id])
				->orderBy('id', 'desc')
				->get();
  /*   dd($get_data ); */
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
			 
		
		$get_data=CustomerModel::all()->sortByDesc('id')->where('trading_center_id', '=', $id1)->where('customer_type', '=', 1)->where('status', '=', 'active');
		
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
	  
	 public function get_material()
      {
		
		$material = MaterialMasterModel::where('unit_price', '>', 0)
		->where('status', '=', 'active')
		
		->where('material_types_id', '=', '3')
		->orderBy('material_name', 'asc')->get();
		//MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('efris_posted', '=', '1')->where('status', '=', 'active');
	
		?>
		<option  value="">     </option>
		<?php
		foreach($material as $material_name)
		  {
			?>
			<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
			<?php		
		  }
		 
	  }
		 
     public function get_material_price($warehouse,$id,$val)
	  {
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
		$alt_uom = explode(",",$material->alt_uom);
		$key = array_search($id, $alt_uom);
		$alt_unit_price = explode(",",$material->alt_unit_price);
		echo $alt_unit_price[$key];
			
	  }

	 public function get_material_vat($id)
	  {
	 
		$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	

		echo $material_vat->vat;
				
	  }
		
	 public function check_availbl_stock($warehouse,$id,$val)
	  {
	  //dd($warehouse);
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
	     ->where('dheader.product_distribution','=','2') 
		 ->orderBy('dheader.id', 'DESC')
		 ->get();

		
       if(count($get_data_details)>0){
		$discount_item=1;

	   }

		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        
		$alt_uom = explode(",",$material->alt_uom);
	   
		$key = array_search($id, $alt_uom);
	   
		$alt_alt_packing_size = explode(",",$material->alt_packing_size);

		echo $alt_alt_packing_size[$key].'-'.$material->id.'-'.$material->brand.'-'.$discount_item;
	  }
	   
     public function get_material_detailsUom($id,$row)
	  {
		$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		t1.alt_uom) WHERE t1.`id`='.$id.'');
		
		$get_material_price=MaterialMasterModel::find($id);
		
		$alt_unit_price = explode(",",$get_material_price->alt_unit_price);
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);

	    foreach($material_master as $key=>$data)
		  {
				
			?>
			<option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option> 
			<?php
 
		  }
	  }

     public function get_routename_filter($id,$url_route)
      {
    
		$route =RouteModel::all()->sortByDesc('id')->where('warehouse_id', '=', $id)->where('status', '=', 'active');	
		?>

		<option  value="">     </option>
		<?php
		foreach($route as $route_name)
          {
			?>
			<option <?php if ($route_name->id==$url_route) { echo "selected";}  ?> value="<?php echo $route_name->id ?>"> <?php echo $route_name->route_code ?> - <?php echo ucfirst($route_name->route_name) ?> </option>	
			<?php		
		  }		
      }
	  
	  public function export($id)
	  {
		 return Excel::download(new RouteOrderExport($id),'route_order.xlsx');
		 
		 //return response()->json($get_data);
	  }
	  
	   public function exportpdf($id)
	  { 
		  	$get_data = DB::select("SELECT riheader.*, route.route_name,route.route_code,
			customer.customer_code,customer.customer_name,customer.address,customer.city_id,customer.country_id,customer.tin_no,
			customer.contact_no,customer.email,city.city_name,country.country_name,
			warehouse.warehouse_code,warehouse.warehouse_name,
			salesman.salesman_name,salesman.salesman_code,currency.currency_notation,
			company.company_name,company.address as c_address,company.email_id,company.company_logo,company.company_tin_no ,company.contact_no as c_contact_no
			,u.first_name,us.first_name as fname,tbl_payment_term.payment_term
			FROM tbl_route_order_header as riheader
			LEFT JOIN tbl_route as route on riheader.route_id=route.id
			LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
			LEFT JOIN tbl_city as city on customer.city_id=city.id
			LEFT JOIN tbl_country as country on customer.country_id=country.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
			LEFT JOIN tbl_company as company on salesman.company_id=company.id  
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id
			LEFT JOIN tbl_user as u on riheader.created_user=u.id
			LEFT JOIN tbl_user as us on riheader.approved_by=us.id
			LEFT JOIN tbl_payment_term on customer.payment_term=tbl_payment_term.id
		 
			WHERE riheader.id=".$id."");
			
		//   dd($get_data);
		  $get_data_details =DB::table('tbl_route_order_details')
		 

		  ->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
  
		  ->select('tbl_route_order_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_order_details.header_id', '=', $id)->get()->all();
			
				 $pdf=PDF::loadView('export.pdf.route_order_pdf',compact('get_data','get_data_details'));
		  
         return  $pdf->download('routeorder.pdf'); 
			  
	  }
	  
	  
  public function approval($id)
	  { 
		//dd($id->customer_id);
	  	$current = Carbon::now();
		$user_id=Session::get('user_id');
	   	$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();

		

			$currents = Carbon::now()->format('Y-m-d H:i:s'); 
			$get_data = DB::table('tbl_route_order_header')
			->where('tbl_route_order_header.id', '=', $id)
			->update([  'status'         => 'approved',
						 'approved_date'  => $currents,
						 'approved_by'    => $user_id 
					]);

		$get_data_details =DB::table('tbl_route_order_details')
		    ->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->select('tbl_route_order_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_order_details.header_id', '=', $id)->get()->all();
			foreach($get_data_details  as $details){
				if($details->quantity<1){
                     
					$get_data = DB::table('tbl_route_order_header')
					->where('tbl_route_order_header.id', '=', $id)
					->update([  'status'         => 'pending',
								'approved_date'  => null,
								'approved_by'    => null 
							]);
							
					return redirect(route('route_order_list'))->with('successMessage','Quantity 0 does not allowed');

				}

			}
		
	  			   
	 
	 	   return redirect(route('route_order_list'))->with('successMessage','Route Order Approved  Successfully'); 

     	}  
	  
	 public function cancel_route_orders(Request $request)
		{
	
		  $current = Carbon::now()->format('Y-m-d H:i:s'); 
		  $user_id=Session::get('user_id');	
		  DB::table('tbl_route_order_header')
		   ->where('id', $request->route_id)
		   ->update([
					 'status'        => 'rejected',
				     'cancel_by'     => $user_id,
				     'cancel_date'   => $current,
					 'rejected_reason'         => $request->reason_name
				   ]);
			return redirect(route('route_order_list'))->with('successMessage','Status 
			Rejected Successfully');
			
		}




		public function get_api_history($id)
	  {   
	// dd($id);
	 $fields = array();
	   $return_data1 = array();
	   $today = Carbon::now()->format('Y-m-d'); 
	   $get_data=DB::table('tbl_route_order_header') 
		 ->select('tbl_route_order_header.id',
		   'tbl_route_order_header.route_id',
		   'tbl_route_order_header.salesman_id',
		   'tbl_route_order_header.customer_id',
		   'tbl_route_order_header.order_date',
		   'tbl_route_order_header.route_delivery_date',
		   'tbl_route_order_header.subregion_id',
		   'tbl_route_order_header.order_number',
		   'tbl_route_order_header.region_id',
		   'tbl_route_order_header.trading_center_id',
		   'tbl_route_order_header.warehouse_id',
		   'tbl_route_order_header.currency_id',
		   'tbl_route_order_header.total_gross',
		   'tbl_route_order_header.total_vat', 
		   'tbl_route_order_header.net_total_amount',
		   'tbl_route_order_header.total_discount',
		   'tbl_route_order_header.status', 
		   'tbl_route_order_header.total_invoice_value',
		   'tbl_route_order_header.footer_total',
		   )
		   ->where('tbl_route_order_header.salesman_id','=',$id)
		   ->where('tbl_route_order_header.created_by_salesman','=',1)
		  
		  ->get(); 
		//   dd($get_data);
	   if($get_data!='')
		 {		             
		  foreach($get_data as $key => $details)	
		  {
			  $return_data1[$key]['id']                           = $get_data[$key]->id;
			  $return_data1[$key]['order_number']                 = $get_data[$key]->order_number;
			  $return_data1[$key]['route_id']                     = $get_data[$key]->route_id;
			  $return_data1[$key]['salesman_id']                  = $get_data[$key]->salesman_id;
			  $return_data1[$key]['customer_id']                  = $get_data[$key]->customer_id;
			  $return_data1[$key]['order_date']                   = $get_data[$key]->order_date;
			  $return_data1[$key]['route_delivery_date']          = $get_data[$key]->route_delivery_date;
			  $return_data1[$key]['warehouse_id']                 = $get_data[$key]->warehouse_id;
			  $return_data1[$key]['subregion_id']                 = $get_data[$key]->subregion_id;
			  $return_data1[$key]['region_id']                    = $get_data[$key]->region_id;
			  $return_data1[$key]['trading_center_id']            = $get_data[$key]->trading_center_id;
			  $return_data1[$key]['currency_id']                  = $get_data[$key]->currency_id;
			  $return_data1[$key]['total_gross']                  = $get_data[$key]->total_gross;
			  $return_data1[$key]['total_vat']                    = $get_data[$key]->total_vat;
			  $return_data1[$key]['total_discount']               = $get_data[$key]->total_discount;
			  $return_data1[$key]['net_total_amount']             = $get_data[$key]->net_total_amount;
			  $return_data1[$key]['total_order_value']            = $get_data[$key]->total_invoice_value;
			  $return_data1[$key]['footer_total']                 = $get_data[$key]->footer_total;
			  $return_data1[$key]['status']                       = ucfirst($get_data[$key]->status);
			  
			  $get_material_data=DB::table('tbl_route_order_details')
			  ->leftJoin('tbl_material_master','tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
			  ->leftJoin('tbl_unit_of_measurement','tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			  ->select('tbl_route_order_details.id',
			  'tbl_route_order_details.header_id',
			  'tbl_route_order_details.material_id',
			  'tbl_route_order_details.uom_id',
			  'tbl_route_order_details.quantity',
			  'tbl_route_order_details.total',
			  'tbl_route_order_details.gross_total',
			  'tbl_route_order_details.vat',
			  'tbl_route_order_details.net_amount',
			  'tbl_route_order_details.unite_price',
			  'tbl_material_master.material_code',
			  'tbl_material_master.material_name',
			  'tbl_unit_of_measurement.unit_notation' 
			  )
			  ->where('tbl_route_order_details.header_id','=',$get_data[$key]->id)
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
	    // 
$get_material_data=DB::table('tbl_order_details_histories')
->leftJoin('tbl_material_master','tbl_order_details_histories.material_id', '=', 'tbl_material_master.id')
->leftJoin('tbl_unit_of_measurement','tbl_order_details_histories.uom_id', '=', 'tbl_unit_of_measurement.id')
->select('tbl_order_details_histories.id',
'tbl_order_details_histories.header_id',
'tbl_order_details_histories.material_id',
'tbl_order_details_histories.uom_id',
'tbl_order_details_histories.quantity',
'tbl_order_details_histories.total',
'tbl_order_details_histories.gross_total',
'tbl_order_details_histories.vat',
'tbl_order_details_histories.net_amount',
'tbl_order_details_histories.unite_price',
'tbl_material_master.material_code',
'tbl_material_master.material_name',
'tbl_unit_of_measurement.unit_notation'  
)
->where('tbl_order_details_histories.header_id','=',$get_data[$key]->id)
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
// 
	  }
	

	 }	
		     if(count($get_data)>0)
			 {  
			  return array('Result'=>$return_data1 , 'API_Status' => 1, 'Message' => " Order Details");
			 }
			 else
			 {
			  return array('Result'=>[], 'API_Status' => 0, 'Message' => "No Data Found");
			 } 

	 }


	   
 }
?>
