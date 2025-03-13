<?php
namespace App\Http\Controllers;
use App\Models\OutstandingModel;
use App\Models\CustomerModel;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PDF; 
use App\Exports\Aeging1to90ReportExportData;

class Aeging1to90ReportController extends Controller
 {
	    
   public function list(Request $request)
    {
		$customer=CustomerModel::where('status','=','active')->get();
		 
	    return view('Report.aeging1to90_report_list',compact('customer')); 
    }
	 
   public function get_report_aeging1to90_data(Request $request)
    {
		$customerIds = array_filter(explode(",", $request->customer));
		 $outstanding = OutstandingModel::with(['customer' => function($query) {
				$query->select('id', 'customer_name', 'customer_code');
			}])
			 ->selectRaw('customer_id, SUM(total_invoice_amount) as total_invoice_amount')
             ->whereIn('customer_id', $customerIds)
			 ->groupBy('customer_id')
			 ->get();
		 
		   $html="";
		   $html.="<table class='table table-bordered'>
		         <thead>
				  <tr>
				  <th>Customer Code</th>
				  <th>Customer Name</th>
				  <th>1-90 Days</th>
				  <th>91-180 Days</th>
				  <th>181-270 Days</th>
				  <th>271-360 Days</th>
				  <th>Above 360 Days</th>
				  <th>Total</th>
				  </tr>
				 </thead><tbody>
		        ";
		    
			foreach ($outstanding as $record)
			 {
				$currentTotal = 0;   
				$days91to180Total = 0;
				$days181to270Total = 0;
				$days271to360Total = 0;
				$above360Total = 0;

				$today = Carbon::today();
                $last89Days =  Carbon::today()->subDays(89);
                $days91Ago  =  Carbon::today()->subDays(90);
                $days180Ago  =  Carbon::today()->subDays(179);
                $days181Ago  =  Carbon::today()->subDays(180);
				$days270Ago  =  Carbon::today()->subDays(269);
				$days271Ago  =  Carbon::today()->subDays(270);
				$days360Ago  =  Carbon::today()->subDays(359);
				$days361Ago  =  Carbon::today()->subDays(360);
 
				$sum90details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					    ->where('customer_id', $record->customer_id)
					    ->whereBetween('created_at', [$last89Days, $today])
						->groupBy('customer_id')->get();
					 
				$sum91details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
				     ->whereBetween('created_at', [$days180Ago, $days91Ago])
					 ->groupBy('customer_id')
                     ->get(); 

				$sum181details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereBetween('created_at', [$days270Ago, $days181Ago])
					 ->groupBy('customer_id')
					 ->get();

				$sum271details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereBetween('created_at', [$days360Ago, $days271Ago])
					 ->groupBy('customer_id')
					 ->get();
				$sum361details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereDate('created_at','<=',$days361Ago)
					 ->groupBy('customer_id')
					 ->get();
               
					foreach ($sum90details as $sum90details_data) {
						 
						$currentTotal += $sum90details_data->total_invoice_amount;
					}
					foreach ($sum91details as $sum91details_data) {
						 
						$days91to180Total += $sum91details_data->total_invoice_amount;
					}
					foreach ($sum181details as $sum181details_data) {
						 
						$days181to270Total += $sum181details_data->total_invoice_amount;
					}
					foreach ($sum271details as $sum271details_data) {
						 
						$days271to360Total += $sum271details_data->total_invoice_amount;
					}
					foreach ($sum361details as $sum361details_data) {
						 
						$above360Total += $sum361details_data->total_invoice_amount;
					}
                
				$html.="<tr>
						    <td style='text-align:left;'>".$record->customer->customer_code."</td>
							<td style='text-align:left;'>".$record->customer->customer_name."</td>
							<td style='text-align:right;'>".number_format($currentTotal,2)."</td>
							<td style='text-align:right;'>".number_format($days91to180Total,2)."</td>
							<td style='text-align:right;'>".number_format($days181to270Total,2)."</td>
							<td style='text-align:right;'>".number_format($days271to360Total,2)."</td>
							<td style='text-align:right;'>".number_format($above360Total,2)."</td>
							<td style='text-align:right;'>".number_format($record->total_invoice_amount,2)."</td>
				       </tr>";
			 }

			 $html.="</tbody></table>";
			 $table=['html'=>$html];
			 return response()->json($table);

	}
	 public function get_aeging1to90_report_export_data(Request $request)
	  {
		return Excel::download(new Aeging1to90ReportExportData($request->customer1), 'aeging1to90_report_data.xlsx');

	  }
  }
