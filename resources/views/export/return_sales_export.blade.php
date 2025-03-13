<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Customer</th>
        <th>Warehouse</th>
        <th>Route</th>
        <th>Salesman</th>
        <th>Return Number</th>
        <th>Return Date</th>
        <th>Return Total</th>
         
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
            <td>{{$header->route_code}}-{{$header->route_name}}</td>
            <td>{{$header->salesman_code}}-{{$header->salesman_name}}</td>
            <td>{{$header->return_number}}</td>
            <td>{{date("d M Y", strtotime($header->invoice_date))}}</td>
            <td>{{number_format($header->total_invoice_value,2)}}</td>
            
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
				<th>Return Type</th>
				<th>Return Reason</th>
				<th>Total</th>     
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->material_code}}</td>
                <td>{{$details1->material_name}} </td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->quantity}}</td>
				<td>{{number_format($details1->unite_price,2)}}</td>
				<td>{{$details1->return_type==1?'Good Return':'Bad Return'}}</td>	
				<td>{{$details1->reason_name}}</td>			
				<td>{{number_format($details1->total,2)}}</td>			
				 
	       </tr>
			@endforeach
		</table>