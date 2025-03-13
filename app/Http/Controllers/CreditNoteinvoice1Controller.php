<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\CustomerModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\OutletExpenseModel;
use App\Models\ExpenseTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OutletExpensesReportExport;
use PDF;
use App\Models\CurrencyTypeModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\ReasonTypeModel;
use App\Models\LoginDetailsModels;
use App\Models\RouteDeliveryModel;
use Carbon\Carbon;
use Session;
use URL;
use Illuminate\Support\Facades\Storage;
use App\Exports\RouteDeliveryExport;
use App\Exports\OrderDropdownExport;
use Illuminate\Support\Collection;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;
class CreditNoteinvoice1Controller extends Controller
{

	public function list(Request $request)
	{
      ini_set('memory_limit','-1');

		$role = login_role_info();

		if ($role->is_route_access == 1) {
			$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",", $role->route_id));
			$warehouse = WarehouseModel::where('warehouse_type', '=', '1')->where('status', '=', 'active')->OrderByDesc('id')->WhereIn('id', explode(",", $role->warehouse_id))->get();
		} else {
			$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse = WarehouseModel::where('warehouse_type', '=', '1')->OrderByDesc('id')->where('status', '=', 'active')->get();
		}

		return view('Route_Transaction.credit_note_invoice_list', compact('route', 'warehouse'));
	}
	public function credit_note_list_ajax(Request $request)
	{
		ini_set('memory_limit', -1);
		$role = login_role_info();
		$current_date = date("Y-m-d");
		if ($request->ajax()) {


			$get_data = DB::table('route_credit_note1s')

				->leftJoin('tbl_route_invoice_header', 'route_credit_note1s.invoice_id', '=', 'tbl_route_invoice_header.id')
				->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
				->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')

				//->leftJoin('tbl_route_order_header', 'tbl_route_invoice_header.route_order_id', '=', 'tbl_route_order_header.id')

				->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
				//->leftJoin('tbl_trip_code as trip', 'tbl_route_order_header.trip_id', '=', 'trip.id')
				//->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
				->select(

					'tbl_route_invoice_header.*',
					//	'tbl_route_order_header.id as route_order_id',
					//	'tbl_route_order_header.order_number as route_order_number',
					'tbl_route.route_name',
					'tbl_route.route_code',
					'tbl_warehouse.warehouse_code',
					'tbl_warehouse.warehouse_name',
					//'tbl_currency_type.currency_notation',
					'tbl_customer.customer_name',
					'tbl_salesman.salesman_name',
                     'route_credit_note1s.credit_note_no',
					'route_credit_note1s.total_value',
					'route_credit_note1s.id as ids'
				)
				->orderBy('id', 'DESC');

			if (count($request->all()) < 1) {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(route_credit_note1s.created_at,'%Y-%m-%d'))"), [$current_date, $current_date]);
			}

			if ($request->get('fromdates') != '') {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(route_credit_note1s.created_at,'%Y-%m-%d'))"), [$request->get('fromdates'), $request->get('todates')]);
			}


			$get_filtered_datas = $get_data->get()->all();


			$stock_requests = array();
			foreach ($get_filtered_datas as $key => $get_filters) {


				$stock_requests[$key]['credit_note_no'] = $get_filters->credit_note_no;
				$stock_requests[$key]['invoice_number'] = $get_filters->invoice_number;
				$stock_requests[$key]['invoice_delivery_date'] = date('d M Y h:i A', strtotime($get_filters->created_at));
				$stock_requests[$key]['total_value'] = number_format($get_filters->total_value, 2);
				$stock_requests[$key]['customer_name'] = ucfirst($get_filters->customer_name);
				$stock_requests[$key]['warehouse_name'] = ucfirst($get_filters->warehouse_name);
				$stock_requests[$key]['salesman_name'] = ucfirst($get_filters->salesman_name);
				$stock_requests[$key]['route_code111'] = $get_filters->route_code . ' - ' . ucfirst($get_filters->route_name);
				$stock_requests[$key]['id'] = $get_filters->ids;






			}

			return Datatables::of($stock_requests)
				->addColumn('action', function ($stock_requests) {
					$class = $stock_requests['id'] > 0 ? "region_modal" : "";

					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false"  data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
						<i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
						<a class="dropdown-item" href="credit_note_view_details/' . $stock_requests['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>

						 <a class="dropdown-item" href="credit_note_pdf/' . $stock_requests['id'] . '"><i class="fas fa-download" aria-hidden="true"> PDF</i> </a>
						
						 '
					;


					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);

		}
		//href="delivery_cancel_save/'.$stock_requests['id']. '"


	}

	public function delivery_cancel_id($id)
	{
		ini_set('memory_limit','-1');
		$data = $id;
		$class = "cancel_save";
		$class1 = "cancel_save_id";
		$html = '					
		         <div class="form-row">
				  <div class="col-md-12">
				   <div class="position-relative form-group">
				   <input type="hidden" class="font-weight-bold  text-right ' . $class1 . '" value="' . $data . '" id="delivery_cancel_idss" name="delivery_cancel_idss">
					<label for="region_name" class="ml-2 font-weight-bold">Write Reason For Delivery Cancel</label>
					 <input maxlength="120" name="delivery_cancel_reason_name" id="delivery_cancel_reason_name" type="text" value="" class="form-control" required> 
					 <span id="error" class="text-danger" style="display:none;"></span>
					 </div>  
				    </div>    
				   </div>  
				 			
				 <div class=" ">
				  <div class="col-md-5"></div>  
				  <button id="submits" class="mt-3 btn btn-primary btn-lg ' . $class . '">Save</button> 
				  <div class="col-md-0.5"></div> 
				  <a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a> 
				 </div>';

		$return['html'] = $html;
		echo json_encode($return);
		die;

	}

	public function delivery_cancel_store_data(Request $request, $id, $name)
	{

		DB::table('tbl_route_delivery_header')
			->where('tbl_route_delivery_header.id', '=', $id)
			->update([
				"load_status_flag" => "2",
				"delivery_cancel_reason_name" => $name,
				'load_status' => 'Canceled'
			]);

		return redirect(route('route_delivery_list'));
	}


	 
	public function add()
	{
		ini_set('memory_limit','-1');
		$role = login_role_info();
		 
		$user_id = Session::get('user_id');
		$result = DB::table('route_credit_note1s')
			->select('route_credit_note1s.*')->get()->sortByDesc('id')->first();

		if ($role->is_route_access == 1) {
			$route = DB::table('tbl_route')->where('status', '=', 'active')->WhereIn('id', explode(",", $role->route_id))->get();


		} else {

			$route = DB::table('tbl_route')->where('status', '=', 'active')->get();

		}



		if ($result == '') {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->credit_note_no;
		} else {
			$getcode = $result->credit_note_no;
			$last_code = ++$getcode;
		}


		$material_master = DB::table('tbl_material_master')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation')
			->get()->all();

		$material_category = MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$material = MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('efris_posted', '=', '1')->where('status', '=', 'active');

		$role = login_role_info();

		if ($role->is_route_access == 1) {
			$salesman = SalesmanModel::whereIn('route_id', explode(",", $role->route_id))
				->where('salesman_type_id', '=', '25')
				->where('status', '=', 'active')
				->orderByDesc('id')
				->get();

		} else {

			$salesman = SalesmanModel::all()->sortByDesc('id')->where('salesman_type_id', '=', '25')->where('status', '=', 'active');

		}

		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		return view('Route_Transaction.credit_note_invoice', compact('last_code', 'material_master', 'material_category', 'material', 'login_user', 'salesman', 'route'));

	}

	public function edit($id)
	{
		ini_set('memory_limit','-1');
		$user_id = Session::get('user_id');
		$result = DB::table('tbl_route_delivery_header')
			->select('tbl_route_delivery_header.*', 'tbl_salesman.salesman_type_id')
			->leftJoin('tbl_salesman', 'tbl_route_delivery_header.salesman_id', '=', 'tbl_salesman.id')
			->where('tbl_route_delivery_header.id', $id)->get()->sortByDesc('tbl_route_delivery_header.id')->first();

		if (!is_object($result)) {
			return redirect(route('route_delivery_list'))->with('alertMessage', "No Record Found");
		} else {


			//
			if ($result == '') {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->route_order_delivery;
			} else {
				$getcode = $result->route_delivery_number;
				$last_code = ++$getcode;
			}


			$material_master = DB::table('tbl_material_master')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation')
				->get()->all();

			$material_category = MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

			$material = MaterialMasterModel::all()->sortByDesc('id')->where('unit_price', '>', 0)->where('status', '=', 'active');

			$role = login_role_info();

			if ($role->is_route_access == 1) {
				$salesman = SalesmanModel::whereIn('route_id', explode(",", $role->route_id))
					->where('salesman_type_id', '=', '25')
					->where('status', '=', 'active')
					->orderByDesc('id')
					->get();

			} else {
				if ($result->salesman_type_id == '1') {
					$salesman = DB::table('tbl_salesman')->where('salesman_type_id', '=', '1')->get();

				} else {
					$salesman = DB::table('tbl_salesman')
						->select('tbl_salesman.*', 'tbl_salesman.id as sals_id')
						->whereRaw("find_in_set($result->route_id,tbl_salesman.delivery_route)")
						->get()->all();
				}
			}

			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

			$get_data_details1 = DB::table('tbl_return_sales_details')
				->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_return_sales_details.*', 'tbl_material_master.material_name', 'tbl_material_master.vat as material_vat', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id', '=', $id)->get()->all();

			$get_data_details = DB::table('tbl_route_delivery_details')
				->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select(
					'tbl_route_delivery_details.*',
					'tbl_material_master.material_name',
					'tbl_material_master.material_category_new_id',
					'tbl_material_master.material_category_id',
					'tbl_material_master.brand',
					'tbl_material_master.vat as material_vat',
					'tbl_unit_of_measurement.uom_name',
					'tbl_unit_of_measurement.unit_notation'
				)
				->where('tbl_route_delivery_details.header_id', '=', $id)->get()->all();

			$get_data1 = DB::table('tbl_route_delivery_details')
				->select('tbl_route_delivery_details.*')->where('tbl_route_delivery_details.header_id', '=', $id)->get()->first();

			$get_data = DB::table('tbl_route_delivery_header')
				->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
				->select('tbl_route_delivery_header.*', 'tbl_customer.region', 'tbl_customer.customer_category')
				->where('tbl_route_delivery_header.id', '=', $id)
				->get()->first();

			return view('Route_Transaction.route_delivery_edit', compact('last_code', 'material_master', 'material_category', 'material', 'login_user', 'salesman', 'get_data_details1', 'get_data1', 'result', 'get_data_details', 'get_data'));

		}
	}

	public function get_order_number($id, $order_date)
	{

		ini_set('memory_limit','-1');
		$details = new LoginDetailsModels;
		$login_details = $details->login_details();
		$warehouse = explode(",", $login_details['warehouse_id']);
		$route = explode(",", $login_details['route_id']);
		$role = login_role_info();
		if ($id == 1) {
			if ($role->is_route_access == 1) {

				$get_data1 = DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_route_order_header.id', 'tbl_route_order_header.order_number', 'tbl_route_order_header.order_date', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
					->where('tbl_route_order_header.is_deliver', '=', '0')->whereIn('tbl_route_order_header.route_id', explode(",", $role->route_id))
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at', $order_date)
					->get()->all();


			} else {
				$get_data1 = DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_route_order_header.id', 'tbl_route_order_header.order_number', 'tbl_route_order_header.order_date', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
					->where('tbl_route_order_header.is_deliver', '=', '0')
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at', $order_date)
					->get()->all();

			}


			$role = login_role_info();
			if ($role->is_route_access == 1) {

				$get_data1 = DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_route_order_header.id', 'tbl_route_order_header.order_number', 'tbl_route_order_header.order_date', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
					->where('tbl_route_order_header.is_deliver', '=', '0')->whereIn('tbl_route_order_header.route_id', explode(",", $role->route_id))
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at', $order_date)
					->get();

			} else {
				$get_data1 = DB::table('tbl_route_order_header')
					->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_route_order_header.id', 'tbl_route_order_header.order_number', 'tbl_route_order_header.order_date', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
					->where('tbl_route_order_header.is_deliver', '=', '0')
					->where('tbl_route_order_header.status', '=', 'approved')
					->whereDate('tbl_route_order_header.created_at', $order_date)
					->get();

			}
			echo '<option value=""></option>'; // Empty option

			foreach ($get_data1 as $get_data1s) {
				echo '<option value="' . $get_data1s->id . '">' . $get_data1s->order_number . ' ( ' . ($get_data1s->customer_code) . '-' . $get_data1s->customer_name . ' )-' . $get_data1s->order_date . '</option>';
			}

			// 

		} else {
			if ($role->is_route_access == 1) {
				$get_data1 = DB::table('tbl_return_sales_header')
					->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_return_sales_header.*', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
					->where('tbl_return_sales_header.is_deliver', '=', '0')
					->where('tbl_return_sales_header.status', '=', 'approved')
					->whereIn('tbl_return_sales_header.route_id', explode(",", $role->route_id))->get()->all();
			} else {
				$get_data1 = DB::table('tbl_return_sales_header')
					->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
					->select('tbl_return_sales_header.*', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
					->where('tbl_return_sales_header.is_deliver', '=', '0')
					->where('tbl_return_sales_header.status', '=', 'approved')
					->get()->all();

			}
			?>
			<option value=""> </option>
			<?php
			foreach ($get_data1 as $order_name) {

				?>
				<option value="<?php echo $order_name->id ?>">
					<?php echo $order_name->return_number . ' ( ' . $order_name->customer_code . ' - ' . ucfirst($order_name->customer_name) . ')' . '-' . date('d-m-Y ', strtotime($order_name->order_date)) ?>
				</option>
				<?php
			}

		}
	}

	public function get_salesman_name_delivery($order_no)
	{
		ini_set('memory_limit','-1');
		$get_data1 = DB::table('tbl_route_order_header')
			->leftJoin('tbl_salesman', 'tbl_route_order_header.route_id', '=', 'tbl_salesman.route_id')
			->select('tbl_route_order_header.*', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name', 'tbl_salesman.salesman_type_id', 'tbl_salesman.id as sals_id')
			->where('tbl_route_order_header.id', $order_no)
			->where('tbl_salesman.salesman_type_id', '=', '25')
			->get()->all();

		?>
		<option value=""> </option>
		<?php
		foreach ($get_data1 as $order_name) {

			?>
			<option value="<?php echo $order_name->id ?>">
				<?php echo $order_name->salesman_code . ' - ' . ucfirst($order_name->salesman_name) ?>
			</option>
			<?php
		}
	}

	public function get_order_number_details($route, $return, $order_date, $id)
	{

		ini_set('memory_limit','-1');


		$get_route = DB::table('tbl_route_invoice_header')
			->select('tbl_route_invoice_header.*')
			->where('tbl_route_invoice_header.id', $id)
			->first();

		$tbl_salesman = DB::table('tbl_salesman')->where('id', $get_route->salesman_id)->first();

		$details = new LoginDetailsModels;
		$login_details = $details->login_details();
		$warehouse = explode(",", $login_details['warehouse_id']);
		$route = explode(",", $login_details['route_id']);

		$role = login_role_info();
		if ($id) {
			Excel::store(new OrderDropdownExport($id, $order_date), 'order_drp_' . $role->user_id . '_' . $order_date . '.csv');

		}

		$contents = asset('storage/app/' . 'order_drp_' . $role->user_id . '_' . $order_date . '.csv');

		$file = fopen($contents, "r");
		$oderdetails = new Collection();
		$i = 0;


		while (($row = fgetcsv($file, 10000, ",")) !== false) {
			if ($i != 0) {

				$oderdetails->push((object) [
					"id" => $row[0],
					"order_number" => $row[1],
					"order_date" => $row[2],
					"customer_name" => $row[3],
					"customer_code" => $row[4],
				]);

			}
			$i++;
		}





		if ($role->is_route_access == 1) {
			$get_route_id = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.route_id')
				->where('tbl_route_invoice_header.id', $id)
				->first();

			$salesman = DB::table('tbl_salesman')
				->select('tbl_salesman.*', 'tbl_salesman.id as sals_id')
				->whereIn('salesman_type_id', [1, 2])
				->where('status', '=', 'active')
				->get();


		} else {

			$get_route_id = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.route_id')
				->where('tbl_route_invoice_header.id', $id)
				->first();

			$salesman = DB::table('tbl_salesman')
				->select('tbl_salesman.*', 'tbl_salesman.id as sals_id')
				->whereIn('salesman_type_id', [1, 2])
				->where('status', '=', 'active')
				->get();

		}

		$random = rand(0, 1);

		sleep($random);

		if ($role->is_route_access == 1) {
			$order_name = DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
				->select('tbl_route_invoice_header.*', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
				//->where('tbl_route_invoice_header.order_type_id', '=',$return)
				//->where('tbl_route_invoice_header.is_deliver','=','0')
				->where('tbl_route_invoice_header.status', '=', 'approved')
				->whereIn('tbl_route_invoice_header.route_id', explode(",", $role->route_id))->get()->all();
		} else {


			$order_name = DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
				->select('tbl_route_invoice_header.*', 'tbl_customer.customer_name', 'tbl_customer.customer_code')
				// ->where('tbl_route_invoice_header.order_type_id', '=',$return)
				// ->where('tbl_route_invoice_header.is_deliver','=','0')
				->where('tbl_route_invoice_header.status', '=', 'approved')
				->get()->all();
		}

		$get_data1 = DB::table('tbl_route_invoice_header')
			->select('tbl_route_invoice_header.*')->where('tbl_route_invoice_header.id', '=', $id)->get()->first();

		$get_data_details1 = DB::table('tbl_route_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_route_invoice_details.*', 'tbl_material_master.material_name', 'tbl_material_master.vat as material_vat', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation')->where('tbl_route_invoice_details.header_id', '=', $id)->get()->all();


		$randomId = rand(1, 2);

		sleep($randomId);
		$get_data = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			->select(
				'tbl_route_invoice_header.*',
				'tbl_customer.region',
				'tbl_customer.customer_category',
				'tbl_trading_center.trading_center_code',

				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_name',

				'tbl_trading_center.trading_name'
			)
			->where('tbl_route_invoice_header.id', '=', $id)
			->first();

		sleep($randomId);
		$get_data_details = DB::table('tbl_route_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select(
				'tbl_route_invoice_details.*',
				'tbl_material_master.material_name',
				'tbl_material_master.material_category_new_id',
				'tbl_material_master.material_category_id',
				'tbl_material_master.brand',
				'tbl_material_master.vat as material_vat',
				'tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation'
			)
			->where('tbl_route_invoice_details.header_id', '=', $id)->get()->all();




		$reason = ReasonTypeModel::all()->sortByDesc('id');
		$material_details = MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', 3);
		//$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$user_id = Session::get('user_id');

		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		$user_id = Session::get('user_id');

		$result = DB::table('route_credit_note1s')
			->leftJoin('tbl_route_invoice_header', 'route_credit_note1s.invoice_id', '=', 'tbl_route_invoice_header.id')
			->select('route_credit_note1s.credit_note_no', 'tbl_route_invoice_header.id')
			->orderBy('route_credit_note1s.id', 'desc') // Order by 'id' in descending order
			->first(); // Get the first result in the descending order



		if ($result == '') {
			if ($return == '1') {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->credit_note_no;
			} else {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->credit_note_no;
			}

		} else {
			$getcode = DB::table('route_credit_note1s')
				->leftJoin('tbl_route_invoice_header', 'route_credit_note1s.invoice_id', '=', 'tbl_route_invoice_header.id')
				->select('route_credit_note1s.credit_note_no', 'tbl_route_invoice_header.id')
				->orderBy('route_credit_note1s.id', 'desc') // Order by 'id' in descending order
				->first();

			$last_code = ++$getcode->credit_note_no;

		}

		$material_master = DB::table('tbl_material_master')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation')
			->get()->all();

		$material_category = MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

		/*$user_login =UserModel::all()->sortByDesc('id')->where('id','=',$user_id)->where('status', '=', 'active');
				 
					echo $user_login->company_id;
					exit;
					*/

		$material = MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=', 3);


		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();


		$route = DB::table('tbl_route')->get();


		return view('Route_Transaction.credit_note_invoice', compact('route', 'last_code', 'material_master', 'material_category', 'material', 'login_user', 'get_data', 'get_data_details', 'reason', 'order_name', 'get_data1', 'get_data_details1', 'salesman', 'oderdetails'));

	}

	public function get_material_available_qtyddsdfsdf($uom_id, $material_id)
	{
		ini_set('memory_limit','-1');
		$available_stock = DB::table('tbl_material_uom')
			->join('tbl_material_master', 'tbl_material_uom.material_id', '=', 'tbl_material_master.id')
			->join('tbl_warehouse_stock', 'tbl_material_uom.material_id', '=', 'tbl_warehouse_stock.material_id')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_uom.*', 'tbl_warehouse_stock.qty', 'tbl_material_master.material_code', 'tbl_unit_of_measurement.uom_name')
			->where('tbl_material_master.id', '=', $material_id)
			->get()->all();

		return view('Route_Transaction.credit_note_invoice', compact('available_stock'));

	}


	public function get_material()
	{
		$material = MaterialMasterModel::all()->sortByDesc('id')->where('efris_posted', '=', '1')->where('unit_price', '>', 0)->where('material_types_id', '=', '3')->where('status', '=', 'active');
		?>
		<option value=""> </option>
		<?php
		foreach ($material as $material_name) {
			?>
			<option value="<?php echo $material_name->id ?>">
				<?php echo $material_name->material_code . ' - ' . $material_name->material_name ?>
			</option>
			<?php
		}
		//return response()->json($get_data);		
	}

	public function get_material_available_qtydd($uom_id, $material_id)
	{
		$available_stock = DB::table('tbl_material_uom')
			->join('tbl_material_master', 'tbl_material_uom.material_id', '=', 'tbl_material_master.id')
			->join('tbl_warehouse_stock', 'tbl_material_uom.material_id', '=', 'tbl_warehouse_stock.material_id')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_uom.*', 'tbl_warehouse_stock.qty', 'tbl_material_master.material_code', 'tbl_unit_of_measurement.uom_name')
			->where('tbl_material_master.id', '=', $material_id)
			->get()->all();

		// dd($available_stock);   

		return response()->json($available_stock);

	}

	public function get_resion($id)
	{
		$reason = ReasonTypeModel::all()->sortByDesc('id')->where('return_type', '=', $id);

		foreach ($reason as $key => $data) {
			?>
			<option value="<?php echo $data->id; ?>"><?php echo $data->reasion_type; ?></option>
			<?php
		}
	}

	public function get_material_detailsUom1($id, $row)
	{
		$uom12 = UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
		 t1.alt_uom) WHERE t1.`id`=' . $id . '');
		$get_material_price = MaterialMasterModel::find($id);
		$alt_unit_price = explode(",", $get_material_price->alt_unit_price);
		//dd($alt_unit_price);	
		$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);

		foreach ($material_master as $key => $data) {
			?>
			<option <?php if ($data->id == $material->uom)
				echo 'selected'; ?> value="<?php echo $data->id; ?>">
				<?php echo $data->unit_notation; ?>
			</option>
			<?php
		}
	}
	public function get_material_price($id, $val)
	{
		$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);
		$alt_uom = explode(",", $material->alt_uom);
		$key = array_search($id, $alt_uom);
		$alt_unit_price = explode(",", $material->alt_unit_price);
		// print_r($alt_unit_price);
		echo $alt_unit_price[$key];

	}

	public function save(Request $request)
	{

 
		$role = login_role_info();
		ini_set('memory_limit', '-1');
		$material_name = explode(",", $request->material_name);
		$uom = explode(",", $request->uom);
		$brand = explode(",", $request->brand);
		$material_category = explode(",", $request->material_category);
		$quantity = explode(",", $request->quantity);
		$packing_size = explode(",", $request->packing_size);
		$begpacking_size = explode(",", $request->begpacking_size);
		$pricing_plan = explode(",", $request->pricing_plan);
		$vat = explode(",", $request->vat);
		$price = explode(",", $request->price);
		$net_amount = explode(",", $request->net_amount);
		$discount = explode(",", $request->discount);
		$discount_id = explode(",", $request->discount_id);
		$discount_type = explode(",", $request->discount_type);
		$gross = explode(",", $request->gross);
		$total = explode(",", $request->total);


		Storage::delete('order_drp_' . $role->user_id . '_' . $request->order_date . '.csv');

		if ($request->invoice_id) {

			$current = Carbon::now();
			$user_id = Session::get('user_id');

			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_user.company_id', 'tbl_currency_type.currency_notation', 'tbl_currency_type.id as currency_id')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

			DB::beginTransaction();
			try {
				$invoice_amount_totali = $request->invoice_amount_totali;
 
				$invoice_amount_totalis = str_replace(',', '', $invoice_amount_totali);
				$data3 = [
					'invoice_id' => $request->invoice_id,
					'credit_note_no' => $request->last_code,
					'status' =>'pending',
					'customer_id' => $request->customer_ids12,
					'footer_amount_totali' => $request->footer_amount_totali,
					'credit_note_date' => $request->credit_note_date,
					'gross_amount_totali' => $request->gross_amount_totali,
					'vat_amount_totali' => $request->vat_amount_totali,
					'discount_amount_totali' => $request->discount_amount_totali,
					'net_amount_totali' => $request->net_amount_totali,
					'invoice_amount_totali' =>$invoice_amount_totalis,
					'vat_flag_store' => $request->vat_flag_store,
					 
					'created_at' => $current,
					'updated_user' => $user_id,
					'created_user' => $user_id,
					'company_id' => $login_user->company_id,
				];

				$header_id = DB::table('route_credit_note1s')->insertGetId($data3);

				$routeDeliveryDetails = [];
				$total_value = 0;

				// Prepare route delivery details and calculate total value
				foreach ($material_name as $key => $n) {
					if (!empty($quantity[$key])) {
						$routeDeliveryDetails[] = [
							'material_id' => $material_name[$key],
							'header_id' => $header_id,
							'uom_id' => $uom[$key],
							'unite_price' => $price[$key],
							'gross_total' => $gross[$key],
							'net_amount' => $net_amount[$key],
							'vat' => $vat[$key],
							'total' => $total[$key],
							'discount' => $discount[$key],
							'discount_id' => $discount_id[$key],
							'quantity' => $quantity[$key],
							'pricing_plan' => $pricing_plan[$key],
							'base_qty' => $packing_size[$key],
							'updated_at' => $current,
						];

						// Add to total value
						$total_value += $total[$key];
					}
				}

				// Update the total value in the header record
				DB::table('route_credit_note1s')
					->where('id', $header_id)
					->update([
						'total_value' => $total_value
					]);

				DB::table('tbl_route_invoice_header')
					->where('id', $request->invoice_id)
					->update([
						'is_credit_note' => '1'
					]);

				// Insert all route delivery details if they exist
				if (!empty($routeDeliveryDetails)) {
					DB::table('route_credit_note_details')->insert($routeDeliveryDetails);
				}

				DB::commit();
				return ajax_response(true, [], '', $request->route_delivery_number . ' Credit Note  Save Successfully', $this->success);

			} catch (\Exception $exception) {

				DB::rollback();
				return ajax_response(false, [], '', 'Oops!!!, something went wrong, please try again.', $this->unauthorized);

			} catch (\Throwable $exception) {

				DB::rollback();
				return ajax_response(false, [], '', 'Oops!!!, something went wrong, please try again.', $this->unauthorized);

			}
		}

	}

	 


	public function view($id)
	{
		ini_set('memory_limit','-1');
		$user_id = Session::get('user_id');
		$get_data = DB::table('tbl_route_delivery_header')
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
			->select(
				'tbl_route_delivery_header.*',
				'revuser.first_name  as reverse_uname',
				'tbl_customer.customer_name',
				'tbl_customer.customer_code',
				'tbl_warehouse.warehouse_name',
				'tbl_warehouse.warehouse_code',
				'tbl_currency_type.currency_notation',
				'tc.company_name',
				'tc.address',
				'tbl_user.first_name',
				'u.first_name as uname',
				'us.first_name as usname',
				'tc.email_id',
				'tc.company_tin_no',
				'tc.contact_no',
				'tbl_salesman.salesman_name',
				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_type_id',
				'tbl_route_order_header.order_number'
			)->where('tbl_route_delivery_header.id', '=', $id)->get()->first();

		$get_data_details = DB::table('tbl_route_delivery_details')
			->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->leftJoin('tbl_reason_type', 'tbl_route_delivery_details.resion', '=', 'tbl_reason_type.id')
			->select('tbl_route_delivery_details.*', 'tbl_material_master.material_code', 'tbl_material_master.material_name', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation', 'tbl_reason_type.reasion_type')->where('tbl_route_delivery_details.header_id', '=', $id)->get()->all();


		$get_data_details1 = DB::table('tbl_delivery_history_details')
			->leftJoin('tbl_material_master', 'tbl_delivery_history_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_delivery_history_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->leftJoin('tbl_reason_type', 'tbl_delivery_history_details.resion', '=', 'tbl_reason_type.id')
			->select('tbl_delivery_history_details.*', 'tbl_material_master.material_code', 'tbl_material_master.material_name', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation', 'tbl_reason_type.reasion_type')->where('tbl_delivery_history_details.header_id', '=', $id)->get()->all();

		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();


		$reason = ReasonTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');




		if (is_object($get_data)) {
			return view('Route_Transaction.route_delivery_view', compact('get_data', 'get_data_details', 'login_user', 'reason', 'user_id', 'get_data_details1'));
		} else {
			return redirect(route('route_delivery_list'))->with('alertMessage', "No Record Found");
		}
		// 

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

	public function company_get_material_excise($id)
	{
		$material_vat = MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);

		echo $material_vat->excise;
	}

	public function company_get_material_vat($id)
	{
		$material_vat = MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);

		echo $material_vat->vat;
	}

	public function get_warehousename_filter_delivery($id, $warehouse_url)
	{
		$material = WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distributor', '=', $id)->where('warehouse_type', '=', 1);

		?>
		<option value=""> </option>
		<?php
		foreach ($material as $material_name) {
			?>
			<option <?php if ($material_name->id == $warehouse_url) {
				echo "selected";
			} ?> value="<?php echo $material_name->id ?>">
				<?php echo $material_name->warehouse_code . ' - ' . $material_name->warehouse_name ?>
			</option>
			<?php
		}

	}

	public function get_return_code_delevery($id)
	{
		$result = DB::table('tbl_route_delivery_header')
			->select('tbl_route_delivery_header.route_delivery_number')
			->where('tbl_route_delivery_header.order_type', '=', $id)
			->get()->first();
		if ($result == '') {
			if ($id == '1') {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->route_order_delivery;
			} else {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->route_return_delivery;
			}
		} else {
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
		ini_set('memory_limit','-1');
		$get_data = DB::table('tbl_route_delivery_header')
			->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_route_delivery_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_company', 'tbl_route_delivery_header.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_user', 'tbl_route_delivery_header.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_user as user', 'tbl_route_delivery_header.approved_by', '=', 'user.id')
			->leftJoin('tbl_currency_type', 'tbl_route_delivery_header.currency_id', '=', 'tbl_currency_type.id')
			->select(
				'tbl_route_delivery_header.*',
				'tbl_route_delivery_header.created_at as root_date',
				'tbl_company.company_name',
				'tbl_company.address as com_address',
				'tbl_company.email_id as com_email',
				'tbl_company.company_tin_no as com_tin_no',
				'tbl_company.contact_no as com_contact',
				'tbl_customer.customer_name',
				'tbl_customer.customer_code',
				'tbl_company.company_logo',
				'tbl_customer.address',
				'tbl_customer.tin_no',
				'tbl_customer.contact_no',
				'tbl_customer.email',
				'tbl_warehouse.warehouse_name',
				'tbl_warehouse.warehouse_code',
				'tbl_currency_type.currency_notation',
				'tbl_user.first_name as fname',
				'user.first_name'
			)->where('tbl_route_delivery_header.id', '=', $id)->get()->first();

		$get_data_details = DB::table('tbl_route_delivery_details')
			->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->leftJoin('tbl_reason_type', 'tbl_route_delivery_details.resion', '=', 'tbl_reason_type.id')
			->select('tbl_route_delivery_details.*', 'tbl_material_master.material_code', 'tbl_material_master.material_name', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation', 'tbl_reason_type.reasion_type')->where('tbl_route_delivery_details.header_id', '=', $id)->get()->all();

		$pdf = PDF::loadView('export.pdf.route_delivery_pdf', compact('get_data', 'get_data_details'));
		return $pdf->download('route_delivery.pdf');
	}


	// 


	public function delivery_history_api($id)
	{
		ini_set('memory_limit','-1');
		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_route_delivery_header')
			->select(
				'tbl_route_delivery_header.id',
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
		if ($get_data != '') {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $get_data[$key]->id;
				$return_data1[$key]['order_number'] = $get_data[$key]->order_number;
				$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
				$return_data1[$key]['customer_id'] = $get_data[$key]->customer_id;
				$return_data1[$key]['order_date'] = $get_data[$key]->order_date;
				$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
				$return_data1[$key]['subregion_id'] = $get_data[$key]->subregion_id;
				$return_data1[$key]['region_id'] = $get_data[$key]->region_id;
				$return_data1[$key]['trading_center_id'] = $get_data[$key]->trading_center_id;
				$return_data1[$key]['currency_id'] = $get_data[$key]->currency_id;
				$return_data1[$key]['total_gross'] = $get_data[$key]->total_gross;
				$return_data1[$key]['total_vat'] = $get_data[$key]->total_vat;
				$return_data1[$key]['total_discount'] = $get_data[$key]->total_discount;
				$return_data1[$key]['net_total_amount'] = $get_data[$key]->net_total_amount;
				$return_data1[$key]['footer_total'] = $get_data[$key]->footer_total;
				$return_data1[$key]['status'] = ucfirst($get_data[$key]->status);

				$get_material_data = DB::table('tbl_route_delivery_details')
					->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
					->select(
						'tbl_route_delivery_details.id',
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
					->where('tbl_route_delivery_details.header_id', '=', $get_data[$key]->id)
					->get();


				if ($get_material_data != '') {
					foreach ($get_material_data as $key1 => $load_details1) {
						$fields[$key1] =
							array( //this array must be created dynamic 
								'material_id' => $get_material_data[$key1]->material_id,
								'material_name' => $get_material_data[$key1]->material_name,
								'material_code' => $get_material_data[$key1]->material_code,
								'uom_id' => $get_material_data[$key1]->uom_id,
								'uom_name' => $get_material_data[$key1]->unit_notation,
								'quantity' => $get_material_data[$key1]->quantity,
								'total' => $get_material_data[$key1]->total,
								'gross_total' => $get_material_data[$key1]->gross_total,
								'unite_price' => $get_material_data[$key1]->unite_price,
								'net_amount' => $get_material_data[$key1]->net_amount,
								'vat' => $get_material_data[$key1]->vat,
							);
					}
					$return_data1[$key]['Details'] = $fields;
					$fields = array();
				}
				$get_material_data = DB::table('tbl_delivery_history_details')
					->leftJoin('tbl_material_master', 'tbl_delivery_history_details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_delivery_history_details.uom_id', '=', 'tbl_unit_of_measurement.id')
					->select(
						'tbl_delivery_history_details.id',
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
					->where('tbl_delivery_history_details.header_id', '=', $get_data[$key]->id)
					->get();
				if ($get_material_data != '') {
					foreach ($get_material_data as $key1 => $load_details1) {
						$fields[$key1] =
							array( //this array must be created dynamic 
								'material_id' => $get_material_data[$key1]->material_id,
								'material_name' => $get_material_data[$key1]->material_name,
								'material_code' => $get_material_data[$key1]->material_code,
								'uom_id' => $get_material_data[$key1]->uom_id,
								'uom_name' => $get_material_data[$key1]->unit_notation,
								'quantity' => $get_material_data[$key1]->quantity,
								'total' => $get_material_data[$key1]->total,
								'gross_total' => $get_material_data[$key1]->gross_total,
								'unite_price' => $get_material_data[$key1]->unite_price,
								'net_amount' => $get_material_data[$key1]->net_amount,
								'vat' => $get_material_data[$key1]->vat,
							);
					}
					$return_data1[$key]['History'] = $fields;
					$fields = array();
				}
			}
			// 

			// 

		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Delivery Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	// 

	public function check_availbl_stock_route_delivery($warehouse, $id, $val)
	{
		ini_set('memory_limit','-1');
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

	public function get_material_price9_route_delivery($id, $val, $uom, $reason)
	{

		$alt_unit_price = DB::table('tbl_warehouse_stock')->select('qty as stock')
			->where('warehouse_id', $id)
			->where('material_id', $val)
			->get();

		$s = 0;
		$count = count($alt_unit_price);
		if ($count > 0)
			echo $alt_unit_price[0]->stock;
		else
			echo $s;
	}

	public function get_customer_data($route_id)
	{

		
		$customer = DB::table('tbl_customer')->whereIn('customer_type',[5,1])->where('route_id', $route_id)->get();

		?>
		<option value=""> </option>
		<?php
		foreach ($customer as $customera) {

			?>
			<option value="<?php echo $customera->id ?>">
				<?php echo $customera->customer_code . ' - ' . ucfirst($customera->customer_name) ?>
			</option>
			<?php
		}


	}

	public function get_invoice_data($customer_ids, $order_date)
	{


		$get_invoice = DB::table('tbl_route_invoice_header')
			->where('customer_name', $customer_ids)
			->where('is_credit_note', 0)
			->whereDate('created_at', '=', $order_date)
			->get();

		?>
		<option value=""> </option>
		<?php
		foreach ($get_invoice as $get_invoicea) {

			?>
			<option value="<?php echo $get_invoicea->id ?>"><?php echo $get_invoicea->invoice_number ?> </option>
			<?php
		}

	}


	public function view_data($id)
	{


		$user_id = Session::get('user_id');

		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		$get_data = DB::table('route_credit_note1s')
			->leftJoin('tbl_route_invoice_header', 'route_credit_note1s.invoice_id', '=', 'tbl_route_invoice_header.id')
			->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			->select(

				'tbl_route_invoice_header.*',
				'route_credit_note1s.credit_note_no',
				'route_credit_note1s.status as cr_status',
				'route_credit_note1s.credit_note_date',
				'route_credit_note1s.total_value',
				'route_credit_note1s.id as ids',
				'route_credit_note1s.footer_amount_totali',
				'route_credit_note1s.gross_amount_totali',
				'route_credit_note1s.vat_amount_totali',
				'route_credit_note1s.discount_amount_totali',
				'route_credit_note1s.net_amount_totali',
				'route_credit_note1s.invoice_amount_totali',
				'route_credit_note1s.vat_flag_store',
				'tbl_customer.customer_name',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_name',
				'tbl_route.route_code',
				'tbl_route.route_name',

			)
			->where('route_credit_note1s.id', $id)
			->first();



		$get_data_details = DB::table('route_credit_note_details')
			->leftJoin('tbl_material_master', 'route_credit_note_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'route_credit_note_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select(
				'route_credit_note_details.*',
				'tbl_material_master.material_name',
				'tbl_material_master.material_category_new_id',
				'tbl_material_master.material_category_id',
				'tbl_material_master.brand',
				'tbl_material_master.vat as material_vat',
				'tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation'
			)
			->where('route_credit_note_details.header_id', '=', $id)->get()->all();






		return view('Route_Transaction.credit_note_invoice_view', compact('get_data', 'get_data_details', 'login_user'));

	}

	public function credit_note_pdf($id)
	{

		ini_set('memory_limit','-1');


		$user_id = Session::get('user_id');
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		$get_data = DB::table('route_credit_note1s')
			->leftJoin('tbl_route_invoice_header', 'route_credit_note1s.invoice_id', '=', 'tbl_route_invoice_header.id')
			->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_company', 'tbl_route_invoice_header.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_user', 'tbl_route_invoice_header.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_user as user', 'tbl_route_invoice_header.approved_by', '=', 'user.id')
			->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
			->select(

				'tbl_route_invoice_header.*',
				'route_credit_note1s.credit_note_no',
				'route_credit_note1s.created_user as credit_note_user',
				'route_credit_note1s.updated_user as credit_note_updated_user',
				'route_credit_note1s.total_value',
				'route_credit_note1s.created_at as created_ats',
				'route_credit_note1s.footer_amount_totali',
				'route_credit_note1s.gross_amount_totali',
				'route_credit_note1s.vat_amount_totali',
				'route_credit_note1s.discount_amount_totali',
				'route_credit_note1s.net_amount_totali',
				'route_credit_note1s.invoice_amount_totali',
				'route_credit_note1s.vat_flag_store',
				'tbl_customer.customer_name',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_name',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_warehouse.warehouse_name',
				'tbl_warehouse.warehouse_code',
				'tbl_company.company_name',
				'tbl_company.address as com_address',
				'tbl_company.email_id as com_email',
				'tbl_company.company_tin_no as com_tin_no',
				'tbl_company.contact_no as com_contact',
				'tbl_customer.customer_name',
				'tbl_customer.customer_code',
				'tbl_company.company_logo',
				'tbl_customer.address',
				'tbl_customer.tin_no',
				'tbl_customer.contact_no',
				'tbl_customer.email',
				'tbl_user.first_name as fname',
				'user.first_name',
				'tbl_route_invoice_header.created_at as root_date'
			)
			->where('route_credit_note1s.id', $id)
			->first();



		// $get_data_details = DB::table('tbl_route_delivery_details')
		// ->leftJoin('tbl_material_master', 'tbl_route_delivery_details.material_id', '=', 'tbl_material_master.id')
		// ->leftJoin('tbl_unit_of_measurement', 'tbl_route_delivery_details.uom_id', '=', 'tbl_unit_of_measurement.id')
		// ->leftJoin('tbl_reason_type', 'tbl_route_delivery_details.resion', '=', 'tbl_reason_type.id')
		// ->select('tbl_route_delivery_details.*', 'tbl_material_master.material_code', 'tbl_material_master.material_name', 'tbl_unit_of_measurement.uom_name', 'tbl_unit_of_measurement.unit_notation', 'tbl_reason_type.reasion_type')->where('tbl_route_delivery_details.header_id', '=', $id)->get()->all();

		$get_data_details = DB::table('route_credit_note_details')
			->leftJoin('tbl_material_master', 'route_credit_note_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'route_credit_note_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select(
				'route_credit_note_details.*',
				'tbl_material_master.material_name',
				'tbl_material_master.material_code',
				'tbl_material_master.material_category_new_id',
				'tbl_material_master.material_category_id',
				'tbl_material_master.brand',
				'tbl_material_master.vat as material_vat',
				'tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation'
			)
			->where('route_credit_note_details.header_id', '=', $id)->get()->all();


		$pdf = PDF::loadView('export.pdf.credit_note_pdf', compact('get_data', 'get_data_details', 'login_user'));
		return $pdf->download('credit_note.pdf');


	}

	public function approvel_credit_note($id)
	{
		ini_set('memory_limit','-1');
		$current = Carbon::now()->format('Y-m-d H:i:s');
		$user_id = Session::get('user_id');
		 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_currency_type.id as currency_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

		 	$check_approval_id =DB::table('tbl_credit_note_header')
			->leftJoin('tbl_user', 'tbl_credit_note_header.approved_by', '=', 'tbl_user.id')
			->select('tbl_credit_note_header.id','tbl_credit_note_header.status','tbl_user.first_name')
			->where('tbl_credit_note_header.id', $id)
			->where('tbl_credit_note_header.status','!=','pending')
			->get()->first();
			 
			if($check_approval_id){
				 
				if($check_approval_id->status=='Approved'){
					DB::rollback();
					return redirect(route('credit_note_invoice_list'))->with('alertMessage','Credit Note Already Approved  By  '.$check_approval_id->first_name); 
				}
				if($check_approval_id->status=='rejected'){
					DB::rollback();
				   return redirect(route('credit_note_invoice_list'))->with('alertMessage','Credit Note Already Rejected'); 
				}
			} 


		$get_data = DB::table('route_credit_note1s')
			->leftJoin('tbl_route_invoice_header', 'route_credit_note1s.invoice_id', '=', 'tbl_route_invoice_header.id')
			->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			->select(


				'route_credit_note1s.credit_note_no',
				'route_credit_note1s.invoice_id',
				
				'route_credit_note1s.customer_id',
				'route_credit_note1s.credit_note_date',
				'route_credit_note1s.total_value',
				'route_credit_note1s.footer_amount_totali',
				'route_credit_note1s.gross_amount_totali',
				'route_credit_note1s.vat_amount_totali',
				'route_credit_note1s.discount_amount_totali',
				'route_credit_note1s.net_amount_totali',
				'route_credit_note1s.invoice_amount_totali',
				'route_credit_note1s.vat_flag_store',
				'route_credit_note1s.id as ids',
				'tbl_customer.customer_name',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_name',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_route_invoice_header.*',
			)
			->where('route_credit_note1s.id', $id)
			->first();



		$get_data_details = DB::table('route_credit_note_details')
			->leftJoin('tbl_material_master', 'route_credit_note_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'route_credit_note_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select(
				'route_credit_note_details.*',
				'tbl_material_master.material_name',
				'tbl_material_master.material_category_new_id',
				'tbl_material_master.material_category_id',
				'tbl_material_master.brand',
				'tbl_material_master.vat as material_vat',
				'tbl_unit_of_measurement.uom_name',
				'tbl_unit_of_measurement.unit_notation'
			)
			->where('route_credit_note_details.header_id', '=', $id)->get()->all();


		

		DB::beginTransaction();
		try {

            $stock_finance=$this->stock_finace_entry($id, $get_data_details, $get_data);
			$credit_finance=$this->credit_note_finace_entry($id,$get_data_details, $get_data);
			 
		 
			DB::table('route_credit_note1s')
			->where('id', $get_data->ids)
			->update([
				'status' => 'Approved',
				'approval_by' => $user_id,
				'approved_date' => $current,
			]);
 


		 if($stock_finance && $credit_finance)
		 {
			return redirect(route('credit_note_invoice_list'))->with('successMessage', 'Credit Note Approve Save Successfully');
			DB::commit();
		 }else{

			DB::rollback();   
			 
			return redirect(route('credit_note_invoice_list'))->with('alertMessage', "Something went wrong...");
		 }
				
		} catch (\Throwable $exception) {

			DB::rollback();
 
			if ($exception->getCode() == 23000) {
				return redirect(route('credit_note_invoice_list'))->with('alertMessage', "Something went wrong...");

			} else {
				return redirect(route('credit_note_invoice_list'))->with('alertMessage', "Something went wrong...");
			}
		}


	}

	//stock_finace_entry  
	private function stock_finace_entry($id, $get_data_details, $get_data)
	{
		ini_set('memory_limit','-1');
		$flag = true;
		$current = Carbon::now()->format('Y-m-d H:i:s');
		$company_details = Company_details();
		$total_value = 0;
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

		foreach ($get_data_details as $key => $details) {
			$stock = DB::table('tbl_warehouse_stock')
				->where('tbl_warehouse_stock.warehouse_id', '=', $get_data->warehouse_id)
				->where('tbl_warehouse_stock.material_id', '=', $details->material_id)
				->get()->all();

			$count = count($stock);

			if ($count > 0) {
				 
					$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id', $get_data->warehouse_id)
						->where('material_id', '=', $details->material_id);
					$query->increment('qty', $details->base_qty);

					$moving_price = DB::table('tbl_warehouse_stock')
						->where('warehouse_id', $get_data->warehouse_id)
						->where('material_id', '=', $details->material_id)->get()->first();

					$current_inventory = ($moving_price->inventory_value) + round($details->quantity * $details->unite_price, 2);
					$current_moving_price = $moving_price->moving_average_price;
					
					if ($company_details->moving_average_price == '1') {
						DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $get_data->warehouse_id)
							->where('material_id', '=', $details->material_id)
							->update(
								[
									'moving_average_price' => $moving_price->moving_average_price,
									'inventory_value' => $current_inventory,
								]
							);

						$moving_average_prices = array(
							'source' => 'RouteDelivery',
							'is_opening_stock' => '0',
							'warehouse_id' => $get_data->warehouse_id,
							'item_id' => $details->material_id,
							'unite' => $details->uom_id,
							'qty' => $details->quantity,
							'current_stock' => $moving_price->qty,
							'operation' => 'decrement',
							'header_id' => $id,
							'standard_price' => $details->unite_price,
							'last_moving_price' => $moving_price->moving_average_price,
							'current_moving_price' => $moving_price->moving_average_price,
							'last_inventory_value' => $moving_price->inventory_value,
							'current_inventory_value' => $current_inventory,
							'date' => $current,
							'created_at' => $current,
						);
						
						DB::table('tbl_moving_average_price')->insert($moving_average_prices);
					}

			 
			} else {

				DB::rollback();
				$flag = false;
				return $flag;
			}

			if ($company_details->moving_average_price == '1') {
				if ($current_moving_price) {
					$current_moving_price = $current_moving_price;
				} else {
					$current_moving_price = $details->unite_price;
				}
			} else {
				$current_moving_price = $details->unite_price;
			}

			$total_value = $total_value + ($current_moving_price * abs($details->quantity));



		}
		$current_now = Carbon::now();
		$financial_year = financial_year();

		$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

		if ($financial_dates) {
			$finace = explode(',', $login_user->menu_id);
			if (in_array("22", $finace)) {

				$total_amount = 0;
				$total_amount = ($get_data->net_total_amount) + ($get_data->total_vat);
				// dd($total_amount);  
				//gl master customer id get in data insert  

				$result = DB::table('tbl_journal_entry_header')
					->select('tbl_journal_entry_header.journal_code', 'tbl_journal_entry_header.id')->get()->sortByDesc('id')->first();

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
					'total_dr' => $total_value,
					'total_cr' => $total_value,
					'created_at' => $current,
					'entered_by' => $user_id,
					'approved_by' => $user_id,
					'approved_date' => $j_e_date,
					'status' => 'approved',
					'transaction_code' => $get_data->credit_note_no,
					'transaction_id' => $get_data->id,
					'transaction_source' => 'Credit Note Stock',
				);


				//dd($data6); 
				$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

				//updated in credit tbl 
				DB::table('route_credit_note1s')
					->where('id', $get_data->ids)
					->update([
						'stock_jv_id' => $header,
						'stock_journal_entry_code' => $last_codess,
						'stock_journal_entry_date' => $j_e_date
					]);

			 	$data7 = array(
					'header_id' => $header,
					'gl_id' => '211',
					'credit' => '0',
					'debit' => $total_value,
					'created_at' => $current,
					'cost_center_id' => null,
					'is_approve' => '1',
					'post_reference' => $get_data->credit_note_no . '/' . $get_data->invoice_number . '/' . $j_e_date . '/' . 'Credit Note ',
				);

				DB::table('tbl_journal_entry_details')->insert($data7);

				$data8 = array(
					'header_id' => $header,
					'gl_id' => '87',
					'credit' => $total_value,
					'debit' => '0',
					'created_at' => $current,
					'cost_center_id' => null,
					'is_approve' => '1',
					'post_reference' => $get_data->credit_note_no . '/' . $get_data->invoice_number . '/' . $j_e_date . '/' . 'Credit Note ',
				);

				DB::table('tbl_journal_entry_details')->insert($data8);


				if (("$total_debit") == ("$total_credit")) {

					return $flag;

				} else {
					DB::rollback();
					$flag = false;
					return $flag;

				}
				DB::commit();
				$flag = true;
				return $flag;

			} else {
				DB::commit();
				$flag = true;
				return $flag;
			}
		}




	}

	// credit_note_finace_entry
	private function credit_note_finace_entry($id,$get_data_details, $get_data)
	{
		ini_set('memory_limit','-1'); 
		$current = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');
 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();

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
					->where('tbl_gl_master.customer_gl', '=', $get_data->customer_id)
					->first();
 
				$total_amount = 0;
				$total_amount = ($get_data->net_amount_totali) + ($get_data->vat_amount_totali);

				$tbl_outstanding_details = DB::table('tbl_outstanding_details')
				->select('tbl_outstanding_details.*')
				->where('invoice_id', '=', $get_data->invoice_id)
				->first();
				

				if($tbl_outstanding_details)
				{
				  $totalbalence=$tbl_outstanding_details->amount_outsatnding;

					if($total_amount==$totalbalence)
					{
					    DB::table('tbl_outstanding_details')
						->select('tbl_outstanding_details.*')
						->where('invoice_id', '=', $get_data->invoice_id)
						->delete();

					}else if($total_amount > $totalbalence){
						$balence=$total_amount-$totalbalence;
						DB::table('tbl_outstanding_details')
							->where('invoice_id', $get_data->invoice_id)
							->update([
								'amount_outsatnding' => $balence,
							]);
					}
				}
				  
 
				// DB::rollback();
				//  dd($gl_master,$gl_master->cust_gl_id > 0 &&  $gl_master->revenu_gl > 0);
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
					if ($get_data->invoice_amount_totali > 0) {
					
 
						//finance tbl j entery insert  
						$data6 = array
						(
							'journal_code' => $last_codess,
							'journal_date' => $j_e_date,
							'remark' => $get_data->remark,
							'currency' => $login_user->currency_id,
							'company_id' => $login_user->company_id,
							'total_dr' => $get_data->invoice_amount_totali + $get_data->discount_amount_totali,
							'total_cr' => $total_amount,
							'created_at' => $current,
							'entered_by' => $user_id,
							'approved_by' => $user_id,
							'approved_date' => $j_e_date,
							'status' => 'approved',
							'transaction_code' => $get_data->credit_note_no,
							'transaction_id' => $get_data->ids,
							'transaction_source' => 'Credit Note ',
						);

             
			   
						$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

						//updated in credit tbl 
						DB::table('route_credit_note1s')
							->where('id', $get_data->ids)
							->update([
								'jv_id' => $header,
								'journal_entry_code' => $last_codess,
								'journal_entry_date' => $j_e_date
							]);
					}
					 
					if ($get_data->invoice_amount_totali > 0) {


						 
						$data7 = array
						(
							'header_id' => $header,
							'gl_id' => $gl_master->cust_gl_id,
							'credit' => $get_data->invoice_amount_totali,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							 
							'post_reference' => $get_data->credit_note_no . '/' . $get_data->invoice_number . '/' . $j_e_date . '/' . 'Credit Note ',
						);
 
						DB::table('tbl_journal_entry_details')->insert($data7);

					}

					$total_debit += $get_data->invoice_amount_totali;

					if ($get_data->vat_amount_totali > 0) {
						$data8 = array
						(
							'header_id' => $header,
							'gl_id' => '99',
							'debit' => $get_data->vat_amount_totali,
							'credit' => null,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $get_data->credit_note_no . '/' . $get_data->invoice_number . '/' . $j_e_date . '/' . 'Credit Note ',
						);

						DB::table('tbl_journal_entry_details')->insert($data8);
						$total_credit += $get_data->vat_amount_totali;

					}

					if ($get_data->discount_amount_totali > 0) {
						$data8 = array
						(
							'header_id' => $header,
							'gl_id' => '205',
							'credit' => $get_data->discount_amount_totali,
							 'debit' 		 	=>  null,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $get_data->credit_note_no . '/' . $get_data->invoice_number . '/' . $j_e_date . '/' . 'Credit Note ',
						);

						DB::table('tbl_journal_entry_details')->insert($data8);
						$total_debit += $get_data->discount_amount_totali;

					}

					if ($get_data->net_amount_totali > 0) {
						$totol_revenue = $get_data->net_amount_totali;
						$data8 = array
						(
							'header_id' => $header,
							'gl_id' => $gl_master->revenu_gl,
							'debit' => $totol_revenue,
							'credit' => null,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $get_data->credit_note_no . '/' . $get_data->invoice_number . '/' . $j_e_date . '/' . 'Credit Note ',
						);

						DB::table('tbl_journal_entry_details')->insert($data8);
						$total_credit += $totol_revenue;
					}

					if (("$total_debit") == ("$total_credit")) {


						DB::commit();
						$flag = true;
						return $flag;

					} else {
						DB::rollback();
						$flag = false;
						return $flag;

					}

				} else {
					DB::rollback();
					$flag = false;
					return $flag;

				}

			} else {
				DB::rollback();
				  $flag = false;
					return $flag;

			}
		}

	}


	public function rejection_credit_note(Request $request)
{
    $request->validate([
        'id' => 'required|integer|exists:route_credit_note1s,id',
        'reason_name' => 'required|string|max:255',
    ]);

    $current = Carbon::now()->format('Y-m-d H:i:s');
    $user_id = Session::get('user_id');
    $login_user = DB::table('tbl_user')
        ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
        ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
        ->select('tbl_user.id', 'tbl_company.currency_id', 'tbl_currency_type.currency_notation', 'tbl_currency_type.id as currency_id')
        ->where('tbl_user.id', '=', $user_id)
        ->first();

    DB::beginTransaction();
    try {
        DB::table('route_credit_note1s')
            ->where('id', $request->id)
            ->update([
                'status' => 'Rejected',
                'rejected_by' => $user_id,
                'rejected_reason' => $request->reason_name, 
                'rejected_date' => $current,
            ]);

        DB::commit();

        return redirect(route('credit_note_invoice_list'))->with('successMessage', 'Credit Note Rejected Successfully');
    } catch (\Throwable $exception) {
        DB::rollBack();
        if ($exception->getCode() == 23000) {
            $errorMessage = "Database constraint violation: Something went wrong...";
        } else {
            $errorMessage = "An unexpected error occurred: {$exception->getMessage()}";
        }

        return redirect(route('credit_note_invoice_list'))->with('alertMessage', $errorMessage);
    }
}

}
