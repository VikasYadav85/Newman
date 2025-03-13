<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
	    <th>Customer Type</th>
        <th>Customer </th>
        <th>Warehouse </th>
        <th>Tin </th>
        <th> Date </th>
        <th> Total </th>



    </tr>
    </thead>
    <tbody>
    
        <tr>
            
            <td>{{$header->customer_type == 1 ? 'Manufacturer' : 'Distributor'}}</td>
            <td>{{$header->customer_code}} - {{ucfirst($header->customer_name)}}</td>
            <td>{{$header->warehouse_code}} - {{ucfirst($header->warehouse_name)}}</td>
            <td>{{$header->tin_no}}</td>
            <td>{{date("d M Y", strtotime($header->created_at))}}</td>
            <td>{{number_format($header->total_delivery_value,2)}}</td>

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
				<td>{{$details1->mat_code}}</td>
				<td>{{ucfirst($details1->material_name)}}</td>
				<td>{{ucfirst($details1->unit_notation)}}</td>
				<td>{{$details1->quantity}}</td>	
				<td>{{number_format($details1->unite_price,2)}}</td>	
				<td>{{$details1->return_type == 1 ? 'Good Return' : 'Bad Return'}}</td>	
				<td>{{ucfirst($details1->reasion_type)}}</td>	
				<td>{{number_format($details1->total,2)}}</td>	

			 </tr>
			@endforeach
		</table>