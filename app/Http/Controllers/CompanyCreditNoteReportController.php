<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\CustomerModel;
use App\Models\RouteModel;
 
use App\Models\CustomerTypeModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CompanyCreditNoteReportExport;

class CompanyCreditNoteReportController extends Controller
 {
   public function list()
    {		
		 
		$role=login_role_info();
		 
		$distribution_type =CustomerTypeModel::Where('id','!=', '1')->where('status', '=', 'active')->get();
		if($role->is_route_access==1)
		 { 
		  $warehouseIds = explode(',', $role->warehouse_id);
		  $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
		 }
		else
		 {
		  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();
		 }  
		//  dd($distribution_type);
		return view('Report.company_credit_notes_report_list',compact('distribution_type','warehouse'));  
    }
	 	
   
	    public function get_customer($customer_type)
	      {
			$distributor = explode(',',$customer_type);

		  if($customer_type){
	    // $routes =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('distibutor_id',$distributor);
		// //dd($distributor);
		//  $route_id=array();
		// foreach($routes as $route){
			
		// 	    $route_id[]=$route->id;
		// }
		// dd($route_id);
		$customer =CustomerModel::all()->sortByDesc('id')->whereIn('customer_type',$distributor)->where('status', '=', 'active'); 
        }else{
			
        $customer =CustomerModel::all()->sortByDesc('id')->whereIn('customer_type',$distributor)->where('route_id', '=',null)->where('status', '=', 'active');
         }
		 // dd($customer);
         //storing id in data-value attribute 
	   if(count($customer)>0){
		foreach($customer  as $cust){
			
			$all_customer[] = $cust->id;
		}
		$customerId=implode(",",$all_customer);
		}else{

			$customerId = 0;
		}
		//end
         ?>
	   <?php if(count($customer) > 1){ ?>
	  <option value="<?php echo $customer->pluck('id')->implode(','); ?>">Select All</option>
			 
		<?php } 
	   foreach($customer as $customer_name)
		 {
		   ?>
			 <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		  <?php		
		 }
	     //return response()->json($get_data);
	 }
	 
	 public function get_distributer($customer_type)
	{
		$role=login_role_info();
       
		if($role->is_route_access==1)    
		{	
	        $distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id));
		}else{

			$distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active');
		}
	   //dd($distributor);
	   //$distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active');
	     
		//storing id in data-value attribute 
			if(count($distributor)>0){
			foreach($distributor as $cust){
				
				$all_distributor[] = $cust->id;
			}
			$distributorId=implode(",",$all_distributor);
			}else{
	
				$distributorId = 0;
			}
		//end
	   	
		
		
		
		?>
		<option  value="">     </option>
		<?php if(count($distributor) > 1){ ?>
			<option  value="0" data-value="<?php echo $distributorId ?>">Select All</option>
		<?php } 
		foreach($distributor as $distributors)
		 {
			?>
			<option value="<?php echo $distributors->id ?>"  ><?php echo $distributors->customer_code.' - '.$distributors->customer_name  ?></option>	
			<?php		
		 }
	   
	   
	}
	 
	
	public function get_company_credit_notes_report($customer_type,$distributor,$customer,$fromdate,$todate)
	 {
		//dd($customer_type,$distributor,$customer,$fromdate,$todate);
	    $final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array(); 
		$order_number = array();
		$date = array();
		$customers = array();
		$total = array();
		$credit_date = array();
		$status = array();
		 if($customer_type== '2'){
			// $get_data1 = DB::select("SELECT header.id,header.company_credit_note_number, header.created_at,tbl_return_order_header.total_order_value,
			// tbl_customer.customer_name, tbl_customer.customer_code,
            // tbl_customer_type.customer_type_name, tbl_customer_type.customer_type_code, 
			// tbl_return_order_header.return_order_number,tbl_return_order_header.delevary_date as dates
			// FROM `tbl_company_credit_note_header` as header 
			// LEFT JOIN tbl_customer on header.customer = tbl_customer.id 
			// LEFT JOIN tbl_customer_type on header.customer_type = tbl_customer_type.id
			// LEFT JOIN tbl_return_order_header on header.return_order_d = tbl_return_order_header.id
			// WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."'  AND header.customer_type='2' ");

			$get_data1 = DB::table('tbl_company_credit_note_header as header')
    ->select('header.id', 'header.company_credit_note_number', 'header.created_at', 'tbl_return_order_header.total_order_value',
             'tbl_customer.customer_name', 'tbl_customer.customer_code',
             'tbl_customer_type.customer_type_name', 'tbl_customer_type.customer_type_code',
             'tbl_return_order_header.return_order_number', 'tbl_return_order_header.delevary_date as dates')
    ->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
    ->leftJoin('tbl_customer_type', 'header.customer_type', '=', 'tbl_customer_type.id')
    ->leftJoin('tbl_return_order_header', 'header.return_order_d', '=', 'tbl_return_order_header.id')
    ->whereDate('header.created_at', '>=', $fromdate)
    ->whereDate('header.created_at', '<=', $todate)
    ->where('header.customer_type', '=', 2)
    ->get();
    
		 }
		 else {
			// $get_data1 = DB::select("SELECT header.id,header.company_credit_note_number, header.created_at,tbl_return_order_header.total_order_value,
			// tbl_customer.customer_name, tbl_customer.customer_code,
            // tbl_customer_type.customer_type_name, tbl_customer_type.customer_type_code, 
			// tbl_return_order_header.return_order_number,tbl_return_order_header.delevary_date as dates
			// FROM `tbl_company_credit_note_header` as header 
			// LEFT JOIN tbl_customer on header.customer = tbl_customer.id 
			// LEFT JOIN tbl_customer_type on header.customer_type = tbl_customer_type.id
			// LEFT JOIN tbl_return_order_header on header.return_order_d = tbl_return_order_header.id
			// WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."'  AND header.customer_type='3' ");
			$get_data1 = DB::table('tbl_company_credit_note_header as header')
			->select('header.id', 'header.company_credit_note_number', 'header.created_at', 'tbl_return_order_header.total_order_value',
					 'tbl_customer.customer_name', 'tbl_customer.customer_code',
					 'tbl_customer_type.customer_type_name', 'tbl_customer_type.customer_type_code',
					 'tbl_return_order_header.return_order_number', 'tbl_return_order_header.delevary_date as dates')
			->leftJoin('tbl_customer', 'header.customer', '=', 'tbl_customer.id')
			->leftJoin('tbl_customer_type', 'header.customer_type', '=', 'tbl_customer_type.id')
			->leftJoin('tbl_return_order_header', 'header.return_order_d', '=', 'tbl_return_order_header.id')
			->whereDate('header.created_at', '>=', $fromdate)
			->whereDate('header.created_at', '<=', $todate)
			->whereIn('header.customer_type', explode(',', $customer_type))
		
			->get();
		 }
		  	foreach($get_data1 as $key=> $warehous)
			{ 
			
			  $order_number[$warehous->id] = $warehous->return_order_number;
			  $date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->dates));
			  $customers[$warehous->id] = number_format($warehous->total_order_value,2);
			  $total[$warehous->id] = $warehous->company_credit_note_number;
			  $credit_date[$warehous->id] = date("d M Y g:i A",strtotime($warehous->created_at));
			  $status[$warehous->id] = $warehous->id;
              $agent_id[]=$warehous->id;
			} 
   
			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style=' color: white; background-color: #00000f;'>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-left'>Return No.</th>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-left'>Return Date</th>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-right'>Return Value</th>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-left'>Credit Note</th>
			<th style='width:17%;' class='text-justify tfont-weight-bold  text-left'>Create Note Date</th>
			<th style='width:25%;' class='text-justify tfont-weight-bold  text-left'>Status</th></tr>";
			$i=5;

			$count=count($get_data1);	
			if($count<1)
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
			$total_base_sales  = array();
				// dd($agent_id);
			foreach($agent_id as $agent)
			{
				
					$html .= "<tr><td class='font-weight-bold  text-left'>".$order_number[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$date[$agent]."</td>
					<td class='font-weight-bold  text-right'>".$customers[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$total[$agent]."</td>
					<td class='font-weight-bold  text-left'>".$credit_date[$agent]."</td>
					<td class='font-weight-bold  text-left'>".($status[$agent]== 'id' ? 'pending':'Approved')."</td>
					   
					</tr>";

			}
		  
			}
			$html .="</tr> 
			</tfoot> 
			</tbody>
				</table>";
			$return['html'] = $html;
			echo json_encode($return);die;  
   	 	 	
	  } 
			
	  
	public function get_company_credit_notes_reportxls(Request $request)
	 {
		 //dd($request);
          return Excel::download(new CompanyCreditNoteReportExport($request->customer_type11,$request->customer1,$request->fromdate1,$request->todate1), 'credit_notes_report.xlsx'); 
	  }
 }
