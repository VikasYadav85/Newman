<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\GLMasterModel;

use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
use App\Models\CompanyModel;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use App\Exports\TrailBalanceReportExport;
use Carbon\Carbon;
use Session;
class FinanceTrailBalanceController extends Controller
{
    public function view()
    {
     /*    $gl_master = DB::table('tbl_gl_master')
                   ->leftjoin('tbl_account_sub_group','tbl_gl_master.account_sub_group','tbl_account_sub_group.id')
                   ->leftjoin('tbl_account_group','tbl_account_sub_group.group_id','tbl_account_group.id')
                   ->select('tbl_gl_master.id','tbl_gl_master.gl_code', 'tbl_gl_master.gl_name','tbl_account_sub_group.sub_account_group','tbl_account_group.group_name')
                  ->where('tbl_gl_master.status','active')->get();

  p($gl_master); */


        return view('Report.finance_trail_balance');
    }
    public function get_trial_balance_report(Request $request)
     {
      $type = $request->input('type');
      $fromda = $request->input('fromdate');
      $toda = $request->input('todate');
      $gl_ids = $request->input('gl_id'); // Array of gl_ids
      $account_division = $request->input('account_division'); 
      

    $fromdate = Carbon::parse($fromda)->format('Y-m-d');
    $todate = Carbon::parse($toda)->format('Y-m-d');
    // $fromdate = date('Y-m-d', strtotime($request->input('fromdate')));
    // $todate = date('Y-m-d', strtotime($request->input('todate')));
      
        $company_name = CompanyModel::select('company_name')->where('id',Session::get('company_id'))->first();

        $from_date = date('d.m.y', strtotime($fromdate));
        $to_date = date('d.m.y', strtotime($todate));


      if($type==1){
      
          $html ="<div class='row'>
          <div class='col'>
          <table class='table table-bordered'>
          <tbody>
              <tr>
              <td colspan='9' class='text-center'><h5><b>".$company_name->company_name."</b><h5></td>
              </tr>
              <tr>
              <td colspan='9' class='text-center'><h5><b>Trial Balance</b></h5></td>
              </tr>
              <tr>
              <td colspan='9' class='text-center'><h5><b>".$from_date." to ".$to_date."</b></h5></td>
              </tr>
              <tr  style='height: 50px;'>
              </tr>
              <tr style='background:black; color:white'>
              <td colspan='5'><h5><b>Particulars</b></h5></td>
              <td><h5><b>Opening Balance</b></h5></td>
              <td><h5><b>BL Type</b></h5></td>
              <td><h5><b>Debit</b></h5></td>
              <td><h5><b>Credit</b></h5></td>
              <td><h5><b>Closing Balance</b></h5></td>
              <td><h5><b>BL Type</b></h5></td>
              </tr>";
          $whole_sum_of_assets = 0;
          $sum_total_grp = 0;
          $sum_total_grp1 = 0;
          $total_credit = 0;
          $total_debit = 0;
          $total_glp_cr = 0;
          $total_glp_dr = 0; 

            //  $quary = DB::table('tbl_journal_entry_details')
            //   ->select(DB::raw("SUM(credit) as credit"),DB::raw("SUM(debit) as debit"),'gl_id')->where('is_approve', '1')
            //   ->whereBetween('created_at', [$fromdate, $todate]);
            //   if ($gl_id !='') {
            //     $quary->where('gl_id', $gl_id);
            //     }
            
            // $credit_note_debit_details = $quary->groupBy('gl_id')->get();
 

                        $query = DB::table('tbl_journal_entry_details')
                            ->leftjoin('tbl_gl_master', 'tbl_journal_entry_details.gl_id', '=', 'tbl_gl_master.id') // Adding join with tbl_gl_master
                            ->select(
                                DB::raw("SUM(credit) as credit"),
                                DB::raw("SUM(debit) as debit"),
                                'tbl_journal_entry_details.gl_id',
                                'tbl_gl_master.account_division' // Selecting account_division from tbl_gl_master
                            );
                            if($fromdate == $todate) {
                              $query->whereDate('tbl_journal_entry_details.created_at', $fromdate);
                          } else {
                              $query->whereBetween('tbl_journal_entry_details.created_at', [$fromdate, $todate]);
                          }
                          
                        if ($gl_ids !== null && is_array($gl_ids)) {
                            $query->whereIn('tbl_journal_entry_details.gl_id', $gl_ids);
                        } else {
                            if ($account_division == '0') {
                                $query->whereIn('tbl_gl_master.account_division', [1, 2]);
                            } else {
                                $query->where('tbl_gl_master.account_division', $account_division);
                            }
                        }

                        $credit_note_debit_details = $query->groupBy('tbl_journal_entry_details.gl_id')->get();

        // dd($credit_note_debit_details);
                
      $debit = 0;
      $credit = 0;
         foreach($credit_note_debit_details as $key => $jv_details)
           {

                $opening_balance_value = OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->where('status','active')
                  ->whereBetween('created_at', [$fromdate, $todate]) 
                  ->where('gl_id',$jv_details->gl_id)->first();

              $gl_master = DB::table('tbl_gl_master')
                  ->leftjoin('tbl_account_sub_group','tbl_gl_master.account_sub_group','tbl_account_sub_group.id')
                  ->leftjoin('tbl_account_group','tbl_account_sub_group.group_id','tbl_account_group.id')
                  ->select('tbl_gl_master.id','tbl_gl_master.gl_code', 'tbl_gl_master.gl_name','tbl_account_sub_group.sub_account_group','tbl_account_group.group_name')
                  ->where('tbl_gl_master.id',$jv_details->gl_id)
                  ->where('tbl_gl_master.status','active')->get();

               if($opening_balance_value!='')
                {
                    $opening_balance=$opening_balance_value->nu_open_amount;
                    $accounttype=$opening_balance_value->ch_open_type;

                }
               else
                {
                    $opening_balance=0;
                    $accounttype='Cr';
                }

                if($jv_details->debit>0)
                 {
                      if($accounttype=='Cr')
                       {
                          $clb = $opening_balance-$jv_details->debit;
                          $accounttype=($clb>0 ? 'Cr':'Dr');
                       }
                      else
                       {
                          $clb = $opening_balance+$jv_details->debit;
                        
                       }
                 }

                if($jv_details->credit>0)
                 {
                      if($accounttype=='Cr')
                       {
                          $clb = $opening_balance+$jv_details->credit;
                       
                       }
                      elseif($accounttype == 'Dr')
                       {
                          $clb = $opening_balance-$jv_details->credit;
                          $accounttype=($clb>0 ? 'Dr': 'Cr');

                       }

                 }
               

                $opening_balance=abs($clb);

                if($jv_details->credit>0)
                 {
                    $total_credit  += $jv_details->credit;
                 }
                if($jv_details->debit >0)
                 {
                    $total_debit += $jv_details->debit;
                 }

                 
                              $html .= "
                              <tr>
                              <td class='text-left'>".ucfirst(isset($gl_master[0])? $gl_master[0]->group_name:'')."</td>
                              <td class='text-left'>".ucfirst(isset($gl_master[0])? $gl_master[0]->sub_account_group:'')."</td>
                              <td class='text-left'>".ucfirst(isset($gl_master[0])? $gl_master[0]->gl_code:'')."</td>

                              <td colspan='2' class='text-left'>".ucfirst(isset($gl_master[0])? $gl_master[0]->gl_name:'')."</td>
        
                              <td class='text-right'>".($opening_balance_value != null ? number_format((float)$opening_balance_value->nu_open_amount,2) : '0.00')."</td>
    
                              <td class='text-right'>".($opening_balance_value != null && $opening_balance_value->nu_open_amount > 0 ? $opening_balance_value->ch_open_type : '')."</td>
    
                              <td class='text-right'>".number_format((float)$jv_details->debit,2)."</td>
    
                              <td class='text-right'>".number_format((float)$jv_details->credit,2)."</td>
    
                              <td class='text-right'>".( $opening_balance > 0 ? number_format( $opening_balance,2) : '0.00')."</td>
    
                              <td class='text-right'> ". $accounttype."</td>
    
                              </tr>
                              ";

                            if( $accounttype == "Cr")
                             {

                                $total_glp_cr += $opening_balance;

                             }
                            elseif( $accounttype == "Dr")
                             {

                                $total_glp_dr += $opening_balance;

                             }
                           
                    }
 
              $html .= "<tr>
                <td colspan='7'></td>
              <td class='text-right'><b>".number_format($total_debit,2)."</b></td>
              <td class='text-right'><b>".number_format($total_credit,2)."</b></td>
              <td class='text-right'><b>".number_format(abs($total_glp_cr-$total_glp_dr),2)."</b></td>
              
              </tr>";

              $html .= "
                  
              </tbody>
              </table>
              </div>
              </div>
              ";
          
        $return['html'] = $html;
        echo json_encode($return);die;

      } 
      elseif($type==0)
       {
        
        $html ="<div class='row'>
           <div class='col'>
            <table class='table table-bordered'>
              <tbody>
                <tr>
                   <td colspan='9' class='text-center'><h5><b>".$company_name->company_name."</b><h5></td>
                </tr>
                <tr>
                   <td colspan='9' class='text-center'><h5><b>Trial Balance</b></h5></td>
                </tr>
                <tr>
                   <td colspan='9' class='text-center'><h5><b>".$from_date." to ".$to_date."</b></h5></td>
                </tr>
                <tr style='height: 50px;'>
                </tr>
                <tr>
                  <td colspan='3'><h5><b>Particulars</b></h5></td>
                  <td><h5><b>Opening Balance</b></h5></td>
                  <td><h5><b>BL Type</b></h5></td>
                  <td><h5><b>Debit</b></h5></td>
                  <td><h5><b>Credit</b></h5></td>
                  <td><h5><b>Closing Balance</b></h5></td>
                  <td><h5><b>BL Type</b></h5></td>
                </tr>";
            $whole_sum_of_assets = 0;
            $sum_opening_balance_value = 0;

            $total_credit = 0;
            $total_debit = 0;

            $sum_total_grp = 0;
            $debit = 0;
            $credit = 0;
            $total_glp_cr = 0;
            $total_glp_cr1 = 0;
            $total_glp_dr = 0;
            $total_glp_dr1 = 0;
            $total_sum_total_grp = 0;
            $o_b_cr = 0;
            $o_b_dr = 0;

         $group = DB::table('tbl_account_group as group')
              ->leftjoin('tbl_account_sub_group as sub_group','group.id','sub_group.group_id')
              ->leftjoin('tbl_gl_master','sub_group.id','tbl_gl_master.account_sub_group')
              ->select('sub_group.sub_account_group','sub_group.id as subgroup_id','tbl_gl_master.id as gl_master_id')
              ->where('group.status','active')
              ->where('sub_group.status','active')
              ->where('tbl_gl_master.status','active')
              ->GroupBy('sub_group.id')
              ->orderBy('sub_group.id')
              ->get()->toArray();
           
          foreach($group as $key=> $gl_datas)
              {
                  $opening_balance_value =DB::table('tbl_opening_balance_f_y')
                        ->select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')
                        ->where('status','=','active')
                        ->whereBetween('created_at', [$fromdate, $todate])
                        ->where('gl_id',$gl_datas->gl_master_id)->first();
                  
                        

                        $creditNoteDebitDetails =  DB::table('tbl_journal_entry_details')
                            ->select('credit', 'debit', 'id', 'gl_id')
                            ->where('gl_id', $gl_datas->gl_master_id)
                            ->where('is_approve', '1')
                            ->whereBetween('created_at', [$fromdate, $todate])                            
                            ->get();
                     

                            if($opening_balance_value!='')
                              {
                              $opening_balance=$opening_balance_value->nu_open_amount;
                              $accounttype=$opening_balance_value->ch_open_type;
              
                              }
                            else
                              {
                                $opening_balance=0;
                                $accounttype='Cr';
                              }
                           
                            foreach($creditNoteDebitDetails as $jv_details)
                              {
                                
                                if($jv_details->debit>0)
                                  {
                                      if($accounttype=='Cr')
                                        {
                                          $clb = $opening_balance-$jv_details->debit;
                                          $accounttype=($clb>0 ? 'Cr':'Dr');
                                        }
                                      else
                                        {
                                          $clb = $opening_balance+$jv_details->debit;
                                        }
                                  }
                                else
                                  {
                                      if($accounttype=='Cr')
                                        {
                                            $clb = $opening_balance+$jv_details->credit;
                                        }
                                      elseif($accounttype == 'Dr')
                                        {
                                            $clb = $opening_balance-$jv_details->credit;
                                            $accounttype=($clb>0 ? 'Dr': 'Cr');
                                        }
                
                                  }
                              
                                    $opening_balance=abs($clb);
                              
                              }
                              
                            foreach($creditNoteDebitDetails as $cndd)
                              {
                                if($cndd->credit >0)
                                  {
                                    $credit += $cndd->credit;
                                  }
                                if($cndd->debit>0)
                                  {
                                    $debit += $cndd->debit;
                                  }
                              }
              
                            $sum_total_grp += $opening_balance;
                           
                            if($opening_balance_value != null && $opening_balance_value->ch_open_type == "Cr")
                              {
            
                                $o_b_cr += $opening_balance_value->nu_open_amount; 
            
                              }
                            elseif($opening_balance_value != null && $opening_balance_value->ch_open_type == "Dr")
                              {
            
                                $o_b_dr += $opening_balance_value->nu_open_amount; 
            
                              }
                            
                            if($accounttype == "Cr")
                              {
            
                                $total_glp_cr += $opening_balance;
                                $total_glp_cr1 += $opening_balance;
              
                              }
                            elseif($accounttype == "Dr")
                              {
              
                                $total_glp_dr += $opening_balance;
                                $total_glp_dr1 += $opening_balance;
              
                              }
 
                              $html .= "<tr>
              
                              </tr>";
                
                              $html .= "
                              <tr>
                
                              <td colspan='3' class='text-left'><h6><b>".$gl_datas->sub_account_group ."</b></h6></td>
                
                              <td class='text-right'>".number_format(abs($o_b_cr-$o_b_dr),2)."</td>
                
                              <td class='text-right'>".($o_b_cr-$o_b_dr > 0 ? 'Cr' : ($o_b_cr-$o_b_dr < 0 ? 'Dr' : ''))."</td>
                
                              <td class='text-right'>".number_format((float)$debit,2)."</td>
                
                              <td class='text-right'>".number_format((float)$credit,2)."</td>
                
                              <td class='text-right'>".($sum_total_grp > 0 ? number_format(abs($total_glp_cr1-$total_glp_dr1),2) : '0.00')."</td>
                
                              <td class='text-right'>".($total_glp_cr1-$total_glp_dr1 > 0 ? 'Cr' : ($total_glp_cr1-$total_glp_dr1 < 0 ? 'Dr' : '') )."</td>
                
                              </tr>
                              ";
                
                              $total_credit += $credit;
                              $total_debit += $debit;
                                
                              $debit = 0;
                              $credit = 0;
                              $sum_total_grp = 0;
                              $total_glp_cr1 = 0;
                              $total_glp_dr1 = 0;
                              $sum_opening_balance_value = 0;
                              $o_b_cr = 0;
                              $o_b_dr = 0;

              }
 
              $html .= "<tr>
                <td colspan='5'></td>
                <td class='text-right'><b>".number_format($total_debit,2)."</b></td>
                <td class='text-right'><b>".number_format($total_credit,2)."</b></td>
                <td class='text-right'><b>".number_format(abs($total_glp_cr-$total_glp_dr),2)."</b></td>
                
                  </tr>";

                  
                $html .= "
                    
                </tbody>
                </table> 
                </div>
                </div>
                ";
            
          $return['html'] = $html;
          echo json_encode($return);die;
    }
  } 

  public function export(Request $request)
    { 
 
     return Excel::download(new TrailBalanceReportExport($request->fromdate1,$request->todate1,$request->selection_type1,$request->report_type1), 'trial_balance_report.xlsx');


    }


    public function gl_data($acd)
{
   if($acd==0)
   {
      $gl= GLMasterModel::where('status','active')->OrderByDesc('id')->get();
     }else{
      $gl= GLMasterModel::where('account_division',$acd)->where('status','active')->OrderByDesc('id')->get();
     
   }
     
   foreach($gl as $gls)
     {
      ?>
      <option value="<?php echo $gls->id ?>"  ><?php echo $gls->gl_code ?> - <?php echo $gls->gl_name ?></option>	
      <?php		
     }
}

}




