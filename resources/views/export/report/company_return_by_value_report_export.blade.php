
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" > Material Name</th>
			<th style="background:#25258e; color:white;" >Currency</th>
			<th style="background:#25258e; color:white;" >Amount</th>
			 
		</tr> 
    </thead> 
	<tbody> 
 
	@foreach($agent_id as  $agent )  
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$material_c[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$material_d[$agent]}}</td>
			<td class='font-weight-bold  text-left'>{{$currency_notation[$agent]}}</td>
		    <td class='font-weight-bold  text-left' style="font-weight: bold; text-align: right;">{{number_format($total_gross[$agent],2)}}</td> 
		    
        </tr>
  
    @endforeach     
	  <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='3' >Total Sales </th> 
			<th style="background:#d27979; font-weight: bold; text-align: right;">{{number_format($final_total,2)}}</th>
        </tr> 
	 
	
	 </tbody>   
</table>
<br>
