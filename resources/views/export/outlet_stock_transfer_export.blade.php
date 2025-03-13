<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Distributor</th>
        <th>Warehouse</th>
        <th>Outlet Warehouse</th>
        <th>Transfer Number</th>
        <th>Transfer Date</th>
        <th>Reason</th>
        <th>Transfer Reason</th>
        <th>Remark</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->customer_code}}-{{$header[0]->customer_name}}</td>
            <td>{{$header[0]->warehouse_code}}-{{$header[0]->warehouse_name}}</td>
            <td>{{$header[0]->outlet_code}}-{{$header[0]->outlet_name}}</td> 
            <td>{{$header[0]->outlet_stock_transfer_code}}</td> 
            <td>{{ date("d M Y", strtotime($header[0]->date)) }}</td>
			<td>{{$header[0]->reason_type == '1' ? 'Good Reason'  : 'Bad Reason'}}</td>
            <td>{{$header[0]->reason_code}}-{{$header[0]->r_name}}</td>
            <td>{{$header[0]->remark}}</td>
            
        </tr>
   
    </tbody>
</table>
<br>

         <table>
		 
			<tr>
				<th>Material Code</th>
                <th>Material Name</th>
				<th>UOM</th>
				<th>Available Qty</th>
				<th>Transfer Qty</th>
				<th>Balance Qty</th>
				    
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->material_code}} </td>
				<td>{{$details1->material_name}} </td>

				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->available_stock}}</td>
				 <td>{{$details1->stock_qty}}</td>	
				 <td>{{$details1->balance_qty}}</td>
	       </tr>
			@endforeach
		</table>