
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        
			 
			<th style="background:#25258e; color:white;" >Route</th>
			<th style="background:#25258e; color:white;" > Salesman</th>
			<th style="background:#25258e; color:white;" > Warehouse</th>
			<th style="background:#25258e; color:white;" >Planned Custmer</th>
			<th style="background:#25258e; color:white;" >Planned Visited</th>  
			<th style="background:#25258e; color:white;" >UnPlanned Visited</th>  
			<th style="background:#25258e; color:white;" >Total Visited</th> 
            <th style="background:#25258e; color:white;" >Not Visited</th>
			<th style="background:#25258e; color:white;" >Closed</th>
			<th style="background:#25258e; color:white;" >Sold</th>
			<th style="background:#25258e; color:white;" >Success Rate %</th>
			<th style="background:#25258e; color:white;" >Productivity Rate %</th>
			<th style="background:#25258e; color:white;" >OverAll Productivity Rate %</th>
			 
	 
		</tr> 
    </thead> 
	<tbody>
 
	@foreach($final_data['salesman_id'] as $item_id => $rtname )
		
		<?php $total_visite=$final_data['plan_visite'][$item_id]+$final_data['unplanne'][$item_id]; ?>

	    <tr>
				<td class='font-weight-bold  text-left'>{{$final_data['route_code'][$item_id]}}  -  {{$final_data['route_name'][$item_id]}}</td>
				<td class='font-weight-bold  text-left'>{{$final_data['salesman_name'][$item_id]}}</td>
				<td class='font-weight-bold  text-left'>{{$final_data['warehouse_name'][$item_id]}}</td> 
				<td class='font-weight-bold  text-right'>{{$final_data['total_planned_customer'][$item_id]}}</td>
				<td class='font-weight-bold  text-right'>{{$final_data['plan_visite'][$item_id]}}</td>
				<td class='font-weight-bold  text-right'>{{$final_data['unplanne'][$item_id]}}</td>
				<td class='font-weight-bold  text-right'>{{$total_visite}}</td>
                <td class='font-weight-bold  text-right'>{{$final_data['total_unvisited'][$item_id]}}</td>
				<td class='font-weight-bold  text-right'>{{$final_data['closed'][$item_id]}}</td>
				<td class='font-weight-bold  text-right'>{{$final_data['sold_customer'][$item_id]}}</td>
				<td class='font-weight-bold  text-right'>{{$final_data['success_rate_total'][$item_id]}}</td> 
				<td class='font-weight-bold  text-right'>{{$final_data['call_comp_rate_total'][$item_id]}}</td> 
				<td class='font-weight-bold  text-right'>{{$final_data['call_comp_rate_total1'][$item_id]}}</td> 

          </tr> 

	
	@endforeach   
	     
	
	 </tbody>   
</table>
<br>
