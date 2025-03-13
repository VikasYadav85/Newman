<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExpensesByRouteReportExport;

class ExpenseByRouteController extends Controller 
{
    public function list() 
	{		
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$region =WarehouseModel::where('warehouse_type','=','1')->orderByDesc('id')->where('status', '=', 'active')->whereIn('id',explode(",",$role->warehouse_id))->get();
			 
		}
		else{
			$region =WarehouseModel::where('warehouse_type','=','1')->orderByDesc('id')->where('status', '=', 'active')->get();
		}
		$regId='';
		if(count($region)>0){
		 foreach($region as $key=> $reg){

            $all_region[$key] = $reg->id; 
		   }
           $regId=implode(",",$all_region);
		}else{
			$regId='';
		}
		return view('Report.expense_by_route_list_report' ,compact('regId','region' ) );  
	}
	
	
	// This Function For Get The Route By Warehouse
	   public function get_route_data_by_warehouse($id) 
	{
		//dd($id);
	    $data = explode(',',$id); 
		//dd($data);  
        $salesman =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('warehouse_id',$data);
		 //dd($salesman);
		if(count($salesman)>0){
			
			foreach($salesman as $salesmane){
				
				$all_salesman[] = $salesmane->id;
			}
			$salesmanId=implode(",",$all_salesman);
		}else{ 
			$salesmanId = 0;
		} 
		//dd($salesmanId);
		?>
		<option  value="">     </option>
		<?php if(count($salesman) > 0){ ?>
			<option  value="0" data-value="<?php echo $salesmanId ?>">Select All</option>
		<?php } 
		foreach($salesman as $salesman_namee)
		  {
			?>
			  <option value="<?php echo $salesman_namee->id ?>"  ><?php echo $salesman_namee->route_code.' - '.$salesman_namee->route_name  ?></option>	
		    <?php  	   	
		  }
	 }
	     
 public function get_expenses_by_route_report($warehouse,$route,$fromdate,$todate)
  {
		  
		   $agent_id  = array();
		  $final_total = 0;
		  $final_total_car = 0;
		  $final_total_air = 0;
		  $final_total_etc = 0;
		  $final_data  = array();
			   
		  $get_data= DB::select("
		  SELECT  h.*,tbl_expense_type.expense_name
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		  WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.route_id in (".$route.") AND h.warehouse_id  in (".$warehouse.")");

		  $get_data_car= DB::select("
		  SELECT  h.*,tbl_expense_type.expense_name
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		  where date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.expense_type = '8'
		  AND h.route_id in (".$route.") AND h.warehouse_id in (".$warehouse.")") ;

		  $get_data_air= DB::select("
		  SELECT  h.*,tbl_expense_type.expense_name
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		  where date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.expense_type = '11' AND h.route_id in (".$route.") AND h.warehouse_id in (".$warehouse.")");

		  $get_data_etc= DB::select(" 
		  SELECT  h.*,tbl_expense_type.expense_name
		  FROM `tbl_route_expenses` as h
		  LEFT JOIN `tbl_expense_type` ON h.expense_type = tbl_expense_type.id
		  where date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.expense_type != '11' AND h.expense_type != '8'
		  AND h.route_id in (".$route.") AND h.warehouse_id in (".$warehouse.")") ;
		   
			 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	     <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead> 
			<tr> 
			  <th style='min-width:130px; text-align:left;' class='text-left'>Expense No</th>
			  <th style='min-width:140px; text-align:left;' class='text-left'>Expense Date</th>
			  <th style='min-width:140px; text-align:left;' class='text-left'>Description</th> 
			  <th style='min-width:140px; text-align:right;' class='text-right'>Car Parking</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Airtime</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Mobile Data</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Facilitation</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>ETC</th>  
			</tr>
		  </thead>  
		   <tbody>";
			$i=5;
		  
		   $count=count($get_data);	 
		  
		 if($count<1)
		 	{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		 	}
		 else  
		 	{
			$html .= "</thead>
			<tbody>";
		 	$total_base_sales  = array(); 
				  //dd($agent_id);
				  foreach($get_data_car as $key => $route) {
				  $final_total  += $route->expense_amount;
				  }
				  foreach($get_data_air as $key => $route) {
				  $final_total_air  += $route->expense_amount;
				  }
				  foreach($get_data_etc as $key => $route) {
				  $final_total_etc  += $route->expense_amount;
				  }
				  
				  
				  
			foreach($get_data as $key => $route) 
			 //dd($r_names);
			{    
			
			
					$html .= "<tr><td class='font-weight-bold  text-left'>".$route->expense_no."</td>
					<td class='font-weight-bold  text-left'>".date("d M Y",strtotime($route->expense_date))."</td>
					<td class='font-weight-bold  text-left'>".ucfirst($route->comment)."</td>";   
					 
					$route->expense_type==8 ? $html .= "<td class='font-weight-bold  text-right'>".number_format($route->expense_amount,2)."</td>"
					:$html .= "<td class='font-weight-bold  text-right'>0.00</td>";
					
					$route->expense_type==11 ? $html .= "<td class='font-weight-bold  text-right'>".number_format($route->expense_amount,2)."</td>"
					
					  
					:$html .= "<td class='font-weight-bold  text-right'>0.00</td>";  
					$route->expense_type== '' ? $html .= "<td class='font-weight-bold  text-right'>".number_format($route->expense_amount,2)."</td>"
					:$html .= "<td class='font-weight-bold  text-right'>0.00</td> ";

					$route->expense_type== '' ? $html .= "<td class='font-weight-bold  text-right'>".number_format($route->expense_amount,2)."</td>"
					:$html .= "<td class='font-weight-bold  text-right'>0.00</td> ";
					 
					$route->expense_type != 8 && $route->expense_type != 11 ? $html .= "<td class='font-weight-bold  text-right'>".number_format($route->expense_amount,2)."</td>"
					:$html .= "<td class='font-weight-bold  text-right'>0.00</td>   
					 
				   </tr>";   
			}  
			 
			$html .="<tr>
			<th style='min-width: 120px; font-weight: bold;' class='font-weight:bold text-right' colspan='3'>Total</th>
			<th style='min-width: 120px; font-weight: bold;' class='font-weight:bold text-right'  >".number_format($final_total,2)."</th>  
			<th style='min-width: 120px; font-weight: bold;' class='font-weight:bold text-right'  >".number_format($final_total_air,2)."</th>   
			<th style='min-width: 120px; font-weight: bold;' class='font-weight:bold text-right'  >0.00</th>   
			<th style='min-width: 120px; font-weight: bold;' class='font-weight:bold text-right'  >0.00</th>   
			<th style='min-width: 120px; font-weight: bold;' class='font-weight:bold text-right'  colspan='4'>".number_format($final_total_etc,2)."</th></tr>  
			
			</tfoot> 
			</tbody> 
				</table>";
				}
			$return['html'] = $html;
			echo json_encode($return);die;      
		  } 
		   // function ending 
		 
		public function expense_by_route_list_report_export(Request $request){   
		 //dd($request);
        return Excel::download(new ExpensesByRouteReportExport($request->fromdate1,$request->todate1,$request->warehouse1,$request->route1), 'expenses_by_route_report.xlsx');  
 
	} 
	
}