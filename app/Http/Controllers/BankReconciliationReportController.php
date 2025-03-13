<?php
namespace App\Http\Controllers;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\FinancialYearModel;
use App\Models\GLMasterModel;
use App\Models\CostCenterModel;
use App\Models\SalesmanLoadModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;
use App\Models\WarehouseModel;
use App\Exports\SalesManLoadListExport; 
use PDF; 
use Yajra\Datatables\Datatables;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Exports\BankReconciliationReportExport;

class BankReconciliationReportController extends Controller
 {
	 
   public function list(Request $request)
    {
		$user_id=Session::get('user_id');
		$user_name=Session::get('user_name');
		
		$bank = DB::table('tbl_bank')->select('tbl_bank.id','tbl_bank.bank_code','tbl_bank.bank_name','tbl_gl_master.id as gl_id')
			->leftjoin('tbl_gl_master','tbl_bank.id','=','tbl_gl_master.bank_gl')->get();
		
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id','tbl_user.first_name', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();

		return view('Report.bank_reconciliation_report',compact('user_id','user_name','bank','login_user'));
    }
	 
    public function get_report($transaction,$gl_id,$from_date,$to_date)
	 {
		 
		 if($transaction=='debit')
		  {
			$query=DB::table('tbl_journal_entry_details as details')
			        ->select('details.id','details.debit','header.journal_code','header.journal_date','details.is_reconcile')
					->leftjoin('tbl_journal_entry_header as header','details.header_id','=','header.id')
					 
					->where('details.gl_id',$gl_id);
					if($from_date != ''){
						$query->whereBetween(DB::raw("(STR_TO_DATE(details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
					}
					if ($from_date) {
						$query->where(function ($query) use ($from_date, $to_date) {
							$query->whereDate('details.created_at', '>=', $from_date)
								->whereDate('details.created_at', '<=', $to_date);
						});
					}
		         
				   $jouirnal=$query->get();
		   } 

		   if($transaction=='credit')
		    {
				$query=DB::table('tbl_journal_entry_details as details')
						->select('details.id','details.credit','header.journal_code','header.journal_date','details.is_reconcile')
						->leftjoin('tbl_journal_entry_header as header','details.header_id','=','header.id')
						 
						->where('details.gl_id',$gl_id);
						if($from_date != ''){
						$query->whereBetween(DB::raw("(STR_TO_DATE(details.created_at,'%Y-%m-%d'))"),[$from_date,$to_date]);
						}
						if ($from_date) {
						$query->where(function ($query) use ($from_date, $to_date) {
							$query->whereDate('details.created_at', '>=', $from_date)
									->whereDate('details.created_at', '<=', $to_date);
						});
						}
					
					  $jouirnal=$query->get();
			  } 
                
			  $total=0;
			  $pending=0;

			  $html = '<table class="table table-bordered">
			  <thead>
				<tr>
					<th>Sr.No</th>
					<th>Transaction No</th>
					<th>Transaction Date</th>
					<th>Transaction Type</th>
					<th>Amount</th>
					<th>Reconciliation</th>
				</tr>
				</thead>';
		  foreach ($jouirnal as $key => $jouirnal_data)
		   {
			 if($transaction=='debit'){
                 $amount=$jouirnal_data->debit;
                 $type="Debit";
			  }
			  if($transaction=='credit'){
				$amount=$jouirnal_data->credit;
				$type="Credit";

			  }
			  $reconcileValue = $jouirnal_data->is_reconcile == 1 ? 1 : 0;

			  if($reconcileValue==1){
                
				$total+=$amount;

			  }else if($reconcileValue==0){
				 
				$pending+=$amount;

			  }

			  
			  $html .= '<tr class="row' . $key . '">
				  <td id="spareamunt_' . $key . '">
					  <label class="spare_amunt_text font-weight-bold ml-4" id="index_' . $key . '" for="comment">' . ($key + 1) . '</label>
				  </td>
				  <td id="mitem_' . $key . '">
					  <input type="text" id="transaction_no_' . $key . '" name="transaction_no[]" class="form-control transaction_no" value="'.$jouirnal_data->journal_code.'" readonly>
					 
				  </td>
				  <td id="uitem_' . $key . '">
					  <input type="text" id="transaction_date_' . $key . '" name="transaction_date[]" class="form-control transaction_date" value="'.date('d-m-Y',strtotime($jouirnal_data->journal_date)).'" readonly>
				  </td>
				  <td id="qitem_' . $key . '">
					  <input autocomplete="off" value="'.$type.'" id="transaction_type_' . $key . '" type="text" name="transaction_type[]" class="form-control transaction_type" required="" readonly>
				  </td>
				  <td id="pqitem_' . $key . '">
					  <input autocomplete="off" value="'.number_format($amount,2).'" id="amount_' . $key . '" type="text" name="amount[]" class="form-control amount" required="" readonly>
				  </td>
				  <td id="titem_' . $key . '">
				  <input type="checkbox" value="' . $reconcileValue . '" id="reconcile_' . $key . '" name="reconcile[]" class="reconcile" ' . ($reconcileValue == 1 ? 'checked' : '') . ' disabled>
				  
				  </td>
			  </tr>';
 
		  }
		  
		  $html .= '</table>';
		    
		  $html .= '<div class="full-width-box">
		  <table class="table table-bordered float-right auto-width-table">
			  <tr>
				  <td class="bg-faded">
					  <strong class="float-left">Total Reconciled</strong>
				  </td>
				  <td class="font-weight-bold">
					  <span class="font-weight-bold ml-1 float-right" id="debit_total">'.number_format($total,2).'</span>
				  </td>
			  </tr>
			  <tr>
			  <td class="bg-faded">
				  <strong class="float-left">Total Pending</strong>
			  </td>
			  <td class="font-weight-bold">
				  <span class="font-weight-bold ml-1 float-right" id="debit_total">'.number_format($pending,2).' </span>
			  </td>
		  </tr>

		  </table>
	  </div>';


		  $return = ['html' => $html];
		  echo json_encode($return);
		  die;
		   
	 }

	 public function export(Request $request)
	  {
		return Excel::download(new BankReconciliationReportExport($request->fromdate1,$request->todate1,$request->gl_id1,$request->transaction1), 'Bank_Reconcile_report.xlsx');

	  }
  }
