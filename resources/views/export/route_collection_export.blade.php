<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        
        <th>Collection Number</th>
        <th>Customer</th>
        <th>Warehouse</th>
        <th>Route</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header->collection_number}}</td>
            <td>{{$header->customer_code}}-{{$header->customer_name}}</td>
            <td>{{$header->warehouse_code}}-{{$header->warehouse_name}}</td>
            <td>{{$header->route_code}}-{{$header->route_name}}</td>
			<td>{{date("d M Y g:i a", strtotime($header->created_at))}}</td>
            
        </tr>
   
    </tbody>
</table>
<br>

         <table>
		 
			<tr>
				<th>Invoice Number</th>
				<th>Date</th>
				<th>Total Outstanding</th>
				<th>Paid Amount</th>
				<th>Remaining Oustanding</th>
				      
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->invoice_no}}</td>
				<td>{{date("d M Y", strtotime($details1->created_at))}}</td>
				<td>{{number_format($details1->total_outstanding,2)}}</td>
				<td>{{number_format($details1->paid_amt,2)}}</td>
				<td>{{number_format($details1->outstanding_amt,2)}}</td>	
				 
	       </tr>
			@endforeach
		</table>