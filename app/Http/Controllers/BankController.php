<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\BankModel;
use App\Models\CountryTypeModel;
use App\Models\ManageCodeModel;
use App\Models\RegionTypeModel;
use App\Models\MaterialMasterModel;
use Yajra\Datatables\Datatables;

use App\Models\RouteModel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;

class BankController extends Controller
{

	public function bank_list_ajax(Request $request)
	{
		if ($request->ajax()) {
			$role = login_role_info();
			$current_date = date("Y-m-d");
			$get_data = DB::table('tbl_bank')
				->leftJoin('tbl_country', 'tbl_bank.country_id', '=', 'tbl_country.id')
				->leftJoin('tbl_city', 'tbl_bank.city_id', '=', 'tbl_city.id')
				->select('tbl_bank.*', 'tbl_country.country_code', 'tbl_country.country_name', 'tbl_city.city_name', 'tbl_city.city_code')
				->orderBy('id', 'DESC')->get();
			//dd($get_data);
			$array_data = array();
			foreach ($get_data as $key => $row) {

				$array_data[$key]['bank'] = $row->bank_code . ' - ' . ucfirst($row->bank_name);
				$array_data[$key]['bank_account_number'] = ucfirst($row->bank_account_number);
				$array_data[$key]['branch'] = ucfirst($row->branch);
				$array_data[$key]['country'] = ucfirst($row->country_name);
				$array_data[$key]['city'] = ucfirst($row->city_name);
				$array_data[$key]['status'] = ucfirst($row->status);
				$array_data[$key]['id'] = $row->id;
			}

			return Datatables::of($array_data)
				->addColumn('action', function ($array_data) {
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="bank_view/' . $array_data['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="bank/' . $array_data['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';

					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);

		}

	}
	public function add()
	{
		$country = CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$result = BankModel::get()->sortByDesc('id')->first();
		if ($result == '') {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->bank_code;
		} else {
			$getcode = $result->bank_code;
			$last_code = ++$getcode;
		}

		return view('Master_Configuration.bank', compact('country', 'last_code'));
	}

	public function edit($id)
	{

		$get_data = BankModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('bank_list'))->with('successMessage', "No Record Found");
		}

		$city_id = CityTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$country = CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$last_code = $get_data->bank_code;

		return view('Master_Configuration.bank', compact('get_data', 'country', 'city_id', 'last_code'));
	}

	public function view($id)
	{
		//$get_data=BankModel::find($id);
		$get_data = DB::table('tbl_bank')
			//dd($get_data);
			->leftJoin('tbl_country', 'tbl_bank.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_city', 'tbl_bank.city_id', '=', 'tbl_city.id')
			->select('tbl_bank.*', 'tbl_country.country_code', 'tbl_country.country_name', 'tbl_city.city_name', 'tbl_city.city_code')
			->where('tbl_bank.id', '=', $id)
			->first();
		if (!is_object($get_data)) {
			return redirect(route('bank_list'))->with('successMessage', "No Record Found");
		}
		return view('Master_Configuration.bank_view', compact('get_data'));
	}

	public function top_region_sale(Request $request)
	 {   
		 
		$role=mobile_login_role_info($request->user_id);
		 
		$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
		 
		//$get_data=BankModel::find($id);
		$year_wise_filter=null;
		$year=null;
		$month=null;
		$pre_month=null;
		$pre_year=null;
		if($request->month){
			$month=$request->month;
		}else{
			$month=date('m');

		}
		if($request->year){
			$year=$request->year;
		}else{
			$year=date("Y");
		}

		if($request->year){

			if(!$request->month){
				$year_wise_filter=1;
			}
	     }



		foreach($region as $region_details){
			$mat_array=array();

		   $region_wise_sales =DB::table("tbl_route_invoice_header as h")
		   ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value")) 
		    ->where('h.is_counter','=','0')
			->where('h.region_id' ,$region_details->id);
		 
			/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
			if($month){

				if(!$year_wise_filter){

					$region_wise_sales->whereMonth('h.created_at', '=', $month);
					$pre_month=$month-1;
				}
			}
			if($year){
				$region_wise_sales->whereYear('h.created_at', '=', $year);
				// $year=$year;
			}

			if($month==1){
				if($request->month){
					$pre_month='12';
					$pre_year=$year-1;
				}else{
					$pre_year=$year;
				}
			   
			}else{
			
				$pre_year=$year;
			}

			if($role !== null && $role->is_route_access==1)
			{
			  $region_wise_sales->WhereIn('h.warehouse_id', explode(",",$role->warehouse_id));
			}

		   $region_sales=$region_wise_sales->get()->first();

		  
		   if(isset($region_sales))	 
			$sales = $region_sales->total_invoice_value;

		   else 
			 $sales = 0 ;
		    $region_group_sales[$region_details->id]['total_sales']=(float)$sales;
			$region_group_sales[$region_details->id]['region']=$region_details->region_name;
			$region_group_sales[$region_details->id]['id']=$region_details->id;
		 
		
	 }
	  $price = array_column($region_group_sales, 'total_sales');
	  array_multisort($price, SORT_DESC, $region_group_sales); 

		if($year_wise_filter){

			$pre_year=$pre_year-1;
			$pre_month=null;
		}


		$final_result = new Collection();
		foreach($region_group_sales as $key => $region_sales){
		 	 
			$previous_month=$this->previous_top_region_sale($pre_month,$pre_year,$region_sales['id']);
			$final_result->push((object) [
				"region_name" =>$region_sales['region'],
				"current_month_sale" => (isset($region_sales['total_sales']) && $region_sales['total_sales']>0 ? number_format($region_sales['total_sales']):'0'),
				"previous_month_sale" => (isset($previous_month) && $previous_month>0 ? number_format($previous_month):'0'),
			]);
				
		}
		return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 region sales details");
	 }

	//  public function top_salesman(Request $request)
	//  { 
		         
	// 	$role=mobile_login_role_info($request->user_id);
	// 	$year=null;
	// 	$month=null;
	// 	$pre_month=null;
	// 	$pre_year=null;
	// 	$material_group_sales=array();
	// 	if($request->month){
	// 		$month=$request->month;
	// 	}
	// 	// else{
	// 	// 	$month=date('m');

	// 	// }  
	// 	if($request->year){
	// 		$year=$request->year;
	// 	}else{
	// 		$year=date("Y");
	// 	}
	// 	$mat_array=array();

	// 	   $material_wise_sales =DB::table("tbl_route_invoice_header as h")
	// 	   ->leftJoin('tbl_salesman', 'h.salesman_id', '=', 'tbl_salesman.id') 
	// 	   ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"),'tbl_salesman.id', 'tbl_salesman.salesman_code','tbl_salesman.salesman_name')
	// 	   ->where('h.is_counter','=','0')
	// 	   ->groupBy('h.salesman_id');
	// 		/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
		
	// 		if($month){
	// 			$material_wise_sales->whereMonth('h.created_at', '=', $month);
	// 			$pre_month=$month-1;
	// 		}
	// 		if($year){
	// 			$material_wise_sales->whereYear('h.created_at', '=', $year);
	// 			$year=$year;
	// 		}
	// 		if(is_array($request->route)){
	// 			$material_wise_sales->whereIn('h.route_id',$request->route);
	// 		}
	// 		if($role !== null && $role->is_route_access==1)
	// 		{
	// 		  $material_wise_sales->WhereIn('h.warehouse_id', explode(",",$role->warehouse_id));
	// 		} 
	// 	   $material_sales=$material_wise_sales->get();
		 
	// 	   if($month==1){
	// 			$pre_month='12';
	// 			$pre_year=$year-1;
	// 		}else{
	// 		    if($month=='')
	// 			 {
	// 				$pre_year=$year-1;

	// 			 }else{
	// 			    $pre_year=$year;

	// 			 }
	// 		}
	// 		 foreach($material_sales as $material){

	// 			if(isset($material_sales))	 
	// 			$sales = $material->total_invoice_value;
	// 		   else 
	// 			 $sales = 0 ;

	// 			$material_group_sales[$material->id]['total_sales']=(float)$sales;
	// 			$material_group_sales[$material->id]['salesman_code']=$material->salesman_code;
	// 			$material_group_sales[$material->id]['salesman_name']=$material->salesman_name;
	// 	        $material_group_sales[$material->id]['id']=$material->id;

	// 		 }

	 
	//   $price = array_column($material_group_sales, 'total_sales');
	//   array_multisort($price, SORT_DESC, $material_group_sales); 
	//   $i=0;
	// 	$final_result = new Collection();
	// 	foreach($material_group_sales as $key => $material_sales){
	// 		if($i==10){
	// 			break;
	// 		}

	// 		$previous_month=$this->previous_top_salesman_sale($pre_month,$pre_year,$material_sales['id']);
	// 		$final_result->push((object) [
	// 			"salesman_code" =>$material_sales['salesman_code'],
	// 			"salesman_name" =>$material_sales['salesman_name'],
	// 			"current_month_sale" => (isset($material_sales['total_sales']) && $material_sales['total_sales']>0 ? number_format($material_sales['total_sales']):'0'),
	// 			"previous_month_sale" => (isset($previous_month) && $previous_month>0 ? number_format($previous_month):'0'),
	// 		]);
			
	// 		$i++;	
	// 	}
	// 	return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 Salesman Sales details");
	//  }



	public function top_salesman(Request $request)
{ 
    $role = mobile_login_role_info($request->user_id);
    $month = $request->month ?? date('m');
    $year = $request->year ?? date('Y');

    // Previous Month Calculation
    if ($month == 1) {
        $pre_month = 12;
        $pre_year = $year - 1;
    } else {
        $pre_month = $month - 1;
        $pre_year = $year;
    }

    // Query for salesman sales
    $salesman_sales_query = DB::table("tbl_route_invoice_header as h")
        ->leftJoin('tbl_salesman', 'h.salesman_id', '=', 'tbl_salesman.id') 
        ->select(DB::raw("COALESCE(SUM(h.total_invoice_value), 0) as total_invoice_value"), 'tbl_salesman.id', 'tbl_salesman.salesman_code', 'tbl_salesman.salesman_name')
        ->where('h.is_counter', '=', '0')
        ->whereMonth('h.created_at', '=', $month)
        ->whereYear('h.created_at', '=', $year)
        ->groupBy('h.salesman_id');

    // Apply filters
    if (is_array($request->route)) {
        $salesman_sales_query->whereIn('h.route_id', $request->route);
    }
    if ($role !== null && $role->is_route_access == 1) {
        $salesman_sales_query->whereIn('h.warehouse_id', explode(",", $role->warehouse_id));
    } 

    $salesman_sales = $salesman_sales_query->get();
    $salesman_group_sales = [];

    // Organizing Sales Data
    foreach ($salesman_sales as $salesman) {
        $salesman_group_sales[$salesman->id] = [
            'total_sales' => (float) $salesman->total_invoice_value,
            'salesman_code' => $salesman->salesman_code,
            'salesman_name' => $salesman->salesman_name,
            'id' => $salesman->id
        ];
    }

    // Sort Salesman by Total Sales in Descending Order
    usort($salesman_group_sales, fn($a, $b) => $b['total_sales'] <=> $a['total_sales']);

    // Get Top 10 Salesmen
    $final_result = collect();
    foreach (array_slice($salesman_group_sales, 0, 10) as $salesman) {
        $previous_month_sales = $this->previous_top_salesman_sale($pre_month, $pre_year, $salesman['id']);

        $final_result->push((object) [
            "salesman_code" => $salesman['salesman_code'],
            "salesman_name" => $salesman['salesman_name'],
            "current_month_sale" => number_format($salesman['total_sales'], 2),
            "previous_month_sale" => number_format($previous_month_sales, 2),
        ]);
    }

    return response()->json([
        'Result' => $final_result,
        'API_Status' => 1,
        'Message' => "Top 10 Salesman Sales details"
    ]);
}


	private function previous_top_salesman_sale($month, $year, $salesman_id)
{  
    $sales_data = DB::table("tbl_route_invoice_header as h")
        ->select(DB::raw("COALESCE(SUM(h.total_invoice_value), 0) as total_invoice_value"))
        ->where('h.salesman_id', $salesman_id)
        ->whereMonth('h.created_at', $month)
        ->whereYear('h.created_at', $year)
        ->groupBy('h.salesman_id')
        ->first();

    return $sales_data->total_invoice_value ?? 0;
}

	// public function top_route_sale(Request $request)
	// {    
	  
		 
 
	//    $role=mobile_login_role_info($request->user_id);

	//    $route_details1 =DB::table('tbl_route')->where('status', '=', 'active'); 

			   
	//    if($role !== null && $role->is_route_access==1)
	//    {
	// 	 $route_details1->WhereIn('tbl_route.warehouse_id', explode(",",$role->warehouse_id));
	//    } 
	// 	$route_details = $route_details1 ->orderByDesc('id')->get();
		
	//    //$get_data=BankModel::find($id);
	//    $year_wise_filter=null;
	//    $year=null;
	//    $month=null;
	//    $pre_month=null;
	//    $pre_year=null;
	//    if($request->month){
	// 	   $month=$request->month;
	//    }else{
	// 	   $month=date('m');

	//    }
	//    if($request->year){
	// 	   $year=$request->year;
	//    }else{
	// 	   $year=date("Y");
	//    }
	//    if($request->year){

	// 	   if(!$request->month){
	// 		   $year_wise_filter=1;
	// 	   }
	//   }
		
	//    foreach($route_details as $route_details){
	// 	   $mat_array=array();
	// 	   //dd($route_details->id);  
	// 	  $route_wise_sales =DB::table("tbl_route_invoice_header as h")
	// 	  ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
	// 	  ->where('h.is_counter','=','0') 
	// 	  ->where('h.route_id' ,$route_details->id);
	// 	   /* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */

	// 	   if($month){
	// 		   if(!$year_wise_filter){
	// 			   $route_wise_sales->whereMonth('h.created_at', '=', $month);
	// 			   $pre_month=$month-1;
	// 		   }

	// 	   }
	// 	   if($year){
	// 		   $route_wise_sales->whereYear('h.created_at', '=', $year);
	// 		   $pre_year=$year;
	// 	   }

	// 	  $route_sales=$route_wise_sales->get()->first();

	// 	  if($month==1){
	// 		   $pre_month='12';
	// 		   $pre_year=$year-1;
	// 	   }else{
		   
	// 		   $pre_year=$year;
	// 	   }
	// 	  if(isset($route_sales))	 
	// 	   $sales = $route_sales->total_invoice_value;
	// 	  else 
	// 		$sales = 0 ;
	// 	   $route_group_sales[$route_details->id]['total_sales']=(float)$sales;
	// 	   $route_group_sales[$route_details->id]['region']=$route_details->route_name;
	// 	   $route_group_sales[$route_details->id]['id']=$route_details->id;
		    
		
	   
	// }
	//  $price = array_column($route_group_sales, 'total_sales');
	//  array_multisort($price, SORT_DESC, $route_group_sales); 

	//    $final_result = new Collection();
	//    $i=0;
	//    if($year_wise_filter){

	// 	   $pre_year=$pre_year-1;
	// 	   $pre_month=null;
	//    }
	//    foreach($route_group_sales as $key => $route_sales){

	// 	   if($i==10){
	// 		   break;
	// 	   }
	// 	   $previous_month=$this->previous_top_route_sale($pre_month,$pre_year,$route_sales['id']);
		   
	// 	   $final_result->push((object) [
	// 		   "route_name" =>$route_sales['region'],
	// 		   "current_month_sale" => (isset($route_sales['total_sales']) && $route_sales['total_sales']>0 ? number_format($route_sales['total_sales']):'0'),
	// 		   "previous_month_sale" => (isset($previous_month) && $previous_month>0 ? number_format($previous_month):'0'),
			   
	// 	   ]);

	// 	   $i++;
			   
	//    }
	//    return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 route details");
	// }

	// private function previous_top_route_sale($month,$year,$route)
	// { 
		

	//    //$get_data=BankModel::find($id);
	// 	   $mat_array=array();
	// 	   $previous_month=null;
	// 	  $material_wise_sales =DB::table("tbl_route_invoice_header as h")
	// 	  ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
	// 	   ->where('h.is_counter','=','0')
	// 	   ->where('h.route_id' ,$route)
	// 	   ->groupBy('h.route_id');
	// 	   /* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
	// 	   if($month){
	// 		   $material_wise_sales->whereMonth('h.created_at', '=', $month);
	// 	   }
	// 	   if($year){
	// 		   $material_wise_sales->whereYear('h.created_at', '=', $year);
	// 	   }
	// 	 $material_sales=$material_wise_sales->first(); 
   
	// 	 if($material_sales){
	// 	   $previous_month=$material_sales->total_invoice_value;
	// 	 }
		 
	// 	 return $previous_month;
   
	// }

// 	public function top_route_sale(Request $request)
// { 
//     $role = mobile_login_role_info($request->user_id);

//     $route_details1 = DB::table('tbl_route')->where('status', '=', 'active');

//     if ($role !== null && $role->is_route_access == 1) {
//         $route_details1->whereIn('tbl_route.warehouse_id', explode(",", $role->warehouse_id));
//     }

//     $route_details = $route_details1->orderByDesc('id')->get();

//     $month = $request->month ?? date('m');
//     $year = $request->year ?? date('Y');

//     // Automatically calculate previous month and year
//     if (!$request->month) {
//         $prev_month = date('m', strtotime('-1 month'));
//         $prev_year = date('Y', strtotime('-1 month'));
//     } else {
//         if ($month == 1) {
//             $prev_month = 12;
//             $prev_year = $year - 1;
//         } else {
//             $prev_month = $month - 1;
//             $prev_year = $year;
//         }
//     }

//     $route_group_sales = [];

//     foreach ($route_details as $route_detail) {
//         $route_wise_sales = DB::table("tbl_route_invoice_header as h")
//             ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
//             ->where('h.is_counter', '=', '0')
//             ->where('h.route_id', $route_detail->id);

//         if (!$request->month) {
//             $route_wise_sales->whereYear('h.created_at', $year);
//         } else {
//             $route_wise_sales->whereMonth('h.created_at', $month)
//                 ->whereYear('h.created_at', $year);
//         }

//         $route_sales = $route_wise_sales->first();

//         $route_group_sales[$route_detail->id]['total_sales'] = $route_sales->total_invoice_value ?? 0;
//         $route_group_sales[$route_detail->id]['region'] = $route_detail->route_name;
//         $route_group_sales[$route_detail->id]['id'] = $route_detail->id;
//     }

//     $price = array_column($route_group_sales, 'total_sales');
//     array_multisort($price, SORT_DESC, $route_group_sales);

//     $final_result = new Collection();
//     $i = 0;

//     foreach ($route_group_sales as $route_sales) {
//         if ($i == 10) {
//             break;
//         }

//         $previous_month_sales = $this->previous_top_route_sale($prev_month, $prev_year, $route_sales['id']);

//         $final_result->push((object)[
//             "route_name" => $route_sales['region'],
//             "current_month_sale" => number_format($route_sales['total_sales'], 2),
//             "previous_month_sale" => number_format($previous_month_sales, 2)
//         ]);

//         $i++;
//     }

//     return array('Result' => $final_result, 'API_Status' => 1, 'Message' => "Top 10 route details");
// }

// private function previous_top_route_sale($month, $year, $route_id)
// {
//     $route_sales = DB::table("tbl_route_invoice_header as h")
//         ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
//         ->where('h.is_counter', '=', '0')
//         ->where('h.route_id', $route_id)
//         ->whereMonth('h.created_at', $month)
//         ->whereYear('h.created_at', $year)
//         ->first();

//     return $route_sales->total_invoice_value ?? 0;
// }



// public function top_route_sale(Request $request)
// { 
//     // Get user role info
//     $role = mobile_login_role_info($request->user_id);

//     // Get active routes
//     $route_query = DB::table('tbl_route')->where('status', '=', 'active');

//     if ($role !== null && $role->is_route_access == 1) {
//         $route_query->whereIn('tbl_route.warehouse_id', explode(",", $role->warehouse_id));
//     }

//     $route_details = $route_query->orderByDesc('id')->get();

//     // Set month & year (default to current)
//     $month = $request->month ?? date('m');
//     $year = $request->year ?? date('Y');

//     // Calculate previous month & year
//     if ($month == 1) {
//         $prev_month = 12;
//         $prev_year = $year - 1;
//     } else {
//         $prev_month = $month - 1;
//         $prev_year = $year;
//     }

//     $route_group_sales = [];

//     // Loop through each route
//     foreach ($route_details as $route_detail) {
//         $route_sales_query = DB::table("tbl_route_invoice_header as h")
//             ->select(DB::raw("COALESCE(SUM(h.total_invoice_value), 0) as total_invoice_value"))
//             ->where('h.is_counter', '=', '0')
//             ->where('h.route_id', $route_detail->id)
//             ->whereMonth('h.created_at', $month)
//             ->whereYear('h.created_at', $year);

//         $route_sales = $route_sales_query->first();

//         $route_group_sales[$route_detail->id] = [
//             'total_sales' => $route_sales->total_invoice_value ?? 0,
//             'route_name' => $route_detail->route_name,
//             'id' => $route_detail->id
//         ];
//     }

//     // Sort routes by total sales in descending order
//     usort($route_group_sales, fn($a, $b) => $b['total_sales'] <=> $a['total_sales']);

//     // Get top 10 routes
//     $final_result = collect();
//     foreach (array_slice($route_group_sales, 0, 10) as $route_sales) {
//         $previous_month_sales = $this->previous_top_route_sale($prev_month, $prev_year, $route_sales['id']);

//         $final_result->push((object)[
//             "route_name" => $route_sales['route_name'],
//             "current_month_sale" => number_format($route_sales['total_sales'], 2),
//             "previous_month_sale" => number_format($previous_month_sales, 2)
//         ]);
//     }

//     return response()->json([
//         'Result' => $final_result,
//         'API_Status' => 1,
//         'Message' => "Top 10 route sales details"
//     ]);
// }
// private function previous_top_route_sale($month, $year, $route_id)
// {
//     // Fetch total sales for the previous month
//     $route_sales = DB::table("tbl_route_invoice_header as h")
//         ->select(DB::raw("COALESCE(SUM(h.total_invoice_value), 0) as total_invoice_value"))
//         ->where('h.is_counter', '=', '0')
//         ->where('h.route_id', $route_id)
//         ->whereMonth('h.created_at', $month)
//         ->whereYear('h.created_at', $year)
//         ->first();

//     return $route_sales->total_invoice_value ?? 0;
// }

public function top_route_sale(Request $request)
{ 
    // Get user role info
    $role = mobile_login_role_info($request->user_id);

    // Get active routes
    $route_query = DB::table('tbl_route')->where('status', '=', 'active');

    if ($role !== null && $role->is_route_access == 1) {
        $route_query->whereIn('tbl_route.warehouse_id', explode(",", $role->warehouse_id));
    }

    $route_details = $route_query->orderByDesc('id')->get();

    // Set month & year (default to current)
    $month = $request->month ? (int)$request->month : null;
    $year = $request->year ? (int)$request->year : (int)date('Y');

    // Calculate previous month & year
    if ($month !== null) {
        if ($month == 1) {
            $prev_month = 12;
            $prev_year = $year - 1;
        } else {
            $prev_month = $month - 1;
            $prev_year = $year;
        }
    } else {
        $prev_month = null;
        $prev_year = $year - 1;
    }

    $route_group_sales = [];

    // Loop through each route
    foreach ($route_details as $route_detail) {
        $route_sales_query = DB::table("tbl_route_invoice_header as h")
            ->select(DB::raw("COALESCE(SUM(h.total_invoice_value), 0) as total_invoice_value"))
            ->where('h.is_counter', '=', '0')
            ->where('h.route_id', $route_detail->id)
            ->whereYear('h.created_at', $year);

        if ($month !== null) {
            $route_sales_query->whereMonth('h.created_at', $month);
        }

        $route_sales = $route_sales_query->first();

        // Store sales data
        $route_group_sales[$route_detail->id] = [
            'total_sales' => $route_sales->total_invoice_value ?? 0,
            'route_name' => $route_detail->route_name,
            'id' => $route_detail->id
        ];
    }

    // Sort routes by total sales in descending order
    usort($route_group_sales, fn($a, $b) => $b['total_sales'] <=> $a['total_sales']);

    // Get top 10 routes
    $final_result = collect();
    foreach (array_slice($route_group_sales, 0, 10) as $route_sales) {
        $previous_month_sales = $this->previous_top_route_sale($prev_month, $prev_year, $route_sales['id']);

        // If no previous month data, fetch last available data
        if ($previous_month_sales == 0) {
            $previous_month_sales = $this->get_last_available_sales($route_sales['id']);
        }

        $final_result->push((object)[
            "route_name" => $route_sales['route_name'],
            "current_month_sale" => number_format($route_sales['total_sales'], 2),
            "previous_month_sale" => number_format($previous_month_sales, 2)
        ]);
    }

	 
    return response()->json([
        'Result' => $final_result,
        'API_Status' => 1,
        'Message' => "Top 10 route sales details"
    ]);
}

/**
 * Fetch total sales for the previous month or year
 */
private function previous_top_route_sale($month, $year, $route_id)
{
    $route_sales_query = DB::table("tbl_route_invoice_header as h")
        ->select(DB::raw("COALESCE(SUM(h.total_invoice_value), 0) as total_invoice_value"))
        ->where('h.is_counter', '=', '0')
        ->where('h.route_id', $route_id)
        ->whereYear('h.created_at', $year);

    if ($month !== null) {
        $route_sales_query->whereMonth('h.created_at', $month);
    }

    $route_sales = $route_sales_query->first();

    return $route_sales->total_invoice_value ?? 0;
}

/**
 * Get the last available sales data for a given route
 */
private function get_last_available_sales($route_id)
{
    $route_sales = DB::table("tbl_route_invoice_header as h")
        ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
        ->where('h.is_counter', '=', '0')
        ->where('h.route_id', $route_id)
        ->orderByDesc('h.created_at')
        ->first();

    return $route_sales->total_invoice_value ?? 0;
}



	// private function previous_top_salesman_sale($month,$year,$salesman_id)
	//  { 
         
            
	// 	//$get_data=BankModel::find($id);
	// 		$mat_array=array();
	// 		$previous_month=null;
		  
	// 	   $material_wise_sales =DB::table("tbl_route_invoice_header as h")
	// 	   ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
	// 	    // ->where('h.is_counter','=','0')
	// 		->where('h.salesman_id' ,$salesman_id)
	// 		->groupBy('h.salesman_id');
	// 		/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
	// 		if($month){
	// 			$material_wise_sales->whereMonth('h.created_at', '=', $month);
	// 		  }
			 
	// 		if($year){
	// 			$material_wise_sales->whereYear('h.created_at', '=', $year);
	// 		}
			 
	// 	  $material_sales=$material_wise_sales->first(); 
	// 	  if($material_sales){
	// 		$previous_month=$material_sales->total_invoice_value;
	// 	  }
		  
	// 	  return $previous_month;
	
	//  }






	private function previous_top_region_sale($month,$year,$region)
	 { 
         
		//$get_data=BankModel::find($id);
			$mat_array=array();
			$previous_month=null;
		   $material_wise_sales =DB::table("tbl_route_invoice_header as h")
		   ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
		    ->where('h.is_counter','=','0')
			->where('h.region_id' ,$region)
			->groupBy('h.region_id');
			/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
			if($month){
				$material_wise_sales->whereMonth('h.created_at', '=', $month);
			}
			if($year){
				$material_wise_sales->whereYear('h.created_at', '=', $year);
			}
		  $material_sales=$material_wise_sales->first(); 
	
		  if($material_sales){
			$previous_month=$material_sales->total_invoice_value;
		  }
		  
		  return $previous_month;
	
	 }

	 private function previous_top_moving_product($month,$year,$material)
	 { 
         
		//$get_data=BankModel::find($id);

			$mat_array=array();
			$previous_month=null;
		   $material_wise_sales =DB::table("tbl_route_invoice_details as d")
		   ->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
		   ->select(DB::raw("SUM(d.net_amount) as net_total"),DB::raw("SUM(d.vat) as vat_total"))
		   ->where('tbl_route_invoice_header.is_counter','=','0')
			->where('d.material_code','=',$material)
			->groupBy('d.material_code');
			/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
			if($month){
				$material_wise_sales->whereMonth('d.created_at', '=', $month);
			}
			if($year){
				$material_wise_sales->whereYear('d.created_at', '=', $year);
			}
		  $material_sales=$material_wise_sales->first(); 
	
		  if($material_sales){
			$previous_month=$material_sales->net_total+ $material_sales->vat_total;
		  }
		  
		  return $previous_month;
	
	 }

	 private function previous_top_non_moving_product($month,$year,$material)
	 { 
         
		//$get_data=BankModel::find($id);

			$mat_array=array();
			$previous_month=null;
		   $material_wise_sales =DB::table("tbl_route_invoice_details as d")
		   ->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
		   ->select(DB::raw("SUM(d.net_amount) as net_total"),DB::raw("SUM(d.vat) as vat_total"))
		   ->where('tbl_route_invoice_header.is_counter','=','0')
			->where('d.material_code','=',$material)
			->groupBy('d.material_code');
			/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
			if($month){
				$material_wise_sales->whereMonth('d.created_at', '=', $month);
			}
			if($year){
				$material_wise_sales->whereYear('d.created_at', '=', $year);
			}
		  $material_sales=$material_wise_sales->first(); 
	
		  if($material_sales){
			$previous_month=$material_sales->net_total+ $material_sales->vat_total;
		  }
		  
		  return $previous_month;
	
	 }

	private function previous_top_customer_sale($month,$year,$customer,$route)
	 { 
         

		//$get_data=BankModel::find($id);
			$mat_array=array();
			$previous_month=null;
		   $material_wise_sales =DB::table("tbl_route_invoice_header as h")
		   ->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"))
		    ->where('h.is_counter','=','0')
			->where('h.customer_name' ,$customer)
			->groupBy('h.customer_name');
			/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
			if($month){
				$material_wise_sales->whereMonth('h.created_at', '=', $month);
			}
			if($year){
				$material_wise_sales->whereYear('h.created_at', '=', $year);
			}
			if($route){
				$material_wise_sales->whereIn('h.route_id',$route);
			}
			
		  $material_sales=$material_wise_sales->first(); 
	 
		  if($material_sales){
			$previous_month=$material_sales->total_invoice_value;
		  }
		  
		  return $previous_month;
	
	 }

	 public function top_moving_product(Request $request)
	 { 
		 
 
		$role=mobile_login_role_info($request->user_id);

 
		$year_wise_filter=null;
		$year=null;
		$month=null;
		$pre_month=null;
		$pre_year=null;
		$material_group_sales=array();
		if($request->month){
			$month=$request->month;
		}else{
			$month=date('m');

		}
		if($request->year){
			$year=$request->year;
		}else{
			$year=date("Y");
		}
		if($request->year){

			if(!$request->month){
				$year_wise_filter=1;
			}
	    }
	    
			$mat_array=array();
    
		   $material_wise_sales =DB::table("tbl_route_invoice_details as d")
		   ->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
		   ->leftJoin('tbl_material_master', 'd.material_code', '=', 'tbl_material_master.id') 
		   ->select(DB::raw("SUM(d.net_amount) as net_total"),DB::raw("SUM(d.vat) as vat_total"),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id')
		   ->groupBy('d.material_code')
			->where('tbl_route_invoice_header.is_counter','=','0');
			/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
			if($month){
				if(!$year_wise_filter){

					$material_wise_sales->whereMonth('d.created_at', '=', $month);
					$pre_month=$month-1;
				}
			
			}
			if($year){
				$material_wise_sales->whereYear('d.created_at', '=', $year);
				$pre_year=$year;
			}
			if($role !== null && $role->is_route_access==1)
					{
					 $material_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id',explode(",",$role->warehouse_id));
					}

		   $material_sales=$material_wise_sales->get();
		 
		   if($month==1){
				$pre_month='12';
				$pre_year=$year-1;
			}else{
			
				$pre_year=$year;
			}

			foreach($material_sales as $material){

				if(isset($material_sales))	 
				$sales = $material->net_total+ $material->vat_total;
			   else 
				 $sales = 0 ;

				$material_group_sales[$material->id]['total_qty']=(float)$sales;
				$material_group_sales[$material->id]['material']=$material->material_name;
				$material_group_sales[$material->id]['material_code']=$material->material_code;
				$material_group_sales[$material->id]['id']=$material->id;

			 }
	 
	  $price = array_column($material_group_sales, 'total_qty');
	  array_multisort($price, SORT_DESC, $material_group_sales); 
	  $i=0;

		$final_result = new Collection();

		if($year_wise_filter){

			$pre_year=$pre_year-1;
			$pre_month=null;
		}
		foreach($material_group_sales as $key => $material_sales){
			if($i==10){
				break;
			}
			$previous_month=$this->previous_top_moving_product($pre_month,$pre_year,$material_sales['id']);
	
			$final_result->push((object) [
				"material_name" =>$material_sales['material'],
				"material_code" =>$material_sales['material_code'],
				"current_month_sale" => (isset($material_sales['total_qty']) && $material_sales['total_qty']>0 ? number_format($material_sales['total_qty']):'0'),
				"previous_month_sale" => (isset($previous_month) && $previous_month>0 ? number_format($previous_month):'0'),
			]);
			$i++;	
		}
		return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 moving product details");
	 }

	 private function previous_product_stock_rate($month,$year)
	 { 
      

		$total_stock_out=null;
		$order_details = array();
		$delivery_details = array();
		$previous_month = array();
       
		   $material_wise_order =DB::table("tbl_route_order_details as d")
		   ->leftJoin('tbl_material_master', 'd.material_id', '=', 'tbl_material_master.id') 
		   ->select(DB::raw("SUM(d.base_qty) as qty"),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id')
		   ->groupBy('d.material_id');
			if($month){
				$material_wise_order->whereMonth('d.created_at', '=', $month);
				
			}
			if($year){
				$material_wise_order->whereYear('d.created_at', '=', $year);
				
			}
		   $material_order=$material_wise_order->get();
		

			 foreach($material_order as $material){

				if(isset($material_order))	 
				$sales = $material->qty;
			   else 
				 $sales = 0 ;

				$order_details[$material->id]['total_qty']=(float)$sales;
				$order_details[$material->id]['material']=$material->material_name;
				$order_details[$material->id]['material_code']=$material->material_code;
				$order_details[$material->id]['id']=$material->id;

			 }

			 $material_wise_delivery =DB::table("tbl_route_delivery_details as d")
			 ->leftJoin('tbl_material_master', 'd.material_id', '=', 'tbl_material_master.id') 
			 ->select(DB::raw("SUM(d.base_qty) as qty"),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id')
			 ->groupBy('d.material_id');
			  if($month){
				  $material_wise_delivery->whereMonth('d.created_at', '=', $month);
				  
			  }
			  if($year){
				  $material_wise_delivery->whereYear('d.created_at', '=', $year);
				  
			  }
			 $material_delivery=$material_wise_delivery->get();
		  
  
			   foreach($material_delivery as $material){
  
				  if(isset($material_delivery))	 
				  $sales = $material->qty;
				 else 
				   $sales = 0 ;
  
				  $delivery_details[$material->id]['total_qty']=(float)$sales;
				  $delivery_details[$material->id]['material']=$material->material_name;
				  $delivery_details[$material->id]['material_code']=$material->material_code;
				  $delivery_details[$material->id]['id']=$material->id;
  
			   }
	 

      
		
		foreach($order_details as $key => $material_sales){
			 if(isset($delivery_details[$key])){
                $total_stock_out=$material_sales['total_qty']-$delivery_details[$key]['total_qty'];
            }else{
				$total_stock_out=$material_sales['total_qty'];
			 }

			 $previous_month[$material_sales['id']]=array("previous_month_stock_out"=>$total_stock_out,"id"=>$material_sales['id']);

		
		}
		
		  return $previous_month;
	
	 }

	public function product_stock_rate(Request $request)
	 { 
		 

		$role=mobile_login_role_info($request->user_id);
		$year=null;
		$month=null;
		$pre_month=null;
		$pre_year=null;
		$year_wise_filter=null;
		if($request->month){
			$month=$request->month;
		}else{
			$month=date('m');

		}
		if($request->year){
			$year=$request->year;
		}else{
			$year=date("Y");
		}

		if($request->year){

			if(!$request->month){
				$year_wise_filter=1;
			}
	    }

	     $total_stock_out=null;
	     $previou_stock_out=null;
		$order_details = array();
		$delivery_details = array();
       
		$material_wise_order = DB::table("tbl_route_salesmanload_details as d")
		->leftJoin('tbl_material_master', 'd.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_route_salesmanload_header', 'd.header_id', '=', 'tbl_route_salesmanload_header.id')
		->select('d.base_qty as qty', 'd.requested_qty','d.uom_id','d.material_id','tbl_material_master.material_code', 'tbl_material_master.material_name', 'tbl_material_master.id')
		
		->orderBy('qty', 'desc');
	
	if ($month) {
		if (!$year_wise_filter) {
			$material_wise_order->whereMonth('d.created_at', '=', $month);
			$pre_month = $month - 1;
		}
	}
	
	if ($year) {
		$material_wise_order->whereYear('d.created_at', '=', $year);
		$pre_year = $year;
	}
	
			 if($role !== null && $role->is_route_access==1)
					{
					 $material_wise_order->whereIn('tbl_route_salesmanload_header.warehouse_id',explode(",",$role->warehouse_id));
					}
		   $material_order=$material_wise_order->get();
         $stock_out=0;
		  
			 foreach($material_order as $material){

				$packing_details=DB::table('tbl_material_uom')
				->select('tbl_material_uom.*')
				->where('material_id','=',$material->material_id)
				->where('uom_id','=',$material->uom_id)
				->first(); 


                $rquested_base_qty=(int)$material->requested_qty*(int)$packing_details->packing_size;
				$stock_out=$rquested_base_qty-$material->qty;
             if($stock_out > 0){
				if(isset($order_details[$material->id]['total_qty'])){

					$order_details[$material->id]['total_qty']=$order_details[$material->id]['total_qty']+$stock_out;
					$order_details[$material->id]['material']=$material->material_name;
					$order_details[$material->id]['material_code']=$material->material_code;
					$order_details[$material->id]['id']=$material->id;

				}else{
					$order_details[$material->id]['total_qty']=$stock_out;
					$order_details[$material->id]['material']=$material->material_name;
					$order_details[$material->id]['material_code']=$material->material_code;
					$order_details[$material->id]['id']=$material->id;
				}
			 }

			 }
	   	if($year_wise_filter){

				$pre_year=$pre_year-1;
				$pre_month=null;
		}

        $previous_month=$this->previous_product_stock_rate($pre_month,$pre_year); 
		$final_result = new Collection();
		$price = array_column($order_details, 'total_qty');
		array_multisort($price, SORT_DESC, $order_details); 
		foreach($order_details as $key => $material_sales){
		

			 if(isset($previous_month[$key])){
               $previou_stock_out=$previous_month[$key]['previous_month_stock_out'];
			 
		      }else{
			    $previou_stock_out=0;
		      }

			 
			$final_result->push((object) [
				"material_name" =>$material_sales['material'],
				"material_code" =>$material_sales['material_code'],
				"current_month_stock_out" => ($material_sales['total_qty']>0) ? $material_sales['total_qty'] : 0 ,
				"previous_month_stock_out" => ($previou_stock_out>0) ? $previou_stock_out : 0,
				/* "previous_month_sale" => (isset($previous_month) && $previous_month>0 ? number_format($previous_month):'0'), */
			]);
		
		}
		return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => " Product Stock Rate details");
	 }


	 public function top_material_group(Request $request)
	 { 

	 

    //        $role=mobile_login_role_info($request->user_id);

 
	// 		$year=null;
	// 		$month=null;
	// 		$pre_month=null;
	// 		$pre_year=null;
	// 		if($request->month){
	// 			$month=$request->month;
	// 		}else{
	// 			$month=date('m');

	// 		}
	// 		if($request->year){
	// 			$year=$request->year;
	// 		}else{
	// 			$year=date("Y");
	// 		}

	// 	$category =DB::table("tbl_material_category")
	// 	->select('tbl_material_category.*')->get()->all();
	// 	//$get_data=BankModel::find($id);
		
	// 	foreach($category as $category_details){
	// 		$mat_array=array();

	// 	    $material_wise_sales =DB::table("tbl_route_invoice_details as d")
	// 	   ->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
	// 	   ->leftJoin('tbl_material_master', 'd.material_code', '=', 'tbl_material_master.id') 
	// 	   ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id') 
	// 	   ->select(DB::raw("SUM(d.net_amount) as net_total"),DB::raw("SUM(d.vat) as vat_total"),'tbl_material_master.material_category_id','tbl_material_category.category_code','tbl_material_category.category_name','tbl_material_category.id')
	// 	   ->groupBy('tbl_material_master.material_category_id')
	// 		->where('tbl_route_invoice_header.is_counter','=','0')
	// 		->where('tbl_material_category.id',$category_details->id);
	// 		/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
	// 		if($month){
	// 			$material_wise_sales->whereMonth('d.created_at', '=', $month);
	// 			$pre_month=$month-1;
	// 		}
	// 		if($year){
	// 			$material_wise_sales->whereYear('d.created_at', '=', $year);
	// 			$pre_year=$year;
	// 		}


	// 		if($role !== null && $role->is_route_access==1)
	// 		{
	// 		  $material_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id', explode(",",$role->warehouse_id));
	// 		} 

	// 	   $material_sales=$material_wise_sales->get()->first();

	// 		if($month==1){
	// 			$pre_month='12';
	// 			$pre_year=$year-1;
	// 		}else{
			
	// 			$pre_year=$year;
	// 		}
	// 		if(isset($material_sales))	 
	// 			$sales = $material_sales->net_total+ $material_sales->vat_total;
	// 		   else 
	// 			 $sales = 0 ;

	// 			$material_group_sales[$category_details->id]['total_qty']=(float)$sales;
	// 			$material_group_sales[$category_details->id]['material_group_name']=$category_details->category_name;
	// 			$material_group_sales[$category_details->id]['material_group_code']=$category_details->category_code;
	// 			$material_group_sales[$category_details->id]['id']=$category_details->id;
		 
		
	//      }
	 
	//   $price = array_column($material_group_sales, 'total_qty');
	//   array_multisort($price, SORT_DESC, $material_group_sales); 
	//   $i=0;
	// 	$final_result = new Collection();
	// 	foreach($material_group_sales as $key => $material_sales){
	// 		if($i==10){
	// 			break;
	// 		}
	// 		/* $previous_month=$this->previous_top_moving_product($month,$year,$material_sales['id']); */
	
	// 		$final_result->push((object) [
	// 			"material_group_code" =>$material_sales['material_group_code'],
	// 			"material_group_name" =>$material_sales['material_group_name'],
	// 			"current_month_sale" => (isset($material_sales['total_qty']) && $material_sales['total_qty']>0 ? number_format($material_sales['total_qty']):'0'),
				
	// 		]);
	// 		$i++;	
	// 	}
	// 	return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 Material Group details");




		$role = mobile_login_role_info($request->user_id);
	
		$year = $request->year ?? date("Y");
		$month = $request->month ?? null; // Allow empty month
	
		$category = DB::table("tbl_material_category")
			->select('tbl_material_category.*')
			->get()
			->all();
		
		$material_group_sales = [];
	
		foreach ($category as $category_details) {

			$material_wise_sales =DB::table("tbl_route_invoice_details as d")
			->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
			->leftJoin('tbl_material_master', 'd.material_code', '=', 'tbl_material_master.id') 
			->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id') 
			->select(DB::raw("SUM(d.net_amount) as net_total"),DB::raw("SUM(d.vat) as vat_total"),'tbl_material_master.material_category_id','tbl_material_category.category_code','tbl_material_category.category_name','tbl_material_category.id')
			->groupBy('tbl_material_master.material_category_id')
			 ->where('tbl_route_invoice_header.is_counter','=','0')
		
				->where('tbl_material_category.id', $category_details->id);
	
			// If month is provided, filter by specific month
			if ($month) {
				$material_wise_sales->whereMonth('d.created_at', '=', $month);
			}
	
			// Always filter by year
			if ($year) {
				$material_wise_sales->whereYear('d.created_at', '=', $year);
			}
	
			// Apply warehouse filtering based on user role
			if ($role !== null && $role->is_route_access == 1) {
				$material_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id', explode(",", $role->warehouse_id));
			}
	
			$material_sales = $material_wise_sales->get()->first();
	
			// Calculate total sales (Handle null values)
			$sales = ($material_sales && isset($material_sales->net_total)) 
				? ($material_sales->net_total + $material_sales->vat_total) 
				: 0;
	
			// Store sales data
			$material_group_sales[$category_details->id] = [
				'current_month_sale' => (float) $sales,
				'material_group_name' => $category_details->category_name,
				'material_group_code' => $category_details->category_code 
				 
			];
		}
	
		// Sort categories by total sales (descending order)
		$price = array_column($material_group_sales, 'current_month_sale');
		array_multisort($price, SORT_DESC, $material_group_sales);
	
		// Fetch top 10 categories
		$final_result = collect(array_slice($material_group_sales, 0, 10));
	//dd($final_result);
		return [
			'Result' => $final_result,
			'API_Status' => 1,
			'Message' => "Top 10 Category details"
		];
	 }


	 public function top_category(Request $request)
	 {  
    //        $role=mobile_login_role_info($request->user_id); 
	// 		$year=null;
	// 		$month=null;
	// 		$pre_month=null;
	// 		$pre_year=null;
	// 		if($request->month){
	// 			$month=$request->month;
	// 		}else{
	// 			$month=date('m');

	// 		}
	// 		if($request->year){
	// 			$year=$request->year;
	// 		}else{
	// 			$year=date("Y");
	// 		}

	// 	$category =DB::table("tbl_material_category_new")
	// 	->select('tbl_material_category_new.*')->get()->all();
	// 	//$get_data=BankModel::find($id);
		
	// 	foreach($category as $category_details){
	// 		$mat_array=array();

	// 	    $material_wise_sales =DB::table("tbl_route_invoice_details as d")
	// 	   ->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
	// 	   ->leftJoin('tbl_material_master', 'd.material_code', '=', 'tbl_material_master.id') 
	// 	   ->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id') 
	// 	   ->select(DB::raw("SUM(d.net_amount) as net_total"),DB::raw("SUM(d.vat) as vat_total"),'tbl_material_master.material_category_new_id','tbl_material_category_new.category_codes','tbl_material_category_new.category_names','tbl_material_category_new.id')
	// 	   ->groupBy('tbl_material_master.material_category_new_id')
	// 		->where('tbl_route_invoice_header.is_counter','=','0')
	// 		->where('tbl_material_category_new.id',$category_details->id);
	// 		/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
	// 		if($month){
	// 			$material_wise_sales->whereMonth('d.created_at', '=', $month);
	// 			$pre_month=$month-1;
	// 		}
	// 		if($year){
	// 			$material_wise_sales->whereYear('d.created_at', '=', $year);
	// 			$pre_year=$year;
	// 		}


	// 		if($role !== null && $role->is_route_access==1)
	// 		{
	// 		  $material_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id', explode(",",$role->warehouse_id));
	// 		} 

	// 	   $material_sales=$material_wise_sales->get()->first();

	// 		if($month==1){
	// 			$pre_month='12';
	// 			$pre_year=$year-1;
	// 		}else{
			
	// 			$pre_year=$year;
	// 		}
	// 		if(isset($material_sales))	 
	// 			$sales = $material_sales->net_total+ $material_sales->vat_total;
	// 		   else 
	// 			 $sales = 0 ;

	// 			$material_group_sales[$category_details->id]['total_qty']=(float)$sales;
	// 			$material_group_sales[$category_details->id]['category_name']=$category_details->category_names;
	// 			$material_group_sales[$category_details->id]['category_code']=$category_details->category_codes;
	// 			$material_group_sales[$category_details->id]['id']=$category_details->id; 
	//      } 
	//   $price = array_column($material_group_sales, 'total_qty');
	//   array_multisort($price, SORT_DESC, $material_group_sales); 
	//   $i=0;
	// 	$final_result = new Collection();
	// 	foreach($material_group_sales as $key => $material_sales){
	// 		if($i==10){
	// 			break;
	// 		}
	// 		/* $previous_month=$this->previous_top_moving_product($month,$year,$material_sales['id']); */
	
	// 		$final_result->push((object) [
	// 			"category_code" =>$material_sales['category_code'],
	// 			"category_name" =>$material_sales['category_name'],
	// 			"current_month_sale" => (isset($material_sales['total_qty']) && $material_sales['total_qty']>0 ? number_format($material_sales['total_qty']):'0'),
				
	// 		]);
	// 		$i++;	
	// 	}
	// 	return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 Categry details");

	 
		$role = mobile_login_role_info($request->user_id);
	
		$year = $request->year ?? date("Y");
		$month = $request->month ?? null; // Allow empty month
	
		$category = DB::table("tbl_material_category_new")
			->select('tbl_material_category_new.*')
			->get()
			->all();
		
		$material_group_sales = [];
	
		foreach ($category as $category_details) {
			$material_wise_sales = DB::table("tbl_route_invoice_details as d")
				->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
				->leftJoin('tbl_material_master', 'd.material_code', '=', 'tbl_material_master.id') 
				->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id') 
				->select(
					DB::raw("SUM(d.net_amount) as net_total"),
					DB::raw("SUM(d.vat) as vat_total"),
					'tbl_material_master.material_category_new_id',
					'tbl_material_category_new.category_codes',
					'tbl_material_category_new.category_names',
					'tbl_material_category_new.id'
				)
				->groupBy('tbl_material_master.material_category_new_id')
				->where('tbl_route_invoice_header.is_counter', '=', '0')
				->where('tbl_material_category_new.id', $category_details->id);
	
			// If month is provided, filter by specific month
			if ($month) {
				$material_wise_sales->whereMonth('d.created_at', '=', $month);
			}
	
			// Always filter by year
			if ($year) {
				$material_wise_sales->whereYear('d.created_at', '=', $year);
			}
	
			// Apply warehouse filtering based on user role
			if ($role !== null && $role->is_route_access == 1) {
				$material_wise_sales->whereIn('tbl_route_invoice_header.warehouse_id', explode(",", $role->warehouse_id));
			}
	
			$material_sales = $material_wise_sales->get()->first();
	
			// Calculate total sales (Handle null values)
			$sales = ($material_sales && isset($material_sales->net_total)) 
				? ($material_sales->net_total + $material_sales->vat_total) 
				: 0;
	
			// Store sales data
			$material_group_sales[$category_details->id] = [
				'total_qty' => (float) $sales,
				'category_name' => $category_details->category_names,
				'category_code' => $category_details->category_codes,
				'id' => $category_details->id
			];
		}
	
		// Sort categories by total sales (descending order)
		$price = array_column($material_group_sales, 'total_qty');
		array_multisort($price, SORT_DESC, $material_group_sales);
	
		// Fetch top 10 categories
		$final_result = collect(array_slice($material_group_sales, 0, 10));
	//dd($final_result);
		return [
			'Result' => $final_result,
			'API_Status' => 1,
			'Message' => "Top 10 Category details"
		];
	 
	 }

	public function top_non_moving_product(Request $request)
	 { 
		 
		//$get_data=BankModel::find($id)
		$role=mobile_login_role_info($request->user_id);
	 
	 
		    $year_wise_filter=null;
			$mat_array=array();
			$year=null;
			$month=null;
			$pre_month=null;
			$pre_year=null;
			$material_group_sales=array();
			if($request->month){
				$month=$request->month;
			}else{
				$month=date('m');
	
			}
			if($request->year){
				$year=$request->year;
			}else{
				$year=date("Y");
			}
			if($request->year){

				if(!$request->month){
					$year_wise_filter=1;
				}
		   }
		   $material_wise_sales =DB::table("tbl_route_invoice_details as d")
		   ->leftJoin('tbl_route_invoice_header', 'd.header_id', '=', 'tbl_route_invoice_header.id') 
		   ->leftJoin('tbl_material_master', 'd.material_code', '=', 'tbl_material_master.id') 
		   ->select(DB::raw("SUM(d.net_amount) as net_total"),DB::raw("SUM(d.vat) as vat_total"),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id')
		   ->groupBy('d.material_code')
		   
			->where('tbl_route_invoice_header.is_counter','=','0');
			/* ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_details.created_at,'%Y-%m-%d'))"),[$form_daete,$to_date]); */
			if($month){

				if(!$year_wise_filter){

					$material_wise_sales->whereMonth('d.created_at', '=', $month);
					$pre_month=$month-1;
				}
			}
			if($year){
				$material_wise_sales->whereYear('d.created_at', '=', $year);
				 $pre_year=$year;
			}
   

			  if($role !== null && $role->is_route_access==1)
			  {
			    $material_wise_sales->WhereIn('tbl_route_invoice_header.warehouse_id', explode(",",$role->warehouse_id));
			  } 
		   $material_sales=$material_wise_sales->get();
 
		   if($month==1){
			$pre_month='12';
			$pre_year=$year-1;
			}else{
			
				$pre_year=$year;
			}

			 foreach($material_sales as $material){

				if(isset($material_sales))	 
				$sales = $material->net_total+ $material->vat_total;
			   else 
				 $sales = 0 ;

				$material_group_sales[$material->id]['total_qty']=(float)$sales;
				$material_group_sales[$material->id]['material']=$material->material_name;
				$material_group_sales[$material->id]['material_code']=$material->material_code;
				$material_group_sales[$material->id]['id']=$material->id;

			 }

	  $price = array_column($material_group_sales, 'total_qty');
	  array_multisort($price, SORT_ASC, $material_group_sales); 
	
	  $i=0;

		$final_result = new Collection();
		if($year_wise_filter){

			$pre_year=$pre_year-1;
			$pre_month=null;
		}
		foreach($material_group_sales as $key => $material_sales){
			if($i==10){
				break;
			}
			$previous_month=$this->previous_top_non_moving_product($pre_month,$pre_year,$material_sales['id']);
			$final_result->push((object) [
				"material_name" =>$material_sales['material'],
				"material_code" =>$material_sales['material_code'],
				"current_month_sale" => (isset($material_sales['total_qty']) && $material_sales['total_qty']>0 ? number_format($material_sales['total_qty']):'0'),
				"previous_month_sale" => (isset($previous_month) && $previous_month>0 ? number_format($previous_month):'0'),
			]);
			$i++;	
		}
		return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 Non moving product details");
	 }


	public function top_customer_sale(Request $request)
	 { 
	 
		 
		$role=mobile_login_role_info($request->user_id);
			$year=null;
			$month=null;
			$pre_month=null;
			$pre_year=null;
			$year_wise_filter=null;
			if($request->month){
				$month=$request->month;
			}else{
				$month=date('m');

			}
			if($request->year){
				$year=$request->year;
			}else{
				$year=date("Y");
			}
           if($request->year){

				if(!$request->month){
					$year_wise_filter=1;
				}
		   }
		   /* dd(); */
			$mat_array=array();
			$material_group_sales=array();
		    $material_wise_sales =DB::table("tbl_route_invoice_header as h")
				->leftJoin('tbl_customer', 'h.customer_name', '=', 'tbl_customer.id') 
				->leftJoin('tbl_region', 'h.region_id', '=', 'tbl_region.id') 
				->leftJoin('tbl_route', 'h.route_id', '=', 'tbl_route.id') 
				->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"),'tbl_customer.id', 'tbl_customer.customer_code','tbl_customer.customer_name as cust_name','tbl_region.region_code','tbl_region.region_name','tbl_route.route_code','tbl_route.route_name')
				->where('h.is_counter','=','0')
				->groupBy('h.customer_name');
				if($month)
				 {
					if(!$year_wise_filter){

						$material_wise_sales->whereMonth('h.created_at', '=', $month);
						$pre_month=$month-1;
					}
				
				 }
				if($year)
				 {
					$material_wise_sales->whereYear('h.created_at', '=', $year);
					$pre_year=$year;
		
				 }
				if(!empty($request->route))
				 {
					$material_wise_sales->whereIn('h.route_id',$request->route);
				 }
				 if($role !== null && $role->is_route_access==1)
				 {
				  $material_wise_sales->whereIn('h.warehouse_id',explode(",",$role->warehouse_id));
				 }
		      $material_sales=$material_wise_sales->get();
			   

			   if($month==1){
					$pre_month='12';
					$pre_year=$year-1;
				}else{
				
					$pre_year=$year;
				}

			 foreach($material_sales as $material)
			  {

					if(isset($material_sales))	 
					$sales = $material->total_invoice_value;
					else 
					$sales = 0 ;

					$material_group_sales[$material->id]['total_sale']=(float)$sales;
					$material_group_sales[$material->id]['customer_code']=$material->customer_code;
					$material_group_sales[$material->id]['customer_name']=$material->cust_name;
					$material_group_sales[$material->id]['region_code']=$material->region_code;
					$material_group_sales[$material->id]['region_name']=$material->region_name;
					$material_group_sales[$material->id]['route_code']=$material->route_code;
					$material_group_sales[$material->id]['route_name']=$material->route_name;
					$material_group_sales[$material->id]['id']=$material->id;

			  }

	 
		$price = array_column($material_group_sales, 'total_sale');
		array_multisort($price, SORT_DESC, $material_group_sales); 
		$i=0;
		if($year_wise_filter){

			$pre_year=$pre_year-1;
			$pre_month=null;
		}
		$final_result = new Collection();
		foreach($material_group_sales as $key => $material_sales)
		 {
			if($i==10)
			 {
				break;
			 }


			$previous_month=$this->previous_top_customer_sale($pre_month,$pre_year,$material_sales['id'],$request->route);
		
			$final_result->push((object) [
				"customer_code"        => $material_sales['customer_code'],
				"customer_name"        => $material_sales['customer_name'],
				"region_code"          => $material_sales['region_code'],
				"region_name"          => $material_sales['region_name'],
				"route_code"           => $material_sales['route_code'],
				"route_name"           => $material_sales['route_name'],
				"current_month_sale"   => (isset($material_sales['total_sale']) && $material_sales['total_sale']>0 ? number_format($material_sales['total_sale']):'0'),
				"previous_month_sale"  => (isset($previous_month) && $previous_month>0 ? number_format($previous_month):'0'),
			]);
			$i++;	
		 }

		return array('Result'=>$final_result, 'API_Status' => 1, 'Message' => "Top 10 Customer Sales details");

	 }

	public function list()
	{
		// $moving_price = DB::table('tbl_warehouse_stock')
		// ->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id') 
		// ->select('tbl_warehouse_stock.*','tbl_material_master.unit_price')
		// ->get();
		// foreach($moving_price as $updateprice){

		// 	$invenory_value=round($updateprice->unit_price*$updateprice->qty,2);
		// 	$moving_price = DB::table('tbl_warehouse_stock')->where('id',$updateprice->id)->update(['moving_average_price'=>$updateprice->unit_price,'inventory_value'=>$invenory_value]);
		// 	$invenory_value=0;

		// }     

		/* 		$customer= DB::table('tbl_route_delivery_header')
				->select('tbl_route_delivery_header.id','tbl_route_delivery_header.status','tbl_route_delivery_header.load_status') 
				->Where('load_status','=','Delivered')
				->get();

			foreach($customer as $cust){

				$ware_stocks= DB::table('tbl_temprary_delivery_stock')
				 ->select('tbl_temprary_delivery_stock.id')->where('delivery_id',$cust->id)->first();

				 if($ware_stocks!=''){

					DB::table('tbl_temprary_delivery_stock')->where('delivery_id',$cust->id)->delete();

				 }
			}
		 */
		/* 		$customer= DB::table('tbl_customer')
				->select('tbl_customer.*') 
				->WhereIn('route_id',[12,13])
				->get();

			foreach($customer as $cust){

				$ware_stocks= DB::table('tbl_route_visit_plan_details')
				 ->select('tbl_route_visit_plan_details.id')->where('customer_id',$cust->id)->first();

				 if(is_object($ware_stocks)){

					DB::table('tbl_route_visit_plan_details')->where('customer_id',$cust->id)->delete();

				 }


			} */


		$get_data = DB::table('tbl_bank')
			->leftJoin('tbl_country', 'tbl_bank.country_id', '=', 'tbl_country.id')
			->leftJoin('tbl_city', 'tbl_bank.city_id', '=', 'tbl_city.id')
			->select('tbl_bank.*', 'tbl_country.country_code', 'tbl_country.country_name', 'tbl_city.city_name', 'tbl_city.city_code')->orderBy('id', 'DESC')->get();

		return view('Master_Configuration.bank_list', compact('get_data'));
	}




	public function save(Request $request)
	{
		ini_set('memory_limit', '-1');
		//dd($request);
		$data = new BankModel;

		if ($request->updated_id) {
			$data = BankModel::find($request->updated_id);
			$data->bank_code = $request->bank_code;
			$data->bank_name = $request->bank_name;
			$data->address = $request->address;
			$data->country_id = $request->country;
			$data->city_id = $request->city;
			$data->bank_account_number = $request->bank_account_number;
			$data->branch = $request->branch;
			$data->company_id = Session::get('company_id');
			$data->updated_user = Session::get('user_id');
			$data->status = $request->status;
			$data->save();

			return redirect(route('bank_list'))->with('successMessage', 'Bank Updated Successfully');

		} else {

			$data->bank_code = $request->bank_code;
			$data->bank_name = $request->bank_name;
			$data->address = $request->address;
			$data->country_id = $request->country;
			$data->city_id = $request->city;
			$data->bank_account_number = $request->bank_account_number;
			$data->branch = $request->branch;
			$data->company_id = Session::get('company_id');
			$data->created_user = Session::get('user_id');
			$data->status = $request->status;
			$data->save();
			return redirect(route('bank_list'))->with('successMessage', 'Bank Added Successfully');
		}

	}

	public function get_country($id, $city_id)
	{
		$get_data = CityTypeModel::all()->sortByDesc('id')->where('country_id', '=', $id)->where('status', '=', 'active');
		?>
		<option value=""></option>
		<?php
		foreach ($get_data as $cityname) {
			?>
			<option value="<?php echo $cityname->id ?>" <?php if ($cityname->id == $city_id) {
				   echo "selected";
			   } ?>>
				<?php echo $cityname->city_code . " - " . $cityname->city_name ?></option>
		<?php
		}
	}

	public function update_load_status(Request $request)
	{

		$current = Carbon::now()->format('Y-m-d');
		if (!strcmp($request->status, "confirm")) {
			$stock_reserve = DB::table('tbl_stock_reserve')
				->where('header_id', $request->load_id)
				->get()->all();

			foreach ($stock_reserve as $key => $n) {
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
				if ($result->end_time != '') {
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

		$mediaFiles = $request->sign;
		$extension = $mediaFiles->getClientOriginalExtension();
		$media_ext = $mediaFiles->getClientOriginalName();
		$media_no_ext = pathinfo($media_ext, PATHINFO_FILENAME);
		$mFiles = 'singnature-' . time() . '.' . $extension;
		$mediaFiles->move(public_path() . '/images/salesmanload_sign/', $mFiles);
		//dd($mediaFiles); 
		$data = DB::table('tbl_route_salesmanload_header')
			->where('id', $request->load_id)
			->update([
				'status' => $request->status,
				'sign' => $mFiles
			]);

		if ($data) {
			return array('Result' => $trip_details, 'API_Status' => 1, 'Message' => "status updated ");
		} else {
			return array('Result' => [], 'API_Status' => 0, 'Message' => "Status Not updated");
		}
	}


}
