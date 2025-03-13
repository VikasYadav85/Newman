<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\SalesmanModel;
use App\Models\OutstandingModel;
use App\Models\RouteModel;
use App\Models\CustomerModel;
use App\Models\LoginDetailsModels;
use App\Models\CustomerTypeModel;
use Carbon\Carbon;
use App\Models\UserModel;
use Response; 
use Session;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;

class CompanyOutstandingController extends Controller
 {
   public function list(Request $request)
	{
	  
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{ 
		  $warehouseIds = explode(',', $role->warehouse_id);
		  $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
		  }else{
		  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();
		} 
		
		return view('Company_Transaction.company_outstanding_list',compact('warehouse'));
     }
	 
	 public function company_outstanding_list_ajax(Request $request)
     {
		 
		if ($request->ajax()) {
	   
		$role = login_role_info();
	    $where="";

	   if($request->customer!='')
		 {
		   $where .= "AND riheader.customer = '".$request->customer."'";
   		 }
					
	   if($request->warehouse!='')
		 {
			$where .= "AND riheader.warehouse = '".$request->warehouse."'";
		 } 
		 
		 if($role->is_route_access==1)
		 {			 
			 $where .= "AND riheader.warehouse in(".$role->warehouse_id.")";
			  
		 }
		  
		$customer=CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 3)->where('status', '=', 'active');
		 
		$distributor=CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 1)->where('status', '=', 'active');
		$distributor_customer=CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', 1)->where('route_id', '!=', '')->where('status', '=', 'active');
		 $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  
			 
		 $get_data = DB::select("SELECT riheader.*,
		        customer.customer_code,currency.currency_notation,customer.customer_name,
		        warehouse.warehouse_code,warehouse.warehouse_name
		        FROM tbl_company_outstanding as riheader
		        LEFT JOIN tbl_route_invoice_header on riheader.invoice_id=tbl_route_invoice_header.id
		        LEFT JOIN tbl_customer as customer on riheader.customer=customer.id
		        LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse=warehouse.id
				 LEFT JOIN tbl_currency_type as currency on tbl_route_invoice_header.currency_id=currency.id 
		        WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC"); 
		 
			  $outstanding=array();
			 	foreach($get_data as $key=>$get_filter){
					 
                 $outstanding[$key]['customer_name']=$get_filter->customer_name;
				 $outstanding[$key]['warehouse_code'] =$get_filter->warehouse_name;
				 $outstanding[$key]['invoice_number']=$get_filter->invoice_number;
                 $outstanding[$key]['invoice_total']=$get_filter->currency_notation .' '.number_format($get_filter->invoice_total,2);
                 $outstanding[$key]['invoice_paid']    = $get_filter->currency_notation .' '.number_format($get_filter->invoice_paid,2);
                 $outstanding[$key]['invoce_outstandig'] =  $get_filter->currency_notation .' '.number_format($get_filter->invoce_outstandig,2) ;
                 $outstanding[$key]['due_date'] =  date("d-m-Y", strtotime($get_filter->due_date));
                 $outstanding[$key]['id'] = $get_filter->id ; 
				}
				 
			  return Datatables::of($outstanding)
			  ->addColumn('action', function ($outstanding) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"></ul>  </div>';
				 
				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
			 
    	  }
	 	 
    }
	 
 
    public function get_warehousename_filter_outstaning($id,$warehouse_url)
     {
				
		$material =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')/* ->where('distributor', '=', $id) */->where('warehouse_type','=',1);  
		
			?>
			<option  value="">     </option>
			<?php
			  foreach($material as $material_name)
				{
					?>
					<option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>	
					<?php		
				}		//return response()->json($get_data);
	
     }		
	     public function order_manufacturer_warehouse($id)
	 {
				 
	    $warehouse_name =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=','0')->where('warehouse_type', '=','0')->where('status', '=', 'active');

		?>
		<option  value="">     </option>
		<?php
	    foreach($warehouse_name as $warehouse)
		  {
			?>
			<option value="<?php echo $warehouse->id ?>"  ><?php echo $warehouse->warehouse_code.' - '.$warehouse->warehouse_name  ?></option>	
		 	<?php		
		  }     
		 
		  //return response()->json($get_data);
		
	 }
	     public function order_get_warehouse($id)
	 {
				 
	    $warehouse_name =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=', $id)->where('warehouse_type', '=', 1)->where('status', '=', 'active');

		?>
		<option  value="">     </option>
		<?php
	    foreach($warehouse_name as $warehouse)
		  {
			?>
			<option value="<?php echo $warehouse->id ?>"  ><?php echo $warehouse->warehouse_code.' - '.$warehouse->warehouse_name  ?></option>	
		 	<?php		
		  } 
		
		  //return response()->json($get_data);
		
	 }
	
	 
	 
 }
