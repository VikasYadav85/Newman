 <br>
 <br>
 <br>
 <br>
 <br>
<table>
    <thead> 
		<tr style="background:#25258e; color:white;">
	                 <th style="background:#25258e; color:white;">Transaction No. </th>
                   <th style="background:#25258e; color:white;">Transaction Date </th>
                   <th style="background:#25258e; color:white;">Reference Type </th>
                   <th style="background:#25258e; color:white;">Reference No.</th>
                   <th style="background:#25258e; color:white;">Reference Date</th>
                   <th style="background:#25258e; color:white;">Amount</th>
                   
        </tr> 
    </thead>  
	<tbody>
		@php 
		$total_amounts = 0; 
        @endphp
	 
				  

			@foreach($credit_cus_vender_details as $cs_details) 
			@php
			    $total_amounts+=($cs_details->debit ? $cs_details->debit : ($cs_details->credit )) ;
			@endphp
	
			<tr>  
			<td class="font-weight-bold text-justify text-right">{{ ($cs_details->transaction_code ? $cs_details->transaction_code : ($cs_details->refrence_code)) }} </td> 
			  <td class="font-weight-bold text-justify text-right">{{ date("d M Y", strtotime($cs_details->date))}} </td> 
                <td class="font-weight-bold text-justify text-left">{{$cs_details->reference_type}} </td> 
			   <td class="font-weight-bold text-justify text-left">{{ $cs_details->refrence_code }} </td> 
			  <td class="font-weight-bold text-justify text-left">{{ date("d M Y", strtotime($cs_details->approved_date)) }} </td>
			  <td class="font-weight-bold text-justify text-right">{{number_format(($cs_details->debit ? $cs_details->debit : ($cs_details->credit )),2)}} </td> 
			 
			</tr> 
			@endforeach
			 <tr> 
			<th colspan='5' class="font-weight-bold text-justify text-right" >Total</th>
			<th class="font-weight-bold text-justify text-right">{{  number_format($total_amounts,2) }} </th>
			 
             </tr> 
	 </tbody>   
	   
</table>
<br>
