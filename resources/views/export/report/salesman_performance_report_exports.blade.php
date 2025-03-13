 
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Salesman</th>
        <th>Warehouse</th>
        <th>Sales Amt </th>
        <th>Sales Qty</th>
		 
    </tr>
    </thead>
    <tbody>
    
        
			@foreach($header as $header)
		   <tr>
				<td>{{$header->sales_name}}-{{$header->salesman_code}}</td>
				<td>{{$header->warehouse_name}}-{{$header->warehouse_code}}</td>
				<td>{{$header->total_invoice}}</td>
				<td>{{$header->base_quantity}}</td>	
				 
	       </tr>
		   @endforeach
		  
       
       
    </tbody>
</table>
 