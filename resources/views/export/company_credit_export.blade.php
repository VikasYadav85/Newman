<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Credit Code</th>
        <th>Customer Name</th>
        <th>Warehouse Name</th>
        <th>Credit Value</th>
        <th>Delivery Date</th>
        <th>Delivery Code</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->company_credit_note_number}}</td>
            <td>{{$header[0]->customer_code}}-{{$header[0]->customer_name}}</td>
            <td>{{$header[0]->warehouse_code}}-{{$header[0]->warehouse_name}}</td>
            <td>{{$header[0]->total_delivery_value}}</td>
            <td>{{$header[0]->delevary_date}}</td>
            <td>{{$header[0]->company_delivery_number}}</td>
            
        </tr>
   
    </tbody>
</table>
<br>

         <table>
		 
			<tr>
				<th>Material </th>
				<th>UOM</th>
				<th>Qty</th>
				<th>Unit Price</th>
				<th>Return Reason</th>
				<th>Total</th>     
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->mat_code}} - {{$details1->material_name}} </td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->quantity}}</td>
				<td>{{$details1->unite_price}}</td>	
				<td>{{$details1->reasion_type}}</td>	
				<td>{{$details1->total}}</td>			
	
	       </tr>
			@endforeach
		</table>