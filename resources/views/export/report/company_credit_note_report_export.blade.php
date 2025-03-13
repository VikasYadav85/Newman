
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
      
			<th style="background:#25258e; color:white;" >Return No.</th>
			<th style="background:#25258e; color:white;" > Return Date</th>
			<th style="background:#25258e; color:white;" >Return Value</th>
			<th style="background:#25258e; color:white;" >Credit Note</th>
			<th style="background:#25258e; color:white;" >Create Note Date</th>
			<th style="background:#25258e; color:white;" >Status</th>
		  
		</tr>
		
    </thead>
	@php $total_base_sales  = array(); @endphp
	<tbody>

	 
	@foreach($agent_id as $agent)

	    <tr>
		
		            <td class='font-weight-bold  text-left'>{{$order_number[$agent]}}</td>
					<td class='font-weight-bold  text-left'>{{$date[$agent]}}</td>
					<td class='font-weight-bold  text-right'>{{$customers[$agent]}}</td>
					<td class='font-weight-bold  text-left'>{{$total[$agent]}}</td>
					<td class='font-weight-bold  text-left'>{{$credit_date[$agent]}}</td>
					<td class='font-weight-bold  text-left'>{{($status[$agent]== 'id' ? 'pending':'Approved')}}</td>
            
        </tr>

    @endforeach 
   
	 </tbody>   
</table>
<br>
