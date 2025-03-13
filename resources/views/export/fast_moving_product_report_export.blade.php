
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Description</th>
			<th style="background:#25258e; color:white;" >Brand</th>
			<th style="background:#25258e; color:white;" >Material Group</th>
			<th style="background:#25258e; color:white;" >Days Since consumption</th>
			  
		</tr> 
    </thead> 
	 <tbody> 
	 
	  
	  @foreach($final_data['mat_code'] as $brandi=> $material_code )
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['brand_name'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['category_name'][$brandi]}}</td>
		     <td class='font-weight-bold  text-left'>{{number_format($final_data['qty'][$brandi])}}</td>
		     
        </tr> 
    @endforeach    
	  
	 </tbody>   
</table>
<br>
