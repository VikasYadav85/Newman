<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GLMasterModel;
use App\Models\JournalEntryDetailsModel;
use App\Models\OpeningBalanceFYModel;
use App\Exports\DisplayGLBalanceReportExport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

use Session;
use PDF;
class DisplayGLBalancesController extends Controller
{
    public function add()
    {
       $gl= GLMasterModel::where('status','active')->OrderByDesc('id')->get();
       // dd($gl); 
       return view('Report.display_gl_balances_report_list', compact('gl'));
    }
    public function display_gl_balances($fromdate,$todate,$gl)
    {

            $reversal_journal = DB::table('tbl_journal_entry_details')
            ->leftJoin('tbl_journal_entry_header', 'tbl_journal_entry_details.header_id', '=', 'tbl_journal_entry_header.id')
            ->select('tbl_journal_entry_details.*','tbl_journal_entry_header.journal_code','tbl_journal_entry_header.journal_date')
            ->whereBetween(DB::raw("(STR_TO_DATE(tbl_journal_entry_details.created_at,'%Y-%m-%d'))"),[$fromdate,$todate])
            ->where('tbl_journal_entry_details.gl_id',$gl)
            ->where('tbl_journal_entry_header.status','approved') 
            ->orderBy('tbl_journal_entry_header.journal_date', 'asc')
            ->get();
             
      
           $html ="<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
           <table class='table table-bordered' id='myTable' style='width:100%;'>
            <thead>	 
	               <tr style='min-width:100px; text-align: left;' class='text-left'>
	                 <th style='min-width:70px; text-align: left;' class='text-left'>Transaction No. </th>
                   <th style='min-width:70px; text-align: left;' class='text-left'>Transaction Date </th>
                   <th style='min-width:300px; text-align: left;' class='text-left'>Reference </th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Debit</th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Credit</th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Closing Balance</th>
                   <th style='min-width:20px; text-align: left;' class='text-left'>Balance Type</th>
                   </tr>
                   </thead> 
                   <tbody>
                   ";

                   $total_credit=0;
                   $total_debit=0;

                   $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')
                                    ->whereDate('created_at',$fromdate)
                                    ->where('status','active')->where('gl_id',$gl)->first();
                  
                  if($opening_balance1!=''){
                     $opening_balance=$opening_balance1->nu_open_amount;
                     $accounttype=$opening_balance1->ch_open_type;
                   }else{
                       $opening_balance=0;
                       $accounttype='Cr';
                   }
                   
                   $html .="<tr>
                   <td class='font-weight-bold  text-left ' > </td> 
                   <td class='font-weight-bold  text-left ' > </td> 
                   <td class='font-weight-bold  text-left ' >Opening Balance</td> 
                   <td class='font-weight-bold  text-right ' ></td> 
                   <td class='font-weight-bold  text-right ' ></td> 
                   <td class='font-weight-bold  text-right ' >".number_format($opening_balance,2)."</td> 
                   <td class='font-weight-bold  text-left ' >".$accounttype."</td> 
                   </tr>
                   
                   ";
                   
                  foreach($reversal_journal as $jv_details){
                    if($jv_details->debit){
                        if($accounttype=='Cr'){
                           $clb = $opening_balance-$jv_details->debit;
                           $accounttype=($clb>0 ? 'Cr':'Dr');
                        }else{
                           $clb = $opening_balance+$jv_details->debit;
                           
                        }
                    }
                    else{
                          if($accounttype=='Cr'){
                            $clb = $opening_balance+$jv_details->credit;
                           
                       }else{
                             $clb = $opening_balance-$jv_details->credit;
                             $accounttype=($clb>0 ? 'Dr':'Cr');

                          }

                    }
                
                   
                    $total_credit+=$jv_details->credit;
                    $total_debit+=$jv_details->debit;
                    $opening_balance=abs($clb);
                    $html .="<tr>
                    <td class='font-weight-bold  text-left ' >".$jv_details->journal_code."</td> 
                    <td class='font-weight-bold  text-left ' >". date("d-m-Y", strtotime($jv_details->journal_date))."</td> 
                    <td class='font-weight-bold  text-left ' >".$jv_details->post_reference."</td> 
                    <td class='font-weight-bold  text-right ' >".number_format($jv_details->debit,2)."</td> 
                    <td class='font-weight-bold  text-right ' >".number_format($jv_details->credit,2)."</td> 
                    <td class='font-weight-bold  text-right ' >".number_format(abs($clb),2)."</td> 
                    <td class='font-weight-bold  text-left ' >".$accounttype."</td> 
                    </tr>
                    
                    ";
                     
                  }
              
                  $html .="<tr> 
                             <th colspan='3' class='font-weight-bold  text-left ' ><strong>Total</strong></th>
                             <th class='font-weight-bold  text-right ' ><strong>".number_format($total_debit,2)."</strong></th>
                             <th class='font-weight-bold  text-right ' ><strong>".number_format($total_credit,2)."</strong></th>
                             <th class='font-weight-bold  text-right ' ><strong>".number_format($opening_balance,2)."</strong></th>
                             <th class='font-weight-bold  text-left ' ><strong>".$accounttype."</strong></th>
                           
                           </tr>";   
                           
                  $html .="</tbody>
                  </table>";
                $return['html'] = $html;
                echo json_encode($return);die;
        
    }


    public function display_gl_balances_report_export(Request $request){ 
       
   return Excel::download(new DisplayGLBalanceReportExport($request->fromdate1,$request->todate1,$request->gl_code1),'display_gl_balances_report.xlsx');
    
} 

public function display_gl($acd)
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
