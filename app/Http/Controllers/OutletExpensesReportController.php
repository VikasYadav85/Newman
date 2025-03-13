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
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OutletExpensesReportExport;
use PDF;

class OutletExpensesReportController extends Controller
 {
    
	public function list(Request $request)
	{	 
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
		 
	  if($request->expense!='')
		{
			$where .= "AND expense.id = '".$request->expense."'";
		}
         
			 $expense=ExpenseTypeModel::all()->sortByDesc('id')->where('expense_category','=',2)->where('status','=','active') ;
			 $all_expense_type[]= 0;
			 foreach($expense as $key=> $reg){

               $all_expense_type[$key] = $reg->id; 
			   
	         } 
             
             $regId=implode(",",$all_expense_type);

			 $get_data = DB::select("SELECT riheader.*, 
			  expense.expense_code,expense.expense_name 
			  FROM tbl_outlet_expenses as riheader
			  LEFT JOIN tbl_expense_type as expense on riheader.expense_type=expense.id
			  WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC");	
	       
		return view('Report.outlet_expenses_list_report',compact('get_data','expense','regId'));  
	}
	 
public function get_return_expenses_report($expense_type,$fromdate,$todate)
 { 
	  
		   $final_data  		= array();  
		   $final_total  		= 0; 
		   $agent_name     		= array(); 
		   $agent_id     		= array();
		   
			$data1 = explode(',',$expense_type); 
		    $get_data1 = DB::table('tbl_expense_type')
		    ->select('tbl_expense_type.expense_code','tbl_expense_type.expense_name','tbl_expense_type.id') 
		    ->whereIn('tbl_expense_type.id',$data1)					
		    ->get();
		   
		 foreach($get_data1 as $key=> $expense_type)
		  {
		   $agent_name[$expense_type->id] = $expense_type->expense_name;
		   $agent_id[]=$expense_type->id; 
		  }
		  $role=login_role_info();
       
	 if($role->is_route_access==1)
	  {
		$get_sales_material_wise = DB::select("
		SELECT outletexpense.expense_date,outletexpense.expense_no,outletexpense.comment,outletexpense.expense_amount,outletexpense.created_at,expensestype.expense_name,user.first_name,user.last_name 
		FROM `tbl_outlet_expenses` as outletexpense 
		LEFT JOIN tbl_expense_type as expensestype on outletexpense.expense_type=expensestype.id
		LEFT JOIN tbl_user as user on outletexpense.created_user=user.id
	    WHERE outletexpense.warehouse_id in(".$role->warehouse_id.") AND date(outletexpense.created_at) >= '".$fromdate."' AND  date(outletexpense.created_at) <= '".$todate."' 
		AND expensestype.id in (".implode(',',$agent_id).")");
	  }else{
		$get_sales_material_wise = DB::select("
		SELECT outletexpense.expense_date,outletexpense.expense_no,outletexpense.comment,outletexpense.expense_amount,outletexpense.created_at,expensestype.expense_name,user.first_name,user.last_name 
		FROM `tbl_outlet_expenses` as outletexpense 
		LEFT JOIN tbl_expense_type as expensestype on outletexpense.expense_type=expensestype.id
		LEFT JOIN tbl_user as user on outletexpense.created_user=user.id
	    WHERE date(outletexpense.created_at) >= '".$fromdate."' 
		AND  date(outletexpense.created_at) <= '".$todate."' 
		AND expensestype.id in (".implode(',',$agent_id).")");
	  } 
		$count=count($get_sales_material_wise); 
	    foreach($get_sales_material_wise as $key=> $row) 
		 {
			$final_data['expense_date'][$key]  			= 	$row->expense_date;
			$final_data['expense_no'][$key]  			= 	$row->expense_no ;
			$final_data['comment'][$key]  				= 	$row->comment ;
		    $final_data['expense_amount'][$key]   		= 	$row->expense_amount;
		    $final_data['created_at'][$key]   			= 	$row->created_at;
		    $final_data['expense_name'][$key]   		= 	$row->expense_name;
		    $final_data['first_name'][$key]   			= 	$row->first_name.'-'.$row->last_name ;
			
		    $final_total					   			+= 	$row->expense_amount;
			 
		 }		
	  $html ="  
	  <div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	     <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead> 
			<tr> 
	  <th style='min-width:130px; text-align:left; ' class='text-justify tfont-weight-bold  text-left'>Expense Date</th>
      <th style='min-width:130px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Expense No</th> 
	  <th style='min-width:150px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Expense Type</th> 
	  <th style='min-width:140px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Expense Description</th>
	  <th style='min-width:130px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Expense Amount</th>
	  <th style='min-width:130px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Approve By</th>
	  <th style='min-width:160px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Approved Date</th>
	  <th style='min-width:120px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Status</th>
	 </tr>
		  </thead>  
		   <tbody>
			 ";
	  $count=count($get_sales_material_wise);	
	  if($count<1)
		{
		 $html .="<tr style='background-color: #fff;'><td id='no_data' colspan='5' style='color:red;'>No Data Found </td></tr>";
        }
	 else
		{
		$html .="</thead><tbody>";
		$total_alter_sales = array();
		$total_base_sales  = array();
		  foreach($final_data['expense_date'] as $item_id => $expensdate) 
		  {
			  
			  $payment_status1="Approved";
			  
		   $html .="<tr> 
           <td class='font-weight-bold  text-left'>".date("d M Y",strtotime($expensdate))."</td> 
           <td class='font-weight-bold  text-left'>".$final_data['expense_no'][$item_id]."</td> 
		   <td class='font-weight-bold  text-left'>".$final_data['expense_name'][$item_id]."</td>
           <td class='font-weight-bold  text-left'>".$final_data['comment'][$item_id]."</td> 
           <td class='font-weight-bold  text-right'>".number_format($final_data['expense_amount'][$item_id],2)."</td> 
		   <td class='font-weight-bold  text-left'>".$final_data['first_name'][$item_id]."</td> 
           <td class='font-weight-bold  text-left'> ".date("d M Y g:i A",strtotime($final_data['created_at'][$item_id]))."</td>  
           <td class='font-weight-bold  text-left'>".$payment_status1."</td>  
		   </tr>";  
             			 
		}  
         $html .="<tr>
			<th style='min-width: 130px; font-weight: bold;' class='font-weight: bold text-right' colspan='4'>Total</th>
			<th style='min-width: 130px; font-weight: bold;' class='font-weight: bold text-right'>".number_format($final_total,2)."</th></tr> 
			</tfoot> 
			</tbody>
			</table>";
			}  
			$html .="</table> ";
			$return['html'] = $html;
			echo json_encode($return);die; 
}			
	 
	  public function outlet_expenses_report_export(Request $request)
	   {
	    
        return Excel::download(new OutletExpensesReportExport($request->expense_type1,$request->fromdate1,$request->todate1), 'sales_invoice_report.xlsx');
    
	   }	  
	   
	  
 }
