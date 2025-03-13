<br>
<br>
<br>
<br>
<br>

			
<table>
    <thead>
    <tr>
        <th>Return Number</th>    
        <th>Return Date</th>
        <th>Customer</th>
        <th>Warehouse</th>
        <th>Order Value</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->return_order_number}}</td>
            <td>{{date("d M Y", strtotime($header[0]->delevary_date))}}</td>
            <td>{{$header[0]->customer_code}}-{{$header[0]->customer_name}}</td>
            <td>{{$header[0]->warehouse_code}}-{{$header[0]->warehouse_name}}</td>
            <td>{{number_format($header[0]->total_order_value,2)}}</td>
            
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
				<td>{{$details1->return_type==1? 'Good Return':'Bad Return'}}</td>	
				<td>{{$details1->reasion_type}}</td>	
				<td>{{number_format($details1->total,2)}}</td> 	
	
	       </tr>
			@endforeach
		</table>