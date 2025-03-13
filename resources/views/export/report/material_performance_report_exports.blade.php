 
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Material code</th>
        <th>Material Name </th>
        <th>Sales Amt </th>
        <th>Sales Qty</th>
		 
    </tr>
    </thead>
    <tbody>
    
        
			@foreach($header as $header)
		   <tr>
				<td>{{$header->material_code}}</td>
				<td>{{$header->material_name}}</td>
				<td>{{$header->total_invoice}}</td>
				<td>{{$header->qty}}</td>	
				 
	       </tr>
		   @endforeach
		  
       
       
    </tbody>
</table>
 