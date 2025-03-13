<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

use App\Exports\MonthlyExpenseReportExport;

use Illuminate\Http\Request;

class MonthlyExpenseReportController extends Controller
{
    
    public function list()
    {		 
		
       return view('Report.monthly_expense_report_list');  
    }
 




	
   public function get_monthly_expense_year_report($year)
	{ 
		   
		   $currentYear = date('Y');

			$query =  DB::table('tbl_route_expenses as riheader')
				->select(
					DB::raw('YEAR(riheader.created_at) year, MONTHNAME(riheader.created_at) month'),
					DB::raw("(SUM(riheader.expense_amount)) as count"),'expense.expense_name')
				->leftJoin('tbl_route as route', 'riheader.route_id', '=', 'route.id')
				->leftJoin('tbl_expense_type as expense', 'riheader.expense_type', '=', 'expense.id')
				->leftJoin('tbl_warehouse as warehouse', 'riheader.warehouse_id', '=', 'warehouse.id')
				->leftJoin('tbl_salesman as salesman', 'riheader.salesman_name', '=', 'salesman.id')
				->leftJoin('tbl_currency_type as currency', 'riheader.currency', '=', 'currency.id');
  
			if($year)
			 {
				$query->whereYear('riheader.created_at', $year);
			 }

			$get_data = $query->groupBy('expense_type')->get();
        
		$month = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

			$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
				<tr style='height: 56px;color: white; background-color: #00000f;'>
					<th style='width: 6%;' class='text-justify font-weight-bold text-center'> S. No</th>
					<th style='width:18%;' class='text-justify font-weight-bold text-center'> Expense Type</th>";

			foreach ($month as $monthName) {
				$html .= "<th class='font-weight-bold text-left'>" . $monthName . "</th>";
			}

			$html .= "</tr></thead><tbody>";

			$i = count($month) + 2; // Adjust the colspan based on the number of months + 2 for S. No and Expense Type
		
			if ($get_data->isEmpty()) {
				$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='" . $i . "' style='color:red;'>No Data Found </td></tr>";
			} else {
				$sn = 1;

				foreach ($get_data as $get_datas) {
					$html .= "<tr>
						<td class='font-weight-bold text-left'>" . $sn . "</td>
						<td class='font-weight-bold text-left'>" . $get_datas->expense_name . "</td>";

					$counts = [];
					foreach ($get_data as $monthly_data) {
						if ($monthly_data->expense_name == $get_datas->expense_name) {
							$counts[$monthly_data->month] = $monthly_data->count;
						}
					}

					foreach ($month as $monthName) {
						$count = isset($counts[$monthName]) ? $counts[$monthName] : 0;
						$html .= "<td class='font-weight-bold text-left'>" .number_format($count,2). "</td>";
					}

					$html .= "</tr>";
					$sn++;
				}
			}

			$html .= "</tbody></table>";
			$return['html'] = $html;
			echo json_encode($return);die;  


    }




    public function export(Request $request){


        return Excel::download(new MonthlyExpenseReportExport($request->year), 'monthly_expenses_report.xlsx');

		
	}
public function get_report()
{
	$final_data  = array();
		$agent_name     = array(); 
		$agent_id     = array(); 
        $expenses = array();
        $get_data1 = array();

		// $order_number = array();
		// $date = array();
		// $customers = array();
		// $total = array();
		// $status = array();


     
			// $get_data1 = DB::select("SELECT header.id,header.total_order_value, header.status, header.company_order_number, header.created_at, header.net_total_amount,
			// header.is_deliver, tbl_customer.customer_name, tbl_customer.customer_code,

			// tbl_customer_type.customer_type_name, tbl_customer_type.customer_type_code, 
			// tbl_currency_type.currency_notation	FROM `tbl_company_order_header` as header 
			// LEFT JOIN tbl_customer on header.customer_id = tbl_customer.id 
			// LEFT JOIN tbl_customer_type on header.distribution_type_id = tbl_customer_type.id
			// LEFT JOIN tbl_currency_type on header.currency_id = tbl_currency_type.id
			// WHERE date(header.created_at) >= '".$fromdate."' AND  date(header.created_at) <= '".$todate."' AND header.customer_id in (".$customer.")");
			
			

		  	// foreach($get_data1 as $key=> $warehous)
			// {
			
			//   $order_number[$warehous->id] = $warehous->company_order_number;
			//   $date[$warehous->id] = date("d M Y g:i a",strtotime($warehous->created_at));
			//   $customers[$warehous->id] = $warehous->customer_code .' - '. ucfirst($warehous->customer_name);
			//   $total[$warehous->id] =  $warehous->total_order_value;
			//   $status[$warehous->id] = $warehous->status;

			//   $agent_id[]=$warehous->id;
			// } 


			
// dd($get_data);
}



}
