<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\SalesmanModel;
use App\Models\OutstandingModel;
use App\Models\LoginDetailsModels;
use App\Models\CustomerModel;

use App\Models\RouteModel;
use Carbon\Carbon;
use App\Models\UserModel;
use Response; 
use Session;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;

class OutstandingController extends Controller
 {
   public function outstanding_view(Request $request)
	{ 
		 
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$customer =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type', [0,2])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
			 $salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}
		else{
			$customer =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', '1');
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$warehouse=WarehouseModel::OrderByDesc('id')->whereNotIn('warehouse_type', [0,2])->where('status', '=', 'active')->get();
			$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		}
           
		return view('Route_Transaction.outstanding_list',compact('warehouse','salesman','route','customer'));
		
	 }
	 
	   public function outstanding_list_ajax(Request $request)
    {
		$role = login_role_info();
		 $current_date=date("Y-m-d");
		if ($request->ajax()) {
		 $get_data = DB::table('tbl_outstanding_details as outstanding_header')
		     ->leftJoin('tbl_route', 'outstanding_header.route_id', '=', 'tbl_route.id')
			  ->leftJoin('tbl_customer', 'outstanding_header.customer_id', '=', 'tbl_customer.id')
			 ->leftJoin('tbl_warehouse', 'outstanding_header.warehouse_id', '=', 'tbl_warehouse.id') 
			 ->leftJoin('tbl_salesman', 'outstanding_header.salesman_id', '=', 'tbl_salesman.id')
			  ->leftJoin('tbl_route_invoice_header', 'outstanding_header.invoice_id', '=', 'tbl_route_invoice_header.id')
			 ->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
			 ->leftJoin('tbl_trip_code', 'outstanding_header.trip_id', '=', 'tbl_trip_code.id')
			 
			 ->select('outstanding_header.amount_outsatnding','outstanding_header.amount_paid',
			 'outstanding_header.created_at',
			 'outstanding_header.due_date',
			 'outstanding_header.total_invoice_amount',
			 'outstanding_header.id', 
			  'tbl_route.route_name',
			  'tbl_warehouse.warehouse_name','tbl_salesman.salesman_name',
			  'tbl_currency_type.currency_notation','tbl_customer.customer_name',
			  'tbl_route_invoice_header.invoice_number','tbl_trip_code.trip_code') 
			   
			   ->orderBy('id', 'DESC');
			   
			  if(count($request->all()) < 1)
				{
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(outstanding_header.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
				}
				if($request->get('fromdates') != ''){
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(outstanding_header.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
							}
               if($request->get('warehouse') != ''){
                   $get_data->where('outstanding_header.warehouse_id' ,$request->get('warehouse'));
               }
               if($request->get('route') != ''){

                 $get_data->where('outstanding_header.route_id' ,$request->get('route'));

		    	} 
				if($request->get('salesman') != ''){
                   $get_data->where('outstanding_header.salesman_id' ,$request->get('salesman'));
               }
			   if($request->get('customer') != ''){
				$get_data->where('outstanding_header.customer_id' ,$request->get('customer'));
			}


			   if($role->is_route_access==1)
				{
					
					$get_data->whereIn('outstanding_header.warehouse_id' ,explode(",",$role->warehouse_id));
				}
              	 
			   $get_filtered_datas=$get_data->get()->all();
			 
			  //  dd($get_filtered_datas);
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
					
                 $stock_requests[$key]['customer_name']=$get_filters->customer_name;
				  $stock_requests[$key]['due_date']= date("d-m-Y", strtotime($get_filters->due_date));
                  $stock_requests[$key]['trip_code']=$get_filters->trip_code;
                  $stock_requests[$key]['route_name']=$get_filters->route_name;
                 $stock_requests[$key]['invoice_number']=$get_filters->invoice_number;
                 $stock_requests[$key]['total_invoice_amount']= $get_filters->currency_notation .' '. number_format($get_filters->total_invoice_amount,2);
                 $stock_requests[$key]['amount_paid']    = $get_filters->currency_notation .' '. number_format($get_filters->amount_paid,2);
                 $stock_requests[$key]['amount_outsatnding']    = $get_filters->currency_notation .' '. number_format($get_filters->amount_outsatnding,2);
                  $stock_requests[$key]['id']    =$get_filters->id;
				  
                 }
				 
				 
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button =   '<div class="dropdown">     </div>'
; 
  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	  
    public function get_routename_filter($id,$url_route)
     {		
		$route =RouteModel::all()->sortByDesc('id')->where('warehouse_name', '=', $id)->where('status', '=', 'active');	
		?>
		<option  value="">     </option>
		<?php
	    foreach($route as $route_name)
		  {
			?>
			<option <?php if($route_name->id==$url_route) { echo "selected";} ?> value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name ?></option>	
			<?php		
		  }		
			  	 //return response()->json($get_data);		
      }	   
     public function get_salesman_filter($id,$url_salesman)
      {	

		$salesman =SalesmanModel::all()->sortByDesc('id')->where('route_id', '=', $id)->where('status', '=', 'active');
			
		?>
		<option  value="">     </option>
		<?php
	 
	    foreach($salesman as $salesmanname)
		  {
			?>
			 <option <?php if($salesmanname->id==$url_salesman) { echo "selected";} ?> value="<?php echo $salesmanname->id ?>"  ><?php echo $salesmanname->salesman_code.' - '.$salesmanname->salesman_name ?></option>
			<?php		
		 }		
		 //return response()->json($get_data);		
      }	   

	  public function get_outlet_customer_filter($id,$url_customer)
      {	

	     $customer =CustomerModel::all()->sortByDesc('id')->where('route_id', '=', $id)->where('status', '=', 'active');
		?>
		<option  value="">     </option>
		<?php
	 
	    foreach($customer as $customername)
		  {
			?>
			 <option <?php if($customername->id==$url_customer) { echo "selected";} ?> value="<?php echo $customername->id ?>"  ><?php echo $customername->customer_code.' - '.$customername->customer_name ?></option>
			<?php		
		 }		
		 //return response()->json($get_data);		
      }	   
			
 }
