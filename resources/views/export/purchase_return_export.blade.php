<br>
<br>
<br>
<br>
<br>

			
<table>
    <thead>
    <tr>
	@if($header->order_type==1)
        <th>Order Type</th>    
        <th>Purchase Return Number</th>    
        <th>Customer</th>
        <th>Warehouse</th>
		<th>Delivery Date</th>
        <th>Return Total</th>
		@else
		<th>Order Type</th>    
		<th>Purchase Return Number</th>    
        <th>Customer</th>
        <th>Warehouse</th>
        <th>Supplier</th>
		<th>Delivery Date</th>
        <th>Return Total</th>
		@endif
    </tr>
    </thead>
    <tbody>
    
        <tr>
		@if($header->order_type==1)
            <td>{{$header->order_type==1 ? "Manufacturer":"Other Order"}}</td>
            <td>{{$header->purchase_return_code }}</td>
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
			<td>{{date("d M Y", strtotime($header->delevary_date))}}</td>
            <td>{{number_format($header->total_order_value,2)}}</td>
           @else
            <td>{{$header->order_type==1 ? "Manufacturer":"Other Order"}}</td>
            <td>{{$header->purchase_return_code }}</td>
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
            <td>{{$header->supplier_name}}</td>
			<td>{{date("d M Y", strtotime($header->delevary_date))}}</td>
            <td>{{number_format($header->total_order_value,2)}}</td>
           @endif			   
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