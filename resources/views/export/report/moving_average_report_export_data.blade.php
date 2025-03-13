
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Material</th>
			<th style="background:#25258e; color:white;" >UOM</th>
			<th style="background:#25258e; color:white;" >Qty</th>
			<th style="background:#25258e; color:white;" >Source</th>
			<th style="background:#25258e; color:white;" >Operation</th>
			<th style="background:#25258e; color:white;" >Standard Price</th>
			<th style="background:#25258e; color:white;" >Current Moving Price</th>
			<th style="background:#25258e; color:white;" >Current Inventory</th>
			<th style="background:#25258e; color:white;" >Last Moving Price</th>
			<th style="background:#25258e; color:white;" >Last Inventory Value</th>
		  
		</tr> 
    </thead>   
	<tbody>
	 
         @foreach ($moving as $moving_data)
		    
			<tr> 
				<td class='font-weight-bold  text-left'>{{$moving_data->material_code}} - {{$moving_data->material_name}}</td>
				<td class='font-weight-bold  text-left'>{{$moving_data->unit_notation}}</td>
				<td class='font-weight-bold  text-right'>{{$moving_data->qty}} </td>
				<td class='font-weight-bold  text-left'>{{$moving_data->source}} </td>
				<td class='font-weight-bold  text-left'>{{$moving_data->operation}} </td>   
				<td class='font-weight-bold  text-right'>{{number_format($moving_data->standard_price,2)}} </td>   
				<td class='font-weight-bold  text-right'>{{number_format($moving_data->current_moving_price,2)}}</td>   
				<td class='font-weight-bold  text-right'>{{number_format($moving_data->current_inventory_value,2)}}</td>   
				<td class='font-weight-bold  text-right'>{{number_format($moving_data->last_moving_price,2)}}</td>   
				<td class='font-weight-bold  text-right'>{{number_format($moving_data->last_inventory_value,2)}}</td>   
				
			</tr>
		
		 @endforeach
 
	 </tbody>   
</table>
<br>
