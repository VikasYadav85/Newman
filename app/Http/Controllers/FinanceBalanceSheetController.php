<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\GLMasterModel;
use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
class FinanceBalanceSheetController extends Controller
{
    public function view()
    {
        return view('Report.finance_balance_sheet');
    }

    public function get_gl_balance_sheet($acd)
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

    public function get_balance_sheet_report(Request $request)
    {
      $type = $request->input('type');
      $fromdate = $request->input('fromdate');
      $gl_ids = $request->input('gl_id'); // Array of gl_ids
      $account_division = $request->input('account_division'); 
      if ($gl_ids !== null && is_array($gl_ids)) {
        $gl_id = implode(',', $gl_ids);
    } else {
        $gl_id = ''; // Or any default value you want to assign
    }     
       

     // dd($type,$fromdate,$account_division,$gl_id);
      $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();

      if($type==0){
        $final_array=array();
        $type_array=array();
        $sub_group_array=array();
        $accounttype_array = array();
        $gl_array=array();
        $common_array=array();

        $sub_group_c_and_d_array = array();
        $credit_array = array();
        $debit_array = array();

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
        ->whereIn('type.group_id',[1,2,5])
        ->get();
//dd($group_type);
        foreach($group_type as $key1=> $group_type1){
          $total_type=0;

          $sub_group = DB::select('SELECT * FROM tbl_account_sub_group   WHERE type='.$group_type1->id.' AND status="active" And group_id IN(1,2,5) ');
            
            foreach($sub_group as $key11=> $sub_group1){

              $total_subgroup=0;   
              
             
              if($gl_id!=''){
                
                 $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_group IN(1,2,5) AND id IN('.$gl_id.') ');
                                 
              }else{ 
               if($account_division==0){
               
                $gl_master = DB::select('SELECT * FROM tbl_gl_master WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_division IN (1,2) AND account_group IN (1,2,5)');
               }else {
                
                $gl_master = DB::select('SELECT * FROM tbl_gl_master WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_division = '.$account_division.' AND account_group IN (1,2,5)');
 
               } 
              }

              
            
            //  dd($gl_master);
                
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
                  ->where('tbl_journal_entry_details.gl_id',$gl_data->id)->where('is_approve', '1') 
                  ->get(); 
                // dd($credit_note_debit_details);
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
                  
                  $accounttype_array[$sub_group1->id][$gl_data->id] = $accounttype;

                  $total_subgroup=$total_subgroup+$opening_balance;

                  if($accounttype == 'Cr'){
                    if(empty($credit_array[$sub_group1->id])){
                      $credit_array[$sub_group1->id] = $opening_balance;
                    }else{
                      $credit_array[$sub_group1->id] += $opening_balance;
  
                    }
  
                  }elseif($accounttype == 'Dr'){
                    if(empty($debit_array[$sub_group1->id])){
                      
                      $debit_array[$sub_group1->id] = $opening_balance;
                    }else{
                      $debit_array[$sub_group1->id] += $opening_balance;
  
                    }
                  }

                }

               $sub_group_array[$group_type1->id][$sub_group1->id]=($total_subgroup ? $total_subgroup : '0');
               $total_type=$total_type+$total_subgroup;
              
               $calculate_value = (!empty($credit_array[$sub_group1->id]) ? $credit_array[$sub_group1->id] : '0' ) - (!empty($debit_array[$sub_group1->id]) ? $debit_array[$sub_group1->id] : '0');

               $sub_group_c_and_d_array[$group_type1->id][$sub_group1->id][0] = abs($calculate_value);
               $sub_group_c_and_d_array[$group_type1->id][$sub_group1->id][1] = ($calculate_value > 0 ? 'Cr' : ($calculate_value < 0 ? 'Dr' : ''));

            }

             $type_array[$group_type1->id]= $total_type;
        }

        $arr = current($final_array);
        $account_group_first = $arr['account_group'];
        $account_group_change = 0;

        $html ="<h3 style='text-align: center;'><b>BALANCE SHEET</b></h3>
        <div class='row'>
        <div class='col'>";

        $whole_sum_of_assets = 0;
        $sum_total_grp = 0;
        $sum_total_grp_cr = 0;
        $sum_total_grp_dr = 0;
        $sum_total_grp1 = 0;

        foreach($final_array as $key=> $group_type1){
          $index_key[] = $key;
          
          $account_group_type = $group_type1['account_group'];
          $account_group_change = $group_type1['account_group'];
          if($account_group_first != $account_group_change){

            $html .= "<dt>
            <hr style='border: 1px solid'/>
            <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$final_array[$index_key[array_key_last($index_key)-1]]['account_group_name']."</label> 
            <span style='float:right; margin-right: 1%;'>".number_format((float)abs($whole_sum_of_assets) ,2)."</span></li>  
            <hr style='border: 1px solid'/>
            </dt></br>"; 

            $account_group_first = $account_group_change;
            $sum_total_grp1 = 0;
          }

          $html .= "<dl>
          <dt>".$group_type1['type']."</dt>
          </dl><dd><table class='table'>";
            
          foreach($group_type1['group'] as $key=> $sub_group1){

            $total_grp=($sub_group_array[$group_type1['type_id']][$sub_group1['group_id']]? $sub_group_array[$group_type1['type_id']]
            [$sub_group1['group_id']]:'0');

            $html .= "<tbody>
            <tr>
            <td class='text-left' width='45%'>".$sub_group1['group_name']."</td>";
            if($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Cr"){
            $html .= "
            <td class='text-right'>(".number_format((float)$sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0],2).")</td>
            </tr>";
            }elseif($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Dr"){
              $html .= "
              <td class='text-right'>".number_format((float)$sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0],2)."</td>
              </tr>";
            }else{
              $html .= "
              <td class='text-right'>".number_format((float)$sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0],2)."</td>
              </tr>";
            }

            if($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Cr"){

              $sum_total_grp_cr = $sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0];
            
            }elseif($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Dr"){

              $sum_total_grp_dr = $sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0];

            }


            $sum_total_grp += $total_grp;
          }

          $sum_total_grp_value = $sum_total_grp_cr - $sum_total_grp_dr;


          if($sum_total_grp_value > 0){
            $html .= "</table>
            </dd><dt>
            <hr style='border: 1px solid'/>
            <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['type']."</label> 
            <span style='float:right; margin-right: 1%;'>(".number_format((float)abs($sum_total_grp_value),2).")</span></li>  
            <hr style='border: 1px solid'/>
            </dt></br>"; 
            }elseif($sum_total_grp_value < 0){
              $html .= "</table>
              </dd><dt>
              <hr style='border: 1px solid'/>
              <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['type']."</label> 
              <span style='float:right; margin-right: 1%;'>".number_format((float)abs($sum_total_grp_value),2)."</span></li>  
              <hr style='border: 1px solid'/>
              </dt></br>"; 
            }elseif($sum_total_grp_value == 0){
              $html .= "</table>
              </dd><dt>
              <hr style='border: 1px solid'/>
              <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['type']."</label> 
              <span style='float:right; margin-right: 1%;'>".number_format((float)abs($sum_total_grp_value),2)."</span></li>  
              <hr style='border: 1px solid'/>
              </dt></br>"; 
            }

            $whole_sum_of_assets += $sum_total_grp_value;
            $sum_total_grp1 += $sum_total_grp_value;
            $sum_total_grp_value = 0;
            $sum_total_grp_cr = 0;
            $sum_total_grp_dr = 0;

        }
          
        $html .= "<dt>
        <hr style='border: 1px solid'/>
        <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$final_array[$index_key[array_key_last($index_key)]]['account_group_name']."</label> 
        <span style='float:right; margin-right: 1%;'>".number_format((float)abs($sum_total_grp1),2)."</span></li>  
        <hr style='border: 1px solid'/>
        </dt>
        </dl></br></br>
        </div>
        </div>";
          
        $return['html'] = $html;
        echo json_encode($return);die;

      } 
      elseif($type==1) {

        $final_array=array();
        $type_array=array();
        $sub_group_array=array();
        $accounttype_array = array();
        $gl_array=array();
        $common_array=array();

        $sub_group_c_and_d_array = array();
        $credit_array = array();
        $debit_array = array();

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
        ->whereIn('type.group_id',[1,2,5])
        ->get();

        foreach($group_type as $key1=> $group_type1){
          $total_type=0;

          $sub_group = DB::select('SELECT * FROM tbl_account_sub_group   WHERE type='.$group_type1->id.' AND status="active" And group_id IN(1,2,5) ');

            foreach($sub_group as $key11=> $sub_group1){

              $total_subgroup=0; 
              
              if($gl_id!=''){
                
                $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_group IN(1,2,5) AND id IN('.$gl_id.') ');
                                
             }else{ 
              if($account_division==0){
              
               $gl_master = DB::select('SELECT * FROM tbl_gl_master WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_division IN (1,2) AND account_group IN (1,2,5)');
              }else {
               
               $gl_master = DB::select('SELECT * FROM tbl_gl_master WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_division = '.$account_division.' AND account_group IN (1,2,5)');

              } 
             }

            //  $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group='.$sub_group1->id.' AND status="active" And account_group IN(1,2,5) ');
                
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
                     
                $gl_array[$sub_group1->id][$gl_data->id]=$opening_balance;

                $accounttype_array[$sub_group1->id][$gl_data->id] = $accounttype;

                $total_subgroup = $total_subgroup+$opening_balance;

                if($accounttype == 'Cr'){
                  if(empty($credit_array[$sub_group1->id])){
                    $credit_array[$sub_group1->id] = $opening_balance;
                  }else{
                    $credit_array[$sub_group1->id] += $opening_balance;

                  }

                }elseif($accounttype == 'Dr'){
                  if(empty($debit_array[$sub_group1->id])){
                    
                    $debit_array[$sub_group1->id] = $opening_balance;
                  }else{
                    $debit_array[$sub_group1->id] += $opening_balance;

                  }
                }

              }

              $sub_group_array[$group_type1->id][$sub_group1->id]=($total_subgroup ? $total_subgroup : '0');

              $total_type=$total_type+$total_subgroup;


              $calculate_value = (!empty($credit_array[$sub_group1->id]) ? $credit_array[$sub_group1->id] : '0' ) - (!empty($debit_array[$sub_group1->id]) ? $debit_array[$sub_group1->id] : '0');

              $sub_group_c_and_d_array[$group_type1->id][$sub_group1->id][0] = abs($calculate_value);
              $sub_group_c_and_d_array[$group_type1->id][$sub_group1->id][1] = ($calculate_value > 0 ? 'Cr' : ($calculate_value < 0 ? 'Dr' : ''));

            }
          $type_array[$group_type1->id]= $total_type;
        }
        // dd($sub_group_c_and_d_array);
        $arr = current($final_array);
        $account_group_first = $arr['account_group'];
        $account_group_change = 0;

        $html ="<h3 style='text-align: center;'><b>BALANCE SHEET</b></h3>";

        $whole_sum_of_assets = 0;
        $sum_total_grp = 0;
        $sum_total_grp_cr = 0;
        $sum_total_grp_dr = 0;
        $sum_total_grp1 = 0;

        foreach($final_array as $key=> $group_type1){
          $index_key[] = $key;
          
          $account_group_type = $group_type1['account_group'];
          $account_group_change = $group_type1['account_group'];

          if($account_group_first != $account_group_change){

            $html .= "<dt>
            <hr style='border: 1px solid'/>
            <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$final_array[$index_key[array_key_last($index_key)-1]]['account_group_name']."</label> 
            <span style='float:right; margin-right: 1%;'>".number_format((float)abs($whole_sum_of_assets),2)."</span></li>  
            <hr style='border: 1px solid'/>
            </dt></br>"; 

            $account_group_first = $account_group_change;

            $sum_total_grp1 = 0;

          }


          $html .= "<hr style='border: 1px solid'/>
          <li style='list-style: none'><label>".$group_type1['type']."</label> </li>  
          <hr style='border: 1px solid'/>    
          <table class='table table-bordered'>";

          foreach($group_type1['group'] as $key=> $sub_group1){

            $total_grp=($sub_group_array[$group_type1['type_id']][$sub_group1['group_id']]? $sub_group_array[$group_type1['type_id']][$sub_group1['group_id']]:'0');

            $html .= "<tr>
            <th class='text-left' width='45%'>".$sub_group1['group_name']."</th>
            <th class='text-left' width='45%'>GL Code</th>";
            if($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Cr"){
              $html .= "<th class='text-right'>(".number_format((float)$sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0],2).")</th>
              </tr>
              <tbody>";
            }elseif($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Dr"){
              $html .= "<th class='text-right'>".number_format((float)$sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0],2)."</th>
              </tr>
              <tbody>";
            }else{
              $html .= "<th class='text-right'>".number_format((float)$sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0],2)."</th>
              </tr>
              <tbody>";
            }
            

            if($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Cr"){

              $sum_total_grp_cr = $sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0];
            
            }elseif($sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][1] == "Dr"){

              $sum_total_grp_dr = $sub_group_c_and_d_array[$group_type1['type_id']][$sub_group1['group_id']][0];

            }
            

            $sum_total_grp += $total_grp;

            foreach($sub_group1['gl'] as $key => $gl_data){

              $total_glp=($gl_array[$sub_group1['group_id']][$gl_data['gl_id']]? $gl_array[$sub_group1['group_id']][$gl_data['gl_id']]:'0');
              $html .= "<tr>
              
              <td  class='text-left'style='margin-right: 150px;' width='45%'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".ucfirst($gl_data['gl_name'])."</td>
              <td  class='text-left'style='margin-right: 150px;' width='45%'>".ucfirst($gl_data['gl_code']) ."</td>";

              if($total_glp > 0 && $accounttype_array[$sub_group1['group_id']][$gl_data['gl_id']] == "Cr"){
              $html .= "<td class='text-right'>(".number_format((float)$total_glp,2).")</td>
              </tr>";
              }elseif($total_glp < 0 && $accounttype_array[$sub_group1['group_id']][$gl_data['gl_id']] == "Dr"){
                $html .= "<td class='text-right'>".number_format((float)$total_glp,2)."</td>
                </tr>";
              }else{
                $html .= "<td class='text-right'>".number_format((float)$total_glp,2)."</td>
                </tr>";
              }
              
            }
            $html .= " </tbody>";
          }
          $sum_total_grp_value = $sum_total_grp_cr - $sum_total_grp_dr;

          if($sum_total_grp_value > 0){
          $html .= "</table>
          </dd><dt>
          <hr style='border: 1px solid'/>
          <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['type']."</label> 
          <span style='float:right; margin-right: 1%;'>(".number_format((float)abs($sum_total_grp_value),2).")</span></li>  
          <hr style='border: 1px solid'/>
          </dt></br>"; 
          }elseif($sum_total_grp_value < 0){
            $html .= "</table>
            </dd><dt>
            <hr style='border: 1px solid'/>
            <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['type']."</label> 
            <span style='float:right; margin-right: 1%;'>".number_format((float)abs($sum_total_grp_value),2)."</span></li>  
            <hr style='border: 1px solid'/>
            </dt></br>"; 
          }elseif($sum_total_grp_value == 0){
            $html .= "</table>
            </dd><dt>
            <hr style='border: 1px solid'/>
            <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$group_type1['type']."</label> 
            <span style='float:right; margin-right: 1%;'>".number_format((float)abs($sum_total_grp_value),2)."</span></li>  
            <hr style='border: 1px solid'/>
            </dt></br>"; 
          }

          $whole_sum_of_assets += $sum_total_grp_value;
          $sum_total_grp1 += $sum_total_grp_value;
          $sum_total_grp_value = 0;
          $sum_total_grp_cr = 0;
          $sum_total_grp_dr = 0;


        }

        $html .= "<dt>
        <hr style='border: 1px solid'/>
        <li style='list-style: none'><label style='margin-left: 1%;'>Total ".$final_array[$index_key[array_key_last($index_key)]]['account_group_name']."</label> 
        <span style='float:right; margin-right: 1%;'>".number_format((float)abs($sum_total_grp1),2)."</span></li>  
        <hr style='border: 1px solid'/>
        </dt>
        </dl></br></br>
        </div>
        </div>";
          
        $return['html'] = $html;
        echo json_encode($return);die;

      }elseif($type==2){

        $html ="<h3 style='text-align: center;'><b>BALANCE SHEET</b></h3>";
        $html .= "<table class='table table-bordered'>
        <tr style='background:	#D3D3D3;'>
        <th class='text-left' width='40%'>Financial Statement Classification</th>
        <th class='text-right' width='20%'>GL Number</th>
        <th class='text-left' width='30%'>GL Name</th>
        <th class='text-right' width='10%'>Amout</th>
        </tr>";
        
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
        ->whereIn('type.group_id',[1,2,5])
        ->get();

        $account_group_first = $group_type[0]->group_id;
        $account_group_change = 0;

        $whole_sum_of_assets = 0;
        $sum_total_grp = 0;
        $sum_total_grp1 = 0;
        $gl_credit = 0;
        $gl_debit = 0;

        foreach($group_type as $key1=> $group_type1){

          $account_group_change = $group_type1->group_id;

          if($account_group_first != $account_group_change){

            $index_key = $key1-1;

            if($gl_credit - $gl_debit > 0){
              $html .= "<tr style='background:#D3D3D3;'>
              <th class='text-left' colspan='2'>Total ".$group_type[$index_key]->group_name."</th>
              <th class='text-right' colspan='2'>(".number_format((float)(abs($gl_credit - $gl_debit)),2).")</th> ";
            }elseif($gl_credit - $gl_debit < 0){
              $html .= "<tr style='background:#D3D3D3;'>
              <th class='text-left' colspan='2'>Total ".$group_type[$index_key]->group_name."</th>
              <th class='text-right' colspan='2'>".number_format((float)(abs($gl_credit - $gl_debit)),2)."</th> ";
  
            }else{
              $html .= "<tr style='background:#D3D3D3;'>
              <th class='text-left' colspan='2'>Total ".$group_type[$index_key]->group_name."</th>
              <th class='text-right' colspan='2'>".number_format((float)(abs($gl_credit - $gl_debit)),2)."</th> ";
  
            }

            $html .= "</tr></br></br>"; 

            $account_group_first = $account_group_change;
            $sum_total_grp1 = 0;
            $gl_credit = 0;
            $gl_debit = 0;


          }


          $html .= "<tr style='background:	#D3D3D3 ;'>
          <th class='text-left' colspan='4'>".ucfirst($group_type1->type)."</th>
          </tr>";

          $sub_group = DB::select('SELECT * FROM tbl_account_sub_group   WHERE type='.$group_type1->id.' AND status="active" And group_id IN(1,2,5) ');

          foreach($sub_group as $key11=> $sub_group1){
            if($gl_id!=''){
                
              $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_group IN(1,2,5) AND id IN('.$gl_id.') ');
                              
                }else{ 
                  if($account_division==0){
                  
                  $gl_master = DB::select('SELECT * FROM tbl_gl_master WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_division IN (1,2) AND account_group IN (1,2,5)');
                  }else {
                  
                  $gl_master = DB::select('SELECT * FROM tbl_gl_master WHERE account_sub_group = '.$sub_group1->id.' AND status = "active" AND account_division = '.$account_division.' AND account_group IN (1,2,5)');

                  } 
                }
           // $gl_master = DB::select('SELECT * FROM tbl_gl_master   WHERE account_sub_group='.$sub_group1->id.' AND status="active" And account_group IN(1,2,5) ');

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
                <td  class='text-left' >".ucfirst($gl_data->gl_name)."</td>";
                if($opening_balance > 0 && $accounttype == "Cr"){
                  $html .= "<td  class='text-right'>(".number_format((float)$opening_balance,2).")</td></tr>";
                  
                }else{
                  $html .= "<td  class='text-right'>".number_format((float)$opening_balance,2)."</td></tr>";

                }
                

                $whole_sum_of_assets += $opening_balance;
                $sum_total_grp1 += $opening_balance;
                $sum_total_grp = 0;

                if($accounttype == 'Cr'){
                    $gl_credit += $opening_balance;

                }elseif($accounttype == 'Dr'){
                    $gl_debit += $opening_balance;

                }


              }
            }
                        
                        
          }
          $html .= "<tr style='background:#D3D3D3;'>
          <th class='text-left' colspan='2'>Total ".$group_type[$key1]->group_name."</th>";
          if($gl_credit - $gl_debit > 0){
          
          $html .= " <th class='text-right' colspan='2'>(".number_format((float)(abs($gl_credit - $gl_debit)),2).")</th> ";
          }elseif($gl_credit - $gl_debit < 0){
          $html .= " <th class='text-right' colspan='2'>".number_format((float)(abs($gl_credit - $gl_debit)),2)."</th> ";

          }else{
          $html .= " <th class='text-right' colspan='2'>".number_format((float)(abs($gl_credit - $gl_debit)),2)."</th> ";

          }
          
          $html .= " </tr></tr></table>";

        }
          
      $return['html'] = $html;
      echo json_encode($return);die; 

    }
      
}
