<?php

namespace App\Http\Controllers;
use App\Models\RouteModel;
use App\Models\SalesAreaModel;
use App\Models\CustomerModel;
use App\Models\CustomerVisitPlanModel;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;

use Session;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class CustomerVisitPlanController extends Controller
{
	public function add(Request $request)
	{


		$where = "";

		if ($request->route != '') {
			$route = RouteModel::where('status', '=', 'active')->where('id', $request->route)->first();
			if ($route->route_type == 2) {

				$bb_route = RouteModel::where('status', '=', 'active')->where('route_type', $route->route_type)->pluck('id')->toArray();

				/* 	dd(implode(",",$bb_route)); */
				$where .= "AND riheader.route_id  in('" . implode(",", $bb_route) . "')";

			} else {

				$where .= "AND riheader.route_id = '" . $request->route . "'";
			}

		}

		$role = login_role_info();

		if ($role->is_route_access == 1) {
			$where .= "AND riheader.route_id IN (" . $role->route_id . ") ";
		}

		$get_data = DB::select("SELECT riheader.id,riheader.customer_code,riheader.customer_name,riheader.contact_no,trad.trading_center_code,trad.trading_name,trad.id as trad_id
		
	  		  FROM  tbl_customer as riheader
 
			LEFT JOIN tbl_trading_center as trad on riheader.trading_center_id=trad.id
			WHERE riheader.status='active' " . $where . "  ");


		if ($role->is_route_access == 1) {

			$salesarea = SalesAreaModel::where('status', '=', 'active')->WhereIn('warehouse_id', explode(",", $role->warehouse_id))->get()->sortByDesc('id');
		} else {

			$salesarea = SalesAreaModel::where('status', '=', 'active')->get()->sortByDesc('id');

		}
		$count1 = DB::table('tbl_customer')
			->leftJoin('tbl_route_visit_plan_details', 'tbl_customer.id', '=', 'tbl_route_visit_plan_details.customer_id')
			->select('tbl_route_visit_plan_details.customer_id')
			->where('tbl_customer.route_id', $request->route)
			->where('tbl_customer.status', '=', 'active')
			->count();
		// dd($count1);
		return view('Route_Configuration.customer_visit_plan', compact('salesarea', 'get_data', 'count1'));
	}

	public function addfilter(Request $request)
	{


		$where = "";

		if ($request->route != '') {
			$where .= "AND riheader.route_id = '" . $request->route . "'";
		}

		$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$salesarea = SalesAreaModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$get_data = DB::select("SELECT riheader.id,riheader.customer_code,riheader.customer_name,riheader.contact_no,trad.trading_center_code,trad.trading_name,trad.id as trad_id
		
			FROM  tbl_customer as riheader
		 
			LEFT JOIN tbl_trading_center as trad on riheader.trading_center_id=trad.id
			WHERE riheader.status='active' " . $where . "  ");
		//dd($get_data);
		return view('Route_Configuration.customer_visit_plan', compact('route', 'salesarea', 'get_data'));
	}

	public function edit($header_id)
	{
		//   dd($header_id);
		$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$salesarea = SalesAreaModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$get_data_header = DB::table('tbl_route_visit_plan_header')
			->select('tbl_route_visit_plan_header.*')
			->where('tbl_route_visit_plan_header.id', '=', $header_id)->get()->first();
		$route_data = RouteModel::where('status', '=', 'active')->where('id', $get_data_header->route_id)->first();
		$query_data = DB::table('tbl_customer')
			->select('tbl_route_visit_plan_details.*', 'tbl_customer.customer_code', 'tbl_customer.customer_name', 'tbl_customer.contact_no', 'trad.trading_center_code', 'trad.trading_name', 'tbl_customer.id')
			->leftJoin('tbl_trading_center as trad', 'tbl_customer.trading_center_id', '=', 'trad.id')

			->leftJoin('tbl_route_visit_plan_details', function ($join) use ($header_id) {

				$join->on('tbl_route_visit_plan_details.customer_id', '=', 'tbl_customer.id');
				$join->where('tbl_route_visit_plan_details.header_id', $header_id);

			});


		if ($route_data->route_type == 2) {

			$bb_route = RouteModel::where('status', '=', 'active')->where('route_type', $route_data->route_type)->pluck('id')->toArray();

			$query_data->whereIn('tbl_customer.route_id', $bb_route);


		} else {
			$query_data->where('tbl_customer.route_id', $get_data_header->route_id);

		}

		$get_data = $query_data->where('tbl_customer.status', '=', 'active')->get();

		$query_count = DB::table('tbl_customer')

			->select('tbl_route_visit_plan_details.customer_id')
			->leftJoin('tbl_route_visit_plan_details', function ($join) use ($header_id) {

				$join->on('tbl_route_visit_plan_details.customer_id', '=', 'tbl_customer.id');
				$join->where('tbl_route_visit_plan_details.header_id', $header_id);

			});
		if ($route_data->route_type == 2) {

			$bb_route = RouteModel::where('status', '=', 'active')->where('route_type', $route_data->route_type)->pluck('id')->toArray();

			$query_count->whereIn('tbl_customer.route_id', $bb_route);


		} else {
			$query_count->where('tbl_customer.route_id', $get_data_header->route_id);

		}
		$count1 = $query_count->where('tbl_customer.status', '=', 'active')->count();
		//   dd($get_data);


		if ($get_data == null) {
			return redirect(route('customer_visit_plan_list'))->with('successMessage', "No Record Found");
		}

		return view('Route_Configuration.customer_visit_plan_edit', compact('route', 'salesarea', 'get_data', 'get_data_header', 'count1'));

	}

	public function view($header_id)
	{

		$route = RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$salesarea = SalesAreaModel::all()->sortByDesc('id')->where('status', '=', 'active');

		$get_data_header = DB::table('tbl_route_visit_plan_header')
			->select('tbl_route_visit_plan_header.*', 'tbl_user.first_name')
			->leftJoin('tbl_user', 'tbl_route_visit_plan_header.updated_user', '=', 'tbl_user.id')
			->where('tbl_route_visit_plan_header.id', '=', $header_id)->get()->first();

		$get_data = DB::table('tbl_route_visit_plan_details')
			->leftJoin('tbl_customer', 'tbl_route_visit_plan_details.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_trading_center as trad', 'tbl_customer.trading_center_id', '=', 'trad.id')
			->select('tbl_route_visit_plan_details.*', 'tbl_customer.customer_code', 'tbl_customer.customer_name', 'tbl_customer.contact_no', 'trad.trading_center_code', 'trad.trading_name')->where('tbl_route_visit_plan_details.header_id', '=', $header_id)
			->where('tbl_customer.status', '=', 'active')
			->get()->all();

		$count1 = DB::table('tbl_customer')
			->leftJoin('tbl_route_visit_plan_details', 'tbl_customer.id', '=', 'tbl_route_visit_plan_details.customer_id')
			->select('tbl_route_visit_plan_details.customer_id')
			->where('tbl_customer.route_id', $get_data_header->route_id)
			->where('tbl_customer.status', '=', 'active')
			->count();

		if ($get_data == null) {
			return redirect(route('customer_visit_plan_list'))->with('successMessage', "No Record Found");
		}

		return view('Route_Configuration.customer_visit_plan_view', compact('route', 'salesarea', 'get_data', 'get_data_header', 'count1'));

	}



	public function get_route($id1)
	{

		$get_data = RouteModel::all()->sortByDesc('id')->where('sales_area_id', '=', $id1)->where('status', '=', 'active');
		?>
		<option value=""> </option>
		<?php
		foreach ($get_data as $routename) {
			?>
			<option value="<?php echo $routename->id ?>"><?php echo $routename->route_code . " - " . $routename->route_name ?></option>
		<?php
		}
	}

	public function get_route_selected($id1, $route)
	{

		$get_data = RouteModel::all()->sortByDesc('id')->where('sales_area_id', '=', $id1)->where('status', '=', 'active');
		?>

		<?php
		foreach ($get_data as $routename) {
			?>
			<option <?php if ($routename->id == $route) {
				echo "selected";
			} ?> value="<?php echo $routename->id ?>">
				<?php echo $routename->route_code . " - " . $routename->route_name ?></option>
		<?php
		}
	}

	public function list()
	{
		return view('Route_Configuration.route_visite_plan_list');
	}

	public function route_visit_plan_list_ajax(Request $request)
      {
		      ini_set('memory_limit','-1');
		      $role=login_role_info();
			  $query = DB::table('tbl_route_visit_plan_header as riheader')
			  ->leftJoin('tbl_route', 'riheader.route_id', '=', 'tbl_route.id')
			  ->leftJoin('tbl_sales_area', 'riheader.sales_area_id', '=', 'tbl_sales_area.id')
			  ->select('riheader.*', 'tbl_sales_area.sales_area_name', 'tbl_sales_area.sales_area_code', 'tbl_route.route_code', 'tbl_route.route_name')
			  ->whereNotNull('riheader.id')
			;
		  
		  if ($role->is_route_access == 1) {
			$routeIds = explode(',', $role->route_id); // if route_id is a comma-separated string
			$query->whereIn('riheader.route_id', $routeIds); 
		  }
		  
		 $get_filtered_datas = $query->orderBy('riheader.id', 'DESC')->get();
		 $stock_requests = [];
		 foreach ($get_filtered_datas as $key => $get_filters) {
			 $stock_requests[$key]['valid_from'] =date("d M Y",strtotime($get_filters->valid_from));
			 $stock_requests[$key]['valid_to'] = date("d M Y",strtotime($get_filters->valid_to));
			 $stock_requests[$key]['for_visit_plan'] = ucfirst($get_filters->for_visit_plan=='1'? 'Salesman':'Merchandiser');
			 $stock_requests[$key]['sales_area_code'] = $get_filters->sales_area_code.' - '.$get_filters->sales_area_name ;
			 $stock_requests[$key]['route_name'] = $get_filters->route_name;
			 $stock_requests[$key]['id'] = $get_filters->id;
		 }
		 return Datatables::of($stock_requests)
			 ->addColumn('action', function ($stock_requests) {
				 $edit_button = '<div class="dropdown">
					 <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
						 <i class="fas fa-ellipsis-v"></i>
					 </button>
					 <ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
						 <a class="dropdown-item" href="edit_route_visit_plan/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
                        <a class="dropdown-item" href="customer_visit_plan_view/' . $stock_requests['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i></a>
  
					 </ul>
				 </div>';
 
				 return $edit_button;
			 })
			 ->rawColumns(['action'])
			 ->make(true);
		 
    }
	
	public function save(Request $request)
	{
		ini_set('memory_limit', '-1');
		$mon = explode(",", $request->mon);
		$tue = explode(",", $request->tue);
		$wed = explode(",", $request->wed);
		$thu = explode(",", $request->thu);
		$fri = explode(",", $request->fri);
		$sat = explode(",", $request->sat);
		$sun = explode(",", $request->sun);
		$cust_id = explode(",", $request->cust_id);


		if ($request->updated_id != '') {

			$user_id = Session::get('user_id');
			$current = Carbon::now();
			DB::beginTransaction();
			try {


				DB::table('tbl_route_visit_plan_details')
					->where('tbl_route_visit_plan_details.header_id', '=', $request->updated_id)
					->delete();

				$data3 = array
				(
					'route_id' => $request->route_id,
					'sales_area_id' => $request->salesarea,
					'valid_from' => $request->valid_from,
					'valid_to' => $request->valid_to,
					'updated_user' => $user_id,
					'updated_at' => $current,
					'for_visit_plan' => $request->for_visit_plan,
				);

				DB::table('tbl_route_visit_plan_header')->where('id', $request->updated_id)->update($data3);

				foreach ($cust_id as $key => $n) {

					$insert_data = array();
					$insert_data['customer_id'] = $n;
					$insert_data['header_id'] = $request->updated_id;
					$insert_data['mon'] = $mon[$key];
					$insert_data['tue'] = $tue[$key];
					$insert_data['wed'] = $wed[$key];
					$insert_data['thu'] = $thu[$key];
					$insert_data['fri'] = $fri[$key];
					$insert_data['sat'] = $sat[$key];
					$insert_data['sun'] = $sun[$key];

					DB::table('tbl_route_visit_plan_details')->insert($insert_data);

				}

				DB::commit();
				return ajax_response(true, [], '', "Route Visit Plan Updated Successfully", $this->success);
			} catch (\Exception $exception) {
				DB::rollback();
				//dd($exception);
				return ajax_response(true, [], '', "Oops!!!, something went wrong, please try again" . $exception, $exception);


			} catch (\Throwable $exception) {
				DB::rollback();
				return ajax_response(true, [], '', "Oops!!!, something went wrong, please try again" . $exception, $exception);

			}

		} else {

			DB::beginTransaction();
			try {
				$check_plan = DB::table('tbl_route_visit_plan_header')
					->select('tbl_route_visit_plan_header.route_id', 'tbl_route_visit_plan_header.valid_from', 'tbl_route_visit_plan_header.valid_to', 'tbl_route_visit_plan_header.for_visit_plan')
					->where('tbl_route_visit_plan_header.route_id', '=', $request->route_id)
					->where('tbl_route_visit_plan_header.for_visit_plan', '=', $request->for_visit_plan)
					->where('tbl_route_visit_plan_header.valid_to', '>=', $request->valid_from)
					->get();

				if ($request->valid_from >= $request->valid_to) {
					return ajax_response(false, [], '', "From Date Should be Smaller Than To Date", $this->success);

				} else if (count($check_plan) > 0) {
					return ajax_response(false, [], '', "Route Visit Plan Has Already Assigned From This Date Range", $this->success);

				} else {
					$data3 = array
					(
						'route_id' => $request->route_id,
						'sales_area_id' => $request->salesarea,
						'valid_from' => $request->valid_from,
						'valid_to' => $request->valid_to,
						'for_visit_plan' => $request->for_visit_plan,
					);

					$header_id = DB::table('tbl_route_visit_plan_header')->insertGetId($data3);

					foreach ($cust_id as $key => $n) {

						$insert_data = array();
						$insert_data['customer_id'] = $n;
						$insert_data['header_id'] = $header_id;
						$insert_data['mon'] = $mon[$key];
						$insert_data['tue'] = $tue[$key];
						$insert_data['wed'] = $wed[$key];
						$insert_data['thu'] = $thu[$key];
						$insert_data['fri'] = $fri[$key];
						$insert_data['sat'] = $sat[$key];
						$insert_data['sun'] = $sun[$key];

						DB::table('tbl_route_visit_plan_details')->insert($insert_data);

					}

				}

				DB::commit();
				return ajax_response(true, [], '', "Route Visit Plan Added Successfully", $this->success);

			} catch (\Exception $exception) {
				DB::rollback();
				//dd($exception);
				return ajax_response(true, [], '', "Oops!!!, something went wrong, please try again" . $exception, $exception);


			} catch (\Throwable $exception) {
				DB::rollback();
				return ajax_response(true, [], '', "Oops!!!, something went wrong, please try again", $exception);

			}

		}


	}


}