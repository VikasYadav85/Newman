<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use App\Models\CurrencyTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;
use App\Models\RouteExchangeModel;
use App\Models\RouteModel;
use App\Exports\RouteExchangeExport; 
use Maatwebsite\Excel\Facades\Excel; 
use Session; 
use PDF; 
use Carbon\Carbon; 
use Yajra\Datatables\Datatables;    
  
class RouteExchangeController extends Controller
{
  public function list(Request $request)
	{ 
		$role=login_role_info();
       
		if($role->is_route_access==1)
		 {
			 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->route_id));
			 $warehouse=WarehouseModel::OrderByDesc('id')->where('status', '=', 'active')->whereNotIn('warehouse_type', [2])->WhereIn('id', explode(",",$role->warehouse_id))->get();
		 }
		else
		 {
			$route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		    $warehouse=WarehouseModel::OrderByDesc('id')->where('status', '=', 'active')->whereNotIn('warehouse_type', [2])->get();
		 }

			return view('Route_Transaction.route_exchange_list',compact('warehouse','route'));
	}
	
	 public function route_exchange_list_ajax(Request $request)
        {
			$role = login_role_info();
		 $current_date=date("Y-m-d");
		if ($request->ajax()) {
		 $get_data = DB::table('tbl_route_exchange_header as riheader')
		     ->leftJoin('tbl_route', 'riheader.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_warehouse', 'riheader.warehouse_id', '=', 'tbl_warehouse.id') 
			 ->leftJoin('tbl_salesman', 'riheader.salesman_id', '=', 'tbl_salesman.id')
			  ->leftJoin('tbl_customer', 'riheader.customer_id', '=', 'tbl_customer.id')

			  ->leftJoin('tbl_trip_code', 'riheader.trip_id', '=', 'tbl_trip_code.id')
			
			 ->select('riheader.created_at','riheader.*', 
			  'tbl_route.route_name','tbl_route.route_code','tbl_warehouse.warehouse_code',
			  'tbl_warehouse.warehouse_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name',
			   'tbl_customer.customer_name','tbl_trip_code.trip_code') 
			    ->orderBy('id', 'DESC');
			    
		  if(count($request->all()) < 1)
		   {
			$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
		   }	
		   
			if($request->get('fromdates') != ''){
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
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
					
                 $stock_requests[$key]['route_name']=$get_filters->route_name;
				  $stock_requests[$key]['exchange_date']= date("d M Y h:i A", strtotime($get_filters->created_at));
                  $stock_requests[$key]['trip_code']=$get_filters->trip_code;
                  $stock_requests[$key]['customer_name']=$get_filters->customer_name;
                 $stock_requests[$key]['salesman_name']=$get_filters->salesman_name;
                 $stock_requests[$key]['invoice_code']=$get_filters->invoice_code;
                 $stock_requests[$key]['return_code']    =$get_filters->return_code;
                 $stock_requests[$key]['amount']    = number_format($get_filters->amount,2);
                  $stock_requests[$key]['id']    =$get_filters->id;
				  
                 }
				  
			 	//  dd($get_filtered_datas);
			 	  //  dd($stock_requests);
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="route_exchange_view/' .$stock_requests['id'].  '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> 
				  <a class="dropdown-item" href="route_exchange_excel/' .$stock_requests['id'].  '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a>
				  <a class="dropdown-item" href="route_exchange_pdf/' .$stock_requests['id'].  '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>'
;
				  
  
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	
	/*  public function route_exchange_list_ajax(Request $request)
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
			
	  if($login_details['role']==1)
		{
			$where .= "AND riheader.route_id in ('".$login_details['route_id']."')";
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
                    AND riheader.invoice_code LIKE "%'.str_replace(' ', '%', $filterdata).'%" OR route.route_name LIKE "%'.str_replace(' ', '%', $filterdata).'%" OR customer.customer_name LIKE "%'.str_replace(' ', '%', $filterdata).'%"
                    OR warehouse.warehouse_name LIKE "%'.str_replace(' ', '%', $filterdata).'%"  OR salesman.salesman_name LIKE "%'.str_replace(' ', '%', $filterdata).'%"';
					
			 }
		$get_data = DB::select("SELECT riheader.*,
				customer.customer_name,salesman.salesman_name,warehouse.warehouse_name,route.route_name
				FROM tbl_route_exchange_header as riheader
				LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
				LEFT JOIN tbl_route as route on riheader.route_id=route.id
				LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
				LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
				WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC LIMIT ".$start." , ".$limit." ");
		
		
		 $responce="";
			
		    $data = '[ ';
  
			  foreach($get_data as $row){
 
				$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"route_name": "'. $row->route_name. '","customer_name":"'.ucfirst($row->customer_name) .'","salesman_name": "' .ucfirst($row->salesman_name) .'","invoice_code": "'.ucfirst($row->invoice_code) . '","return_code": "'.ucfirst($row->return_code) . '","amount": "'.ucfirst(number_format($row->amount,2)) . '","exchange_date": "'. date("d M Y", strtotime($row->exchange_date)). '"';

					$data .= '},';
					 
				  }
				  
				$data = substr($data, 0, -1);
         
			 
			 
			 if($login_details['role']==1)
		   {
			 $totalCount =  DB::table('tbl_route_exchange_header')->whereIn('route_id',$route)->count();
		   }else{
			   $totalCount =  DB::table('tbl_route_exchange_header')->count();
		   }
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				   
				echo $responce;	 
		
	
		
    } */
	
	
	
   public function view($id)
	{ 
		 $get_invoice_details ='';
		 $get_return_details ='';
			    $get_data =DB::table('tbl_route_exchange_header')->select('tbl_route_exchange_header.*',
					'tbl_customer.customer_name',
					'tbl_customer.customer_code',
					'tbl_salesman.salesman_code',
					'tbl_salesman.salesman_name',
					'tbl_warehouse.warehouse_code',
					'tbl_warehouse.warehouse_name',
					'tbl_route.route_name',
					'tbl_route.route_code')
					->leftJoin('tbl_customer', 'tbl_route_exchange_header.customer_id', '=', 'tbl_customer.id')
					->leftJoin('tbl_salesman', 'tbl_route_exchange_header.salesman_id', '=', 'tbl_salesman.id')
					->leftJoin('tbl_warehouse', 'tbl_route_exchange_header.warehouse_id', '=', 'tbl_warehouse.id')
					->leftJoin('tbl_route', 'tbl_route_exchange_header.route_id', '=', 'tbl_route.id')
					->where('tbl_route_exchange_header.id', $id)
					->first();
            
		        $return_id=DB::table('tbl_return_sales_header')
				    ->select('tbl_return_sales_header.id')
					->where('tbl_return_sales_header.return_number','=',$get_data->return_code)
					->first();	
			    if($return_id)
				{
				$get_return_details =DB::table('tbl_return_sales_details')->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')
					->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
					->leftJoin('tbl_reason_type', 'tbl_return_sales_details.resion', '=', 'tbl_reason_type.id')
					->where('tbl_return_sales_details.header_id', $return_id->id)
					->get();
				}
			    $invoice_id=DB::table('tbl_route_invoice_header')
				    ->select('tbl_route_invoice_header.id')
					->where('tbl_route_invoice_header.invoice_number','=', $get_data->invoice_code)
					->first();
				if($invoice_id)
				{
			     $get_invoice_details = DB::table('tbl_route_invoice_details')->select('tbl_route_invoice_details.*',
					'tbl_material_master.material_name',
					'tbl_material_master.material_code as mat_code',
					'tbl_unit_of_measurement.unit_notation')
					->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
					->where('tbl_route_invoice_details.header_id', $invoice_id->id)
					->get();
				}
				 
			return view('Route_Transaction.route_exchange_view',compact('get_data','get_return_details','get_invoice_details','invoice_id','return_id'));    
    }
	public function get_return_filter($id,$url_return)
       {
		 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);
		  ?>
			<option  value="">     </option>
			<?php  
			  foreach($route as $routename)   
				{ 
					?>
					<option <?php if($routename->id==$url_return) { echo "selected";} ?> value="<?php echo $routename->id ?>"  ><?php echo $routename->route_name ?></option>	
					<?php		
				 }				 
	    }
		
		public function routeexchangeexcelexport($id)  
	{
		 
      return Excel::download(new RouteExchangeExport($id), 'routeexchange.xlsx'); 
         
	}
		
		public function routeexchangepdfexport($id)  
	{
		 $get_data = DB::select("SELECT riheader.*,
				customer.customer_name,customer.contact_no,customer.address,customer.email,customer.tin_no,salesman.salesman_name,warehouse.warehouse_name,route.route_name
				FROM tbl_route_exchange_header as riheader
				LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
				LEFT JOIN tbl_route as route on riheader.route_id=route.id
				LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
				LEFT JOIN tbl_salesman as salesman on riheader.salesman_id=salesman.id 
				WHERE riheader.id=".$id."
				 ");
		 
		 $get_return_details =DB::select("SELECT riheader.*,
				material.material_name,material.material_code,uom.unit_notation,reason_type.reasion_type
				FROM tbl_route_exchange_return_details as riheader
				LEFT JOIN tbl_material_master as material on riheader.material_id=material.id
				LEFT JOIN tbl_unit_of_measurement as uom on riheader.uom_id=uom.id
				LEFT JOIN tbl_reason_type as reason_type on riheader.return_reason_id=reason_type.id
				WHERE riheader.header_id=".$id."
				 ");
		 
		 $pdf=PDF::loadView('export.pdf.route_exchange_pdf',compact('get_data','get_return_details'));
		 
		 
      return  $pdf->download('routeexchange.pdf'); 
	  
         
	}
		
		
		
		
}
