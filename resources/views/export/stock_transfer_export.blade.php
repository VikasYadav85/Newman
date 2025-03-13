<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>From Warehouse</th>
        <th>To Warehouse</th>
        <th>Reason Type</th>
        <th>Transfer Reason</th>
        <th>Transfer Number</th>
        <th>Transfer Date</th>
        
    </tr>
    </thead>
    <tbody>
         
        <tr>
            <td>{{$header->warehouse_code}}-{{$header ->warehouse_name}}</td>
            <td>{{$header->t_warehouse_code}}-{{$header->t_warehouse_name}}</td>
            <td>{{$header->reason_type == '1' ? 'Good Reason'  : 'Bad Reason' }}</td>
            <td>{{$header->reason_code}}-{{$header->reason_name}}</td>
            <td>{{$header->stock_transfer_number}}</td>
            <td>{{date("d M Y ", strtotime($header->transfer_date))}}</td>
             
        </tr>
   
    </tbody>
</table>
<br>

         <table>
		 
			<tr>
				<th>Material Code</th>
                <th>Material Name</th>
				<th>UOM</th>
				<th>Transfer Quantity</th>
				<th>Balance Quantity</th>
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->material_code}}</td>
                <td>{{$details1->material_name}} </td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->stock_qty}}</td>
				<td>{{($details1->balance_qty)}}</td>
				 
	       </tr>
			@endforeach
		</table>