<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
    <tr>
        <th>Route </th>
		<th>Warehouse </th>
		
        <th>Salesman </th>
        <th>Load Number</th>
        <th>Load Date</th>
        <th>Total Load Value</th>
    </tr>
    </thead>
    <tbody>
    
        <tr>
            <td>{{$header[0]->route_code}} - {{$header[0]->route_name}}</td>
            <td>{{$header[0]->warehouse_code}} - {{ucfirst($header[0]->warehouse_name)}}</td>
			
            <td>{{$header[0]->salesman_code}} - {{$header[0]->salesman_name}}</td>
            <td>{{$header[0]->load_number}} </td>
            <td> {{ date("d M Y", strtotime($header[0]->load_date)) }}</td> 
            <td> {{number_format($header[0]->total_load_value,2)}}</td>
            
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
				<th>Total</th>     
			</tr>
	       @foreach($details as $details1)
		   <tr>
				<td>{{$details1->material_code}}</td>
                <td>{{$details1->material_name}}</td>
				<td>{{$details1->unit_notation}}</td>
				<td>{{$details1->quantity}}</td>
				<td>{{number_format($details1->price,2)}}</td>		
				<td>{{number_format($details1->total,2)}}</td>			
	
	       </tr>
			@endforeach
		</table>