<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ExpenseTypeModel;
use App\Exports\AdminExpensesReportExport;

use Illuminate\Http\Request;
use Carbon\Carbon;
class AdminExpensesReportController extends Controller
{
    //

    public function list()
    {
		$expense_type =ExpenseTypeModel::all()->sortByDesc('id')->where('expense_category', '=', 3)->where('status', '=', 'active');
 
		//storing id in data-value attribute 
		if(count($expense_type)>0){
		foreach($expense_type as $type){
			
			$all_type[] = $type->id;
		}

		$typeId=implode(",",$all_type);

		}else{

			$typeId = 0;
		}
		//end
 
       	return view('Report.admin_expenses_report_list',compact('expense_type','typeId'));  
   	}
 
   public function get_report($expense_type,$fromdate,$todate)
	{ 

		 
		$expense_date  = array();
		$expense_no     = array(); 
		$expense_code     = array(); 
        $expense_name = array();
        $comment = array();
        $expense_amount = array();
        $user_name = array();
        $agent_id = array();
        $date = array();
		$role=login_role_info();
		$current=Carbon::now();
		$current_date=date("Y-m-d");
		if($role->is_route_access==1)
		{
			$get_data1 = DB::select(" SELECT header.id, header.expense_date, header.expense_no, tbl_expense_type.expense_code, tbl_expense_type.expense_name,
			header.comment, header.expense_amount,user.user_name,header.created_at FROM `tbl_company_expenses` as header 
			LEFT JOIN tbl_expense_type on header.expense_type = tbl_expense_type.id 
			LEFT JOIN tbl_user as user on header.created_user = user.id
            WHERE header.warehouse_id in(".$role->warehouse_id.") AND date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.expense_type in (".$expense_type.")");
			
		}else{
			$result = DB::table('tbl_company_expenses as header')
				->select('header.id', 'header.expense_date', 'header.expense_no', 'tbl_expense_type.expense_code', 'tbl_expense_type.expense_name', 'header.comment', 'header.expense_amount', 'user.user_name', 'header.created_at')
				->leftJoin('tbl_expense_type', 'header.expense_type', '=', 'tbl_expense_type.id')
				->leftJoin('tbl_user as user', 'header.created_user', '=', 'user.id');
                 if ($fromdate) {
					$result->whereDate(DB::raw("STR_TO_DATE(header.created_at, '%Y-%m-%d')"), '>=', $fromdate);
				}

				if ($todate) {
					$result->whereDate(DB::raw("STR_TO_DATE(header.created_at, '%Y-%m-%d')"), '<=', $todate);
				}


			if ($expense_type)
			 {
				$result->whereIn('header.expense_type', explode(',',$expense_type));
			 }

			$get_data1 = $result->get();

        //   dd($result,explode(',',$expense_type));



		}
		  	foreach($get_data1 as $key=> $warehous)
			{
			
			  $expense_date[$warehous->id] =  date("d M Y g:i a",strtotime($warehous->expense_date));
			  $expense_no[$warehous->id] = $warehous->expense_no;
			  $expense_code[$warehous->id] = $warehous->expense_code;
			  $expense_name[$warehous->id] =  $warehous->expense_name;
			  $comment[$warehous->id] =  $warehous->comment;
			  $expense_amount[$warehous->id] =  $warehous->expense_amount;
			  $user_name[$warehous->id] =  $warehous->user_name;
			  $date[$warehous->id] =  $warehous->created_at;
              $agent_id[]=$warehous->id;
			} 
   
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	     <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			 
		  <tr>
		  <th style='min-width:130px; text-align:left;' class='text-left'>Expense Date</th>
		  <th style='min-width:130px; text-align:left;' class='text-left'>Expense No</th>
		  <th style='min-width:150px; text-align:left;' class='text-left'>Expense Type</th>
		  <th style='min-width:150px; text-align:left;' class='text-left'>Expense Description</th>
		  <th style='min-width:130px; text-align:right;' class='text-right'>Expense Amount</th>
		  <th style='min-width:130px; text-align:left;' class='text-left'>Approve By</th>
		  <th style='min-width:150px; text-align:left;' class='text-left'>Approved Date</th>
		  <th style='min-width:130px; text-align:left;' class='text-left'>Status</th>
	  </tr>
		  </thead>  
		   <tbody>
			 ";
			$i=8;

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
                   
                foreach($agent_id as $agent)
                {
                    
                        $html .= "<tr><td class='font-weight-bold  text-left'>".date("d M Y",strtotime($expense_date[$agent]))."</td>
                        <td class='font-weight-bold  text-left'>".$expense_no[$agent]."</td>
                        <td class='font-weight-bold  text-left'>".$expense_code[$agent]. '-' .$expense_name[$agent]."</td>
                        <td class='font-weight-bold  text-left'>".ucfirst($comment[$agent])."</td>
                        <td class='font-weight-bold  text-right'>".number_format($expense_amount[$agent],2)."</td> 
                        <td class='font-weight-bold  text-left'>".ucfirst($user_name[$agent])."</td>
                        <td class='font-weight-bold  text-left'>".date("d M Y g:i A",strtotime($date[$agent]))."</td>
                        <td class='font-weight-bold  text-left'>Approved</td>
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


 
    public function export(Request $request){
 
        return Excel::download(new AdminExpensesReportExport($request->fromdate1,$request->todate1,$request->expense1), 'admin_expenses_report.xlsx');
 
	}

}
