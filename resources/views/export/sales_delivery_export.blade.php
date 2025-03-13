<br>
<br>
<br>
<br>
<br>

@if($header[0]->order_type=='1')
	<table>
    <thead>
    <tr>
        <th>Delivery Number</th>
        <th>Customer </th>
        <th>Warehouse </th> 
        <th>Delivery Date</th>
        <th>Order Number</th>
		 <th>Delivery Value</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->company_delivery_number}}</td>
            <td>{{$header[0]->customer_code}}-{{$header[0]->customer_name}}</td>
            <td>{{$header[0]->warehouse_code}}-{{$header[0]->warehouse_name}}</td> 
            <td>{{date("d M Y", strtotime($header[0]->delivery_date))}}</td>
            <td>{{$header[0]->company_order_number}}</td>
			 <td>{{number_format($header[0]->total_delivery_value,2)}}</td>
            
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
				<th>Vat </th>
				<th>Excise</th>
		        <th>Net Amount</th>
				<th>Total</th>     
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->material_code}}</td>
				<td>{{$details1->material_name}} </td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->quantity}}</td>
				<td>{{number_format($details1->unite_price,2)}}</td>	
				<td>{{number_format($details1->discount,2)}}</td>	
				<td>{{number_format($details1->vat,2)}}</td>			
				<td>{{number_format($details1->excise,2)}}</td>			
				<td>{{number_format($details1->net_amount,2)}}</td>			
				<td>{{number_format($details1->gross_total,2)}}</td>			
	
	       </tr>
			@endforeach
		</table>

@else
<table>
    <thead>
    <tr>
        <th>Delivery Number</th>
        <th>Customer </th>
        <th>Warehouse </th> 
        <th>Delivery Date</th>
        <th>Return Number</th>
		<th>Delivery Value</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->company_delivery_number}}</td>
            <td>{{$header[0]->customer_code}}-{{$header[0]->customer_name}}</td>
            <td>{{$header[0]->warehouse_code}}-{{$header[0]->warehouse_name}}</td> 
            <td>{{date("d M Y", strtotime($header[0]->delivery_date))}}</td>
            <td>{{$header[0]->return_order_number}}</td>
			 <td>{{number_format($header[0]->total_delivery_value,2)}}</td>
            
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
				<th>Return reason   </th> 
				<th>Total</th>     
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->material_code}}</td>
				<td>{{$details1->material_name}} </td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->quantity}}</td>
				<td>{{number_format($details1->unite_price,2)}}</td>	
				<td>{{$details1->reason_type==1? 'Good Return':'Bad Return'}}</td>	
				<td>{{$details1->reasion_type}}</td>	 
				<td>{{number_format($details1->gross_total,2)}}</td>			
	
	       </tr>
			@endforeach
		</table>
		@endif