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
use App\Exports\AegingReportExportData;

class AegingReportController extends Controller
 {
	 
   public function list(Request $request)
    {
		$customer=CustomerModel::where('status','=','active')->get();
		 
	    return view('Report.aeging_report_list',compact('customer')); 
    }
	 
   public function get_report_aeging_data(Request $request)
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
				  <th>1-60 Days</th>
				  <th>61-120 Days</th>
				  <th>121-180 Days</th>
				  <th>Above 180 Days</th>
				  <th>Total</th>
				  </tr>
				 </thead><tbody>
		        ";
		    
			foreach ($outstanding as $record)
			 {
				$currentTotal = 0;   
				$days61to120Total = 0;
				$days121to180Total = 0;
				$above180Total = 0;

				$today = Carbon::today();
                $last60Days =  Carbon::today()->subDays(59);
                $days61Ago  =  Carbon::today()->subDays(60);
                $days120Ago  =  Carbon::today()->subDays(119);
                $days121Ago  =  Carbon::today()->subDays(120);
				$days180Ago  =  Carbon::today()->subDays(179);
				$days181Ago  =  Carbon::today()->subDays(180);
 
				$sum60details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					    ->where('customer_id', $record->customer_id)
					    ->whereBetween('created_at', [$last60Days, $today])
						->groupBy('customer_id')->get();
					 
				$sum61details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
				     ->whereBetween('created_at', [$days120Ago, $days61Ago])
					 ->groupBy('customer_id')
                     ->get(); 

				$sum121details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereBetween('created_at', [$days180Ago, $days121Ago])
					 ->groupBy('customer_id')
					 ->get();

				$sum181details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereDate('created_at','<=',$days181Ago)
					 ->groupBy('customer_id')
					 ->get();
               
					foreach ($sum60details as $sum60details_data) {
						 
						$currentTotal += $sum60details_data->total_invoice_amount;
					}
					foreach ($sum61details as $sum61details_data) {
						 
						$days61to120Total += $sum61details_data->total_invoice_amount;
					}
					foreach ($sum121details as $sum121details_data) {
						 
						$days121to180Total += $sum121details_data->total_invoice_amount;
					}
					foreach ($sum181details as $sum181details_data) {
						 
						$above180Total += $sum181details_data->total_invoice_amount;
					}
                
				$html.="<tr>
						    <td style='text-align:left;'>".$record->customer->customer_code."</td>
							<td style='text-align:left;'>".$record->customer->customer_name."</td>
							<td style='text-align:right;'>".number_format($currentTotal,2)."</td>
							<td style='text-align:right;'>".number_format($days61to120Total,2)."</td>
							<td style='text-align:right;'>".number_format($days121to180Total,2)."</td>
							<td style='text-align:right;'>".number_format($above180Total,2)."</td>
							<td style='text-align:right;'>".number_format($record->total_invoice_amount,2)."</td>
				       </tr>";
			 }

			 $html.="</tbody></table>";
			 $table=['html'=>$html];
			 return response()->json($table);

	}
	 public function get_aeging_report_export_data(Request $request)
	  {
		return Excel::download(new AegingReportExportData($request->customer1), 'aeging_report_data.xlsx');

	  }
  }
