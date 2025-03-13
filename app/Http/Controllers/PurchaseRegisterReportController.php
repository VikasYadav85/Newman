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
use App\Exports\PurchaseRegisterReportExport;

class PurchaseRegisterReportController extends Controller
 {
	 
   public function list(Request $request)
    {
		$purchase=DB::table('tbl_purchase_order_header as header')->select('header.purchase_order_number','header.id')->get();
		 
	    return view('Report.purchase_register_report',compact('purchase')); 
    }
	  
   public function get_report_purchase_register_data(Request $request)
    {
		  
		    $query = DB::table('tbl_purchase_order_header as header')
				->select('header.id','header.purchase_order_number','header.created_at','tbl_supplier_type.supplier_type_name','tbl_supplier.supplier_name','details.material_id',
				'tbl_material_master.material_code',
				'tbl_material_master.material_name',
				'tbl_unit_of_measurement.unit_notation',
				DB::raw('SUM(details.unite_price) as unite_price'),
				DB::raw('SUM(details.quantity) as quantity'))
			    ->leftJoin('tbl_supplier', 'header.supplier_id', '=', 'tbl_supplier.id')
				->leftJoin('tbl_supplier_type', 'tbl_supplier.supplier_type_id', '=', 'tbl_supplier_type.id')
				->leftJoin('tbl_purchase_order_details as details', 'header.id', '=', 'details.header_id')
				->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->whereBetween('header.created_at', [$request->from_date, $request->to_date]);
 
				if ($request->from_date) {
					$query->whereDate('header.created_at', '>=', $request->from_date);
				}

				if ($request->to_date) {
					$query->whereDate('header.created_at', '<=', $request->to_date);
				}

				if ($request->purchase_id) {
					$query->whereIn('header.id', explode(",", $request->purchase_id));
				}

				$purchase = $query->orderBy('header.created_at','desc')->groupBy('details.material_id','header.id')->get();
               
		   $html="";
		   $html.="<table class='table table-bordered'>
		         <thead>
				  <tr>
				   
				  <th>Purchase Order</th>
				  <th>Purchase Date</th>
				  <th>Vendor Name</th>
				  <th>Vendor Type</th>
				  <th>Material</th>
				  <th>UOM</th>
				  <th>Unit Price</th>
				  <th>Order Qty</th>
				  <th>GRN Qty</th>
				  <th>Pending Qty</th>
				  </tr>
				 </thead><tbody>
		        ";
				 
			foreach ($purchase as $key=>$record)
			 {

				$purchase_details = DB::table('tbl_good_receipt_note_header as grn')
				   ->select(DB::raw('SUM(grn_details.quantity) as grn_quantity'))
				   ->leftJoin('tbl_good_receipt_note_details as grn_details', 'grn.id', '=', 'grn_details.header_id')
				   ->where('grn.purchase_order_id', $record->id)
				   ->groupBy('grn_details.material_id')
				   ->get();
				   $grn_qty=0;
                 foreach($purchase_details as $purchase_details_data)
				  {
					$grn_qty +=$purchase_details_data->grn_quantity;
				  }
                
				  $pending=$record->quantity - $grn_qty;
				$html.="<tr class='popup' data-purchase='".$record->id."' data-mat='".$record->material_id."'>
						    <td style='text-align:left;'>".$record->purchase_order_number."</td>
							<td style='text-align:left;'>".date("d-m-Y",strtotime($record->created_at))."</td>
							<td style='text-align:left;'>".$record->supplier_name."</td>
							<td style='text-align:left;'>".$record->supplier_type_name."</td>
							<td style='text-align:left;'>".$record->material_name."</td>
							<td style='text-align:left;'>".$record->unit_notation."</td>
							<td style='text-align:right;'>".number_format($record->unite_price,2)."</td>
							<td style='text-align:right;'>".number_format($record->quantity,2)."</td>
							<td style='text-align:right;'>".number_format($grn_qty,2)."</td>
							<td style='text-align:right;'>".number_format(abs($pending),2)."</td>
							  
				       </tr>";
  
			 }
 
			 $html.="</tbody></table>";
			 $table=['html'=>$html];
			 return response()->json($table);

	}

	public function get_popup_purchase_register_report($purchase,$mat)
	 {
         
		   $query1=DB::table('tbl_good_receipt_note_header as header') 
		        ->select('header.grn_code','header.created_at','tbl_purchase_order_header.purchase_order_number','details.order_qty','details.quantity','details.pending_qty','details.unite_price','tbl_material_master.material_name')
				->leftJoin('tbl_purchase_order_header','header.purchase_order_id','=','tbl_purchase_order_header.id')
				->leftJoin('tbl_good_receipt_note_details as details', 'header.id', '=', 'details.header_id')
                ->leftJoin('tbl_material_master', 'details.material_id', '=', 'tbl_material_master.id');
				if($purchase){
				   $query1->where('header.purchase_order_id',$purchase);

				}
				if($mat){
					$query1->where('details.material_id',$mat);
                  
				}
				$grn_data= $query1->get();
			 
				$html="";
				$html.="<table class='table table-bordered'>
					  <thead>
					   <tr>
						
					   <th>Purchase Order</th>
					   <th>GRN Number</th>
					   <th>GRN Date</th>
                       <th>Material</th>
					   <th>Unit Price</th>
					   <th>Order Qty</th>
					   <th>GRN Qty</th>
					   <th>Pending Qty</th>
					   </tr>
					  </thead><tbody>
					 ";
				if(!$grn_data->isEmpty()){
					    
				 foreach ($grn_data as $key=>$record)
				  {
					   
					 $html.="<tr>
								 <td style='text-align:left;'>".$record->purchase_order_number."</td>
								 <td style='text-align:left;'>".$record->grn_code."</td>
								 <td style='text-align:left;'>".date("d-m-Y",strtotime($record->created_at))."</td>
								 <td style='text-align:left;'>".$record->material_name."</td>
								 <td style='text-align:right;'>".number_format($record->unite_price,2)."</td>
								 <td style='text-align:right;'>".number_format($record->order_qty,2)."</td>
								 <td style='text-align:right;'>".number_format($record->quantity,2)."</td>
								 <td style='text-align:right;'>".number_format($record->pending_qty,2)."</td>
								 
							</tr>";
	   
				  }
				}
				else{
					$html.="<tr>
					         <td style='color:red' colspan='8'>No GRN Found</td>
					    </tr>";
				}

				  $html.="</tbody></table>";
				  $table=['html'=>$html];
               
				 return response()->json($table);
				

	 }
	 public function get_purchase_register_report_export(Request $request)
	  {
		return Excel::download(new PurchaseRegisterReportExport($request->purchase_id1,$request->from_date1,$request->to_date1), 'purchase_register_report.xlsx'); 

	  }
  }
