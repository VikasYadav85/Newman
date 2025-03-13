<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Salesman</th>
        <th>Route</th>
        <th>Unload Number</th>
        <th>Unload Date</th>
        <th>Unload time</th>

    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$result->salesman_code}} - {{$result->salesman_name}}</td>
            <td>{{ $result->route_code}} - {{ $result->route_name}}</td>
            <td>{{  $result->unload_code}}</td>
            <td>{{date("d M Y ",strtotime($result->created_at))}}</td> 
            <td>{{  $result->unload_time}}</td>
            
        </tr>
   
    </tbody>
</table>
<br>

         <table>
		 
			<tr>
				<th>Material Code</th>
                <th>Material Name</th>
				<th>UOM</th>
				<th>Qty</th>  
				<th>Unit Price</th> 
				<th>Total</th>
			</tr>

		   <tr>
				<td>{{$result->material_code}}</td>
                <td>{{$result->material_name}}</td>
				<td>{{$result->unit_notation}}</td>
				<td>{{$result->quantity}}</td>		
				<td>{{number_format($result->unite_price,2)}}</td> 		
				<td>{{number_format($result->total,2)}}</td>	 	
	
	       </tr> 
           
		</table>