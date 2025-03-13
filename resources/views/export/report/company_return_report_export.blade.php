
<br>
<br>
<br>
<br>
<br> 
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        @if($report_type == 1)
			<th style="background:#25258e; color:white;" >Order No</th>
			<th style="background:#25258e; color:white;" >Order Date</th>
		
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >Return Value</th>
			<th style="background:#25258e; color:white;" >Order Status</th>
		@elseif($report_type == 2)
			<th style="background:#25258e; color:white;" >Return No</th>
			<th style="background:#25258e; color:white;" > Return Date</th>
			 <th style="background:#25258e; color:white;" >Customer Name</th> 

			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >UOM</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Quantity</th>
			
			<th style="background:#25258e; color:white;" >Invoice Value</th>
			
		@endif

		</tr>
		
    </thead>
	@php $total_base_sales  = array(); @endphp
	<tbody>

	@if($report_type == 1)

	@foreach($agent_id as $agent)

	    <tr>

		    <td class='font-weight-bold  text-left'>{{$order_number[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$date[$agent]}}</td>
		    
		    <td class='font-weight-bold  text-left'>{{$customers[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($total[$agent],2)}}</td>
		    <td class='font-weight-bold  text-left'>{{($status[$agent] == 3 ? 'Completed' : ($status[$agent] == 1 ? 'Approved':'Pending'))}}</td>
            
        </tr>

    @endforeach 

	@elseif($report_type == 2)

	@foreach($agent_id as $agent)

	    <tr>

			<td class='font-weight-bold  text-left'>{{$order_number[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$date[$agent]}}</td>
			 
		    <td class='font-weight-bold  text-left'>{{$customers[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$material_c[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$material_d[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$unit[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$unit_price[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$quantity[$agent]}}</td>
		   
		    <td class='font-weight-bold  text-left'>{{$total[$agent]}}</td>
		   
        </tr>

	
	@endforeach 
	<tr>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:right ' class='font-weight-bold text-right' colspan='8'>Total Amount</th>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:left' class='font-weight-bold text-left' >{{number_format($final_total,2)}}</th>


	</tr>
 
	@endif
	
	 </tbody>   
</table>
<br>
