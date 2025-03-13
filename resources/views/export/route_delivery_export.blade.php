<br>
<br>
<br>
<br>
<br>
@if($header->order_type=='1')
<table>
    <thead>
     <tr>
        <th>Delivery Number</th>
        <th>Delivery Date</th>
        <th>Customer</th>
        <th>Warehouse</th>
       
        <th>Order Number</th>
		 <th>Delivery Value</th> 
     </tr>
    </thead>
       <tbody>
         <tr>
            <td>{{$header->route_delivery_number}}</td>
            <td>{{date("d M Y", strtotime($header->order_date))}}</td>  
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
			<td>{{$header->order_number}}</td>
            <td>{{number_format($header->total_order_value,2)}}</td>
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
				<td>{{$details1->material_code}} </td>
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
		
		@else
 <table>
    <thead>
     <tr>
        <th>Delivery Number</th>
        <th>Delivery Date</th>
        <th>Customer</th>
        <th>Warehouse</th> 
        <th>Return Number</th> 
		<th>Delivery Value</th>
     </tr>  
    </thead>
       <tbody>
         <tr>
            <td>{{$header->route_delivery_number}}</td>
            <td>{{date("d M Y", strtotime($header->order_date))}}</td>
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
			<td>{{$header->return_number}}</td>
            <td>{{number_format($header->total_order_value,2)}}</td>
         </tr> 
       </tbody>
  </table>
			<br>
 <table>   
    <thead>
     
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
     
    </thead>
       <tbody>
	    @foreach($details as $details1)
         <tr>
            <td>{{$details1->material_code}}</td>
            <td>{{$details1->material_name}}</td>
            <td>{{$details1->unit_notation}}</td> 
            <td>{{ $details1->quantity }}</td> 
            <td>{{number_format($details1->unite_price,2)}}</td>
            <td>{{ $details1->return_type == 1 ? 'Good Return':'Bad Return'}}</td>
            <td>{{ $details1->reasion_type }}</td>
            <td>{{ number_format($details1->total,2) }}</td> 
         </tr> 
		 @endforeach
       </tbody>
  </table>
  @endif 