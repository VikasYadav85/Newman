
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
			<th style="background:#25258e; color:white;" >Uom</th>
			<th style="background:#25258e; color:white;" >Available Stock</th>
			<th style="background:#25258e; color:white;" >Bad Stock</th>
			 
			 
		</tr> 
    </thead> 
	 <tbody> 
	 
	  @if($report_selection==1)
	  @foreach($final_data['material_code'] as $brandi=> $material_code )
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['brand_name'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['category_name'][$brandi]}}</td>
		    <td class='font-weight-bold  text-left'>{{($final_data['unit_notation'][$brandi]==1?:'Piece')}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($final_data['tyyt'][$brandi])}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($final_data['bad_qty'][$brandi])}}</td>
		     
        </tr> 
    @endforeach    
	 @else 
	 @foreach($final_data['material_code'] as $brandi=> $material_code )
	 
	 <tr> 
		 <td class='font-weight-bold  text-left'>{{$material_code}}</td>
		 <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td>
		 <td class='font-weight-bold  text-left'>{{$final_data['brand_name'][$brandi]}}</td>
		 <td class='font-weight-bold  text-left'>{{$final_data['category_name'][$brandi]}}</td>
		 <td class='font-weight-bold  text-left'>{{($final_data['unit_notation'][$brandi]==2?:'Carton')}}</td>
		 <td class='font-weight-bold  text-left'>{{number_format(round($final_data['tyyt'][$brandi]))}}</td>
		 <td class='font-weight-bold  text-left'>{{number_format(round($final_data['bad_qty'][$brandi]))}}</td>
		  
	 </tr> 
 @endforeach 

 @endif
	
	 </tbody>   
</table>
<br>
