<?php

namespace App\Http\Controllers;
use App\Models\WarehouseModel;
use Illuminate\Http\Request;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\TransactionInvoiceMaster;
use App\Models\UserModel;
use App\Models\OutstandingModel;
use App\Models\TradingCenterModel;
use App\Models\LoginDetailsModels;
use Carbon\Carbon;
use Session;
use PDF;
use QrCode;
use App\Exports\RouteInvoiceExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class SalesmanInvoiceController extends Controller
{
	public function list(Request $request)
	{
		$role = login_role_info();

		if ($role->is_route_access == 1) {
			$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",", $role->route_id));
			$warehouse = WarehouseModel::OrderByDesc('id')->where('status', '=', 'active')->whereNotIn('warehouse_type', [2])->WhereIn('id', explode(",", $role->warehouse_id))->get();
		} else {
			$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse = WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type', [2])->where('status', '=', 'active')->get();
		}

		return view('Route_Transaction.salesman_invoice_list', compact('route', 'warehouse'));
	}

	public function route_invoice_list_ajax(Request $request)
	{
		ini_set('memory_limit', -1);

		if ($request->ajax()) {

			$role = login_role_info();
			$current_date = date("Y-m-d");
			$where = "";
			if (count($request->all()) < 1) {
				$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '" . $current_date . "' and '" . $current_date . "'";
			}
			if ($request->fromdate != '') {
				$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '" . $request->fromdate . "' and '" . $request->todate . "'";
			}

			if ($request->warehouse_id != '') {
				$where .= "AND warehouse.id = '" . $request->warehouse_id . "'";
			}

			if ($request->route1 != '') {
				$where .= "AND route.id = '" . $request->route1 . "'";
			}
			/* 			 if($role->is_route_access==1)
						 {
							 
							 $where .= "AND route.id = '".$role->route_id."'";
						 } */

			if ($role->is_route_access == 1) {
				$where .= "AND riheader.warehouse_id in(" . $role->warehouse_id . ")";
			}

			$get_data = DB::select("SELECT riheader.*, route.route_name,route.route_code,warehouse.warehouse_code,warehouse.warehouse_name,salesman.salesman_name,salesman.salesman_code,customer.customer_code,customer.customer_name,currency.currency_notation 
			 ,tbl_route_delivery_header.route_delivery_number,trip_t.trip_code
			 FROM tbl_route_invoice_header as riheader
			 LEFT JOIN tbl_route as route on riheader.route_id=route.id
			 LEFT JOIN tbl_route_delivery_header on riheader.delivery_id=tbl_route_delivery_header.id
			 LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			 LEFT JOIN tbl_customer as customer on riheader.customer_name=customer.id
			 LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
 
			 LEFT JOIN tbl_trip_code as trip_t on riheader.trip_id=trip_t.id 
 
			 LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
			 WHERE  riheader.is_counter = '0' AND riheader.reverse_flag = '0' " . $where . "  ORDER BY id DESC");
			$stock_requests = array();
			foreach ($get_data as $key => $get_filters) {

				if ($get_filters->reverse_flag == 1) {
					$reversed = "(REVERSED)";
				} else if (($get_filters->reverse_flag == 0)) {
					$reversed = $get_filters->route_delivery_number;
				}

				if ($get_filters->latitude && $get_filters->longitude) {
					// $class = '<span data-lat="' . $get_filters->latitude . '" data-lng="' . $get_filters->longitude . '"><i class="fa fa-map-marker" style="font-size:48px;color:red"></i></span>';
					$class = '<i class="fa fa-map-marker" style="font-size:48px;color:red"></i>';

				} else {
					$class = "";

				}

				$dates = "2023-04-01";
				$stock_requests[$key]['invoice_number'] = $get_filters->invoice_number;
				$stock_requests[$key]['delivery_id'] = $reversed;
				$stock_requests[$key]['invoice_date'] = date("d M Y g:i a", strtotime($get_filters->invoice_date));
				$stock_requests[$key]['trip_code'] = ucfirst($get_filters->trip_code);
				$stock_requests[$key]['customer_name'] = ucfirst($get_filters->customer_name);
				$stock_requests[$key]['warehouse_name'] = ucfirst($get_filters->warehouse_name);
				$stock_requests[$key]['route_name'] = ucfirst($get_filters->route_name);
				$stock_requests[$key]['salesman_name'] = ucfirst($get_filters->salesman_name);
				$stock_requests[$key]['ura_invoiceNo'] = $get_filters->ura_invoiceNo;
				$stock_requests[$key]['total_invoice_value'] = $get_filters->currency_notation . ' ' . number_format($get_filters->total_invoice_value, 2);
				$stock_requests[$key]['efris_posted'] = $get_filters->efris_posted;
				$stock_requests[$key]['reverse_flag'] = $get_filters->reverse_flag;
				$stock_requests[$key]['latitude'] = $get_filters->latitude;
				$stock_requests[$key]['longitude'] = $get_filters->longitude;
				$stock_requests[$key]['id'] = $get_filters->id;
				$stock_requests[$key]['created_at'] = date("Y-m-d", strtotime($get_filters->created_at));
				$stock_requests[$key]['date'] = $dates;

			}

			return Datatables::of($stock_requests)
				->addColumn('action', function ($stock_requests) {
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
				   <a class="dropdown-item" href="salesman_invoice_view/' . $stock_requests['id'] . '">
				   <i class="fas fa-eye" aria-hidden="true"> View</i> </a>
				   <a class="dropdown-item" href="route_invoice_export/' . $stock_requests['id'] . '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
				   <a class="dropdown-item" href="route_invoice_pdf/' . $stock_requests['id'] . '">
				   <i class="fas fa-download" aria-hidden="true"> PDF </i> </a>';

					//    if($stock_requests['efris_posted']=='0' && $stock_requests['reverse_flag']=='0' && $stock_requests['created_at'] >= "2023-05-01" ){
					// 	 $edit_button .='<a class="dropdown-item" id="click_sync_efris" href="route_invoice_ifris_details/' .$stock_requests['id']. '"><i class="fas fa-sync"  aria-hidden="true"> Sync</i> </a> ';
					//    }  
	
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
		}

	}

	public function view($id)
	{

		$user_id = Session::get('user_id');
		$get_data = DB::table('tbl_route_invoice_header')

			->leftJoin('tbl_route_delivery_header', 'tbl_route_invoice_header.delivery_id', '=', 'tbl_route_delivery_header.id')

			->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_user as usn', 'tbl_route_invoice_header.reverse_by', '=', 'usn.id')
			->leftJoin('tbl_user as us', 'tbl_route_invoice_header.created_user', '=', 'us.id')
			->select('tbl_route_invoice_header.*', 'tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name', 'tbl_route.route_code', 'tbl_customer.customer_name', 'tbl_customer.customer_code', 'tbl_warehouse.warehouse_name', 'tbl_warehouse.warehouse_code', 'tbl_salesman.salesman_name', 'tbl_salesman.salesman_code', 'tbl_currency_type.currency_notation', 'usn.first_name as reverse_uname', 'us.first_name as r_uname', 'tbl_route_delivery_header.route_delivery_number')
			->where('tbl_route_invoice_header.id', '=', $id)->get()->first();

		if (!is_object($get_data)) {
			return redirect(route('salesman_invoice_list'))->with('alertMessage', "No Record Found");
		} else {

			if ($get_data->efris_posted == 1) {
				$efris = "Posted";
			} else {
				$efris = "Not Posted";
			}

			if (isset($get_data->efris_return_flag)) {
				$efrisreturn = "Created";
			} else {
				$efrisreturn = "Not Created";
			}

			$get_data_details = DB::table('tbl_route_invoice_details')

				->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')

				->select('tbl_route_invoice_details.*', 'tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code', 'tbl_unit_of_measurement.unit_notation')->where('tbl_route_invoice_details.header_id', '=', $id)->orderBy('tbl_material_master.material_name', 'asc')->get()->all();

			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_user.first_name')
				->where('tbl_user.id', '=', $get_data->created_user)
				->get()->first();

			return view('Route_Transaction.salesman_invoice_view', compact('get_data', 'get_data_details', 'login_user', 'efris', 'efrisreturn', 'user_id'));
		}

	}

	public function add()
	{

		$role = login_role_info();

		$user_id = Session::get('user_id');
		$result = DB::table('tbl_route_invoice_header')
			->select('tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.id')->where('created_by_salesman', '=', '0')->where('is_counter', '=', '0')->get()->sortByDesc('id')->first();

		if ($result == '') {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->invoice_number_code;
		} else {
			$getcode = $result->invoice_number;
			$last_code = ++$getcode;
		}

		$material_master = DB::table('tbl_material_master')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
			->orderBy('tbl_material_master.material_name', 'asc')
			->get()->all();

		$material_category = MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$customer_type = CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', 1);

		$material = MaterialMasterModel::where('unit_price', '>', 0)->where('efris_posted', '=', '1')->where('status', '=', 'active')->orderBy('material_name', 'asc')
			->get()->all();
		;

		if ($role->is_route_access == 1) {
			$route = RouteModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",", $role->route_id))->get();
		} else {
			$route = RouteModel::where('status', '=', 'active')->OrderByDesc('id')->get();
		}

		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_user.first_name')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		return view('Route_Transaction.salesman_invoice', compact('last_code', 'customer_type', 'material_master', 'material_category', 'route', 'material', 'login_user'));
	}

	public function save(Request $request)
	{
		ini_set('memory_limit', '-1');
		// dd($request);
		$material_name = explode(",", $request->material_name);
		$uom = explode(",", $request->uom);
		$quantity = explode(",", $request->quantity);
		$price = explode(",", $request->price);
		$discount = explode(",", $request->discount);
		$vat = explode(",", $request->vat);
		$net_amount = explode(",", $request->net_amount);
		$gross = explode(",", $request->gross);
		$total = explode(",", $request->total);
		$packing_size = explode(",", $request->packing_size);
		$begpacking_size = explode(",", $request->begpacking_size);
		$pricing_plan = explode(",", $request->pricing_plan);
		$discount_id = explode(",", $request->discount_id);

		$salesman = DB::table('tbl_salesman')
			->select('tbl_salesman.id as salesman_id', 'tbl_salesman.route_id', 'tbl_route.region_id', 'tbl_route.sub_region_id')
			->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
			->where('tbl_salesman.id', '=', $request->salesman_id)
			->get();

		$current = Carbon::now();
		$time = date('H:i:s');

		$invoice_date = Carbon::parse($request->invoice_date)->format('Y-m-d H:i:s');

		$user_id = Session::get('user_id');

		$get_region_subregion = DB::table('tbl_customer')
			->select('tbl_customer.id', 'tbl_customer.region', 'tbl_customer.sub_region')
			->where('tbl_customer.id', '=', $request->customer_type)
			->get()->first();


		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select(
				'tbl_user.id',
				'tbl_company.currency_id',
				'tbl_currency_type.currency_notation',
				'tbl_currency_type.id as currency_id',
				'tbl_company.menu_id',
				'tbl_user.company_id'
			)
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		$date = str_replace('/', '-', $request->invoice_date);
		$newDate = date("d-m-Y", strtotime($date));

		//getting credit days of customer
		$customer_creditdays = DB::table('tbl_customer')
			->select('tbl_customer.credit_days')->where('tbl_customer.id', '=', $request->customer_type)
			->get()->first();

		//adding credit days with current date
		$current_date = date("Y-m-d");
		$date = date_create($current_date);
		date_add($date, date_interval_create_from_date_string(" " . (isset($customer_creditdays->credit_days) ? $customer_creditdays->credit_days : '0') . " days"));
		$due_date = date_format($date, "Y-m-d");

		DB::beginTransaction();
		try {

			DB::table('tbl_route_delivery_header')
				->where('id', $request->delivery_id)
				->update([
					'is_invoice' => '1'
				]);


			if ($request->delivery_id != "null") {
				$check_delivery_id = DB::table('tbl_route_invoice_header')
					->leftJoin('tbl_user', 'tbl_route_invoice_header.created_by', '=', 'tbl_user.id')
					->select('tbl_route_invoice_header.delivery_id', 'tbl_user.first_name')
					->where('tbl_route_invoice_header.delivery_id', $request->delivery_id)
					->get()->first();

				if (is_object($check_delivery_id)) {

					DB::rollback();
					return ajax_response(false, [], '', 'Route Invoice Already Created Against This Delivery! By  ' . $check_delivery_id->first_name, $this->unauthorized);
				}

			}


			if ($request->delivery_id != "null") {

				$delivery_salesman = DB::table('tbl_route_delivery_header')
					->select('tbl_route_delivery_header.delivery_salesmain_id')
					->where('id', $request->delivery_id)
					->get()->first();

				$get_delivery_salesman = $delivery_salesman->delivery_salesmain_id;
			} else {
				$get_delivery_salesman = 'NULL';
			}

			$result = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.*')->where('created_by_salesman', '=', '0')->where('is_counter', '=', '0')->get()->sortByDesc('id')->first();

			if ($result == '') {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->invoice_number_code;
			} else {
				$getcode = $result->invoice_number;
				$last_code = ++$getcode;
			}
			if ($request->invoie_type == 1) {
				$footer = $request->footer_totali;
			} else {
				$footer = $request->footer_amount_totali;
			}
			if ($request->trip_id != '') {
				$trip_id = $request->trip_id;
			} else {
				$trip_id = 'NULL';
			}

			$data3 = array
			(
				'trip_id' => $trip_id,
				'invoice_number' => $last_code,
				'invoie_type' => $request->invoie_type,
				'currency_id' => $login_user->currency_id,
				'warehouse_id' => $request->warehaouse_id,
				'salesman_id' => $request->salesman_id,
				'invoice_date' => $request->invoice_date . ' ' . $time,
				'customer_name' => $request->customer_type,
				'remark' => $request->comment,
				'is_counter' => $request->is_counter,
				'created_by_salesman' => $request->created_by_salesman,
				'pricing_plan_id' => $request->pricing_plan_applied,
				'region_id' => $salesman[0]->region_id,
				'subregion_id' => $salesman[0]->sub_region_id,
				'total_discount' => $request->discount_amount_totali,
				'route_id' => $request->route,
				'trading_center_id' => $request->trading_center,
				'total_gross' => $request->gross_amount_totali,
				'net_total_amount' => $request->net_amount_totali,
				'total_vat' => $request->vat_amount_totali,
				'delivery_id' => $request->delivery_id,
				'total_invoice_value' => $request->invoice_amount_totali,
				'footer_total' => $footer,
				'created_by' => $request->created_by,
				'created_user' => $user_id,
				'company_id' => $login_user->company_id,
				'created_at' => $current,
				'vat_flag' => $request->vat_flag_store,
				'delivery_salesman_id' => $get_delivery_salesman,
			);

			$header_id = DB::table('tbl_route_invoice_header')->insertGetId($data3);

			//add data in Route outstanding
			$data = new OutstandingModel;
			$data->customer_id = $request->customer_type;
			$data->warehouse_id = $request->warehaouse_id;
			$data->salesman_id = $request->salesman_id;
			$data->route_id = $request->route;
			$data->region = $get_region_subregion->region;
			$data->subregion = $get_region_subregion->sub_region;
			$data->invoice_id = $header_id;
			//$data->invoice_number      = $request->invoice_number;
			$data->total_invoice_amount = $request->invoice_amount_totali;
			$data->amount_outsatnding = $request->invoice_amount_totali;
			$data->due_date = $due_date;
			$data->amount_paid = 0;
			$data->save();
 
			if (count($material_name) > 0) {

				foreach ($material_name as $key => $n) {
					if ($quantity[$key] != '') {

						 
						$data2 = array
						(
							'material_code' => $material_name[$key],
							'header_id' => $header_id,
							'uom_id' => $uom[$key],
							'unite_price' => $price[$key],
							'gross_total' => $gross[$key],
							'vat' => $vat[$key],
							'total' => $total[$key],
							'net_amount' => $net_amount[$key],
							'pricing_plan' => $pricing_plan[$key],
							'discount' => isset($discount[$key]) ? $discount[$key]:'',
							'discount_id' => isset($discount_id[$key]) ? $discount_id[$key]:'',
							'quantity' => $quantity[$key],
							'base_qty' => $packing_size[$key],
							'created_at' => $current,
						);

						DB::table('tbl_route_invoice_details')->insert($data2);

						$data9 = array
						(
							'invoice_number' => $request->invoice_number,
							'warehouse_id' => $request->warehaouse_id,
							'salesman_id' => $request->salesman_id,
							'invoice_date' => $request->invoice_date . ' ' . $time,
							'customer_name' => $request->customer_type,
							'created_by_salesman' => $request->created_by_salesman,
							'region_id' => $get_region_subregion->region,
							'subregion_id' => $get_region_subregion->sub_region,
							'route_id' => $request->route,
							'material_code' => $material_name[$key],
							'header_id' => $header_id,
							'uom_id' => $uom[$key],
							'unite_price' => $price[$key],
							'gross_total' => $gross[$key],
							'vat' => $vat[$key],
							'total' => $total[$key],
							'net_amount' => $net_amount[$key],
							'pricing_plan' => $pricing_plan[$key],
							'discount' => isset($discount[$key]) ? $discount[$key]:'',
							'discount_id' => isset($discount_id[$key]) ? $discount_id[$key]:'',
							'quantity' => $quantity[$key],
							'base_qty' => $packing_size[$key],
							'created_at' => $current,
						);

						DB::table('tbl_transaction_invoice_master')->insert($data9);
						/* stock movement functionality start from here */

						if ($request->invoie_type == 1) {

							$stock = DB::table('tbl_warehouse_stock')
								->where('tbl_warehouse_stock.warehouse_id', '=', $request->warehaouse_id)
								->where('tbl_warehouse_stock.material_id', '=', $material_name[$key])
								->get()->all();

							$count = count($stock);
							if ($count > 0) {
								if ($stock[0]->qty >= $packing_size[$key]) {
									// increamenting from 2nd warehouse
									$query = DB::table('tbl_warehouse_stock')
										->where('warehouse_id', $request->warehaouse_id)
										->where('material_id', '=', $material_name[$key]);
									$query->decrement('qty', $packing_size[$key]);
								} else {
									DB::rollback();
									return ajax_response(false, [], '', 'Oops!!!, Stock not available please contact user.', $this->unauthorized);
									// break;  

								}
							} else {
								DB::rollback();
								return ajax_response(false, [], '', 'Oops!!!, Stock not available please contact user.', $this->unauthorized);

							}
						}
					}
				}
			}


			$current_now = Carbon::now();
			$financial_year = financial_year();

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $login_user->menu_id);

				//finance junral entry data store 
				if (in_array("22", $finace)) {

					$gl_master = DB::table('tbl_gl_master')
						->leftJoin('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
						->select('tbl_gl_master.id as cust_gl_id', 'tbl_gl_master.customer_gl', 'tbl_customer.revenu_gl')
						->where('tbl_gl_master.customer_gl', '=', $request->customer_type)
						->first();

					$total_amount = 0;
					$total_amount = ($request->net_amount_totali) + ($request->vat_amount_totali);

					//gl master customer id get in data insert 
					if ($gl_master->cust_gl_id > 0 && $gl_master->revenu_gl > 0) {

						$result = DB::table('tbl_journal_entry_header')
							->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first();

						if ($result == '') {
							$getcode = ManageCodeModel::where('id', 1)->first();
							$last_codess = $getcode->journal_code;
						} else {
							$getcode = $result->journal_code;
							$last_codess = ++$getcode;
						}

						$j_e_date = date("Y-m-d");
						$date = date_create($j_e_date);
						$total_debit = 0;
						$total_credit = 0;
						if ($request->invoice_amount_totali > 0) {
							//finance tbl j entery insert  
							$data6 = array
							(
								'journal_code' => $last_codess,
								'journal_date' => $j_e_date,
								'remark' => $request->comment,
								'currency' => $login_user->currency_id,
								'company_id' => $login_user->company_id,
								'total_dr' => $request->invoice_amount_totali + $request->discount_amount_totali,
								'total_cr' => $total_amount,
								'created_at' => $current,
								'entered_by' => $user_id,
								'approved_by' => $user_id,
								'approved_date' => $j_e_date,
								'status' => 'approved',
								'transaction_code' => $request->invoice_number,
								'transaction_id' => $header_id,
								'transaction_source' => 'Route Invoice ',
							);

							$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

							//updated in credit tbl 
							DB::table('tbl_route_invoice_header')
								->where('id', $header_id)
								->update([
									'jv_id' => $header,
									'journal_entry_code' => $last_codess,
									'journal_entry_date' => $j_e_date
								]);
						}
						if ($request->invoice_amount_totali > 0) {
							$data7 = array
							(
								'header_id' => $header,
								'gl_id' => $gl_master->cust_gl_id,
								'debit' => $request->invoice_amount_totali,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $request->invoice_number . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data7);

						}

						$total_debit += $request->invoice_amount_totali;

						if ($request->vat_amount_totali > 0) {
							$data8 = array
							(
								'header_id' => $header,
								'gl_id' => '99',
								'credit' => $request->vat_amount_totali,
								'debit' => null,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $request->invoice_number . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data8);
							$total_credit += $request->vat_amount_totali;

						}

						if ($request->discount_amount_totali > 0) {
							$data8 = array
							(
								'header_id' => $header,
								'gl_id' => '175',
								'debit' => $request->discount_amount_totali,
								// 'debit' 		 	=>  null,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $request->invoice_number . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data8);
							$total_debit += $request->discount_amount_totali;

						}

						if ($request->net_amount_totali > 0) {
							$totol_revenue = $request->net_amount_totali;
							$data8 = array
							(
								'header_id' => $header,
								'gl_id' => $gl_master->revenu_gl,
								'credit' => $totol_revenue,
								'debit' => null,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $request->invoice_number . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data8);
							$total_credit += $totol_revenue;
						}




						//stock finance moviement start
						if($request->invoie_type==1){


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
									$data60=array
									(
									   'journal_code'      	=>	$last_codess,
									   'journal_date'      	=>  $j_e_date,
									   'remark'				=>	$request->comment,
									   'currency'          	=> 	$login_user->currency_id,
									   'company_id'        	=>  $login_user->company_id, 
									   'total_dr'       		=>  $total_amount, 
									   'total_cr'          	=>  $total_amount,
									   'created_at'        	=> 	$current,
									   'entered_by'        	=> 	$user_id,
									   'approved_by'     	    =>  $user_id, 
									   'approved_date'	        =>  $j_e_date,
									   'status'		        =>	'approved',
									   'transaction_code'   	=> 	$request->invoice_number,
									   'transaction_id'	    =>	$header_id,
									   'transaction_source' 	=>	'Route Invoice ', 
									); 
									
								   $headers =DB::table('tbl_journal_entry_header')->insertGetId($data60);   
										 
									$data70=array( 
										'header_id'   	 	=>  $headers, 
										'gl_id'		 	 	=> 	 '211',
										'credit' 		 	=>  $total_amount ,
										'debit' 		 	=> '0', 
										'created_at'      	=>  $current, 
										'cost_center_id'  	=> 	null,
										'is_approve' 		=> '1',
										'post_reference'  	=> $request->invoice_number .'/'. $j_e_date .'/'.'Route Invoice', 
									);
					   
									DB::table('tbl_journal_entry_details')->insert($data70);
					   
									$data80=array( 
										'header_id'   	 	=>  $headers, 
										'gl_id'		 	 	=> 	 '87',
										'credit' 		 	=> '0',
										'debit' 		 	=>   $total_amount, 
										'created_at'      	=>  $current, 
										'cost_center_id'  	=> 	null,
										'is_approve' 		=> '1',
										'post_reference'  	=> $request->invoice_number .'/'. $j_e_date .'/'.'Route Invoice', 
									);
					   
									DB::table('tbl_journal_entry_details')->insert($data80);
				
								}
								//stock finance moviement end

								
						if (("$total_debit") == ("$total_credit")) {


							DB::commit();
							return ajax_response(true, [], '', $request->invoice_number . ' ' . 'Route Invoice save successfully', $this->success);

						} else {
							DB::rollback();
							return ajax_response(false, [], '', 'Route Invoice not save because Debit and Credit value is not same!', $this->unauthorized);

						}

					} else {
						DB::rollback();
 
						return ajax_response(false, [], '', "Oops!!!, Customer doesn't have GL.'", $this->unauthorized);

					}

				} else {
					DB::rollback();
					return ajax_response(false, [], '', "Oops!!!, something went wrong, please try again. Finance", $this->unauthorized);

				}
			} else {
				DB::rollback();
				return ajax_response(false, [], '', "The current date is NOT within the financial year", $this->unauthorized);

			}
		} catch (\Exception $exception) {
 
			DB::rollback();
			if ($exception->getCode() == 23000) {
				return ajax_response(false, [], '', "Please Reload The Page And Try Again", '');
			} else {
				return ajax_response(false, [], '', "Oops!!!, something went wrong, please try again.", $this->unauthorized);

			}

		} catch (\Throwable $exception) {
			DB::rollback();
 

			return ajax_response(false, [], '', "Oops!!!, something went wrong, please try again.", $this->unauthorized);
		}
	}

	public function reverse(Request $request)
	{

		$current = Carbon::now();
		$user_id = Session::get('user_id');
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select(
				'tbl_user.id',
				'tbl_company.currency_id',
				'tbl_currency_type.currency_notation',
				'tbl_currency_type.id as currency_id',
				'tbl_company.menu_id',
				'tbl_user.company_id'
			)
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		DB::beginTransaction();
		try {

			$current = Carbon::now()->format('Y-m-d H:i:s');
			//dd($current);
			$get_data = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.*')->where('tbl_route_invoice_header.id', '=', $request->reverse_id)
				->get()->first();

			$get_data_details = DB::table('tbl_route_invoice_details')
				->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_route_invoice_details.*', 'tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code', 'tbl_unit_of_measurement.unit_notation')->where('tbl_route_invoice_details.header_id', '=', $request->reverse_id)->get()->all();
			//	dd($get_data);
			if ($get_data->invoie_type == '1' && $get_data->created_by_salesman == '0') {
				foreach ($get_data_details as $key => $details) {
					$stock = DB::table('tbl_warehouse_stock')
						->where('tbl_warehouse_stock.warehouse_id', '=', $get_data->warehouse_id)
						->where('tbl_warehouse_stock.material_id', '=', $details->material_code)
						->get()->all();
					$count = count($stock);
					if ($count > 0) {
						$query = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $get_data->warehouse_id)
							->where('material_id', '=', $details->material_code);
						$query->increment('qty', $details->base_qty);
					} else {
						DB::rollback();
						return redirect(route('salesman_invoice_list'))->with('alertMessage', "Oops!!!, Stock issue!");
					}
				}
			}
			//update in status   
			$user_id = Session::get('user_id');
			$currents = Carbon::now()->format('Y-m-d H:i:s');
			DB::table('tbl_route_invoice_header')
				->where('id', $request->reverse_id)
				->update([
					'reverse_flag' => '1',
					'reverse_by' => $user_id,
					'reverse_date' => $currents,
					'reverse_resoan' => $request->reverse_reason_name
				]);
			if ($get_data->invoie_type == '2') {
				DB::table('tbl_route_delivery_header')
					->where('id', $get_data->delivery_id)
					->update([
						'is_invoice' => '0'
					]);
			}
			$res = DB::table('tbl_outstanding_details')->where('tbl_outstanding_details.invoice_id', $request->reverse_id)->delete();


			if ($get_data->invoie_type == '2') {
				DB::table('tbl_route_invoice_header')
					->where('id', $request->reverse_id)
					->update([
						'delivery_id' => 'NULL'
					]);
			}

			$current_now = Carbon::now();
			$financial_year = financial_year();

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $login_user->menu_id);

				//finance junral entry data store 
				if (in_array("22", $finace)) {

					$gl_master = DB::table('tbl_gl_master')
						->leftJoin('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
						->select('tbl_gl_master.id as cust_gl_id', 'tbl_gl_master.customer_gl', 'tbl_customer.revenu_gl')
						->where('tbl_gl_master.customer_gl', '=', $get_data->customer_name)
						->first();

					//  dd($gl_master->cust_gl_id);
					$total_amount = 0;
					$total_amount = ($get_data->net_total_amount) + ($get_data->total_vat);
					//dd($total_amount);  
					//gl master customer id get in data insert 
					if ($gl_master->cust_gl_id > 0 && $gl_master->revenu_gl > 0) {

						$result = DB::table('tbl_journal_entry_header')
							->select('tbl_journal_entry_header.id', 'tbl_journal_entry_header.journal_code')->get()->sortByDesc('id')->first();

						if ($result == '') {
							$getcode = ManageCodeModel::where('id', 1)->first();
							$last_codess = $getcode->journal_code;
						} else {
							$getcode = $result->journal_code;
							$last_codess = ++$getcode;
						}

						$j_e_date = date("Y-m-d");
						$date = date_create($j_e_date);
						$total_debit = 0;
						$total_credit = 0;

						//finance tbl j entery insert  
						$data6 = array(
							'journal_code' => $last_codess,
							'journal_date' => $j_e_date,
							'remark' => $get_data->remark,
							'currency' => $login_user->currency_id,
							'company_id' => $login_user->company_id,
							'total_dr' => $get_data->total_invoice_value,
							'total_cr' => $total_amount,
							'created_at' => $current,
							'entered_by' => $user_id,
							'approved_by' => $user_id,
							'approved_date' => $j_e_date,
							'status' => 'approved',
							'transaction_code' => $get_data->invoice_number,
							'transaction_id' => $request->reverse_id,
							'transaction_source' => 'Reverse Route Invoice ',
						);
						// dd($data6); 
						$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

						//updated in credit tbl 
						DB::table('tbl_route_invoice_header')
							->where('id', $request->reverse_id)
							->update([
								'reverse_jv_id' => $header,
								'reverse_journal_entry_code' => $last_codess,
								'reverse_journal_entry_date' => $j_e_date
							]);

						if ($get_data->total_invoice_value > 0) {
							$data7 = array(
								'header_id' => $header,
								'gl_id' => $gl_master->cust_gl_id,
								'credit' => $get_data->total_invoice_value,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $get_data->invoice_number . '/' . $j_e_date . '/' . 'Reverse Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data7);
							//$total_debit += $get_data->total_invoice_value; 
						}
						$total_credit += $get_data->total_invoice_value;

						if ($get_data->total_vat > 0) {
							$data8 = array(
								'header_id' => $header,
								'gl_id' => '99',
								'debit' => $get_data->total_vat,
								//	'debit' 		 	=>  null,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $get_data->invoice_number . '/' . $j_e_date . '/' . 'Reverse Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data8);
							$total_debit += $get_data->total_vat;
						}

						if ($get_data->total_discount > 0) {
							$data8 = array(
								'header_id' => $header,
								'gl_id' => '175',
								'credit' => $get_data->total_discount,
								// 'debit' 		 	=>  null,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $get_data->invoice_number . '/' . $j_e_date . '/' . 'Reverse Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data8);
							$total_credit += $get_data->total_discount;
						}

						if ($get_data->net_total_amount > 0) {
							$net_total_vl = $get_data->net_total_amount;
							$data8 = array(
								'header_id' => $header,
								'gl_id' => $gl_master->revenu_gl,
								'debit' => $net_total_vl,
								//	'debit' 		 	=>  null,
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $get_data->invoice_number . '/' . $j_e_date . '/' . 'Reverse Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data8);
							$total_debit += $net_total_vl;
							//	dd($total_debit,$total_credit);
							if (("$total_debit") == ("$total_credit")) {

								DB::commit();
								return redirect(route('salesman_invoice_list'))->with('successMessage', $get_data->invoice_number . ' ' . 'Reverse Route Invoice save successfully');

							} else {
								DB::rollback();
								return redirect(route('salesman_invoice_list'))->with('alertMessage', 'Reverse Route Invoice not save because Debit and Credit value is not same!');


							}

							DB::commit();
							return redirect(route('salesman_invoice_list'))->with('successMessage', $get_data->invoice_number . ' ' . 'Reverse Route Invoice save successfully');
						} else {
							DB::rollback();
							return redirect(route('salesman_invoice_list'))->with('alertMessage', "Oops!!!, Paid amount less than 0!");
						}

					} else {
						DB::rollback();
						return redirect(route('salesman_invoice_list'))->with('alertMessage', "Oops!!!, Customer doesn't have GL.");

					}

				} else {
					DB::rollback();
					return redirect(route('salesman_invoice_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again. Finance");


				}
			} else {
				DB::rollback();
				return redirect(route('salesman_invoice_list'))->with('alertMessage', "The current date is NOT within the financial year");
			}
			//finance end

		} catch (\Exception $exception) {
			DB::rollback();
			//dd($exception);
			return redirect(route('salesman_invoice_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);

		} catch (\Throwable $exception) {
			DB::rollback();
			return redirect(route('salesman_invoice_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
		}
	}

	public function get_trading($id1)
	{
		$get_data = TradingCenterModel::all()->sortByDesc('id')->where('route_id', '=', $id1)->where('status', '=', 'active');

		?>
		<option value=""> </option>
		<?php
		foreach ($get_data as $trading) {
			?>
			<option value="<?php echo $trading->id ?>"><?php echo $trading->trading_center_code . " - " . $trading->trading_name ?>
			</option>
		<?php
		}
	}

	public function get_all_delivery()
	{
		$get_data1 = DB::table('tbl_route_delivery_header')
			->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
			->select('tbl_route_delivery_header.*', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
			->where('tbl_route_delivery_header.is_invoice', '=', '0')
			->where('tbl_route_delivery_header.order_type', '=', '1')
			->where('tbl_route_delivery_header.reverse_flag', '=', '0')
			->where('tbl_route_delivery_header.status', '=', 'approved')
			->get()->all();
		?>
		<option value=""> </option>
		<?php
		foreach ($get_data1 as $order_name) {
			?>
			<option value="<?php echo $order_name->id ?>">
				<?php echo $order_name->route_delivery_number . ' ( ' . $order_name->customer_code . ' - ' . $order_name->customer_name ?>
				)</option>
		<?php
		}
	}

	public function get_delivery_number_details($type, $delivery_id)
	{
		$role = login_role_info();
		$delivery_number = DB::table('tbl_route_delivery_header')
			->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
			->select('tbl_route_delivery_header.*', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
			->where('tbl_route_delivery_header.is_invoice', '=', '0')
			->where('tbl_route_delivery_header.order_type', '=', '1')
			->where('tbl_route_delivery_header.reverse_flag', '=', '0')
			->where('tbl_route_delivery_header.status', '=', 'approved')
			->get()->all();

		$deliver_header = DB::table('tbl_route_delivery_header')
			->select('tbl_route_delivery_header.*')->where('tbl_route_delivery_header.id', '=', $delivery_id)
			->first();

		$get_order_header = DB::table('tbl_route_order_header')
			->leftJoin('tbl_route', 'tbl_route_order_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_salesman', 'tbl_route_order_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_trading_center', 'tbl_route_order_header.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
			->select('tbl_route_order_header.*', 'tbl_route.route_code', 'tbl_route.route_name', 'tbl_salesman.salesman_name', 'tbl_salesman.salesman_code', 'tbl_trading_center.trading_center_code', 'tbl_trading_center.trading_name', 'tbl_customer.customer_code', 'tbl_customer.customer_name')->where('tbl_route_order_header.order_number', '=', $deliver_header->order_number)->get()->first();

		$get_data_details = DB::table('tbl_route_delivery_details')
			->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')

			->select('tbl_route_delivery_details.*', 'tbl_material_master.material_name', 'tbl_material_master.material_code as mate_code', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.uom_code', 'tbl_unit_of_measurement.unit_notation')->where('tbl_route_delivery_details.header_id', '=', $delivery_id)->get()->all();

		$user_id = Session::get('user_id');

		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_user.first_name')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		$result = DB::table('tbl_route_invoice_header')
			->select('tbl_route_invoice_header.*')->where('created_by_salesman', '=', '0')->where('is_counter', '=', '0')->get()->sortByDesc('id')->first();

		if ($result == '') {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->invoice_number_code;
		} else {
			$getcode = $result->invoice_number;
			$last_code = ++$getcode;
		}

		$material_master = DB::table('tbl_material_master')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation')
			->get()->all();

		if ($role->is_route_access == 1) {
			$route = RouteModel::where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",", $role->route_id))->get();
		} else {
			$route = RouteModel::where('status', '=', 'active')->OrderByDesc('id')->get();
		}

		$material = MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('status', '=', 'active');
		return view('Route_Transaction.salesman_invoice', compact('last_code', 'material_master', 'login_user', 'deliver_header', 'get_data_details', 'delivery_number', 'get_order_header', 'type', 'delivery_id', 'material', 'route'));

	}


	public function salesman($id)
	{
		$get_data = SalesmanModel::where('status', 'active')
			->whereRaw("FIND_IN_SET(?, delivery_route)", [$id])
			->orderBy('id', 'desc')
			->get();

		?>
		<option value=""> </option>
		<?php
		foreach ($get_data as $salesman) {
			?>
			<option value="<?php echo $salesman->id ?>"><?php echo $salesman->salesman_code . " - " . $salesman->salesman_name ?>
			</option>
		<?php
		}
	}

	public function get_customer($id1)
	{
		$get_data = CustomerModel::all()->sortByDesc('id')->where('trading_center_id', '=', $id1)->where('customer_type', '=', 1)->where('status', '=', 'active');

		?>
		<option value=""> </option>
		<?php
		foreach ($get_data as $customer) {
			?>
			<option value="<?php echo $customer->id ?>"><?php echo $customer->customer_code . " - " . $customer->customer_name ?>
			</option>
		<?php
		}

	}

	public function get_material()
	{
		// $material =MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('efris_posted', '=', '1')->where('status', '=', 'active')->where('material_types_id', '=',3);
		$material = MaterialMasterModel::where('unit_price', '>', 0)

			->where('status', '=', 'active')
			->where('material_types_id', '=', 3)
			->orderBy('material_name', 'asc') // Replace 'asc' with 'desc' for descending order
			->get();
		?>
		<option value=""> </option>
		<?php
		foreach ($material as $material_name) {
			?>
			<option value="<?php echo $material_name->id ?>">
				<?php echo $material_name->material_code . ' - ' . $material_name->material_name ?></option>
		<?php
		}

	}

	public function get_material_price($warehouse, $id, $val)
	{
		$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);
		$alt_uom = explode(",", $material->alt_uom);
		$key = array_search($id, $alt_uom);
		$alt_unit_price = explode(",", $material->alt_unit_price);
		echo $alt_unit_price[$key];

	}

	public function get_material_vat($id)
	{
		$material_vat = MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);

		echo $material_vat->vat;
	}

	public function check_availbl_stock($warehouse, $id, $val)
	{
		$get_data = DB::table('tbl_warehouse_stock')
			->select(DB::raw('sum(tbl_warehouse_stock.qty) as stock_total'))
			->where('warehouse_id', '=', $warehouse)
			->where('material_id', '=', $val)
			->groupBy('tbl_warehouse_stock.warehouse_id', 'tbl_warehouse_stock.material_id')
			->get()->all();
		$total = count($get_data);
		if ($total > 0)
			echo $get_data[0]->stock_total;
		else
			echo $total;
	}

	public function get_material_alt_packing_size($id, $val)
	{
		$discount_item = 0;
		$now = date('Y-m-d');
		$get_data_details = DB::table('tbl_discount as dheader')
			->select('dheader.*')
			->whereDate('dheader.from_date', '<=', $now)
			->whereDate('dheader.to_date', '>=', $now)
			->whereRaw("find_in_set($val,dheader.material_id)")
			->where('dheader.status', '=', 'active')
			->orderBy('dheader.id', 'DESC')
			->get();


		if (count($get_data_details) > 0) {
			$discount_item = 1;

		}

		$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);

		$alt_uom = explode(",", $material->alt_uom);

		$key = array_search($id, $alt_uom);

		$alt_alt_packing_size = explode(",", $material->alt_packing_size);

		echo $alt_alt_packing_size[$key] . '-' . $material->material_category_id . '-' . $material->brand . '-' . $discount_item;
	}

	public function get_material_detailsUom($id, $row)
	{
		$uom12 = UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		t1.alt_uom) WHERE t1.`id`=' . $id . '');

		$get_material_price = MaterialMasterModel::find($id);

		$alt_unit_price = explode(",", $get_material_price->alt_unit_price);
		$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);

		foreach ($material_master as $key => $data) {
			?>
			<option <?php if ($data->id == $material->uom)
				echo 'selected'; ?> value="<?php echo $data->id; ?>">
				<?php echo $data->unit_notation; ?></option>
			<?php

		}
	}

	public function route_invoice_export($id)
	{
		return Excel::download(new RouteInvoiceExport($id), 'route_invoice.xlsx');
	}

	public function route_invoice_pdf($id)
	{
		$user = DB::table('tbl_user')->select('first_name', 'last_name')->where('id', session()->get('user_id'))->get()->first();
		$get_data = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_company', 'tbl_route_invoice_header.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_city as city', 'tbl_customer.city_id', '=', 'city.id')
			->leftJoin('tbl_country as country', 'tbl_customer.country_id', '=', 'country.id')
			->leftJoin('tbl_user', 'tbl_route_invoice_header.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_route_delivery_header', 'tbl_route_invoice_header.delivery_id', '=', 'tbl_route_delivery_header.id')
			->leftJoin('tbl_salesman as sman', 'tbl_route_delivery_header.delivery_salesmain_id', '=', 'sman.id')

			->select('tbl_route_invoice_header.*', 'tbl_company.company_name', 'tbl_company.address as com_address', 'tbl_company.email_id as com_email', 'tbl_company.company_logo', 'tbl_company.contact_no as com_contact', 'tbl_company.company_tin_no as com_tin_no', 'tbl_route_invoice_header.created_at as invoice_date', 'tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name', 'tbl_route.route_code', 'tbl_customer.customer_name', 'tbl_customer.customer_code', 'tbl_customer.tin_no', 'tbl_customer.address', 'tbl_customer.city_id', 'tbl_customer.country_id', 'tbl_customer.email', 'tbl_customer.contact_no', 'tbl_warehouse.warehouse_name', 'tbl_warehouse.warehouse_code', 'tbl_salesman.salesman_name', 'tbl_salesman.salesman_code', 'tbl_currency_type.currency_notation', 'city.city_name', 'country.country_name', 'tbl_user.first_name', 'sman.salesman_name as sname', 'tbl_payment_term.payment_term')->where('tbl_route_invoice_header.id', '=', $id)->first();

		$get_data_details = DB::table('tbl_route_invoice_details')

			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')

			->select('tbl_route_invoice_details.*', 'tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code', 'tbl_unit_of_measurement.unit_notation', 'tbl_currency_type.currency_notation')->where('tbl_route_invoice_details.header_id', '=', $id)->get()->all();

		if (isset($get_data->ura_qrCode)) {
			$image = QrCode::format('png')->size(200)->errorCorrection('H')->generate("$get_data->ura_qrCode");

		} else {
			$image = QrCode::format('png')->size(200)->errorCorrection('H')->generate("null");

		}

		$path = "qrimage/";
		$file_path = $path . time() . '.png';
		Storage::disk('public')->put($file_path, $image);

		$pdf = PDF::loadView('export.pdf.route_invoice_pdf', compact('get_data', 'get_data_details', 'user', 'file_path'));
		return $pdf->download('tax_invoice.pdf');
	}

	public function get_routename_filter_for_salesInvoice($id, $url_route)
	{
		$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);

		?>
		<option value=""> </option>
		<?php
		foreach ($route as $routename) {
			?>
			<option <?php if ($routename->id == $url_route) {
				echo "selected";
			} ?> value="<?php echo $routename->id ?>">
				<?php echo $routename->route_code . ' - ' . $routename->route_name ?></option>
		<?php
		}

	}

	public function get_getcustor_region_category($id)
	{
		$current_date = date("Y-m-d");
		$flag = 0;
		$amount_outsatnding = 0;
		$customer = CustomerModel::get()->sortByDesc('id')->where('id', '=', $id)->first();




		$customer_outstanding = OutstandingModel::where('customer_id', '=', $id)->get();

		foreach ($customer_outstanding as $customerout) {
			if ($customerout->due_date < $current_date) {
				$flag = 1;


			}
			$amount_outsatnding += $customerout->amount_outsatnding;
		}

		echo $customer->customer_category . '-' . $customer->region . '-' . $customer->payment_term . '-' . $flag . '-' . $customer->credit_limit . '-' . $amount_outsatnding . '-' . $customer->extra_credit_percentage;
	}


	public function company_get_discount($dmaterial_id, $dbrand_id, $cat_wise_total, $dcategory_id, $discount_for, $quantity, $customer_segment, $customer_region)
	{
		/* dd($dmaterial_id,$dbrand_id,$cat_wise_total,$dcategory_id,$discount_for,$quantity,$customer_segment,$customer_region); */
		$discount_id = '';
		$discount_type = 0;
		$lower_range = 0;
		$upper_range = 0;
		$discount_value = 0.00;

		$now = date('Y-m-d');
		$mat_explod = explode(",", $dmaterial_id);

		foreach ($mat_explod as $mat) {

			$get_data_details = DB::table('tbl_material_discount_details as details')
				->leftJoin('tbl_discount as dheader', 'details.header_id', '=', 'dheader.id')
				->select('details.*')
				->where('details.lower_range', '<=', $cat_wise_total)
				->where('details.upper_range', '>=', $cat_wise_total)

				->whereDate('dheader.from_date', '<=', $now)
				->whereDate('dheader.to_date', '>=', $now)
				->whereRaw("find_in_set($mat,dheader.material_id)")
				/* ->whereRaw("find_in_set($customer_segment,dheader.product_customer_segment)") */
				/* ->whereRaw("find_in_set($customer_region,dheader.product_region)")  */
				->where('dheader.product_distribution', '=', $discount_for)

				->where('dheader.status', '=', 'active')
				->orderBy('dheader.id', 'DESC')
				->get()
				->all();

			if (count($get_data_details) > 0) {

				$discount_id = $get_data_details[0]->header_id;
				$discount_type = $get_data_details[0]->discount_type;
				$lower_range = $get_data_details[0]->lower_range;
				$upper_range = $get_data_details[0]->upper_range;
				$discount_value = $get_data_details[0]->discount_value;

				break;
			}
		}

		echo $discount_id . '-' . $discount_type . '-' . $discount_value;

	}


	//Efris code start
	public function route_invoice_ifris_details($id)
	{
		return redirect(route('salesman_invoice_list'))->with('alertMessage', 'Efris Not Active');
		$get_data = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->select('tbl_route_invoice_header.*', 'tbl_customer.tin_no', 'tbl_customer.efris_category', 'tbl_customer.customer_name as customer_names', 'tbl_city.city_name', 'tbl_city.id as cids')
			->where('tbl_route_invoice_header.is_counter', '=', '0')
			->where('tbl_route_invoice_header.id', '=', $id)
			->get()->first();

		$get_details = DB::table('tbl_route_invoice_details')
			->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_route_invoice_details.*', 'tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code', 'tbl_unit_of_measurement.unit_notation', 'tbl_route_invoice_header.id as route_invoice_header_id', 'tbl_route_invoice_header.invoice_number as invoice_number', 'tbl_material_master.commodity_goods_id')
			->where('tbl_route_invoice_details.header_id', '=', $id)
			->get()->all();
		// dd($get_data);
		// dd($get_data->efris_category);
		if ($get_data->efris_category == '1') {

			$custmer_Upload = array("tin" => "$get_data->tin_no");
			//dd($get_data->status);
			$result = $this->make_post('T119', $custmer_Upload);
			//dd($result);
			$resp = json_decode($result);

			if ($resp && $resp->{'taxpayer'}) {
				$string = $resp->{'taxpayer'};

				$header_vat = 0;
				$i = 0;
				foreach ($get_details as $key => $value) {
					$uom_ura = 0;
					if ($value->uom_id == '1') {
						$uom_ura = 'CT';
					}
					if ($value->uom_id == '2') {
						$uom_ura = 'DZN';
					}
					if ($value->uom_id == '3') {
						$uom_ura = 'PP';
					}

					if ($value->discount > 0) {
						$itemdetails[] = array(
							"item" => "$value->material_name",
							"itemCode" => "$value->mat_code",
							"qty" => "$value->quantity",
							"unitOfMeasure" => $uom_ura,
							"unitPrice" => "$value->unite_price",
							"total" => "$value->total",
							"taxRate" => "0.18",
							"tax" => "$value->vat",
							"discountTotal" => "-$value->discount",
							"orderNumber" => "$i",
							"discountFlag" => "1",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);
						$i++;
						$discount = 0;
						$discount = round($value->discount - $value->discount / 1.18, 2);
						$itemdetails[] = array(
							"item" => "$value->material_name" . " (Discount)",
							"itemCode" => "$value->mat_code",
							"qty" => "",
							"unitOfMeasure" => "$uom_ura",
							"unitPrice" => "",
							"total" => "-$value->discount",
							"taxRate" => "0.18",
							"tax" => "-$discount",
							"orderNumber" => "$i",
							"discountFlag" => "0",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);

						$i++;

					} else {
						$itemdetails[] = array(
							"item" => "$value->material_name",
							"itemCode" => "$value->mat_code",
							"qty" => "$value->quantity",
							"unitOfMeasure" => $uom_ura,
							"unitPrice" => "$value->unite_price",
							"total" => "$value->total",
							"taxRate" => "0.18",
							"tax" => "$value->vat",
							"orderNumber" => "$i",
							"discountFlag" => "2",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);
						$i++;
					}
				}

				$vat = 0;
				$net_total = 0;
				$gross_total = round($get_data->footer_total - $get_data->total_discount, 2);
				$vat = round($gross_total - $gross_total / 1.18, 2);
				$net_total = ($gross_total - $header_vat);

				$taxDetails[] = array("taxCategoryCode" => "01", "netAmount" => "$get_data->net_total_amount", "taxRate" => "0.18", "taxAmount" => "$get_data->total_vat", "grossAmount" => "$get_data->total_invoice_value");

				$count = count($get_details);
				$goodsUpload = array(
					"sellerDetails" => array("tin" => "1015520022", "emailAddress" => "123456@163.com", "placeOfBusiness" => "beijin", "referenceNo" => $get_data->invoice_number, "branchName" => "xyz"),
					"basicInformation" => array("deviceNo" => "1015520022_01", "issuedDate" => $get_data->invoice_date, "operator" => "aisino", "currency" => "UGX", "invoiceType" => "1", "invoiceKind" => "1", "dataSource" => "103", "invoiceIndustryCode" => "101"),
					"buyerDetails" => array("buyerTin" => $string->{'tin'}, "buyerMobilePhone" => $string->{'contactNumber'}, "buyerLegalName" => $string->{'legalName'}, "buyerBusinessName" => $string->{'businessName'}, "buyerEmail" => "", "buyerType" => "0", "buyerCitizenship" => "Uganda", "buyerSector" => "1"),
					"buyerExtend" => array("district" => $get_data->city_name),
					"goodsDetails" => $itemdetails,
					"taxDetails" => $taxDetails,
					"summary" => array("netAmount" => "$get_data->net_total_amount", "taxAmount" => "$get_data->total_vat", "grossAmount" => "$get_data->total_invoice_value", "itemCount" => "$count", "modeCode" => "0", "remarks" => "This is another remark test.", "qrCode" => ""),
					"payWay" => array(0 => array("paymentMode" => "101", "paymentAmount" => "$get_data->total_invoice_value", "orderNumber" => "a")),
					"extend" => array("reason" => "testing data"),
					"importServicesSeller" => array("importInvoiceDate" => $get_data->invoice_date),
					"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333"),
					"airlineGoodsDetails" => array(0 => array("item" => $get_details[0]->material_name, "itemCode" => "", "qty" => "2", "unitOfMeasure" => "103", "unitPrice" => "150.00", "total" => "1", "orderNumber" => "1")),
					"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333")
				);
				// dd($goodsUpload);
				$result = $this->make_post('T109', $goodsUpload);
				// dd($result);
				$resp = json_decode($result);
				// dd($resp); 
				if ($resp && $resp->{'sellerDetails'}) {
					$string = $resp->{'sellerDetails'}->{'referenceNo'};
					DB::table('tbl_route_invoice_header')
						->where('invoice_number', $resp->{'sellerDetails'}->{'referenceNo'})
						->update([
							'ura_invoiceId' => $resp->{'basicInformation'}->{'invoiceId'},
							'ura_invoiceNo' => $resp->{'basicInformation'}->{'invoiceNo'},
							'ura_antifakeCode' => $resp->{'basicInformation'}->{'antifakeCode'},
							'ura_qrCode' => $resp->{'summary'}->{'qrCode'},
							'efris_posted' => '1'
						]);
					return redirect(route('salesman_invoice_list'))->with('successMessage', 'EFRIS Invoice added successfully');
				} else {
					$error_store = array
					(
						'enterface_code' => 'T109',
						'error_massege' => $result,
						'tin_no' => '1015520022',
					);
					DB::table('tbl_efris_log_dashboard')->insert($error_store);
					return redirect(route('salesman_invoice_list'))->with('alertMessage', $result);
				}

			} else {
				$error_store = array
				(
					'enterface_code' => 'T119',
					'error_massege' => $result,
					'tin_no' => '1015520022',
				);
				DB::table('tbl_efris_log_dashboard')->insert($error_store);
				DB::rollback();
				return redirect(route('salesman_invoice_list'))->with('alertMessage', 'EFRIS Customer Tin Number not valid');
			}
		}

		if ($get_data->efris_category == '3') {
			$custmer_Upload = array("tin" => "$get_data->tin_no");
			//dd($get_data->status);
			$result = $this->make_post('T119', $custmer_Upload);
			//dd($result);
			$resp = json_decode($result);

			if ($resp && $resp->{'taxpayer'}) {
				$string = $resp->{'taxpayer'};
				$header_vat = 0;
				$i = 0;
				foreach ($get_details as $key => $value) {
					$uom_ura = 0;
					if ($value->uom_id == '1') {
						$uom_ura = 'CT';
					}
					if ($value->uom_id == '2') {
						$uom_ura = 'DZN';
					}
					if ($value->uom_id == '3') {
						$uom_ura = 'PP';
					}

					if ($value->discount > 0) {
						$itemdetails[] = array(
							"item" => "$value->material_name",
							"itemCode" => "$value->mat_code",
							"qty" => "$value->quantity",
							"unitOfMeasure" => $uom_ura,
							"unitPrice" => "$value->unite_price",
							"total" => "$value->total",
							"taxRate" => "0.18",
							"tax" => "$value->vat",
							"discountTotal" => "-$value->discount",
							"orderNumber" => "$i",
							"discountFlag" => "1",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);
						$i++;
						$discount = 0;
						$discount = round($value->discount - $value->discount / 1.18, 2);
						$itemdetails[] = array(
							"item" => "$value->material_name" . " (Discount)",
							"itemCode" => "$value->mat_code",
							"qty" => "",
							"unitOfMeasure" => "$uom_ura",
							"unitPrice" => "",
							"total" => "-$value->discount",
							"taxRate" => "0.18",
							"tax" => "-$discount",
							"orderNumber" => "$i",
							"discountFlag" => "0",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);

						$i++;

					} else {
						$itemdetails[] = array(
							"item" => "$value->material_name",
							"itemCode" => "$value->mat_code",
							"qty" => "$value->quantity",
							"unitOfMeasure" => $uom_ura,
							"unitPrice" => "$value->unite_price",
							"total" => "$value->total",
							"taxRate" => "0.18",
							"tax" => "$value->vat",
							"orderNumber" => "$i",
							"discountFlag" => "2",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);
						$i++;
					}
				}

				$vat = 0;
				$net_total = 0;
				$gross_total = round($get_data->footer_total - $get_data->total_discount, 2);
				$vat = round($gross_total - $gross_total / 1.18, 2);
				$net_total = ($gross_total - $header_vat);

				$taxDetails[] = array("taxCategoryCode" => "01", "netAmount" => "$get_data->net_total_amount", "taxRate" => "0.18", "taxAmount" => "$get_data->total_vat", "grossAmount" => "$get_data->total_invoice_value");

				$count = count($get_details);
				$goodsUpload = array(
					"sellerDetails" => array("tin" => "1015520022", "emailAddress" => "123456@163.com", "placeOfBusiness" => "beijin", "referenceNo" => $get_data->invoice_number, "branchName" => "xyz"),
					"basicInformation" => array("deviceNo" => "1015520022_01", "issuedDate" => $get_data->invoice_date, "operator" => "aisino", "currency" => "UGX", "invoiceType" => "1", "invoiceKind" => "1", "dataSource" => "103", "invoiceIndustryCode" => "101"),
					"buyerDetails" => array("buyerTin" => $string->{'tin'}, "buyerMobilePhone" => $string->{'contactNumber'}, "buyerLegalName" => $string->{'legalName'}, "buyerBusinessName" => $string->{'businessName'}, "buyerEmail" => $string->{'contactEmail'}, "buyerType" => "0", "buyerCitizenship" => "Uganda", "buyerSector" => "1"),
					"buyerExtend" => array("district" => $get_data->city_name),
					"goodsDetails" => $itemdetails,
					"taxDetails" => $taxDetails,
					"summary" => array("netAmount" => "$get_data->net_total_amount", "taxAmount" => "$get_data->total_vat", "grossAmount" => "$get_data->total_invoice_value", "itemCount" => "$count", "modeCode" => "0", "remarks" => "This is another remark test.", "qrCode" => ""),
					"payWay" => array(0 => array("paymentMode" => "101", "paymentAmount" => "$get_data->total_invoice_value", "orderNumber" => "a")),
					"extend" => array("reason" => "testing data"),
					"importServicesSeller" => array("importInvoiceDate" => $get_data->invoice_date),
					"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333"),
					"airlineGoodsDetails" => array(0 => array("item" => $get_details[0]->material_name, "itemCode" => "", "qty" => "2", "unitOfMeasure" => "103", "unitPrice" => "150.00", "total" => "1", "orderNumber" => "1")),
					"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333")
				);
				// dd($goodsUpload);
				$result = $this->make_post('T109', $goodsUpload);
				// dd($result);
				$resp = json_decode($result);
				// dd($resp);
				if ($resp && $resp->{'sellerDetails'}) {
					$string = $resp->{'sellerDetails'}->{'referenceNo'};
					DB::table('tbl_route_invoice_header')
						->where('invoice_number', $resp->{'sellerDetails'}->{'referenceNo'})
						->update([
							'ura_invoiceId' => $resp->{'basicInformation'}->{'invoiceId'},
							'ura_invoiceNo' => $resp->{'basicInformation'}->{'invoiceNo'},
							'ura_antifakeCode' => $resp->{'basicInformation'}->{'antifakeCode'},
							'ura_qrCode' => $resp->{'summary'}->{'qrCode'},
							'efris_posted' => '1'
						]);
					return redirect(route('salesman_invoice_list'))->with('successMessage', 'EFRIS Invoice added successfully');
				} else {
					$error_store = array
					(
						'enterface_code' => 'T109',
						'error_massege' => $result,
						'tin_no' => '1015520022',
					);
					DB::table('tbl_efris_log_dashboard')->insert($error_store);
					return redirect(route('salesman_invoice_list'))->with('alertMessage', $result);
				}

			} else {
				$error_store = array
				(
					'enterface_code' => 'T119',
					'error_massege' => $result,
					'tin_no' => '1015520022',
				);
				DB::table('tbl_efris_log_dashboard')->insert($error_store);
				DB::rollback();
				return redirect(route('salesman_invoice_list'))->with('alertMessage', 'EFRIS Customer Tin Number not valid');
			}
		}

		if ($get_data->efris_category == '2' && $get_data->tin_no > 0) {
			$custmer_Upload = array("tin" => "$get_data->tin_no");
			//dd($get_data->status);
			$result = $this->make_post('T119', $custmer_Upload);
			//dd($result);
			$resp = json_decode($result);

			if ($resp && $resp->{'taxpayer'}) {
				$string = $resp->{'taxpayer'};
				$header_vat = 0;
				$i = 0;
				foreach ($get_details as $key => $value) {
					$uom_ura = 0;
					if ($value->uom_id == '1') {
						$uom_ura = 'CT';
					}
					if ($value->uom_id == '2') {
						$uom_ura = 'DZN';
					}
					if ($value->uom_id == '3') {
						$uom_ura = 'PP';
					}

					if ($value->discount > 0) {
						$itemdetails[] = array(
							"item" => "$value->material_name",
							"itemCode" => "$value->mat_code",
							"qty" => "$value->quantity",
							"unitOfMeasure" => $uom_ura,
							"unitPrice" => "$value->unite_price",
							"total" => "$value->total",
							"taxRate" => "0.18",
							"tax" => "$value->vat",
							"discountTotal" => "-$value->discount",
							"orderNumber" => "$i",
							"discountFlag" => "1",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);
						$i++;
						$discount = 0;
						$discount = round($value->discount - $value->discount / 1.18, 2);
						$itemdetails[] = array(
							"item" => "$value->material_name" . " (Discount)",
							"itemCode" => "$value->mat_code",
							"qty" => "",
							"unitOfMeasure" => "$uom_ura",
							"unitPrice" => "",
							"total" => "-$value->discount",
							"taxRate" => "0.18",
							"tax" => "-$discount",
							"orderNumber" => "$i",
							"discountFlag" => "0",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);

						$i++;

					} else {
						$itemdetails[] = array(
							"item" => "$value->material_name",
							"itemCode" => "$value->mat_code",
							"qty" => "$value->quantity",
							"unitOfMeasure" => $uom_ura,
							"unitPrice" => "$value->unite_price",
							"total" => "$value->total",
							"taxRate" => "0.18",
							"tax" => "$value->vat",
							"orderNumber" => "$i",
							"discountFlag" => "2",
							"deemedFlag" => "2",
							"exciseFlag" => "2",
							"goodsCategoryId" => "$value->commodity_goods_id"
						);
						$i++;
					}
				}

				$vat = 0;
				$net_total = 0;
				$gross_total = round($get_data->footer_total - $get_data->total_discount, 2);
				$vat = round($gross_total - $gross_total / 1.18, 2);
				$net_total = ($gross_total - $header_vat);

				$taxDetails[] = array("taxCategoryCode" => "01", "netAmount" => "$get_data->net_total_amount", "taxRate" => "0.18", "taxAmount" => "$get_data->total_vat", "grossAmount" => "$get_data->total_invoice_value");

				$count = count($get_details);
				$goodsUpload = array(
					"sellerDetails" => array("tin" => "1015520022", "emailAddress" => "123456@163.com", "placeOfBusiness" => "beijin", "referenceNo" => $get_data->invoice_number, "branchName" => "xyz"),
					"basicInformation" => array("deviceNo" => "1015520022_01", "issuedDate" => $get_data->invoice_date, "operator" => "aisino", "currency" => "UGX", "invoiceType" => "1", "invoiceKind" => "1", "dataSource" => "103", "invoiceIndustryCode" => "101"),
					"buyerDetails" => array("buyerTin" => $string->{'tin'}, "buyerMobilePhone" => $string->{'contactNumber'}, "buyerLegalName" => $string->{'legalName'}, "buyerBusinessName" => $string->{'businessName'}, "buyerEmail" => $string->{'contactEmail'}, "buyerType" => "0", "buyerCitizenship" => "Uganda", "buyerSector" => "1"),
					"buyerExtend" => array("district" => $get_data->city_name),
					"goodsDetails" => $itemdetails,
					"taxDetails" => $taxDetails,
					"summary" => array("netAmount" => "$get_data->net_total_amount", "taxAmount" => "$get_data->total_vat", "grossAmount" => "$get_data->total_invoice_value", "itemCount" => "$count", "modeCode" => "0", "remarks" => "This is another remark test.", "qrCode" => ""),
					"payWay" => array(0 => array("paymentMode" => "101", "paymentAmount" => "$get_data->total_invoice_value", "orderNumber" => "a")),
					"extend" => array("reason" => "testing data"),
					"importServicesSeller" => array("importInvoiceDate" => $get_data->invoice_date),
					"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333"),
					"airlineGoodsDetails" => array(0 => array("item" => $get_details[0]->material_name, "itemCode" => "", "qty" => "2", "unitOfMeasure" => "103", "unitPrice" => "150.00", "total" => "1", "orderNumber" => "1")),
					"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333")
				);
				// dd($goodsUpload);
				$result = $this->make_post('T109', $goodsUpload);
				// dd($result);
				$resp = json_decode($result);
				// dd($resp);
				if ($resp && $resp->{'sellerDetails'}) {
					$string = $resp->{'sellerDetails'}->{'referenceNo'};
					DB::table('tbl_route_invoice_header')
						->where('invoice_number', $resp->{'sellerDetails'}->{'referenceNo'})
						->update([
							'ura_invoiceId' => $resp->{'basicInformation'}->{'invoiceId'},
							'ura_invoiceNo' => $resp->{'basicInformation'}->{'invoiceNo'},
							'ura_antifakeCode' => $resp->{'basicInformation'}->{'antifakeCode'},
							'ura_qrCode' => $resp->{'summary'}->{'qrCode'},
							'efris_posted' => '1'
						]);
					return redirect(route('salesman_invoice_list'))->with('successMessage', 'EFRIS Invoice added successfully');
				} else {
					$error_store = array
					(
						'enterface_code' => 'T109',
						'error_massege' => $result,
						'tin_no' => '1015520022',
					);
					DB::table('tbl_efris_log_dashboard')->insert($error_store);
					return redirect(route('salesman_invoice_list'))->with('alertMessage', $result);
				}

			} else {
				$error_store = array
				(
					'enterface_code' => 'T119',
					'error_massege' => $result,
					'tin_no' => '1015520022',
				);
				DB::table('tbl_efris_log_dashboard')->insert($error_store);
				DB::rollback();
				return redirect(route('salesman_invoice_list'))->with('alertMessage', 'EFRIS Customer Tin Number not valid');
			}
		}
		$detail_unit_price = 0;
		$detail_total = 0;
		$detail_vat = 0;
		$detail_discount = 0;
		if ($get_data->efris_category == '2' && $get_data->tin_no == '') {
			$header_vat = 0;
			$i = 0;
			foreach ($get_details as $key => $value) {
				$uom_ura = 0;
				if ($value->uom_id == '1') {
					$uom_ura = 'CT';
				}
				if ($value->uom_id == '2') {
					$uom_ura = 'DZN';
				}
				if ($value->uom_id == '3') {
					$uom_ura = 'PP';
				}
				$detail_unit_price = round($value->unite_price, 2);
				$detail_total = round($value->total, 2);
				$detail_vat = round($value->vat, 2);
				$detail_discount = round($value->discount, 2);

				if ($detail_discount > 0) {
					$itemdetails[] = array(
						"item" => "$value->material_name",
						"itemCode" => "$value->mat_code",
						"qty" => "$value->quantity",
						"unitOfMeasure" => $uom_ura,
						"unitPrice" => "$detail_unit_price",
						"total" => "$detail_total",
						"taxRate" => "0.18",
						"tax" => "$detail_vat",
						"discountTotal" => "-$detail_discount",
						"orderNumber" => "$i",
						"discountFlag" => "1",
						"deemedFlag" => "2",
						"exciseFlag" => "2",
						"goodsCategoryId" => "$value->commodity_goods_id"
					);
					$i++;
					$discount = 0;
					$discount = round($detail_discount - $detail_discount / 1.18, 2);
					$itemdetails[] = array(
						"item" => "$value->material_name" . " (Discount)",
						"itemCode" => "$value->mat_code",
						"qty" => "",
						"unitOfMeasure" => "$uom_ura",
						"unitPrice" => "",
						"total" => "-$detail_discount",
						"taxRate" => "0.18",
						"tax" => "-$discount",
						"orderNumber" => "$i",
						"discountFlag" => "0",
						"deemedFlag" => "2",
						"exciseFlag" => "2",
						"goodsCategoryId" => "$value->commodity_goods_id"
					);

					$i++;

				} else {
					$itemdetails[] = array(
						"item" => "$value->material_name",
						"itemCode" => "$value->mat_code",
						"qty" => "$value->quantity",
						"unitOfMeasure" => $uom_ura,
						"unitPrice" => "$detail_unit_price",
						"total" => "$detail_total",
						"taxRate" => "0.18",
						"tax" => "$detail_vat",
						"orderNumber" => "$i",
						"discountFlag" => "2",
						"deemedFlag" => "2",
						"exciseFlag" => "2",
						"goodsCategoryId" => "$value->commodity_goods_id"
					);
					$i++;
				}
			}

			$vat = 0;
			$net_total = 0;
			$header_net = 0;
			$header_vats = 0;
			$header_totals = 0;
			$header_footer_total = 0;
			$header_discount = 0;

			$header_net = round($get_data->net_total_amount, 2);
			$header_vats = round($get_data->total_vat, 2);
			$header_totals = round($get_data->total_invoice_value, 2);
			$header_footer_total = round($get_data->footer_total, 2);
			$header_discount = round($get_data->total_discount, 2);
			$gross_total = round($header_footer_total - $header_discount, 2);
			$vat = round($gross_total - $gross_total / 1.18, 2);
			$net_total = ($gross_total - $header_vats);

			$taxDetails[] = array("taxCategoryCode" => "01", "netAmount" => "$header_net", "taxRate" => "0.18", "taxAmount" => "$header_vats", "grossAmount" => "$header_totals");

			$count = count($get_details);
			$goodsUpload = array(
				"sellerDetails" => array("tin" => "1015520022", "emailAddress" => "123456@163.com", "placeOfBusiness" => "beijin", "referenceNo" => $get_data->invoice_number, "branchName" => "xyz"),
				"basicInformation" => array("deviceNo" => "1015520022_01", "issuedDate" => $get_data->invoice_date, "operator" => "aisino", "currency" => "UGX", "invoiceType" => "1", "invoiceKind" => "1", "dataSource" => "103", "invoiceIndustryCode" => "101"),
				"buyerDetails" => array("buyerLegalName" => $get_data->customer_names, "buyerMobilePhone" => $get_data->customer_name, "buyerType" => "1", "buyerCitizenship" => "Ugandan", "buyerSector" => "1"),
				"buyerExtend" => array("district" => $get_data->customer_name),
				"goodsDetails" => $itemdetails,
				"taxDetails" => $taxDetails,
				"summary" => array("netAmount" => "$header_net", "taxAmount" => "$header_vats", "grossAmount" => "$header_totals", "itemCount" => "$count", "modeCode" => "0", "remarks" => "This is another remark test.", "qrCode" => ""),
				"payWay" => array(0 => array("paymentMode" => "101", "paymentAmount" => "$header_totals", "orderNumber" => "a")),
				"extend" => array("reason" => "testing data"),
				"importServicesSeller" => array("importInvoiceDate" => $get_data->invoice_date),
				"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333"),
				"airlineGoodsDetails" => array(0 => array("item" => $get_details[0]->material_name, "itemCode" => "", "qty" => "2", "unitOfMeasure" => "103", "unitPrice" => "150.00", "total" => "1", "orderNumber" => "1")),
				"edcDetails" => array("tankNo" => "1111", "pumpNo" => "2222", "nozzleNo" => "3333")
			);
			//    dd($goodsUpload);
			$result = $this->make_post('T109', $goodsUpload);
			// dd($result);
			$resp = json_decode($result);
			// dd($resp);
			if ($resp && $resp->{'sellerDetails'}) {
				$string = $resp->{'sellerDetails'}->{'referenceNo'};
				DB::table('tbl_route_invoice_header')
					->where('invoice_number', $resp->{'sellerDetails'}->{'referenceNo'})
					->update([
						'ura_invoiceId' => $resp->{'basicInformation'}->{'invoiceId'},
						'ura_invoiceNo' => $resp->{'basicInformation'}->{'invoiceNo'},
						'ura_antifakeCode' => $resp->{'basicInformation'}->{'antifakeCode'},
						'ura_qrCode' => $resp->{'summary'}->{'qrCode'},
						'efris_posted' => '1'
					]);
				return redirect(route('salesman_invoice_list'))->with('successMessage', 'EFRIS Invoice added successfully');
			} else {
				$error_store = array
				(
					'enterface_code' => 'T109',
					'error_massege' => $result,
					'tin_no' => '1015520022',
				);
				DB::table('tbl_efris_log_dashboard')->insert($error_store);
				return redirect(route('salesman_invoice_list'))->with('alertMessage', $result);
			}
		}

		if ($get_data->efris_category == '') {

			return redirect(route('salesman_invoice_list'))->with('alertMessage', 'EFRIS category not added in customer');

		}

	}

	public function make_post($interfaceCode, $content)
	{
		$deviceNo = "1015520022_01";
		$data = $this->fetchData();
		$aesKey = $this->getAESKey();

		$json_content = json_encode($content); //request to get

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
		//  dd($resp);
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
		//  dd($isDecrypted);
		return base64_decode($aesKey);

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

		curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'), ));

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
		$pkpath = url('') . "/../public/ppk_key/ssevdprivkey.p12";

		$cert_store = file_get_contents($pkpath);
		$isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
		return $cert_info['pkey'];
	}

	//EFRIS Code End
}
?>