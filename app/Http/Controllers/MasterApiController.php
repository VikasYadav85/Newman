<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\SalesmanTypeModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\OutstandingDetailsModels;
use App\Models\ReasonTypeModel;
use App\Models\RouteModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanUnloadModel;
use App\Models\ManageCodeModel;
use App\Models\TripCodeModel;
use App\Models\UserModel;
use App\Models\DailyRoutePlan;
use App\Models\ComplaintManagement;
use App\Models\CheckinCheckoutModel;
use Session;
use Illuminate\Support\Facades\DB;
use App\Models\ShelfDisplayModel;
use App\Models\AssignMaterialModel;
use App\Models\ShelfExpiryDetails;
use App\Models\AssignTasklistModel;
use App\Models\ShelfDamagedDetails;
use App\Models\DailyItemVisit;
use App\Models\StockInStore;
use App\Models\Assign_task_complete;
use App\Models\asign_task_list_details;
use App\Models\Complete_task;
class MasterApiController extends Controller
{

	public function salesman_login($request, $password, $current_app_verion)
	{
		$no_data = (object) [];
		$get_data1 = array();
		$get_data = DB::table('tbl_salesman')
			->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_salesman_type', 'tbl_salesman.salesman_type_id', '=', 'tbl_salesman_type.id')
			->leftJoin('tbl_customer', 'tbl_route.distibutor_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_vehicle', 'tbl_route.vehicle_id', '=', 'tbl_vehicle.id')
			->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->select(
				'tbl_salesman.salesman_type_id',
				'tbl_salesman_type.salesman_type_name',
				'tbl_salesman_type.salesman_type_code',
				'tbl_currency_type.id as currency_id',
				'tbl_currency_type.currency_notation',
				'tbl_company.vat',
				'tbl_salesman.salesman_name',
				'tbl_salesman.status',
				'tbl_salesman.salesman_code',
				'tbl_salesman.id as salesman_id',
				'tbl_salesman.delivery_route as delivery_route',
				'tbl_route.route_code',
				'tbl_route.id as route_id',
				'tbl_route.region_id as regid',
				'tbl_route.sub_region_id as subregid',
				'tbl_route.route_name',
				'tbl_route.route_description',
				'tbl_route.vehicle_id',
				'tbl_vehicle.vehicle_number',
				'tbl_warehouse.warehouse_name',
				'tbl_warehouse.id as warehouse_id',
				'tbl_warehouse.warehouse_code',
				'tbl_warehouse.region as region_id',
				'tbl_warehouse.sub_region as sub_region_id',
				'tbl_route.distibutor_id',
				'tbl_customer.customer_code as distibutor_code',
				'tbl_customer.customer_name as distibutor_name',
				'tbl_salesman.salesman_picture',
				'tbl_salesman.customer_from',
				'tbl_salesman.security_code',
				'tbl_salesman.invoice_from',
				'tbl_salesman.order_from',
				'tbl_salesman.delivery_from',
				'tbl_salesman.collection_from',
				'tbl_salesman.return_order_from',
				'tbl_salesman.exchange_from',
				'tbl_salesman.load_from',
				'tbl_salesman.expense_from',
				'tbl_salesman.complaint_from',
				'tbl_salesman.unload_from',
				'tbl_country.id as country_id',
				'tbl_country.country_name as country_name',
				'tbl_country.country_code as country_code',
				'tbl_city.id as city_id',
				'tbl_city.city_code as city_code',
				'tbl_city.city_name as city_name',
				'tbl_company.company_name as company_name',
				'tbl_company.email_id as company_email',
				'tbl_company.address as address',
				'tbl_company.company_tin_no as company_tin_no',
				'tbl_company.current_app_version'
			)

			->where('tbl_salesman.salesman_password', $password)
			->where('tbl_salesman.salesman_code', $request)
			->first();

			if (!is_object($get_data)) {

				return $this->user_login($request, $password);
	
			}
			
		if (!is_object($get_data)) {
			return array('Result' => $no_data, 'API_Status' => 0, 'Message' => "Username or Password wrong");
		}

		if ($get_data->status == 'inactive') {
			return array('Result' => $no_data, 'API_Status' => 0, 'Message' => "Your Account is Inactive Contact To System Admin");
		}
		if ($get_data->current_app_version != $current_app_verion) {
			return array('Result' => $no_data, 'API_Status' => 0, 'Message' => "You Are Using Old Version Of Application");

		}
		/*  $journy_plan = $this->salesman_journy_plan ('1',$get_data->salesman_id);

				 if(count($journy_plan) < 1){
					 return array('Result'=>$no_data, 'API_Status' => 0, 'Message' => "Salesman Dose Not Have Any Journy Plan For Today");
				 } */



		$open_trip = DB::table('tbl_trip_code')->where('salesman_id', $get_data->salesman_id)->where('end_time', '=', null)->first();
		if ($open_trip) {
			return array('Result' => $no_data, 'API_Status' => 0, 'Message' => "Salesman is already logged in ");
		}

		$customer_action = array();
		$mobile_menu_data = array();
		$cust_menu_perm = DB::table('tbl_customer_action_permission')
			->select(
				'tbl_mobile_customer_action_menu.menu_name',
				'tbl_mobile_customer_action_menu.menu_icon',
				'tbl_mobile_customer_action_menu.status',
				'tbl_mobile_customer_action_menu.id',
			)
			->leftJoin('tbl_mobile_customer_action_menu', 'tbl_customer_action_permission.customer_action_id', '=', 'tbl_mobile_customer_action_menu.id')
			->where('salesman_type', $get_data->salesman_type_id)
			->get();

		$mobile_menu = DB::table('tbl_mobile_menu_permission')

			->select(
				'tbl_mobile_menu.menu_name',
				'tbl_mobile_menu.menu_icon',
				'tbl_mobile_menu.status',
				'tbl_mobile_menu.id',
				'tbl_mobile_menu.order_menu',
			)
			->leftJoin('tbl_mobile_menu', 'tbl_mobile_menu_permission.mobile_menu_id', '=', 'tbl_mobile_menu.id')
			->where('salesman_type', $get_data->salesman_type_id)
			->orderBy('order_menu', 'asc')
			->get();

		foreach ($cust_menu_perm as $key => $menu) {
			$customer_action[$key] =
				array(
					'menu_name' => $menu->menu_name,
					'menu_icon' => $menu->menu_icon,
					'id' => $menu->id,
				);

		}

		foreach ($mobile_menu as $key => $menu) {
			$mobile_menu_data[$key] =
				array(
					'menu_name' => $menu->menu_name,
					'menu_icon' => $menu->menu_icon,
					'id' => $menu->id,
					//'order_number'    =>$menu->order_menu,
				);

		}

		if ($get_data != '') {
			/* CHECKING ROUTE INVOICE CODE */
			$result = DB::table('tbl_pending_customer')
				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_pending_customer.*')->get()->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->customer_code;
				$get_data->customer_from = $getcode;
			}

			/* CHECKING ROUTE INVOICE CODE */
			$result = DB::table('tbl_route_invoice_header')
				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_route_invoice_header.*')->get()->where('created_by_salesman', '=', '1')->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->invoice_number;
				$get_data->invoice_from = $getcode;
			}

			/* CHECKING SALESMAN LOAD CODE */
			$result = DB::table('tbl_route_salesmanload_header')
				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_route_salesmanload_header.*')->get()->where('created_by_salesman', '=', '1')->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->load_number;
				$get_data->load_from = $getcode;
			}

			/* CHECKING ROUTE COLLECTION CODE */
			$result = DB::table('tbl_route_collection_header')
				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_route_collection_header.*')->get()->where('created_by_salesman', '=', '1')->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->collection_number;
				$get_data->collection_from = $getcode;
			}

			/* CHECKING ROUTE RETURN CODE */
			$result = DB::table('tbl_return_sales_header')

				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_return_sales_header.*')
				->get()->where('created_by_salesman', '=', '1')->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->return_number;
				$get_data->return_order_from = $getcode;
			}


			/* CHECKING ROUTE order CODE */
			$result = DB::table('tbl_route_order_header')
				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_route_order_header.*')->get()->where('created_by_salesman', '=', '1')->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->order_number;
				$get_data->order_from = $getcode;
			}

			/* CHECKING ROUTE order CODE */
			$result = DB::table('tbl_route_unload_header')
				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_route_unload_header.*')->get()->where('created_by_salesman', '=', '1')->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->unload_code;
				$get_data->unload_from = $getcode;
			}

			$result = DB::table('tbl_route_expenses')
				->where('salesman_name', '=', $get_data->salesman_id)
				->select('tbl_route_expenses.*')->get()->where('created_by_salesman', '=', '1')->sortByDesc('id')->first();
			if ($result != '') {
				$getcode = $result->expense_no;
				$get_data->expense_from = $getcode;
			}

			$result = DB::table('tbl_complaint_management_api')
				->where('salesman_id', '=', $get_data->salesman_id)
				->select('tbl_complaint_management_api.*')->get()->sortByDesc('id')->first();

			if ($result != '') {
				$getcode = $result->complaint_no;
				$get_data->complaint_from = $getcode;
			}
			/* CHECKING TRIP CODE */
			/*  $result = DB::table('tbl_trip_code')
							 ->select('tbl_trip_code.*')
							 ->get()->sortByDesc('id')->first();
				  if($result=='')
						{
						  $getcode = ManageCodeModel::where('id', 1)->first();
						  $last_code = $getcode->trip_code;
						}
					  else
						{
						  $getcode = $result->trip_code; 
						  $last_code = ++$getcode;
						} */
			$dateANDtime = date("Y-m-d h:i:s");


			/*  $data3=array( 
								 'trip_code'       =>  $last_code,
								 'salesman_id'     =>  $get_data->salesman_id,
								 'distributor_id'  =>  $get_data->distibutor_id,
								 'region_id'       =>  $get_data->region_id,
								 'subregion_id'    =>  $get_data->sub_region_id,
								 'route_id'        =>  $get_data->route_id,
								 'start_time'      =>  $dateANDtime,
								 'end_time'        =>  " ",
							   );
					   
				   $header_id =DB::table('tbl_trip_code')->insertGetId($data3);
				   
				   $trip_details =DB::table('tbl_trip_code')->select('id as trip_id','trip_code')->where('id','=',$header_id)->get(); */

			//INSERT SALESMAN CHECKIN DETAILS
			$data3 = array(
				'salesman_id' => $get_data->salesman_id,
				'distribution' => $get_data->distibutor_id,
				'region_id' => $get_data->region_id,
				'subregion_id' => $get_data->sub_region_id,
				'route_id' => $get_data->route_id,
				'checkin' => $dateANDtime,
				'checkout' => null,
			);

			DB::table('tbl_salesman_checkin_checkout')->insertGetId($data3);

			$salesman_random_pass = DB::table('tbl_client')->select('random_password')->where('status', 'active')->first();


			$final_data = array();




			$final_data['salesman_type_id'] = $get_data->salesman_type_id;
			$final_data['salesman_type_name'] = $get_data->salesman_type_name;
			$final_data['salesman_type_code'] = $get_data->salesman_type_code;
			$final_data['currency_id'] = $get_data->currency_id;
			$final_data['currency_notation'] = $get_data->currency_notation;
			$final_data['vat'] = $get_data->vat;
			$final_data['salesman_name'] = $get_data->salesman_name;
			$final_data['salesman_code'] = $get_data->salesman_code;
			$final_data['salesman_id'] = $get_data->salesman_id;
			$final_data['route_code'] = $get_data->route_code;
			$final_data['route_id'] = $get_data->route_id;
			$del_route = null;


			//

			if ($get_data->salesman_type_id == 26) {

				$tbl_user = DB::table('tbl_user')
					->select('tbl_user.user_code', 'tbl_user.user_name', 'tbl_user.first_name', 'tbl_user.company_id', 'tbl_user.contact_no', 'tbl_user_role.role_name', 'tbl_user_role.role_code')
					->leftJoin('tbl_user_role', 'tbl_user.user_role', '=', 'tbl_user_role.id')
					->where('salesman_id', $get_data->salesman_id)->first();

				$final_data['user_code'] = $tbl_user->user_code;
				$final_data['user_name'] = $tbl_user->user_name;
				$final_data['user_first_name'] = $tbl_user->first_name;
				$final_data['company_id'] = $tbl_user->company_id;
				$final_data['user_contact_no'] = $tbl_user->contact_no;
				$final_data['position_code'] = $tbl_user->role_code;
				$final_data['position_name'] = $tbl_user->role_name;

			} else {

				$final_data['user_code'] = null;
				$final_data['user_name'] = null;
				$final_data['user_first_name'] = null;
				$final_data['company_id'] = null;
				$final_data['user_contact_no'] = null;
				$final_data['position_code'] = null;
				$final_data['position_name'] = null;

			}

			$sales_exicutive = array();
			$return_data1 = array();
			$fields = array();
			//
			if ($get_data->salesman_type_id == 25 || $get_data->salesman_type_id == 2) {
				$get_data->delivery_route;
				$droute = RouteModel::select('route_code', 'route_name', 'id')->WhereIn('id', explode(",", $get_data->delivery_route))->get();

				foreach ($droute as $key => $route) {
					if ($del_route == '') {
						$del_route = $route->route_name;
					} else {

						$del_route = $del_route . ' , ' . $route->route_name;
					}
					$fields = array(
						'id' => $route->id,
						'route_code' => $route->route_code,
						'route_name' => $route->route_name,
					);

					$return_data1[] = $fields;
					$fields = array();

				}

				$final_data['route_name'] = $del_route;
				$final_data['route_details'] = $return_data1;
			} else {
				$final_data['route_name'] = $get_data->route_name;
			}


			$final_data['login_type'] = 'salesman_login';
			$final_data['route_description'] = $get_data->route_description;
			$final_data['vehicle_id'] = $get_data->vehicle_id;
			$final_data['vehicle_number'] = $get_data->vehicle_number;
			$final_data['warehouse_name'] = $get_data->warehouse_name;
			$final_data['warehouse_id'] = $get_data->warehouse_id;
			$final_data['warehouse_code'] = $get_data->warehouse_code;
			$final_data['region_id'] = $get_data->regid;
			$final_data['sub_region_id'] = $get_data->subregid;
			$final_data['distibutor_id'] = $get_data->distibutor_id;
			$final_data['distibutor_code'] = $get_data->distibutor_code;
			$final_data['distibutor_name'] = $get_data->distibutor_name;
			$final_data['salesman_picture'] = $get_data->salesman_picture;
			$final_data['customer_from'] = $get_data->customer_from;
			$final_data['invoice_from'] = $get_data->invoice_from;
			$final_data['order_from'] = $get_data->order_from;
			$final_data['delivery_from'] = $get_data->delivery_from;
			$final_data['collection_from'] = $get_data->collection_from;
			$final_data['return_order_from'] = $get_data->return_order_from;
			$final_data['exchange_from'] = $get_data->exchange_from;
			$final_data['load_from'] = $get_data->load_from;
			$final_data['country_id'] = '1';
			$final_data['country_name'] = 'Uganda';
			$final_data['country_code'] = $get_data->country_code;
			$final_data['city_id'] = $get_data->city_id;
			$final_data['city_code'] = $get_data->city_code;
			$final_data['city_name'] = $get_data->city_name;
			$final_data['unload_from'] = $get_data->unload_from;
			$final_data['security_code'] = $get_data->security_code;
			$final_data['expense_from'] = $get_data->expense_from;
			$final_data['complaint_from'] = $get_data->complaint_from;
			$final_data['salesman_route_pass'] = $salesman_random_pass->random_password;
			if ($get_data->salesman_type_id == 3) {
				$final_data['customer_type'] = 45;
			} else {
				$final_data['customer_type'] = 1;
			}
			$final_data['company_name'] = $get_data->company_name;
			$final_data['company_email'] = $get_data->company_email;
			$final_data['address'] = $get_data->address;
			$final_data['company_tin_no'] = $get_data->company_tin_no;
			$final_data['current_app_version'] = $get_data->current_app_version;
			$final_data['menu_permission'] = $mobile_menu_data;
			$final_data['customer_action'] = $customer_action;


			/* $final_data['trip_id']=$trip_details[0]->trip_id;
			$final_data['trip_code']=$trip_details[0]->trip_code; */


			return array('Result' => $final_data, 'API_Status' => 1, 'Message' => "Salesman Login  Details");
		} else {
			return array('Result' => $no_data, 'API_Status' => 0, 'Message' => "Username or Password is wrong");
		}
	}


	private function user_login($request, $password)
	{
 
		$no_data = (object) [];
		$data = [
			'email' => $request,
			'password' => $password,
		];
		$user = UserModel::first()->where('user_name', '=', $request)->where('user_password', '=', md5($password))->first();



		if (!is_object($user)) {
			return array('Result' => $no_data, 'API_Status' => 0, 'Message' => "Username or Password wrong");
		}

		/* 	  if (Auth::attempt($data)) {
								   
							   /*    $user = Auth::guard('user_api')->getProvider()->retrieveByCredentials($data);  
								  Auth::guard('user_api')->setUser($user); */

		$get_data = DB::table('tbl_user')
			->leftJoin('tbl_user_role', 'tbl_user.user_role', '=', 'tbl_user_role.id')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')

			->select(
				'tbl_user.id',
				'tbl_user.first_name',
				'tbl_user.last_name',
				'tbl_user.user_code',
				'tbl_user.user_name',
				'tbl_user.email_id',
				'tbl_user.user_profile_pic',
				'tbl_user.status',
				'tbl_user.city',
				'tbl_user.address',

				'tbl_company.company_id',
				'tbl_company.vat',
				'tbl_company.discount_applied_on',
				'tbl_company.company_name',
				'tbl_company.company_logo',
				'tbl_company.address as company_address',
				'tbl_company.company_tin_no',
				'tbl_company.email_id as company_email',
				'tbl_company.status as company_status',

				'tbl_country.id as country_id',
				'tbl_country.country_name as country_name',
				'tbl_country.country_code as country_code',

				'tbl_currency_type.id as currency_id',
				'tbl_currency_type.currency_notation'

			)->where('tbl_user.id', $user->id)->get()->first();


		/*  $guard = Auth::guard('user_api'); */


		if ($get_data->status == 'inactive') {
			return array('Result' => $no_data, 'API_Status' => 0, 'Message' => "Your Account is Inactive Contact To System Admin");
		}

		/* 	$details = new LoginDetailsModels;
									   $login_role_details=$details->mobile_login_role_details(Auth::id()); 
									  
									   $permission=$this->user_permission($get_data->id); */

		$final_data['login_type'] = 'user_login';
		$final_data['user_id'] = $user->id;
		$final_data['first_name'] = $get_data->first_name;
		$final_data['last_name'] = $get_data->last_name;
		$final_data['user_code'] = $get_data->user_code;
		$final_data['user_name'] = $get_data->user_name;
		$final_data['email_id'] = $get_data->email_id;
		$final_data['status'] = $get_data->status;
		$final_data['city'] = $get_data->city;
		$final_data['address'] = $get_data->address;
		$final_data['company_name'] = $get_data->company_name;
		$final_data['company_logo'] = $get_data->company_logo;
		$final_data['company_address'] = $get_data->company_address;
		$final_data['company_tin_no'] = $get_data->company_tin_no;
		$final_data['company_email'] = $get_data->company_email;
		$final_data['country_id'] = $get_data->country_id;
		$final_data['country_name'] = $get_data->country_name;
		$final_data['country_name'] = $get_data->country_name;
		$final_data['country_code'] = $get_data->country_code;
		$final_data['country_name'] = $get_data->country_name;
		$final_data['currency_id'] = $get_data->currency_id;
		$final_data['currency_notation'] = $get_data->currency_notation;
		$final_data['permission'] = [];

		$user = auth()->user();

		return array('accessToken' => 'fsfsdffafa', 'Result' => $final_data, 'API_Status' => 1, 'Message' => "User Login  Details");


		/* }else{
							   return array('Result'=>$no_data,'API_Status' => 0, 'Message' => "User Login  Failed");
						   
							   
							 } */


	}

	private function salesman_journy_plan($customer_type, $salesman_id)
	{

		$route_id = explode(",", $salesman_id);
		$get_data = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();
		/* 		dd($get_data); */
		if ($get_data->salesman_type_id == 25) {
			$route_id = explode(",", $get_data->delivery_route);
		} else {
			$route_id = explode(",", $get_data->route_id);
		}
		$today = Carbon::now()->format('Y-m-d');
		$day = date("D");
		$day1 = lcfirst($day);
		$get_data1 = array();

		$get_data = DB::table('tbl_route_visit_plan_details')
			->leftJoin('tbl_customer', 'tbl_route_visit_plan_details.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
			->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_language', 'tbl_customer.language_for_mobile', '=', 'tbl_language.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->leftJoin('tbl_route_visit_plan_header', 'tbl_route_visit_plan_details.header_id', '=', 'tbl_route_visit_plan_header.id')

			->select(
				'tbl_customer.id as customer_id',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_customer.customer_type as customer_type_id',
				'tbl_customer_type.customer_type_name',
				'tbl_customer_type.customer_type_code',
				'tbl_customer.customer_category as customer_category_id',
				'tbl_customer_category.customer_category_code',
				'tbl_customer_category.customer_category_name',
				'tbl_customer.tin_no',
				'tbl_customer.efris_category',
				'tbl_customer.email',
				'tbl_customer.contact_no',
				'tbl_customer.credit_days',
				'tbl_customer.credit_limit',
				'tbl_language.language_code',
				'tbl_language.language_name',
				'tbl_language.id as language_id',
				'tbl_customer.region as region_id',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'tbl_customer.sub_region as sub_region_id',
				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'tbl_customer.route_id as route_id',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_customer.trading_center_id',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_customer.payment_term as payment_term_id',
				'tbl_payment_term.payment_code',
				'tbl_payment_term.payment_term',
				'tbl_customer.address',
				'tbl_customer.country_id as country_id',
				'tbl_country.country_code',
				'tbl_country.country_name',
				'tbl_customer.city_id as city_id',
				'tbl_city.city_code',
				'tbl_city.city_name',
				'tbl_customer.latitude',
				'tbl_customer.longitude',
				'tbl_customer.thresold_frequency'
			)
			->where('tbl_route_visit_plan_header.valid_from', '<=', $today)
			->where('tbl_route_visit_plan_header.valid_to', '>=', $today)
			->WhereIn('tbl_route_visit_plan_header.route_id', $route_id)
			->where('tbl_customer.customer_type', '=', $customer_type)
			->where('tbl_route_visit_plan_details.' . $day1 . '', '=', 1)
			->get()->all();
		return $get_data;

	}

	public function expenseRoute($salesman_id)
	{

		$route_id = explode(",", $salesman_id);
		$get_data1 = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();
		if ($get_data1->salesman_type_id == 25) {
			$route_id = explode(",", $get_data1->delivery_route);
		} else {
			$route_id = explode(",", $get_data1->route_id);
		}

		$get_data = DB::table('tbl_route')
			->select('tbl_route.id', 'tbl_route.route_code', 'tbl_route.route_name')
			->WhereIn('tbl_route.id', $route_id)->get();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Route  Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Something Went Wrong");
		}
	}


	public function set_route(Request $request)
	{
		$get_data1 = DB::table('tbl_route')->select('tbl_route.*')
			->where('tbl_route.id', $request->route_id)
			->get()->first();
		if ($get_data1) {

			if (!$get_data1->sales_exicutive) {
				DB::table('tbl_salesman')
					->where('id', $request->salesman_id)
					->update(['route_id' => $request->route_id]);

				DB::table('tbl_route')
					->where('id', $request->route_id)
					->update(['sales_exicutive' => $request->salesman_id]);

				$data = DB::table('tbl_route')->select('tbl_route.*')
					->where('tbl_route.sales_exicutive', $request->salesman_id)
					->get()->first();


				return array('Result' => $data, 'API_Status' => 1, 'Message' => "Route  Route Assigned to the Salesman");

			} else {
				return array('Result' => [], 'API_Status' => 0, 'Message' => "This Route Already Assigned with Different Salesman");
			}


		} else {

			return array('Result' => [], 'API_Status' => 0, 'Message' => "This Route Already Assigned with Different Salesman");

		}

	}

	private function BBplan_customer_details($type_name, $salesman_id)
	{

		$route_data = null;
		$route_id = explode(",", $salesman_id);
		$get_data = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();

		if ($get_data->salesman_type_id == 25) {
			$route_id = explode(",", $get_data->delivery_route);
		} else {
			$route_id = explode(",", $get_data->route_id);
			$route_data = RouteModel::where('status', '=', 'active')->where('id', $get_data->route_id)->first();
		}
		$return_data1 = array();

		$query_data = DB::table('tbl_customer')
			->leftJoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
			->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_language', 'tbl_customer.language_for_mobile', '=', 'tbl_language.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->leftJoin('tbl_outstanding_details', 'tbl_customer.id', '=', 'tbl_outstanding_details.customer_id')

			->select(
				'tbl_customer.id as customer_id',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_customer.customer_type as customer_type_id',
				'tbl_customer_type.customer_type_name',
				'tbl_customer_type.customer_type_code',
				'tbl_customer.customer_category as customer_category_id',
				'tbl_customer_category.customer_category_code',
				'tbl_customer_category.customer_category_name',
				'tbl_customer.tin_no',
				'tbl_customer.email',
				'tbl_customer.contact_no',
				'tbl_customer.credit_days',
				'tbl_customer.credit_limit',
				'tbl_customer.efris_category',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'tbl_region.id as region_id',

				'tbl_language.language_code',
				'tbl_language.language_name',
				'tbl_language.id as language_id',

				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'tbl_sub_region.id as sub_region_id',
				'tbl_customer.route_id as route_id',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_customer.trading_center_id',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_customer.payment_term as payment_term_id',
				'tbl_payment_term.payment_code',
				'tbl_payment_term.payment_term',
				'tbl_customer.address',
				'tbl_customer.country_id as country_id',
				'tbl_country.country_code',
				'tbl_country.country_name',
				'tbl_customer.city_id as city_id',
				'tbl_city.city_code',
				'tbl_city.city_name',
				'tbl_customer.latitude',
				'tbl_customer.longitude',
				'tbl_outstanding_details.amount_outsatnding as amount_outstanding',
				'tbl_customer.thresold_frequency'

			);
		if ($route_data) {
			if ($route_data->route_type == 1) {

				$query_data->WhereIn('tbl_customer.route_id', $route_id);
			}
		} else {
			$query_data->WhereIn('tbl_customer.route_id', $route_id);
		}


		/* 	->where('tbl_customer.customer_type','=', $type_name) */
		$query_data->WhereIn('tbl_customer.customer_type', [1, 5])

			->where('tbl_customer.status', '=', 'active')

			->groupBy('tbl_customer.id');
		$get_data = $query_data->get()->all();

		foreach ($get_data as $key => $details) {

			$return_data1[$key]['customer_id'] = ($get_data[$key]->customer_id != null) ? $get_data[$key]->customer_id : '';
			$return_data1[$key]['customer_code'] = ($get_data[$key]->customer_code != null) ? $get_data[$key]->customer_code : '';
			$return_data1[$key]['customer_name'] = ($get_data[$key]->customer_name != null) ? $get_data[$key]->customer_name : '';
			$return_data1[$key]['customer_type_id'] = ($get_data[$key]->customer_type_id != null) ? $get_data[$key]->customer_type_id : '';
			$return_data1[$key]['customer_type_name'] = ($get_data[$key]->customer_type_name != null) ? $get_data[$key]->customer_type_name : '';
			$return_data1[$key]['customer_type_code'] = ($get_data[$key]->customer_type_code != null) ? $get_data[$key]->customer_type_code : '';
			$return_data1[$key]['customer_category_id'] = ($get_data[$key]->customer_category_id != null) ? $get_data[$key]->customer_category_id : '';
			$return_data1[$key]['customer_category_code'] = ($get_data[$key]->customer_category_code != null) ? $get_data[$key]->customer_category_code : '';
			$return_data1[$key]['customer_category_name'] = ($get_data[$key]->customer_category_name != null) ? $get_data[$key]->customer_category_name : '';
			$return_data1[$key]['tin_no'] = ($get_data[$key]->tin_no != null) ? $get_data[$key]->tin_no : '';
			$return_data1[$key]['email'] = ($get_data[$key]->email != null) ? $get_data[$key]->email : '';
			$return_data1[$key]['contact_no'] = ($get_data[$key]->contact_no != null) ? $get_data[$key]->contact_no : '';
			$return_data1[$key]['credit_days'] = ($get_data[$key]->credit_days != null) ? $get_data[$key]->credit_days : '';
			$return_data1[$key]['credit_limit'] = ($get_data[$key]->credit_limit != null) ? $get_data[$key]->credit_limit : '';
			$return_data1[$key]['efris_category'] = ($get_data[$key]->efris_category != null) ? $get_data[$key]->efris_category : '';
			$return_data1[$key]['region_code'] = ($get_data[$key]->region_code != null) ? $get_data[$key]->region_code : '';
			$return_data1[$key]['region_name'] = ($get_data[$key]->region_name != null) ? $get_data[$key]->region_name : '';
			$return_data1[$key]['region_id'] = ($get_data[$key]->region_id != null) ? $get_data[$key]->region_id : '';
			$return_data1[$key]['language_code'] = ($get_data[$key]->language_code != null) ? $get_data[$key]->language_code : '';
			$return_data1[$key]['language_name'] = ($get_data[$key]->language_name != null) ? $get_data[$key]->language_name : '';
			$return_data1[$key]['language_id'] = ($get_data[$key]->language_id != null) ? $get_data[$key]->language_id : '';
			$return_data1[$key]['sub_region_code'] = ($get_data[$key]->sub_region_code != null) ? $get_data[$key]->sub_region_code : '';
			$return_data1[$key]['sub_region_name'] = ($get_data[$key]->sub_region_name != null) ? $get_data[$key]->sub_region_name : '';
			$return_data1[$key]['sub_region_id'] = ($get_data[$key]->sub_region_id != null) ? $get_data[$key]->sub_region_id : '';
			$return_data1[$key]['route_id'] = ($get_data[$key]->route_id != null) ? $get_data[$key]->route_id : '';
			$return_data1[$key]['route_code'] = ($get_data[$key]->route_code != null) ? $get_data[$key]->route_code : '';
			$return_data1[$key]['route_name'] = ($get_data[$key]->route_name != null) ? $get_data[$key]->route_name : '';
			$return_data1[$key]['trading_center_id'] = ($get_data[$key]->trading_center_id != null) ? $get_data[$key]->trading_center_id : '';
			$return_data1[$key]['trading_center_code'] = ($get_data[$key]->trading_center_code != null) ? $get_data[$key]->trading_center_code : '';
			$return_data1[$key]['trading_name'] = ($get_data[$key]->trading_name != null) ? $get_data[$key]->trading_name : '';
			$return_data1[$key]['payment_term_id'] = ($get_data[$key]->payment_term_id != null) ? $get_data[$key]->payment_term_id : '';
			$return_data1[$key]['payment_code'] = ($get_data[$key]->payment_code != null) ? $get_data[$key]->payment_code : '';
			$return_data1[$key]['payment_term'] = ($get_data[$key]->payment_term != null) ? $get_data[$key]->payment_term : '';
			$return_data1[$key]['address'] = ($get_data[$key]->address != null) ? $get_data[$key]->address : '';
			$return_data1[$key]['country_id'] = ($get_data[$key]->country_id != null) ? $get_data[$key]->country_id : '';
			$return_data1[$key]['country_code'] = ($get_data[$key]->country_code != null) ? $get_data[$key]->country_code : '';
			$return_data1[$key]['country_name'] = ($get_data[$key]->country_name != null) ? $get_data[$key]->country_name : '';
			$return_data1[$key]['city_id'] = ($get_data[$key]->city_id != null) ? $get_data[$key]->city_id : '';
			$return_data1[$key]['city_code'] = ($get_data[$key]->city_code != null) ? $get_data[$key]->city_code : '';
			$return_data1[$key]['city_name'] = ($get_data[$key]->city_name != null) ? $get_data[$key]->city_name : '';
			$return_data1[$key]['latitude'] = ($get_data[$key]->latitude != null) ? $get_data[$key]->latitude : '';
			$return_data1[$key]['longitude'] = ($get_data[$key]->longitude != null) ? $get_data[$key]->longitude : '';
			$return_data1[$key]['amount_outstanding'] = ($get_data[$key]->amount_outstanding != null) ? $get_data[$key]->amount_outstanding : '';
			$return_data1[$key]['thresold_frequency'] = ($get_data[$key]->thresold_frequency != null) ? $get_data[$key]->thresold_frequency : '';


		}



		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Customer Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Username or Password is wrong");
		}
	}

	public function customer_plan_details($customer_type, $salesman_id)
	{
		$route_data = null;
		$route_id = explode(",", $salesman_id);
		$get_data = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();
		/* 		dd($get_data); */
		if ($get_data->salesman_type_id == 25) {
			$route_id = explode(",", $get_data->delivery_route);
		} else {
			$route_id = explode(",", $get_data->route_id);
			$route_data = RouteModel::where('status', '=', 'active')->where('id', $get_data->route_id)->first();
		}
		$today = Carbon::now()->format('Y-m-d');
		$day = date("D");
		$day1 = lcfirst($day);
		$get_data1 = array();



		if ($route_data) {
			if ($route_data->route_type == 2) {

				return $this->BBplan_customer_details($customer_type, $salesman_id);
			}
		}


		$get_data = DB::table('tbl_route_visit_plan_details')
			->leftJoin('tbl_customer', 'tbl_route_visit_plan_details.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
			->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_language', 'tbl_customer.language_for_mobile', '=', 'tbl_language.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->leftJoin('tbl_route_visit_plan_header', 'tbl_route_visit_plan_details.header_id', '=', 'tbl_route_visit_plan_header.id')

			->select(
				'tbl_customer.id as customer_id',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_customer.customer_type as customer_type_id',
				'tbl_customer_type.customer_type_name',
				'tbl_customer_type.customer_type_code',
				'tbl_customer.customer_category as customer_category_id',
				'tbl_customer_category.customer_category_code',
				'tbl_customer_category.customer_category_name',
				'tbl_customer.tin_no',
				'tbl_customer.efris_category',
				'tbl_customer.email',
				'tbl_customer.contact_no',
				'tbl_customer.credit_days',
				'tbl_customer.credit_limit',
				'tbl_language.language_code',
				'tbl_language.language_name',
				'tbl_language.id as language_id',
				'tbl_customer.region as region_id',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'tbl_customer.sub_region as sub_region_id',
				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'tbl_customer.route_id as route_id',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_customer.trading_center_id',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_customer.payment_term as payment_term_id',
				'tbl_payment_term.payment_code',
				'tbl_payment_term.payment_term',
				'tbl_customer.address',
				'tbl_customer.country_id as country_id',
				'tbl_country.country_code',
				'tbl_country.country_name',
				'tbl_customer.city_id as city_id',
				'tbl_city.city_code',
				'tbl_city.city_name',
				'tbl_customer.latitude',
				'tbl_customer.longitude',
				'tbl_customer.thresold_frequency'
			)
			->where('tbl_route_visit_plan_header.valid_from', '<=', $today)
			->where('tbl_route_visit_plan_header.valid_to', '>=', $today)
			->WhereIn('tbl_route_visit_plan_header.route_id', $route_id)
			->WhereIn('tbl_customer.customer_type', [1, 5])
			->where('tbl_customer.status', '=', 'active')
			->where('tbl_route_visit_plan_details.' . $day1 . '', '=', 1)
			->get()->all();
		$return_data1 = [];
		foreach ($get_data as $key => $details) {

			$return_data1[$key]['customer_id'] = ($get_data[$key]->customer_id != null) ? $get_data[$key]->customer_id : '';
			$return_data1[$key]['customer_code'] = ($get_data[$key]->customer_code != null) ? $get_data[$key]->customer_code : '';
			$return_data1[$key]['customer_name'] = ($get_data[$key]->customer_name != null) ? $get_data[$key]->customer_name : '';
			$return_data1[$key]['customer_type_id'] = ($get_data[$key]->customer_type_id != null) ? $get_data[$key]->customer_type_id : '';
			$return_data1[$key]['customer_type_name'] = ($get_data[$key]->customer_type_name != null) ? $get_data[$key]->customer_type_name : '';
			$return_data1[$key]['customer_type_code'] = ($get_data[$key]->customer_type_code != null) ? $get_data[$key]->customer_type_code : '';
			$return_data1[$key]['customer_category_id'] = ($get_data[$key]->customer_category_id != null) ? $get_data[$key]->customer_category_id : '';
			$return_data1[$key]['customer_category_code'] = ($get_data[$key]->customer_category_code != null) ? $get_data[$key]->customer_category_code : '';
			$return_data1[$key]['customer_category_name'] = ($get_data[$key]->customer_category_name != null) ? $get_data[$key]->customer_category_name : '';
			$return_data1[$key]['tin_no'] = ($get_data[$key]->tin_no != null) ? $get_data[$key]->tin_no : '';
			$return_data1[$key]['email'] = ($get_data[$key]->email != null) ? $get_data[$key]->email : '';
			$return_data1[$key]['contact_no'] = ($get_data[$key]->contact_no != null) ? $get_data[$key]->contact_no : '';
			$return_data1[$key]['credit_days'] = ($get_data[$key]->credit_days != null) ? $get_data[$key]->credit_days : '';
			$return_data1[$key]['credit_limit'] = ($get_data[$key]->credit_limit != null) ? $get_data[$key]->credit_limit : '';
			$return_data1[$key]['efris_category'] = ($get_data[$key]->efris_category != null) ? $get_data[$key]->efris_category : '';
			$return_data1[$key]['region_code'] = ($get_data[$key]->region_code != null) ? $get_data[$key]->region_code : '';
			$return_data1[$key]['region_name'] = ($get_data[$key]->region_name != null) ? $get_data[$key]->region_name : '';
			$return_data1[$key]['region_id'] = ($get_data[$key]->region_id != null) ? $get_data[$key]->region_id : '';
			$return_data1[$key]['language_code'] = ($get_data[$key]->language_code != null) ? $get_data[$key]->language_code : '';
			$return_data1[$key]['language_name'] = ($get_data[$key]->language_name != null) ? $get_data[$key]->language_name : '';
			$return_data1[$key]['language_id'] = ($get_data[$key]->language_id != null) ? $get_data[$key]->language_id : '';
			$return_data1[$key]['sub_region_code'] = ($get_data[$key]->sub_region_code != null) ? $get_data[$key]->sub_region_code : '';
			$return_data1[$key]['sub_region_name'] = ($get_data[$key]->sub_region_name != null) ? $get_data[$key]->sub_region_name : '';
			$return_data1[$key]['sub_region_id'] = ($get_data[$key]->sub_region_id != null) ? $get_data[$key]->sub_region_id : '';
			$return_data1[$key]['route_id'] = ($get_data[$key]->route_id != null) ? $get_data[$key]->route_id : '';
			$return_data1[$key]['route_code'] = ($get_data[$key]->route_code != null) ? $get_data[$key]->route_code : '';
			$return_data1[$key]['route_name'] = ($get_data[$key]->route_name != null) ? $get_data[$key]->route_name : '';
			$return_data1[$key]['trading_center_id'] = ($get_data[$key]->trading_center_id != null) ? $get_data[$key]->trading_center_id : '';
			$return_data1[$key]['trading_center_code'] = ($get_data[$key]->trading_center_code != null) ? $get_data[$key]->trading_center_code : '';
			$return_data1[$key]['trading_name'] = ($get_data[$key]->trading_name != null) ? $get_data[$key]->trading_name : '';
			$return_data1[$key]['payment_term_id'] = ($get_data[$key]->payment_term_id != null) ? $get_data[$key]->payment_term_id : '';
			$return_data1[$key]['payment_code'] = ($get_data[$key]->payment_code != null) ? $get_data[$key]->payment_code : '';
			$return_data1[$key]['payment_term'] = ($get_data[$key]->payment_term != null) ? $get_data[$key]->payment_term : '';
			$return_data1[$key]['address'] = ($get_data[$key]->address != null) ? $get_data[$key]->address : '';
			$return_data1[$key]['country_id'] = ($get_data[$key]->country_id != null) ? $get_data[$key]->country_id : '';
			$return_data1[$key]['country_code'] = ($get_data[$key]->country_code != null) ? $get_data[$key]->country_code : '';
			$return_data1[$key]['country_name'] = ($get_data[$key]->country_name != null) ? $get_data[$key]->country_name : '';
			$return_data1[$key]['city_id'] = ($get_data[$key]->city_id != null) ? $get_data[$key]->city_id : '';
			$return_data1[$key]['city_code'] = ($get_data[$key]->city_code != null) ? $get_data[$key]->city_code : '';
			$return_data1[$key]['city_name'] = ($get_data[$key]->city_name != null) ? $get_data[$key]->city_name : '';
			$return_data1[$key]['latitude'] = ($get_data[$key]->latitude != null) ? $get_data[$key]->latitude : '';
			$return_data1[$key]['longitude'] = ($get_data[$key]->longitude != null) ? $get_data[$key]->longitude : '';

			$return_data1[$key]['thresold_frequency'] = ($get_data[$key]->thresold_frequency != null) ? $get_data[$key]->thresold_frequency : '';


		}

		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Customer Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Something Went Wrong");
		}
	}

	public function customer_details($type_name, $salesman_id)
	{
		$route_data = null;
		$route_id = explode(",", $salesman_id);
		$get_data = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();

		if ($get_data->salesman_type_id == 25) {
			$route_id = explode(",", $get_data->delivery_route);
		} else {
			$route_id = explode(",", $get_data->route_id);
			$route_data = RouteModel::where('status', '=', 'active')->where('id', $get_data->route_id)->first();
		}
		$return_data1 = array();

		$query_data = DB::table('tbl_customer')
			->leftJoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
			->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_language', 'tbl_customer.language_for_mobile', '=', 'tbl_language.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->leftJoin('tbl_outstanding_details', 'tbl_customer.id', '=', 'tbl_outstanding_details.customer_id')

			->select(
				'tbl_customer.id as customer_id',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_customer.customer_type as customer_type_id',
				'tbl_customer_type.customer_type_name',
				'tbl_customer_type.customer_type_code',
				'tbl_customer.customer_category as customer_category_id',
				'tbl_customer_category.customer_category_code',
				'tbl_customer_category.customer_category_name',
				'tbl_customer.tin_no',
				'tbl_customer.email',
				'tbl_customer.contact_no',
				'tbl_customer.credit_days',
				'tbl_customer.credit_limit',
				'tbl_customer.efris_category',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'tbl_region.id as region_id',

				'tbl_language.language_code',
				'tbl_language.language_name',
				'tbl_language.id as language_id',

				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'tbl_sub_region.id as sub_region_id',
				'tbl_customer.route_id as route_id',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_customer.trading_center_id',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_customer.payment_term as payment_term_id',
				'tbl_payment_term.payment_code',
				'tbl_payment_term.payment_term',
				'tbl_customer.address',
				'tbl_customer.country_id as country_id',
				'tbl_country.country_code',
				'tbl_country.country_name',
				'tbl_customer.city_id as city_id',
				'tbl_city.city_code',
				'tbl_city.city_name',
				'tbl_customer.latitude',
				'tbl_customer.longitude',
				'tbl_outstanding_details.amount_outsatnding as amount_outstanding',
				'tbl_customer.thresold_frequency'

			);

		if ($route_data) {

			if ($route_data->route_type == 1) {

				$query_data->WhereIn('tbl_customer.route_id', $route_id);
			}

		} else {
			$query_data->WhereIn('tbl_customer.route_id', $route_id);
		}

		/* 	->where('tbl_customer.customer_type','=', $type_name) */
		$query_data->WhereIn('tbl_customer.customer_type', [1, 5])

			->where('tbl_customer.status', '=', 'active')

			->groupBy('tbl_customer.id');
		$get_data = $query_data->get()->all();

		foreach ($get_data as $key => $details) {

			$return_data1[$key]['customer_id'] = ($get_data[$key]->customer_id != null) ? $get_data[$key]->customer_id : '';
			$return_data1[$key]['customer_code'] = ($get_data[$key]->customer_code != null) ? $get_data[$key]->customer_code : '';
			$return_data1[$key]['customer_name'] = ($get_data[$key]->customer_name != null) ? $get_data[$key]->customer_name : '';
			$return_data1[$key]['customer_type_id'] = ($get_data[$key]->customer_type_id != null) ? $get_data[$key]->customer_type_id : '';
			$return_data1[$key]['customer_type_name'] = ($get_data[$key]->customer_type_name != null) ? $get_data[$key]->customer_type_name : '';
			$return_data1[$key]['customer_type_code'] = ($get_data[$key]->customer_type_code != null) ? $get_data[$key]->customer_type_code : '';
			$return_data1[$key]['customer_category_id'] = ($get_data[$key]->customer_category_id != null) ? $get_data[$key]->customer_category_id : '';
			$return_data1[$key]['customer_category_code'] = ($get_data[$key]->customer_category_code != null) ? $get_data[$key]->customer_category_code : '';
			$return_data1[$key]['customer_category_name'] = ($get_data[$key]->customer_category_name != null) ? $get_data[$key]->customer_category_name : '';
			$return_data1[$key]['tin_no'] = ($get_data[$key]->tin_no != null) ? $get_data[$key]->tin_no : '';
			$return_data1[$key]['email'] = ($get_data[$key]->email != null) ? $get_data[$key]->email : '';
			$return_data1[$key]['contact_no'] = ($get_data[$key]->contact_no != null) ? $get_data[$key]->contact_no : '';
			$return_data1[$key]['credit_days'] = ($get_data[$key]->credit_days != null) ? $get_data[$key]->credit_days : '';
			$return_data1[$key]['credit_limit'] = ($get_data[$key]->credit_limit != null) ? $get_data[$key]->credit_limit : '';
			$return_data1[$key]['efris_category'] = ($get_data[$key]->efris_category != null) ? $get_data[$key]->efris_category : '';
			$return_data1[$key]['region_code'] = ($get_data[$key]->region_code != null) ? $get_data[$key]->region_code : '';
			$return_data1[$key]['region_name'] = ($get_data[$key]->region_name != null) ? $get_data[$key]->region_name : '';
			$return_data1[$key]['region_id'] = ($get_data[$key]->region_id != null) ? $get_data[$key]->region_id : '';
			$return_data1[$key]['language_code'] = ($get_data[$key]->language_code != null) ? $get_data[$key]->language_code : '';
			$return_data1[$key]['language_name'] = ($get_data[$key]->language_name != null) ? $get_data[$key]->language_name : '';
			$return_data1[$key]['language_id'] = ($get_data[$key]->language_id != null) ? $get_data[$key]->language_id : '';
			$return_data1[$key]['sub_region_code'] = ($get_data[$key]->sub_region_code != null) ? $get_data[$key]->sub_region_code : '';
			$return_data1[$key]['sub_region_name'] = ($get_data[$key]->sub_region_name != null) ? $get_data[$key]->sub_region_name : '';
			$return_data1[$key]['sub_region_id'] = ($get_data[$key]->sub_region_id != null) ? $get_data[$key]->sub_region_id : '';
			$return_data1[$key]['route_id'] = ($get_data[$key]->route_id != null) ? $get_data[$key]->route_id : '';
			$return_data1[$key]['route_code'] = ($get_data[$key]->route_code != null) ? $get_data[$key]->route_code : '';
			$return_data1[$key]['route_name'] = ($get_data[$key]->route_name != null) ? $get_data[$key]->route_name : '';
			$return_data1[$key]['trading_center_id'] = ($get_data[$key]->trading_center_id != null) ? $get_data[$key]->trading_center_id : '';
			$return_data1[$key]['trading_center_code'] = ($get_data[$key]->trading_center_code != null) ? $get_data[$key]->trading_center_code : '';
			$return_data1[$key]['trading_name'] = ($get_data[$key]->trading_name != null) ? $get_data[$key]->trading_name : '';
			$return_data1[$key]['payment_term_id'] = ($get_data[$key]->payment_term_id != null) ? $get_data[$key]->payment_term_id : '';
			$return_data1[$key]['payment_code'] = ($get_data[$key]->payment_code != null) ? $get_data[$key]->payment_code : '';
			$return_data1[$key]['payment_term'] = ($get_data[$key]->payment_term != null) ? $get_data[$key]->payment_term : '';
			$return_data1[$key]['address'] = ($get_data[$key]->address != null) ? $get_data[$key]->address : '';
			$return_data1[$key]['country_id'] = ($get_data[$key]->country_id != null) ? $get_data[$key]->country_id : '';
			$return_data1[$key]['country_code'] = ($get_data[$key]->country_code != null) ? $get_data[$key]->country_code : '';
			$return_data1[$key]['country_name'] = ($get_data[$key]->country_name != null) ? $get_data[$key]->country_name : '';
			$return_data1[$key]['city_id'] = ($get_data[$key]->city_id != null) ? $get_data[$key]->city_id : '';
			$return_data1[$key]['city_code'] = ($get_data[$key]->city_code != null) ? $get_data[$key]->city_code : '';
			$return_data1[$key]['city_name'] = ($get_data[$key]->city_name != null) ? $get_data[$key]->city_name : '';
			$return_data1[$key]['latitude'] = ($get_data[$key]->latitude != null) ? $get_data[$key]->latitude : '';
			$return_data1[$key]['longitude'] = ($get_data[$key]->longitude != null) ? $get_data[$key]->longitude : '';
			$return_data1[$key]['amount_outstanding'] = ($get_data[$key]->amount_outstanding != null) ? $get_data[$key]->amount_outstanding : '';
			$return_data1[$key]['thresold_frequency'] = ($get_data[$key]->thresold_frequency != null) ? $get_data[$key]->thresold_frequency : '';


		}



		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Customer Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Username or Password is wrong");
		}
	}

	public function material_details()
	{
		$fields = array();
		$return_data1 = array();
		$now = date('Y-m-d');
		$pricing = DB::table('tbl_pricing_plan')
			->select('tbl_pricing_plan.*')
			->where('tbl_pricing_plan.status', '=', 'active')
			->whereDate('tbl_pricing_plan.valid_from', '<=', $now)
			->whereDate('tbl_pricing_plan.valid_to', '>=', $now)
			->first();

		$get_data = DB::table('tbl_material_master')
			->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
			->leftJoin('tbl_type', 'tbl_type.id', '=', 'tbl_material_master.material_types_id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')

			->select(
				'tbl_material_master.id as material_id',
				'tbl_material_master.material_types_id',
				'tbl_type.type as material_type_name',
				'tbl_material_master.material_category_id',
				'tbl_material_category.category_name',
				'tbl_material_master.material_code',
				'tbl_material_master.material_name',
				'tbl_material_master.uom_id',
				'tbl_unit_of_measurement.unit_notation as base_uom_name',
				'tbl_material_master.unit_price as base_price',
				'tbl_material_master.bar_code',
				'tbl_material_master.net_weight',
				'tbl_material_master.packing_size as base_packing_size',
				'tbl_material_master.shelf_life',
				'tbl_material_master.promotional_material',
				'tbl_material_master.sample_material',
				'tbl_material_master.vat',
				'tbl_material_master.brand as brand_id',
				'tbl_material_master.excise',
				'tbl_material_master.erp_material_code as erp_code',
				'tbl_material_master.alt_uom as alt_uom_id',
				'tbl_material_master.alt_uom_name as alt_uom_name',
				'tbl_material_master.alt_packing_size',
				'tbl_material_master.alt_unit_price',
				'tbl_unit_of_measurement.uom_code'
			)
			// ->where('tbl_material_master.efris_posted','1')
			->where('tbl_material_master.status', 'active')
			->get()->all();
		$i = 0;

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {
				$get_pricing = DB::table('tbl_new_price')
					->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
					->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
					->select('tbl_new_price.*', 'tbl_unit_of_measurement.unit_notation', 'tbl_material_master.material_name', 'tbl_material_master.material_category_new_id', 'tbl_material_master.material_category_id', 'tbl_material_master.brand')
					->where('tbl_new_price.header_id', '=', $pricing->id)
					->where('tbl_new_price.material_id', '=', $details->material_id)
					->get();

				if (isset($get_pricing[0]->new_price)) {

					if (isset($get_pricing[0]->new_price) > 0 || isset($get_pricing[1]->new_price) > 0 || isset($get_pricing[2]->new_price) > 0) {
						$return_data1[$i]['material_id'] = $details->material_id;
						$return_data1[$i]['material_types_id'] = $details->material_types_id;
						$return_data1[$i]['material_type_name'] = $details->material_type_name;
						$return_data1[$i]['material_category_id'] = $details->material_category_id;
						$return_data1[$i]['category_name'] = $details->category_name;
						$return_data1[$i]['material_code'] = $details->material_code;
						$return_data1[$i]['material_name'] = $details->material_name;
						$return_data1[$i]['uom_id'] = $details->uom_id;
						$return_data1[$i]['base_uom_name'] = $details->base_uom_name;
						$return_data1[$i]['bar_code'] = $details->bar_code;
						$return_data1[$i]['net_weight'] = $details->net_weight;
						$return_data1[$i]['base_packing_size'] = $details->base_packing_size;
						$return_data1[$i]['shelf_life'] = $details->shelf_life;
						$return_data1[$i]['promotional_material'] = $details->promotional_material;
						$return_data1[$i]['sample_material'] = $details->sample_material;
						$return_data1[$i]['vat'] = $details->vat;
						$return_data1[$i]['brand_id'] = $details->brand_id;
						$return_data1[$i]['excise'] = $details->excise;
						$return_data1[$i]['erp_code'] = $details->erp_code;
						$return_data1[$i]['uom_code'] = $details->uom_code;


						$get_material_alt = DB::table('tbl_material_uom')
							->select('tbl_material_uom.*')
							->where('material_id', '=', $details->material_id)
							->get();

						if ($get_material_alt != '') {
							foreach ($get_material_alt as $key1 => $load_details1) {

								$fields[$key1] =
									array( //this array must be created dynamic 
										'uom_id' => $get_material_alt[$key1]->uom_id,
										'name' => $get_material_alt[$key1]->uom,
										'size' => $get_material_alt[$key1]->packing_size,
										'price' => (int) $get_material_alt[$key1]->unit_price,
									);
							}


							$return_data1[$i]['Material_uom'] = $fields;
							$fields = array();

						}
						$i++;
					}
				}
			}
		}


		if ($return_data1 != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Material  Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Material Details Are Not Found");
		}

	}

	public function materialbrand_details()
	{
		$get_data = DB::table('tbl_brand_type')
			->select(
				'tbl_brand_type.brand_code as brand_code',
				'tbl_brand_type.id as brand_id',
				'tbl_brand_type.brand_name as brand_name'
			)

			->where('tbl_brand_type.status', 'active')
			->get()->all();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Material Category Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Material Category Details Are Not Found");
		}
	}

	public function load_request_list($route_id, $salesman_id)
	{
		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_route_salesmanload_header')
			->select(
				'tbl_route_salesmanload_header.id',
				'tbl_route_salesmanload_header.route_id',
				'tbl_route_salesmanload_header.salesman_id',
				'tbl_route_salesmanload_header.load_date',
				'tbl_route_salesmanload_header.load_number',
				'tbl_route_salesmanload_header.warehouse_id',
				'tbl_route_salesmanload_header.currency',
				'tbl_route_salesmanload_header.status',
				'tbl_route_salesmanload_header.total_load_value',
			)
			->where('tbl_route_salesmanload_header.route_id', '=', $route_id)
			->where('tbl_route_salesmanload_header.salesman_id', '=', $salesman_id)
			->Where('tbl_route_salesmanload_header.status', '!=', 'pending')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_salesmanload_header.load_date,'%Y-%m-%d'))"), [$today, $today])
			->get();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {
				if ($get_data[$key]->status != 'pending') {
					$return_data1[$key]['id'] = $get_data[$key]->id;
					$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
					$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
					$return_data1[$key]['load_date'] = $get_data[$key]->load_date;
					$return_data1[$key]['load_number'] = $get_data[$key]->load_number;
					$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
					$return_data1[$key]['currency'] = $get_data[$key]->currency;
					$return_data1[$key]['status'] = ucfirst($get_data[$key]->status);
					$return_data1[$key]['total_load_value'] = $get_data[$key]->total_load_value;

					$get_material_data = DB::table('tbl_route_salesmanload_details')
						->leftJoin('tbl_material_master', 'tbl_route_salesmanload_details.material_id', '=', 'tbl_material_master.id')
						->leftJoin('tbl_unit_of_measurement', 'tbl_route_salesmanload_details.uom_id', '=', 'tbl_unit_of_measurement.id')
						->select(
							'tbl_route_salesmanload_details.id',
							'tbl_route_salesmanload_details.header_id',
							'tbl_route_salesmanload_details.material_id',
							'tbl_route_salesmanload_details.uom_id',
							'tbl_route_salesmanload_details.quantity',
							'tbl_route_salesmanload_details.price',
							'tbl_route_salesmanload_details.total',
							'tbl_material_master.material_code',
							'tbl_material_master.material_name',
							'tbl_unit_of_measurement.unit_notation'
						)
						->where('tbl_route_salesmanload_details.header_id', '=', $get_data[$key]->id)
						->get();
					//dd($get_material_data);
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
									'price' => $get_material_data[$key1]->price,
									'total' => $get_material_data[$key1]->total,

								);
						}


						$return_data1[$key]['material'] = $fields;
						$fields = array();

					}

				}
			}
		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Load Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function route_visit_plan_details()
	{
		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_route_visit_plan_header')
			->select(
				'tbl_route_visit_plan_header.id',
				'tbl_route_visit_plan_header.for_visit_plan',
				'tbl_route_visit_plan_header.sales_area_id',
				'tbl_route_visit_plan_header.route_id',
				'tbl_route_visit_plan_header.valid_from',
				'tbl_route_visit_plan_header.valid_to',
			)
			//->where('tbl_route_visit_plan_header.route_id','=',$route_id)
			//->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_visit_plan_header.load_date,'%Y-%m-%d'))"),[$today,$today])
			->get();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {
				if ($get_data[$key]) {
					$return_data1[$key]['id'] = $get_data[$key]->id;
					$return_data1[$key]['for_visit_plan'] = $get_data[$key]->for_visit_plan;
					$return_data1[$key]['sales_area_id'] = $get_data[$key]->sales_area_id;
					$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
					$return_data1[$key]['valid_from'] = $get_data[$key]->valid_from;
					$return_data1[$key]['valid_to'] = $get_data[$key]->valid_to;

					$get_material_data = DB::table('tbl_route_visit_plan_details')
						->leftJoin('tbl_customer', 'tbl_route_visit_plan_details.customer_id', '=', 'tbl_customer.id')
						->select(
							'tbl_route_visit_plan_details.id',
							'tbl_route_visit_plan_details.header_id',
							'tbl_route_visit_plan_details.customer_id',
							'tbl_customer.customer_code',
							'tbl_customer.customer_name',
							'tbl_route_visit_plan_details.mon',
							'tbl_route_visit_plan_details.tue',
							'tbl_route_visit_plan_details.wed',
							'tbl_route_visit_plan_details.thu',
							'tbl_route_visit_plan_details.fri',
							'tbl_route_visit_plan_details.sat',
							'tbl_route_visit_plan_details.sun'
						)
						->where('tbl_route_visit_plan_details.header_id', '=', $get_data[$key]->id)
						->get();

					if ($get_material_data != '') {
						foreach ($get_material_data as $key1 => $load_details1) {

							$fields[$key1] =
								array( //this array must be created dynamic 
									'customer_id' => $get_material_data[$key1]->customer_id,
									'customer_code' => $get_material_data[$key1]->customer_code,
									'customer_name' => $get_material_data[$key1]->customer_name,
									'mon' => $get_material_data[$key1]->mon,
									'tue' => $get_material_data[$key1]->tue,
									'wed' => $get_material_data[$key1]->wed,
									'thu' => $get_material_data[$key1]->thu,
									'fri' => $get_material_data[$key1]->fri,
									'sat' => $get_material_data[$key1]->sat,
									'sun' => $get_material_data[$key1]->sun,

								);
						}
					}

					$return_data1[$key]['material'] = $fields;
					$fields = array();
				}
			}
		}
		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Route Visit Plan Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Something went wrong");
		}
	}



	public function pricing_plan()
	{
		$fields = array();
		$return_data1 = array();
		$now = date('Y-m-d');
		$get_data = DB::table('tbl_pricing_plan')
			->select('tbl_pricing_plan.*')
			->where('tbl_pricing_plan.status', '=', 'active')
			->whereDate('tbl_pricing_plan.valid_from', '<=', $now)
			->whereDate('tbl_pricing_plan.valid_to', '>=', $now)
			->get();

		if ($get_data != '') {

			foreach ($get_data as $key => $details) {

				if ($get_data[$key]->status = 'active') {

					$return_data1[$key]['id'] = $get_data[$key]->id;
					$return_data1[$key]['company_id'] = $get_data[$key]->company_id;
					$return_data1[$key]['plan_name'] = $get_data[$key]->plan_name;
					$return_data1[$key]['price_applied_on'] = $get_data[$key]->price_applied_on;
					$return_data1[$key]['valid_from'] = $get_data[$key]->valid_from;
					$return_data1[$key]['valid_to'] = $get_data[$key]->valid_to;
					$return_data1[$key]['region_id'] = explode(",", $get_data[$key]->region_id);
					$return_data1[$key]['sub_region_id'] = explode(",", $get_data[$key]->sub_region_id);
					$return_data1[$key]['distributor_id'] = $get_data[$key]->distributor_id;
					$return_data1[$key]['key_account'] = $get_data[$key]->key_account;
					$return_data1[$key]['route_id'] = explode(",", $get_data[$key]->route_id);
					$return_data1[$key]['status'] = $get_data[$key]->status;
					$get_material_data = DB::table('tbl_new_price')
						->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
						->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
						->select('tbl_new_price.*', 'tbl_unit_of_measurement.unit_notation', 'tbl_material_master.material_name', 'tbl_material_master.material_code', 'tbl_material_master.material_category_new_id', 'tbl_material_master.material_category_id', 'tbl_material_master.brand')
						->where('tbl_new_price.header_id', '=', $get_data[$key]->id)
						->get();

					if ($get_material_data != '') {

						foreach ($get_material_data as $key1 => $load_details1) {

							$fields[$key1] =
								array( //this array must be created dynamic 
									'material_id' => $get_material_data[$key1]->material_id,
									'material_code' => $get_material_data[$key1]->material_code,
									'material_name' => $get_material_data[$key1]->material_name,
									'new_price' => $get_material_data[$key1]->new_price,
									'current_price' => $get_material_data[$key1]->new_price,
									'uom_id' => $get_material_data[$key1]->uom_id,
									'uom_name' => $get_material_data[$key1]->unit_notation,
									'group_id' => $get_material_data[$key1]->material_category_id,
									'material_category_id' => $get_material_data[$key1]->material_category_new_id,
									'brand' => $get_material_data[$key1]->brand,
									'created_user' => $get_material_data[$key1]->created_user,


								);

						}
					}

					$return_data1[$key]['material'] = $fields;
					$fields = array();

				}
			}
		}
		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Load Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Something went wrong");
		}
	}


	public function save_invoice(Request $request)
	{

		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$get_company_id = DB::table('tbl_salesman')
				->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
				->select('tbl_salesman.id', 'tbl_salesman.company_id', 'tbl_company.menu_id', 'tbl_user.id as user_idss')
				->where('tbl_salesman.id', '=', $request->salesman)
				->first();

			$created_by_salesman = "1";
			$customer_creditdays = DB::table('tbl_customer')
				->select('tbl_customer.credit_days')->where('tbl_customer.id', '=', $request->customer_name)->get()->first();

			if ($customer_creditdays) {
				$current_date = date("Y-m-d");
				$date = date_create($current_date);
				if ($customer_creditdays->credit_days) {
					date_add($date, date_interval_create_from_date_string(" " . $customer_creditdays->credit_days . " days"));
					$due_date = date_format($date, "Y-m-d");
				} else {
					$due_date = date("Y-m-d");
				}

			} else {

				$due_date = date("Y-m-d");
			}



			$result = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.id')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman)->get()
				->sortByDesc('id')->first();

			if ($result == '') {

				$last_code = $request->invoice_number;
			} else {
				$getcode = $result->invoice_number;
				$last_code = ++$getcode;
			}


			$newDate = date('Y-m-d H:i:s');
			$save_data = array(
				'invoice_number' => $last_code,
				'salesman_id' => $request->salesman,
				'region_id' => $request->region,
				'subregion_id' => $request->subregion,
				'warehouse_id' => $request->warehouse,
				'invoice_date' => $newDate,
				'customer_name' => $request->customer_name,
				'route_id' => $request->route_id,
				'trading_center_id' => $request->trading_center_id,
				'remark' => $request->remark,
				'ura_invoiceNo' => $request->fdn_no,
				'ura_antifakeCode' => $request->ura_antifakeCode,
				'ura_qrCode' => $request->ura_qrCode,
				'created_by_salesman' => $created_by_salesman,
				'total_gross' => $request->total_gross,
				'total_invoice_value' => $request->total_invoice_value,
				'currency_id' => $request->currency,
				'total_vat' => $request->total_vat,
				'footer_total' => $request->footer_total,
				'total_discount' => $request->total_discount,
				'net_total_amount' => $request->net_total_amount,
				'trip_id' => $request->trip_id,
				'created_at' => $newDate,
				"latitude" => $request->latitude,
				"longitude" => $request->longitude,
				"vat_flag" => $request->vat_flag,
				'is_exchange' => $request->is_exchange,
			);

			$header = DB::table('tbl_route_invoice_header')->insertGetId($save_data);
			$randomId = rand(1, 2);

			sleep($randomId);
			if ($request->is_exchange == '0') {
				$data = new OutstandingDetailsModels;
				$data->customer_id = $request->customer_name;
				$data->warehouse_id = $request->warehouse;
				$data->salesman_id = $request->salesman;
				$data->route_id = $request->route_id;
				$data->region = $request->region;
				$data->subregion = $request->subregion;
				$data->invoice_id = $header;
				$data->trip_id = $request->trip_id;
				$data->total_invoice_amount = $request->total_invoice_value;
				$data->amount_outsatnding = $request->total_invoice_value;
				$data->due_date = $due_date;
				$data->amount_paid = 0;
				$data->save();
			}
			foreach ($request['items'] as $key) {

				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_code']);
				if ($material) {
					/*   $alt_uom = explode(",",$material->alt_uom);
					  $key1 = array_search($key['uom_id'], $alt_uom);
					  $alt_alt_packing_size = explode(",",$material->alt_packing_size);
					  $total= $alt_alt_packing_size[$key1]*$key['quantity']; */
					$prices = DB::table('tbl_material_uom')
						->where('material_id', '=', $key['material_code'])
						->where('uom_id', '=', $key['uom_id'])
						->get()->first();

					if (!$prices) {
						DB::rollback();
						return array('Result' => [], 'API_Status' => 0, 'Message' => "material not found");
					}
					$total = (int) $prices->packing_size * (int) $key['quantity'];

					$random = rand(0, 1);

					sleep($random);

					$data2 = array(
						'header_id' => $header,
						'material_code' => $key['material_code'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'unite_price' => $key['unite_price'],
						'vat' => $key['vat'],
						'gross_total' => $key['gross_total'],
						'discount' => $key['discount'],
						'discount_id' => $key['discount_id'],
						'base_qty' => $total,
						'total' => $key['total'],
						'net_amount' => $key['net_amount'],
					);

					$stock = DB::table('tbl_route_warehouse_stock')
						->where('tbl_route_warehouse_stock.warehouse_id', '=', $request->warehouse)
						->where('tbl_route_warehouse_stock.item_id', '=', $key['material_code'])
						->where('tbl_route_warehouse_stock.route_id', '=', $request->route_id)

						->get()->all();

					//dd($stock);

					$count = count($stock);
					if ($count > 0) {
						// reducing stock from warehouse
						// reducing stock from warehouse
						if ($stock[0]->qty >= $total) {

							// reducing stock from warehouse


							$query = DB::table('tbl_route_warehouse_stock')
								->where('warehouse_id', $request->warehouse)
								->where('route_id', $request->route_id)
								->where('item_id', '=', $key['material_code']);
							$query->decrement('qty', $total);



						} else {

							DB::rollback();
							return array('API_Status' => 0, 'Message' => "Oops!!!, Stock not available please contact user.");
						}


					}

					$details = DB::table('tbl_route_invoice_details')->insert($data2);
					$data9 = array
					(
						'invoice_number' => $last_code,
						'salesman_id' => $request->salesman,
						'region_id' => $request->region,
						'subregion_id' => $request->subregion,
						'warehouse_id' => $request->warehouse,
						'invoice_date' => $newDate,
						'customer_name' => $request->customer_name,
						'route_id' => $request->route_id,
						'trading_center_id' => $request->trading_center_id,
						'created_by_salesman' => $created_by_salesman,
						'header_id' => $header,
						'material_code' => $key['material_code'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'unite_price' => $key['unite_price'],
						'vat' => $key['vat'],
						'gross_total' => $key['gross_total'],
						'discount' => $key['discount'],
						'discount_id' => $key['discount_id'],
						'base_qty' => $total,
						'total' => $key['total'],
						'net_amount' => $key['net_amount'],
						'created_at' => $newDate,

					);
					DB::table('tbl_transaction_invoice_master')->insert($data9);
				} else {
					/* DELETING HEADER AND OUTSTANDING IF Material NOT FOUND */
					DB::table('tbl_route_invoice_header')->where('id', $header)->delete();
					DB::table('tbl_outstanding_details')->where('invoice_id', $header)->delete();

					$details = DB::table('tbl_route_invoice_details')->where('header_id', $header)->get()->first();

					if ($details) {
						DB::table('tbl_route_invoice_details')->where('header_id', $header)->delete();
						//  DB::table('tbl_transaction_invoice_master')->where('header_id',$header)->delete();
					}
					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Material Not Found");
				}

			}
			if ($request->is_exchange == '1') {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			}
			$current_now = Carbon::now();
			$financial_year = financial_year();

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $get_company_id->menu_id);
				//finance junral entry data store 
				if (in_array("22", $finace)) {
					$gl_master = DB::table('tbl_gl_master')
						->leftJoin('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
						->select('tbl_gl_master.id as cust_gl_id', 'tbl_gl_master.customer_gl', 'tbl_customer.revenu_gl')
						->where('customer_gl', '=', $request->customer_name)
						->first();

					// dd($gl_master); 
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

						//finance tbl j entery insert  
						$data6 = array(
							'journal_code' => $last_codess,
							'journal_date' => $j_e_date,
							'remark' => $request->remark,
							'currency' => $request->currency,
							'company_id' => $get_company_id->company_id,
							'total_dr' => $request->total_invoice_value,
							'total_cr' => $request->total_invoice_value,
							'entered_by' => $get_company_id->user_idss,
							'status' => 'approved',
							'route_invoice_code' => $last_code,
							'route_invoice_id' => $header,
							'transaction_source' => 'Route Invoice  ',
						);
						// dd($data6); 
						$headers = DB::table('tbl_journal_entry_header')->insertGetId($data6);

						//updated in credit tbl 
						DB::table('tbl_route_invoice_header')
							->where('id', $header)
							->update([
								'jv_id' => $headers,
								'journal_entry_code' => $last_codess,
								'journal_entry_date' => $j_e_date
							]);




						//ddddddd
						if ($request->total_invoice_value > 0) {
							$data7 = array(
								'header_id' => $headers,
								'gl_id' => $gl_master->cust_gl_id,
								'debit' => $request->total_invoice_value,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $last_code . '/' . $j_e_date . '/' . 'Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data7);
						}

						if ($request->net_total_amount > 0) {
							$totol_revenue = $request->net_total_amount + $request->total_discount;
							$data8 = array(
								'header_id' => $headers,
								'gl_id' => $gl_master->revenu_gl,
								'credit' => $totol_revenue,
								'debit' => null,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $last_code . '/' . $j_e_date . '/' . 'Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data8);
						}


						if ($request->total_vat > 0) {
							$data5 = array
							(
								'header_id' => $headers,
								'gl_id' => '99',
								'credit' => $request->total_vat,
								'debit' => null,
								'created_at' => $newDate,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $last_code . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data5);

						}

						if ($request->total_discount > 0) {
							$data6 = array
							(
								'header_id' => $headers,
								'gl_id' => '205',
								'debit' => $request->total_discount,
								'created_at' => $newDate,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $last_code . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data6);

						}



					}
				}
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "The current date is NOT within the financial year");

			}


			if ($details) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();

			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function save_direct_invoice_collection(Request $request)
	{

		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$get_company_id = DB::table('tbl_salesman')
				->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
				->select('tbl_salesman.id', 'tbl_salesman.company_id', 'tbl_company.menu_id', 'tbl_user.id as user_idss')
				->where('tbl_salesman.id', '=', $request->salesman)
				->get()->first();
			// dd($get_company_id);
			$created_by_salesman = "1";
			$customer_creditdays = DB::table('tbl_customer')
				->select('tbl_customer.credit_days')->where('tbl_customer.id', '=', $request->customer_name)->get()->first();

			if ($customer_creditdays->credit_days) {
				$current_date = date("Y-m-d");
				$date = date_create($current_date);
				if ($customer_creditdays->credit_days) {
					date_add($date, date_interval_create_from_date_string(" " . $customer_creditdays->credit_days . " days"));
					$due_date = date_format($date, "Y-m-d");
				} else {
					$due_date = date("Y-m-d");
				}

			} else {

				$due_date = date("Y-m-d");
			}

			$currentDate = Carbon::today()->toDateString();
			$result = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.id', 'tbl_route_invoice_header.total_invoice_value')->where('created_by_salesman', '=', '1')
				->where('salesman_id', '=', $request->salesman)
				->where('customer_name', '=', $request->customer_name)
				// ->whereDate('created_at', $currentDate)  
				->get()
				->sortByDesc('id')->first();

			if ($result) {
				if ((int) $result->total_invoice_value == (int) $request->total_invoice_value) {
					DB::rollback();
					return array('API_Status' => 1, 'Message' => "allredy posted.");
				}
			}

			$result = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.id')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman)->get()
				->sortByDesc('id')->first();

			if ($result == '') {

				$last_code = $request->invoice_number;
			} else {
				$getcode = $result->invoice_number;
				$last_code = ++$getcode;
			}

			$newDate = date('Y-m-d H:i:s');
			$save_data = array(
				'invoice_number' => $last_code,
				'salesman_id' => $request->salesman,
				'region_id' => $request->region,
				'subregion_id' => $request->subregion,
				'warehouse_id' => $request->warehouse,
				'invoice_date' => $newDate,
				'customer_name' => $request->customer_name,
				'route_id' => $request->route_id,
				'trading_center_id' => $request->trading_center_id,
				'remark' => $request->remark,
				'payment_type' => $request->payment_type,
				'ura_invoiceNo' => $request->fdn_no,
				'ura_antifakeCode' => $request->ura_antifakeCode,
				'ura_qrCode' => $request->ura_qrCode,
				'created_by_salesman' => $created_by_salesman,
				'total_gross' => $request->total_gross,
				'total_invoice_value' => $request->total_invoice_value,
				'currency_id' => $request->currency,
				'total_vat' => $request->total_vat,
				'footer_total' => $request->footer_total,
				'total_discount' => $request->total_discount,
				'net_total_amount' => $request->net_total_amount,
				'trip_id' => $request->trip_id,
				'created_at' => $newDate,
				"latitude" => $request->latitude,
				"longitude" => $request->longitude,
				"vat_flag" => $request->vat_flag,

			);

			$header = DB::table('tbl_route_invoice_header')->insertGetId($save_data);
			$randomId = rand(1, 2);

			sleep($randomId);


			foreach ($request['items'] as $key) {

				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_code']);
				if ($material) {
					/* 	 $alt_uom = explode(",",$material->alt_uom);
							   $key1 = array_search($key['uom_id'], $alt_uom);
							   $alt_alt_packing_size = explode(",",$material->alt_packing_size);
							   $total= $alt_alt_packing_size[$key1]*$key['quantity']; */

					$prices = DB::table('tbl_material_uom')
						->where('material_id', '=', $key['material_code'])
						->where('uom_id', '=', $key['uom_id'])
						->get()->first();

					if (!$prices) {
						DB::rollback();
						return array('Result' => [], 'API_Status' => 0, 'Message' => "material not found");
					}
					$total = (int) $prices->packing_size * (int) $key['quantity'];

					$random = rand(0, 1);

					sleep($random);


					$data2 = array(
						'header_id' => $header,
						'material_code' => $key['material_code'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'unite_price' => $key['unite_price'],
						'vat' => $key['vat'],
						'gross_total' => $key['gross_total'],
						'discount' => $key['discount'],
						'discount_id' => $key['discount_id'],
						'base_qty' => $total,
						'total' => $key['total'],
						'net_amount' => $key['net_amount'],
					);

					$stock = DB::table('tbl_route_warehouse_stock')
						->where('tbl_route_warehouse_stock.warehouse_id', '=', $request->warehouse)
						->where('tbl_route_warehouse_stock.item_id', '=', $key['material_code'])
						->where('tbl_route_warehouse_stock.route_id', '=', $request->route_id)

						->get()->all();
					/* 	DB::rollback();
											  dd($stock); */

					$count = count($stock);
					if ($count > 0) {
						if ($stock[0]->qty >= $total) {
							// reducing stock from warehouse


							$query = DB::table('tbl_route_warehouse_stock')
								->where('warehouse_id', $request->warehouse)
								->where('route_id', $request->route_id)
								->where('item_id', '=', $key['material_code']);

							$query->decrement('qty', $total);

						} else {

							DB::rollback();

							return array('API_Status' => 0, 'Message' => "Oops!!!, Stock not available please contact user." . $key['material_code']);
						}

					} else {
						DB::rollback();

						return array('API_Status' => 0, 'Message' => "Oops!!!, Stock not available please contact user." . $key['material_code']);

					}

					$details = DB::table('tbl_route_invoice_details')->insert($data2);
					$data9 = array
					(
						'invoice_number' => $last_code,
						'salesman_id' => $request->salesman,
						'region_id' => $request->region,
						'subregion_id' => $request->subregion,
						'warehouse_id' => $request->warehouse,
						'invoice_date' => $newDate,
						'customer_name' => $request->customer_name,
						'route_id' => $request->route_id,
						'trading_center_id' => $request->trading_center_id,
						'created_by_salesman' => $created_by_salesman,
						'header_id' => $header,
						'material_code' => $key['material_code'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'unite_price' => $key['unite_price'],
						'vat' => $key['vat'],
						'gross_total' => $key['gross_total'],
						'discount' => $key['discount'],
						'discount_id' => $key['discount_id'],
						'base_qty' => $total,
						'total' => $key['total'],
						'net_amount' => $key['net_amount'],
						'created_at' => $newDate,

					);
					DB::table('tbl_transaction_invoice_master')->insert($data9);
				} else {
					/* DELETING HEADER AND OUTSTANDING IF Material NOT FOUND */
					DB::table('tbl_route_invoice_header')->where('id', $header)->delete();
					DB::table('tbl_outstanding_details')->where('invoice_id', $header)->delete();

					$details = DB::table('tbl_route_invoice_details')->where('header_id', $header)->get()->first();

					if ($details) {
						DB::table('tbl_route_invoice_details')->where('header_id', $header)->delete();
						//  DB::table('tbl_transaction_invoice_master')->where('header_id',$header)->delete();
					}
					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Material Not Found");
				}

			}
			/* Collection entry */
			$final_salesman = array();
			/* 		   $get_company_id = DB::table('tbl_customer')
					   ->leftJoin('tbl_company', 'tbl_customer.company_id', '=', 'tbl_company.id')
					   ->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
					   ->select('tbl_customer.id','tbl_customer.company_id','tbl_company.menu_id','tbl_user.id as user_idss' )
					   ->where('tbl_customer.id', '=',$request->customer_id)
					   ->get()->first();
				 */
			$result = DB::table('tbl_route_collection_header')
				->select('tbl_route_collection_header.collection_number', 'tbl_route_collection_header.id')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman)->get()
				->sortByDesc('id')->first();

			if ($result == '') {

				$last_collection_code = $request->collection_number;
			} else {
				$getcode = $result->collection_number;
				$last_collection_code = ++$getcode;
			}

			$current = Carbon::now();
			// $newDate = date("d-m-Y");
			$created_by_salesman = "1";
			$newDate = date('Y-m-d H:i:s');
			$save_data = array(
				'route_id' => $request->route_id,
				'trip_id' => $request->trip_id,
				'customer_id' => $request->customer_name,
				'trading_center_id' => $request->trading_center_id,
				'salesman_id' => $request->salesman,
				'warehouse_id' => $request->warehouse,
				'collection_type' => $request->collection_type,
				'collection_number' => $last_collection_code,
				'cheque_number' => $request->cheque_no,
				'cheque_date' => $request->cheque_date,
				'bank_name' => $request->bank_name,
				'created_by_salesman' => $created_by_salesman,
				'account_number' => $request->account_no,
				'branch_name' => $request->branch_name,
				'created_at' => $newDate,
			);

			//dd($save_data);
			$collheader_id = DB::table('tbl_route_collection_header')->insertGetId($save_data);

			$data2 = array
			(
				'header_id' => $collheader_id,
				'invoice_id' => $header,
				'invoice_no' => $last_code,
				'outstanding_amt' => '0',
				'total_outstanding' => $request->paid_amount,
				'paid_amt' => $request->paid_amount,
				'created_at' => $current,
			);

			$details = DB::table('tbl_route_collection_details')->insert($data2);
			$randomId = rand(1, 2);

			$current_now = Carbon::now();
			$financial_year = financial_year();
			/* 	DB::rollback();
					   dd($financial_year); */

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $get_company_id->menu_id);
				//finance junral entry data store 
				if (in_array("22", $finace)) {
					$gl_master = DB::table('tbl_gl_master')
						->leftJoin('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
						->select('tbl_gl_master.id as cust_gl_id', 'tbl_gl_master.customer_gl', 'tbl_customer.revenu_gl')
						->where('tbl_gl_master.customer_gl', '=', $request->customer_name)
						->first();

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

						//finance tbl j entery insert  
						$data6 = array(
							'journal_code' => $last_codess,
							'journal_date' => $j_e_date,
							'remark' => $request->remark,
							'currency' => $request->currency,
							'company_id' => $get_company_id->company_id,
							'total_dr' => $request->total_invoice_value,
							'total_cr' => $request->total_invoice_value,
							'entered_by' => $get_company_id->user_idss,
							'status' => 'approved',
							'route_invoice_code' => $last_code,
							'route_invoice_id' => $header,
							'transaction_source' => 'Route Invoice  ',
						);
						// dd($data6); 
						$headers = DB::table('tbl_journal_entry_header')->insertGetId($data6);

						//updated in credit tbl 
						DB::table('tbl_route_invoice_header')
							->where('id', $header)
							->update([
								'jv_id' => $headers,
								'journal_entry_code' => $last_codess,
								'journal_entry_date' => $j_e_date
							]);




						//ddddddd
						if ($request->total_invoice_value > 0) {
							$data7 = array(
								'header_id' => $headers,
								'gl_id' => $gl_master->cust_gl_id,
								'debit' => $request->total_invoice_value,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $request->invoice_number . '/' . $j_e_date . '/' . 'Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data7);
						}

						if ($request->net_total_amount > 0) {
							$totol_revenue = $request->net_total_amount + $request->total_discount;
							$data8 = array(
								'header_id' => $headers,
								'gl_id' => $gl_master->revenu_gl,
								'credit' => $totol_revenue,
								'debit' => null,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $last_code . '/' . $j_e_date . '/' . 'Route Invoice',
							);
							DB::table('tbl_journal_entry_details')->insert($data8);
						}


						if ($request->total_vat > 0) {
							$data5 = array
							(
								'header_id' => $headers,
								'gl_id' => '99',
								'credit' => $request->total_vat,
								'debit' => null,
								'created_at' => $newDate,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $last_code . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data5);

						}

						if ($request->total_discount > 0) {
							$data6 = array
							(
								'header_id' => $headers,
								'gl_id' => '175',
								'debit' => $request->total_discount,
								'created_at' => $newDate,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $last_code . '/' . $j_e_date . '/' . 'Route Invoice',
							);

							DB::table('tbl_journal_entry_details')->insert($data6);

						}

						/* Collection Entry */

						$result = DB::table('tbl_journal_entry_header')
							->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first();

						if ($result == '') {
							$getcode = ManageCodeModel::where('id', 1)->first();
							$last_codess = $getcode->journal_code;
						} else {
							$getcode = $result->journal_code;
							$last_codess = ++$getcode;
						}

						$gl_salesman = DB::table('tbl_gl_master')
							->leftJoin('tbl_salesman', 'tbl_gl_master.gl_code', '=', 'tbl_salesman.gl_code')
							->select('tbl_gl_master.id', 'tbl_gl_master.salesman_gl')
							->where('tbl_gl_master.salesman_gl', '=', $request->salesman)->first();

						$total_debit = 0;
						$total_credit = 0;
						//finance tbl j entery insert   
						$data6 = array(
							'journal_code' => $last_codess,
							'journal_date' => $j_e_date,
							'remark' => 'null',
							'currency' => '1',
							'company_id' => $get_company_id->company_id,
							'total_dr' => $request->paid_amount,
							'total_cr' => $request->paid_amount,
							'created_at' => $current,
							'entered_by' => $get_company_id->user_idss,
							'approved_by' => null,
							'approved_date' => $j_e_date,
							'status' => 'approved',
							'transaction_code' => $last_collection_code,
							'transaction_id' => $collheader_id,
							'transaction_source' => 'Route Collection',
						);

						$jv_collection = DB::table('tbl_journal_entry_header')->insertGetId($data6);
						DB::table('tbl_route_collection_header')
							->where('id', $collheader_id)
							->update([
								'jv_id' => $jv_collection,
								'journal_entry_code' => $last_codess,
								'journal_entry_date' => $j_e_date
							]);

						$data7 = array(
							'header_id' => $jv_collection,
							'gl_id' => $gl_master->cust_gl_id,
							'credit' => $request->paid_amount,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $last_collection_code . '/' . $j_e_date . '/' . 'Route Collection',
						);
						DB::table('tbl_journal_entry_details')->insert($data7);
						$data8 = array(
							'header_id' => $jv_collection,
							'gl_id' => $gl_salesman->id,
							'debit' => $request->paid_amount,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $last_collection_code . '/' . $j_e_date . '/' . 'Route Collection',
						);

						DB::table('tbl_journal_entry_details')->insert($data8);
					}
				}
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "The current date is NOT within the financial year");

			}


			if ($details) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {

			DB::rollback();
			dd($exception);

			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			dd($exception);

			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}



	public function save_saleman_load(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			//dd($request);

			$result = DB::table('tbl_route_salesmanload_header')
				->select('tbl_route_salesmanload_header.load_number', 'tbl_route_salesmanload_header.id')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman_id)->get()
				->sortByDesc('id')->first();

			if ($result == '') {

				$last_code = $request->load_number;
			} else {
				$getcode = $result->load_number;
				$last_code = ++$getcode;
			}

			$created_by_salesman = "1";
			$current = Carbon::now();
			$newDate = date('Y-m-d H:i:s');
			$save_data = array(
				'route_id' => $request->route_id,
				'salesman_id' => $request->salesman_id,
				/* 'trip_id'             =>  $request->trip_id, */
				//'load_date'           =>  $current,
				'created_by_salesman' => $created_by_salesman,
				'load_number' => $request->load_number,
				'warehouse_id' => $request->warehouse_id,
				'currency' => $request->currency,
				'status' => "pending",
				'total_load_value' => $request->total_load_value,
				'created_at' => $newDate,

			);
			//dd($save_data);
			$header_id = DB::table('tbl_route_salesmanload_header')->insertGetId($save_data);
			$randomId = rand(1, 2);

			sleep($randomId);
			foreach ($request['Details'] as $key) {
				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_id']);
				if ($material) {
					$alt_uom = explode(",", $material->alt_uom);
					$key1 = array_search($key['uom'], $alt_uom);
					$alt_alt_packing_size = explode(",", $material->alt_packing_size);
					$total = $alt_alt_packing_size[$key1] * $key['quantity'];
					//dd($total);
					$data2 = array(
						'header_id' => $header_id,
						'material_id' => $key['material_id'],
						'uom_id' => $key['uom'],
						'quantity' => $key['quantity'],
						'price' => $key['price'],
						'total' => $key['total'],
						'base_qty' => $total,
						'created_at' => $newDate,

					);
					$random = rand(0, 1);

					sleep($random);
					$details = DB::table('tbl_route_salesmanload_details')->insert($data2);

				} else {

					DB::table('tbl_route_salesmanload_header')->where('id', $header_id)->delete();
					$details1 = DB::table('tbl_route_salesmanload_details')->where('header_id', $header_id)->get()->first();

					if ($details1) {
						DB::table('tbl_route_salesmanload_details')->where('header_id', $header_id)->delete();
					}
					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Material Not Found");


				}

			}

			if ($details) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");

				//return array('API_Status' => 1, 'Message' => "Data Inserted"); 
			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");

				// return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();

			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();

			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function update_load_status(Request $request)
	{
		$company_details = Company_details();
		$current_moving_price = null;
		$total_value = 0;
		$current = date('Y-m-d H:i:s');
		ini_set('memory_limit', '-1');

		DB::beginTransaction();
		try {
			$current = Carbon::now()->format('Y-m-d');
			if (!strcmp($request->status, "confirm")) {
				$stock_reserve = DB::table('tbl_stock_reserve')
					->where('header_id', $request->load_id)
					->get()->all();
				$login_user = DB::table('tbl_salesman')
					->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
					->select('tbl_salesman.id', 'tbl_salesman.company_id', 'tbl_company.menu_id', 'tbl_user.id as user_idss', 'tbl_company.moving_average_price')
					->where('tbl_salesman.id', '=', $request->salesman_id)
					->get()->first();


				$count_reserve = count($stock_reserve);
				if ($count_reserve > 0) {
					foreach ($stock_reserve as $key => $n) {
						$current_moving_price = 0;
						//storing data in warehouse_stock
						$material_master = DB::table('tbl_route_warehouse_stock')
							->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
							->where('route_warehouse_id', $stock_reserve[$key]->route_warehouse_id)
							->where('item_id', '=', $stock_reserve[$key]->item_id)
							->get()->all();

						$count = count($material_master);

						if ($count > 0) {
							// INCREMENTING ROUTE WAREHOUSE STOCK
							$query = DB::table('tbl_route_warehouse_stock')
								->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
								->where('route_warehouse_id', $stock_reserve[$key]->route_warehouse_id)
								->where('item_id', '=', $stock_reserve[$key]->item_id);

							$query->increment('qty', $stock_reserve[$key]->base_qty);


						} else {
							$data4 = array(
								'warehouse_id' => $stock_reserve[$key]->warehouse_id,
								'route_warehouse_id' => $stock_reserve[$key]->route_warehouse_id,
								'item_id' => $stock_reserve[$key]->item_id,
								'uom_id' => $stock_reserve[$key]->uom,
								'qty' => $stock_reserve[$key]->base_qty,
								'route_id' => $stock_reserve[$key]->route_id,
								'created_at' => $current,
							);

							DB::table('tbl_route_warehouse_stock')->insert($data4);
						}

						$moving_price = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
							->where('material_id', '=', $stock_reserve[$key]->item_id)->get()->first();

						$uom_ids = DB::table('tbl_material_master')
							->where('id', '=', $stock_reserve[$key]->item_id)
							->get()->first();


						$prices = DB::table('tbl_material_master')
							->where('id', '=', $stock_reserve[$key]->item_id)
							->get()->first();

						if (!$prices) {
							DB::rollback();
							return array('Result' => [], 'API_Status' => 0, 'Message' => "material not found");
						}




						$current_inventory = ($moving_price->inventory_value) - round($stock_reserve[$key]->base_qty * $prices->unit_price, 2);
						$current_moving_price = $moving_price->moving_average_price;

						if ($login_user->moving_average_price == '1') {
							DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
								->where('material_id', '=', $stock_reserve[$key]->item_id)
								->update(
									[
										'moving_average_price' => $moving_price->moving_average_price,
										'inventory_value' => $current_inventory,
									]
								);

							$moving_average_prices = array(
								'source' => 'Stock Request',
								'is_opening_stock' => '0',
								'warehouse_id' => $stock_reserve[$key]->warehouse_id,
								'item_id' => $stock_reserve[$key]->item_id,
								'unite' => '1',
								'qty' => $stock_reserve[$key]->base_qty,
								'current_stock' => $moving_price->qty,
								'operation' => 'decrement',
								'header_id' => $request->load_id,
								'standard_price' => $prices->unit_price,
								'last_moving_price' => $moving_price->moving_average_price,
								'current_moving_price' => $moving_price->moving_average_price,
								'last_inventory_value' => $moving_price->inventory_value,
								'current_inventory_value' => $current_inventory,
								'date' => $current,
								'created_at' => $current,
							);

							DB::table('tbl_moving_average_price')->insert($moving_average_prices);
						}
						if ($login_user->moving_average_price == '1') {
							if ($current_moving_price) {
								$current_moving_price = $current_moving_price;
							} else {
								$current_moving_price = $prices->unit_price;
							}
						} else {
							$current_moving_price = $prices->unit_price;
						}

						$total_value = $total_value + ($current_moving_price * abs($stock_reserve[$key]->base_qty));
					}

				} else {

					DB::rollback();
					return array('Result' => [], 'API_Status' => 0, 'Message' => "Load Status Already Confirmed or reversed");

				}

				/* CHECKING TRIP CODE */
				$dateANDtime = date("Y-m-d h:i:s");
				$result = DB::table('tbl_trip_code')
					->select('tbl_trip_code.*')
					->get()->sortByDesc('id')->first();

				if ($result == '') {

					$getcode = ManageCodeModel::where('id', 1)->first();
					$last_code = $getcode->trip_code;

					$data3 = array(
						'trip_code' => $last_code,
						'salesman_id' => $request->salesman_id,
						'distributor_id' => $request->distributor_id,
						'region_id' => $request->region_id,
						'subregion_id' => $request->subregion_id,
						'route_id' => $request->route_id,
						'start_time' => $dateANDtime,
						'end_time' => null,
					);
					$header_id = DB::table('tbl_trip_code')->insertGetId($data3);
					$trip_details = DB::table('tbl_trip_code')->select('id as trip_id', 'trip_code')->where('id', '=', $header_id)->get();
				} else {

					$result = DB::table('tbl_trip_code')
						->select('tbl_trip_code.*')
						->where('salesman_id', $request->salesman_id)
						->get()->sortByDesc('id')->first();

					if ($result == '') {
						$result = DB::table('tbl_trip_code')
							->select('tbl_trip_code.*')
							->get()->sortByDesc('id')->first();
						$getcode = $result->trip_code;
						$last_code = ++$getcode;

						$data3 = array(
							'trip_code' => $last_code,
							'salesman_id' => $request->salesman_id,
							'distributor_id' => $request->distributor_id,
							'region_id' => $request->region_id,
							'subregion_id' => $request->subregion_id,
							'route_id' => $request->route_id,
							'start_time' => $dateANDtime,
							'end_time' => null,
						);
						$header_id = DB::table('tbl_trip_code')->insertGetId($data3);
						$trip_details = DB::table('tbl_trip_code')->select('id as trip_id', 'trip_code')->where('id', '=', $header_id)->get();
					} else if ($result->end_time != '') {
						$result = DB::table('tbl_trip_code')
							->select('tbl_trip_code.*')
							->get()->sortByDesc('id')->first();
						$getcode = $result->trip_code;
						$last_code = ++$getcode;

						$data3 = array(
							'trip_code' => $last_code,
							'salesman_id' => $request->salesman_id,
							'distributor_id' => $request->distributor_id,
							'region_id' => $request->region_id,
							'subregion_id' => $request->subregion_id,
							'route_id' => $request->route_id,
							'start_time' => $dateANDtime,
							'end_time' => null,
						);
						$header_id = DB::table('tbl_trip_code')->insertGetId($data3);
						$trip_details = DB::table('tbl_trip_code')->select('id as trip_id', 'trip_code')->where('id', '=', $header_id)->get();
					} else {
						$trip_details = DB::table('tbl_trip_code')->select('id as trip_id', 'trip_code')->where('id', '=', $result->id)->get();
					}


				}
				/* TRIP FUNCTIONALITY IS ENDED */
			} else {
				$stock_reserve = DB::table('tbl_stock_reserve')
					->where('header_id', $request->load_id)
					->get()->all();

				foreach ($stock_reserve as $key => $n) {
					$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
						->where('material_id', '=', $stock_reserve[$key]->item_id)
						->get()->all();
					$count = count($query);
					if ($count > 0) {
						// incrementing main warehouse stock
						$query = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
							->where('material_id', '=', $stock_reserve[$key]->item_id);
						$query->increment('qty', $stock_reserve[$key]->base_qty);
					}
				}
			}

			DB::table('tbl_stock_reserve')
				->where('header_id', $request->load_id)
				->delete();

			if ($request->sign) {
				$mediaFiles = $request->sign;
				$extension = $mediaFiles->getClientOriginalExtension();
				$media_ext = $mediaFiles->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles = 'singnature-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/salesmanload_sign/', $mFiles);
			} else {
				$mFiles = null;
			}
			//dd($mediaFiles); 
			$data = DB::table('tbl_route_salesmanload_header')
				->where('id', $request->load_id)
				->update([
					'status' => $request->status,
					'trip_id' => $trip_details[0]->trip_id,
					'sign' => $mFiles
				]);

			$current_now = Carbon::now();
			$financial_year = financial_year();

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $login_user->menu_id);

				//finance junral entry data store 
				if (in_array("22", $finace)) {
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
						'remark' => "Stock Request",
						'currency' => '',
						'company_id' => $login_user->company_id,
						'total_dr' => $total_value,
						'total_cr' => $total_value,
						'created_at' => $current,
						'entered_by' => '',
						'approved_by' => '',
						'approved_date' => $j_e_date,
						'status' => 'approved',
						'transaction_code' => '',
						'transaction_id' => $request->load_id,
						'transaction_source' => 'Stock Request',

					);

					// dd($data6 ,$total_amount); 
					$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

					//updated in credit tbl 
					/* 					   DB::table('tbl_route_salesmanload_header')
											  ->where('id',$get_data->id)  
											  ->update(['jv_id'          => $header, 
											  'journal_entry_code'       => $last_codess,
											  'journal_entry_date'       => $j_e_date]);  */

					$data7 = array(
						'header_id' => $header,
						'gl_id' => '211',
						'credit' => $total_value,
						'debit' => '0',
						'created_at' => $current,
						'cost_center_id' => null,
						'is_approve' => '1',

						'post_reference' => 'Stock Request' . '/' . $j_e_date . '/' . '',
					);

					DB::table('tbl_journal_entry_details')->insert($data7);

					$data8 = array(
						'header_id' => $header,
						'gl_id' => '87',
						'credit' => '0',
						'debit' => $total_value,
						'created_at' => $current,
						'cost_center_id' => null,
						'is_approve' => '1',

						'post_reference' => 'Stock Request' . '/' . $j_e_date . '/' . '',
					);

					DB::table('tbl_journal_entry_details')->insert($data8);


					if (("$total_value") == ("$total_value")) {
						DB::commit();

						return array('Result' => $trip_details, 'API_Status' => 1, 'Message' => "Accepted Successfully");

					} else {
						DB::rollback();

						return array('Result' => [], 'API_Status' => 0, 'Message' => "The current date is NOT within the financial year");
					}

					DB::commit();

					return array('Result' => $trip_details, 'API_Status' => 0, 'Message' => "Accepted");

				} else {
					DB::commit();

					return array('Result' => $trip_details, 'API_Status' => 1, 'Message' => "Accepted");
				}
			} else {
				DB::rollback();

				return array('Result' => [], 'API_Status' => 0, 'Message' => "The current date is NOT within the financial year");


			}

			if ($data) {
				DB::commit();
				return array('Result' => $trip_details, 'API_Status' => 1, 'Message' => "status updated ");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Status Not updated");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Status Not updated");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Status Not updated");

		}

	}


	public function save_company_order(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$newDate1 = date("d-m-Y");
			$newDate = date('Y-m-d H:i:s');

			$save_data = array(
				'company_order_number' => $request->company_order_number,
				'customer_id' => $request->customer_name,
				'remark' => $request->remark,
				'distribution_type_id' => $request->distribution_type,
				'currency_id' => $request->currency,
				'order_type_id' => $request->order_type,
				'tin_no' => $request->tin_no,
				'is_deliver' => $request->is_deliver,
				'warehouse_id' => $request->warehouse,
				'total_excise' => $request->total_excise,
				'delevary_date' => $newDate1,
				'total_gross' => $request->total_gross,
				'total_vat' => $request->total_vat,
				'total_discount' => $request->total_discount,
				'net_total_amount' => $request->net_total_amount,
				'created_at' => $newDate,
				'total_order_value' => $request->total_order_value,
			);

			$header_id = DB::table('tbl_company_order_header')->insertGetId($save_data);

			foreach ($request['Item'] as $key) {
				$data2 = array(
					'header_id' => $header_id,
					'material_id' => $key['material_code'],
					'uom_id' => $key['uom'],
					'quantity' => $key['quantity'],
					'unite_price' => $key['unite_price'],
					'vat' => $key['vat'],
					'gross_total' => $key['gross_total'],
					'discount' => $key['discount'],
					'discount_id' => $key['discount_id'],
					'excise' => $key['excise'],
					'return_type_id' => $key['return_type'],
					'total' => $key['total'],
					'net_amount' => $key['net_amount'],
					'resion_id' => $key['resion'],
					'created_at' => $newDate,

				);
				$details = DB::table('tbl_company_order_detail')->insert($data2);

			}

			if ($details) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function customer_plan_detail()
	{
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_customer_visit_plan')
			->leftJoin('tbl_route', 'tbl_customer_visit_plan.route_id', '=', 'tbl_route.id')

			->select('tbl_customer_visit_plan.route_id', 'tbl_customer_visit_plan.cust_id', 'tbl_customer_visit_plan.mon', 'tbl_customer_visit_plan.tue', 'tbl_customer_visit_plan.wed', 'tbl_customer_visit_plan.thu', 'tbl_customer_visit_plan.fri', 'tbl_customer_visit_plan.sat', 'tbl_customer_visit_plan.sun')
			->where('tbl_customer_visit_plan.mon', "1" and 'tbl_customer_visit_plan.mon', "0")

			->whereBetween(DB::raw("(STR_TO_DATE(tbl_customer_visit_plan.valid_from,'%Y-%m-%d'))"), [$today, $today])->get();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Customer Plan Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Username or Password is Wrong");
		}

	}

	public function expence_type_details()
	{
		$get_data = DB::table('tbl_expense_type')
			->leftJoin('tbl_expense_category', 'tbl_expense_type.expense_category', '=', 'tbl_expense_category.id')
			->select('tbl_expense_type.id', 'tbl_expense_type.expense_code', 'tbl_expense_type.expense_name', 'tbl_expense_category.expense_category_code', 'tbl_expense_category.expense_category')
			->where('tbl_expense_type.status', '=', "active")
			->where('tbl_expense_category.id', '=', '1')
			->get();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Expense Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Details Not Found");
		}
	}


	public function expense_request(Request $request)
	{



		DB::beginTransaction();
		try {
			$created_by_salesman = "1";

			$ldate = date('Y-m-d H:i:s');

			if ($request->hasFile('image1')) {
				$mediaFiles = $request->file('image1');
				$extension = $mediaFiles->getClientOriginalExtension();
				$mFiles = 'image1-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/salesmanload_sign/', $mFiles);
			} else {
				$mFiles = null;
			}

			if ($request->hasFile('image2')) {
				$mediaFiles1 = $request->file('image2');
				$extension = $mediaFiles1->getClientOriginalExtension();
				$mFiles1 = 'image2-' . time() . '.' . $extension;
				$mediaFiles1->move(public_path() . '/images/salesmanload_sign/', $mFiles1);
			} else {
				$mFiles1 = null;
			}

			if ($request->hasFile('image3')) {
				$mediaFiles2 = $request->file('image3');
				$extension = $mediaFiles2->getClientOriginalExtension();
				$mFiles2 = 'image3-' . time() . '.' . $extension;
				$mediaFiles2->move(public_path() . '/images/salesmanload_sign/', $mFiles2);
			} else {
				$mFiles2 = null;
			}



			$result0 = DB::table('tbl_route_expenses')
				->select('tbl_route_expenses.expense_no', 'tbl_route_expenses.id')
				->where('created_by_salesman', '=', '1')
				->where('tbl_route_expenses.expense_no', $request->expense_no)
				->where('salesman_name', '=', $request->salesman_name)->get()
				->sortByDesc('id')->first();

			if (!$result0) {
				$last_code = $request->expense_no;
			} else {

				$result = DB::table('tbl_route_expenses')
					->select('tbl_route_expenses.expense_no', 'tbl_route_expenses.id')->where('created_by_salesman', '=', '1')->where('salesman_name', '=', $request->salesman_name)->get()
					->sortByDesc('id')->first();

				if ($result == '') {

					$last_code = $request->expense_no;
				} else {
					$getcode = $result->expense_no;
					$last_code = ++$getcode;
				}
			}



			$save_data = array(

				"expense_no" => $last_code,
				"salesman_name" => $request->salesman_name,
				"expense_type" => $request->expense_type,
				"longitude" => $request->longitude,
				"latitude" => $request->latitude,
				"expense_date" => $request->expense_date,
				"expense_amount" => $request->expense_amount,
				"route_id" => $request->route_id,
				"warehouse_id" => $request->warehouse_id,
				"trip_id" => $request->trip_id,
				"comment" => $request->comment,
				"created_by_salesman" => $created_by_salesman,
				"currency" => $request->currency,
				"image1" => $mFiles,
				"image2" => $mFiles1,
				"image3" => $mFiles2,
				"created_at" => $ldate,
			);

			$header = DB::table('tbl_route_expenses')

				->insertGetId($save_data);


			if ($header) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {

			DB::rollback();


			return array('API_Status' => 0, 'Message' => "something went wrong, please try again" . $exception);

		} catch (\Throwable $exception) {

			DB::rollback();


			return array('API_Status' => 0, 'Message' => "something went wrong, please try again" . $exception);

		}
	}
	public function route_expense_details()
	{

		$date = date('Y-m-d');
		$get_data = DB::table('tbl_route_expenses')
			->leftJoin('tbl_route', 'tbl_route_expenses.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_salesman', 'tbl_route_expenses.salesman_name', '=', 'tbl_salesman.id')
			->select('tbl_route_expenses.id', 'tbl_route_expenses.expense_no', 'tbl_route_expenses.expense_type', 'tbl_route_expenses.expense_amount', 'tbl_route_expenses.comment', 'tbl_route_expenses.expense_date', 'tbl_route.route_code', 'tbl_route.id as route_id', 'tbl_route.route_name', 'tbl_warehouse.warehouse_code', 'tbl_warehouse.warehouse_name', 'tbl_warehouse.id as warehouse_id', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name', 'tbl_salesman.id as saleman_id')
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_expenses.created_at,'%Y-%m-%d'))"), [$date, $date])
			->get();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Route Expense Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Expense Details Not Found");
		}
	}

	public function reason_type_good_and_bad()
	{
		$returntype = ReasonTypeModel::all();
		$r = array();
		$i = 0;
		foreach ($returntype as $value) {

			$r[$i]['id'] = $value->id;
			$r[$i]['reasion_type'] = $value->reasion_type;
			$r[$i]['return_type'] = $value->return_type;

			if ($value->return_type == '1') {
				$r[$i]['return_type_name'] = "Good Return";
			} else {
				$r[$i]['return_type_name'] = "Bad Return";
			}

			$i++;
		}

		if (!empty($r)) {
			return array('Data' => $r, 'Status' => '1', 'Message' => 'Records');
		} else {
			return $r = array('Data' => [], 'Status' => '0', 'Message' => 'No Records Found');
		}
	}

	public function save_pending_customer(Request $request)
	{
		ini_set('memory_limit', '-1');
		$current = Carbon::now();
		$ldate = date('Y-m-d H:i:s');
		$category = null;
		DB::beginTransaction();
		try {
			if ($request->image != '') {
				$mediaFiles = $request->image;
				$extension = $mediaFiles->getClientOriginalExtension();
				$media_ext = $mediaFiles->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles = 'customer-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/customer/', $mFiles);
			} else {
				$mFiles = null;
			}

			$cmp = DB::table('tbl_salesman')
				->select('tbl_salesman.company_id')
				->where('id', $request->salesman_id)
				->first();

			$cmp_id = $cmp->company_id;
			$newDate = date("d-m-Y");

			$credit_limit = null;
			$credit_days = null;
			if ($request->payment_term != 3) {
				$credit_limit = $request->credit_limit;
				$credit_days = $request->credit_days;
			}

			if (!$request->efris_category) {
				$category = null;
			} else {
				$category = $request->efris_category;
			}

			$save_data = array(
				"company_id" => $cmp_id,
				"customer_type" => "1",
				"customer_category" => $request->customer_category,
				"customer_code" => $request->customer_code,
				"customer_name" => $request->customer_name,
				"owner_name" => $request->owner_name,
				"address" => $request->address,
				"tin_no" => $request->tin_no,
				"city" => $request->city,
				"country" => $request->country,
				"efris_category" => $category,
				"email" => $request->email,
				"contact_no" => $request->contact_no,
				"language" => $request->language,
				"payment_term" => $request->payment_term,
				"credit_limit" => $credit_limit,
				"credit_days" => $credit_days,
				"latitude" => $request->latitude,
				"salesman_id" => $request->salesman_id,
				"longitude" => $request->longitude,
				"region" => $request->region,
				"sub_region" => $request->sub_region,
				"warehouse" => $request->warehouse,
				"distributor_id" => $request->distributor_id,
				"route_id" => $request->route_id,
				"trading_center_id" => $request->trading_center_id,
				"created_at" => $ldate,
				"image" => $mFiles,
				"thresold_frequency" => "10",
				"trip_id" => $request->trip_id,
				"approval_status" => "pending",
			);


			$header = DB::table('tbl_pending_customer')->insertGetId($save_data);

			if ($header) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again" . $exception);

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again" . $exception);

		}
	}


	public function update_pending_customer(Request $request)
	{
		DB::beginTransaction();
		try {
			$cmp = DB::table('tbl_salesman')
				->select('tbl_salesman.company_id')
				->where('id', $request->salesman_id)
				->get()->first();
			//dd($cmp);
			$cmp_id = $cmp->company_id;
			$newDate = date("d-m-Y");
			$lDate = date('Y-m-d H:i:s');

			$credit_limit = null;
			$credit_days = null;
			if ($request->payment_term != 3) {
				$credit_limit = $request->credit_limit;
				$credit_days = $request->credit_days;
			}

			$save_data = array(
				"company_id" => $cmp_id,
				"customer_type" => "1",
				"customer_category" => $request->customer_category,
				"customer_code" => $request->customer_code,
				"customer_name" => $request->customer_name,
				"owner_name" => $request->owner_name,
				"address" => $request->address,
				"tin_no" => $request->tin_no,
				"city" => $request->city,
				"country" => $request->country,
				"email" => $request->email,
				"contact_no" => $request->contact_no,
				"language" => $request->language,
				"payment_term" => $request->payment_term,
				"credit_limit" => $credit_limit,
				"credit_days" => $credit_days,
				"latitude" => $request->latitude,
				"salesman_id" => $request->salesman_id,
				"longitude" => $request->longitude,
				"region" => $request->region,
				"sub_region" => $request->sub_region,
				"warehouse" => $request->warehouse,
				"distributor_id" => $request->distributor_id,
				"route_id" => $request->route_id,
				"trading_center_id" => $request->trading_center_id,
				"thresold_frequency" => "10",
				"approval_status" => "pending",
				"trip_id" => $request->trip_id,
				'updated_at' => $lDate,

			);
			//dd($save_data);
			$header = DB::table('tbl_pending_customer')->where('id', $request->updated_id)->update($save_data);
			//dd($header);

			if ($header) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}


	public function updated_customer(Request $request)
	{

		//dd($request);
		$current = Carbon::now();
		DB::beginTransaction();
		try {
			if ($request->image) {
				$mediaFiles = $request->image;
				$extension = $mediaFiles->getClientOriginalExtension();
				$media_ext = $mediaFiles->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles = 'updatecustomer-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/customer_update/', $mFiles);
			} else {
				$mFiles = null;
			}


			$cmp = DB::table('tbl_salesman')
				->select('tbl_salesman.company_id')
				->where('id', $request->salesman_id)
				->first();

			$cmp_id = $cmp->company_id;

			$newDate = date("d-m-Y");
			$lDate = date('Y-m-d H:i:s');

			$credit_limit = null;
			$credit_days = null;
			if ($request->payment_term != 3) {
				$credit_limit = $request->credit_limit;
				$credit_days = $request->credit_days;
			}

			$save_data1 = array(
				"company_id" => $cmp_id,
				"customer_type" => "1",
				"customer_category" => $request->customer_category,
				"customer_code" => $request->customer_code,
				"customer_name" => $request->customer_name,
				"customer_id" => $request->customer_id,
				"owner_name" => $request->owner_name,
				"address" => $request->address,
				"tin_no" => $request->tin_no,
				"city" => $request->city,
				"country" => $request->country,
				"email" => $request->email,
				"contact_no" => $request->contact_no,
				"language" => $request->language,
				"payment_term" => $request->payment_term,
				"credit_limit" => $credit_limit,
				"credit_days" => $credit_days,
				"latitude" => $request->latitude,
				"salesman_id" => $request->salesman_id,
				"longitude" => $request->longitude,
				"region" => $request->region,
				"sub_region" => $request->sub_region,
				"warehouse" => $request->warehouse,
				"distributor_id" => $request->distributor_id,
				"route_id" => $request->route_id,
				"trading_center_id" => $request->trading_center_id,
				"thresold_frequency" => "10",
				'created_at' => $lDate,
				"image" => $mFiles,
				'updated_at' => $lDate,
				"approval_status" => "pending",
			);

			$header = DB::table('tbl_customer_updated')->insertGetId($save_data1);
			;

			if ($header) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function sales_return_save(Request $request)
	{
		ini_set('memory_limit', '-1');
		$current = Carbon::now();
		$ldate = date('Y-m-d H:i:s');
		DB::beginTransaction();
		try {
			$created_by_salesman = "1";
			/* dd($request); */
			$trading = DB::table('tbl_customer')
				->leftJoin('tbl_return_sales_header', 'tbl_customer.id', '=', 'tbl_return_sales_header.customer_id')
				->select('tbl_customer.trading_center_id', 'tbl_customer.customer_name')
				->where('tbl_customer.id', $request->customer_name)
				->get()->all();
			//$trading_id=$trading[0]->trading_center_id;

			$result = DB::table('tbl_return_sales_header')
				->select('tbl_return_sales_header.return_number', 'tbl_return_sales_header.id')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman)->get()
				->sortByDesc('id')->first();

			if ($result == '') {

				$last_code = $request->return_number;
			} else {
				$getcode = $result->return_number;
				$last_code = ++$getcode;
			}

			$newDate = date("d-m-Y");
			$save_data = array(
				'return_number' => $request->return_number,
				'salesman_id' => $request->salesman,
				'trip_id' => $request->trip_id,
				'region' => $request->region,
				'subregion' => $request->subregion,
				'warehouse_id' => $request->warehouse,
				'invoice_date' => $newDate,
				'customer_id' => $request->customer_name,
				'route_id' => $request->route_id,
				'created_at' => $ldate,
				'created_by_salesman' => $created_by_salesman,
				'trading_center_id' => $request->trading_center_id,
				'remark' => $request->remark,
				'total_gross' => $request->total_gross,
				'total_invoice_value' => $request->total_invoice_value,
				'currency' => $request->currency,
			);


			$header_id = DB::table('tbl_return_sales_header')->insertGetId($save_data);
			$randomId = rand(1, 2);

			sleep($randomId);

			foreach ($request['Item'] as $key) {
				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_id']);
				if ($material) {
					$alt_uom = explode(",", $material->alt_uom);
					$key1 = array_search($key['uom'], $alt_uom);
					$alt_alt_packing_size = explode(",", $material->alt_packing_size);
					$total = $alt_alt_packing_size[$key1] * $key['quantity'];
					//dd( $total);

					$data2 = array(
						'header_id' => $header_id,
						'material_id' => $key['material_id'],
						'uom' => $key['uom'],
						'quantity' => $key['quantity'],
						'return_type' => $key['return_type'],
						'resion' => $key['resion'],
						'unite_price' => $key['unite_price'],
						'gross_total' => $key['gross_total'],
						'total' => $key['total'],
						'base_qty' => $total
					);

					$stock = DB::table('tbl_route_warehouse_stock')
						->where('tbl_route_warehouse_stock.warehouse_id', '=', $request->warehouse)
						->where('tbl_route_warehouse_stock.item_id', '=', $key['material_id'])
						->where('tbl_route_warehouse_stock.route_id', '=', $request->route_id)
						->get()->all();
					//dd($stock);

					$count = count($stock);
					if ($count > 0) {
						// reducing stock from warehouse
						if ($key['return_type'] == 1) {
							$query = DB::table('tbl_route_warehouse_stock')
								->where('warehouse_id', $request->warehouse)
								->where('route_id', $request->route_id)
								->where('item_id', '=', $key['material_id']);

							$query->increment('qty', $total);
						} else {
							$query = DB::table('tbl_route_warehouse_stock')
								->where('warehouse_id', $request->warehouse)
								->where('route_id', $request->route_id)
								->where('item_id', '=', $key['material_id']);

							$query->increment('bad_qty', $total);
						}
					}
					$details = DB::table('tbl_return_sales_details')->insert($data2);
				} else {

					DB::table('tbl_return_sales_header')->where('id', $header_id)->delete();
					$details1 = DB::table('tbl_return_sales_details')->where('header_id', $header_id)->get()->first();

					if ($details1) {
						DB::table('tbl_return_sales_details')->where('header_id', $header_id)->delete();
					}
					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Material Not Found");

				}
			}

			if ($details) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");

				//return array('API_Status' => 1, 'Message' => "Data Inserted"); 
			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");

				// return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function country_details()
	{
		$get_data = DB::table('tbl_country')
			->select('tbl_country.id', 'tbl_country.country_name')
			->where('tbl_country.status', '=', "active")
			->get();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Country Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Country Details Not Found");
		}
	}

	public function city_details()
	{
		$get_data = DB::table('tbl_city')
			->leftJoin('tbl_country', 'tbl_city.country_id', '=', 'tbl_country.id')
			->select('tbl_city.id', 'tbl_city.city_name', 'tbl_city.country_id', 'tbl_country.country_name')
			->where('tbl_city.status', '=', "active")
			->get();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "City Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "City Details Not Found");
		}
	}

	public function customer_category_detail($customer_type)
	{
		$get_data = DB::table('tbl_customer_category')
			->select('tbl_customer_category.id', 'tbl_customer_category.customer_category_name')
			->where('tbl_customer_category.status', '=', "active")
			->where('tbl_customer_category.customer_type_id', '=', $customer_type)
			->get();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Customer Category Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Customer Category Details Not Found");
		}
	}

	public function uom_details()
	{
		$details = DB::table('tbl_unit_of_measurement')
			->select('tbl_unit_of_measurement.id as alt_uom_id', 'tbl_unit_of_measurement.unit_notation as alt_uom_name')
			->get()->all();
		if ($details != '') {
			return array('result' => $details, 'Status' => 1, 'Message' => 'Uom Details');
		} else {
			return array('Result' => [], 'Status' => 0, 'Message' => 'Uom Details Not');

		}
	}

	public function device_configuration_details()
	{
		$get_data = DB::table('tbl_device_configuration')
			->select(
				'tbl_device_configuration.id',
				'tbl_device_configuration.synchronize',
				'tbl_device_configuration.google_api_key',
				'tbl_device_configuration.gcm_notification',
				'tbl_device_configuration.printer_type',
				'tbl_device_configuration.geofence_radius',
				'tbl_device_configuration.pre_sale',
				'tbl_device_configuration.disclaimer'
			)
			->get()->all();

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Device Configuration Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Device Configuration Details Are Not Found");
		}
	}

	public function trading_center_details($salesman_id)
	{
		$route_id = explode(",", $salesman_id);
		$get_data = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();

		if ($get_data->salesman_type_id == 25) {
			$route_id = explode(",", $get_data->delivery_route);
		} else {
			$route_id = explode(",", $get_data->route_id);
		}

		$get_data = DB::table('tbl_trading_center')
			->leftJoin('tbl_route', 'tbl_route.id', '=', 'tbl_trading_center.route_id')
			->select('tbl_trading_center.id', 'tbl_trading_center.trading_center_code', 'tbl_trading_center.trading_name')
			->WhereIn('tbl_trading_center.route_id', $route_id)
			->get()->all();

		if ($get_data) {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Trading Center Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Trading Center Details Are Not Found");
		}
	}

	public function get_language_details($country_id)
	{
		$get_data = DB::table('tbl_language')
			->leftJoin('tbl_country', 'tbl_country.id', '=', 'tbl_language.country_id')
			->select(
				'tbl_language.id as language_id',
				'tbl_language.language_code as language_code',
				'tbl_language.language_name as language_name',
				'tbl_language.country_id',
				'tbl_country.country_name',
				'tbl_country.country_code'
			)
			->where('tbl_language.status', 'active')
			->where('tbl_country.id', '=', $country_id)
			->get()->all();

		if ($get_data) {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Language Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Language Details Are Not Found");
		}
	}

	public function payment_term_details()
	{
		$get_data = DB::table('tbl_payment_term')
			->select(
				'tbl_payment_term.id',
				'tbl_payment_term.payment_code as payment_code',
				'tbl_payment_term.payment_term as payment_term',
				'tbl_payment_term.condition'
			)
			->where('tbl_payment_term.condition', 'sales')
			->where('tbl_payment_term.status', 'active')
			->get()->all();

		if ($get_data) {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Payment Term Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Payment Term Details Are Not Found");
		}
	}


	public function save_route_unload(Request $request)
	{

		$company_details = Company_details();
		$current_moving_price = null;
		$total_value = 0;
		$current = date('Y-m-d H:i:s');
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$created_by_salesman = "1";
			//THIS IS FOR MAINTAIN TRIP FOR LOGOUT
			/*    $log = TripCodeModel::where('id', $request->trip_id) 
						  ->first(); */

			DB::table('tbl_trip_code')->where('salesman_id', $request->salesman_id)->where('end_time', '=', null)->update(['end_time' => date('Y-m-d H:i:s')]);

			$lDate = date('Y-m-d H:i:s');

			/*   if($log) {
				   $log->end_time = date('Y-m-d H:i:s');
				   $log->save();
				   } */

			$route_warehouse = DB::table('tbl_warehouse')
				->where('warehouse_type', '=', 2)
				->where('status', '=', 'active')
				->where('route', '=', $request->route_id)
				->get()->all();

			if (!$route_warehouse) {
				return array('API_Status' => 0, 'Message' => "Route Warehouse is not Found");
			}


			$newDate = date("H:i:s");
			$save_data = array(
				'salesman_id' => $request->salesman_id,
				'warehouse_id' => $request->warehouse_id,
				'route_id' => $request->route_id,
				'trip_id' => $request->trip_id,
				'unload_time' => $newDate,
				'created_by_salesman' => $created_by_salesman,
				'unload_code' => $request->unload_code,
				'created_at' => $lDate,

			);

			$header = DB::table('tbl_route_unload_header')->insertGetId($save_data);

			$login_user = DB::table('tbl_salesman')
				->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
				->select('tbl_salesman.id', 'tbl_salesman.company_id', 'tbl_company.menu_id', 'tbl_user.id as user_idss', 'tbl_company.moving_average_price')
				->where('tbl_salesman.id', '=', $request->salesman_id)
				->get()->first();

			//dd($alt_alt_packing_size);

			foreach ($request['items'] as $key) {
				$current_moving_price = 0;
				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_id']);
				if ($material) {
					$alt_uom = explode(",", $material->alt_uom);
					$key1 = array_search($key['uom_id'], $alt_uom);
					$alt_alt_packing_size = explode(",", $material->alt_packing_size);
					$total = $alt_alt_packing_size[$key1] * $key['quantity'];
					$total1 = $alt_alt_packing_size[$key1] * $key['availble_quantity'];

					$data2 = array(
						'header_id' => $header,
						'material_id' => $key['material_id'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'available_qty' => $key['availble_quantity'],
						'unite_price' => $key['unit_price'],
						'total' => $key['total'],
						'base_qty' => $total,
						'available_base_qty' => $total1,
						'created_at' => $lDate,

					);


					$material_master = DB::table('tbl_route_warehouse_stock')
						->where('warehouse_id', $request->warehouse_id)
						->where('route_warehouse_id', $route_warehouse[0]->id)
						->where('item_id', '=', $key['material_id'])
						->get()->all();

					$count = count($material_master);
					if ($count > 0) {
						// reducing from 1st warehouse
						$query = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $request->warehouse_id)
							->where('material_id', '=', $key['material_id']);
						$query->increment('qty', $key['availble_quantity']);

						$moving_price = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', $request->warehouse_id)
							->where('material_id', '=', $key['material_id'])->get()->first();

						$prices = DB::table('tbl_material_master')
							->where('id', '=', $key['material_id'])
							->get()->first();

						if (!$prices) {
							DB::rollback();
							return array('Result' => [], 'API_Status' => 0, 'Message' => "material not found");
						}

						$current_inventory = ($moving_price->inventory_value) + round($key['availble_quantity'] * $prices->unit_price, 2);
						$current_moving_price = $moving_price->moving_average_price;

						if ($login_user->moving_average_price == '1') {

							DB::table('tbl_warehouse_stock')
								->where('warehouse_id', $request->warehouse_id)
								->where('material_id', '=', $key['material_id'])
								->update(
									[
										'moving_average_price' => $moving_price->moving_average_price,
										'inventory_value' => $current_inventory,
									]
								);

							$moving_average_prices = array(

								'source' => 'SalesmanUnload',
								'is_opening_stock' => '0',
								'warehouse_id' => $request->warehouse_id,
								'item_id' => $key['material_id'],
								'unite' => $key['uom_id'],
								'qty' => $key['availble_quantity'],
								'current_stock' => $moving_price->qty,
								'operation' => 'decrement',
								'header_id' => $header,
								'standard_price' => $prices->unit_price,
								'last_moving_price' => $moving_price->moving_average_price,
								'current_moving_price' => $moving_price->moving_average_price,
								'last_inventory_value' => $moving_price->inventory_value,
								'current_inventory_value' => $current_inventory,
								'date' => $current,
								'created_at' => $current,

							);

							DB::table('tbl_moving_average_price')->insert($moving_average_prices);
						}
					}



					$details = DB::table('tbl_route_unload_details')->insert($data2);
				} else {

					DB::table('tbl_route_unload_header')->where('id', $header)->delete();


					$details1 = DB::table('tbl_route_unload_details')->where('header_id', $header)->get()->first();

					if ($details) {
						DB::table('tbl_route_unload_details')->where('header_id', $header)->delete();
					}
					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Material Not Found");
				}

				if ($login_user->moving_average_price == '1') {
					if ($current_moving_price) {
						$current_moving_price = $current_moving_price;
					} else {
						$current_moving_price = $prices->unit_price;
					}
				} else {
					$current_moving_price = $prices->unit_price;
				}

				$total_value = $total_value + ($current_moving_price * abs($key['availble_quantity']));

			}

			foreach ($request['stock_variance'] as $key) {

				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_id']);
				if ($material) {
					$alt_uom = explode(",", $material->alt_uom);
					$key1 = array_search($key['uom_id'], $alt_uom);
					$alt_alt_packing_size = explode(",", $material->alt_packing_size);
					$total = $alt_alt_packing_size[$key1] * $key['quantity'];


					$data3 = array(
						'header_id' => $header,
						'material_id' => $key['material_id'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'base_qty' => $total,
					);

					DB::table('tbl_stock_variance')->insert($data3);
				}
			}
			foreach ($request['return_stock'] as $key) {

				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_id']);
				if ($material) {
					$alt_uom = explode(",", $material->alt_uom);
					$key1 = array_search($key['uom_id'], $alt_uom);
					$alt_alt_packing_size = explode(",", $material->alt_packing_size);
					$total = $alt_alt_packing_size[$key1] * $key['quantity'];


					$data4 = array(
						'header_id' => $header,
						'material_id' => $key['material_id'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'return_type' => $key['return_type'],
						'return_reason' => $key['return_reason'],
						'base_qty' => $total,
					);


					$details = DB::table('tbl_unload_return_stock')->insert($data4);

				}

			}



			DB::table('tbl_route_warehouse_stock')
				->where('route_id', '=', $request->route_id)
				->delete();




			$current_now = Carbon::now();
			$financial_year = financial_year();

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $login_user->menu_id);

				//finance junral entry data store 
				if (in_array("22", $finace)) {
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
						'remark' => "Route Unload",
						'currency' => '',
						'company_id' => $login_user->company_id,
						'total_dr' => $total_value,
						'total_cr' => $total_value,
						'created_at' => $current,
						'entered_by' => '',
						'approved_by' => '',
						'approved_date' => $j_e_date,
						'status' => 'approved',
						'transaction_code' => '',
						'transaction_id' => $header,
						'transaction_source' => 'Route Unload',

					);
					// dd($data6 ,$total_amount); 
					$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

					//updated in credit tbl 
/* 					   DB::table('tbl_route_salesmanload_header')
					->where('id',$get_data->id)  
					->update(['jv_id'          => $header, 
					'journal_entry_code'       => $last_codess,
					'journal_entry_date'       => $j_e_date]);  */

					$data7 = array(
						'header_id' => $header,
						'gl_id' => '211',
						'credit' => '0',
						'debit' => $total_value,
						'created_at' => $current,
						'cost_center_id' => null,
						'is_approve' => '1',

						'post_reference' => 'Stock Unload' . '/' . $j_e_date . '/' . '',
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

						'post_reference' => 'Stock Unload' . '/' . $j_e_date . '/' . '',
					);

					DB::table('tbl_journal_entry_details')->insert($data8);


					if (("$total_value") == ("$total_value")) {
						DB::commit();

						return array('API_Status' => 1, 'Message' => "unload successfully");

					} else {
						DB::rollback();

						return array('API_Status' => 0, 'Message' => "salesman Unload not save because Debit and Credit value is not same!");
					}

					DB::commit();

					return array('API_Status' => 0, 'Message' => "unload successfully");

				} else {
					DB::commit();

					return array('API_Status' => 0, 'Message' => "unload successfully");
				}
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "The current date is NOT within the financial year");


			}


		} catch (\Exception $exception) {
			DB::rollback();
			dd($exception);
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			dd($exception);
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	//Merchandising

	public function shelf_display_details($route_id)
	{
		$get_data = DB::select('SELECT t2.id,
			 t1.id,
			 t1.name,
			 t1.valid_from,
			 t1.valid_to,
			 t1.height,
			 t1.width,
			 t1.depth,
			 t1.capacity,
			 t3.region_name,
			 t4.sub_region_name,
			 t1.customer
			 FROM tbl_shelf_display as t1
			 LEFT JOIN tbl_customer as t2 ON find_in_set(t2.id, t1.customer)
			 LEFT JOIN tbl_region as t3 ON find_in_set(t3.id, t1.region)
			 LEFT JOIN tbl_sub_region as t4 ON find_in_set(t4.id, t1.sub_region)
			 where t2.route_id=' . $route_id . ' AND  t1.status="active"
			 GROUP by t1.id');
		// dd($get_data);

		if ($get_data != '') {
			return array('Result' => $get_data, 'Status' => 1, 'Message' => "Data Found");
		} else {
			return array('Result' => $get_data, 'Status' => 0, 'Message' => "Data Not Found");
		}

	}


	public function planogram_details($route_id)
	{
		$get_data = DB::select('SELECT t2.id,
			 t1.id,
			 t1.planogram_name,
			 t3.name as shelf_dispaly_name,
			 t1.valid_from,
			 t1.valid_to,
			 t4.region_name,
			 t5.sub_region_name,
			 t1.planogram_image1,
			 t1.planogram_image2,
			 t1.customer
			 FROM tbl_planogram as t1
			 LEFT JOIN tbl_customer as t2 ON find_in_set(t2.id, t1.customer)
			 LEFT JOIN tbl_shelf_display as t3 ON find_in_set(t3.id, t1.shelf_display_name)
			 LEFT JOIN tbl_region as t4 ON find_in_set(t4.id, t1.region)
			 LEFT JOIN tbl_sub_region as t5 ON find_in_set(t5.id, t1.sub_region)
			 where t2.route_id=' . $route_id . ' AND  t1.status="active"
			 GROUP by t1.id');
		// dd($get_data);

		if ($get_data != '') {
			return array('Result' => $get_data, 'Status' => 1, 'Message' => "Data Found");
		} else {
			return array('Result' => $get_data, 'Status' => 0, 'Message' => "Data Not Found");
		}

	}



	public function asset_tracking_details($route_id)
	{
		$get_data = DB::table('tbl_asset_tracking as t1')
			->select(
				't1.id',
				't1.asset_code',
				't1.asset_name',
				't1.asset_type',
				't1.asset_barcode',
				't1.serial_no',
				't1.image',
				't1.longitude',
				't1.latitude',
				't1.valid_from',
				't1.valid_to',
				't3.region_name',
				't4.sub_region_name',
				't1.route',
				't1.customer',
			)
			->leftjoin('tbl_customer as t2', 't2.id', '=', 't1.customer')
			->leftjoin('tbl_region as t3', 't3.id', '=', 't1.region')
			->leftjoin('tbl_sub_region as t4', 't4.id', '=', 't1.sub_region')
			->leftjoin('tbl_route as t5', 't5.id', '=', 't1.route')
			->where('t1.route', $route_id)
			->where('t1.status', '=', "active")
			->get();

		if ($get_data != '') {
			return array('Rresult' => $get_data, 'Status' => 1, 'Message' => "Data Found");
		} else {
			return array('Result' => [], 'Status' => 0, 'Message' => "Data Not Found");
		}


	}




	public function save_route_order(Request $request)
	{

		ini_set('memory_limit', '-1');
		/*  $trading = DB::table('tbl_customer') 
			 ->leftJoin('tbl_return_sales_header','tbl_customer.id','=', 'tbl_return_sales_header.customer_name') 
			 ->select('tbl_customer.trading_center_id','tbl_customer.customer_name') 
			  ->where('tbl_customer.id', $request->customer_name) 
			  ->get()->all();  */
		$created_by_salesman = "1";

		$result = DB::table('tbl_route_order_header')
			->select('tbl_route_order_header.*')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman_id)->get()
			->sortByDesc('id')->first();

		if ($result == '') {

			$last_code = $request->order_number;
		} else {
			$getcode = $result->order_number;
			$last_code = ++$getcode;
		}

		$salesman = DB::table('tbl_salesman')
			->select('tbl_salesman.id as salesman_id', 'tbl_salesman.route_id', 'tbl_route.region_id', 'tbl_route.sub_region_id')
			->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
			->where('tbl_salesman.id', '=', $request->salesman_id)
			->get();

		$ldate = date('Y-m-d H:i:s');
		DB::beginTransaction();
		try {
			$route_delivery_date = date("Y-m-d", strtotime($request->route_delivery_date));
			$order_date = date("Y-m-d", strtotime($request->order_date));
			$save_data = array(
				'order_number' => $last_code,
				'salesman_id' => $request->salesman_id,
				'trip_id' => $request->trip_id,
				'warehouse_id' => $request->warehouse_id,
				'order_date' => $order_date,
				'customer_id' => $request->customer_id,
				'route_id' => $request->route_id,
				'region_id' => $salesman[0]->region_id,
				'subregion_id' => $salesman[0]->sub_region_id,
				'trading_center_id' => $request->trading_center_id,
				'remark' => $request->remark,
				'currency_id' => $request->currency_id,
				'total_gross' => $request->total_gross,
				'footer_total' => $request->footer_total,
				'created_by_salesman' => $created_by_salesman,
				'total_vat' => $request->total_vat,
				'net_total_amount' => $request->net_total_amount,
				'total_discount' => $request->total_discount,
				'total_invoice_value' => $request->total_invioce_value,
				'created_at' => $ldate,
				'is_deliver' => $request->is_deliver,
				'route_delivery_date' => $route_delivery_date,
				'order_type_id' => 1,
				'vat_flag' => $request->vat_flag,
			);

			$header_id = DB::table('tbl_route_order_header')->insertGetId($save_data);

			$total_unit_price = 0;
			$total_vat = 0;
			$total_net = 0;
			$total_discount = 0;
			$total_basic = 0;
			$h_total_discount = 0;
			$h_total_net = 0;
			$h_total_vat = 0;
			$h_total = 0;
			$h_total_footer = 0;
			$h_total_gross = 0;
			foreach ($request['Item'] as $key) {
				//  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_id']);
				$material = DB::table('tbl_material_master')
					->select('tbl_material_uom.uom_id as uom', 'tbl_material_uom.packing_size as packing_size')
					->leftJoin('tbl_material_uom', 'tbl_material_master.id', '=', 'tbl_material_uom.material_id')
					->where('tbl_material_master.id', $key['material_id'])
					->get()
					->toArray();

				if ($material) {
					$total_unit_price = $key['unite_price'] * $key['quantity'];
					if ($request->vat_flag == '1') {
						$total_basic = round($total_unit_price, 2);
						$total_vat = round(($total_unit_price * 18 / 100), 2);
					} else {
						$total_basic = round($total_unit_price, 2);
						$total_vat = 0;
					}


					$total_net = round($total_basic - $key['discount'], 2);
					$h_total_gross += $total_basic;
					$h_total_discount += round($key['discount'], 2);
					$h_total_net += $total_net;
					$h_total_vat += $total_vat;
					$h_total += $total_unit_price;
					$h_total_footer += $total_unit_price;
					//dd($total_unit_price,$total_basic,$total_vat ,$total_net);

					//  $alt_uom = explode(",",$material->alt_uom);
					//  $key1 = array_search($key['uom_id'], $alt_uom);
					//  $alt_alt_packing_size = explode(",",$material->alt_packing_size);
					//  $total= $alt_alt_packing_size[$key1]*$key['quantity'];


					foreach ($material as $materialItem) {
						if ($materialItem->uom == $key['uom_id']) {
							$alt_packing_size = $materialItem->packing_size;
							$total = $alt_packing_size * $key['quantity'];
						}
					}

					if ($key['quantity'] < 1) {

						DB::rollback();

						return array('API_Status' => 0, 'Message' => " 0 Quantity Should Not Allow ");

					}
					$save_data2 = array(
						'material_id' => $key['material_id'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'base_qty' => $total,
						'header_id' => $header_id,
						'unite_price' => $key['unite_price'],
						'gross_total' => $total_basic,
						'vat' => $total_vat,
						'net_amount' => $total_net,
						'discount' => $key['discount'],
						'discount_id' => $key['discount_id'],
						'total' => $total_unit_price,
						'created_at' => $ldate,
					);

					$data2 = array(
						'material_id' => $key['material_id'],
						'uom_id' => $key['uom_id'],
						'quantity' => $key['quantity'],
						'base_qty' => $total,
						'header_id' => $header_id,
						'unite_price' => $key['unite_price'],
						'gross_total' => $total_basic,
						'vat' => $total_vat,
						'net_amount' => $total_net,
						'discount' => $key['discount'],
						'discount_id' => $key['discount_id'],
						'total' => $total_unit_price,
						'created_at' => $ldate,
						'count' => 1,
					);

					//  dd($save_data2);  
					DB::table('tbl_order_details_histories')->insert($data2);
					$details = DB::table('tbl_route_order_details')->insert($save_data2);

				} else {


					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Material Not Found");
				}

			}
			$total_gross = 0;
			$final_total_gross = 0;
			$final_total_gross = round($h_total_footer, 2);
			$total_gross = $h_total_net + $h_total_vat;
			DB::table('tbl_route_order_header')
				->where('id', $header_id)
				->update([
					'total_gross' => $h_total_gross,
					'total_vat' => $h_total_vat,
					'total_discount' => $h_total_discount,
					'total_invoice_value' => $total_gross,
					'footer_total' => $h_total_footer,
					'net_total_amount' => $h_total_net
				]);
			if ($details) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			dd($exception);
			//return redirect(route('route_delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again." . $exception);
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again" . $exception);

		} catch (\Throwable $exception) {
			dd($exception);

			DB::rollback();
			//return redirect(route('route_delivery_list'))->with('alertMessage', "Oops!!!, something went wrong, please try again.");
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again" . $exception);

		}

		/*   if($details)
				 {
				  return array('API_Status' => 1, 'Message' => "Data Inserted"); 
				 }
				 else
				 { 
				  return array('API_Status' => 0, 'Message' => "Data Not Inserted");
				 }   */
	}

	public function delivery_details()
	{
		$fields = array();
		$return_data1 = array();

		$get_data = DB::table('tbl_route_delivery_header as rd')
			->select(
				'rd.id',
				'rd.route_delivery_number',
				'rd.salesman_id',
				'rd.warehouse_id',
				'rd.order_date',
				'rd.customer_id',
				'rd.route_id',
				'rd.region_id',
				'rd.subregion_id',
				'rd.trading_center_id',
				'rd.currency_id',
				'rd.total_gross',
				'rd.total_vat',
				'rd.net_total_amount',
				'rd.total_discount',
				'rd.total_order_value',
				'rd.order_type',
				'rd.order_number',
				'rd.status',
				'rd.load_status',

			)
			->where('status', 'approved')
			->where('load_status', 'Load Created')
			->get();
		if ($get_data != '') {

			foreach ($get_data as $key => $details) {

				if ($get_data[$key]->status = 'approved') {

					$return_data1[$key]['id'] = $get_data[$key]->id;
					$return_data1[$key]['route_delivery_number'] = $get_data[$key]->route_delivery_number;
					$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
					$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
					$return_data1[$key]['order_date'] = $get_data[$key]->order_date;
					$return_data1[$key]['customer_id'] = $get_data[$key]->customer_id;
					$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
					$return_data1[$key]['region_id'] = $get_data[$key]->region_id;
					$return_data1[$key]['subregion_id'] = $get_data[$key]->subregion_id;
					$return_data1[$key]['trading_center_id '] = $get_data[$key]->trading_center_id;
					$return_data1[$key]['currency_id'] = $get_data[$key]->currency_id;
					$return_data1[$key]['total_gross'] = $get_data[$key]->total_gross;
					$return_data1[$key]['total_vat'] = $get_data[$key]->total_vat;
					$return_data1[$key]['net_total_amount'] = $get_data[$key]->net_total_amount;
					$return_data1[$key]['total_discount'] = $get_data[$key]->total_discount;
					$return_data1[$key]['total_order_value'] = $get_data[$key]->total_order_value;
					$return_data1[$key]['order_type'] = $get_data[$key]->order_type;
					$return_data1[$key]['order_number'] = $get_data[$key]->order_number;
					$return_data1[$key]['load_status'] = $get_data[$key]->load_status;
					$return_data1[$key]['status'] = ucfirst($get_data[$key]->status);

					$get_material_data = DB::table('tbl_route_delivery_details')->where('header_id', $get_data[$key]->id)
						->get();
					//dd($get_material_data);

					if ($get_material_data != '') {

						foreach ($get_material_data as $key1 => $load_details1) {

							$fields[$key1] =
								array( //this array must be created dynamic 
									'material_id' => $get_material_data[$key1]->material_id,
									'uom_id' => $get_material_data[$key1]->uom_id,
									'quantity' => $get_material_data[$key1]->quantity,
									'header_id' => $get_material_data[$key1]->header_id,
									'unite_price' => $get_material_data[$key1]->unite_price,
									'gross_total' => $get_material_data[$key1]->gross_total,
									'vat' => $get_material_data[$key1]->vat,
									'net_amount' => $get_material_data[$key1]->net_amount,
									'discount' => $get_material_data[$key1]->discount,
									'discount_id' => $get_material_data[$key1]->discount_id,
									'total' => $get_material_data[$key1]->total,
									'base_qty' => $get_material_data[$key1]->base_qty,

								);
						}
					}

					$return_data1[$key]['material'] = $fields;
					$fields = array();

				}
			}
		}
		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Route Delivery Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Delivery Details NOt Found");
		}
	}

	public function save_route_exchange(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$details2 = "";
			$ldate = date('Y-m-d H:i:s');
			$save_data = array(
				'exchange_number' => $request->exchange_number,
				'exchange_date' => $request->exchange_date,
				'exchange_amount' => $request->exchange_amount,
				'customer_id' => $request->customer_id,
				'salesman_id' => $request->salesman_id,
				'warehouse_id' => $request->warehouse_id,
				'route_id' => $request->route_id,
				'invoice_code' => $request->invoice_code,
				'return_code' => $request->return_code,
				'amount' => $request->amount,
				'trip_id' => $request->trip_id,
				'created_at' => $ldate,
			);

			$header_id = DB::table('tbl_route_exchange_header')->insertGetId($save_data);

			/* 	 foreach($request['Invoice'] as $key)
					  {
						  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($key['material_id']);
						  
								if($material){   
										$alt_uom = explode(",",$material->alt_uom);
										$key1 = array_search($key['uom_id'], $alt_uom);
										$alt_alt_packing_size = explode(",",$material->alt_packing_size);
										$total= $alt_alt_packing_size[$key1]*$key['quantity'];
									   
										  $save_data2=array(
										  'material_id'          =>$key['material_id'],
										  'uom_id'               =>$key['uom_id'],
										  'quantity'             =>$key['quantity'],
										  'base_qty'             =>$total,
										  'amount'               =>$key['amount'],
										  'header_id'            =>$header_id,
										  'total_amount'         =>$key['total_amount'],
										  /* 'unite_price'          =>$key['amount'], */
			/*  'vat'                  =>$key['vat'], */
			/*  'discount'             =>$key['discount'],
								  'discount_id'          =>$key['discount_id'],
								  'net_amount'           =>$key['net_amount'],
								  'gross_total'          =>$key['gross_total'], 
								  'created_at'           =>$ldate,
								  );
								 
								 $details1= DB::table('tbl_route_exchange_invoice_details')->insert($save_data2);  
						}else{
							
							  DB::table('tbl_route_exchange_header')->where('id',$header_id)->delete(); 
						   
							  
							  $details= DB::table('tbl_route_exchange_invoice_details')->where('header_id',$header_id)->get()->first();
							  
							  if($details)
							  {
								 DB::table('tbl_route_exchange_invoice_details')->where('header_id',$header_id)->delete();
							  }
							  return array('API_Status' => 0, 'Message' => "Material Not Found"); 

						}						 
			  } */

			if ($header_id) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			dd($exception);
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			dd($exception);
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}


	public function route_exchange_details()
	{
		$fields = array();
		$return_data1 = array();

		$get_data = DB::table('tbl_route_exchange_header as rd')
			->leftJoin('tbl_customer', 'rd.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_salesman', 'rd.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_warehouse', 'rd.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_route', 'rd.route_id', '=', 'tbl_route.id')
			->select(
				'rd.id',
				'rd.exchange_number',
				'rd.exchange_date',
				'rd.exchange_amount',
				'rd.customer_id',
				'tbl_customer.customer_name',
				'rd.salesman_id',
				'tbl_salesman.salesman_name',
				'rd.warehouse_id',
				'tbl_warehouse.warehouse_name',
				'rd.route_id',
				'rd.invoice_code',
				'rd.return_code',
				'rd.amount',
			)
			->get();

		if ($get_data != '') {

			foreach ($get_data as $key => $details) {

				$return_data1[$key]['id'] = $get_data[$key]->id;
				$return_data1[$key]['exchange_number'] = $get_data[$key]->exchange_number;
				$return_data1[$key]['exchange_date'] = $get_data[$key]->exchange_date;
				$return_data1[$key]['exchange_amount'] = $get_data[$key]->exchange_amount;
				$return_data1[$key]['customer'] = $get_data[$key]->customer_name;
				$return_data1[$key]['customer_id'] = $get_data[$key]->customer_id;
				$return_data1[$key]['salesman'] = $get_data[$key]->salesman_name;
				$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
				$return_data1[$key]['warehouse'] = $get_data[$key]->warehouse_name;
				$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['invoice_code'] = $get_data[$key]->invoice_code;
				$return_data1[$key]['return_code'] = $get_data[$key]->return_code;
				$return_data1[$key]['amount'] = $get_data[$key]->amount;


				$get_material_data = DB::table('tbl_route_exchange_invoice_details as exchange_invoice')
					->leftJoin('tbl_material_master', 'exchange_invoice.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'exchange_invoice.uom_id', '=', 'tbl_unit_of_measurement.id')
					->get();

				if ($get_material_data != '') {
					foreach ($get_material_data as $key1 => $load_details1) {

						$fields[$key1] =
							array( //this array must be created dynamic 
								'material_id' => $get_material_data[$key1]->material_id,
								'material' => $get_material_data[$key1]->material_name,
								'uom_id' => $get_material_data[$key1]->uom_id,
								'uom' => $get_material_data[$key1]->unit_notation,
								'quantity' => $get_material_data[$key1]->quantity,
								'header_id' => $get_material_data[$key1]->header_id,
								'amount' => $get_material_data[$key1]->amount,
								'total_amount' => $get_material_data[$key1]->total_amount,
							);

					}
				}

				$material_data = DB::table('tbl_route_exchange_return_details as exchange_return')
					->leftJoin('tbl_material_master', 'exchange_return.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'exchange_return.uom_id', '=', 'tbl_unit_of_measurement.id')
					->leftJoin('tbl_reason_type', 'exchange_return.return_reason_id', '=', 'tbl_reason_type.id')
					->get();

				if ($material_data != '') {
					foreach ($material_data as $key2 => $load_details1) {

						$fields2[$key2] =
							array( //this array must be created dynamic 
								'material_id' => $material_data[$key2]->material_id,
								'material' => $material_data[$key2]->material_name,
								'uom_id' => $material_data[$key2]->uom_id,
								'uom' => $material_data[$key2]->unit_notation,
								'quantity' => $material_data[$key2]->quantity,
								'header_id' => $material_data[$key2]->header_id,
								'amount' => $material_data[$key2]->amount,
								'total_amount' => $material_data[$key2]->total_amount,
								'return_type_id' => $material_data[$key2]->return_type_id,
								'return_reason_id' => $material_data[$key2]->return_reason_id,
								'reasion_type' => $material_data[$key2]->reasion_type,
							);
					}
				}

				$return_data1[$key]['return'] = $fields2;
				$return_data1[$key]['invoice'] = $fields;

				$fields = array();


			}
		}
		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Route Exchange Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => " Details NOt Found");
		}
	}


	public function save_outstanding(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$ldate = date('Y-m-d H:i:s');
			$save_data = array(
				'salesman_id' => $request->salesman_id,
				'trip_id' => $request->trip_id,
				'customer_id' => $request->customer_id,
				'region' => $request->region,
				'subregion' => $request->subregion,
				'warehouse_id' => $request->warehouse_id,
				'route_id' => $request->route_id,
				'amount_paid' => $request->amount_paid,
				'amount_outsatnding' => $request->amount_outsatnding,
				'total_invoice_amount' => $request->total_invoice_amount,
				'due_date' => $request->due_date,
				'created_at' => $ldate
			);

			$details = DB::table('tbl_outstanding_details')->insertGetId($save_data);
			if ($details != '') {
				DB::commit();
				return array('API_status' => 1, 'Message' => 'Data Inserted');
			} else {
				DB::rollback();
				return array('Result' => [], 'API_status' => 0, 'Message' => 'Data Not Inserted');
			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}
	public function route_collection_save(Request $request)
	{

		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			// dd($request); 
			$final_salesman = array();
			$get_company_id = DB::table('tbl_customer')
				->leftJoin('tbl_company', 'tbl_customer.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
				->select('tbl_customer.id', 'tbl_customer.company_id', 'tbl_company.menu_id', 'tbl_user.id as user_idss')
				->where('tbl_customer.id', '=', $request->customer_id)
				->get()->first();

			$result = DB::table('tbl_route_collection_header')
				->select('tbl_route_collection_header.collection_number', 'tbl_route_collection_header.id')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman_id)->get()
				->sortByDesc('id')->first();

			if ($result == '') {

				$last_code = $request->collection_number;
			} else {
				$getcode = $result->collection_number;
				$last_code = ++$getcode;
			}

			/*   dd($get_company_id); */
			$current = Carbon::now();
			// $newDate = date("d-m-Y");
			$created_by_salesman = "1";
			$newDate = date('Y-m-d H:i:s');

			$save_data = array(
				'route_id' => $request->route_id,
				'trip_id' => $request->trip_id,
				'customer_id' => $request->customer_id,
				'trading_center_id' => $request->trading_center_id,
				'salesman_id' => $request->salesman_id,
				'warehouse_id' => $request->warehouse_id,
				'collection_type' => $request->collection_type,
				'collection_number' => $last_code,
				'cheque_number' => $request->cheque_no,
				'cheque_date' => $request->cheque_date,
				'bank_name' => $request->bank_name,
				'created_by_salesman' => $created_by_salesman,
				'account_number' => $request->account_no,
				'branch_name' => $request->branch_name,
				'created_at' => $newDate,
			);
			//dd($save_data);
			$header_id = DB::table('tbl_route_collection_header')->insertGetId($save_data);
			$randomId = rand(1, 2);

			sleep($randomId);
			foreach ($request['Item'] as $key => $n) {
				$inv = DB::table('tbl_route_invoice_header')->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.salesman_id', 'tbl_route_invoice_header.invoice_number')->where('invoice_number', $request['Item'][$key]['invoice_number'])->get()->first();

				$data = OutstandingDetailsModels::where('invoice_id', $inv->id)->get()->first();
				$random = rand(0, 1);

				sleep($random);
				if ($data) {
					if ($request['Item'][$key]['paid_amount'] != 0) {
						$total_outstanding_amount = DB::table('tbl_outstanding_details')
							->where('tbl_outstanding_details.invoice_id', '=', $inv->id)
							->get();
						if (count($total_outstanding_amount) > 0) {
							$total_outstanding = $total_outstanding_amount[0]->total_invoice_amount;
						}
						$data->increment('amount_paid', $request['Item'][$key]['paid_amount']);
						$data->decrement('amount_outsatnding', $request['Item'][$key]['paid_amount']);
						$data->save();
						$s = $data->amount_outsatnding;
						$data2 = array
						(
							'header_id' => $header_id,
							'invoice_id' => $inv->id,
							'invoice_no' => $request['Item'][$key]['invoice_number'],
							'outstanding_amt' => $s,
							'total_outstanding' => $total_outstanding,
							'paid_amt' => $request['Item'][$key]['paid_amount'],
							'created_at' => $current,
						);

						if ($s < 1) {
							OutstandingDetailsModels::find($data->id)->delete();
						}

						if (isset($final_salesman['amounts'][$inv->salesman_id])) {
							$final_salesman['saelsmanid'][$inv->salesman_id] = $inv->salesman_id;
							$final_salesman['amounts'][$inv->salesman_id] = $final_salesman['amounts'][$inv->salesman_id] + $request['Item'][$key]['paid_amount'];
						} else {
							$final_salesman['saelsmanid'][$inv->salesman_id] = $inv->salesman_id;
							$final_salesman['amounts'][$inv->salesman_id] = $request['Item'][$key]['paid_amount'];
						}

					}
					// dd($data2);
					$details = DB::table('tbl_route_collection_details')->insert($data2);
				} else {

					DB::table('tbl_route_collection_header')->where('id', $header_id)->delete();
					return array('Result' => [], 'API_Status' => 0, 'Message' => "This Outstanding is not found");
				}


			}

			$current_now = Carbon::now();
			$financial_year = financial_year();

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $get_company_id->menu_id);

				//finance junral entry data store 
				if (in_array("22", $finace)) {

					$gl_master = DB::table('tbl_gl_master')
						->leftJoin('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
						->select('tbl_gl_master.id', 'tbl_gl_master.customer_gl', 'tbl_customer.revenu_gl')
						->where('customer_gl', '=', $request->customer_id)
						->first();
					// dd($gl_master);
					//gl master customer id get in data insert 
					if ($gl_master != '') {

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

						//get paid amount 
						$total_invoic_amount = 0;

						foreach ($request['Item'] as $key => $n) {
							$total_invoic_amount += $request['Item'][$key]['paid_amount'];

						}

						// dd($total_invoic_amount);
						$total_debit = 0;
						$total_credit = 0;
						//finance tbl j entery insert   
						$data6 = array(
							'journal_code' => $last_codess,
							'journal_date' => $j_e_date,
							'remark' => 'null',
							'currency' => '1',
							'company_id' => $get_company_id->company_id,
							'total_dr' => $total_invoic_amount,
							'total_cr' => $total_invoic_amount,
							'created_at' => $current,
							'entered_by' => $get_company_id->user_idss,
							'approved_by' => null,
							'approved_date' => $j_e_date,
							'status' => 'approved',
							'transaction_code' => $request->collection_number,
							'transaction_id' => $header_id,
							'transaction_source' => 'Route Collection',
						);

						$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

						//updated in credit tbl 
						DB::table('tbl_route_collection_header')
							->where('id', $header_id)
							->update([
								'jv_id' => $header,
								'journal_entry_code' => $last_codess,
								'journal_entry_date' => $j_e_date
							]);

						$data7 = array(
							'header_id' => $header,
							'gl_id' => $gl_master->id,
							'credit' => $total_invoic_amount,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $request->collection_number . '/' . $j_e_date . '/' . 'Route Collection',
						);

						DB::table('tbl_journal_entry_details')->insert($data7);

						$total_debit += $total_invoic_amount;

						foreach ($final_salesman['saelsmanid'] as $saleman_id) {

							//dd($saleman_id,$final_salesman['amounts'][$saleman_id]);
							$gl_salesman = DB::table('tbl_gl_master')
								->leftJoin('tbl_salesman', 'tbl_gl_master.gl_code', '=', 'tbl_salesman.gl_code')
								->select('tbl_gl_master.id', 'tbl_gl_master.salesman_gl')
								->where('salesman_gl', '=', $saleman_id)
								->first();
							// dd($final_salesman['amounts'][$saleman_id]); 
							$data8 = array(
								'header_id' => $header,
								'gl_id' => $gl_salesman->id,
								'debit' => $final_salesman['amounts'][$saleman_id],
								'created_at' => $current,
								'cost_center_id' => null,
								'is_approve' => '1',
								'post_reference' => $request->collection_number . '/' . $j_e_date . '/' . 'Route Collection',
							);
							//  dd($data8);
							DB::table('tbl_journal_entry_details')->insert($data8);

							// $total_credit += $final_salesman['amounts'][$saleman_id];

							//dd($total_invoic_amount);
						}
					}
				}
			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "The current date is NOT within the financial year");

			}
			if ($header_id) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			/* dd($exception); */
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			/* 	dd($exception);  */
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}

	public function pre_sales_delivery($dl_salesman)
	{

		/* 	dd($dl_salesman); */

		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_route_delivery_header')
			->select(
				'tbl_route_delivery_header.id',
				'tbl_route_delivery_header.route_id',
				'tbl_route_delivery_header.salesman_id',
				'tbl_route_delivery_header.customer_id',
				'tbl_route_delivery_header.order_date',
				'tbl_route_invoice_header.subregion_id',
				'tbl_route_delivery_header.route_delivery_number',
				'tbl_route_invoice_header.region_id',
				'tbl_route_delivery_header.trading_center_id',
				'tbl_route_delivery_header.warehouse_id',
				'tbl_route_delivery_header.currency_id',
				'tbl_route_delivery_header.total_gross',
				'tbl_route_delivery_header.vat_flag',
				'tbl_route_delivery_header.total_vat',
				'tbl_route_delivery_header.net_total_amount',
				'tbl_route_delivery_header.load_status',
				'tbl_route_delivery_header.status',
				'tbl_route_delivery_header.total_order_value',
				'tbl_route_invoice_header.id as invoice_id',
				'tbl_route_invoice_header.invoice_number',
				'tbl_route_invoice_header.invoice_date',
				'tbl_route_invoice_header.ura_invoiceNo as FDN_number',
				'tbl_route_invoice_header.ura_qrCode',
				'tbl_route_delivery_header.footer_total',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_customer.address as customer_address',
				'tbl_customer.contact_no as cusomer_contact',
				'tbl_country.country_name',
				'tbl_city.city_name',
				'tbl_route.route_name',
				'tbl_route.route_code'
			)

			->leftJoin('tbl_route_invoice_header', 'tbl_route_delivery_header.id', '=', 'tbl_route_invoice_header.delivery_id')
			->leftJoin('tbl_route', 'tbl_route_delivery_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_customer', 'tbl_route_delivery_header.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->where('tbl_route_delivery_header.is_invoice', '=', '1')
			->where('tbl_route_delivery_header.delivery_salesmain_id', '=', $dl_salesman)
			// ->where('tbl_route_delivery_header.is_invoice','=', '1')
			// ->where('tbl_route_delivery_header.is_invoice','=', '1')
			->where('tbl_route_delivery_header.status', 'approved')
			->where('tbl_route_delivery_header.load_status', 'Load Created')
			->where('tbl_route_delivery_header.order_date', '>=', $today)
			// ->where('tbl_route_delivery_header.order_date', '<=', $today )	

			->get();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				$return_data1[$key]['id'] = $get_data[$key]->id;
				$return_data1[$key]['route_delivery_number'] = $get_data[$key]->route_delivery_number;
				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
				$return_data1[$key]['customer_id'] = $get_data[$key]->customer_id;
				$return_data1[$key]['order_date'] = $get_data[$key]->order_date;
				$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
				$return_data1[$key]['subregion_id'] = $get_data[$key]->subregion_id;
				$return_data1[$key]['region_id'] = $get_data[$key]->region_id;
				$return_data1[$key]['trading_center_id'] = $get_data[$key]->trading_center_id;
				$return_data1[$key]['currency_id'] = $get_data[$key]->currency_id;
				$return_data1[$key]['footer_total'] = $get_data[$key]->footer_total;
				$return_data1[$key]['total_gross'] = $get_data[$key]->total_gross;
				$return_data1[$key]['total_vat'] = $get_data[$key]->total_vat;
				$return_data1[$key]['net_total_amount'] = $get_data[$key]->net_total_amount;
				$return_data1[$key]['vat_flag'] = $get_data[$key]->vat_flag;
				$return_data1[$key]['invoice_date'] = $get_data[$key]->invoice_date;
				$return_data1[$key]['FDN_number'] = $get_data[$key]->FDN_number;
				$return_data1[$key]['ura_qrCode'] = $get_data[$key]->ura_qrCode;

				$return_data1[$key]['total_order_value'] = $get_data[$key]->total_order_value;
				$return_data1[$key]['invoice_id'] = (isset($get_data[$key]->invoice_id) ? $get_data[$key]->invoice_id : '0');
				$return_data1[$key]['invoice_code'] = (isset($get_data[$key]->invoice_number) ? $get_data[$key]->invoice_number : '0');
				$return_data1[$key]['load_status'] = $get_data[$key]->load_status;
				$return_data1[$key]['status'] = ($get_data[$key]->load_status == 'Load Created' ? 'Pending' : ($get_data[$key]->load_status == 'Delivered' ? 'Delivered' : ''));

				$return_data1[$key]['customer_code'] = $get_data[$key]->customer_code;
				$return_data1[$key]['customer_name'] = $get_data[$key]->customer_name;
				$return_data1[$key]['customer_address'] = $get_data[$key]->customer_address;
				$return_data1[$key]['cusomer_contact'] = $get_data[$key]->cusomer_contact;
				$return_data1[$key]['country_name'] = $get_data[$key]->country_name;
				$return_data1[$key]['city_name'] = $get_data[$key]->city_name;

				$return_data1[$key]['route_name'] = ucfirst($get_data[$key]->route_name);
				$return_data1[$key]['route_code'] = ucfirst($get_data[$key]->route_code);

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


					$return_data1[$key]['material'] = $fields;
					$fields = array();

				}


			}
		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Delivery Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function route_invoice_delivery_salesman($invoice_dl_salesman, $delivery_id)
	{
		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_route_invoice_header')
			->select(
				'tbl_route_invoice_header.id',
				'tbl_route_invoice_header.route_id',
				'tbl_route_invoice_header.salesman_id',
				'tbl_route_invoice_header.delivery_salesman_id',
				'tbl_route_invoice_header.customer_name',
				'tbl_route_invoice_header.invoice_date',
				'tbl_route_invoice_header.subregion_id',
				'tbl_route_invoice_header.invoice_number',
				'tbl_route_invoice_header.region_id',
				'tbl_route_invoice_header.trading_center_id',
				'tbl_route_invoice_header.warehouse_id',
				'tbl_route_invoice_header.currency_id',
				'tbl_route_invoice_header.total_gross',
				'tbl_route_invoice_header.total_vat',
				'tbl_route_invoice_header.net_total_amount',
				'tbl_route_invoice_header.total_discount',
				'tbl_route_invoice_header.total_invoice_value',
				'tbl_route_invoice_header.delivery_id',
				'tbl_route_invoice_header.footer_total',
				'tbl_route_invoice_header.ura_invoiceNo',
				'tbl_route_invoice_header.ura_qrCode',
				'tbl_route_invoice_header.vat_flag',

			)
			->where('tbl_route_invoice_header.delivery_salesman_id', '=', $invoice_dl_salesman)
			->where('tbl_route_invoice_header.delivery_id', '=', $delivery_id)
			// ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$today,$today])
			->get();
		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				$return_data1[$key]['id'] = $get_data[$key]->id;
				$return_data1[$key]['invoice_number'] = $get_data[$key]->invoice_number;
				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
				$return_data1[$key]['delivery_salesman_id'] = $get_data[$key]->delivery_salesman_id;
				$return_data1[$key]['customer_name'] = $get_data[$key]->customer_name;
				$return_data1[$key]['invoice_date'] = $get_data[$key]->invoice_date;
				$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
				$return_data1[$key]['subregion_id'] = $get_data[$key]->subregion_id;
				$return_data1[$key]['region_id'] = $get_data[$key]->region_id;
				$return_data1[$key]['trading_center_id'] = $get_data[$key]->trading_center_id;
				$return_data1[$key]['currency_id'] = $get_data[$key]->currency_id;
				$return_data1[$key]['total_vat'] = $get_data[$key]->total_vat;
				$return_data1[$key]['net_total_amount'] = $get_data[$key]->net_total_amount;
				$return_data1[$key]['total_discount'] = $get_data[$key]->total_discount;
				$return_data1[$key]['total_gross'] = $get_data[$key]->total_gross;
				$return_data1[$key]['total_invoice_value'] = $get_data[$key]->total_invoice_value;
				$return_data1[$key]['footer_total'] = $get_data[$key]->footer_total;
				$return_data1[$key]['ura_invoiceNo'] = $get_data[$key]->ura_invoiceNo;
				$return_data1[$key]['ura_qrCode'] = $get_data[$key]->ura_qrCode;
				$return_data1[$key]['vat_flag'] = $get_data[$key]->vat_flag;

				$get_material_data = DB::table('tbl_route_invoice_details')
					->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
					->select(
						'tbl_route_invoice_details.id',
						'tbl_route_invoice_details.header_id',
						'tbl_route_invoice_details.material_code',
						'tbl_route_invoice_details.uom_id',
						'tbl_route_invoice_details.discount',
						'tbl_route_invoice_details.quantity',
						'tbl_route_invoice_details.total',
						'tbl_route_invoice_details.gross_total',
						'tbl_route_invoice_details.vat',
						'tbl_route_invoice_details.net_amount',
						'tbl_route_invoice_details.unite_price',
						'tbl_material_master.material_code',
						'tbl_material_master.material_name',
						'tbl_unit_of_measurement.unit_notation'
					)
					->where('tbl_route_invoice_details.header_id', '=', $get_data[$key]->id)
					->get();

				if ($get_material_data != '') {
					foreach ($get_material_data as $key1 => $load_details1) {

						$fields[$key1] =
							array( //this array must be created dynamic 
								'material_code' => $get_material_data[$key1]->material_code,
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
								'discount' => $get_material_data[$key1]->discount,
							);
					}

					$return_data1[$key]['material'] = $fields;
					$fields = array();
				}

			}
		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Invoice Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function route_order_list($customer)
	{
		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_route_order_header')
			->select(
				'tbl_route_order_header.id',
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
				'tbl_route_order_header.vat_flag',
			)
			->where('tbl_route_order_header.customer_id', '=', $customer)
			->where('tbl_route_order_header.created_by_salesman', '=', 1)
			->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_order_header.created_at,'%Y-%m-%d'))"), [$today, $today])
			->get();
		//dd($get_data);
		if ($get_data != '') {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $get_data[$key]->id;
				$return_data1[$key]['order_number'] = $get_data[$key]->order_number;
				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
				$return_data1[$key]['customer_id'] = $get_data[$key]->customer_id;
				$return_data1[$key]['order_date'] = $get_data[$key]->order_date;
				$return_data1[$key]['route_delivery_date'] = $get_data[$key]->route_delivery_date;
				$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
				$return_data1[$key]['subregion_id'] = $get_data[$key]->subregion_id;
				$return_data1[$key]['region_id'] = $get_data[$key]->region_id;
				$return_data1[$key]['trading_center_id'] = $get_data[$key]->trading_center_id;
				$return_data1[$key]['currency_id'] = $get_data[$key]->currency_id;
				$return_data1[$key]['total_gross'] = $get_data[$key]->total_gross;
				$return_data1[$key]['total_vat'] = $get_data[$key]->total_vat;
				$return_data1[$key]['total_discount'] = $get_data[$key]->total_discount;
				$return_data1[$key]['net_total_amount'] = $get_data[$key]->net_total_amount;
				$return_data1[$key]['total_order_value'] = $get_data[$key]->total_invoice_value;
				$return_data1[$key]['footer_total'] = $get_data[$key]->footer_total;
				$return_data1[$key]['vat_flag'] = $get_data[$key]->vat_flag;
				$return_data1[$key]['status'] = ucfirst($get_data[$key]->status);

				$get_material_data = DB::table('tbl_route_order_details')
					->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
					->select(
						'tbl_route_order_details.id',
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
					->where('tbl_route_order_details.header_id', '=', $get_data[$key]->id)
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
					$return_data1[$key]['material'] = $fields;
					$fields = array();
				}

			}
		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Order Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	//Route collection Details	 
	public function route_collection_list()
	{
		$fields = array();
		$return_data1 = array();

		$get_data = DB::table('tbl_route_collection_header as rd')
			->select(
				'rd.id',
				'rd.collection_number',
				'rd.warehouse_id',
				'rd.customer_id',
				'rd.route_id',
				'rd.trading_center_id',
				'rd.collection_type',
				'rd.cheque_number',
				'rd.bank_name',
				'rd.account_number',
				'rd.branch_name',
				'rd.created_at',

			)

			->get();
		if ($get_data != '') {

			foreach ($get_data as $key => $details) {


				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['collection_number'] = $details->collection_number;
				$return_data1[$key]['warehouse_id'] = $details->warehouse_id;
				$return_data1[$key]['customer_id'] = $details->customer_id;
				$return_data1[$key]['route_id'] = $details->route_id;
				$return_data1[$key]['trading_center_id '] = $details->trading_center_id;
				$return_data1[$key]['collection_type'] = $details->collection_type;
				$return_data1[$key]['cheque_number'] = $details->cheque_number;
				$return_data1[$key]['bank_name'] = $details->bank_name;
				$return_data1[$key]['account_number'] = $details->account_number;
				$return_data1[$key]['branch_name'] = $details->branch_name;
				$return_data1[$key]['collection_date'] = $details->created_at;



				$get_material_data = DB::table('tbl_route_collection_details')
					->where('header_id', '=', $details->id)
					->get();

				if ($get_material_data != '') {

					foreach ($get_material_data as $key1 => $load_details1) {

						$fields[$key1] =
							array( //this array must be created dynamic 
								'header_id' => $get_material_data[$key1]->header_id,
								'invoice_no' => $get_material_data[$key1]->invoice_no,
								'invoice_id' => $get_material_data[$key1]->invoice_id,
								'outstanding_amt' => $get_material_data[$key1]->outstanding_amt,
								'paid_amt' => $get_material_data[$key1]->paid_amt,
								'total_outstanding' => $get_material_data[$key1]->total_outstanding,

							);
					}
					$return_data1[$key]['details'] = $fields;
					$fields = array();
				}

			}
		}

		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Route Collection Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Collection Details NOt Found");
		}
	}


	public function route_outstanding_details($salesman_id)
	{
		$route_id = explode(",", $salesman_id);
		$get_data = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();

		if ($get_data->salesman_type_id == 25) {
			$route_id = explode(",", $get_data->delivery_route);
		} else {
			$route_id = explode(",", $get_data->route_id);
		}
		$fields = array();
		$return_data1 = array();

		$get_data = DB::table('tbl_outstanding_details as rd')

			->select(
				DB::raw("SUM(rd.amount_outsatnding) as total_amount_outsatnding"),
				'rd.customer_id',
				'rd.route_id',

			)
			->WhereIn('rd.route_id', $route_id)
			->groupBy('rd.customer_id')

			->get();

		if ($get_data != '') {

			foreach ($get_data as $key => $details) {
				$return_data1[$key]['customer_id'] = $details->customer_id;
				$return_data1[$key]['route_id'] = $details->route_id;
				$return_data1[$key]['total_amount_outsatnding'] = $details->total_amount_outsatnding;



				$customer_outstanding = DB::table('tbl_outstanding_details')
				->leftJoin('tbl_route_invoice_header', 'tbl_outstanding_details.invoice_id', '=', 'tbl_route_invoice_header.id')
				->select('tbl_outstanding_details.*', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.invoice_date')
				->where('customer_id', '=', $details->customer_id)
				->whereNotNull('tbl_route_invoice_header.invoice_number')
				->get();

				if ($customer_outstanding != '') {

					foreach ($customer_outstanding as $key1 => $load_details1) {

						$fields[$key1] =
							array( //this array must be created dynamic 
								'outstanding_id' => $customer_outstanding[$key1]->id,
								'salesman_id' => $customer_outstanding[$key1]->salesman_id,
								'customer_id' => $customer_outstanding[$key1]->customer_id,
								'warehouse_id' => $customer_outstanding[$key1]->warehouse_id,
								'route_id' => $customer_outstanding[$key1]->route_id,
								'invoice_id' => $customer_outstanding[$key1]->invoice_id,
								'invoice_number' => $customer_outstanding[$key1]->invoice_number,
								'invoice_date' => $customer_outstanding[$key1]->invoice_date,
								'remaining_outstanding' => $customer_outstanding[$key1]->amount_outsatnding,
								'total_paid_amount' => $customer_outstanding[$key1]->amount_paid,
								'total_outstanding' => $customer_outstanding[$key1]->total_invoice_amount,

							);
					}


					$return_data1[$key]['get_outstanding_customer_wise'] = $fields;
					$fields = array();

				}

			}


			if (count($return_data1) > 0) {
				return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Route Outstanding Details");
			} else {
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Outstanding Details NOt Found");
			}
		}


	}
	//customer_wise_collection
	public function customer_outstanding_save(Request $request)
	{

		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$final_salesman = array();
			$get_company_id = DB::table('tbl_customer')
				->leftJoin('tbl_company', 'tbl_customer.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
				->select('tbl_customer.id', 'tbl_customer.route_id', 'tbl_customer.company_id', 'tbl_company.menu_id', 'tbl_user.id as user_idss')
				->where('tbl_customer.id', '=', $request->customer_id)
				->get()->first();

			$current = Carbon::now();
			$newDate = date("d-m-Y");

			$result = DB::table('tbl_route_collection_header')
				->select('tbl_route_collection_header.*')->where('created_by_salesman', '=', '1')->where('salesman_id', '=', $request->salesman_id)->get()
				->sortByDesc('id')->first();

			if ($result == '') {

				$last_code = $request->collection_number;
			} else {
				$getcode = $result->collection_number;
				$last_code = ++$getcode;
			}


			// dd($request);
			$created_by_salesman = '1';
			if ($request->collection_type == 1) {
				$save_data = array(
					"route_id" => isset($get_company_id->route_id) ? $get_company_id->route_id : $request->route_id,
					"warehouse_id" => $request->warehouse_id,
					'collection_number' => $last_code,
					'salesman_id' => $request->salesman_id,
					"customer_id" => $request->customer_id,
					"trading_center_id" => $request->trading_center_id,
					"collection_type" => $request->collection_type,
					'created_by_salesman' => $created_by_salesman,
					"trip_id" => $request->trip_id,
					"created_at" => $current,
					'collection_date' => $current,
				);

			} else if ($request->collection_type == 2) {
				$save_data = array(
					"route_id" => isset($get_company_id->route_id) ? $get_company_id->route_id : $request->route_id,
					"warehouse_id" => $request->warehouse_id,
					'collection_number' => $last_code,
					'salesman_id' => $request->salesman_id,
					"customer_id" => $request->customer_id,
					"trading_center_id" => $request->trading_center_id,
					"collection_type" => $request->collection_type,
					"cheque_number" => $request->cheque_no,
					'created_by_salesman' => $created_by_salesman,
					"cheque_date" => $request->cheque_date,
					"trip_id" => $request->trip_id,
					"created_at" => $current,
					'collection_date' => $current,

				);
			} else if ($request->collection_type == 4) {
				$save_data = array(
					"route_id" => isset($get_company_id->route_id) ? $get_company_id->route_id : $request->route_id,
					"warehouse_id" => $request->warehouse_id,
					'collection_number' => $last_code,
					'salesman_id' => $request->salesman_id,
					"customer_id" => $request->customer_id,
					"trading_center_id" => $request->trading_center_id,
					"collection_type" => $request->collection_type,
					'created_by_salesman' => $created_by_salesman,
					"mobile_money_number" => $request->mobile_money_number,
					"mobile_money_name" => $request->mobile_money_name,
					"trip_id" => $request->trip_id,
					"created_at" => $current,
					'collection_date' => $current,
				);
			} else {
				$save_data = array(
					"route_id" => isset($get_company_id->route_id) ? $get_company_id->route_id : $request->route_id,
					"warehouse_id" => $request->warehouse_id,
					'collection_number' => $last_code,
					"customer_id" => $request->customer_id,
					"trading_center_id" => $request->trading_center_id,
					'salesman_id' => $request->salesman_id,
					"collection_type" => $request->collection_type,
					"bank_name" => $request->bank_name,
					'created_by_salesman' => $created_by_salesman,
					"account_number" => $request->account_no,
					"branch_name" => $request->branch_name,
					"trip_id" => $request->trip_id,
					"created_at" => $current,
					'collection_date' => $current,
				);
			}

			$randomId = rand(1, 2);

			sleep($randomId);
			$header_id = DB::table('tbl_route_collection_header')->InsertgetId($save_data);
			$paid_amt = $request->paid_amount;

			$get_customer = DB::table('tbl_outstanding_details')
				->select('tbl_outstanding_details.id', 'tbl_outstanding_details.total_invoice_amount', 'tbl_outstanding_details.customer_id', 'tbl_outstanding_details.amount_outsatnding', 'tbl_outstanding_details.invoice_id', 'tbl_outstanding_details.amount_paid')
				->leftJoin('tbl_route_invoice_header', 'tbl_outstanding_details.invoice_id', '=', 'tbl_route_invoice_header.id')
				->where('tbl_outstanding_details.customer_id', $request->customer_id)
				->whereNotNull('tbl_route_invoice_header.invoice_number')
				->get();
			//	dd($get_customer);
			foreach ($get_customer as $key => $outstanding) {
				$get_invoice_code = DB::table('tbl_route_invoice_header')
					->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.salesman_id')
					->where('tbl_route_invoice_header.id', $outstanding->invoice_id)
					->whereNotNull('tbl_route_invoice_header.invoice_number')
					->get()->first();
				if ($paid_amt != 0) {
					if ($paid_amt == $outstanding->amount_outsatnding) {


						OutstandingDetailsModels::find($outstanding->id)->delete();

						$data2 = array
						(
							'header_id' => $header_id,
							'outstanding_amt' => 0,
							'invoice_id' => $get_invoice_code->id,
							'invoice_no' => $get_invoice_code->invoice_number,
							'total_outstanding' => $outstanding->total_invoice_amount,
							'paid_amt' => $paid_amt,
							'created_at' => $current,
							'invoice_date' => $current,
						);
						$random = rand(0, 1);

						sleep($random);
						$details = DB::table('tbl_route_collection_details')->Insert($data2);

						$paid_amt = 0;

					} else if ($paid_amt > $outstanding->amount_outsatnding) {
						$paid_amt = $paid_amt - $outstanding->amount_outsatnding;
						OutstandingDetailsModels::find($outstanding->id)->delete();
						$data2 = array
						(
							'header_id' => $header_id,
							'outstanding_amt' => 0,
							'invoice_id' => $get_invoice_code->id,
							'invoice_no' => $get_invoice_code->invoice_number,
							'total_outstanding' => $outstanding->total_invoice_amount,
							'paid_amt' => $outstanding->amount_outsatnding,
							'created_at' => $current,
							'invoice_date' => $current,
						);
						//	dd($data2);
						$details = DB::table('tbl_route_collection_details')->Insert($data2);
						$random = rand(0, 1);

						sleep($random);


					} else {
						$credit = $outstanding->amount_outsatnding - $paid_amt;

						$data = OutstandingDetailsModels::find($outstanding->id);
						$data->amount_outsatnding = $credit;
						$data->amount_paid = $paid_amt + $data->amount_paid;
						$data->save();

						$data2 = array
						(
							'header_id' => $header_id,
							'outstanding_amt' => $data->amount_outsatnding,
							'invoice_id' => $get_invoice_code->id,
							'invoice_no' => $get_invoice_code->invoice_number,
							'total_outstanding' => $outstanding->total_invoice_amount,
							'paid_amt' => $paid_amt,
							'created_at' => $current,
							'invoice_date' => $current,
						);
						//	dd($data2);
						$details = DB::table('tbl_route_collection_details')->Insert($data2);
						$random = rand(0, 1);

						sleep($random);
						$paid_amt = 0;
					}
				}

			}
			$current_now = Carbon::now();
			$financial_year = financial_year();

			$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);

			if ($financial_dates) {
				//finance data store in explode  Company_wise_menu() 
				$finace = explode(',', $get_company_id->menu_id);

				//finance junral entry data store 
				if (in_array("22", $finace)) {

					$gl_master = DB::table('tbl_gl_master')
						->leftJoin('tbl_customer', 'tbl_gl_master.customer_gl', '=', 'tbl_customer.id')
						->select('tbl_gl_master.id', 'tbl_gl_master.customer_gl', 'tbl_customer.revenu_gl')
						->where('customer_gl', '=', $request->customer_id)
						->first();
					// dd($gl_master);
					//gl master customer id get in data insert 
					if ($gl_master != '') {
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

						//get paid amount 
						$total_invoic_amount = 0;

						$total_invoic_amount = $request->paid_amount;
						//dd($total_invoic_amount);

						$total_debit = 0;
						$total_credit = 0;
						//finance tbl j entery insert   
						$data6 = array(
							'journal_code' => $last_codess,
							'journal_date' => $j_e_date,
							'remark' => 'null',
							'currency' => '1',
							'company_id' => $get_company_id->company_id,
							'total_dr' => $total_invoic_amount,
							'total_cr' => $total_invoic_amount,
							'created_at' => $current,
							'entered_by' => $get_company_id->user_idss,
							'approved_by' => $get_company_id->user_idss,
							'approved_date' => $j_e_date,
							'status' => 'approved',
							'transaction_code' => $request->collection_number,
							'transaction_id' => $header_id,
							'transaction_source' => 'Route Collection',
						);
						//dd($data6);
						$header = DB::table('tbl_journal_entry_header')->insertGetId($data6);

						//updated in credit tbl 
						DB::table('tbl_route_collection_header')
							->where('id', $header_id)
							->update([
								'jv_id' => $header,
								'journal_entry_code' => $last_codess,
								'journal_entry_date' => $j_e_date
							]);

						$data7 = array(
							'header_id' => $header,
							'gl_id' => $gl_master->id,
							'credit' => $total_invoic_amount,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $request->collection_number . '/' . $j_e_date . '/' . 'Route Collection',
						);

						DB::table('tbl_journal_entry_details')->insert($data7);

						$gl_salesman = DB::table('tbl_gl_master')
							->leftJoin('tbl_salesman', 'tbl_gl_master.gl_code', '=', 'tbl_salesman.gl_code')
							->select('tbl_gl_master.id', 'tbl_gl_master.salesman_gl')
							->where('salesman_gl', '=', $request->salesman_id)
							->first();

						$data8 = array(
							'header_id' => $header,
							'gl_id' => $gl_salesman->id,
							'debit' => $total_invoic_amount,
							'created_at' => $current,
							'cost_center_id' => null,
							'is_approve' => '1',
							'post_reference' => $request->collection_number . '/' . $j_e_date . '/' . 'Route Collection',
						);
						// dd($data8);
						DB::table('tbl_journal_entry_details')->insert($data8);
					}
				}
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => 'The current date is NOT within the financial year');

			}
			if ($details != '') {
				DB::commit();
				return array('API_Status' => 1, 'Message' => 'Data Inserted');
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => 'Data Not Inserted');
			}

		} catch (\Exception $exception) {
			DB::rollback();
			   
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
		  
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}

	public function asset_save(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$current = Carbon::now();
			$image_impload = array();
			$image1 = $request->file('image1');
			$image2 = $request->file('image2');
			$image3 = $request->file('image3');
			$image4 = $request->file('image4');

			if ($image1 != '') {
				$filenameWithExt1 = $request->file('image1')->getClientOriginalName();

				// Get just filename
				$filename1 = pathinfo($filenameWithExt1, PATHINFO_FILENAME);

				// Get just ext
				$extension1 = $request->file('image1')->getClientOriginalExtension();

				//Filename to store
				$fileNameToStore1 = $filename1 . '_' . time() . '.' . $extension1;


				// Upload Image
				$image_impload[0] = $path1 = $request->file('image1')->storeAs('public/salesman', $fileNameToStore1);

			}

			if ($image2 != '') {
				$filenameWithExt2 = $request->file('image2')->getClientOriginalName();

				// Get just filename 
				$filename2 = pathinfo($filenameWithExt2, PATHINFO_FILENAME);

				// Get just ext 
				$extension2 = $request->file('image2')->getClientOriginalExtension();

				//Filename to store 
				$fileNameToStore2 = $filename2 . '_' . time() . '.' . $extension2;


				// Upload Image 
				$image_impload[1] = $path2 = $request->file('image2')->storeAs('public/salesman', $fileNameToStore2);

			}

			if ($image3 != '') {
				$filenameWithExt3 = $request->file('image3')->getClientOriginalName();

				// Get just filename 
				$filename3 = pathinfo($filenameWithExt3, PATHINFO_FILENAME);

				// Get just ext 
				$extension3 = $request->file('image3')->getClientOriginalExtension();

				//Filename to store 
				$fileNameToStore3 = $filename3 . '_' . time() . '.' . $extension3;

				// Upload Image 
				$image_impload[2] = $path3 = $request->file('image3')->storeAs('public/salesman', $fileNameToStore3);

			}

			if ($image4 != '') {
				$filenameWithExt4 = $request->file('image4')->getClientOriginalName();
				// Get just filename

				$filename4 = pathinfo($filenameWithExt4, PATHINFO_FILENAME);
				// Get just ext

				$extension4 = $request->file('image4')->getClientOriginalExtension();
				//Filename to store  
				$fileNameToStore4 = $filename4 . '_' . time() . '.' . $extension4;

				// Upload Image 
				$image_impload[3] = $path4 = $request->file('image4')->storeAs('public/salesman', $fileNameToStore4);
			}

			$image_path = implode(",", $image_impload);
			$save_data = array(
				'fdate' => $request->fdate,
				'route_id' => $request->route_id,
				'customer' => $request->customer,
				'salesman' => $request->salesman,
				'asset_name' => $request->asset_name,
				'latitude' => $request->latitude,
				'longitude' => $request->longitude,
				'reason_id' => $request->reason_id,
				'images' => $image_path,
				'created_at' => $current,
			);

			$header_id = DB::table('tbl_asset_post')->insertGetId($save_data);

			if ($header_id) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "data inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "data not saved");

			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}


	public function planogram_save(Request $request)
	{
		ini_set('memory_limit', '-1');
		$current = Carbon::now();
		DB::beginTransaction();
		try {
			$path1 = "";
			$path2 = "";
			$before_image = $request->file('before_image');
			$after_image = $request->file('after_image');


			if ($before_image != '') {
				$filenameWithExt1 = $request->file('before_image')->getClientOriginalName();

				// Get just filename
				$filename1 = pathinfo($filenameWithExt1, PATHINFO_FILENAME);

				// Get just ext
				$extension1 = $request->file('before_image')->getClientOriginalExtension();

				//Filename to store
				$fileNameToStore1 = $filename1 . '_' . time() . '.' . $extension1;


				// Upload Image
				$path1 = $request->file('before_image')->storeAs('public/salesman', $fileNameToStore1);

			}

			if ($after_image != '') {
				$filenameWithExt2 = $request->file('after_image')->getClientOriginalName();

				// Get just filename 
				$filename2 = pathinfo($filenameWithExt2, PATHINFO_FILENAME);

				// Get just ext 
				$extension2 = $request->file('after_image')->getClientOriginalExtension();

				//Filename to store 
				$fileNameToStore2 = $filename2 . '_' . time() . '.' . $extension2;


				// Upload Image 
				$path2 = $request->file('after_image')->storeAs('public/salesman', $fileNameToStore2);

			}


			$save_data = array(
				'fdate' => $request->fdate,
				'route_id' => $request->route_id,
				'customer' => $request->customer,
				'salesman' => $request->salesman,
				'planogram_name' => $request->planogram_name,
				'latitude' => $request->latitude,
				'longitude' => $request->longitude,
				'shelf_display' => $request->shelf_display,
				'before_image' => $path1,
				'after_image' => $path2,
				'comment' => $request->comment,
				'created_at' => $current,
			);
			//dd($save_data); 
			$header_id = DB::table('tbl_planogram_post')->insertGetId($save_data);

			if ($header_id) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "data inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "data not saved");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}

	public function complaint_save(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$image_impload = array();
			$images = $request->file('images');

			if ($images != '') {
				$filenameWithExt1 = $request->file('images')->getClientOriginalName();

				// Get just filename
				$filename1 = pathinfo($filenameWithExt1, PATHINFO_FILENAME);

				// Get just ext
				$extension1 = $request->file('images')->getClientOriginalExtension();

				//Filename to store
				$fileNameToStore1 = $filename1 . '_' . time() . '.' . $extension1;


				// Upload Image
				$image_impload[0] = $path1 = $request->file('images')->storeAs('public/salesman', $fileNameToStore1);

			}

			$current = Carbon::now();
			$image_path = implode(",", $image_impload);
			$save_data = array(
				'ticket_id' => $request->ticket_id,
				'department_id' => $request->department_id,
				'complaint_type' => $request->complaint_type,
				'note' => $request->note,
				'route_id' => $request->route_id,
				'salesman_id' => $request->salesman_id,
				'warehouse_id' => $request->warehouse_id,
				'date_time' => $request->date_time,
				'resolution' => $request->resolution,
				'responsible_person' => $request->responsible_person,
				'images' => $image_path,
				'flag' => $request->flag,
				'is_assign' => $request->is_assign,
				'status' => $request->status,
				'priority' => $request->priority,
				'old_priority' => $request->old_priority,
				'created_at' => $current,
			);

			$header_id = DB::table('tbl_merchandising_complaint')->insertGetId($save_data);

			if ($header_id) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "data inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "data not saved");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}

	public function survey_save(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$current = Carbon::now();

			$save_data = array(
				'survey_name' => $request->survey_name,
				'from_date' => $request->from_date,
				'to_date' => $request->to_date,
				'status' => $request->status,
				'created_at' => $current,
			);

			$get_data = DB::table('tbl_surveys')->insertGetId($save_data);

			if ($get_data) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "data inserted");

			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "data not saved");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}
	public function survey_details()
	{
		$fields = array();
		$return_data1 = array();

		$get_data = DB::table('tbl_surveys as rd')
			->select(
				'rd.id',
				'rd.survey_name',
				'rd.from_date',
				'rd.to_date',
			)
			->where('rd.status', '=', 'active')
			->get();


		if ($get_data != '') {

			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['survey_name'] = $details->survey_name;
				$return_data1[$key]['from_date'] = $details->from_date;
				$return_data1[$key]['to_date'] = $details->to_date;



				$question_details = DB::table('tbl_questions')

					->where('tbl_questions.survey_id', '=', $details->id)
					->get();
				if ($question_details != '') {

					foreach ($question_details as $key1 => $load_details1) {
						if ($question_details[$key1]->question_type == 'selectbox') {
							$fields[$key1] =
								array( //this array must be created dynamic 
									'id' => $question_details[$key1]->id,
									'question' => $question_details[$key1]->question,
									'question_type' => $question_details[$key1]->question_type,
									'question_type_select_based' => $question_details[$key1]->question_type_select_based,
									'survey_id' => $question_details[$key1]->survey_id,
									'question_delete' => $question_details[$key1]->question_delete,

								);

						} else {
							$fields[$key1] =
								array( //this array must be created dynamic 
									'id' => $question_details[$key1]->id,
									'question' => $question_details[$key1]->question,
									'question_type' => $question_details[$key1]->question_type,
									'question_type_select_based' => $question_details[$key1]->question_type_select_based,
									'survey_id' => $question_details[$key1]->survey_id,
									'question_delete' => $question_details[$key1]->question_delete,
								);
						}
					}
					$return_data1[$key]['questions'] = $fields;
					$fields = array();
				}
			}
			if ($get_data != '') {
				return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Survey Details");
			} else {
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Survey Details NOt Found");
			}
		}


	}

	public function save_competitor(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$path1 = "";
			//  $images=$request->file('complaint_images');

			//  if($images!='')
			//   {  
			//     $filenameWithExt1 = $request->file('complaint_images')->getClientOriginalName();
			//     $filename1 = pathinfo($filenameWithExt1, PATHINFO_FILENAME);            
			//     $extension1 = $request->file('complaint_images')->getClientOriginalExtension();
			//     $fileNameToStore1 = $filename1.'_'.time().'.'.$extension1;   
			//     $path1 = $request->file('complaint_images')->storeAs('public/salesman', $fileNameToStore1);
			//   }

			if ($request->competitor_images1) {
				$mediaFiles = $request->competitor_images1;
				$extension = $mediaFiles->getClientOriginalExtension();
				$media_ext = $mediaFiles->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles = 'competitor_images1-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/salesman/', $mFiles);
			} else {
				$mFiles = null;
			}

			if ($request->competitor_images2) {
				$mediaFiles1 = $request->competitor_images2;
				$extension = $mediaFiles1->getClientOriginalExtension();
				$media_ext = $mediaFiles1->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles1 = 'competitor_images2-' . time() . '.' . $extension;
				$mediaFiles1->move(public_path() . '/images/salesman/', $mFiles1);
			} else {
				$mFiles1 = null;
			}


			if ($request->competitor_images3) {
				$mediaFiles1 = $request->competitor_images3;
				$extension = $mediaFiles1->getClientOriginalExtension();
				$media_ext = $mediaFiles1->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles2 = 'competitor_images3-' . time() . '.' . $extension;
				$mediaFiles1->move(public_path() . '/images/salesman/', $mFiles2);
			} else {
				$mFiles2 = null;
			}

			$current = Carbon::now();
			$save_data = array(
				'route_id' => $request->route_id,
				'salesman_id' => $request->salesman_id,
				'company_name' => $request->company_name,
				'brand' => $request->brand,
				'item_name' => $request->item_name,
				'price' => $request->price,
				'promotions' => $request->promotions,
				'notes' => $request->notes,
				"longitude" => $request->longitude,
				"latitude" => $request->latitude,
				"complaint_images" => $mFiles,
				"complaint_images1" => $mFiles1,
				"complaint_images2" => $mFiles2,
				'distributer_name' => $request->distributer_name,
				'created_at' => $current,
			);

			$insert = DB::table('tbl_competitor')->insertGetId($save_data);

			if ($insert) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function upload_sign_delivery(Request $request)
	{

		DB::beginTransaction();
		try {
			$path1 = "";
			$images = $request->file('complaint_images');

			if ($request->sign) {
				$mediaFiles = $request->sign;
				$extension = $mediaFiles->getClientOriginalExtension();
				$media_ext = $mediaFiles->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles = 'singnature-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/salesmanload_sign/', $mFiles);
			} else {
				$mFiles = null;
			}

			if ($request->clicked_photo) {
				$mediaFiles1 = $request->clicked_photo;
				$extension = $mediaFiles1->getClientOriginalExtension();
				$media_ext = $mediaFiles1->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles1 = 'clicke_photo-' . time() . '.' . $extension;
				$mediaFiles1->move(public_path() . '/images/salesmanload_sign/', $mFiles1);
			} else {
				$mFiles1 = null;
			}

			$data = DB::table('tbl_route_delivery_header')
				->where('id', $request->delivery_id)
				->update([

					'clicked_photo' => $mFiles1,
					'sign' => $mFiles,
					"longitude" => $request->longitude,
					"latitude" => $request->latitude,
					'load_status_flag' => '1',
					'load_status' => 'Delivered',
					'dl_confirmation_timestamp' => $request->dl_confirmation_timestamp

				]);

			$check_temp_stock = DB::table('tbl_temprary_delivery_stock')
				->where('delivery_id', $request->delivery_id)->get();

			if (is_object($check_temp_stock)) {

				DB::table('tbl_temprary_delivery_stock')
					->where('delivery_id', $request->delivery_id)
					->delete();

			}


			if ($data) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data updated");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}


	public function salesman_attendance(Request $request)
	{

		DB::beginTransaction();
		try {
			$path1 = "";
			$images = $request->file('complaint_images');

			if ($request->sign) {
				$mediaFiles = $request->sign;
				$extension = $mediaFiles->getClientOriginalExtension();
				$media_ext = $mediaFiles->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles = 'singnature-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/salesmanload_sign/', $mFiles);
			} else {
				$mFiles = null;
			}

			$current = Carbon::now();
			$data = DB::table('tbl_saleman_attendance')
				->insert([

					'warehouse_id' => $request->warehouse_id,
					'salesman_id' => $request->salesman_id,
					'salesman_type' => $request->salesman_type,
					'date' => $request->date,
					'check_in_time' => $request->check_in_time,
					'lat' => $request->latitude,
					'long' => $request->longitude,
					'route_id' => $request->route_id,
					'created_at' => $current,
					'sign' => $mFiles

				]);


			if ($data) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data updated");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function survey_answer_save(Request $request)
	{
		ini_set('memory_limit', '-1');
		$current = Carbon::now();
		$newDate = date("d-m-Y");

		DB::beginTransaction();
		try {
			$save_data = array(

				'survey_id' => $request->survey_id,
				'customer_id' => $request->customer_id,
				'salesman_id' => $request->salesman_id,
				'route_id' => $request->route_id,
				'phone_no' => $request->phone_no,
				'created_at' => $current,
			);

			$header_id = DB::table('tbl_survey_answer_header')->insertGetId($save_data);

			foreach ($request['answer1'] as $key) {
				$data2 = array
				(
					'header_id' => $header_id,
					'question_id' => $key['question_id'],
					'question_type' => $key['question_type'],
					'answer' => $key['answer'],
					'created_at' => $current,
				);



				$details = DB::table('tbl_survey_answer_details')->insert($data2);
			}
			if ($details) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");
			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function save_promotion_post(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			$image_impload = array();
			$images = $request->file('images');

			if ($images != '') {
				$filenameWithExt1 = $request->file('images')->getClientOriginalName();

				// Get just filename
				$filename1 = pathinfo($filenameWithExt1, PATHINFO_FILENAME);

				// Get just ext
				$extension1 = $request->file('images')->getClientOriginalExtension();

				//Filename to store
				$fileNameToStore1 = $filename1 . '_' . time() . '.' . $extension1;


				// Upload Image
				$image_impload[0] = $path9 = $request->file('images')->storeAs('public/salesman', $fileNameToStore1);

			}

			$current = Carbon::now();
			$image_path = implode(",", $image_impload);
			// dd($image_impload);
			$save_data = array(
				'date' => $request->date,
				'free_material' => $request->free_material,
				'invoice' => $request->invoice,
				'salesman' => $request->salesman,
				'customer' => $request->customer,
				'phone' => $request->phone,
				'amount_spend' => $request->amount_spend,
				'remark' => $request->remark,
				'images' => $image_path,
				'created_at' => $current,
			);

			$insert = DB::table('tbl_promotional_post')->insertGetId($save_data);


			if ($insert) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");

			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}
	/* {
				"free_material":"1",
				"invoice":"PP0001",
				"salesman":"1",
				"customer":"2",
				"phone":"95588805",
				"amount_spend":"500",
				"remark":"Testing",
				"date":"2021-11-22",
				"images":"application.png" 
				} */


	public function checkin_checkout($salesman_id)
	{

		$log = CheckinCheckoutModel::where('salesman_id', $salesman_id)
			->first();



		if ($log) {

			$log->checkout = date('Y-m-d H:i:s');
			$log->save();

			DB::table('tbl_route')
				->where('sales_exicutive', $salesman_id)
				->update(['sales_exicutive' => null]);
		}

		DB::table('tbl_route')
			->where('sales_exicutive', $salesman_id)
			->update(['sales_exicutive' => null]);

		Session::flush();
		if ($log != '') {
			return array('API_Status' => 1, 'Message' => "log out");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Something Went Wrong");
		}


	}


	public function save_route_completion_dashboard(Request $request)
	{
		ini_set('memory_limit', '-1');
		// dd($request);  
		DB::beginTransaction();
		try {
			$current = Carbon::now()->format('Y-m-d H:i:s');
			$save_data = array(
				'route_id' => $request->route_id,
				'region_id' => $request->region_id,
				'subregion_id' => $request->subregion_id,
				'total_today_customer' => $request->total_today_customer,
				'visited_customer' => $request->visited_customer,
				'closed_customer' => $request->closed_customer,
				'sold_customer' => $request->sold_customer,
				'planned_visit' => $request->planned_visit,
				'unplanned_customer' => $request->unplanned_customer,
				'unvisited_customer' => $request->unvisited_customer,
				'created_at' => $current,
			);
			//dd($save_data);
			$route_details = DB::table('tbl_route_completion_dashboard')->insertGetId($save_data);



			if ($route_details) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}


	public function daily_route_plan(Request $request)
	{

		DB::beginTransaction();
		try {
			$save_data = array(
				'route_id' => $request->route_id,
				'salesman_id' => $request->salesman_id,
				'customer_id' => $request->customer_id,

				'sold_customer' => $request->sold_customer,
				'total_planned_customer' => $request->total_planned_customer,

				'region_id' => $request->region_id,
				'sub_region_id' => $request->sub_region_id,
				'check_in_time' => $request->check_in_time,
				'check_out_time' => $request->check_out_time,
				'shop_open' => $request->shop_open,
				'lat' => $request->lat,
				'long' => $request->long,
				'plan_visite' => $request->plan_visite,
				'used_pass' => $request->used_pass,
				'reason' => $request->reason,
			);

			$route_details = DB::table('tbl_daily_route_plans')->insertGetId($save_data);
			if ($route_details) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted", 'Planing_id' => $route_details);
			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");
		}

	}

	public function daily_route_plan_update(Request $request)
	{

		DB::beginTransaction();
		try {

			$save_data = array(
				'check_out_time' => $request->check_out_time,
				'sold_customer' => $request->sold_customer

			);

			$route_details = DB::table('tbl_daily_route_plans')
				->where('id', $request->plan_id)
				->update($save_data);

			if ($route_details) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Checkout Time Updated");
			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}

	// public function discount_list()
	// {
	// 	$fields = array();
	// 	$return_data1 = array();
	// 	$today = Carbon::now()->format('Y-m-d');
	// 	$get_data = DB::table('tbl_discount')
	// 		->select(
	// 			'tbl_discount.id',
	// 			'tbl_discount.discount_code',
	// 			'tbl_discount.discount_name',
	// 			'tbl_discount.from_date',
	// 			'tbl_discount.to_date',
	// 			'tbl_discount.discount_on',
	// 			'tbl_discount.product_distribution',
	// 			'tbl_discount.status',
	// 			'tbl_discount.cat_customer_segment',
	// 			'tbl_discount.cat_region',
	// 			'tbl_discount.product_customer_segment',
	// 			'tbl_discount.product_region',
	// 			'tbl_discount.material_id',

	// 		)
	// 		->get()->all();
	// 	// dd($get_data);

	// 	if ($get_data != '') {
	// 		foreach ($get_data as $key => $details) {

	// 			if ($get_data[$key]->status != 'inactive') {
	// 				$return_data1[$key]['id'] = $get_data[$key]->id;
	// 				$return_data1[$key]['discount_code'] = $get_data[$key]->discount_code;
	// 				$return_data1[$key]['discount_name'] = $get_data[$key]->discount_name;
	// 				$return_data1[$key]['from_date'] = $get_data[$key]->from_date;
	// 				$return_data1[$key]['to_date'] = $get_data[$key]->to_date;
	// 				$return_data1[$key]['discount_id'] = $get_data[$key]->discount_on;
	// 				$return_data1[$key]['discount_based_on'] = ($get_data[$key]->discount_on == 1 ? "Category Wise" :
	// 					($get_data[$key]->discount_on == 2 ? "Brand Wise" : "Material Wise"));
	// 				$return_data1[$key]['product_distribution'] = $get_data[$key]->product_distribution;
	// 				$return_data1[$key]['distribution'] = ($get_data[$key]->product_distribution == 1 ? "Distributor " :
	// 					($get_data[$key]->product_distribution == 2 ? "Route" : ($get_data[$key]->product_distribution == 3 ? "Outlet" : "Key Account")));
	// 				$return_data1[$key]['status'] = $get_data[$key]->status;

	// 				$return_data1[$key]['cat_region'] = $get_data[$key]->product_region;

	// 				$return_data1[$key]['cat_customer_segment'] = $get_data[$key]->product_customer_segment;
	// 				$return_data1[$key]['material_id'] = explode(",", $get_data[$key]->material_id);

	// 				$get_discount_data = DB::table('tbl_material_discount_details')

	// 					->select(
	// 						'tbl_material_discount_details.id',
	// 						'tbl_material_discount_details.header_id',
	// 						'tbl_material_discount_details.discount_type',
	// 						'tbl_material_discount_details.lower_range',
	// 						'tbl_material_discount_details.upper_range',
	// 						'tbl_material_discount_details.discount_value',

	// 					)
	// 					->where('tbl_material_discount_details.header_id', '=', $get_data[$key]->id)
	// 					->get()->all();
	// 				// dd($get_discount_data);
	// 				if ($get_discount_data != '') {
	// 					foreach ($get_discount_data as $key1 => $discount_details) {

	// 						$fields[$key1] =
	// 							array( //this array must be created dynamic 

	// 								'discount_type' => $get_discount_data[$key1]->discount_type,
	// 								'lower_range' => $get_discount_data[$key1]->lower_range,
	// 								'upper_range' => $get_discount_data[$key1]->upper_range,
	// 								'discount_value' => $get_discount_data[$key1]->discount_value,

	// 							);
	// 					}


	// 					$return_data1[$key]['Range'] = $fields;
	// 					$fields = array();

	// 				}

	// 			}
	// 		}
	// 	}
	// 	if (count($get_data) > 0) {
	// 		return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Discount");
	// 	} else {
	// 		return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
	// 	}
	// }
	public function discount_list($country)
	{
		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$get_data = DB::table('tbl_discount')
			->where('tbl_discount.country_id', $country)
			->select(
				'tbl_discount.id',
				'tbl_discount.discount_code',
				'tbl_discount.discount_name',
				'tbl_discount.from_date',
				'tbl_discount.to_date',
				'tbl_discount.discount_on',
				'tbl_discount.product_distribution',
				'tbl_discount.status',
				'tbl_discount.cat_customer_segment',
				'tbl_discount.cat_region',
				'tbl_discount.product_customer_segment',
				'tbl_discount.product_region',
				'tbl_discount.material_id',
				'tbl_discount.country_id',

			)
			->get()->all();
		// dd($get_data);

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				if ($get_data[$key]->status != 'inactive') {
					$return_data1[$key]['id'] = $get_data[$key]->id;
					$return_data1[$key]['discount_code'] = $get_data[$key]->discount_code;
					$return_data1[$key]['discount_name'] = $get_data[$key]->discount_name;
					$return_data1[$key]['country_id'] = $get_data[$key]->country_id;
					$return_data1[$key]['from_date'] = $get_data[$key]->from_date;
					$return_data1[$key]['to_date'] = $get_data[$key]->to_date;
					$return_data1[$key]['discount_id'] = $get_data[$key]->discount_on;
					$return_data1[$key]['discount_based_on'] = ($get_data[$key]->discount_on == 1 ? "Category Wise" :
						($get_data[$key]->discount_on == 2 ? "Brand Wise" : "Material Wise"));
					$return_data1[$key]['product_distribution'] = $get_data[$key]->product_distribution;
					$return_data1[$key]['distribution'] = ($get_data[$key]->product_distribution == 1 ? "Distributor " :
						($get_data[$key]->product_distribution == 2 ? "Route" : ($get_data[$key]->product_distribution == 3 ? "Outlet" : "Key Account")));
					$return_data1[$key]['status'] = ucfirst($get_data[$key]->status);

					$return_data1[$key]['cat_region'] = $get_data[$key]->product_region;

					$return_data1[$key]['cat_customer_segment'] = $get_data[$key]->product_customer_segment;
					$return_data1[$key]['material_id'] = explode(",", $get_data[$key]->material_id);

					$get_discount_data = DB::table('tbl_material_discount_details')

						->select(
							'tbl_material_discount_details.id',
							'tbl_material_discount_details.header_id',
							'tbl_material_discount_details.discount_type',
							'tbl_material_discount_details.lower_range',
							'tbl_material_discount_details.upper_range',
							'tbl_material_discount_details.discount_value',

						)
						->where('tbl_material_discount_details.header_id', '=', $get_data[$key]->id)
						->get()->all();
					// dd($get_discount_data);
					if ($get_discount_data != '') {
						foreach ($get_discount_data as $key1 => $discount_details) {

							$fields[$key1] =
								array( //this array must be created dynamic 

									'discount_type' => $get_discount_data[$key1]->discount_type,
									'lower_range' => $get_discount_data[$key1]->lower_range,
									'upper_range' => $get_discount_data[$key1]->upper_range,
									'discount_value' => $get_discount_data[$key1]->discount_value,

								);
						}


						$return_data1[$key]['Range'] = $fields;
						$fields = array();

					}

				}
			}
		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Discount");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function save_cash_deposit(Request $request)
	{
		ini_set('memory_limit', '-1');
		DB::beginTransaction();
		try {
			// dd($request);  
			$current = Carbon::now()->format('Y-m-d H:i:s');
			$deposit_bank_name = null;
			$deposit_branch = null;
			$deposit_address = null;
			$mobile_line = null;
			$mobile_number = null;
			$mobile_registered_name = null;
			$agent_name = null;
			$agent_number = null;

			if ($request->deposit_type == 0) {

				$deposit_bank_name = $request->bank_name;
				$deposit_branch = $request->branch;
				$deposit_address = $request->address;
			} else if ($request->deposit_type == 1) {
				$mobile_line = $request->mobile_line;
				$mobile_number = $request->mobile_number;
				$mobile_registered_name = $request->registeres_name;
			} else if ($request->deposit_type == 2) {
				$deposit_bank_name = $request->bank_name;
				$agent_name = $request->agent_name;
				$agent_number = $request->agent_number;
			}

			//	$path1="";
			$images = $request->file('upload_receipt');

			if ($request->upload_receipt) {
				$mediaFiles = $request->upload_receipt;
				$extension = $mediaFiles->getClientOriginalExtension();
				$media_ext = $mediaFiles->getClientOriginalName();
				$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
				$mFiles = 'deposit-' . time() . '.' . $extension;
				$mediaFiles->move(public_path() . '/images/deposit/', $mFiles);
			} else {
				$mFiles = null;
			}


			$result = DB::table('tbl_cash_deposit')
				->select('tbl_cash_deposit.*')->get()->sortByDesc('id')->first();

			if ($result == '') {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_codess = $getcode->deposit_code;
			} else {
				$getcode = $result->deposit_code;
				$last_codess = ++$getcode;
			}
			$save_data = array(
				'deposit_bank_name' => $deposit_bank_name,
				'deposit_code' => $last_codess,
				'deposit_branch' => $deposit_branch,
				'deposit_address' => $deposit_address,
				'mobile_line' => $mobile_line,
				'mobile_number' => $mobile_number,
				'mobile_registered_name' => $mobile_registered_name,
				'agent_name' => $agent_name,
				'agent_number' => $agent_number,
				"longitude" => $request->longitude,
				"latitude" => $request->latitude,

				'deposit_date' => $request->deposit_date,
				'deposit_amount' => $request->deposit_amount,
				'deposit_remark' => $request->remark,
				'upload_receipt' => $mFiles,
				'status' => 'Pending',
				'route_id' => $request->route_id,
				'trip_id' => $request->trip_id,
				'region_id' => $request->region_id,
				'sub_region_id' => $request->sub_region_id,
				'deposit_type' => $request->deposit_type,
				'warehouse_id' => $request->warehouse_id,
				'salesman_id' => $request->salesman_id,
				'vehicle_id' => $request->vehicle_id,
				'currency_id' => $request->currency_id,
				'created_at' => $current,
			);
			//dd($save_data);
			$cash_deposit = DB::table('tbl_cash_deposit')->insertGetId($save_data);

			if ($cash_deposit) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");

			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");
			}


		} catch (\Exception $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}

	public function pending_customer_details($type_name, $salesman_id)
	{
		$route_id = explode(",", $salesman_id);
		$get_data = DB::table('tbl_salesman')->select('tbl_salesman.*')
			->where('tbl_salesman.id', $salesman_id)
			->get()->first();

		if ($get_data->salesman_type_id == 25) {
			$route_id = explode(",", $get_data->delivery_route);
		} else {
			$route_id = explode(",", $get_data->route_id);
		}

		$get_data = DB::table('tbl_pending_customer')
			->leftJoin('tbl_route', 'tbl_pending_customer.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_region', 'tbl_pending_customer.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_pending_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_customer_type', 'tbl_pending_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftJoin('tbl_customer_category', 'tbl_pending_customer.customer_category', '=', 'tbl_customer_category.id')
			->leftJoin('tbl_trading_center', 'tbl_pending_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_payment_term', 'tbl_pending_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_country', 'tbl_pending_customer.country', '=', 'tbl_country.id')
			->leftJoin('tbl_city', 'tbl_pending_customer.city', '=', 'tbl_city.id')
			->leftJoin('tbl_outstanding_details', 'tbl_pending_customer.id', '=', 'tbl_outstanding_details.customer_id')

			->select(
				'tbl_pending_customer.id as customer_id',
				'tbl_pending_customer.customer_code',
				'tbl_pending_customer.customer_name',
				'tbl_pending_customer.customer_type as customer_type_id',
				'tbl_customer_type.customer_type_name',
				'tbl_customer_type.customer_type_code',
				'tbl_pending_customer.customer_category as customer_category_id',
				'tbl_customer_category.customer_category_code',
				'tbl_customer_category.customer_category_name',
				'tbl_pending_customer.tin_no',
				'tbl_pending_customer.email',
				'tbl_pending_customer.contact_no',
				'tbl_pending_customer.credit_days',
				'tbl_pending_customer.credit_limit',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'tbl_region.id as region_id',
				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'tbl_sub_region.id as sub_region_id',
				'tbl_pending_customer.route_id as route_id',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_pending_customer.trading_center_id',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_pending_customer.payment_term as payment_term_id',
				'tbl_payment_term.payment_code',
				'tbl_payment_term.payment_term',
				'tbl_pending_customer.address',
				'tbl_pending_customer.country as country_id',
				'tbl_country.country_code',
				'tbl_country.country_name',
				'tbl_pending_customer.city as city_id',
				'tbl_city.city_code',
				'tbl_city.city_name',
				'tbl_pending_customer.latitude',
				'tbl_pending_customer.longitude',
				'tbl_outstanding_details.amount_outsatnding as amount_outstanding',
				'tbl_pending_customer.thresold_frequency',
				'tbl_pending_customer.approval_status'

			)
			->where('tbl_pending_customer.approval_status', '=', 'Pending')
			->WhereIn('tbl_pending_customer.route_id', $route_id)
			->where('tbl_pending_customer.customer_type', '=', $type_name)
			->groupBy('tbl_pending_customer.id')
			->get()->all();



		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Pending Customer Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Username or Password is wrong");
		}
	}

	public function get_bank_details()
	{
		$get_data = DB::table('tbl_bank')
			->leftJoin('tbl_country', 'tbl_bank.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_city', 'tbl_bank.city_id', '=', 'tbl_city.id')
			->select('tbl_bank.id', 'tbl_bank.company_id', 'tbl_bank.bank_code', 'tbl_bank.bank_name', 'tbl_bank.bank_account_number', 'tbl_bank.branch', 'tbl_bank.address', 'tbl_bank.country_id', 'tbl_country.country_code', 'tbl_country.country_name', 'tbl_bank.city_id', 'tbl_city.city_code', 'tbl_city.city_name')
			->where('tbl_bank.status', '=', 'active')
			->get()->all();

		//	dd($get_data);

		if ($get_data != '') {
			return array('Result' => $get_data, 'API_Status' => 1, 'Message' => "Bank Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Bank Details Not Come");
		}
	}




	public function route_wise_sells()
	{

		$salesman = DB::table('tbl_salesman_target_header')
			->select('monthaly_target')
			->first();

		$fields1 = array();
		$return_data1 = array();
		$return_data2 = array();
		$return_data9 = array();
		$return_data121 = array();
		$return_data11 = array();
		$return_data12 = array();
		$get_data = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->orderBy('route_id', 'DESC')
			->groupBy('route_id')
			->get()->all();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['route_code'] = $get_data[$key]->route_code;
				$return_data1[$key]['route_name'] = $get_data[$key]->route_name;

				$get_material_data = DB::table('tbl_route_invoice_header')
					->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
					->where('tbl_route_invoice_header.is_counter', '0')
					->where('route_id', $details->route_id)
					->where('tbl_route_invoice_header.reverse_flag', '0')
					->where('tbl_route_invoice_header.is_counter', '0')
					->groupBy('route_id')
					->get();

				if ($get_material_data != '') {
					$fields = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
						$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

						$fields[$key1] = array(

							'total' => $footer_total,
							'total_vat' => $total_vat,
							'total_discount' => $total_discount,
							'net_total_amount' => $net_total_amount,
						);
					}

					$return_data1[$key]['Details'] = $fields;
					$fields = array();
				}
			}
		}

		$get_datas = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->groupBy('is_counter')
			->get()->all();

		if ($get_datas != '') {
			foreach ($get_datas as $key => $details) {

				$get_material_data = DB::table('tbl_route_invoice_header')
					->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
					->where('tbl_route_invoice_header.is_counter', '0')
					->where('tbl_route_invoice_header.reverse_flag', '0')
					->where('tbl_route_invoice_header.is_counter', '0')
					->groupBy('is_counter')
					->get();

				if ($get_material_data != '') {
					$fields1 = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
						$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

						$fields1[$key1] = array(
							'total' => $footer_total,
							'total_vat' => $total_vat,
							'total_discount' => $total_discount,
							'net_total_amount' => $net_total_amount,
							'salesman' => $salesman->monthaly_target,
						);
					}

					$return_data2 = $fields1;
					$fields1 = array();
				}
			}
		}

		//tbl_return_sales_header

		$get_data = DB::table('tbl_return_sales_header')
			->select(
				'tbl_return_sales_header.id',
				'tbl_return_sales_header.return_number',
				'tbl_return_sales_header.salesman_id',
				'tbl_return_sales_header.route_id',
				'tbl_return_sales_header.invoice_date',
				'tbl_return_sales_header.customer_id'
			)
			->groupBy('route_id')
			->orderBy('route_id', 'DESC')
			->get()->all();

		if ($get_data != '') {
			$finaltotal_gross = 0;
			$finaltotal_invoice_value = 0;
			$finalnet_total_amount = 0;
			$finaltotal_vat = 0;
			foreach ($get_data as $key => $details) {

				$return_data11[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data11[$key]['return_number'] = $get_data[$key]->return_number;
				$return_data11[$key]['customer_id'] = $get_data[$key]->customer_id;

				$get_material_data = DB::table('tbl_return_sales_header')
					->select('route_id', DB::raw('SUM(total_gross) as total_gross'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(net_total_amount) as net_total_amount'), DB::raw('SUM(total_vat) as total_vat'))
					->where('route_id', $details->route_id)
					->groupBy('route_id')
					->get();

				if ($get_material_data != '') {
					$fieldss = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$total_gross = isset($material_data->total_gross) ? $material_data->total_gross : 0;
						$total_invoice_value = isset($material_data->total_invoice_value) ? $material_data->total_invoice_value : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;

						$finaltotal_gross += $total_gross;
						$finaltotal_invoice_value += $total_invoice_value;
						$finalnet_total_amount += $net_total_amount;
						$finaltotal_vat += $total_vat;

						$fieldss[$key1] = array(
							'total' => $total_gross,
							'total_invoice_value' => $total_invoice_value,
							'net_total_amount' => $net_total_amount,
							'total_vat' => $total_vat,
						);
					}

					$return_data11[$key][' return_details'] = $fieldss;
					$fieldss = array();
				}

				$fields11[] = array(
					'total' => $finaltotal_gross,
					'total_invoice_value' => $finaltotal_invoice_value,
					'net_total_amount' => $finalnet_total_amount,
					'total_vat' => $finaltotal_vat,
				);
				$return_data12 = $fields11;
				$fields11 = array();
			}

		}

		//

		//collection

		$get_datad = DB::table('tbl_route_collection_details')
			->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id')
			->select(
				'tbl_route_collection_header.id',
				'tbl_route_collection_header.collection_number',
				DB::raw('SUM(tbl_route_collection_details.paid_amt) as paid_amt'),
				'tbl_route_collection_details.id',
				'tbl_route_collection_details.header_id',
				'tbl_route_collection_header.route_id'
			)
			->groupBy('tbl_route_collection_header.route_id')
			->get()->all();

		$fields19 = array();
		$fields111 = array();
		$collection = 0;
		foreach ($get_datad as $keys => $detailss) {

			$paid_amts = isset($detailss->paid_amt) ? $detailss->paid_amt : 0;
			$collection += $paid_amts;
			$fields19[$keys] = array(
				'route_id' => $detailss->route_id,
				'paid_amt' => $paid_amts,
			);
		}
		$return_data9 = $fields19;
		$fields111[] = array(
			'total_collection' => $collection,
		);
		$return_data121 = $fields111;
		//end collection

		if (count($get_data) > 0) {
			return array(
				'sale_total' => $return_data1,
				'Final_Total' => $return_data2,
				'Collection' => $return_data9,
				'Final_total_collection' => $return_data121,
				'Return_Total' => $return_data11,
				'Final_return_total' => $return_data12,
				'API_Status' => 1,
				'Message' => " Route Wise Sales"
			);
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}



	public function route_wise_sells_weakly()
	{
		$txt = date('t');
		$daysInWeek = 7;
		$result = $txt / $daysInWeek;
		$Week = (floor($result));

		$salesman = DB::table('tbl_salesman_target_header')->select('monthaly_target')->first();

		$salestarget = $salesman->monthaly_target;
		$sales_target = ($salestarget / $Week);
		$fromdate = Carbon::now();
		$formatte = $fromdate->format('Y-m-d');
		$previousWeek = Carbon::now()->subWeek()->toDateString();
		$fields = array();
		$return_data1 = array();
		$return_data11 = array();
		$return_data12 = array();
		$return_data121 = array();
		$fields1 = array();
		$return_data2 = array();
		$return_data9 = array();

		$get_data = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
			->groupBy('route_id')
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->orderBy('route_id', 'DESC')
			->whereBetween('tbl_route_invoice_header.created_at', [$previousWeek, $formatte])
			->get()->all();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['route_code'] = $get_data[$key]->route_code;
				$return_data1[$key]['route_name'] = $get_data[$key]->route_name;

				$get_material_data = DB::table('tbl_route_invoice_header')
					->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
					->whereBetween('created_at', [$previousWeek, $formatte])
					->where('route_id', $details->route_id)
					->where('tbl_route_invoice_header.reverse_flag', '0')
					->where('tbl_route_invoice_header.is_counter', '0')
					->groupBy('route_id')
					->get();
				if ($get_material_data != '') {
					$fields = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
						$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

						$fields[$key1] = array(

							'total' => $footer_total,
							'total_vat' => $total_vat,
							'total_discount' => $total_discount,
							'net_total_amount' => $net_total_amount,

						);

					}

					$return_data1[$key]['Details'] = $fields;

					$fields = array();
				}
			}

			$get_datas = DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
				->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
				->where('tbl_route_invoice_header.reverse_flag', '0')
				->where('tbl_route_invoice_header.is_counter', '0')
				->whereBetween('tbl_route_invoice_header.created_at', [$previousWeek, $formatte])
				->get()->all();

			if ($get_datas != '') {
				foreach ($get_datas as $key => $details) {
					$get_material_data = DB::table('tbl_route_invoice_header')
						->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
						->whereBetween('created_at', [$previousWeek, $formatte])
						->where('tbl_route_invoice_header.reverse_flag', '0')
						->where('tbl_route_invoice_header.is_counter', '0')
						->get();

					if ($get_material_data != '') {
						$fields1 = array();
						foreach ($get_material_data as $key1 => $material_data) {
							$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
							$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
							$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
							$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

							$fields1[$key1] = array(

								'total' => $footer_total,
								'total_vat' => $total_vat,
								'total_discount' => $total_discount,
								'net_total_amount' => $net_total_amount,
								'sales_target' => $sales_target,
							);
						}

						$return_data2 = $fields1;
						$fields1 = array();
					}
				}
			}
		}

		//tbl_return_sales_header

		$get_data1 = DB::table('tbl_return_sales_header')
			->select(
				'tbl_return_sales_header.id',
				'tbl_return_sales_header.return_number',
				'tbl_return_sales_header.salesman_id',
				'tbl_return_sales_header.route_id',
				'tbl_return_sales_header.invoice_date',
				'tbl_return_sales_header.customer_id'
			)
			->groupBy('route_id')
			->orderBy('route_id', 'DESC')
			->whereBetween('tbl_return_sales_header.created_at', [$previousWeek, $formatte])
			->get()->all();
		$count = count($get_data1);

		if ($count > 0) {

			$finaltotal_gross = 0;
			$finaltotal_invoice_value = 0;
			$finalnet_total_amount = 0;
			$finaltotal_vat = 0;
			foreach ($get_data1 as $key => $details) {

				$return_data11[$key]['route_id'] = $get_data1[$key]->route_id;
				$return_data11[$key]['return_number'] = $get_data1[$key]->return_number;
				$return_data11[$key]['customer_id'] = $get_data1[$key]->customer_id;

				$get_material_data = DB::table('tbl_return_sales_header')
					->select('route_id', DB::raw('SUM(total_gross) as total_gross'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(net_total_amount) as net_total_amount'), DB::raw('SUM(total_vat) as total_vat'))
					->whereBetween('created_at', [$previousWeek, $formatte])
					->where('route_id', $details->route_id)
					->groupBy('route_id')
					->get();

				if ($get_material_data != '') {
					$fieldss = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$total_gross = isset($material_data->total_gross) ? $material_data->total_gross : 0;
						$total_invoice_value = isset($material_data->total_invoice_value) ? $material_data->total_invoice_value : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;


						$finaltotal_gross += $total_gross;
						$finaltotal_invoice_value += $total_invoice_value;
						$finalnet_total_amount += $net_total_amount;
						$finaltotal_vat += $total_vat;

						$fieldss[$key1] = array(

							'total' => $total_gross,
							'total_invoice_value' => $total_invoice_value,
							'net_total_amount' => $net_total_amount,
							'total_vat' => $total_vat,

						);
					}

					$return_data11[$key][' return_details'] = $fieldss;
					$fieldss = array();
				}

				$fields11[] = array(
					'total' => $finaltotal_gross,
					'total_invoice_value' => $finaltotal_invoice_value,
					'net_total_amount' => $finalnet_total_amount,
					'total_vat' => $finaltotal_vat,
				);
				$return_data12 = $fields11;
				$fields11 = array();
			}

		}

		//   
		//collection

		$get_datad = DB::table('tbl_route_collection_details')
			->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id')
			->select(
				'tbl_route_collection_header.id',
				'tbl_route_collection_header.collection_number',
				DB::raw('SUM(tbl_route_collection_details.paid_amt) as paid_amt'),
				'tbl_route_collection_details.id',
				'tbl_route_collection_details.header_id',
				'tbl_route_collection_header.route_id'
			)
			->whereBetween('tbl_route_collection_header.created_at', [$previousWeek, $formatte])
			->groupBy('tbl_route_collection_header.route_id')
			->get()->all();

		$fields19 = array();
		$fields111 = array();
		$collection = 0;
		foreach ($get_datad as $keys => $detailss) {

			$paid_amts = isset($detailss->paid_amt) ? $detailss->paid_amt : 0;
			$collection += $paid_amts;
			$fields19[$keys] = array(
				'route_id' => $detailss->route_id,
				'paid_amt' => $paid_amts,
			);
		}
		$return_data9 = $fields19;
		$fields111[] = array(
			'total_collection' => $collection,
		);
		$return_data121 = $fields111;
		//end collection


		//daywise

		$get_material_data = DB::table('tbl_route_invoice_header')
			->select(DB::raw('DATE_FORMAT(tbl_route_invoice_header.created_at, "%a") as day'), DB::raw('SUM(footer_total) as footer_total'))
			->whereBetween('created_at', [$previousWeek, $formatte])
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->groupBy('day')
			->get();

		$day_sale = [];
		$final_array = [];

		if (!$get_material_data->isEmpty()) {
			$days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

			foreach ($get_material_data as $day_wise) {
				$day_name = substr($day_wise->day, 0, 3);
				$day_sale[$day_name] = (float) $day_wise->footer_total;
			}

			foreach ($days as $key => $day_name) {
				$total_sales = isset($day_sale[$day_name]) ? $day_sale[$day_name] : 0;
				$final_array[$key]['days'] = $day_name;
				$final_array[$key]['footer_total'] = $total_sales;
			}
		}

		//daywise end

		if (count($get_data) > 0) {
			return array('sale_total' => $return_data1, 'Final_sale_Total' => $return_data2, 'Collection' => $return_data9, 'Final_collection' => $return_data121, 'Return_Total' => $return_data11, 'Final_return_total' => $return_data12, 'day' => $final_array, 'API_Status' => 1, 'Message' => "Weekly Route Wise Sales");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function route_wise_month_data()
	{

		$salesman = DB::table('tbl_salesman_target_header')
			->select('monthaly_target')
			->first();
		$currentMonth = date('m');
		$get_data = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
			->groupBy('route_id')
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->orderBy('route_id', 'DESC')
			->whereMonth('tbl_route_invoice_header.created_at', $currentMonth)
			->get()->all();

		$return_data1 = array();
		$return_data2 = array();
		$return_data11 = array();
		$return_data12 = array();
		$return_data121 = array();
		$return_data9 = array();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['route_code'] = $get_data[$key]->route_code;
				$return_data1[$key]['route_name'] = $get_data[$key]->route_name;

				$get_material_data = DB::table('tbl_route_invoice_header')
					->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
					->whereMonth('created_at', $currentMonth)
					->where('route_id', $details->route_id)
					->where('tbl_route_invoice_header.reverse_flag', '0')
					->where('tbl_route_invoice_header.is_counter', '0')
					->groupBy('route_id')
					->get();

				if ($get_material_data != '') {
					$fields = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
						$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

						$fields[$key1] = array(

							'total' => $footer_total,
							'total_vat' => $total_vat,
							'total_discount' => $total_discount,
							'net_total_amount' => $net_total_amount,
						);
					}

					$return_data1[$key]['Details'] = $fields;
					$fields = array();
				}
			}
		}

		$return_data2 = array();
		$get_datas = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
			->groupBy('is_counter')
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->whereMonth('tbl_route_invoice_header.created_at', $currentMonth)
			->get()->all();

		if ($get_datas != '') {
			foreach ($get_datas as $key => $details) {

				$get_material_data = DB::table('tbl_route_invoice_header')
					->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
					->whereMonth('created_at', $currentMonth)
					->where('tbl_route_invoice_header.reverse_flag', '0')
					->where('tbl_route_invoice_header.is_counter', '0')
					->groupBy('is_counter')
					->get();

				if ($get_material_data != '') {
					$fields1 = array();
					foreach ($get_material_data as $key1 => $material_data) {

						$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
						$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

						$fields1[$key1] = array(

							'total' => $footer_total,
							'total_vat' => $total_vat,
							'total_discount' => $total_discount,
							'net_total_amount' => $net_total_amount,
							'sales_target' => $salesman->monthaly_target,
						);

					}

					$return_data2 = $fields1;
					$fields1 = array();
				}
			}
		}


		//tbl_return_sales_header 

		$get_data1 = DB::table('tbl_return_sales_header')
			->select(
				'tbl_return_sales_header.id',
				'tbl_return_sales_header.return_number',
				'tbl_return_sales_header.salesman_id',
				'tbl_return_sales_header.route_id',
				'tbl_return_sales_header.invoice_date',
				'tbl_return_sales_header.customer_id'
			)
			->groupBy('route_id')
			->orderBy('route_id', 'DESC')
			->whereMonth('tbl_return_sales_header.created_at', $currentMonth)
			->get()->all();


		if ($get_data1 != '') {
			$finaltotal_gross = 0;
			$finaltotal_invoice_value = 0;
			$finalnet_total_amount = 0;
			$finaltotal_vat = 0;
			foreach ($get_data1 as $key => $details) {

				$return_data11[$key]['route_id'] = $get_data1[$key]->route_id;
				$return_data11[$key]['return_number'] = $get_data1[$key]->return_number;
				$return_data11[$key]['customer_id'] = $get_data1[$key]->customer_id;

				$get_material_data = DB::table('tbl_return_sales_header')
					->select('route_id', DB::raw('SUM(total_gross) as total_gross'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(net_total_amount) as net_total_amount'), DB::raw('SUM(total_vat) as total_vat'))
					->whereMonth('tbl_return_sales_header.created_at', $currentMonth)
					->where('route_id', $details->route_id)
					->groupBy('route_id')
					->get();

				if ($get_material_data != '') {
					$fieldss = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$total_gross = isset($material_data->total_gross) ? $material_data->total_gross : 0;
						$total_invoice_value = isset($material_data->total_invoice_value) ? $material_data->total_invoice_value : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;


						$finaltotal_gross += $total_gross;
						$finaltotal_invoice_value += $total_invoice_value;
						$finalnet_total_amount += $net_total_amount;
						$finaltotal_vat += $total_vat;

						$fieldss[$key1] = array(

							'total' => $total_gross,
							'total_invoice_value' => $total_invoice_value,
							'net_total_amount' => $net_total_amount,
							'total_vat' => $total_vat,

						);
					}

					$return_data11[$key][' return_details'] = $fieldss;
					$fieldss = array();
				}

				$fields11[] = array(
					'total' => $finaltotal_gross,
					'total_invoice_value' => $finaltotal_invoice_value,
					'net_total_amount' => $finalnet_total_amount,
					'total_vat' => $finaltotal_vat,
				);
				$return_data12 = $fields11;
				$fields11 = array();
			}

		}

		//

		//collection

		$get_datad = DB::table('tbl_route_collection_details')
			->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id')
			->select(
				'tbl_route_collection_header.id',
				'tbl_route_collection_header.collection_number',
				DB::raw('SUM(tbl_route_collection_details.paid_amt) as paid_amt'),
				'tbl_route_collection_details.id',
				'tbl_route_collection_details.header_id',
				'tbl_route_collection_header.route_id'
			)
			->whereMonth('tbl_route_collection_header.created_at', $currentMonth)
			->groupBy('tbl_route_collection_header.route_id')
			->get()->all();

		$fields19 = array();
		$fields111 = array();
		$collection = 0;
		foreach ($get_datad as $keys => $detailss) {

			$paid_amts = isset($detailss->paid_amt) ? $detailss->paid_amt : 0;
			$collection += $paid_amts;
			$fields19[$keys] = array(
				'route_id' => $detailss->route_id,
				'paid_amt' => $paid_amts,
			);
		}
		$return_data9 = $fields19;
		$fields111[] = array(
			'total_collection' => $collection,
		);
		$return_data121 = $fields111;
		//end collection


		//monthwise

		$get_material_data1 = DB::table('tbl_route_invoice_header')
			->select(
				DB::raw('MONTHNAME(tbl_route_invoice_header.created_at) as month'),
				DB::raw('SUM(footer_total) as footer_total')
			)
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->whereMonth('tbl_route_invoice_header.created_at', $currentMonth)
			->groupBy('month')
			->get();

		$month_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {
			$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

			foreach ($get_material_data1 as $month_wise) {
				$month_name = substr($month_wise->month, 0, 3);
				$month_sale[$month_name] = (float) $month_wise->footer_total;
			}

			foreach ($months as $key => $month_name) {
				$total_sales = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['month_name'] = $month_name;
				$final_array[$key]['footer_total'] = $total_sales;
			}
		}

		//monthwise end

		if (count($get_data) > 0) {
			return array(
				'sale_total' => $return_data1,
				'Final_sale_Total' => $return_data2,
				'Collection' => $return_data9,
				'Final_total_collection' => $return_data121,
				'Return_Total' => $return_data11,
				'Final_return_total' => $return_data12,
				'month' => $final_array,
				'API_Status' => 1,
				'Message' => "Monthly Route Wise Sales"
			);
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	//daily data 
	public function daily_route_wise_sells()
	{

		$txt = date('t');
		$salesman = DB::table('tbl_salesman_target_header')
			->select('monthaly_target')
			->first();
		$salesman = $salesman->monthaly_target;
		$salesman_target = (floor($salesman / $txt));


		$currentDate = now()->toDateString();

		$fields = array();
		$return_data1 = array();
		$fields1 = array();
		$return_data2 = array();
		$return_data9 = array();
		$return_data11 = array();
		$return_data12 = array();
		$return_data121 = array();
		$get_data = DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->orderBy('route_id', 'DESC')
			->whereDate('tbl_route_invoice_header.created_at', '=', $currentDate)
			->groupBy('route_id')
			->get()->all();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['route_code'] = $get_data[$key]->route_code;
				$return_data1[$key]['route_name'] = $get_data[$key]->route_name;

				$get_material_data = DB::table('tbl_route_invoice_header')
					->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
					->whereDate('tbl_route_invoice_header.created_at', '=', $currentDate)
					->where('route_id', $details->route_id)
					->where('tbl_route_invoice_header.reverse_flag', '0')
					->where('tbl_route_invoice_header.is_counter', '0')
					->groupBy('route_id')
					->get();

				if ($get_material_data != '') {
					$fields = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
						$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

						$fields[$key1] = array(

							'total' => $footer_total,
							'total_vat' => $total_vat,
							'total_discount' => $total_discount,
							'net_total_amount' => $net_total_amount,
						);
					}

					$return_data1[$key]['Details'] = $fields;
					$fields = array();
				}
			}

			$get_datas = DB::table('tbl_route_invoice_header')
				->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
				->select('tbl_route_invoice_header.id', 'tbl_route_invoice_header.invoice_number', 'tbl_route_invoice_header.route_id', 'tbl_route_invoice_header.invoice_date', 'tbl_route.route_code', 'tbl_route.route_name')
				->groupBy('is_counter')
				->where('tbl_route_invoice_header.reverse_flag', '0')
				->where('tbl_route_invoice_header.is_counter', '0')
				->whereDate('tbl_route_invoice_header.created_at', '=', $currentDate)
				->get();

			if ($get_datas != '') {
				foreach ($get_datas as $key => $details) {
					$get_material_data = DB::table('tbl_route_invoice_header')
						->select('route_id', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
						->whereDate('tbl_route_invoice_header.created_at', '=', $currentDate)
						->where('tbl_route_invoice_header.reverse_flag', '0')
						->where('tbl_route_invoice_header.is_counter', '0')
						->groupBy('is_counter')
						->get();

					if ($get_material_data != '') {
						$fields1 = array();
						foreach ($get_material_data as $key1 => $material_data) {
							$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
							$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
							$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
							$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;
						}

						$fields1[] = array(
							'total' => $footer_total,
							'total_vat' => $total_vat,
							'total_discount' => $total_discount,
							'net_total_amount' => $net_total_amount,
							'salesman_target' => $salesman_target,
						);

						$return_data2 = $fields1;
						$fields1 = array();
					}
				}
			}

		}

		//tbl_return_sales_header

		$get_data1 = DB::table('tbl_return_sales_header')
			->select(
				'tbl_return_sales_header.id',
				'tbl_return_sales_header.return_number',
				'tbl_return_sales_header.salesman_id',
				'tbl_return_sales_header.route_id',
				'tbl_return_sales_header.invoice_date',
				'tbl_return_sales_header.customer_id'
			)
			->groupBy('route_id')
			->orderBy('route_id', 'DESC')
			->whereDate('tbl_return_sales_header.created_at', '=', $currentDate)
			->get()->all();

		if ($get_data1 != '') {
			$finaltotal_gross = 0;
			$finaltotal_invoice_value = 0;
			$finalnet_total_amount = 0;
			$finaltotal_vat = 0;
			foreach ($get_data1 as $key => $details) {

				$return_data11[$key]['route_id'] = $get_data1[$key]->route_id;
				$return_data11[$key]['return_number'] = $get_data1[$key]->return_number;
				$return_data11[$key]['customer_id'] = $get_data1[$key]->customer_id;

				$get_material_data = DB::table('tbl_return_sales_header')
					->select('route_id', DB::raw('SUM(total_gross) as total_gross'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(net_total_amount) as net_total_amount'), DB::raw('SUM(total_vat) as total_vat'))
					->whereDate('tbl_return_sales_header.created_at', '=', $currentDate)
					->where('route_id', $details->route_id)
					->groupBy('route_id')
					->get();

				if ($get_material_data != '') {
					$fieldss = array();
					foreach ($get_material_data as $key1 => $material_data) {
						$total_gross = isset($material_data->total_gross) ? $material_data->total_gross : 0;
						$total_invoice_value = isset($material_data->total_invoice_value) ? $material_data->total_invoice_value : 0;
						$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;
						$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;

						$finaltotal_gross += $total_gross;
						$finaltotal_invoice_value += $total_invoice_value;
						$finalnet_total_amount += $net_total_amount;
						$finaltotal_vat += $total_vat;

						$fieldss[$key1] = array(

							'total' => $total_gross,
							'total_invoice_value' => $total_invoice_value,
							'net_total_amount' => $net_total_amount,
							'total_vat' => $total_vat,

						);
					}

					$return_data11[$key][' return_details'] = $fieldss;
					$fieldss = array();
				}

				$fields11[] = array(
					'total' => $finaltotal_gross,
					'total_invoice_value' => $finaltotal_invoice_value,
					'net_total_amount' => $finalnet_total_amount,
					'total_vat' => $finaltotal_vat,
				);
				$return_data12 = $fields11;
				$fields11 = array();
			}


		}
		//

		//collection

		$get_datad = DB::table('tbl_route_collection_details')
			->leftJoin('tbl_route_collection_header', 'tbl_route_collection_details.header_id', '=', 'tbl_route_collection_header.id')
			->select(
				'tbl_route_collection_header.id',
				'tbl_route_collection_header.collection_number',
				DB::raw('SUM(tbl_route_collection_details.paid_amt) as paid_amt'),
				'tbl_route_collection_details.id',
				'tbl_route_collection_details.header_id',
				'tbl_route_collection_header.route_id'
			)
			->whereDate('tbl_route_collection_header.created_at', '=', $currentDate)
			->groupBy('tbl_route_collection_header.route_id')
			->get()->all();

		$fields19 = array();
		$fields111 = array();
		$collection = 0;
		foreach ($get_datad as $keys => $detailss) {

			$paid_amts = isset($detailss->paid_amt) ? $detailss->paid_amt : 0;
			$collection += $paid_amts;
			$fields19[$keys] = array(
				'route_id' => $detailss->route_id,
				'paid_amt' => $paid_amts,
			);
		}
		$return_data9 = $fields19;
		$fields111[] = array(
			'total_collection' => $collection,
		);
		$return_data121 = $fields111;
		//end collection

		// Hourly
		//   $get_material_data = DB::table('tbl_route_order_header')
		//   ->select(
		// 	  DB::raw('HOUR(tbl_route_order_header.created_at) as hour'),
		// 	  DB::raw('SUM(footer_total) as footer_total')
		//   )
		//   ->whereDate('tbl_route_order_header.created_at', $currentDate)
		//   ->groupBy('hour')
		//   ->get();

		$get_material_data2 = DB::table('tbl_route_invoice_header')
			->select(
				DB::raw('HOUR(tbl_route_invoice_header.created_at) as hour'),
				DB::raw('SUM(footer_total) as footer_total')
			)
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->whereDate('tbl_route_invoice_header.created_at', '=', $currentDate)
			->groupBy('hour')
			->get();

		$hourly_sale = [];
		$final_array_hourly = [];

		if (!$get_material_data2->isEmpty()) {
			$hours = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24];

			foreach ($hours as $key => $hour) {
				$formatted_hour = $hour;
				$hourly_sale[$formatted_hour] = 0;
			}
			foreach ($get_material_data2 as $hourly_wise) {
				$formatted_hour = $hourly_wise->hour;
				$hourly_sale[$formatted_hour] = (float) $hourly_wise->footer_total;
			}

			foreach ($hourly_sale as $hour => $total_sales) {

				$final_array_hourly[] = [
					'hour' => (string) $hour,
					'footer_total' => $total_sales,
				];
			}

		}

		// Hourly end

		if (count($get_data) > 0) {
			return array(
				'sale_total' => $return_data1,
				'Final_Total' => $return_data2,
				'Collection' => $return_data9,
				'Final_total_collection' => $return_data121,
				'Return_Total' => $return_data11,
				'Final_return_total' => $return_data12,
				'hour' => $final_array_hourly,
				'API_Status' => 1,
				'Message' => "Daily Route Wise Sales"
			);
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	//

	private function truncate_number($number, $precision = 2)
	{
		if (2 == (int) $number) {
			return $number;
		}
		$negative = $number / abs($number);
		$number = abs($number);
		$precision = pow(10, $precision);
		return floor($number * $precision) / $precision * $negative;
	}
	//all data get 

	public function get_all_route_order_data(Request $request)
	{
		$role = mobile_login_role_info($request->user_id);

		$currentMonths = Carbon::now();
		$currentMonth = $currentMonths->subMonth();

		$fields = array();
		$return_data1 = array();
		$return_data2 = array();
		$currentMonth = date('m');
		$year = date("Y");

		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('COUNT(tbl_route_order_header.status) as total_approved'), 'tbl_route_order_header.status', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			->whereYear('tbl_route_order_header.created_at', '=', $year);
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'approved') {
					$total_approved += $material_data->total_approved;

				} elseif ($material_data->status == 'pending') {
					$total_pending += $material_data->total_approved;
				}

			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_approved' => number_format($total_approved, 2),
			'total_pending' => number_format($total_pending, 2),
		);
		$return_data2 = $fields1;
		$fields1 = array();

		//monthwise

		$query1 = DB::table('tbl_route_order_header')
			->select(
				DB::raw('SUM(footer_total) as footer_total')
				,
				DB::raw('YEAR(tbl_route_order_header.created_at) year, MONTHNAME(tbl_route_order_header.created_at) month')
			)

			->whereYear('created_at', '=', $year);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query1->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data1 = $query1->groupby('year', 'month')->get();

		$month_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {

			foreach ($get_material_data1 as $month_wise) {

				$month_sale[$month_wise->month] = (float) $month_wise->footer_total;
			}

			/* 			  $day=cal_days_in_month(CAL_GREGORIAN,$currentMonth,$year);

										 if($currentMonth<=9){
											   $f_date=$year.'-'.$currentMonth.'-01';
											   $l_date=$year.'-'.$currentMonth.'-'.$day;
										 }else{
											   $f_date=$year.'-'.$currentMonth.'-01';
											   $l_date=$year.'-'.$currentMonth.'-'.$day;
										  } 

										 $first_date     = date($f_date);
										 $last_date      = date($l_date);
									   
										while($first_date <= $last_date) {
										   
											  $days[] =$first_date;
											  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
										  }  */
			$month = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
			foreach ($month as $key => $month_name) {
				$total_sales = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['date'] = $month_name;
				$final_array[$key]['footer_total'] = $total_sales;
			}

		}

		//monthwise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'month' => $final_array, 'API_Status' => 1, 'Message' => "All  Route Order Data Retrieved Successfully");
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}


	public function get_daily_route_order_data(Request $request)
	{



		$role = mobile_login_role_info($request->user_id);

		$currentDate = date('Y-m-d');

		$fields = array();
		$return_data1 = array();
		$return_data2 = array();

		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('COUNT(tbl_route_order_header.status) as total_approved'), 'tbl_route_order_header.status', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			->whereDate('tbl_route_order_header.created_at', [$currentDate]);
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'approved') {
					$total_approved += $material_data->total_approved;

				} elseif ($material_data->status == 'pending') {
					$total_pending += $material_data->total_approved;
				}

			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_approved' => number_format($total_approved, 2),
			'total_pending' => number_format($total_pending, 2),
		);
		$return_data2 = $fields1;
		$fields1 = array();

		// Hourly
		$query1 = DB::table('tbl_route_order_header')
			->select(DB::raw('HOUR(tbl_route_order_header.created_at) as hour'), DB::raw('SUM(footer_total) as footer_total'))
			->whereDate('tbl_route_order_header.created_at', $currentDate);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query1->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data1 = $query1->groupBy('hour')->get();

		$hourly_sale = [];
		$final_array_hourly = [];

		if (!$get_material_data1->isEmpty()) {
			$hours = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24'];

			foreach ($hours as $hour) {
				$formatted_hour = sprintf('%02d', $hour);
				$hourly_sale[$formatted_hour] = 0;
			}

			foreach ($get_material_data1 as $hourly_wise) {
				$formatted_hour = sprintf('%02d', $hourly_wise->hour);
				$hourly_sale[$formatted_hour] = (float) $hourly_wise->footer_total;
			}

			foreach ($hourly_sale as $hour => $total_sales) {
				$final_array_hourly[] = [
					'hour' => $hour,
					'footer_total' => number_format($total_sales, 2),
				];
			}
		}

		// Hourly end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'hour' => $final_array_hourly, 'API_Status' => 1, 'Message' => "Daily Route Order Data Retrieved Successfully");
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function get_weekly_route_order_data(Request $request)
	{
		$role = mobile_login_role_info($request->user_id);
		$fromdate = Carbon::now();
		$formatte = date("Y-m-d", strtotime("+0 day"));
		$previousWeek = Carbon::now()->subWeek()->toDateString();
 
		$fields = array();
		$return_data1 = array();
		$fields1 = array();
		$return_data2 = array();
		$currentMonth = date('m');
		$startOfWeek = Carbon::now()->startOfWeek()->toDateTimeString(); // Start of the current week (Monday 00:00:00)
		$endOfWeek   = Carbon::now()->endOfWeek()->toDateTimeString();   // End of the current week (Sunday 23:59:59)
		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('COUNT(tbl_route_order_header.status) as total_approved'), 'tbl_route_order_header.status', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			->whereBetween('tbl_route_order_header.created_at', [$startOfWeek, $endOfWeek]);
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'approved') {
					$total_approved += $material_data->total_approved;

				} elseif ($material_data->status == 'pending') {
					$total_pending += $material_data->total_approved;
				}

			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_approved' => number_format($total_approved, 2),
			'total_pending' => number_format($total_pending, 2),
		);
		$return_data2 = $fields1;
		$fields1 = array();

		//daywise

		$query1 = DB::table('tbl_route_order_header')
			->select(DB::raw('DATE_FORMAT(tbl_route_order_header.created_at, "%a") as day'), DB::raw('SUM(footer_total) as footer_total'), DB::raw('MONTHNAME(tbl_route_order_header.created_at) as month'))
			//->whereBetween('tbl_route_order_header.created_at', [$previousWeek, $formatte]);
			->whereBetween('tbl_route_order_header.created_at', [$startOfWeek, $endOfWeek]);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query1->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data1 = $query1->groupBy('month', 'day')->get();

		$day_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {
			$days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat','Sun'];

			foreach ($get_material_data1 as $day_wise) {
				$day_name = substr($day_wise->day, 0, 3);
				$day_sale[$day_name] = (float) $day_wise->footer_total;
			}

			foreach ($days as $key => $day_name) {
				$total_sales = isset($day_sale[$day_name]) ? $day_sale[$day_name] : 0;
				$final_array[$key]['days'] = $day_name;
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);
			}
		}

		//daywise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'day' => $final_array, 'API_Status' => 1, 'Message' => "Weekly Route Order Data Retrieved Successfully");
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function get_monthly_route_order_data(Request $request)
	{
		$role = mobile_login_role_info($request->user_id);

		$currentMonth = date('m');

		$fromdate = Carbon::now();
		$formatte = date("Y-m-d", strtotime("+0 day"));
		$previousWeek = Carbon::now()->subMonth()->toDateString();
		$startOfMonth = Carbon::now()->startOfMonth()->toDateTimeString(); // Start of the current month (1st day 00:00:00)
		$endOfMonth   = Carbon::now()->endOfMonth()->toDateTimeString();   // End of the current month (last day 23:59:59)

// dd($startOfMonth, $endOfMonth);


		$fields = array();
		$return_data2 = array();
		$year = date("Y");

		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('COUNT(tbl_route_order_header.status) as total_approved'), 'tbl_route_order_header.status', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			//->whereBetween('tbl_route_order_header.created_at', [$previousWeek, $formatte]);
			->whereBetween('tbl_route_order_header.created_at', [$startOfMonth, $endOfMonth]);
			
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'approved') {
					$total_approved += $material_data->total_approved;

				} elseif ($material_data->status == 'pending') {
					$total_pending += $material_data->total_approved;
				}

			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_approved' => number_format($total_approved, 2),
			'total_pending' => number_format($total_pending, 2),
		);
		$return_data2 = $fields1;
		$fields1 = array();

		//monthwise

		$query1 = DB::table('tbl_route_order_header')
			->select(DB::raw('YEAR(tbl_route_order_header.created_at) year, DATE(tbl_route_order_header.created_at) day'), DB::raw('SUM(footer_total) as footer_total'))
			//->whereMonth('created_at', $currentMonth)
			->whereBetween('tbl_route_order_header.created_at', [$startOfMonth, $endOfMonth]);

			//->whereYear('created_at', '=', $year);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query1->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data1 = $query1->groupby('year', 'day')->get();

		$month_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {

			foreach ($get_material_data1 as $month_wise) {

				$month_sale[$month_wise->day] = (float) $month_wise->footer_total;
			}

			$day = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $year);

			if ($currentMonth <= 9) {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			} else {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			}

			$first_date = date($f_date);
			$last_date = date($l_date);

			while ($first_date <= $last_date) {

				$days[] = $first_date;
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			}

			foreach ($days as $key => $month_wise) {
				$total_sales = isset($month_sale[$month_wise]) ? $month_sale[$month_wise] : 0;
				$final_array[$key]['date'] = date('d', strtotime($month_wise));
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);


			}

		}

		//monthwise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'month' => $final_array, 'API_Status' => 1, 'Message' => "Monthly Route Order Data Retrieved Successfully");
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}


	public function shelfDisplayDetails($id)
	{
		$shelfDisplay = ShelfDisplayModel::select('tbl_shelf_display.company_id', 'tbl_shelf_display.name', 'tbl_shelf_display.valid_from', 'tbl_shelf_display.valid_to', 'tbl_shelf_display.height', 'tbl_shelf_display.width', 'tbl_shelf_display.depth', 'tbl_shelf_display.capacity', 'tbl_shelf_display.region', 'tbl_shelf_display.sub_region', 'tbl_shelf_display.customer', 'tbl_shelf_display.status', 'tbl_customer.customer_type', 'tbl_customer.route_id', 'tbl_customer.customer_code', 'tbl_customer.customer_name', 'tbl_region.region_code', 'tbl_region.region_name', 'tbl_sub_region.sub_region_code', 'tbl_sub_region.sub_region_name', 'tbl_route.route_code', 'tbl_route.route_name', 'tbl_customer_type.customer_type_code', 'tbl_customer_type.customer_type_name', 'tbl_shelf_display.id as shelf_id', 'tbl_salesman.id as sales_id', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name')
			->leftjoin('tbl_customer', 'tbl_shelf_display.customer', '=', 'tbl_customer.id')
			// ->leftJoin('tbl_customer', function ($join) {
			// 	$join->on(DB::raw('FIND_IN_SET(tbl_customer.id, tbl_shelf_display.customer)'), '>', DB::raw('0'));
			// })
			->leftjoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
			->leftjoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftjoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftjoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftjoin('tbl_salesman', 'tbl_route.id', '=', 'tbl_salesman.route_id')
			->where('tbl_salesman.id', $id)
			->where('tbl_salesman.salesman_type_id', '=', '3')
			->get();

		$final_array = array();
		foreach ($shelfDisplay as $key => $shelfDisplay_name) {
			$final_array[$key]['company_id'] = $shelfDisplay_name->company_id;
			$final_array[$key]['shelf_id'] = $shelfDisplay_name->shelf_id;
			$final_array[$key]['name'] = $shelfDisplay_name->name;
			$final_array[$key]['valid_from'] = $shelfDisplay_name->valid_from;
			$final_array[$key]['valid_to'] = $shelfDisplay_name->valid_to;
			$final_array[$key]['height'] = $shelfDisplay_name->height;
			$final_array[$key]['width'] = $shelfDisplay_name->width;
			$final_array[$key]['depth'] = $shelfDisplay_name->depth;
			$final_array[$key]['capacity'] = $shelfDisplay_name->capacity;
			$final_array[$key]['region'] = $shelfDisplay_name->region;
			$final_array[$key]['sub_region'] = $shelfDisplay_name->sub_region;
			$final_array[$key]['customer_id'] = $shelfDisplay_name->customer;
			$final_array[$key]['status'] = $shelfDisplay_name->status;
			$final_array[$key]['merchanding_id'] = $shelfDisplay_name->sales_id;
			$final_array[$key]['route_id'] = $shelfDisplay_name->route_id;
			// $final_array[$key]['customer_code']        = $shelfDisplay_name->customer_code;
			// $final_array[$key]['customer_name']        = $shelfDisplay_name->customer_name;
			$final_array[$key]['region_code'] = $shelfDisplay_name->region_code;
			$final_array[$key]['region_name'] = $shelfDisplay_name->region_name;
			$final_array[$key]['sub_region_code'] = $shelfDisplay_name->sub_region_code;
			$final_array[$key]['sub_region_name'] = $shelfDisplay_name->sub_region_name;
			$final_array[$key]['route_code'] = $shelfDisplay_name->route_code;
			$final_array[$key]['route_name'] = $shelfDisplay_name->route_name;
			$final_array[$key]['merchanding_code'] = $shelfDisplay_name->salesman_code;
			$final_array[$key]['merchanding_name'] = $shelfDisplay_name->salesman_name;
		}

		if ($shelfDisplay->isNotEmpty()) {
			return [
				'details' => $final_array,
				'API_Status' => 1,
				'Message' => "Shelf Display Data Retrieved Successfully",
			];
		} else {
			return [
				'details' => [],
				'API_Status' => 0,
				'Message' => "No Data Found",
			];
		}
	}


	public function assign_product_Details($id)
	{

		$shelfDisplay = DB::table('tbl_assign_material_header as material')
			->select('material.id', 'material.company_id', 'material.customer_name', 'material.shelf_display', 'material.brand_id', 'tbl_customer.customer_type', 'tbl_customer.route_id', 'tbl_customer_type.customer_type_code', 'tbl_customer_type.customer_type_name', 'tbl_route.route_code', 'tbl_route.route_name', 'tbl_customer.customer_code', 'tbl_customer.customer_name as names', 'tbl_salesman.id as sales_id', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name')
			->leftjoin('tbl_customer', 'material.customer_name', '=', 'tbl_customer.id')
			->leftjoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftjoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftjoin('tbl_shelf_display', 'material.shelf_display', '=', 'tbl_shelf_display.id')
			->leftjoin('tbl_salesman', 'tbl_route.id', '=', 'tbl_salesman.route_id')
			->where('tbl_salesman.id', $id)
			->where('tbl_salesman.salesman_type_id', '=', '3')
			->get();

		$combinedArray = [];

		foreach ($shelfDisplay as $key => $shelfDisplayName) {
			$shelfDisplayDetails = DB::table('tbl_assign_material_details')
				->select('tbl_assign_material_details.*', 'tbl_material_master.material_code as code', 'tbl_material_master.material_name')
				->leftjoin('tbl_material_master', 'tbl_assign_material_details.material_code', '=', 'tbl_material_master.id')
				->where('tbl_assign_material_details.header_id', $shelfDisplayName->id)
				->get();

			$combinedArray[$key]['header'] = [
				'id' => $shelfDisplayName->id,
				'company_id' => $shelfDisplayName->company_id,
				'customer_id' => $shelfDisplayName->customer_name,
				'shelf_display' => $shelfDisplayName->shelf_display,
				'brand_id' => $shelfDisplayName->brand_id,
				'merchanding_id' => $shelfDisplayName->sales_id,
				'route_id' => $shelfDisplayName->route_id,
				'route_code' => $shelfDisplayName->route_code,
				'route_name' => $shelfDisplayName->route_name,
				'customer_code' => $shelfDisplayName->customer_code,
				'customer_name' => $shelfDisplayName->names,
				'merchanding_code' => $shelfDisplayName->salesman_code,
				'merchanding_name' => $shelfDisplayName->salesman_name,

			];

			$combinedArray[$key]['details'] = [];

			foreach ($shelfDisplayDetails as $key1 => $shelfDisplayDetailsName) {
				$combinedArray[$key]['details'][] = [
					'header_id' => $shelfDisplayDetailsName->header_id,
					'material_id' => $shelfDisplayDetailsName->material_code,
					'material_code' => $shelfDisplayDetailsName->code,
					'material_name' => $shelfDisplayDetailsName->material_name,
					'uom' => $shelfDisplayDetailsName->uom,
					'qty' => $shelfDisplayDetailsName->qty,
					'capacity' => $shelfDisplayDetailsName->capacity,
					'no_of_phashing' => $shelfDisplayDetailsName->no_of_phashing,

				];
			}
		}

		if (!empty($combinedArray)) {
			return [
				'product_details' => $combinedArray,
				'API_Status' => 1,
				'Message' => "Assign Product Data Retrieved Successfully",
			];
		} else {
			return [
				'product_details' => [],
				'API_Status' => 0,
				'Message' => "No Data Found",
			];
		}
	}


	public function get_assign_inventry_detals($id)
	{

		$shelfDisplay = DB::table('tbl_assign_inventory_header as material')
			->select('material.id', 'material.company_id', 'material.customer', 'tbl_customer.customer_type', 'tbl_customer.route_id', 'tbl_customer_type.customer_type_code', 'tbl_customer_type.customer_type_name', 'tbl_route.route_code', 'tbl_route.route_name', 'tbl_customer.customer_code', 'tbl_customer.customer_name', 'tbl_salesman.id as sales_id', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name')
			->leftjoin('tbl_customer', 'material.customer', '=', 'tbl_customer.id')
			->leftjoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftjoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftjoin('tbl_salesman', 'tbl_route.id', '=', 'tbl_salesman.route_id')
			->where('tbl_salesman.id', $id)
			->where('tbl_salesman.salesman_type_id', '=', '3')
			->get();

		$combinedArray = [];

		foreach ($shelfDisplay as $key => $shelfDisplayName) {
			$shelfDisplayDetails = DB::table('tbl_assign_inventory_details')
				->select('tbl_assign_inventory_details.header_id', 'tbl_material_master.material_code as code', 'tbl_material_master.material_name', 'tbl_unit_of_measurement.unit_notation', 'tbl_assign_inventory_details.material')
				->leftjoin('tbl_material_master', 'tbl_assign_inventory_details.material', '=', 'tbl_material_master.id')
				->leftjoin('tbl_unit_of_measurement', 'tbl_assign_inventory_details.uom', '=', 'tbl_unit_of_measurement.id')
				->where('tbl_assign_inventory_details.header_id', $shelfDisplayName->id)
				->get();

			$combinedArray[$key]['header'] = [
				'company_id' => $shelfDisplayName->company_id,
				'customer_id' => $shelfDisplayName->customer,
				'merchanding_id' => $shelfDisplayName->sales_id,
				'route_id' => $shelfDisplayName->route_id,
				'route_code' => $shelfDisplayName->route_code,
				'route_name' => $shelfDisplayName->route_name,
				'customer_code' => $shelfDisplayName->customer_code,
				'customer_name' => $shelfDisplayName->customer_name,
				'merchanding_code' => $shelfDisplayName->salesman_code,
				'merchanding_name' => $shelfDisplayName->salesman_name,
			];

			$combinedArray[$key]['details'] = [];

			foreach ($shelfDisplayDetails as $key1 => $shelfDisplayDetailsName) {
				$combinedArray[$key]['details'][] =
					[
						'header_id' => $shelfDisplayDetailsName->header_id,
						'material_id' => $shelfDisplayDetailsName->material,
						'material_code' => $shelfDisplayDetailsName->code,
						'material_name' => $shelfDisplayDetailsName->material_name,
						'uom' => $shelfDisplayDetailsName->unit_notation,
					];
			}
		}

		if (!empty($combinedArray)) {
			return [
				'inventry_details' => $combinedArray,
				'API_Status' => 1,
				'Message' => "Assign Back Inventory Data Retrieved Successfully",
			];
		} else {
			return [
				'inventry_details' => [],
				'API_Status' => 0,
				'Message' => "No Data Found",
			];
		}

	}

	public function shelf_expiry_details(Request $request)
	{
		$current = Carbon::now();
		DB::beginTransaction();
		try {

			foreach ($request['Item'] as $item) {

				$data = array(
					'shelf_display_id' => $item['shelf_display_id'],
					'item_id' => $item['item_id'],
					'uom' => $item['uom'],
					'qty' => $item['qty'],
					'expiry_date' => $item['expiry_date'],
					'merchanding_id' => $item['merchanding_id'],
					'route_id' => $item['route_id'],
					'customer_id' => $item['customer_id'],
					'created_at' => $current
				);

				$header = ShelfExpiryDetails::insertGetId($data);

				if (!$header) {

					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Data Not Inserted");
				}
			}

			if ($header) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}

	public function shelf_damage_details(Request $request)
	{

		$current = Carbon::now();
		DB::beginTransaction();
		try {

			foreach ($request['Item'] as $item) {

				$data = array(
					'shelf_display_id' => $item['shelf_display_id'],
					'item_id' => $item['item_id'],
					'uom' => $item['uom'],
					'damage_item' => $item['damage_item'],
					'expire_item' => $item['expire_item'],
					'seleable_item' => $item['seleable_item'],
					'damage_date' => $item['damage_date'],
					'merchanding_id' => $item['merchanding_id'],
					'route_id' => $item['route_id'],
					'customer_id' => $item['customer_id'],
					'created_at' => $current
				);

				$header = ShelfDamagedDetails::insertGetId($data);

				if (!$header) {

					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Data Not Inserted");
				}
			}

			if ($header) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}

	public function daily_item_visit(Request $request)
	{


		$current = Carbon::now();
		DB::beginTransaction();
		try {
			// $data=array(
			// 	'shelf_display_id' => $request->shelf_display_id,
			// 	'item_id'          => $request->item_id,
			// 	'uom'              => $request->uom,
			// 	'total_stock'      => $request->total_stock,
			// 	'seleble_qty'      => $request->seleble_qty,
			// 	'out_qty'          => $request->out_qty,
			// 	'fill_qty'         => $request->fill_qty,
			// 	'visit_date'       => $request->visit_date,
			// 	'merchanding_id'   => $request->merchanding_id,
			// 	'route_id'         => $request->route_id,
			// 	'customer_id'      => $request->customer_id,
			// 	'created_at'       => $current
			// );

			// $header =DailyItemVisit::insertGetId($data);


			foreach ($request['Item'] as $item) {

				$data = array(
					'shelf_display_id' => $item['shelf_display_id'],
					'item_id' => $item['item_id'],
					'uom' => $item['uom'],
					'total_stock' => $item['total_stock'],
					'seleble_qty' => $item['seleble_qty'],
					'is_out_of_stock' => $item['is_out_of_stock'],
					'capacity' => $item['capacity'],
					'fill_qty' => $item['fill_qty'],
					'visit_date' => $item['visit_date'],
					'merchanding_id' => $item['merchanding_id'],
					'route_id' => $item['route_id'],
					'customer_id' => $item['customer_id'],
					'created_at' => $current
				);

				$header = DailyItemVisit::insertGetId($data);

				if (!$header) {

					DB::rollback();
					return array('API_Status' => 0, 'Message' => "Data Not Inserted");
				}
			}
			if ($header) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}


	public function tbl_assign_back_inventory(Request $request)
	{
		$current = Carbon::now();
		DB::beginTransaction();
		try {

			//  dd($request);

			foreach ($request->data as $key) {

				if (is_array($key)) {
					$postdata = new StockInStore();
					// $postdata->req_id=$key['id'];
					$postdata->customer_id = $key['cust_id'];
					$postdata->item = $key['item_id'];
					$postdata->qty = $key['qty'];
					$postdata->uom = $key['uom'];

					$postdata->save();
				}
			}


			if (!$postdata) {

				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

			if ($postdata) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}
	}


	public function assign_tasklist($id)
	{
		$fields = array();
		$return_data1 = array();
		$get_data = AssignTasklistModel::
			leftJoin('tbl_salesman', 'tbl_salesman.id', '=', 'tbl_assign_task_list.merchandiser_id')
			->select('tbl_assign_task_list.*', 'tbl_salesman.salesman_name', 'tbl_salesman.salesman_code', 'tbl_salesman.id as c_id')
			->whereRaw("FIND_IN_SET(?, merchandiser_id)", [$id])->get();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['assign_task_code'] = $details->assign_task_code;
				$return_data1[$key]['valied_from'] = $details->valied_from;
				$return_data1[$key]['valied_to'] = $details->valied_to;
				$return_data1[$key]['created_at'] = $details->created_at;
				$return_data1[$key]['updated_at'] = $details->updated_at;
				$return_data1[$key]['merchandiser_id'] = $details->c_id;
				$return_data1[$key]['salesman_name'] = $details->salesman_name;
				$return_data1[$key]['salesman_code'] = $details->salesman_code;

				$get_material_data = DB::table('tbl_assign_task')
					->whereIn('id', explode(",", $details->task))->get();
				if ($get_material_data != '') {
					foreach ($get_material_data as $key1 => $load_details1) {
						$fields[$key1] =
							array( //this array must be created dynamic 
								'task_id' => $get_material_data[$key1]->id,
								'task_code' => $get_material_data[$key1]->task_code,
								'assign_task_name' => $get_material_data[$key1]->assign_task_name,
								'assign_task_description' => $get_material_data[$key1]->assign_task_description,
								'status' => $get_material_data[$key1]->status,
								'created_at' => $get_material_data[$key1]->created_at,
							);
					}
					$return_data1[$key]['task_details'] = $fields;
					$fields = array();
				}
			}
		}
		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Assign Task List Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Assign Task Not Available");
		}
	}


	public function complete_task(Request $request)
	{
		if (!empty($request->task_id)) {
			$task_id = is_array($request->task_id) ? implode(",", $request->task_id) : $request->task_id;
		} else {
			$task_id = "0";
		}
		DB::beginTransaction();
		try {

			$data = new Assign_task_complete();
			$data->merchandiser_id = $request->merchandiser_id;
			$data->route_id = $request->route_id;
			$data->task_id = $task_id;
			$data->save();

			if (!$data) {

				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

			if ($data) {
				DB::commit();
				return array('details' => $data, 'API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}


	public function planogram_add(Request $request)
	{
		ini_set('memory_limit', '-1');
		$current = Carbon::now();

		DB::beginTransaction();
		try {
			// $user_id=Session::get('user_id');			
			// $login_user = DB::table('tbl_user')
			// 	->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			// 	->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			// 	->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id','tbl_user.company_id')
			// 	->where('tbl_user.id', '=', $user_id)
			// 	->first();

			$planogram_image = $request->file('planogram_image1');
			$planogram_image_1 = $request->file('planogram_image2');
			$path = '';
			$path1 = '';

			if ($planogram_image) {
				$filenameWithExt = $request->file('planogram_image1')->getClientOriginalName();
				$filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
				$extension = $request->file('planogram_image1')->getClientOriginalExtension();
				$fileNameToStore = $filename . '_' . time() . '.' . $extension;
				$path = $request->file('planogram_image1')->storeAs('public/planogram', $fileNameToStore);
			}
			if ($planogram_image_1) {
				$filenameWithExt = $request->file('planogram_image2')->getClientOriginalName();
				$filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
				$extension = $request->file('planogram_image2')->getClientOriginalExtension();
				$fileNameToStore = $filename . '_' . time() . '.' . $extension;
				$path1 = $request->file('planogram_image2')->storeAs('public/planogram', $fileNameToStore);
			}
			$result = DB::table('tbl_planogram')->get()->sortByDesc('id')->first();
			if ($result == '') {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->planogram_code;
			} else {
				$getcode = $result->planogram_code;
				$last_code = ++$getcode;
			}
			// $loginuser_details = DB::table('tbl_salesman')->where('id','=',$request->merchandiser_id)->first();

			$save_data = array(
				'planogram_code' => $last_code,
				'planogram_name' => $request->planogram_name,
				'valid_from' => $request->valid_from,
				'valid_to' => $request->valid_to,
				'customer' => $request->customer,
				'shelf_display_name' => $request->shelf_display_name,
				'planogram_image1' => $path,
				'planogram_image2' => $path1,
				'status' => $request->status,
				'merchandiser_id' => $request->merchandiser_id,
				'note' => $request->note,
				'created_at' => $current

			);

			$insert = DB::table('tbl_planogram')->insertGetId($save_data);
			if ($insert) {
				DB::commit();
				return array('Result' => [], 'API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('Result' => [], 'API_Status' => 0, 'Message' => "Data Not Inserted");
			}
		} catch (\Exception $exception) {

			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");
		} catch (\Throwable $exception) {
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");
		}
	}
	public function planogram_list($id)
	{
		$fields = array();
		$return_data1 = array();
		$get_data = DB::table('tbl_planogram')
			->leftJoin('tbl_salesman', 'tbl_salesman.id', '=', 'tbl_planogram.merchandiser_id')
			->leftJoin('tbl_shelf_display', 'tbl_planogram.shelf_display_name', '=', 'tbl_shelf_display.id')
			->leftJoin('tbl_route', 'tbl_route.id', '=', 'tbl_salesman.route_id')
			->select('tbl_planogram.*', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name', 'tbl_salesman.id as s_id', 'tbl_salesman.route_id', 'tbl_route.route_code', 'tbl_route.route_name', 'tbl_shelf_display.name')
			->where('tbl_planogram.merchandiser_id', $id)->get();

		if ($get_data != '') {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['planogram_code'] = $details->planogram_code;
				$return_data1[$key]['planogram_name'] = $details->planogram_name;
				$return_data1[$key]['shelf_display_name'] = $details->name;
				$return_data1[$key]['valid_from'] = $details->valid_from;
				$return_data1[$key]['valid_to'] = $details->valid_to;
				//   $return_data1[$key]['planogram_image1']             = $details->planogram_image1;
				//   $return_data1[$key]['planogram_image2']             = $details->planogram_image2;
				$return_data1[$key]['note'] = $details->note;
				$return_data1[$key]['merchandiser_id'] = $details->s_id;
				$return_data1[$key]['merchandiser_name'] = $details->salesman_name;
				$return_data1[$key]['merchandiser_code'] = $details->salesman_code;
				$return_data1[$key]['route_id'] = $details->route_id;
				$return_data1[$key]['route_code'] = $details->route_code;
				$return_data1[$key]['route_name'] = $details->route_name;
				$return_data1[$key]['created_at'] = $details->created_at;
				$image[$key] = array(
					'planogram_image1' => $details->planogram_image1,
					'planogram_image2' => $details->planogram_image2,
				);
				$get_material_data = DB::table('tbl_customer')->select('tbl_customer.id', 'tbl_customer.customer_name', 'tbl_customer.customer_code', 'tbl_customer.status')->whereIn('id', explode(",", $details->customer))->get();

				if ($get_material_data != '') {
					foreach ($get_material_data as $key1 => $load_details1) {
						$fields[$key1] =
							array( //this array must be created dynamic 
								'customer_id' => $get_material_data[$key1]->id,
								'customer_code' => $get_material_data[$key1]->customer_code,
								'customer_name' => $get_material_data[$key1]->customer_name,
								'status' => $get_material_data[$key1]->status,
							);
					}
					$return_data1[$key]['customer_details'] = $fields;
					$fields = array();
				}
				$return_data1[$key]['image'] = $image[$key];
				$image = array();
			}

		}
		if ($get_data != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Planogram Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Planogram Details Not Found");
		}
	}
	//   public function assing_task_list2()
	//   {
	// 	  $today = now()->toDateString();
	// 	  $tomorrow = now()->addDay()->toDateString();

	// 	  $todayData = AssignTasklistModel::with('details','details.task')->whereDate('valied_from', $today)
	// 	  ->get();			  
	// 	  //dd($todayData );
	// 	  $tomorrowData = AssignTasklistModel::with('details','details.task')->whereDate('valied_from', $tomorrow)->get();
	// 	  $upcomingData = AssignTasklistModel::with('details','details.task')->whereDate('valied_from', '>', $tomorrow)->get();


	// //  dd($todayData,$tomorrowData,$upcomingData);

	// // 	  $todayitem = asign_task_list_details::collection($todayData);
	// // 	  $tomorrow_item = asign_task_list_details::collection($tomorrowData);
	// // 	  $upcoming_item = asign_task_list_details::collection($upcomingData);

	// 	  return response()->json([
	// 		  'today' => $todayData,
	// 		  'tomorrow' => $tomorrowData,
	// 		  'upcoming' => $upcomingData,
	// 	  ]);
	//   }
	public function assing_task_list($merchandiser_id)
	{

		$today = Carbon::now()->format('Y-m-d');
		$day = date("D");
		$day1 = lcfirst($day);

		$tomorrow = Carbon::tomorrow()->format('m/d/Y');
		$tomorrow1 = Carbon::createFromFormat('m/d/Y', $tomorrow)->format('D');
		$day2 = lcfirst($tomorrow1);
		$get_data = DB::table('asign_task_list_details')
			->leftJoin('tbl_assign_task_list', 'asign_task_list_details.header_id', '=', 'tbl_assign_task_list.id')
			->leftJoin('tbl_salesman', 'tbl_assign_task_list.merchandiser_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_assign_task', 'asign_task_list_details.task_id', '=', 'tbl_assign_task.id')
			->select(
				'tbl_assign_task_list.*',
				'asign_task_list_details.id',
				'asign_task_list_details.task_id',
				'asign_task_list_details.header_id',
				'tbl_assign_task.assign_task_name as task_name',
				'tbl_salesman.salesman_name as merchandiser_name',
				'asign_task_list_details.mon',
				'asign_task_list_details.tue',
				'asign_task_list_details.wed',
				'asign_task_list_details.thu',
				'asign_task_list_details.fri',
				'asign_task_list_details.sat',
				'asign_task_list_details.sun'
			)
			->whereDate('tbl_assign_task_list.valied_from', $today)
			->whereDate('tbl_assign_task_list.valied_to', '>=', $today)
			->where('tbl_assign_task_list.merchandiser_id', $merchandiser_id)
			->get();


		// 


		$week_array = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
		$week_inverse = [$day1, $day2];
		$result = array_diff($week_array, $week_inverse);
		$return_data1 = [];
		$array_setup = [];
		$today1 = array();
		$tomorrow = array();
		$upcoming = array();

		foreach ($get_data as $key => $details) {


			/* Todays Task */
			if (isset($details->{$day1}) && $details->{$day1} == 1) {
				$today1 = array(
					'id' => ($details->id != null) ? $details->id : '',
					'assign_task_code' => ($details->assign_task_code != null) ? $details->assign_task_code : '',
					'valied_from' => ($details->valied_from != null) ? $details->valied_from : '',
					'valied_to' => ($details->valied_to != null) ? $details->valied_to : '',
					'merchandiser_id' => ($details->merchandiser_id != null) ? $details->merchandiser_id : '',
					'header_id' => ($details->header_id != null) ? $details->header_id : '',
					'task_name' => ($details->task_name != null) ? $details->task_name : '',
					'merchandiser_name' => ($details->merchandiser_name != null) ? $details->merchandiser_name : '',
				);


			}

			/* Tomorrow Task */
			if (isset($details->{$day2}) && $details->{$day2} == 1) {
				$tomorrow = array(
					'id' => ($details->id != null) ? $details->id : '',
					'assign_task_code' => ($details->assign_task_code != null) ? $details->assign_task_code : '',
					'valied_from' => ($details->valied_from != null) ? $details->valied_from : '',
					'valied_to' => ($details->valied_to != null) ? $details->valied_to : '',
					'merchandiser_id' => ($details->merchandiser_id != null) ? $details->merchandiser_id : '',
					'header_id' => ($details->header_id != null) ? $details->header_id : '',
					'task_name' => ($details->task_name != null) ? $details->task_name : '',
					'merchandiser_name' => ($details->merchandiser_name != null) ? $details->merchandiser_name : '',
				);
			}

			/* Upcomming  Task */
			$is_task_assigned = array();
			foreach ($result as $key1 => $days) {
				if (isset($details->{$days}) && $details->{$days} == 1) {
					$upcoming = array(
						'id' => ($details->id != null) ? $details->id : '',
						'assign_task_code' => ($details->assign_task_code != null) ? $details->assign_task_code : '',
						'valied_from' => ($details->valied_from != null) ? $details->valied_from : '',
						'valied_to' => ($details->valied_to != null) ? $details->valied_to : '',
						'merchandiser_id' => ($details->merchandiser_id != null) ? $details->merchandiser_id : '',
						'header_id' => ($details->header_id != null) ? $details->header_id : '',
						'task_name' => ($details->task_name != null) ? $details->task_name : '',
						'merchandiser_name' => ($details->merchandiser_name != null) ? $details->merchandiser_name : '',
					);

					if (isset($is_task_assigned[$details->task_id])) {
						continue;
					} else {
						$is_task_assigned[$details->task_id] = $details->task_id;
					}

				}

			}

			if (!empty($today1))
				$return_data1['today'][] = $today1;
			if (!empty($tomorrow))
				$return_data1['tomorrow'][] = $tomorrow;
			if (!empty($upcoming))
				$return_data1['upcomming'][] = $upcoming;

			$today1 = array();
			$tomorrow = array();
			$upcoming = array();

		}

		return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Task Details");

	}





	public function assing_task_store(Request $request)
	{
		ini_set('memory_limit', '-1');

		$today = Carbon::now()->format('Y-m-d');
		$day = date("D");
		$day1 = lcfirst($day);
		$tomorrow = Carbon::tomorrow()->format('m/d/Y');
		$tomorrow1 = Carbon::createFromFormat('m/d/Y', $tomorrow)->format('D');
		$day2 = lcfirst($tomorrow1);
		$get_data = DB::table('asign_task_list_details')
			->leftJoin('tbl_assign_task_list', 'asign_task_list_details.header_id', '=', 'tbl_assign_task_list.id')
			->leftJoin('tbl_salesman', 'tbl_assign_task_list.merchandiser_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_assign_task', 'asign_task_list_details.task_id', '=', 'tbl_assign_task.id')
			->select(
				'tbl_assign_task_list.*',
				'asign_task_list_details.id',
				'asign_task_list_details.task_id',
				'asign_task_list_details.header_id',
				'tbl_assign_task.assign_task_name as task_name',
				'tbl_salesman.salesman_name as merchandiser_name',
				'asign_task_list_details.mon',
				'asign_task_list_details.tue',
				'asign_task_list_details.wed',
				'asign_task_list_details.thu',
				'asign_task_list_details.fri',
				'asign_task_list_details.sat',
				'asign_task_list_details.sun'

			)
			->whereDate('tbl_assign_task_list.valied_from', $today)
			->whereDate('tbl_assign_task_list.valied_to', '>=', $today)
			->where('tbl_assign_task_list.merchandiser_id', $request->merchandiser_id)
			->get();


		// 

		$week_array = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
		$week_inverse = [$day1, $day2];
		$result = array_diff($week_array, $week_inverse);
		$return_data1 = [];
		$array_setup = [];

		$tomorrow = array();
		$upcoming = array();
		$today1 = []; // Initialize an empty array outside the loop

		foreach ($get_data as $key => $details) {
			/* Todays Task */
			if (isset($details->{$day1}) && $details->{$day1} == 1) {
				$today1[] = [
					'task_id' => ($details->task_id != null) ? $details->task_id : '',

				];
			}
		}

		$taskIdsArray = array_column($today1, 'task_id');
		$TaskIds = implode(',', $taskIdsArray);

		$data = new Complete_task;
		$data->route_id = $request->route_id;
		$data->merchandiser_id = $request->merchandiser_id;
		$data->today_task = $TaskIds;
		$data->performed_task = implode(',', $request->performed_task);

		$data->save();
		if ($data) {
			return response()->json(['Result' => $data, 'Message' => " Compalte Task Details", 'API_Status' => '1']);

		}


	}

	public function get_route_data()
	{

		$get_route = DB::table('tbl_route')->select('tbl_route.*', 'tbl_region.id as region_id', 'tbl_region.region_code', 'tbl_region.region_name')
			->leftJoin('tbl_region', 'tbl_route.region_id', '=', 'tbl_region.id')
			->get();

		foreach ($get_route as $key => $details) {
			$return_data1[$key]['id'] = $details->id;
			$return_data1[$key]['company_id'] = $details->company_id;
			$return_data1[$key]['route_code'] = $details->route_code;
			$return_data1[$key]['route_name'] = $details->route_name;
			$return_data1[$key]['region_id'] = $details->region_id;
			$return_data1[$key]['region_code'] = $details->region_code;
			$return_data1[$key]['region_name'] = $details->region_name;
			$return_data1[$key]['route_description'] = $details->route_description;

		}

		if ($get_route != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Route details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Details Not Found");
		}
	}

	public function get_region()
	{
		$get_route = DB::table('tbl_region')->select('tbl_region.*')

			->get();

		foreach ($get_route as $key => $details) {
			$return_data1[$key]['id'] = $details->id;
			$return_data1[$key]['company_id'] = $details->company_id;
			$return_data1[$key]['region_code'] = $details->region_code;
			$return_data1[$key]['region_name'] = $details->region_name;


		}

		if ($get_route != '') {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Region details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Region Details Not Found");
		}
	}

	//



	public function save_sample_data(Request $request)
	{
		// dd($request);
		DB::beginTransaction();
		try {
			$newDate = date('Y-m-d H:i:s');

			$created_by_salesman = "1";
			$save_data = array(
				'invoice_number' => $request->invoice_number,
				'salesman_id' => $request->salesman,
				'region_id' => $request->region,
				'subregion_id' => $request->subregion,
				'warehouse_id' => $request->warehouse,
				'invoice_date' => $newDate,
				'route_id' => $request->route_id,
				'customer_id' => $request->customer_id,
				'company_id' => $request->company_id,
				'trading_center_id' => $request->trading_center_id,
				'remark' => $request->remark,
				'created_by_salesman' => $created_by_salesman,
				'currency_id' => $request->currency,
				'trip_id' => $request->trip_id,
				'trip_id' => $request->trip_id,
				'created_at' => $newDate,
			);
			// dd($save_data);
			$header = DB::table('sampleheaders')->insertGetId($save_data);
			$items[] = '';
			foreach ($request['items'] as $key => $v) {
				$material = MaterialMasterModel::get()->sortByDesc('id')->first()->find($request['items'][$key]['material_id']);

				if ($material) {
					/*  $alt_uom = explode(",", $material->alt_uom);
							  $key1 = array_search($request['items'][$key]['uom_id'], $alt_uom);
							  $alt_alt_packing_size = explode(",", $material->alt_packing_size);
							  $total = $alt_alt_packing_size[$key1] * $request['items'][$key]['quantity']; */

					$prices = DB::table('tbl_material_uom')
						->where('material_id', '=', $request['items'][$key]['material_id'])
						->where('uom_id', '=', $request['items'][$key]['uom_id'])
						->get()->first();

					if (!$prices) {
						DB::rollback();
						return array('Result' => [], 'API_Status' => 0, 'Message' => "material not found");
					}
					$total = (int) $prices->packing_size * (int) $request['items'][$key]['quantity'];

					$random = rand(0, 1);

					sleep($random);

					$data9 = [

						'header_id' => $header,
						'material_id' => $request['items'][$key]['material_id'],
						'uom_id' => $request['items'][$key]['uom_id'],
						'quantity' => $request['items'][$key]['quantity'],
						'base_qty' => $total,
					];

					DB::table('sample_details')->insert($data9);
					$stock = DB::table('tbl_route_warehouse_stock')
						->where('tbl_route_warehouse_stock.warehouse_id', '=', $request->warehouse)
						->where('tbl_route_warehouse_stock.item_id', '=', $request['items'][$key]['material_id'])
						->where('tbl_route_warehouse_stock.route_id', '=', $request->route_id)
						->get()->all();


					$count = count($stock);
					if ($count > 0) {
						if ($stock[0]->qty >= $total) {
							// reducing stock from warehouse
							$query = DB::table('tbl_route_warehouse_stock')
								->where('warehouse_id', $request->warehouse)
								->where('route_id', $request->route_id)
								->where('item_id', '=', $request['items'][$key]['material_id']);

							$query->decrement('qty', $total);
						} else {

							DB::rollback();
							return array('API_Status' => 0, 'Message' => "Oops!!!, Stock not available please contact user.");
						}

					} else {
						DB::rollback();
						return array('API_Status' => 0, 'Message' => "Oops!!!, Stock not available please contact user.");

					}

				}
			}

			if ($items) {
				DB::commit();
				return array('API_Status' => 1, 'Message' => "Data Inserted");
			} else {
				DB::rollback();
				return array('API_Status' => 0, 'Message' => "Data Not Inserted");
			}

		} catch (\Exception $exception) {
			DB::rollback();
			//dd($exception);
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {
			DB::rollback();
			//dd($exception);
			DB::rollback();
			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}


	public function sample_report(Request $request)
	{
		// dd($request);
		$startDate = $request->fromdate;
		$endDate = $request->todate;
		$salesmanId = $request->salesman_id;

		$getdata = DB::table('sampleheaders')
			->leftJoin('tbl_salesman', 'sampleheaders.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_customer', 'sampleheaders.customer_id', '=', 'tbl_customer.id')
			->when($salesmanId, function ($query, $salesmanId) {
				return $query->where('sampleheaders.salesman_id', $salesmanId);
			})
			->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
				return $query->whereDate('sampleheaders.created_at', '>=', $startDate)
					->whereDate('sampleheaders.created_at', '<=', $endDate);
			})


			->select(
				'sampleheaders.*',
				'tbl_salesman.id as sales_id',
				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_name',
				'tbl_salesman.warehouse_id',
				'tbl_salesman.delivery_route',
				'tbl_salesman.salesman_name',
				'tbl_salesman.contact_number',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_customer.address as cus_adds',
				'tbl_customer.contact_no as cust_num',
				'tbl_customer.email as cust_email',

			)
			->get();
		//   dd($getdata);
		$resultArray = [];
		foreach ($getdata as $getdatas) {
			$candidate_id = $getdatas->id;
			$getdataex = DB::table('sample_details')->where('header_id', $candidate_id)
				->select(
					'sample_details.id',
					'sample_details.header_id',
					'sample_details.material_id',
					'sample_details.quantity'
					,
					'sample_details.uom_id',
					'sample_details.base_qty'
				)
				->get();
			$resultArray[] =
				[
					'header' => $getdatas,
					'details' => $getdataex,
				];
		}
		if (count($resultArray) > 0) {
			return array('Result' => $resultArray, 'API_Status' => 1, 'Message' => " Report Data");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function get_customer_dashboard_kpi(Request $request)
	{



		$role = mobile_login_role_info($request->user_id);
		//$customers = DB::table('tbl_customer')->where('status', '=', 'active')->count();
		$customers = count(DB::table('tbl_customer')
		->select(
			'id'
		)
		//->where('customer_type',1)
		->where('status','active')
		->get());


		$currentYear = Carbon::now()->year;
		$currentMonth = Carbon::now()->month;

		$query = DB::table('tbl_route_invoice_header')
			->select(DB::raw('COUNT(DISTINCT tbl_route_invoice_header.customer_name) as customer_count'))
			->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id');

		if ($request->year && $request->month) {
			$query->whereYear('tbl_route_invoice_header.created_at', $request->year)
				->whereMonth('tbl_route_invoice_header.created_at', $request->month);
		} elseif ($request->month) {
			$query->whereMonth('tbl_route_invoice_header.created_at', $request->month)
				->whereYear('tbl_route_invoice_header.created_at', $currentYear);
		} elseif ($request->year) {
			$query->whereYear('tbl_route_invoice_header.created_at', $request->year);
		} else {

			$query->whereMonth('tbl_route_invoice_header.created_at', $currentMonth)
				->whereYear('tbl_route_invoice_header.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_invoice_header.warehouse_id', explode(",", $role->warehouse_id));
		}

		$customerCount = $query->first();
		$inactive = ($customers - $customerCount->customer_count);

		$query1 = DB::table('tbl_customer')
			->select(DB::raw('COUNT(DISTINCT tbl_customer.id) as customer_count'));

		if ($request->year && $request->month) {
			$query1->whereYear('tbl_customer.created_at', $request->year)
				->whereMonth('tbl_customer.created_at', $request->month);
		} elseif ($request->month) {
			$query1->whereMonth('tbl_customer.created_at', $request->month)
				->whereYear('tbl_customer.created_at', $currentYear);
		} elseif ($request->year) {
			$query1->whereYear('tbl_customer.created_at', $request->year);
		} else {

			$query1->whereMonth('tbl_customer.created_at', $currentMonth)
				->whereYear('tbl_customer.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query1->whereIn('tbl_customer.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query1->whereIn('tbl_customer.warehouse_id', explode(",", $role->warehouse_id));
		}
		$customerCount12 = $query1->first();

		$begning_customer = '100';
		$retention_rate = ($customerCount->customer_count - $customerCount12->customer_count) / $begning_customer;
		$retention_number = $retention_rate * $begning_customer;

		$resultArray[] =
			[
				'active_customer' => number_format($customerCount->customer_count, 2),
				'inactive_customer' => number_format($inactive, 2),
				'total_customer' => number_format($customers, 2),
				'new_customer' => number_format($customerCount12->customer_count, 2),
				
				//'new_customer' => number_format($customers, 2),
				'retention_no' => abs(round($retention_number, 2)),
				'retention_rate' => abs(round($retention_rate, 2)),

			];

		if (count($resultArray) > 0) {
			return array('Result' => $resultArray, 'API_Status' => 1, 'Message' => "Customer Dashboard Kpi Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function active_customer_growth_trend(Request $request)
	{
		$role = mobile_login_role_info($request->user_id);
		$currentMonth = date('m');
		$currentYear = Carbon::now()->year;

		$fields = array();
		$return_data1 = array();
		$return_data2 = array();

		$query = DB::table('tbl_route_invoice_header')
			->select(DB::raw('MONTHNAME(tbl_route_invoice_header.created_at) as month'), DB::raw('COUNT(DISTINCT tbl_route_invoice_header.customer_name) as customer_count'));
		if ($request->year && $request->month) {
			$query->whereYear('tbl_route_invoice_header.created_at', $request->year)
				->whereMonth('tbl_route_invoice_header.created_at', $request->month);
		} elseif ($request->month) {
			$query->whereMonth('tbl_route_invoice_header.created_at', $request->month)
				->whereYear('tbl_route_invoice_header.created_at', $currentYear);
		} elseif ($request->year) {
			$query->whereYear('tbl_route_invoice_header.created_at', $request->year);
		} else {
			$query->whereMonth('tbl_route_invoice_header.created_at', $currentMonth)
				->whereYear('tbl_route_invoice_header.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_invoice_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data = $query->groupBy('month')->get();

		$month_sale = [];
		$final_array = [];

		if (!$get_material_data->isEmpty()) {
			$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

			foreach ($get_material_data as $month_wise) {
				$month_name = substr($month_wise->month, 0, 3);
				;
				$month_sale[$month_name] = (float) $month_wise->customer_count;
			}

			foreach ($months as $key => $month_name) {
				$total_sales = isset($month_sale[$month_name]) ? $month_sale[$month_name] : 0;
				$final_array[$key]['month_name'] = $month_name;
				$final_array[$key]['customer_count'] = number_format($total_sales, 2);
			}
		}

		if (count($get_material_data) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Monthly Route Invoice Data Retrieved Successfully");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	public function get_administrator_region(Request $request)
	{

		$role = mobile_login_role_info($request->user_id);
		$fields = array();
		$return_data1 = array();
		$query = DB::table('tbl_region')
			->select('tbl_region.id', 'tbl_region.region_code', 'tbl_region.region_name');
		if ($role->is_route_access == 1) {
			$query->whereIn('tbl_region.id', explode(",", $role->regin_id));
		}
		if ($role->is_administrator == 1) {
			$query->where('tbl_region.status', 'active');
		}
		$get_data = $query->get();
		if ($get_data->isNotEmpty()) {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['region_code'] = $details->region_code;
				$return_data1[$key]['region_name'] = $details->region_name;

			}
		}

		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Region Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Region Details NOt Found");
		}

	}


	public function get_productivity_data(Request $request)
	{
		$currentYear = Carbon::now()->year;
		$currentMonth = Carbon::now()->month;

		$success_rate_total = 0;
		$call_comp_rate_total = 0;
		$month_sales = [];
		$month_sales1 = [];
		$month_sales2 = [];
		$month_sales_closed = [];
		$month_sales12 = [];
		$planned_customer_data = [];
		$final_array = [];

		$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

		$query = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('SUM(d.total_planned_customer)as total_planned_customer'), DB::raw('MONTHNAME(d.created_at) as month'));

		if ($request->year && $request->month) {

			$query->whereYear('d.created_at', $request->year)
				->whereMonth('d.created_at', $request->month);
		} elseif ($request->month) {

			$query->whereMonth('d.created_at', $request->month)
				->whereYear('d.created_at', $currentYear);
		} elseif ($request->year) {

			$query->whereYear('d.created_at', $request->year);
		} else {

			$query->whereMonth('d.created_at', $currentMonth)
				->whereYear('d.created_at', $currentYear);
		}
		if (!empty($request->route)) {

			$query->whereIn('d.route_id', $request->route);
		}

		$get_route_success = $query->groupBy('month')->get();

		$query1 = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.total_planned_customer)as total_planned_customer'), DB::raw('MONTHNAME(d.created_at) as month'));

		if ($request->year && $request->month) {

			$query1->whereYear('d.created_at', $request->year)
				->whereMonth('d.created_at', $request->month);
		} elseif ($request->month) {

			$query1->whereMonth('d.created_at', $request->month)
				->whereYear('d.created_at', $currentYear);
		} elseif ($request->year) {

			$query1->whereYear('d.created_at', $request->year);
		} else {
			$query1->whereMonth('d.created_at', $currentMonth)
				->whereYear('d.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query1->whereIn('d.route_id', $request->route);
		}
		$get_planned_customer = $query1->groupBy('month')->get();

		$query2 = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('MONTHNAME(d.created_at) as month'), DB::raw('COUNT(d.plan_visite) as plan_visite_count1'))
			->where('d.plan_visite', '=', 1);

		if ($request->year && $request->month) {

			$query2->whereYear('d.created_at', $request->year)
				->whereMonth('d.created_at', $request->month);
		} elseif ($request->month) {

			$query2->whereMonth('d.created_at', $request->month)
				->whereYear('d.created_at', $currentYear);
		} elseif ($request->year) {

			$query2->whereYear('d.created_at', $request->year);
		} else {
			$query2->whereMonth('d.created_at', $currentMonth)
				->whereYear('d.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query2->whereIn('d.route_id', $request->route);
		}
		$visit = $query2->groupBy('month')->get();

		$query3 = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('MONTHNAME(d.created_at) as month'), DB::raw('COUNT(d.plan_visite) as plan_visite_count1'))
			->where('d.plan_visite', '=', 0);

		if ($request->year && $request->month) {
			$query3->whereYear('d.created_at', $request->year)
				->whereMonth('d.created_at', $request->month);
		} elseif ($request->month) {
			$query3->whereMonth('d.created_at', $request->month)
				->whereYear('d.created_at', $currentYear);
		} elseif ($request->year) {
			$query3->whereYear('d.created_at', $request->year);
		} else {
			$query3->whereMonth('d.created_at', $currentMonth)
				->whereYear('d.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query3->whereIn('d.route_id', $request->route);
		}
		$unvisit = $query3->groupBy('month')->get();

		$query4 = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('MONTHNAME(d.created_at) as month'), DB::raw('COUNT(d.sold_customer) as sold_customer_count1'))
			->where('d.sold_customer', '=', 1);

		if ($request->year && $request->month) {
			$query4->whereYear('d.created_at', $request->year)
				->whereMonth('d.created_at', $request->month);
		} elseif ($request->month) {
			$query4->whereMonth('d.created_at', $request->month)
				->whereYear('d.created_at', $currentYear);
		} elseif ($request->year) {
			$query4->whereYear('d.created_at', $request->year);
		} else {
			$query4->whereMonth('d.created_at', $currentMonth)
				->whereYear('d.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query4->whereIn('d.route_id', $request->route);
		}
		$sol_customer = $query4->groupBy('month')->get();

		$query5 = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('MONTHNAME(d.created_at) as month'), DB::raw('COUNT(d.shop_open) as shop_open_count1'))
			->where('d.shop_open', '=', 1);

		if ($request->year && $request->month) {
			$query5->whereYear('d.created_at', $request->year)
				->whereMonth('d.created_at', $request->month);
		} elseif ($request->month) {
			$query5->whereMonth('d.created_at', $request->month)
				->whereYear('d.created_at', $currentYear);
		} elseif ($request->year) {
			$query5->whereYear('d.created_at', $request->year);
		} else {
			$query5->whereMonth('d.created_at', $currentMonth)
				->whereYear('d.created_at', $currentYear);
		}
		if (!empty($request->route)) {
			$query5->whereIn('d.route_id', $request->route);
		}
		$closed_customer = $query5->groupBy('month')->get();

		foreach ($get_route_success as $month_wise12) {
			$month_name = substr($month_wise12->month, 0, 3);

			if (!isset($month_sales12[$month_name])) {
				$month_sales12[$month_name] = [];
			}

			$month_sales12[$month_name][] = $month_wise12->total_planned_customer;
		}

		foreach ($get_planned_customer as $planned_customer) {
			$month_name = substr($planned_customer->month, 0, 3);

			if (!isset($planned_customer_data[$month_name])) {
				$planned_customer_data[$month_name] = [];
			}

			$planned_customer_data[$month_name][] = $planned_customer->total_planned_customer;
		}

		foreach ($visit as $month_wise) {
			$month_name = substr($month_wise->month, 0, 3);

			if (!isset($month_sales[$month_name])) {
				$month_sales[$month_name] = [];
			}

			$month_sales[$month_name][] = $month_wise->plan_visite_count1;
		}

		foreach ($unvisit as $month_wise1) {
			$month_name = substr($month_wise1->month, 0, 3);

			if (!isset($month_sales1[$month_name])) {
				$month_sales1[$month_name] = [];
			}

			$month_sales1[$month_name][] = $month_wise1->plan_visite_count1;
		}

		foreach ($sol_customer as $month_wise2) {
			$month_name = substr($month_wise2->month, 0, 3);

			if (!isset($month_sales2[$month_name])) {
				$month_sales2[$month_name] = [];
			}

			$month_sales2[$month_name][] = $month_wise2->sold_customer_count1;
		}

		foreach ($closed_customer as $month_wise_closed) {
			$month_name = substr($month_wise_closed->month, 0, 3);

			if (!isset($month_sales_closed[$month_name])) {
				$month_sales_closed[$month_name] = [];
			}
			$month_sales_closed[$month_name][] = $month_wise_closed->shop_open_count1;
		}

		$monthly_averages = [];

		foreach ($months as $key => $month_name) {
			$success_rate_average = 0;
			$success_rate_average1234 = 0;
			$success_rate_average1 = 0;
			$closed_data = 0;
			$success_rate_average2 = 0;
			$productivity_rate_average1 = 0;
			$productivity_rate_average = 0;
			$productivity_rate_average1234 = 0;
			$planned_customer_data123 = 0;
			$closed_data12 = 0;
			$route_incompletion = 0;

			if (isset($month_sales[$month_name])) {
				$success_rate_average += array_sum($month_sales[$month_name]);
			}

			if (isset($month_sales1[$month_name])) {
				$success_rate_average2 += array_sum($month_sales1[$month_name]);
			}

			if (isset($month_sales2[$month_name])) {
				$success_rate_average1 += array_sum($month_sales2[$month_name]);
			}

			if (isset($month_sales_closed[$month_name])) {

				$closed_data += count($month_sales_closed[$month_name]);
			}

			if (isset($month_sales12[$month_name])) {
				$productivity_rate_average1 += array_sum($month_sales12[$month_name]);
			}

			if (isset($planned_customer_data[$month_name])) {
				$planned_customer_data123 += array_sum($planned_customer_data[$month_name]);
			}

			$visit1 = ($success_rate_average ?? []);
			$unvisit1 = ($success_rate_average2 ?? []);
			$sold1 = ($productivity_rate_average1 ?? []);
			$count123 = $visit1 + $unvisit1;

			if ($closed_data != 0) {
				$closed_data12 = ($closed_data / 40) * 100;
			}
			if ($planned_customer_data123 != 0) {
				$route_incompletion = ($unvisit1 / $planned_customer_data123) * 100;
			}

			if ($count123 > 0) {
				$success_rate_average1234 = ($success_rate_average1 / $count123) * 100;
			}

			if ($sold1 > 0) {
				$productivity_rate_average1234 = ($visit1 / $sold1) * 100;
			}

			if ($request->month != null && $request->year != null && $request->month == date('n', strtotime($month_name))) {

				$monthly_averages['month_name'] = $month_name;
				$monthly_averages['success_rate'] = number_format($success_rate_average1234, 2) . "%";
				$monthly_averages['productivity_rate'] = number_format($productivity_rate_average1234, 2) . "%";
				$monthly_averages['route_incompletion'] = number_format($route_incompletion, 2) . "%";
				$monthly_averages['closed_rate'] = number_format($closed_data12, 2) . "%";
			}
			if ($request->month == null && $request->year != null) {

				$monthly_averages[$key]['month_name'] = $month_name;
				$monthly_averages[$key]['success_rate'] = number_format($success_rate_average1234, 2) . "%";
				$monthly_averages[$key]['productivity_rate'] = number_format($productivity_rate_average1234, 2) . "%";
			}

			if ($request->month == null && $request->year == null && $currentMonth == date('n', strtotime($month_name))) {

				$monthly_averages['month_name'] = $month_name;
				$monthly_averages['success_rate'] = number_format($success_rate_average1234, 2) . "%";
				$monthly_averages['productivity_rate'] = number_format($productivity_rate_average1234, 2) . "%";
				$monthly_averages['route_incompletion'] = number_format($route_incompletion, 2) . "%";
				$monthly_averages['closed_rate'] = number_format($closed_data12, 2) . "%";
			}

		}
		if (count($monthly_averages) > 0) {
			return array('Result' => $monthly_averages, 'API_Status' => 1, 'Message' => "Productivity Rate  Data Retrieved Successfully");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	//start daily cancel data


	public function get_daily_route_order_cancel_data(Request $request)
	{
		$currentDate = date('Y-m-d');

		$fields = array();
		$return_data1 = array();
		$return_data2 = array();

		$query = DB::table('tbl_route_order_header')
			->select(
				DB::raw('COUNT(tbl_route_order_header.status) as total_rejected'),
				'tbl_route_order_header.status',
				DB::raw('SUM(footer_total) as footer_total'),
				DB::raw('SUM(total_invoice_value) as total_invoice_value'),
				DB::raw('SUM(total_vat) as total_vat'),
				DB::raw('SUM(total_discount) as total_discount'),
				DB::raw('SUM(net_total_amount) as net_total_amount')
			)
			->whereDate('tbl_route_order_header.created_at', [$currentDate])
			->where('tbl_route_order_header.status', 'rejected');
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}

		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'Canceled') {
					$total_approved += $material_data->total_rejected;

				}


			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_rejected' => number_format($total_approved, 2),

		);
		$return_data2 = $fields1;
		$fields1 = array();

		//Hourly
		$query1 = DB::table('tbl_route_order_header')
			->select(DB::raw('HOUR(tbl_route_order_header.created_at) as hour'), DB::raw('SUM(footer_total) as footer_total'))
			->whereDate('tbl_route_order_header.created_at', $currentDate)
			->where('tbl_route_order_header.status', 'rejected');
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		$get_material_data1 = $query1->groupBy('hour')->get();


		$hourly_sale = [];
		$final_array_hourly = [];

		if (!$get_material_data1->isEmpty()) {
			$hours = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24'];

			foreach ($hours as $hour) {
				$formatted_hour = sprintf('%02d', $hour);
				$hourly_sale[$formatted_hour] = 0;
			}

			foreach ($get_material_data1 as $hourly_wise) {
				$formatted_hour = sprintf('%02d', $hourly_wise->hour);
				$hourly_sale[$formatted_hour] = (float) $hourly_wise->footer_total;
			}

			foreach ($hourly_sale as $hour => $total_sales) {
				$final_array_hourly[] = [
					'hour' => $hour,
					'footer_total' => number_format($total_sales, 2),
				];
			}
		}

		// Hourly end 

		if (count($get_material_data) > 0) {
			return array(
				'Final_Total' => $return_data2,
				'hour' => $final_array_hourly,
				'API_Status' => 1,
				'Message' => "Daily Route Order Cancel Data Retrieved Successfully"
			);
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	//end daily cancel data


	//weekly data cancel 

	public function get_weekly_route_order_cancel_data(Request $request)
	{

		$role = mobile_login_role_info($request->user_id);

		$fromdate = Carbon::now();
		$formatte = date("Y-m-d", strtotime("+0 day"));
		$previousWeek = Carbon::now()->subWeek()->toDateString();

		$fields = array();
		$return_data1 = array();
		$fields1 = array();
		$return_data2 = array();
		$currentMonth = date('m');

		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('COUNT(tbl_route_order_header.status) as total_rejected'), 'tbl_route_order_header.status', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			// ->whereBetween('tbl_route_order_header.created_at', [$previousWeek , $formatte]) 
			->when($previousWeek && $formatte, function ($query) use ($previousWeek, $formatte) {
				return $query->whereDate('tbl_route_order_header.created_at', '>=', $previousWeek)
					->whereDate('tbl_route_order_header.created_at', '<=', $formatte);
			})
			->where('tbl_route_order_header.status', 'rejected');
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'Canceled') {
					$total_approved += $material_data->total_rejected;

				}


			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_rejected' => number_format($total_approved, 2),

		);
		$return_data2 = $fields1;
		$fields1 = array();


		//daywise

		$query1 = DB::table('tbl_route_order_header')
			->select(
				DB::raw('DATE_FORMAT(tbl_route_order_header.created_at, "%a") as day'),
				DB::raw('MONTHNAME(tbl_route_order_header.created_at) as month'),
				DB::raw('SUM(footer_total) as footer_total')
			)
			->when($previousWeek && $formatte, function ($query1) use ($previousWeek, $formatte) {
				return $query1->whereDate('tbl_route_order_header.created_at', '>=', $previousWeek)
					->whereDate('tbl_route_order_header.created_at', '<=', $formatte);
			})
			->where('tbl_route_order_header.status', 'rejected');
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		$get_material_data1 = $query1->groupBy('month', 'day')->get();

		$day_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {
			$days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

			foreach ($get_material_data1 as $day_wise) {
				$day_name = substr($day_wise->day, 0, 3);
				$day_sale[$day_name] = (float) $day_wise->footer_total;
			}

			foreach ($days as $key => $day_name) {
				$total_sales = isset($day_sale[$day_name]) ? $day_sale[$day_name] : 0;
				$final_array[$key]['days'] = $day_name;
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);
			}
		}

		//daywise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'day' => $final_array, 'API_Status' => 1, 'Message' => "Weekly Route Order Cancel Data Retrieved Successfully");
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	//end 


	//monthly cancel data


	public function get_monthly_route_order_cancel_data(Request $request)
	{

		$role = mobile_login_role_info($request->user_id);




		$currentMonth = date('m');
		$year = date("Y");

		$fields = array();
		$return_data1 = array();
		$return_data2 = array();

		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('COUNT(tbl_route_order_header.status) as total_rejected'), 'tbl_route_order_header.status', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			->whereMonth('created_at', $currentMonth)
			->whereYear('created_at', '=', $year)
			->where('tbl_route_order_header.status', 'rejected');
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}

		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'Canceled') {
					$total_approved += $material_data->total_rejected;

				}

			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_rejected' => number_format($total_approved, 2),

		);
		$return_data2 = $fields1;
		$fields1 = array();

		//monthwise

		$query1 = DB::table('tbl_route_order_header')
			->select(
				DB::raw('YEAR(tbl_route_order_header.created_at) year, DATE(tbl_route_order_header.created_at) day'),
				DB::raw('SUM(footer_total) as footer_total')
			)
			->where('tbl_route_order_header.status', 'rejected')
			->whereMonth('created_at', $currentMonth)
			->whereYear('created_at', '=', $year);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		if ($role !== null && $role->is_route_access == 1) {
			$query1->whereIn('tbl_route_order_header.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_material_data1 = $query1->groupby('year', 'day')->get();
		$month_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {

			foreach ($get_material_data1 as $month_wise) {

				$month_sale[$month_wise->day] = (float) $month_wise->footer_total;
			}

			$day = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $year);

			if ($currentMonth <= 9) {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			} else {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			}

			$first_date = date($f_date);
			$last_date = date($l_date);

			while ($first_date <= $last_date) {

				$days[] = $first_date;
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			}

			foreach ($days as $key => $month_wise) {
				$total_sales = isset($month_sale[$month_wise]) ? $month_sale[$month_wise] : 0;
				$final_array[$key]['date'] = date('d', strtotime($month_wise));
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);


			}

		}

		//monthwise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'month' => $final_array, 'API_Status' => 1, 'Message' => "Monthly Route Order Cancel Data Retrieved Successfully");
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	//end

	public function get_all_route_order_cancel_data(Request $request)
	{
		$currentMonths = Carbon::now();
		$currentMonth = $currentMonths->subMonth();

		$fields = array();
		$return_data1 = array();
		$return_data2 = array();
		$currentMonth = date('m');
		$year = date("Y");

		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('COUNT(tbl_route_order_header.status) as total_approved'), 'tbl_route_order_header.status', DB::raw('SUM(footer_total) as footer_total'), DB::raw('SUM(total_invoice_value) as total_invoice_value'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			->where('tbl_route_order_header.status', 'rejected')
			->whereYear('tbl_route_order_header.created_at', '=', $year);

		if (!empty($request->route)) {
			$query->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		$get_material_data = $query->get();

		$total_approved = 0;
		$total_pending = 0;
		$footer_total = 0;
		$total_vat = 0;
		$total_discount = 0;
		$net_total_amount = 0;

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total += isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat += isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount += isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount += isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				if ($material_data->status == 'approved') {
					$total_approved += $material_data->total_approved;

				} elseif ($material_data->status == 'pending') {
					$total_pending += $material_data->total_approved;
				}

			}

		}

		$fields1[] = array(
			'footer_total' => number_format($footer_total, 2),
			'total_vat' => number_format($total_vat, 2),
			'total_discount' => number_format($total_discount, 2),
			'net_total_amount' => number_format($net_total_amount, 2),
			'total_approved' => number_format($total_approved, 2),
			'total_pending' => number_format($total_pending, 2),
		);
		$return_data2 = $fields1;
		$fields1 = array();

		//monthwise

		$query1 = DB::table('tbl_route_order_header')
			->select(
				DB::raw('SUM(footer_total) as footer_total')
				,
				DB::raw('YEAR(tbl_route_order_header.created_at) year, DATE(tbl_route_order_header.created_at) day')
			)
			->where('tbl_route_order_header.status', 'Canceled')
			->whereMonth('created_at', $currentMonth)
			->whereYear('created_at', '=', $year);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_order_header.route_id', $request->route);
		}
		$get_material_data1 = $query1->groupby('year', 'day')->get();

		$month_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {

			foreach ($get_material_data1 as $month_wise) {

				$month_sale[$month_wise->day] = (float) $month_wise->footer_total;
			}

			$day = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $year);

			if ($currentMonth <= 9) {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			} else {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			}

			$first_date = date($f_date);
			$last_date = date($l_date);

			while ($first_date <= $last_date) {

				$days[] = $first_date;
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			}

			foreach ($days as $key => $month_wise) {
				$total_sales = isset($month_sale[$month_wise]) ? $month_sale[$month_wise] : 0;
				$final_array[$key]['date'] = date('d', strtotime($month_wise));
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);


			}

		}

		//monthwise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'month' => $final_array, 'API_Status' => 1, 'Message' => "All  Route Order Cancel Data Retrieved Successfully");
		} else {
			return array('Route_Wise' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}



	// public function get_customer_segment_wise(Request $request)
	// {
	// 	ini_set('memory_limit', '-1');
	// 	$role = mobile_login_role_info($request->user_id);
	// 	$currentYear = Carbon::now()->year;
	// 	$currentMonth = Carbon::now()->month;

	// 	$query = DB::table('tbl_customer')
	// 		->select(
	// 			DB::raw('COUNT(tbl_customer.id) as customer_count'),
	// 			'tbl_customer.customer_category',
	// 			'tbl_customer_category.customer_category_code',
	// 			'tbl_customer_category.customer_category_name'
	// 		)
	// 		->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
	// 		->where('tbl_customer.customer_category', '!=', '')
	// 	//	->where('tbl_customer.status', '=', 'active')
	// 	;

	// 	if ($request->year && $request->month) {
	// 		$query->whereYear('tbl_customer.created_at', $request->year)
	// 			->whereMonth('tbl_customer.created_at', $request->month);
	// 	} elseif ($request->month) {
	// 		$query->whereMonth('tbl_customer.created_at', $request->month)
	// 			->whereYear('tbl_customer.created_at', $currentYear);
	// 	} elseif ($request->year) {
	// 		$query->whereYear('tbl_customer.created_at', $request->year);
	// 	} else {
	// 		$query->whereMonth('tbl_customer.created_at', $currentMonth)
	// 			->whereYear('tbl_customer.created_at', $currentYear);
	// 	}

	// 	if (!empty($request->route)) {
	// 		$query->whereIn('tbl_customer.route_id', $request->route);
	// 	}

	// 	if ($role !== null && $role->is_route_access == 1) {
	// 		$query->whereIn('tbl_customer.warehouse_id', explode(",", $role->warehouse_id));
	// 	}

	// 	$customer = $query->groupBy('tbl_customer.customer_category', 'tbl_customer_category.customer_category_code', 'tbl_customer_category.customer_category_name')
	// 		->get();

 
	// 	$month_sale1 = [];
	// 	$final_array = [];
	// 	foreach ($customer as $key => $customer_data) {

	// 		if ($customer_data->customer_category !== null) {
	// 			$final_array[$key]['customer_category'] = $customer_data->customer_category;
	// 			$final_array[$key]['customer_category_code'] = $customer_data->customer_category_code;
	// 			$final_array[$key]['customer_category_name'] = $customer_data->customer_category_name;
	// 			$final_array[$key]['total_customer'] = (float) $customer_data->customer_count;
	// 		}
	// 	}

	// 	if (count($customer) > 0) {
	// 		return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Customer Data Retrieved Successfully");
	// 	} else {
	// 		return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
	// 	}
	// }


	
	public function get_customer_segment_wise(Request $request)
	{
		ini_set('memory_limit', '-1');
		$role = mobile_login_role_info($request->user_id);
		$currentYear = Carbon::now()->year;
		$currentMonth = Carbon::now()->month;

		$query = DB::table('tbl_customer')
			->select(
				DB::raw('COUNT(tbl_customer.id) as customer_count'),
				'tbl_customer.customer_category',
				'tbl_customer_category.customer_category_code',
				'tbl_customer_category.customer_category_name'
			)
			->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
			->where('tbl_customer.customer_category', '!=', '')
			//->where('tbl_customer.customer_type',1)
			->where('tbl_customer.status', '=', 'active');

		// if ($request->year && $request->month) {
		// 	$query->whereYear('tbl_customer.created_at', $request->year)
		// 		->whereMonth('tbl_customer.created_at', $request->month);
		// } elseif ($request->month) {
		// 	$query->whereMonth('tbl_customer.created_at', $request->month)
		// 		->whereYear('tbl_customer.created_at', $currentYear);
		// } elseif ($request->year) {
		// 	$query->whereYear('tbl_customer.created_at', $request->year);
		//  }
		//else {
		// 	$query->whereMonth('tbl_customer.created_at', $currentMonth)
		// 		->whereYear('tbl_customer.created_at', $currentYear);
		// }

		if (!empty($request->route)) {
			$query->whereIn('tbl_customer.route_id', $request->route);
		}

		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_customer.warehouse_id', explode(",", $role->warehouse_id));
		}

		$customer = $query->groupBy('tbl_customer.customer_category')
			->get();



		$month_sale1 = [];
		$final_array = [];
		foreach ($customer as $key => $customer_data) {

			if ($customer_data->customer_category !== null) {
				$final_array[$key]['customer_category'] = $customer_data->customer_category;
				$final_array[$key]['customer_category_code'] = $customer_data->customer_category_code;
				$final_array[$key]['customer_category_name'] = $customer_data->customer_category_name;
				$final_array[$key]['total_customer'] = (float) $customer_data->customer_count;
			}
		}

		if (count($customer) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Customer Data Retrieved Successfully");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function get_outstanding_route_wise(Request $request)
	{
	 
    ini_set('memory_limit', '-1');
 
    $role = mobile_login_role_info($request->user_id); 
    $currentYear = Carbon::now()->year;
    $currentMonth = Carbon::now()->month;
	
    $query = DB::table('tbl_outstanding_details as rd')
        ->leftJoin('tbl_route', 'rd.route_id', '=', 'tbl_route.id')
        ->select(
            DB::raw("SUM(rd.amount_outsatnding) as total_amount_outsatnding"),
            'rd.customer_id',
            'rd.route_id',
            'tbl_route.route_code',
            'tbl_route.route_name'
        );

     
    if ($request->route) {
        $query->whereIn('rd.route_id', $request->route);
    } else {
       
        $query->whereIn('rd.route_id', []);
    }
 
    $outstanding = $query->groupBy('rd.route_id')->get();
 
    $final_array = [];

    // Loop through the outstanding data and format it
    foreach ($outstanding as $key => $customer_data) {
        // Check if customer_category is not null (if applicable)
       
            $final_array[$key]['route_id'] = $customer_data->route_id;
            $final_array[$key]['route_code'] = $customer_data->route_code;
            $final_array[$key]['route_name'] = $customer_data->route_name;
            $final_array[$key]['total_amount_outsatnding'] = (float) $customer_data->total_amount_outsatnding;
       
    }

    // Return the result with appropriate status and message
    if (count($outstanding) > 0) {
        return [
            'Result' => $final_array,
            'API_Status' => 1,
            'Message' => "Customer Data Retrieved Successfully"
        ];
    } else {
        return [
            'Result' => [],
            'API_Status' => 0,
            'Message' => "No Data Found"
        ];
    }
}

	public function route_productivity_rate_weakly(Request $request)
	{

		$fromdate = Carbon::now();
		$formattedFromDate = $fromdate->format('Y-m-d');
		$previousWeek = Carbon::now()->subWeek()->toDateString();
		$days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
		$day_sales = [];
		$day_sales1 = [];
		$day_sales2 = [];
		$day_sales12 = [];

		$query = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('SUM(d.total_planned_customer)as total_planned_customer'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$query->whereIn('d.route_id', $request->route);
		}
		$get_route_success = $query->groupBy('salesman_id', 'day')->get();

		$visitQuery = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->where('d.plan_visite', '=', 1)
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$visitQuery->whereIn('d.route_id', $request->route);
		}

		$visit = $visitQuery->groupBy('salesman_id', 'day')->get();

		$unvisitQuery = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->where('d.plan_visite', '=', 0)
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$unvisitQuery->whereIn('d.route_id', $request->route);
		}

		$unvisit = $unvisitQuery->groupBy('salesman_id', 'day')->get();

		$soldQuery = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.sold_customer) as sold_customer_count1'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->where('d.sold_customer', '=', 1)
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$soldQuery->whereIn('d.route_id', $request->route);
		}

		$sol_customer = $soldQuery->groupBy('salesman_id', 'day')->get();

		foreach ($sol_customer as $day_wise2) {
			$day_name = substr($day_wise2->day, 0, 3);

			if (!isset($day_sales1[$day_name])) {
				$day_sales1[$day_name] = [];
			}

			$day_sales1[$day_name][] = $day_wise2->sold_customer_count1;
		}

		foreach ($unvisit as $day_wise1) {
			$day_name = substr($day_wise1->day, 0, 3);

			if (!isset($day_sales2[$day_name])) {
				$day_sales2[$day_name] = [];
			}

			$day_sales2[$day_name][] = $day_wise1->plan_visite_count1;
		}

		foreach ($get_route_success as $day_wise12) {
			$day_name = substr($day_wise12->day, 0, 3);

			if (!isset($day_sales12[$day_name])) {
				$day_sales12[$day_name] = [];
			}

			$day_sales12[$day_name][] = $day_wise12->total_planned_customer;
		}

		foreach ($visit as $day_wise) {
			$day_name = substr($day_wise->day, 0, 3);

			if (!isset($day_sales[$day_name])) {
				$day_sales[$day_name] = [];
			}

			$day_sales[$day_name][] = $day_wise->plan_visite_count1;
		}

		$success_rate_average = 0;
		$productivity_rate_average1 = 0;
		$productivity_rate_average1234 = 0;
		$success_rate_average2 = 0;
		$success_rate_average1 = 0;
		$success_rate_average1234 = 0;
		$visit1 = 0;
		$unvisit1 = 0;
		$count123 = 0;
		$sold = 0;
		foreach ($days as $key => $day_name) {
			if (isset($day_sales[$day_name])) {
				$success_rate_average += array_sum($day_sales[$day_name]);
			}

			if (isset($day_sales12[$day_name])) {
				$productivity_rate_average1 += array_sum($day_sales12[$day_name]);
			}
			if (isset($day_sales2[$day_name])) {
				$success_rate_average2 += array_sum($day_sales2[$day_name]);
			}

			if (isset($day_sales1[$day_name])) {
				$success_rate_average1 += array_sum($day_sales1[$day_name]);
			}


			$sold = ($success_rate_average1 ?? []);
			$visit1 = ($success_rate_average ?? []);
			$sold1 = ($productivity_rate_average1 ?? []);
			$unvisit1 = ($success_rate_average2 ?? []);
			$count123 = $visit1 + $unvisit1;

			if ($count123 > 0) {
				$success_rate_average1234 = ($sold / $count123) * 100;
			}


			if ($sold1 > 0) {
				$productivity_rate_average1234 = ($visit1 / $sold1) * 100;
			}

			$final_array['route_productivity_rate'] = number_format($productivity_rate_average1234, 2) . "%";
			$final_array['route_success_rate'] = number_format($success_rate_average1234, 2) . "%";

		}


		if (count($days) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Weekly Route Wise Productivity Rate");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function planned_visit_weakly(Request $request)
	{

		$fromdate = Carbon::now();
		$formattedFromDate = $fromdate->format('Y-m-d');
		$previousWeek = Carbon::now()->subWeek()->toDateString();
		$days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
		$day_sales = [];
		$day_sales1 = [];
		$day_sales2 = [];
		$day_sales3 = [];
		$day_sales4 = [];

		$customerQuery = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.total_planned_customer) as total_planned_customer'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$customerQuery->whereIn('d.route_id', $request->route);
		}

		$planned_customer = $customerQuery->groupBy('salesman_id', 'day')->get();

		$visitQuery = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->where('d.plan_visite', '=', 1)
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$visitQuery->whereIn('d.route_id', $request->route);
		}

		$visit = $visitQuery->groupBy('salesman_id', 'day')->get();

		$unvisitQuery = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.plan_visite) as plan_visite_count1'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->where('d.plan_visite', '=', 0)
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if ($request->has('route') && !empty($request->route)) {
			$unvisitQuery->whereIn('d.route_id', $request->route);
		}

		$unvisit = $unvisitQuery->groupBy('salesman_id', 'day')->get();

		$query = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.shop_open) as shop_open_count1'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->where('d.shop_open', '=', 0)
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$query->whereIn('d.route_id', $request->route);
		}

		$closed_customer = $query->groupBy('salesman_id', 'day')->get();


		$query = DB::table('tbl_daily_route_plans as d')
			->select(DB::raw('COUNT(d.sold_customer) as sold_customer_count1'), DB::raw('DATE_FORMAT(d.created_at, "%a") as day'))
			->where('d.sold_customer', '=', 1)
			->whereBetween('d.created_at', [$previousWeek, $formattedFromDate]);

		if (!empty($request->route)) {
			$query->whereIn('d.route_id', $request->route);
		}

		$sol_customer = $query->groupBy('salesman_id', 'day')->get();


		foreach ($planned_customer as $day_wise) {
			$day_name = substr($day_wise->day, 0, 3);

			if (!isset($day_sales4[$day_name])) {
				$day_sales4[$day_name] = [];
			}

			$day_sales4[$day_name][] = $day_wise->total_planned_customer;
		}

		foreach ($sol_customer as $day_wise) {
			$day_name = substr($day_wise->day, 0, 3);

			if (!isset($day_sales3[$day_name])) {
				$day_sales3[$day_name] = [];
			}

			$day_sales3[$day_name][] = $day_wise->sold_customer_count1;
		}


		foreach ($closed_customer as $day_wise) {
			$day_name = substr($day_wise->day, 0, 3);

			if (!isset($day_sales2[$day_name])) {
				$day_sales2[$day_name] = [];
			}

			$day_sales2[$day_name][] = $day_wise->shop_open_count1;
		}

		foreach ($unvisit as $day_wise) {
			$day_name = substr($day_wise->day, 0, 3);

			if (!isset($day_sales1[$day_name])) {
				$day_sales1[$day_name] = [];
			}

			$day_sales1[$day_name][] = $day_wise->plan_visite_count1;
		}

		foreach ($visit as $day_wise) {
			$day_name = substr($day_wise->day, 0, 3);

			if (!isset($day_sales[$day_name])) {
				$day_sales[$day_name] = [];
			}

			$day_sales[$day_name][] = $day_wise->plan_visite_count1;
		}

		$visit_count = 0;
		$visit_count1 = 0;
		$un_visist_count = 0;
		$closed_count = 0;
		$sold_count = 0;

		foreach ($days as $key => $day_name) {
			if (isset($day_sales[$day_name])) {
				$visit_count += count($day_sales[$day_name]);
			}

			if (isset($day_sales4[$day_name])) {
				$visit_count1 += count($day_sales4[$day_name]);
			}

			if (isset($day_sales1[$day_name])) {
				$un_visist_count += array_sum($day_sales1[$day_name]);
			}

			if (isset($day_sales2[$day_name])) {
				$closed_count += array_sum($day_sales2[$day_name]);
			}
			if (isset($day_sales3[$day_name])) {
				$sold_count += array_sum($day_sales3[$day_name]);
			}

			$final_array['planned_visit'] = $visit_count;
			$final_array['pending_visit'] = $un_visist_count;
			$final_array['outlet_closed'] = $closed_count;
			$final_array['outlet_sold'] = $sold_count;
			$final_array['planned_outlet'] = $visit_count1;
		}

		if (count($days) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Weekly Planned Visit");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}


	public function new_daily_route_wise_sells(Request $request)
	{

		$txt = date('t');
		$salesman = DB::table('tbl_salesman_target_header')
			->select('monthaly_target')
			->first();

		$salesman = $salesman->monthaly_target ?? 0;
		$salesman_target = (floor($salesman / $txt));

		$currentDate = now()->toDateString();

		$fields = array();
		$return_data1 = array();
		$fields1 = array();
		$return_data2 = array();
		$return_data9 = array();
		$return_data11 = array();
		$return_data12 = array();
		$return_data121 = array();

		$query = DB::table('tbl_route_invoice_header')
			->select(DB::raw('SUM(total_invoice_value) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			->whereDate('tbl_route_invoice_header.created_at', '=', $currentDate)
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0');
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}

		$get_material_data = $query->get();

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;
			}

			$fields1[] = array(
				'total' => number_format($footer_total, 2),
				'total_vat' => number_format($total_vat, 2),
				'total_discount' => number_format($total_discount, 2),
				'net_total_amount' => number_format($net_total_amount, 2),
				'salesman_target' => number_format($salesman_target, 2),
			);

			$return_data2 = $fields1;
			$fields1 = array();
		}


		// Hourly

		$query1 = DB::table('tbl_route_invoice_header')
			->select(DB::raw('HOUR(tbl_route_invoice_header.created_at) as hour'), DB::raw('SUM(total_invoice_value) as footer_total'))
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->whereDate('tbl_route_invoice_header.created_at', '=', $currentDate);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		$get_material_data2 = $query1->groupBy('hour')->get();

		$hourly_sale = [];
		$final_array_hourly = [];

		if (!$get_material_data2->isEmpty()) {
			$hours = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24];

			foreach ($hours as $key => $hour) {
				$formatted_hour = $hour;
				$hourly_sale[$formatted_hour] = 0;
			}
			foreach ($get_material_data2 as $hourly_wise) {
				$formatted_hour = $hourly_wise->hour;
				$hourly_sale[$formatted_hour] = (float) $hourly_wise->footer_total;
			}

			foreach ($hourly_sale as $hour => $total_sales) {

				$final_array_hourly[] = [
					'hour' => (string) $hour,
					'footer_total' => number_format($total_sales, 2),
				];
			}

		}
		// dd($get_material_data); 
		// Hourly end

		if (count($get_material_data) > 0) {
			return array(
				'Final_Total' => $return_data2,
				'hour' => $final_array_hourly,
				'API_Status' => 1,
				'Message' => "Daily Route Wise Sales"
			);
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}


	public function new_weekly_route_wise_sells(Request $request)
	   { 
		$txt = date('t');
		$daysInWeek = 7;
		$result = $txt / $daysInWeek;
		$Week = (floor($result));
		$currentMonth = date('m');
		$salesman = DB::table('tbl_salesman_target_header')->select('monthaly_target')->first();
		$salestarget = $salesman->monthaly_target ?? 0;
		$sales_target = ($salestarget / $Week);
		$fromdate = Carbon::now();
		$formatte = $fromdate->endOfDay()->toDateTimeString(); // End of the current day (23:59:59)
		$previousWeek = Carbon::now()->subWeek()->startOfDay()->toDateTimeString(); // Start of the previous week's day
		$fields1 = array();
		$return_data2 = array();
		//dd($formatte,$previousWeek);
		$startOfWeek = Carbon::now()->startOfWeek()->toDateTimeString(); // Start of the current week (Monday 00:00:00)
		$endOfWeek   = Carbon::now()->endOfWeek()->toDateTimeString();   // End of the current week (Sunday 23:59:59)
		//dd($startOfWeek,$endOfWeek);
  		   $query = DB::table('tbl_route_invoice_header')
			->select(DB::raw('SUM(total_invoice_value) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			 ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0');
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		$get_material_data = $query->get();

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				$fields1[$key1] = array(
					'total' => number_format($footer_total, 2),
					'total_vat' => number_format($total_vat, 2),
					'total_discount' => number_format($total_discount, 2),
					'net_total_amount' => number_format($net_total_amount, 2),
					'sales_target' => number_format($sales_target, 2),
				);
			}
			$return_data2 = $fields1;
			$fields1 = array();
		}

		//daywise

		$query1 = DB::table('tbl_route_invoice_header')
			->select(DB::raw('DATE_FORMAT(tbl_route_invoice_header.created_at, "%a") as day'), DB::raw('MONTHNAME(tbl_route_invoice_header.created_at) as month'), DB::raw('SUM(total_invoice_value) as footer_total'))
			//->whereBetween('created_at', [$previousWeek, $formatte])
			 ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0');
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		$get_material_data2 = $query1->groupBy('month', 'day')->get();

		$day_sale = [];
		$final_array = [];

		if (!$get_material_data2->isEmpty()) {
			$days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat','Sun'];

			foreach ($get_material_data2 as $day_wise) {
				$day_name = substr($day_wise->day, 0, 3);
				$day_sale[$day_name] = (float) $day_wise->footer_total;
			}

			foreach ($days as $key => $day_name) {
				$total_sales = isset($day_sale[$day_name]) ? $day_sale[$day_name] : 0;
				$final_array[$key]['days'] = $day_name;
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);
			}
		}

		//daywise end

		if (count($get_material_data) > 0) {
			return array(
				'Final_Total' => $return_data2,
				'day' => $final_array,
				'API_Status' => 1,
				'Message' => "Weekly Route Wise Sales"
			);
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function new_monthly_route_wise_sells(Request $request)
	{
		$oneMonthAgo = Carbon::now()->subMonth()->toDateString();
		$fromdate = Carbon::now();
		$formatte = $fromdate->endOfDay()->toDateTimeString(); // End of the current day (23:59:59)
		$startOfMonth = Carbon::now()->startOfMonth()->toDateTimeString(); // Start of the current month (1st day 00:00:00)
        $endOfMonth   = Carbon::now()->endOfMonth()->toDateTimeString();   // End of the current month (last day 23:59:59)

		$salesman = DB::table('tbl_salesman_target_header')
			->select('monthaly_target')
			->first();
		$currentMonth = date('m');
		$year = date("Y");
		$return_data2 = array();

		$query = DB::table('tbl_route_invoice_header')
			->select(DB::raw('SUM(total_invoice_value) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'), DB::raw('YEAR(tbl_route_invoice_header.created_at) year, DATE(tbl_route_invoice_header.created_at) day'))
			
			//->whereBetween('created_at', [$oneMonthAgo, $formatte])
			->whereBetween('created_at', [$startOfMonth , $endOfMonth])
			->whereYear('created_at', '=', $year)
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0');
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		$get_material_data = $query->get();

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {

				$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				$fields1[$key1] = array(

					'total' => number_format($footer_total, 2),
					'total_vat' => number_format($total_vat, 2),
					'total_discount' => number_format($total_discount, 2),
					'net_total_amount' => number_format($net_total_amount, 2),
					'sales_target' => number_format($salesman->monthaly_target ?? 0, 2),
				);

			}

			$return_data2 = $fields1;
			$fields1 = array();
		}


		//monthwise

		$query1 = DB::table('tbl_route_invoice_header')
			->select(
				DB::raw('SUM(total_invoice_value) as footer_total')
				,
				DB::raw('YEAR(tbl_route_invoice_header.created_at) year, DATE(tbl_route_invoice_header.created_at) day')
			)
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			//->whereBetween('created_at', [$oneMonthAgo, $formatte])
			->whereBetween('created_at', [$startOfMonth , $endOfMonth])
			->whereYear('created_at', '=', $year);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		$get_material_data1 = $query1->groupby('year', 'day')->get();

		$month_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {

			foreach ($get_material_data1 as $month_wise) {

				$month_sale[$month_wise->day] = (float) $month_wise->footer_total;
			}

			$day = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $year);

			if ($currentMonth <= 9) {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			} else {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			}

			$first_date = date($f_date);
			$last_date = date($l_date);

			while ($first_date <= $last_date) {

				$days[] = $first_date;
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			}

			foreach ($days as $key => $month_wise) {
				$total_sales = isset($month_sale[$month_wise]) ? $month_sale[$month_wise] : 0;
				$final_array[$key]['date'] = date('d', strtotime($month_wise));
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);


			}

		}

		//monthwise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'month' => $final_array, 'API_Status' => 1, 'Message' => "Monthly Route Wise Sales");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function new_defaults_total_sells(Request $request)
	{

		$salesman = DB::table('tbl_salesman_target_header')
			->select('monthaly_target')
			->first();
		$currentMonth = date('m');
		$fields1 = array();
		$return_data2 = array();
		$year = date("Y");

		$query = DB::table('tbl_route_invoice_header')
			->select('route_id', DB::raw('SUM(total_invoice_value) as footer_total'), DB::raw('SUM(total_vat) as total_vat'), DB::raw('SUM(total_discount) as total_discount'), DB::raw('SUM(net_total_amount) as net_total_amount'))
			->where('tbl_route_invoice_header.is_counter', '0')
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->whereYear('tbl_route_invoice_header.created_at', '=', $year);
		if (!empty($request->route)) {
			$query->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		$get_material_data = $query->get();

		if ($get_material_data != '') {
			$fields1 = array();
			foreach ($get_material_data as $key1 => $material_data) {
				$footer_total = isset($material_data->footer_total) ? $material_data->footer_total : 0;
				$total_vat = isset($material_data->total_vat) ? $material_data->total_vat : 0;
				$total_discount = isset($material_data->total_discount) ? $material_data->total_discount : 0;
				$net_total_amount = isset($material_data->net_total_amount) ? $material_data->net_total_amount : 0;

				$fields1[$key1] = array(
					'total' => number_format($footer_total, 2),
					'total_vat' => number_format($total_vat, 2),
					'total_discount' => number_format($total_discount, 2),
					'net_total_amount' => number_format($net_total_amount, 2),
					'salesman' => number_format($salesman->monthaly_target ?? 0, 2),
				);
			}

			$return_data2 = $fields1;
			$fields1 = array();
		}

		//monthwise

		$query1 = DB::table('tbl_route_invoice_header')
			->select(
				DB::raw('SUM(total_invoice_value) as footer_total')
				,
				DB::raw('YEAR(tbl_route_invoice_header.created_at) year, DATE(tbl_route_invoice_header.created_at) day')
			)
			->where('tbl_route_invoice_header.reverse_flag', '0')
			->where('tbl_route_invoice_header.is_counter', '0')
			->whereMonth('created_at', $currentMonth)
			->whereYear('created_at', '=', $year);
		if (!empty($request->route)) {
			$query1->whereIn('tbl_route_invoice_header.route_id', $request->route);
		}
		$get_material_data1 = $query1->groupby('year', 'day')->get();

		$month_sale = [];
		$final_array = [];

		if (!$get_material_data1->isEmpty()) {

			foreach ($get_material_data1 as $month_wise) {

				$month_sale[$month_wise->day] = (float) $month_wise->footer_total;
			}

			$day = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $year);

			if ($currentMonth <= 9) {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			} else {
				$f_date = $year . '-' . $currentMonth . '-01';
				$l_date = $year . '-' . $currentMonth . '-' . $day;
			}

			$first_date = date($f_date);
			$last_date = date($l_date);

			while ($first_date <= $last_date) {

				$days[] = $first_date;
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			}

			foreach ($days as $key => $month_wise) {
				$total_sales = isset($month_sale[$month_wise]) ? $month_sale[$month_wise] : 0;
				$final_array[$key]['date'] = date('d', strtotime($month_wise));
				$final_array[$key]['footer_total'] = number_format($total_sales, 2);


			}

		}

		//monthwise end

		if (count($get_material_data) > 0) {
			return array('Final_Total' => $return_data2, 'month' => $final_array, 'API_Status' => 1, 'Message' => " Route Wise Sales");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function get_route_delivery_stock_data(Request $request)
	{

		$currentDate = Carbon::now()->format('Y-m-d');

		$query = DB::table('tbl_temprary_delivery_stock')
			->select(
				DB::raw('SUM(tbl_temprary_delivery_stock.base_qty) as qty'),
				'tbl_temprary_delivery_stock.item_id',
				'tbl_temprary_delivery_stock.uom',
				'tbl_material_master.material_code',
				'tbl_material_master.material_name',
				'tbl_material_master.brand',
				'tbl_brand_type.brand_code',
				'tbl_brand_type.brand_name',
				'tbl_unit_of_measurement.unit_notation'
			)
			->leftJoin('tbl_route_delivery_header', 'tbl_temprary_delivery_stock.delivery_id', '=', 'tbl_route_delivery_header.id')
			->leftJoin('tbl_material_master', 'tbl_temprary_delivery_stock.item_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_temprary_delivery_stock.uom', '=', 'tbl_unit_of_measurement.id')
			->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
			->where('tbl_route_delivery_header.load_status', '=', 'Load Created')
			->where('tbl_route_delivery_header.order_date', '=', $currentDate);

		if ($request->salesman) {
			$query->where('tbl_route_delivery_header.salesman_id', $request->salesman);
		}
		$route_delivery = $query->groupBy('tbl_temprary_delivery_stock.item_id')->get();
		//  dd($route_delivery);
		$final_array = [];
		foreach ($route_delivery as $key => $route_delivery_data) {
			$final_array[$key]['qty'] = $route_delivery_data->qty;
			$final_array[$key]['item_id'] = $route_delivery_data->item_id;
			$final_array[$key]['material_code'] = $route_delivery_data->material_code;
			$final_array[$key]['material_name'] = $route_delivery_data->material_name;
			$final_array[$key]['uom_id'] = $route_delivery_data->uom;
			$final_array[$key]['unit_notation'] = $route_delivery_data->unit_notation;
			$final_array[$key]['brand_id'] = $route_delivery_data->brand;
			$final_array[$key]['brand_code'] = $route_delivery_data->brand_code;
			$final_array[$key]['brand_name'] = $route_delivery_data->brand_name;
		}

		if (count($route_delivery) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => " Delivery Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function comaplaint_management_api(Request $request)
	{

		DB::beginTransaction();
		try {
			$current = Carbon::now();
			$get_company_id = DB::table('tbl_salesman')
				->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_user', 'tbl_company.id', '=', 'tbl_user.id')
				->select('tbl_salesman.id', 'tbl_salesman.company_id', 'tbl_company.menu_id', 'tbl_user.id as user_idss')
				->where('tbl_salesman.id', '=', $request->salesman_id)
				->first();

			$complaint = new ComplaintManagement();
			$complaint->complaint_no = $request->complaint_no;
			if ($request->hasFile('complaint_image')) {
				$path = $request->file('complaint_image')->store('public');
				$complaint->complaint_image = $path;
			}
			$complaint->about = $request->about;
			$complaint->brand = $request->brand;
			$complaint->item = $request->item;
			$complaint->complain = $request->complain;
			$complaint->complaint_type = $request->complaint_type;
			$complaint->latitude = $request->latitude;
			$complaint->longitude = $request->longitude;
			$complaint->status = $request->status;
			$complaint->company_id = isset($get_company_id->company_id) ? $get_company_id->company_id : '0';
			$complaint->created_user = isset($get_company_id->user_idss) ? $get_company_id->user_idss : '0';
			$complaint->salesman_id = $request->salesman_id;
			$complaint->customer_id = $request->customer_id;
			$complaint->created_at = $current;

			$save = $complaint->save();


			DB::commit();
			return array('API_Status' => 1, 'Message' => "Data Inserted");

		} catch (\Exception $exception) {

			DB::rollback();

			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		} catch (\Throwable $exception) {

			DB::rollback();


			return array('API_Status' => 0, 'Message' => "something went wrong, please try again");

		}

	}


	public function get_comaplaint_management_api_list()
	{

		/* $complaint =ComplaintManagement::get(); */
		$complaint = DB::table('tbl_complaint_management_api')
			->leftJoin('tbl_brand_type', 'tbl_complaint_management_api.brand', '=', 'tbl_brand_type.id')
			->leftJoin('tbl_material_master', 'tbl_complaint_management_api.item', '=', 'tbl_material_master.id')
			->leftJoin('tbl_customer', 'tbl_complaint_management_api.customer_id', '=', 'tbl_customer.id')
			->leftJoin('complainttypes', 'tbl_complaint_management_api.complaint_type', '=', 'complainttypes.id')
			->select(
				'tbl_complaint_management_api.complaint_no',
				'tbl_complaint_management_api.about',
				'tbl_complaint_management_api.complaint_type',
				'tbl_complaint_management_api.complaint_image',
				'tbl_complaint_management_api.responsed_message',
				'tbl_complaint_management_api.responsed_date',
				'tbl_complaint_management_api.status',
				'tbl_brand_type.id as brand',
				'tbl_brand_type.brand_code',
				'tbl_brand_type.brand_name',
				'tbl_material_master.id as item_id',
				'tbl_material_master.material_code',
				'tbl_material_master.material_name',
				'complainttypes.id as complaint_type_id',
				'complainttypes.code as complaint_type_code',
				'complainttypes.name as complaint_type_name',
				'tbl_customer.id as customer_id',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name'
			)->get();



		if (count($complaint) > 0) {
			return array('Result' => $complaint, 'API_Status' => 1, 'Message' => " Complaint Management Data Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}


	}

	public function get_comaplaint_type()
	{

		/* $complaint =ComplaintManagement::get(); */
		$complaint_type = DB::table('complainttypes')
			->select(
				'complainttypes.id as complaint_type_id',
				'complainttypes.code as complaint_type_code',
				'complainttypes.name as complaint_type_name'
			)->get();



		if (count($complaint_type) > 0) {
			return array('Result' => $complaint_type, 'API_Status' => 1, 'Message' => " Complaint type Data Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}


	}

	public function get_administrator_route_order_list(Request $request)
	{

		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$query = DB::table('tbl_route_order_header as header')
			->select(
				'header.id',
				'header.route_id',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'header.salesman_id',
				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_name',
				'header.customer_id',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'header.order_date',
				'header.route_delivery_date',
				'header.subregion_id',
				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'header.order_number',
				'header.region_id',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'header.trading_center_id',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'header.warehouse_id',
				'tbl_warehouse.warehouse_code',
				'tbl_warehouse.warehouse_name',
				'header.currency_id',
				'tbl_currency_type.currency_notation',
				'header.total_gross',
				'header.total_vat',
				'header.net_total_amount',
				'header.total_discount',
				'header.status',
				'header.total_invoice_value',
				'header.footer_total',
			)
			->leftJoin('tbl_route', 'header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_salesman', 'header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_warehouse', 'header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_region', 'header.region_id', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'header.subregion_id', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_trading_center', 'header.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_customer', 'header.customer_id', '=', 'tbl_customer.id')
			->where('header.created_by_salesman', '=', 1);
		if ($request->route) {
			$query->whereIn('header.route_id', $request->route);

		}

		if ($request->status) {
			$query->where('header.status','=', $request->status);

		}

		if (!empty($request->from_date)) {

			$fromDate = date('Y-m-d', strtotime($request->from_date));
			$query->whereRaw("DATE_FORMAT(header.created_at, '%Y-%m-%d') >= ?", [$fromDate]);
		}

		if (!empty($request->to_date)) {

			$toDate = date('Y-m-d', strtotime($request->to_date));
			$query->whereRaw("DATE_FORMAT(header.created_at, '%Y-%m-%d') <= ?", [$toDate]);
		}
		if (empty($request->from_date) && empty($request->to_date)) {
			$lastMonth = Carbon::now()->subMonth()->format('Y-m-d');
			$today = Carbon::now()->format('Y-m-d');
			$query->whereRaw("DATE(header.created_at) >= ?", [$lastMonth])
				->whereRaw("DATE(header.created_at) <= ?", [$today]);
			}


		$totalCount = $query->count();

		$get_data = $query->paginate($request->page_limit, ['*'], 'page', $request->page);

		if ($get_data->isNotEmpty()) {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $get_data[$key]->id;
				$return_data1[$key]['order_number'] = $get_data[$key]->order_number;
				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['route_code'] = $get_data[$key]->route_code;
				$return_data1[$key]['route_name'] = $get_data[$key]->route_name;
				$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
				$return_data1[$key]['salesman_code'] = $get_data[$key]->salesman_code;
				$return_data1[$key]['salesman_name'] = $get_data[$key]->salesman_name;
				$return_data1[$key]['customer_id'] = $get_data[$key]->customer_id;
				$return_data1[$key]['customer_code'] = $get_data[$key]->customer_code;
				$return_data1[$key]['customer_name'] = $get_data[$key]->customer_name;
				$return_data1[$key]['order_date'] = $get_data[$key]->order_date;
				$return_data1[$key]['route_delivery_date'] = $get_data[$key]->route_delivery_date;
				$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
				$return_data1[$key]['warehouse_code'] = $get_data[$key]->warehouse_code;
				$return_data1[$key]['warehouse_name'] = $get_data[$key]->warehouse_name;
				$return_data1[$key]['subregion_id'] = $get_data[$key]->subregion_id;
				$return_data1[$key]['sub_region_code'] = $get_data[$key]->sub_region_code;
				$return_data1[$key]['sub_region_name'] = $get_data[$key]->sub_region_name;
				$return_data1[$key]['region_id'] = $get_data[$key]->region_id;
				$return_data1[$key]['region_code'] = $get_data[$key]->region_code;
				$return_data1[$key]['region_name'] = $get_data[$key]->region_name;
				$return_data1[$key]['trading_center_id'] = $get_data[$key]->trading_center_id;
				$return_data1[$key]['trading_center_code'] = $get_data[$key]->trading_center_code;
				$return_data1[$key]['trading_name'] = $get_data[$key]->trading_name;
				$return_data1[$key]['currency_id'] = $get_data[$key]->currency_id;
				$return_data1[$key]['currency_notation'] = $get_data[$key]->currency_notation;
				$return_data1[$key]['total_gross'] = number_format($get_data[$key]->total_gross, 2);
				$return_data1[$key]['total_vat'] = number_format($get_data[$key]->total_vat, 2);
				$return_data1[$key]['total_discount'] = number_format($get_data[$key]->total_discount, 2);
				$return_data1[$key]['net_total_amount'] = number_format($get_data[$key]->net_total_amount, 2);
				$return_data1[$key]['total_order_value'] = number_format($get_data[$key]->total_invoice_value, 2);
				$return_data1[$key]['footer_total'] = number_format($get_data[$key]->footer_total, 2);
				$return_data1[$key]['status'] = ucfirst($get_data[$key]->status);
				$fields = array();

			}
		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'Total_Count' => $totalCount, 'page_limit' => $request->page_limit, 'page' => $request->page, 'API_Status' => 1, 'Message' => "Order Details", );
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function get_administrator_route_collection_list(Request $request)
	{

		$fields = array();
		$return_data1 = array();

		$query = DB::table('tbl_route_collection_header as rd')
			->select(
				'rd.id',
				'rd.collection_number',
				'rd.warehouse_id',
				'rd.customer_id',
				'rd.route_id',
				'rd.trading_center_id',
				'rd.collection_type',
				'rd.cheque_number',
				'rd.bank_name',
				'rd.account_number',
				'rd.branch_name',
				'rd.created_at',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_warehouse.warehouse_code',
				'tbl_warehouse.warehouse_name'
			)
			->leftJoin('tbl_route', 'rd.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_warehouse', 'rd.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_trading_center', 'rd.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_customer', 'rd.customer_id', '=', 'tbl_customer.id');
		if ($request->route) {
			$query->whereIn('rd.route_id', $request->route);

		}
		if (!empty($request->from_date)) {

			$fromDate = date('Y-m-d', strtotime($request->from_date));
			$query->whereRaw("DATE_FORMAT(rd.created_at, '%Y-%m-%d') >= ?", [$fromDate]);
		}

		if (!empty($request->to_date)) {

			$toDate = date('Y-m-d', strtotime($request->to_date));
			$query->whereRaw("DATE_FORMAT(rd.created_at, '%Y-%m-%d') <= ?", [$toDate]);
		}
 
		// if (empty($request->from_date) && empty($request->to_date)) {
		// 	$lastMonth = Carbon::now()->subMonth()->format('Y-m-d');
		// 	$today = Carbon::now()->format('Y-m-d');
		// 	$query->whereRaw("DATE(rd.created_at) >= ?", [$lastMonth])
		// 		->whereRaw("DATE(rd.created_at) <= ?", [$today]);
		// 	}

		$totalCount = $query->count();

		$get_data = $query->paginate($request->page_limit, ['*'], 'page', $request->page);

		if ($get_data->isNotEmpty()) {

			foreach ($get_data as $key => $details) {

				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['collection_number'] = $details->collection_number;
				$return_data1[$key]['warehouse_id'] = $details->warehouse_id;
				$return_data1[$key]['warehouse_code'] = $details->warehouse_code;
				$return_data1[$key]['warehouse_name'] = $details->warehouse_name;
				$return_data1[$key]['customer_id'] = $details->customer_id;
				$return_data1[$key]['customer_code'] = $details->customer_code;
				$return_data1[$key]['customer_name'] = $details->customer_name;
				$return_data1[$key]['route_id'] = $details->route_id;
				$return_data1[$key]['route_code'] = $details->route_code;
				$return_data1[$key]['route_name'] = $details->route_name;
				$return_data1[$key]['trading_center_id '] = $details->trading_center_id;
				$return_data1[$key]['trading_center_code '] = $details->trading_center_code;
				$return_data1[$key]['trading_name '] = $details->trading_name;
				$return_data1[$key]['collection_type'] = $details->collection_type;
				$return_data1[$key]['cheque_number'] = $details->cheque_number;
				$return_data1[$key]['bank_name'] = $details->bank_name;
				$return_data1[$key]['account_number'] = $details->account_number;
				$return_data1[$key]['branch_name'] = $details->branch_name;
				$return_data1[$key]['collection_date'] = $details->created_at;

			}
		}

		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'Total_Count' => $totalCount, 'page_limit' => $request->page_limit, 'page' => $request->page, 'API_Status' => 1, 'Message' => "Route Collection Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Collection Details NOt Found");
		}

	}

	//   public function get_administrator_route_return_order_list(Request $request)
	//   {

	//   }

	public function get_administrator_route_expense_list(Request $request)
	{

		$return_data1 = array();
		$date = date('Y-m-d');
		$query = DB::table('tbl_route_expenses')
			->leftJoin('tbl_route', 'tbl_route_expenses.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_warehouse', 'tbl_route_expenses.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_salesman', 'tbl_route_expenses.salesman_name', '=', 'tbl_salesman.id')

			->leftJoin('tbl_expense_type', 'tbl_route_expenses.expense_type', '=', 'tbl_expense_type.id')

			->select('tbl_route_expenses.id', 'tbl_route_expenses.expense_no', 'tbl_route_expenses.expense_type', 'tbl_route_expenses.expense_amount', 'tbl_route_expenses.comment', 'tbl_route_expenses.expense_date', 'tbl_route.route_code', 'tbl_route.id as route_id', 'tbl_route.route_name', 'tbl_warehouse.warehouse_code', 'tbl_warehouse.warehouse_name', 'tbl_warehouse.id as warehouse_id', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name', 'tbl_salesman.salesman_name as salesman_name1','tbl_salesman.id as saleman_id','tbl_expense_type.expense_name');
		if ($request->route) {
			$query->whereIn('tbl_route_expenses.route_id', $request->route);

		}
		if (!empty($request->from_date)) {

			$fromDate = date('Y-m-d', strtotime($request->from_date));
			$query->whereRaw("DATE_FORMAT(tbl_route_expenses.created_at, '%Y-%m-%d') >= ?", [$fromDate]);
		}

		if (!empty($request->to_date)) {

			$toDate = date('Y-m-d', strtotime($request->to_date));
			$query->whereRaw("DATE_FORMAT(tbl_route_expenses.created_at, '%Y-%m-%d') <= ?", [$toDate]);
		}

		if (empty($request->from_date) && empty($request->to_date)) {
			$lastMonth = Carbon::now()->subMonth()->format('Y-m-d');
			$today = Carbon::now()->format('Y-m-d');
			$query->whereRaw("DATE(tbl_route_expenses.created_at) >= ?", [$lastMonth])
				->whereRaw("DATE(tbl_route_expenses.created_at) <= ?", [$today]);
			}

		$totalCount = $query->count();

		$get_data = $query->paginate($request->page_limit, ['*'], 'page', $request->page);

 
		if ($get_data->isNotEmpty()) {

			foreach ($get_data as $key => $details) {

				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['expense_no'] = $details->expense_no;
				$return_data1[$key]['expense_type'] = $details->expense_type;
				$return_data1[$key]['expense_type_name'] = $details->expense_name;
				$return_data1[$key]['expense_amount'] = $details->expense_amount;
				$return_data1[$key]['comment'] = $details->comment;
				$return_data1[$key]['expense_date'] = $details->expense_date;
				$return_data1[$key]['route_code'] = $details->route_code;
				$return_data1[$key]['route_name'] = $details->route_name;
				$return_data1[$key]['route_id'] = $details->route_id;
				$return_data1[$key]['warehouse_code'] = $details->warehouse_code;
				$return_data1[$key]['warehouse_name'] = $details->warehouse_name;
				$return_data1[$key]['warehouse_id'] = $details->warehouse_id;
				$return_data1[$key]['salesman_code'] = $details->salesman_code;
				$return_data1[$key]['salesman_name'] = $details->salesman_name;
				$return_data1[$key]['salesman_name1'] = $details->salesman_name1;
				$return_data1[$key]['saleman_id'] = $details->saleman_id;

			}
		}

		if ($get_data->isNotEmpty()) {
			return array('Result' => $return_data1, 'Total_Count' => $totalCount, 'page_limit' => $request->page_limit, 'page' => $request->page, 'API_Status' => 1, 'Message' => "Route Expense Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Expense Details Not Found");
		}
	}


	public function get_administrator_route_order_details_list(Request $request)
{
	$return_data1 = array();

	$query = DB::table('tbl_route_order_details')
		->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
		->select(
			'tbl_route_order_details.id',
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
		);

	// Filter by header_id if provided
	if ($request->header_id) {
		$query->where('tbl_route_order_details.header_id', $request->header_id);
	}

	// Use pagination (default: 10 items per page, can be customized using $request->input('per_page'))
	$perPage = $request->input('per_page', 10); // Default to 10 if not provided
	$get_material_data = $query->paginate($perPage);

	// Transform data into desired format
	if ($get_material_data->isNotEmpty()) {
		foreach ($get_material_data as $key => $load_details1) {
			$return_data1[$key]['id'] = $load_details1->id;
			$return_data1[$key]['header_id'] = $load_details1->header_id;
			$return_data1[$key]['material_id'] = $load_details1->material_id;
			$return_data1[$key]['material_name'] = $load_details1->material_name;
			$return_data1[$key]['material_code'] = $load_details1->material_code;
			$return_data1[$key]['uom_id'] = $load_details1->uom_id;
			$return_data1[$key]['uom_name'] = $load_details1->unit_notation;
			$return_data1[$key]['quantity'] = $load_details1->quantity;
			$return_data1[$key]['total'] = $load_details1->total;
			$return_data1[$key]['gross_total'] = $load_details1->gross_total;
			$return_data1[$key]['unite_price'] = $load_details1->unite_price;
			$return_data1[$key]['net_amount'] = $load_details1->net_amount;
			$return_data1[$key]['vat'] = $load_details1->vat;
		}
	}

	// Return paginated response
	if ($get_material_data->isNotEmpty()) {
		return [
			'Result' => $return_data1,
			'Pagination' => [
				'current_page' => $get_material_data->currentPage(),
				'total_pages' => $get_material_data->lastPage(),
				'total_items' => $get_material_data->total(),
				'per_page' => $get_material_data->perPage(),
			],
			'API_Status' => 1,
			'Message' => 'Order Details',
		];
	} else {
		return ['Result' => [], 'API_Status' => 0, 'Message' => 'No Data Found'];
	}
}

	// public function get_administrator_route_order_details_list(Request $request)
	// {

		 
	// 	$return_data1 = array();

	// 	$query = DB::table('tbl_route_order_details')
	// 		->leftJoin('tbl_material_master', 'tbl_route_order_details.material_id', '=', 'tbl_material_master.id')
	// 		->leftJoin('tbl_unit_of_measurement', 'tbl_route_order_details.uom_id', '=', 'tbl_unit_of_measurement.id')
	// 		->select(
	// 			'tbl_route_order_details.id',
	// 			'tbl_route_order_details.header_id',
	// 			'tbl_route_order_details.material_id',
	// 			'tbl_route_order_details.uom_id',
	// 			'tbl_route_order_details.quantity',
	// 			'tbl_route_order_details.total',
	// 			'tbl_route_order_details.gross_total',
	// 			'tbl_route_order_details.vat',
	// 			'tbl_route_order_details.net_amount',
	// 			'tbl_route_order_details.unite_price',
	// 			'tbl_material_master.material_code',
	// 			'tbl_material_master.material_name',
	// 			'tbl_unit_of_measurement.unit_notation'
	// 		);
	// 	if ($request->header_id) {
	// 		$query->where('tbl_route_order_details.header_id', $request->header_id);
	// 	}
	// 	$get_material_data = $query->get();

	// 	if ($get_material_data->isNotEmpty()) {
	// 		foreach ($get_material_data as $key => $load_details1) {

	// 			$return_data1[$key]['id'] = $load_details1->id;
	// 			$return_data1[$key]['header_id'] = $load_details1->header_id;
	// 			$return_data1[$key]['material_id'] = $load_details1->material_id;
	// 			$return_data1[$key]['material_name'] = $load_details1->material_name;
	// 			$return_data1[$key]['material_code'] = $load_details1->material_code;
	// 			$return_data1[$key]['uom_id'] = $load_details1->uom_id;
	// 			$return_data1[$key]['uom_name'] = $load_details1->unit_notation;
	// 			$return_data1[$key]['quantity'] = $load_details1->quantity;
	// 			$return_data1[$key]['total'] = $load_details1->total;
	// 			$return_data1[$key]['gross_total'] = $load_details1->gross_total;
	// 			$return_data1[$key]['unite_price'] = $load_details1->unite_price;
	// 			$return_data1[$key]['net_amount '] = $load_details1->net_amount;
	// 			$return_data1[$key]['vat '] = $load_details1->vat;

	// 		}
	// 	}


	// 	if ($get_material_data->isNotEmpty()) {
	// 		return ['Result' => $return_data1, 'API_Status' => 1, 'Message' => 'Order Details'];
	// 	} else {
	// 		return ['Result' => [], 'API_Status' => 0, 'Message' => 'No Data Found'];
	// 	}

	// }
	public function get_administrator_route(Request $request)
	{

		$role = mobile_login_role_info($request->user_id);
		//dd($role,$request);
		$fields = array();
		$return_data1 = array();
		$query = DB::table('tbl_route')
			->select('tbl_route.id', 'tbl_route.route_code', 'tbl_route.route_name', 'tbl_route.warehouse_id', 'tbl_route.region_id', 'tbl_route.sub_region_id')
			->where('tbl_route.status', 'active');

		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_route.warehouse_id', explode(",", $role->warehouse_id));
		}
		if ($request->region_id != '') {
			$query->where('tbl_route.region_id', $request->region_id);
		}
		if ($role !== null && $role->is_administrator == 1) {
			$query->where('tbl_route.region_id', $request->region_id);
		}
		$get_data = $query->get();

		if ($get_data->isNotEmpty()) {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['route_code'] = $details->route_code;
				$return_data1[$key]['route_name'] = $details->route_name;

			}
		}

		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Route Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Details NOt Found");
		}

	}

	// public function get_administrator_route_collection_details_list(Request $request)
	// {

	// 	$return_data1 = array();

	// 	$query = DB::table('tbl_route_collection_details');
	// 	if ($request->header_id) {
	// 		$query->where('header_id', $request->header_id);
	// 	}
	// 	$get_material_data = $query->get();

	// 	if ($get_material_data->isNotEmpty()) {

	// 		foreach ($get_material_data as $key1 => $load_details1) {

	// 			$return_data1[$key1]['id'] = $load_details1->id;
	// 			$return_data1[$key1]['header_id'] = $load_details1->header_id;
	// 			$return_data1[$key1]['invoice_no'] = $load_details1->invoice_no;
	// 			$return_data1[$key1]['invoice_id'] = $load_details1->invoice_id;
	// 			$return_data1[$key1]['outstanding_amt'] = $load_details1->outstanding_amt;
	// 			$return_data1[$key1]['paid_amt'] = $load_details1->paid_amt;
	// 			$return_data1[$key1]['total_outstanding'] = $load_details1->total_outstanding;


	// 		}

	// 	}

	// 	if ($return_data1 != '') {
	// 		return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Route Collection Details");
	// 	} else {
	// 		return array('Result' => [], 'API_Status' => 0, 'Message' => "Route Collection Details NOt Found");
	// 	}

	// }

	public function get_administrator_route_collection_details_list(Request $request)
{
	$return_data1 = array();

	// Default values for pagination
	$pageLimit = $request->input('page_limit', 10); // Default to 10 items per page
	$page = $request->input('page', 1); // Default to 1st page if not provided

	$query = DB::table('tbl_route_collection_details');

	// Apply the header_id filter if provided
	if ($request->header_id) {
		$query->where('header_id', $request->header_id);
	}

	// Paginate the results
	$get_material_data = $query->paginate($pageLimit, ['*'], 'page', $page);

	// Transform data into desired format
	if ($get_material_data->isNotEmpty()) {
		foreach ($get_material_data as $key1 => $load_details1) {
			$return_data1[$key1]['id'] = $load_details1->id;
			$return_data1[$key1]['header_id'] = $load_details1->header_id;
			$return_data1[$key1]['invoice_no'] = $load_details1->invoice_no;
			$return_data1[$key1]['invoice_id'] = $load_details1->invoice_id;
			$return_data1[$key1]['outstanding_amt'] = $load_details1->outstanding_amt;
			$return_data1[$key1]['paid_amt'] = $load_details1->paid_amt;
			$return_data1[$key1]['total_outstanding'] = $load_details1->total_outstanding;
		}
	}

	// Return paginated response with pagination metadata
	if ($get_material_data->isNotEmpty()) {
		return [
			'Result' => $return_data1,
			'Pagination' => [
				'current_page' => $get_material_data->currentPage(),
				'total_pages' => $get_material_data->lastPage(),
				'total_items' => $get_material_data->total(),
				'per_page' => $get_material_data->perPage(),
			],
			'API_Status' => 1,
			'Message' => "Route Collection Details"
		];
	} else {
		return [
			'Result' => [],
			'API_Status' => 0,
			'Message' => "Route Collection Details Not Found"
		];
	}
}


	public function get_administrator_route_invoice_list(Request $request)
	{

		$fields = array();
		$return_data1 = array();
		$today = Carbon::now()->format('Y-m-d');
		$query = DB::table('tbl_route_invoice_header as header')
			->select(
				'header.id',
				'header.route_id',
				'header.created_at',
				'header.salesman_id',
				'header.delivery_salesman_id',
				'header.customer_name as customer_ids',
				'header.invoice_date',
				'header.subregion_id',
				'header.invoice_number',
				'header.region_id',
				'header.trading_center_id',
				'header.warehouse_id',
				'header.currency_id',
				'header.total_gross',
				'header.total_vat',
				'header.net_total_amount',
				'header.total_discount',
				'header.total_invoice_value',
				'header.delivery_id',
				'header.footer_total',
				'header.ura_invoiceNo',
				'header.ura_qrCode',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_salesman.salesman_code',
				'tbl_salesman.salesman_name',
				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'tbl_trading_center.trading_center_code',
				'tbl_trading_center.trading_name',
				'tbl_warehouse.warehouse_code',
				'tbl_warehouse.warehouse_name',
				'tbl_currency_type.currency_notation',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',

			)
			->leftJoin('tbl_route', 'header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_customer', 'header.customer_name', '=', 'tbl_customer.id')

			->leftJoin('tbl_salesman', 'header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_warehouse', 'header.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_region', 'header.region_id', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'header.subregion_id', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_trading_center', 'header.trading_center_id', '=', 'tbl_trading_center.id');
		if ($request->route) {
			$query->whereIn('header.route_id', $request->route);

		}
		if (!empty($request->from_date)) {

			$fromDate = date('Y-m-d', strtotime($request->from_date));
			$query->whereRaw("DATE_FORMAT(header.created_at, '%Y-%m-%d') >= ?", [$fromDate]);
		}


		if (!empty($request->to_date)) {

			$toDate = date('Y-m-d', strtotime($request->to_date));
			$query->whereRaw("DATE_FORMAT(header.created_at, '%Y-%m-%d') <= ?", [$toDate]);
		}

				if (empty($request->from_date) && empty($request->to_date)) {
				$lastMonth = Carbon::now()->subMonth()->format('Y-m-d');
				$today = Carbon::now()->format('Y-m-d');
				$query->whereRaw("DATE(header.created_at) >= ?", [$lastMonth])
					->whereRaw("DATE(header.created_at) <= ?", [$today]);
				}

	 
		$totalCount = $query->count();
 
		$get_data = $query->paginate($request->page_limit, ['*'], 'page', $request->page);
 
		if ($get_data != '') {
			foreach ($get_data as $key => $details) {

				$return_data1[$key]['id'] = $get_data[$key]->id;
				$return_data1[$key]['invoice_number'] = $get_data[$key]->invoice_number;
				$return_data1[$key]['created_at'] = $get_data[$key]->created_at;
				$return_data1[$key]['route_id'] = $get_data[$key]->route_id;
				$return_data1[$key]['salesman_id'] = $get_data[$key]->salesman_id;
				$return_data1[$key]['delivery_salesman_id'] = $get_data[$key]->delivery_salesman_id;
				$return_data1[$key]['customer_ids'] = $get_data[$key]->customer_ids;
				$return_data1[$key]['customer_code'] = $get_data[$key]->customer_code;
				$return_data1[$key]['customer_name'] = $get_data[$key]->customer_name;
				$return_data1[$key]['invoice_date'] = $get_data[$key]->invoice_date;
				$return_data1[$key]['warehouse_id'] = $get_data[$key]->warehouse_id;
				$return_data1[$key]['subregion_id'] = $get_data[$key]->subregion_id;
				$return_data1[$key]['region_id'] = $get_data[$key]->region_id;
				$return_data1[$key]['trading_center_id'] = $get_data[$key]->trading_center_id;
				$return_data1[$key]['currency_id'] = $get_data[$key]->currency_id;
				$return_data1[$key]['total_vat'] = $get_data[$key]->total_vat;
				$return_data1[$key]['net_total_amount'] = $get_data[$key]->net_total_amount;
				$return_data1[$key]['total_discount'] = $get_data[$key]->total_discount;
				$return_data1[$key]['total_gross'] = $get_data[$key]->total_gross;
				$return_data1[$key]['total_invoice_value'] = $get_data[$key]->total_invoice_value;
				$return_data1[$key]['footer_total'] = $get_data[$key]->footer_total;
				$return_data1[$key]['ura_invoiceNo'] = $get_data[$key]->ura_invoiceNo;
				$return_data1[$key]['ura_qrCode'] = $get_data[$key]->ura_qrCode;

			}
		}

		if ($get_data->isNotEmpty()) {
			return array('Result' => $return_data1, 'Total_Count' => $totalCount, 'page_limit' => $request->page_limit, 'page' => $request->page, 'API_Status' => 1, 'Message' => "Invoice Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}


	public function payment_collection_route($route)
	{


		$fields = array();
		$return_data1 = array();
		$query = DB::table('tbl_outstanding_details')
			->leftJoin('tbl_customer', 'tbl_outstanding_details.customer_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_route', 'tbl_outstanding_details.route_id', '=', 'tbl_route.id')
			->select(
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_route.route_code',
				'tbl_route.route_name',
				'tbl_trading_center.trading_name',
				'tbl_trading_center.trading_center_code',
				'tbl_outstanding_details.amount_outsatnding',
				'tbl_outstanding_details.route_id',
				'tbl_outstanding_details.id'
			);
		if ($route != '') {
			$query->where('tbl_outstanding_details.route_id', $route);

		}

		$get_data = $query->get();
// dd($get_data);
		if ($get_data->isNotEmpty()) {
			foreach ($get_data as $key => $details) {
				$return_data1[$key]['id'] = $details->id;
				$return_data1[$key]['customer_code'] = $details->customer_code;
				$return_data1[$key]['customer_name'] = $details->customer_name;
				$return_data1[$key]['route_id'] = $details->route_id;
				$return_data1[$key]['route_code'] = $details->route_code;
				$return_data1[$key]['route_name'] = $details->route_name;
				$return_data1[$key]['trading_name'] = $details->trading_name;
				$return_data1[$key]['trading_center_code'] = $details->trading_center_code;
				$return_data1[$key]['amount_outsatnding'] = $details->amount_outsatnding;

			}
		}

		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => "Payment Collection");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Payment Collection NOt Found");
		}

	}


	public function payment_collection_date(Request $request)
	    {
		 // dd($request);
	// 	$role=mobile_login_role_info($request->user_id);
	// 	  $fields = array();
	// 	  $return_data1 = array();
	// 	  $query = DB::table('tbl_outstanding_details')
	// 	  ->leftJoin('tbl_customer','tbl_outstanding_details.customer_id','=','tbl_customer.id')
	// 	  ->leftJoin('tbl_route','tbl_outstanding_details.route_id','=','tbl_route.id')
	// 	  ->leftJoin('tbl_trading_center','tbl_customer.trading_center_id','=','tbl_trading_center.id')
	// 	  ->select(
	// 		  'tbl_customer.customer_code',
	// 		  'tbl_customer.customer_name',
	// 		  'tbl_trading_center.trading_name',
	// 		  'tbl_trading_center.trading_center_code',
	// 		  sum'tbl_outstanding_details.amount_outsatnding',
	// 		  'tbl_outstanding_details.id',
	// 		  'tbl_outstanding_details.route_id',
	// 		  'tbl_route.route_code',
	// 		  'tbl_route.route_name'
	// 	  );
			  
	//   if($request->route)
	//   {
	// 	 $query->whereIn('tbl_outstanding_details.route_id',$request->route);

	//   }
	//    if($role !== null && $role->is_route_access==1)
	// 	{  
	// 	 $query->whereIn('tbl_outstanding_details.warehouse_id',explode(",",$role->warehouse_id));
	// 	}
	 
	//  $totalCount = $query->count();
	 
	//  $get_data = $query->groupby('customer_id','route_id')->paginate($request->page_limit, ['*'], 'page', $request->page);
	  
	// $role = mobile_login_role_info($request->user_id);
	// $fields = array();
	// $return_data1 = array();
	
	// $query = DB::table('tbl_outstanding_details')
	// 	->leftJoin('tbl_customer', 'tbl_outstanding_details.customer_id', '=', 'tbl_customer.id')
	// 	->leftJoin('tbl_route', 'tbl_outstanding_details.route_id', '=', 'tbl_route.id')
	// 	->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
	// 	->select(
	// 		'tbl_customer.customer_code',
	// 		'tbl_customer.customer_name',
	// 		'tbl_trading_center.trading_name',
	// 		'tbl_trading_center.trading_center_code',
	// 		DB::raw('SUM(tbl_outstanding_details.amount_outsatnding) as amount_outsatnding'), // Fixed the column name
	// 		'tbl_outstanding_details.id',
	// 		'tbl_outstanding_details.route_id',
	// 		'tbl_route.route_code',
	// 		'tbl_route.route_name'
	// 	);
	
	// if ($request->route) {
	// 	$query->whereIn('tbl_outstanding_details.route_id', $request->route);
	// }
	
	// if ($role !== null && $role->is_route_access == 1) {
	// 	$query->whereIn('tbl_outstanding_details.warehouse_id', explode(",", $role->warehouse_id));
	// }
	
	// // Perform the pagination
	// $get_data = $query
	// 	->groupBy('tbl_outstanding_details.customer_id') // Grouping by necessary fields
	// 	->paginate($request->page_limit, ['*'], 'page', $request->page);
	
	// // Get total count after pagination to get the correct total for pagination purposes
	// $totalCount = $get_data->total();
	
	// if ($get_data->isNotEmpty()) {
	// 	$total_outstanding_amount = 0; // Initialize the total amount variable
	
	// 	// Loop through the data and populate $return_data1 array
	// 	foreach ($get_data as $key => $details) {
	// 		$return_data1[$key]['id'] = $details->id;
	// 		$return_data1[$key]['customer_code'] = $details->customer_code;
	// 		$return_data1[$key]['customer_name'] = $details->customer_name;
	// 		$return_data1[$key]['trading_name'] = $details->trading_name;
	// 		$return_data1[$key]['trading_center_code'] = $details->trading_center_code;
	// 		$return_data1[$key]['route_id'] = $details->route_id;
	// 		$return_data1[$key]['route_code'] = $details->route_code;
	// 		$return_data1[$key]['route_name'] = $details->route_name;
	// 		$return_data1[$key]['amount_outsatnding'] = $details->amount_outsatnding;
	
	// 		// Add the current amount to the total outstanding amount
	// 		$total_outstanding_amount += $details->amount_outsatnding;
	// 	}
	
	// 	return array(
	// 		'Result' => $return_data1,
	// 		'Total_Outstanding_Amount' => $total_outstanding_amount,
	// 		'Total_Count' => $totalCount,
	// 		'page_limit' => $request->page_limit,
	// 		'page' => $request->page,
	// 		'API_Status' => 1,
	// 		'Message' => "Payment Collection Details"
	// 	);
	// } else {
	// 	return array(
	// 		'Result' => [],
	// 		'API_Status' => 0,
	// 		'Message' => "Payment Collection Not Found"
	// 	);
	// }



	$role = mobile_login_role_info($request->user_id);
	$fields = array();
	$return_data1 = array();
	
	$query = DB::table('tbl_outstanding_details')
		->leftJoin('tbl_customer', 'tbl_outstanding_details.customer_id', '=', 'tbl_customer.id')
		->leftJoin('tbl_route', 'tbl_outstanding_details.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
		->select(
			'tbl_customer.customer_code',
			'tbl_customer.customer_name',
			'tbl_trading_center.trading_name',
			'tbl_trading_center.trading_center_code',
			DB::raw('SUM(tbl_outstanding_details.amount_outsatnding) as amount_outsatndingss'), // Fixed the column name
			'tbl_outstanding_details.id',
			'tbl_outstanding_details.route_id',
			'tbl_route.route_code',
			'tbl_route.route_name'
		)
		->orderBy('amount_outsatndingss','desc')
		;
	
	if ($request->route) {
		$query->whereIn('tbl_outstanding_details.route_id', $request->route);
	}
	
	if ($role !== null && $role->is_route_access == 1) {
		$query->whereIn('tbl_outstanding_details.warehouse_id', explode(",", $role->warehouse_id));
	}
	
	// Perform the pagination
	$get_data = $query
		->groupBy('tbl_outstanding_details.customer_id') // Grouping by necessary fields
		//->orderByDesc('tbl_outstanding_details.amount_outsatnding')
		//->orderBy('amount_outsatndingss') // Use alias

		->paginate($request->page_limit, ['*'], 'page', $request->page);
	
	// Get total count after pagination to get the correct total for pagination purposes
	$totalCount = $get_data->total();
	
	if ($get_data->isNotEmpty()) {
		$total_outstanding_amount = 0; // Initialize the total amount variable
	
		// Loop through the data and populate $return_data1 array
		foreach ($get_data as $key => $details) {
			$return_data1[$key]['id'] = $details->id;
			$return_data1[$key]['customer_code'] = $details->customer_code;
			$return_data1[$key]['customer_name'] = $details->customer_name;
			$return_data1[$key]['trading_name'] = $details->trading_name;
			$return_data1[$key]['trading_center_code'] = $details->trading_center_code;
			$return_data1[$key]['route_id'] = $details->route_id;
			$return_data1[$key]['route_code'] = $details->route_code;
			$return_data1[$key]['route_name'] = $details->route_name;
			$return_data1[$key]['amount_outsatnding'] = $details->amount_outsatndingss;
	
			// Add the current amount to the total outstanding amount
			$total_outstanding_amount += $details->amount_outsatndingss;
		}
	
		return array(
			'Result' => $return_data1,
			'Total_Outstanding_Amount' => $total_outstanding_amount,
			'Total_Count' => $totalCount,
			'page_limit' => $request->page_limit,
			'page' => $request->page,
			'API_Status' => 1,
			'Message' => "Payment Collection Details"
		);
	} else {
		return array(
			'Result' => [],
			'API_Status' => 0,
			'Message' => "Payment Collection Not Found"
		);
	}
	

	}



	
	public function customer_total_outstanding_amount(Request $request)
	    { 
	$role = mobile_login_role_info($request->user_id);
	$fields = array();
	$return_data1 = array();
	
	$query = DB::table('tbl_outstanding_details')
    ->select(DB::raw('SUM(amount_outsatnding) as total_outstanding'));

if ($request->route) {
    $query->whereIn('route_id', $request->route);
}

if ($role !== null && $role->is_route_access == 1) {
    $query->whereIn('warehouse_id', explode(",", $role->warehouse_id));
}

// Execute query
$get_data = $query->first(); // Use first() instead of get() since we expect a single value

if ($get_data && $get_data->total_outstanding !== null) {
    return [
        'total_outstanding' => $get_data->total_outstanding,
        'API_Status' => 1,
        'Message' => "Total Outstanding Amount Retrieved"
    ];
} else {
    return [
        'total_outstanding' => 0,
        'API_Status' => 0,
        'Message' => "No Outstanding Amount Found"
    ];
}

	

	}

	 

	public function get_administrator_route_invoice_details_list(Request $request)
	{
		$return_data1 = array();

		$query = DB::table('tbl_route_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select(
				'tbl_route_invoice_details.id',
				'tbl_route_invoice_details.header_id',
				'tbl_route_invoice_details.material_code as material_id',
				'tbl_route_invoice_details.uom_id',
				'tbl_route_invoice_details.discount',
				'tbl_route_invoice_details.quantity',
				'tbl_route_invoice_details.total',
				'tbl_route_invoice_details.gross_total',
				'tbl_route_invoice_details.vat',
				'tbl_route_invoice_details.net_amount',
				'tbl_route_invoice_details.unite_price',
				'tbl_material_master.material_code',
				'tbl_material_master.material_name',
				'tbl_unit_of_measurement.unit_notation'
			);
		if ($request->header_id) {
			$query->where('tbl_route_invoice_details.header_id', $request->header_id);
		}
		$get_material_data = $query->get();

		if ($get_material_data != '') {
			foreach ($get_material_data as $key1 => $load_details1) {

				$return_data1[$key1]['id'] = $load_details1->id;
				$return_data1[$key1]['header_id'] = $load_details1->header_id;
				$return_data1[$key1]['material_id'] = $load_details1->material_id;
				$return_data1[$key1]['material_name'] = $load_details1->material_name;
				$return_data1[$key1]['material_code'] = $load_details1->material_code;
				$return_data1[$key1]['uom_id'] = $load_details1->uom_id;
				$return_data1[$key1]['uom_name'] = $load_details1->unit_notation;
				$return_data1[$key1]['quantity'] = $load_details1->quantity;
				$return_data1[$key1]['total'] = $load_details1->total;
				$return_data1[$key1]['gross_total'] = $load_details1->gross_total;
				$return_data1[$key1]['unite_price'] = $load_details1->unite_price;
				$return_data1[$key1]['net_amount'] = $load_details1->net_amount;
				$return_data1[$key1]['vat'] = $load_details1->vat;
				$return_data1[$key1]['discount'] = $load_details1->discount;

			}

		}

		if (count($get_material_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Invoice Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function current_app_version_base()
	{
		$get_data = DB::table('tbl_company')->select('tbl_company.id', 'tbl_company.current_app_version', 'tbl_company.company_code', 'tbl_company.company_name')->where('status', '=', 'active')->get();
		$final_array = [];
		foreach ($get_data as $key => $details) {
			$final_array[$key]['company_id'] = $details->id;
			$final_array[$key]['company_code'] = $details->company_code;
			$final_array[$key]['company_name'] = $details->company_name;
			$final_array[$key]['current_app_version'] = $details->current_app_version;
		}

		if (count($final_array) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Company Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function get_daily_sales(Request $request)
	{
		$converted_date = Carbon::createFromFormat('d-m-Y', $request->from_date)->format('Y-m-d');

		$query = DB::table('tbl_route_order_header')
			->select(DB::raw('SUM(tbl_route_order_header.total_invoice_value) as total_order'))
			->where('tbl_route_order_header.status', '=', 'approved');
		if ($request->from_date) {
			$query->whereDate('tbl_route_order_header.created_at', '=', $converted_date);
		}
		if ($request->route_id) {
			$query->whereIn('tbl_route_order_header.route_id', explode(",", $request->route_id));
		}
		if ($request->salesman) {
			$query->whereIn('tbl_route_order_header.salesman_id', explode(",", $request->salesman));
		}
		$order = $query->groupBy('tbl_route_order_header.created_at')->first();

		$query1 = DB::table('tbl_route_invoice_header')
			->select(DB::raw('SUM(tbl_route_invoice_header.total_invoice_value) as total_sale'));
		if ($request->from_date) {

			$query1->whereDate('tbl_route_invoice_header.created_at', '=', $converted_date);
		}
		if ($request->route_id) {
			$query1->whereIn('tbl_route_invoice_header.route_id', explode(",", $request->route_id));
		}
		if ($request->salesman) {
			$query1->whereIn('tbl_route_invoice_header.salesman_id', explode(",", $request->salesman));
		}
		$total_sale = $query1->first();

		$query2 = DB::table('tbl_route_collection_header')
			->select(DB::raw('SUM(tbl_route_collection_details.paid_amt) as total_collection'))
			->leftJoin('tbl_route_collection_details', 'tbl_route_collection_header.id', '=', 'tbl_route_collection_details.header_id');
		if ($request->from_date) {
			$query2->whereDate('tbl_route_collection_header.created_at', '=', $converted_date);
		}
		if ($request->route_id) {
			$query2->whereIn('tbl_route_collection_header.route_id', explode(",", $request->route_id));
		}
		if ($request->salesman) {
			$query2->whereIn('tbl_route_collection_header.salesman_id', explode(",", $request->salesman));
		}
		$collection = $query2->first();

		$query3 = DB::table('tbl_route_expenses')
			->select(DB::raw('SUM(tbl_route_expenses.expense_amount) as total_expense'))
			->where('tbl_route_expenses.status', '=', 'approved');
		if ($request->from_date) {
			$query3->whereDate('tbl_route_expenses.created_at', '=', $converted_date);
		}
		if ($request->route_id) {
			$query3->whereIn('tbl_route_expenses.route_id', explode(",", $request->route_id));
		}
		if ($request->salesman) {
			$query3->whereIn('tbl_route_expenses.salesman_name', explode(",", $request->salesman));
		}
		$expenses = $query3->first();

		$query4 = DB::table('tbl_return_sales_header')
			->select(DB::raw('SUM(tbl_return_sales_header.total_invoice_value) as total_return'))
			->where('tbl_return_sales_header.status', '=', 'approved');
		if ($request->from_date) {
			$query4->whereDate('tbl_return_sales_header.created_at', '=', $converted_date);
		}
		if ($request->route_id) {
			$query4->whereIn('tbl_return_sales_header.route_id', explode(",", $request->route_id));
		}
		if ($request->salesman) {
			$query4->whereIn('tbl_return_sales_header.salesman_id', explode(",", $request->salesman));
		}
		$return = $query4->first();

		$totalOrder = $order ? number_format($order->total_order, 2) : number_format(0, 2);
		$totalsale = $total_sale ? number_format($total_sale->total_sale, 2) : number_format(0, 2);
		$totalcollection = $collection ? number_format($collection->total_collection, 2) : number_format(0, 2);
		$totalexpenses = $expenses ? number_format($expenses->total_expense, 2) : number_format(0, 2);
		$totalreturn = $return ? number_format($return->total_return, 2) : number_format(0, 2);

		$final_array = [
			'total_order' => $totalOrder,
			'total_sale' => $totalsale,
			'total_collection' => $totalcollection,
			'total_expense' => $totalexpenses,
			'total_return' => $totalreturn
		];

		if (count($final_array) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Daily Sales Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}
	}

	public function get_administrator_customer_list(Request $request)
	{

		$role = mobile_login_role_info($request->user_id);

		$return_data1 = [];
		$query = DB::table('tbl_customer')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_user', 'tbl_customer.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
			->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
			->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
			->leftJoin('tbl_route', 'tbl_customer.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_trading_center', 'tbl_customer.trading_center_id', '=', 'tbl_trading_center.id')
			->leftJoin('tbl_gl_master', 'tbl_customer.revenu_gl', '=', 'tbl_gl_master.id')
			->select(
				'tbl_customer.id',
				'tbl_customer.company_id',
				'tbl_customer.customer_type',
				'tbl_customer.customer_category',
				'tbl_customer.customer_code',
				'tbl_customer.customer_name',
				'tbl_customer.tin_no',
				'tbl_customer.address',
				'tbl_customer.city_id',
				'tbl_customer.country_id',
				'tbl_customer.email',
				'tbl_customer.contact_no',
				'tbl_customer.payment_term as payment_term_id',
				'tbl_customer.credit_limit',
				'tbl_customer.credit_days',
				'tbl_customer.region',
				'tbl_customer.route_id',
				'tbl_customer.trading_center_id',
				'tbl_customer.sub_region',
				'tbl_customer.bank_account_name1',
				'tbl_customer.bank_account_number1',
				'tbl_customer.bank_branch1',
				'tbl_customer.bank_account_name2',
				'tbl_customer.bank_account_number2',
				'tbl_customer.bank_branch2',
				'tbl_customer.latitude',
				'tbl_customer.longitude',
				'tbl_customer.thresold_frequency',
				'tbl_customer.erp_customer',
				'tbl_customer.credit_balance',
				'tbl_customer.extra_credit_percentage',
				'tbl_customer.created_user',
				'tbl_customer.status',
				'tbl_customer.cancel_date',
				'tbl_customer.cancel_by',
				'tbl_customer.approved_date',
				'tbl_customer.approved_by',
				'tbl_customer.distributor',
				'tbl_customer.owner_name',
				'tbl_customer.revenu_gl',
				'tbl_customer.gl_code as gl_id',
				'tbl_customer.day_of_visit',
				'tbl_country.country_code',
				'tbl_country.country_name',
				'tbl_region.region_code',
				'tbl_region.region_name',
				'tbl_sub_region.sub_region_code',
				'tbl_sub_region.sub_region_name',
				'tbl_payment_term.payment_code',
				'tbl_payment_term.payment_term',
				'tbl_customer_category.customer_category_code',
				'tbl_customer_category.customer_category_name',
				'tbl_customer_type.customer_type_name',
				'tbl_customer_type.customer_type_code',
				'tbl_city.city_name',
				'tbl_city.city_code',
				'tbl_route.route_name',
				'tbl_route.route_code',
				'tbl_trading_center.trading_name',
				'tbl_trading_center.trading_center_code',
				'tbl_gl_master.gl_code',
				'tbl_gl_master.gl_name',
				'tbl_user.first_name',
				'tbl_user.last_name'
			);
		/* if($request->user_id)  
								 {
								   $query->where('tbl_customer.created_user',$request->user_id);
								 } */
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_customer.route_id', explode(",", $role->route_id));
		}
		$query->orderBy('tbl_customer.customer_name', 'asc');

		$customer = $query->get();

		foreach ($customer as $key1 => $customer_data) {
			$return_data1[$key1]['id'] = $customer_data->id;
			$return_data1[$key1]['company_id'] = $customer_data->company_id;
			$return_data1[$key1]['customer_type'] = $customer_data->customer_type;
			$return_data1[$key1]['customer_category'] = $customer_data->customer_category;
			$return_data1[$key1]['customer_code'] = $customer_data->customer_code;
			$return_data1[$key1]['customer_name'] = $customer_data->customer_name;
			$return_data1[$key1]['tin_no'] = $customer_data->tin_no;
			$return_data1[$key1]['address'] = $customer_data->address;
			$return_data1[$key1]['city_id'] = $customer_data->city_id;
			$return_data1[$key1]['country_id'] = $customer_data->country_id;
			$return_data1[$key1]['email'] = $customer_data->email;
			$return_data1[$key1]['contact_no'] = $customer_data->contact_no;
			$return_data1[$key1]['payment_term_id'] = $customer_data->payment_term_id;
			$return_data1[$key1]['credit_limit'] = $customer_data->credit_limit;
			$return_data1[$key1]['credit_days'] = $customer_data->credit_days;
			$return_data1[$key1]['region'] = $customer_data->region;
			$return_data1[$key1]['route_id'] = $customer_data->route_id;
			$return_data1[$key1]['trading_center_id'] = $customer_data->trading_center_id;
			$return_data1[$key1]['sub_region'] = $customer_data->sub_region;
			$return_data1[$key1]['bank_account_name1'] = $customer_data->bank_account_name1;
			$return_data1[$key1]['bank_account_number1'] = $customer_data->bank_account_number1;
			$return_data1[$key1]['bank_branch1'] = $customer_data->bank_branch1;
			$return_data1[$key1]['bank_account_name2'] = $customer_data->bank_account_name2;
			$return_data1[$key1]['bank_account_number2'] = $customer_data->bank_account_number2;
			$return_data1[$key1]['bank_branch2'] = $customer_data->bank_branch2;
			$return_data1[$key1]['latitude'] = $customer_data->latitude;
			$return_data1[$key1]['longitude'] = $customer_data->longitude;
			$return_data1[$key1]['thresold_frequency'] = $customer_data->thresold_frequency;
			$return_data1[$key1]['erp_customer'] = $customer_data->erp_customer;
			$return_data1[$key1]['credit_balance'] = $customer_data->credit_balance;
			$return_data1[$key1]['extra_credit_percentage'] = $customer_data->extra_credit_percentage;
			$return_data1[$key1]['created_user'] = $customer_data->created_user;
			$return_data1[$key1]['status'] = ucfirst($customer_data->status);
			$return_data1[$key1]['cancel_date'] = $customer_data->cancel_date;
			$return_data1[$key1]['cancel_by'] = $customer_data->cancel_by;
			$return_data1[$key1]['approved_date'] = $customer_data->approved_date;
			$return_data1[$key1]['approved_by'] = $customer_data->approved_by;
			$return_data1[$key1]['distributor'] = $customer_data->distributor;
			$return_data1[$key1]['owner_name'] = $customer_data->owner_name;
			$return_data1[$key1]['revenu_gl'] = $customer_data->revenu_gl;
			$return_data1[$key1]['gl_id'] = $customer_data->gl_id;
			$return_data1[$key1]['day_of_visit'] = $customer_data->day_of_visit;
			$return_data1[$key1]['country_code'] = $customer_data->country_code;
			$return_data1[$key1]['country_name'] = $customer_data->country_name;
			$return_data1[$key1]['region_code'] = $customer_data->region_code;
			$return_data1[$key1]['region_name'] = $customer_data->region_name;
			$return_data1[$key1]['sub_region_code'] = $customer_data->sub_region_code;
			$return_data1[$key1]['sub_region_name'] = $customer_data->sub_region_name;
			$return_data1[$key1]['payment_code'] = $customer_data->payment_code;
			$return_data1[$key1]['payment_term'] = $customer_data->payment_term;
			$return_data1[$key1]['customer_category_code'] = $customer_data->customer_category_code;
			$return_data1[$key1]['customer_category_name'] = $customer_data->customer_category_name;
			$return_data1[$key1]['customer_type_name'] = $customer_data->customer_type_name;
			$return_data1[$key1]['customer_type_code'] = $customer_data->customer_type_code;
			$return_data1[$key1]['city_name'] = $customer_data->city_name;
			$return_data1[$key1]['city_code'] = $customer_data->city_code;
			$return_data1[$key1]['route_name'] = $customer_data->route_name;
			$return_data1[$key1]['route_code'] = $customer_data->route_code;
			$return_data1[$key1]['trading_name'] = $customer_data->trading_name;
			$return_data1[$key1]['trading_center_code'] = $customer_data->trading_center_code;
			$return_data1[$key1]['gl_code'] = $customer_data->gl_code;
			$return_data1[$key1]['gl_name'] = $customer_data->gl_name;
			$return_data1[$key1]['first_name'] = $customer_data->first_name;
			$return_data1[$key1]['last_name'] = $customer_data->last_name;
		}
		if (count($customer) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Customer Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function get_brand_wise_dashboard(Request $request)
	{

		$currentMonth = date('m');
		$fromdate = Carbon::now();
		$formatte = $fromdate->format('Y-m-d');
		$previousWeek = Carbon::now()->subWeek()->toDateString();

		$query = DB::table('tbl_route_invoice_header as header')
			->leftJoin('tbl_route_invoice_details as details', 'header.id', '=', 'details.header_id')
			->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
			->select(DB::raw('SUM(details.total) as total'), 'tbl_brand_type.brand_code', 'tbl_brand_type.brand_name', 'details.material_code');

		if ($request->region) {
			$query->whereIn('header.region_id', $request->region);
		}
		if ($request->route) {
			$query->whereIn('header.route_id', $request->route);
		}

		if ($request->date_format) {
			$date_format = $request->date_format;

			if ($date_format === 'daily') {
				$query->whereDate('header.created_at', '=', $fromdate);
			} elseif ($date_format === 'weekly') {
				$query->whereBetween('header.created_at', [$previousWeek, $formatte]);
			} elseif ($date_format === 'monthly') {
				$query->whereMonth('header.created_at', '=', $currentMonth);
			}
		}

		$get_data = $query->groupBy('tbl_brand_type.id')->get();

		$final_array = array();
		foreach ($get_data as $details) {

			if ($details->material_code != '') {
				$final_array[] = [
					'brand_code' => $details->brand_code,
					'brand_name' => $details->brand_name,
					'total_sale' => $details->total
				];
			}

		}

		if (count($final_array) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Brand Wise Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}

	public function get_material_group_wise_dashboard(Request $request)
	{
		 
		$currentMonth = date('m');
		$fromdate = Carbon::now();
		$formatte = $fromdate->format('Y-m-d');
		$previousWeek = Carbon::now()->subWeek()->toDateString();

		$query = DB::table('tbl_route_invoice_header as header')
			->leftJoin('tbl_route_invoice_details as details', 'header.id', '=', 'details.header_id')
			->leftJoin('tbl_material_master', 'details.material_code', '=', 'tbl_material_master.id')
			->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
			->select(DB::raw('SUM(details.total) as total'), 'tbl_material_category.category_code', 'tbl_material_category.category_name', 'details.material_code');

		if ($request->region) {
			$query->whereIn('header.region_id', $request->region);
		}
		if ($request->route) {
			$query->whereIn('header.route_id', $request->route);
		}

		if ($request->date_format) {
			$date_format = $request->date_format;

			if ($date_format === 'daily') {
				$query->whereDate('header.created_at', '=', $fromdate);
			} elseif ($date_format === 'weekly') {
				$query->whereBetween('header.created_at', [$previousWeek, $formatte]);
			} elseif ($date_format === 'monthly') {
				$query->whereMonth('header.created_at', '=', $currentMonth);
			}
		}

		$get_data = $query->groupBy('tbl_material_category.id')->get();

		$final_array = array();
		foreach ($get_data as $details) {

			if ($details->material_code != '') {
				$final_array[] = [
					'material_group_code' => $details->category_code,
					'material_group_name' => $details->category_name,
					'total_sale' => $details->total
				];
			}

		}

		if (count($final_array) > 0) {
			return array('Result' => $final_array, 'API_Status' => 1, 'Message' => "Material Group Wise Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	public function get_administrator_salesman_list(Request $request)
	{
		$role = mobile_login_role_info($request->user_id);

		$return_data1 = array();
		$query = DB::table('tbl_salesman')
			->leftJoin('tbl_user', 'tbl_salesman.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_route', 'tbl_salesman.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_warehouse', 'tbl_route.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_salesman_type', 'tbl_salesman.salesman_type_id', '=', 'tbl_salesman_type.id')
			->leftJoin('tbl_customer', 'tbl_route.distibutor_id', '=', 'tbl_customer.id')
			->leftJoin('tbl_vehicle', 'tbl_route.vehicle_id', '=', 'tbl_vehicle.id')
			->leftJoin('tbl_company', 'tbl_salesman.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			->select(
				'tbl_salesman.id',
				'tbl_salesman.salesman_type_id',
				'tbl_salesman_type.salesman_type_name',
				'tbl_salesman_type.salesman_type_code',
				'tbl_currency_type.id as currency_id',
				'tbl_currency_type.currency_notation',
				'tbl_company.vat',
				'tbl_salesman.salesman_name',
				'tbl_salesman.status',
				'tbl_salesman.salesman_code',
				'tbl_salesman.delivery_route as delivery_route',
				'tbl_route.route_code',
				'tbl_salesman.contact_number',
				'tbl_route.id as route_id',
				'tbl_route.region_id as regid',
				'tbl_route.sub_region_id as subregid',
				'tbl_route.route_name',
				'tbl_route.route_description',
				'tbl_route.vehicle_id',
				'tbl_vehicle.vehicle_number',
				'tbl_warehouse.warehouse_name',
				'tbl_warehouse.id as warehouse_id',
				'tbl_warehouse.warehouse_code',
				'tbl_warehouse.region as region_id',
				'tbl_warehouse.sub_region as sub_region_id',
				'tbl_route.distibutor_id',
				'tbl_customer.customer_code as distibutor_code',
				'tbl_customer.customer_name as distibutor_name',
				'tbl_salesman.salesman_picture',
				'tbl_salesman.customer_from',
				'tbl_salesman.security_code',
				'tbl_salesman.invoice_from',
				'tbl_salesman.order_from',
				'tbl_salesman.delivery_from',
				'tbl_salesman.collection_from',
				'tbl_salesman.return_order_from',
				'tbl_salesman.exchange_from',
				'tbl_salesman.load_from',
				'tbl_salesman.expense_from',
				'tbl_salesman.unload_from',
				'tbl_country.id as country_id',
				'tbl_country.country_name as country_name',
				'tbl_country.country_code as country_code',
				'tbl_city.id as city_id',
				'tbl_city.city_code as city_code',
				'tbl_city.city_name as city_name',
				'tbl_company.company_name as company_name',
				'tbl_company.email_id as company_email',
				'tbl_company.address as address',
				'tbl_company.company_tin_no as company_tin_no',
				'tbl_user.first_name',
				'tbl_user.last_name'
			);
		// if($request->user_id)  
		// {
		//   $query->where('tbl_salesman.created_user',$request->user_id);
		// }
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_salesman.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_data = $query->get();

		foreach ($get_data as $key1 => $customer_data) {
			$return_data1[$key1]['id'] = $customer_data->id;
			$return_data1[$key1]['salesman_type_id'] = $customer_data->salesman_type_id;
			$return_data1[$key1]['salesman_type_name'] = $customer_data->salesman_type_name;
			$return_data1[$key1]['salesman_type_code'] = $customer_data->salesman_type_code;
			$return_data1[$key1]['currency_id'] = $customer_data->currency_id;
			$return_data1[$key1]['currency_notation'] = $customer_data->currency_notation;
			$return_data1[$key1]['vat'] = $customer_data->vat;
			$return_data1[$key1]['salesman_name'] = $customer_data->salesman_name;
			$return_data1[$key1]['salesman_code'] = $customer_data->salesman_code;
			$return_data1[$key1]['status'] = ucfirst($customer_data->status);
			$return_data1[$key1]['delivery_route'] = $customer_data->delivery_route;
			$return_data1[$key1]['regid'] = $customer_data->regid;
			$return_data1[$key1]['route_id'] = $customer_data->route_id;
			$return_data1[$key1]['route_code'] = $customer_data->route_code;
			$return_data1[$key1]['route_name'] = $customer_data->route_name;
			$return_data1[$key1]['contact_number'] = $customer_data->contact_number;
			$return_data1[$key1]['route_description'] = $customer_data->route_description;
			$return_data1[$key1]['vehicle_id'] = $customer_data->vehicle_id;
			$return_data1[$key1]['vehicle_number'] = $customer_data->vehicle_number;
			$return_data1[$key1]['warehouse_name'] = $customer_data->warehouse_name;
			$return_data1[$key1]['warehouse_id'] = $customer_data->warehouse_id;
			$return_data1[$key1]['warehouse_code'] = $customer_data->warehouse_code;
			$return_data1[$key1]['region_id'] = $customer_data->region_id;
			$return_data1[$key1]['sub_region_id'] = $customer_data->sub_region_id;
			$return_data1[$key1]['distibutor_id'] = $customer_data->distibutor_id;
			$return_data1[$key1]['distibutor_code'] = $customer_data->distibutor_code;
			$return_data1[$key1]['distibutor_name'] = $customer_data->distibutor_name;
			$return_data1[$key1]['salesman_picture'] = $customer_data->salesman_picture;
			$return_data1[$key1]['customer_from'] = $customer_data->customer_from;
			$return_data1[$key1]['security_code'] = $customer_data->security_code;
			$return_data1[$key1]['invoice_from'] = $customer_data->invoice_from;
			$return_data1[$key1]['order_from'] = $customer_data->order_from;
			$return_data1[$key1]['delivery_from'] = $customer_data->delivery_from;
			$return_data1[$key1]['collection_from'] = $customer_data->collection_from;
			$return_data1[$key1]['return_order_from'] = $customer_data->return_order_from;
			$return_data1[$key1]['exchange_from'] = $customer_data->exchange_from;
			$return_data1[$key1]['load_from'] = $customer_data->load_from;
			$return_data1[$key1]['expense_from'] = $customer_data->expense_from;
			$return_data1[$key1]['unload_from'] = $customer_data->unload_from;
			$return_data1[$key1]['country_id'] = $customer_data->country_id;
			$return_data1[$key1]['country_name'] = $customer_data->country_name;
			$return_data1[$key1]['country_code'] = $customer_data->country_code;
			$return_data1[$key1]['city_id'] = $customer_data->city_id;
			$return_data1[$key1]['city_code'] = $customer_data->city_code;
			$return_data1[$key1]['city_name'] = $customer_data->city_name;
			$return_data1[$key1]['company_name'] = $customer_data->company_name;
			$return_data1[$key1]['company_email'] = $customer_data->company_email;
			$return_data1[$key1]['address'] = $customer_data->address;
			$return_data1[$key1]['company_tin_no'] = $customer_data->company_tin_no;
			$return_data1[$key1]['first_name'] = $customer_data->first_name;
			$return_data1[$key1]['last_name'] = $customer_data->last_name;

		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Salesman Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	public function get_administrator_vehicle_list(Request $request)
	{
		$role = mobile_login_role_info($request->user_id);
		$return_data1 = array();

		$query = DB::table('tbl_vehicle')
			->leftJoin('tbl_vehicle_brand', 'tbl_vehicle.brand', '=', 'tbl_vehicle_brand.id')
			->leftJoin('tbl_vehicle_type', 'tbl_vehicle.type', '=', 'tbl_vehicle_type.id')
			->leftJoin('tbl_user', 'tbl_vehicle.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_warehouse', 'tbl_vehicle.warehouse_id', '=', 'tbl_warehouse.id')
			->select('tbl_vehicle.id', 'tbl_vehicle.company_id', 'tbl_vehicle.vehicle_code', 'tbl_vehicle.vehicle_number', 'tbl_vehicle.brand', 'tbl_vehicle.type', 'tbl_vehicle.capacity', 'tbl_vehicle.is_assign', 'tbl_vehicle.vehicle_owner', 'tbl_vehicle.vehicle_chechis_number', 'tbl_vehicle.tank_capacity', 'tbl_vehicle.vehicle_mileage', 'tbl_vehicle.warehouse_id', 'tbl_vehicle.erp_asset_code', 'tbl_vehicle.created_user', 'tbl_vehicle.status', 'tbl_warehouse.warehouse_code', 'tbl_warehouse.warehouse_name', 'tbl_vehicle_type.vehicle_type_code', 'tbl_vehicle_type.vehicle_type_name', 'tbl_vehicle_brand.vehicle_brand_code', 'tbl_vehicle_brand.vehicle_brand_name', 'tbl_user.first_name', 'tbl_user.last_name');

		/* if($request->user_id)  
						   {
							  $query->where('tbl_vehicle.created_user',$request->user_id);
						   } */
		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_vehicle.warehouse_id', explode(",", $role->warehouse_id));
		}
		$get_data = $query->get();

		foreach ($get_data as $key1 => $customer_data) {
			$return_data1[$key1]['id'] = $customer_data->id;
			$return_data1[$key1]['company_id'] = $customer_data->company_id;
			$return_data1[$key1]['vehicle_code'] = $customer_data->vehicle_code;
			$return_data1[$key1]['vehicle_number'] = $customer_data->vehicle_number;
			$return_data1[$key1]['brand'] = $customer_data->brand;
			$return_data1[$key1]['type'] = $customer_data->type;
			$return_data1[$key1]['capacity'] = $customer_data->capacity;
			$return_data1[$key1]['is_assign'] = $customer_data->is_assign;
			$return_data1[$key1]['vehicle_owner'] = ucfirst($customer_data->vehicle_owner);
			$return_data1[$key1]['vehicle_chechis_number'] = $customer_data->vehicle_chechis_number;
			$return_data1[$key1]['tank_capacity'] = $customer_data->tank_capacity;
			$return_data1[$key1]['vehicle_mileage'] = $customer_data->vehicle_mileage;
			$return_data1[$key1]['warehouse_id'] = $customer_data->warehouse_id;
			$return_data1[$key1]['erp_asset_code'] = $customer_data->erp_asset_code;
			$return_data1[$key1]['created_user'] = $customer_data->created_user;
			$return_data1[$key1]['status'] = ucfirst($customer_data->status);
			$return_data1[$key1]['warehouse_code'] = $customer_data->warehouse_code;
			$return_data1[$key1]['warehouse_name'] = $customer_data->warehouse_name;
			$return_data1[$key1]['vehicle_type_code'] = $customer_data->vehicle_type_code;
			$return_data1[$key1]['vehicle_type_name'] = $customer_data->vehicle_type_name;
			$return_data1[$key1]['vehicle_brand_code'] = $customer_data->vehicle_brand_code;
			$return_data1[$key1]['vehicle_brand_name'] = $customer_data->vehicle_brand_name;
			$return_data1[$key1]['first_name'] = $customer_data->first_name;
			$return_data1[$key1]['last_name'] = $customer_data->last_name;

		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Vehicle Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	public function get_administrator_pricing_plan_list(Request $request)
	{

		$role = mobile_login_role_info($request->user_id);

		$return_data1 = array();

		$query = DB::table('tbl_pricing_plan')
			->leftJoin('tbl_user', 'tbl_pricing_plan.created_user', '=', 'tbl_user.id')
			->select('tbl_pricing_plan.id', 'tbl_pricing_plan.company_id', 'tbl_pricing_plan.plan_name', 'tbl_pricing_plan.price_applied_on', 'tbl_pricing_plan.valid_to', 'tbl_pricing_plan.valid_from', 'tbl_pricing_plan.created_user', 'tbl_pricing_plan.status', 'tbl_pricing_plan.region_id', 'tbl_pricing_plan.sub_region_id', 'tbl_pricing_plan.route_id', 'tbl_pricing_plan.material_id', 'tbl_user.first_name', 'tbl_user.last_name');
		// if($request->user_id)  
		//  {
		// 	$query->where('tbl_pricing_plan.created_user',$request->user_id);
		//  }

		if ($role !== null && $role->is_route_access == 1) {
			$query->whereIn('tbl_pricing_plan.route_id', explode(",", $role->route_id));
		}
		$get_data = $query->get();

		foreach ($get_data as $key1 => $customer_data) {
			$region_ids = explode(',', $customer_data->region_id);

			$regions = DB::table('tbl_region')
				->whereIn('id', $region_ids)
				->get(['region_code', 'region_name']);

			$region_names = $regions->map(function ($region) {
				return $region->region_name;
			})->implode(', ');
			$region_names1 = $regions->map(function ($region) {
				return $region->region_code;
			})->implode(', ');


			$subregion_ids = explode(',', $customer_data->sub_region_id);

			$subregions = DB::table('tbl_sub_region')
				->whereIn('id', $subregion_ids)
				->get(['sub_region_code', 'sub_region_name']);

			$sub_region_names = $subregions->map(function ($sub_region) {
				return $sub_region->sub_region_name;
			})->implode(', ');
			$sub_region_names1 = $subregions->map(function ($sub_region) {
				return $sub_region->sub_region_code;
			})->implode(', ');


			$route_ids = explode(',', $customer_data->route_id);

			$routes = DB::table('tbl_route')
				->whereIn('id', $route_ids)
				->get(['route_code', 'route_name']);

			$route_region_names = $routes->map(function ($route_region) {
				return $route_region->route_name;
			})->implode(', ');
			$route_region_names1 = $routes->map(function ($route_region) {
				return $route_region->route_code;
			})->implode(', ');

			$material_ids = explode(',', $customer_data->material_id);

			$materials = DB::table('tbl_material_master')
				->whereIn('id', $material_ids)
				->get(['material_code', 'material_name']);

			$material_names = $materials->map(function ($material) {
				return $material->material_name;
			})->implode(', ');
			$material_names1 = $materials->map(function ($material) {
				return $material->material_code;
			})->implode(', ');

			$applied_on = $customer_data->price_applied_on;

			if ($customer_data->price_applied_on == 1) {
				$applied_on = "Distributor";
			} else if ($customer_data->price_applied_on == 2) {
				$applied_on = "Route";
			} else if ($customer_data->price_applied_on == 2) {
				$applied_on = "Key Account";
			}
			$return_data1[$key1]['id'] = $customer_data->id;
			$return_data1[$key1]['company_id'] = $customer_data->company_id;
			$return_data1[$key1]['plan_name'] = $customer_data->plan_name;
			$return_data1[$key1]['price_applied_on'] = $applied_on;
			$return_data1[$key1]['valid_to'] = $customer_data->valid_to;
			$return_data1[$key1]['valid_from'] = $customer_data->valid_from;
			$return_data1[$key1]['created_user'] = $customer_data->created_user;
			$return_data1[$key1]['status'] = ucfirst($customer_data->status);
			$return_data1[$key1]['region_id'] = explode(",", $customer_data->region_id);
			$return_data1[$key1]['sub_region_id'] = explode(",", $customer_data->sub_region_id);
			$return_data1[$key1]['route_id'] = explode(",", $customer_data->route_id);
			// $return_data1[$key1]['material_id']      = $customer_data->material_id; 
			$return_data1[$key1]['first_name'] = $customer_data->first_name;
			$return_data1[$key1]['last_name'] = $customer_data->last_name;
			$return_data1[$key1]['region_name'] = explode(",", $region_names);
			$return_data1[$key1]['region_code'] = explode(",", $region_names1);
			$return_data1[$key1]['sub_region_name'] = explode(",", $sub_region_names);
			$return_data1[$key1]['sub_region_code'] = explode(",", $sub_region_names1);
			$return_data1[$key1]['route_name'] = explode(",", $route_region_names);
			$return_data1[$key1]['route_code'] = explode(",", $route_region_names1);
			// $return_data1[$key1]['material_name']    = $material_names; 
			// $return_data1[$key1]['material_code']    = $material_names1; 

			$get_material_data = DB::table('tbl_new_price')
				->leftJoin('tbl_unit_of_measurement', 'tbl_new_price.uom_id', '=', 'tbl_unit_of_measurement.id')
				->leftJoin('tbl_material_master', 'tbl_new_price.material_id', '=', 'tbl_material_master.id')
				->select('tbl_new_price.*', 'tbl_unit_of_measurement.unit_notation', 'tbl_material_master.material_name', 'tbl_material_master.material_code', 'tbl_material_master.material_category_new_id', 'tbl_material_master.material_category_id', 'tbl_material_master.brand')
				->orderBy('tbl_material_master.material_name', 'asc')
				->where('tbl_new_price.header_id', '=', $customer_data->id)
				->get();

			if ($get_material_data != '') {

				foreach ($get_material_data as $key => $load_details1) {

					$fields[$key] =
						array( //this array must be created dynamic 
							'material_id' => $get_material_data[$key]->material_id,
							'material_name' => $get_material_data[$key]->material_name,
							'material_code' => $get_material_data[$key]->material_code,
							'new_price' => $get_material_data[$key]->new_price,
							'current_price' => $get_material_data[$key]->current_price,
							'uom_id' => $get_material_data[$key]->uom_id,
							'uom_name' => $get_material_data[$key]->unit_notation,
							'group_id' => $get_material_data[$key]->material_category_id,
							'material_category_id' => $get_material_data[$key]->material_category_new_id,
							'brand' => $get_material_data[$key]->brand,
							'created_user' => $get_material_data[$key]->created_user,


						);
				}
			}

			$return_data1[$key1]['material'] = $fields;
			$fields = array();

		}
		if (count($get_data) > 0) {
			return array('Result' => $return_data1, 'API_Status' => 1, 'Message' => " Pricing Details");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "No Data Found");
		}

	}
	


}
