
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
			<th style="background:#25258e; color:white;" >UOM</th>
			<th style="background:#25258e; color:white;" >Available Stock</th>
			<th style="background:#25258e; color:white;" >Bad Stock</th>
			 
			 
		</tr> 
    </thead> 
	 <tbody> 
  
	  @foreach($final_data['material_code'] as $brandi=> $material_code )
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td>
			@if($report_selection == 1)
		    <td class='font-weight-bold  text-left'>Psc</td>
			@else
		    <td class='font-weight-bold  text-left'>Car</td>
			@endif
		    <td class='font-weight-bold  text-left'>{{number_format(round($final_data['qty'][$brandi],1))}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format(round($final_data['return_stock'][$brandi],1))}}</td>
		     
        </tr> 
    @endforeach    
	  
	
	 </tbody>   
</table>
<br>
