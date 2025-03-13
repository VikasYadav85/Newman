 <br>
 <br>
 <br>
 <br>
 <br>
<table>
    <thead> 
		<tr style='min-width:100px; text-align: left;' class='text-left'>
	                 <th style='min-width:100px; text-align: left;' class='text-left'>Transaction No. </th>
                   <th style='min-width:100px; text-align: left;' class='text-left'>Transaction Date </th>
                   <th style='min-width:100px; text-align: left;' class='text-left'>Reference </th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Debit</th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Credit</th>
                   <th style='min-width:100px; text-align: left;' class='text-right'>Closing Balance</th>
                   <th style='min-width:100px; text-align: left;' class='text-left'>Balance Type</th>
        </tr> 
    </thead>  
	<tbody>
		@php 
		 $total_credit=0;
		 $total_debit=0;
		 $clb=0;

		 $opening_balance=0;
		 $accounttype= '';

@endphp
	@if($opening_balance1!='') 
                   @php $opening_balance=$opening_balance1->nu_open_amount;
                     $accounttype=$opening_balance1->ch_open_type;  @endphp 
                   @else 
				   @php       
				     $opening_balance=0;
                   $accounttype='Cr';
					 @endphp
					  
                  
                   @endif
				 
				   <tr>
                   <td class='font-weight-bold  text-left ' > </td> 
                   <td class='font-weight-bold  text-left ' > </td> 
                   <td class='font-weight-bold  text-left ' >Opening Balance</td> 
                   <td class='font-weight-bold  text-right ' ></td> 
                   <td class='font-weight-bold  text-right ' >  </td> 
                   <td class='font-weight-bold  text-right ' >{{number_format($opening_balance,2)}}</td> 
                   <td class='font-weight-bold  text-left ' >{{  $accounttype }} </td>  
				   </tr>

			@foreach($reversal_journal as $jv_details) 
				@if($jv_details->debit) 
					@if($accounttype=='Cr') 
					@php   $clb = $opening_balance-$jv_details->debit;
					   $accounttype=($clb>0 ? 'Cr':'Dr');   @endphp
					@else 
					@php   $clb = $opening_balance+$jv_details->debit;  @endphp
					@endif 
				@else
					  	@if($accounttype=='Cr') 
						  @php	$clb = $opening_balance+$jv_details->credit;  @endphp
				   		@else 
						   @php	 $clb = $opening_balance-$jv_details->credit;
						 $accounttype=($clb>0 ? 'Dr':'Cr');  @endphp
					    @endif

				@endif

				@php	$total_credit+=$jv_details->credit;
				$total_debit+=$jv_details->debit;
				$opening_balance=abs($clb);  @endphp
	
			<tr>
				
			  <td class="font-weight-bold text-justify text-left">{{ $jv_details->journal_code ; }} </td>
		   
			  <td class="font-weight-bold text-justify text-left">{{ date("d-m-Y", strtotime($jv_details->journal_date)) }} </td>
			  <td class="font-weight-bold text-justify text-left"> {{$jv_details->post_reference}}</td>

			   
			  <td class="font-weight-bold text-justify text-right">{{ number_format($jv_details->debit,2) }} </td> 
			  <td class="font-weight-bold text-justify text-right">{{ number_format($jv_details->credit,2) }} </td> 
                   <td class="font-weight-bold text-justify text-right">{{ number_format(abs($clb),2) }} </td> 
				   <td class="font-weight-bold text-justify text-left">{{ $accounttype }}  </td>  
			  
			</tr> 
			@endforeach
			 <tr> 
			<th colspan='3' class="font-weight-bold text-justify text-left" >Total</th>
			<th class="font-weight-bold text-justify text-right">{{  number_format($total_debit,2) }} </th>
			<th class="font-weight-bold text-justify text-right">{{  number_format($total_credit,2) }} </th>
			<th class="font-weight-bold text-justify text-right">{{  number_format($opening_balance,2) }} </th>
			<th  class="font-weight-bold text-justify text-left">{{ $accounttype }}  </th>
             </tr> 
	 </tbody>   
	   
</table>
<br>
