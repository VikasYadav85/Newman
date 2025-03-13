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
        <th>Counter Sales Number</th> 
        <th> Date</th>
        <th>Invoice Total</th>
    </tr>
    </thead>
    <tbody>
         
        <tr> <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
             <td>{{$header->wc1}}-{{$header->wn1}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
            <td>{{$header->counter_sales_no}}</td>
            <td>{{date("d M Y", strtotime($header->created_at))}}</td>
            <td>{{$header->currency_notation}}   {{number_format($header->total_invoice_value,2)}}</td>
            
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
				<td> {{$details1->material_name}} </td>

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

