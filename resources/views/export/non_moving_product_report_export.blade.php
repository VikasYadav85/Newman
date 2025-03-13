
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
            <th style="background:#25258e; color:white;">Material Code</th>
			<th style="background:#25258e; color:white;">Description</th>
			<th style="background:#25258e; color:white;">Brand</th>
			<th style="background:#25258e; color:white;">Material Group</th>
	    </tr> 
    </thead> 
	 <tbody> 
	 
	  
	  @foreach($mat_data as $mat)
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$mat->material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$mat->material_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$mat->brand_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$mat->category_name}}</td>
		</tr> 
    @endforeach    
	  
	 </tbody>   
</table>
<br>
