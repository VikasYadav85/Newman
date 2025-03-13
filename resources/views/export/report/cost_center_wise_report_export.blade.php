
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	  
	
		<tr style="background:#25258e; color:white;" >
        
			 
			<th style="background:#25258e; color:white;" >Cost Center Code</th>
			<th style="background:#25258e; color:white;" > Cost Center Name</th>
			<th style="background:#25258e; color:white;" > Assigned Budget</th>
			<th style="background:#25258e; color:white;" >Planned Budget</th>
			<th style="background:#25258e; color:white;" >Financial Year</th>   
	 
		</tr> 
    </thead> 
	<tbody>
 
	@foreach($get_data as $data  ) 

	    <tr>
			   <td class='font-weight-bold  text-right'>{{$data->cost_center_code}}</td>
				<td class='font-weight-bold  text-left'>{{$data->cost_center_name}}</td>
				<td class='font-weight-bold  text-right'>{{number_format($data->total_invoice_value_sum,2)}}</td>
				<td class='font-weight-bold  text-right'>{{number_format($data->budget_amount,2)}}</td> 
				<td class='font-weight-bold  text-right'>{{$year}}</td> 
				 
          </tr> 

	
	@endforeach   
	     
	
	 </tbody>   
</table>
<br>
