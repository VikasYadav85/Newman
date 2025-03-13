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
use App\Exports\CustomerAegingReportExport;

class CustomerAegingReportController extends Controller
 {
	 
   public function list(Request $request)
    {
		$customer=CustomerModel::where('status','=','active')->get();
		 
	    return view('Report.customer_aeging_report',compact('customer')); 
    }
	 
   public function get_report_customer_aeging(Request $request)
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
			if($request->aeging=='1') 
			 {
				$html.="<table class='table table-bordered'>
				<thead>
				 <tr>
				 <th>Customer Code</th>
				 <th>Customer Name</th>
				 <th>1-30 Days</th>
				 <th>31-60 Days</th>
				 <th>61-90 Days</th>
				 <th>Above 90 Days</th>
				 <th>Total</th>
				 </tr>
				</thead><tbody>
			   ";
			 }
			elseif($request->aeging=='2')
			 {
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
			 }
			else
			{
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
			}
 
			foreach ($outstanding as $record)
			 {
				if($request->aeging=='1'){

					$currentTotal = 0;
					$days31to60Total = 0;
					$days61to90Total = 0;
					$above90Total = 0;
   
				$today      = Carbon::today();
                $last30Days =  Carbon::today()->subDays(29);
                $days31Ago  =  Carbon::today()->subDays(30);
                $days60Ago  =  Carbon::today()->subDays(59);
                $days61Ago  =  Carbon::today()->subDays(60);
				$days90Ago  =  Carbon::today()->subDays(89);
				$days91Ago  =  Carbon::today()->subDays(90);
 
				$sum30details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					    ->where('customer_id', $record->customer_id)
					    ->whereBetween('created_at', [$last30Days, $today])
						->groupBy('customer_id')->get();
					 
				$sum31details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
				     ->whereBetween('created_at', [$days60Ago, $days31Ago])
					 ->groupBy('customer_id')
                     ->get(); 

				$sum61details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereBetween('created_at', [$days90Ago, $days61Ago])
					 ->groupBy('customer_id')
					 ->get();

				$sum91details = OutstandingModel::select(DB::raw('SUM(total_invoice_amount) as total_invoice_amount'))
					 ->where('customer_id', $record->customer_id)
					 ->whereDate('created_at','<=',$days91Ago)
					 ->groupBy('customer_id')
					 ->get();
               
					foreach ($sum30details as $sum30details_data) {
						 
						$currentTotal += $sum30details_data->total_invoice_amount;
					}
					foreach ($sum31details as $sum31details_data) {
						 
						$days31to60Total += $sum31details_data->total_invoice_amount;
					}
					foreach ($sum61details as $sum61details_data) {
						 
						$days61to90Total += $sum61details_data->total_invoice_amount;
					}
					foreach ($sum91details as $sum91details_data) {
						 
						$above90Total += $sum91details_data->total_invoice_amount;
					}
                
				$html.="<tr>
						    <td style='text-align:left;'>".$record->customer->customer_code."</td>
							<td style='text-align:left;'>".$record->customer->customer_name."</td>
							<td style='text-align:right;'>".number_format($currentTotal,2)."</td>
							<td style='text-align:right;'>".number_format($days31to60Total,2)."</td>
							<td style='text-align:right;'>".number_format($days61to90Total,2)."</td>
							<td style='text-align:right;'>".number_format($above90Total,2)."</td>
							<td style='text-align:right;'>".number_format($record->total_invoice_amount,2)."</td>
				       </tr>";

				}
				elseif($request->aeging=='2')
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

				}else{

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
				
			 }

			 $html.="</tbody></table>";
			 $table=['html'=>$html];
			 return response()->json($table);

	}
	 public function get_customer_aeging_report_export(Request $request)
	  {
		 
		return Excel::download(new CustomerAegingReportExport($request->customer1,$request->aeging1), 'customer_aging_report.xlsx');

	  }
  }
