
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Purchase Price</th>
			<th style="background:#25258e; color:white;" >Total Qty</th>
			<th style="background:#25258e; color:white;" >Total Purchase</th>
			 
		</tr> 
    </thead> 
	<tbody>
	    @php
		     $total_amount=0;
			 $total_purchase=0;
		@endphp
         @foreach ($purchase as $record)
		   
			 <?php
			    $total_purchase=$record->quantity * $record->moving_average_price;
				$total_amount+=$total_purchase;

			  ?>
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$record->material_code}} - {{$record->material_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$record->unite_price}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($record->moving_average_price,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($record->quantity,2)}} </td>
		    <td class='font-weight-bold  text-right'>{{number_format($total_purchase,2)}} </td>   
		     
        </tr>
		
		 @endforeach
 
		 <tr>
				<th style='text-align:right;' colspan='4'>Total Amount</th>
				<td style='text-align:right;'>{{number_format($total_amount,2)}}</td>
		 </tr>

	 </tbody>   
</table>
<br>
