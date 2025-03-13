<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GLMasterModel;
use App\Models\JournalEntryDetailsModel;
use App\Models\OpeningBalanceFYModel;
use App\Exports\FinanceVatInputOutputReportExport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

use Session;
use PDF;

class FinanceVatInputOutputController extends Controller
{

    public function view()
    { 
        $glmaster = GLMasterModel::where('status','active')->OrderByDesc('id')->whereIn('id', [45,66])->get();
		return view('Report.finance_vat_input_output_report_list',compact('glmaster')); 
    }

    public function input_output_report($fromdate,$todate,$gl)
    {
        $journal_details = DB::table('tbl_journal_entry_details')
        ->Join('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
        ->select('tbl_journal_entry_details.id as cus_id',
        'tbl_journal_entry_header.journal_code as refrence_code',
        'tbl_journal_entry_header.journal_date as date',
        'tbl_journal_entry_header.approved_date as approved_date', 
        'tbl_journal_entry_header.remark as description',
        'tbl_journal_entry_details.debit as debit',
        'tbl_journal_entry_details.credit as credit',
        'tbl_journal_entry_header.transaction_code as transaction_code',
        'tbl_journal_entry_header.transaction_source as reference_type')
       
       ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
       ->where('tbl_journal_entry_details.gl_id',$gl) 
       ->where('tbl_journal_entry_header.status','approved'); 
      // ->get();

       $credit_cus_vender_details = DB::table('tbl_reversal_journal_entry_details')
       ->Join('tbl_reversal_journal_entries', 'tbl_reversal_journal_entry_details.header_id', '=', 'tbl_reversal_journal_entries.id')
       ->leftJoin('tbl_journal_entry_header','tbl_reversal_journal_entries.jv_entry', '=', 'tbl_journal_entry_header.id')
       ->select('tbl_reversal_journal_entry_details.id as cus_id',
       'tbl_reversal_journal_entries.reversal_jv_code as refrence_code',
       'tbl_reversal_journal_entries.reversal_jv_date as date',
       'tbl_reversal_journal_entries.approved_date as approved_date', 
       'tbl_reversal_journal_entries.remark as description',
       'tbl_reversal_journal_entry_details.debit as debit',
       'tbl_reversal_journal_entry_details.credit as credit',
 
       'tbl_journal_entry_header.transaction_code as transaction_code',
        
        'tbl_journal_entry_header.transaction_source as reference_type')
      ->whereBetween(DB::raw("(STR_TO_DATE(tbl_reversal_journal_entry_details.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
      ->where('tbl_reversal_journal_entry_details.gl_id',$gl)
      ->where('tbl_reversal_journal_entries.status','approved')   
      ->unionAll($journal_details) 
      ->orderBy('date', 'desc')
      ->get();
 
           // dd($credit_cus_vender_details); 
           $html ="<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
           <table class='table table-bordered' id='myTable' style='width:100%;'>
            <thead>	
	               <tr style='min-width:100px; text-align: left;' class='text-left'>
	                 <th style='min-width:100px; text-align: left;' class='text-left'>Transaction No. </th>
                   <th style='min-width:100px; text-align: left;' class='text-left'>Transaction Date </th>
                   <th style='min-width:100px; text-align: left;' class='text-left'>Reference Type</th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Reference No.</th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Reference Date</th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Amount</th>
                   
                   </tr>
                   </thead>
                   <tbody>
                   ";
                   $total_amounts = 0;
                   foreach($credit_cus_vender_details as $cs_details){
                   $total_amounts+=($cs_details->debit ? $cs_details->debit : ($cs_details->credit )) ;
                   $html .="<tr>
                   <td class='font-weight-bold  text-left ' >".($cs_details->transaction_code ? $cs_details->transaction_code : ($cs_details->refrence_code))."</td> 
                   <td class='font-weight-bold  text-left ' >".date("d-m-Y", strtotime($cs_details->date))."</td>  
                  
                    <td class='font-weight-bold  text-left ' >".$cs_details->reference_type."</td> 
                    <td class='font-weight-bold  text-left ' >".$cs_details->refrence_code."</td>  
                    <td class='font-weight-bold  text-left ' >".date("d-m-Y", strtotime($cs_details->approved_date))."</td> 
                   <td class='font-weight-bold  text-left ' >".number_format(($cs_details->debit ? $cs_details->debit : ($cs_details->credit )),2)."</td> 
                    </tr>"; 
                   }
                  $html .="<tr> 
                             <th colspan='5' class='font-weight-bold  text-right ' ><strong>Total</strong></th>
                             <th class='font-weight-bold  text-left ' ><strong>".number_format($total_amounts,2)." </strong></th> 
                           </tr>";
                           
                  $html .="</tbody>
                  </table>";
                $return['html'] = $html;
                echo json_encode($return);die;
        
    }


    public function vat_input_output_report_export(Request $request){ 
      
   return Excel::download(new FinanceVatInputOutputReportExport($request->fromdate1,$request->todate1,$request->gl_code1),'vat_input_output_report.xlsx');
    
} 

public function get_gl_data($acd)
{
   if($acd==0)
   {
      $gl= GLMasterModel::where('status','active')->OrderByDesc('id')->get();
     }else{
      $gl= GLMasterModel::where('account_division',$acd)->where('status','active')->OrderByDesc('id')->get();
     
   }
     ?>
    <option  value="">     </option>
   <?php
   foreach($gl as $gls)
     {
      ?>
      <option value="<?php echo $gls->id ?>"  ><?php echo $gls->gl_code ?> - <?php echo $gls->gl_name ?></option>	
      <?php		
     }
}

 
}

