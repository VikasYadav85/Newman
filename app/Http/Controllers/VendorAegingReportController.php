<?php
namespace App\Http\Controllers;
use App\Models\PurchaseOutstandingModel;
use App\Models\SupplierModel;
use App\Models\SupplierTypeModel;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PDF; 
use App\Exports\VendorAegingReportExport;

class VendorAegingReportController extends Controller
 {
	 
   public function list(Request $request)
    {
		$supplier_type=SupplierTypeModel::where('status','=','active')->get();
		 
	    return view('Report.vendor_aeging_report',compact('supplier_type')); 
    }
	 
   public function get_supplier_aeging($vender_type)
   {
	        $supplier=SupplierModel::whereIn('supplier_type_id',explode(",",$vender_type))->get();
			 
			 ?> 
               <option value="<?php echo $supplier->pluck('id')->implode(',') ?>"> Select All</option>
               <?php
			   foreach($supplier as $supplier_data)
			    {
					?>
					
					<option value="<?php echo $supplier_data->id ?>"><?php echo $supplier_data->supplier_code .' -'. $supplier_data->supplier_name ?> </option>
					<?php  
				}
		  
   }
   public function get_report_vendor_aeging(Request $request)
    {
		 
		 $supplierIds = array_filter(explode(",", $request->vender_id));
		 $outstanding = PurchaseOutstandingModel::with('supplier:id,supplier_code,supplier_name')
		     ->selectRaw('supplier_id, SUM(invoice_amount) as invoice_amount')
             ->whereIn('supplier_id', $supplierIds)
			 ->groupBy('supplier_id')
			 ->get();
		 
		   $html="";
		   $html.="<table class='table table-bordered'>
		         <thead>
				  <tr>
				  <th>Vendor Code</th>
				  <th>Vendor Name</th>
				  <th>1-30 Days</th>
				  <th>31-60 Days</th>
				  <th>61-90 Days</th>
				  <th>Above 90 Days</th>
				  <th>Total</th>
				  </tr>
				 </thead><tbody>
		        ";
		    
			foreach ($outstanding as $record)
			 {
				$currentTotal = 0;
				$days31to60Total = 0;
				$days61to90Total = 0;
				$above90Total = 0;

				$today = Carbon::today();
                $last30Days =  Carbon::today()->subDays(29);
                $days31Ago  =  Carbon::today()->subDays(30);
                $days60Ago  =  Carbon::today()->subDays(59);
                $days61Ago  =  Carbon::today()->subDays(60);
				$days90Ago  =  Carbon::today()->subDays(89);
				$days91Ago  =  Carbon::today()->subDays(90);
 
				$sum30details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
					    ->where('supplier_id', $record->supplier_id)
						->whereBetween('created_at', [$last30Days, $today])
						->groupBy('supplier_id')->get();
					 
				$sum31details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
					 ->where('supplier_id', $record->supplier_id)
				     ->whereBetween('created_at', [$days60Ago, $days31Ago])
					 ->groupBy('supplier_id')
                     ->get(); 

				$sum61details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
					 ->where('supplier_id', $record->supplier_id)
					 ->whereBetween('created_at', [$days90Ago, $days61Ago])
					 ->groupBy('supplier_id')
					 ->get();

				$sum91details = PurchaseOutstandingModel::select(DB::raw('SUM(invoice_amount) as invoice_amount'))
					 ->where('supplier_id', $record->supplier_id)
					 ->whereDate('created_at','<=',$days91Ago)
					 ->groupBy('supplier_id')
					 ->get();
               
					foreach ($sum30details as $sum30details_data) {
						 
						$currentTotal += $sum30details_data->invoice_amount;
					}
					foreach ($sum31details as $sum31details_data) {
						 
						$days31to60Total += $sum31details_data->invoice_amount;
					}
					foreach ($sum61details as $sum61details_data) {
						 
						$days61to90Total += $sum61details_data->invoice_amount;
					}
					foreach ($sum91details as $sum91details_data) {
						 
						$above90Total += $sum91details_data->invoice_amount;
					}
                
				$html.="<tr>
						    <td style='text-align:left;'>".$record->supplier->supplier_code."</td>
							<td style='text-align:left;'>".$record->supplier->supplier_name."</td>
							<td style='text-align:right;'>".number_format($currentTotal,2)."</td>
							<td style='text-align:right;'>".number_format($days31to60Total,2)."</td>
							<td style='text-align:right;'>".number_format($days61to90Total,2)."</td>
							<td style='text-align:right;'>".number_format($above90Total,2)."</td>
							<td style='text-align:right;'>".number_format($record->invoice_amount,2)."</td>
				       </tr>";
			 }

			 $html.="</tbody></table>";
			 $table=['html'=>$html];
			 return response()->json($table);

	}
	 public function get_vendor_aeging_report_export(Request $request)
	  {
		return Excel::download(new VendorAegingReportExport($request->vendor_id1,$request->vender_type1), 'vendor_aging_report.xlsx');

	  }
  }
