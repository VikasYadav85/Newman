<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>								
        <th>Warehouse</th>
        <th>Route</th>
        <th>Customer</th>
        <th>Salesman</th>
        <th>Invoice Number</th> 
        <th>Return Number</th>
        <th>Amount</th>
        <th>Exchange Number</th>
        <th>Exchange Date</th>
       
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->warehouse_name}}</td>
            <td>{{$header[0]->route_name}}</td>
            <td>{{$header[0]->customer_name}}</td>
            <td>{{$header[0]->salesman_name}}</td>
            <td>{{$header[0]->invoice_code}}</td>
            <td>{{$header[0]->return_code}}</td>
            <td>{{number_format($header[0]->amount,2)}}</td>
            <td>{{$header[0]->exchange_number}}</td>
            <td> {{ date("d M Y g:i a", strtotime($header[0]->created_at)) }}</td>
            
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
				<th>Amount</th>
				<th>Return Type</th>
				<th>Return Reason</th>
				<th>Total</th>     
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->material_code}} </td>
				<td>{{$details1->material_name}} </td>

				<td>{{$details1->unit_notation}}</td>
				
				<td>{{$details1->quantity}}</td>
				<td>{{number_format($details1->amount,2)}}</td>
				<td>@if($details1->return_type_id==1)									  
			   Good Return
			   @else
			   Bad Return
			  @endif</td>
				<td>{{$details1->reasion_type}}</td>
				<td>{{number_format($details1->total_amount,2)}}</td>		  
				 	 
	       </tr>
			@endforeach
		</table>