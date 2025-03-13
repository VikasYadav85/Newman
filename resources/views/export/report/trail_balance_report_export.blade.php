
<br>
<br>
<br>
<br>
<br>
<table>
    
	@if($type == 1)
    <thead>
             <tr>
              <td colspan='9' class='text-center'><b>{{$company_name->company_name}}</b> </td>
              </tr>
              <tr>
              <td colspan='9' class='text-center'><h5><b>Trial Balance</b></h5></td>
              </tr>
              
              <tr>
              <td colspan='9' class='text-center'><h5><b>{{$fromdate}} to {{$todate}}</b></h5></td>
              </tr>
              <tr  style='height: 50px;'>
              </tr>
       <tr style="background:#25258e; color:white;">
            <th colspan='5' style="background:#25258e; color:white;" class='text-center'>Particulars</th>
            <th style="background:#25258e; color:white;" >Opening Balance</th>
            <th style="background:#25258e; color:white;" >BL Type</th>
            <th style="background:#25258e; color:white;" >Debit</th>
            <th style="background:#25258e; color:white;" >Credit</th>
            <th style="background:#25258e; color:white;" >Closing Balance</th>
            <th style="background:#25258e; color:white;" >BL Type</th>
       </tr>
    </thead>
    <tbody>
            
       @php 
            $debit = 0;
            $credit = 0;
       @endphp
    @foreach($credit_note_debit_details as $fkey=> $jv_details)
    
                <?php
                    $opening_balance_value = DB::table('tbl_opening_balance_f_y')->select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')->where('status','active')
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



                    if( $accounttype == "Cr")
                    {

                    $total_glp_cr += $opening_balance;

                    }
                    elseif( $accounttype == "Dr")
                    {

                    $total_glp_dr += $opening_balance;

                    }
                ?>

                            <tr>
                              <td class='text-left'>{{ucfirst(isset($gl_master[0])? $gl_master[0]->group_name:'')}}</td>
                              <td class='text-left'>{{ucfirst(isset($gl_master[0])? $gl_master[0]->sub_account_group:'')}}</td>
                              <td class='text-left'>{{ucfirst(isset($gl_master[0])? $gl_master[0]->gl_code:'')}}</td>

                              <td colspan='2' class='text-left'>{{ucfirst(isset($gl_master[0])? $gl_master[0]->gl_name:'')}}</td>
        
                              <td class='text-right'>{{($opening_balance_value != null ? number_format((float)$opening_balance_value->nu_open_amount,2) : '0.00')}}</td>
    
                              <td class='text-right'>{{($opening_balance_value != null && $opening_balance_value->nu_open_amount > 0 ? $opening_balance_value->ch_open_type : '')}}</td>
    
                              <td class='text-right'>{{number_format((float)$jv_details->debit,2)}}</td>
    
                              <td class='text-right'>{{number_format((float)$jv_details->credit,2)}}</td>
    
                              <td class='text-right'>{{( $opening_balance > 0 ? number_format( $opening_balance,2) : '0.00')}}</td>
    
                              <td class='text-right'> {{ $accounttype}}</td>
    
                            </tr>
      @endforeach
   
    <tr>
        <td colspan='7'></td>
        <td class='font-weight-bold  text-left'><b>{{number_format($total_debit,2)}}</b></td>
        <td class='font-weight-bold  text-left'><b>{{number_format($total_credit,2)}}</b></td>
        <td class='font-weight-bold  text-left'><b>{{number_format(abs($total_glp_cr-$total_glp_dr),2)}}</b></td>
    </tr>

    </tbody>    
    @endif
    @if($type == 0)
    <thead>
              <tr>
               <td colspan='9' class='text-center'><b>{{$company_name->company_name}}</b> </td>
              </tr>
              <tr>
              <td colspan='9' class='text-center'><h5><b>Trial Balance</b></h5></td>
              </tr>
              
              <tr>
              <td colspan='9' class='text-center'><h5><b>{{$fromdate}} to {{$todate}}</b></h5></td>
              </tr>
              <tr  style='height: 50px;'>
              </tr>

    <tr style="background:#25258e; color:white;" >
    <th colspan='3' style="background:#25258e; color:white;" >Particulars</th>
    <th style="background:#25258e; color:white;" >Opening Balance</th>
    <th style="background:#25258e; color:white;" >BL Type</th>
    <th style="background:#25258e; color:white;" >Debit</th>
    <th style="background:#25258e; color:white;" >Credit</th>
    <th style="background:#25258e; color:white;" >Closing Balance</th>
    <th style="background:#25258e; color:white;" >BL Type</th>
    </tr>
    </thead>
    <tbody>
       @foreach($group as $key=> $gl_datas)
            <?php
                  $opening_balance_value =DB::table('tbl_opening_balance_f_y')
                        ->select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')
                        ->where('status','=','active')
                        ->whereBetween('created_at', [$fromdate, $todate])
                        ->where('gl_id',$gl_datas->gl_master_id)->first();                  

                          $creditNoteDebitDetails = DB::table('tbl_journal_entry_details')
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
                       ?>
                        <tr>
                
                            <td colspan='3' class='text-left'><h6><b>{{$gl_datas->sub_account_group }}</b></h6></td>
            
                            <td class='text-right'>{{number_format(abs($o_b_cr-$o_b_dr),2)}}</td>
            
                            <td class='text-right'>{{($o_b_cr-$o_b_dr > 0 ? 'Cr' : ($o_b_cr-$o_b_dr < 0 ? 'Dr' : ''))}}</td>
            
                            <td class='text-right'>{{number_format((float)$debit,2)}}</td>
            
                            <td class='text-right'>{{number_format((float)$credit,2)}}</td>
            
                            <td class='text-right'>{{($sum_total_grp > 0 ? number_format(abs($total_glp_cr1-$total_glp_dr1),2) : '0.00')}}</td>
            
                            <td class='text-right'>{{($total_glp_cr1-$total_glp_dr1 > 0 ? 'Cr' : ($total_glp_cr1-$total_glp_dr1 < 0 ? 'Dr' : '') )}}</td>
        
                        </tr>

                        @php 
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
                        @endphp
          @endforeach
    
            <tr>
                <td colspan='5'></td>
                <td class='font-weight-bold  text-left'><b>{{number_format($total_debit,2)}}</b></td>
                <td class='font-weight-bold  text-left'><b>{{number_format($total_credit,2)}}</b></td>
                <td class='font-weight-bold  text-left'><b>{{number_format(abs($total_glp_cr-$total_glp_dr),2)}}</b></td>
            </tr>

    </tbody>   
    @endif
</table>











