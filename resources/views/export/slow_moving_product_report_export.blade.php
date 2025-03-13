
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >Brand</th>
			<th style="background:#25258e; color:white;" >Material Group</th>
			<th style="background:#25258e; color:white;" >Day Since Consumption</th>
			 
			 
		</tr> 
    </thead> 
	 <tbody> 
 
     @foreach($final_data['material_code'] as $brandi=> $material_code )
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['brand'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['group'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($final_data['qty'][$brandi])}}</td>
		     
        </tr> 
     @endforeach
	  
	
	 </tbody>   
</table>
<br>
