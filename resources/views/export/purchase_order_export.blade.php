<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Order Type</th>
        <th>Purchase Order Number</th>
        <th>Delivery Date</th>
        <th>Order Value</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td> </td>
            <td></td>
            <td></td>
            <td> </td>
            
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
				<th>Excise </th>
				<th>Total</th>     
			</tr>
			
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->mat_code}} </td>
				<td>{{$details1->material_name}} </td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->quantity}}</td>
				<td>{{number_format($details1->unite_price,2)}}</td>
				<td>{{number_format($details1->discount,2)}}</td>	
				<td>{{number_format($details1->vat,2)}}</td>			
				<td>{{number_format($details1->excise_amount,2)}}</td>			
				<td>{{number_format($details1->total,2)}}</td>			
	
	       </tr>
			@endforeach
		</table>