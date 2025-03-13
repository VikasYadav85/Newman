<?php
namespace App\Http\Controllers;
use App\Models\PurchaseOrderModel;
use App\Models\GoodReceiptNoteModel;
use App\Models\TypeModel;
use App\Models\MaterialMasterModel;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PDF; 
use App\Exports\PurchaseReportExport;

class PurchaseReportController extends Controller
 {
	 
   public function list(Request $request)
    {
		$customer=TypeModel::where('status','=','active')->whereIn('id',[2,12])->get();
		 
	    return view('Report.purchase_report',compact('customer')); 
    }
	 
	public function get_report_material_data($material_type)
	{
			 $supplier=MaterialMasterModel::where('material_types_id',$material_type)->orderBy('material_name','asc')->get();
			  
			  ?> 
				<option value="<?php echo $supplier->pluck('id')->implode(',') ?>"> Select All</option>
				<?php
				foreach($supplier as $supplier_data)
				 {
					 ?>
					 
					 <option value="<?php echo $supplier_data->id ?>"><?php echo $supplier_data->material_code .' -'. $supplier_data->material_name ?> </option>
					 <?php  
				 }
		   
	}

   public function get_report_purchase_data(Request $request)
    {
		  
		    $query = DB::table('tbl_purchase_order_header as header')
				->select(DB::raw('SUM(tbl_good_receipt_note_details.quantity) as quantity'),DB::raw('SUM(tbl_good_receipt_note_details.moving_average_price) as moving_average_price'),DB::raw('SUM(tbl_good_receipt_note_details.unite_price) as unite_price'),'tbl_material_master.material_code','tbl_material_master.material_name')
				->leftJoin('tbl_good_receipt_note_header', 'header.id', '=', 'tbl_good_receipt_note_header.purchase_order_id')
				->leftJoin('tbl_good_receipt_note_details', 'tbl_good_receipt_note_header.id', '=', 'tbl_good_receipt_note_details.header_id')
				->leftJoin('tbl_material_master', 'tbl_good_receipt_note_details.material_id', '=', 'tbl_material_master.id')
				->whereBetween('header.created_at', [$request->from_date, $request->to_date]);
 
				if ($request->from_date) {
					$query->whereDate('header.created_at', '>=', $request->from_date);
				}

				if ($request->to_date) {
					$query->whereDate('header.created_at', '<=', $request->to_date);
				}

				if ($request->material_id) {
					$query->whereIn('tbl_good_receipt_note_details.material_id', explode(",", $request->material_id));
				}

				$purchase = $query->groupBy('tbl_good_receipt_note_details.material_id')->get();
            
		   $html="";
		   $html.="<table class='table table-bordered'>
		         <thead>
				  <tr>
				  <th>Material Name</th>
				  <th>Unit</th>
				  <th>Purchase Price</th>
				  <th>Total Qty</th>
				  <th>Total Purchase</th>
				  </tr>
				 </thead><tbody>
		        ";
				$total_amount=0;
				$total_purchase=0;
		  
			foreach ($purchase as $record)
			 {
				$total_purchase=$record->quantity * $record->moving_average_price; 
				$html.="<tr>
						    <td style='text-align:left;'>".$record->material_code .'-'. $record->material_name."</td>
							<td style='text-align:left;'>".$record->unite_price."</td>
							<td style='text-align:right;'>".number_format($record->moving_average_price,2)."</td>
							<td style='text-align:right;'>".number_format($record->quantity,2)."</td>
							<td style='text-align:right;'>".number_format($total_purchase,2)."</td>
							 
				       </tr>";

					   $total_amount+=$total_purchase;
			 }

			 $html.="<tr>
						<th style='text-align:right;' colspan='4'>Total Amount</th>
						<td style='text-align:right;'>".number_format($total_amount,2)."</td>
					 </tr>";
		    
			 $html.="</tbody></table>";
			 $table=['html'=>$html];
			 return response()->json($table);

	}
	 public function get_purchase_report_export(Request $request)
	  {
		return Excel::download(new PurchaseReportExport($request->material_id1,$request->from_date1,$request->to_date1), 'purchase_report.xlsx');

	  }
  }
