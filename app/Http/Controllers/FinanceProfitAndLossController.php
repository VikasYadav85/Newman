<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\OpeningBalanceFYModel;
use App\Models\GLMasterModel;

use App\Models\CompanyModel;
use App\Models\FinancialYearModel;
use Session;
class FinanceProfitAndLossController extends Controller
{
    public function view()
    {
        return view('Report.finance_profit_and_loss');
    }  

    public function get_profit_and_loss_report($type,$fromdate)
    {

      $company_name = CompanyModel::select('company_name')->where('id',Session::get('company_id'))->first();
      $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();
      if($type==0) {

        $html ="<div class='row'>
  
        <div class='col'>
        <table class='table table-borderless'>
        <tbody>
            <tr>
              <td  colspan='9' class='text-center'><h2><b>Profit & Loss</b></h2></td>
               </br></br>
            </tr>
            <tr>
            <td  class='text-left'><h5><b>Business Name</b><h5></td>
            <td colspan='9' class='text-left'><h5><b>".$company_name->company_name."</b><h5></td>
            </tr>
          
            <tr>
            <td  class='text-left'><h5><b>Time Period</b></h5></td>
            <td colspan='9' class='text-left'><h5><b>".date('d-m-Y',strtotime($fromdate))."</b></h5></td>
            </tr>
            <tr  style='height: 50px;'>
            </tr>
        
        ";
        $whole_sum_of_assets = 0;
        $sum_opening_balance_value = 0;

        $total_credit = 0;
        $total_debit = 0;

        $sum_total_grp = 0;
        $subgroup_total_cr = 0;
        $subgroup_total_dr = 0;
        $total_glp_cr = 0;
        $total_glp_cr1 = 0;
        $total_glp_dr = 0;
        $total_glp_dr1 = 0;
        $total_sum_total_grp = 0;
        $o_b_cr = 0;
        $o_b_dr = 0;

        $group = DB::table('tbl_account_group as group')
        ->select('group.id', 
            'group.group_code', 
            'group.group_name')
        ->WhereIn('group.id',[3,4])
        ->where('group.status','active')
        ->get();
        $j=0;

        foreach($group as $key=> $group_type1){
         
          $html .="  <tr>
          <td colspan='9' class='text-left' style='background-color:#99ebff;'><h5><b>".$group_type1->group_name."</b></h5></td>
      
          </tr>";

          $sub_group = DB::select('SELECT * FROM tbl_account_sub_group   WHERE group_id='.$group_type1->id.' AND status="active" ');
          foreach($sub_group  as $key=> $sub_group1){

              $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group='.$sub_group1->id.' AND status="active" ');

              foreach($gl_master as $key => $gl_datas){

                $opening_balance_value = OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->where('status','active')
                ->whereDate('created_at',$fromdate) 
                ->where('gl_id',$gl_datas->id)->first();
 /* dd($opening_balance_value); */
                $credit_note_debit_details = DB::table('tbl_journal_entry_details')
                ->select('credit','debit','id','gl_id')
                ->where('tbl_journal_entry_details.gl_id',$gl_datas->id)->where('is_approve', '1') ->whereDate('created_at',$fromdate)                  
                ->get(); 

                if($opening_balance_value!=''){
                  $opening_balance=$opening_balance_value->nu_open_amount;
                  $accounttype=$opening_balance_value->ch_open_type;
  
                }else{
                    $opening_balance=0;
                    $accounttype='Cr';
                }
                foreach($credit_note_debit_details as $jv_details){
                  if($jv_details->debit>0){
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
                         
                     }elseif($accounttype == 'Dr'){
                           $clb = $opening_balance-$jv_details->credit;
                           $accounttype=($clb>0 ? 'Dr': 'Cr');
  
                        }
  
                  }
                 
                  $opening_balance=abs($clb);
                  
                }
            

              if($accounttype == "Cr"){

                  $total_glp_cr += $opening_balance;
                  $total_glp_cr1 += $opening_balance;
  
                }elseif($accounttype == "Dr"){
  
                  $total_glp_dr += $opening_balance;
                  $total_glp_dr1 += $opening_balance;
  
                }



              }
                      
              $html .= "<tr>
              
              </tr>";

              $html .= "
              <tr>

              <td colspan='7' class='text-left'><h6><b>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp".$sub_group1->sub_account_group."</b></h6></td>

             
              <td class='text-right'>".(abs($total_glp_cr1-$total_glp_dr1) > 0 ? number_format(abs($total_glp_cr1-$total_glp_dr1),2) : '0.00')."</td>

              <td class='text-right'>".($total_glp_cr1-$total_glp_dr1 > 0 ? 'Cr' : ($total_glp_cr1-$total_glp_dr1 < 0 ? 'Dr' : '') )."</td>

              </tr>
              ";

              $accounttype1= ($total_glp_cr1-$total_glp_dr1 > 0 ? 'Cr' : ($total_glp_cr1-$total_glp_dr1 < 0 ? 'Dr' : '') );
                if($accounttype1 == "Cr"){

                  $subgroup_total_cr+=(abs($total_glp_cr1-$total_glp_dr1) > 0 ? abs($total_glp_cr1-$total_glp_dr1) : '0.00');

                }elseif($accounttype1 == "Dr"){

                   $subgroup_total_dr+=(abs($total_glp_cr1-$total_glp_dr1) > 0 ? abs($total_glp_cr1-$total_glp_dr1) : '0.00');

                }
            

              $debit = 0;
              $credit = 0;
              $sum_total_grp = 0;
              $total_glp_cr1 = 0;
              $total_glp_dr1 = 0;
          
             
          
            }

            $html .= "<tr>
            <td class='text-left' colspan='7'><h5><b>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp Total ".$group_type1->group_name."</b></h5></td>
           
              <td class='text-right'><b>".number_format(abs($subgroup_total_cr-$subgroup_total_dr),2)."</b></td>
              <td class='text-right'><b>".($subgroup_total_cr-$subgroup_total_dr > 0 ? 'Cr' : ($subgroup_total_cr-$subgroup_total_dr < 0 ? 'Dr' : '') )."</b></td>
            
              </tr>";
              
              $total[$j]['value']=abs($subgroup_total_cr-$subgroup_total_dr);
              $total[$j]['type']=($subgroup_total_cr-$subgroup_total_dr > 0 ? 'Cr' : ($subgroup_total_cr-$subgroup_total_dr < 0 ? 'Dr' : '') );
              $subgroup_total_cr = 0;
              $subgroup_total_dr = 0;
              $j++;
        }
        $PfofitAndLoss=0;
        if($total[0]['type']=='Cr'){
    
            $PfofitAndLoss=$total[0]['value']-$total[1]['value'];

            $html .= "<tr style='background-color:black; color:white'>
            <td class='text-left' colspan='7' ><h5><b>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp  ".( $PfofitAndLoss > 0 ? 'Profit' : 'Loss')." </b></h5></td>
         
            <td class='text-right'><b>".number_format(abs($PfofitAndLoss),2)."</b></td>
            <td class='text-right'><b></b></td>
            
            </tr>";
        }else if($total[0]['type']=='Dr'){
         
            $PfofitAndLoss=$total[0]['value']- $total[1]['value'];
         
            $html .= "<tr style='background-color:black; color:white'>
            <td class='text-left' colspan='7'><h5><b>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp ".( $PfofitAndLoss > 0 ? 'Profit' : 'Loss')."  </b></h5></td>
        
            <td class='text-right'><b>".number_format(abs($PfofitAndLoss),2)."</b></td>
            <td class='text-right'><b></b></td>
            
            </tr>";


        }

          $html .= "
              
          </tbody>
          </table>
          </div>
          </div>
          ";
            
          $return['html'] = $html;
          echo json_encode($return);die;

      } else if($type==1) {
        $final_array=array();
        $type_array=array();
        $sub_group_array=array();
        $gl_array=array();
        $common_array=array();
        $group_type = DB::table('tbl_account_type as type')
        ->leftJoin('tbl_account_group as group','type.group_id','=','group.id')
        ->select('type.id',
            'type.group_id',
            'type.type',
            'type.created_user', 
            'type.updated_user',
            'type.status', 
            'type.created_at', 
            'type.updated_at', 
            'group.group_code', 
            'group.group_name')
        ->where('type.status','active')
        ->whereIn('type.group_id',[3,4])
        ->get();

 

        $whole_sum_of_assets = 0;
        $sum_total_grp = 0;
        $sum_total_grp1 = 0;
        $expense = 0;
        $revenue = 0;
        $sum_total_subgroup = 0;


        $html ="";
        foreach($group_type as $key1=> $group_type1){

          



            $sub_group = DB::select('SELECT * FROM tbl_account_sub_group   WHERE type='.$group_type1->id.' AND status="active" And group_id IN(3,4) ');
            $total_type=0;

            foreach($sub_group as $key11=> $sub_group1){
             $total_subgroup=0;   
                $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group='.$sub_group1->id.' AND status="active" And account_group IN(3,4) ');
                
               foreach($gl_master as $key111 => $gl_data){
                   
                    $final_array[$group_type1->id]['type']=$group_type1->type;
                    $final_array[$group_type1->id]['type_id']=$group_type1->id;
                    $final_array[$group_type1->id]['account_group']=$sub_group1->group_id; 
                    $final_array[$group_type1->id]['account_group_name']=$group_type1->group_name;
                    $final_array[$group_type1->id]['group'][$key11]['group_name']=$sub_group1->sub_account_group; 
                    $final_array[$group_type1->id]['group'][$key11]['group_id']=$sub_group1->id; 
                    $final_array[$group_type1->id]['group'][$key11]['gl'][$key111]['gl_name']=$gl_data->gl_name; 
                    $final_array[$group_type1->id]['group'][$key11]['gl'][$key111]['gl_code']=$gl_data->gl_code; 
                    $final_array[$group_type1->id]['group'][$key11]['gl'][$key111]['gl_id']=$gl_data->id; 

                $credit_note_debit_details = DB::table('tbl_journal_entry_details')
                ->select('credit','debit','id','gl_id')
                ->where('tbl_journal_entry_details.gl_id',$gl_data->id)
                ->where('is_approve', '1')
                ->get(); 
    
                $total_credit=0;
                $total_debit=0;

                    $opening_balance1 = OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->where('status','active')
                      ->whereDate('created_at',$fromdate) 
                      ->where('gl_id',$gl_data->id)->first();
                      
                     if($opening_balance1!=''){
                        $opening_balance=$opening_balance1->nu_open_amount;
                        $accounttype=$opening_balance1->ch_open_type;
                      }else{
                          $opening_balance=0;
                          $accounttype='Cr';
                      }

                      foreach($credit_note_debit_details as $jv_details){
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
                      }
                     
                    $gl_array[$sub_group1->id][$gl_data->id]=$opening_balance;
                    $total_subgroup=$total_subgroup+$opening_balance;
                }
               $sub_group_array[$group_type1->id][$sub_group1->id]=($total_subgroup ? $total_subgroup : '0');
               $total_type=$total_type+$total_subgroup;
            }
             $type_array[$group_type1->id]= $total_type;
        }

        $arr = current($final_array);
        $account_group_first = $arr['account_group'];
        $account_group_change = 0;

        $whole_sum_of_assets = 0;
        $sum_total_grp = 0;
        $sum_total_grp1 = 0;
        $expense = 0;
        $revenue = 0;
        $sum_total_subgroup = 0;

        $html ="<h3 style='text-align: center;'><b>PROFIT & LOSS</b></h3>";
        foreach($final_array as $key=> $group_type1){
          $index_key[] = $key;

          $account_group_type = $group_type1['account_group'];
          $account_group_change = $group_type1['account_group'];

          if($account_group_first != $account_group_change){
 
            if($final_array[$index_key[array_key_last($index_key)-1]]['account_group'] == 3){
              $revenue += $whole_sum_of_assets;
            }elseif($final_array[$index_key[array_key_last($index_key)-1]]['account_group'] == 4){
              $expense += $whole_sum_of_assets;
            }
  
            $html .= "<dt>
            <hr style='border: 1px solid'/>
            <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$final_array[$index_key[array_key_last($index_key)-1]]['account_group_name']."</label> 
            <span style='float:right; margin-right: 1%;'>".number_format((float)$whole_sum_of_assets,2)."</span></li>  
            <hr style='border: 1px solid'/>
  
            </dt></br>";
  
  
            $account_group_first = $account_group_change;
  
            $sum_total_grp1 = 0;
            }
           

            
        $html .= "<hr style='border: 1px solid'/>
            <li style='list-style: none'><label>".$group_type1['type']."</label> 
            <span style='float:right'>".number_format((float)$type_array[$group_type1['type_id']],2)."</span></li>  
            <hr style='border: 1px solid'/>    
            <table class='table table-bordered'>";

          
            
          foreach($group_type1['group'] as $key=> $sub_group1){




            $total_grp=($sub_group_array[$group_type1['type_id']][$sub_group1['group_id']]? $sub_group_array[$group_type1['type_id']][$sub_group1['group_id']]:'0');
                        $html .= "<tr>
                        <th class='text-left' width='45%'>".$sub_group1['group_name']."</th>
                        <th class='text-left' width='45%'>GL Code</th>
                        <th class='text-right'>".number_format((float)$total_grp,2)."</th>
                     </tr>
                    <tbody>";
            foreach($sub_group1['gl'] as $key => $gl_data){
                $total_glp=($gl_array[$sub_group1['group_id']][$gl_data['gl_id']]? $gl_array[$sub_group1['group_id']][$gl_data['gl_id']]:'0');
                    $html .= "<tr>
                               <td  class='text-left'style='margin-right: 150px;' width='45%'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".ucfirst($gl_data['gl_name'])."</td>
                               <td  class='text-left'style='margin-right: 150px;' width='45%'>".ucfirst($gl_data['gl_code'])."</td>
                               <td class='text-right'>".number_format((float)$total_glp,2)."</td>
                              </tr>";
                    }
                    $html .= " </tbody>";

                    $whole_sum_of_assets += $total_grp;
                    $sum_total_grp1 += $total_grp;
                    $total_grp = 0;
        

          }

          $html .= " </table>
          </dd><dt>
            <hr style='border: 1px solid'/>
            <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['type']."</label> 
            <span style='float:right; margin-right: 1%;'>".number_format((float)$sum_total_grp1,2)."</span></li>  
            <hr style='border: 1px solid'/>
            </dt></dl></br>
            "; 
          
          
        }


        if($group_type1['account_group'] == 3){
          $revenue += $sum_total_grp1;
        }elseif($group_type1['account_group'] == 4){
          $expense += $sum_total_grp1;

        }

        $html .= "<dt>
        <hr style='border: 1px solid'/>
        <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['account_group_name']."</label> 
        <span style='float:right; margin-right: 1%;'>".number_format((float)$sum_total_grp1,2)."</span></li>  
        <hr style='border: 1px solid'/>
        </dt>";
        
        $value = $revenue - $expense;
        $html .="
        <dt>
        <hr style='border: 1px solid'/>
        <li style='list-style: none'><label style='margin-left: 1%;'>Profit</label> 
        <span style='float:right; margin-right: 1%;'>".($value > 0 ? number_format((float)$value,2) : '0' )."</span></li>  
        <hr style='border: 1px solid'/>
        </dt>
        ";

        $html .="
        <dt>
        <hr style='border: 1px solid'/>
        <li style='list-style: none'><label style='margin-left: 1%;'>Loss</label> 
        <span style='float:right; margin-right: 1%;'>".( $value < 0 ? number_format((float)abs($value),2) : '0')."</span></li>  
        <hr style='border: 1px solid'/>
        </dt>
        ";
          
        $return['html'] = $html;
        echo json_encode($return);die;

       }
       
        else{
        $html ="<h3 style='text-align: center;'><b>PROFIT & LOSS</b></h3>";
        $html .= "<table class='table table-bordered'>
                     <tr style='background:	#D3D3D3;'>
                        <th class='text-left' width='40%'>Financial Statement Classification</th>
                        <th class='text-right' width='20%'>GL Number</th>
                        <th class='text-left' width='30%'>GL Name</th>
                        <th class='text-right' width='10%'>Amout</th>
                     </tr>
                   ";

                   $group_type = DB::table('tbl_account_type as type')
                   ->leftJoin('tbl_account_group as group','type.group_id','=','group.id')
                   ->select('type.id',
                       'type.group_id',
                       'type.type',
                       'type.created_user', 
                       'type.updated_user',
                       'type.status', 
                       'type.created_at', 
                       'type.updated_at', 
                       'group.group_code', 
                       'group.group_name')
                   ->where('type.status','active')
                   ->whereIn('type.group_id',[3,4])
                   ->get();

                  $account_group_first = $group_type[0]->group_id;
                  $account_group_change = 0;
          
                  $whole_sum_of_assets = 0;
                  $sum_total_grp = 0;
                  $sum_total_grp1 = 0;
                  $revenue = 0;
                  $expense = 0;

                   foreach($group_type as $key1=> $group_type1){
                   
                    $account_group_change = $group_type1->group_id;

                    if($account_group_first != $account_group_change){

                      $index_key = $key1-1;

                      if($group_type[$index_key]->group_id == 3){
                        $revenue += $whole_sum_of_assets;
                      }elseif($group_type[$index_key]->group_id == 4){
                        $expense += $whole_sum_of_assets;
                      }


                      $html .= "<tr style='background:#D3D3D3;'>

                      <th class='text-left' colspan='2'>
                      Total ".$group_type[$index_key]->group_name."</th>

                      <th class='text-right' colspan='2'> 
                      ".number_format((float)$whole_sum_of_assets,2)."</th>
                      
                      </tr></br></br>"; 

                      $account_group_first = $account_group_change;
          
                      $sum_total_grp1 = 0;
                      }



                        $html .= "<tr style='background:	#D3D3D3 ;'>
                                <th class='text-left' colspan='4'>".ucfirst($group_type1->type)."</th>
                            </tr>";
                        $sub_group = DB::select('SELECT * FROM tbl_account_sub_group   WHERE type='.$group_type1->id.' AND status="active" And group_id IN(3,4) ');
                        foreach($sub_group as $key11=> $sub_group1){
                            $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group='.$sub_group1->id.' AND status="active" And account_group IN(3,4) ');
                        foreach($gl_master as $key111 => $gl_data){
                          
                          $credit_note_debit_details = DB::table('tbl_journal_entry_details')
                          ->select('credit','debit','id','gl_id')
                          ->where('tbl_journal_entry_details.gl_id',$gl_data->id)->where('is_approve', '1')
                          ->get(); 
              
                          $total_credit=0;
                          $total_debit=0;
          
                              $opening_balance1 = OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->where('status','active')
                                ->whereDate('created_at',$fromdate) 
                                ->where('gl_id',$gl_data->id)->first();
                                
                               if($opening_balance1!=''){
                                  $opening_balance=$opening_balance1->nu_open_amount;
                                  $accounttype=$opening_balance1->ch_open_type;
                                }else{
                                    $opening_balance=0;
                                    $accounttype='Cr';
                                }
          
                                foreach($credit_note_debit_details as $jv_details){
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
                                }

                           $html .= "<tr>
                                <td  class='text-left' >".ucfirst($sub_group1->sub_account_group)."</td>
                                <td  class='text-right' >".ucfirst($gl_data->gl_code)."</td>
                                <td  class='text-left' >".ucfirst($gl_data->gl_name)."</td>
                                <td  class='text-right' >".number_format((float)$opening_balance,2)."</td>
                               </tr>";

                               $whole_sum_of_assets += $opening_balance;
                               $sum_total_grp1 += $opening_balance;
                               $sum_total_grp = 0;

                            }
                        }
                    }

                    if($group_type1->group_id == 3){
                      $revenue += $sum_total_grp1;
                    }elseif($group_type1->group_id == 4){
                      $expense += $sum_total_grp1;
            
                    }



                     $html .= "<tr style='background:#D3D3D3;'>

                        <th class='text-left' colspan='2'>
                        Total ".$group_type[$key1]->group_name."</th>
  
                        <th class='text-right' colspan='2'> 
                        ".number_format((float)$sum_total_grp1,2)."</th>
                        
                        </tr></br></br>"; 

                        $value = $revenue - $expense;

                        $html .="
                        <tr style='background:#D3D3D3;'>
                        <th class='text-left' colspan='2'>Profit</th> 
                        <th class='text-right' colspan='2'> ".($value > 0 ? number_format((float)$value,2) : '0' )."</th>
                        </tr>
                        ";
                
                        $html .="
                        <tr style='background:#D3D3D3;'>
                        <th class='text-left' colspan='2'>Loss</label> 
                        <th class='text-right' colspan='2'> ".( $value < 0 ? number_format((float)abs($value),2) : '0')."</th>
                        </tr>
                        ";

            $html .= " </table>";
            $return['html'] = $html;
            echo json_encode($return);die;
          }
          
        
   
    }

    public function get_gl($acd)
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
