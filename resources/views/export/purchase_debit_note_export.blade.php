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
        <th>Debit Note Number</th>    
        <th>Distributor</th>
        <th>Warehouse</th>
		 <th>Date</th>
        <th>Total Value</th>
		@else
		<th>Order Type</th>    
        <th>Debit Note Number</th>    
        <th>Supplier</th>
        <th>Distributor</th>
        <th>Warehouse</th>
		 <th>Date</th>
        <th>Total Value</th>	
		@endif
    </tr>
    </thead>
    <tbody>
    
        <tr>
		@if($header->order_type==1)
		     <td>{{$header->order_type==1 ? 'Manufacturer':'Other Order'}}</td>
            <td>{{$header->debit_note_code}}</td>
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
			<td>{{date("d M Y g:i a", strtotime($header->created_at))}}</td>
            <td>{{number_format($header->total_grn_value,2)}}</td>
            @else
			<td>{{$header->order_type==1 ? 'Manufacturer':'Other Order'}}</td>
            <td>{{$header->debit_note_code}}</td>
            <td>{{ $header->supplier_name }}</td>
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
			<td>{{date("d M Y g:i a", strtotime($header->created_at))}}</td>
            <td>{{number_format($header->total_grn_value,2)}}</td>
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
				<td>{{$details1->return_type_id==1? 'Good Return':'Bad Return'}}</td>	
				<td>{{$details1->reasion_type}}</td>	
				<td>{{number_format($details1->total,2)}}</td> 	
	
	       </tr>
			@endforeach
		</table>