<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
	    <th>Order Number</th>
        <th>Customer</th>
        <th>Warehouse</th>
        <th>Route</th>
        <th>Salesman</th>
        <th>Order Date</th>
        <th>Remark</th>
        <th>Total</th>
        

    </tr>
    </thead>
    <tbody>
    
        <tr>
			<td> {{ $header->order_number}}</td>
            <td> {{$header->customer_code}} - {{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
            <td> {{ $header->route_code}} - {{ $header->route_name}}</td>
            <td> {{$header->salesman_code}}-{{$header->salesman_name}}</td>
            <td> {{ date("d M Y", strtotime($header->order_date)) }}</td>
            <td> {{ $header->remark}}</td>
            <td> {{ number_format($header->total_invoice_value,2)}}</td>
            

            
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
				<th>Discount</th>
				<th>Vat</th>
				<th>Net Amount</th>
				<th>Total</th>     
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->mat_code}}</td>
				<td>{{$details1->material_name}} </td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->quantity}}</td>
				<td>{{number_format($details1->unite_price,2)}}</td>
				<td>{{number_format($details1->discount,2)}}</td>	
				<td>{{number_format($details1->vat,2)}}</td>			
				<td>{{number_format($details1->net_amount,2)}}</td>			
				<td>{{number_format($details1->total,2)}}</td>	  		
	
	       </tr>
			@endforeach
		</table>