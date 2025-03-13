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
   
class BankReconciliationController extends Controller
 {
	 
   public function list(Request $request)
    {
		 
		return view('Finace_Transaction.Bank_Transaction.bank_reconciliation_list');
    }
	
   public function view($id)
	{  
		 
       $get_data = DB::table('tbl_bank_reconciles as bank')
		 ->leftJoin('tbl_bank', 'bank.bank_id', '=', 'tbl_bank.id')
		 ->select('tbl_bank.bank_code','tbl_bank.bank_name','bank.from_date','bank.to_date','bank.total','bank.transaction_type','bank.id')
		 ->where('bank.id',$id)
		 ->first();

	   $get_details = DB::table('tbl_bank_reconciles_details as details')
		 ->leftJoin('tbl_journal_entry_details as jn', 'details.journal_code_id', '=', 'jn.id')
		 ->leftjoin('tbl_journal_entry_header as header','jn.header_id','=','header.id')
         ->select('details.transaction_date','details.transaction_type','details.amount','details.reconcile','header.journal_code')
		 ->where('details.header_id',$id)
		 ->get();
         
		return view('Finace_Transaction.Bank_Transaction.bank_reconciliation_view',compact('get_data','get_details'));
	 }
 
   public function add()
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
			

      return view('Finace_Transaction.Bank_Transaction.bank_reconciliation',compact('user_id','login_user','bank'));
    }
 
    public function get_all_transaction($transaction,$gl_id,$from_date,$to_date)
	 {
		 if($transaction=='debit')
		  {
			$query=DB::table('tbl_journal_entry_details as details')
			        ->select('details.id','details.debit','header.journal_code','header.journal_date','details.is_reconcile')
					->leftjoin('tbl_journal_entry_header as header','details.header_id','=','header.id')
					->where('details.debit', '>', '0')
					->where(function ($query) {
						$query->where('details.is_reconcile', '!=', '1')
						      ->orWhereNull('details.is_reconcile');
					})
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
						->where('details.credit', '>', '0')
						->where(function ($query) {
							$query->where('details.is_reconcile', '!=', '1')
								  ->orWhereNull('details.is_reconcile');
						})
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

			  $html = '<table class="table table-bordered">
					<thead>
					<tr>
						<th>Sr.No</th>
						<th>Transaction No</th>
						<th>Transaction Date</th>
						<th>Transaction Type</th>
						<th>Amount</th>
						<th>Reconcile</th>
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

			  $html .= '<tr class="row' . $key . '">
				  <td id="spareamunt_' . $key . '">
					  <label class="spare_amunt_text font-weight-bold ml-4" id="index_' . $key . '" for="comment">' . ($key + 1) . '</label>
				  </td>
				  <td id="mitem_' . $key . '">
					  <input type="text" id="transaction_no_' . $key . '" name="transaction_no[]" class="form-control transaction_no" value="'.$jouirnal_data->journal_code.'" readonly>
					  <input type="hidden" id="journal_code_id_' . $key . '" name="journal_code_id[]" class="form-control journal_code_id" value="'.$jouirnal_data->id.'">
				  </td>
				  <td id="uitem_' . $key . '">
					  <input type="text" id="transaction_date_' . $key . '" name="transaction_date[]" class="form-control transaction_date" value="'.$jouirnal_data->journal_date.'" readonly>
				  </td>
				  <td id="qitem_' . $key . '">
					  <input autocomplete="off" value="'.$type.'" id="transaction_type_' . $key . '" type="text" name="transaction_type[]" class="form-control transaction_type" required="" readonly>
				  </td>
				  <td id="pqitem_' . $key . '">
					  <input autocomplete="off" value="'.number_format($amount,2).'" id="amount_' . $key . '" type="text" name="amount323232[]" class="form-control amount" required="" readonly>
					  <input autocomplete="off" value="'.$amount.'" id="amount1_' . $key . '" type="hidden" name="amount[]" class="form-control amount1" required="" readonly>
				  </td>
				  <td id="titem_' . $key . '">
					  <input type="checkbox" value="0" id="reconcile_' . $key . '" name="reconcile[]" class="reconcile">
					  <input type="hidden" value="0" id="checkvalue_' . $key . '" name="checkvalue[]" class="checkvalue">
					  <input type="hidden" value="" id="gettotal" name="gettotal[]" class="gettotal">

				  </td>
			  </tr>';

			       $total+=$amount;
		  }
		  
		  $html .= '</table>';
		  
		  
		  $html .= '<div class="full-width-box">
			  <table class="table table-bordered float-right auto-width-table">
				  <tr>
					  <td class="bg-faded">
						  <strong class="float-left">Total </strong>
					  </td>
					  <td class="font-weight-bold">
					      <input type="hidden" value="" id="total" name="total[]" class="total">
						  <span class="font-weight-bold ml-1 float-right" id="debit_total"> </span>
					  </td>
				  </tr>
			  </table>
		  </div>';
		  
		 
		  $return = ['html' => $html];
		  echo json_encode($return);
		  die;
		   
	 }
   public function save(Request $request)
	{
		$current = Carbon::now();
		DB::beginTransaction();
		try{
			$result = in_array('1', $request->checkvalue) ? true : false;
			  
			if($result==false)
			 {
				 
				DB::rollback();
				return redirect(route('bank_reconciliation'))->with('alertMessage','Please Select Any One Reconcile');
			 }else{
			$data3=array
			  (				 
				 
				'bank_id'            =>  $request->bank_name,
				'from_date'          =>  $request->from_date,
				'to_date'            =>  $request->to_date,
				'transaction_type'   =>  $request->transaction_name,
				'total'              =>  implode(",",$request->total),
				'created_at'         =>  $current,
				 
			  );
		     $header_id =DB::table('tbl_bank_reconciles')->insertGetId($data3);	
           
			foreach($request['transaction_no'] as $key => $n)
			 {
				 
				if($request->checkvalue[$key]=='1'){
				   $data2=array
						(				 
							'header_id'         => $header_id,
							'journal_code_id'   => $request->journal_code_id[$key],
							'transaction_date'  => $request->transaction_date[$key],
							'transaction_type'  => $request->transaction_type[$key],
							'amount'            => $request->amount[$key],
							'reconcile'         => $request->checkvalue[$key],
							'created_at'        => $current,
						);
					 
				    DB::table('tbl_bank_reconciles_details')->insert($data2);

					DB::table('tbl_journal_entry_details')
					->where('id', $request->journal_code_id[$key])
					->update(['is_reconcile' => $request->checkvalue[$key]]);
				}
			 }
		      DB::commit();
		      return redirect(route('bank_reconciliation_list'))->with('successMessage','Journal Entry Updated Successfully');	
			}		
			}

		catch (\Exception $exception)
		 {
			    
			DB::rollback();

			if ($exception->getCode() == 23000)
			 {
				return redirect(route('bank_reconciliation_list'))->with('alertMessage','Please Reload The Page And Try Again','');	
             }
			else
			 {
				return redirect(route('bank_reconciliation_list'))->with('alertMessage','Oops!!! Something went wrong, please try again','');	

			 }
			
		 }
		catch (\Throwable $exception)
		 {
			 
				DB::rollback();
				return redirect(route('bank_reconciliation_list'))->with('alertMessage','Oops!!! Something went wrong, please try again');	

		 }
       
    }
 
   
	
	public function reconciliation_list_ajax(Request $request)
    {
		
		$current_date=date("Y-m-d");	
		if ($request->ajax()) {
		 
		   $get_data = DB::table('tbl_bank_reconciles as bank')
		     ->leftJoin('tbl_bank', 'bank.bank_id', '=', 'tbl_bank.id')
			 ->select('tbl_bank.bank_code','tbl_bank.bank_name','bank.from_date','bank.to_date','bank.total','bank.transaction_type','bank.id') 
			 ->orderBy('bank.id', 'DESC');

			   if(count($request->all()) < 1)
			   {
				 $get_data->whereBetween(DB::raw("(STR_TO_DATE(bank.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
			   }	
               
				if($request->get('fromdates') != ''){
			       $get_data->whereBetween(DB::raw("(STR_TO_DATE(bank.created_at,'%Y-%m-%d'))"),[$request->get('fromdates'),$request->get('todates')]);
		    	}
				    
				 
			   $get_filtered_datas=$get_data->get()->all();
			 
			   $stock_requests=array();
			 	foreach($get_filtered_datas as $key=>$get_filters){
 
                 $stock_requests[$key]['bank_name']=$get_filters->bank_code . '-' . $get_filters->bank_name;
                 $stock_requests[$key]['from_date']= date("d-m-Y", strtotime($get_filters->from_date));
                 $stock_requests[$key]['to_date']=date("d-m-Y", strtotime($get_filters->to_date));
                 $stock_requests[$key]['transaction_type']=$get_filters->transaction_type;
                 $stock_requests[$key]['total']=number_format($get_filters->total,2);
				 $stock_requests[$key]['id']    =$get_filters->id;
                
                 }
			  
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
				  <i class="fas fa-ellipsis-v"></i></button>
				  <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
				  <a class="dropdown-item" href="bank_reconciliation_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
				  </i> </a>'; 
				  
				  $edit_button .=' </ul>  </div>';
				  
                   return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	
	 
	
 }
